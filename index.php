<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8"> <!-- Define la codificación de caracteres para el documento -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
    <!-- Etiqueta para cargar una hoja de estilos y poder usarlo en el documento -->
    <link rel="stylesheet" href="./style.css">  
    <!-- El titulo que aparece en la pestaña del navegador -->
    <title>Captura de datos</title>
</head>
<body>
    <div class="dive" style="text-align: center;">
        <h1>Captura de datos personales</h1>
        <br>
        <h2>Ingresa los datos que se te piden</h2>
        <br>
        <p>Mi primera encuesta</p>
        <hr>
        <form method="POST" action="resultados.php" style="display:inline-block; text-align:left; padding:1rem;">
            <!-- Label es una etiqueta para un titulo o descripción -->
            <label for="Name">Nombre:</label>
            <!-- Entrada de texto para el nombre -->
            <!-- Utilicé el atributo "placeholder" para mostrar un texto de ejemplo dentro del campo -->
            <input type="text" id="Name" name="Name" placeholder="Ingresa tu nombre">

            <hr>
            <label for="Age">Edad:</label>
            <!-- Entrada de número para la edad -->
            <input type="number" id="Age" name="Age" placeholder="Ingresa tu edad">

            <hr>
            <label for="City">Ciudad:</label>
            <input type="text" id="City" name="City" placeholder="Ingresa tu ciudad">

            <hr>
            <!-- Entrada de tipo fecha para formato de fecha automatico -->
            <label for="Birth">Fecha de nacimiento:</label>
            <input type="date" id="Birth" name="Birth" placeholder="Ingresa tu fecha de nacimiento">

            <hr>
            <label for="Hobbie">Pasatiempo favorito:</label>
            <input type="text" id="Hobbie" name="Hobbie" placeholder=" Ingresa pasatiempo favorito">
            <hr>
            <br><br>
            
            
            <!-- Botón para ir a la página de resultados -->
            <button type="submit" class="btn">¡Ingresamos Datos!</button>            
        </form>
    </div>
</body>
</html>