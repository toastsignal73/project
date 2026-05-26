<?php 
require_once('dbconnection.php');

?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<title>Clients</title>
</head>
<body>
	<button2><a href="testclientinfo.php">Insert New Client<span class="la la-plus"></span></a></button2>     
        <table id="myTable" class="table table-hover table-bordered">
          <thead>
            <tr>
            <?php 
            $ses_sql = mysqli_query($connection, "SELECT * FROM client_info");
            $rows = mysqli_num_rows($ses_sql);
                echo "<td>Name</td>";
                echo "<td>Address</td>";
                echo "<td>Contact No.</td>";
                echo "<td>Email</td>";
                echo "<td>Client-Status</td>";
                echo "<td>Action</td>";
            ?>
            </tr>
          </thead>
          <tbody>
            <?php
            if ($rows!=0) {
               while ($row = mysqli_fetch_assoc($ses_sql)) {
                echo "<tr>";
                  echo "<td>" . $row['client_name'] . "</td>";
                  echo "<td>" . $row['client_address'] . "</td>";
                  echo "<td>" . $row['client_contact'] . "</td>";
                  echo "<td>" . $row['client_email'] . "</td>";
                  echo "<td>" . $row['client_status'] . "</td>";
                  echo '<td>'; 
                    echo '<button><a class="btn btn-success btn-sm mr-3 w-25" href="testclientedit.php?id='. $row['client_number'] .'" role="button">Edit</button></a>';
                    echo '<button><a class="btn btn-success btn-sm mr-3 w-25" href="testdetachmentlist.php?id='. $row['client_number'] .'" role="button">View Detachments</button></a>';
                    if ($row['client_status'] == 'active') {
                      echo '<button1><a class="btn btn-danger btn-sm mr-3 w-25" href=#.php?id='. $row['client_number'] .'" role="button">Make Inactive</button1></a>';
                    } elseif ($row['client_status'] == 'inactive') {
                      echo '<a class="btn btn-warning btn-sm mr-3 w-25" href="#.php?id='. $row['client_number'] .'" role="button">Make Active</a>';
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