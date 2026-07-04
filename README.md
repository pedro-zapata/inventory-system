# 📦 Sistema de Inventario

Sistema web de gestión de inventario construido con PHP nativo orientado a objetos (sin frameworks) y MySQL, diseñado para demostrar dominio de arquitectura en capas, integridad transaccional de datos y buenas prácticas de desarrollo backend.

![PHP](https://img.shields.io/badge/PHP-8.2-777BB4?style=flat&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8.0-4479A1?style=flat&logo=mysql&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-ES6-F7DF1E?style=flat&logo=javascript&logoColor=black)
![License](https://img.shields.io/badge/license-MIT-green)

---

## 📸 Vista previa

### Dashboard
![Dashboard](docs/screenshots/dashboard-overview.png)

### Login
![Login](docs/screenshots/login.png)

### Gestión de productos
![Productos](docs/screenshots/products-list.png)

### Historial de movimientos
![Movimientos](docs/screenshots/inventory-history.png)

---

## 🧠 Objetivo del proyecto

Este sistema fue construido intencionalmente **sin un framework como Laravel o Symfony**, con el objetivo de demostrar comprensión de los fundamentos que esos frameworks abstraen: enrutamiento manual, patrón MVC implementado desde cero, conexión segura a base de datos con PDO, control de acceso basado en roles, y — el punto más importante — **transacciones SQL para garantizar la integridad del inventario**.

## 🛠️ Tecnologías utilizadas

| Categoría | Tecnología |
|---|---|
| Backend | PHP 8.2+ (POO), Composer |
| Base de datos | MySQL 8, PDO con prepared statements |
| Frontend | HTML5, CSS3, JavaScript |
| Dependencias | `vlucas/phpdotenv` para variables de entorno |
| Control de versiones | Git (Conventional Commits) |

## 🏗️ Arquitectura

El proyecto sigue una arquitectura **MVC en capas**, con una capa adicional de **Services** para lógica de negocio compleja (como las transacciones de inventario):

public/ (front controllers)  
→ Controllers (validan input, orquestan la respuesta)  
→ Services (lógica de negocio: ej. registrar movimiento de forma atómica)  
→ Models (acceso a datos vía PDO)  
→ MySQL  
→ Views (renderizado HTML)

**Decisiones de diseño relevantes:**
- El `stock_quantity` de un producto **nunca se edita manualmente** desde el formulario de edición — solo se modifica a través del módulo de Entradas/Salidas, garantizando que el historial de movimientos siempre sea la fuente de verdad del stock.
- Los movimientos de inventario se registran dentro de una **transacción SQL** (`beginTransaction` / `commit` / `rollBack`): si falla el ajuste de stock, el movimiento completo se revierte, evitando estados inconsistentes.
- No se permite eliminar categorías con productos asociados, ni productos con movimientos registrados — previene datos huérfanos.
- Todas las rutas dependen de una constante `BASE_URL` centralizada desde `.env`, por lo que el proyecto es portable a cualquier carpeta, dominio o entorno de hosting sin tocar el código.

## 🗄️ Modelo de base de datos

![ER Diagram](docs/er-diagram.png)

**Entidades principales:** `roles`, `users`, `categories`, `products`, `inventory_movements`.

Reglas de integridad clave:
- `products.stock_quantity` se actualiza exclusivamente mediante `inventory_movements`.
- `inventory_movements.movement_type` restringido a `IN` / `OUT` vía `ENUM`.
- Relaciones 1:N con claves foráneas en todas las tablas (`ON DELETE RESTRICT` implícito por diseño de negocio, no solo por motor).

## ⚙️ Instalación

### Requisitos previos
- PHP 8.2 o superior
- MySQL 8
- Composer
- Servidor local (Laragon, XAMPP o similar)

### Pasos

```bash
# 1. Clonar el repositorio
git clone https://github.com/pedro-zapata/inventory-system.git
cd inventory-system

# 2. Instalar dependencias
composer install

# 3. Configurar variables de entorno
cp .env.example .env
# Edita .env con tus credenciales de MySQL y tu APP_URL

# 4. Importar la base de datos
mysql -u root -p < database/schema.sql
mysql -u root -p < database/seed_data.sql

# 5. Levantar el servidor (ejemplo con el servidor embebido de PHP)
php -S localhost:8000 -t public
```

Si usas Laragon/XAMPP, coloca el proyecto dentro de tu carpeta `www/` o `htdocs/` y accede vía `http://localhost/inventory-system/public/`.

⚠️ **Importante:** el `document root` de producción debe apuntar directo a la carpeta `public/`. En este repo se incluyen archivos `.htaccess` que restringen el acceso directo a la raíz del proyecto cuando se sirve el árbol completo (como ocurre en un entorno local con Laragon).

## 👤 Usuarios de prueba

| Rol | Correo | Contraseña |
|---|---|---|
| Administrador | admin@inventory.test | Password123 |
| Almacenista | almacen@inventory.test | Password123 |

## 📋 Funcionalidades

- ✅ Autenticación con sesiones y contraseñas hasheadas (`password_hash`)
- ✅ Control de acceso basado en roles (Admin / Almacenista)
- ✅ CRUD completo de categorías, con validación de nombre único
- ✅ CRUD completo de productos, con validación de SKU único
- ✅ Registro de entradas y salidas de inventario
- ✅ Transacciones SQL atómicas para mantener integridad del stock
- ✅ Validación de stock insuficiente antes de registrar salidas
- ✅ Protección contra eliminación de registros con dependencias (categorías con productos, productos con movimientos)
- ✅ Dashboard con métricas: productos totales, categorías, stock bajo, movimientos del día
- ✅ Alertas visuales de stock bajo
- ✅ Historial completo de movimientos con filtros visuales por tipo

## 🔮 Mejoras futuras

- [ ] Paginación en listados de productos y movimientos
- [ ] Búsqueda y filtros en tiempo real (AJAX) en el catálogo de productos
- [ ] Exportación de reportes a PDF/Excel
- [ ] Soporte para múltiples almacenes/sucursales
- [ ] Relación de proveedores por producto (N:M)
- [ ] Notificaciones automáticas por correo cuando el stock llegue al mínimo
- [ ] Migración a un framework (Laravel) como proyecto comparativo, manteniendo este repo como referencia de fundamentos
- [ ] Tests unitarios con PHPUnit para los servicios críticos (`InventoryService`)

## 📄 Licencia

Este proyecto está bajo la licencia MIT. Ver el archivo [LICENSE](LICENSE) para más detalles.

---

Desarrollado por **Pedro Durango Zapata Villarreal** — TSU en Desarrollo de Software Multiplataforma, Universidad Tecnológica de Durango.