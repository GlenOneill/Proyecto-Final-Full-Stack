# Proyecto-Final-Full-Stack


Documentación de Planificación y Diseño — Astro Guide

1. Descripción del proyecto
   
Astro Guide es una aplicación web Full-Stack educativa e interactiva centrada en la exploración y gestión de información científica sobre los cuerpos celestes del Sistema Solar. Desarrollada bajo una arquitectura cliente-servidor con PHP y MySQL y desplegada públicamente en InfinityFree, la plataforma integra un catálogo público responsivo (index.php) con íconos planetarios diseñados íntegramente mediante reglas visuales en CSS3, un motor de búsqueda y filtrado por categoría, y vistas individuales detalladas (planeta.php) con métricas físicas, datos orbitales y curiosidades astronómicas. Asimismo, incorpora un sistema de registro y autenticación segura de usuarios (register.php, login.php, logout.php) conectado de forma centralizada mediante db.php, que habilita un panel administrativo protegido (admin.php) para realizar operaciones CRUD completas (crear, leer, actualizar y eliminar registros) sobre las tablas relacionales users y planets.

2. Objetivo general
   
Diseñar, desarrollar, documentar y desplegar en un servidor accesible públicamente una aplicación web Full-Stack funcional que integre una interfaz de usuario responsiva, lógica de procesamiento en servidor, base de datos relacional persistente y control de sesiones autenticadas para la exploración y administración de un catálogo astronómico interactivo.

3. Justificación
   
La divulgación y aprendizaje de la astronomía en la web suele dividirse entre portales estáticos densos y poco atractivos para estudiantes, o páginas superficiales sin rigor en sus métricas científicas. Astro Guide resuelve esta necesidad ofreciendo una plataforma ligera, visualmente atractiva y adaptable a dispositivos móviles y de escritorio. Desde el punto de vista técnico, el uso de PHP nativo y MySQL junto con representaciones gráficas planetarias creadas en CSS3 puro elimina la dependencia de librerías pesadas o archivos multimedia externos, optimizando el rendimiento en alojamiento compartido y demostrando la integración completa de las capas frontend, backend y persistencia de datos.

4. Alcance del sistema
   
El alcance funcional de Astro Guide comprende dos entornos operativos:
Módulo Público de Consulta (index.php y planeta.php): Visualización en cuadrícula de todos los cuerpos celestes almacenados en la base de datos, búsqueda dinámica por nombre o palabra clave, filtrado por clasificación planetaria, renderizado gráfico mediante clases CSS personalizadas y acceso a fichas individuales con diámetro, gravedad, temperatura, distancia al Sol, período orbital y curiosidades.

Módulo de Autenticación y Gestión Administrativa (register.php, login.php, admin.php, logout.php): Registro de nuevas cuentas con cifrado criptográfico de contraseñas, validación de credenciales e inicio/cierre de sesión, protección de rutas mediante variables de sesión en servidor y administración completa CRUD para agregar, modificar y eliminar planetas en la base de datos.

5. Tecnologías seleccionadas
   
Frontend: HTML5 semántico para la estructura accesible de vistas y formularios; CSS3 (Grid, Flexbox y variables personalizadas) para el diseño responsivo en tema espacial oscuro y el arte visual de cada planeta; JavaScript (ES6+) para interactividad, filtrado dinámico y confirmación de acciones destructivas.
Backend: PHP 8.x para la lógica de negocio, procesamiento de peticiones HTTP (GET/POST), control de sesiones y sanitización de salidas contra XSS.
Base de Datos: MySQL / MariaDB con codificación utf8mb4 y consultas preparadas (Prepared Statements) en db.php para prevenir inyección SQL.
Despliegue y Control de Versiones: Hosting cloud en InfinityFree (servidor Apache, intérprete PHP y phpMyAdmin) y Git/GitHub para gestión del código fuente.
