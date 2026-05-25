<?php 

session_start(); 

include('connection.php'); 

$user = $_POST['username']; 
$password = $_POST['password']; 
$sql = "SELECT User, Password FROM Login WHERE User = ? AND Password = ?"; 

$stmt = $conn->prepare($sql); 

$stmt->bind_param("ss", $user, $password); 
$stmt->execute(); 

$result = $stmt->get_result(); 

if($result->num_rows > 0){ 
    
    $_SESSION['user'] = $user; 
    header("Location: ../pages/dashboard.php"); 
    exit(); 
} else{ 
    echo "<script> alert('Usuario o contraseña incorrectos'); 
            window.history.back(); 
            </script>"; 
    } 

$stmt->close(); 
$conn->close(); 
?>