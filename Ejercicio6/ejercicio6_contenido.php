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
    <h1> Ejercicio 6 </h1>
    <h2> Nombre completo</h2>
    <?php
    require_once "Ejercicio6/ejercicio6.php";

    $myClase = new Saludar("Franco", "Chamorro");

    echo "<h3 style='display: inline'> HORARIO </h3>";
    echo "<h3 style='display: inline'> 23 : 00 </h3>";
    echo "<p> Saludo Formal: " . $myClase->saludoFormal(23). "</p>";
    echo "<p> Saludo Informal: " . $myClase->saludoInformal(7). "</p>";

    ?>
</section>

</body>
</html>