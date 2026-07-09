# Arquitectura Objetivo - MSA Automotriz Asistencia

## Estado actual del repositorio

El proyecto ya cuenta con una base funcional en Laravel 11, FilamentPHP v3, Livewire 3, autenticación web y un flujo inicial de asistencia por QR y GPS. Sin embargo, la base actual todavía no cubre todos los requisitos empresariales solicitados para producción.

Lo que ya existe y se puede reutilizar:

- Estructura Laravel 11 con Vite.
- Panel admin Filament.
- Modelos base para organizaciones, sedes, usuarios, empleados, horarios, feriados, asistencias, anuncios y tokens QR.
- Servicio inicial de asistencia.
- Seeders iniciales para empresa, sede, horario, roles y usuarios.
- Soporte PWA base.

Lo que falta para cumplir el alcance completo:

- Catálogos persistentes de áreas, cargos y configuraciones del sistema.
- Flujo completo de sesiones activas y cierre de otros dispositivos.
- 2FA opcional y recuperación de contraseña refinada.
- Auditoría centralizada con bitácora consultable desde el panel.
- Backups automatizados y descarga desde Filament.
- Reportes PDF, Excel y CSV con filtros avanzados.
- API REST protegida y lista para integraciones.
- Eventos, listeners, jobs y notificaciones de negocio.
- Control granular de permisos desde Filament.
- UI empresarial completa con dashboards, widgets y mapas.

## Principios de diseño

- Separación estricta de responsabilidades.
- Dominio primero, interfaz después.
- Reglas de negocio dentro de services y actions, no en controllers.
- Lecturas optimizadas con eager loading y cache donde aplique.
- Escrituras por medio de form requests, policies, events y jobs.
- Módulos independientes y ampliables.

## Estructura de carpetas objetivo

```text
app/
  Actions/
  Console/
  Events/
  Exceptions/
  Filament/
    Pages/
    Resources/
    Widgets/
  Http/
    Controllers/
    Middleware/
    Requests/
    Resources/
  Jobs/
  Listeners/
  लाइवwire/
  Models/
  Notifications/
  Policies/
  Providers/
  Repositories/
  Services/
  Support/
database/
  factories/
  migrations/
  seeders/
resources/
  views/
  js/
  css/
routes/
tests/
```

## Dominios funcionales

### 1. Seguridad y acceso

- Login, logout, remember me.
- Reset password.
- Verificación de correo.
- 2FA opcional.
- Bloqueo temporal por intentos fallidos.
- Control de sesiones activas.
- Cierre de otros dispositivos.
- Roles y permisos administrables desde Filament.

### 2. Organización

- Empresa.
- Sucursales.
- Configuración general.
- Logo, colores, zona horaria, correo, teléfono, dirección.
- Parámetros QR y GPS.

### 3. Recursos Humanos

- Empleados.
- Áreas.
- Cargos.
- Supervisores.
- Horarios.
- Historial de cambios.
- Estado y fotografía comprimida.

### 4. Asistencia

- QR dinámico por sede.
- Geocerca por sucursal.
- Entrada y salida.
- Registro de ubicación, IP, navegador, sistema operativo, conexión y batería si está disponible.
- Validación contra QR expirada y no reutilizable.
- Bloqueo de capturas antiguas por TTL.

### 5. Permisos y ausencias

- Vacaciones.
- Permisos.
- Licencias.
- Descansos médicos.
- Flujos de aprobación.

### 6. Reportes y analítica

- Dashboard en tiempo real.
- Ranking de puntualidad.
- Empleado del mes.
- Mapas de asistencias.
- Exportación PDF, Excel y CSV.

### 7. Notificaciones

- Correo electrónico.
- Push notifications.
- Avisos por tardanza, ausencia, aprobación y eventos del sistema.

### 8. Auditoría y respaldo

- Bitácora de cambios.
- Registro de IP, usuario, navegador y dispositivo.
- Backups programados de base de datos y archivos.

### 9. API

- Sanctum.
- Endpoints listos para ERP, nómina, Power BI y móviles.

## Modelo de datos recomendado

### Tablas principales ya presentes

- organizations
- branches
- users
- schedules
- employees
- attendance_tokens
- attendances
- holidays
- announcements
- audit_logs

### Tablas que deben agregarse o formalizarse

- roles
- permissions
- model_has_roles
- model_has_permissions
- role_has_permissions
- sessions
- cache
- jobs
- failed_jobs
- password_reset_tokens
- personal_access_tokens
- areas
- positions
- devices
- device_user_sessions
- attendance_attempts
- attendance_events
- leave_requests
- leave_approvals
- backups
- notification_logs

## Relaciones clave

- Organization hasMany Branch.
- Organization hasMany Employee.
- Organization hasMany WorkSchedule.
- Branch belongsTo Organization.
- Branch hasMany Employee.
- Branch hasMany AttendanceToken.
- WorkSchedule belongsTo Organization.
- WorkSchedule hasMany Employee.
- Employee belongsTo User.
- Employee belongsTo Organization.
- Employee belongsTo Branch.
- Employee belongsTo WorkSchedule.
- Attendance belongsTo Employee.
- Attendance belongsTo Organization.
- Attendance belongsTo Branch.

## Patrón de capas

### Controllers

Solo reciben request, delegan y devuelven respuesta.

### Form Requests

Validan y autorizan entradas del usuario.

### Services

Contienen reglas de negocio transversales.

### Repositories

Encapsulan consultas complejas y lecturas optimizadas.

### Policies

Protegen acceso a recursos.

### Events y Listeners

Desacoplan acciones como notificaciones, auditoría y sincronización.

### Jobs

Procesan exportaciones, backups, notificaciones y tareas programadas.

## Orden de implementación recomendado

1. Seguridad, autenticación y permisos.
2. Organización, sedes, áreas y cargos.
3. Empleados y horarios.
4. QR dinámico y geocerca.
5. Asistencia y auditoría.
6. Permisos, vacaciones y aprobaciones.
7. Dashboard, reportes y mapas.
8. Notificaciones, backups y automatización.
9. API y documentación final.

## Notas de compatibilidad

- Laravel 11.
- PHP 8.3+.
- MySQL.
- FilamentPHP v3.
- Livewire 3.
- TailwindCSS.
- Alpine.js.
- Sanctum.
- Spatie Permission.
- PWA.

## Estado funcional actual

Con el estado actual del proyecto ya es posible:

- Instalar dependencias.
- Ejecutar migraciones y seeders.
- Ingresar al panel de administración.
- Acceder con el administrador inicial y un usuario de prueba.

Lo siguiente para llegar al alcance completo es completar los módulos empresariales definidos arriba de forma incremental y validada por pruebas.