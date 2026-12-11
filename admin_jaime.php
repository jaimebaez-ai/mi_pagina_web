<?php
require_once __DIR__ . '/conexion.php';

if (ts_admin()) {
    header('Location: panel_jaime.php');
    exit;
}

$err = '';
$info = '';
if (isset($_GET['req'])) $info = 'Inicia sesión para entrar al panel.';
if (isset($_GET['salio'])) $info = 'Sesión cerrada correctamente.';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!ts_csrf_ok($_POST['csrf_token'] ?? '')) {
        $err = 'Token inválido. Recarga la página.';
    } else {
        $u = ts_limpiar($_POST['usuario'] ?? '', 120);
        $p = (string)($_POST['clave'] ?? '');
        if ($u === '' || $p === '') {
            $err = 'Escribe tu usuario y contraseña.';
        } else {
            $pdo = ts_db();
            $st = $pdo->prepare("SELECT * FROM admins_tratosano WHERE LOWER(usuario) = LOWER(?) OR LOWER(nombre_completo) = LOWER(?) LIMIT 1");
            $st->execute([$u, $u]);
            $r = $st->fetch();

            if ($r && password_verify($p, $r['clave_hash'])) {
                session_regenerate_id(true);
                $up = $pdo->prepare("UPDATE admins_tratosano SET ultimo_acceso = CURRENT_TIMESTAMP WHERE id = ?");
                $up->execute([$r['id']]);
                $_SESSION['ts_admin'] = [
                    'id' => (int)$r['id'],
                    'usuario' => $r['usuario'],
                    'nombre_completo' => $r['nombre_completo'],
                ];
                header('Location: panel_jaime.php');
                exit;
            } else {
                $err = 'Usuario o contraseña incorrectos.';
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
    <title>Acceso Admin · TratoSano</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
<?php require __DIR__ . '/barra.php'; ?>

<main class="ts-login-wrap">
    <div class="ts-login-box">
        <span class="ts-tag">ADMINISTRADOR</span>
        <h1>Iniciar sesión</h1>
        <p class="ts-sub" style="margin-bottom:20px;">Entra para consultar las encuestas recibidas.</p>

        <?php if ($err !== ''): ?>
            <div class="ts-alert ts-alert-err"><?= e($err) ?></div>
        <?php elseif ($info !== ''): ?>
            <div class="ts-alert ts-alert-info"><?= e($info) ?></div>
        <?php endif; ?>

        <form method="post" action="admin_jaime.php">
            <?= ts_csrf_field() ?>
            <div class="ts-q">
                <label class="ts-q-title" for="usuario">Usuario</label>
                <input type="text" id="usuario" name="usuario" class="ts-input" required placeholder="jaime">
            </div>
            <div class="ts-q">
                <label class="ts-q-title" for="clave">Contraseña</label>
                <input type="password" id="clave" name="clave" class="ts-input" required placeholder="••••••••">
            </div>
            <button type="submit" class="ts-btn ts-btn-primary" style="width:100%;">Entrar</button>
        </form>
    </div>
</main>

<?php require __DIR__ . '/pie.php'; ?>
</body>
</html>
