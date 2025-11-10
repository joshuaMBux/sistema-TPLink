<?php
// Marcar migraciones como ejecutadas
try {
    $pdo = new PDO('sqlite:database/database.sqlite');
    
    $migrations = [
        '2025_07_13_042428_create_file_uploads_table',
        '2025_07_13_042501_create_audit_logs_table',
        '2025_07_13_042522_create_roles_permissions_system',
        '2025_07_13_042603_create_report_templates_table',
        '2025_07_13_042640_create_backup_system_tables'
    ];
    
    // Obtener el último batch
    $stmt = $pdo->query('SELECT MAX(batch) as max_batch FROM migrations');
    $result = $stmt->fetch();
    $nextBatch = ($result['max_batch'] ?? 0) + 1;
    
    foreach($migrations as $migration) {
        // Verificar si ya existe
        $stmt = $pdo->prepare('SELECT * FROM migrations WHERE migration = ?');
        $stmt->execute([$migration]);
        
        if (!$stmt->fetch()) {
            $stmt = $pdo->prepare('INSERT INTO migrations (migration, batch) VALUES (?, ?)');
            $stmt->execute([$migration, $nextBatch]);
            echo "✅ Marcada como ejecutada: $migration\n";
        } else {
            echo "ℹ️ Ya existe: $migration\n";
        }
    }
    
    echo "\n✅ Todas las migraciones marcadas como ejecutadas\n";
    
} catch(Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}
