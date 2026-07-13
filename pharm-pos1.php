<!DOCTYPE html>
<html>

<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" type="text/css" href="nav2.css?v=10">
<link rel="stylesheet" type="text/css" href="form3.css?v=10">
<link rel="stylesheet" type="text/css" href="table2.css?v=10">
<title>
New Sales
</title>
</head>

<body>
	<?php 
		include "config.php"; 
		session_start();
		include "sidenav.php"; 
	?>

	<div class="topnav">
		<a href="logout.php" class="logout-btn">Logout</a>
	</div>

	<div class="head">
	<h2> POINT OF SALE</h2>
	</div>
	
	<div class="one">
		<form action="<?=$_SERVER['PHP_SELF']?>" method="post" style="margin-bottom: 30px;">
			<label for="cid">Select Customer</label>
			<select id="cid" name="cid">
				<option value="0" selected="selected">*Select Customer ID (only once per sale)</option>
				<?php	
					$qry1="SELECT c_id FROM customer";
					$result1= $conn->query($qry1);
					if ($result1->num_rows > 0) {
						while($row1 = $result1->fetch_assoc()) {
							echo "<option>".$row1["c_id"]."</option>";
						}
					}
				?>
			</select>
			<input type="submit" name="custadd" value="Create Sale Record">
		</form>
	
    <?php
			
		if(isset($_GET['sid'])) 
		{
			$sid=$_GET['sid'];
		}
		
		if(isset($_POST['cid']))
			$cid=$_POST['cid'];
		
		if(isset($_POST['custadd'])) {
				$emp_id = $_SESSION['user'];
				if ($emp_id == 'admin') {
					$emp_id = 1; // Map admin to the Admin Employee ID
				}
				$qry2="INSERT INTO sales(c_id,e_id) VALUES ('$cid','$emp_id')";
				if(!($result2=$conn->query($qry2))) {
					echo "<p style='font-size:8; color:red;'>Invalid! Enter valid Customer ID to record Sales.</p>";	
		}}
			
			
	?>
			
		<hr style="border: 1px solid rgba(0,0,0,0.05); margin: 30px 0;">

		<form method="post">
			<label for="med">Select Medicine to Add</label>
			<select id="med" name="med">
				<option value="0" selected="selected">Select Medicine</option>
				<?php	
					$qry3="SELECT med_name FROM meds";
					$result3 = $conn->query($qry3);
					if ($result3->num_rows > 0) {
						while($row4 = $result3->fetch_assoc()) {
							echo "<option>".$row4["med_name"]."</option>";
						}
					}
				?>
			</select>
			<input type="submit" name="search" value="Search Medicine">
		</form>
	</div>
	
	
	<?php
	
		if(isset($_POST['search'])&&! empty($_POST['med'])) {
	
			$med=$_POST['med'];
			
			$qry4="SELECT * FROM meds where med_name='$med'";
			$result4=$conn->query($qry4); 
			$row4 = $result4 -> fetch_row();
					
		}
	?>
			<div class="one row">
			<form method="post">
					<div class="column">
					
					<label for="medid">Medicine ID:</label>
					<input type="number" name="medid" value="<?php echo $row4[0]; ?>"readonly ><br><br>
					
					<label for="mdname">Medicine Name:</label>
					<input type="text" name="mdname" value="<?php echo $row4[1]; ?>" readonly><br><br>
					
					</div>
					<div class="column">
					
					<label for="mcat">Category:</label>
					<input type="text" name="mcat" value="<?php echo $row4[3]; ?>" readonly><br><br>
					
					<label for="mloc">Location:</label>
					<input type="text" name="mloc" value="<?php echo $row4[5]; ?>" readonly><br><br>
					
					</div>
					<div class="column">
					
					<label for="mqty">Quantity Available:</label>
					<input type="number" name="mqty" value="<?php echo $row4[2]; ?>" readonly><br><br>
					
					<label for="mprice">Price of One Unit:</label>
					<input type="number" name="mprice" value="<?php echo $row4[4]; ?>" readonly><br><br>
					
					</div>
					<label for="mcqty">Quantity Required:</label>
					<input type="number" name="mcqty">
					&nbsp;&nbsp;&nbsp;
					<input type="submit" name="add" value="Add Medicine">&nbsp;&nbsp;&nbsp;
			
	<?php
		
		if(isset($_POST['add'])) {
			
				$qry5="select sale_id from sales ORDER BY sale_id DESC LIMIT 1";
				$result5=$conn->query($qry5); 
				$row5=$result5->fetch_row();
				$sid=$row5[0];
				echo mysqli_error($conn);
		
				$mid=$_POST['medid'];
				$aqty=$_POST['mqty'];
				$qty=$_POST['mcqty'];
				
				if($qty>$aqty||$qty==0)
				{echo "QUANTITY INVALID!";}
				else {
				$price=$_POST['mprice']*$qty;
				$qry6="INSERT INTO sales_items(`sale_id`,`med_id`,`sale_qty`,`tot_price`) VALUES($sid,$mid,$qty,$price)";
				$result6 = mysqli_query($conn,$qry6);
				echo mysqli_error($conn);
				
				echo "<br><br> <center>";
				echo "<a class='button1 view-btn' href=pharm-pos2.php?sid=".$sid.">View Order</a>";
				echo "</center>";
				}
		}	
	?>
		
		</form>
	</div>
	
</body>



</html>