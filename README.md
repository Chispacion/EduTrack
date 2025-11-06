# EduTrack

Sistema pequeño de gestión académica para profesores — demo en PHP (diseñado para XAMPP/Windows).

Última actualización: Octubre 2025

## Resumen

EduTrack es una aplicación ligera en PHP que permite a profesores gestionar una lista de estudiantes y sus notas. Incluye:

- Autenticación básica (registro/login) usando `users.json` y `password_hash`.
- Panel protegido (`dashboard.php`) para ver y añadir estudiantes.
- Almacenamiento por defecto en ficheros JSON (`users.json`, `students.json`).
- Estilos responsivos en `style.css` y pequeñas interacciones en `scripts.js`.

Esta versión es adecuada para pruebas locales y demos. No es una solución lista para producción sin las mejoras de seguridad indicadas más abajo.

## Requisitos

- PHP 7.4+ (idealmente PHP 8.x)
- Servidor web (XAMPP/Apache recomendado en Windows)
- Permisos de escritura en el directorio para que PHP pueda crear/actualizar `users.json` y `students.json`.

## Estructura de archivos

- `index.php` — Página de inicio / hero y acceso al login.
- `login.php` — Formulario de inicio de sesión; usa `users.json` y `password_verify`.
- `register.php` — Registro de profesores (crea cuentas en `users.json`).
- `dashboard.php` — Panel protegido por sesión; muestra la lista de estudiantes y permite añadir nuevos.
- `logout.php` — Cierra sesión y redirige al login.
- `style.css` — Estilos principales (variables CSS, layout responsivo).
- `scripts.js` — Comportamiento cliente: búsqueda y toggling del formulario "Agregar estudiante".
- `users.json` — Almacenamiento simple de usuarios (array de objetos {usuario, password_hash}).
- `students.json` — Almacenamiento de listas de estudiantes por usuario (mapa usuario -> array de estudiantes).
- `db.php` — (placeholder) archivo vacío actualmente — pensado para añadir conexión a base de datos en el futuro.
- `install_db.php` — (placeholder) instalador/plsql para crear tablas si se añade soporte DB.

## Formato de datos

users.json (ejemplo):

[
{
"usuario": "juan123",
"password_hash": "<hash generado por password_hash>"
}
]

students.json (ejemplo):

{
"juan123": [
{"nombre":"Juan Pérez","asignatura":"Matemáticas","nota":"4.5"},
{"nombre":"Laura Gómez","asignatura":"Ciencias","nota":"3.8"}
]
}

## Instalación y uso (local)

1. Copia todo el contenido de esta carpeta a `C:\xampp\htdocs\Edu`.
2. Asegúrate que Apache/PHP están corriendo desde XAMPP.
3. Verifica permisos: PHP debe poder escribir en `users.json` y `students.json`. Si los ficheros no existen, la aplicación intentará crearlos.
4. Abre en el navegador: `http://localhost/Edu/index.php`.
5. Regístrate desde `register.php` o añade manualmente un usuario en `users.json` (ver nota abajo).

### Crear una contraseña hasheada (opcional)

Si prefieres añadir usuarios manualmente a `users.json`, genera el hash con PHP (desde línea de comandos):

```powershell
php -r "echo password_hash('tuPassword', PASSWORD_DEFAULT) . PHP_EOL;"
```

Copia el string resultante como valor de `password_hash` en el objeto del usuario.

## Seguridad y notas importantes

- Actualmente la aplicación usa almacenamiento en ficheros JSON y sesiones PHP.
- Las contraseñas se guardan con `password_hash()` y la verificación usa `password_verify()`.
- Registro está habilitado por defecto en `register.php`. Si la app debe ser sólo para profesores autorizados, restringe o elimina el registro público (puedes requerir un "invite code").
- Recomendaciones antes de poner en producción:
  - Usar HTTPS y configurar `session.cookie_secure = 1`.
  - Establecer `session.cookie_httponly = 1` y `session.use_strict_mode = 1`.
  - No usar JSON plano en producción; migrar a MySQL/Postgres y parametrizar consultas.
  - Proteger contra CSRF (añadir tokens en formularios) y validar/escapar todas las entradas del usuario.
  - Establecer un control de acceso más estricto y registros (audit logs).

## Posibles mejoras (próximos pasos)

- Completar `db.php` y `install_db.php` para soportar almacenamiento en MySQL mediante PDO.
- Añadir edición/eliminación de estudiantes en `dashboard.php`.
- Añadir paginación y ordenamiento en la tabla de estudiantes.
- Migrar registros sensibles fuera de archivos y añadir backup/restore.
- Añadir pruebas unitarias y scripts de lint.

## Solución de problemas

- Si la página aparece en blanco: activa temporalmente errores en PHP para depuración (no dejar en producción):

```php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
```

- Si no puedes iniciar sesión: revisa `users.json` y asegúrate que `password_hash` es correcto.
- Si no se guardan estudiantes: revisa permisos de escritura en `students.json`.

## Contribuir

Si quieres que implemente alguna mejora (p. ej. soporte DB, mejor UI, export CSV, autenticación por LDAP), dime cuál prefieres y la priorizo.

---

Documentado para el proyecto EduTrack.
