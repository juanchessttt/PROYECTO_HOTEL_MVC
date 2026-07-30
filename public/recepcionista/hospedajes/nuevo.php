<?php
require __DIR__ . '/../../../core/bootstrap.php';
Auth::requireRole(['Recepcionista', 'Admin']);

$controller = new HospedajeController($db);
$idReserva = isset($_GET['id_reserva']) ? (int) $_GET['id_reserva'] : null;

if ($idReserva) {
    // Flujo B: viene de una reserva ya "Convertida"
    $datos = $controller->datosDesdeReserva($idReserva);
    if (!$datos) {
        die('La reserva indicada no existe o no está en estado "Convertida".');
    }
    if (!$datos) {
        die('Esta reserva no está disponible para generar un hospedaje (no existe, no está "Convertida", o ya se generó un hospedaje anteriormente).');
    }

    $reserva = $datos['reserva'];
    $habitaciones = $datos['habitaciones'];

    $checkin = date('Y-m-d H:i:s');       // el check-in real ocurre justo ahora
    $checkoutEstimado = $reserva['dia_salida'];
    $idUsuario = $reserva['id_usuario'];

    $huesped = $datos['huesped'];

    if ($huesped) {
        $nombresPrecargados = $huesped['nombres'];
        $apellidosPrecargados = $huesped['apellidos'];
        $correoPrecargado = $huesped['email'];
    } else {
        $nombresPrecargados = $reserva['nombre_huesped'];
        $apellidosPrecargados = '';
        $correoPrecargado = '';
    }
    $telefonoPrecargado = $reserva['telefono_huesped']; // el teléfono solo vive en reservas (walk-in); si es usuario registrado sin teléfono, queda vacío
} else {
    // Flujo A: hospedaje directo, viene de elegir_fechas.php
    $checkinFecha = input($_GET, 'checkin');
    $checkoutEstimado = input($_GET, 'checkout_estimado');

    if ($checkinFecha === '' || $checkoutEstimado === '') {
        redirect('elegir_fechas.php');
    }

    $habitaciones = $controller->datosDirecto($checkinFecha, $checkoutEstimado);
    $checkin = $checkinFecha . ' ' . date('H:i:s');
    $idUsuario = null;

    $nombresPrecargados = '';
    $apellidosPrecargados = '';
    $telefonoPrecargado = '';
    $correoPrecargado = '';
}

$error = null;
require BASE_PATH . '/views/recepcionista/hospedajes/form.php';