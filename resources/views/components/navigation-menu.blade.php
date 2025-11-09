<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

<!-- Sidebar - Brand -->
<a class="sidebar-brand d-flex align-items-center justify-content-center" href="{{ route('panel') }}">
    <img class="img-profile rounded-circle w-25" src="{{ asset('images/logo-ferreyanca-gris.png') }}">
    <div class="sidebar-brand-text mx-3">Sistema Ferreyanca</div>
</a>

<!-- Divider -->
<hr class="sidebar-divider my-0">

<!-- Nav Item - Dashboard -->
<li class="nav-item active">
    <a class="nav-link" href="{{ route('panel') }}">
        <i class="fas fa-fw fa-tachometer-alt"></i>
        <span>Panel</span>
    </a>
</li>

<!-- Divider -->
<hr class="sidebar-divider">

<!-- Artículos -->
@canany(['ver-categoria', 'ver-marcas', 'ver-presentaciones'])
<li class="nav-item">
    <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
        <i class="fas fa-fw fa-cog"></i>
        <span>Artículos</span>
    </a>
    <div id="collapseOne" class="collapse" aria-labelledby="headingOne" data-parent="#accordionSidebar">
        <div class="bg-white py-2 collapse-inner rounded">
            <h6 class="collapse-header">Gestionar Productos:</h6>
            @can('ver-categoria')
            <a class="collapse-item" href="{{ route('categorias.index') }}">Categorías</a>
            @endcan
            @can('ver-marcas')
            <a class="collapse-item" href="{{ route('marcas.index') }}">Marcas</a>
            @endcan
            @can('ver-presentaciones')
            <a class="collapse-item" href="{{ route('presentaciones.index') }}">Presentaciones</a>
            @endcan
        </div>
    </div>
</li>
@endcanany

<!-- Inventario -->
@canany(['ver-tiendas', 'ver-productos', 'ver-stock', 'ver-movimientos-stock', 'ver-ajustes-stock'])
<li class="nav-item">
    <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseTwo" aria-expanded="true" aria-controls="collapseTwo">
        <i class="fas fa-fw fa-wrench"></i>
        <span>Inventario</span>
    </a>
    <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
        <div class="bg-white py-2 collapse-inner rounded">
            <h6 class="collapse-header">Gestionar Inventario:</h6>
            @can('ver-tiendas')
            <a class="collapse-item" href="{{ route('tiendas.index') }}">Tiendas</a>
            @endcan
            @can('ver-productos')
            <a class="collapse-item" href="{{ route('productos.index') }}">Productos</a>
            @endcan
            @can('ver-stock')
            <a class="collapse-item" href="{{ route('stock.index') }}">Stock</a>
            @endcan
            @can('ver-movimientos-stock')
            <a class="collapse-item" href="{{ route('stock_movimientos.index') }}">Movimientos de Inventario</a>
            @endcan
            @can('ver-ajustes-stock')
            <a class="collapse-item" href="{{ route('stock_ajustes.index') }}">Stock Ajuste</a>
            @endcan
        </div>
    </div>
</li>
@endcanany

<!-- Personas -->
@canany(['ver-proveedores', 'ver-cliente', 'ver-empleados'])
<li class="nav-item">
    <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseThree" aria-expanded="true" aria-controls="collapseThree">
        <i class="fas fa-fw fa-users"></i>
        <span>Personas</span>
    </a>
    <div id="collapseThree" class="collapse" aria-labelledby="headingThree" data-parent="#accordionSidebar">
        <div class="bg-white py-2 collapse-inner rounded">
            <h6 class="collapse-header">Gestionar Personas:</h6>
            @can('ver-proveedores')
            <a class="collapse-item" href="{{ route('proveedores.index') }}">Proveedores</a>
            @endcan
            @can('ver-cliente')
            <a class="collapse-item" href="{{ route('clientes.index') }}">Clientes</a>
            @endcan
            @can('ver-empleados')
            <a class="collapse-item" href="{{ route('empleados.index') }}">Empleados</a>
            @endcan
        </div>
    </div>
</li>
@endcanany

<!-- Movimientos -->
@canany(['ver-compras', 'ver-ventas', 'ver-ingresos', 'ver-egresos', 'ver-cuentas-pagar', 'ver-cuentas-cobrar', 'ver-abonos', 'ver-abonos-cpp', 'ver-saldos', 'ver-arqueos'])
<li class="nav-item">
    <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseFour" aria-expanded="true" aria-controls="collapseFour">
        <i class="fas fa-fw fa-exchange-alt"></i>
        <span>Movimientos</span>
    </a>
    <div id="collapseFour" class="collapse" aria-labelledby="headingFour" data-parent="#accordionSidebar">
        <div class="bg-white py-2 collapse-inner rounded">
            <h6 class="collapse-header">Gestionar Movimientos:</h6>
            @can('ver-compras')
            <a class="collapse-item" href="{{ route('compras.index') }}">Compras</a>
            @endcan
            @can('ver-ventas')
            <a class="collapse-item" href="{{ route('ventas.index') }}">Ventas</a>
            @endcan
            @can('crear-ventas')
            <a class="collapse-item" href="{{ route('ventas.create') }}">Crear Venta</a>
            @endcan
            @can('ver-ingresos')
            <a class="collapse-item" href="{{ route('ingresos.index') }}">Ingresos</a>
            @endcan
            @can('ver-egresos')
            <a class="collapse-item" href="{{ route('egresos.index') }}">Egresos</a>
            @endcan
            @can('ver-cuentas-pagar')
            <a class="collapse-item" href="{{ route('cuentaspp.index') }}">Cuentas por Pagar</a>
            @endcan
            @can('ver-cuentas-cobrar')
            <a class="collapse-item" href="{{ route('cuentaspc.index') }}">Cuentas por Cobrar</a>
            @endcan
            @can('ver-abonos')
            <a class="collapse-item" href="{{ route('abonoscpp.index') }}">Abonos Cuentas x Pagar</a>
            @endcan
            @can('ver-abonos-cpp')
            <a class="collapse-item" href="{{ route('abonoscpc.index') }}">Abonos Cuentas x Cobrar</a>
            @endcan
            @can('ver-saldos')
            <a class="collapse-item" href="{{ route('saldos.index') }}">Saldo</a>
            @endcan
            @can('ver-arqueos')
            <a class="collapse-item" href="{{ route('arqueos.index') }}">Arqueo de Caja</a>
            @endcan
        </div>
    </div>
</li>
@endcanany

<!-- Otros -->
@canany(['ver-nominas', 'ver-horas-extras', 'ver-usuarios', 'ver-roles'])
<hr class="sidebar-divider">
<div class="sidebar-heading">OTROS</div>

<!-- Usuarios -->
@can('ver-user')
<li class="nav-item">
    <a class="nav-link" href="{{ route('user.index') }}">
        <i class="fa-solid fa-user"></i>
        <span>Usuarios</span>
    </a>
</li>
@endcan

<!-- Roles -->
@can('ver-role')
<li class="nav-item">
    <a class="nav-link" href="{{ route('roles.index') }}">
        <i class="fa-solid fa-user-group"></i>
        <span>Roles</span>
    </a>
</li>
@endcan

<!-- Nomina -->
@can('ver-nominas')
<li class="nav-item">
    <a class="nav-link" href="{{ route('nominas.index') }}">
        <i class="fa-solid fa-user-group"></i>
        <span>Nomina</span>
    </a>
</li>
@endcan

<!-- Horas Extras -->
@can('ver-horas-extras')
<li class="nav-item">
    <a class="nav-link" href="{{ route('horas_extras.index') }}">
        <i class="fa-solid fa-user-group"></i>
        <span>Horas Extras</span>
    </a>
</li>
@endcan

@endcanany

<!-- Bancos -->
@canany(['ver-cuentas-bancarias', 'ver-movimientos-bancarios', 'ver-conciliaciones-bancarias'])
<li class="nav-item">
    <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseBancos"
        aria-expanded="true" aria-controls="collapseBancos">
        <i class="fas fa-university"></i>
        <span>Bancos</span>
    </a>
    <div id="collapseBancos" class="collapse" aria-labelledby="headingBancos" data-parent="#accordionSidebar">
        <div class="bg-white py-2 collapse-inner rounded">
            @can('ver-cuentas-bancarias')
            <a class="collapse-item" href="{{ route('cuentas_bancarias.index') }}">Cuentas Bancarias</a>
            @endcan
            @can('ver-movimientos-bancarios')
            <a class="collapse-item" href="{{ route('movimientos_bancarios.index') }}">Movimientos Bancarios</a>
            @endcan
            @can('ver-conciliaciones-bancarias')
            <a class="collapse-item" href="{{ route('conciliaciones_bancarias.index') }}">Conciliaciones</a>
            @endcan
            @can('exportar-reportes-bancos-pdf')
            <a class="collapse-item" href="{{ route('reportes.bancos.pdf') }}">Reporte PDF</a>
            @endcan
            @can('exportar-reportes-bancos-excel')
            <a class="collapse-item" href="{{ route('reportes.bancos.excel') }}">Reporte Excel</a>
            @endcan
            @can('ver-dashboard-financiero')
            <a class="collapse-item" href="{{ route('dashboard.financiero') }}">Dashboard Financiero</a>
            @endcan
        </div>
    </div>
</li>
@endcanany



<!-- Divider -->
<hr class="sidebar-divider d-none d-md-block">

</ul>
