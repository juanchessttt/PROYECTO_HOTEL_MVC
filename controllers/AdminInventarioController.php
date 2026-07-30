<?php
class AdminInventarioController
{
    private Inventario $model;

    public function __construct(Database $db)
    {
        $this->model = new Inventario($db);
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

        $nombre = input($_POST, 'nombre');
        $referencia = input($_POST, 'referencia');
        $estado = input($_POST, 'estado', 'Disponible');

        if ($nombre === '') {
            return 'El nombre del ítem es obligatorio.';
        }
        if (!$this->model->crear($nombre, $referencia, $estado)) {
            return 'No se pudo registrar el ítem de inventario.';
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

        $nombre = input($_POST, 'nombre');
        $referencia = input($_POST, 'referencia');
        $estado = input($_POST, 'estado');

        if (!$this->model->actualizar($id, $nombre, $referencia, $estado)) {
            return 'No se pudo actualizar el ítem.';
        }
        redirect('listar.php');
    }

    public function actualizarEstado(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            csrf_verify();
            $id = (int) input($_POST, 'id_inventario');
            $estado = input($_POST, 'estado');
            if ($id > 0 && $estado !== '') {
                $this->model->actualizarEstado($id, $estado);
            }
        }
        redirect('listar.php');
    }
}
