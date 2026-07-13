<!DOCTYPE html>
<html>

<head>
<link rel="stylesheet" type="text/css" href="nav2.css">
<style>

body {
    
    background-image: url(a3.jpg);
    background-size: cover;
   
}
</style
</head>
</head>
<body>
	<?php include "sidenav.php"; ?>

<div class="topnav">
		<a href="logout.php">Logout</a>
	</div>
<center>
	<div class="head">
	<h2> ADMIN DASHBOARD </h2>
	</div>
	</center>
	
	
	
	<a href="inventory-view.php" title="View Inventory">
	<img src="in.jpg" style="padding:8px;margin-left:275px;margin-top:40px;width:200px;height:200px;border:2px solid black;" alt="Inventory">
	</a>
	
	<a href="employee-view.php" title="View Employees">
	<img src="emp.jpg" style="padding:8px;margin-left:750px;margin-top:40px;width:200px;height:200px;border:2px solid black;" alt="Employees List">
	</a>
	<br>
	<a href="salesreport.php" title="View Transactions">
	<img src="transaction.jpg" style="padding:8px;margin-left:750px;margin-top:40px;width:200px;height:200px;border:2px solid black;" alt="Transactions List">
	</a><br>
	
	<a href="stockreport.php" title="Low Stock Alert">
	<img src="stock1.jpg" style="padding:8px;margin-left:275px;margin-top:40px;width:200px;height:200px;border:2px solid black;" alt="Low Stock Report">
	</a>
<a href="index.html" title="calculater">
	<img src="cal.jpg" style="padding:8px;margin-left:750px;margin-top:40px;width:200px;height:200px;border:2px solid black;" alt="calculations">
	</a>
<br><br><br><br><br><br><b><a href="adminmainpage.php">GO TO HOME</a></b>
</body>
</html>