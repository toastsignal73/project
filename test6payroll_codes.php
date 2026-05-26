$last_id = mysqli_insert_id($connection);
        //Triggger -> PAYROLL 
        $get_employee_salary = mysqli_query($connection, "SELECT * FROM employee_salary_info WHERE id_number = '$id_number'");
        $check_employee_salary = mysqli_num_rows($get_employee_salary);
        $fetch_employee_salary = mysqli_fetch_array($get_employee_salary);

        if ($check_employee_salary == 0) {
          echo '<script>alert("Error! This Employee doesnt have salary information!")</script>';
        } else {
          //BASIC PAY (RATE PER DAY)
          $get_employee_id = $fetch_employee_salary['id_number'];
          $fetch_employee_id = mysqli_query ($connection, "SELECT * FROM employee_info 
            INNER JOIN position_info ON employee_info.pos_id = position_info.pos_id
            WHERE employe_info.id_number = '$get_employee_id'");

          $fetch_employee_salary_info = mysqli_num_rows($fetch_employee_id);
          $fetch_rate_per_day = $fetch_employee_salary_info['rate_per_hour'];
          //INCREASE + OTHERS
          $fetch_salary_increase = $fetch_employee_salary_info['amount_increase_per_day'];
          $fetch_others = $fetch_employee_salary_info['others'];

          //COMPUTATION 
            //RATE PER DAY W/ SALARY INCREASE
            $final_rate_per_day = $fetch_rate_per_day + $fetch_salary_increase;

            //BASIC PAY * Number of Present
            $final_basic_pay = $final_rate_per_day * $days_present;

            //OT -> BASIC PAY / 12 * OT HOURS(MAX IS 4)
            $pre_ot_hours = $final_basic_pay / 12;
            $final_ot_hours = $pre_ot_hours * $over_time_hours;

            //NIGHT DIFF. -> BASIC PAY / 12 * 10% * 8
            $pre_night_diff = $final_basic_pay / 12;
            $pre_semi_night_diff = $pre_night_diff * 0.10;
            $final_night_diff = $pre_semi_night_diff * 8;

            //REGULAR HOLIDAY -> BASIC PAY * NUMBER OF HOLIDAYS
            $final_regular_holiday = $final_basic_pay * $regular_holidays;

            //SPECIAL HOLIDAY -> BASIC PAY * 30% * NUMBER OF SPECIAL HOLIDAYS
            $pre_special_holiday = $final_basic_pay * 0.10;
            $final_special_holiday = $pre_special_holiday * $special_holidays;

            //GROSS PAY
            $final_gross_pay = $final_basic_pay + $final_ot_hours + $final_night_diff + $final_regular_holiday + $final_special_holiday;

            //NET PAY
            $final_net_pay = $final_gross_pay - $total_deductions;

          $id_number = mysqli_real_escape_string($connection, $_POST['id_number']);
          $basic_pay_amount = mysqli_real_escape_string($connection, $final_basic_pay);
          $ot_amount = mysqli_real_escape_string($connection, $final_ot_hours);
          $night_differential_amount = mysqli_real_escape_string($connection, $final_night_diff);
          $regular_holiday_amount = mysqli_real_escape_string($connection, $final_regular_holiday);
          $special_holiday_amount = mysqli_real_escape_string($connection, $final_special_holiday);
          $gross_pay_amount = mysqli_real_escape_string($connection, $final_gross_pay);
          $net_pay = mysqli_real_escape_string($connection, $final_net_pay);


          //INSERT THIS PAYROLL COMPUTATION INTO THE DATABASE
          $insert_employee_payroll = "INSERT INTO employee_payroll_info (
            id_number,
            basic_pay_amount,
            ot_amount,
            night_differential_amount,
            regular_holiday_amount,
            special_holiday_amount,
            gross_pay_amount,
            deduction_number,
            net_pay
          ) VALUES (
            '$id_number', 
            '$basic_pay_amount',
            '$ot_amount',
            '$night_differential_amount',
            '$regular_holiday_amount',
            '$special_holiday_amount',
            '$gross_pay_amount',
            '$deduction_number',
            '$net_pay'
          )";
          mysqli_query($connection, $insert_employee_payroll);
        }