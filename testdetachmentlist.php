<?php 
require_once('dbconnection.php');
	$id = $_GET['id'];
  $query = mysqli_query($connection,"SELECT * FROM detachment_info WHERE client_number = '$id'");
  $data = mysqli_fetch_array($query);
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<title>Detachment Branches</title>
</head>
<body>
	<button2>
		<?php
		echo '<button><a class="btn btn-success btn-sm mr-3 w-25" href="testdetachmentinfo.php?id='.$id.'" role="button">Insert New Detachment</button></a>'; 
		?>
	</button2>     
        <table id="myTable" class="table table-hover table-bordered">
          <thead>
            <tr>
            <?php 
            $ses_sql = mysqli_query($connection, "SELECT * FROM detachment_info WHERE client_number = '$id'");
            $rows = mysqli_num_rows($ses_sql);
                echo "<td>Name</td>";
                echo "<td>Address</td>";
                echo "<td>Contact No.</td>";
                echo "<td>Email</td>";
                echo "<td>Detachment-Status</td>";
                echo "<td>Action</td>";
            ?>
            </tr>
          </thead>
          <tbody>
            <?php
            if ($rows!=0) {
               while ($row = mysqli_fetch_assoc($ses_sql)) {
                echo "<tr>";
                  echo "<td>" . $row['detachment_name'] . "</td>";
                  echo "<td>" . $row['detachment_address'] . "</td>";
                  echo "<td>" . $row['detachment_contact'] . "</td>";
                  echo "<td>" . $row['detachment_email'] . "</td>";
                  echo "<td>" . $row['detachment_status'] . "</td>";
                  echo '<td>'; 
                    echo '<button><a class="btn btn-success btn-sm mr-3 w-25" href="testdetachmentedit.php?id='. $row['detachment_number'] .'" role="button">Edit</button></a>';
                    if ($row['detachment_status'] == 'active') {
                      echo '<button1><a class="btn btn-danger btn-sm mr-3 w-25" href=#.php?id='. $row['detachment_number'] .'" role="button">Make Inactive</button1></a>';
                    } elseif ($row['detachment_status'] == 'inactive') {
                      echo '<a class="btn btn-warning btn-sm mr-3 w-25" href="#.php?id='. $row['detachment_number'] .'" role="button">Make Active</a>';
                    }
                  echo '</td>';
                echo "</tr>";
               }
             } 
            mysqli_close($connection);
            ?>               
          </tbody>
        </table> 

</body>
</html>