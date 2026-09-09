<?php

class AdminContabilidadController
{
    private Turno $turnoModel;
    private AjusteInventario $ajusteInventarioModel;

    public function __construct(private Database $db)
    {
        $this->turnoModel = new Turno($db);
        $this->ajusteInventarioModel = new AjusteInventario($db);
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
}