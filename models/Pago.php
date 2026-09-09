<?php

class Pago
{
    public function __construct(private Database $db) {}

    public function crear(
        int $idTurno,
        float $montoTotal,
        float $montoEfectivo,
        float $montoTransferencia
    ): ?int {
        return $this->db->insertAndGetId(
            'INSERT INTO pagos (id_turno, monto_total, monto_efectivo, monto_transferencia, fecha)
             VALUES (?, ?, ?, ?, NOW())',
            'iddd',
            [$idTurno, $montoTotal, $montoEfectivo, $montoTransferencia]
        );
    }
}