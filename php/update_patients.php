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

    if($_SERVER['REQUEST_METHOD'] !== 'POST'){
        exit("Access denied");
}

    if(
        !isset($_POST['patients_id']) ||
        !isset($_POST['patients_name']) ||
        !isset($_POST['phone_number']) ||
        !isset($_POST['patients_appointment_date']) ||
        !isset($_POST['patients_appointment_hour'])
      ){
            exit("Incomplete data");
        }

    $id_patient = (int) $_POST['patients_id'];
    $patients_name = trim($_POST['patients_name']);
    $phone_number = trim($_POST['phone_number']);
    $patients_appointment_date = trim($_POST['patients_appointment_date']);
    $patients_appointment_time = trim($_POST['patients_appointment_hour']);


    $sql_check = "SELECT Patient_appointment_date, Patient_appointment_time
                  FROM Schedule_patients
                  WHERE Patient_appointment_date = ?
                  AND Id_patient <> ?";

    $stmt_check = $conn->prepare($sql_check);

    if(!$stmt_check){
        error_log($conn->error);
        exit("An internal error occurred");
    }

    $stmt_check->bind_param("si", $patients_appointment_date, $id_patient);

    $stmt_check->execute();

    $result_check = $stmt_check->get_result();

    $new_appointment = strtotime($patients_appointment_date . " " . $patients_appointment_time);

    while($row = $result_check->fetch_assoc()){
        
        $existing_appointment = strtotime(
          $row['Patient_appointment_date'] . " " . 
          $row['Patient_appointment_time']
        );

        $difference = abs($new_appointment - $existing_appointment);

        if($difference < 3600){

            $stmt_check->close();
            $conn->close();

            echo "<script>
                  alert('Rango de hora reservado o ya existe cita en esta fecha y hora. Escoge otra hora');
                  window.history.back();
                  </script>";
            exit();
        }
    }

    $stmt_check->close();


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