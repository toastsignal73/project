<?php
include ('dbconnection.php');
include ('session.accounting.php'); 
$getname = mysqli_query($connection, "SELECT * FROM emp_accounting_info WHERE id_number = '$login_session'");
$displayname = mysqli_fetch_assoc($getname);

if (isset($_POST['submit'])) {
  if (empty($_POST['id_number'])) {
    echo '<script>alert("Fill the required rows in the table!")</script>';
  } else {

    $id_number = mysqli_real_escape_string($connection, $_POST['id_number']);
    $sss_amount = mysqli_real_escape_string($connection, $_POST['sss_amount']);
    $hdmf_amount = mysqli_real_escape_string($connection, $_POST['hdmf_amount']);
    $phil_health_amount = mysqli_real_escape_string($connection, $_POST['phil_health_amount']);
    $sss_loan_amount = mysqli_real_escape_string($connection, $_POST['sss_loan_amount']);
    $hdmf_loan_amount = mysqli_real_escape_string($connection, $_POST['hdmf_loan_amount']);
    $tax_amount = mysqli_real_escape_string($connection, $_POST['tax_amount']);
    $company_loan_amount = mysqli_real_escape_string($connection, $_POST['company_loan_amount']);
    $cash_advances_amount = mysqli_real_escape_string($connection, $_POST['cash_advances_amount']);
    $firearms_defective_amount = mysqli_real_escape_string($connection, $_POST['firearms_defective_amount']);
    $final_deduct = $sss_amount + $hdmf_amount + $phil_health_amount + $sss_loan_amount + $hdmf_loan_amount + 
                    $tax_amount + $company_loan_amount + $cash_advances_amount + $firearms_defective_amount;
    $total_deductions = mysqli_real_escape_string($connection, $final_deduct);

    $attendance_number = mysqli_real_escape_string($connection, $_POST['attendance_number']);
    $days_present = mysqli_real_escape_string($connection, $_POST['days_present']);
    $over_time_hours = mysqli_real_escape_string($connection, $_POST['over_time_hours']);
    $day_or_night = mysqli_real_escape_string($connection, $_POST['day_or_night']);
    $regular_holidays = mysqli_real_escape_string($connection, $_POST['regular_holidays']);
    $special_holidays = mysqli_real_escape_string($connection, $_POST['special_holidays']);

    $rate_per_hour = mysqli_real_escape_string($connection, $_POST['rate_per_hour']);
    $amount_increase_per_day = mysqli_real_escape_string($connection, $_POST['amount_increase_per_day']);
    $others = mysqli_real_escape_string($connection, $_POST['others']);

    $query1 = mysqli_query($connection, "SELECT * FROM employee_info WHERE id_number = '$id_number'");
    $query2 = mysqli_query($connection, "SELECT * FROM employee_info WHERE id_number = '$id_number' AND status = 'deactivated'");
    $query3 = mysqli_query($connection, "SELECT * FROM employee_deduction_info WHERE id_number = '$id_number' AND attendance_number = '$attendance_number' ");
    $rows1 = mysqli_num_rows($query1);
    $rows2 = mysqli_num_rows($query2);
    $rows3 = mysqli_num_rows($query3);

    if ($rows1 == 0) {
      echo '<script>alert("The ID number is not existed!")</script>';
    } elseif ($rows2 == 1) {
      echo '<script>alert("The ID number has been deactivated!")</script>';
    } elseif ($rows3 == 1) {
      echo '<script>alert("This data is already inserted into the Employee payroll")</script>';
    } else {
      $insert_deduction = "INSERT INTO employee_deduction_info (
      id_number, 
      sss_amount,
      hdmf_amount,
      phil_health_amount,
      sss_loan_amount,
      hdmf_loan_amount,
      tax_amount,
      company_loan_amount,
      cash_advances_amount,
      firearms_defective_amount,
      total_deductions,
      attendance_number
      ) 
      VALUES (
      '$id_number', 
      '$sss_amount',
      '$hdmf_amount',
      '$phil_health_amount',
      '$sss_loan_amount',
      '$hdmf_loan_amount',
      '$tax_amount',
      '$company_loan_amount',
      '$cash_advances_amount',
      '$firearms_defective_amount',
      '$total_deductions',
      '$attendance_number'
      )";

      if (mysqli_query($connection, $insert_deduction)) {
        //Payroll

        //COMPUTATION 
            //RATE PER DAY W/ SALARY INCREASE
            $final_rate_per_day = $rate_per_hour + $amount_increase_per_day;

            //BASIC PAY * Number of Present
            $final_basic_pay = $final_rate_per_day * $days_present;

            //OTHERS 
            $final_others = $others;

            //BASIC PAY NIGHT MODE * Number of Present
            $final_basic_pay_night = $final_rate_per_day * $day_or_night;

            //OT -> BASIC PAY / 12 * OT HOURS(MAX IS 4)
            $pre_ot_hours = $final_basic_pay / 12;
            $final_ot_hours = $pre_ot_hours * $over_time_hours;

            //NIGHT DIFF. -> BASIC PAY / 12 * 10% * 8
            $pre_night_diff = $final_basic_pay_night / 12;
            $pre_semi_night_diff = $pre_night_diff * 0.10;
            $final_night_diff = $pre_semi_night_diff * 8;

            //REGULAR HOLIDAY -> BASIC PAY * NUMBER OF HOLIDAYS
            $final_regular_holiday = $final_rate_per_day * $regular_holidays;

            //SPECIAL HOLIDAY -> BASIC PAY * 30% * NUMBER OF SPECIAL HOLIDAYS
            $pre_special_holiday = $final_rate_per_day * 0.30;
            $final_special_holiday = $pre_special_holiday * $special_holidays;

            //GROSS PAY
            $final_gross_pay = $final_basic_pay + 
                                $final_basic_pay_night +
                                $final_ot_hours + 
                                $final_night_diff + 
                                $final_regular_holiday + 
                                $final_special_holiday +
                                $final_others;

            //NET PAY
            $final_net_pay = $final_gross_pay - $total_deductions;


        $last_id = mysqli_insert_id($connection);
        $id_number = mysqli_real_escape_string($connection, $_POST['id_number']);
        $basic_pay_amount = mysqli_real_escape_string($connection, $final_basic_pay);
        $ot_amount = mysqli_real_escape_string($connection, $final_ot_hours);
        $night_diffrential_amount = mysqli_real_escape_string($connection, $final_night_diff);
        $regular_holiday_amount = mysqli_real_escape_string($connection, $final_regular_holiday);
        $special_holiday_amount = mysqli_real_escape_string($connection, $final_special_holiday);
        $others_amount = mysqli_real_escape_string($connection, $final_others);
        $gross_pay_amount = mysqli_real_escape_string($connection, $final_gross_pay);
        $net_pay_amount = mysqli_real_escape_string($connection, $final_net_pay);

        $insert_employee_payroll = "INSERT INTO employee_payroll_info (
            id_number,
            basic_pay_amount,
            ot_amount,
            night_diffrential_amount,
            regular_holiday_amount,
            special_holiday_amount,
            others_amount,
            gross_pay_amount,
            deduction_number,
            net_pay_amount
          ) VALUES (
            '$id_number',
            '$basic_pay_amount',
            '$ot_amount',
            '$night_diffrential_amount',
            '$regular_holiday_amount',
            '$special_holiday_amount',
            '$others_amount',
            '$gross_pay_amount',
            '$last_id',
            '$net_pay_amount'
          )";
          mysqli_query($connection, $insert_employee_payroll);

        //recent activity
            $time = date_default_timezone_set("Asia/Manila");
            $timetoday = date("h:i:sa");
            $datetoday = date("m/d/Y");

            $queryrecent = "INSERT INTO recent_activity_info (id_number, act_date, act_time, act_info) 
              VALUES ('$login_session', '$datetoday', '$timetoday', 'Added deduction and salary into the employee account')";

            mysqli_query($connection, $queryrecent);
        echo '<script>alert("Successfully added into the database")</script>';
        //echo("<script>window.location = 'accounting.list.deductions.php';</script>");
      } else {
        echo '<script>alert("Error adding into the database")</script>';
        //echo("<script>window.location = 'accounting.list.deductions.php';</script>");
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
	<title>Add Deductions</title>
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


    <div class="main-content">
      <header>
        <h3>
          <label for="nav-toggle">
            <span class="las la-bars"></span> 
          Deductions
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
            <small>Accounting</small>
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
    <h2>Employee Deductions</h2>
    <div class="container">  
      <form method="POST">
          <div class="form-group mx-2 w-25">          
              <p>Search ID Number:        
                <input class="form-control" type="number" name="id_number" min="0" placeholder="123456..." >
                <br>
                <button class="btn btn-success" name="targets" type="submit">Search Employee</button>
                <br>
                <br>
              </p>
          </div>              
      </form>

          
            <?php 
              if (isset($_POST['targets'])) {
                if (empty($_POST['id_number'])) {
                  echo("<script>alert('Please enter the Employee ID Number!')</script>");
                  echo("<script>window.location = 'accounting.add.deductions.php';</script>");
                } else {
                  $search_id_number = $_POST['id_number'];
                  $get_id_number = mysqli_query($connection, "SELECT * FROM employee_deduction_info 
                    INNER JOIN employee_info ON employee_deduction_info.id_number = employee_info.id_number 
                    WHERE employee_deduction_info.id_number = '$search_id_number' ORDER BY employee_deduction_info.deduction_number DESC LIMIT 1");
                  $fetch_employee = mysqli_fetch_assoc($get_id_number);
              echo '<form method="POST">';
                echo '<table class="table table-hover">';
                  echo '<thead>';
                  echo '</thead>';
                  echo '<tbody>';
                  if ($fetch_employee == 0) {
                    echo '<tr>';
                      echo '<td>';
                        echo '<div class="form-group w-25">';
                          echo '<p>';
                            echo "No Data!";
                          echo '</p>';
                        echo '</div>';
                      echo '</td>';
                    echo '</tr>';
                    
                  } else {
                    echo '<tr>';
                        echo '<td>';
                          echo '<div class="form-group">';
                            echo '<p>';
                              echo "Deduction Information";
                            echo '</p>';
                          echo '</div>';
                        echo '</td>';
                      echo '</tr>';

                    echo '<tr>';
                      echo '<td>' . 'ID Number:';
                        echo '<div class="form-group w-25">';
                          echo '<p>';
                            echo "<input class='form-control' type='number' name='id_number' readonly value='". $fetch_employee['id_number'] ."'>";
                          echo '</p>';
                        echo '</div>';
                      echo '</td>';
                    echo '</tr>';

                    echo '<tr>';
                      echo '<td>' . 'Name:';
                        echo '<div class="form-group w-25">';
                          echo '<p>';
                            echo "<input class='form-control' type='text' readonly
                             value='". $fetch_employee['lastname'] . ', ' . $fetch_employee['firstname'] ."'>";
                          echo '</p>';
                        echo '</div>';
                      echo '</td>';
                    echo '</tr>';

                    if ($fetch_employee['sss_amount'] == 0 ) {
                      echo '<tr>';
                        echo '<td>'.'SSS (Amount):';
                          echo '<div class="form-group w-50">';
                            echo '<p>';
                              echo "<input class='form-control' type='number' required name='sss_amount' value='". NULL ."' placeholder='Please enter SSS amount (0 If nothing...)'>";
                            echo '</p>';
                          echo '</div>';
                        echo '</td>';
                      echo '</tr>';
                    } else {
                      echo '<tr>';
                        echo '<td>'.'SSS (Amount):';
                          echo '<div class="form-group w-50">';
                            echo '<p>';
                              echo "<input class='form-control' type='number' name='sss_amount' value='". $fetch_employee['sss_amount'] ."'>";
                            echo '</p>';
                          echo '</div>';
                        echo '</td>';
                      echo '</tr>';
                    }

                    if ($fetch_employee['hdmf_amount'] == 0 ) {
                      echo '<tr>';
                        echo '<td>'.'HDMF (Amount):';
                          echo '<div class="form-group w-50">';
                            echo '<p>';
                              echo "<input class='form-control' type='number' required name='hdmf_amount' value='". NULL ."' placeholder='Please enter HDMF amount (0 If nothing...)'>";
                            echo '</p>';
                          echo '</div>';
                        echo '</td>';
                      echo '</tr>';
                    } else {
                      echo '<tr>';
                        echo '<td>'.'HDMF (Amount):';
                          echo '<div class="form-group w-25">';
                            echo '<p>';
                              echo "<input class='form-control' type='number' name='hdmf_amount' value='". $fetch_employee['hdmf_amount'] ."'>";
                            echo '</p>';
                          echo '</div>';
                        echo '</td>';
                      echo '</tr>';
                    }

                    if ($fetch_employee['phil_health_amount'] == 0 ) {
                      echo '<tr>';
                        echo '<td>'.'Phil Health (Amount):';
                          echo '<div class="form-group w-50">';
                            echo '<p>';
                              echo "<input class='form-control' type='number' required name='phil_health_amount' value='". NULL ."' placeholder='Please enter Phil Health amount (0 If nothing...)'>";
                            echo '</p>';
                          echo '</div>';
                        echo '</td>';
                      echo '</tr>';
                    } else {
                      echo '<tr>';
                        echo '<td>'.'Phil Health (Amount):';
                          echo '<div class="form-group w-25">';
                            echo '<p>';
                              echo "<input class='form-control' type='number' name='phil_health_amount' value='". $fetch_employee['phil_health_amount'] ."'>";
                            echo '</p>';
                          echo '</div>';
                        echo '</td>';
                      echo '</tr>';
                    }

                    if ($fetch_employee['sss_loan_amount'] == 0 ) {
                      echo '<tr>';
                        echo '<td>'.'SSS Loan (Amount):';
                          echo '<div class="form-group w-50">';
                            echo '<p>';
                              echo "<input class='form-control' type='number' required name='sss_loan_amount' value='". NULL ."' placeholder='Please enter SSS Loan amount (0 If nothing...)'>";
                            echo '</p>';
                          echo '</div>';
                        echo '</td>';
                      echo '</tr>';
                    } else {
                       echo '<tr>';
                        echo '<td>'.'SSS Loan (Amount):';
                          echo '<div class="form-group w-25">';
                            echo '<p>';
                              echo "<input class='form-control' type='number' name='sss_loan_amount' value='". $fetch_employee['sss_loan_amount'] ."'>";
                            echo '</p>';
                          echo '</div>';
                        echo '</td>';
                      echo '</tr>';
                    }

                    if ($fetch_employee['hdmf_loan_amount'] == 0 ) {
                      echo '<tr>';
                        echo '<td>'.'HDMF Loan (Amount):';
                          echo '<div class="form-group w-50">';
                            echo '<p>';
                              echo "<input class='form-control' type='number' required name='hdmf_loan_amount' value='". NULL ."' placeholder='Please enter HDMF Loan amount (0 If nothing...)'>";
                            echo '</p>';
                          echo '</div>';
                        echo '</td>';
                      echo '</tr>';
                    } else {
                       echo '<tr>';
                          echo '<td>'.'HDMF Loan (Amount):';
                            echo '<div class="form-group w-25">';
                              echo '<p>';
                                echo "<input class='form-control' type='number' name='hdmf_loan_amount' value='". $fetch_employee['hdmf_loan_amount'] ."'>";
                              echo '</p>';
                            echo '</div>';
                          echo '</td>';
                        echo '</tr>';
                    }

                    echo '<tr>';
                      echo '<td>'.'Tax (Amount):';
                        echo '<div class="form-group w-25">';
                          echo '<p>';
                            echo "<input class='form-control' type='number' name='tax_amount' value='". $fetch_employee['tax_amount'] ."'>";
                          echo '</p>';
                        echo '</div>';
                      echo '</td>';
                    echo '</tr>';

                    echo '<tr>';
                      echo '<td>'.'Cash Advance (Amount):';
                        echo '<div class="form-group w-25">';
                          echo '<p>';
                            echo "<input class='form-control' type='number' name='cash_advances_amount' value='". $fetch_employee['cash_advances_amount'] ."'>";
                          echo '</p>';
                        echo '</div>';
                      echo '</td>';
                    echo '</tr>';

                    echo '<tr>';
                      echo '<td>'.'Company Loan (Amount):';
                        echo '<div class="form-group w-25">';
                          echo '<p>';
                            echo "<input class='form-control' type='number' name='company_loan_amount' value='". $fetch_employee['company_loan_amount'] ."'>";
                          echo '</p>';
                        echo '</div>';
                      echo '</td>';
                    echo '</tr>';

                    echo '<tr>';
                      echo '<td>'.'Fire Arms Defective (Amount):';
                        echo '<div class="form-group w-25">';
                          echo '<p>';
                            echo "<input class='form-control' type='number' name='firearms_defective_amount' value='". $fetch_employee['firearms_defective_amount'] ."'>";
                          echo '</p>';
                        echo '</div>';
                      echo '</td>';
                    echo '</tr>';

                    if ($fetch_employee['total_deductions'] == 0 ) {
                      echo '<tr>';
                        echo '<td>'.'Total Deductions (Amount):';
                          echo '<div class="form-group w-50">';
                            echo '<p>';
                              echo "<input class='form-control' type='number' readonly name='total_deductions' value='". NULL ."'>";
                            echo '</p>';
                          echo '</div>';
                        echo '</td>';
                      echo '</tr>';
                    } else {
                       echo '<tr>';
                          echo '<td>'.'Total Deductions (Amount):';
                            echo '<div class="form-group w-25">';
                              echo '<p>';
                                echo "<input class='form-control' type='number' name='total_deductions'  readonly value='". $fetch_employee['total_deductions'] ."'>";
                              echo '</p>';
                            echo '</div>';
                          echo '</td>';
                        echo '</tr>';
                    }
                    
                    //Salary Info
                    $get_employee_salary = mysqli_query($connection, "SELECT * FROM employee_salary_info 
                      INNER JOIN employee_info ON employee_salary_info.id_number = employee_salary_info.id_number 
                      INNER JOIN position_info ON employee_info.pos_id = position_info.pos_id
                      WHERE employee_salary_info.id_number = '$search_id_number'");
                    $check_employee_salary = mysqli_num_rows($get_employee_salary);
                    $fetch_employee_salary = mysqli_fetch_assoc($get_employee_salary);

                    if ($check_employee_salary == 0) {
                      echo '<tr>';
                        echo '<td>'.'test:';
                          echo '<div class="form-group w-25">';
                            echo '<p>';
                              echo "This Employee has No Salary Information!";
                            echo '</p>';
                          echo '</div>';
                        echo '</td>';
                      echo '</tr>';
                    } else {
                      echo '<tr>';
                        echo '<td>';
                          echo '<div class="form-group">';
                            echo '<p>';
                              echo "Salary Information";
                            echo '</p>';
                          echo '</div>';
                        echo '</td>';
                      echo '</tr>';

                      echo '<tr>';
                        echo '<td>'.'Rate Per Day (Amount):';
                          echo '<div class="form-group w-25">';
                            echo '<p>';
                              echo "<input class='form-control' type='text' name='rate_per_hour' readonly value='". $fetch_employee_salary['rate_per_hour'] ."'>";
                            echo '</p>';
                          echo '</div>';
                        echo '</td>';
                      echo '</tr>';

                      echo '<tr>';
                        echo '<td>'.'Salary Increase (Amount):';
                          echo '<div class="form-group w-25">';
                            echo '<p>';
                              echo "<input class='form-control' type='text' name='amount_increase_per_day' readonly value='". $fetch_employee_salary['amount_increase_per_day'] ."'>";
                            echo '</p>';
                          echo '</div>';
                        echo '</td>';
                      echo '</tr>';

                      echo '<tr>';
                        echo '<td>'.'Others (Amount):';
                          echo '<div class="form-group w-25">';
                            echo '<p>';
                              echo "<input class='form-control' type='text' name='others' readonly value='". $fetch_employee_salary['others'] ."'>";
                            echo '</p>';
                          echo '</div>';
                        echo '</td>';
                      echo '</tr>';
                    }


                    //Attendance
                    $get_employee_attendance = mysqli_query($connection, "SELECT * FROM employee_attendance_info WHERE id_number = '$search_id_number' ORDER BY attendance_number DESC LIMIT 1");
                    $check_employee_attendance = mysqli_num_rows($get_employee_attendance);
                    $fetch_employee_attendance = mysqli_fetch_assoc($get_employee_attendance);

                    if ($check_employee_attendance == 0) {
                      echo '<tr>';
                        echo '<td>'.'test:';
                          echo '<div class="form-group w-25">';
                            echo '<p>';
                              echo "This Employee has No Attendance!";
                            echo '</p>';
                          echo '</div>';
                        echo '</td>';
                      echo '</tr>';
                    } else {
                      echo '<tr>';
                        echo '<td>';
                          echo '<div class="form-group">';
                            echo '<p>';
                              echo "Attendance Information";
                            echo '</p>';
                          echo '</div>';
                        echo '</td>';
                      echo '</tr>';

                      echo '<tr>';
                        echo '<td>'.'Attendance Number:';
                          echo '<div class="form-group w-25">';
                            echo '<p>';
                              echo "<input class='form-control' type='text' name='attendance_number' readonly value='". $fetch_employee_attendance['attendance_number'] ."'>";
                            echo '</p>';
                          echo '</div>';
                        echo '</td>';
                      echo '</tr>';

                      echo '<tr>';
                        echo '<td>'.'Days Present:';
                          echo '<div class="form-group w-25">';
                            echo '<p>';
                              echo "<input class='form-control' type='text' name='days_present' readonly value='". $fetch_employee_attendance['days_present'] ."'>";
                            echo '</p>';
                          echo '</div>';
                        echo '</td>';
                      echo '</tr>';

                      echo '<tr>';
                        echo '<td>'.'Day/Night :';
                          echo '<div class="form-group w-25">';
                            echo '<p>';
                              echo "<input class='form-control' type='text' name='day_or_night' readonly value='". $fetch_employee_attendance['day_or_night'] ."'>";
                            echo '</p>';
                          echo '</div>';
                        echo '</td>';
                      echo '</tr>';

                      echo '<tr>';
                        echo '<td>'.'Over Time Hours:';
                          echo '<div class="form-group w-25">';
                            echo '<p>';
                              echo "<input class='form-control' type='text' name='over_time_hours' readonly value='". $fetch_employee_attendance['over_time_hours'] ."'>";
                            echo '</p>';
                          echo '</div>';
                        echo '</td>';
                      echo '</tr>';

                      echo '<tr>';
                        echo '<td>'.'Regular Holdiays:';
                          echo '<div class="form-group w-25">';
                            echo '<p>';
                              echo "<input class='form-control' type='text' name='regular_holidays' readonly value='". $fetch_employee_attendance['regular_holidays'] ."'>";
                            echo '</p>';
                          echo '</div>';
                        echo '</td>';
                      echo '</tr>';

                      echo '<tr>';
                        echo '<td>'.'Special Holidays:';
                          echo '<div class="form-group w-25">';
                            echo '<p>';
                              echo "<input class='form-control' type='text' name='special_holidays' readonly value='". $fetch_employee_attendance['special_holidays'] ."'>";
                            echo '</p>';
                          echo '</div>';
                        echo '</td>';
                      echo '</tr>';

                      echo '<tr>';
                        echo '<td>'.'From:';
                          echo '<div class="form-group w-25">';
                            echo '<p>';
                              echo "<input class='form-control' type='text' readonly value='". $fetch_employee_attendance['date_start'] ."'>";
                            echo '</p>';
                          echo '</div>';
                        echo '</td>';
                      echo '</tr>';

                      echo '<tr>';
                        echo '<td>'.'To:';
                          echo '<div class="form-group w-25">';
                            echo '<p>';
                              echo "<input class='form-control' type='text' readonly value='". $fetch_employee_attendance['date_end'] ."'>";
                            echo '</p>';
                          echo '</div>';
                        echo '</td>';
                      echo '</tr>';
                      echo '</tbody>';
                    echo '</table>';
                    echo '<div class="row">';
                    echo '<div class="col text-center">';
                      echo '<button class="btn btn-success btn-lg" name="submit"  type="submit">Add Record</button>';
                    echo '</div>';
                    echo '</div>';
                    echo '</form>  ';
                    }    

                  }          
                
                }
              //OPENING PAGE -> HIDE INPUT BOXES
              } else {
                echo '<tr>';
                  echo '<td>'.'</td>';
                echo '</tr>';
              }
            ?>                  
    </div>
  </main>
    

  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>