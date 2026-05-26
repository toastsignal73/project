<?php 
include ('dbconnection.php');
include ('session.admin.php');


if(isset($_POST['importSubmit'])){
    
    // Allowed mime types
    $csvMimes = array('text/x-comma-separated-values', 'text/comma-separated-values', 'application/octet-stream', 'application/vnd.ms-excel', 'application/x-csv', 'text/x-csv', 'text/csv', 'application/csv', 'application/excel', 'application/vnd.msexcel', 'text/plain');
    
    // Validate whether selected file is a CSV file
    if(!empty($_FILES['file']['name']) && in_array($_FILES['file']['type'], $csvMimes)){
        
        // If the file is uploaded
        if(is_uploaded_file($_FILES['file']['tmp_name'])){
            
            // Open uploaded CSV file with read-only mode
            $csvFile = fopen($_FILES['file']['tmp_name'], 'r');
            
            // Skip the first line
            fgetcsv($csvFile);
            
            // Parse data from CSV file line by line
            while(($line = fgetcsv($csvFile)) !== FALSE){
                // Get row data
                $id_number = $line[0];
                $lastname   = $line[1];
                $firstname  = $line[2];
                $middlename  = $line[3];
                $suffix = $line[4];
                $license_number = $line[5];
                $expiration_date = $line[6];
                $w_lesp = $line[7];
                $contact_number = $line[8];
                $date_hired = $line[9];
                $date_of_resign = $line[10];
                $reasons = $line[11];
                $date_of_birth = $line[12];
                $sss_number = $line[13];
                $hdmf = $line[14];
                $philhealth = $line[15];
                $tin_number = $line[16];
                $home_address = $line[17];
                $previous_company_name = $line[18];
                $previous_company_address = $line[19];
                $status = $line[20];
                $pos_id = $line[21];

                // Check whether member already exists in the database with the same email
                $prevQuery = "SELECT id FROM employee_info WHERE license_number = '".$line[5]."'";
                $prevResult = $connection->query($prevQuery);
                
                if($prevResult->num_rows > 0){
                    // Update member data in the database
                    $update_data = "UPDATE employee_info SET
                        id_number = '".$id_number."', 
                        lastname = '".$lastname."', 
                        firstname = '".$firstname."', 
                        middlename = '".$middlename."',
                        suffix = '".$suffix."',
                        expiration_date = '".$expiration_date."',
                        w_lesp = '".$w_lesp."',
                        contact_number = '".$contact_number."',
                        date_hired = '".$date_hired."',
                        date_of_resign = '".$date_of_resign."',
                        reasons = '".$reasons."',
                        date_of_birth = '".$date_of_birth."',
                        sss_number = '".$sss_number."',
                        hdmf = '".$hdmf."',
                        philhealth = '".$philhealth."',
                        tin_number = '".$tin_number."',
                        home_address = '".$home_address."',
                        previous_company_name = '".$previous_company_name."',
                        previous_company_address = '".$previous_company_address."',
                        status = '".$status."',
                        pos_id = '".$pos_id."'
                        WHERE license_number = '".$license_number."'";
                    if (mysqli_query($connection, $update_data)) {
                        // code...
                    }
                }else{
                    // Insert member data in the database
                   $insert_data = "INSERT INTO employee_info (
                        id_number,
                        lastname, 
                        firstname, 
                        middlename, 
                        suffix,
                        license_number,
                        expiration_date,
                        w_lesp,
                        contact_number,
                        date_hired,
                        date_of_resign,
                        reasons,
                        date_of_birth,
                        sss_number,
                        hdmf,
                        philhealth,
                        tin_number,
                        home_address,
                        previous_company_name,
                        previous_company_address,
                        status,
                        pos_id
                    ) 
                    VALUES (
                    '".$id_number."',
                    '".$lastname."', 
                    '".$firstname."', 
                    '".$middlename."',
                    '".$suffix."', 
                    '".$license_number."',
                    '".$expiration_date."',
                    '".$w_lesp."',
                    '".$contact_number."',
                    '".$date_hired."',
                    '".$date_of_resign."',
                    '".$reasons."',
                    '".$date_of_birth."',
                    '".$sss_number."',
                    '".$hdmf."',
                    '".$philhealth."',
                    '".$tin_number."',
                    '".$home_address."',
                    '".$previous_company_name."',
                    '".$previous_company_address."',
                    '".$status."',
                    '".$pos_id."'
                    )";

                   if (mysqli_query($connection, $insert_data)) {

                        $insert_employee_salary = "INSERT INTO employee_salary_info (id_number) VALUES ('".$id_number."')";
                        mysqli_query($connection, $insert_employee_salary);

                        $insert_employee_deduction = "INSERT INTO employee_deduction_info (id_number) VALUES ('".$id_number."')";
                        mysqli_query($connection, $insert_employee_deduction);
                   }


                }
            }
            
            // Close opened CSV file
            fclose($csvFile);
            
            $qstring = '?status=succ';
        }else{
            $qstring = '?status=err';
        }
    }else{
        $qstring = '?status=invalid_file';
    }
}


header("Location: admin.list.employee.php".$qstring);





?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<title>CSV</title>
</head>
<body>

</body>
</html>