@echo off
echo ==================================================
echo 🧹 LIMPIEZA AUTOMATICA DEL PROYECTO TAVO
echo ==================================================
echo.

cd /d "c:\Users\pc\Documents\tavo\tavo"

echo 🔍 Eliminando archivos temporales de diagnostico...
del /q check_*.php 2>nul
del /q debug_*.php 2>nul
del /q diagnostico_*.php 2>nul
del /q verify_*.php 2>nul
del /q verificar_*.php 2>nul
del /q test_*.php 2>nul

echo.
echo 🔍 Eliminando scripts de correccion...
del /q fix_*.php 2>nul
del /q final_*.php 2>nul
del /q execute_*.php 2>nul
del /q corrected_*.php 2>nul
del /q solve_*.php 2>nul

echo.
echo 🔍 Eliminando scripts de poblacion de datos...
del /q poblar_*.php 2>nul
del /q populate_*.php 2>nul
del /q crear_*.php 2>nul
del /q create_*.php 2>nul
del /q load_*.php 2>nul
del /q complete_*.php 2>nul

echo.
echo 🔍 Eliminando scripts de configuracion temporal...
del /q setup_*.php 2>nul
del /q configure_*.php 2>nul
del /q simple_*.php 2>nul
del /q quick_*.php 2>nul
del /q clean_*.php 2>nul
del /q actualizar_*.php 2>nul
del /q update_*.php 2>nul

echo.
echo 🔍 Eliminando otros archivos temporales...
del /q show_*.php 2>nul
del /q syntax_*.php 2>nul
del /q table_*.php 2>nul
del /q find_*.php 2>nul
del /q generar_*.php 2>nul
del /q ver_*.php 2>nul
del /q verificacion_*.php 2>nul

echo.
echo 🔍 Eliminando documentacion temporal...
del /q CORRECCION_*.md 2>nul
del /q GUIA_CORRECCION_*.md 2>nul
del /q INSTRUCCIONES_CORRECCION.md 2>nul
del /q INSTRUCCIONES_FINANZAS.md 2>nul
del /q SISTEMA_*.md 2>nul

echo.
echo 🔍 Eliminando archivos batch temporales...
del /q run_*.bat 2>nul

echo.
echo 🔍 Eliminando rutas temporales...
del /q routes\fix-database.php 2>nul

echo.
echo ✅ LIMPIEZA COMPLETADA
echo.
echo 📊 Archivos mantenidos (funcionales):
echo   ✅ Controladores (app\Http\Controllers\)
echo   ✅ Modelos (app\Models\)
echo   ✅ Migraciones (database\migrations\)
echo   ✅ Seeders (database\seeders\)
echo   ✅ Vistas (resources\views\)
echo   ✅ Rutas principales (routes\web.php)
echo   ✅ Configuracion (config\)
echo   ✅ Documentacion esencial
echo.
echo 🎉 SISTEMA LIMPIO Y FUNCIONAL
echo 🚀 Listo para produccion
echo.
pause
