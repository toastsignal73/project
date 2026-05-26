<?php
include('dbconnection.php');
session_start(); // Starting Session
if(isset($_SESSION['login_user2'])) {
    $user_check = $_SESSION['login_user2']; // Storing Session
    // SQL Query To Fetch Complete Information Of User
    $sql=mysqli_query($connection, "SELECT * FROM employee_info WHERE id_number = '$user_check'");
    $row = mysqli_fetch_assoc($sql);
    $login_session = $row['id_number'];
    if(!isset($login_session)) {
    	mysqli_close($connection); // Closing Connection
    	header('Location: employee.home.php'); // Redirecting To Home Page
    }
} else {
    header('Location: login.php'); // Redirecting To Home Page
}



?>