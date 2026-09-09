<?php

class CatalogoVenta
{
    public function __construct(private Database $db) {}

    public function listar(): array
    {
        return $this->db->select(
            'SELECT * FROM catalogo_ventas ORDER BY tipo, nombre',
            '',
            []
        );
    }

    public function buscarPorId(int $idItem): ?array
    {
        return $this->db->selectOne(
            'SELECT * FROM catalogo_ventas WHERE id_item = ?',
            'i',
            [$idItem]
        );
    }

    public function crear(
        string $tipo,
        string $nombre,
        float $precio,
        int $idUsuarioCreador,
        ?int $existenciasIniciales = null
    ): ?int {
        // Un Servicio nunca lleva existencias; un Producto nuevo arranca en 0
        // salvo que se indique explícitamente una cantidad inicial.
        $existencias = ($tipo === 'Producto') ? ($existenciasIniciales ?? 0) : null;

        return $this->db->insertAndGetId(
            'INSERT INTO catalogo_ventas
                (tipo, nombre, precio, existencias, ultimo_costo_unitario, estado, id_usuario_creador, fecha_creacion)
             VALUES (?, ?, ?, ?, NULL, "Activo", ?, NOW())',
            'ssdii',
            [$tipo, $nombre, $precio, $existencias, $idUsuarioCreador]
        );
    }

    public function actualizarStockPorCompra(int $idItem, int $cantidad, float $costoUnitario): bool
    {
        return (bool) $this->db->execute(
            'UPDATE catalogo_ventas
                SET existencias = existencias + ?,
                    ultimo_costo_unitario = ?
              WHERE id_item = ? AND tipo = "Producto"',
            'idi',
            [$cantidad, $costoUnitario, $idItem]
        );
    }

    public function ajustarExistencias(int $idItem, int $cantidadNueva): bool
    {
        return (bool) $this->db->execute(
            'UPDATE catalogo_ventas
                SET existencias = ?
              WHERE id_item = ? AND tipo = "Producto"',
            'ii',
            [$cantidadNueva, $idItem]
        );
    }

        public function descontarStockPorVenta(int $idItem, int $cantidad): bool
    {
        return (bool) $this->db->execute(
            'UPDATE catalogo_ventas
                SET existencias = existencias - ?
              WHERE id_item = ? AND tipo = "Producto" AND existencias >= ?',
            'iii',
            [$cantidad, $idItem, $cantidad]
        );
    }

    public function editar(int $idItem, string $nombre, float $precio, string $estado): bool
    {
        return (bool) $this->db->execute(
            'UPDATE catalogo_ventas
                SET nombre = ?, precio = ?, estado = ?
              WHERE id_item = ?',
            'sdsi',
            [$nombre, $precio, $estado, $idItem]
        );
    }
}