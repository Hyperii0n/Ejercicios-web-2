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
    <h1> Ejercicio 5 </h1>
    <h2> Sumatoria </h2>
    <?php
    require_once "Ejercicio5/ejercicio5.php";

    $array = [7,4,0,2];

    echo "<div> Array: [ 7 , 4 , 0 , 2 ] </div>";

    echo "<h3> Suma de valores del array - Funcion 1 - FOR</h3>";
    echo "<div>" . sumatoria_a($array) . "</div>";

    echo "<h3> Suma de valores del array - Funcion 2 - FOR EACH</h3>";
    echo "<div>" . sumatoria_b($array) . "</div>";

    echo "<h3> Suma de valores del array - Funcion 3 - WHILE</h3>";
    echo "<div>" . sumatoria_c($array) . "</div>";

    ?>
</section>

</body>
</html>