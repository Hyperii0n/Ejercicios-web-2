<?php


class Saludar{

    public string $nombre;
    public string $apellido;

    function __construct(string $nombre,  string $apellido){
        $this->nombre = $nombre;
        $this->apellido = $apellido;
    }

    function saludoFormal($horario) : string{

        $saludo = "";

        if($horario >= 5 && $horario <= 13){
            $saludo = "Buenos dias ";
        } else if($horario > 13 && $horario <= 21){
            $saludo = "Buenas tardes ";
        } else {
            $saludo = "Buenas noches ";
        }

        return $saludo . $this->nombre . " " . $this->apellido;

    }

    function saludoInformal( $horario ): string {

        $saludo = "";

        if($horario >= 5 && $horario <= 13){
            $saludo = "un buen dia  ";
        } else if($horario > 13 && $horario <= 21){
            $saludo = "una buena tarde ";
        } else {
            $saludo = "una buena noche ";
        }

        return "Hola " . $this->nombre . " que tengas " . $saludo;
    }
}










?>