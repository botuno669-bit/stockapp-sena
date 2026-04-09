# StockApp SENA - Sistema de Gestión de Inventarios

### Descripción del Proyecto
StockApp SENA es una aplicación web empresarial diseñada para la gestión eficiente de inventarios, compras y ventas. El sistema permite el control total de existencias, seguimiento de movimientos, administración de proveedores y clientes, y generación de reportes financieros y operativos.

### Características Principales
- **Dashboard Corporativo:** Visualización de KPIs (Productos Totales, Stock Crítico, Entradas y Salidas).
- **Control de Inventario:** Gestión de Categorías, Subcategorías y Productos con control de STOCK MÍNIMO Alerta.
- **Gestión de Terceros:** Módulo de Clientes y Proveedores.
- **Auditoría de Movimientos:** Historial detallado de todas las transacciones realizadas.
- **Facturación Profesional:** Generación de facturas de venta y actas de recepción de mercancía listas para imprimir.
- **Interfaz Premium:** Diseño vertical moderno con estética minimalista corporativa.

### Tecnologías Utilizadas
- **Framework:** Laravel 11 / 13
- **Frontend:** Blade, Bootstrap 5, Javascript
- **Estilos:** CSS3 Premium (Premium UI Design)
- **Base de Datos:** PostgreSQL
- **Iconografía:** Bootstrap Icons

### Requisitos de Instalación
1. Clonar el repositorio.
2. Ejecutar `composer install` para dependencias de PHP.
3. Ejecutar `npm install && npm run build` para los assets del frontend.
4. Crear el archivo `.env` (duplicar `.env.example`).
5. Generar la llave: `php artisan key:generate`.
6. Configurar la base de datos en el archivo `.env`.
7. Ejecutar migraciones y seeders: `php artisan migrate --seed`.
8. Iniciar el servidor: `php artisan serve`.

### Credenciales de Acceso (Admin)
- **Usuario:** `admin@admin.com`
- **Contraseña:** `password123`

---
*Proyecto desarrollado para el proceso de formación SENA.*
