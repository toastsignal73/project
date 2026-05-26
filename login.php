<?php 
include('dbconnection.php');
    session_start(); 
        if(isset($_SESSION['login_user'])) {
            header("location: admin.home.php");
        } elseif (isset($_SESSION['login_user1'])){
        	header("location: staff.home.php");
        } elseif (isset($_SESSION['login_user3'])){
            header("location: accounting.home.php");
        } elseif (isset($_SESSION['login_user4'])){
            header("location: hr.home.php");
        } else {

            if($_SERVER["REQUEST_METHOD"] == "POST") {
                if (empty($_POST['id_number']) || empty($_POST['password'])) {
                    echo '<script>alert("Please Enter ID and Password")</script>';
                } else {
                    
                    $id_number = $_POST['id_number'];
                    $password = $_POST['password'];
                    
                    $id_number = mysqli_real_escape_string($connection, $id_number);
                    $password = mysqli_real_escape_string($connection, $password);
                    
                    $query = mysqli_query($connection, "SELECT * FROM admin_info WHERE id_number = '$id_number' AND password = '$password'");
                    $query1 = mysqli_query($connection, "SELECT * FROM emp_staff_info WHERE id_number = '$id_number' AND password = '$password'");
                    $query3 = mysqli_query($connection, "SELECT * FROM emp_accounting_info WHERE id_number = '$id_number' AND password = '$password'");
                    $query4 = mysqli_query($connection, "SELECT * FROM emp_hr_info WHERE id_number = '$id_number' AND password = '$password'");

                    $rows = mysqli_num_rows($query);
                    $rows1 = mysqli_num_rows($query1);
                    $rows3 = mysqli_num_rows($query3);
                    $rows4 = mysqli_num_rows($query4);

                    $fetchstatus = mysqli_fetch_assoc($query);
                    $fetchstatus1 = mysqli_fetch_assoc($query1);
                    $fetchstatus3 = mysqli_fetch_assoc($query3);
                    $fetchstatus4 = mysqli_fetch_assoc($query4);

                    if ($rows == 1) {

                        if ($fetchstatus['status'] == 'active') { //admin login
                            $_SESSION['login_user'] = $id_number; 
                            header("location: admin.home.php"); 
                        } elseif ($fetchstatus['status'] == 'deactivated') {
                            echo '<script>alert("This account has been locked.")</script>';
                        } elseif ($fetchstatus['status'] == NULL) {
                            echo '<script>alert("There is something wrong with this account. Contact the admin for assistance!")</script>';
                        }

                    } elseif ($rows1 == 1) { //staff login

                        if ($fetchstatus1['status'] == 'active') {
                            $_SESSION['login_user1'] = $id_number; 
                            header("location: staff.home.php"); 
                        } elseif ($fetchstatus1['status'] == 'deactivated') {
                            echo '<script>alert("This account has been locked.")</script>';
                        } elseif ($fetchstatus1['status'] == NULL) {
                            echo '<script>alert("There is something wrong with this account. Contact the admin for assistance!")</script>';
                        }

                    } elseif ($rows3 == 1) { //accounting login

                        if ($fetchstatus3['status'] == 'active') {
                            $_SESSION['login_user3'] = $id_number; 
                            header("location: accounting.home.php");  
                        } elseif ($fetchstatus3['status'] == 'deactivated') {
                            echo '<script>alert("This account has been locked.")</script>';
                        } elseif ($fetchstatus3['status'] == NULL) {
                            echo '<script>alert("There is something wrong with this account. Contact the admin for assistance!")</script>';
                        }

                    } elseif ($rows4 == 1) { //hr login

                        if ($fetchstatus4['status'] == 'active') {
                            $_SESSION['login_user4'] = $id_number; 
                            header("location: hr.home.php"); 
                        } elseif ($fetchstatus4['status'] == 'deactivated') {
                            echo '<script>alert("This account has been locked.")</script>';
                        } elseif ($fetchstatus4['status'] == NULL) {
                            echo '<script>alert("There is something wrong with this account. Contact the admin for assistance!")</script>';
                        }

                    } else { //ID number and Password does not match
                    	echo '<script>alert("ID number and Password does not match!")</script>';
                    }
                    mysqli_close($connection); 
                }
            }
        }
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Welcome To EMP Security Agency</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet"href="https://fonts.googleapis.com/css?family=Helvetica">
    <link rel="stylesheet" href="css/style.css?v=<?php echo time();?>">
</head>
<body>
    <div class="login-page">
            <div class="form">
                <div class ="user-wrapper">
                <img src="Emplogo.png" width="80px" height="80px" alt="">
                            
                </div>
                <br>
                <h1 style="Color:white;font-family:Trebuchet MS;" >EMP SECURITY AGENCY</h1> 
                
                    <form class="register-form" action="login.php" method="POST">
                        <input type="text" class="form-control" id="admin_id" placeholder="Enter ID number" name="id_number" required="">
                        <input type="password" class="form-control" id="password" placeholder="Enter password" name="password" required="">
                        <div class="loginbtn text-center">
                            <button type="submit" class="btn btn-success btn-lg">Login</button>
                        </div> 
                    </form>
            </div>
        </div>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>