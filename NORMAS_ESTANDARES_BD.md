# 📋 NORMAS Y ESTÁNDARES DE BASE DE DATOS

## 🎯 ESTÁNDARES DE NOMENCLATURA

### 📝 NOMBRES DE TABLAS
```
✅ CORRECTO:
- usuarios
- clientes
- contratos
- planes_internet
- tickets_soporte

❌ INCORRECTO:
- Usuario (singular)
- clientesDatos (camelCase)
- CONTRATOS (mayúsculas)
- planes-internet (guiones)
- ticketssoporte (sin separador)
```

### 📝 NOMBRES DE CAMPOS
```
✅ CORRECTO:
- id (clave primaria)
- usuario_id (clave foránea)
- fecha_creacion
- numero_documento
- correo_electronico

❌ INCORRECTO:
- ID (mayúsculas)
- usuarioId (camelCase)
- fecha-creacion (guiones)
- numerodocumento (sin separador)
- email (abreviatura confusa)
```

---

## 🔑 ESTÁNDARES DE CLAVES

### PRIMARY KEYS (Claves Primarias)
```
✅ ESTÁNDAR RECOMENDADO:
- Campo: id
- Tipo: INTEGER AUTO_INCREMENT
- Única por tabla
- Nunca NULL
- Inmutable (no cambia)

EJEMPLO:
CREATE TABLE usuarios (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL
);
```

### FOREIGN KEYS (Claves Foráneas)
```
✅ ESTÁNDAR RECOMENDADO:
- Formato: [tabla_referenciada]_id
- Tipo: INTEGER
- Referencia a tabla.id
- Con índice para performance

EJEMPLOS:
- usuario_id → usuarios.id
- cliente_id → clientes.id
- zona_id → zonas.id
- plan_id → planes_internet.id
```

---

## 📊 NORMALIZACIÓN DE BASE DE DATOS

### 1️⃣ PRIMERA FORMA NORMAL (1NF)
```
✅ CUMPLE:
- Cada campo contiene un solo valor
- No hay grupos repetidos
- Cada registro es único

❌ VIOLA 1NF:
clientes:
| id | nombre | telefonos |
|----|--------|-----------|
| 1  | Juan   | 123,456,789 | ← MÚLTIPLES VALORES

✅ CORREGIDO:
clientes:
| id | nombre |
|----|--------|
| 1  | Juan   |

telefonos_cliente:
| id | cliente_id | telefono |
|----|------------|----------|
| 1  | 1          | 123      |
| 2  | 1          | 456      |
```

### 2️⃣ SEGUNDA FORMA NORMAL (2NF)
```
✅ CUMPLE:
- Está en 1NF
- No hay dependencias parciales
- Todos los campos dependen de la clave completa

❌ VIOLA 2NF:
contratos_detalle:
| contrato_id | plan_id | nombre_plan | precio_plan | fecha_inicio |
|-------------|---------|-------------|-------------|--------------|
| 1           | 1       | Básico      | 150         | 2024-01-01   |

✅ CORREGIDO:
contratos:
| id | plan_id | fecha_inicio |
|----|---------|--------------|
| 1  | 1       | 2024-01-01   |

planes:
| id | nombre | precio |
|----|--------|--------|
| 1  | Básico | 150    |
```

### 3️⃣ TERCERA FORMA NORMAL (3NF)
```
✅ CUMPLE:
- Está en 2NF
- No hay dependencias transitivas
- Los campos no clave no dependen entre sí

❌ VIOLA 3NF:
clientes:
| id | nombre | ciudad | departamento | pais_departamento |
|----|--------|--------|--------------|-------------------|
| 1  | Juan   | La Paz | La Paz       | Bolivia          |

✅ CORREGIDO:
clientes:
| id | nombre | ciudad_id |
|----|--------|-----------|
| 1  | Juan   | 1         |

ciudades:
| id | nombre | departamento_id |
|----|--------|-----------------|
| 1  | La Paz | 1               |

departamentos:
| id | nombre | pais |
|----|--------|------|
| 1  | La Paz | Bolivia |
```

---

## 🏗️ ESTÁNDARES DE DISEÑO

### TIPOS DE DATOS ESTÁNDAR
```
✅ RECOMENDACIONES:

IDENTIFICADORES:
- id: INTEGER PRIMARY KEY AUTOINCREMENT
- foreign_keys: INTEGER

TEXTO:
- Nombres cortos: VARCHAR(50)
- Nombres largos: VARCHAR(100)  
- Direcciones: VARCHAR(200)
- Descripciones: TEXT
- Emails: VARCHAR(150)

NÚMEROS:
- Precios: DECIMAL(10,2)
- Cantidades: INTEGER
- Porcentajes: DECIMAL(5,2)

FECHAS:
- Fechas: DATE
- Fecha y hora: DATETIME
- Solo hora: TIME

BOOLEANOS:
- Estado: BOOLEAN o TINYINT(1)
- Activo/Inactivo: BOOLEAN
```

### ÍNDICES ESTÁNDAR
```
✅ CREAR ÍNDICES EN:
- Primary Keys (automático)
- Foreign Keys (obligatorio)
- Campos de búsqueda frecuente
- Campos de ordenamiento

EJEMPLOS:
CREATE INDEX idx_clientes_email ON clientes(email);
CREATE INDEX idx_contratos_cliente ON contratos(cliente_id);
CREATE INDEX idx_deudas_fecha ON deudas(fecha_vencimiento);
```

---

## 🔒 ESTÁNDARES DE SEGURIDAD

### CAMPOS OBLIGATORIOS
```
✅ CAMPOS DE AUDITORÍA:
- created_at DATETIME DEFAULT CURRENT_TIMESTAMP
- updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
- created_by INTEGER (usuario que creó)
- updated_by INTEGER (último usuario que modificó)

✅ CAMPOS DE CONTROL:
- estado VARCHAR(20) DEFAULT 'activo'
- activo BOOLEAN DEFAULT TRUE
- deleted_at DATETIME (soft delete)
```

### VALIDACIONES ESTÁNDAR
```
✅ CONSTRAINTS RECOMENDADAS:
- NOT NULL en campos obligatorios
- UNIQUE en campos únicos
- CHECK para validar rangos
- FOREIGN KEY con ON DELETE/UPDATE

EJEMPLOS:
CREATE TABLE usuarios (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    email VARCHAR(150) UNIQUE NOT NULL,
    estado VARCHAR(20) CHECK (estado IN ('activo', 'inactivo', 'suspendido')),
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);
```

---

## 📐 ESTÁNDARES DE RELACIONES

### RELACIONES 1:N (Uno a Muchos)
```
✅ ESTÁNDAR:
usuarios (1) ←→ (N) tickets_soporte
- tickets_soporte.usuario_id → usuarios.id

clientes (1) ←→ (N) contratos  
- contratos.cliente_id → clientes.id
```

### RELACIONES N:M (Muchos a Muchos)
```
✅ ESTÁNDAR CON TABLA INTERMEDIA:
usuarios ←→ roles
- Tabla: usuario_roles
- Campos: usuario_id, rol_id, created_at

productos ←→ categorias
- Tabla: producto_categorias  
- Campos: producto_id, categoria_id, orden
```

### RELACIONES 1:1 (Uno a Uno)
```
✅ ESTÁNDAR:
usuarios (1) ←→ (1) perfiles_usuario
- perfiles_usuario.usuario_id → usuarios.id (UNIQUE)
```

---

## 🎨 ESTÁNDARES DE DOCUMENTACIÓN

### COMENTARIOS EN TABLAS
```sql
CREATE TABLE clientes (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nombre VARCHAR(100) NOT NULL COMMENT 'Nombre completo del cliente',
    email VARCHAR(150) UNIQUE COMMENT 'Correo electrónico único',
    estado VARCHAR(20) DEFAULT 'activo' COMMENT 'Estado: activo, inactivo, suspendido'
) COMMENT = 'Tabla principal de clientes del sistema';
```

### DOCUMENTACIÓN ESTÁNDAR
```
✅ DOCUMENTAR SIEMPRE:
- Propósito de cada tabla
- Descripción de campos complejos
- Reglas de negocio
- Restricciones especiales
- Relaciones importantes

✅ FORMATO:
# Tabla: clientes
**Propósito:** Gestión de clientes del sistema ISP
**Relaciones:** zonas, planes_internet, contratos
**Reglas:** Email único, estado por defecto 'activo'
```

---

## 🚨 PROBLEMAS DETECTADOS EN TU SISTEMA

### ❌ PROBLEMAS ACTUALES:

1. **DUPLICACIÓN DE TABLAS:**
   ```
   ❌ planes_internet (14 registros)
   ❌ plan_internets (1 registro)
   
   ✅ SOLUCIÓN: Usar solo 'planes_internet'
   ```

2. **INCONSISTENCIA EN FOREIGN KEYS:**
   ```
   ❌ clientes.plan_internet_id → planes_internet.id
   ❌ contratos.plan_id → plan_internets.id
   
   ✅ SOLUCIÓN: Unificar a 'plan_internet_id'
   ```

3. **FALTA DE AUDITORÍA:**
   ```
   ❌ No hay created_at, updated_at
   ✅ AGREGAR: Campos de auditoría
   ```

---

## 🔧 PLAN DE CORRECCIÓN RECOMENDADO

### PASO 1: Unificar tablas de planes
```sql
-- Migrar datos de plan_internets a planes_internet
-- Eliminar tabla plan_internets
-- Actualizar foreign keys
```

### PASO 2: Estandarizar nombres
```sql
-- Verificar nomenclatura de todas las tablas
-- Corregir nombres que no siguen estándares
```

### PASO 3: Agregar auditoría
```sql
-- Agregar created_at, updated_at a todas las tablas
-- Agregar campos de control de estado
```

### PASO 4: Optimizar índices
```sql
-- Crear índices en foreign keys
-- Crear índices en campos de búsqueda
```

¿Te ayudo a implementar estas correcciones paso a paso?
