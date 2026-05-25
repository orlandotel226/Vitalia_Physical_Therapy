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
    $email = trim($_POST['email']);
    $phone_number = trim($_POST['phone_number']);
    $comments = trim($_POST['comments']);


    $sql = "UPDATE Contact SET Name_of_patient=?, Email=?, Phone_number=?, Comments=?
    WHERE Id_contact=?";
    
    $stmt = $conn->prepare($sql);

    if(!$stmt){
        error_log($conn->error);
        exit("An internal error occured");
    }


    $stmt->bind_param("ssssi", $patients_name, $email, $phone_number, $comments, $id_patient);

    if($stmt->execute()){
        
        $stmt->close();
        $conn->close();

        echo "<script>alert('Información actualizada con éxito');
                window.location.href='../pages/view_contacts.php';
                </script>";

        exit();
    }else{
        error_log($stmt->error);

        $stmt->close();
        $conn->close();

        exit("Error updating appointment");
    }


?>