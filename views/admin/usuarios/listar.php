<?php
/** Variables esperadas: $usuarios, $filtroRol, $filtroNombre */
$titulo = 'Gestión de Usuarios';
$rutaAssets = '../../assets/';
$rutaBase = '../../';
require BASE_PATH . '/views/layout/header.php';
require BASE_PATH . '/views/layout/nav_admin.php';
?>
<main>
    <header class="page-header">
        <h1>Gestión de Usuarios</h1>
        <nav>
            <a href="nuevo.php" class="btn">Ingresar Nuevo Usuario</a>
        </nav>
    </header>

    <form method="GET" class="form-container">
        <label for="rol">Filtrar por Rol:</label>
        <select name="rol" id="rol">
            <option value="">Todos</option>
            <option value="Admin" <?= $filtroRol === 'Admin' ? 'selected' : '' ?>>Administrador</option>
            <option value="Recepcionista" <?= $filtroRol === 'Recepcionista' ? 'selected' : '' ?>>Recepcionista</option>
            <option value="Huesped" <?= $filtroRol === 'Huesped' ? 'selected' : '' ?>>Huésped</option>
        </select>

        <label for="nombre">Filtrar por Nombre:</label>
        <input type="text" id="nombre" name="nombre" value="<?= e($filtroNombre) ?>">

        <button type="submit" class="btn">Aplicar Filtros</button>
    </form>

    <table>
        <thead>
            <tr>
                <th>ID</th><th>Nombres</th><th>Apellidos</th><th>Tipo Doc.</th>
                <th>N° Documento</th><th>Ciudad</th><th>Email</th><th>Rol</th><th>Acciones</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($usuarios as $u): ?>
            <tr>
                <td><?= e($u['id_Usuario']) ?></td>
                <td><?= e($u['nombres']) ?></td>
                <td><?= e($u['apellidos']) ?></td>
                <td><?= e($u['tipoDocumento']) ?></td>
                <td><?= e($u['n_Documento']) ?></td>
                <td><?= e($u['ciudad']) ?></td>
                <td><?= e($u['email']) ?></td>
                <td>
                    <form method="POST" action="actualizar_rol.php" class="estado-form">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id_usuario" value="<?= e($u['id_Usuario']) ?>">
                        <select name="rol">
                            <option value="Admin" <?= $u['nombreRol'] === 'Admin' ? 'selected' : '' ?>>Administrador</option>
                            <option value="Recepcionista" <?= $u['nombreRol'] === 'Recepcionista' ? 'selected' : '' ?>>Recepcionista</option>
                            <option value="Huesped" <?= $u['nombreRol'] === 'Huesped' ? 'selected' : '' ?>>Huésped</option>
                        </select>
                        <button type="submit">Actualizar</button>
                    </form>
                </td>
                <td><a href="editar.php?id=<?= e($u['id_Usuario']) ?>" class="btn-warning">Editar</a></td>
            </tr>
        <?php endforeach; ?>
        <?php if (empty($usuarios)): ?>
            <tr><td colspan="9">No hay usuarios que coincidan con el filtro.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</main>
<?php require BASE_PATH . '/views/layout/footer.php'; ?>
