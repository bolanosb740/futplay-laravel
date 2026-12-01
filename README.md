# FUTPLAY

Plataforma web para organizar torneos de microfútbol, hecha con Laravel. Incluye registro e inicio de sesión con roles (administrador, organizador, árbitro, entrenador y jugador), CRUD de torneos con base de datos MySQL y reporte en PDF.

## Requisitos

- PHP 8.2 o superior
- Composer
- XAMPP (Apache y MySQL) o cualquier servidor MySQL/MariaDB
- Git

## Instalación

1. Clonar el repositorio y entrar a la carpeta:

   ```
   git clone https://github.com/bolanosb740/futplay-laravel.git
   cd futplay-laravel
   ```

2. Instalar las dependencias:

   ```
   composer install
   ```

3. Crear el archivo de configuración:

   ```
   copy .env.example .env
   php artisan key:generate
   ```

4. Iniciar MySQL, abrir phpMyAdmin e importar el archivo `database/futplay_base_datos.sql`. Crea la base `futplay` con sus tablas y roles.

5. En el archivo `.env`, dejar esta configuración (valores por defecto de XAMPP):

   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=futplay
   DB_USERNAME=root
   DB_PASSWORD=
   SESSION_DRIVER=file
   CACHE_STORE=file
   QUEUE_CONNECTION=sync
   ```

6. Crear el administrador de prueba:

   ```
   php artisan db:seed
   ```

7. Iniciar el servidor y abrir http://127.0.0.1:8000

   ```
   php artisan serve
   ```

## Usuario de prueba

- Administrador: `admin@futplay.com` / `Admin2026*`
- Los demás roles se crean desde la página de registro.

## Funcionalidades

- Registro con contraseña encriptada e inicio de sesión con la librería Auth de Laravel y protección `@csrf`.
- Paneles por rol, protegidos con sesión.
- CRUD de torneos (crear, listar, editar y eliminar) guardado en MySQL. El organizador gestiona sus torneos; el administrador, todos.
- Reporte de torneos en PDF.