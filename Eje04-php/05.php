<?php 
  /*
        que necesito hacer? 
        si la opcion de Sexo = Hombre --> /o Don 
        si la opcion de Sexo = Mujer --> /a Dña

        solo si tiene mas de 55  se pone Don o Dña

        segun las aficiones que tenga 3 opciones
        si son +1 -> sus aficiones son 
        si es 1 -> su única afición 
        si no elige ninguna --> no tiene aficiones de nuestra lista

  */

    $nombre = $_POST['nombre'];
    $apellidos = $_POST['apellidos'];
    $edad = $_POST['edad'];
    $sexo = $_POST['sexo'];

    if ($edad === 'menor'){
        echo "";
    } else if ($edad === 'mayor'){
    } else {
        echo "no toques lo que no debes";
    }

    if ($sexo === 'Hombre') {

    } else if ($sexo === 'Mujer'){

    } else{
        echo"no la lies";
    }

    
?>