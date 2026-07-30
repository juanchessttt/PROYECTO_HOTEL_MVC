<?php
$titulo = 'Panel Huésped';
$rutaAssets = '../assets/';
$rutaBase = '../';
require BASE_PATH . '/views/layout/header.php';
require BASE_PATH . '/views/layout/nav_huesped.php';
?>
<div class="imagenes123">
    <img class="inicio1" src="<?= e($rutaAssets) ?>img/img1.jpg" alt="Hotel Golden">
</div>
<h1>¡Bienvenido, <?= e(Auth::nombre()) ?>!</h1>
<p style="text-align:center;">Consulta tus reservas, tus facturas y actualiza tu perfil desde aquí.</p>
<?php require BASE_PATH . '/views/layout/footer.php'; ?>
