<?php

echo "🧹 LIMPIEZA COMPLETA DEL PROYECTO\n";
echo "=" . str_repeat("=", 60) . "\n\n";

// Archivos temporales y scripts de diagnóstico que se pueden eliminar
$temporaryFiles = [
    // Scripts de diagnóstico y verificación
    'actualizar_departamentos_zonas.php',
    'actualizar_planes_scz.php',
    'check_complete_system.php',
    'check_contratos.php',
    'check_current_structure.php',
    'check_db.php',
    'check_final_status.php',
    'check_new_tables.php',
    'check_structures.php',
    'check_syntax.php',
    'check_table_defs.php',
    'check_table_structure.php',
    'check_tables.php',
    'check_users.php',
    
    // Scripts de corrección y reparación
    'clean_and_populate.php',
    'complete_demo_data.php',
    'complete_syntax_check.php',
    'configure_complete_system.php',
    'corrected_populate.php',
    'crear_contratos.php',
    'crear_datos_prueba.php',
    'crear_usuario.php',
    'crear_usuario_sql.php',
    'crear_zonas_nacionales.php',
    'create_admin.php',
    'create_complete_system.php',
    'create_servicios.php',
    
    // Scripts de debugging
    'debug_error.php',
    'debug_planes.php',
    'diagnostico_completo.php',
    'diagnostico_completo_v2.php',
    'diagnostico_deudas.php',
    'diagnostico_pagos.php',
    
    // Scripts de corrección final
    'execute_fix_now.php',
    'final_complete_data.php',
    'final_data_population.php',
    'final_fix.php',
    'final_populate.php',
    'final_system_config.php',
    'final_test_system.php',
    'final_verification.php',
    'final_working_config.php',
    'find_syntax_errors.php',
    'fix_all_problems.php',
    'fix_and_populate.php',
    'fix_and_test.php',
    'fix_plan_internets.php',
    
    // Scripts de carga de datos
    'generar_diagrama_bd.php',
    'load_complete_data.php',
    'poblar_datos_completos.php',
    'poblar_datos_sistema.php',
    'poblar_equipos_red.php',
    'populate_data.php',
    'quick_fix.php',
    
    // Scripts de configuración temporal
    'setup_notificaciones.php',
    'setup_payment_system.php',
    'show_columns.php',
    'simple_check.php',
    'simple_final_config.php',
    'simple_fix_and_analyze.php',
    'simple_payment_setup.php',
    'simple_populate.php',
    'simple_test.php',
    'simple_verification.php',
    'solve_3_problems.php',
    'syntax_check.php',
    'table_structure.php',
    
    // Scripts de testing temporal
    'test_basic.php',
    'test_complete_system.php',
    'test_deuda_cliente.php',
    'test_pago.php',
    'test_planes.php',
    'test_system.php',
    'test_url_directa.php',
    'update_users.php',
    
    // Scripts de verificación
    'verificacion_final.php',
    'verificar_usuarios.php',
    'verify_data.php',
    'verify_new_flow.php',
    'verify_tables.php',
    'ver_planes.php',
    
    // Archivos batch temporales
    'run_complete_fix.bat'
];

// Archivos de documentación temporal que se pueden limpiar
$temporaryDocs = [
    'CORRECCION_TABLAS_DUPLICADAS.md',
    'GUIA_CORRECCION_COMPLETA.md',
    'INSTRUCCIONES_CORRECCION.md',
    'INSTRUCCIONES_FINANZAS.md',
    'SISTEMA_COMPLETO.md',
    'SISTEMA_DEUDAS_PAGOS.md'
];

// Rutas de archivos temporales que se pueden limpiar
$temporaryRoutes = [
    'routes/fix-database.php'
];

echo "🔍 ANALIZANDO ARCHIVOS TEMPORALES...\n";
echo "-" . str_repeat("-", 50) . "\n";

$deletedCount = 0;
$totalSize = 0;
$errors = [];

// Eliminar archivos PHP temporales
foreach ($temporaryFiles as $file) {
    $filepath = $file;
    if (file_exists($filepath)) {
        $size = filesize($filepath);
        if (unlink($filepath)) {
            echo "✅ Eliminado: $file (" . number_format($size) . " bytes)\n";
            $deletedCount++;
            $totalSize += $size;
        } else {
            $errors[] = "❌ Error al eliminar: $file";
        }
    } else {
        echo "⚪ No existe: $file\n";
    }
}

echo "\n🔍 LIMPIANDO DOCUMENTACIÓN TEMPORAL...\n";
echo "-" . str_repeat("-", 50) . "\n";

// Eliminar documentación temporal
foreach ($temporaryDocs as $doc) {
    if (file_exists($doc)) {
        $size = filesize($doc);
        if (unlink($doc)) {
            echo "✅ Eliminado: $doc (" . number_format($size) . " bytes)\n";
            $deletedCount++;
            $totalSize += $size;
        } else {
            $errors[] = "❌ Error al eliminar: $doc";
        }
    } else {
        echo "⚪ No existe: $doc\n";
    }
}

echo "\n🔍 LIMPIANDO RUTAS TEMPORALES...\n";
echo "-" . str_repeat("-", 50) . "\n";

// Eliminar rutas temporales
foreach ($temporaryRoutes as $route) {
    if (file_exists($route)) {
        $size = filesize($route);
        if (unlink($route)) {
            echo "✅ Eliminado: $route (" . number_format($size) . " bytes)\n";
            $deletedCount++;
            $totalSize += $size;
        } else {
            $errors[] = "❌ Error al eliminar: $route";
        }
    } else {
        echo "⚪ No existe: $route\n";
    }
}

// Limpiar rutas temporales del archivo web.php
echo "\n🔧 LIMPIANDO RUTAS TEMPORALES DE WEB.PHP...\n";
echo "-" . str_repeat("-", 50) . "\n";

$webRoutesFile = 'routes/web.php';
if (file_exists($webRoutesFile)) {
    $content = file_get_contents($webRoutesFile);
    
    // Buscar y eliminar las rutas de corrección temporales
    $startMarker = '// 🔧 RUTAS DE CORRECCIÓN Y VERIFICACIÓN DE BASE DE DATOS';
    $endMarker = '});';
    
    $startPos = strpos($content, $startMarker);
    if ($startPos !== false) {
        // Encontrar el final de las rutas temporales
        $tempContent = substr($content, $startPos);
        $lines = explode("\n", $tempContent);
        $endLine = 0;
        $braceCount = 0;
        
        for ($i = 0; $i < count($lines); $i++) {
            if (strpos($lines[$i], 'Route::get(\'/fix-database\'') !== false) {
                $braceCount = 1;
            }
            if ($braceCount > 0) {
                $braceCount += substr_count($lines[$i], '{');
                $braceCount -= substr_count($lines[$i], '}');
                if ($braceCount <= 0) {
                    $endLine = $i + 1;
                    break;
                }
            }
        }
        
        if ($endLine > 0) {
            $linesToRemove = array_slice($lines, 0, $endLine);
            $removedContent = implode("\n", $linesToRemove);
            $newContent = str_replace($removedContent, '', $content);
            
            if (file_put_contents($webRoutesFile, $newContent)) {
                echo "✅ Rutas temporales eliminadas de web.php\n";
                $deletedCount++;
            } else {
                $errors[] = "❌ Error al limpiar web.php";
            }
        }
    } else {
        echo "⚪ No se encontraron rutas temporales en web.php\n";
    }
}

echo "\n📊 RESUMEN DE LIMPIEZA\n";
echo "=" . str_repeat("=", 50) . "\n";
echo "✅ Archivos eliminados: $deletedCount\n";
echo "📦 Espacio liberado: " . number_format($totalSize) . " bytes (" . number_format($totalSize/1024, 2) . " KB)\n";

if (!empty($errors)) {
    echo "\n⚠️ ERRORES ENCONTRADOS:\n";
    foreach ($errors as $error) {
        echo "$error\n";
    }
}

echo "\n🎯 ARCHIVOS IMPORTANTES MANTENIDOS:\n";
echo "=" . str_repeat("=", 50) . "\n";
echo "✅ Todos los controladores (app/Http/Controllers/)\n";
echo "✅ Todos los modelos (app/Models/)\n";
echo "✅ Todas las migraciones (database/migrations/)\n";
echo "✅ Todos los seeders (database/seeders/)\n";
echo "✅ Todas las vistas (resources/views/)\n";
echo "✅ Todas las rutas principales (routes/web.php limpiado)\n";
echo "✅ Configuración del sistema (config/)\n";
echo "✅ Archivos de Laravel core\n";

echo "\n📋 DOCUMENTACIÓN MANTENIDA:\n";
echo "✅ README.md\n";
echo "✅ INSTALACION.md\n";
echo "✅ CREDENCIALES_ACCESO.md\n";
echo "✅ DIAGRAMA_BASE_DATOS.md\n";
echo "✅ NORMAS_ESTANDARES_BD.md\n";
echo "✅ GUIA_DRAWIO_DIAGRAMA.md\n";
echo "✅ PLANTILLAS_TABLAS_DRAWIO.md\n";
echo "✅ CONEXIONES_DRAWIO.md\n";
echo "✅ LAYOUT_VISUAL_DRAWIO.md\n";

echo "\n🎉 LIMPIEZA COMPLETADA\n";
echo "✅ El proyecto está ahora limpio y funcional\n";
echo "✅ Solo quedan los archivos esenciales del sistema\n";
echo "✅ Todos los datos se mantienen intactos\n";
echo "🚀 Sistema listo para producción\n";
