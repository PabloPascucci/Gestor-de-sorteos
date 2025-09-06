<?php

    // Recibiendo los datos del formulario
    if($_POST){
        $rta = $_POST['rta'];
        $us = $_POST['usu'];
        $tel = $_POST['tel'];
    

    $us_min = strtolower($us);

    // Leyendo la respuesta de la tabla de la BD
            // $conexionDB = mysqli_connect("localhost","u320308767_Vportafolio_",">NzTCD06Tz","u320308767_con_clientes");
            $conexionDB = mysqli_connect("localhost", "root", "", "consultasclientes");

            // Verificar la conexión
            if (!$conexionDB) {
                die("La conexión a la base de datos falló: " . mysqli_connect_error());
            }

            $query_con = "SELECT respuesta FROM consignas";
            $con = mysqli_query($conexionDB, $query_con);

            if ($con) {
                $filas = mysqli_num_rows($con);

                if ($filas > 0) {
                    while ($row = mysqli_fetch_assoc($con)) {
                        $key = $row['respuesta'];
                    }
                } else {
                    echo "No se encontraron filas en la consulta.";
                }
            } else {
                echo "Error en la consulta: " . mysqli_error($conexionDB);
            }

            // Cerrar la conexión a la base de datos
            mysqli_close($conexionDB);


    // Inserción de usuarios a la base de datos
        if($us !== "RobertDiope"){
            // CONEXIÓN A LA BD
            // $connect = mysqli_connect("localhost","u320308767_Vportafolio_",">NzTCD06Tz","u320308767_con_clientes") or die ("Error: No se encontro la Base de Datos.");
            $connect = mysqli_connect("localhost","root","","consultasclientes");
        
            $query_2 = "SELECT * FROM sorteo_libre WHERE participante = '$us_min'";
            $result2 = mysqli_query($connect, $query_2);

            if (mysqli_num_rows($result2) == 0) {
                // El participante no existe, entonces lo insertamos
                $sql = "INSERT INTO sorteo_libre VALUES (DEFAULT, '$us_min', '$rta','$tel')";
                mysqli_query($connect, $sql);
                header("Location:consulta_enviada.php");
            } else {
                // El número ya existe, puedes manejarlo según tus necesidades
                header("Location:consulta_enviada.php");
            }
        } else {
            header("Location:cadena_sorteos.php?wrong=1");
        }
    }

    if(isset($_GET)){
        $admin = $_GET['admin'];
        if ($admin === "1"){
            // CONEXIÓN A LA BD
            // $connect = mysqli_connect("localhost","u320308767_Vportafolio_",">NzTCD06Tz","u320308767_con_clientes") or die ("Error: No se encontro la Base de Datos.");
            $connect = mysqli_connect("localhost","root","","consultasclientes");
        
            $query_3 = "SELECT * FROM sorteo_libre WHERE participante = '$us_min'";
            $result3 = mysqli_query($connect, $query_3);

            if (mysqli_num_rows($result3) == 0) {
                // El participante no existe, entonces lo insertamos
                $sql = "INSERT INTO sorteo_libre VALUES (DEFAULT, '$us', '$rta','$tel')";
                mysqli_query($connect, $sql);
            } else {
                // El número ya existe, puedes manejarlo según tus necesidades
                header("Location:sorteos.php?add=2");
            }
        }
    }

?>