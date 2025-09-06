<?php

    if($_SERVER["REQUEST_METHOD"] == "POST"){
        if (isset($_POST['borrar'])){
            $delete = $_POST['borrar'];

            // $connect = mysqli_connect("localhost","u320308767_Vportafolio_",">NzTCD06Tz","u320308767_con_clientes") or die("Error: No se encontró la Base de Datos.");
            $connect = mysqli_connect("localhost","root","","consultasclientes");
            
            $borrar_win = "DELETE FROM win";
            $restart_sort = "DELETE FROM sorteo_libre";

            mysqli_query($connect,$borrar_win);
            mysqli_query($connect,$restart_sort);

            mysqli_close($connect);
            header("Location:ini.php");
        }
    }

?>