# 🎨 GUÍA PARA CREAR DIAGRAMA EN DRAW.IO

## 🚀 PASOS INICIALES

### 1. Acceder a Draw.io
- Ve a: https://app.diagrams.net/
- Selecciona "Create New Diagram"
- Elige "Blank Diagram"
- Nombra tu archivo: "TPLINK_Bolivia_Database_Diagram"

### 2. Configuración inicial
- **Tamaño:** A3 o A2 (para tener espacio suficiente)
- **Orientación:** Horizontal (Landscape)

---

## 📦 ELEMENTOS A USAR EN DRAW.IO

### Para Tablas:
1. **Buscar:** "Entity" en la barra de búsqueda
2. **Usar:** "Entity Relationship" shapes
3. **Alternativa:** Usar rectángulos y texto

### Para Relaciones:
- **Líneas con flechas** para Foreign Keys
- **Líneas punteadas** para relaciones opcionales

---

## 🎯 LAYOUT PASO A PASO

### PASO 1: Crear el centro (Core)
```
Posición: Centro del diagrama
Tablas: users, zonas
Color: Azul claro (#E3F2FD)
```

### PASO 2: Lado izquierdo (Clientes)
```
Posición: Izquierda del centro
Tablas: clientes, contratos
Color: Amarillo claro (#FFF9C4)
```

### PASO 3: Lado derecho (Planes)
```
Posición: Derecha del centro  
Tablas: planes_internet, plan_internets
Color: Verde claro (#E8F5E8)
```

### PASO 4: Parte inferior (Finanzas)
```
Posición: Abajo del centro
Tablas: deudas, pagos, facturas, promesas_pago, otros_ingresos, gastos
Color: Naranja claro (#FFF3E0)
```

### PASO 5: Parte superior izquierda (Inventario)
```
Posición: Arriba-izquierda
Tablas: proveedores, productos, movimientos_inventario
Color: Morado claro (#F3E5F5)
```

### PASO 6: Parte superior derecha (Equipos)
```
Posición: Arriba-derecha
Tablas: equipos_red
Color: Marrón claro (#EFEBE9)
```

### PASO 7: Parte superior centro (Soporte)
```
Posición: Arriba-centro
Tablas: tickets_soporte
Color: Violeta claro (#EDE7F6)
```

### PASO 8: Derecha inferior (Notificaciones)
```
Posición: Derecha-abajo
Tablas: notificaciones
Color: Rojo claro (#FFEBEE)
```

---

## 📋 PLANTILLA DE TABLA PARA DRAW.IO

### Formato para cada tabla:
```
┌─────────────────────────┐
│ 🔑 NOMBRE_TABLA         │
├─────────────────────────┤
│ 🔑 id (PK)              │
│ → campo_fk (FK)         │
│   campo_normal          │
│   campo_normal          │
│ ⭐ campo_unico           │
└─────────────────────────┘
```

### Símbolos a usar:
- 🔑 = Primary Key
- → = Foreign Key  
- ⭐ = Campo único
- 📊 = Campo calculado

---

## 🔗 CONEXIONES PRINCIPALES A DIBUJAR

### Conexiones desde USERS:
```
users → tickets_soporte.tecnico_id
users → movimientos_inventario.usuario_id
users → pagos.usuario_id
```

### Conexiones desde CLIENTES:
```
clientes → contratos.cliente_id
clientes → deudas.cliente_id
clientes → facturas.cliente_id
clientes → notificaciones.cliente_id
clientes → tickets_soporte.cliente_id
clientes → promesas_pago.cliente_id
clientes → otros_ingresos.cliente_id
```

### Conexiones desde ZONAS:
```
zonas → clientes.zona_id
```

### Conexiones desde PLANES:
```
planes_internet → clientes.plan_internet_id
```

### Conexiones desde CONTRATOS:
```
contratos → deudas.contrato_id
contratos → pagos.contrato_id
contratos → facturas.contrato_id
```

### Conexiones desde PROVEEDORES:
```
proveedores → productos.proveedor_id
```

### Conexiones desde PRODUCTOS:
```
productos → movimientos_inventario.producto_id
```

### Conexiones desde DEUDAS:
```
deudas → pagos.deuda_id
deudas → promesas_pago.deuda_id
```

### Conexiones desde FACTURAS:
```
facturas → pagos.factura_id
```

---

## 🎨 CÓDIGO DE COLORES DRAW.IO

```
Core/Usuarios:    #E3F2FD (Azul claro)
Clientes:         #FFF9C4 (Amarillo claro)  
Planes:           #E8F5E8 (Verde claro)
Finanzas:         #FFF3E0 (Naranja claro)
Inventario:       #F3E5F5 (Morado claro)
Equipos Red:      #EFEBE9 (Marrón claro)
Soporte:          #EDE7F6 (Violeta claro)
Notificaciones:   #FFEBEE (Rojo claro)
```

---

## ⚡ TIPS PARA DRAW.IO

### Atajos útiles:
- **Ctrl + D:** Duplicar elemento
- **Ctrl + G:** Agrupar elementos
- **Alt + Arrastrar:** Duplicar mientras arrastras
- **Shift + Click:** Selección múltiple

### Para conexiones:
1. Selecciona tabla origen
2. Arrastra desde el punto de conexión azul
3. Conecta con tabla destino
4. Double-click en la línea para agregar texto (nombre del FK)

### Para formato:
1. Click derecho en tabla → "Edit Style"
2. Cambiar colores de fondo
3. Ajustar bordes y texto

---

## 📏 DIMENSIONES SUGERIDAS

### Tamaño de tablas:
- **Ancho:** 200-250px
- **Alto:** Automático (según campos)

### Espaciado:
- **Entre tablas:** 100-150px
- **Entre grupos:** 200-300px

### Texto:
- **Título tabla:** 12-14pt, Bold
- **Campos:** 10-11pt
- **FK referencias:** 9-10pt, Italic

---

## 🔄 FLUJO DE TRABAJO

1. **Crear todas las tablas** (sin conexiones)
2. **Posicionar según layout**
3. **Aplicar colores por grupo**
4. **Agregar conexiones principales**
5. **Ajustar posiciones finales**
6. **Agregar leyenda**
7. **Exportar en alta calidad**

¿Te ayudo con algún paso específico o quieres que creemos plantillas de las tablas principales?
