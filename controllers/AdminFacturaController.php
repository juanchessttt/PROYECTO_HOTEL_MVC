<?php
class AdminFacturaController
{
    private Factura $model;
    private Reserva $reservaModel;

    public function __construct(Database $db)
    {
        $this->model = new Factura($db);
        $this->reservaModel = new Reserva($db);
    }

    public function listar(): array
    {
        return $this->model->listar();
    }

    /** Reservas confirmadas o convertidas, candidatas a facturar. */
    public function reservasDisponibles(): array
    {
        return array_filter(
            $this->reservaModel->listar(),
            fn ($r) => in_array($r['estado'], ['Confirmada', 'Convertida'], true)
        );
    }

    public function crear(): ?string
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return null;
        }
        csrf_verify();

        $idReserva = (int) input($_POST, 'id_reserva');
        $valorTotal = (float) input($_POST, 'valor_total');
        $observaciones = input($_POST, 'observaciones');

        if ($idReserva <= 0 || $valorTotal <= 0) {
            return 'Selecciona una reserva y digita un valor total válido.';
        }
        if (!$this->model->crear($idReserva, $valorTotal, $observaciones)) {
            return 'No se pudo generar la factura.';
        }
        redirect('listar.php');
    }

    public function actualizarEstado(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            csrf_verify();
            $id = (int) input($_POST, 'id_factura');
            $estado = input($_POST, 'estado');
            if ($id > 0 && $estado !== '') {
                $this->model->actualizarEstado($id, $estado);
            }
        }
        redirect('listar.php');
    }
}
