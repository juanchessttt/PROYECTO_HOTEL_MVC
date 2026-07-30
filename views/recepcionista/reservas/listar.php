<?php
/** Variables esperadas: $reservas, $filtroEstado, $filtroNombre */
$titulo = 'Gestión de Reservas';
$rutaAssets = '../../assets/';
$rutaBase = '../../';
require BASE_PATH . '/views/layout/header.php';
require BASE_PATH . '/views/layout/nav_recepcionista.php';
?>
<main>
    <header class="page-header">
        <h1>Gestión de Reservas</h1>
        <nav><a href="nueva.php" class="btn">Crear Nueva Reserva</a></nav>
    </header>

    <form method="GET" class="form-container">
        <label for="estado">Filtrar por Estado:</label>
        <select name="estado" id="estado">
            <option value="">Todos</option>
            <option value="Pendiente" <?= $filtroEstado === 'Pendiente' ? 'selected' : '' ?>>Pendiente</option>
            <option value="Confirmada" <?= $filtroEstado === 'Confirmada' ? 'selected' : '' ?>>Confirmada</option>
            <option value="Anulada" <?= $filtroEstado === 'Anulada' ? 'selected' : '' ?>>Anulada</option>
            <option value="Convertida" <?= $filtroEstado === 'Convertida' ? 'selected' : '' ?>>Convertida</option>
        </select>

        <label for="nombre">Filtrar por Nombre:</label>
        <input type="text" id="nombre" name="nombre" value="<?= e($filtroNombre) ?>">

        <button type="submit" class="btn">Aplicar Filtros</button>
    </form>

    <table>
        <thead>
            <tr>
                <th>ID</th><th>Huésped</th><th>Documento</th><th>Teléfono</th>
                <th>Entrada</th><th>Salida</th><th>Personas</th><th>Estado</th><th>Registrada</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($reservas as $r): ?>
            <tr>
                <td><?= e($r['id_reserva']) ?></td>
                <td><?= e(trim(($r['nombres'] ?? '') . ' ' . ($r['apellidos'] ?? '')) ?: $r['nombre_huesped']) ?></td>
                <td><?= e($r['documento_huesped']) ?></td>
                <td><?= e($r['telefono_huesped']) ?></td>
                <td><?= e($r['dia_entrada']) ?></td>
                <td><?= e($r['dia_salida']) ?></td>
                <td><?= e($r['n_personas']) ?></td>
                <td>
                    <?php if (!$r['tiene_hospedaje']) { ?>
                        <form method="POST" action="actualizar_estado.php" class="estado-form">
                            <?= csrf_field() ?>
                            <input type="hidden" name="id_reserva" value="<?= e($r['id_reserva']) ?>">
                            <select name="estado">
                                <option value="Pendiente" <?= $r['estado'] === 'Pendiente' ? 'selected' : '' ?>>Pendiente</option>
                                <option value="Confirmada" <?= $r['estado'] === 'Confirmada' ? 'selected' : '' ?>>Confirmada</option>
                                <option value="Anulada" <?= $r['estado'] === 'Anulada' ? 'selected' : '' ?>>Anulada</option>
                                <option value="Convertida" <?= $r['estado'] === 'Convertida' ? 'selected' : '' ?>>Convertida</option>
                            </select>
                            <button type="submit">Actualizar</button>
                        </form>
                        <?php if ($r['estado'] === 'Convertida') { ?>
                            <a href="../hospedajes/nuevo.php?id_reserva=<?= e($r['id_reserva']) ?>" class="btn-accion-fila">Generar Hospedaje</a>
                        <?php } ?>
                    <?php } else { ?>
                        <strong><?= e($r['estado']) ?></strong> (hospedaje ya generado)
                    <?php } ?>
                </td>
                <td><?= e($r['fecha_reserva']) ?></td>
            </tr>
        <?php endforeach; ?>
        <?php if (empty($reservas)): ?>
            <tr><td colspan="9">No hay reservas que coincidan con el filtro.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</main>
<?php require BASE_PATH . '/views/layout/footer.php'; ?>
