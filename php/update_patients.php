<?php

    session_start();

    if(!isset($_SESSION['user'])){
            header("Location: ../pages/Login.html");
            exit();
    }
        
    require_once('connection.php');

    if(!$conn){
            exit("Connection error");
    }

    $id_patient = (int) $_POST['patients_id'];
    $patients_name = trim($_POST['patients_name']);
    $phone_number = trim($_POST['phone_number']);
    $patients_appointment_date = trim($_POST['patients_appointment_date']);
    $patients_appointment_time = trim($_POST['patients_appointment_hour']);


    $sql = "UPDATE Schedule_patients SET Name_of_patient=?, Phone_number=?, Patient_appointment_date=?, Patient_appointment_time=?
    WHERE Id_patient=?";
    
    $stmt = $conn->prepare($sql);

    if(!$stmt){
        error_log($conn->error);
        exit("An internal error occured");
    }


    $stmt->bind_param("ssssi", $patients_name, $phone_number, $patients_appointment_date, $patients_appointment_time, $id_patient);

    if($stmt->execute()){
        
        $stmt->close();
        $conn->close();

        echo "<script>alert('Información actualizada con éxito');
                window.location.href='../pages/View_appointments.php';
                </script>";

        exit();
    }else{
        error_log($stmt->error);

        $stmt->close();
        $conn->close();

        exit("Error updating appointment");
    }


?>