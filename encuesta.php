<?php
require_once __DIR__ . '/conexion.php';

$opciones = [
    'grado' => [
        '1° Grado / Semestre',
        '2° Grado / Semestre',
        '3° Grado / Semestre',
        'Otro grado o docente'
    ],
    'como_te_sientes' => [
        'Muy bien y seguro',
        'Bien casi siempre',
        'A veces incómodo',
        'Inseguro en la escuela'
    ],
    'has_visto_acoso' => [
        'Sí, seguido',
        'Sí, pocas veces',
        'Casi nunca',
        'Nunca'
    ],
    'donde_ocurre' => [
        'En el salón',
        'En el patio o pasillos',
        'En redes sociales o chats',
        'A la salida de la escuela'
    ],
    'a_quien_acudir' => [
        'A mi familia',
        'A un maestro u orientación',
        'A un amigo',
        'No sabría a quién decirle'
    ],
    'que_mejorar' => [
        'Más pláticas de respeto',
        'Un buzón anónimo',
        'Más cuidado en recreos',
        'Reglas claras en redes'
    ]
];

$mensaje = '';
$tipoMensaje = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1) Honeypot invisible anti-bots
    if (trim((string)($_POST['sitio_web'] ?? '')) !== '') {
        $mensaje = 'No fue posible procesar tu solicitud.';
        $tipoMensaje = 'error';
    }
    // 2) Validación CSRF
    elseif (!ts_csrf_ok($_POST['csrf_token'] ?? '')) {
        $mensaje = 'La sesión expiró. Recarga la página e inténtalo de nuevo.';
        $tipoMensaje = 'error';
    } else {
        // 3) Validación rápida de límite de envíos por sesión
        $limiteSesion = ts_verificar_limite(null);
        if (!$limiteSesion['permitido']) {
            $mensaje = $limiteSesion['mensaje'];
            $tipoMensaje = 'error';
        } else {
            // 4) Sanitización y validación estricta por lista blanca
            $grado   = ts_limpiar($_POST['grado'] ?? '', 50);
            $siente  = ts_limpiar($_POST['como_te_sientes'] ?? '', 60);
            $visto   = ts_limpiar($_POST['has_visto_acoso'] ?? '', 60);
            $donde   = ts_limpiar($_POST['donde_ocurre'] ?? '', 80);
            $acudir  = ts_limpiar($_POST['a_quien_acudir'] ?? '', 80);
            $mejorar = ts_limpiar($_POST['que_mejorar'] ?? '', 100);
            $coment  = ts_limpiar($_POST['comentario'] ?? '', 400);

            $valido = (
                in_array($grado, $opciones['grado'], true) &&
                in_array($siente, $opciones['como_te_sientes'], true) &&
                in_array($visto, $opciones['has_visto_acoso'], true) &&
                in_array($donde, $opciones['donde_ocurre'], true) &&
                in_array($acudir, $opciones['a_quien_acudir'], true) &&
                in_array($mejorar, $opciones['que_mejorar'], true)
            );

            if (!$valido) {
                $mensaje = 'Por favor contesta las 6 preguntas antes de enviar.';
                $tipoMensaje = 'error';
            } else {
                try {
                    $pdo = ts_db();

                    // 5) Validación de límite de envíos en MySQL (por hash anónimo de IP)
                    $limiteDb = ts_verificar_limite($pdo);
                    if (!$limiteDb['permitido']) {
                        $mensaje = $limiteDb['mensaje'];
                        $tipoMensaje = 'error';
                    } else {
                        // 6) Inserción segura con sentencia preparada nativa
                        $st = $pdo->prepare("
                            INSERT INTO respuestas_tratosano
                            (grado, como_te_sientes, has_visto_acoso, donde_ocurre, a_quien_acudir, que_mejorar, comentario)
                            VALUES (?, ?, ?, ?, ?, ?, ?)
                        ");
                        $st->execute([$grado, $siente, $visto, $donde, $acudir, $mejorar, $coment]);

                        // Registrar envío y rotar token CSRF para evitar duplicados al recargar
                        ts_registrar_envio($pdo);
                        $_SESSION['ts_csrf'] = bin2hex(random_bytes(32));

                        $mensaje = 'Gracias por participar. Tu respuesta anónima se guardó correctamente.';
                        $tipoMensaje = 'ok';
                    }
                } catch (Throwable $ex) {
                    $mensaje = 'No se pudo conectar con la base de datos en este momento. Verifica tu configuración de MySQL e intenta nuevamente.';
                    $tipoMensaje = 'error';
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Encuesta Anónima · TratoSano</title>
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
                <a href="index.php">Inicio</a>
                <a href="encuesta.php" class="activo">Encuesta</a>
            </nav>
        </header>

        <main>
            <section class="bloque inicio">
                <span class="etiqueta etiqueta-turquesa">Anónima · 1 minuto</span>
                <h1>Encuesta de convivencia</h1>
                <p>Son solo 6 preguntas rápidas y no pedimos tu nombre.</p>
            </section>

            <?php if ($mensaje !== ''): ?>
                <div class="alerta <?= $tipoMensaje === 'ok' ? 'alerta-ok' : 'alerta-error' ?>">
                    <?= e($mensaje) ?>
                    <?php if ($tipoMensaje === 'ok'): ?>
                        <div class="volver">
                            <a href="index.php" class="enlace">← Volver al inicio</a>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <form method="post" action="encuesta.php" class="formulario">
                <input type="hidden" name="csrf_token" value="<?= e(ts_csrf()) ?>">
                <div class="campo-oculto" aria-hidden="true">
                    <label for="sitio_web">No llenar este campo</label>
                    <input type="text" id="sitio_web" name="sitio_web" tabindex="-1" autocomplete="off">
                </div>

                <div class="pregunta">
                    <p class="pregunta-titulo"><span class="num-q q-azul">1</span> ¿En qué grado estás? *</p>
                    <?php foreach ($opciones['grado'] as $op): ?>
                        <label class="opcion">
                            <input type="radio" name="grado" value="<?= e($op) ?>" required>
                            <span><?= e($op) ?></span>
                        </label>
                    <?php endforeach; ?>
                </div>

                <div class="pregunta">
                    <p class="pregunta-titulo"><span class="num-q q-turquesa">2</span> ¿Cómo te sientes en la escuela? *</p>
                    <?php foreach ($opciones['como_te_sientes'] as $op): ?>
                        <label class="opcion">
                            <input type="radio" name="como_te_sientes" value="<?= e($op) ?>" required>
                            <span><?= e($op) ?></span>
                        </label>
                    <?php endforeach; ?>
                </div>

                <div class="pregunta">
                    <p class="pregunta-titulo"><span class="num-q q-coral">3</span> ¿Has visto bullying en la escuela? *</p>
                    <?php foreach ($opciones['has_visto_acoso'] as $op): ?>
                        <label class="opcion">
                            <input type="radio" name="has_visto_acoso" value="<?= e($op) ?>" required>
                            <span><?= e($op) ?></span>
                        </label>
                    <?php endforeach; ?>
                </div>

                <div class="pregunta">
                    <p class="pregunta-titulo"><span class="num-q q-ambar">4</span> ¿Dónde crees que ocurre con más frecuencia? *</p>
                    <?php foreach ($opciones['donde_ocurre'] as $op): ?>
                        <label class="opcion">
                            <input type="radio" name="donde_ocurre" value="<?= e($op) ?>" required>
                            <span><?= e($op) ?></span>
                        </label>
                    <?php endforeach; ?>
                </div>

                <div class="pregunta">
                    <p class="pregunta-titulo"><span class="num-q q-violeta">5</span> Si pasa un problema, ¿a quién acudirías primero? *</p>
                    <?php foreach ($opciones['a_quien_acudir'] as $op): ?>
                        <label class="opcion">
                            <input type="radio" name="a_quien_acudir" value="<?= e($op) ?>" required>
                            <span><?= e($op) ?></span>
                        </label>
                    <?php endforeach; ?>
                </div>

                <div class="pregunta">
                    <p class="pregunta-titulo"><span class="num-q q-turquesa">6</span> ¿Qué ayudaría más a mejorar el respeto? *</p>
                    <?php foreach ($opciones['que_mejorar'] as $op): ?>
                        <label class="opcion">
                            <input type="radio" name="que_mejorar" value="<?= e($op) ?>" required>
                            <span><?= e($op) ?></span>
                        </label>
                    <?php endforeach; ?>
                </div>

                <div class="pregunta">
                    <label class="pregunta-titulo" for="comentario">Comentario o sugerencia (opcional)</label>
                    <textarea id="comentario" name="comentario" rows="3" maxlength="400" class="campo" placeholder="Escribe una idea breve si lo deseas..."></textarea>
                </div>

                <button type="submit" class="boton boton-ancho">Enviar encuesta</button>
                <p class="nota-limite">Para evitar envíos repetidos, el sistema permite un envío cada <?= TS_ESPERA_SEGUNDOS ?> segundos (máximo <?= TS_MAX_ENVIOS ?> cada <?= TS_VENTANA_MINUTOS ?> minutos).</p>
            </form>
        </main>

        <footer class="pie">
            <span>TratoSano · Convivencia Escolar</span>
            <span>Hecho por <strong>Jaime Yosef Baez Medina</strong> · <?= date('Y') ?></span>
        </footer>
    </div>
</body>
</html>
