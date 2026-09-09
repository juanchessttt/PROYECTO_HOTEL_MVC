<?php

class HistorialPrecioCatalogo
{
    public function __construct(private Database $db) {}

    public function listarPorItem(int $idItem): array
    {
        return $this->db->select(
            'SELECT * FROM historial_precios_catalogo WHERE id_item = ? ORDER BY fecha_cambio DESC',
            'i',
            [$idItem]
        );
    }

    public function crear(
        int $idItem,
        float $precioAnterior,
        float $precioNuevo,
        int $idUsuarioCambio
    ): ?int {
        return $this->db->insertAndGetId(
            'INSERT INTO historial_precios_catalogo
                (id_item, precio_anterior, precio_nuevo, id_usuario_cambio, fecha_cambio)
             VALUES (?, ?, ?, ?, NOW())',
            'iddi',
            [$idItem, $precioAnterior, $precioNuevo, $idUsuarioCambio]
        );
    }
}