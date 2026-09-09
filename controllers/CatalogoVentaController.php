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

    public function crearItem(): ?string
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return null;
        }
        csrf_verify();

        $tipo = input($_POST, 'tipo');
        $nombre = input($_POST, 'nombre');
        $precio = (float) input($_POST, 'precio', '0');

        if (!in_array($tipo, ['Producto', 'Servicio'], true)) {
            return 'Selecciona un tipo válido.';
        }

        if ($nombre === '' || $precio <= 0) {
            return 'Indica un nombre y un precio válidos.';
        }

        $id = $this->catalogoVentaModel->crear($tipo, $nombre, $precio, (int) Auth::userId());

        if (!$id) {
            return 'No se pudo crear el registro.';
        }

        redirect('listar.php');
    }
}