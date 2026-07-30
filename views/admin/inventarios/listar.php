<?php
/** Variables esperadas: $items */
$titulo = 'Inventario';
$rutaAssets = '../../assets/';
$rutaBase = '../../';
require BASE_PATH . '/views/layout/header.php';
require BASE_PATH . '/views/layout/nav_admin.php';
?>
<main>
    <header class="page-header">
        <h1>Inventario</h1>
        <nav><a href="nuevo.php" class="btn">Ingresar Nuevo Ítem</a></nav>
    </header>

    <table>
        <thead><tr><th>ID</th><th>Nombre</th><th>Referencia</th><th>Estado</th><th>Acciones</th></tr></thead>
        <tbody>
        <?php foreach ($items as $i): ?>
            <tr>
                <td><?= e($i['id_inventario']) ?></td>
                <td><?= e($i['nombre']) ?></td>
                <td><?= e($i['referencia']) ?></td>
                <td>
                    <form method="POST" action="actualizar_estado.php" class="estado-form">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id_inventario" value="<?= e($i['id_inventario']) ?>">
                        <select name="estado" id='estado'>
                            <option value="Disponible" <?= $i['estado'] === 'Disponible' ? 'selected' : '' ?>>Disponible</option>
                            <option value="En uso" <?= $i['estado'] === 'En uso' ? 'selected' : '' ?>>En uso</option>
                            <option value="Dañado" <?= $i['estado'] === 'Dañado' ? 'selected' : '' ?>>Dañado</option>
                        </select>
                        <button type="submit">Actualizar</button>
                    </form>
                </td>
                <td><a href="editar.php?id=<?= e($i['id_inventario']) ?>" class="btn-warning">Editar</a></td>
            </tr>
        <?php endforeach; ?>
        <?php if (empty($items)): ?>
            <tr><td colspan="5">Aún no hay ítems de inventario registrados.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</main>
<?php require BASE_PATH . '/views/layout/footer.php'; ?>
