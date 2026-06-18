# Portal de Páginas Web Favoritas

Proyecto desarrollado para la materia INF560 - Desarrollo Web Backend.

## Autor

Nombre: Roberto Roly Copa M

## Descripción

Aplicación web desarrollada con Laravel, Breeze y PostgreSQL que permite a cada usuario autenticado gestionar su propia lista de sitios web favoritos.

Cada usuario puede crear, listar, editar, eliminar, buscar y filtrar sus sitios favoritos.

## Tecnologías utilizadas

- Laravel
- PHP 8.3 o superior
- PostgreSQL
- Laravel Breeze
- Blade
- Tailwind CSS
- Git y GitHub

## Requisitos

- PHP 8.3 o superior
- Composer
- Node.js y npm
- PostgreSQL
- Extensión pdo_pgsql habilitada

## Instalación

Clonar el repositorio:
git clone URL_DEL_REPOSITORIO
cd portal-favoritos

Instalar dependencias:
composer install
npm install

Copiar archivo de entorno:
cp .env.example .env

Generar clave:
php artisan key:generate

Ejecutar migraciones y seeders:
php artisan migrate:fresh --seed

## Usuario de prueba

Correo: demo@example.com
Contraseña: password

## Funcionalidades

- Registro de usuarios
- Inicio de sesión
- Cierre de sesión
- Recuperación de contraseña mediante Breeze
- CRUD de sitios favoritos
- Validación con Form Request
- Mensajes flash
- Búsqueda por título
- Filtro por categoría
- Marcado de sitios destacados
- Protección de rutas con middleware auth
- Aislamiento de datos por usuario