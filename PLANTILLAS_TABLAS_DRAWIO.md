# 📊 PLANTILLAS DE TABLAS PARA DRAW.IO

## 🔑 TABLAS CORE (Centro - Color Azul #E3F2FD)

### USERS
```
┌─────────────────────────┐
│ 🔑 USERS                │
├─────────────────────────┤
│ 🔑 id (PK)              │
│   name                  │
│ ⭐ email                 │
│   password              │
│   rol                   │
│   telefono              │
│   direccion             │
│   estado                │
│   fecha_registro        │
└─────────────────────────┘
```

### ZONAS
```
┌─────────────────────────┐
│ 🔑 ZONAS                │
├─────────────────────────┤
│ 🔑 id (PK)              │
│   nombre                │
│   descripcion           │
│   departamento          │
│   estado                │
└─────────────────────────┘
```

---

## 🟨 CLIENTES (Izquierda - Color Amarillo #FFF9C4)

### CLIENTES
```
┌─────────────────────────┐
│ 🔑 CLIENTES             │
├─────────────────────────┤
│ 🔑 id (PK)              │
│   nombre                │
│   apellido              │
│ ⭐ email                 │
│   telefono              │
│   direccion             │
│   ciudad                │
│   departamento          │
│   tipo_cliente          │
│   documento_identidad   │
│   empresa               │
│ → zona_id (FK)          │
│ → plan_internet_id (FK) │
│   servicio              │
│   ip                    │
│   router                │
│   direccion_completa    │
└─────────────────────────┘
```

### CONTRATOS
```
┌─────────────────────────┐
│ 🔑 CONTRATOS            │
├─────────────────────────┤
│ 🔑 id (PK)              │
│ → cliente_id (FK)       │
│ → plan_id (FK)          │
│ ⭐ numero_contrato       │
│   fecha_inicio          │
│   fecha_fin             │
│   estado                │
│   mensualidad           │
│   saldo_pendiente       │
│   fecha_ultimo_pago     │
│   fecha_proximo_pago    │
│   dia_corte             │
│   auto_renovacion       │
└─────────────────────────┘
```

---

## 🟩 PLANES (Derecha - Color Verde #E8F5E8)

### PLANES_INTERNET
```
┌─────────────────────────┐
│ 🔑 PLANES_INTERNET      │
├─────────────────────────┤
│ 🔑 id (PK)              │
│   nombre                │
│   precio                │
│   descarga_subida       │
│   velocidad_bajada      │
│   velocidad_subida      │
│   activos               │
│   instalacion           │
│   descripcion           │
│   tipo                  │
│   estado                │
│   activo                │
└─────────────────────────┘
```

---

## 🟧 FINANZAS (Inferior - Color Naranja #FFF3E0)

### DEUDAS
```
┌─────────────────────────┐
│ 🔑 DEUDAS               │
├─────────────────────────┤
│ 🔑 id (PK)              │
│ → contrato_id (FK)      │
│ → cliente_id (FK)       │
│   concepto              │
│   monto                 │
│   fecha_vencimiento     │
│   estado                │
│   tipo                  │
│   observaciones         │
└─────────────────────────┘
```

### PAGOS
```
┌─────────────────────────┐
│ 🔑 PAGOS                │
├─────────────────────────┤
│ 🔑 id (PK)              │
│ → factura_id (FK)       │
│ → contrato_id (FK)      │
│ → deuda_id (FK)         │
│ → usuario_id (FK)       │
│   monto                 │
│   fecha_pago            │
│   metodo_pago           │
│   numero_referencia     │
│   banco                 │
│   observaciones         │
│   codigo_qr             │
│   comprobante_path      │
│   estado_verificacion   │
└─────────────────────────┘
```

### FACTURAS
```
┌─────────────────────────┐
│ 🔑 FACTURAS             │
├─────────────────────────┤
│ 🔑 id (PK)              │
│ → cliente_id (FK)       │
│ → contrato_id (FK)      │
│ ⭐ numero_factura        │
│   fecha_emision         │
│   fecha_vencimiento     │
│   subtotal              │
│   impuesto              │
│   descuento             │
│   total                 │
│   estado                │
│   metodo_pago           │
└─────────────────────────┘
```

### PROMESAS_PAGO
```
┌─────────────────────────┐
│ 🔑 PROMESAS_PAGO        │
├─────────────────────────┤
│ 🔑 id (PK)              │
│ → cliente_id (FK)       │
│ → deuda_id (FK)         │
│   fecha_promesa         │
│   monto_prometido       │
│   estado                │
│   fecha_cumplimiento    │
└─────────────────────────┘
```

### OTROS_INGRESOS
```
┌─────────────────────────┐
│ 🔑 OTROS_INGRESOS       │
├─────────────────────────┤
│ 🔑 id (PK)              │
│ → cliente_id (FK)       │
│   concepto              │
│   monto                 │
│   fecha_ingreso         │
│   tipo_ingreso          │
│   metodo_pago           │
│   estado                │
└─────────────────────────┘
```

### GASTOS
```
┌─────────────────────────┐
│ 🔑 GASTOS               │
├─────────────────────────┤
│ 🔑 id (PK)              │
│   concepto              │
│   monto                 │
│   fecha_gasto           │
│   categoria             │
│   subcategoria          │
│   proveedor             │
│   metodo_pago           │
│   estado                │
└─────────────────────────┘
```

---

## 🟪 INVENTARIO (Superior Izquierda - Color Morado #F3E5F5)

### PROVEEDORES
```
┌─────────────────────────┐
│ 🔑 PROVEEDORES          │
├─────────────────────────┤
│ 🔑 id (PK)              │
│   nombre                │
│   razon_social          │
│ ⭐ nit                   │
│   telefono              │
│   email                 │
│   direccion             │
│   ciudad                │
│   contacto_principal    │
│   tipo_proveedor        │
│   estado                │
│   fecha_registro        │
└─────────────────────────┘
```

### PRODUCTOS
```
┌─────────────────────────┐
│ 🔑 PRODUCTOS            │
├─────────────────────────┤
│ 🔑 id (PK)              │
│ → proveedor_id (FK)     │
│   nombre                │
│   descripcion           │
│ ⭐ codigo                │
│   categoria             │
│   marca                 │
│   modelo                │
│   precio_compra         │
│   precio_venta          │
│   stock_minimo          │
│   stock_actual          │
│   unidad_medida         │
│   ubicacion             │
│   estado                │
│   fecha_registro        │
└─────────────────────────┘
```

### MOVIMIENTOS_INVENTARIO
```
┌─────────────────────────┐
│ 🔑 MOVIMIENTOS_INVENTARIO│
├─────────────────────────┤
│ 🔑 id (PK)              │
│ → producto_id (FK)      │
│ → usuario_id (FK)       │
│   tipo_movimiento       │
│   cantidad              │
│   costo_unitario        │
│   total                 │
│   fecha_movimiento      │
│   documento_referencia  │
│   observaciones         │
└─────────────────────────┘
```

---

## 🟫 EQUIPOS RED (Superior Derecha - Color Marrón #EFEBE9)

### EQUIPOS_RED
```
┌─────────────────────────┐
│ 🔑 EQUIPOS_RED          │
├─────────────────────────┤
│ 🔑 id (PK)              │
│   nombre                │
│   tipo                  │
│   marca                 │
│   modelo                │
│ ⭐ numero_serie          │
│ ⭐ direccion_ip          │
│ ⭐ direccion_mac         │
│   ubicacion             │
│   estado                │
│   fecha_instalacion     │
│   fecha_mantenimiento   │
│   usuario               │
│   password              │
│   total_clientes        │
│   puerto                │
│   protocolo             │
│   version_firmware      │
│   ancho_banda           │
│   configuracion_adicional│
└─────────────────────────┘
```

---

## 🟣 SOPORTE (Superior Centro - Color Violeta #EDE7F6)

### TICKETS_SOPORTE
```
┌─────────────────────────┐
│ 🔑 TICKETS_SOPORTE      │
├─────────────────────────┤
│ 🔑 id (PK)              │
│ → cliente_id (FK)       │
│ → tecnico_id (FK)       │
│   titulo                │
│   descripcion           │
│   prioridad             │
│   estado                │
│   categoria             │
│   fecha_creacion        │
│   fecha_asignacion      │
│   fecha_resolucion      │
│   observaciones         │
│   satisfaccion_cliente  │
└─────────────────────────┘
```

---

## 🔴 NOTIFICACIONES (Derecha Inferior - Color Rojo #FFEBEE)

### NOTIFICACIONES
```
┌─────────────────────────┐
│ 🔑 NOTIFICACIONES       │
├─────────────────────────┤
│ 🔑 id (PK)              │
│ → cliente_id (FK)       │
│   tipo                  │
│   canal                 │
│   destinatario          │
│   titulo                │
│   mensaje               │
│   estado                │
│   enviado_at            │
│   error_mensaje         │
│   intentos              │
│   prioridad             │
│   datos_adicionales     │
└─────────────────────────┘
```

---

## 🎯 INSTRUCCIONES PARA COPIAR/PEGAR

1. **En Draw.io:** Busca "Entity" o usa rectángulos
2. **Copia el texto** de cada tabla de arriba
3. **Pega como texto** dentro de cada forma
4. **Aplica los colores** según el código de cada sección
5. **Ajusta el tamaño** para que el texto se vea bien

## 📐 CONFIGURACIÓN DE FORMATO

### Para títulos de tabla:
- **Font:** Arial Bold
- **Size:** 12pt
- **Color:** #000000 (Negro)

### Para campos:
- **Font:** Arial Regular  
- **Size:** 10pt
- **Color:** #333333 (Gris oscuro)

### Para Foreign Keys:
- **Font:** Arial Italic
- **Size:** 10pt
- **Color:** #0066CC (Azul)

¡Ahora tienes todas las plantillas listas para crear tu diagrama!
