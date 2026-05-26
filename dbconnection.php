<?php
$connection = mysqli_connect("localhost", "root", "", "emp_payroll_system");
if(!$connection){
	die("Database connection failed: " . mysqli_error());
}
?>