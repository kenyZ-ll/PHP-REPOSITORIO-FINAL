<?php
function usuarioOk($usuario, $contraseña): bool
{
   return $contraseña === strrev($usuario)
      && mb_strlen($usuario, 'UTF-8') >= 8;
}

function numPalabras(string $texto): int
{
   return str_word_count($texto);
}

function letraMasRepetida(string $texto): string
{
   if ($texto === '') {
      return '';
   }
   $conteo = array_count_values(str_split($texto));
   return array_search(max($conteo), $conteo);
}

function palabraMasRepetida(string $texto): string
{
   $palabras = str_word_count($texto, 1);
   if (!$palabras) {
      return '';
   }
   $conteo = array_count_values($palabras);
   return array_search(max($conteo), $conteo);
}
