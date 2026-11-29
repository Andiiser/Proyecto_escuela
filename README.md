# Sistema de registro institucional

Sistema web para registrar estudiantes y acudientes, matricularlos en cursos, controlar los pagos de matrícula y pensiones y generar reportes por salón, con una API REST para la aplicación móvil.

| Campo | Detalle |
|---|---|
| Autora y responsable del proyecto | Andrea Camila Serna Sierra |
| Programa | Análisis y Desarrollo de Software (ADSO) · SENA |
| Ficha | 3235883 |
| Evidencia | GA8-220501096-AA1-EV01 · Desarrollar software a partir de la integración de sus módulos componentes |
| Institución (caso de estudio) | I.E. Manuel José del Castillo |
| Repositorio | https://github.com/Andiiser/Proyecto_escuela (rama `laravel`) |

## Módulos

- **Autenticación:** inicio de sesión con roles administrador y secretaria.
- **Estudiantes y acudientes:** registro, edición, ficha y cambio de estado.
- **Cursos y matrículas:** cursos por año lectivo y matrícula de estudiantes.
- **Pagos:** registro de pagos, estado de cuenta y recibo.
- **Reportes:** listado de estudiantes por salón.
- **API REST:** servicios para la aplicación móvil con Laravel Sanctum (ver [docs/API.md](docs/API.md)).

## Tecnologías

PHP 8.5, Laravel 13 (MVC), MySQL, plantillas Blade, Laravel Sanctum y PHPUnit.

## Instalación (Windows)

```powershell
composer install
copy .env.example .env      # luego configurar DB_CONNECTION=mysql, DB_DATABASE=sistema_registro, DB_USERNAME y DB_PASSWORD
php artisan key:generate
php artisan migrate --seed
php -S 127.0.0.1:8000 -t public
```

Usuarios de prueba creados por el seeder: `admin@colegio.test` y `secretaria@colegio.test` (contraseña `password`).

## Pruebas

```powershell
php artisan test
```

## Autoría y créditos

- **Andrea Camila Serna Sierra:** autora y responsable del proyecto. Análisis y requisitos, diseño del sistema, prototipo HTML/CSS/JS (rama `main`), base de datos, creación del proyecto Laravel, desarrollo de los módulos paso a paso, ejecución de pruebas y entrega de la evidencia.
- **Claude (Anthropic), asistente de IA:** guió el desarrollo y proporcionó, bajo la dirección de la autora, el código de referencia de los módulos y las pruebas, que ella escribió en el proyecto, ejecutó y verificó paso a paso, además de la base de la documentación.
- **Laravel:** la estructura base del proyecto proviene del esqueleto oficial de Laravel, software de código abierto con licencia [MIT](https://opensource.org/licenses/MIT).