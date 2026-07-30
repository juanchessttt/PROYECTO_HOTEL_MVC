<?php
class Movimiento
{
    public function __construct(private Database $db) {}

    public function listarPorTurno(int $idTurno): array
    {
        return $this->db->select(
            'SELECT * FROM movimientos_caja WHERE id_turno = ? ORDER BY fecha DESC',
            'i',
            [$idTurno]
        );
    }

    public function crear(
        int $idTurno,
        string $tipo,
        string $metodoPago,
        string $concepto,
        float $monto,
        string $sentido,
        ?int $cantidad = null,
        ?float $costoUnitario = null
    ): ?int {
        return $this->db->insertAndGetId(
            'INSERT INTO movimientos_caja
                (id_turno, tipo, metodo_pago, concepto, monto, sentido, cantidad, costo_unitario)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)',
            'isssdsid',
            [$idTurno, $tipo, $metodoPago, $concepto, $monto, $sentido, $cantidad, $costoUnitario]
        );
    }
}