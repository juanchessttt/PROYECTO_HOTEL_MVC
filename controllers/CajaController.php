<?php
class CajaController
{
    private Turno $turnoModel;
    private Movimiento $movimientoModel;
    private CatalogoVenta $catalogoVentaModel;
    private Pago $pagoModel;
    private PagoDetalle $pagoDetalleModel;
    private Hospedaje $hospedajeModel;

    public function __construct(private Database $db)
    {
        $this->turnoModel = new Turno($db);
        $this->movimientoModel = new Movimiento($db);
        $this->catalogoVentaModel = new CatalogoVenta($db);
        $this->pagoModel = new Pago($db);
        $this->pagoDetalleModel = new PagoDetalle($db);
        $this->hospedajeModel = new Hospedaje($db);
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

    public function serviciosActivos(): array
    {
        return array_filter(
            $this->catalogoVentaModel->listar(),
            fn(array $item) => $item['tipo'] === 'Servicio' && $item['estado'] === 'Activo'
        );
    }

    public function hospedajesActivosConSaldo(): array
    {
        $hospedajes = $this->hospedajeModel->listarActivos();

        foreach ($hospedajes as &$h) {
            $pagado = $this->pagoDetalleModel->totalPagadoPorReferencia('Hospedaje', (int) $h['id_hospedaje']);
            $h['saldo_pendiente'] = (float) $h['valor_total'] - $pagado;
        }

        return $hospedajes;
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

        public function registrarEntrada(): ?string
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return null;
        }
        csrf_verify();

        $turno = $this->turnoModel->turnoAbierto();
        if (!$turno || (int) $turno['id_usuario'] !== (int) Auth::userId()) {
            return 'No tienes un turno abierto para registrar esta entrada.';
        }

        $subtipo = input($_POST, 'subtipo'); // 'producto' | 'servicio' | 'hospedaje'
        $metodoPago = input($_POST, 'metodo_pago');

        if ($metodoPago === '') {
            return 'Selecciona un método de pago.';
        }

        if ($subtipo === 'hospedaje') {
            $idHospedaje = (int) input($_POST, 'id_hospedaje', '0');
            $monto = (float) input($_POST, 'monto', '0');

            if ($idHospedaje <= 0 || $monto <= 0) {
                return 'Selecciona un hospedaje e indica un monto válido.';
            }

            $hospedaje = $this->hospedajeModel->buscarPorId($idHospedaje);
            if (!$hospedaje || $hospedaje['estado'] !== 'Activo') {
                return 'El hospedaje seleccionado no es válido.';
            }

            $pagado = $this->pagoDetalleModel->totalPagadoPorReferencia('Hospedaje', $idHospedaje);
            $saldoPendiente = (float) $hospedaje['valor_total'] - $pagado;

            if ($monto > $saldoPendiente) {
                return 'El monto no puede ser mayor al saldo pendiente ($' . number_format($saldoPendiente, 0) . ').';
            }

            $montoEfectivo = ($metodoPago === 'Efectivo') ? $monto : 0.0;
            $montoTransferencia = ($metodoPago === 'Transferencia') ? $monto : 0.0;

            $idPago = $this->pagoModel->crear((int) $turno['id_turno'], $monto, $montoEfectivo, $montoTransferencia);
            if (!$idPago) {
                return 'No se pudo registrar el pago.';
            }

            $descripcion = 'Hospedaje: ' . $hospedaje['nombres'] . ' ' . $hospedaje['apellidos'];
            $this->pagoDetalleModel->crear($idPago, 'Hospedaje', $idHospedaje, $descripcion, $monto);

            $this->movimientoModel->crear(
                (int) $turno['id_turno'], 'Hospedaje', $metodoPago, $descripcion, $monto, 'Entrada', null, null
            );

            redirect('panel.php');
        }

        if ($subtipo === 'servicio') {
            $idItem = (int) input($_POST, 'id_item_servicio', '0');

            if ($idItem <= 0) {
                return 'Selecciona un servicio.';
            }

            $item = $this->catalogoVentaModel->buscarPorId($idItem);
            if (!$item || $item['tipo'] !== 'Servicio' || $item['estado'] !== 'Activo') {
                return 'El servicio seleccionado no es válido.';
            }

            $monto = (float) $item['precio'];
            $montoEfectivo = ($metodoPago === 'Efectivo') ? $monto : 0.0;
            $montoTransferencia = ($metodoPago === 'Transferencia') ? $monto : 0.0;

            $idPago = $this->pagoModel->crear((int) $turno['id_turno'], $monto, $montoEfectivo, $montoTransferencia);
            if (!$idPago) {
                return 'No se pudo registrar el pago.';
            }

            $this->pagoDetalleModel->crear($idPago, 'Servicio', $idItem, $item['nombre'], $monto);

            $this->movimientoModel->crear(
                (int) $turno['id_turno'], 'Servicio', $metodoPago, $item['nombre'], $monto, 'Entrada', null, null
            );

            redirect('panel.php');
        }

        if ($subtipo !== 'producto') {
            return 'Selecciona un tipo de entrada válido.';
        }

        $idItem = (int) input($_POST, 'id_item', '0');
        $cantidad = (int) input($_POST, 'cantidad', '0');

        if ($idItem <= 0 || $cantidad <= 0) {
            return 'Selecciona un producto e indica una cantidad válida.';
        }

        $item = $this->catalogoVentaModel->buscarPorId($idItem);
        if (!$item || $item['tipo'] !== 'Producto' || $item['estado'] !== 'Activo') {
            return 'El producto seleccionado no es válido.';
        }

        if ($cantidad > (int) $item['existencias']) {
            return 'No hay suficiente stock para vender esa cantidad.';
        }

        $monto = $cantidad * (float) $item['precio'];
        $montoEfectivo = ($metodoPago === 'Efectivo') ? $monto : 0.0;
        $montoTransferencia = ($metodoPago === 'Transferencia') ? $monto : 0.0;

        $idPago = $this->pagoModel->crear((int) $turno['id_turno'], $monto, $montoEfectivo, $montoTransferencia);
        if (!$idPago) {
            return 'No se pudo registrar el pago.';
        }

        $this->pagoDetalleModel->crear($idPago, 'Producto', $idItem, $item['nombre'], $monto);

        $descontado = $this->catalogoVentaModel->descontarStockPorVenta($idItem, $cantidad);
        if (!$descontado) {
            return 'No se pudo descontar el stock; la venta no se completó correctamente. Contacta al administrador.';
        }

        $this->movimientoModel->crear(
            (int) $turno['id_turno'], 'Producto', $metodoPago, $item['nombre'], $monto, 'Entrada', $cantidad, null
        );

        redirect('panel.php');
    }
}