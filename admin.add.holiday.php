<?php
include ('dbconnection.php');
include ('session.admin.php');
$currentyear = date("Y"); 
$getname = mysqli_query($connection, "SELECT * FROM admin_info WHERE id_number = '$login_session'");
$displayname = mysqli_fetch_assoc($getname);

if (isset($_POST['submit'])) {
    $count = mysqli_real_escape_string($connection, $_POST['end']);
    for ($i=1; $i <= $count ; $i++) { 
      if (empty($_POST[''.$i.'month']) OR empty($_POST[''.$i.'dateday']) OR empty($_POST[''.$i.'year']) OR empty($_POST[''.$i.'sched_day']) OR empty($_POST[''.$i.'type_of_day'])) {
        echo '<script>alert("Fill the required rows in the table!")</script>';
      } else {
        $month = mysqli_real_escape_string($connection, $_POST[$i.'month']);
        $dateday = mysqli_real_escape_string($connection, $_POST[$i.'dateday']);
        $year = mysqli_real_escape_string($connection, $_POST[$i.'year']);
        $sched_day = mysqli_real_escape_string($connection, $_POST[$i.'sched_day']);
        $type_of_day = mysqli_real_escape_string($connection, $_POST[$i.'type_of_day']);

        $query = mysqli_query($connection, "SELECT * FROM calendar WHERE month = '$month' AND dateday = '$dateday' AND year = '$year'");
        $rows = mysqli_num_rows($query);
      }
    }
      if ($rows == 1) {
          echo '<script>alert("The Calendar you selected is already existed")</script>';
        } else {
          $counts = mysqli_real_escape_string($connection, $_POST['end']);
          for ($i=1; $i <= $counts ; $i++) { 
            $month1 = mysqli_real_escape_string($connection, $_POST[$i.'month']);
            $dateday1 = mysqli_real_escape_string($connection, $_POST[$i.'dateday']);
            $year1 = mysqli_real_escape_string($connection, $_POST[$i.'year']);
            $sched_day1 = mysqli_real_escape_string($connection, $_POST[$i.'sched_day']);
            $type_of_day1 = mysqli_real_escape_string($connection, $_POST[$i.'type_of_day']);
            
            $insertc = "INSERT INTO calendar (month, dateday, year, sched_day, type_of_day) VALUES ('$month1', '$dateday1', '$year1', '$sched_day1', '$type_of_day1')";
            
            mysqli_query($connection, $insertc);
          }
          echo '<script>alert("Successfuly inserted the Calendar.")</script>';
          mysqli_close($connection);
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
          Calendar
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
    <h2>Add Calendar</h2>

    <form method="POST">
        <div class="input-group">
          <div class="form-group w-25">
            <p>
              <select class="form-control" name="monthtarget">
                <option value="">Select Month</option>
                <option value="1">January</option>
                <option value="2">February</option>
                <option value="3">March</option>
                <option value="4">April</option>
                <option value="5">May</option>
                <option value="6">June</option>
                <option value="7">July</option>
                <option value="8">August</option>
                <option value="9">September</option>
                <option value="10">October</option>
                <option value="11">November</option>
                <option value="12">December</option>
              </select>
            </p>
          </div>
          <div class="form-group  mx-2 w-25">          
            <p>
              <input type="number" class="form-control" onfocus="this.value=''" value="<?php echo $currentyear; ?>" name="yeartarget" placeholder="Year...">
            </p>
          </div>
          <div class="form-group mx-2 w-25">          
            <p>
              <button class="btn btn-success btn-md" name="targets" type="submit">Generate Calendar</button>
            </p>
          </div>   
      </form> 

    <form method="POST">
      <?php   
        if (isset($_POST['targets'])) {
          if (empty($_POST['monthtarget']) OR empty($_POST['yeartarget'])) {
            echo("<script>alert('Select Month and Year!')</script>");
            } else {
              echo '<table class="table table-bordered">';
                echo "<thead>";
                  echo "<tr>";
                    echo "<th>"."Month"."</th>";
                    echo "<th>"."Date"."</th>";
                    echo "<th>"."Year"."</th>";
                    echo "<th>"."Day"."</th>";
                    echo "<th>"."Type"."</th>";
                  echo "</tr>";
                echo "</thead>";
                echo "<tbody>";
                  $monthtarget = $_POST['monthtarget'];
                  $yeartarget = $_POST['yeartarget'];

                  $limit = cal_days_in_month(CAL_GREGORIAN,$monthtarget,$yeartarget);   
                   
                  echo  "<input class='form-control' type='hidden' readonly name='end' value='".$limit."'>";

                  for ($i=1; $i <= $limit; $i++) { 
                    $dayname = date("l", mktime(0,0,0,$monthtarget,$i,$yeartarget));
                    echo "<tr>";  

                    //JANUARY LOOP
                    if ($monthtarget == "1") {
                      //MONTH
                      echo "<td>";
                        echo "<input class='form-control' type='hidden' readonly name='".$i."month' value='January'>"; 
                        echo "January";
                      echo "</td>";
                      //DATE
                      echo "<td>"; 
                        echo "<input class='form-control' type='hidden' value='$i' readonly name='".$i."dateday'>";
                        echo $i;
                      echo "</td>";
                      //YEAR
                      echo "<td>";
                        echo "<input class='form-control' type='hidden'  readonly name='".$i."year' value='".$yeartarget."'>";
                        echo $yeartarget;
                      echo "</td>";
                      //DAY NAME
                      echo "<td>";
                        echo "<input class='form-control' type='hidden'  readonly name='".$i."sched_day' value='".$dayname."'>"; 
                        echo $dayname; 
                      echo "</td>";
                      //NORMAL, REGULAR, SPECIAL DAY
                      echo "<td>";
                        echo "<select class='form-control' name='".$i."type_of_day'>"; 
                          echo "<option value='normal_day'>Normal</option>";
                          echo "<option value='regular_holiday'>Regular Holiday</option>";
                          echo "<option value='special_holiday'>Special Holiday</option>";
                        echo "</select>";
                      echo "</td>";

                    //FEBRUARY LOOP
                    } elseif ($monthtarget == "2") {
                      //MONTH
                      echo "<td>";
                        echo "<input class='form-control' type='hidden' readonly name='".$i."month' value='February'>";
                        echo 'February'; 
                      echo "</td>";
                      //DATE
                      echo "<td>"; 
                        echo "<input class='form-control' type='hidden' value='$i' readonly name='".$i."dateday'>"; 
                        echo $i;
                      echo "</td>";
                      //YEAR
                      echo "<td>";
                        echo "<input class='form-control' type='hidden'  readonly name='".$i."year' value='".$yeartarget."'>";
                        echo $yeartarget;
                      echo "</td>";
                      //DAY NAME
                      echo "<td>";
                        echo "<input class='form-control' type='hidden'  readonly name='".$i."sched_day' value='".$dayname."'>"; 
                        echo $dayname;
                      echo "</td>";
                      //NORMAL, REGULAR, SPECIAL DAY
                      echo "<td>";
                        echo "<select class='form-control' name='".$i."type_of_day'>"; 
                          echo "<option value='normal_day'>Normal</option>";
                          echo "<option value='regular_holiday'>Regular Holiday</option>";
                          echo "<option value='special_holiday'>Special Holiday</option>";
                        echo "</select>";
                      echo "</td>";

                    //MARCH LOOP
                    } elseif ($monthtarget == "3") {
                      //MONTH
                      echo "<td>";
                        echo "<input class='form-control' type='hidden' readonly name='".$i."month' value='March'>"; 
                        echo 'March';
                      echo "</td>";
                      //DATE
                      echo "<td>"; 
                        echo "<input class='form-control' type='hidden' value='$i' readonly name='".$i."dateday'>"; 
                        echo $i;
                      echo "</td>";
                      //YEAR
                      echo "<td>";
                        echo "<input class='form-control' type='hidden'  readonly name='".$i."year' value='".$yeartarget."'>";
                        echo $yeartarget;
                      echo "</td>";
                      //DAY NAME
                      echo "<td>";
                        echo "<input class='form-control' type='hidden'  readonly name='".$i."sched_day' value='".$dayname."'>"; 
                        echo $dayname;
                      echo "</td>";
                      //NORMAL, REGULAR, SPECIAL DAY
                      echo "<td>";
                        echo "<select class='form-control' name='".$i."type_of_day'>"; 
                          echo "<option value='normal_day'>Normal</option>";
                          echo "<option value='regular_holiday'>Regular Holiday</option>";
                          echo "<option value='special_holiday'>Special Holiday</option>";
                        echo "</select>";
                      echo "</td>";

                    //APRIL LOOP
                    } elseif ($monthtarget == "4") {
                      //MONTH
                      echo "<td>";
                        echo "<input class='form-control' type='hidden' readonly name='".$i."month' value='April'>"; 
                        echo 'April';
                      echo "</td>";
                      //DATE
                      echo "<td>"; 
                        echo "<input class='form-control' type='hidden' value='$i' readonly name='".$i."dateday'>"; 
                        echo $i;
                      echo "</td>";
                      //YEAR
                      echo "<td>";
                        echo "<input class='form-control' type='hidden'  readonly name='".$i."year' value='".$yeartarget."'>";
                        echo $yeartarget;
                      echo "</td>";
                      //DAY NAME
                      echo "<td>";
                        echo "<input class='form-control' type='hidden'  readonly name='".$i."sched_day' value='".$dayname."'>"; 
                        echo $dayname;
                      echo "</td>";
                      //NORMAL, REGULAR, SPECIAL DAY
                      echo "<td>";
                        echo "<select class='form-control' name='".$i."type_of_day'>"; 
                          echo "<option value='normal_day'>Normal</option>";
                          echo "<option value='regular_holiday'>Regular Holiday</option>";
                          echo "<option value='special_holiday'>Special Holiday</option>";
                        echo "</select>";
                      echo "</td>";

                    //MAY LOOP
                    } elseif ($monthtarget == "5") {
                      //MONTH
                      echo "<td>";
                        echo "<input class='form-control' type='hidden' readonly name='".$i."month' value='May'>"; 
                        echo 'May';
                      echo "</td>";
                      //DATE
                      echo "<td>"; 
                        echo "<input class='form-control' type='hidden' value='$i' readonly name='".$i."dateday'>"; 
                        echo $i;
                      echo "</td>";
                      //YEAR
                      echo "<td>";
                        echo "<input class='form-control' type='hidden'  readonly name='".$i."year' value='".$yeartarget."'>";
                        echo $yeartarget;
                      echo "</td>";
                      //DAY NAME
                      echo "<td>";
                        echo "<input class='form-control' type='hidden'  readonly name='".$i."sched_day' value='".$dayname."'>"; 
                        echo $dayname;
                      echo "</td>";
                      //NORMAL, REGULAR, SPECIAL DAY
                      echo "<td>";
                        echo "<select class='form-control' name='".$i."type_of_day'>"; 
                          echo "<option value='normal_day'>Normal</option>";
                          echo "<option value='regular_holiday'>Regular Holiday</option>";
                          echo "<option value='special_holiday'>Special Holiday</option>";
                        echo "</select>";
                      echo "</td>";

                    //JUNE LOOP
                    } elseif ($monthtarget == "6") {
                      //MONTH
                      echo "<td>";
                        echo "<input class='form-control' type='hidden' readonly name='".$i."month' value='June'>";
                        echo 'June'; 
                      echo "</td>";
                      //DATE
                      echo "<td>"; 
                        echo "<input class='form-control' type='hidden' value='$i' readonly name='".$i."dateday'>"; 
                        echo $i;
                      echo "</td>";
                      //YEAR
                      echo "<td>";
                        echo "<input class='form-control' type='hidden'  readonly name='".$i."year' value='".$yeartarget."'>";
                        $yeartarget;
                      echo "</td>";
                      //DAY NAME
                      echo "<td>";
                        echo "<input class='form-control' type='hidden'  readonly name='".$i."sched_day' value='".$dayname."'>"; 
                        echo $dayname;
                      echo "</td>";
                      //NORMAL, REGULAR, SPECIAL DAY
                      echo "<td>";
                        echo "<select class='form-control' name='".$i."type_of_day'>"; 
                          echo "<option value='normal_day'>Normal</option>";
                          echo "<option value='regular_holiday'>Regular Holiday</option>";
                          echo "<option value='special_holiday'>Special Holiday</option>";
                        echo "</select>";
                      echo "</td>";

                    //JULY LOOP
                    } elseif ($monthtarget == "7") {
                      //MONTH
                      echo "<td>";
                        echo "<input class='form-control' type='hidden' readonly name='".$i."month' value='July'>";
                        echo 'July'; 
                      echo "</td>";
                      //DATE
                      echo "<td>"; 
                        echo "<input class='form-control' type='hidden' value='$i' readonly name='".$i."dateday'>"; 
                        echo $i;
                      echo "</td>";
                      //YEAR
                      echo "<td>";
                        echo "<input class='form-control' type='hidden'  readonly name='".$i."year' value='".$yeartarget."'>";
                        echo $yeartarget;
                      echo "</td>";
                      //DAY NAME
                      echo "<td>";
                        echo "<input class='form-control' type='hidden'  readonly name='".$i."sched_day' value='".$dayname."'>"; 
                        echo $dayname;
                      echo "</td>";
                      //NORMAL, REGULAR, SPECIAL DAY
                      echo "<td>";
                        echo "<select class='form-control' name='".$i."type_of_day'>"; 
                          echo "<option value='normal_day'>Normal</option>";
                          echo "<option value='regular_holiday'>Regular Holiday</option>";
                          echo "<option value='special_holiday'>Special Holiday</option>";
                        echo "</select>";
                      echo "</td>";

                    //AUGUST LOOP
                    } elseif ($monthtarget == "8") {
                      //MONTH
                      echo "<td>";
                        echo "<input class='form-control' type='hidden' readonly name='".$i."month' value='August'>"; 
                        echo 'August';
                      echo "</td>";
                      //DATE
                      echo "<td>"; 
                        echo "<input class='form-control' type='hidden' value='$i' readonly name='".$i."dateday'>"; 
                        echo $i;
                      echo "</td>";
                      //YEAR
                      echo "<td>";
                        echo "<input class='form-control' type='hidden'  readonly name='".$i."year' value='".$yeartarget."'>";
                        echo $yeartarget;
                      echo "</td>";
                      //DAY NAME
                      echo "<td>";
                        echo "<input class='form-control' type='hidden'  readonly name='".$i."sched_day' value='".$dayname."'>";
                        echo $dayname; 
                      echo "</td>";
                      //NORMAL, REGULAR, SPECIAL DAY
                      echo "<td>";
                        echo "<select class='form-control' name='".$i."type_of_day'>"; 
                          echo "<option value='normal_day'>Normal</option>";
                          echo "<option value='regular_holiday'>Regular Holiday</option>";
                          echo "<option value='special_holiday'>Special Holiday</option>";
                        echo "</select>";
                      echo "</td>";

                    //SEPTEMBER LOOP
                    } elseif ($monthtarget == "9") {
                      //MONTH
                      echo "<td>";
                        echo "<input class='form-control' type='hidden' readonly name='".$i."month' value='September'>"; 
                        echo 'September'; 
                      echo "</td>";
                      //DATE
                      echo "<td>"; 
                        echo "<input class='form-control' type='hidden' value='$i' readonly name='".$i."dateday'>"; 
                        echo $i; 
                      echo "</td>";
                      //YEAR
                      echo "<td>";
                        echo "<input class='form-control' type='hidden'  readonly name='".$i."year' value='".$yeartarget."'>";
                        echo $yeartarget; 
                      echo "</td>";
                      //DAY NAME
                      echo "<td>";
                        echo "<input class='form-control' type='hidden'  readonly name='".$i."sched_day' value='".$dayname."'>"; 
                        echo $dayname; 
                      echo "</td>";
                      //NORMAL, REGULAR, SPECIAL DAY
                      echo "<td>";
                        echo "<select class='form-control' name='".$i."type_of_day'>"; 
                          echo "<option value='normal_day'>Normal</option>";
                          echo "<option value='regular_holiday'>Regular Holiday</option>";
                          echo "<option value='special_holiday'>Special Holiday</option>";
                        echo "</select>";
                      echo "</td>";

                    //OCTOBER LOOP
                    } elseif ($monthtarget == "10") {
                      //MONTH
                      echo "<td>";
                        echo "<input class='form-control' type='hidden' readonly name='".$i."month' value='October'>"; 
                        echo 'Octorber'; 
                      echo "</td>";
                      //DATE
                      echo "<td>"; 
                        echo "<input class='form-control' type='hidden' value='$i' readonly name='".$i."dateday'>";
                        echo $i;  
                      echo "</td>";
                      //YEAR
                      echo "<td>";
                        echo "<input class='form-control' type='hidden'  readonly name='".$i."year' value='".$yeartarget."'>";
                        echo $yeartarget; 
                      echo "</td>";
                      //DAY NAME
                      echo "<td>";
                        echo "<input class='form-control' type='hidden'  readonly name='".$i."sched_day' value='".$dayname."'>"; 
                        echo $dayname; 
                      echo "</td>";
                      //NORMAL, REGULAR, SPECIAL DAY
                      echo "<td>";
                        echo "<select class='form-control' name='".$i."type_of_day'>"; 
                          echo "<option value='normal_day'>Normal</option>";
                          echo "<option value='regular_holiday'>Regular Holiday</option>";
                          echo "<option value='special_holiday'>Special Holiday</option>";
                        echo "</select>";
                      echo "</td>";

                    //NOVEMBER LOOP
                    } elseif ($monthtarget == "11") {
                      //MONTH
                      echo "<td>";
                        echo "<input class='form-control' type='hidden' readonly name='".$i."month' value='November'>"; 
                        echo 'November'; 
                      echo "</td>";
                      //DATE
                      echo "<td>"; 
                        echo "<input class='form-control' type='hidden' value='$i' readonly name='".$i."dateday'>"; 
                        echo $i; 
                      echo "</td>";
                      //YEAR
                      echo "<td>";
                        echo "<input class='form-control' type='hidden'  readonly name='".$i."year' value='".$yeartarget."'>";
                        echo $yeartarget; 
                      echo "</td>";
                      //DAY NAME
                      echo "<td>";
                        echo "<input class='form-control' type='hidden'  readonly name='".$i."sched_day' value='".$dayname."'>"; 
                        echo $dayname; 
                      echo "</td>";
                      //NORMAL, REGULAR, SPECIAL DAY
                      echo "<td>";
                        echo "<select class='form-control' name='".$i."type_of_day'>"; 
                          echo "<option value='normal_day'>Normal</option>";
                          echo "<option value='regular_holiday'>Regular Holiday</option>";
                          echo "<option value='special_holiday'>Special Holiday</option>";
                        echo "</select>";
                      echo "</td>";

                    //DECEMBER LOOP
                    } elseif ($monthtarget == "12") {
                      //MONTH
                      echo "<td>";
                        echo "<input class='form-control' type='hidden' readonly name='".$i."month' value='December'>"; 
                        echo 'December'; 
                      echo "</td>";
                      //DATE
                      echo "<td>"; 
                        echo "<input class='form-control' type='hidden' value='$i' readonly name='".$i."dateday'>"; 
                        echo $i; 
                      echo "</td>";
                      //YEAR
                      echo "<td>";
                        echo "<input class='form-control' type='hidden'  readonly name='".$i."year' value='".$yeartarget."'>";
                        echo $yeartarget; 
                      echo "</td>";
                      //DAY NAME
                      echo "<td>";
                        echo "<input class='form-control' type='hidden'  readonly name='".$i."sched_day' value='".$dayname."'>"; 
                        echo $dayname; 
                      echo "</td>";
                      //NORMAL, REGULAR, SPECIAL DAY
                      echo "<td>";
                        echo "<select class='form-control' name='".$i."type_of_day'>"; 
                          echo "<option value='normal_day'>Normal</option>";
                          echo "<option value='regular_holiday'>Regular Holiday</option>";
                          echo "<option value='special_holiday'>Special Holiday</option>";
                        echo "</select>";
                      echo "</td>";
                    }        
                  }
                echo "</tbody>";  
              echo "</table>"; 

              echo '<div class="row">'; 
                echo '<div class="col text-center">';
                  echo '<button class="btn btn-success btn-lg" name="submit" type="submit">' . 'Add Calendar' . '</button>';  
                echo '</div>';
              echo '</div>';         
              }             
            }
            ?>
    </form>
  </div>
</main>
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>