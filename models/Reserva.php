<?php
class Reserva
{
    public function __construct(private Database $db) {}

    public function listar(string $filtroEstado = '', string $filtroNombre = ''): array
    {
        $sql = 'SELECT r.id_reserva, r.id_usuario, r.nombre_huesped, r.documento_huesped, r.telefono_huesped,
                       r.dia_entrada, r.dia_salida, r.n_personas, r.estado, r.fecha_reserva,
                       u.nombres, u.apellidos, u.email,
                       EXISTS(SELECT 1 FROM hospedajes h WHERE h.id_reserva = r.id_reserva) AS tiene_hospedaje
                  FROM reservas r
                  LEFT JOIN usuario u ON r.id_usuario = u.id_Usuario
                WHERE 1=1';
        $tipos = '';
        $params = [];

        if ($filtroEstado !== '') {
            $sql .= ' AND r.estado = ?';
            $tipos .= 's';
            $params[] = $filtroEstado;
        }
        if ($filtroNombre !== '') {
            $sql .= ' AND (u.nombres LIKE ? OR u.apellidos LIKE ? OR r.nombre_huesped LIKE ?)';
            $tipos .= 'sss';
            $like = '%' . $filtroNombre . '%';
            $params[] = $like;
            $params[] = $like;
            $params[] = $like;
        }
        $sql .= ' ORDER BY r.fecha_reserva DESC';

        return $this->db->select($sql, $tipos, $params);
    }

    /** Reservas de un huésped específico (para su propio panel). */
    public function listarPorUsuario(int $idUsuario): array
    {
        return $this->db->select(
            'SELECT r.*
               FROM reservas r
              WHERE r.id_usuario = ?
              ORDER BY r.fecha_reserva DESC',
            'i',
            [$idUsuario]
        );
    }

    public function buscarPorId(int $id): ?array
    {
        return $this->db->selectOne('SELECT * FROM reservas WHERE id_reserva = ?', 'i', [$id]);
    }

    /** Habitaciones asociadas a una reserva (tabla puente reserva_habitaciones). */
    public function habitacionesDeReserva(int $idReserva): array
    {
        return $this->db->select(
            'SELECT h.id_habitacion, h.habitacion
               FROM reserva_habitaciones rh
               INNER JOIN habitaciones h ON rh.id_habitacion = h.id_habitacion
              WHERE rh.id_reserva = ?',
            'i',
            [$idReserva]
        );
    }

    /**
     * Crea la reserva y sus habitaciones asociadas dentro de una única
     * operación. $idUsuario puede ser null si es un huésped externo (walk-in).
     */
    public function crear(array $datos, array $idsHabitaciones): ?int
    {
        $idReserva = $this->db->insertAndGetId(
            'INSERT INTO reservas
                (id_usuario, nombre_huesped, documento_huesped, telefono_huesped,
                 dia_entrada, dia_salida, n_personas, estado)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)',
            'isssssis',
            [
                $datos['id_usuario'], $datos['nombre_huesped'], $datos['documento_huesped'],
                $datos['telefono_huesped'], $datos['dia_entrada'], $datos['dia_salida'],
                (int) $datos['n_personas'], 'Pendiente',
            ]
        );

        if ($idReserva !== null) {
            foreach ($idsHabitaciones as $idHabitacion) {
                $this->db->execute(
                    'INSERT INTO reserva_habitaciones (id_reserva, id_habitacion) VALUES (?, ?)',
                    'ii',
                    [$idReserva, (int) $idHabitacion]
                );
            }
        }

        return $idReserva;
    }

    public function actualizarEstado(int $id, string $estado): bool
    {
        return $this->db->execute(
            'UPDATE reservas SET estado = ? WHERE id_reserva = ?',
            'si',
            [$estado, $id]
        );
    }
}
