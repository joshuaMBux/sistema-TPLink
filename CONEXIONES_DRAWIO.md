# 🔗 CONEXIONES PARA DRAW.IO - PASO A PASO

## 📋 LISTA COMPLETA DE CONEXIONES A DIBUJAR

### 🔵 GRUPO 1: CONEXIONES DESDE USERS (Centro)
```
users.id → tickets_soporte.tecnico_id
users.id → movimientos_inventario.usuario_id  
users.id → pagos.usuario_id
```

### 🟡 GRUPO 2: CONEXIONES DESDE ZONAS (Centro)
```
zonas.id → clientes.zona_id
```

### 🟨 GRUPO 3: CONEXIONES DESDE CLIENTES (Principal - Muchas relaciones)
```
clientes.id → contratos.cliente_id
clientes.id → deudas.cliente_id
clientes.id → facturas.cliente_id
clientes.id → notificaciones.cliente_id
clientes.id → tickets_soporte.cliente_id
clientes.id → promesas_pago.cliente_id
clientes.id → otros_ingresos.cliente_id
```

### 🟩 GRUPO 4: CONEXIONES DESDE PLANES
```
planes_internet.id → clientes.plan_internet_id
plan_internets.id → contratos.plan_id
```

### 🟧 GRUPO 5: CONEXIONES DESDE CONTRATOS
```
contratos.id → deudas.contrato_id
contratos.id → pagos.contrato_id
contratos.id → facturas.contrato_id
```

### 🟪 GRUPO 6: CONEXIONES DESDE PROVEEDORES
```
proveedores.id → productos.proveedor_id
```

### 🟪 GRUPO 7: CONEXIONES DESDE PRODUCTOS
```
productos.id → movimientos_inventario.producto_id
```

### 🟧 GRUPO 8: CONEXIONES DESDE DEUDAS
```
deudas.id → pagos.deuda_id
deudas.id → promesas_pago.deuda_id
```

### 🟧 GRUPO 9: CONEXIONES DESDE FACTURAS
```
facturas.id → pagos.factura_id
```

---

## 🎯 ORDEN RECOMENDADO PARA DIBUJAR

### PASO 1: Conexiones principales (más importantes)
1. `clientes.id → contratos.cliente_id` ⭐⭐⭐
2. `contratos.id → deudas.contrato_id` ⭐⭐⭐
3. `clientes.id → deudas.cliente_id` ⭐⭐⭐
4. `zonas.id → clientes.zona_id` ⭐⭐
5. `planes_internet.id → clientes.plan_internet_id` ⭐⭐

### PASO 2: Conexiones financieras
6. `deudas.id → pagos.deuda_id`
7. `contratos.id → pagos.contrato_id`
8. `facturas.id → pagos.factura_id`
9. `clientes.id → facturas.cliente_id`
10. `deudas.id → promesas_pago.deuda_id`

### PASO 3: Conexiones operativas
11. `clientes.id → tickets_soporte.cliente_id`
12. `users.id → tickets_soporte.tecnico_id`
13. `clientes.id → notificaciones.cliente_id`

### PASO 4: Conexiones de inventario
14. `proveedores.id → productos.proveedor_id`
15. `productos.id → movimientos_inventario.producto_id`
16. `users.id → movimientos_inventario.usuario_id`

### PASO 5: Conexiones adicionales
17. `users.id → pagos.usuario_id`
18. `clientes.id → promesas_pago.cliente_id`
19. `clientes.id → otros_ingresos.cliente_id`

---

## 🎨 ESTILOS DE LÍNEAS RECOMENDADOS

### Para conexiones críticas (⭐⭐⭐):
- **Color:** #FF0000 (Rojo)
- **Grosor:** 3px
- **Estilo:** Línea sólida
- **Flecha:** Grande

### Para conexiones importantes (⭐⭐):
- **Color:** #0066CC (Azul)
- **Grosor:** 2px
- **Estilo:** Línea sólida
- **Flecha:** Mediana

### Para conexiones normales (⭐):
- **Color:** #666666 (Gris)
- **Grosor:** 1px
- **Estilo:** Línea sólida
- **Flecha:** Pequeña

### Para conexiones opcionales:
- **Color:** #999999 (Gris claro)
- **Grosor:** 1px
- **Estilo:** Línea punteada
- **Flecha:** Pequeña

---

## 📝 ETIQUETAS PARA LAS CONEXIONES

### Formato de etiqueta:
```
campo_fk
(tabla_origen → tabla_destino)
```

### Ejemplos:
```
zona_id
(clientes → zonas)

cliente_id  
(contratos → clientes)

tecnico_id
(tickets → users)
```

---

## 🔧 INSTRUCCIONES TÉCNICAS DRAW.IO

### Para crear una conexión:
1. **Selecciona** la tabla origen
2. **Arrastra** desde el punto azul de conexión
3. **Conecta** con la tabla destino
4. **Double-click** en la línea para agregar texto
5. **Escribe** el nombre del campo FK

### Para cambiar estilo de línea:
1. **Selecciona** la línea
2. **Panel derecho** → "Style"
3. **Line:** Cambiar color y grosor
4. **Connection:** Cambiar tipo de flecha

### Para agrupar conexiones:
1. **Selecciona** múltiples líneas (Ctrl + Click)
2. **Click derecho** → "Group"
3. **Útil** para mover grupos de conexiones juntas

---

## 🎯 TIPS PARA CONEXIONES LIMPIAS

### Evitar cruces:
- **Posiciona** las tablas estratégicamente
- **Usa** puntos de anclaje diferentes
- **Curva** las líneas si es necesario

### Para líneas curvas:
1. **Selecciona** la línea
2. **Arrastra** el punto medio para crear curva
3. **Ajusta** hasta que se vea limpio

### Para múltiples conexiones desde una tabla:
- **Usa** diferentes lados de la tabla
- **Espacía** las conexiones uniformemente
- **Agrupa** visualmente por tipo

---

## 📊 VERIFICACIÓN FINAL

### Checklist de conexiones:
- [ ] 7 conexiones desde `clientes`
- [ ] 3 conexiones desde `users` 
- [ ] 3 conexiones desde `contratos`
- [ ] 2 conexiones desde `deudas`
- [ ] 2 conexiones desde `planes_internet`
- [ ] 1 conexión desde `zonas`
- [ ] 1 conexión desde `proveedores`
- [ ] 1 conexión desde `productos`
- [ ] 1 conexión desde `facturas`

### Total: 21 conexiones principales

---

## 🎨 LEYENDA PARA EL DIAGRAMA

```
┌─────────────────────────┐
│ 🔗 LEYENDA              │
├─────────────────────────┤
│ ━━━ Relación crítica    │
│ ─── Relación importante │
│ ⋯⋯⋯ Relación opcional   │
│                         │
│ 🔑 Primary Key          │
│ → Foreign Key           │
│ ⭐ Campo único          │
└─────────────────────────┘
```

¿Quieres que te ayude con algún grupo específico de conexiones o necesitas más detalles de algún paso?
