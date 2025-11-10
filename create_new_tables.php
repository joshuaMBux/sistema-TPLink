<?php
// Crear las tablas directamente
try {
    $pdo = new PDO('sqlite:database/database.sqlite');
    
    echo "🔧 Creando tablas nuevas...\n\n";
    
    // 1. Tabla file_uploads (si no existe)
    $sql1 = "CREATE TABLE IF NOT EXISTS file_uploads (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        filename VARCHAR NOT NULL,
        stored_name VARCHAR NOT NULL,
        path VARCHAR NOT NULL,
        mime_type VARCHAR(100) NOT NULL,
        file_size BIGINT NOT NULL,
        hash VARCHAR(64) UNIQUE NOT NULL,
        category VARCHAR NOT NULL DEFAULT 'otro',
        uploadable_type VARCHAR NOT NULL,
        uploadable_id INTEGER NOT NULL,
        uploaded_by INTEGER NOT NULL,
        description TEXT,
        metadata TEXT,
        is_public BOOLEAN DEFAULT 0,
        is_verified BOOLEAN DEFAULT 0,
        verified_at DATETIME,
        verified_by INTEGER,
        expires_at DATETIME,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY(uploaded_by) REFERENCES users(id) ON DELETE CASCADE,
        FOREIGN KEY(verified_by) REFERENCES users(id) ON DELETE SET NULL
    );";
    $pdo->exec($sql1);
    echo "✅ Tabla file_uploads creada\n";
    
    // 2. Tabla audit_logs
    $sql2 = "CREATE TABLE IF NOT EXISTS audit_logs (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        action VARCHAR NOT NULL,
        auditable_type VARCHAR NOT NULL,
        auditable_id INTEGER NOT NULL,
        user_id INTEGER,
        user_email VARCHAR,
        ip_address VARCHAR(45) NOT NULL,
        user_agent VARCHAR(500),
        old_values TEXT,
        new_values TEXT,
        url VARCHAR(500),
        description TEXT,
        extra_data TEXT,
        risk_level VARCHAR DEFAULT 'low',
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE SET NULL
    );";
    $pdo->exec($sql2);
    echo "✅ Tabla audit_logs creada\n";
    
    // 3. Sistema de roles y permisos
    $sql3 = "CREATE TABLE IF NOT EXISTS roles (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        name VARCHAR UNIQUE NOT NULL,
        display_name VARCHAR NOT NULL,
        description TEXT,
        level INTEGER DEFAULT 1,
        is_system BOOLEAN DEFAULT 0,
        active BOOLEAN DEFAULT 1,
        restrictions TEXT,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
    );";
    $pdo->exec($sql3);
    echo "✅ Tabla roles creada\n";
    
    $sql4 = "CREATE TABLE IF NOT EXISTS permissions (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        name VARCHAR UNIQUE NOT NULL,
        display_name VARCHAR NOT NULL,
        description TEXT,
        module VARCHAR NOT NULL,
        action VARCHAR NOT NULL,
        is_dangerous BOOLEAN DEFAULT 0,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
    );";
    $pdo->exec($sql4);
    echo "✅ Tabla permissions creada\n";
    
    $sql5 = "CREATE TABLE IF NOT EXISTS role_permissions (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        role_id INTEGER NOT NULL,
        permission_id INTEGER NOT NULL,
        conditions TEXT,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY(role_id) REFERENCES roles(id) ON DELETE CASCADE,
        FOREIGN KEY(permission_id) REFERENCES permissions(id) ON DELETE CASCADE,
        UNIQUE(role_id, permission_id)
    );";
    $pdo->exec($sql5);
    echo "✅ Tabla role_permissions creada\n";
    
    $sql6 = "CREATE TABLE IF NOT EXISTS user_permissions (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        user_id INTEGER NOT NULL,
        permission_id INTEGER NOT NULL,
        type VARCHAR DEFAULT 'grant',
        conditions TEXT,
        expires_at DATETIME,
        granted_by INTEGER NOT NULL,
        reason TEXT,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE,
        FOREIGN KEY(permission_id) REFERENCES permissions(id) ON DELETE CASCADE,
        FOREIGN KEY(granted_by) REFERENCES users(id),
        UNIQUE(user_id, permission_id)
    );";
    $pdo->exec($sql6);
    echo "✅ Tabla user_permissions creada\n";
    
    // 4. Sistema de reportes
    $sql7 = "CREATE TABLE IF NOT EXISTS report_templates (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        name VARCHAR NOT NULL,
        slug VARCHAR UNIQUE NOT NULL,
        description TEXT,
        category VARCHAR NOT NULL,
        query_config TEXT NOT NULL,
        fields TEXT NOT NULL,
        filters TEXT,
        formatting TEXT,
        output_format VARCHAR DEFAULT 'pdf',
        sql_query TEXT,
        is_public BOOLEAN DEFAULT 0,
        is_scheduled BOOLEAN DEFAULT 0,
        schedule_frequency VARCHAR,
        schedule_config TEXT,
        created_by INTEGER NOT NULL,
        updated_by INTEGER,
        active BOOLEAN DEFAULT 1,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY(created_by) REFERENCES users(id),
        FOREIGN KEY(updated_by) REFERENCES users(id)
    );";
    $pdo->exec($sql7);
    echo "✅ Tabla report_templates creada\n";
    
    $sql8 = "CREATE TABLE IF NOT EXISTS dashboard_widgets (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        name VARCHAR NOT NULL,
        type VARCHAR NOT NULL,
        description TEXT,
        config TEXT NOT NULL,
        data_source TEXT NOT NULL,
        position_x INTEGER DEFAULT 0,
        position_y INTEGER DEFAULT 0,
        width INTEGER DEFAULT 1,
        height INTEGER DEFAULT 1,
        refresh_interval INTEGER DEFAULT 300,
        is_visible BOOLEAN DEFAULT 1,
        user_id INTEGER,
        role VARCHAR,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE
    );";
    $pdo->exec($sql8);
    echo "✅ Tabla dashboard_widgets creada\n";
    
    // 5. Sistema de backup
    $sql9 = "CREATE TABLE IF NOT EXISTS backup_configurations (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        name VARCHAR NOT NULL,
        description TEXT,
        type VARCHAR DEFAULT 'full',
        frequency VARCHAR DEFAULT 'daily',
        scheduled_time TIME,
        schedule_config TEXT,
        include_tables TEXT,
        exclude_tables TEXT,
        include_files BOOLEAN DEFAULT 0,
        storage_driver VARCHAR DEFAULT 'local',
        storage_config TEXT,
        compress BOOLEAN DEFAULT 1,
        retention_days INTEGER DEFAULT 30,
        max_backups INTEGER DEFAULT 10,
        active BOOLEAN DEFAULT 1,
        send_notifications BOOLEAN DEFAULT 1,
        notification_emails TEXT,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
    );";
    $pdo->exec($sql9);
    echo "✅ Tabla backup_configurations creada\n";
    
    $sql10 = "CREATE TABLE IF NOT EXISTS backup_history (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        backup_configuration_id INTEGER,
        filename VARCHAR NOT NULL,
        file_path VARCHAR NOT NULL,
        type VARCHAR NOT NULL,
        status VARCHAR DEFAULT 'running',
        file_size BIGINT,
        file_hash VARCHAR(64),
        started_at DATETIME NOT NULL,
        completed_at DATETIME,
        duration_seconds INTEGER,
        error_message TEXT,
        statistics TEXT,
        initiated_by INTEGER,
        is_verified BOOLEAN DEFAULT 0,
        verified_at DATETIME,
        expires_at DATETIME,
        is_restored BOOLEAN DEFAULT 0,
        last_accessed DATETIME,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY(backup_configuration_id) REFERENCES backup_configurations(id) ON DELETE SET NULL,
        FOREIGN KEY(initiated_by) REFERENCES users(id) ON DELETE SET NULL
    );";
    $pdo->exec($sql10);
    echo "✅ Tabla backup_history creada\n";
    
    $sql11 = "CREATE TABLE IF NOT EXISTS backup_restorations (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        backup_history_id INTEGER NOT NULL,
        status VARCHAR DEFAULT 'running',
        type VARCHAR NOT NULL,
        restore_options TEXT,
        started_at DATETIME NOT NULL,
        completed_at DATETIME,
        duration_seconds INTEGER,
        error_message TEXT,
        statistics TEXT,
        initiated_by INTEGER NOT NULL,
        reason TEXT,
        pre_restoration_snapshot TEXT,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY(backup_history_id) REFERENCES backup_history(id) ON DELETE CASCADE,
        FOREIGN KEY(initiated_by) REFERENCES users(id)
    );";
    $pdo->exec($sql11);
    echo "✅ Tabla backup_restorations creada\n";
    
    // Agregar campo role_id a users si no existe
    $stmt = $pdo->query("PRAGMA table_info(users)");
    $columns = $stmt->fetchAll();
    $hasRoleId = false;
    foreach($columns as $column) {
        if($column['name'] === 'role_id') {
            $hasRoleId = true;
            break;
        }
    }
    
    if(!$hasRoleId) {
        $pdo->exec("ALTER TABLE users ADD COLUMN role_id INTEGER REFERENCES roles(id) ON DELETE SET NULL");
        echo "✅ Campo role_id agregado a users\n";
    }
    
    echo "\n🎉 ¡TODAS LAS TABLAS CREADAS EXITOSAMENTE!\n";
    echo "📊 Se agregaron 11 nuevas tablas al sistema:\n";
    echo "   • system_logs\n";
    echo "   • file_uploads\n";
    echo "   • audit_logs\n";
    echo "   • roles\n";
    echo "   • permissions\n";
    echo "   • role_permissions\n";
    echo "   • user_permissions\n";
    echo "   • report_templates\n";
    echo "   • dashboard_widgets\n";
    echo "   • backup_configurations\n";
    echo "   • backup_history\n";
    echo "   • backup_restorations\n";
    
} catch(Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}
