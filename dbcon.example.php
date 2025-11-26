<?php 
    //ESTE ES UN CODIGO DE EJEMPLO, COLOCA LOS DATOS DE TU BASE DE DATOS SI QUIERES UARLO//
    define("HOTSNAME", "localhost");
    define("USERNAME", "tu usuario");
    define("PASSWORD", "tu contrasena");
    define("DATABASE", "Nombre de tu base de datos");

    $connection = mysqli_connect(HOTSNAME, USERNAME, PASSWORD, DATABASE);

    if(!$connection){
        die("Connection Failed");
    }
    else{
        echo "<h1> Im here </h1>";
    }

?>