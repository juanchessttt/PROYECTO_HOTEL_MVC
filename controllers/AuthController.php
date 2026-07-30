<?php
class AuthController
{
    private Usuario $usuarioModel;

    public function __construct(Database $db)
    {
        $this->usuarioModel = new Usuario($db);
    }

    /** Devuelve ['error' => string] o hace login+redirect si todo sale bien. */
    public function login(): ?string
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return null;
        }

        csrf_verify();

        $email = input($_POST, 'email');
        $password = $_POST['contraseña'] ?? '';

        $usuario = $this->usuarioModel->buscarPorEmail($email);
        if (!$usuario || !password_verify($password, $usuario['contraseña'])) {
            return 'Correo o contraseña incorrectos.';
        }

        $rol = $this->usuarioModel->obtenerRol((int) $usuario['id_Usuario']);
        if (!$rol) {
            return 'Tu usuario no tiene un rol asignado. Contacta al administrador.';
        }

        Auth::login($usuario, $rol);
        Auth::redirectToDashboard($rol);
    }

    /** Devuelve mensaje de error, o null y redirige si el registro fue exitoso. */
    public function registrar(): ?string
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

        if ($datos['nombres'] === '' || $datos['email'] === '' || $datos['password'] === '') {
            return 'Completa todos los campos obligatorios.';
        }
        if ($this->usuarioModel->buscarPorEmail($datos['email'])) {
            return 'Ya existe una cuenta registrada con ese correo.';
        }

        $id = $this->usuarioModel->crear($datos, 'Huesped');
        if (!$id) {
            return 'No se pudo completar el registro. Intenta de nuevo.';
        }

        redirect('login.php?registrado=1');
    }

    public function logout(): void
    {
        Auth::logout();
        redirect('login.php');
    }
}
