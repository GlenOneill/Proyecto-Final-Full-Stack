# Astro Guide: Explora el Sistema Solar

## Que es Astro Guide
Astro Guide es una aplicación web Full-Stack educativa e interactiva centrada en la exploración y gestión de información científica sobre los cuerpos celestes del Sistema Solar. Desarrollada bajo una arquitectura cliente-servidor con PHP y MySQL y desplegada públicamente en InfinityFree, la plataforma integra un catálogo público responsivo (index.php) con íconos planetarios diseñados íntegramente mediante reglas visuales en CSS3, un motor de búsqueda y filtrado por categoría, y vistas individuales detalladas (planeta.php) con métricas físicas, datos orbitales y curiosidades astronómicas. Asimismo, incorpora un sistema de registro y autenticación segura de usuarios (register.php, login.php, logout.php) conectado de forma centralizada mediante db.php, que habilita un panel administrativo protegido (admin.php) para realizar operaciones CRUD completas (crear, leer, actualizar y eliminar registros) sobre las tablas relacionales users y planets.

## Descripción
Aplicación web completa para explorar los planetas del sistema solar. Incluye:

- **Autenticación**: registro, inicio y cierre de sesión (contraseñas cifradas con `password_hash`).
- **CRUD**: panel de administración para crear, editar y eliminar planetas en la base de datos.
- **Interactividad**: búsqueda, filtros por tipo de planeta, datos curiosos y una calculadora de distancias entre órbitas.
- **Despliegue**: publicado en un hosting gratuito (InfinityFree).

## Tecnologías
- **Frontend:** HTML5, CSS3, JavaScript (vanilla)
- **Backend:** PHP 8 con PDO
- **Base de datos:** MySQL 
- **Hosting:** InfinityFree

## Estructura del Proyecto
```
astroguide/
├── index.php        # Página principal (protegida con login)
├── planeta.php      # Detalle de cada planeta
├── admin.php        # Panel CRUD de planetas
├── login.php        # Inicio de sesión
├── register.php     # Registro de usuarios
├── logout.php       # Cierre de sesión
├── db.php           # Conexión PDO y funciones auxiliares
├── database.sql     # Estructura de la base de datos
├── style.css        # Estilos
├── script.js        # Búsqueda, filtros y calculadora
└── README.md
```

## Base de datos
| Tabla     | Descripción                                      |
|-----------|--------------------------------------------------|
| `users`   | Usuarios registrados (contraseña cifrada)        |
| `planets` | Catálogo de planetas con sus datos astronómicos  |

## Funcionalidades
- Registro e inicio de sesión con sesiones PHP
- Páginas protegidas con `require_login()`
- Crear, leer, actualizar y eliminar planetas (consultas preparadas contra inyección SQL)
- Escape de salida con `htmlspecialchars` contra XSS
- Búsqueda y filtros en tiempo real
- Calculadora de distancia entre órbitas (km y UA)

## Enlace de la Pagina Web Final
1. Enlaced de la Pagina Web Final Astro-Guide: astroguide.site.je "Copiar el enlace y copiar en el navegador".

## Autor
 Glen O. Fuentes – Proyecto educativo
