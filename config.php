<?php




    $host= "localhost";
    $dbname = "gestion_etudiants";
    $user = "root";
    $password = "";

    $conn = new mysqli($host,$user,$password,$dbname);

    if ($conn->connect_error){
        die("Erreur de connexion :" .$conn->connect_error);
    }






?>