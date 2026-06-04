<?php

    require('connection.php');

    if(!$conn){
         exit("Connection error");
    }

    if($_SERVER["REQUEST_METHOD"] !== "POST"){
      exit("Access denied");
    }

    if(
      empty($_POST['patients_name']) ||
      empty($_POST['phone_number']) ||
      empty($_POST['patients_appointment_date']) ||
      empty($_POST['patients_appointment_hour'])
    ){
      exit("Incomplete data");
    }
    
    $name = trim($_POST['patients_name']);
    $phone_number = trim($_POST['phone_number']);
    $pa_date_html = trim($_POST['patients_appointment_date']);
    $pa_hour = trim($_POST['patients_appointment_hour']);

    if(strtotime($pa_date_html) === false || strtotime($pa_hour) === false){
        exit("Invalid date or time");
    }

    $mysql_date = date("Y-m-d", strtotime(str_replace('/', '-', $pa_date_html)));
    $mysql_hour = date("H:i:s", strtotime($pa_hour));

    $sql_check_2 = "SELECT Patient_appointment_date, Patient_appointment_time FROM Schedule_patients
                    WHERE Patient_appointment_date = ?";

    $stmt_check_2 = $conn->prepare($sql_check_2);
    
    if(!$stmt_check_2){
        error_log($conn->error);
        exit("An internal error occurred");
    }
    
    $stmt_check_2->bind_param("s", $mysql_date);

    $stmt_check_2->execute();

    $result_check_2 = $stmt_check_2->get_result();

    $new_appointment = strtotime($mysql_date . " " . $mysql_hour);

    while($row = $result_check_2->fetch_assoc()){
        
        $existing_appointment = strtotime(
          $row['Patient_appointment_date'] . " " . 
          $row['Patient_appointment_time']
        );

        $difference = abs($new_appointment - $existing_appointment);

        if($difference < 3600){

            $stmt_check_2->close();
            $conn->close();

            echo "<script>
                  alert('Rango de hora reservado o ya existe cita en esta fecha y hora. Escoge otra hora');
                  window.history.back();
                  </script>";
            exit();
        }
    }

    $stmt_check_2->close();

    $sql = "INSERT INTO Schedule_patients(Name_of_patient, Phone_number,
     Patient_appointment_date, Patient_appointment_time) VALUES(?, ?, ?, ?)";

     $stmt = $conn->prepare($sql);

     if(!$stmt){
         error_log($conn->error);
         exit("An internal error occurred");
     }
     $stmt->bind_param("ssss", $name, $phone_number, $mysql_date, $mysql_hour);
     
     if($stmt->execute()){

        $stmt->close();
        $conn->close();
        
        echo "<script>alert('Datos guardados con éxito');
               window.location.href = '../pages/Schedule_Appointment.html';
               </script>";

        exit();

      } else {
        error_log($stmt->error);

        $stmt->close();
        $conn->close();

        exit("Error scheduling appointment");
     }


?>