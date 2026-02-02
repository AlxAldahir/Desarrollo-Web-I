
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <title>Resultado de datos</title>
</head>

<body>
    <div class="dive2" style="text-align: center;">
        <h1>Resultados</h1>
        <hr style="width:80%;"> <img src="./bear-good-job.webp" alt="Bear Good Job" width="200" height="300">
        <br>
        <?php 
            // Captura y sanitiza datos enviados por POST 
            function s($v)
            {
                return htmlspecialchars(trim($v ?? ''), ENT_QUOTES, 'UTF-8');
            }
            
            $name = s($_POST['Name'] ?? '');
            $age = s($_POST['Age'] ?? '');
            $city = s($_POST['City'] ?? '');
            $hob = s($_POST['Hobbie'] ?? '');
            $birth = s($_POST['Birth'] ?? '');

            if ($name === '' && $age === '' && $city === '' && $hob === '') {
                echo "<p>No se recibieron datos. Si quieres volver a ingresar, usa el botón.</p>";
            } else {
                echo "<div style='text-align:left; display:inline-block; padding:1rem;'>";
                echo "<p><strong>Nombre:</strong> $name</p>";
                echo "<p><strong>Fecha de Nacimiento:</strong> $birth</p>";
                echo "<p><strong>Edad:</strong> $age</p>";
                echo "<p><strong>Ciudad:</strong> $city</p>";
                echo "<p><strong>Pasatiempo:</strong> $hob</p>";
                echo "</div>";
            }
        ?>
        <br>
        <h2>Bien Hecho</h2> 
        <!-- Botón que abre el pop-up --> 
        <button id="openModalBtn" class="btn">Volver a ingresar</button>
    </div> 

    <!-- Overlay y caja del pop-up -->
    <div id="popUpOverlay">
        <div id="popUpBox">
            <div id="box">
                <i class="fa-solid fa-question-circle fa-3x" style="color:#333;"></i>
                <h2>¿Volver a ingresar datos?</h2>
                <p>Si eliges Sí serás redirigido al formulario para ingresar nuevos datos.</p>
                <div style="margin-top:1rem;">
                    <button id="confirmYes" class="btn">Sí</button>
                    <button id="confirmNo" class="btn">No</button>
                </div>
            </div>
        </div>
    </div>

    <script src="app.js"></script>
</body>

</html>