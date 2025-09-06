<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="robots" content="noindex">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="estilo.css">
    <link rel="stylesheet" href="../normalize.css">
    <link rel="icon" href="Imagenes/Sorteos.ico">
    <title>Inicio de sesión</title>
</head>
<body>

    <nav class="nav">
        <img src="Imagenes/Sorteos_navidad.png" title="Sorteos" class="img_radio">
    </nav>

    <article class="art_ini">
        <section class="sec_ini">
            <h1 class="h1_ini">Novedades</h1>
            <?php
                // $conexionDB = mysqli_connect("localhost","u320308767_Vportafolio_",">NzTCD06Tz","u320308767_con_clientes");
                $conexionDB = mysqli_connect("localhost", "root", "", "consultasclientes");

                // Verificar la conexión
                if (!$conexionDB) {
                    die("La conexión a la base de datos falló: " . mysqli_connect_error());
                }

                $query_con = "SELECT * FROM novedad";
                $con = mysqli_query($conexionDB, $query_con);

                if (!$con) {
                    die("Error en la consulta: " . mysqli_error($conexionDB));
                }

                $filas = mysqli_num_rows($con);

                if ($filas > 0) {
                    while ($row = mysqli_fetch_assoc($con)) {
                        if (isset($row['texto']) && isset($row['ruta'])) {
                            echo "<p class='p_ini'>" . $row['texto'] . "</p>";
                            echo "<img src='" . $row['ruta'] . "'class='img_ini' title='Novedad (imagen)'>";
                        } else {
                            echo "Algunos registros no tienen los campos 'texto' o 'ruta'.";
                        }
                    }
                } else {
                    echo "<p class='p_ini'>No hay novedades por el moemento.</p>";
                }

                // Liberar resultados
                mysqli_free_result($con);

                // Cerrar la conexión
                mysqli_close($conexionDB);
            ?>
        </section>
        <section class="sec_ini">
            <form action="sorteo.php" method="post" class="session_form">
                <input type="text" name="consigna" placeholder="Consigna de hoy" class="inp">
                <input type="password" required name="pass" placeholder="Contraseña" class="inp">
                <input type="submit" name="enter" value="INICIAR SESIÓN" class="buton">
            </form>

            <?php
                if ($_GET){
                    $wrong_pass = $_GET['passinc'];
                    if ($wrong_pass === '1'){
                        echo "<h1 class='h1_pass'>CONTRASEÑA INCORRECTA</h1>";
                    }
                }
            ?>
        </section>
        <section class="sec_ini">
                <p class="p_ini">Asegurate de que el usuario sea el correcto</p>
                <form action="insta.php" method="post" class="session_form">
                    <label for="comercio" class="label_ini">Nombre del comercio:</label>
                    <input type="text" name="comercio" required placeholder="Ej: Raíces Patagónicas" class="inp" id="comercio">
                    <label for="instagram" class="label_ini">Usuario de Instagram:</label>
                    <input type="text" name="insta_us" required placeholder="Ej: raicespatagonicas.sma" class="inp" id="instagram">
                    <input type="submit" name="enter" value="ANOTAR" class="buton">
                </form>
        </section>

    </article>
    <footer>
        <article class="art_info_sorteo">
            <h1 class="h1_footer">San Martín de los Andes, Neuquén, Argentina</h1>
            <p>developed by <a href="../index.html">dpdesarrollos.site</a></p>
        </article>
    </footer>
    
</html>
</body>