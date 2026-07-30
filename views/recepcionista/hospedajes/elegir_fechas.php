<?php
/** Variables esperadas: $error (string|null) */
$titulo = 'Nuevo Hospedaje - Elegir Fechas';
$rutaAssets = '../../assets/';
$rutaBase = '../../';
require BASE_PATH . '/views/layout/header.php';
require BASE_PATH . '/views/layout/nav_recepcionista.php';
?>
<main>
    <header class="page-header"><h1>Nuevo Hospedaje Directo</h1></header>

    <?php if (!empty($error)): ?>
        <p class="alerta-error"><?= e($error) ?></p>
    <?php endif; ?>

    <div class="form-container">
        <p>Primero indica las fechas del hospedaje, para mostrarte solo las habitaciones libres en ese rango.</p>
        <form method="GET" action="nuevo.php">
            <label for="checkin">Fecha de Check-in</label>
            <input type="date" id="checkin" name="checkin" required>

            <label for="checkout_estimado">Fecha de Check-out Estimado</label>
            <input type="date" id="checkout_estimado" name="checkout_estimado" required>

            <button type="submit" class="btn">Buscar Habitaciones Disponibles</button>
        </form>
    </div>
</main>
<?php require BASE_PATH . '/views/layout/footer.php'; ?>