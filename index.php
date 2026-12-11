<?php
require_once __DIR__ . '/conexion.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TratoSano · Convivencia Escolar</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <div class="franja-color" aria-hidden="true"></div>

    <div class="contenedor">
        <header class="encabezado">
            <a href="index.php" class="marca">
                <span class="punto-marca" aria-hidden="true"></span>
                TratoSano
            </a>
            <nav class="menu">
                <a href="index.php" class="activo">Inicio</a>
                <a href="encuesta.php">Encuesta</a>
            </nav>
        </header>

        <main>
            <section class="bloque inicio">
                <span class="etiqueta etiqueta-azul">Convivencia escolar</span>
                <h1>Una escuela segura y respetuosa empieza por todos</h1>
                <p>
                    Información clara y directa para identificar el bullying, actuar a tiempo y cuidar el respeto entre todos en la escuela.
                </p>
                <a href="encuesta.php" class="boton">Contestar encuesta anónima</a>
            </section>

            <section class="bloque">
                <span class="etiqueta etiqueta-turquesa">Definición</span>
                <h2>¿Qué es el acoso escolar?</h2>
                <p>
                    El acoso escolar (bullying) ocurre cuando una persona o un grupo molesta, lastima o excluye a un compañero de manera <strong>repetida</strong> y con la <strong>intención de hacer daño</strong>.
                </p>
                <p class="aviso-suave">
                    <strong>Importante:</strong> No es un juego ni una pelea de un solo día. Si se repite y genera miedo o tristeza, es acoso y se debe detener.
                </p>
            </section>

            <section class="bloque">
                <span class="etiqueta etiqueta-coral">Modalidades</span>
                <h2>Tipos principales de acoso</h2>
                <ul class="lista-tipos">
                    <li class="tipo-coral">
                        <strong>Físico:</strong> empujones, golpes, zancadillas o dañar las cosas de alguien.
                    </li>
                    <li class="tipo-ambar">
                        <strong>Verbal:</strong> insultos, apodos ofensivos o burlas constantes.
                    </li>
                    <li class="tipo-violeta">
                        <strong>Social:</strong> ignorar a propósito, excluir de equipos o inventar chismes.
                    </li>
                    <li class="tipo-azul">
                        <strong>Digital:</strong> molestar en WhatsApp o redes sociales, o compartir fotos sin permiso.
                    </li>
                </ul>
            </section>

            <section class="bloque">
                <span class="etiqueta etiqueta-violeta">Acción</span>
                <h2>¿Qué hacer si ocurre?</h2>
                <ol class="lista-pasos">
                    <li>
                        <span class="paso-num paso-1">1</span>
                        <div>
                            <strong>Habla con alguien de confianza:</strong> cuéntaselo a tu familia, a un maestro o a Orientación.
                        </div>
                    </li>
                    <li>
                        <span class="paso-num paso-2">2</span>
                        <div>
                            <strong>Guarda pruebas:</strong> anota qué pasó y cuándo; si fue en el celular, guarda capturas de pantalla.
                        </div>
                    </li>
                    <li>
                        <span class="paso-num paso-3">3</span>
                        <div>
                            <strong>No seas cómplice:</strong> si ves que molestan a un compañero, no te rías ni grabes; acompáñalo y pide ayuda.
                        </div>
                    </li>
                </ol>
            </section>

            <section class="bloque caja-final">
                <div class="cta-color">
                    <span class="etiqueta etiqueta-turquesa">Participa</span>
                    <h2>Tu opinión importa</h2>
                    <p>Contesta nuestra encuesta anónima de 6 preguntas rápidas. No pedimos tu nombre.</p>
                    <a href="encuesta.php" class="boton">Ir a la encuesta</a>
                </div>
            </section>
        </main>

        <footer class="pie">
            <span>TratoSano · Convivencia Escolar</span>
            <span>Hecho por <strong>Jaime Yosef Baez Medina</strong> · <?= date('Y') ?></span>
        </footer>
    </div>
</body>
</html>
