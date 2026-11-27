<?php

// MUESTRA TODOS LOS PRODUCTOS
function mostrarDatos(): string
{
    $titulos = ["Código", "Nombre", "Stock", "Stock mínimo", "Precio (€)"];
    $msg = "<table>\n<tr>";
    foreach ($titulos as $titulo) {
        $msg .= "<th>$titulo</th>";
    }
    $msg .= "<th colspan=\"3\">Acciones</th></tr>\n";

    $auto = $_SERVER['PHP_SELF'];
    $db = AccesoDatos::getModelo();
    foreach ($db->getProductos() as $prod) {
        $codigo = (int) $prod->codigo;
        $nombre = htmlspecialchars($prod->nombre);
        // Marco en rojo los productos con stock por debajo del mínimo
        $clase = ($prod->stock < $prod->stock_min) ? " class=\"stock-bajo\"" : "";
        $msg .= "<tr$clase>";
        $msg .= "<td>$codigo</td>";
        $msg .= "<td>$nombre</td>";
        $msg .= "<td>$prod->stock</td>";
        $msg .= "<td>$prod->stock_min</td>";
        $msg .= "<td>" . number_format($prod->precio, 2, ',', '.') . "</td>";
        $msg .= "<td><a href=\"#\" onclick=\"confirmarBorrar('" . addslashes($nombre) . "', $codigo); return false;\">🗑️</a></td>\n";
        $msg .= "<td><a href=\"$auto?orden=Modificar&id=$codigo\">✏️</a></td>\n";
        $msg .= "<td><a href=\"$auto?orden=Detalles&id=$codigo\">👁️</a></td>\n";
        $msg .= "</tr>\n";
    }
    $msg .= "</table>";
    return $msg;
}

/*
 * Funciones para limpiar la entrada de posibles inyecciones
 */
function limpiarEntrada(string $entrada): string
{
    $salida = trim($entrada);      // Elimina espacios antes y después
    $salida = strip_tags($salida); // Elimina marcas HTML
    return $salida;
}

// Limpia todos los elementos de un array
function limpiarArrayEntrada(array &$entrada)
{
    foreach ($entrada as $key => $value) {
        $entrada[$key] = limpiarEntrada($value);
    }
}

// Valida los datos de un producto recibido por POST. Devuelve un array de errores.
function validarProducto(array $d, bool $esAlta): array
{
    $errores = [];
    if ($esAlta && !preg_match('/^\d{1,4}$/', $d['codigo'] ?? '')) {
        $errores[] = "El código debe ser un número de hasta 4 cifras.";
    }
    if (($d['nombre'] ?? '') === '' || mb_strlen($d['nombre']) > 30) {
        $errores[] = "El nombre es obligatorio (máximo 30 caracteres).";
    }
    if (!preg_match('/^\d{1,5}$/', $d['stock'] ?? '')) {
        $errores[] = "El stock debe ser un número entero entre 0 y 99999.";
    }
    if (!preg_match('/^\d{1,5}$/', $d['stock_min'] ?? '')) {
        $errores[] = "El stock mínimo debe ser un número entero entre 0 y 99999.";
    }
    $precio = str_replace(',', '.', $d['precio'] ?? '');
    if (!is_numeric($precio) || $precio < 0) {
        $errores[] = "El precio debe ser un número positivo.";
    }
    return $errores;
}
