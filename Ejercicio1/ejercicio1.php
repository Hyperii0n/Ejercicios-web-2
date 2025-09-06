<?php

function semaforo_a ( $color ){

    $estado = null;

    if($color == "rojo"){
        $estado = "Frene";
    } else if($color == "verde"){
        $estado = "Avance";
    } else {
        $estado = "Precaucion";
    }

    return $estado;
}

function semaforo_b ( $color ){

    return ($color == "rojo")?
                "Frene":
            (($color == "verde")?
                    "Avance":
                    "Precaucion");

}


function semaforo_c ( $color ){

    switch($color){
        case "amarillo":
            return "Precaucion";
            break;
        case "verde":
            return "Avance";
            break;
        case "rojo":
            return "Frene";
            break;
    }

}




?>