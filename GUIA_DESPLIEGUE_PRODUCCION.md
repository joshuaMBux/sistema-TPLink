# 🚀 GUÍA DE DESPLIEGUE A PRODUCCIÓN
## TPLink Bolivia - Sistema de Gestión ISP

---

## 📋 CHECKLIST PRE-DESPLIEGUE

### ✅ Limpieza Completada
- [x] **40 archivos temporales eliminados**
- [x] **Migraciones duplicadas corregidas**
- [x] **Configuraciones optimizadas**
- [x] **Base de datos normalizada**
- [x] **Sistema funcionando localmente**

---

## 🖥️ REQUISITOS DEL SERVIDOR

### Mínimos
- **PHP 8.1+** con extensiones: BCMath, Ctype, Fileinfo, JSON, Mbstring, OpenSSL, PDO, Tokenizer, XML
- **Composer 2.x**
- **Base de datos**: MySQL 8.0+ / PostgreSQL 13+ / MariaDB 10.3+
- **Servidor web**: Apache 2.4+ / Nginx 1.18+
- **Node.js 16+** (para compilar assets)

### Recomendados para producción
- **Redis** para cache y queues
- **Supervisor** para workers de queue
- **Certificado SSL** (Let's Encrypt recomendado)
- **Firewall** configurado
- **Backups automáticos**

---

## 📦 PASOS DE DESPLIEGUE

### 1. Preparar el servidor

```bash
# Actualizar el sistema
sudo apt update && sudo apt upgrade -y

# Instalar PHP y extensiones
sudo apt install php8.1 php8.1-fpm php8.1-mysql php8.1-xml php8.1-mbstring php8.1-curl php8.1-zip php8.1-bcmath php8.1-tokenizer php8.1-json php8.1-fileinfo

# Instalar Composer
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer

# Instalar Node.js
curl -fsSL https://deb.nodesource.com/setup_18.x | sudo -E bash -
sudo apt-get install -y nodejs
```

### 2. Configurar base de datos

```sql
-- MySQL/MariaDB
CREATE DATABASE tplink_bolivia CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'tplink_user'@'localhost' IDENTIFIED BY 'password_seguro_aqui';
GRANT ALL PRIVILEGES ON tplink_bolivia.* TO 'tplink_user'@'localhost';
FLUSH PRIVILEGES;
```

### 3. Subir archivos del proyecto

```bash
# Subir vía Git (recomendado)
git clone https://github.com/tu-usuario/tplink-bolivia.git
cd tplink-bolivia

# O subir vía FTP/SFTP
# Subir todos los archivos excepto:
# - .env (se configurará en servidor)
# - node_modules/
# - vendor/
# - storage/logs/*
```

### 4. Configurar el proyecto

```bash
# Instalar dependencias
composer install --optimize-autoloader --no-dev

# Instalar dependencias de Node
npm install

# Compilar assets para producción
npm run build

# Copiar archivo de configuración
cp .env.production .env

# Editar .env con datos reales del servidor
nano .env
```

### 5. Configurar permisos

```bash
# Permisos para directorios de Laravel
sudo chown -R www-data:www-data /ruta/al/proyecto
sudo chmod -R 755 /ruta/al/proyecto
sudo chmod -R 775 /ruta/al/proyecto/storage
sudo chmod -R 775 /ruta/al/proyecto/bootstrap/cache
```

### 6. Ejecutar configuración inicial

```bash
# Generar key de aplicación
php artisan key:generate

# Ejecutar migraciones
php artisan migrate --force

# Ejecutar seeders (opcional, para datos iniciales)
php artisan db:seed --force

# Limpiar y optimizar caches
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear

# Crear caches optimizados
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Optimizar autoloader
composer dump-autoload --optimize
```

### 7. Configurar servidor web

#### Apache Virtual Host
```apache
<VirtualHost *:80>
    ServerName tudominio.com
    DocumentRoot /ruta/al/proyecto/public
    
    <Directory /ruta/al/proyecto/public>
        Options -Indexes
        AllowOverride All
        Require all granted
    </Directory>
    
    ErrorLog ${APACHE_LOG_DIR}/tplink_error.log
    CustomLog ${APACHE_LOG_DIR}/tplink_access.log combined
</VirtualHost>

<VirtualHost *:443>
    ServerName tudominio.com
    DocumentRoot /ruta/al/proyecto/public
    
    SSLEngine on
    SSLCertificateFile /path/to/certificate.crt
    SSLCertificateKeyFile /path/to/private.key
    
    <Directory /ruta/al/proyecto/public>
        Options -Indexes
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

#### Nginx Server Block
```nginx
server {
    listen 80;
    listen 443 ssl;
    server_name tudominio.com;
    root /ruta/al/proyecto/public;
    index index.php;

    ssl_certificate /path/to/certificate.crt;
    ssl_certificate_key /path/to/private.key;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.1-fpm.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.ht {
        deny all;
    }
}
```

### 8. Configurar servicios adicionales

#### Redis (Cache y Queues)
```bash
sudo apt install redis-server
sudo systemctl enable redis-server
sudo systemctl start redis-server
```

#### Supervisor (Workers de Queue)
```bash
sudo apt install supervisor

# Crear configuración para workers
sudo nano /etc/supervisor/conf.d/tplink-worker.conf
```

Contenido del archivo supervisor:
```ini
[program:tplink-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /ruta/al/proyecto/artisan queue:work redis --sleep=3 --tries=3 --max-time=3600
autostart=true
autorestart=true
stopasgroup=true
killasgroup=true
user=www-data
numprocs=2
redirect_stderr=true
stdout_logfile=/ruta/al/proyecto/storage/logs/worker.log
stopwaitsecs=3600
```

```bash
sudo supervisorctl reread
sudo supervisorctl update
sudo supervisorctl start tplink-worker:*
```

### 9. Configurar SSL con Let's Encrypt

```bash
sudo apt install certbot python3-certbot-apache
sudo certbot --apache -d tudominio.com
```

### 10. Configurar backups automáticos

```bash
# Crear script de backup
sudo nano /usr/local/bin/backup-tplink.sh
```

Contenido del script:
```bash
#!/bin/bash
DATE=$(date +%Y%m%d_%H%M%S)
BACKUP_DIR="/backups/tplink"
PROJECT_DIR="/ruta/al/proyecto"

# Crear directorio de backup
mkdir -p $BACKUP_DIR

# Backup de base de datos
mysqldump -u tplink_user -p'password' tplink_bolivia > $BACKUP_DIR/db_$DATE.sql

# Backup de archivos
tar -czf $BACKUP_DIR/files_$DATE.tar.gz $PROJECT_DIR/storage/app/public

# Eliminar backups antiguos (más de 30 días)
find $BACKUP_DIR -name "*.sql" -mtime +30 -delete
find $BACKUP_DIR -name "*.tar.gz" -mtime +30 -delete
```

```bash
sudo chmod +x /usr/local/bin/backup-tplink.sh

# Agregar a crontab
sudo crontab -e
# Agregar línea: 0 2 * * * /usr/local/bin/backup-tplink.sh
```

---

## 🔒 CONFIGURACIONES DE SEGURIDAD

### 1. Firewall
```bash
sudo ufw enable
sudo ufw allow 22/tcp    # SSH
sudo ufw allow 80/tcp    # HTTP
sudo ufw allow 443/tcp   # HTTPS
```

### 2. Configurar fail2ban
```bash
sudo apt install fail2ban
sudo systemctl enable fail2ban
```

### 3. Ocultar información del servidor
```bash
# En Apache
echo "ServerTokens Prod" >> /etc/apache2/apache2.conf
echo "ServerSignature Off" >> /etc/apache2/apache2.conf

# En Nginx
echo "server_tokens off;" >> /etc/nginx/nginx.conf
```

---

## 📊 MONITOREO Y MANTENIMIENTO

### Comandos útiles para monitoreo
```bash
# Ver logs de Laravel
tail -f /ruta/al/proyecto/storage/logs/laravel.log

# Monitorear workers
sudo supervisorctl status

# Ver uso de Redis
redis-cli info memory

# Estadísticas de base de datos
mysql -u root -p -e "SHOW PROCESSLIST;"
```

### Tareas de mantenimiento
```bash
# Limpiar logs antiguos (ejecutar semanalmente)
php artisan log:clear

# Optimizar base de datos
php artisan optimize:clear && php artisan optimize

# Reiniciar workers (después de cambios)
sudo supervisorctl restart tplink-worker:*
```

---

## 🚨 SOLUCIÓN DE PROBLEMAS

### Error 500 - Internal Server Error
1. Verificar permisos de storage/ y bootstrap/cache/
2. Revisar logs: `tail -f storage/logs/laravel.log`
3. Verificar configuración .env

### Problemas de base de datos
1. Verificar conexión en .env
2. Ejecutar: `php artisan migrate:status`
3. Comprobar permisos de usuario de BD

### Problemas de cache
```bash
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
```

---

## ✅ VERIFICACIÓN POST-DESPLIEGUE

- [ ] **Sitio web accesible** en https://tudominio.com
- [ ] **Login funcionando** correctamente
- [ ] **Dashboard cargando** sin errores
- [ ] **Base de datos** conectada y con datos
- [ ] **SSL certificado** válido y funcionando
- [ ] **Backups automáticos** configurados
- [ ] **Workers de queue** ejecutándose
- [ ] **Logs** sin errores críticos
- [ ] **WhatsApp API** configurada (si aplica)
- [ ] **Email** funcionando para notificaciones

---

## 📞 CONTACTO Y SOPORTE

Para problemas técnicos o consultas sobre el despliegue, revisar:
- Logs del sistema en `/var/log/`
- Logs de Laravel en `storage/logs/`
- Documentación en `README.md`

**¡Sistema listo para producción! 🚀**