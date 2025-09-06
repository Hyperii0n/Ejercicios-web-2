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
    <h1> Ejercicio 2 </h1>
    <h2> Binomio Cuadrado Perfecto</h2>
    <?php

    require_once "Ejercicio2/ejercicio2.php";

    echo "<h3> Binomio Cuadrado Perfecto - Funcion 1</h3>";
    echo "<div> Valor 'a': 3 </div> <div> Valor 'b': 5</div>";
    echo "<b> Resultado: </b>" . binomioCuadradoPerfecto_a(3, 5);

    echo "<h3> Binomio Cuadrado Perfecto - Funcion 2</h3>";
    echo "<div> Valor 'a': 3 </div> <div> Valor 'b': 5</div>";
    echo "<b> Resultado: </b>" . binomioCuadradoPerfecto_b(3, 5);


    ?>
</section>

</body>
</html>
