<?php
/** Variables esperadas: $habitaciones */
$titulo = 'Gestión de Habitaciones';
$rutaAssets = '../../assets/';
$rutaBase = '../../';
require BASE_PATH . '/views/layout/header.php';
require BASE_PATH . '/views/layout/nav_admin.php';
?>
<main>
    <header class="page-header">
        <h1>Gestión de Habitaciones</h1>
        <nav><a href="nueva.php" class="btn">Ingresar Nueva Habitación</a></nav>
    </header>

    <table>
        <thead><tr><th>ID</th><th>Habitación</th><th>Precio/Noche</th><th>Estado</th><th>Acciones</th></tr></thead>
        <tbody>
        <?php foreach ($habitaciones as $h): ?>
            <tr>
                <td><?= e($h['id_habitacion']) ?></td>
                <td><?= e($h['habitacion']) ?></td>
                <td>$<?= e(number_format((float) $h['precio_noche'], 0)) ?></td>
                <td>
                    <form method="POST" action="actualizar_estado.php" class="estado-form">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id" value="<?= e($h['id_habitacion']) ?>">
                        <select name="estado">
                            <option value="Disponible" <?= $h['estado'] === 'Disponible' ? 'selected' : '' ?>>Disponible</option>
                            <option value="Ocupada" <?= $h['estado'] === 'Ocupada' ? 'selected' : '' ?>>Ocupada</option>
                            <option value="Sin pago" <?= $h['estado'] === 'Sin pago' ? 'selected' : '' ?>>Sin pago</option>
                            <option value="Fuera de servicio" <?= $h['estado'] === 'Fuera de servicio' ? 'selected' : '' ?>>Fuera de servicio</option>
                        </select>
                        <button type="submit">Actualizar</button>
                    </form>
                </td>
                <td><a href="editar.php?id=<?= e($h['id_habitacion']) ?>" class="btn-warning">Editar</a></td>
            </tr>
        <?php endforeach; ?>
        <?php if (empty($habitaciones)): ?>
            <tr><td colspan="4">Aún no hay habitaciones registradas.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</main>
<?php require BASE_PATH . '/views/layout/footer.php'; ?>
