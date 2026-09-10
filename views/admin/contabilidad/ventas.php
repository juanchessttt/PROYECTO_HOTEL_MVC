<?php
/** Variables esperadas: $resumen (array), $fechaDesde (string), $fechaHasta (string) */
$titulo = 'Ventas por Período';
$rutaAssets = '../../assets/';
$rutaBase = '../../';
require BASE_PATH . '/views/layout/header.php';
require BASE_PATH . '/views/layout/nav_admin.php';
?>
<main>
    <header class="page-header"><h1>Ventas por Período</h1></header>

    <nav class="page-header">
        <a href="listar.php" class="btn-warning">Volver a Contabilidad</a>
    </nav>

    <div class="form-container">
        <form method="GET" action="ventas.php">
            <label for="desde">Desde</label>
            <input type="date" id="desde" name="desde" value="<?= e($fechaDesde) ?>">

            <label for="hasta">Hasta</label>
            <input type="date" id="hasta" name="hasta" value="<?= e($fechaHasta) ?>">

            <button type="submit" class="btn">Filtrar</button>
        </form>
    </div>

    <table>
        <thead>
            <tr><th>Categoría</th><th>Total Vendido</th></tr>
        </thead>
        <tbody>
            <tr><td>Hospedaje</td><td>$<?= e(number_format($resumen['Hospedaje'], 0)) ?></td></tr>
            <tr><td>Producto</td><td>$<?= e(number_format($resumen['Producto'], 0)) ?></td></tr>
            <tr><td>Servicio</td><td>$<?= e(number_format($resumen['Servicio'], 0)) ?></td></tr>
            <tr><td><strong>Total</strong></td><td><strong>$<?= e(number_format($resumen['total'], 0)) ?></strong></td></tr>
        </tbody>
    </table>
</main>
<?php require BASE_PATH . '/views/layout/footer.php'; ?>