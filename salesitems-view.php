<!DOCTYPE html>
<html>

<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" type="text/css" href="nav2.css">
<link rel="stylesheet" type="text/css" href="table1.css">
<title>
Products - Sale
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
	<h2> LIST OF PRODUCTS SOLD</h2>
	</div>
	</center>
	
	<table align="right" id="table1" style="margin-right:100px;">
		<tr>
			<th>Sale ID</th>
			<th>Medicine ID</th>
			<th>Medicine Name</th>
			<th>Quantity Sold</th>
			<th>Total Price</th>
			
		</tr>
		
	<?php
	
	include "config.php";
	$sql = "SELECT sale_id, med_id,sale_qty,tot_price FROM sales_items";
	$result = $conn->query($sql);
	if ($result->num_rows > 0) {
	
	while($row = $result->fetch_assoc()) {
		
		$sql1="SELECT med_name from meds where med_id=".$row["med_id"]."";
		$result1 = $conn->query($sql1);
		
		
		while($row1 = $result1->fetch_assoc()) {
		
			echo "<tr>";
				echo "<td>" . $row["sale_id"]. "</td>";
				echo "<td>" . $row["med_id"] . "</td>";
				echo "<td>" . $row1["med_name"]. "</td>";
				echo "<td>" . $row["sale_qty"]. "</td>";
				echo "<td>" . $row["tot_price"]. "</td>";
			echo "</tr>";
		}
	}
	
	echo "</table>";
} 

	$conn->close();
	
	?>
	
</body>



</html>
