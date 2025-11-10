# Instrucciones de Configuración - Sistema TPLink Bolivia

## Configuración Inicial

### 1. Configurar Base de Datos
```bash
# Crear la base de datos SQLite
touch database/database.sqlite
```

### 2. Configurar Variables de Entorno
Editar el archivo `.env` con la siguiente configuración:

```env
APP_NAME="TPLink Bolivia"
APP_ENV=local
APP_KEY=base64:tu_clave_generada
APP_DEBUG=true
APP_URL=http://localhost

LOG_CHANNEL=stack

DB_CONNECTION=sqlite
DB_DATABASE=database/database.sqlite

BROADCAST_DRIVER=log
CACHE_DRIVER=file
FILESYSTEM_DRIVER=local
QUEUE_CONNECTION=sync
SESSION_DRIVER=file
SESSION_LIFETIME=120

MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=tu_email@gmail.com
MAIL_PASSWORD=tu_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@tplinkbolivia.com
MAIL_FROM_NAME="${APP_NAME}"

AWS_ACCESS_KEY_ID=
AWS_SECRET_ACCESS_KEY=
AWS_DEFAULT_REGION=us-east-1
AWS_BUCKET=
AWS_USE_PATH_STYLE_ENDPOINT=false
```

### 3. Ejecutar Comandos de Configuración
```bash
# Limpiar caché
php artisan config:clear
php artisan cache:clear
php artisan view:clear

# Generar clave de aplicación
php artisan key:generate

# Crear enlace de almacenamiento
php artisan storage:link

# Ejecutar migraciones
php artisan migrate

# Ejecutar seeders
php artisan db:seed
```

### 4. Configurar Permisos (Linux/Mac)
```bash
sudo chmod -R 755 storage
sudo chmod -R 755 bootstrap/cache
sudo chown -R www-data:www-data storage
sudo chown -R www-data:www-data bootstrap/cache
```

### 5. Configurar Apache/Nginx (Producción)

#### Apache
```apache
<VirtualHost *:80>
    ServerName tplinkbolivia.com
    DocumentRoot /var/www/html/tavo/public
    
    <Directory /var/www/html/tavo/public>
        AllowOverride All
        Require all granted
    </Directory>
    
    ErrorLog ${APACHE_LOG_DIR}/tplink_error.log
    CustomLog ${APACHE_LOG_DIR}/tplink_access.log combined
</VirtualHost>
```

#### Nginx
```nginx
server {
    listen 80;
    server_name tplinkbolivia.com;
    root /var/www/html/tavo/public;
    
    index index.php;
    
    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }
    
    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }
    
    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

### 6. Configurar Tareas Programadas (Cron)
```bash
# Editar crontab
crontab -e

# Agregar la siguiente línea
* * * * * cd /var/www/html/tavo && php artisan schedule:run >> /dev/null 2>&1
```

### 7. Configurar Supervisor (Queue Workers)
```ini
[program:tplink-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /var/www/html/tavo/artisan queue:work --sleep=3 --tries=3
autostart=true
autorestart=true
user=www-data
numprocs=8
redirect_stderr=true
stdout_logfile=/var/www/html/tavo/storage/logs/worker.log
stopwaitsecs=3600
```

### 8. Configurar SSL/HTTPS con Let's Encrypt
```bash
# Instalar certbot
sudo apt update
sudo apt install certbot python3-certbot-apache

# Obtener certificado SSL
sudo certbot --apache -d tplinkbolivia.com

# Configurar renovación automática
sudo certbot renew --dry-run
```

### 9. Configurar Backup Automático
```bash
# Crear script de backup
cat > backup.sh << 'EOF'
#!/bin/bash
DATE=$(date +%Y%m%d_%H%M%S)
BACKUP_DIR="/var/backups/tplink"
APP_DIR="/var/www/html/tavo"

# Crear directorio de backup
mkdir -p $BACKUP_DIR

# Backup de archivos
tar -czf $BACKUP_DIR/files_$DATE.tar.gz $APP_DIR

# Backup de base de datos
cp $APP_DIR/database/database.sqlite $BACKUP_DIR/database_$DATE.sqlite

# Limpiar backups antiguos (mantener últimos 7 días)
find $BACKUP_DIR -name "*.tar.gz" -mtime +7 -delete
find $BACKUP_DIR -name "*.sqlite" -mtime +7 -delete
EOF

# Dar permisos de ejecución
chmod +x backup.sh

# Agregar a crontab para ejecutar diariamente a las 2 AM
echo "0 2 * * * /path/to/backup.sh" | crontab -
```

### 10. Configurar Monitoreo
```bash
# Instalar htop para monitoreo del sistema
sudo apt install htop

# Configurar log rotation
sudo nano /etc/logrotate.d/tplink

# Contenido del archivo:
/var/www/html/tavo/storage/logs/*.log {
    daily
    missingok
    rotate 7
    compress
    delaycompress
    notifempty
    create 644 www-data www-data
}
```

## Comandos Útiles de Mantenimiento

### Limpieza de Caché
```bash
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
```

### Optimización para Producción
```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan optimize
```

### Debugging
```bash
# Ver logs en tiempo real
tail -f storage/logs/laravel.log

# Verificar configuración
php artisan config:show

# Verificar rutas
php artisan route:list

# Verificar estado del sistema
php artisan about
```

### Actualización del Sistema
```bash
# Actualizar dependencias
composer update

# Ejecutar migraciones nuevas
php artisan migrate

# Limpiar y regenerar caché
php artisan cache:clear
php artisan config:cache
php artisan route:cache
```

## Troubleshooting

### Problema: Error de permisos
```bash
# Solución
sudo chmod -R 755 storage bootstrap/cache
sudo chown -R www-data:www-data storage bootstrap/cache
```

### Problema: Error de clave de aplicación
```bash
# Solución
php artisan key:generate
```

### Problema: Error de base de datos
```bash
# Verificar conexión
php artisan tinker
DB::connection()->getPdo();
```

### Problema: Error 500
```bash
# Revisar logs
tail -f storage/logs/laravel.log

# Verificar permisos
ls -la storage/
ls -la bootstrap/cache/
```

## Contacto Técnico

Para soporte técnico adicional:
- Email: soporte@tplinkbolivia.com
- Teléfono: +591 2 XXXXXXX

---

**Sistema TPLink Bolivia - Configuración Técnica**
