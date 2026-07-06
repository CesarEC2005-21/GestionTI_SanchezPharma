# Sistemas de Gestión del Proyecto Sánchez Pharma

Basado en el análisis completo del proyecto Laravel, los sistemas de gestión identificados son:

---

## 1. Gestión de Ventas / Atención al Cliente
- **Ubicación**: `app/Http/Controllers/Cliente/OrderController.php`, `CheckoutController.php`
- **Descripción**: Control del proceso de ventas, desde el carrito hasta la finalización del pedido, incluyendo seguimiento de órdenes.
- **Encargados**: Vendedor / Atencion al Cliente

---

## 2. Gestión de Inventario
- **Ubicación**: `app/Http/Controllers/Admin/ProductController.php`, `CategoryController.php`
- **Descripción**: Administración de productos farmacéuticos, categorías, stock, precios y productos destacados.
- **Encargados**: Administrador de Inventario / Farmacéutico

---

## 3. Gestión de Usuarios y Autenticación
- **Ubicación**: `app/Http/Controllers/Admin/UserController.php`, `RegisterController.php`, `LoginController.php`
- **Descripción**: Registro, login, autenticación de clientes y administradores, gestión de perfiles.
- **Encargados**: Administrador del Sistema

---

## 4. Gestión de Sedes
- **Ubicación**: `app/Http/Controllers/Admin/SedeController.php`
- **Descripción**: Administración de las diferentes sucursales/farmacias, incluyendo ubicación (latitud/longitud).
- **Encargados**: Administrador General / Gerente de Sucursal

---

## 5. Gestión de Pedidos
- **Ubicación**: `app/Http/Controllers/Admin/OrderController.php`, `OrdenDetalle`, `OrdenHistorial`
- **Descripción**: Seguimiento, actualización de estados, historial de cambios en pedidos.
- **Encargados**: Administrador de Pedidos / Encargado de Despacho

---

## 6. Gestión de Pagos
- **Ubicación**: `app/Models/Payment.php`, migraciones de pagos
- **Descripción**: Procesamiento y registro de pagos asociados a pedidos.
- **Encargados**: Contador / Administrador Financiero

---

## 7. Gestión de Valoraciones
- **Ubicación**: `app/Http/Controllers/Cliente/ValoracionController.php`
- **Descripción**: Sistema de reviews/rating de productos por parte de clientes.
- **Encargados**: Cliente (Usuario Final) / Administrador (Moderación)

---

## 8. Gestión de Contacto y Mensajes
- **Ubicación**: `app/Http/Controllers/Admin/MessageController.php`, `ContactController.php`
- **Descripción**: Formulario de contacto, gestión de mensajes recibidos, publicación en sitio público.
- **Encargados**: Servicio al Cliente / Administrador

---

## 9. Gestión de Reportes
- **Ubicación**: `app/Http/Controllers/Admin/ReportController.php`, `app/Exports/SalesExport.php`
- **Descripción**: Reportes de ventas, exportación a Excel, análisis por períodos.
- **Encargados**: Gerente / Administrador / Contador

---

## 10. Gestión de Carrito de Compras
- **Ubicación**: `app/Http/Controllers/Cliente/CartController.php`
- **Descripción**: Agregar, actualizar, eliminar productos del carrito de compras.
- **Encargados**: Cliente (Usuario Final)

---

## Resumen

| # | Sistema de Gestión |
|---|---------------------|
| 1 | Gestión de Ventas / Atención al Cliente |
| 2 | Gestión de Inventario |
| 3 | Gestión de Usuarios y Autenticación |
| 4 | Gestión de Sedes |
| 5 | Gestión de Pedidos |
| 6 | Gestión de Pagos |
| 7 | Gestión de Valoraciones |
| 8 | Gestión de Contacto y Mensajes |
| 9 | Gestión de Reportes |
| 10 | Gestión de Carrito de Compras |

---

*Proyecto desarrollado con Laravel 11 y MySQL*