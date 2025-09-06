<?php

function sumatoria_a( $array ){
    $sumatoria = 0;

    for($i = 0; $i < count($array); $i++){

        $sumatoria += $array[$i];

    }

    return $sumatoria;
}

function sumatoria_b( $array ){
    $sumatoria = 0;

    foreach ($array as $elemento){

        $sumatoria += $elemento;

    }

    return $sumatoria;
}

function sumatoria_c( $array ){

    $sumatoria = 0;

    $i = 0;
    while ($i < sizeof($array)){

        $sumatoria += $array[$i];

        $i++;
    }

    return $sumatoria;
}


?>