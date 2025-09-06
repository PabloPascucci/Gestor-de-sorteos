<?php

    if($_SERVER["REQUEST_METHOD"] == "POST"){
        if (isset($_POST['borrar'])){
            $delete = $_POST['borrar'];

            // $connect = mysqli_connect("localhost","u320308767_Vportafolio_",">NzTCD06Tz","u320308767_con_clientes") or die("Error: No se encontró la Base de Datos.");
            $connect = mysqli_connect("localhost","root","","consultasclientes");
            
            $borrar_con = "DELETE FROM consignas";

            mysqli_query($connect,$borrar_con);

            mysqli_close($connect);
            header("Location:sorteos.php?end=1");
        }
    }

?>