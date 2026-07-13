<?php
include "config.php";

if(isset($_GET['sid'])) {
    $sid = $_GET['sid'];
} else {
    die("Error: No Sale ID provided.");
}

// Fetch Sale details
$sale_qry = "SELECT S_DATE, TOTAL_AMT, C_ID FROM sales WHERE SALE_ID = $sid";
$sale_res = $conn->query($sale_qry);
$sale_row = $sale_res->fetch_assoc();
$s_date = $sale_row['S_DATE'];
$total_amt = $sale_row['TOTAL_AMT'];
$c_id = $sale_row['C_ID'];

// Fetch Customer details
$cust_name = "Unknown";
if ($c_id) {
    $cust_qry = "SELECT C_FNAME, C_LNAME FROM customer WHERE C_ID = $c_id";
    $cust_res = $conn->query($cust_qry);
    if ($cust_res && $cust_res->num_rows > 0) {
        $cust_row = $cust_res->fetch_assoc();
        $cust_name = $cust_row['C_FNAME'] . " " . $cust_row['C_LNAME'];
    }
}

// Fetch items
$items_qry = "SELECT s.SALE_QTY, s.TOT_PRICE, m.MED_NAME, m.MED_PRICE 
              FROM sales_items s 
              JOIN meds m ON s.MED_ID = m.MED_ID 
              WHERE s.SALE_ID = $sid";
$items_res = $conn->query($items_qry);
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
	<meta http-equiv='Content-Type' content='text/html; charset=UTF-8' />
	<title>Invoice - <?php echo $sid; ?></title>
	<link rel='stylesheet' type='text/css' href='css/style.css' />
	<link rel='stylesheet' type='text/css' href='css/print.css' media="print" />
	<script type='text/javascript' src='js/jquery-1.3.2.min.js'></script>
	<script type='text/javascript' src='js/example.js'></script>
    <style>
        .no-print { display: block; text-align: center; margin: 20px 0; }
        @media print { .no-print { display: none; } }
        .print-btn {
            background: linear-gradient(135deg, #3b82f6, #2563eb);
            color: white;
            padding: 12px 24px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            font-weight: bold;
            box-shadow: 0 4px 15px rgba(37, 99, 235, 0.4);
        }
        .dashboard-btn {
            background: #475569;
            color: white;
            padding: 12px 24px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            font-weight: bold;
            margin-left: 10px;
            text-decoration: none;
        }
    </style>
</head>
<body>

    <div class="no-print">
        <button class="print-btn" onclick="window.print()">Print Invoice</button>
        <a href="dashboard.php" class="dashboard-btn">Back to Dashboard</a>
    </div>

	<div id="page-wrap">

		<textarea id="header">Avika Pharmacy</textarea>
		
		<div id="identity">
            <textarea id="address">AVIKA PHARMACY
URWASTORE, PIN-575004

Phone: +91 9748944012</textarea>
            <div style="clear:both"></div>
		
            <div id="customer">
                <textarea id="customer-title">Customer: <?php echo htmlspecialchars($cust_name); ?></textarea>

                <table id="meta">
                    <tr>
                        <td class="meta-head">Invoice #</td>
                        <td><textarea><?php echo $sid; ?></textarea></td>
                    </tr>
                    <tr>
                        <td class="meta-head">Date</td>
                        <td><textarea id="date"><?php echo $s_date; ?></textarea></td>
                    </tr>
                    <tr>
                        <td class="meta-head">Amount Due</td>
                        <td><div class="due">₹<?php echo number_format($total_amt, 2); ?></div></td>
                    </tr>
                </table>
            </div>
		</div>
		
		<table id="items">
		  <tr>
		      <th>Item</th>
		      <th>Description</th>
		      <th>Unit Cost</th>
		      <th>Quantity</th>
		      <th>Price</th>
		  </tr>
		  
          <?php
          if ($items_res && $items_res->num_rows > 0) {
              while($row = $items_res->fetch_assoc()) {
                  echo '<tr class="item-row">';
                  echo '<td class="item-name"><div class="delete-wpr"><textarea>'.htmlspecialchars($row['MED_NAME']).'</textarea><a class="delete" href="javascript:;" title="Remove row">X</a></div></td>';
                  echo '<td class="description"><textarea>Medicine</textarea></td>';
                  echo '<td><textarea class="cost">₹'.number_format($row['MED_PRICE'], 2).'</textarea></td>';
                  echo '<td><textarea class="qty">'.$row['SALE_QTY'].'</textarea></td>';
                  echo '<td><span class="price">₹'.number_format($row['TOT_PRICE'], 2).'</span></td>';
                  echo '</tr>';
              }
          }
          ?>
		  
		  <tr id="hiderow">
		    <td colspan="5"><a id="addrow" href="javascript:;" title="Add a row">Add a row</a></td>
		  </tr>
		  
		  <tr>
		      <td colspan="2" class="blank"> </td>
		      <td colspan="2" class="total-line">Subtotal</td>
		      <td class="total-value"><div id="subtotal">₹<?php echo number_format($total_amt, 2); ?></div></td>
		  </tr>
		  <tr>
		      <td colspan="2" class="blank"> </td>
		      <td colspan="2" class="total-line">Total</td>
		      <td class="total-value"><div id="total">₹<?php echo number_format($total_amt, 2); ?></div></td>
		  </tr>
		  <tr>
		      <td colspan="2" class="blank"> </td>
		      <td colspan="2" class="total-line">Amount Paid</td>
		      <td class="total-value"><textarea id="paid">₹<?php echo number_format($total_amt, 2); ?></textarea></td>
		  </tr>
		  <tr>
		      <td colspan="2" class="blank"> </td>
		      <td colspan="2" class="total-line balance">Balance Due</td>
		      <td class="total-value balance"><div class="due">₹0.00</div></td>
		  </tr>
		
		</table>
		
		<div id="terms">
		  <h5>Terms</h5>
		  <textarea>GOODS ONCE SOLD CANNOT BE TAKEN BACK. THANK YOU FOR VISITING!</textarea>
		</div>
	
	</div>
</body>
</html>
