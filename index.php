<!DOCTYPE html>
<html>
<head>
    <title>Agencia de Viajes</title>
    <style>
        body {
            background-color: #eaf4f8;
            font-family: Arial;
            margin: 0;
            padding: 25px;
        }

        .contenedor {
            background-color: white;
            width: 600px;
            margin: auto;
            padding: 25px;
            border-radius: 12px;
        }

        h1 {
            text-align: center;
            color: #176b87;
        }

        h2 {
            color: #176b87;
        }

        input, select {
            margin: 7px;
        }

        button {
            background-color: #176b87;
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }
    </style>
</head>

<body>

<div class="contenedor">

    <h1>Agencia de Viajes</h1>
    <p>Personaliza tu proximo viaje con nosotros.</p>

    <form action="resultados.php" method="POST">

        <h2>Datos del cliente</h2>

        <label>Nombre completo:</label><br>
        <input type="text" name="nombre" required><br>

        <label>Correo electronico:</label><br>
        <input type="email" name="correo" required><br>

        <h2>Destinos turisticos</h2>

        <select name="destinos[]" multiple>
            <option value="Cancun">Cancun</option>
            <option value="Puerto Vallarta">Puerto Vallarta</option>
            <option value="Acapulco">Acapulco</option>
            <option value="Los Cabos">Los Cabos</option>
            <option value="Mazatlan">Mazatlan</option>
            <option value="Huatulco">Huatulco</option>
            <option value="Puerto Escondido">Puerto Escondido</option>
        </select>

        <h2>Actividades turisticas</h2>

        <label><input type="checkbox" name="actividades[]" value="Buceo"> Buceo</label><br>
        <label><input type="checkbox" name="actividades[]" value="Paseo en lancha"> Paseo en lancha</label><br>
        <label><input type="checkbox" name="actividades[]" value="Visita a zonas arqueologicas"> Visita a zonas arqueologicas</label><br>
        <label><input type="checkbox" name="actividades[]" value="Senderismo"> Senderismo</label><br>
        <label><input type="checkbox" name="actividades[]" value="Pesca deportiva"> Pesca deportiva</label><br>
        <label><input type="checkbox" name="actividades[]" value="Recorrido gastronomico"> Recorrido gastronomico</label><br>
        <label><input type="checkbox" name="actividades[]" value="Visita a museos"> Visita a museos</label><br>

        <h2>Servicios adicionales</h2>

        <label><input type="checkbox" name="servicios[]" value="Transporte al aeropuerto"> Transporte al aeropuerto</label><br>
        <label><input type="checkbox" name="servicios[]" value="Desayuno incluido"> Desayuno incluido</label><br>
        <label><input type="checkbox" name="servicios[]" value="Hospedaje de lujo"> Hospedaje de lujo</label><br>
        <label><input type="checkbox" name="servicios[]" value="Seguro de viajero"> Seguro de viajero</label><br>
        <label><input type="checkbox" name="servicios[]" value="Renta de automovil"> Renta de automovil</label><br>
        <label><input type="checkbox" name="servicios[]" value="Guia turistico"> Guia turistico</label><br><br>

        <button type="submit">Generar paquete</button>

    </form>

</div>

</body>
</html>
