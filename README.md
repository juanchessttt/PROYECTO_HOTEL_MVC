# Hotel Golden Center — Sistema de Gestión Hotelera

Proyecto reestructurado a una arquitectura **MVC ligera** en PHP + mysqli, con
soporte para 3 roles: **Administrador**, **Recepcionista** y **Huésped**.

## 1. Estructura del proyecto

```
config/         Conexión a la base de datos (único lugar con credenciales)
core/           Núcleo: Database (prepared statements), Auth (roles/sesión), helpers, bootstrap
models/         Una clase por entidad: Usuario, Habitacion, Inventario, Reserva, Factura
controllers/    Un controlador por módulo: recibe input, llama al modelo, decide qué vista mostrar
views/          Plantillas PHP puras (casi sin lógica), organizadas por rol
database/       schema.sql con la estructura completa de la base de datos
public/         Document root del servidor: aquí apunta Apache/XAMPP.
                Cada archivo es un "punto de entrada" delgado que:
                  1) exige el rol correcto (Auth::requireRole)
                  2) llama al controlador correspondiente
                  3) incluye la vista
public/assets/  CSS, JS e imágenes (todo en minúscula para evitar problemas
                de mayúsculas/minúsculas al subir a un servidor Linux)
```

## 2. Requisitos

- PHP **8.0 o superior** (se usan constructor property promotion y `match`).
- Extensión `mysqli` habilitada.

## 3. Instalación (XAMPP / WAMP / servidor local)

1. Copia la carpeta `PROYECTO_HOTEL` completa dentro de tu `htdocs`.
2. Crea la base de datos ejecutando `database/schema.sql` en phpMyAdmin o por consola:
   ```
   mysql -u root -p < database/schema.sql
   ```
   Esto crea todas las tablas que el sistema ya usaba, **más la tabla nueva `facturas`**
   (el módulo de facturación no existía antes).
3. Revisa `config/database.php` si tu usuario/contraseña de MySQL no son los de XAMPP por defecto.
4. Abre en el navegador: `http://localhost/PROYECTO_HOTEL/public/index.php`

> **Idealmente**, configura el *document root* de Apache directamente en la
> carpeta `public/` (no en la raíz del proyecto). Así nadie puede acceder por
> URL a `config/`, `core/`, `models/` ni `controllers/`, que no deberían ser
> públicos. El sistema funciona igual sin hacer esto, pero es más seguro.

## 4. Qué se corrigió respecto a la versión anterior

| Problema encontrado | Corrección aplicada |
|---|---|
| Cualquiera podía entrar a las páginas de Admin/Recepcionista con solo conocer la URL | Todo controlador llama a `Auth::requireRole([...])` antes de hacer nada |
| Inyección SQL en varios módulos (`editar_usuario.php`, `actualizar_estadoHabitacion.php`, etc.) | Todas las consultas pasan por `Database` con **prepared statements** (`mysqli_stmt`) |
| XSS: datos de la BD impresos sin escapar | Toda salida en las vistas usa `e()` (wrapper de `htmlspecialchars`) |
| Sin protección CSRF en formularios | `csrf_field()` / `csrf_verify()` en cada formulario que modifica datos |
| HTML y PHP mezclados en cada archivo, `<nav>` duplicado en cada página | Vistas separadas de la lógica; `views/layout/` centraliza header, footer y menús |
| Carpetas `CSS/`, `IMAGENES/`, `PHP/` en mayúscula (rompe en servidores Linux) | Todo en minúscula bajo `public/assets/` |
| Conexión sin `utf8mb4` (tildes/ñ mal guardadas) | `mysqli_set_charset($conn, 'utf8mb4')` en `config/database.php` |
| Carpetas `Huesped/`, `Admin/facturas`, `controllers/`, `model/` vacías | Módulo de Huésped completo (mis reservas, mis facturas, mi perfil) y módulo de Facturación implementados |
| `dashboard_huesped.php` y `dashboard_recepcionista.php` enlazaban por error a páginas de Admin | Cada rol tiene su propio dashboard y menú de navegación correctos |

## 5. Módulos nuevos (no existían antes)

- **Huésped**: ver sus propias reservas, ver sus propias facturas, ver/editar su perfil
  (nunca puede ver datos de otro usuario ni cambiar su propio rol).
- **Facturación (Admin)**: generar una factura a partir de una reserva confirmada,
  y cambiar su estado (Pendiente / Pagada / Anulada).

## 6. Cómo agregar un nuevo módulo (para que sigas esta misma estructura)

1. Crea el modelo en `models/` con métodos que usen `Database` (nunca concatenes SQL a mano).
2. Crea el controlador en `controllers/`, que valida el input y llama al modelo.
3. Crea la(s) vista(s) en `views/<rol>/<modulo>/`.
4. Crea el/los punto(s) de entrada en `public/<rol>/<modulo>/`, empezando siempre con
   `Auth::requireRole([...])`.

## 7. Pendientes recomendados (no bloqueantes)

- Agregar pruebas manuales de cada flujo antes de la sustentación.
- Si el hotel maneja tarifas por habitación, agregar un campo `precio_noche` a
  `habitaciones` para calcular automáticamente el valor de la factura en vez de
  digitarlo manualmente.
- Mover `config/database.php` a variables de entorno si el proyecto se sube a un
  repositorio público.
