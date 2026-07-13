<div class="sidenav">
	<h2 style="font-family:'Inter', sans-serif; color:white; text-align:center;"> Avika Pharmacy </h2>
	<br><br><br><br>
	<a href="dashboard.php">Dashboard</a>
	
	<button class="dropdown-btn">Inventory <i class="down"></i></button>
	<div class="dropdown-container">
		<a href="inventory-add.php">Add New Medicine</a>
		<a href="inventory-view.php">Manage Inventory</a>
	</div>
	
	<button class="dropdown-btn">Suppliers <i class="down"></i></button>
	<div class="dropdown-container">
		<a href="supplier-add.php">Add New Supplier</a>
		<a href="supplier-view.php">Manage Suppliers</a>
	</div>
	
	<button class="dropdown-btn">Stock Purchase <i class="down"></i></button>
	<div class="dropdown-container">
		<a href="purchase-add.php">Add New Purchase</a>
		<a href="purchase-view.php">Manage Purchases</a>
	</div>
	
	<button class="dropdown-btn">Employees <i class="down"></i></button>
	<div class="dropdown-container">
		<a href="employee-add.php">Add New Employee</a>
		<a href="employee-view.php">Manage Employees</a>
	</div>			
	
	<button class="dropdown-btn">Customers <i class="down"></i></button>
	<div class="dropdown-container">
		<a href="customer-add.php">Add New Customer</a>
		<a href="customer-view.php">Manage Customers</a>
	</div>
	
	<a href="pos1.php" style="color: #3b82f6; font-weight: bold;">➕ New Sales (POS)</a>
	<a href="sales-view.php">View Sales Invoice Details</a>
	<a href="salesitems-view.php">View Sold Products Details</a>
			
	<button class="dropdown-btn">Medicine details <i class="down"></i></button>
	<div class="dropdown-container">
		<a href="stockreport.php">Medicines - Low Stock</a>
		<a href="expiryreport.php">Medicines - Soon to Expire</a>
		<a href="salesreport.php">Transactions Reports</a>				
	</div>		
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
	var dropdown = document.getElementsByClassName("dropdown-btn");
	var i;
	for (i = 0; i < dropdown.length; i++) {
	  dropdown[i].addEventListener("click", function() {
		  this.classList.toggle("active");
		  var dropdownContent = this.nextElementSibling;
		  if (dropdownContent.style.display === "block") {
			  dropdownContent.style.display = "none";
		  } else {
			  dropdownContent.style.display = "block";
		  }
	  });
	}
});
</script>
