<?php
include ('dbconnection.php');
include ('session.admin.php'); 
$getname = mysqli_query($connection, "SELECT * FROM admin_info WHERE id_number = '$login_session'");
$displayname = mysqli_fetch_assoc($getname);

if (isset($_POST['submit'])) {
  if (empty($_POST['id_number']) OR empty($_POST['password'])) {
    echo '<script>alert("Fill the required rows in the table!")</script>';
  } else {

    $id_number = mysqli_real_escape_string($connection, $_POST['id_number']);
    $password = mysqli_real_escape_string($connection, $_POST['password']);
    $company = mysqli_real_escape_string($connection, $_POST['company']);


    $query = mysqli_query($connection, "SELECT * FROM employee_info WHERE id_number = '$id_number'");
    $query1 = mysqli_query($connection, "SELECT * FROM company_staff_info WHERE id_number = '$id_number'");
    $query2 = mysqli_query($connection, "SELECT * FROM admin_info WHERE id_number = '$id_number'");
    $query3 = mysqli_query($connection, "SELECT * FROM emp_accounting_info WHERE id_number = '$id_number'");
    $query4 = mysqli_query($connection, "SELECT * FROM emp_hr_info WHERE id_number = '$id_number'");

    $rows = mysqli_num_rows($query);
    $rows1 = mysqli_num_rows($query1);
    $rows2 = mysqli_num_rows($query2);
    $rows3 = mysqli_num_rows($query3);
    $rows4 = mysqli_num_rows($query4);

    if ($rows == 1) {
      echo '<script>alert("The ID number is already existed in Employee Department!")</script>';
    } elseif ($rows1 == 1) {
        echo '<script>alert("The ID number is already existed in Staff Department!")</script>';
    } elseif ($rows2 == 1) {
        echo '<script>alert("The ID number is already existed in Admin Department!")</script>';
    } elseif ($rows3 == 1) {
        echo '<script>alert("The ID number is already existed in Accounting Department!")</script>';
    } elseif ($rows4 == 1) {
        echo '<script>alert("The ID number is already existed in Employee Department!")</script>';
    } else {

      $insert = "INSERT INTO company_staff_info (id_number, password, status, company) VALUES ('$id_number', '$password', 'active', '$company')";

      if (mysqli_query($connection, $insert)) {
        //recent activity
            $time = date_default_timezone_set("Asia/Manila");
            $timetoday = date("h:i:sa");
            $datetoday = date("m/d/Y");

            $queryrecent = "INSERT INTO recent_activity_info (id_number, act_date, act_time, act_info) 
              VALUES ('$login_session', '$datetoday', '$timetoday', 'Added new Staff into the database')";

            mysqli_query($connection, $queryrecent);
        echo '<script>alert("Successfully added into the database")</script>';
        echo("<script>window.location = 'admin.list.staff.php';</script>");
      } else {
        echo '<script>alert("Error adding into the database")</script>';
        echo("<script>window.location = 'admin.add.staff.php';</script>");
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
    <title>Add New Staff</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <link rel="stylesheet"href="https://fonts.googleapis.com/css?family=Helvetica">
   <link rel="stylesheet" type="text/css" href="https://maxst.icons8.com/vue-static/landings/line-awesome/line-awesome/1.3.0/css/line-awesome.min.css">
    <link rel="stylesheet" href="css/adminaddstaff.css?v=<?php echo time();?>">
</head>
<body><input type="checkbox" id ="nav-toggle">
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


    <main>
      <div class="main-content">
      <header>
        <h3>
          <label for="nav-toggle">
            <span class="las la-bars"></span> 
          Staff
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
      <h2>Add New Staff</h2>
      <form method="POST">
        <table class="table table-hover">
          <thead>
          </thead>
          <tbody>
            <tr>
              <td>ID Number:
                <div class="form-group w-25">
                  <p><input class="form-control" type="text" name="id_number" placeholder=""></p>
                </div>
              </td>
            </tr> 
            <tr>
              <td>Name:
                <div class="input-group">
                  <div class="form-group w-15">
                    <p><input class="form-control" type="text" name="lastname" placeholder="Last Name..." ></p>
                  </div>
                  <div class="form-group mx-2 w-15">
                    <p><input class="form-control" type="text" name="firstname" placeholder="First Name..." ></p>
                  </div>
                  <div class="form-group w-15">
                    <p><input class="form-control" type="text" name="middlename" placeholder="Middle Name..."></p>
                  </div>
                  <div class="form-group mx-2 w-15">
                    <p><input class="form-control" type="text" name="extension_name" placeholder="Extension Name..."></p>
                  </div>
                </div>
              </td>
              </td>
            </tr>
           
            </tr>
            <tr>
              <td>Password:
                <div class="form-group w-50">
                  <p><input class="form-control" type="password" name="password" ></p>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
        <div class="row">
        <div class="col text-center">
          <button class="btn btn-success btn-lg" name="submit"  type="submit">Add Record</button>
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