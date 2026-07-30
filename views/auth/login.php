<?php
/** Variables esperadas: $error (string|null), $registrado (bool) */
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - Hotel Golden</title>
    <link rel="stylesheet" href="assets/css/login.css">
</head>
<body>
    <div class="login-container">
        <h2>Iniciar Sesión</h2>

        <?php if (!empty($registrado)): ?>
            <p class="alerta-exito">Registro exitoso. Ahora puedes iniciar sesión.</p>
        <?php endif; ?>
        <?php if (!empty($error)): ?>
            <p class="alerta-error"><?= e($error) ?></p>
        <?php endif; ?>

        <form action="login.php" method="POST">
            <?= csrf_field() ?>

            <label for="email">Correo electrónico:</label>
            <input type="email" id="email" name="email" required>

            <label for="contraseña">Contraseña:</label>
            <input type="password" id="contraseña" name="contraseña" required>

            <button type="submit" class="btn">Ingresar</button>
            <a href="index.php" class="btn-warning">Volver al inicio</a>
        </form>
        <p>¿No tienes cuenta? <a href="registro.php">Regístrate aquí</a></p>
    </div>
</body>
</html>
