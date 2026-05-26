<?php 
require_once('dbconnection.php');
$currentyear = date("Y");

?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<title>Detachment Cut-off</title>
</head>
<body>
	<div class="container">
    <h2>Add Detachment Cut-off</h2>

    <form method="POST">
        <div class="input-group">
        	<div class="form-group w-25">
	        	<p>
	        		<select class="form-control" name="client_number" onchange="FetchQuarter(this.value)">
	        			<option value="<?php NULL ?>">Select Detachment</option>
	        			<?php
	                      $querypos = "SELECT * FROM client_info ORDER BY client_name ASC";
	                      $resultpos = mysqli_query($connection, $querypos);
	                      if (mysqli_num_rows($resultpos) > 0) {
	                        while ($row = mysqli_fetch_assoc($resultpos)) {
	                          echo '<option value='.$row['client_number'].'>'.$row['client_name'].'</option>';
	                        }
	                      }
	                    ?>
	        		</select>
	            </p>
	        </div>
	        <div class="form-group w-25">
	        	<p>
	        		<select class="form-control" name="quarter">
	        			<option value="<?php NULL ?>">Select Quarter</option>
	        			<option value="1">1st Quarter</option>
	        			<option value="2">2nd Quarter</option>
	        		</select>
	            </p>
          	</div>
	        <div class="form-group w-25">
	        	<p>From:
	        		<select class="form-control" name="monthtarget1">
	        			<option value="<?php NULL ?>">Select Month</option>
	        			<?php
	                      $querypos = "SELECT month, count(*) AS c FROM calendar GROUP BY month HAVING c > 1 ORDER BY cal_no ASC";
	                      $resultpos = mysqli_query($connection, $querypos);
	                      if (mysqli_num_rows($resultpos) > 0) {
	                        while ($row = mysqli_fetch_assoc($resultpos)) {
	                          echo '<option value='.$row['month'].'>'.$row['month'].'</option>';
	                        }
	                      }
	                    ?>
	        		</select>
	            </p>  
	            <p>
	        		<select class="form-control" name="yeartarget1">
	        			<option value="<?php NULL ?>">Select Year</option>
	        			<?php
	                      $querypos = "SELECT year, count(*) AS c FROM calendar GROUP BY year HAVING c > 1 ORDER BY year ASC";
	                      $resultpos = mysqli_query($connection, $querypos);
	                      if (mysqli_num_rows($resultpos) > 0) {
	                        while ($row = mysqli_fetch_assoc($resultpos)) {
	                          echo '<option value='.$row['year'].'>'.$row['year'].'</option>';
	                        }
	                      }
	                    ?>
	        		</select>
	            </p>   
	            <p>
	        			<input type="number" class="form-control" name="daytarget1" placeholder="Day...">
	            </p>
          	</div> 
          	<div class="form-group w-25">
	        	<p>To:
	        		<select class="form-control" name="monthtarget2">
	        			<option value="<?php NULL ?>">Select Month</option>
	        			<?php
	                      $querypos = "SELECT month, count(*) AS c FROM calendar GROUP BY month HAVING c > 1 ORDER BY cal_no ASC";
	                      $resultpos = mysqli_query($connection, $querypos);
	                      if (mysqli_num_rows($resultpos) > 0) {
	                        while ($row = mysqli_fetch_assoc($resultpos)) {
	                          echo '<option value='.$row['month'].'>'.$row['month'].'</option>';
	                        }
	                      }
	                    ?>
	        		</select>
	            </p>
	            <p>
	        		<select class="form-control" name="yeartarget2">
	        			<option value="<?php NULL ?>">Select Year</option>
	        			<?php
	                      $querypos = "SELECT year, count(*) AS c FROM calendar GROUP BY year HAVING c > 1 ORDER BY year ASC";
	                      $resultpos = mysqli_query($connection, $querypos);
	                      if (mysqli_num_rows($resultpos) > 0) {
	                        while ($row = mysqli_fetch_assoc($resultpos)) {
	                          echo '<option value='.$row['year'].'>'.$row['year'].'</option>';
	                        }
	                      }
	                    ?>
	        		</select>
	            </p>   
	            <p>
	        			<input type="number" class="form-control" name="daytarget2" placeholder="Day...">
	            </p>
          	</div>
          	<div class="form-group mx-2 w-25">          
          		<p>
          			<button class="btn btn-success btn-md" name="targets" type="submit">Generate Calendar</button>
          		</p>
          	</div>
        </div> 
	</form>



	<?php
		if (isset($_POST['targets'])) {
			if (empty($_POST['client_number']) OR 
				empty($_POST['quarter'])  OR 
				empty($_POST['monthtarget1'])  OR 
				empty($_POST['monthtarget2']) OR
				empty($_POST['daytarget1']) OR
				empty($_POST['daytarget2']) OR
				empty($_POST['yeartarget1']) OR
				empty($_POST['yeartarget2'])  ) {
				echo '<script>alert("Answer all the required fields!")</script>';
			} else {
				echo '<table class="table table-bordered">';
                echo "<thead>";
                  echo "<tr>";
                    echo "<th>"."Date"."</th>";
                    echo "<th>"."Type"."</th>";
                    echo "<th>"."Quarter"."</th>";
                  echo "</tr>";
                echo "</thead>";
                echo "<tbody>";

                $client_number = $_POST['client_number'];
				$quarter = $_POST['quarter'];
				$monthtarget1 = $_POST['monthtarget1'];
				$monthtarget2 = $_POST['monthtarget2'];
				$daytarget1 = $_POST['daytarget1'];
				$daytarget2 = $_POST['daytarget2'];
				$yeartarget1 = $_POST['yeartarget1'];
				$yeartarget2 = $_POST['yeartarget2'];

				//FOR SECOND QUARTER ONLY
                if ($monthtarget1 == 'January') {
                  $targetmonth = 1;
                } elseif ($monthtarget1 == 'February') {
                  $targetmonth = 2;
                } elseif ($monthtarget1 == 'March') {
                  $targetmonth = 3;
                } elseif ($monthtarget1 == 'April') {
                  $targetmonth = 4;
                } elseif ($monthtarget1 == 'May') {
                  $targetmonth = 5;
                } elseif ($monthtarget1 == 'June') {
                  $targetmonth = 6;
                } elseif ($monthtarget1 == 'July') {
                  $targetmonth = 7;
                } elseif ($monthtarget1 == 'August') {
                  $targetmonth = 8;
                } elseif ($monthtarget1 == 'September') {
                  $targetmonth = 9;
                } elseif ($monthtarget1 == 'Octorber') {
                  $targetmonth = 10;
                } elseif ($monthtarget1 == 'November') {
                  $targetmonth = 11;
                } elseif ($monthtarget1 == 'December') {
                  $targetmonth = 12;
                }


                $number = cal_days_in_month(CAL_GREGORIAN, $targetmonth, $yeartarget1);


				if ($quarter == '1') {
					for ($i= $daytarget1; $i <= $daytarget2; $i++) { 
						$querycalendar = mysqli_query($connection, "SELECT * FROM calendar WHERE month = '$monthtarget1' AND dateday = '$i' AND year = '$yeartarget1' ORDER BY dateday ASC");
						$show = mysqli_fetch_assoc($querycalendar);

						echo '<tr>';

	                      echo "<td>";
	                      	echo '<input class="form-control" type="hidden" name="'.$i.'client_number" value="'.$client_number.'">';
	                      	echo '<input class="form-control" type="hidden" name="'.$i.'cal_no" value="'.$show['cal_no'].'">';
	                        echo $show['month'] . ' ';
	                        echo $show['dateday'] . ' ';
	                        echo $show['year']. ' ';
	                      echo "</td>";

	                      echo "<td>";
	                        echo $show['type_of_day']. ' ';
	                      echo "</td>";

	                      echo "<td>";
	                      echo '<input class="form-control" type="hidden" name="'.$i.'quarter" value="'.$quarter.'">';
	                        echo $quarter. ' ';
	                      echo "</td>";


						echo '<tr>';
					}
					 			echo "</tbody>";  
              	echo "</table>"; 

              	echo '<div class="row">'; 
                echo '<div class="col text-center">';
                  echo '<button class="btn btn-success btn-lg" name="submit" type="submit">' . 'Add Cut-off' . '</button>';  
                echo '</div>';
             		echo '</div>';  
				} elseif ($quarter == '2' AND $monthtarget1 == $monthtarget2) {
					for ($i= $daytarget1; $i <= $daytarget2; $i++) { 
						$querycalendar = mysqli_query($connection, "SELECT * FROM calendar WHERE month = '$monthtarget1' AND dateday = '$i' AND year = '$yeartarget1' ORDER BY dateday ASC");
						$show = mysqli_fetch_assoc($querycalendar);

						echo '<tr>';

	                      echo "<td>";
	                      	echo '<input class="form-control" type="hidden" name="'.$i.'client_number" value="'.$client_number.'">';
	                      	echo '<input class="form-control" type="hidden" name="'.$i.'cal_no" value="'.$show['cal_no'].'">';
	                        echo $show['month'] . ' ';
	                        echo $show['dateday'] . ' ';
	                        echo $show['year']. ' ';
	                      echo "</td>";

	                      echo "<td>";
	                        echo $show['type_of_day']. ' ';
	                      echo "</td>";

	                      echo "<td>";
	                      echo '<input class="form-control" type="hidden" name="'.$i.'quarter" value="'.$quarter.'">';
	                        echo $quarter. ' ';
	                      echo "</td>";


						echo '<tr>';
					}
					 			echo "</tbody>";  
              	echo "</table>"; 

              	echo '<div class="row">'; 
                echo '<div class="col text-center">';
                  echo '<button class="btn btn-success btn-lg" name="submit" type="submit">' . 'Add Cut-off' . '</button>';  
                echo '</div>';
             		echo '</div>';
				} elseif ($quarter == '2') {
						//1st month
						for ($i= $daytarget1; $i <= $number; $i++) { 
							$querycalendar = mysqli_query($connection, "SELECT * FROM calendar WHERE month = '$monthtarget1' AND dateday = '$i' AND year = '$yeartarget1' ORDER BY dateday ASC");
							$show = mysqli_fetch_assoc($querycalendar);
							echo '<tr>';

	                      echo "<td>";
	                      	echo '<input class="form-control" type="hidden" name="'.$i.'client_number" value="'.$client_number.'">';
	                      	echo '<input class="form-control" type="hidden" name="'.$i.'cal_no" value="'.$show['cal_no'].'">';
	                        echo $show['month'] . ' ';
	                        echo $show['dateday'] . ' ';
	                        echo $show['year']. ' ';
	                      echo "</td>";

	                      echo "<td>";
	                        echo $show['type_of_day']. ' ';
	                      echo "</td>";

	                      echo "<td>";
	                      echo '<input class="form-control" type="hidden" name="'.$i.'quarter" value="'.$quarter.'">';
	                        echo $quarter. ' ';
	                      echo "</td>";


						echo '<tr>';
						}	
						//2nd month
						for ($d=1; $d <= $daytarget2 ; $d++) { 
							$querycalendar = mysqli_query($connection, "SELECT * FROM calendar WHERE month = '$monthtarget2' AND dateday = '$d' AND year = '$yeartarget1' ORDER BY dateday ASC");
							$show = mysqli_fetch_assoc($querycalendar);
								echo '<tr>';

	                      echo "<td>";
	                      	echo '<input class="form-control" type="hidden" name="'.$i.'client_number" value="'.$client_number.'">';
	                      	echo '<input class="form-control" type="hidden" name="'.$i.'cal_no" value="'.$show['cal_no'].'">';
	                        echo $show['month'] . ' ';
	                        echo $show['dateday'] . ' ';
	                        echo $show['year']. ' ';
	                      echo "</td>";

	                      echo "<td>";
	                        echo $show['type_of_day']. ' ';
	                      echo "</td>";

	                      echo "<td>";
	                      echo '<input class="form-control" type="hidden" name="'.$i.'quarter" value="'.$quarter.'">';
	                        echo $quarter. ' ';
	                      echo "</td>";


								echo '<tr>';
						}	
								echo "</tbody>";  
              	echo "</table>"; 

              	echo '<div class="row">'; 
                echo '<div class="col text-center">';
                  echo '<button class="btn btn-success btn-lg" name="submit" type="submit">' . 'Add Cut-off' . '</button>';  
                echo '</div>';
             		echo '</div>';
				}
			}
		}






	?>





</body>
</html>