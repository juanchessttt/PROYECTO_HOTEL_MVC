<?php
/** Variables esperadas: $usuarios, $habitaciones, $error */
$titulo = 'Nueva Reserva';
$rutaAssets = '../../assets/';
$rutaBase = '../../';
require BASE_PATH . '/views/layout/header.php';
require BASE_PATH . '/views/layout/nav_recepcionista.php';
?>
<main>
    <header class="page-header"><h1>Crear Nueva Reserva</h1></header>

    <?php if (!empty($error)): ?>
        <p class="alerta-error"><?= e($error) ?></p>
    <?php endif; ?>

    <div class="form-container">
        <form method="POST" action="insertar.php">
            <?= csrf_field() ?>

            <label>Tipo de Huésped:</label>
            <select name="tipo_huesped" id="tipo_huesped" onchange="toggleHuespedFields(this.value)" required>
                <option value="registrado">Registrado</option>
                <option value="externo">Externo</option>
            </select>

            <div id="registradoFields">
                <label for="id_usuario">Seleccionar Huésped Registrado:</label>
                <select name="id_usuario" id="id_usuario">
                    <option value="">Seleccione...</option>
                    <?php foreach ($usuarios as $u): ?>
                        <option value="<?= e($u['id_Usuario']) ?>">
                            <?= e($u['nombres'] . ' ' . $u['apellidos']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div id="externoFields" style="display:none;">
                <label for="nombre_huesped">Nombre:</label>
                <input type="text" name="nombre_huesped" id="nombre_huesped">

                <label for="documento_huesped">Documento:</label>
                <input type="text" name="documento_huesped" id="documento_huesped">

                <label for="telefono_huesped">Teléfono:</label>
                <input type="text" name="telefono_huesped" id="telefono_huesped">
            </div>

            <label for="dia_entrada">Fecha Entrada:</label>
            <input type="date" name="dia_entrada" required>

            <label for="dia_salida">Fecha Salida:</label>
            <input type="date" name="dia_salida" required>

            <label for="n_personas">Número de Personas:</label>
            <input type="number" name="n_personas" min="1" required>

            <label for="habitaciones">Habitaciones:</label>
            <select name="habitaciones[]" id="habitaciones" multiple required>
                <?php foreach ($habitaciones as $h): ?>
                    <option value="<?= e($h['id_habitacion']) ?>">Habitación <?= e($h['habitacion']) ?></option>
                <?php endforeach; ?>
            </select>
            <small>Puede seleccionar varias habitaciones con CTRL + clic</small>

            <button type="submit" class="btn">Guardar Reserva</button>
            <a href="listar.php" class="btn-warning">Cancelar</a>
        </form>
    </div>
</main>

<script src="<?= e($rutaAssets) ?>js/java.js"></script>
<script>
    function toggleHuespedFields(tipo) {
        document.getElementById('registradoFields').style.display = (tipo === 'registrado') ? 'block' : 'none';
        document.getElementById('externoFields').style.display = (tipo === 'externo') ? 'block' : 'none';
    }
</script>
<?php require BASE_PATH . '/views/layout/footer.php'; ?>
