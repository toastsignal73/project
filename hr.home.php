<?php
include ('dbconnection.php');
include ('session.hr.php'); 
$getname = mysqli_query($connection, "SELECT * FROM emp_hr_info WHERE id_number = '$login_session'");
$displayname = mysqli_fetch_assoc($getname); 
?>
<!DOCTYPE html>
<html lang="en">
<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width,initial-scale=1,maximum-scale=1">
		<title>HR Dashboard</title>
		<link rel="stylesheet" href="https://maxst.icons8.com/vue-static/landings/line-awesome/line-awesome/1.3.0/css/line-awesome.min.css">
		<link rel="stylesheet" href="css/admin.css">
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
					</label>
					Dashboard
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
				<div class="cards">
					<div class ="card-single">
						<div>
						<?php 
							$countadmin = mysqli_query($connection, "SELECT* FROM admin_info WHERE status = 'active'");
							$countstaff = mysqli_query($connection, "SELECT* FROM emp_staff_info WHERE status = 'active'");
							$countaccounting = mysqli_query($connection, "SELECT* FROM emp_accounting_info WHERE status = 'active'");
							$counthr = mysqli_query($connection, "SELECT* FROM emp_hr_info WHERE status = 'active'");

							$resultadmin = mysqli_num_rows($countadmin);
							$resultstaff = mysqli_num_rows($countstaff);
							$resultaccounting = mysqli_num_rows($countaccounting);
							$resulthr = mysqli_num_rows($counthr);

							$sum = $resultadmin + $resultstaff + $resultaccounting + $resulthr;

						?>
							<h1><?php echo $sum; ?></h1>
							<span>Users</span>
							<span class="las la-user"></span>
						</div>
					</div>
					<div class ="card-single">
						<div>
							<?php 
								$countemployees = mysqli_query($connection, "SELECT* FROM employee_info WHERE status = 'active'");
								$resultemployees = mysqli_num_rows($countemployees);
							?>				
							<h1><?php echo $resultemployees; ?></h1>
							<span>Employees</span>
							<span class="las la-user"></span>
						</div>
					</div>				
				</div>

				<div class="recent-grid">
					<div class="projects">
						<div class="card">
							<div class="card-header">
								<h3>My Recent Activity</h3>
								<button>See all <span class="las la-arrow-right"></span>
								</button>
							</div>	
							<div class="card-body">
								<table width="100%">
									<thead>
										<tr>
											<td>Date</td>
											<td>Time</td>
											<td>Information</td>
										</tr>
									</thead>
									<?php 
										$acts = mysqli_query($connection, "SELECT * FROM recent_activity_info WHERE id_number = '$login_session' ORDER BY activity_no DESC");
										$actrow = mysqli_num_rows($acts);
									?>
									<tbody>
										<?php
											if ($actrow!=0) {
												while ($recent_activity = mysqli_fetch_assoc($acts)) {
													echo '<tr>';
														echo '<td>'. $recent_activity['act_date'] . '</td>';
														echo '<td>'. $recent_activity['act_time'] . '</td>';
														echo '<td>'. $recent_activity['act_info'] . '</td>';
													echo '</tr>';
												}
											} else {
												echo '<tr>';
													echo '<td colspan="3" class="test">'. 'No Data' . '</td>';
												echo '</tr>';
											}

										?>	
									</tbody>

								</table>
							</div>
						</div>
					</div>

					<div class="Customers">
						<div class="card">
							<div class="card-header">
								<?php 
									$stafflist = mysqli_query($connection, "SELECT * FROM emp_hr_info WHERE status = 'active'");
									$countstaffs = mysqli_num_rows($stafflist);
								?>
								<h3>HR Users - <?php echo $countstaffs; ?></h3>
								<button>See all <span class="las la-arrow-right"></span>
								</button>
							</div>
							<div class="card-body">
								<div class="customer">
									<div class="info">
										<table>
											<?php 
												$ses_sql = mysqli_query($connection, "SELECT * FROM emp_hr_info WHERE status = 'active' LIMIT 5");
												$rows = mysqli_num_rows($ses_sql);
											?>
											<tbody>
												<?php
													if ($rows!=0) {
														while ($row = mysqli_fetch_assoc($ses_sql)) {
															echo '<tr>';//no image
																if ($row['image'] == 1) {
																	echo "<td>"."<img src='images/".$displayname['image']."' width='40px' height='40p' alt=''>"."</td>";
																} else {
																	echo '<td>'.'<img src="img/emp_defaults/user.png" width="40px" height="40px" alt="">'.'</td>';
																}
																echo '<td>'. '<h4>' . $row['firstname'] . '</h4>'. '<small>'. 'Staff' . '</small>' .'</td>';
																echo '<td>' . 
																'<div class="contact">' . 
																	'<span class="las la-user-circle">' . '</span>' .
																'</td>';
															echo '</tr>';
														}
													}
												?>
											</tbody>
										</table>		
									</div>	
								</div>
							</div>
						</div>
					</div>
			</main>				
</body>
</html>

