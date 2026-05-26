<?php 
require_once('dbconnection.php');

if (isset($_POST['client_number'])) {
	$query = "SELECT * FROM detachment_info WHERE client_number = ".$_POST['client_number'];
	$result = mysqli_query($connection, $query);
	if (mysqli_num_rows($result) > 0) {
			echo '<option value="">Select Detachment...</option>';
		 while ($row = mysqli_fetch_assoc($result)) {
		 	echo '<option value= '.$row['detachment_number'].' >' .$row['detachment_name'] .  '</option>';
		 }
	}else{

		echo '<option>No Detachment Available!</option>';
	}

}


?>