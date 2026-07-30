<?php
class CajaController
{
    private Turno $turnoModel;
    private Movimiento $movimientoModel;
    private CatalogoVenta $catalogoVentaModel;

    public function __construct(private Database $db)
    {
        $this->turnoModel = new Turno($db);
        $this->movimientoModel = new Movimiento($db);
        $this->catalogoVentaModel = new CatalogoVenta($db);
    }

    public function turnoActual(): ?array
    {
        return $this->turnoModel->turnoAbierto();
    }

    public function saldos(int $idTurno): ?array
    {
        return $this->turnoModel->calcularSaldos($idTurno);
    }

    public function productosActivos(): array
    {
        return array_filter(
            $this->catalogoVentaModel->listar(),
            fn(array $item) => $item['tipo'] === 'Producto' && $item['estado'] === 'Activo'
        );
    }

    public function abrirTurno(): ?string
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return null;
        }
        csrf_verify();

        $baseEfectivo = (float) input($_POST, 'base_efectivo', '0');
        $baseTransferencia = (float) input($_POST, 'base_transferencia', '0');
        $idUsuario = (int) Auth::userId();

        $idTurno = $this->turnoModel->abrir($idUsuario, $baseEfectivo, $baseTransferencia);

        if (!$idTurno) {
            return 'Ya hay un turno abierto en este momento. Debe cerrarse antes de abrir uno nuevo.';
        }

        redirect('panel.php');
    }

    public function cerrarTurno(): ?string
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return null;
        }
        csrf_verify();

        $idTurno = (int) input($_POST, 'id_turno');
        $observaciones = input($_POST, 'observaciones');

        $turno = $this->turnoModel->buscarPorId($idTurno);
        if (!$turno || $turno['estado'] !== 'Abierto') {
            return 'El turno indicado no existe o ya está cerrado.';
        }
        if ((int) $turno['id_usuario'] !== (int) Auth::userId()) {
            return 'Solo el recepcionista que abrió este turno puede cerrarlo.';
        }

        if (!$this->turnoModel->cerrar($idTurno, $observaciones)) {
            return 'No se pudo cerrar el turno.';
        }

        redirect('abrir.php?cerrado=1');
    }

    public function movimientos(int $idTurno): array
    {
        return $this->movimientoModel->listarPorTurno($idTurno);
    }

    public function registrarSalida(): ?string
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return null;
        }
        csrf_verify();

        $turno = $this->turnoModel->turnoAbierto();
        if (!$turno || (int) $turno['id_usuario'] !== (int) Auth::userId()) {
            return 'No tienes un turno abierto para registrar esta salida.';
        }

        $subtipo = input($_POST, 'subtipo'); // 'producto' | 'gasto', solo para la lógica de PHP, no se guarda tal cual
        $metodoPago = input($_POST, 'metodo_pago');

        if ($metodoPago === '') {
            return 'Selecciona un método de pago.';
        }
        $tipo = ($subtipo === 'producto') ? 'Producto' : 'Gasto'; 

        if ($subtipo === 'producto') {
            $idItem = (int) input($_POST, 'id_item', '0');
            $cantidad = (int) input($_POST, 'cantidad', '0');
            $costoUnitario = (float) input($_POST, 'costo_unitario', '0');

            if ($idItem <= 0 || $cantidad <= 0 || $costoUnitario <= 0) {
                return 'Selecciona un producto e indica una cantidad y un costo unitario válidos.';
            }

            $item = $this->catalogoVentaModel->buscarPorId($idItem);
            if (!$item || $item['tipo'] !== 'Producto' || $item['estado'] !== 'Activo') {
                return 'El producto seleccionado no es válido.';
            }

            $concepto = $item['nombre'];
            $monto = $cantidad * $costoUnitario;
        } else {
            $cantidad = null;
            $costoUnitario = null;
            $monto = (float) input($_POST, 'monto', '0');
            if ($monto <= 0) {
                return 'Indica un monto válido.';
            }
        }

        $id = $this->movimientoModel->crear(
            (int) $turno['id_turno'], $tipo, $metodoPago, $concepto, $monto, 'Salida', $cantidad, $costoUnitario
        );

        if (!$id) {
            return 'No se pudo registrar la salida.';
        }

        if ($subtipo === 'producto') {
            $this->catalogoVentaModel->actualizarStockPorCompra($idItem, $cantidad, $costoUnitario);
        }

        redirect('panel.php');
    }

    public function registrarAdministracion(): ?string
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return null;
        }
        csrf_verify();

        $turno = $this->turnoModel->turnoAbierto();
        if (!$turno || (int) $turno['id_usuario'] !== (int) Auth::userId()) {
            return 'No tienes un turno abierto para registrar este movimiento.';
        }

        $sentido = input($_POST, 'sentido');
        $metodoPago = input($_POST, 'metodo_pago');
        $concepto = input($_POST, 'concepto');
        $monto = (float) input($_POST, 'monto', '0');

        if (!in_array($sentido, ['Entrada', 'Salida'], true) || $metodoPago === '' || $concepto === '' || $monto <= 0) {
            return 'Completa todos los campos correctamente.';
        }

        $id = $this->movimientoModel->crear(
            (int) $turno['id_turno'], 'Administracion', $metodoPago, $concepto, $monto, $sentido
        );

        if (!$id) {
            return 'No se pudo registrar el movimiento.';
        }

        redirect('panel.php');
    }
}