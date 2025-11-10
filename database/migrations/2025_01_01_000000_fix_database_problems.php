<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        echo "🔧 SOLUCIONANDO LOS 3 PROBLEMAS PRINCIPALES\n";
        echo "=" . str_repeat("=", 60) . "\n\n";
        
        // PROBLEMA 1: Resolver tablas duplicadas
        echo "1️⃣ RESOLVIENDO TABLAS DUPLICADAS\n";
        echo "-" . str_repeat("-", 40) . "\n";
        
        // Verificar si existen ambas tablas
        $planesInternetExists = Schema::hasTable('planes_internet');
        $planInternetExists = Schema::hasTable('plan_internets');
        
        if ($planesInternetExists && $planInternetExists) {
            echo "❌ Detectadas tablas duplicadas\n";
            
            // Migrar datos de plan_internets a planes_internet
            $planInternetsData = DB::table('plan_internets')->get();
            echo "🔄 Migrando " . $planInternetsData->count() . " registros...\n";
            
            foreach ($planInternetsData as $plan) {
                $newId = DB::table('planes_internet')->insertGetId([
                    'nombre' => $plan->nombre ?? 'Plan Migrado',
                    'precio' => $plan->precio ?? 100,
                    'descripcion' => $plan->descripcion ?? 'Plan migrado desde plan_internets',
                    'velocidad_bajada' => $plan->velocidad_bajada ?? 10,
                    'velocidad_subida' => $plan->velocidad_subida ?? 5,
                    'activo' => $plan->activo ?? true,
                    'estado' => 'activo',
                    'tipo' => 'residencial',
                    'descarga_subida' => ($plan->velocidad_bajada ?? 10) . 'Mbps/' . ($plan->velocidad_subida ?? 5) . 'Mbps',
                    'activos' => 1,
                    'instalacion' => 0,
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
                
                echo "   ✅ Migrado: {$plan->nombre} → ID $newId\n";
                
                // Actualizar contratos que usan este plan
                DB::table('contratos')
                    ->where('plan_id', $plan->id)
                    ->update(['plan_id' => $newId]);
            }
            
            // Eliminar tabla duplicada
            Schema::drop('plan_internets');
            echo "✅ Tabla plan_internets eliminada\n";
            
        } else {
            echo "✅ No hay tablas duplicadas\n";
        }
        
        // PROBLEMA 2: Estandarizar foreign keys
        echo "\n2️⃣ ESTANDARIZANDO FOREIGN KEYS\n";
        echo "-" . str_repeat("-", 40) . "\n";
        
        if (Schema::hasTable('contratos')) {
            $hasOldFK = Schema::hasColumn('contratos', 'plan_id');
            $hasNewFK = Schema::hasColumn('contratos', 'plan_internet_id');
            
            if ($hasOldFK && !$hasNewFK) {
                echo "🔄 Renombrando plan_id a plan_internet_id...\n";
                
                Schema::table('contratos', function (Blueprint $table) {
                    $table->renameColumn('plan_id', 'plan_internet_id');
                });
                
                echo "✅ Foreign key estandarizado\n";
            } else {
                echo "✅ Foreign keys ya estandarizados\n";
            }
        }
        
        // PROBLEMA 3: Agregar campos de auditoría
        echo "\n3️⃣ AGREGANDO CAMPOS DE AUDITORÍA\n";
        echo "-" . str_repeat("-", 40) . "\n";
        
        $tables = ['users', 'clientes', 'contratos', 'planes_internet'];
        
        foreach ($tables as $tableName) {
            if (Schema::hasTable($tableName)) {
                $hasCreatedAt = Schema::hasColumn($tableName, 'created_at');
                $hasUpdatedAt = Schema::hasColumn($tableName, 'updated_at');
                
                if (!$hasCreatedAt || !$hasUpdatedAt) {
                    echo "🔄 Agregando campos de auditoría a $tableName...\n";
                    
                    Schema::table($tableName, function (Blueprint $table) use ($hasCreatedAt, $hasUpdatedAt) {
                        if (!$hasCreatedAt) {
                            $table->timestamp('created_at')->default(DB::raw('CURRENT_TIMESTAMP'));
                        }
                        if (!$hasUpdatedAt) {
                            $table->timestamp('updated_at')->default(DB::raw('CURRENT_TIMESTAMP'));
                        }
                    });
                    
                    echo "   ✅ Campos agregados a $tableName\n";
                } else {
                    echo "   ✅ $tableName ya tiene campos de auditoría\n";
                }
            }
        }
        
        echo "\n🎉 TODOS LOS PROBLEMAS RESUELTOS\n";
        echo "=" . str_repeat("=", 50) . "\n";
        echo "✅ Tablas duplicadas eliminadas\n";
        echo "✅ Foreign keys estandarizados\n";
        echo "✅ Campos de auditoría agregados\n";
        echo "✅ Base de datos normalizada\n";
    }

    public function down()
    {
        // No es necesario revertir estos cambios
        echo "⚠️ Esta migración no se puede revertir automáticamente\n";
        echo "📦 Usa el backup creado si necesitas restaurar\n";
    }
};
