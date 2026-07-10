# MSA Automotriz Asistencia

Sistema de control de asistencia construido con Laravel 11, FilamentPHP y Livewire.

## Requisitos

- PHP 8.3 o superior
- Composer 2.x
- Node.js 20 o superior
- MySQL 8 / MariaDB compatible

## Instalación desde cero

Ejecuta estos comandos en orden:

```bash
git clone <url-del-repositorio>
cd sistema_asistencia_msa
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
npm run build
php artisan storage:link
php artisan serve
```

## Qué hace cada comando

`git clone <url-del-repositorio>` descarga el proyecto en tu máquina.

`cd sistema_asistencia_msa` entra a la carpeta del proyecto.

`composer install` instala las dependencias PHP de Laravel, Filament y Spatie.

`npm install` instala las dependencias frontend para Vite y PWA.

`cp .env.example .env` crea el archivo de entorno real desde la plantilla.

`php artisan key:generate` genera la clave de cifrado de Laravel.

`php artisan migrate --seed` crea todas las tablas y carga los datos iniciales.

`npm run build` compila los assets para producción.

`php artisan storage:link` publica el almacenamiento para imágenes y archivos.

`php artisan serve` levanta el servidor local de desarrollo.

## Configuración incluida

- `.env.example` y `.env` listos para Laravel 11
- MySQL como base de datos principal
- Sesiones, cache y colas en base de datos
- Zona horaria `America/Lima`
- Roles y permisos iniciales
- Empresa de ejemplo
- Sede principal
- Horario administrativo
- Token QR inicial
- Configuración de GPS y notificaciones en `organization.settings`
- Logo por defecto en `public/images/logo-default.svg`

## Credenciales iniciales

- Administrador: `admin@msaautomotriz.com`
- Contraseña: `Admin123*`

- Usuario de prueba: `empleado@msaautomotriz.com`
- Contraseña: `User123*`

## Acceso

Panel de administración: `http://localhost/admin`

## Roles iniciales

- `super_admin`
- `admin`
- `rh`
- `supervisor`
- `empleado`

## Notas

- Si el puerto por defecto del servidor está ocupado, ejecuta `php artisan serve --host=127.0.0.1 --port=8001`.
- La configuración de correo SMTP en `.env` está preparada para ajustarse a tu servidor real.

## Licencia

Software propietario de MSA Automotriz.

## Objetivo del Software

Sistema de gestión de asistencia para empresas automotrices, que permite registrar y monitorear la puntualidad, ausencias y horarios de los empleados mediante geolocalización y notificaciones.

## Funcionalidades principales

- Registro de entrada y salida con geolocalización
- Generación de reportes de asistencia por empleado y periodo
- Notificaciones automáticas por correo electrónico
- Gestión de permisos y vacaciones
- Panel de control administrativo con estadísticas en tiempo real
- Sistema de autenticación y autorización basado en roles
- Geolocalización para verificación de ubicación mediante GPS
- Generación de reportes PDF y Excel
- Notificaciones automáticas por correo electrónico

## Requisitos del sistema

- PHP 8.3 o superior
- MySQL 8 / MariaDB compatible
- Node.js 20 o superior
- Navegador moderno (Chrome, Firefox, Edge, Safari)
- Extensión PHP `fileinfo` habilitada
- Extensión PHP `zip` habilitada
- Permisos de escritura en el directorio `storage`
- Permisos de escritura en el directorio `bootstrap/cache`