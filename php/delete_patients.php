<?php

    require('connection.php');

    if($conn->connect_error){
        exit("Connection error");
    }

    if($_SERVER["REQUEST_METHOD"] !== "POST"){
        exit("Access denied");
    }

    if(!isset($_POST['id_patient']) || !is_numeric($_POST['id_patient'])){
        exit("Patient not found");
    }

    $delete_patient = (int) $_POST['id_patient'];

    $sql = "DELETE FROM Schedule_patients WHERE Id_patient=?";

    $stmt = $conn->prepare($sql);

    if(!$stmt){
        error_log($conn->error);
        exit("An internal error occurred");
    }

    $stmt->bind_param("i", $delete_patient);

    if($stmt->execute()){

        $stmt->close();
        $conn->close();

        echo "<script>alert('Dato eliminado con éxito');
                window.location.href='../pages/View_appointments.php';
                </script>";

        exit();
    }else{
        error_log($stmt->error);

        $stmt->close();
        $conn->close();

        exit("Error deleting appointment");
    }



?>