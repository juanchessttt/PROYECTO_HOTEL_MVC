<?php
class Hospedaje
{
    private Habitacion $habitacionModel;

    public function __construct(private Database $db)
    {
        $this->habitacionModel = new Habitacion($db);
    }

    public function listar(): array
    {
        return $this->db->select('SELECT * FROM hospedajes ORDER BY checkin DESC');
    }

    public function listarActivos(): array
    {
        return $this->db->select("SELECT * FROM hospedajes WHERE estado = 'Activo' ORDER BY checkin DESC");
    }

    public function buscarPorId(int $id): ?array
    {
        return $this->db->selectOne('SELECT * FROM hospedajes WHERE id_hospedaje = ?', 'i', [$id]);
    }
    public function existeParaReserva(int $idReserva): bool
    {
        $fila = $this->db->selectOne(
            'SELECT id_hospedaje FROM hospedajes WHERE id_reserva = ? LIMIT 1',
            'i',
            [$idReserva]
        );
        return $fila !== null;
    }

    /** Las habitaciones asociadas a un hospedaje, con el precio "congelado" de ese momento. */
    public function habitacionesDeHospedaje(int $idHospedaje): array
    {
        return $this->db->select(
            'SELECT hh.id_habitacion, h.habitacion, hh.precio_noche
               FROM hospedaje_habitaciones hh
               INNER JOIN habitaciones h ON hh.id_habitacion = h.id_habitacion
              WHERE hh.id_hospedaje = ?',
            'i',
            [$idHospedaje]
        );
    }

    /**
     * Crea el hospedaje, calcula el valor total automáticamente,
     * asocia las habitaciones, y las marca como 'Sin pago'.
     *
     * @param array $datos ['id_reserva'=>?int, 'id_usuario'=>?int, 'nombres','apellidos','telefono','correo','checkin','checkout_estimado']
     * @param array $habitaciones cada elemento: ['id_habitacion'=>int, 'precio_noche'=>float]
     */
    public function crear(array $datos, array $habitaciones): ?int
    {
        $noches = $this->calcularNoches($datos['checkin'], $datos['checkout_estimado']);

        $valorTotal = 0.0;
        foreach ($habitaciones as $h) {
            $valorTotal += $h['precio_noche'] * $noches;
        }

        $idHospedaje = $this->db->insertAndGetId(
            'INSERT INTO hospedajes
                (id_reserva, id_usuario, nombres, apellidos, telefono, correo, checkin, checkout_estimado, valor_total, estado)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
            'iissssssds',
            [
                $datos['id_reserva'], $datos['id_usuario'], $datos['nombres'], $datos['apellidos'],
                $datos['telefono'], $datos['correo'], $datos['checkin'], $datos['checkout_estimado'],
                $valorTotal, 'Activo',
            ]
        );

        if ($idHospedaje !== null) {
            foreach ($habitaciones as $h) {
                $this->db->execute(
                    'INSERT INTO hospedaje_habitaciones (id_hospedaje, id_habitacion, precio_noche) VALUES (?, ?, ?)',
                    'iid',
                    [$idHospedaje, $h['id_habitacion'], $h['precio_noche']]
                );
                $this->habitacionModel->actualizarEstado((int) $h['id_habitacion'], 'Sin pago');
            }
        }

        return $idHospedaje;
    }

    public function checkout(int $id): bool
    {
        $habitaciones = $this->habitacionesDeHospedaje($id);

        $ok = $this->db->execute(
            "UPDATE hospedajes SET checkout_real = NOW(), estado = 'Finalizado' WHERE id_hospedaje = ?",
            'i',
            [$id]
        );

        if ($ok) {
            foreach ($habitaciones as $h) {
                $this->habitacionModel->actualizarEstado((int) $h['id_habitacion'], 'Disponible');
            }
        }

        return $ok;
    }

    private function calcularNoches(string $checkin, string $checkoutEstimado): int
    {
    // Comparamos solo la fecha (sin hora) para que la hora exacta de llegada
    // no afecte el conteo de noches. Las reglas de "hora de corte" quedan
    // pendientes como mejora futura.
        $inicio = new DateTime((new DateTime($checkin))->format('Y-m-d'));
        $fin = new DateTime($checkoutEstimado);
        $dias = $inicio->diff($fin)->days;
        return max(1, $dias);
    }
}