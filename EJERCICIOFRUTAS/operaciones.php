<?php
$precios = [];
$precios["Platanos"] = 3.1;
$precios["Limones"] = 1.5;
$precios["Naranjas"] = 2.5;
$precios["Manzanas"] = 2.5;
$precios["Kiwis"] = 4.5;

function generarOpcionUnica(string $frutaBuscada): string
{
    global $precios;

    // Verificamos directamente si la fruta existe sin recorrer todo el array
    if (isset($precios[$frutaBuscada])) {
        return "<option value='$frutaBuscada'>" . $precios[$frutaBuscada] . "</option>\n";
    }

    return ""; // Si no es válida, no devuelve nada
}

// Ejemplo de uso:
// echo generarOpcionUnica("Manzanas");