<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>

<section>
    <h1> Ejercicio 3 </h1>
    <h2> Concatenar textos</h2>
    <?php
    require_once "Ejercicio3/ejercicio3.php";

    echo "<div> <b> Texto 1º: </b>" . '"Hola Franco"' . "</div> ";
    echo "<div> <b> Texto 2º: </b>" . '", ¿Cómo estás?"' . "</div> ";
    echo "<div>" . "Texto concatenado:" . '"' . contatenar_textos("Hola Franco",", ¿Cómo estás?") . '"'

    ?>
</section>

</body>
</html>
