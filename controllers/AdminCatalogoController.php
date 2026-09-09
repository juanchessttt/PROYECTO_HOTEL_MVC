<?php

class AdminCatalogoController
{
    private CatalogoVenta $catalogoVentaModel;
    private AjusteInventario $ajusteInventarioModel;
    private HistorialPrecioCatalogo $historialPrecioModel;

    public function __construct(private Database $db)
    {
        $this->catalogoVentaModel = new CatalogoVenta($db);
        $this->ajusteInventarioModel = new AjusteInventario($db);
        $this->historialPrecioModel = new HistorialPrecioCatalogo($db);
    }

    public function listar(): array
    {
        return $this->catalogoVentaModel->listar();
    }

    public function buscarPorId(int $idItem): ?array
    {
        return $this->catalogoVentaModel->buscarPorId($idItem);
    }

    public function registrarAjuste(): ?string
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return null;
        }
        csrf_verify();

        $idItem = (int) input($_POST, 'id_item', '0');
        $cantidadNueva = input($_POST, 'cantidad_nueva', '');
        $motivo = input($_POST, 'motivo');

        if ($idItem <= 0 || $cantidadNueva === '' || $motivo === '') {
            return 'Completa el producto, la cantidad nueva y el motivo.';
        }

        $cantidadNueva = (int) $cantidadNueva;
        if ($cantidadNueva < 0) {
            return 'La cantidad no puede ser negativa.';
        }

        $item = $this->catalogoVentaModel->buscarPorId($idItem);
        if (!$item || $item['tipo'] !== 'Producto' || $item['estado'] !== 'Activo') {
            return 'El producto seleccionado no es válido.';
        }

        $cantidadAnterior = (int) $item['existencias'];

        if ($cantidadAnterior === $cantidadNueva) {
            return 'La cantidad nueva es igual a la actual; no hay ningún ajuste que registrar.';
        }

        $idAjuste = $this->ajusteInventarioModel->crear(
            $idItem,
            $cantidadAnterior,
            $cantidadNueva,
            $item['ultimo_costo_unitario'] !== null ? (float) $item['ultimo_costo_unitario'] : null,
            $motivo,
            (int) Auth::userId()
        );

        if (!$idAjuste) {
            return 'No se pudo registrar el ajuste.';
        }

        $this->catalogoVentaModel->ajustarExistencias($idItem, $cantidadNueva);

        redirect('listar.php');
    }

    public function editarProducto(): ?string
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return null;
        }
        csrf_verify();

        $idItem = (int) input($_POST, 'id_item', '0');
        $nombre = input($_POST, 'nombre');
        $precio = (float) input($_POST, 'precio', '0');
        $estado = input($_POST, 'estado');

        if ($idItem <= 0 || $nombre === '' || $precio <= 0) {
            return 'Indica un nombre y un precio válidos.';
        }

        if (!in_array($estado, ['Activo', 'Inactivo'], true)) {
            return 'Selecciona un estado válido.';
        }

        $item = $this->catalogoVentaModel->buscarPorId($idItem);
        if (!$item) {
            return 'El producto o servicio no existe.';
        }

        $precioAnterior = (float) $item['precio'];

        if ($precioAnterior !== $precio) {
            $this->historialPrecioModel->crear($idItem, $precioAnterior, $precio, (int) Auth::userId());
        }

        $this->catalogoVentaModel->editar($idItem, $nombre, $precio, $estado);

        redirect('listar.php');
    }
}