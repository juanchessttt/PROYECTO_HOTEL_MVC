<?php
$titulo = 'Panel Administrador';
$rutaAssets = '../assets/';
$rutaBase = '../';
require BASE_PATH . '/views/layout/header.php';
require BASE_PATH . '/views/layout/nav_admin.php';
?>
<div class="imagenes123">
    <img class="inicio1" src="<?= e($rutaAssets) ?>img/img1.jpg" alt="Hotel Golden">
</div>
<h1>Bienvenido, <?= e(Auth::nombre()) ?></h1>
<p style="text-align:center;">Desde aquí puedes administrar habitaciones, inventario, usuarios y facturación del hotel.</p>
<?php require BASE_PATH . '/views/layout/footer.php'; ?>
