<?php

    $server = "localhost";
    $user = "root";
    $password = "cORM58#";
    $db = "Physical_Theraphy";


    $conn = mysqli_connect($server, $user, $password, $db);

    if(!$conn){
        error_log(mysqli_connect_error());
        exit("A connection error occurred");
    }
?>