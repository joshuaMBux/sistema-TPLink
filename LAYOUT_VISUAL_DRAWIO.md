# 🖼️ LAYOUT VISUAL PARA DRAW.IO

## 📐 POSICIONAMIENTO EXACTO EN DRAW.IO

### Coordenadas sugeridas (en pixeles desde esquina superior izquierda):

```
SUPERIOR IZQUIERDA        SUPERIOR CENTRO         SUPERIOR DERECHA
┌─ INVENTARIO ─┐         ┌─ SOPORTE ─┐           ┌─ EQUIPOS RED ─┐
│ proveedores  │         │ tickets_   │           │ equipos_red   │
│ (100, 100)   │         │ soporte    │           │ (900, 100)    │
│              │         │ (500, 100) │           │               │
│ productos    │         └────────────┘           └───────────────┘
│ (100, 300)   │
│              │
│ movimientos_ │
│ inventario   │
│ (100, 500)   │
└──────────────┘

CENTRO IZQUIERDA          CENTRO                  CENTRO DERECHA
┌─ CLIENTES ─┐           ┌─ CORE ─┐              ┌─ PLANES ─┐
│ clientes   │           │ users  │              │ planes_   │
│ (300, 350) │           │ (500,  │              │ internet  │
│            │           │ 350)   │              │ (700, 350)│
│ contratos  │           │        │              │           │
│ (300, 550) │           │ zonas  │              │ plan_     │
│            │           │ (500,  │              │ internets │
└────────────┘           │ 550)   │              │ (700, 550)│
                         └────────┘              └───────────┘

INFERIOR COMPLETO
┌─────────────────── FINANZAS ───────────────────┐
│ deudas        pagos         facturas           │
│ (200, 750)    (400, 750)    (600, 750)        │
│                                                │
│ promesas_pago otros_ingresos gastos            │
│ (200, 950)    (400, 950)    (600, 950)        │
└────────────────────────────────────────────────┘

DERECHA INFERIOR
┌─ NOTIFICACIONES ─┐
│ notificaciones   │
│ (850, 750)       │
└──────────────────┘
```

---

## 🎨 CÓDIGO VISUAL ASCII COMPLETO

```
    [INVENTARIO]          [SOPORTE]          [EQUIPOS RED]
    ┌─proveedores─┐       ┌─tickets──┐       ┌─equipos_red─┐
    │             │       │soporte   │       │             │
    │─productos───│       └──────────┘       └─────────────┘
    │             │              │                    │
    │─movimientos─│              │                    │
    │inventario   │              │                    │
    └─────────────┘              │                    │
           │                     │                    │
           │                     │                    │
           │                     ▼                    │
   [CLIENTES]◄══════════► [USERS] ◄══► [ZONAS]       │
   ┌─clientes──┐          ┌─────┐       ┌─────┐      │
   │           │          │     │       │     │      │
   │─contratos─┤          └─────┘       └─────┘      │
   │           │              │             │        │
   └───────────┘              │             │        │
           │                  │             ▼        │
           │                  │        [PLANES]◄─────┘
           │                  │        ┌─planes──┐
           │                  │        │internet │
           │                  │        │         │
           │                  │        │─plan_───│
           │                  │        │internets│
           │                  │        └─────────┘
           │                  │             │
           ▼                  ▼             ▼
    [─────────────── FINANZAS ───────────────────]
    ┌─deudas──┐  ┌─pagos───┐  ┌─facturas─┐  ┌─notif──┐
    │         │  │         │  │          │  │icacion │
    │         │  │         │  │          │  │es      │
    ├─promesas│  ├─otros───┤  ├─gastos───┤  └────────┘
    │pago     │  │ingresos │  │          │
    └─────────┘  └─────────┘  └──────────┘
```

---

## 🔄 FLUJO DE CONEXIONES VISUAL

### Vista de conexiones principales:
```
                    USERS
                      │
          ┌───────────┼───────────┐
          │           │           │
          ▼           ▼           ▼
    MOVIMIENTOS   TICKETS    PAGOS
    INVENTARIO    SOPORTE

    ZONAS ──────► CLIENTES ◄────── PLANES
                     │             INTERNET
        ┌────────────┼────────────┐
        │            │            │
        ▼            ▼            ▼
    CONTRATOS   DEUDAS      NOTIFICACIONES
        │            │
        ▼            ▼
    FACTURAS ◄──── PAGOS
        │            │
        ▼            ▼
    PROMESAS_PAGO ◄─┘
```

---

## 📏 MEDIDAS EXACTAS PARA DRAW.IO

### Tamaños de tabla recomendados:
```
Tabla pequeña:  150px × 200px
Tabla mediana:  200px × 250px  
Tabla grande:   250px × 300px
```

### Espaciado entre elementos:
```
Horizontal: 150px mínimo
Vertical:   100px mínimo
Grupos:     200px mínimo
```

### Configuración de página:
```
Tamaño: A2 (1190 × 1684 px)
Orientación: Horizontal
Márgenes: 50px todos los lados
```

---

## 🎯 ZONAS DEL DIAGRAMA

### ZONA 1: SUPERIOR (Y: 50-300)
- **Inventario** (X: 50-300)
- **Soporte** (X: 400-600) 
- **Equipos Red** (X: 700-950)

### ZONA 2: CENTRO (Y: 300-600)
- **Clientes** (X: 50-250)
- **Users/Zonas** (X: 300-600)
- **Planes** (X: 650-950)

### ZONA 3: INFERIOR (Y: 600-950)
- **Finanzas** (X: 50-800)
- **Notificaciones** (X: 800-950)

---

## 🖌️ COLORES ESPECÍFICOS DRAW.IO

### Códigos hexadecimales exactos:
```
Core/Usuarios:    #E3F2FD
Clientes:         #FFF9C4
Planes:           #E8F5E8
Finanzas:         #FFF3E0
Inventario:       #F3E5F5
Equipos Red:      #EFEBE9
Soporte:          #EDE7F6
Notificaciones:   #FFEBEE
```

### Para bordes:
```
Todos los bordes: #666666 (gris medio)
Grosor: 2px
```

### Para texto:
```
Títulos: #000000 (negro)
Campos: #333333 (gris oscuro)
FK: #0066CC (azul)
```

---

## 🎪 EFECTOS VISUALES

### Sombras:
- **Activar:** Todas las tablas
- **Color:** #CCCCCC
- **Offset:** 3px, 3px
- **Blur:** 5px

### Bordes redondeados:
- **Radio:** 8px en todas las esquinas

### Gradientes (opcional):
- **Desde:** Color base
- **Hasta:** Color base + 10% más claro

---

## 📋 CHECKLIST FINAL DE LAYOUT

### Posicionamiento:
- [ ] Tablas no se superponen
- [ ] Espaciado uniforme
- [ ] Alineación visual correcta
- [ ] Grupos lógicos claros

### Colores:
- [ ] Cada grupo con su color
- [ ] Contraste legible
- [ ] Bordes visibles
- [ ] Consistency en toda la imagen

### Conexiones:
- [ ] Sin cruces innecesarios
- [ ] Líneas no pasan por encima de tablas
- [ ] Flechas apuntan correctamente
- [ ] Etiquetas legibles

### Legibilidad:
- [ ] Texto tamaño adecuado
- [ ] Nombres de campos visibles
- [ ] PK/FK claramente marcados
- [ ] Leyenda incluida

---

## 💡 TIPS FINALES

### Para mejor resultado:
1. **Comienza** con las tablas centrales (users, clientes)
2. **Posiciona** las más conectadas primero  
3. **Ajusta** posiciones antes de agregar conexiones
4. **Usa** la grilla de Draw.io para alineación
5. **Agrupa** elementos relacionados
6. **Exporta** en PNG alta resolución

### Atajos útiles en Draw.io:
- **Ctrl + G:** Agrupar selección
- **Ctrl + Shift + G:** Desagrupar
- **Alt + Arrastrar:** Duplicar elemento
- **Shift + Click:** Selección múltiple
- **Ctrl + A:** Seleccionar todo

¡Con esta guía tendrás un diagrama profesional y claro!
