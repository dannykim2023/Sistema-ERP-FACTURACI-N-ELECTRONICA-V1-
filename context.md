# Sistema ERP MVP - Contexto del Proyecto

<!-- Pegar aquí el contenido del contexto -->
# ERP MVP - Contexto del Proyecto

## Descripción del proyecto

Este proyecto consiste en el desarrollo de un **ERP SaaS minimalista para pequeñas y medianas empresas en Perú**.

El objetivo es crear un sistema **modular, simple, adaptable y escalable** que permita gestionar:

- ventas
- inventario
- compras
- finanzas
- contactos
- reportes

El sistema debe ser **genérico** para adaptarse a diferentes tipos de negocios:

- empresas de servicios
- tiendas
- distribuidores
- ferreterías
- pequeñas empresas

No se busca replicar exactamente ningún software existente, pero el diseño UX/UI se inspira en sistemas modernos tipo SaaS como Alegra.

---

# Enfoque actual del desarrollo

En esta fase del proyecto el objetivo es **diseñar únicamente la interfaz UX/UI del sistema ERP**.

NO se debe implementar aún:

- lógica de negocio
- integraciones
- validaciones complejas
- estructura completa de base de datos

El objetivo es construir **la estructura visual completa del sistema**.

---

# Stack tecnológico

El sistema utiliza el siguiente stack:

Backend:
- Laravel

Frontend:
- Blade
- Livewire
- TailwindCSS
- Alpine.js

Base de datos:
- MySQL

Otros:
- Redis (para caché y colas en fases posteriores)

---

# Principios de diseño

El diseño debe seguir los siguientes principios:

- minimalista
- profesional
- estilo SaaS moderno
- interfaz limpia
- navegación rápida
- diseño responsive
- iconos ligeros
- experiencia fluida sin recargas

Inspiración visual en dashboards modernos.

---

# Estructura general de interfaz

La interfaz debe tener:

1. Sidebar lateral izquierda
2. Barra superior (topbar)
3. Contenedor principal de contenido

La topbar debe incluir:

- buscador global
- notificaciones
- menú de usuario

El sidebar debe contener los módulos principales del ERP.

---

# Moneda del sistema

El sistema utiliza la moneda:

Soles peruanos (S/)

Formato esperado:

S/ 150.00

---

# Facturación electrónica

El sistema implementará facturación electrónica para Perú.

Sin embargo:

La facturación **no será implementada directamente**.

Se utilizará **una API externa de facturación electrónica** compatible con SUNAT.

Por ahora solo se debe diseñar la interfaz de emisión de comprobantes.

---

# Módulos del ERP

El sistema tendrá los siguientes módulos principales:

## Dashboard

Pantalla principal con métricas:

- ventas del día
- ingresos del mes
- últimos comprobantes
- productos con bajo stock
- actividad reciente

Debe usar tarjetas (cards) y diseño tipo grid.

---

## Ventas

Submódulos:

- Comprobantes
- Cotizaciones
- Clientes

Comprobantes incluye:

- Facturas
- Boletas
- Notas de crédito
- Notas de débito

Debe existir una pantalla para **crear comprobantes** con diseño moderno.

---

## Contactos

Gestión de personas y empresas.

Submódulos:

- Clientes
- Proveedores

Este módulo debe ser genérico para reutilizar contactos en múltiples partes del sistema.

---

## Inventario

Submódulos:

- Productos
- Categorías
- Movimientos de stock

Permite gestionar productos y control de inventario.

---

## Compras

Submódulos:

- Órdenes de compra
- Registrar compra

Permite registrar compras a proveedores.

---

## Finanzas

Submódulos:

- Caja
- Ingresos
- Gastos
- Bancos

Debe permitir registrar movimientos financieros básicos.

---

## Reportes

Submódulos:

- Ventas
- Inventario
- Finanzas

Debe incluir tablas y filtros.

---

## Administración

Submódulos:

- Usuarios
- Empresa
- Configuración

Permite configurar el sistema.

---

# Componentes UI reutilizables

El sistema debe crear componentes reutilizables para:

- cards
- tablas
- formularios
- botones
- inputs
- dropdowns
- modales
- badges
- alertas
- paginación

Todos los componentes deben usar TailwindCSS.

---

# Diseño de tablas

Las tablas deben incluir:

- buscador
- filtros
- paginación
- acciones

Acciones comunes:

- ver
- editar
- eliminar

---

# Formularios

Los formularios deben tener:

- etiquetas claras
- espaciado adecuado
- validaciones visuales
- agrupación lógica de campos

Muchos formularios deben abrirse dentro de **modales**.

---

# Componentes Livewire

Se deben crear componentes Livewire para:

- Crear contacto
- Crear producto
- Crear comprobante
- Registrar compra

Estos componentes deben permitir interacción dinámica sin recargar la página.

---

# Diseño de facturación

La pantalla de facturación debe incluir:

Panel izquierdo:
búsqueda de productos

Panel central:
tabla de productos agregados

Panel derecho:
resumen de venta

La tabla debe mostrar:

- producto
- cantidad
- precio
- impuesto
- subtotal

Debajo deben mostrarse:

- subtotal
- impuestos
- total

Todos los valores deben mostrarse en **Soles (S/)**.

---

# Estructura de vistas esperada

Las vistas Blade deben organizarse en:

resources/views/

layouts/
dashboard/

modulos/
ventas/
contactos/
inventario/
compras/
finanzas/
reportes/
administracion/

---

# Objetivo actual

El objetivo del agente es:

Diseñar **todas las vistas del ERP con UX/UI moderno** utilizando:

- Blade
- TailwindCSS
- Livewire
- Alpine.js

Sin implementar aún lógica de negocio.

El resultado debe parecer un **dashboard SaaS profesional listo para ser conectado al backend**.