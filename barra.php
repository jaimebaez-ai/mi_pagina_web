<?php
/**
 * barra.php - Menú sencillo · TratoSano (Jaime Yosef Baez Medina)
 */
$pag = basename($_SERVER['PHP_SELF'] ?? 'index.php');
$enHome = ($pag === 'index.php');
$adm = function_exists('ts_admin') ? ts_admin() : null;
?>
<header class="ts-header">
    <div class="ts-wrap ts-header-row">
        <a href="index.php" class="ts-logo">TratoSano</a>

        <nav class="ts-nav" id="tsNav" aria-label="Menú principal">
            <a href="<?= $enHome ? '#que-es' : 'index.php#que-es' ?>">Información</a>
            <a href="<?= $enHome ? '#tipos' : 'index.php#tipos' ?>">Tipos</a>
            <a href="<?= $enHome ? '#pasos' : 'index.php#pasos' ?>">Qué hacer</a>
            <a href="encuesta.php" class="<?= $pag === 'encuesta.php' ? 'active' : '' ?>">Encuesta</a>
            <?php if ($adm): ?>
                <a href="panel_jaime.php" class="ts-nav-btn <?= $pag === 'panel_jaime.php' ? 'active' : '' ?>">Panel</a>
            <?php else: ?>
                <a href="admin_jaime.php" class="ts-nav-btn <?= $pag === 'admin_jaime.php' ? 'active' : '' ?>">Admin</a>
            <?php endif; ?>
        </nav>

        <button type="button" class="ts-burger" id="tsBurger" aria-label="Abrir menú" aria-expanded="false">☰</button>
    </div>
</header>

<script>
(function() {
    const b = document.getElementById('tsBurger');
    const n = document.getElementById('tsNav');
    if (!b || !n) return;
    b.addEventListener('click', () => {
        const open = n.classList.toggle('open');
        b.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
    n.querySelectorAll('a').forEach(a => a.addEventListener('click', () => {
        n.classList.remove('open');
        b.setAttribute('aria-expanded', 'false');
    }));
})();
</script>
