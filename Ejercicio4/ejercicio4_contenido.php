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
    <h1> Ejercicio 4 </h1>
    <h2> Incrementar </h2>
    <?php
    require_once "Ejercicio4/ejercicio4.php";

    $valor = 10;
    echo "<div> Valor a incrementar: " . $valor . "</div>";
    incrementar($valor);
    echo "<div> Valor a incrementado: " . $valor . "</div>";

    ?>
</section>

</body>
</html>
