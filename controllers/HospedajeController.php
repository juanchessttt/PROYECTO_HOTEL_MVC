<?php
class HospedajeController
{
    private Hospedaje $model;
    private Reserva $reservaModel;
    private Habitacion $habitacionModel;
    private Usuario $usuarioModel; 

    public function __construct(private Database $db)
    {
        $this->model = new Hospedaje($db);
        $this->reservaModel = new Reserva($db);
        $this->habitacionModel = new Habitacion($db);
        $this->usuarioModel = new Usuario($db);
    }

    public function listar(): array
    {
        return $this->model->listarActivos();
    }

    /**
     * Datos para precargar el formulario cuando el hospedaje viene
     * de una reserva ya "Convertida". Devuelve null si la reserva
     * no existe o no está en el estado correcto (evita manipular la URL).
     */
    public function datosDesdeReserva(int $idReserva): ?array
    {
        $reserva = $this->reservaModel->buscarPorId($idReserva);
        if (!$reserva || $reserva['estado'] !== 'Convertida') {
            return null;
        }
        if ($this->model->existeParaReserva($idReserva)) {   
            return null;
        }

        $habitacionesReserva = $this->reservaModel->habitacionesDeReserva($idReserva);
        $habitaciones = [];
        foreach ($habitacionesReserva as $hr) {
            $habitaciones[] = $this->habitacionModel->buscarPorId((int) $hr['id_habitacion']);
        }
        $huesped = $reserva['id_usuario'] ? $this->usuarioModel->buscarPorId((int) $reserva['id_usuario']) : null;

        return ['reserva' => $reserva, 'habitaciones' => $habitaciones, 'huesped' => $huesped];
    }

    /** Habitaciones libres para un hospedaje DIRECTO, dado un rango de fechas ya elegido. */
    public function datosDirecto(string $checkin, string $checkoutEstimado): array
    {
        return $this->habitacionModel->listarDisponiblesEnFechas($checkin, $checkoutEstimado);
    }

    public function crear(): ?string
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return null;
        }
        csrf_verify();

        $idReserva = input($_POST, 'id_reserva');
        $idUsuario = input($_POST, 'id_usuario');
        $checkin = input($_POST, 'checkin');
        $checkoutEstimado = input($_POST, 'checkout_estimado');
        $idsHabitaciones = $_POST['habitaciones'] ?? [];
        $precios = $_POST['precios'] ?? [];

        if ($checkin === '' || $checkoutEstimado === '' || empty($idsHabitaciones)) {
            return 'Completa el check-in, el check-out estimado y selecciona al menos una habitación.';
        }

        $datos = [
            'id_reserva' => $idReserva !== '' ? (int) $idReserva : null,
            'id_usuario' => $idUsuario !== '' ? (int) $idUsuario : null,
            'nombres' => input($_POST, 'nombres'),
            'apellidos' => input($_POST, 'apellidos'),
            'telefono' => input($_POST, 'telefono'),
            'correo' => input($_POST, 'correo'),
            'checkin' => $checkin,
            'checkout_estimado' => $checkoutEstimado,
        ];

        if ($datos['nombres'] === '' || $datos['apellidos'] === '') {
            return 'El nombre y apellido del huésped son obligatorios.';
        }

        $habitaciones = [];
        foreach ($idsHabitaciones as $idHabitacion) {
            $habitaciones[] = [
                'id_habitacion' => (int) $idHabitacion,
                'precio_noche' => (float) ($precios[$idHabitacion] ?? 0),
            ];
        }

        $id = $this->model->crear($datos, $habitaciones);
        if (!$id) {
            return 'No se pudo registrar el hospedaje.';
        }

        redirect('listar.php');
    }

    public function checkout(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            csrf_verify();
            $id = (int) input($_POST, 'id_hospedaje');
            if ($id > 0) {
                $this->model->checkout($id);
            }
        }
        redirect('listar.php');
    }
}