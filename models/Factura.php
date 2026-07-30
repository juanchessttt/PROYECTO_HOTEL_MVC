<?php
/**
 * Módulo nuevo: factura asociada a una reserva.
 * Requiere la tabla `facturas` (ver database/schema.sql).
 */
class Factura
{
    public function __construct(private Database $db) {}

    public function listar(): array
    {
        return $this->db->select(
            "SELECT f.*, r.nombre_huesped, r.dia_entrada, r.dia_salida, u.nombres, u.apellidos
               FROM facturas f
               INNER JOIN reservas r ON f.id_reserva = r.id_reserva
               LEFT JOIN usuario u ON r.id_usuario = u.id_Usuario
              ORDER BY f.fecha_emision DESC"
        );
    }

    public function buscarPorId(int $id): ?array
    {
        return $this->db->selectOne(
            "SELECT f.*, r.nombre_huesped, r.dia_entrada, r.dia_salida
               FROM facturas f
               INNER JOIN reservas r ON f.id_reserva = r.id_reserva
              WHERE f.id_factura = ?",
            'i',
            [$id]
        );
    }

    /** Facturas visibles para un huésped (solo las de sus propias reservas). */
    public function listarPorUsuario(int $idUsuario): array
    {
        return $this->db->select(
            "SELECT f.*, r.dia_entrada, r.dia_salida
               FROM facturas f
               INNER JOIN reservas r ON f.id_reserva = r.id_reserva
              WHERE r.id_usuario = ?
              ORDER BY f.fecha_emision DESC",
            'i',
            [$idUsuario]
        );
    }

    public function crear(int $idReserva, float $valorTotal, string $observaciones): ?int
    {
        return $this->db->insertAndGetId(
            "INSERT INTO facturas (id_reserva, valor_total, fecha_emision, estado, observaciones)
             VALUES (?, ?, CURDATE(), 'Pendiente', ?)",
            'ids',
            [$idReserva, $valorTotal, $observaciones]
        );
    }

    public function actualizarEstado(int $id, string $estado): bool
    {
        return $this->db->execute(
            'UPDATE facturas SET estado = ? WHERE id_factura = ?',
            'si',
            [$estado, $id]
        );
    }
}
