<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="estilo.css">
    <title>Ejercicios Web II</title>
</head>
<body>

<header>
    <h1> Franco Chamorro </h1>
</header>

<main>



    <nav>
        <div>
            <a href="index.php?ejercicio=1">Ejercicio 1</a>
            <a href="index.php?ejercicio=2">Ejercicio 2</a>
            <a href="index.php?ejercicio=3">Ejercicio 3</a>
            <a href="index.php?ejercicio=4">Ejercicio 4</a>
            <a href="index.php?ejercicio=5">Ejercicio 5</a>
            <a href="index.php?ejercicio=6">Ejercicio 6</a>
        </div>
    </nav>

    <?php

        if(isset($_GET['ejercicio'])){

            $ejercicio = $_GET['ejercicio'];

            $permitidos = [1,2,3,4,5,6];

            if(in_array($ejercicio, $permitidos)){

                include_once "Ejercicio" . $ejercicio . "/ejercicio" . $ejercicio . "_contenido.php";

            }
        }else{

            echo '<div id="container_iframe">';
            echo '<iframe src="enunciados-trabajo-practico-web-2.pdf" width="100%" height="100%"> </iframe>';
            echo '</div>';


        }



/*
        include_once "Ejercicio1/ejercicio1_contenido.php";
        include_once "Ejercicio2/ejercicio2_contenido.php";
        include_once "Ejercicio3/ejercicio3_contenido.php";
        include_once "Ejercicio4/ejercicio4_contenido.php";
        include_once "Ejercicio5/ejercicio5_contenido.php";
        include_once "Ejercicio6/ejercicio6_contenido.php";
*/
    ?>


</main>

</body>
</html>