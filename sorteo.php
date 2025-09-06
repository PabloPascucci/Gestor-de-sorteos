<?php

// Recibiendo datos de formularios
        if($_POST){
            $consigna = $_POST['consigna'];
            $key = $_POST['key'];
            $pass = $_POST['pass'];
        

        // Conversión a minúscula
            $key_min = strtolower($key);

            // Condicional en caso de que la contraseña se correcta o no
            if($_POST){
                if($pass==="sorteocadena"){
                    header("Location: notice.php");
                    // CONEXIÓN A LA BD
                    // $connect = mysqli_connect("localhost","u320308767_Vportafolio_",">NzTCD06Tz","u320308767_con_clientes") or die ("Error: No se encontro la Base de Datos.");
                    $connect = mysqli_connect("localhost","root","","consultasclientes");

                    // Insertando la respuesta y la consigna en una tabla
                    $query = "INSERT INTO consignas VALUES('$consigna','$key_min')";
                    mysqli_query($connect,$query);
                }else{
                    header("Location: ini.php?passinc=1");
                }
            }

        }

?>