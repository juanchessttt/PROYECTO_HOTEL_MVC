<?php
class AdminHabitacionController
{
    private Habitacion $model;

    public function __construct(Database $db)
    {
        $this->model = new Habitacion($db);
    }

    public function listar(): array
    {
        return $this->model->listar();
    }

    public function crear(): ?string
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return null;
        }
        csrf_verify();

        $nombre = input($_POST, 'habitacion');
        $estado = input($_POST, 'estado', 'Disponible');
        $precioNoche = (float) input($_POST, 'precio_noche', '0');

        if ($nombre === '') {
            return 'El nombre/número de habitación es obligatorio.';
        }
        if (!$this->model->crear($nombre, $estado,  $precioNoche)) {
            return 'No se pudo registrar la habitación.';
        }
        redirect('listar.php');
    }

    public function obtenerParaEditar(int $id): ?array
    {
        return $this->model->buscarPorId($id);
    }

    public function actualizar(int $id): ?string
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return null;
        }
        csrf_verify();

        $nombre = input($_POST, 'habitacion');
        $estado = input($_POST, 'estado');
        $precioNoche = (float) input($_POST, 'precio_noche', '0');

        if (!$this->model->actualizar($id, $nombre, $estado, $precioNoche)) {
            return 'No se pudo actualizar la habitación.';
        }
        redirect('listar.php');
    }

    public function actualizarEstado(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            csrf_verify();
            $id = (int) input($_POST, 'id');
            $estado = input($_POST, 'estado');
            if ($id > 0 && $estado !== '') {
                $this->model->actualizarEstado($id, $estado);
            }
        }
        redirect('listar.php');
    }
}
