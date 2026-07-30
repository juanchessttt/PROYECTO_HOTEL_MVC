<?php

class CatalogoVentaController
{
    private CatalogoVenta $catalogoVentaModel;

    public function __construct(private Database $db)
    {
        $this->catalogoVentaModel = new CatalogoVenta($db);
    }

    public function listar(): array
    {
        return $this->catalogoVentaModel->listar();
    }

    public function crearProducto(): ?string
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return null;
        }
        csrf_verify();

        $nombre = input($_POST, 'nombre');
        $precio = (float) input($_POST, 'precio', '0');

        if ($nombre === '' || $precio <= 0) {
            return 'Indica un nombre y un precio válidos.';
        }

        $id = $this->catalogoVentaModel->crear('Producto', $nombre, $precio, (int) Auth::userId());

        if (!$id) {
            return 'No se pudo crear el producto.';
        }

        redirect('listar.php');
    }
}