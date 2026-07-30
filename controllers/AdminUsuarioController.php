<?php
class AdminUsuarioController
{
    private Usuario $model;

    public function __construct(Database $db)
    {
        $this->model = new Usuario($db);
    }

    public function listar(): array
    {
        $filtroRol = input($_GET, 'rol');
        $filtroNombre = input($_GET, 'nombre');
        return [
            'usuarios' => $this->model->listar($filtroRol, $filtroNombre),
            'filtroRol' => $filtroRol,
            'filtroNombre' => $filtroNombre,
        ];
    }

    public function crear(): ?string
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return null;
        }
        csrf_verify();

        $datos = [
            'nombres'          => input($_POST, 'nombres'),
            'apellidos'        => input($_POST, 'apellidos'),
            'id_tipoDocumento' => input($_POST, 'id_tipoDocumento'),
            'n_documento'      => input($_POST, 'nro_Documento'),
            'id_ciudad'        => input($_POST, 'id_Ciudad'),
            'email'            => input($_POST, 'email'),
            'password'         => $_POST['contraseña'] ?? '',
        ];
        $rol = input($_POST, 'rol', 'Huesped');

        if ($datos['nombres'] === '' || $datos['email'] === '' || $datos['password'] === '') {
            return 'Completa todos los campos obligatorios.';
        }

        $id = $this->model->crear($datos, $rol);
        if (!$id) {
            return 'No se pudo registrar el usuario.';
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

        $datos = [
            'nombres'          => input($_POST, 'nombres'),
            'apellidos'        => input($_POST, 'apellidos'),
            'id_tipoDocumento' => input($_POST, 'id_tipoDocumento'),
            'n_documento'      => input($_POST, 'nro_Documento'),
            'id_ciudad'        => input($_POST, 'id_Ciudad'),
            'email'            => input($_POST, 'email'),
            'rol'              => input($_POST, 'rol'),
        ];

        if (!$this->model->actualizar($id, $datos)) {
            return 'No se pudo actualizar el usuario.';
        }
        redirect('listar.php');
    }

    public function actualizarRol(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            csrf_verify();
            $id = (int) input($_POST, 'id_usuario');
            $rol = input($_POST, 'rol');
            if ($id > 0 && $rol !== '') {
                $this->model->asignarRol($id, $rol);
            }
        }
        redirect('listar.php');
    }
}
