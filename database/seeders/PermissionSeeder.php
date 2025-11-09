<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permisos = [
            
            //categorias
            'ver-categoria',
            'crear-categoria',
            'editar-categoria',
            'eliminar-categoria',

            //clientes
            'ver-cliente',
            'crear-cliente',
            'editar-cliente',
            'eliminar-cliente',

            //abonos cuentas por cobrar
            'ver-abonos',
            'crear-abonos',
            'ver-detalle-abono',

            //Abonos cuentas por pagar
            'ver-abonos-cpp',
            'crear-abonos-cpp',
            'ver-detalle-abono-cpp',

            //Arqueo de caja
            'ver-arqueos',
            'crear-arqueos',
            'calcular-arqueo',

            //compras
            'ver-compras',
            'crear-compras',
            'guardar-compras',
            'ver-detalle-compras',
            'editar-compras',
            'actualizar-compras',
            'eliminar-compras',
            'generar-pdf-compras',
            'pagar-saldo-compras',

            // Cuentas por Cobrar
            'ver-cuentas-cobrar',
            'crear-cuentas-cobrar',
            'guardar-cuentas-cobrar',
            'editar-cuentas-cobrar',
            'actualizar-cuentas-cobrar',
            'eliminar-cuentas-cobrar',
            'filtrar-cuentas-cobrar',
            'ver-detalle-cuenta-cobrar',

            // Cuentas por Pagar
            'ver-cuentas-pagar',
            'crear-cuentas-pagar',
            'guardar-cuentas-pagar',
            'editar-cuentas-pagar',
            'actualizar-cuentas-pagar',
            'eliminar-cuentas-pagar',
            'filtrar-cuentas-pagar',
            'ver-detalle-cuenta-pagar',
            'ver-abonos-cuenta-pagar',
            'crear-abonos-cuenta-pagar',
            'guardar-abonos-cuenta-pagar',

            // Detalles de Compra
            'ver-detalles-compra',
            'crear-detalles-compra',
            'guardar-detalles-compra',
            'editar-detalles-compra',
            'actualizar-detalles-compra',
            'eliminar-detalles-compra',
            'ver-detalle-compra',

            // Egresos
            'ver-egresos',
            'crear-egresos',
            'guardar-egresos',
            'editar-egresos',
            'actualizar-egresos',
            'eliminar-egresos',
            'ver-detalle-egreso',

            // Empleados
            'ver-empleados',
            'crear-empleados',
            'guardar-empleados',
            'editar-empleados',
            'actualizar-empleados',
            'eliminar-empleados',

            // Gastos
            'ver-gastos',
            'crear-gastos',
            'guardar-gastos',
            'editar-gastos',
            'actualizar-gastos',
            'eliminar-gastos',

            // Horas Extras
            'ver-horas-extras',
            'crear-horas-extras',
            'guardar-horas-extras',
            'editar-horas-extras',
            'actualizar-horas-extras',
            'eliminar-horas-extras',

            // Ingresos
            'ver-ingresos',
            'crear-ingresos',
            'guardar-ingresos',
            'editar-ingresos',
            'actualizar-ingresos',
            'eliminar-ingresos',

            // Marcas
            'ver-marcas',
            'crear-marcas',
            'guardar-marcas',
            'editar-marcas',
            'actualizar-marcas',
            'eliminar-marcas',

            // Nómina
            'ver-nominas',
            'crear-nominas',
            'guardar-nominas',
            'editar-nominas',
            'actualizar-nominas',
            'eliminar-nominas',

            // Presentaciones
            'ver-presentaciones',
            'crear-presentaciones',
            'guardar-presentaciones',
            'editar-presentaciones',
            'actualizar-presentaciones',
            'eliminar-presentaciones',

            // Productos
            'ver-productos',
            'crear-productos',
            'guardar-productos',
            'editar-productos',
            'actualizar-productos',
            'eliminar-productos',

            // Proveedores
            'ver-proveedores',
            'crear-proveedores',
            'guardar-proveedores',
            'editar-proveedores',
            'actualizar-proveedores',
            'eliminar-proveedores',

            // Saldos
            'ver-saldos',

            // Ajustes de Stock
            'ver-ajustes-stock',
            'crear-ajustes-stock',
            'editar-ajustes-stock',
            'eliminar-ajustes-stock',

            // Stock
            'ver-stock',
            'crear-stock',
            'editar-stock',
            'eliminar-stock',
            'ver-detalle-stock',
            'ajustar-stock',

            // Stock Movimientos
            'ver-movimientos-stock',
            'crear-movimiento-stock',
            'editar-movimiento-stock',
            'eliminar-movimiento-stock',
            'ver-detalle-movimiento-stock',

            // Tiendas
            'ver-tiendas',
            'crear-tienda',
            'editar-tienda',
            'eliminar-tienda',
            'cambiar-estado-tienda',

            // Ventas
            'ver-ventas',
            'crear-venta',
            'editar-venta',
            'eliminar-venta',
            'ver-venta',
            'generar-pdf-venta',

            // Roles
            'ver-role',
            'crear-role',
            'editar-role',
            'eliminar-role',

            // Usuarios
            'ver-user',
            'crear-user',
            'editar-user',
            'eliminar-user',
            

            // 📌 Nuevos permisos para Bancos
            'ver-cuentas-bancarias',
            'crear-cuentas-bancarias',
            'editar-cuentas-bancarias',
            'eliminar-cuentas-bancarias',

            'ver-movimientos-bancarios',
            'crear-movimientos-bancarios',
            'editar-movimientos-bancarios',
            'eliminar-movimientos-bancarios',

            'ver-conciliaciones-bancarias',
            'crear-conciliaciones-bancarias',
            'eliminar-conciliaciones-bancarias',
            'exportar-conciliaciones-bancarias',

            'exportar-reportes-bancos-pdf',
            'exportar-reportes-bancos-excel',
            'ver-dashboard-financiero',
        ];

        foreach ($permisos as $permiso) {
            Permission::firstOrCreate(['name' => $permiso, 'guard_name' => 'web']);
        }
    }
}
