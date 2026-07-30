<?php
/** Variables esperadas: $error (string|null) */
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro - Hotel Golden</title>
    <link rel="stylesheet" href="assets/css/registro.css">
</head>
<body>
    <div class="register-container">
        <h2>Crear Cuenta</h2>

        <?php if (!empty($error)): ?>
            <p class="alerta-error"><?= e($error) ?></p>
        <?php endif; ?>

        <form action="registro.php" method="POST">
            <?= csrf_field() ?>

            <label for="nombres">Nombres</label>
            <input type="text" id="nombres" name="nombres" required>

            <label for="apellidos">Apellidos</label>
            <input type="text" id="apellidos" name="apellidos" required>

            <label for="tipoDocumento">Tipo de Documento</label>
            <select id="tipoDocumento" name="id_tipoDocumento" required>
                <option value="">Seleccione...</option>
                <option value="1">Cédula</option>
                <option value="2">Pasaporte</option>
                <option value="3">Tarjeta de Identidad</option>
            </select>

            <label for="nroDocumento">Número de Documento</label>
            <input type="text" id="nroDocumento" name="nro_Documento" required>

            <label for="ciudad">Ciudad</label>
            <select id="ciudad" name="id_Ciudad" required>
                <option value="">Seleccione...</option>
                <option value="1">Manizales</option>
                <option value="2">La Dorada</option>
                <option value="3">Bogotá</option>
            </select>

            <label for="email">Correo electrónico</label>
            <input type="email" id="email" name="email" required>

            <label for="contraseña">Contraseña</label>
            <input type="password" id="contraseña" name="contraseña" required minlength="6">

            <button type="submit" class="btn">Registrarme</button>
            <a href="login.php" class="btn-warning">Ya tengo cuenta</a>
        </form>
    </div>
</body>
</html>
