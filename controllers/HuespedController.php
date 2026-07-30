<?php
/**
 * Todo lo que un Huésped puede ver de sí mismo. Ningún método aquí
 * acepta un id_usuario externo: siempre usa Auth::userId(), así un
 * huésped nunca puede ver datos de otro con solo cambiar la URL.
 */
class HuespedController
{
    private Reserva $reservaModel;
    private Usuario $usuarioModel;
    private Factura $facturaModel;

    public function __construct(Database $db)
    {
        $this->reservaModel = new Reserva($db);
        $this->usuarioModel = new Usuario($db);
        $this->facturaModel = new Factura($db);
    }

    public function misReservas(): array
    {
        return $this->reservaModel->listarPorUsuario((int) Auth::userId());
    }

    public function misFacturas(): array
    {
        return $this->facturaModel->listarPorUsuario((int) Auth::userId());
    }

    public function miPerfil(): ?array
    {
        return $this->usuarioModel->buscarPorId((int) Auth::userId());
    }

    public function actualizarPerfil(): ?string
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return null;
        }
        csrf_verify();

        $id = (int) Auth::userId();
        $datos = [
            'nombres'          => input($_POST, 'nombres'),
            'apellidos'        => input($_POST, 'apellidos'),
            'id_tipoDocumento' => input($_POST, 'id_tipoDocumento'),
            'n_documento'      => input($_POST, 'nro_Documento'),
            'id_ciudad'        => input($_POST, 'id_Ciudad'),
            'email'            => input($_POST, 'email'),
            // Nota: un huésped NO puede cambiar su propio rol, por eso
            // 'rol' no se incluye aquí aunque el modelo lo permita.
        ];

        if (!$this->usuarioModel->actualizar($id, $datos)) {
            return 'No se pudo actualizar tu perfil.';
        }
        redirect('ver.php?actualizado=1');
    }
}
