<?php
echo "📊 REVISANDO TABLAS EN LA BASE DE DATOS...\n\n";

try {
    $pdo = new PDO('sqlite:database/database.sqlite');
    $result = $pdo->query('SELECT name FROM sqlite_master WHERE type="table" ORDER BY name');
    
    $tables = [];
    while($row = $result->fetch(PDO::FETCH_ASSOC)) {
        if($row['name'] !== 'sqlite_sequence') {
            $tables[] = $row['name'];
        }
    }
    
    echo "✅ TOTAL DE TABLAS: " . count($tables) . "\n\n";
    
    foreach($tables as $table) {
        echo "- $table\n";
    }
    
} catch(Exception $e) {
    echo "❌ Error: " . $e->getMessage();
}
