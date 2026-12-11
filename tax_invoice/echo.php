<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Untitled Document</title>
</head>

<body>
<?PHP

error_reporting(0);
include 'rupees.php';

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "cardio";
$party_name = $_POST['party_name'];
$party_address = $_POST['party_address'];
$dc_no = $_POST['dc_no'];
$dc_date = $_POST['dc_date'];
$invoice_no = $_POST['invoice_no'];
$invoice_date = $_POST['invoice_date'];
$order_no = $_POST['order_no'];
$order_date = $_POST['order_date'];
$tin_no = $_POST['tin_no'];

$transporter = $_POST['transporter'];
$vehicle_no = $_POST['vehicle_no'];
$state_code = $_POST['state_code'];
$shipping = $_POST['shipping'];


$prod_1 = $_POST['prod_1'];
$prod_1_hsn = $_POST['prod_1_hsn'];
$prod_1_qty = $_POST['prod_1_qty'];
$prod_1_unit = $_POST['prod_1_unit'];
$prod_1_rate = $_POST['prod_1_rate'];
$prod_1_total = $_POST['prod_1_total'];
$prod_1_cgst = $_POST['prod_1_cgst'];
$prod_1_sgst = $_POST['prod_1_sgst'];
$prod_1_igst = $_POST['prod_1_igst'];
$prod_1_cgst_amt = $_POST['prod_1_cgst_amt'];
$prod_1_sgst_amt = $_POST['prod_1_sgst_amt'];
$prod_1_igst_amt = $_POST['prod_1_igst_amt'];
$prod_1_gtotal = (float)$_POST['prod_1_gtotal'];



$prod_2 = $_POST['prod_2'];
$prod_2_hsn = $_POST['prod_2_hsn'];
$prod_2_qty = $_POST['prod_2_qty'];
$prod_2_unit = $_POST['prod_2_unit'];
$prod_2_rate = $_POST['prod_2_rate'];
$prod_2_total = $_POST['prod_2_total'];
$prod_2_cgst = $_POST['prod_2_cgst'];
$prod_2_sgst = $_POST['prod_2_sgst'];
$prod_2_igst = $_POST['prod_2_igst'];
$prod_2_cgst_amt = $_POST['prod_2_cgst_amt'];
$prod_2_sgst_amt = $_POST['prod_2_sgst_amt'];
$prod_2_igst_amt = $_POST['prod_2_igst_amt'];
$prod_2_gtotal = (float)$_POST['prod_2_gtotal'];



$prod_3 = $_POST['prod_3'];
$prod_3_hsn = $_POST['prod_3_hsn'];
$prod_3_qty = $_POST['prod_3_qty'];
$prod_3_unit = $_POST['prod_3_unit'];
$prod_3_rate = $_POST['prod_3_rate'];
$prod_3_total = $_POST['prod_3_total'];
$prod_3_cgst = $_POST['prod_3_cgst'];
$prod_3_sgst = $_POST['prod_3_sgst'];
$prod_3_igst = $_POST['prod_3_igst'];
$prod_3_cgst_amt = $_POST['prod_3_cgst_amt'];
$prod_3_sgst_amt = $_POST['prod_3_sgst_amt'];
$prod_3_igst_amt = $_POST['prod_3_igst_amt'];
$prod_3_gtotal = (float)$_POST['prod_3_gtotal'];



$prod_4 = $_POST['prod_4'];
$prod_4_hsn = $_POST['prod_4_hsn'];
$prod_4_qty = $_POST['prod_4_qty'];
$prod_4_unit = $_POST['prod_4_unit'];
$prod_4_rate = $_POST['prod_4_rate'];
$prod_4_total = $_POST['prod_4_total'];
$prod_4_cgst = $_POST['prod_4_cgst'];
$prod_4_sgst = $_POST['prod_4_sgst'];
$prod_4_igst = $_POST['prod_4_igst'];
$prod_4_cgst_amt = $_POST['prod_4_cgst_amt'];
$prod_4_sgst_amt = $_POST['prod_4_sgst_amt'];
$prod_4_igst_amt = $_POST['prod_4_igst_amt'];
$prod_4_gtotal = (float)$_POST['prod_4_gtotal'];



$prod_5 = $_POST['prod_5'];
$prod_5_hsn = $_POST['prod_5_hsn'];
$prod_5_qty = $_POST['prod_5_qty'];
$prod_5_unit = $_POST['prod_5_unit'];
$prod_5_rate = $_POST['prod_5_rate'];
$prod_5_total = $_POST['prod_5_total'];
$prod_5_cgst = $_POST['prod_5_cgst'];
$prod_5_sgst = $_POST['prod_5_sgst'];
$prod_5_igst = $_POST['prod_5_igst'];
$prod_5_cgst_amt = $_POST['prod_5_cgst_amt'];
$prod_5_sgst_amt = $_POST['prod_5_sgst_amt'];
$prod_5_igst_amt = $_POST['prod_5_igst_amt'];
$prod_5_gtotal = (float)$_POST['prod_5_gtotal'];



$prod_6 = $_POST['prod_6'];
$prod_6_hsn = $_POST['prod_6_hsn'];
$prod_6_qty = $_POST['prod_6_qty'];
$prod_6_unit = $_POST['prod_6_unit'];
$prod_6_rate = $_POST['prod_6_rate'];
$prod_6_total = $_POST['prod_6_total'];
$prod_6_cgst = $_POST['prod_6_cgst'];
$prod_6_sgst = $_POST['prod_6_sgst'];
$prod_6_igst = $_POST['prod_6_igst'];
$prod_6_cgst_amt = $_POST['prod_6_cgst_amt'];
$prod_6_sgst_amt = $_POST['prod_6_sgst_amt'];
$prod_6_igst_amt = $_POST['prod_6_igst_amt'];
$prod_6_gtotal = (float)$_POST['prod_6_gtotal'];



$prod_7 = $_POST['prod_7'];
$prod_7_hsn = $_POST['prod_7_hsn'];
$prod_7_qty = $_POST['prod_7_qty'];
$prod_7_unit = $_POST['prod_7_unit'];
$prod_7_rate = $_POST['prod_7_rate'];
$prod_7_total = $_POST['prod_7_total'];
$prod_7_cgst = $_POST['prod_7_cgst'];
$prod_7_sgst = $_POST['prod_7_sgst'];
$prod_7_igst = $_POST['prod_7_igst'];
$prod_7_cgst_amt = $_POST['prod_7_cgst_amt'];
$prod_7_sgst_amt = $_POST['prod_7_sgst_amt'];
$prod_7_igst_amt = $_POST['prod_7_igst_amt'];
$prod_7_gtotal = (float)$_POST['prod_7_gtotal'];



$prod_8 = $_POST['prod_8'];
$prod_8_hsn = $_POST['prod_8_hsn'];
$prod_8_qty = $_POST['prod_8_qty'];
$prod_8_unit = $_POST['prod_8_unit'];
$prod_8_rate = $_POST['prod_8_rate'];
$prod_8_total = $_POST['prod_8_total'];
$prod_8_cgst = $_POST['prod_8_cgst'];
$prod_8_sgst = $_POST['prod_8_sgst'];
$prod_8_igst = $_POST['prod_8_igst'];
$prod_8_cgst_amt = $_POST['prod_8_cgst_amt'];
$prod_8_sgst_amt = $_POST['prod_8_sgst_amt'];
$prod_8_igst_amt = $_POST['prod_8_igst_amt'];
$prod_8_gtotal = (float)$_POST['prod_8_gtotal'];



$vat = $_POST['vat'];
$grand_total = (float)$_POST['grand_total'];
$vat_amt = $_POST['vat_amt'];
$invoice_type = $_POST['invoice_type'];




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

if ($prod_1_qty == "") { $prod_1_cgst_amt = "";} else {
$prod_1_cgst_amt = ($prod_1_total*$prod_1_cgst)/100;}
if ($prod_2_qty == "") { $prod_2_cgst_amt = "";} else {
$prod_2_cgst_amt = ($prod_2_total*$prod_2_cgst)/100;}
if ($prod_3_qty == "") { $prod_3_cgst_amt = "";} else {
$prod_3_cgst_amt = ($prod_3_total*$prod_3_cgst)/100;}
if ($prod_4_qty == "") { $prod_4_cgst_amt = "";} else {
$prod_4_cgst_amt = ($prod_4_total*$prod_4_cgst)/100;}
if ($prod_5_qty == "") { $prod_5_cgst_amt = "";} else {
$prod_5_cgst_amt = ($prod_5_total*$prod_5_cgst)/100;}
if ($prod_6_qty == "") { $prod_6_cgst_amt = "";} else {
$prod_6_cgst_amt = ($prod_6_total*$prod_6_cgst)/100;}
if ($prod_7_qty == "") { $prod_7_cgst_amt = "";} else {
$prod_7_cgst_amt = ($prod_7_total*$prod_7_cgst)/100;}
if ($prod_8_qty == "") { $prod_8_cgst_amt = "";} else {
$prod_8_cgst_amt = ($prod_8_total*$prod_8_cgst)/100;}



if ($prod_1_qty == "") { $prod_1_sgst_amt = "";} else {
$prod_1_sgst_amt = ($prod_1_total*$prod_1_sgst)/100;}
if ($prod_2_qty == "") { $prod_2_sgst_amt = "";} else {
$prod_2_sgst_amt = ($prod_2_total*$prod_2_sgst)/100;}
if ($prod_3_qty == "") { $prod_3_sgst_amt = "";} else {
$prod_3_sgst_amt = ($prod_3_total*$prod_3_sgst)/100;}
if ($prod_4_qty == "") { $prod_4_sgst_amt = "";} else {
$prod_4_sgst_amt = ($prod_4_total*$prod_4_sgst)/100;}
if ($prod_5_qty == "") { $prod_5_sgst_amt = "";} else {
$prod_5_sgst_amt = ($prod_5_total*$prod_5_sgst)/100;}
if ($prod_6_qty == "") { $prod_6_sgst_amt = "";} else {
$prod_6_sgst_amt = ($prod_6_total*$prod_6_sgst)/100;}
if ($prod_7_qty == "") { $prod_7_sgst_amt = "";} else {
$prod_7_sgst_amt = ($prod_7_total*$prod_7_sgst)/100;}
if ($prod_8_qty == "") { $prod_8_sgst_amt = "";} else {
$prod_8_sgst_amt = ($prod_8_total*$prod_8_sgst)/100;}




if ($prod_1_qty == "") { $prod_1_igst_amt = "";} else {
$prod_1_igst_amt = ($prod_1_total*$prod_1_igst)/100;}
if ($prod_2_qty == "") { $prod_2_igst_amt = "";} else {
$prod_2_igst_amt = ($prod_2_total*$prod_2_igst)/100;}
if ($prod_3_qty == "") { $prod_3_igst_amt = "";} else {
$prod_3_igst_amt = ($prod_3_total*$prod_3_igst)/100;}
if ($prod_4_qty == "") { $prod_4_igst_amt = "";} else {
$prod_4_igst_amt = ($prod_4_total*$prod_4_igst)/100;}
if ($prod_5_qty == "") { $prod_5_igst_amt = "";} else {
$prod_5_igst_amt = ($prod_5_total*$prod_5_igst)/100;}
if ($prod_6_qty == "") { $prod_6_igst_amt = "";} else {
$prod_6_igst_amt = ($prod_6_total*$prod_6_igst)/100;}
if ($prod_7_qty == "") { $prod_7_igst_amt = "";} else {
$prod_7_igst_amt = ($prod_7_total*$prod_7_igst)/100;}
if ($prod_8_qty == "") { $prod_8_igst_amt = "";} else {
$prod_8_igst_amt = ($prod_8_total*$prod_8_igst)/100;}



if ($prod_1_qty == "") { $prod_1_gtotal = ""; } else { 
$prod_1_gtotal = (float)$prod_1_total + (float)$prod_1_cgst_amt +(float)$prod_1_sgst_amt + (float)$prod_1_igst_amt;}
if ($prod_2_qty == "") { $prod_2_gtotal = ""; } else { 
$prod_2_gtotal = (float)$prod_2_total + (float)$prod_2_cgst_amt +(float)$prod_2_sgst_amt + (float)$prod_2_igst_amt;}
if ($prod_3_qty == "") { $prod_3_gtotal = ""; } else { 
$prod_3_gtotal = (float)$prod_3_total + (float)$prod_3_cgst_amt +(float)$prod_3_sgst_amt + (float)$prod_3_igst_amt;}
if ($prod_4_qty == "") { $prod_4_gtotal = ""; } else { 
$prod_4_gtotal = (float)$prod_4_total + (float)$prod_4_cgst_amt +(float)$prod_4_sgst_amt + (float)$prod_4_igst_amt;}
if ($prod_5_qty == "") { $prod_5_gtotal = ""; } else { 
$prod_5_gtotal = (float)$prod_5_total + (float)$prod_5_cgst_amt +(float)$prod_5_sgst_amt + (float)$prod_5_igst_amt;}
if ($prod_6_qty == "") { $prod_6_gtotal = ""; } else { 
$prod_6_gtotal = (float)$prod_6_total + (float)$prod_6_cgst_amt +(float)$prod_6_sgst_amt + (float)$prod_6_igst_amt;}
if ($prod_7_qty == "") { $prod_7_gtotal = ""; } else { 
$prod_7_gtotal = (float)$prod_7_total + (float)$prod_7_cgst_amt +(float)$prod_7_sgst_amt + (float)$prod_7_igst_amt;}
if ($prod_8_qty == "") { $prod_8_gtotal = ""; } else { 
$prod_8_gtotal = (float)$prod_8_total + (float)$prod_8_cgst_amt +(float)$prod_8_sgst_amt + (float)$prod_8_igst_amt;}



$cgst_total = (float)$prod_1_cgst_amt + (float)$prod_2_cgst_amt + (float)$prod_3_cgst_amt + (float)$prod_4_cgst_amt + (float)$prod_5_cgst_amt + (float)$prod_6_cgst_amt + (float)$prod_7_cgst_amt + (float)$prod_8_cgst_amt;

$sgst_total = (float)$prod_1_sgst_amt + (float)$prod_2_sgst_amt + (float)$prod_3_sgst_amt + (float)$prod_4_sgst_amt + (float)$prod_5_sgst_amt + (float)$prod_6_sgst_amt + (float)$prod_7_sgst_amt + (float)$prod_8_sgst_amt;

$igst_total = (float)$prod_1_igst_amt + (float)$prod_2_igst_amt + (float)$prod_3_igst_amt + (float)$prod_4_igst_amt + (float)$prod_5_igst_amt + (float)$prod_6_igst_amt + (float)$prod_7_igst_amt + (float)$prod_8_igst_amt;


$total_gst = (float)$cgst_total + (float)$sgst_total + (float)$igst_total;

$rnd = (float)$prod_1_gtotal + (float)$prod_2_gtotal + (float)$prod_3_gtotal + (float)$prod_4_gtotal + (float)$prod_5_gtotal + (float)$prod_6_gtotal + (float)$prod_7_gtotal + (float)$prod_8_gtotal;

$grand_grand_total = round($rnd);


 


//echo "Rupees "."  ".$rupees ;


 
// include class
require_once('Numbers/Words.php');
 
// create object
$nw = new Numbers_Words();
 
// convert to string
 $nw->toWords($grand_grand_total);
 
$rupees_in_words=$nw->toWords($grand_grand_total);


$sql = "INSERT INTO tax_invoice (party_name, party_address, invoice_no, invoice_date, dc_no, dc_date, order_no, order_date, tin_no, shipping, prod_1, prod_2, prod_3, prod_4, prod_5, prod_6, prod_7, prod_8, prod_1_qty, prod_2_qty, prod_3_qty, prod_4_qty, prod_5_qty, prod_6_qty, prod_7_qty, prod_8_qty, prod_1_unit, prod_2_unit, prod_3_unit, prod_4_unit, prod_5_unit, prod_6_unit, prod_7_unit, prod_8_unit, prod_1_rate, prod_2_rate, prod_3_rate, prod_4_rate, prod_5_rate, prod_6_rate, prod_7_rate, prod_8_rate, prod_1_total, prod_2_total, prod_3_total, prod_4_total, prod_5_total, prod_6_total, prod_7_total, prod_8_total, vat, vat_amt, grand_total, rupees_in_words, prod_1_cgst, prod_2_cgst, prod_3_cgst, prod_4_cgst, prod_5_cgst, prod_6_cgst, prod_7_cgst, prod_8_cgst, prod_1_sgst, prod_2_sgst, prod_3_sgst, prod_4_sgst, prod_5_sgst, prod_6_sgst, prod_7_sgst, prod_8_sgst, prod_1_igst, prod_2_igst, prod_3_igst, prod_4_igst, prod_5_igst, prod_6_igst, prod_7_igst, prod_8_igst, prod_1_hsn, prod_2_hsn, prod_3_hsn, prod_4_hsn, prod_5_hsn, prod_6_hsn, prod_7_hsn, prod_8_hsn, prod_1_cgst_amt, prod_2_cgst_amt, prod_3_cgst_amt, prod_4_cgst_amt, prod_5_cgst_amt, prod_6_cgst_amt, prod_7_cgst_amt, prod_8_cgst_amt, prod_1_sgst_amt, prod_2_sgst_amt, prod_3_sgst_amt, prod_4_sgst_amt, prod_5_sgst_amt, prod_6_sgst_amt, prod_7_sgst_amt, prod_8_sgst_amt, prod_1_igst_amt, prod_2_igst_amt, prod_3_igst_amt, prod_4_igst_amt, prod_5_igst_amt, prod_6_igst_amt, prod_7_igst_amt, prod_8_igst_amt, cgst_total, sgst_total, igst_total, prod_1_gtotal, prod_2_gtotal, prod_3_gtotal, prod_4_gtotal, prod_5_gtotal, prod_6_gtotal, prod_7_gtotal, prod_8_gtotal, grand_grand_total, total_gst, transporter, vehicle_no, state_code, total)

VALUES 

('$party_name', '$party_address', '$invoice_no', '$invoice_date', '$dc_no', '$dc_date', '$order_no', '$order_date', '$tin_no', '$shipping', '$prod_1', '$prod_2', '$prod_3', '$prod_4', '$prod_5', '$prod_6', '$prod_7', '$prod_8', '$prod_1_qty', '$prod_2_qty', '$prod_3_qty', '$prod_4_qty', '$prod_5_qty', '$prod_6_qty', '$prod_7_qty', '$prod_8_qty', '$prod_1_unit', '$prod_2_unit', '$prod_3_unit', '$prod_4_unit', '$prod_5_unit', '$prod_6_unit', '$prod_7_unit', '$prod_8_unit', '$prod_1_rate', '$prod_2_rate', '$prod_3_rate', '$prod_4_rate', '$prod_5_rate', '$prod_6_rate', '$prod_7_rate', '$prod_8_rate', '$prod_1_total', '$prod_2_total', '$prod_3_total', '$prod_4_total', '$prod_5_total', '$prod_6_total', '$prod_7_total', '$prod_8_total', '$vat', '$vat_amt', '$grand_total', '$rupees_in_words', '$prod_1_cgst', '$prod_2_cgst', '$prod_3_cgst', '$prod_4_cgst', '$prod_5_cgst', '$prod_6_cgst', '$prod_7_cgst', '$prod_8_cgst', '$prod_1_sgst', '$prod_2_sgst', '$prod_3_sgst', '$prod_4_sgst', '$prod_5_sgst', '$prod_6_sgst', '$prod_7_sgst', '$prod_8_sgst', '$prod_1_igst', '$prod_2_igst', '$prod_3_igst', '$prod_4_igst', '$prod_5_igst', '$prod_6_igst', '$prod_7_igst', '$prod_8_igst', '$prod_1_hsn', '$prod_2_hsn', '$prod_3_hsn', '$prod_4_hsn', '$prod_5_hsn', '$prod_6_hsn', '$prod_7_hsn', '$prod_8_hsn', '$prod_1_cgst_amt', '$prod_2_cgst_amt', '$prod_3_cgst_amt', '$prod_4_cgst_amt', '$prod_5_cgst_amt', '$prod_6_cgst_amt', '$prod_7_cgst_amt', '$prod_8_cgst_amt', '$prod_1_sgst_amt', '$prod_2_sgst_amt', '$prod_3_sgst_amt', '$prod_4_sgst_amt', '$prod_5_sgst_amt', '$prod_6_sgst_amt', '$prod_7_sgst_amt', '$prod_8_sgst_amt', '$prod_1_igst_amt', '$prod_2_igst_amt', '$prod_3_igst_amt', '$prod_4_igst_amt', '$prod_5_igst_amt', '$prod_6_igst_amt', '$prod_7_igst_amt', '$prod_8_igst_amt', '$cgst_total', '$sgst_total', '$igst_total', '$prod_1_gtotal', '$prod_2_gtotal', '$prod_3_gtotal', '$prod_4_gtotal', '$prod_5_gtotal', '$prod_6_gtotal', '$prod_7_gtotal', '$prod_8_gtotal', '$grand_grand_total', '$total_gst', '$transporter', '$vehicle_no', '$state_code', '$total')";




if ($conn->query($sql) === TRUE) {
   // echo "New record created successfully"."<br>";
	//header("Location: tax_invoice_list.php");




} else {
    //echo "Error: " . $sql . "<br>" . $conn->error;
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

$qry="UPDATE  stock SET qty=qty-$prod_1_qty WHERE products='$prod_1'";
$qry2="UPDATE stock SET qty=qty-$prod_2_qty WHERE products='$prod_2'";
$qry3="UPDATE stock SET qty=qty-$prod_3_qty WHERE products='$prod_3'";
$qry4="UPDATE stock SET qty=qty-$prod_4_qty WHERE products='$prod_4'";
$qry5="UPDATE stock SET qty=qty-$prod_5_qty WHERE products='$prod_5'";
$qry6="UPDATE stock SET qty=qty-$prod_6_qty WHERE products='$prod_6'";
$qry7="UPDATE stock SET qty=qty-$prod_7_qty WHERE products='$prod_7'";
$qry8="UPDATE stock SET qty=qty-$prod_8_qty WHERE products='$prod_8'";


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
header("Location: http://localhost/cardio12/tax_invoice_list.php");
 
/* Make sure that code below does not get executed when we redirect. */
exit;
?>
</body>
</html>