<?php
require_once __DIR__ . "/dat/Producto.php";
require_once __DIR__ . "/dat/AccesoDatos.php";

// Mensaje (éxito o error) que se muestra encima de la tabla
$mensaje = "";

function accionBorrar($codigo)
{
    global $mensaje;
    $db = AccesoDatos::getModelo();
    $mensaje = $db->borrarProducto((int) $codigo)
        ? "<p class=\"ok\">Producto $codigo borrado.</p>"
        : "<p class=\"error\">No se pudo borrar el producto $codigo.</p>";
}

function accionTerminar()
{
    AccesoDatos::closeModelo();
    session_destroy();
    header("Location: index.php");
    exit();
}

function accionAlta()
{
    $prod = new Producto();
    $prod->codigo = "";
    $prod->nombre = "";
    $prod->stock = "";
    $prod->stock_min = "";
    $prod->precio = "";
    $orden = "Nuevo";
    $errores = [];
    include __DIR__ . "/layout/formulario.php";
}

function accionDetalles($codigo)
{
    $db = AccesoDatos::getModelo();
    $prod = $db->getProducto((int) $codigo);
    $orden = "Detalles";
    $errores = [];
    include __DIR__ . "/layout/formulario.php";
}

function accionModificar($codigo)
{
    $db = AccesoDatos::getModelo();
    $prod = $db->getProducto((int) $codigo);
    $orden = "Modificar";
    $errores = [];
    include __DIR__ . "/layout/formulario.php";
}

// Construye un Producto a partir de los datos del formulario
function productoDesdePost(): Producto
{
    $prod = new Producto();
    $prod->codigo = $_POST['codigo'] ?? '';
    $prod->nombre = $_POST['nombre'] ?? '';
    $prod->stock = $_POST['stock'] ?? '';
    $prod->stock_min = $_POST['stock_min'] ?? '';
    $prod->precio = str_replace(',', '.', $_POST['precio'] ?? '');
    return $prod;
}

function accionPostAlta()
{
    global $mensaje;
    $errores = validarProducto($_POST, true);
    if ($errores) {
        // Vuelvo a mostrar el formulario con los errores
        $prod = productoDesdePost();
        $orden = "Nuevo";
        include __DIR__ . "/layout/formulario.php";
    }
    $prod = productoDesdePost();
    $db = AccesoDatos::getModelo();
    try {
        $db->addProducto($prod);
        $mensaje = "<p class=\"ok\">Producto añadido correctamente.</p>";
    } catch (PDOException $e) {
        // Código duplicado (clave primaria repetida)
        $errores = ["No se pudo añadir: ¿ya existe un producto con el código $prod->codigo?"];
        $orden = "Nuevo";
        include __DIR__ . "/layout/formulario.php";
    }
}

function accionPostModificar()
{
    global $mensaje;
    $errores = validarProducto($_POST, false);
    if ($errores) {
        $prod = productoDesdePost();
        $orden = "Modificar";
        include __DIR__ . "/layout/formulario.php";
    }
    $prod = productoDesdePost();
    $db = AccesoDatos::getModelo();
    $db->modProducto($prod);
    $mensaje = "<p class=\"ok\">Producto modificado correctamente.</p>";
}
