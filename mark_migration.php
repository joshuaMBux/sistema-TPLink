<?php
// Marcar migración problemática como ejecutada
try {
    $pdo = new PDO('sqlite:database/database.sqlite');
    
    // Verificar si la migración ya está marcada
    $stmt = $pdo->prepare('SELECT * FROM migrations WHERE migration = ?');
    $stmt->execute(['2025_01_01_000000_fix_database_problems']);
    $exists = $stmt->fetch();
    
    if (!$exists) {
        // Marcar como ejecutada
        $stmt = $pdo->prepare('INSERT INTO migrations (migration, batch) VALUES (?, ?)');
        $stmt->execute(['2025_01_01_000000_fix_database_problems', 9]);
        echo "✅ Migración marcada como ejecutada\n";
    } else {
        echo "ℹ️ Migración ya estaba marcada como ejecutada\n";
    }
    
} catch(Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}
