<?php
include ('dbconnection.php');
include ('session.admin.php'); 
$getname = mysqli_query($connection, "SELECT * FROM admin_info WHERE id_number = '$login_session'");
$displayname = mysqli_fetch_assoc($getname);

  $id = $_GET['id'];
  $query = mysqli_query($connection,"SELECT * FROM client_info WHERE client_number = '$id'");
  $data = mysqli_fetch_array($query);

if (isset($_POST['insert_detachment'])) {
    if (empty($_POST['client_number']) OR empty($_POST['detachment_name'])) {
      echo '<script>alert("Fill the required rows in the table!")</script>';
    } else {

      $client_number = mysqli_real_escape_string($connection, $_POST['client_number']);
      $detachment_name = mysqli_real_escape_string($connection, $_POST['detachment_name']);
      $detachment_address = mysqli_real_escape_string($connection, $_POST['detachment_address']);
      $detachment_contact = mysqli_real_escape_string($connection, $_POST['detachment_contact']);
      $detachment_email = mysqli_real_escape_string($connection, $_POST['detachment_email']);
      

      $query = mysqli_query($connection, "SELECT * FROM detachment_info 
        WHERE client_number = '$client_number' AND 
        detachment_name = '$detachment_name' AND 
        detachment_address = '$detachment_address' AND 
        detachment_contact = '$detachment_contact' AND 
        detachment_email = '$detachment_email' ");

      $rows = mysqli_num_rows($query);


      if ($rows == 1) {
        echo '<script>alert("The Detachment is already exist!")</script>';
      } else {

        $insert = "INSERT INTO detachment_info (client_number, detachment_name, detachment_address, detachment_contact, detachment_email, detachment_status) 
        VALUES ('$client_number', '$detachment_name', '$detachment_address', '$detachment_contact', '$detachment_email', 'active')";

        if (mysqli_query($connection, $insert)) {
          //recent activity
              /*$time = date_default_timezone_set("Asia/Manila");
              $timetoday = date("h:i:sa");
              $datetoday = date("m/d/Y");

              $queryrecent = "INSERT INTO recent_activity_info (id_number, act_date, act_time, act_info) 
                VALUES ('$login_session', '$datetoday', '$timetoday', 'Added new Company into the database')";

              mysqli_query($connection, $queryrecent);*/
          echo '<script>alert("Successfully added into the database")</script>';
          //echo("<script>window.location = 'admin.list.company.php';</script>");
        } else {
          echo '<script>alert("Error adding into the database")</script>';
          //echo("<script>window.location = 'admin.add.company.php';</script>");
        }
      mysqli_close($connection);
      }
    }
  } 
?>


?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Add New Company</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <link rel="stylesheet"href="https://fonts.googleapis.com/css?family=Helvetica">
  <link rel="stylesheet" type="text/css" href="https://maxst.icons8.com/vue-static/landings/line-awesome/line-awesome/1.3.0/css/line-awesome.min.css">
    <link rel="stylesheet" href="css/admin.comp.css?v=<?php echo time();?>">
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
            <a href="admin.home.php" class="active"><span class="las la-igloo"></span><span>Dashboard</span></a>
          </h3>
          <h3>
            <a href=""><span class="las la-clipboard"></span><span>Manage</span></a>
          </h3>
          <li><a href ="admin.list.company.php"><span style="font-size: 17px;">Clients</span></a></li>
          <li><a href ="admin.list.employee.php"><span style="font-size: 17px;">Employee</span></a></li>
          <li><a href ="admin.list.holidays.php"><span style="font-size: 17px;">Calendar</span></a></li>
          <li><a href ="admin.add.detachment.cutoff.php"><span style="font-size: 17px;">Detachment Cut-off Date</span></a></li>
          
          <h3>
            <a href=""><span class="la la-wrench"></span><span>User Accounts</span></a>
          </h3>
          <li><a href ="admin.list.staff.php"><span style="font-size: 17px;">Staff</span></a></li>
          <li><a href ="admin.list.admin.php"><span style="font-size: 17px;">Admin</span></a></li>
          <li><a href ="admin.list.accounting.php"><span style="font-size: 17px;">Accounting</span></a></li>
          <li><a href ="admin.list.hr.php"><span style="font-size: 17px;">Human Resources</span></a></li>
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
            <small>Admin</small>
          </div>
        </div>
      </header>
      
<main>
    <div class="container">
    <h2>Add New Detachment for <?php echo $data['client_name']; ?></h2>
    <form method="POST">
        <table class="table table-hover">
          <thead>
          </thead>
          <tbody>
            <tr>
              <td>Client Name:
                <div class="form-group">
                  <p>
                    <select class="form-control" name="client_number">
                    <option value="">Select Client...</option>
                      <?php
                        $querypos = "SELECT * FROM client_info WHERE client_number = '$id' ORDER BY client_name ASC";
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
              </td>
            </tr> 
            <tr>
              <td>Branch:
                <div class="form-group">
                  <p><input class="form-control" type="text" name="detachment_name" placeholder=""></p>
                </div>
              </td>
            </tr>
            <tr>
              <td>Address:
                <div class="form-group">
                  <p><input class="form-control" type="text" name="detachment_address" placeholder=""></p>
                </div>
              </td>
            </tr>
            <tr>
              <td>Contact Number:
                <div class="form-group w-50">
                  <p><input class="form-control" type="number" name="detachment_contact" placeholder=""></p>
                </div>
              </td>
            </tr>
            <tr>
              <td>Email Address:
                <div class="form-group w-50">
                  <p><input class="form-control" type="email" name="detachment_email" ></p>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
        <div class="row">
        <div class="col text-center">
          <button class="btn btn-success btn-lg" name="insert_detachment"  type="submit">Add Detachment</button>
        </div>
      </div>
      </form>  
    </div>
</main>
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>