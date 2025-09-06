<?php
    // Archivo que recibe y carga datos de instagram a la BD
    // Crear conexión
    // $connect = mysqli_connect("localhost","u320308767_Vportafolio_",">NzTCD06Tz","u320308767_con_clientes");
    $connect = mysqli_connect("localhost","root","","consultasclientes");

    // Verificar la conexión
    if ($connect->connect_error) {
        die("Error de conexión: " . $connect->connect_error);
    }

    if ($_SERVER["REQUEST_METHOD"] == "POST"){
        if ($_POST) {
            $nom_com = $_POST['comercio'];
            $insta_com = $_POST['insta_us'];

            $query_2 = "SELECT * FROM instagram WHERE comercio = '$nom_com'";
            $result2 = mysqli_query($connect, $query_2);

            if (mysqli_num_rows($result2) >= 0) {
                // El comercio no existe, entonces lo insertamos
                $sql3 = "DELETE FROM instagram";
                mysqli_query($connect,$sql3);
                $sql = "INSERT INTO instagram VALUES (DEFAULT, '$nom_com', '$insta_com')";
                mysqli_query($connect, $sql);
                header("Location:ini.php");
            } else {
                // El número ya existe, puedes manejarlo según tus necesidades
                $query_3 = "DELETE FROM instagram";
                $result3 = mysqli_query($connect, $query_3);

                $sql2 = "INSERT INTO instagram VALUES (DEFAULT, '$nom_com','$insta_com')";
                mysqli_query($connect,$sql2);
                header("Location:ini.php");
            }
        }
    }
?>