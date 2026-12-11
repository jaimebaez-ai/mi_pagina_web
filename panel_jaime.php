<?php
require_once __DIR__ . '/conexion.php';
require_once __DIR__ . '/opciones.php';

$admin = ts_requerir_admin();
$pdo = ts_db();
$ops = ts_opciones();

$flash = $_SESSION['ts_flash'] ?? '';
$flashTipo = $_SESSION['ts_flash_tipo'] ?? 'ok';
unset($_SESSION['ts_flash'], $_SESSION['ts_flash_tipo']);

function ts_ir(string $m, string $t = 'ok'): void {
    $_SESSION['ts_flash'] = $m;
    $_SESSION['ts_flash_tipo'] = $t;
    header('Location: panel_jaime.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!ts_csrf_ok($_POST['csrf_token'] ?? '')) {
        ts_ir('Token inválido.', 'err');
    }

    $op = $_POST['op'] ?? '';

    if ($op === 'eliminar') {
        $id = (int)($_POST['id'] ?? 0);
        $st = $pdo->prepare("DELETE FROM respuestas_tratosano WHERE id = ?");
        $st->execute([$id]);
        ts_ir("Respuesta #{$id} eliminada.");
    }

    if ($op === 'clave') {
        $actual = (string)($_POST['actual'] ?? '');
        $nueva  = (string)($_POST['nueva'] ?? '');
        $conf   = (string)($_POST['conf'] ?? '');

        if (mb_strlen($nueva, 'UTF-8') < 8 || $nueva !== $conf) {
            ts_ir('La nueva contraseña debe tener al menos 8 caracteres y coincidir.', 'err');
        }
        $st = $pdo->prepare("SELECT clave_hash FROM admins_tratosano WHERE id = ?");
        $st->execute([$admin['id']]);
        $r = $st->fetch();
        if (!$r || !password_verify($actual, $r['clave_hash'])) {
            ts_ir('La contraseña actual no coincide.', 'err');
        }
        $up = $pdo->prepare("UPDATE admins_tratosano SET clave_hash = ? WHERE id = ?");
        $up->execute([password_hash($nueva, PASSWORD_DEFAULT), $admin['id']]);
        ts_ir('Contraseña actualizada correctamente.');
    }
}

if (isset($_GET['csv']) && $_GET['csv'] === '1') {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="encuestas_tratosano_' . date('Y-m-d') . '.csv"');
    $out = fopen('php://output', 'w');
    fwrite($out, "\xEF\xBB\xBF");
    fputcsv($out, ['ID', 'Fecha', 'Grado', 'Cómo se siente', 'Ha visto acoso', 'Dónde ocurre', 'A quién acudir', 'Qué mejorar', 'Comentario']);
    foreach ($pdo->query("SELECT * FROM respuestas_tratosano ORDER BY id DESC")->fetchAll() as $r) {
        fputcsv($out, [
            ts_csv_celda((string)$r['id']),
            ts_csv_celda((string)$r['fecha']),
            ts_csv_celda((string)$r['grado']),
            ts_csv_celda((string)$r['como_te_sientes']),
            ts_csv_celda((string)$r['has_visto_acoso']),
            ts_csv_celda((string)$r['donde_ocurre']),
            ts_csv_celda((string)$r['a_quien_acudir']),
            ts_csv_celda((string)$r['que_mejorar']),
            ts_csv_celda((string)$r['comentario']),
        ]);
    }
    fclose($out);
    exit;
}

$fSiente = ts_limpiar($_GET['siente'] ?? '', 60);
$fQ = ts_limpiar($_GET['q'] ?? '', 80);

$where = [];
$params = [];
if ($fSiente !== '' && in_array($fSiente, $ops['como_te_sientes'], true)) {
    $where[] = "como_te_sientes = ?";
    $params[] = $fSiente;
}
if ($fQ !== '') {
    $where[] = "(donde_ocurre LIKE ? OR que_mejorar LIKE ? OR comentario LIKE ?)";
    $lk = '%' . $fQ . '%';
    array_push($params, $lk, $lk, $lk);
}

$sql = "SELECT * FROM respuestas_tratosano" . ($where ? " WHERE " . implode(" AND ", $where) : "") . " ORDER BY id DESC";
$st = $pdo->prepare($sql);
$st->execute($params);
$lista = $st->fetchAll();

$total = (int)$pdo->query("SELECT COUNT(*) FROM respuestas_tratosano")->fetchColumn();
$bien = (int)$pdo->query("SELECT COUNT(*) FROM respuestas_tratosano WHERE como_te_sientes IN ('Muy bien y seguro', 'Bien casi siempre')")->fetchColumn();
$redes = (int)$pdo->query("SELECT COUNT(*) FROM respuestas_tratosano WHERE donde_ocurre = 'En redes sociales o chats'")->fetchColumn();
$pctBien = $total > 0 ? round(($bien / $total) * 100) . '%' : '—';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Respuestas · TratoSano</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
<?php require __DIR__ . '/barra.php'; ?>

<main class="ts-wrap ts-panel-wrap">
    <div class="ts-panel-head">
        <div>
            <span class="ts-tag">PANEL TRATOSANO</span>
            <h1>Respuestas de la encuesta</h1>
            <p class="ts-sub" style="margin-bottom:0;">Administrador: <strong><?= e($admin['nombre_completo']) ?></strong></p>
        </div>
        <div class="ts-btns">
            <a href="panel_jaime.php?csv=1" class="ts-btn ts-btn-light">Descargar CSV</a>
            <a href="salir.php" class="ts-btn ts-btn-danger">Cerrar sesión</a>
        </div>
    </div>

    <?php if ($flash !== ''): ?>
        <div class="ts-alert ts-alert-<?= $flashTipo === 'ok' ? 'ok' : 'err' ?>"><?= e($flash) ?></div>
    <?php endif; ?>

    <!-- 3 contadores sencillos sin gráficas -->
    <div class="ts-kpis">
        <div class="ts-kpi">
            <span>Total de respuestas</span>
            <strong><?= $total ?></strong>
        </div>
        <div class="ts-kpi">
            <span>Se sienten bien</span>
            <strong><?= e($pctBien) ?></strong>
        </div>
        <div class="ts-kpi">
            <span>Casos en redes/chats</span>
            <strong><?= $redes ?></strong>
        </div>
    </div>

    <section class="ts-card" style="margin-bottom:20px;">
        <form method="get" action="panel_jaime.php" class="ts-filters">
            <select name="siente" class="ts-input">
                <option value="">Todos los estados</option>
                <?php foreach ($ops['como_te_sientes'] as $op): ?>
                    <option value="<?= e($op) ?>" <?= $fSiente === $op ? 'selected' : '' ?>><?= e($op) ?></option>
                <?php endforeach; ?>
            </select>
            <input type="search" name="q" value="<?= e($fQ) ?>" class="ts-input" placeholder="Buscar lugar o comentario...">
            <button type="submit" class="ts-btn ts-btn-primary">Filtrar</button>
            <?php if ($fSiente !== '' || $fQ !== ''): ?>
                <a href="panel_jaime.php" class="ts-btn ts-btn-light">Limpiar</a>
            <?php endif; ?>
        </form>

        <div class="ts-table-wrap">
            <?php if (empty($lista)): ?>
                <p class="ts-empty">Todavía no hay respuestas registradas con este filtro.</p>
            <?php else: ?>
                <table class="ts-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Fecha</th>
                            <th>Grado</th>
                            <th>Cómo se siente</th>
                            <th>Dónde ocurre</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($lista as $r): ?>
                            <tr>
                                <td><strong>#<?= (int)$r['id'] ?></strong></td>
                                <td><?= e($r['fecha']) ?></td>
                                <td><?= e($r['grado']) ?></td>
                                <td><?= e($r['como_te_sientes']) ?></td>
                                <td><?= e($r['donde_ocurre']) ?></td>
                                <td>
                                    <div class="ts-row-acts">
                                        <button type="button" class="ts-mini ts-mini-ver" data-reg="<?= e(json_encode($r, JSON_UNESCAPED_UNICODE)) ?>">Ver</button>
                                        <form method="post" action="panel_jaime.php" onsubmit="return confirm('¿Eliminar la respuesta #<?= (int)$r['id'] ?>?');">
                                            <?= ts_csrf_field() ?>
                                            <input type="hidden" name="op" value="eliminar">
                                            <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                                            <button type="submit" class="ts-mini ts-mini-del">Borrar</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </section>

    <details class="ts-card">
        <summary class="ts-summary">Cambiar contraseña</summary>
        <form method="post" action="panel_jaime.php" style="margin-top:16px;">
            <?= ts_csrf_field() ?>
            <input type="hidden" name="op" value="clave">
            <div class="ts-grid-3">
                <div>
                    <label class="ts-q-title" for="actual">Actual</label>
                    <input type="password" id="actual" name="actual" class="ts-input" required>
                </div>
                <div>
                    <label class="ts-q-title" for="nueva">Nueva (mín. 8)</label>
                    <input type="password" id="nueva" name="nueva" class="ts-input" required minlength="8">
                </div>
                <div>
                    <label class="ts-q-title" for="conf">Confirmar nueva</label>
                    <input type="password" id="conf" name="conf" class="ts-input" required minlength="8">
                </div>
            </div>
            <button type="submit" class="ts-btn ts-btn-primary" style="margin-top:14px;">Guardar contraseña</button>
        </form>
    </details>
</main>

<!-- Modal sencillo de detalle -->
<div class="ts-modal" id="tsModal" aria-hidden="true">
    <div class="ts-modal-box">
        <div class="ts-modal-head">
            <h3 id="tsModalTitle">Detalle</h3>
            <button type="button" id="tsModalClose" class="ts-modal-x">✕</button>
        </div>
        <div class="ts-modal-body" id="tsModalBody"></div>
    </div>
</div>

<?php require __DIR__ . '/pie.php'; ?>

<script>
(function() {
    const modal = document.getElementById('tsModal');
    const title = document.getElementById('tsModalTitle');
    const body = document.getElementById('tsModalBody');
    const closeBtn = document.getElementById('tsModalClose');

    function cerrar() {
        modal.classList.remove('open');
        modal.setAttribute('aria-hidden', 'true');
    }

    document.querySelectorAll('.ts-mini-ver').forEach(btn => {
        btn.addEventListener('click', () => {
            const d = JSON.parse(btn.getAttribute('data-reg') || '{}');
            title.textContent = 'Respuesta #' + (d.id || '');
            const filas = [
                ['Fecha', d.fecha],
                ['Grado', d.grado],
                ['Cómo se siente', d.como_te_sientes],
                ['Ha visto bullying', d.has_visto_acoso],
                ['Dónde ocurre', d.donde_ocurre],
                ['A quién acudiría', d.a_quien_acudir],
                ['Qué ayudaría más', d.que_mejorar],
                ['Comentario', d.comentario || 'Sin comentario']
            ];
            body.innerHTML = '';
            filas.forEach(([k, v]) => {
                const div = document.createElement('div');
                div.className = 'ts-modal-row';
                const s = document.createElement('span');
                s.textContent = k;
                const b = document.createElement('strong');
                b.textContent = v || '—';
                div.appendChild(s);
                div.appendChild(b);
                body.appendChild(div);
            });
            modal.classList.add('open');
            modal.setAttribute('aria-hidden', 'false');
        });
    });

    closeBtn.addEventListener('click', cerrar);
    modal.addEventListener('click', e => { if (e.target === modal) cerrar(); });
})();
</script>
</body>
</html>
