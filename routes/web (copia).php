<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    CategoriaController,
    MarcaController,
    PresentacionController,
    ProductoController,
    StockController,
    StockMovimientoController,
    TiendaController,
    StockAjusteController,
    ProveedorController,
    ClienteController,
    CompraController,
    VentaController,
    DetalleCompraController,
    EgresoController,
    CuentasPorPagarController,
    CuentasPorCobrarController,
    AbonosCppController,
    AbonosCpcController,
    IngresoController,
    ArqueoController,
    GastoController,
    EmpleadoController,
    NominaController,
    HoraExtraController,
    SaldoController,
    PanelController,
    HomeController,
    LoginController,
    LogoutController,
    ProfileController,
    UserController,
    RoleController,
    CuentaBancariaController,
    MovimientoBancarioController,
    ConciliacionBancariaController,
    ReporteBancoController,
    DashboardFinancieroController,
    DashboardController,
};



// Panel principal
Route::get('/', [PanelController::class, 'index'])->name('panel');

// Autenticación
Route::get('/login', [LoginController::class, 'index'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::get('/logout', [LogoutController::class, 'logout'])->name('logout');

// Perfil de usuario
Route::get('/perfil', [ProfileController::class, 'index'])->name('profile');
Route::post('/profile/update-photo', [ProfileController::class, 'updatePhoto'])->name('profile.updatePhoto');

// Recursos generales
Route::resources([
    'categorias' => CategoriaController::class,
    'marcas' => MarcaController::class,
    //'presentaciones' => PresentacionController::class,
    'productos' => ProductoController::class,
    'stock' => StockController::class,
    'stock_movimientos' => StockMovimientoController::class,
    'tiendas' => TiendaController::class,
    'stock_ajustes' => StockAjusteController::class,
    'clientes' => ClienteController::class,
    'compras' => CompraController::class,
    'ventas' => VentaController::class,
    'roles' => RoleController::class,
    'user' => UserController::class, // <-- Recurso de usuarios corregido aquí
    'cuentaspc' => CuentasPorCobrarController::class,
    'empleados' => EmpleadoController::class,
    'saldos' => SaldoController::class,
]);

Route::get('/stock/ajuste/form', [StockController::class, 'formAjuste'])->name('stock.ajuste.form');

Route::patch('/empleados/{empleado}/inhabilitar', [EmpleadoController::class, 'inhabilitar'])->name('empleados.inhabilitar');
Route::patch('/empleados/{empleado}/rehabilitar', [EmpleadoController::class, 'rehabilitar'])->name('empleados.rehabilitar');

Route::resource('empleados', EmpleadoController::class);


Route::resource('presentaciones', PresentacionController::class)
    ->parameters(['presentaciones' => 'presentacion']);


Route::resource('proveedores', ProveedorController::class)
    ->parameters(['proveedores' => 'proveedor']);


// PDF y abonos
Route::get('compras/{compra}/pdf', [CompraController::class, 'pdf'])->name('compras.pdf');
Route::get('ventas/{venta}/pdf', [VentaController::class, 'pdf'])->name('ventas.pdf');
Route::post('ventas/{venta}/abonar', [VentaController::class, 'abonar'])->name('ventas.abonar');

// Abonos a cuentas
Route::resource('abonoscpp', AbonosCppController::class)->only(['index', 'store', 'show']);
Route::get('abonoscpp/create/{compra_id}', [AbonosCppController::class, 'create'])->name('abonoscpp.create');

Route::resource('abonoscpc', AbonosCpcController::class)->only(['index', 'store', 'show']);
Route::get('abonoscpc/create/{venta_id}', [AbonosCpcController::class, 'create'])->name('abonoscpc.create');
Route::get('abonoscpc/{id}', [AbonosCpcController::class, 'show'])->name('abonoscpc.show');

// Ingresos, egresos, arqueos y otros
Route::resource('ingresos', IngresoController::class)->only(['index', 'show', 'create', 'edit', 'store']);
Route::resource('egresos', EgresoController::class)->only(['index', 'create', 'show', 'edit', 'store']);
Route::resource('arqueos', ArqueoController::class)->only(['index', 'create', 'store']);
Route::post('/arqueos/calcular-ingresos', [ArqueoController::class, 'calcularIngresos'])->name('arqueos.ingresos');

Route::resource('gastos', GastoController::class)->only(['index', 'create', 'store']);
Route::resource('nominas', NominaController::class)->only(['index', 'create', 'store']);
Route::post('/nominas/tienda-empleado', [NominaController::class, 'getTiendaEmpleado'])->name('nominas.tienda-empleado');
Route::resource('horas_extras', HoraExtraController::class)->only(['index', 'create', 'store']);

// Cuentas por pagar y saldo
Route::get('/cuentaspp', [CuentasPorPagarController::class, 'index'])->name('cuentaspp.index');
Route::get('/saldo', [SaldoController::class, 'index'])->name('saldo');

// Cambiar estado de tienda
Route::post('/tiendas/{tienda}/estado', [TiendaController::class, 'cambiarEstado'])->name('tiendas.estado');

// Bancos
Route::resource('cuentas_bancarias', CuentaBancariaController::class);
Route::resource('movimientos_bancarios', MovimientoBancarioController::class);
Route::resource('conciliaciones_bancarias', ConciliacionBancariaController::class);
//Route::resource('conciliaciones', ConciliacionBancariaController::class)->except(['edit', 'update', 'show']);
Route::get('conciliaciones/pdf', [ConciliacionBancariaController::class, 'exportPdf'])->name('conciliaciones.pdf');
Route::get('conciliaciones/excel', [ConciliacionBancariaController::class, 'exportExcel'])->name('conciliaciones.excel');
Route::get('conciliaciones/exportar', [ConciliacionBancariaController::class, 'export'])->name('conciliaciones.export');
Route::resource('conciliaciones', ConciliacionBancariaController::class);

// Reportes
Route::get('reportes/bancos/pdf', [ReporteBancoController::class, 'exportarPDF'])->name('reportes.bancos.pdf');
Route::get('reportes/bancos/excel', [ReporteBancoController::class, 'exportarExcel'])->name('reportes.bancos.excel');
Route::get('/reportes/banco', [ReporteBancoController::class, 'index'])->name('reportes.banco.index');
Route::get('/reportes/banco/pdf', [ReporteBancoController::class, 'exportarPdf'])->name('reportes.banco.pdf');
Route::get('/reportes/banco/excel', [ReporteBancoController::class, 'exportarExcel'])->name('reportes.banco.excel');
Route::delete('movimientos-bancarios/{movimiento}', [MovimientoBancarioController::class, 'destroy'])->name('movimientos_bancarios.destroy');


Route::get('/dashboard-financiero', [App\Http\Controllers\DashboardFinancieroController::class, 'index'])->name('dashboard.financiero');
Route::get('/dashboard/financiero', [DashboardController::class, 'financiero'])->name('dashboard.financiero');


Route::get('/reportes/bancos/filtrado', [ReporteBancoController::class, 'filtrado'])->name('reportes.bancos.filtrado');
Route::get('/reportes/bancos/pdf', [ReporteBancoController::class, 'exportarPDF'])->name('reportes.bancos.pdf');
Route::get('/reportes/bancos/excel', [ReporteBancoController::class, 'exportarExcel'])->name('reportes.bancos.excel');


// Páginas de error
Route::view('/401', 'pages.401');
Route::view('/404', 'pages.404');
Route::view('/500', 'pages.500');
