PROYECTO JAIME YOSEF BAEZ MEDINA - TRATOSANO (MYSQL + INFINITYFREE)
===================================================================

Sitio: TratoSano · Convivencia Escolar
Autor: Jaime Yosef Baez Medina
Diseño: Muy sencillo, minimalista y colorido (una sola columna, sin panel de admin).
Base de datos: MySQL (preparado para servidor externo InfinityFree o XAMPP/Laragon).
Seguridad: Sentencias preparadas nativas (PDO), sanitización, lista blanca estricta,
           protección XSS y CSRF rotatorio, honeypot anti-bots y límite de envíos
           (por sesión y por hash anónimo de IP).

Archivos incluidos:
- index.php      : Página principal minimalista y colorida con información clara y breve.
- encuesta.php   : Encuesta anónima corta de 6 preguntas + comentario opcional, con límite de envíos.
- conexion.php   : Conexión PDO a MySQL (con placeholders de InfinityFree), CSRF, sanitización y límite de envíos.
- estilos.css    : Estilos minimalistas y coloridos.
- base_datos.sql : Script SQL para importar directamente en phpMyAdmin (InfinityFree o local).
- README.txt     : Esta guía rápida.

Cómo subirlo a InfinityFree:
1. En tu panel de InfinityFree crea una base de datos MySQL y anota tus datos:
   - MySQL Hostname (ej. sqlXXX.infinityfree.com)
   - MySQL Database Name (ej. if0_XXXXXXXX_tratosano)
   - MySQL Username (ej. if0_XXXXXXXX)
   - MySQL Password
2. Abre phpMyAdmin desde tu panel, selecciona tu base de datos e importa base_datos.sql.
3. Abre conexion.php y reemplaza los placeholders (DB_HOST, DB_NAME, DB_USER, DB_PASS) por tus datos reales
   (o configúralos como variables de entorno).
4. Sube todos los archivos a la carpeta htdocs de tu cuenta en InfinityFree.

Cómo ajustar el límite de envíos (en conexion.php):
- TS_ESPERA_SEGUNDOS : Tiempo mínimo entre dos envíos (por defecto: 60 segundos).
- TS_MAX_ENVIOS      : Máximo de encuestas permitidas por ventana (por defecto: 3).
- TS_VENTANA_MINUTOS : Duración de la ventana de control (por defecto: 15 minutos).
