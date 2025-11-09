<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1) cuentas_por_pagar: agregar columnas necesarias si no existen
        if (Schema::hasTable('cuentas_por_pagar')) {
            Schema::table('cuentas_por_pagar', function (Blueprint $table) {
                if (!Schema::hasColumn('cuentas_por_pagar', 'compra_id')) {
                    $table->foreignId('compra_id')->nullable()->constrained('compras')->nullOnDelete()->after('id');
                }
                if (!Schema::hasColumn('cuentas_por_pagar', 'monto_total')) {
                    $table->decimal('monto_total', 15, 2)->default(0)->after('proveedor_id');
                }
                if (!Schema::hasColumn('cuentas_por_pagar', 'saldo_pendiente')) {
                    $table->decimal('saldo_pendiente', 15, 2)->default(0)->after('monto_total');
                }
            });
        } else {
            Log::warning('La tabla cuentas_por_pagar no existe — revisa migraciones.');
        }

        // 2) abonoscpp: asegurar columnas y flexibilidad en metodo_pago
        if (Schema::hasTable('abonoscpp')) {
            Schema::table('abonoscpp', function (Blueprint $table) {
                // agregar columna FK a cuenta bancaria si no existe
                if (!Schema::hasColumn('abonoscpp', 'cuenta_bancaria_id')) {
                    $table->foreignId('cuenta_bancaria_id')->nullable()->constrained('cuentas_bancarias')->nullOnDelete()->after('metodo_pago');
                }

                // cambiar metodo_pago a string si es ENUM u otro (sólo si existe y no es string)
                try {
                    // SQLite / MySQL diferencias: usamos modifier -> string unconditionally si no está string
                    if (Schema::hasColumn('abonoscpp', 'metodo_pago')) {
                        // Attempt to alter column safely (works on MySQL)
                        $table->string('metodo_pago', 50)->change();
                    } else {
                        $table->string('metodo_pago', 50)->after('fecha')->nullable(false);
                    }
                } catch (\Exception $e) {
                    // En algunos entornos change() puede fallar si no está instalado doctrine/dbal
                    Log::warning('No se pudo alterar abonoscpp.metodo_pago mediante change(): '.$e->getMessage());
                    Log::warning('Si la columna es ENUM, considera instalar doctrine/dbal o manualmente cambiarla a VARCHAR(50).');
                }
            });
        } else {
            Log::warning('La tabla abonoscpp no existe — revisa migraciones.');
        }

        // 3) detectar migración redundante: abonos_cuentas_por_pagar
        if (Schema::hasTable('abonos_cuentas_por_pagar')) {
            Log::info('Existe la tabla abonos_cuentas_por_pagar. Revisa si es redundante con abonoscpp.');
            // No la eliminamos automáticamente para no perder datos.
        }
    }

    public function down(): void
    {
        // No revertimos columnas automáticamente para evitar pérdida de datos.
        // Si quieres revertir, se debe crear una migración explícita.
    }
};
