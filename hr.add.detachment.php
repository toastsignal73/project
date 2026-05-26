<?php
include ('dbconnection.php');
include ('session.hr.php'); 
$getname = mysqli_query($connection, "SELECT * FROM emp_hr_info WHERE id_number = '$login_session'");
$displayname = mysqli_fetch_assoc($getname);

if (isset($_POST['submit'])) {
  if (empty($_POST['client_number']) AND empty($_POST['detachment_number'])) {
    echo '<script>alert("Fill the required rows in the table!")</script>';
  } else {

    $id_number = mysqli_real_escape_string($connection, $_POST['id_number']);
    $client_number = mysqli_real_escape_string($connection, $_POST['client_number']);
    $detachment_number = mysqli_real_escape_string($connection, $_POST['detachment_number']);
    $date_start = mysqli_real_escape_string($connection, $_POST['date_start']);
    $date_end = mysqli_real_escape_string($connection, $_POST['date_end']);
    $status = mysqli_real_escape_string($connection, 'active');

    $query = mysqli_query($connection, "SELECT * FROM employee_detachment_info WHERE id_number = '$id_number' 
      AND client_number = '$client_number' AND detachment_number = '$detachment_number' AND status = '$status'");
    $query1 = mysqli_query($connection, "SELECT * FROM employee_detachment_info WHERE id_number = '$id_number' 
      AND status = '$status'");

    $rows = mysqli_num_rows($query);
    $rows1 = mysqli_num_rows($query1);


    if ($rows == 1) {
      echo '<script>alert("This Detachment is active to the Employee!")</script>';
    } elseif ($rows1 == 1) {
      echo '<script>alert("The Employee has an active detachment")</script>';
    } else {

      $insert = "INSERT INTO employee_detachment_info (
      id_number, 
      client_number,
      detachment_number,
      date_start,
      date_end, 
      status  
      ) 
      VALUES (
      '$id_number', 
      '$client_number',
      '$detachment_number',
      '$date_start',
      '$date_end',
      '$status'
      )";

      if (mysqli_query($connection, $insert)) {
        //recent activity
            $time = date_default_timezone_set("Asia/Manila");
            $timetoday = date("h:i:sa");
            $datetoday = date("m/d/Y");

            $queryrecent = "INSERT INTO recent_activity_info (id_number, act_date, act_time, act_info) 
              VALUES ('$login_session', '$datetoday', '$timetoday', 'Added Detachment into the Employee')";

            mysqli_query($connection, $queryrecent);
        echo '<script>alert("Successfully added into the database")</script>';
        //echo("<script>window.location = 'hr.list.detachment.php';</script>");
      } else {
        echo '<script>alert("Error adding into the database")</script>';
        //echo("<script>window.location = 'hr.add.detachment.php';</script>");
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
	<title>Add New Position</title>
	<meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <link rel="stylesheet"href="https://fonts.googleapis.com/css?family=Helvetica">
  <link rel="stylesheet" type="text/css" href="https://maxst.icons8.com/vue-static/landings/line-awesome/line-awesome/1.3.0/css/line-awesome.min.css">
    <link rel="stylesheet" href="css/admin.add.hr.css?v=<?php echo time();?>">
</head>
<body>
  <input type="checkbox" id ="nav-toggle">
    <div class="sidebar">
      <div class="sidebar-brand">
        <h2><span class="lab la-accusoft"> Emp Security Agency</span></h2>

      </div>
      <div class ="sidebar-menu">
        <ul>
          <h3>
            <a href="hr.home.php" class="active"><span class="las la-igloo"></span><span>Dashboard</span></a>
          </h3>
          <h3>
            <a href=""><span class="las la-clipboard"></span><span>Manage</span></a>
          </h3>
          <li><a href ="hr.employee.list.php"><span style="font-size: 17px;">Security Personnel</span></a></li>
          <li><a href ="hr.list.detachment.php"><span style="font-size: 17px;">Detachment</span></a></li>
          <li><a href ="hr.position.list.php"><span style="font-size: 17px;">Position</span></a></li>
          <li><a href ="hr.list.salary.increase.php"><span style="font-size: 17px;">Salary Increase</span></a></li>
          <h3>
            <a href=""><span class="la la-wrench"></span><span>Reports</span></a>
          </h3>
          <li><a href ="hr.view.attendance.php"><span style="font-size: 17px;">View Attendance</span></a></li>
          <h3>
            <a href=""><span class="la la-wrench"></span><span>User Accounts</span></a>
          </h3>
          <li><a href ="hr.edit.profile.php"><span style="font-size: 17px;">Edit Profile</span></a></li>
          <h3>
            <a href="logout.php"><span class="las la-user-circle"></span><span>Logout</span></a>
          </h3>
        </ul>
      </div>
    </div>
    <div class="main-content">
      <header>
        <h3>
          <label for="nav-toggle">
            <span class="las la-bars"></span> 
          Detachment
        </h3>

        <div class ="user-wrapper">
          <?php
            if ($displayname['image'] == 1) { 
              echo "<img src='images/".$displayname['image']."' width='40px' height='40p' alt=''>";
            } else {
              echo '<img src="img/emp_defaults/user.png" width="40px" height="40px" alt="">';
            }
          ?>
          <div>
            <h4><?php echo $displayname['firstname']; echo " ";;echo $displayname['lastname']; ?></h4>
            <small>Human Resources</small>
          </div>
        </div>
      </header>


<main>

	<div class="container">
    <!-- Button to Open the Modal -->
    <div class="button-wrapper">
    

      </div>

    <!-- The Modal -->
    <div class="modal" id="myModal">
      <div class="modal-dialog">
        <div class="modal-content">

          <!-- Modal Header -->
          <div class="modal-header">
            <h4 class="modal-title">Import CSV file</h4>
            <button type="button" class="close" data-dismiss="modal">&times;</button>
          </div>

          <!-- Modal body -->
          <div class="modal-body">
            Attach here 
          </div>

          <!-- Modal footer -->
          <div class="modal-footer">
            <button type="submit" class="btn btn-success">Upload</button>
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
          </div>

        </div>
      </div>
    </div> 

    <form method="POST">
        <div class="form-group mx-2 w-25">          
          <p>                  
            <input class="form-control" type="text" name="id_number_target" placeholder="Enter Employee ID Number"> 
            <button class="btn btn-success btn-md" name="target_employee" type="submit">Preview Employee</button>
            <br>
            <br>
           </p>
        </div> 
    </form>

    <h2>Add Employee Detachment</h2>
    <div class="container">  
      <form method="POST">
        <table class="table table-hover">
          <thead>
          </thead>
          <tbody>
            <?php
            if (isset($_POST['target_employee'])) {
              if (empty($_POST['id_number_target'])) {
                echo '<tr>';
                    echo '<td>'; 
                      echo '<div class="form-group w-25">'; 
                        echo 'Please enter Employee ID';
                      echo '</div>';
                    echo '</td>';
                  echo '<tr>';
              } else {
                $emplo_id = $_POST['id_number_target'];
                $id_number_pre = mysqli_real_escape_string($connection, $emplo_id);
                $search_this = mysqli_query($connection,"SELECT * FROM employee_info WHERE id_number = '$emplo_id'");
                $check_this = mysqli_num_rows($search_this);
                $display = mysqli_fetch_assoc($search_this);
                
                if ($check_this == 1) {
                  echo '<tr>';
                    echo '<td>'. 'Employee ID:'; 
                      echo '<div class="form-group w-25">'; 
                        echo '<input class="form-control" type="hidden" name="id_number" value="'.$display['id_number'].'">';
                        echo $display['id_number'];
                      echo '</div>';
                    echo '</td>';
                  echo '<tr>';

                  echo '<tr>';
                    echo '<td>'. 'Employee Name:'; 
                      echo '<div class="form-group w-25">'; 
                        echo $display['lastname'] . ', '. $display['firstname'];
                      echo '</div>';
                    echo '</td>';
                  echo '<tr>';

                  echo '<tr>';
                    echo '<td>'. 'Detachment:';
                      echo '<div class="form-group">';
                        echo '<p>';
                          echo '<select class="form-control" id="client" name="client_number" onchange="FetchDetachment(this.value)">';
                            echo '<option>'. 'Select Client...' . '</option>';
                            $querydetach = "SELECT * FROM client_info ORDER BY client_name ASC";
                            $resultdetach = mysqli_query($connection, $querydetach);
                            if (mysqli_num_rows($resultdetach) > 0) {
                              while ($row = mysqli_fetch_assoc($resultdetach)) {
                                echo '<option value='.$row['client_number'].'>'.$row['client_name'].'</option>';
                              }
                            }
                          echo '</select>';
                        echo '</p>';
                      echo '</div>';
                    echo '</td>';
                  echo '<tr>';

                  echo '<tr>';
                    echo '<td>'. 'Detachment:';
                      echo '<div class="form-group">';
                        echo '<p>';
                          echo '<select class="form-control" id="detachment" name="detachment_number">';
                            echo '<option>'. 'Select Detachment...' . '</option>';
                          echo '</select>';
                        echo '</p>';
                      echo '</div>';
                    echo '</td>';
                  echo '<tr>';

                  echo '';

                  echo '<tr>';
                    echo '<td>' . 'Start:';
                      echo '<div class="form-group w-25">';
                        echo '<p>' . '<input class="form-control" type="date" name="date_start">'. '</p>';
                      echo '</div>';
                    echo '</td>';
                  echo '</tr>';
                  
                  echo '<tr>';
                    echo '<td>' . 'End:';
                      echo '<div class="form-group w-25">';
                        echo '<p>' . '<input class="form-control" type="date" name="date_end">' . '</p>';
                      echo '</div>';
                    echo '</td>';
                  echo '</tr>'; 

                  echo '<tr>';
                    echo '<td>';
                      echo '<div class="row">';
                        echo '<div class="col text-center">';
                          echo '<button class="btn btn-success btn-md" name="submit"  type="submit">'.'Add Record'.'</button>';
                        echo '</div>';
                      echo '</div>';
                    echo '</td>';
                  echo '</tr>';

                } elseif ($check_this == 0) {
                  echo '<tr>';
                    echo '<td>'; 
                      echo '<div class="form-group w-25">'; 
                        echo 'Employee doesnt exist!';
                      echo '</div>';
                    echo '</td>';
                  echo '<tr>';
                } 
              }
            }
            ?>
  

            
          </tbody>
        </table>
      </form>       
    </div>
  </main>
    

  <script type="text/javascript">
    function FetchDetachment(id){
      $('#detachment').html('');
      $.ajax({
        type:'post',
        url: 'hr.add.detachment.ajax.php',
        data : { client_number : id},
        success : function(data){
           $('#detachment').html(data);
        }

      })
    }
  </script>
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>