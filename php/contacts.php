<?php

    include('connection.php');

    if($_SERVER["REQUEST_METHOD"] !== "POST"){
        exit("Access denied");
    }

    if(
        empty($_POST['patients_name']) ||
        empty($_POST['email']) ||
        empty($_POST['patients_phone_number']) ||
        empty($_POST['patients_comments'])
        ){
            exit("Incomplete data");
        }

    $patients_name = trim($_POST['patients_name']);
    $email = trim($_POST['email']);
    $patients_phone = trim($_POST['patients_phone_number']);
    $patients_comments = trim($_POST['patients_comments']);

    $sql = "INSERT INTO Contact(Name_of_patient, Email, Phone_number, Comments) VALUES (?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    
    if(!$stmt){
        error_log($conn->error);
        exit("An internal error occurred");
    }
    
    $stmt->bind_param("ssss", $patients_name, $email, $patients_phone, $patients_comments);


    if($stmt->execute()){
        
        $stmt->close();
        $conn->close();
        
        echo "<script>alert('Datos guardados con éxito');
               window.location.href = '../pages/Contact.html';
               </script>";

        exit();
    
    }else{
        error_log($stmt->error);
        
        $stmt->close();
        $conn->close();
        
        exit("Error sending contact");
    }

    $stmt->close();
    $conn->close();

?>