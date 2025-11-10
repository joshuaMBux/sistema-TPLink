# Sistema de Jerarquía de Usuarios - TPLink Bolivia

## Resumen de Implementación

Se ha implementado un sistema completo de jerarquía de usuarios con control de permisos granulares para el sistema TPLink Bolivia.

## Jerarquía de Roles

### 1. Administrador (Nivel 100)
- **Control Total** del sistema
- Puede crear, editar y eliminar todos los usuarios
- Puede asignar cualquier rol, incluyendo otros administradores
- Acceso a todos los módulos sin restricciones
- **Permisos**: `*` (todos)

### 2. Gerente (Nivel 50)
- **Gestión Comercial y Operativa**
- Puede gestionar usuarios de nivel inferior (Técnico, Contador, Vendedor)
- No puede modificar administradores ni otros gerentes
- **Permisos**:
  - Clientes (CRUD completo)
  - Contratos (CRUD completo)
  - Deudas y Pagos (CRUD completo)
  - Finanzas (todas las operaciones)
  - Reportes (visualización y generación)
  - Notificaciones (gestión completa)
  - Inventario (lectura y edición)
  - Soporte (solo visualización)

### 3. Técnico (Nivel 30)
- **Soporte Técnico y Red**
- Puede gestionar usuarios Vendedor
- **Permisos**:
  - Clientes (solo visualización)
  - Soporte (CRUD completo)
  - Equipos de Red (CRUD completo)
  - Inventario (solo visualización)
  - Zonas (solo visualización)

### 4. Contador (Nivel 20)
- **Gestión Financiera**
- No puede gestionar otros usuarios
- **Permisos**:
  - Finanzas (todas las operaciones)
  - Pagos (CRUD completo)
  - Deudas (CRUD completo)
  - Reportes (visualización y generación)
  - Clientes y Contratos (solo visualización)

### 5. Vendedor (Nivel 10)
- **Ventas y Atención al Cliente**
- Nivel más bajo, no puede gestionar otros usuarios
- **Permisos**:
  - Clientes (CRUD completo)
  - Contratos (crear y visualizar)
  - Planes de Internet (solo visualización)
  - Zonas (solo visualización)

## Funcionalidades Implementadas

### 1. Modelo User Mejorado
- **Archivo**: `app/Models/User.php`
- Constantes de roles y jerarquía
- Matriz de permisos por rol
- Métodos de control:
  - `hasRole($role)`: Verifica rol específico
  - `hasAnyRole($roles)`: Verifica múltiples roles
  - `hasRoleOrHigher($role)`: Verifica jerarquía
  - `canManageUser($targetUser)`: Control de gestión
  - `hasPermission($permission)`: Sistema de permisos granulares
  - `getRoleBadgeAttribute()`: Badge HTML del rol

### 2. Controlador AdminUserController
- **Archivo**: `app/Http/Controllers/AdminUserController.php`
- Control de acceso basado en jerarquía
- Solo admin puede:
  - Crear nuevos usuarios
  - Asignar roles de administrador
  - Eliminar usuarios
- Validaciones de permisos en cada acción
- Los usuarios solo pueden gestionar usuarios de menor jerarquía

### 3. Vista de Administración
- **Archivo**: `resources/views/admin/usuarios.blade.php`
- Indicadores visuales de jerarquía
- Badges de colores por rol
- Niveles jerárquicos visibles
- Acciones dinámicas según permisos
- Modal unificado para crear/editar
- Resaltado del usuario actual

### 4. Middleware de Permisos
- **Archivo**: `app/Http/Middleware/CheckPermission.php`
- Verificación de permisos granulares
- Soporte para wildcards (ej: `clientes.*`)
- Mensajes de error específicos

### 5. Migración de Base de Datos
- **Archivo**: `database/migrations/2025_11_06_182735_add_hierarchy_fields_to_users_table.php`
- Campos añadidos:
  - `rol`: Enum con roles del sistema
  - `telefono`: Contacto del usuario
  - `direccion`: Dirección física
  - `estado`: Activo/Inactivo
  - `fecha_registro`: Fecha de alta

## Cómo Usar

### Crear un Nuevo Usuario (Solo Admin)
1. Ir a **Administración → Usuarios**
2. Clic en **"Nuevo Usuario"**
3. Llenar formulario:
   - Nombre completo
   - Email
   - Teléfono (opcional)
   - Tipo de usuario (seleccionar rol)
   - Dirección (opcional)
   - Contraseña
4. Seleccionar checkboxes:
   - Email verificado (activa inmediatamente)
   - Usuario activo (permite acceso)
5. Clic en **"Crear Usuario"**

### Editar un Usuario
1. Solo si tienes permisos (Admin o superior en jerarquía)
2. Clic en el botón **Editar** (lápiz)
3. Modificar campos necesarios
4. La contraseña es opcional (dejar en blanco para no cambiar)
5. Clic en **"Actualizar Usuario"**

### Eliminar un Usuario
1. Solo si tienes permisos y el usuario es de menor jerarquía
2. Clic en el botón **Eliminar** (papelera)
3. Confirmar acción

### Restricciones Importantes
- **No puedes editarte a ti mismo** desde la gestión de usuarios
- **No puedes eliminar tu propia cuenta**
- **Solo puedes gestionar usuarios de menor jerarquía**
- **Solo Admin puede crear otros Admin**

## Usuarios de Prueba Creados

El script de prueba creó los siguientes usuarios:

| Usuario | Email | Contraseña | Rol | Nivel |
|---------|-------|------------|-----|-------|
| Administrador Sistema | admin@tplink.bo | admin123 | Administrador | 100 |
| Gerente General | gerente@tplink.bo | gerente123 | Gerente | 50 |
| Técnico Juan | tecnico@tplink.bo | tecnico123 | Técnico | 30 |
| Vendedor María | vendedor@tplink.bo | vendedor123 | Vendedor | 10 |

## Validación Realizada

Se ejecutó el script `test_user_hierarchy.php` que verificó:

✅ Jerarquía de niveles correcta
✅ Permisos asignados correctamente por rol
✅ Control de gestión de usuarios funcional
✅ Admin puede gestionar todos
✅ Gerente puede gestionar roles inferiores
✅ Roles inferiores NO pueden gestionar superiores

## Archivos Modificados/Creados

1. `app/Models/User.php` - Modelo con jerarquía y permisos
2. `app/Http/Controllers/AdminUserController.php` - Control de acceso
3. `app/Http/Middleware/CheckPermission.php` - Middleware de permisos
4. `resources/views/admin/usuarios.blade.php` - Vista mejorada
5. `database/migrations/2025_11_06_182735_add_hierarchy_fields_to_users_table.php` - Migración
6. `test_user_hierarchy.php` - Script de prueba

## Próximos Pasos (Opcional)

- [ ] Implementar log de auditoría de cambios de usuarios
- [ ] Agregar filtros de búsqueda en la tabla de usuarios
- [ ] Exportar lista de usuarios a Excel
- [ ] Configurar notificaciones por email al crear usuarios
- [ ] Dashboard de actividad por usuario
- [ ] Bloqueo temporal de cuentas por intentos fallidos

## Soporte

Para cualquier duda o problema con el sistema de usuarios:
- Contactar al Administrador del Sistema
- Revisar este documento
- Ejecutar el script de prueba para validar funcionamiento
