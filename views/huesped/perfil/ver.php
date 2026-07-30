<?php
/** Variables esperadas: $usuario, $error (string|null), $actualizado (bool) */
$titulo = 'Mi Perfil';
$rutaAssets = '../../assets/';
$rutaBase = '../../';
require BASE_PATH . '/views/layout/header.php';
require BASE_PATH . '/views/layout/nav_huesped.php';
?>
<main>
    <header class="page-header"><h1>Mi Perfil</h1></header>

    <?php if (!empty($error)): ?>
        <p class="alerta-error"><?= e($error) ?></p>
    <?php endif; ?>
    <?php if (!empty($actualizado)): ?>
        <p class="alerta-exito">Tus datos se actualizaron correctamente.</p>
    <?php endif; ?>

    <div class="form-container">
        <form method="POST" action="perfil.php">
            <?= csrf_field() ?>

            <label for="nombres">Nombres</label>
            <input type="text" id="nombres" name="nombres" value="<?= e($usuario['nombres'] ?? '') ?>" required>

            <label for="apellidos">Apellidos</label>
            <input type="text" id="apellidos" name="apellidos" value="<?= e($usuario['apellidos'] ?? '') ?>" required>

            <label for="tipoDocumento">Tipo de Documento</label>
            <select id="tipoDocumento" name="id_tipoDocumento" required>
                <option value="1" <?= ($usuario['id_TipoDocumento'] ?? null) == 1 ? 'selected' : '' ?>>Cédula</option>
                <option value="2" <?= ($usuario['id_TipoDocumento'] ?? null) == 2 ? 'selected' : '' ?>>Pasaporte</option>
                <option value="3" <?= ($usuario['id_TipoDocumento'] ?? null) == 3 ? 'selected' : '' ?>>Tarjeta de Identidad</option>
            </select>

            <label for="nroDocumento">Número de Documento</label>
            <input type="text" id="nroDocumento" name="nro_Documento" value="<?= e($usuario['n_Documento'] ?? '') ?>" required>

            <label for="ciudad">Ciudad</label>
            <select id="ciudad" name="id_Ciudad" required>
                <option value="1" <?= ($usuario['id_Ciudad'] ?? null) == 1 ? 'selected' : '' ?>>Manizales</option>
                <option value="2" <?= ($usuario['id_Ciudad'] ?? null) == 2 ? 'selected' : '' ?>>La Dorada</option>
                <option value="3" <?= ($usuario['id_Ciudad'] ?? null) == 3 ? 'selected' : '' ?>>Bogotá</option>
            </select>

            <label for="email">Correo electrónico</label>
            <input type="email" id="email" name="email" value="<?= e($usuario['email'] ?? '') ?>" required>

            <button type="submit" class="btn">Guardar Cambios</button>
        </form>
    </div>
</main>
<?php require BASE_PATH . '/views/layout/footer.php'; ?>
