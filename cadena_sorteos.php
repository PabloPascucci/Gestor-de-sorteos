<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="robots" content="noindex">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="estilo.css">
    <link rel="stylesheet" href="../normalize.css">
    <link rel="icon" href="Imagenes/Sorteos.ico">
    <title>Sorteo Cadena Sur</title>
</head>
<body>

    <nav class="nav">
        <!-- <img src="Imagenes/Sorteos.png" title="Sorteos" class="img_radio"> -->
        <img src="Imagenes/Sorteos_navidad.png" title="Sorteos" class="img_radio_">
    </nav>

    <article class="key">
        <?php
            // $conexionDB = mysqli_connect("localhost","u320308767_Vportafolio_",">NzTCD06Tz","u320308767_con_clientes");
            $conexionDB = mysqli_connect("localhost", "root", "", "consultasclientes");

            // Verificar la conexión
            if (!$conexionDB) {
                die("La conexión a la base de datos falló: " . mysqli_connect_error());
            }

            $query_con = "SELECT * FROM consignas";
            $con = mysqli_query($conexionDB, $query_con);

            if ($con) {
                $filas = mysqli_num_rows($con);

                if ($filas > 0) {
                    while ($row = mysqli_fetch_assoc($con)) {
                        $respuesta = $row['consigna'];
                        if (!empty($respuesta)){
                            echo "<p class='key__p'>¡Registrate en el sorteo de hoy!</p>";
                            echo '<form action="sor_us.php" method="post" class="session_form">
                                <input type="text" name="usu" required placeholder="Nombre y últimos tres de DNI" class="inp">
                                <input type="number" name="tel" required placeholder="Número de teléfono" class="inp">
                                <input type="submit" name="enter" value="PARTICIPAR" class="buton">
                            </form>';
                        } else {
                            echo "<p class='key__p2'>Aún no hay consigna que responder";
                        }
                    }
                }
            } else {
                echo "Error en la consulta: " . mysqli_error($conexionDB);
            }

            // Cerrar la conexión a la base de datos
            mysqli_close($conexionDB);
            
        ?>
    </article>

    <?php
        if (isset($_GET['participar'])) {
            $participar = $_GET['participar'];
            if ($participar === '1') {
                echo "<h1 class='h1_pass'>¡Ya estás participando en el sorteo! ¡Buena suerte!</h1>";
            }
        }

        if (isset($_GET['wrong'])) {
            $wrong = $_GET['wrong'];
            if ($wrong === '1') {
                echo "<h1 class='h1_pass'>Respuesta incorrecta</h1>";
            }
        }
    ?>


    <footer>
        <article class="art_info_sorteo">
            <h1 class="h1_footer">San Martín de los Andes, Neuquén, Argentina</h1>
            <p>developed by <a href="../index.html">dpdesarrollos.site</a></p>
        </article>
    </footer>
    
</html>
</body>