@echo off
echo ================================================
echo 🔧 REORGANIZACION DE ESTRUCTURA DEL PROYECTO
echo ================================================
echo.

echo 📍 Directorio actual: %CD%
echo.

echo 🔍 Verificando estructura actual...
dir /b

echo.
echo 💡 PROBLEMA DETECTADO:
echo    Tienes carpetas duplicadas "tavo\tavo\"
echo    Esto causa confusion en VS Code
echo.

echo 🔧 SOLUCION RECOMENDADA:
echo    1. Renombrar carpeta interna "tavo" a "proyecto-isp"
echo    2. O mover todo el contenido un nivel arriba
echo.

echo ⚠️  ANTES DE CONTINUAR:
echo    1. Cierra VS Code completamente
echo    2. Haz backup de tu proyecto
echo    3. Decide que estructura prefieres:
echo.
echo    OPCION A: c:\Users\pc\Documents\proyecto-isp\
echo    OPCION B: c:\Users\pc\Documents\tavo-isp\
echo.

pause

echo.
echo 🤔 Que prefieres hacer?
echo [1] Renombrar carpeta interna a "proyecto-isp"
echo [2] Mover todo a "tavo-isp" 
echo [3] Mantener estructura actual pero limpiar
echo [0] Cancelar
echo.

set /p choice="Elige opcion (0-3): "

if "%choice%"=="1" (
    echo.
    echo 🔄 Renombrando carpeta interna...
    cd /d "c:\Users\pc\Documents\tavo"
    if exist "tavo" (
        ren "tavo" "proyecto-isp"
        echo ✅ Renombrado: tavo -> proyecto-isp
        echo.
        echo 🎯 NUEVA ESTRUCTURA:
        echo    c:\Users\pc\Documents\tavo\proyecto-isp\
        echo.
        echo 📝 INSTRUCCIONES:
        echo    1. Abre VS Code
        echo    2. File -> Open Folder
        echo    3. Selecciona: c:\Users\pc\Documents\tavo\proyecto-isp
        echo.
    ) else (
        echo ❌ No se encontro carpeta "tavo" interna
    )
)

if "%choice%"=="2" (
    echo.
    echo 🔄 Moviendo proyecto completo...
    cd /d "c:\Users\pc\Documents"
    if exist "tavo\tavo" (
        move "tavo\tavo" "tavo-isp"
        rmdir "tavo" 2>nul
        echo ✅ Movido a: tavo-isp
        echo.
        echo 🎯 NUEVA ESTRUCTURA:
        echo    c:\Users\pc\Documents\tavo-isp\
        echo.
        echo 📝 INSTRUCCIONES:
        echo    1. Abre VS Code
        echo    2. File -> Open Folder  
        echo    3. Selecciona: c:\Users\pc\Documents\tavo-isp
        echo.
    ) else (
        echo ❌ No se encontro estructura esperada
    )
)

if "%choice%"=="3" (
    echo.
    echo ✅ Manteniendo estructura actual
    echo.
    echo 📝 INSTRUCCIONES PARA VS CODE:
    echo    1. Cierra todas las ventanas de VS Code
    echo    2. Abre VS Code
    echo    3. File -> Open Folder
    echo    4. Selecciona SOLO: c:\Users\pc\Documents\tavo\tavo
    echo    5. NO abras la carpeta padre "tavo"
    echo.
)

if "%choice%"=="0" (
    echo.
    echo ❌ Operacion cancelada
)

echo.
echo 🎉 PROCESO COMPLETADO
echo.
pause
