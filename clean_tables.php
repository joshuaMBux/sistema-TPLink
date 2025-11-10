<?php
// Limpiar tabla problemática
try {
    $pdo = new PDO('sqlite:database/database.sqlite');
    
    echo "🔧 Limpiando tablas problemáticas...\n";
    
    // Eliminar tablas que pueden existir parcialmente
    $tables = ['file_uploads', 'audit_logs', 'roles', 'permissions', 'role_permissions', 'user_permissions'];
    
    foreach($tables as $table) {
        $stmt = $pdo->query("SELECT name FROM sqlite_master WHERE type='table' AND name='$table'");
        if($stmt->fetch()) {
            $pdo->exec("DROP TABLE $table");
            echo "✅ Eliminada tabla: $table\n";
        }
    }
    
    echo "✅ Limpieza completada\n";
    
} catch(Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}
