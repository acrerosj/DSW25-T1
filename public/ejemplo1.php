<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Ejemplo 1</h1>
    <?php 
        echo "<h2>Hola mundo\n</h2>";
    ?>
    <h3>
        <?php
            echo "otra línea";
        ?>
    </h3>
    <?php
        $name = "Andrés";
        echo "Tu nombre $name";
    ?>
    <p>Repite tu nombre:</p>
    <?php
        echo "Tu nombre $name";
        // Esto es un comentario
        
        /* Esto son varias
        lineas de 
        comentario */

      echo "algo comentado";


    ?>
</body>
</html>