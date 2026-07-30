<?php
class Habitacion
{
    public function __construct(private Database $db) {}

    public function listar(): array
    {
        return $this->db->select('SELECT * FROM habitaciones ORDER BY habitacion');
    }

    public function listarDisponibles(): array
    {
        return $this->db->select(
            "SELECT id_habitacion, habitacion FROM habitaciones WHERE estado = 'Disponible' ORDER BY habitacion"
        );
    }

    public function listarDisponiblesEnFechas(string $fechaInicio, string $fechaFin): array
    {
        return $this->db->select(
            "SELECT id_habitacion, habitacion, precio_noche
               FROM habitaciones
              WHERE id_habitacion NOT IN (
                    SELECT hh.id_habitacion
                      FROM hospedaje_habitaciones hh
                      INNER JOIN hospedajes hos ON hh.id_hospedaje = hos.id_hospedaje
                     WHERE hos.estado = 'Activo'
                       AND DATE(hos.checkin) < ?
                       AND hos.checkout_estimado > ?
              )
                AND id_habitacion NOT IN (
                    SELECT rh.id_habitacion
                      FROM reserva_habitaciones rh
                      INNER JOIN reservas r ON rh.id_reserva = r.id_reserva
                     WHERE r.estado IN ('Pendiente', 'Confirmada')
                       AND r.dia_entrada < ?
                       AND r.dia_salida > ?
              )
              ORDER BY habitacion",
            'ssss',
            [$fechaFin, $fechaInicio, $fechaFin, $fechaInicio]
        );
    }

    public function buscarPorId(int $id): ?array
    {
        return $this->db->selectOne('SELECT * FROM habitaciones WHERE id_habitacion = ?', 'i', [$id]);
    }

    public function crear(string $nombre, string $estado, float $precioNoche): ?int
    {
        return $this->db->insertAndGetId(
            'INSERT INTO habitaciones (habitacion, estado, precio_noche) VALUES (?, ?, ?)',
            'ssd',
            [$nombre, $estado, $precioNoche]
        );
    }

    public function actualizar(int $id, string $nombre, string $estado, float $precioNoche): bool
    {
        return $this->db->execute(
            'UPDATE habitaciones SET habitacion = ?, estado = ?, precio_noche = ? WHERE id_habitacion = ?',
            'ssdi',
            [$nombre, $estado, $precioNoche, $id]
        );
    }

    public function actualizarEstado(int $id, string $estado): bool
    {
        return $this->db->execute(
            'UPDATE habitaciones SET estado = ? WHERE id_habitacion = ?',
            'si',
            [$estado, $id]
        );
    }
}
