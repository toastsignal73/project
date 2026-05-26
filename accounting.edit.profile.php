<?php
include ('dbconnection.php');
include ('session.accounting.php'); 
$getname = mysqli_query($connection, "SELECT * FROM emp_accounting_info WHERE id_number = '$login_session'");
$displayname = mysqli_fetch_assoc($getname);

if (isset($_POST['submit'])) {
  if (empty($_POST['password'])) {
    echo '<script>alert("Fill the required rows in the table!")</script>';
  } else {

    $lastname = mysqli_real_escape_string($connection, $_POST['lastname']);
    $firstname = mysqli_real_escape_string($connection, $_POST['firstname']);
    $middlename = mysqli_real_escape_string($connection, $_POST['middlename']);
    $suffix = mysqli_real_escape_string($connection, $_POST['suffix']);
    $password = mysqli_real_escape_string($connection, $_POST['password']);

    $sql = mysqli_query($connection, "UPDATE emp_accounting_info SET lastname = '$lastname', firstname = '$firstname', middlename = '$middlename', suffix = '$suffix' WHERE id_number = '$login_session'");

    if (mysqli_query($connection, $sql)) {
      echo '<script>alert("Error adding into the database")</script>';
      echo '<script>window.location = "accounting.home.php";</script>';
      } else {   
        //recent activity
          $time = date_default_timezone_set("Asia/Manila");
          $timetoday = date("h:i:sa");
          $datetoday = date("m/d/Y");

          $queryrecent = "INSERT INTO recent_activity_info (id_number, act_date, act_time, act_info) VALUES ('$login_session', '$datetoday', '$timetoday', 'Edited my profile')";
          mysqli_query($connection, $queryrecent);
          echo '<script>alert("Successfully added into the database")</script>';
          echo '<script>window.location = "accounting.edit.profile.php";</script>';
      }
    mysqli_close($connection);
  }
}
?>

?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Edit profile</title>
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
            <a href="accounting.home.php" class="active"><span class="las la-igloo"></span><span>Dashboard</span></a>
          </h3>
          <h3>
            <a href=""><span class="las la-clipboard"></span><span>Reports</span></a>
          </h3>
          <li>
            <a href ="accounting.list.payroll.php"><span style="font-size: 17px;">Payroll</span></a>
          </li><li>
            <a href ="accounting.list.deductions.php"><span style="font-size: 17px;">Deductions</span></a>
          </li>
          
          <h3>
            <a href=""><span class="la la-wrench"></span><span>User Accounts</span></a>
          </h3>
          <li><a href ="accounting.edit.profile.php"><span style="font-size: 17px;">Edit Profile</span></a></li>
          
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
          My Profile
        </h3>

        <div class ="user-wrapper">
          <?php
            if ($displayname['image'] == 1) { 
              echo "<img src='img/".$displayname['image']."' width='40px' height='40p' alt=''>";
            } else {
              echo '<img src="img/emp_defaults/user.png" width="40px" height="40px" alt="">';
            }
          ?>
          <div>
            <h4><?php echo $displayname['firstname']; echo " ";;echo $displayname['lastname']; ?></h4>
            <small>Accounting</small>
          </div>
        </div>
      </header>

  <main>
    <div class="container">
      <h2>Edit profile</h2>
      <form method="POST" enctype="multipart/form-data">
        <input type="hidden" name="size" value="1000000">
        <table class="table table-hover">
          <thead>
          </thead>
          <tbody> 
            <tr>
              <td>ID Number:
                <div class="form-group w-50">
                  <p><input class="form-control" value="<?php echo $displayname['id_number']; ?>" disabled></p>
                </div>
              </td>
            </tr>
            <tr>
              <td>Name:
                <div class="input-group">
                  <div class="form-group w-15">
                    <p><input class="form-control" type="text" name="lastname" placeholder="Last Name..." value="<?php echo $displayname['lastname']; ?>" ></p>
                  </div>
                  <div class="form-group mx-2 w-15">
                    <p><input class="form-control" type="text" name="firstname" placeholder="First Name..." value="<?php echo $displayname['firstname']; ?>"></p>
                  </div>
                  <div class="form-group mx-2 w-15">
                    <p><input class="form-control" type="text" name="middlename" value="<?php echo $displayname['middlename']; ?>"></p>
                  </div>
                  <div class="form-group mx-2 w-15">
                    <p><input class="form-control" type="text" name="suffix" value="<?php echo $displayname['suffix']; ?>"></p>
                  </div>

              </td>
            </tr>
            <tr>
              <td>Password:
                <div class="form-group w-50">
                  <p><input class="form-control" type="password" name="password" value="<?php echo $displayname['password']; ?>"></p>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
        <div class="row">
        <div class="col text-center">
          <button class="btn btn-success btn-lg" name="submit"  type="submit">Update Profile</button>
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