<?php

class PagoDetalle
{
    public function __construct(private Database $db) {}

    public function crear(
        int $idPago,
        string $categoria,
        ?int $referenciaId,
        string $descripcion,
        float $monto
    ): ?int {
        return $this->db->insertAndGetId(
            'INSERT INTO pago_detalle (id_pago, categoria, referencia_id, descripcion, monto)
             VALUES (?, ?, ?, ?, ?)',
            'isisd',
            [$idPago, $categoria, $referenciaId, $descripcion, $monto]
        );
    }

    public function totalPagadoPorReferencia(string $categoria, int $referenciaId): float
    {
        $fila = $this->db->selectOne(
            'SELECT COALESCE(SUM(monto), 0) AS total
               FROM pago_detalle
              WHERE categoria = ? AND referencia_id = ?',
            'si',
            [$categoria, $referenciaId]
        );
        return (float) $fila['total'];
    }
}