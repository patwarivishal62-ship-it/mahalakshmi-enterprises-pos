<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Untitled Document</title>
</head>

<body>
<?PHP

include 'rupees.php';

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "cardio";

$seller = $_POST['seller'];
$po_no = $_POST['po_no'];
$po_date = $_POST['po_date'];
$shipping_address = $_POST['shipping_address'];









$prod_1 = $_POST['prod_1'];
$prod_1_qty = $_POST['prod_1_qty'];
$prod_1_unit = $_POST['prod_1_unit'];
$prod_1_rate = $_POST['prod_1_rate'];





$prod_2 = $_POST['prod_2'];
$prod_2_qty = $_POST['prod_2_qty'];
$prod_2_unit = $_POST['prod_2_unit'];
$prod_2_rate = $_POST['prod_2_rate'];




$prod_3 = $_POST['prod_3'];
$prod_3_qty = $_POST['prod_3_qty'];
$prod_3_unit = $_POST['prod_3_unit'];
$prod_3_rate = $_POST['prod_3_rate'];




$prod_4 = $_POST['prod_4'];
$prod_4_qty = $_POST['prod_4_qty'];
$prod_4_unit = $_POST['prod_4_unit'];
$prod_4_rate = $_POST['prod_4_rate'];




$prod_5 = $_POST['prod_5'];
$prod_5_qty = $_POST['prod_5_qty'];
$prod_5_unit = $_POST['prod_5_unit'];
$prod_5_rate = $_POST['prod_5_rate'];



$prod_6 = $_POST['prod_6'];
$prod_6_qty = $_POST['prod_6_qty'];
$prod_6_unit = $_POST['prod_6_unit'];
$prod_6_rate = $_POST['prod_6_rate'];



$prod_7 = $_POST['prod_7'];
$prod_7_qty = $_POST['prod_7_qty'];
$prod_7_unit = $_POST['prod_7_unit'];
$prod_7_rate = $_POST['prod_7_rate'];




$prod_8 = $_POST['prod_8'];
$prod_8_qty = $_POST['prod_8_qty'];
$prod_8_unit = $_POST['prod_8_unit'];
$prod_8_rate = $_POST['prod_8_rate'];




$vat_value = $_POST['vat_value'];
$vat_amt = $_POST['vat_amt'];
$shipping_chgs = $_POST['shipping_chgs'];
$grand_total = (float)$_POST['grand_total'];
$rupees_in_words = $_POST['rupees_in_words'];



// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);
// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($prod_1_qty == "") { $prod_1_total = "";} else {
$prod_1_total = (float)$prod_1_qty * (float)$prod_1_rate;
}
if ($prod_2_qty == "") { $prod_2_total = "";} else {
$prod_2_total = (float)$prod_2_qty * (float)$prod_2_rate;
}
if ($prod_3_qty == '') { $prod_3_total = '';} else {
$prod_3_total = (float)$prod_3_qty * (float)$prod_3_rate;
}
if ($prod_4_qty == "") { $prod_4_total = "";} else {
$prod_4_total = (float)$prod_4_qty * (float)$prod_4_rate;
}
if ($prod_5_qty == "") { $prod_5_total = "";} else {
$prod_5_total = (float)$prod_5_qty * (float)$prod_5_rate;
}
if ($prod_6_qty == "") { $prod_6_total = "";} else {
$prod_6_total = (float)$prod_6_qty * (float)$prod_6_rate;
}
if ($prod_7_qty == "") { $prod_7_total = "";} else {
$prod_7_total = (float)$prod_7_qty * (float)$prod_7_rate;
}
if ($prod_8_qty == "") { $prod_8_total = "";} else {
$prod_8_total = (float)$prod_8_qty * (float)$prod_8_rate;
}













$total = (float)$prod_1_total + (float)$prod_2_total + (float)$prod_3_total + (float)$prod_4_total + (float)$prod_5_total + (float)$prod_6_total + (float)$prod_7_total + (float)$prod_8_total;



$vat_amt = ($total*$vat_value)/100;

$grand_total = (float)$total + (float)$vat_amt;




 


//echo "Rupees "."  ".$rupees ;


 
// include class
require_once('Numbers/Words.php');
 
// create object
$nw = new Numbers_Words();
 
// convert to string
 $nw->toWords($grand_total);
 
$rupees_in_words=$nw->toWords($grand_total);


$sql = "INSERT INTO purchase_invoice (seller, shipping_address, po_no, po_date, prod_1, prod_2, prod_3, prod_4, prod_5, prod_6, prod_7, prod_8, prod_1_qty, prod_2_qty, prod_3_qty, prod_4_qty, prod_5_qty, prod_6_qty, prod_7_qty, prod_8_qty, prod_1_unit, prod_2_unit, prod_3_unit, prod_4_unit, prod_5_unit, prod_6_unit, prod_7_unit, prod_8_unit, prod_1_rate, prod_2_rate, prod_3_rate, prod_4_rate, prod_5_rate, prod_6_rate, prod_7_rate, prod_8_rate, prod_1_total, prod_2_total, prod_3_total, prod_4_total, prod_5_total, prod_6_total, prod_7_total, prod_8_total, total, vat_value, vat_amt, grand_total, rupees_in_words)

VALUES 

('$seller', '$shipping_address', '$po_no', '$po_date', '$prod_1', '$prod_2', '$prod_3', '$prod_4', '$prod_5', '$prod_6', '$prod_7', '$prod_8', '$prod_1_qty', '$prod_2_qty', '$prod_3_qty', '$prod_4_qty', '$prod_5_qty', '$prod_6_qty', '$prod_7_qty', '$prod_8_qty', '$prod_1_unit', '$prod_2_unit', '$prod_3_unit', '$prod_4_unit', '$prod_5_unit', '$prod_6_unit', '$prod_7_unit', '$prod_8_unit', '$prod_1_rate', '$prod_2_rate', '$prod_3_rate', '$prod_4_rate', '$prod_5_rate', '$prod_6_rate', '$prod_7_rate', '$prod_8_rate', '$prod_1_total', '$prod_2_total', '$prod_3_total', '$prod_4_total', '$prod_5_total', '$prod_6_total', '$prod_7_total', '$prod_8_total', '$total', '$vat_value', '$vat_amt', '$grand_total', '$rupees_in_words')";




if ($conn->query($sql) === TRUE) {
    echo "New record created successfully"."<br>";
	



} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$con=mysqli_connect('localhost','root', '', 'cardio') or die('Error while connection establish'.mysqli_error($con));
$prod_1=$_POST["prod_1"];
$prod_1_qty=$_POST["prod_1_qty"];

$prod_2=$_POST["prod_2"];
$prod_2_qty=$_POST["prod_2_qty"];

$prod_3=$_POST["prod_3"];
$prod_3_qty=$_POST["prod_3_qty"];

$prod_4=$_POST["prod_4"];
$prod_4_qty=$_POST["prod_4_qty"];

$prod_5=$_POST["prod_5"];
$prod_5_qty=$_POST["prod_5_qty"];

$prod_6=$_POST["prod_6"];
$prod_6_qty=$_POST["prod_6_qty"];

$prod_7=$_POST["prod_7"];
$prod_7_qty=$_POST["prod_7_qty"];

$prod_8=$_POST["prod_8"];
$prod_8_qty=$_POST["prod_8_qty"];

$qry="UPDATE  stock SET qty=qty+$prod_1_qty WHERE products='$prod_1'";
$qry2="UPDATE stock SET qty=qty+$prod_2_qty WHERE products='$prod_2'";
$qry3="UPDATE stock SET qty=qty+$prod_3_qty WHERE products='$prod_3'";
$qry4="UPDATE stock SET qty=qty+$prod_4_qty WHERE products='$prod_4'";
$qry5="UPDATE stock SET qty=qty+$prod_5_qty WHERE products='$prod_5'";
$qry6="UPDATE stock SET qty=qty+$prod_6_qty WHERE products='$prod_6'";
$qry7="UPDATE stock SET qty=qty+$prod_7_qty WHERE products='$prod_7'";
$qry8="UPDATE stock SET qty=qty+$prod_8_qty WHERE products='$prod_8'";


echo $qry;


mysqli_query($con, $qry);
mysqli_query($con, $qry2);
mysqli_query($con, $qry3);
mysqli_query($con, $qry4);
mysqli_query($con, $qry5);
mysqli_query($con, $qry6);
mysqli_query($con, $qry7);
mysqli_query($con, $qry8);
	


$conn->close();

?> 
<?php
/* Redirect browser */
//header("Location: http://localhost/cardio12/purchase_invoice_list.php");
 
/* Make sure that code below does not get executed when we redirect. */
exit;
?>
</body>
</html>