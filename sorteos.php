<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="robots" content="noindex">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="estilo.css">
    <link rel="stylesheet" href="../normalize.css">
    <link rel="icon" href="Imagenes/Sorteos.ico">
    <title>Sorteos</title>
</head>
<body>
    <nav class="nav_inside">
        <!-- <img src="Imagenes/Sorteos.png" title="Cadena Sur" class="img_radio_inside"> -->
        <img src="Imagenes/Sorteos_navidad.png" title="Cadena Sur" class="img_radio_inside">
        <a href="Info.php" class="a_inside">Información</a>
    </nav>
    
    <form action="sorteos.php" method="post" class="form_search">
        <input type="submit" name="search" value="¿Cuántos usuarios están participando?" class="buton_search">
    </form>

    <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST"){
            // Verificar que el campo de búsqueda este presente en la solicitud
            if (isset($_POST['search'])) {
                // $conexionDB = mysqli_connect("localhost","u320308767_Vportafolio_",">NzTCD06Tz","u320308767_con_clientes");
                $conexionDB = mysqli_connect("localhost","root","","consultasclientes");

                // Consulta SQL para buscar en la BD
                $query_search = "SELECT COUNT(*) AS total_participantes FROM sorteo_libre";
                $search = mysqli_query($conexionDB, $query_search);

                if ($search->num_rows > 0) {
                    $row = $search->fetch_assoc();
                    echo "<p class='h1_pass'>Hay " . $row['total_participantes'] . " usuarios participando del sorteo.</p>";
                } else {
                    echo "<p class='h1_pass'>No se encontraron resultados :(.</p>";
                }
            }
        }
    ?>
    
    <form action="sorteos.php" method="post" class="form_search">
        <input type="text" name="buscar" placeholder="Buscar participante" class="inp_search">
        <input type="submit" value="Buscar" class="buton_search">
    </form>
    <?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Verifica si el campo de búsqueda está presente en la solicitud
    if (isset($_POST['buscar'])) {
        // Conexión a la base de datos
        // $conexionDB = mysqli_connect("localhost","u320308767_Vportafolio_",">NzTCD06Tz","u320308767_con_clientes");
        $conexionDB = mysqli_connect("localhost","root","","consultasclientes");

        // Verifica la conexión
        if (!$conexionDB) {
            die("Conexión fallida: " . mysqli_connect_error());
        }

        // Escapa la entrada del usuario para prevenir inyección de SQL
        $numeroRegistro = mysqli_real_escape_string($conexionDB, trim($_POST['buscar']));

            // $conexionDB = mysqli_connect("localhost","u320308767_Vportafolio_",">NzTCD06Tz","u320308767_con_clientes");
            $conexionDB = mysqli_connect("localhost", "root", "", "consultasclientes");

            // Verificar la conexión
            if (!$conexionDB) {
                die("La conexión a la base de datos falló: " . mysqli_connect_error());
            }

            // Consulta SQL para buscar en la base de datos
            $query = "SELECT participante FROM sorteo_libre WHERE participante = '$numeroRegistro'";
            $result = mysqli_query($conexionDB, $query);

            // Verifica si la consulta tuvo éxito
            if ($result) {
                // Obtiene el número de filas devueltas por la consulta
                $numRows = mysqli_num_rows($result);

                if ($numRows > 0) {
                    echo "<p class='h1_pass'>" . $numeroRegistro ." esta participando en el sorteo.</p>";
                } else {
                    echo "<p class='h1_pass'>". $numeroRegistro . " no esta participando.</p>";
                }

                // Libera el resultado
                mysqli_free_result($result);
                } else {
                    // Maneja errores en la consulta
                    echo "Error en la consulta: " . mysqli_error($conexionDB);
                }
                // Cierra la conexión
                mysqli_close($conexionDB); 
    }
}
    ?>

    <form action="code_delete.php" method="post" class="form_search">
        <input type="submit" name="borrar" value="FRENAR SORTEO" class="buton_search">
    </form>

    <?php
        if (isset($_GET['end'])){
            $end = $_GET['end'];
            if ($end === '1'){
                echo "<h1 class='h1_sorteo'>El sorteo ha concluido, ahora puedes seleccionar al ganador.</h1>";
            }
        }
    ?>

    <form action="restart.php" method="post" class="form_search">
        <input type="submit" name="reiniciar" value="REINICIAR GANADORES" class="buton_search">
    </form>

    <form action="code_spin_only.php" method="post" class="form_search">
        <input type="number" name="number" placeholder="N° De Premios" required class="inp_search">
        <input type="submit" name="spin" value="Sortear" class="buton_search">
    </form>

    <form action="off.php" method="post" class="form_search">
        <input type="submit" name="borrar" value="CERRAR SESIÓN" class="buton_search">
    </form>

        <h2 class="h2_winners">ganador/es</h2>

<table class="tabla">
    <thead class="cabecera">
        <tr class="cabecera__tr">
            <th class="th_class">Nombre</th>
            <th class="th_class">Contactar</th>
        </tr>
    </thead>
    <tbody class="tabla__cuerpo">
        <?php
        // $conexionDB = mysqli_connect("localhost","u320308767_Vportafolio_",">NzTCD06Tz","u320308767_con_clientes");
        $conexionDB = mysqli_connect("localhost", "root", "", "consultasclientes");
        $ganador = mysqli_query($conexionDB, "SELECT * FROM win");
        while ($row = mysqli_fetch_array($ganador)) {
            echo '<tr class="cuerpo__tr">';
            echo '<td class="th_class">' . $row['participante'] . '</td>';
            echo '<td class="th_class"><a href="https://wa.me/549' . $row['numero'] . '" target="_blank">' . $row['numero'] . '</a></td>';
            echo '</tr>';
        }
        mysqli_free_result($ganador);
        ?>
    </tbody>
</table>

    <form action="sor_us.php?admin=1" method="post" class="append_form">
        <h2 class="h2_pass">Agregar participante:</h2>
        <input type="text" name="usu" required placeholder="Nombre y últimos tres de DNI" class="inp">
        <input type="number" name="tel" required placeholder="Número de teléfono" class="inp">
        <input type="submit" name="enter" value="AGREGAR" class="buton">
    </form>


</body>
</html>