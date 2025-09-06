<?php


// Crear conexión
// $connect = mysqli_connect("localhost","u320308767_Vportafolio_",">NzTCD06Tz","u320308767_con_clientes");
$connect = mysqli_connect("localhost","root","","consultasclientes");

// Verificar la conexión
if ($connect->connect_error) {
    die("Error de conexión: " . $connect->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['spin'])) {
        $spin = $_POST['spin'];
        $number = $_POST['number'];

        if (isset($spin)) {
            // Consulta SQL para obtener el número máximo de participantes
            $sql_max = "SELECT MAX(id_participante) AS max_id FROM sorteo_libre";
            $sql_min = "SELECT MIN(id_participante) AS min_id FROM sorteo_libre";

            $result_max = $connect->query($sql_max);
            $result_min = $connect->query($sql_min);

            if ($result_max && $result_min) {
                $row_max = $result_max->fetch_assoc();
                $row_min = $result_min->fetch_assoc();

                // Obtener el número máximo y mínimo de participantes
                $max_participants = $row_max["max_id"];
                $min_participants = $row_min["min_id"];

                if ($min_participants > 0) {
                    // Realizar el sorteo de múltiples ganadores
                    $sql_winners = "SELECT * FROM sorteo_libre ORDER BY RAND() LIMIT $number";

                    $result_winners = mysqli_query($connect,$sql_winners);

                    if ($result_winners->num_rows > 0) {
                        while ($row_winner = $result_winners->fetch_assoc()) {
                            $participante = $row_winner["participante"];
                            $numero = $row_winner["numero"];

                            // Consulta SQL para insertar el ganador en la tabla 'win'
                            $sql_winner_insert = "INSERT INTO win VALUES (DEFAULT,'$participante','$numero')";

                            mysqli_query($connect,$sql_winner_insert);
                        }
                    } else {
                        echo "No se encontraron participantes en la tabla.";
                    }
                } else {
                    echo "No hay participantes en la tabla.";
                }
            } else {
                echo "Error al ejecutar la consulta: " . $connect->error;
            }

            // Cerrar la conexión
            $connect->close();
            header("Location: sorteos.php");
            exit(); // Detener la ejecución del script después de redirigir
        }
    }
}
?>