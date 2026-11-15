<?php
require_once("BiciElectrica.php");

// Leer el fichero csv y devuelve una tabla de bicicletas
function cargarbicis(): array
{
    $fich = @fopen("Bicis.csv", "r");
    if ($fich == false) {
        die("Error al abrir el fichero");
    }
    $tabla = [];

    while ($valor = fgetcsv($fich)) {
        list($id, $cx, $cy, $bat, $op) = $valor;
        $bici = new BiciElectrica($id, $cx, $cy, $bat, $op);
        $tabla[] = $bici;
    }

    return $tabla;
}

// Devuelve una cadena con la tabla html de bicis operativas
function mostrartablabicis($tabla): string
{
    $cadena = "<table><tr><th>Id</th><th>Coord X</th><th>Coord Y</th><th>Batería</th></tr>";
    
    foreach ($tabla as $bici) {
        // Filtramos para mostrar únicamente las bicicletas operativas
        if ($bici->operativa) {
            $cadena .= "<tr>";
            $cadena .= "<td>" . $bici->id . "</td>";
            $cadena .= "<td>" . $bici->coordx . "</td>";
            $cadena .= "<td>" . $bici->coordy . "</td>";
            $cadena .= "<td>" . $bici->bateria . "%</td>";
            $cadena .= "</tr>";
        }
    }
   
    $cadena .= "</table>";

    return $cadena;
}

/**
 * Devuelve la bici con menor distancia a las coordenadas de usuario. 
 * @param array $tabla Tabla de bicicletas
 * @param float $x Coordenada x de usuario
 * @param float $y Coordenada y de usuario
 * @return BiciElectrica|null bicicleta más cercana o null
 */
function bicimascercana($tabla, $x, $y)
{
    $bicicerca = null;
    $menorDistancia = PHP_FLOAT_MAX;

    foreach ($tabla as $bici) {
        // Evaluamos solo las bicis que estén operativas
        if ($bici->operativa) {
            // Llamamos al método distancia() definido en la clase BiciElectrica
            $distancia = $bici->distancia($x, $y);

            if ($distancia < $menorDistancia) {
                $menorDistancia = $distancia;
                $bicicerca = $bici;
            }
        }
    }
    
    return $bicicerca;
}