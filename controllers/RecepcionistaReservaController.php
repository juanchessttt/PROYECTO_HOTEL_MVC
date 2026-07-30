<?php
class RecepcionistaReservaController
{
    private Reserva $model;
    private Habitacion $habitacionModel;
    private Usuario $usuarioModel;

    public function __construct(private Database $db)
    {
        $this->model = new Reserva($db);
        $this->habitacionModel = new Habitacion($db);
        $this->usuarioModel = new Usuario($db);
    }

    public function listar(): array
    {
        $filtroEstado = input($_GET, 'estado');
        $filtroNombre = input($_GET, 'nombre');
        return [
            'reservas' => $this->model->listar($filtroEstado, $filtroNombre),
            'filtroEstado' => $filtroEstado,
            'filtroNombre' => $filtroNombre,
        ];
    }

    public function datosFormularioNueva(): array
    {
        return [
            'usuarios' => $this->db->select('SELECT id_Usuario, nombres, apellidos FROM usuario ORDER BY nombres'),
            'habitaciones' => $this->habitacionModel->listarDisponibles(),
        ];
    }

    public function crear(): ?string
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return null;
        }
        csrf_verify();

        $tipoHuesped = input($_POST, 'tipo_huesped');
        $idUsuarioRaw = input($_POST, 'id_usuario');
        $habitaciones = $_POST['habitaciones'] ?? [];

        $datos = [
            'id_usuario'        => ($tipoHuesped === 'registrado' && $idUsuarioRaw !== '') ? (int) $idUsuarioRaw : null,
            'nombre_huesped'    => input($_POST, 'nombre_huesped'),
            'documento_huesped' => input($_POST, 'documento_huesped'),
            'telefono_huesped'  => input($_POST, 'telefono_huesped'),
            'dia_entrada'       => input($_POST, 'dia_entrada'),
            'dia_salida'        => input($_POST, 'dia_salida'),
            'n_personas'        => input($_POST, 'n_personas', '1'),
        ];

        if ($datos['dia_entrada'] === '' || $datos['dia_salida'] === '' || empty($habitaciones)) {
            return 'Selecciona fechas y al menos una habitación.';
        }
        if ($tipoHuesped === 'registrado' && !$datos['id_usuario']) {
            return 'Selecciona un huésped registrado.';
        }

        $idReserva = $this->model->crear($datos, $habitaciones);
        if (!$idReserva) {
            return 'No se pudo crear la reserva.';
        }
        redirect('listar.php');
    }

    public function actualizarEstado(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            csrf_verify();
            $id = (int) input($_POST, 'id_reserva');
            $estado = input($_POST, 'estado');
            if ($id > 0 && $estado !== '') {
                $this->model->actualizarEstado($id, $estado);
            }
        }
        redirect('listar.php');
    }
}
