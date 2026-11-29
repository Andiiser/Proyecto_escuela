# API REST del Sistema de registro institucional

API para la aplicación móvil (APK). Responde siempre en JSON.

Proyecto de Andrea Camila Serna Sierra (ADSO · SENA, ficha 3235883).

- **URL base (desarrollo):** `http://127.0.0.1:8000/api`
- **Autenticación:** token de Laravel Sanctum. Después de iniciar sesión, cada petición debe llevar los encabezados:
  - `Authorization: Bearer {token}`
  - `Accept: application/json`
- **Roles permitidos:** admin y secretaria.

## Servicios

| Método | Ruta | Descripción | Entrada | Salida |
|---|---|---|---|---|
| POST | `/login` | Inicia sesión y entrega un token (máx. 5 intentos por minuto) | `email`, `password`, `dispositivo` (opcional) | `token`, `tipo`, `usuario` |
| POST | `/logout` | Revoca el token actual | — | `mensaje` |
| GET | `/usuario` | Datos del usuario autenticado | — | `usuario` |
| GET | `/cursos` | Cursos con cupos disponibles del año | — | `data[]` |
| GET | `/estudiantes` | Estudiantes activos, paginado (20 por página) | `buscar`, `page` (opcionales) | `data[]`, `links`, `meta` |
| GET | `/estudiantes/{id}` | Ficha del estudiante con acudiente y matrículas | — | `data` |
| GET | `/matriculas/{id}/estado-cuenta` | Estado de cuenta y pagos de una matrícula | — | `matricula`, `estudiante`, `estado_de_cuenta`, `pagos[]` |
| POST | `/pagos` | Registra un pago (mismas reglas que la web) | `matricula_id`, `concepto`, `periodo`, `valor`, `fecha_pago`, `metodo_pago`, `referencia`, `notas` | `data` (201) |

## Códigos de respuesta

| Código | Significado |
|---|---|
| 200 / 201 | Correcto / pago creado |
| 401 | Sin token, token inválido o credenciales incorrectas |
| 403 | El usuario no tiene un rol permitido |
| 404 | El estudiante o la matrícula no existe |
| 422 | Datos inválidos; el cuerpo trae `message` y `errors` por campo |
| 429 | Demasiados intentos de inicio de sesión |

## Ejemplo (PowerShell)

```powershell
$r = Invoke-RestMethod -Method Post -Uri http://127.0.0.1:8000/api/login `
     -Body @{ email = 'secretaria@colegio.test'; password = 'password'; dispositivo = 'Android' }
$h = @{ Authorization = "Bearer $($r.token)"; Accept = 'application/json' }
Invoke-RestMethod -Uri 'http://127.0.0.1:8000/api/estudiantes?buscar=Laura' -Headers $h
Invoke-RestMethod -Uri 'http://127.0.0.1:8000/api/matriculas/1/estado-cuenta' -Headers $h
```

Ejemplo de respuesta de `/login`:

```json
{
  "token": "1|pdejceBbTvLEycBHQPJYJKVdrGgWYFCQ2RriqnfA58676dcb",
  "tipo": "Bearer",
  "usuario": { "id": 2, "nombre": "Secretaría", "email": "secretaria@colegio.test", "rol": "secretaria" }
}
```