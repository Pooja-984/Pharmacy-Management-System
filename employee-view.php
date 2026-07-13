<!DOCTYPE html>
<html>

<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" type="text/css" href="nav2.css">
<link rel="stylesheet" type="text/css" href="table1.css">
<title>
Employees
</title>
<style>
body{
height:200px;
background -color:red;background-image:linear-gradient(#c1e3ff,#c1e3ff);
}
</style>
</head>

<body>
	<?php include "sidenav.php"; ?>

<div class="topnav">
		<a href="logout.php">Logout</a>
	</div>
	
	<center>
	<div class="head">
	<h2> EMPLOYEE LIST</h2>
	</div>
	</center>
	
	<table align="center" id="table1" style="margin-center:25px;">
		<tr>
			<th>Employee ID</th>
			<th>First Name</th>
			<th>Last Name</th>
			<th>Date of Birth</th>
			<th>Age</th>
			<th>Sex</th>
			<th>Employee Type</th>
			<th>Date of Joining</th>
			<th>Salary</th>
			<th>Phone Number</th>
			<th>Email Address</th>
			<th>Home Address</th>
			<th>Action</th>
		</tr>
		
	<?php
	
	include "config.php";
	$sql = "SELECT e_id, e_fname, e_lname, bdate, e_age, e_sex, e_type, e_jdate, e_sal, e_phno, e_mail, e_add FROM employee where e_id<>1";
	$result = $conn->query($sql);
	
	if ($result->num_rows > 0) {
	
	while($row = $result->fetch_assoc()) {

	echo "<tr>";
		echo "<td>" . $row["e_id"]. "</td>";
		echo "<td>" . $row["e_fname"] . "</td>";
		echo "<td>" . $row["e_lname"] . "</td>";
		echo "<td>" . $row["bdate"] . "</td>";
		echo "<td>" . $row["e_age"]. "</td>";
		echo "<td>" . $row["e_sex"]. "</td>";
		echo "<td>" . $row["e_type"]. "</td>";
		echo "<td>" . $row["e_jdate"]. "</td>";
		echo "<td>" . $row["e_sal"]. "</td>";
		echo "<td>" . $row["e_phno"]. "</td>";
		echo "<td>" . $row["e_mail"]. "</td>";
		echo "<td>" . $row["e_add"]. "</td>";
		echo "<td align=center>";
		echo "<a class='button1 edit-btn' href=employee-update.php?id=".$row['e_id'].">Edit</a>";
		echo "<a onclick='return confirm('Are you sure to delete?');' class='button1 del-btn' href=employee-delete.php?id=".$row['e_id'].">Delete</a>";
		echo "</td>";
	echo "</tr>";
	}
	echo "</table>";
} 

	$conn->close();
	
	?>
	
</body>



</html>

