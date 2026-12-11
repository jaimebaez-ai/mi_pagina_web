<?php
require_once __DIR__ . '/conexion.php';
unset($_SESSION['ts_admin']);
session_destroy();
header('Location: admin_jaime.php?salio=1');
exit;
