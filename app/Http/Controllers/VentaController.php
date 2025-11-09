<?php

namespace App\Http\Controllers;

use App\Models\Venta;
use App\Models\Cliente;
use App\Models\Tienda;
use App\Models\Producto;
use App\Models\Comprobante;
use App\Models\Ingreso;
use App\Models\CuentasPorCobrar;
use App\Models\AbonosCpc;
use App\Models\DetalleVenta;
use App\Models\DetalleVentaTienda;
use App\Models\Stock;
use App\Models\StockMovimiento;
use App\Models\CuentaBancaria;
use App\Models\MovimientoBancario;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Http\Request;
use App\Services\TaxService;
use Spatie\Permission\Middleware\PermissionMiddleware;

class VentaController extends Controller
{
    public function __construct()
    {
        $this->middleware(PermissionMiddleware::class . ':ver-ventas')->only('index');
        $this->middleware(PermissionMiddleware::class . ':crear-venta')->only(['create', 'store']);
        $this->middleware(PermissionMiddleware::class . ':editar-venta')->only(['edit', 'update']);
        $this->middleware(PermissionMiddleware::class . ':eliminar-venta')->only('destroy');
        $this->middleware(PermissionMiddleware::class . ':ver-venta')->only('show');
        $this->middleware(PermissionMiddleware::class . ':generar-pdf-venta')->only('pdf');
    }

    public function index(Request $request)
    {
        $query = Venta::query();

        if ($request->filled('fecha_inicio')) {
            $query->whereDate('fecha_hora', '>=', $request->fecha_inicio);
        }
        if ($request->filled('fecha_fin')) {
            $query->whereDate('fecha_hora', '<=', $request->fecha_fin);
        }
        if ($request->filled('cliente_id')) {
            $query->where('cliente_id', $request->cliente_id);
        }

        $ventas = $query->with(['cliente.persona', 'tienda'])->paginate(10);
        $totalVentas = $query->sum('total');
        $clientes = Cliente::all();

        return view('ventas.index', compact('ventas', 'totalVentas', 'clientes'));
    }

    public function create()
    {
        $clientes = Cliente::all();
        $tiendas = Tienda::all();
        $comprobantes = Comprobante::all();
        $cuentas = CuentaBancaria::all();
        $productos = Producto::whereHas('stocks', function($query) {
            $query->where('cantidad', '>', 0);
        })->with('stocks')->get();

        $stocks = [];
        foreach ($productos as $producto) {
            $stocks[$producto->id] = [];
            foreach ($tiendas as $tienda) {
                $stock = $producto->stocks->where('tienda_id', $tienda->id)->first();
                if ($stock && $stock->cantidad > 0) {
                    $stocks[$producto->id][$tienda->id] = [
                        'precio_venta' => floatval($stock->precio_venta),
                        'cantidad' => intval($stock->cantidad),
                    ];
                }
            }
        }

        Log::info('Stocks generados en create:', ['stocks' => $stocks]);

        $taxRate = TaxService::getTaxRate();

        return view('ventas.create', compact('clientes', 'tiendas', 'productos', 'comprobantes', 'cuentas', 'stocks', 'taxRate'));
    }

    public function store(Request $request)
    {
        Log::info('Datos recibidos en store:', $request->all());

        $request->validate([
            'cliente_id' => 'nullable|exists:clientes,id',
            'fecha_hora' => 'required|date',
            'comprobante_id' => 'nullable|exists:comprobantes,id',
            'tipo_pago' => 'required|in:contado,credito',
            'metodo_pago' => 'required|in:efectivo,ACH,Yapy',
            'cuenta_bancaria_id' => 'required|exists:cuentas_bancarias,id',
            'monto_pagado' => 'required|numeric|min:0',
            'total' => 'required|numeric|min:0.01',
            'impuesto' => 'required|numeric|min:0',
            //'tienda_id' => 'required|exists:tiendas,id',
            'productos' => 'required|array',
            'productos.*.producto_id' => 'required|exists:productos,id',
            'productos.*.precio_venta' => 'required|numeric|min:0.01',
            'productos.*.descuento' => 'nullable|numeric|min:0',
            'productos.*.cantidades' => 'required|array',
            'productos.*.cantidades.*' => 'nullable|numeric|min:0',
        ]);

        // Validar que el monto pagado sea igual al total en ventas al contado
        if ($request->tipo_pago === 'contado' && round(floatval($request->monto_pagado), 2) < round(floatval($request->total), 2)) {
            return back()->withErrors(['monto_pagado' => 'El monto pagado debe ser igual al total en ventas al contado.']);
        }

        DB::beginTransaction();
        try {
            $venta = Venta::create([
                'cliente_id' => $request->cliente_id,
                'fecha_hora' => $request->fecha_hora,
                'comprobante_id' => $request->comprobante_id,
                'tipo_pago' => $request->tipo_pago,
                'metodo_pago' => $request->metodo_pago,
                'cuenta_bancaria_id' => $request->cuenta_bancaria_id,
                'total' => $request->total,
                'impuesto' => $request->impuesto ?? 0,
                'estado' => 1,
                'tienda_id' => $request->tienda_id,
                'numero_comprobante' => $this->generarNumeroComprobante(),
                'monto_pagado' => 0,
            ]);

            foreach ($request->productos as $item) {
                $cantidadTotal = array_sum(array_map('floatval', $item['cantidades']));

                $detalle = DetalleVenta::create([
                    'venta_id' => $venta->id,
                    'producto_id' => $item['producto_id'],
                    'cantidad' => $cantidadTotal,
                    'precio_venta' => floatval($item['precio_venta']),
                    'impuesto' => TaxService::calculateProductTax(floatval($item['precio_venta']), $cantidadTotal)['tax'] ?? 0,
                    'descuento' => floatval($item['descuento'] ?? 0),
                ]);

                foreach ($item['cantidades'] as $tiendaId => $cantidad) {
                    $cantidad = floatval($cantidad);
                    if ($cantidad <= 0) continue;

                    $stock = Stock::where('producto_id', $item['producto_id'])
                        ->where('tienda_id', $tiendaId)
                        ->first();

                    if (!$stock || $stock->cantidad < $cantidad) {
                        throw new \Exception("No hay suficiente stock para el producto ID {$item['producto_id']} en la tienda ID {$tiendaId}");
                    }

                    $stock->decrement('cantidad', $cantidad);

                    DetalleVentaTienda::create([
                        'detalle_venta_id' => $detalle->id,
                        'tienda_id' => $tiendaId,
                        'cantidad' => $cantidad,
                    ]);

                    StockMovimiento::create([
                        'producto_id' => $item['producto_id'],
                        'tienda_id' => $tiendaId,
                        'tipo' => 'salida',
                        'cantidad' => $cantidad,
                        'detalle' => 'Venta #' . $venta->id,
                    ]);
                }
            }

            $montoPagado = floatval($request->monto_pagado ?? 0);
            $cuenta = CuentaBancaria::findOrFail($request->cuenta_bancaria_id);

            if ($request->tipo_pago === 'contado' && $montoPagado > 0) {
                $ingreso = Ingreso::create([
                    'fecha' => now(),
                    'monto' => $montoPagado,
                    'concepto' => 'Venta #' . $venta->id,
                    'venta_id' => $venta->id,
                    'tipo' => 'venta',
                    'metodo_pago' => $request->metodo_pago,
                ]);

                $venta->update(['monto_pagado' => $montoPagado]);

                $saldoActualAntes = $cuenta->saldo_actual;
                $saldoEfectivoAntes = $cuenta->saldo_efectivo ?? 0;
                $saldoAchAntes = $cuenta->saldo_ach ?? 0;
                $saldoYappyAntes = $cuenta->saldo_yappy ?? 0;

                $metodo = strtolower($request->metodo_pago);
                if ($metodo === 'efectivo' && Schema::hasColumn('cuentas_bancarias', 'saldo_efectivo')) {
                    $cuenta->increment('saldo_efectivo', $montoPagado);
                } elseif ($metodo === 'ach' && Schema::hasColumn('cuentas_bancarias', 'saldo_ach')) {
                    $cuenta->increment('saldo_ach', $montoPagado);
                } elseif (($metodo === 'yapy' || $metodo === 'yappy') && Schema::hasColumn('cuentas_bancarias', 'saldo_yappy')) {
                    $cuenta->increment('saldo_yappy', $montoPagado);
                }
                $cuenta->increment('saldo_actual', $montoPagado);
                $cuenta->save();

                MovimientoBancario::create([
                    'cuenta_bancaria_id' => $cuenta->id,
                    'fecha' => now(),
                    'tipo' => 'ingreso',
                    'monto' => $montoPagado,
                    'descripcion' => 'Ingreso por Venta #' . $venta->id,
                ]);

                Log::info('Cuenta bancaria actualizada por venta', [
                    'cuenta_bancaria_id' => $cuenta->id,
                    'monto' => $montoPagado,
                    'metodo_pago' => $request->metodo_pago,
                    'saldo_actual_antes' => $saldoActualAntes,
                    'saldo_actual_despues' => $cuenta->saldo_actual,
                    'saldo_efectivo_antes' => $saldoEfectivoAntes,
                    'saldo_efectivo_despues' => $cuenta->saldo_efectivo ?? 0,
                    'saldo_ach_antes' => $saldoAchAntes,
                    'saldo_ach_despues' => $cuenta->saldo_ach ?? 0,
                    'saldo_yappy_antes' => $saldoYappyAntes,
                    'saldo_yappy_despues' => $cuenta->saldo_yappy ?? 0,
                ]);
            }

            if ($request->tipo_pago === 'credito') {
                $saldoPendiente = round($venta->total - $montoPagado, 2);

                if ($saldoPendiente > 0 && !$request->cliente_id) {
                    throw new \Exception('El cliente es obligatorio cuando hay un saldo pendiente (venta a crédito).');
                }

                $cxc = CuentasPorCobrar::create([
                    'venta_id' => $venta->id,
                    'cliente_id' => $request->cliente_id,
                    'fecha' => now(),
                    'saldo_pendiente' => $saldoPendiente,
                ]);

                if ($montoPagado > 0 && class_exists('App\Models\AbonosCpc')) {
                    $abono = AbonosCpc::create([
                        'cuenta_por_cobrar_id' => $cxc->id,
                        'monto' => $montoPagado,
                        'fecha' => now(),
                        'metodo_pago' => $request->metodo_pago,
                        'notas' => 'Abono inicial al registrar venta',
                        'cuenta_bancaria_id' => $cuenta->id,
                    ]);

                    $cxc->decrement('saldo_pendiente', $montoPagado);

                    $ingreso = Ingreso::create([
                        'fecha' => now(),
                        'monto' => $montoPagado,
                        'concepto' => 'Abono inicial Venta #' . $venta->id,
                        'venta_id' => $venta->id,
                        'tipo' => 'abono',
                        'metodo_pago' => $request->metodo_pago,
                    ]);

                    $venta->update(['monto_pagado' => $montoPagado]);

                    $saldoActualAntes = $cuenta->saldo_actual;
                    $saldoEfectivoAntes = $cuenta->saldo_efectivo ?? 0;
                    $saldoAchAntes = $cuenta->saldo_ach ?? 0;
                    $saldoYappyAntes = $cuenta->saldo_yappy ?? 0;

                    $metodo = strtolower($request->metodo_pago);
                    if ($metodo === 'efectivo' && Schema::hasColumn('cuentas_bancarias', 'saldo_efectivo')) {
                        $cuenta->increment('saldo_efectivo', $montoPagado);
                    } elseif ($metodo === 'ach' && Schema::hasColumn('cuentas_bancarias', 'saldo_ach')) {
                        $cuenta->increment('saldo_ach', $montoPagado);
                    } elseif (($metodo === 'yapy' || $metodo === 'yappy') && Schema::hasColumn('cuentas_bancarias', 'saldo_yappy')) {
                        $cuenta->increment('saldo_yappy', $montoPagado);
                    }
                    $cuenta->increment('saldo_actual', $montoPagado);
                    $cuenta->save();

                    MovimientoBancario::create([
                        'cuenta_bancaria_id' => $cuenta->id,
                        'fecha' => now(),
                        'tipo' => 'ingreso',
                        'monto' => $montoPagado,
                        'descripcion' => 'Abono inicial Venta #' . $venta->id,
                    ]);

                    Log::info('Cuenta bancaria actualizada por abono inicial de venta', [
                        'cuenta_bancaria_id' => $cuenta->id,
                        'monto' => $montoPagado,
                        'metodo_pago' => $request->metodo_pago,
                        'saldo_actual_antes' => $saldoActualAntes,
                        'saldo_actual_despues' => $cuenta->saldo_actual,
                        'saldo_efectivo_antes' => $saldoEfectivoAntes,
                        'saldo_efectivo_despues' => $cuenta->saldo_efectivo ?? 0,
                        'saldo_ach_antes' => $saldoAchAntes,
                        'saldo_ach_despues' => $cuenta->saldo_ach ?? 0,
                        'saldo_yappy_antes' => $saldoYappyAntes,
                        'saldo_yappy_despues' => $cuenta->saldo_yappy ?? 0,
                    ]);
                }
            }

            DB::commit();
            return redirect()->route('ventas.index')->with('success', 'Venta registrada correctamente');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error al guardar venta: ' . $e->getMessage());
            return back()->with('error', 'Hubo un problema al registrar la venta: ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        $venta = Venta::with(['cliente.persona', 'tienda', 'comprobante', 'productos', 'ingresos'])->findOrFail($id);
        return view('ventas.show', compact('venta'));
    }

    public function edit($id)
    {
        $venta = Venta::with('detalles.tiendas')->findOrFail($id);
        $clientes = Cliente::all();
        $tiendas = Tienda::all();
        $productos = Producto::with('stocks')->get();
        $comprobantes = Comprobante::all();
        $cuentas = CuentaBancaria::all();

        $stocks = [];
        foreach ($productos as $producto) {
            $stocks[$producto->id] = [];
            foreach ($tiendas as $tienda) {
                $stock = $producto->stocks->where('tienda_id', $tienda->id)->first();
                if ($stock && $stock->cantidad > 0) {
                    $stocks[$producto->id][$tienda->id] = [
                        'precio_venta' => floatval($stock->precio_venta),
                        'cantidad' => intval($stock->cantidad),
                    ];
                }
            }
        }

        $taxRate = TaxService::getTaxRate();

        return view('ventas.edit', compact('venta', 'clientes', 'tiendas', 'productos', 'comprobantes', 'cuentas', 'stocks', 'taxRate'));
    }

    public function update(Request $request, $id)
    {
        Log::info('Datos recibidos en update:', $request->all());

        $request->validate([
            'cliente_id' => 'nullable|exists:clientes,id',
            'fecha_hora' => 'required|date',
            'comprobante_id' => 'nullable|exists:comprobantes,id',
            'tipo_pago' => 'required|in:contado,credito',
            'metodo_pago' => 'required|in:efectivo,ACH,Yapy',
            'cuenta_bancaria_id' => 'required|exists:cuentas_bancarias,id',
            'monto_pagado' => 'required|numeric|min:0',
            'total' => 'required|numeric|min:0.01',
            'impuesto' => 'required|numeric|min:0',
            'tienda_id' => 'required|exists:tiendas,id',
            'productos' => 'required|array',
            'productos.*.producto_id' => 'required|exists:productos,id',
            'productos.*.precio_venta' => 'required|numeric|min:0.01',
            'productos.*.descuento' => 'nullable|numeric|min:0',
            'productos.*.cantidades' => 'required|array',
            'productos.*.cantidades.*' => 'nullable|numeric|min:0',
        ]);

        if ($request->tipo_pago === 'contado' && round(floatval($request->monto_pagado), 2) < round(floatval($request->total), 2)) {
            return back()->withErrors(['monto_pagado' => 'El monto pagado debe ser igual al total en ventas al contado.']);
        }

        DB::beginTransaction();
        try {
            $venta = Venta::findOrFail($id);

            foreach ($venta->detalles as $detalle) {
                foreach ($detalle->tiendas as $tienda) {
                    $stock = Stock::where('producto_id', $detalle->producto_id)
                        ->where('tienda_id', $tienda->tienda_id)
                        ->first();
                    if ($stock) {
                        $stock->increment('cantidad', $tienda->cantidad);
                    }
                }
            }

            $venta->detalles()->delete();

            $total = 0;
            $impuestoTotal = 0;

            foreach ($request->productos as $item) {
                $productoId = $item['producto_id'];
                $precioVenta = floatval($item['precio_venta']);
                $cantidades = $item['cantidades'] ?? [];
                $descuento = floatval($item['descuento'] ?? 0);
                $cantidadTotal = array_sum(array_map('floatval', $cantidades));

                if ($cantidadTotal <= 0) {
                    DB::rollBack();
                    return back()->withErrors(["productos.$productoId.cantidades" => "La cantidad total debe ser mayor a 0."]);
                }

                $taxData = TaxService::calculateProductTax($precioVenta, $cantidadTotal);
                $total += $taxData['total'] - $descuento;
                $impuestoTotal += $taxData['tax'];

                $detalle = DetalleVenta::create([
                    'venta_id' => $venta->id,
                    'producto_id' => $productoId,
                    'cantidad' => $cantidadTotal,
                    'precio_venta' => $precioVenta,
                    'impuesto' => $taxData['tax'],
                    'descuento' => $descuento,
                ]);

                foreach ($cantidades as $tiendaId => $cantidad) {
                    $cantidad = floatval($cantidad);
                    if ($cantidad <= 0) continue;

                    $stock = Stock::where('producto_id', $productoId)
                        ->where('tienda_id', $tiendaId)
                        ->first();

                    if (!$stock || $stock->cantidad < $cantidad) {
                        DB::rollBack();
                        return back()->withErrors(["productos.$productoId.cantidades.$tiendaId" => "No hay suficiente stock para el producto ID $productoId en la tienda ID $tiendaId."]);
                    }

                    $stock->decrement('cantidad', $cantidad);

                    DetalleVentaTienda::create([
                        'detalle_venta_id' => $detalle->id,
                        'tienda_id' => $tiendaId,
                        'cantidad' => $cantidad,
                    ]);

                    StockMovimiento::create([
                        'producto_id' => $productoId,
                        'tienda_id' => $tiendaId,
                        'tipo' => 'salida',
                        'cantidad' => $cantidad,
                        'detalle' => 'Venta #' . $venta->id,
                    ]);
                }
            }

            $venta->update([
                'cliente_id' => $request->cliente_id,
                'fecha_hora' => $request->fecha_hora,
                'comprobante_id' => $request->comprobante_id,
                'tipo_pago' => $request->tipo_pago,
                'metodo_pago' => $request->metodo_pago,
                'cuenta_bancaria_id' => $request->cuenta_bancaria_id,
                'impuesto' => $impuestoTotal,
                'total' => $total,
                'monto_pagado' => $request->tipo_pago === 'contado' ? $total : $request->monto_pagado,
            ]);

            $saldoPendiente = round($total - $request->monto_pagado, 2);
            $cuenta = CuentasPorCobrar::where('venta_id', $venta->id)->first();

            if ($saldoPendiente > 0.01) {
                if (!$request->cliente_id) {
                    DB::rollBack();
                    return back()->withErrors(['cliente_id' => 'El cliente es obligatorio cuando hay un saldo pendiente (venta a crédito).']);
                }

                if ($cuenta) {
                    $cuenta->update([
                        'cliente_id' => $request->cliente_id,
                        'saldo_pendiente' => $saldoPendiente,
                    ]);
                } else {
                    CuentasPorCobrar::create([
                        'venta_id' => $venta->id,
                        'cliente_id' => $request->cliente_id,
                        'fecha' => now(),
                        'saldo_pendiente' => $saldoPendiente,
                    ]);
                }
            } elseif ($cuenta) {
                $cuenta->delete();
            }

            DB::commit();
            return redirect()->route('ventas.index')->with('success', 'Venta actualizada correctamente');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error al actualizar venta: ' . $e->getMessage());
            return back()->withErrors(['error' => 'Hubo un problema al actualizar la venta: ' . $e->getMessage()]);
        }
    }

    private function generarNumeroComprobante()
    {
        $ultimo = Venta::orderBy('id', 'desc')->first();
        $numero = $ultimo ? ((int)preg_replace('/[^0-9]/', '', $ultimo->numero_comprobante) + 1) : 1;
        return 'VENTA-' . str_pad($numero, 6, '0', STR_PAD_LEFT);
    }

    public function pdf($id)
    {
        $venta = Venta::with(['cliente.persona', 'tienda', 'comprobante', 'productos', 'ingresos'])->findOrFail($id);
        $pdf = Pdf::loadView('ventas.pdf', compact('venta'));
        return $pdf->download('venta_' . $venta->id . '.pdf');
    }

    public function destroy($id)
    {
        DB::beginTransaction();
        try {
            $venta = Venta::findOrFail($id);

            foreach ($venta->detalles as $detalle) {
                foreach ($detalle->tiendas as $tienda) {
                    $stock = Stock::where('producto_id', $detalle->producto_id)
                        ->where('tienda_id', $tienda->tienda_id)
                        ->first();
                    if ($stock) {
                        $stock->increment('cantidad', $tienda->cantidad);
                    }
                }
            }

            $venta->detalles()->delete();
            CuentasPorCobrar::where('venta_id', $venta->id)->delete();
            $venta->delete();

            DB::commit();
            return redirect()->route('ventas.index')->with('success', 'Venta eliminada correctamente');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error al eliminar venta: ' . $e->getMessage());
            return back()->with('error', 'Hubo un problema al eliminar la venta: ' . $e->getMessage());
        }
    }
}