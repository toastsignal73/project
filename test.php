<?php
include("dbconnection.php");
$currentyear = date("Y");

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <title>Add Doctor Record</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <link rel="stylesheet"href="https://fonts.googleapis.com/css?family=Helvetica">  
</head>
<style>
* {
  box-sizing: border-box;
}

body {
  background-color: #f1f1f1;
}

#appointmentform {
  background-color: #ffffff;
  margin: 100px auto;
  font-family: Helvetica;
  padding: 40px;
  width: 70%;
  min-width: 300px;
}
/* Mark input boxes that gets an error on validation: */
input.invalid {
  background-color: #ffdddd;
}

/* Hide all steps by default: */
.tab {
  display: none;
}

button {
  background-color: #4CAF50;
  color: #ffffff;
  border: none;
  padding: 10px 20px;
  font-size: 17px;
  font-family: Helvetica;
  cursor: pointer;
}

button:hover {
  opacity: 0.8;
}

.row {

  	padding-top: 100px;
}

.pic {
	padding-bottom: 50px;
	padding-top: 25px;
}

h2 {
  padding-bottom: 50px;
}


body {
  padding-bottom: 100px;
}

.container {
  padding-top: 50px;
}

.table {
  background-color: white;
}

</style>
<body>

	<nav class="navbar navbar-expand-md bg-success navbar-dark">
    <a class="navbar-brand" href="Index.php">Angono Medics Hospital</a>
    <ul class="navbar-nav">
      <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle" href="#" id="navbardrop" data-toggle="dropdown">Patient</a>
      <div class="dropdown-menu">
        <a class="dropdown-item" href="Admin-Search-Patient-page.php">Patient Appointments</a>
        <a class="dropdown-item" href="Admin-Triage-Patient-page.php">Possible on COVID-19(Triage)</a>
      </div>
    </ul>
    <ul class="navbar-nav">
      <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle" href="#" id="navbardrop" data-toggle="dropdown">Doctor</a>
      <div class="dropdown-menu">
        <a class="dropdown-item" href="Admin-Search-Doctor-page.php">Search Doctor</a>
        <a class="dropdown-item active" href="Admin-Add-Doctor-page.php">Add Doctor</a>
      </div>
    </ul>
    <ul class="navbar-nav">
      <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle" href="#" id="navbardrop" data-toggle="dropdown">Staff</a>
      <div class="dropdown-menu">
        <a class="dropdown-item" href="Admin-Search-Staff-page.php">Search Staff</a>
        <a class="dropdown-item" href="Admin-Add-Staff-page.php">Add Staff</a>
      </div>
    </ul>
    <ul class="navbar-nav">
      <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle active" href="#" id="navbardrop" data-toggle="dropdown">Calendar</a>
      <div class="dropdown-menu">
        <a class="dropdown-item" href="Admin-Search-Date-page.php">Search Date</a>
        <a class="dropdown-item active" href="Admin-Add-Date-page.php">Add Date</a>
      </div>
    </ul>
      <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#collapsibleNavbar">
          <span class="navbar-toggler-icon"></span>
        </button>
    <div class="collapse navbar-collapse" id="collapsibleNavbar">
      <ul class="navbar-nav ml-auto">
          <li class="nav-item">
            <a class="nav-link" href="#">Profile</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="Admin-Logout.php">Logout</a>
          </li>
        </ul>
    </div>  
  </nav>
  <br>

  <div class="container">
    <h2>Search</h2>

    <form method="POST">
      <div class="input-group">
        <div class="form-group w-25">
          <p>
            <input class="form-control" type="date" name="date_end"> 
            </p>
        </div>
        <div class="form-group mx-2 w-25">          
          <p>
            <button class="btn btn-success btn-md" name="targets" type="submit">Search Date</button>
          </p>
        </div>   
    </form> 

    <form method="POST">
      <?php   
        if (isset($_POST['targets'])) {
          if (empty($_POST['date_end'])) {
            echo("<script>alert('Fill all the fields!.')</script>");
            } else { 
              $datetarget = $_POST['date_end'];
              $ses_sql = mysqli_query($connection, "SELECT * FROM employee_attendance_info INNER JOIN employee_info ON employee_attendance_info.id_number = employee_info.id_number WHERE employee_info.status = 'active' AND 
                      employee_attendance_info.date_end = '$datetarget'");
              $rows = mysqli_num_rows($ses_sql);
              
                if ($rows == 1) {
                  echo '<form method="POST">';
                    echo '<input type="text" class="form-control" id="myInput" onkeyup="myFunction()" placeholder="Search Name..">';
                  echo '</form>';
                  echo '<table id="myTable" class="table table-hover table-bordered">';
                  echo '<thead>';
                    echo '<tr>';      
                      echo "<td>ID</td>";
                      echo "<td>Employee name</td>";
                      echo "<td>Days Late</td>";
                      echo "<td>Days Absent</td>";
                      echo "<td>Days Present</td>";
                      echo "<td>Date</td>";
                      echo "<td>Action</td>";
                    echo '</tr>';
                  echo '</thead>';
                  echo '<tbody>';
                    if ($rows != 0) {
                      while ($row = mysqli_fetch_assoc($ses_sql)) {
                        echo "<tr>";
                          echo "<td>" . $row['id_number'] . "</td>";
                          echo "<td>" . $row['lastname'] . ", " . $row['firstname'] . "</td>";
                          echo "<td>" . $row['days_late'] . "</td>";
                          echo "<td>" . $row['days_absent'] . "</td>";
                          echo "<td>" . $row['days_present'] . "</td>";
                          echo "<td>" . $row['date_end'] . "</td>";
                          echo '<td>'; 
                            echo '<button><a class="btn btn-success btn-sm mr-3 w-25" href="#.php?id='. $row['id_number'] .'" role="button">Edit</button></a>';
                          echo '</td>';
                        echo "</tr>";
                      }
                    }
                    mysqli_close($connection);
                  echo '</tbody>';
                 echo '</table>'; 
                } else {
                  echo '<form method="POST">';
                    echo '<input type="text" class="form-control" id="myInput" onkeyup="myFunction()" placeholder="Search Name..">';
                  echo '</form>';
                  echo '<table id="myTable" class="table table-hover table-bordered">';
                  echo '<thead>';
                    echo '<tr>';      
                      echo "<td>ID</td>";
                      echo "<td>Employee name</td>";
                      echo "<td>Days Late</td>";
                      echo "<td>Days Absent</td>";
                      echo "<td>Days Present</td>";
                      echo "<td>Date</td>";
                      echo "<td>Action</td>";
                    echo '</tr>';
                  echo '</thead>';
                  echo '<tbody>';
                    echo '<tr>';
                      echo '<td colspan="7">' . 'no data'. '</td>';
                    echo '</tr>';
                  echo '</tbody>';
                 echo '</table>';
                }
            }             
        } else {
          echo '<form method="POST">';
            echo '<input type="text" class="form-control" id="myInput" onkeyup="myFunction()" placeholder="Search Name..">';
          echo '</form>';
          echo '<table id="myTable" class="table table-hover table-bordered">';
                  echo '<thead>';
                    echo '<tr>';
                    $ses_sql = mysqli_query($connection, "SELECT * FROM employee_attendance_info INNER JOIN employee_info ON employee_attendance_info.id_number = employee_info.id_number WHERE employee_info.status = 'active'");
                    $rows = mysqli_num_rows($ses_sql);
                      echo "<td>ID</td>";
                      echo "<td>Employee name</td>";
                      echo "<td>Days Late</td>";
                      echo "<td>Days Absent</td>";
                      echo "<td>Days Present</td>";
                      echo "<td>Date</td>";
                      echo "<td>Action</td>";
                    echo '</tr>';
                  echo '</thead>';
                  echo '<tbody>';
                    if ($rows != 0) {
                      while ($row = mysqli_fetch_assoc($ses_sql)) {
                        echo "<tr>";
                          echo "<td>" . $row['id_number'] . "</td>";
                          echo "<td>" . $row['lastname'] . ", " . $row['firstname'] . "</td>";
                          echo "<td>" . $row['days_late'] . "</td>";
                          echo "<td>" . $row['days_absent'] . "</td>";
                          echo "<td>" . $row['days_present'] . "</td>";
                          echo "<td>" . $row['date_end'] . "</td>";
                          echo '<td>'; 
                            echo '<button><a class="btn btn-success btn-sm mr-3 w-25" href="#.php?id='. $row['id_number'] .'" role="button">Edit</button></a>';
                          echo '</td>';
                        echo "</tr>";
                      }
                    }
                    mysqli_close($connection);
                  echo '</tbody>';
                 echo '</table>'; 
        }
            ?>
    </form>
  </div>

   <script>
  function myFunction() {
    // Declare variables
    var input, filter, table, tr, td, i, txtValue;
    input = document.getElementById("myInput");
    filter = input.value.toUpperCase();
    table = document.getElementById("myTable");
    tr = table.getElementsByTagName("tr");

    // Loop through all table rows, and hide those who don't match the search query
    for (i = 0; i < tr.length; i++) {
      td = tr[i].getElementsByTagName("td")[1];
      if (td) {
        txtValue = td.textContent || td.innerText;
        if (txtValue.toUpperCase().indexOf(filter) > -1) {
          tr[i].style.display = "";
        } else {
          tr[i].style.display = "none";
        }
      }
    }
  }
  </script>

	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  	<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
  	<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>


