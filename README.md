# Astro Guide: Explora el Sistema Solar

## Descripción
Aplicación web completa para explorar los planetas del sistema solar. Incluye:

- **Autenticación**: registro, inicio y cierre de sesión (contraseñas cifradas con `password_hash`).
- **CRUD**: panel de administración para crear, editar y eliminar planetas en la base de datos.
- **Interactividad**: búsqueda, filtros por tipo de planeta, datos curiosos y una calculadora de distancias entre órbitas.
- **Despliegue**: publicado en un hosting gratuito (InfinityFree).

## Tecnologías
- **Frontend:** HTML5, CSS3, JavaScript (vanilla)
- **Backend:** PHP 8 con PDO
- **Base de datos:** MySQL / MariaDB
- **Hosting:** InfinityFree

## Requisitos
- PHP 8.0 o superior
- MySQL o MariaDB
- Un servidor local como [XAMPP](https://www.apachefriends.org/) (recomendado para principiantes) o un hosting con PHP

## Instalación
1. Clona o descarga el proyecto:
   ```bash
   git clone <url-del-repositorio>
   ```
2. Copia la carpeta del proyecto dentro de `htdocs` de XAMPP (por ejemplo `C:\xampp\htdocs\astroguide`).
3. Abre **phpMyAdmin** (`http://localhost/phpmyadmin`), crea una base de datos llamada `astroguide` e importa el archivo `database.sql`.
4. Configura la conexión en `db.php` con los datos de tu base de datos:
   ```php
   $db_host = "localhost";
   $db_name = "astroguide";
   $db_user = "root";
   $db_pass = "";
   ```
   > ⚠️ No subas tus credenciales reales a GitHub.

## Ejecución
1. Inicia **Apache** y **MySQL** desde el panel de XAMPP.
2. Abre en el navegador: `http://localhost/astroguide/login.php`
3. Inicia sesión con el usuario por defecto o crea una cuenta en `register.php`.
4. Entra a `admin.php` para agregar los planetas (CRUD).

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

## Despliegue (InfinityFree)
1. Crea una cuenta y un sitio en [InfinityFree](https://www.infinityfree.com/).
2. Crea una base de datos MySQL desde el panel y anota host, nombre, usuario y contraseña.
3. Importa `database.sql` desde phpMyAdmin.
4. Sube todos los archivos del proyecto a la carpeta `htdocs` mediante el administrador de archivos o FTP.
5. Actualiza `db.php` con las credenciales del hosting.

## Autor
 – Proyecto educativo
