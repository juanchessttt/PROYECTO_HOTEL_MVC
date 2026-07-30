<?php
class Turno
{
    public function __construct(private Database $db) {}

    /** Si hay un turno abierto en este momento, lo devuelve. Si no, null. */
    public function turnoAbierto(): ?array
    {
        return $this->db-> selectOne("SELECT * FROM turnos_caja WHERE estado = 'Abierto' LIMIT 1 ");
    }

    public function buscarPorId(int $id): ?array
    {
        return $this->db->selectOne('SELECT * FROM turnos_caja WHERE id_turno = ?', 'i', [$id]);
    }

    /** Devuelve el ID del turno nuevo, o null si ya había uno abierto. */
    public function abrir(int $idUsuario, float $baseEfectivo, float $baseTransferencia): ?int
    {
        if ($this->turnoAbierto() !== null) {
            return null;
        }

        return $this->db->insertAndGetId(
            'INSERT INTO turnos_caja (id_usuario, fecha_apertura, base_efectivo, base_transferencia, estado)
             VALUES (?, NOW(), ?, ?, ?)',
            'idds',
            [$idUsuario, $baseEfectivo, $baseTransferencia, 'Abierto']
        );
    }

    public function cerrar(int $idTurno, string $observaciones): bool
    {
        return $this->db->execute(
            "UPDATE turnos_caja SET fecha_cierre = NOW(), estado = 'Cerrado', observaciones_cierre = ? WHERE id_turno = ?",
            'si',
            [$observaciones, $idTurno]
        );
    }

    /** Historial completo de turnos (para que el Admin pueda auditarlos más adelante). */
    public function historial(): array
    {
        return $this->db->select(
            'SELECT t.*, u.nombres, u.apellidos
               FROM turnos_caja t
               INNER JOIN usuario u ON t.id_usuario = u.id_Usuario
              ORDER BY t.fecha_apertura DESC'
        );
    }

    public function calcularSaldos(int $idTurno): ?array
{
    $fila = $this->db->selectOne(
        "SELECT
                t.base_efectivo,
                t.base_transferencia,
                COALESCE(SUM(CASE WHEN m.metodo_pago = 'Efectivo' AND m.sentido = 'Entrada' THEN m.monto ELSE 0 END), 0) AS entradas_efectivo,
                COALESCE(SUM(CASE WHEN m.metodo_pago = 'Efectivo' AND m.sentido = 'Salida' THEN m.monto ELSE 0 END), 0) AS salidas_efectivo,
                COALESCE(SUM(CASE WHEN m.metodo_pago = 'Transferencia' AND m.sentido = 'Entrada' THEN m.monto ELSE 0 END), 0) AS entradas_transferencia,
                COALESCE(SUM(CASE WHEN m.metodo_pago = 'Transferencia' AND m.sentido = 'Salida' THEN m.monto ELSE 0 END), 0) AS salidas_transferencia
           FROM turnos_caja t
           LEFT JOIN movimientos_caja m ON m.id_turno = t.id_turno
          WHERE t.id_turno = ?
          GROUP BY t.id_turno, t.base_efectivo, t.base_transferencia",
        'i',
        [$idTurno]
    );

    if (!$fila) {
        return null;
    }

    $efectivo = (float) $fila['base_efectivo'] + (float) $fila['entradas_efectivo'] - (float) $fila['salidas_efectivo'];
    $transferencia = (float) $fila['base_transferencia'] + (float) $fila['entradas_transferencia'] - (float) $fila['salidas_transferencia'];

    return [
        'efectivo' => $efectivo,
        'transferencia' => $transferencia,
        'saldo' => $efectivo + $transferencia,
    ];
}
}
?>