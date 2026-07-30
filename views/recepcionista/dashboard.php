<?php
$titulo = 'Panel Recepcionista';
$rutaAssets = '../assets/';
$rutaBase = '../';
require BASE_PATH . '/views/layout/header.php';
require BASE_PATH . '/views/layout/nav_recepcionista.php';
?>
<div class="imagenes123">
    <img class="inicio1" src="<?= e($rutaAssets) ?>img/img1.jpg" alt="Hotel Golden">
</div>
<h1>Bienvenido, <?= e(Auth::nombre()) ?></h1>
<p style="text-align:center;">Desde aquí puedes crear y gestionar las reservas del hotel.</p>
<?php require BASE_PATH . '/views/layout/footer.php'; ?>
