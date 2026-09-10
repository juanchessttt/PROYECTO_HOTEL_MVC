<?php

class AdminContabilidadController
{
    private Turno $turnoModel;
    private AjusteInventario $ajusteInventarioModel;
    private PagoDetalle $pagoDetalleModel;

    public function __construct(private Database $db)
    {
        $this->turnoModel = new Turno($db);
        $this->ajusteInventarioModel = new AjusteInventario($db);
        $this->pagoDetalleModel = new PagoDetalle($db);
    }

    public function listarTurnos(): array
    {
        $turnos = $this->turnoModel->historial();

        foreach ($turnos as &$t) {
            $saldos = $this->turnoModel->calcularSaldos((int) $t['id_turno']);
            $t['saldo_efectivo'] = $saldos['efectivo'] ?? 0.0;
            $t['saldo_transferencia'] = $saldos['transferencia'] ?? 0.0;
            $t['saldo_total'] = $saldos['saldo'] ?? 0.0;
        }

        return $turnos;
    }

    public function listarAjustes(): array
    {
        return $this->ajusteInventarioModel->listarTodos();
    }

    public function resumenVentas(string $fechaDesde, string $fechaHasta): array
    {
        $filas = $this->pagoDetalleModel->resumenPorCategoria($fechaDesde, $fechaHasta);

        $resumen = ['Producto' => 0.0, 'Servicio' => 0.0, 'Hospedaje' => 0.0];

        foreach ($filas as $f) {
            $resumen[$f['categoria']] = (float) $f['total'];
        }

        $resumen['total'] = $resumen['Producto'] + $resumen['Servicio'] + $resumen['Hospedaje'];

        return $resumen;
    }
}