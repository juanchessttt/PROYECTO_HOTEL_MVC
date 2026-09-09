<?php

class AjusteInventario
{
    public function __construct(private Database $db) {}

    public function listarPorItem(int $idItem): array
    {
        return $this->db->select(
            'SELECT * FROM ajustes_inventario WHERE id_item = ? ORDER BY fecha DESC',
            'i',
            [$idItem]
        );
    }

    public function listarTodos(): array
    {
        return $this->db->select(
            'SELECT a.*, c.nombre AS nombre_producto, u.nombres, u.apellidos
               FROM ajustes_inventario a
               INNER JOIN catalogo_ventas c ON a.id_item = c.id_item
               INNER JOIN usuario u ON a.id_usuario = u.id_Usuario
              ORDER BY a.fecha DESC'
        );
    }

    public function crear(
        int $idItem,
        int $cantidadAnterior,
        int $cantidadNueva,
        ?float $costoUnitarioReferencia,
        string $motivo,
        int $idUsuario
    ): ?int {
        return $this->db->insertAndGetId(
            'INSERT INTO ajustes_inventario
                (id_item, cantidad_anterior, cantidad_nueva, costo_unitario_referencia, motivo, id_usuario, fecha)
             VALUES (?, ?, ?, ?, ?, ?, NOW())',
            'iiidsi',
            [$idItem, $cantidadAnterior, $cantidadNueva, $costoUnitarioReferencia, $motivo, $idUsuario]
        );
    }
}