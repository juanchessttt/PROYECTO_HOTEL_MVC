<?php
class Inventario
{
    public function __construct(private Database $db) {}

    public function listar(): array
    {
        return $this->db->select('SELECT * FROM inventario ORDER BY nombre');
    }

    public function buscarPorId(int $id): ?array
    {
        return $this->db->selectOne('SELECT * FROM inventario WHERE id_inventario = ?', 'i', [$id]);
    }

    public function crear(string $nombre, string $referencia, string $estado): ?int
    {
        return $this->db->insertAndGetId(
            'INSERT INTO inventario (nombre, referencia, estado) VALUES (?, ?, ?)',
            'sss',
            [$nombre, $referencia, $estado]
        );
    }

    public function actualizar(int $id, string $nombre, string $referencia, string $estado): bool
    {
        return $this->db->execute(
            'UPDATE inventario SET nombre = ?, referencia = ?, estado = ? WHERE id_inventario = ?',
            'sssi',
            [$nombre, $referencia, $estado, $id]
        );
    }

    public function actualizarEstado(int $id, string $estado): bool
    {
        return $this->db->execute(
            'UPDATE inventario SET estado = ? WHERE id_inventario = ?',
            'si',
            [$estado, $id]
        );
    }
}
