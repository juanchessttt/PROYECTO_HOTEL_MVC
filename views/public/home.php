<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hotel Golden Center</title>
    <link rel="stylesheet" href="assets/css/estilos.css">
    <link rel="stylesheet" href="assets/css/index.css">
</head>
<body>
    <?php require BASE_PATH . '/views/public/nav.php'; ?>

    <div class="banner">
        <div class="slide fade"><img src="assets/img/img1.jpg" alt="Hotel Golden Center"></div>
        <div class="slide fade"><img src="assets/img/img2.jpg" alt="Hotel Golden Center"></div>
        <div class="slide fade"><img src="assets/img/img3.jpg" alt="Hotel Golden Center"></div>
    </div>

    <header>
        <h1>Bienvenido a Hotel Golden Center</h1>
    </header>

    <main>
        <section class="info">
            <h2>Descubre la experiencia</h2>
            <p>
                Nuestro hotel combina lujo, comodidad y servicio excepcional.
                Disfruta de habitaciones modernas, instalaciones de primera y atención personalizada.
            </p>
        </section>

        <section class="acciones">
            <a href="login.php" class="btn">Iniciar Sesión</a>
            <a href="registro.php" class="btn-warning">Registrarse</a>
        </section>

        <section class="extras">
            <h3>¿Por qué elegirnos?</h3>
            <ul>
                <li>Habitaciones confortables y modernas</li>
                <li>Inventario de calidad para tu comodidad</li>
                <li>Gestión transparente y segura</li>
                <li>Atención personalizada 24/7</li>
            </ul>
        </section>
    </main>
</body>
</html>
