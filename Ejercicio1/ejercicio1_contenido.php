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
    <h1> Ejercicio 1 </h1>
    <h2> Semaforo</h2>


    <?php
    require_once "ejercicio1.php";

    echo "<h3> Semaforo 1 </h3>";
    echo "<div> Color:  Verde  </div> <b> Señal: </b>" . semaforo_a("verde");

    echo "<h3> Semaforo 2 </h3>";
    echo "<div> Color:  Amarillo  </div> <b> Señal: </b>" . semaforo_b("amarillo");

    echo "<h3> Semaforo 3 </h3>";
    echo "<div> Color:  Rojo  </div> <b> Señal: </b>" . semaforo_c("rojo");
    ?>
</section>


</body>
</html>