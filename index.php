<?php
// GET - Navegación entre secciones
// POST - Envío de información mediante formularios
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Educativo</title>
</head>

<body>

    <h1>PORTAL EDUCATIVO</h1>

    <hr>

    <h2>NAVEGACIÓN CON GET</h2>

    <p>Seleccione una sección:</p>

    <a href="recibir_get.php?seccion=Inicio">Inicio</a>
    <a href="recibir_get.php?seccion=Unidades">Unidades</a>
    <a href="recibir_get.php?seccion=Contacto">Contacto</a>

    <hr>

    <h2>FORMULARIO DE CONTACTO</h2>

    <form method="POST" action="recibir_post.php">

        <label>Nombre:</label><br>
        <input type="text" name="nombre"><br><br>

        <label>Correo:</label><br>
        <input type="email" name="correo"><br><br>

        <button type="submit">Enviar</button>

    </form>

</body>

</html>