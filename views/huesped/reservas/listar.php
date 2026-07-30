<?php
/** Variables esperadas: $reservas */
$titulo = 'Mis Reservas';
$rutaAssets = '../../assets/';
$rutaBase = '../../';
require BASE_PATH . '/views/layout/header.php';
require BASE_PATH . '/views/layout/nav_huesped.php';
?>
<main>
    <header class="page-header"><h1>Mis Reservas</h1></header>

    <table>
        <thead>
            <tr><th>ID</th><th>Entrada</th><th>Salida</th><th>Personas</th><th>Estado</th><th>Fecha de Registro</th></tr>
        </thead>
        <tbody>
        <?php foreach ($reservas as $r): ?>
            <tr>
                <td><?= e($r['id_reserva']) ?></td>
                <td><?= e($r['dia_entrada']) ?></td>
                <td><?= e($r['dia_salida']) ?></td>
                <td><?= e($r['n_personas']) ?></td>
                <td><?= e($r['estado']) ?></td>
                <td><?= e($r['fecha_reserva']) ?></td>
            </tr>
        <?php endforeach; ?>
        <?php if (empty($reservas)): ?>
            <tr><td colspan="6">Todavía no tienes reservas registradas. Comunícate con recepción para crear una.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</main>
<?php require BASE_PATH . '/views/layout/footer.php'; ?>
