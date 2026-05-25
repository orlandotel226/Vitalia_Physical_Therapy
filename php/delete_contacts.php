<?php

    require('connection.php');

    if($conn->connect_error){
        exit("Connection error");
    }

    if($_SERVER["REQUEST_METHOD"] !== "POST"){
        exit("Access denied");
    }

    if(!isset($_POST['id_contact']) || !is_numeric($_POST['id_contact'])){
        exit("Contact not found");
    }

    $delete_contact = (int) $_POST['id_contact'];

    $sql = "DELETE FROM Contact WHERE Id_contact=?";

    $stmt = $conn->prepare($sql);

    if(!$stmt){
        error_log($conn->error);
        exit("An internal error occurred");
    }

    $stmt->bind_param("i", $delete_contact);

    if($stmt->execute() && $stmt->affected_rows > 0){

        $stmt->close();
        $conn->close();

        echo "<script>alert('Dato eliminado con éxito');
                window.location.href='../pages/view_contacts.php';
                </script>";

        exit();
    }else{

        $stmt->close();
        $conn->close();

        exit("Contact not found or could not be deleted");
    }



?>