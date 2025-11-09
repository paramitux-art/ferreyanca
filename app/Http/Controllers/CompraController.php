<?php

namespace App\Http\Controllers;

use App\Models\Compra;
use App\Models\Proveedor;
use App\Models\Producto;
use App\Models\Tienda;
use App\Models\Comprobante;
use App\Models\Stock;
use App\Models\StockMovimiento;
use App\Models\Egreso;
use App\Models\CuentasPorPagar;
use App\Models\AbonosCpp;
use App\Models\DetalleCompra;
use App\Models\CuentaBancaria;
use App\Models\MovimientoBancario;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Spatie\Permission\Middleware\PermissionMiddleware;

class CompraController extends Controller
{
    public function __construct()
    {
        $this->middleware(PermissionMiddleware::class . ':ver-compras|crear-compras|guardar-compras|ver-detalle-compras|editar-compras|actualizar-compras|eliminar-compras|generar-pdf-compras|pagar-saldo-compras')->only('index');
        $this->middleware(PermissionMiddleware::class . ':crear-compras')->only(['create']);
        $this->middleware(PermissionMiddleware::class . ':guardar-compras')->only(['store']);
        $this->middleware(PermissionMiddleware::class . ':ver-detalle-compras')->only(['show']);
        $this->middleware(PermissionMiddleware::class . ':editar-compras')->only(['edit']);
        $this->middleware(PermissionMiddleware::class . ':actualizar-compras')->only(['update']);
        $this->middleware(PermissionMiddleware::class . ':eliminar-compras')->only(['destroy']);
        $this->middleware(PermissionMiddleware::class . ':generar-pdf-compras')->only(['pdf']);
        $this->middleware(PermissionMiddleware::class . ':pagar-saldo-compras')->only(['pagarSaldo']);
    }

    public function index(Request $request)
    {
        $query = Compra::query();

        if ($request->filled('fecha_inicio')) {
            $query->whereDate('fecha_hora', '>=', $request->fecha_inicio);
        }
        if ($request->filled('fecha_fin')) {
            $query->whereDate('fecha_hora', '<=', $request->fecha_fin);
        }
        if ($request->filled('proveedor_id')) {
            $query->where('proveedor_id', $request->proveedor_id);
        }
        if ($request->filled('producto_id')) {
            $query->join('detalle_compras', 'compras.id', '=', 'detalle_compras.compra_id')
                  ->where('detalle_compras.producto_id', $request->producto_id);
        }

        $compras = $query->with([
            'proveedor.persona',
            'detalles.producto',
            'cuentasPorPagar.abonos'
        ])->get();

        $proveedores = Proveedor::all();
        $productos = Producto::all();
        $totalCompras = $compras->sum('total');

        $cuentas = [];
        foreach ($compras as $compra) {
            $cuentas[$compra->id] = $compra->cuentasPorPagar;
        }

        return view('compras.index', compact('compras', 'proveedores', 'productos', 'totalCompras', 'cuentas'));
    }

    public function create()
    {
        $proveedores = Proveedor::with('persona')->get();
        $comprobantes = Comprobante::all();
        $tiendas = Tienda::all();
        $productos = Producto::all();
        $cuentas = CuentaBancaria::all();

        return view('compras.create', compact('proveedores', 'comprobantes', 'tiendas', 'productos', 'cuentas'));
    }

    public function store(Request $request)
{
    // Normalizar tipo_pago
    $tipos_pago_validos = ['efectivo', 'credito', 'yapy', 'ach', 'deposito_efectivo'];

    if ($request->filled('tipo_pago')) {
        $tipo_pago = strtolower(trim($request->tipo_pago));
        $tipo_pago = str_replace([' ', 'é', 'É'], ['_', 'e', 'E'], $tipo_pago);

        if (!in_array($tipo_pago, $tipos_pago_validos)) {
            return back()->withErrors(['tipo_pago' => 'Tipo de pago no válido'])->withInput();
        }

        $request->merge(['tipo_pago' => $tipo_pago]);
    }

    // Validación
    $request->validate([
        'proveedor_id' => 'required|exists:proveedores,id',
        'fecha_hora' => 'required|date',
        'numero_comprobante' => 'required|string|max:50',
        'tipo_pago' => 'required|in:' . implode(',', $tipos_pago_validos),
        'tienda_id' => 'required|exists:tiendas,id',
        'productos' => 'required|array|min:1',
        'productos.*.producto_id' => 'required|exists:productos,id',
        'productos.*.cantidad' => 'required|numeric|min:1',
        'productos.*.precio' => 'required|numeric|min:0',
        'total' => 'required|numeric|min:0',
        'monto_pagado' => 'nullable|numeric|min:0',
        'cuenta_bancaria_id' => 'nullable|exists:cuentas_bancarias,id',
    ]);

    DB::beginTransaction();

    try {
        // Crear la compra
        $compra = Compra::create([
            'proveedor_id' => $request->proveedor_id,
            'fecha_hora' => $request->fecha_hora,
            'numero_comprobante' => $request->numero_comprobante,
            'tipo_pago' => $request->tipo_pago,
            'tienda_id' => $request->tienda_id,
            'impuesto' => $request->impuesto ?? 0,
            'total' => $request->total,
        ]);

        // Guardar detalles y actualizar stock
        foreach ($request->productos as $producto) {
            $compra->detalles()->create([
                'producto_id' => $producto['producto_id'],
                'cantidad' => $producto['cantidad'],
                'precio' => $producto['precio'],
            ]);

            $stock = Stock::firstOrNew([
                'producto_id' => $producto['producto_id'],
                'tienda_id' => $request->tienda_id,
            ]);

            $stock->cantidad = ($stock->cantidad ?? 0) + $producto['cantidad'];
            $stock->precio_venta = $producto['precio'] * 1.825;
            $stock->save();

            StockMovimiento::create([
                'producto_id' => $producto['producto_id'],
                'tienda_id' => $request->tienda_id,
                'tipo' => 'entrada',
                'cantidad' => $producto['cantidad'],
                'precio' => $producto['precio'],
                'descripcion' => 'Compra registrada',
            ]);
        }

        // Manejo de pagos y cuentas por pagar
        $montoPagado = floatval($request->monto_pagado ?? 0);

        // Calcular total real con impuesto
        $totalReal = round(($compra->total ?? 0) + ($compra->impuesto ?? 0), 2);

        // Crear cuenta por pagar si hay saldo pendiente
        $cuentaPorPagar = null;
        if ($totalReal > $montoPagado) {
            $cuentaPorPagar = CuentasPorPagar::create([
                'compra_id' => $compra->id,
                'proveedor_id' => $compra->proveedor_id,
                'monto_total' => $totalReal,
                'saldo_pendiente' => $totalReal,
            ]);
        }

        // Registrar pago/egreso si hubo monto pagado
        if ($montoPagado > 0) {
            $fechaEgreso = $request->fecha_hora ?? now();
            $egreso = Egreso::create([
                'fecha' => \Carbon\Carbon::parse($fechaEgreso)->format('Y-m-d'),
                'tipo' => $cuentaPorPagar ? 'abono_compra' : 'pago_compra',
                'concepto' => ($cuentaPorPagar ? 'Abono a Compra #' : 'Pago por Compra #') . $compra->id,
                'monto' => $montoPagado,
                'compra_id' => $compra->id,
            ]);

            // Registrar abono si existe cuenta por pagar
            if ($cuentaPorPagar) {
                $abono = AbonosCpp::create([
                    'cuenta_por_pagar_id' => $cuentaPorPagar->id,
                    'fecha' => now(),
                    'monto' => $montoPagado,
                    'metodo_pago' => $request->tipo_pago,
                    'cuenta_bancaria_id' => $request->cuenta_bancaria_id ?? null,
                    'notas' => 'Pago inicial al registrar compra'
                ]);

                // Actualizar saldo pendiente usando accesor
                $cuentaPorPagar->saldo_pendiente = $cuentaPorPagar->saldo_actual;
                $cuentaPorPagar->save();
            }

            // Si pago bancario, actualizar cuenta bancaria y registrar movimiento
            if (in_array($request->tipo_pago, ['ach', 'yapy', 'deposito_efectivo']) && $request->cuenta_bancaria_id) {
                $cuenta = CuentaBancaria::find($request->cuenta_bancaria_id);
                if ($cuenta) {
                    $cuenta->decrement('saldo_actual', $montoPagado);

                    $tipoPagoLower = strtolower($request->tipo_pago);
                    if ($tipoPagoLower === 'deposito_efectivo' && \Schema::hasColumn('cuentas_bancarias', 'saldo_efectivo')) {
                        $cuenta->decrement('saldo_efectivo', $montoPagado);
                    } elseif ($tipoPagoLower === 'ach' && \Schema::hasColumn('cuentas_bancarias', 'saldo_ach')) {
                        $cuenta->decrement('saldo_ach', $montoPagado);
                    } elseif ($tipoPagoLower === 'yapy' && \Schema::hasColumn('cuentas_bancarias', 'saldo_yappy')) {
                        $cuenta->decrement('saldo_yappy', $montoPagado);
                    }

                    MovimientoBancario::create([
                        'cuenta_bancaria_id' => $cuenta->id,
                        'fecha' => now(),
                        'tipo' => 'egreso',
                        'monto' => $montoPagado,
                        'descripcion' => ($cuentaPorPagar ? "Abono a cuenta por pagar de compra #{$compra->id}" : "Pago de compra #{$compra->id}"),
                    ]);
                }
            }
        }

        DB::commit();
        return redirect()->route('compras.index')->with('success', 'Compra registrada correctamente.');
    } catch (\Exception $e) {
        DB::rollBack();
        \Log::error('Error guardando compra: '.$e->getMessage());
        return back()->with('error', 'Error: ' . $e->getMessage())->withInput();
    }
}




public function show($id)
{
    $compra = Compra::with([
        'detalles.producto',
        'proveedor.persona',
        'cuentasPorPagar.abonos',
        'egresos'
    ])->findOrFail($id);

    // Calcular monto pagado correctamente
    $montoPagado = 0;

    // Sumar todos los abonos de todas las cuentas por pagar
    if ($compra->cuentasPorPagar && $compra->cuentasPorPagar->isNotEmpty()) {
        $montoPagado += $compra->cuentasPorPagar
            ->flatMap(fn($cuenta) => $cuenta->abonos ?? collect())
            ->sum('monto');
    }

    // Sumar egresos asociados directamente a la compra
    if ($compra->egresos && $compra->egresos->isNotEmpty()) {
        $montoPagado += $compra->egresos->sum('monto');
    }

    // Calcular saldo pendiente total: total con impuesto menos monto pagado
    $totalReal = round(($compra->total ?? 0) + ($compra->impuesto ?? 0), 2);
    $saldoPendienteTotal = max(0, $totalReal - $montoPagado);

    return view('compras.show', compact('compra', 'montoPagado', 'saldoPendienteTotal'));
}




    public function edit($id)
    {
        $compra = Compra::with('detalles.producto')->findOrFail($id);
        $proveedores = Proveedor::with('persona')->get();
        $tiendas = Tienda::all();
        $productos = Producto::all();
        $cuentas = CuentaBancaria::all();
        return view('compras.edit', compact('compra', 'proveedores', 'tiendas', 'productos', 'cuentas'));
    }

    public function update(Request $request, $id)
    {
        $compra = Compra::findOrFail($id);

        if ($request->filled('tipo_pago')) {
            $request->merge(['tipo_pago' => strtolower(str_replace(' ', '_', $request->tipo_pago))]);
        }

        $request->validate([
            'proveedor_id' => 'required|exists:proveedores,id',
            'fecha_hora' => 'required|date',
            'numero_comprobante' => 'required|string|max:50',
            'tipo_pago' => 'required|in:deposito_efectivo,yapy,ach,credito',
            'tienda_id' => 'required|exists:tiendas,id',
            'productos' => 'required|array|min:1',
            'productos.*.producto_id' => 'required|exists:productos,id',
            'productos.*.cantidad' => 'required|numeric|min:1',
            'productos.*.precio' => 'required|numeric|min:0',
            'total' => 'required|numeric|min:0',
        ]);

        DB::beginTransaction();
        try {
            // Revertir stock anterior
            $this->revertirStock($compra);

            // Actualizar datos principales
            $compra->update([
                'proveedor_id' => $request->proveedor_id,
                'fecha_hora' => $request->fecha_hora,
                'numero_comprobante' => $request->numero_comprobante,
                'tipo_pago' => $request->tipo_pago,
                'tienda_id' => $request->tienda_id,
                'total' => $request->total,
            ]);

            // Eliminar detalles antiguos
            $compra->detalles()->delete();

            // Crear detalles nuevos y actualizar stock
            foreach ($request->productos as $producto) {
                $compra->detalles()->create([
                    'producto_id' => $producto['producto_id'],
                    'cantidad' => $producto['cantidad'],
                    'precio' => $producto['precio'],
                ]);

                $this->actualizarStock($producto['producto_id'], $request->tienda_id, $producto['cantidad'], $producto['precio']);
            }

            DB::commit();
            return redirect()->route('compras.index')->with('success', 'Compra actualizada correctamente.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        $compra = Compra::findOrFail($id);

        DB::beginTransaction();
        try {
            $this->revertirStock($compra);
            $compra->detalles()->delete();
            $compra->delete();
            DB::commit();
            return redirect()->route('compras.index')->with('success', 'Compra eliminada correctamente.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error: ' . $e->getMessage());
        }
    }

    public function pdf($id)
    {
        $compra = Compra::with(['detalles.producto', 'proveedor.persona'])->findOrFail($id);
        $pdf = Pdf::loadView('compras.pdf', compact('compra'));
        return $pdf->stream("compra_{$compra->id}.pdf");
    }

    protected function actualizarStock($productoId, $tiendaId, $cantidad, $precio)
    {
        $stock = Stock::firstOrNew([
            'producto_id' => $productoId,
            'tienda_id' => $tiendaId,
        ]);

        $stock->cantidad = ($stock->cantidad ?? 0) + $cantidad;
        $stock->precio_venta = $precio * 1.9;
        $stock->save();

        StockMovimiento::create([
            'producto_id' => $productoId,
            'tienda_id' => $tiendaId,
            'tipo' => 'entrada',
            'cantidad' => $cantidad,
            'precio' => $precio,
            'descripcion' => 'Compra actualizada',
        ]);
    }

    protected function revertirStock($compra)
    {
        foreach ($compra->detalles as $detalle) {
            $stock = Stock::where('producto_id', $detalle->producto_id)
                          ->where('tienda_id', $compra->tienda_id)
                          ->first();
            if ($stock) {
                $stock->cantidad -= $detalle->cantidad;
                $stock->save();

                StockMovimiento::create([
                    'producto_id' => $detalle->producto_id,
                    'tienda_id' => $compra->tienda_id,
                    'tipo' => 'salida',
                    'cantidad' => $detalle->cantidad,
                    'precio' => $detalle->precio,
                    'descripcion' => 'Reversión por actualización/eliminación de compra',
                ]);
            }
        }
    }
}
