<?php
/**
 * Variables esperadas:
 * $error (string|null)
 * $checkin (string), $checkoutEstimado (string)
 * $habitaciones (array) - habitaciones disponibles para ese rango
 * $idReserva (int|null), $idUsuario (int|null)
 * $nombresPrecargados, $apellidosPrecargados, $telefonoPrecargado, $correoPrecargado (string)
 */
$titulo = 'Nuevo Hospedaje';
$rutaAssets = '../../assets/';
$rutaBase = '../../';
require BASE_PATH . '/views/layout/header.php';
require BASE_PATH . '/views/layout/nav_recepcionista.php';
?>
<main>
    <header class="page-header"><h1>Registrar Hospedaje</h1></header>

    <?php if (!empty($error)): ?>
        <p class="alerta-error"><?= e($error) ?></p>
    <?php endif; ?>

    <div class="form-container">
        <p>
            Check-in: <strong><?= e($checkin) ?></strong> —
            Check-out estimado: <strong><?= e($checkoutEstimado) ?></strong>
        </p>

        <?php if (empty($habitaciones)): ?>
            <p class="alerta-error">No hay habitaciones libres para ese rango de fechas.</p>
            <a href="listar.php" class="btn-warning">Volver</a>
        <?php else: ?>
            <form method="POST" action="insertar.php">
                <?= csrf_field() ?>
                <input type="hidden" name="id_reserva" value="<?= e((string) $idReserva) ?>">
                <input type="hidden" name="id_usuario" value="<?= e((string) $idUsuario) ?>">
                <input type="hidden" name="checkin" value="<?= e($checkin) ?>">
                <input type="hidden" name="checkout_estimado" value="<?= e($checkoutEstimado) ?>">

                <label for="nombres">Nombres del Huésped</label>
                <input type="text" id="nombres" name="nombres" value="<?= e($nombresPrecargados) ?>" required>

                <label for="apellidos">Apellidos del Huésped</label>
                <input type="text" id="apellidos" name="apellidos" value="<?= e($apellidosPrecargados) ?>" required>

                <label for="telefono">Teléfono</label>
                <input type="text" id="telefono" name="telefono" value="<?= e($telefonoPrecargado) ?>">

                <label for="correo">Correo</label>
                <input type="email" id="correo" name="correo" value="<?= e($correoPrecargado) ?>">

                <label>Habitaciones disponibles para estas fechas</label>
                <?php foreach ($habitaciones as $h): ?>
                    <div>
                        <input type="checkbox" name="habitaciones[]" value="<?= e($h['id_habitacion']) ?>"
                               id="hab_<?= e($h['id_habitacion']) ?>">
                        <input type="hidden" name="precios[<?= e($h['id_habitacion']) ?>]" value="<?= e($h['precio_noche']) ?>">
                        <label for="hab_<?= e($h['id_habitacion']) ?>">
                            Habitación <?= e($h['habitacion']) ?> —
                            $<?= e(number_format((float) $h['precio_noche'], 0)) ?> / noche
                        </label>
                    </div>
                <?php endforeach; ?>

                <button type="submit" class="btn">Confirmar Hospedaje</button>
                <a href="listar.php" class="btn-warning">Cancelar</a>
            </form>
        <?php endif; ?>
    </div>
</main>
<?php require BASE_PATH . '/views/layout/footer.php'; ?>