<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Etiquetas Meta -->
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="author" content="Pablo Pascucci">
    <meta name="robots" content="noindex">
    <!-- Links -->
    <link rel="stylesheet" href="estilo.css">
    <link rel="stylesheet" href="../normalize.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <!-- scripts -->
    <script src="https://kit.fontawesome.com/6374ab8d9e.js" crossorigin="anonymous"></script>
    <!-- Ícono -->
    <link rel="icon" href="Imagenes/Sorteos.ico">
    <title>Consulta Realizada</title>
</head>
<body>
    <div class="div_email">
        <h1 class="h1_email">Respuesta Correcta</h1>
        <!-- <img src="../imagenes/check.png" title="Consulta Realizada" class="img_email"> -->
        <img src="Imagenes/Sorteos_navidad_3.png" title="Consulta Realizada" class="img_email">
        <p class="p_email">Ya estas participando del sorteo. ¡Buena Suerte!.</p>
        <?php
            // $conexionDB = mysqli_connect("localhost","u320308767_Vportafolio_",">NzTCD06Tz","u320308767_con_clientes");
            $conexionDB = mysqli_connect("localhost", "root", "", "consultasclientes");

            // Verificar la conexión
            if (!$conexionDB) {
                die("La conexión a la base de datos falló: " . mysqli_connect_error());
            }

            $query_con = "SELECT * FROM instagram";
            $con = mysqli_query($conexionDB, $query_con);

            if ($con) {
                $filas = mysqli_num_rows($con);

                if ($filas > 0) {
                    while ($row = mysqli_fetch_assoc($con)) {
                        $comercio = $row['comercio'];
                        $insta = $row['instagram'];
                        if (!empty($comercio)){
                            echo "<p class='p_email'>Seguí en Instagram a ". $comercio ." apretando <a href='https://www.instagram.com/". $insta ."/' target='_blank'>Aquí</a>.</p>";
                        } else {
                            echo "";
                        }
                    }
                }
            } else {
                echo "Error en la consulta: " . mysqli_error($conexionDB);
            }

            // Cerrar la conexión a la base de datos
            mysqli_close($conexionDB);
            
        ?>
        <p class="p_email_adv">Recuerda que Cadena Sur Sorteos nunca solicitará tus datos de tarjeta ni dinero para que puedas participar.</p>
        <a href="cadena_sorteos.php" class="a_email">Volver Atrás</a>
    </div>
</body>
</html>