<?php

        require_once('connection.php');

        if($conn->connect_error){
            exit("Connection error");
        }

        $sql = "SELECT Name_of_patient,  
                       Patient_appointment_date, 
                       Patient_appointment_time 
                    FROM Schedule_patients 
                    ORDER BY Patient_appointment_date ASC, 
                             Patient_appointment_time ASC";

        $result = $conn->query($sql);

        if(!$result){
            http_response_code(500);
            error_log($conn->error);
            exit("An internal error occurred");
        }

        $events = [];    


        while($row = $result->fetch_assoc()){
            
            $events[] = [ 
                "title" => $row['Name_of_patient'],
                "start" => $row['Patient_appointment_date'] ."T". $row['Patient_appointment_time']
             ];
        }

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($events);

        $conn->close();
?>