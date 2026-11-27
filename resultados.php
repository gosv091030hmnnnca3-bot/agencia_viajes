<?php

$nombre = $_POST['nombre'] ?? '';
$correo = $_POST['correo'] ?? '';

$destinos = $_POST['destinos'] ?? [];
$actividades = $_POST['actividades'] ?? [];
$servicios = $_POST['servicios'] ?? [];

?>

<!DOCTYPE html>
<html>
<head>
    <title>Resumen de viaje</title>

    <style>
        body {
            background-color: #eaf4f8;
            font-family: Arial;
            padding: 25px;
        }

        .contenedor {
            background-color: white;
            width: 600px;
            margin: auto;
            padding: 25px;
            border-radius: 12px;
        }

        h1, h2 {
            color: #176b87;
        }

        li {
            margin: 8px;
        }

        .total {
            background-color: #eaf4f8;
            padding: 12px;
            border-radius: 6px;
        }

        a {
            color: #176b87;
        }
    </style>
</head>

<body>

<div class="contenedor">

    <h1>Resumen de tu viaje</h1>

    <h2>Datos del cliente</h2>

    <p>Nombre: <?php echo $nombre; ?></p>
    <p>Correo: <?php echo $correo; ?></p>

    <h2>Destinos seleccionados</h2>

    <?php
    $totalDestinos = 0;

    if (count($destinos) > 0) {
        echo "<ul>";
        foreach ($destinos as $destino) {
            echo "<li>" . htmlspecialchars($destino) . "</li>";
            $totalDestinos++;
        }
        echo "</ul>";
    } else {
        echo "<p>No seleccionaste ningun elemento</p>";
    }
    ?>

    <p class="total">Total de destinos: <?php echo $totalDestinos; ?></p>

    <h2>Actividades seleccionadas</h2>

    <?php
    $totalActividades = 0;

    if (count($actividades) > 0) {
        echo "<ul>";
        foreach ($actividades as $actividad) {
            echo "<li>" . htmlspecialchars($actividad) . "</li>";
            $totalActividades++;
        }
        echo "</ul>";
    } else {
        echo "<p>No seleccionaste ningun elemento</p>";
    }
    ?>

    <p class="total">Total de actividades: <?php echo $totalActividades; ?></p>

    <h2>Servicios adicionales</h2>

    <?php
    $totalServicios = 0;

    if (count($servicios) > 0) {
        echo "<ul>";
        foreach ($servicios as $servicio) {
            echo "<li>" . htmlspecialchars($servicio) . "</li>";
            $totalServicios++;
        }
        echo "</ul>";
    } else {
        echo "<p>No seleccionaste ningun elemento</p>";
    }
    ?>

    <p class="total">Total de servicios: <?php echo $totalServicios; ?></p>

    <h2>Total general</h2>

    <p class="total">
        Elementos seleccionados:
        <?php echo $totalDestinos + $totalActividades + $totalServicios; ?>
    </p>

    <br>

    <a href="index.php">Regresar al formulario</a>

</div>

</body>
</html>
