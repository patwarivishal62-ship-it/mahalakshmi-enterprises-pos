<!doctype html>
<html>
<head>
<meta charset="utf-8">

<title>CMS-TAX-INVOICE FORM</title>
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
<script src="http://ajax.googleapis.com/ajax/libs/jquery/1.11.1/jquery.min.js"></script>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.2.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.2.0/css/bootstrap-theme.min.css">
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.2.0/js/bootstrap.min.js"></script>
    <script src="typeahead.min.js"></script>
    
    <script>
    $(document).ready(function(){
    $('input.typeahead').typeahead({
        name: 'typeahead',
        remote:'search.php?key=%QUERY',
        limit : 10
    });
});
    </script>
    

    

    <style type="text/css">
/*.bs-example{
	font-family: sans-serif;
	position: relative;
	margin: 50px;
}
.typeahead, .tt-query, .tt-hint {
	border: 2px solid #CCCCCC;
	border-radius: 8px;
	font-size: 14px;
	height: 30px;
	line-height: 30px;
	outline: medium none;
	padding: 8px 12px;
	width: 270px;
}
.typeahead {
	background-color: #FFFFFF;
}
.typeahead:focus {
	border: 2px solid #0097CF;
	text-align: center;
}
.tt-query {
	box-shadow: 0 1px 1px rgba(0, 0, 0, 0.075) inset;
}
.tt-hint {
	color: #999999;
}
.tt-dropdown-menu {
	background-color: #FFFFFF;
	border: 1px solid rgba(0, 0, 0, 0.2);
	border-radius: 8px;
	box-shadow: 0 5px 10px rgba(0, 0, 0, 0.2);
	margin-top: 12px;
	padding: 8px 0;
	width: 222px;
}
.tt-suggestion {
	font-size: 14px;
	line-height: 24px;
	padding: 3px 20px;
}
.tt-suggestion.tt-is-under-cursor {
	background-color: #0097CF;
	color: #FFFFFF;
}
.tt-suggestion p {
	margin: 0;
}
.tt-hint1 {	border: 2px solid #CCCCCC;
	border-radius: 8px;
	font-size: 14px;
	height: 30px;
	line-height: 30px;
	outline: medium none;
	padding: 8px 12px;
	width: 100px;
}*/

  /* Rounded Corner */
                 /*   .tb3 {
	                  border:1px solid #03F;
	                  border-radius:10px;
	                  height: 30px;
	                  width: auto;
					  
                       }*/
    
    
    .button {
    background-color: #4CAF50; /* Green */
    border: none;
    color: white;
    padding: 15px 32px;
    text-align: center;
    text-decoration: none;
    display: inline-block;
    font-size: 20px;
}

.button1 {
    background-color: #03F; /* Green */
    border: none;
    color: white;
    padding: 15px 32px;
    text-align: center;
    text-decoration: none;
    display: inline-block;
    font-size: 20px;
}
    
    
    </style>

</head>

<body>
<OL class="breadcrumb" style="margin:8px 12px;">
  <LI><A href="/menu.php"><span class="glyphicon glyphicon-home"></span></A></LI>
  <LI><A href="/tax_invoice_list.php">Tax Invoice</A></LI>
  <LI class="active">Add</LI>
</OL>
<table width="%" border="0" align="center" class="table table-striped">
  <tr>
    <td><table width="80%" border="0" align="center">
  <tr>
    <td width="65%"><span style="font-size: 40px; font-family: abril-fatface; font-style: normal; font-weight: 400; color:#66F; text-align:center;">MAHALAKSHMI ENTERPRISES</span></td>
    <td width="35%" style="font-size:24px; color:#C00"><b><u>GST FORM</b></u></td>
  </tr>
  <tr>
    <td colspan="2" align="center"></td>
    </tr>
</table>

<form id="form1" name="form1" method="POST" action="echo.php">
   
      <table width="80%" border="0" align="center">
        <tr>
          <td colspan="4"><span style="padding-top:50px;"> <center>  To: <?php
mysql_connect("localhost", "root", "") or die("Connection Failed");
mysql_select_db("cardio")or die("Connection Failed");
$query = "SELECT customer_name FROM customers";
$result = mysql_query($query);
?>
<select name="party_name" id="party_name" class="tb3"><option></option>
<?php
while ($line = mysql_fetch_array($result, MYSQL_ASSOC)) {
?>

<option> <?php echo $line['customer_name'];?> </option>
 
<?php
}
?>
</select><br>

<?php
mysql_connect("localhost", "root", "") or die("Connection Failed");
mysql_select_db("cardio")or die("Connection Failed");
$query = "SELECT customer_address FROM customers";
$result = mysql_query($query);
?>
<select name="party_address" id="party_address" class="tb3"><option></option>
<?php
while ($line = mysql_fetch_array($result, MYSQL_ASSOC)) {
?>

<option> <?php echo $line['customer_address'];?> </option>
 
<?php
}
?>
</select>
</center></span>

</td>
          </tr>
        <tr>
          <td width="25%" style="padding-top:20px; padding-bottom:20px;">
Inv. No. <input type="text" name="invoice_no" id="invoice_no" class="tb3">
          </td>
          <td>Date :
          <input type="text" name="invoice_date" id="invoice_date" class="tb3"></td>
          <td width="24%">D.C. No.:
            <input type="text" name="dc_no" id="dc_no" class="tb3">
          </td>
          <td width="22%">Date :
          <input type="text" name="dc_date" id="dc_date" class="tb3"></td>
        </tr>
        <tr>
          <td>Order No. 
          <input type="text" name="order_no" id="order_no" class="tb3"></td>
          <td>Date : 
          <input type="text" name="order_date" id="order_date" class="tb3"></td>
          <td colspan="2">Party GST No :
          <input type="text" name="tin_no" id="tin_no" class="tb3"></td>
          <td>Transporter 
          <input type="text" name="transporter" id="transporter" class="tb3"></td>
        </tr>
        
        <tr>
          
          <td>Vehicle No. 
          <input type="text" name="vehicle_no" id="vehicle_no" class="tb3"></td>
          <td colspan="2">State Code:
          <input type="text" name="state_code" id="state_code" class="tb3"></td>
     
           <td>Shipping Details:
      <textarea class="tb3" name="shipping"  id="shipping"rows="1" ></textarea></td>
          
        </tr>
        
        
      </table>
     <table width="80%" border="0" align="center">
        <tr style="text-align: center">
          <td width="35%" style="padding-bottom:25px; padding-top:20px;"><strong>Item Name</strong></td>
          <td width="12%"><strong>HSN Code</strong></td>
          <td width="5%"><strong>QTY.</strong></td>
          <td width="8%"><strong>UNITS</strong></td>
          <td width="10%"><strong>UNIT RATE</strong></td>
          
          <td width="8%"><strong>CGST % </strong></td>
          <td width="8%"><strong>SGST % </strong></td>
          <td width="8%"><strong>IGST % </strong></td>
          
        </tr>
        <tr>
          <td style="text-align: center; padding-top:10px; padding-bottom:20px;"><span style="text-align: left">
            <?php
mysql_connect("localhost", "root", "") or die("Connection Failed");
mysql_select_db("cardio")or die("Connection Failed");
$query = "SELECT products FROM stock";
$result = mysql_query($query);
?>
            <select name="prod_1" id="prod_1" style="text-align:left" class="tb3"><option></option>
              <?php
while ($line = mysql_fetch_array($result, MYSQL_ASSOC)) {
?>

              <option> <?php echo $line['products'];?></option>
              <?php
}
?>
            </select>
          </span></td>
          <td style="text-align: center"><input name="prod_1_hsn" type="text" id="prod_1_hsn" size="10" class="tb3"></td>
          <td style="text-align: center"><input name="prod_1_qty" type="text" id="prod_1_qty" size="10" class="tb3"></td>
          <td style="text-align: center"><?php
mysql_connect("localhost", "root", "") or die("Connection Failed");
mysql_select_db("cardio")or die("Connection Failed");
$query = "SELECT units FROM units";
$result = mysql_query($query);
?>
<select name="prod_1_unit" id="prod_1_unit" class="tb3">
<option selected="selected"> </option>
<?php
while ($line = mysql_fetch_array($result, MYSQL_ASSOC)) {
?>

<option> <?php echo $line['units'];?> </option>
 
<?php
}
?>
</select>

</td>
          <td style="text-align: center"><input name="prod_1_rate" type="text" id="prod_1_rate" size="5" class="tb3"></td>
          
          <td style="text-align: center"><span style="text-align: left">
            <?php
mysql_connect("localhost", "root", "") or die("Connection Failed");
mysql_select_db("cardio")or die("Connection Failed");
$query = "SELECT vat FROM vat";
$result = mysql_query($query);
?>
            <select name="prod_1_cgst" id="prod_1_cgst" style="text-align:left" class="tb3"><option></option>
              <?php
while ($line = mysql_fetch_array($result, MYSQL_ASSOC)) {
?>
              <option> <?php echo $line['vat'];?></option>
              <?php
}
?>
            </select>
          </span></td>
          <td style="text-align: center"><span style="text-align: left">
            <?php
mysql_connect("localhost", "root", "") or die("Connection Failed");
mysql_select_db("cardio")or die("Connection Failed");
$query = "SELECT vat FROM vat";
$result = mysql_query($query);
?>
            <select name="prod_1_sgst" id="prod_1_sgst" style="text-align:left" class="tb3"><option></option>
              <?php
while ($line = mysql_fetch_array($result, MYSQL_ASSOC)) {
?>
              <option> <?php echo $line['vat'];?></option>
              <?php
}
?>
            </select>
          </span></td>
          <td style="text-align: center"><span style="text-align: left">
            <?php
mysql_connect("localhost", "root", "") or die("Connection Failed");
mysql_select_db("cardio")or die("Connection Failed");
$query = "SELECT vat FROM vat";
$result = mysql_query($query);
?>
            <select name="prod_1_igst" id="prod_1_igst" style="text-align:left" class="tb3"><option></option>
              <?php
while ($line = mysql_fetch_array($result, MYSQL_ASSOC)) {
?>
              <option> <?php echo $line['vat'];?></option>
              <?php
}
?>
            </select>
          </span></td>
        </tr>
        <tr>
          <td style="text-align: center; padding-top:20px;"><span style="text-align: left">
            <?php
mysql_connect("localhost", "root", "") or die("Connection Failed");
mysql_select_db("cardio")or die("Connection Failed");
$query = "SELECT products FROM stock";
$result = mysql_query($query);
?>
            <select name="prod_2" id="prod_2" style="text-align:left" class="tb3"><option></option>
              <?php
while ($line = mysql_fetch_array($result, MYSQL_ASSOC)) {
?>
              <option> <?php echo $line['products'];?></option>
              <?php
}
?>
            </select>
          </span></td>
          <td align="center">
          <input name="prod_2_hsn" type="text" id="prod_2_hsn" size="10" class="tb3">  
          </td>
          <td style="text-align:center"><input name="prod_2_qty" type="text" id="prod_2_qty" size="10" class="tb3">
          </td>
          <td style="text-align: center"><?php
mysql_connect("localhost", "root", "") or die("Connection Failed");
mysql_select_db("cardio")or die("Connection Failed");
$query = "SELECT units FROM units";
$result = mysql_query($query);
?>
<select name="prod_2_unit" id="prod_2_unit" class="tb3"><option></option>
<option selected="selected"> </option>
<?php
while ($line = mysql_fetch_array($result, MYSQL_ASSOC)) {
?>
<option> <?php echo $line['units'];?> </option>
 
<?php
}
?>
</select>
</td>
          <td style="text-align: center"><input name="prod_2_rate" type="text" id="prod_2_rate" size="5" class="tb3"></td>
          
          <td style="text-align: center"><span style="text-align: left">
            <?php
mysql_connect("localhost", "root", "") or die("Connection Failed");
mysql_select_db("cardio")or die("Connection Failed");
$query = "SELECT vat FROM vat";
$result = mysql_query($query);
?>
            <select name="prod_2_cgst" id="prod_2_cgst" style="text-align:left" class="tb3"><option></option>
              <?php
while ($line = mysql_fetch_array($result, MYSQL_ASSOC)) {
?>
              <option> <?php echo $line['vat'];?></option>
              <?php
}
?>
            </select>
          </span></td>
          <td style="text-align: center"><span style="text-align: left">
            <?php
mysql_connect("localhost", "root", "") or die("Connection Failed");
mysql_select_db("cardio")or die("Connection Failed");
$query = "SELECT vat FROM vat";
$result = mysql_query($query);
?>
            <select name="prod_2_sgst" id="prod_2_sgst" style="text-align:left" class="tb3"><option></option>
              <?php
while ($line = mysql_fetch_array($result, MYSQL_ASSOC)) {
?>
              <option> <?php echo $line['vat'];?></option>
              <?php
}
?>
            </select>
          </span></td>
          <td style="text-align: center"><span style="text-align: left">
            <?php
mysql_connect("localhost", "root", "") or die("Connection Failed");
mysql_select_db("cardio")or die("Connection Failed");
$query = "SELECT vat FROM vat";
$result = mysql_query($query);
?>
            <select name="prod_2_igst" id="prod_2_igst" style="text-align:left" class="tb3"><option></option>
              <?php
while ($line = mysql_fetch_array($result, MYSQL_ASSOC)) {
?>
              <option> <?php echo $line['vat'];?></option>
              <?php
}
?>
            </select>
          </span></td>
        </tr>
        <tr>
          <td style="text-align: center; padding-top:20px;"> <span style="text-align: left">
            <?php
mysql_connect("localhost", "root", "") or die("Connection Failed");
mysql_select_db("cardio")or die("Connection Failed");
$query = "SELECT products FROM stock";
$result = mysql_query($query);
?>
            <select name="prod_3" id="prod_3" style="text-align:left" class="tb3"><option></option>
              <?php
while ($line = mysql_fetch_array($result, MYSQL_ASSOC)) {
?>
              <option> <?php echo $line['products'];?></option>
              <?php
}
?>
            </select>
          </span></td>
          <td align="center">
           <input name="prod_3_hsn" type="text" id="prod_3_hsn" size="10" class="tb3">
          </span></td>
          <td style="text-align: center"><input name="prod_3_qty" type="text" id="prod_3_qty" size="10" class="tb3"></td>
          <td style="text-align: center"><?php
mysql_connect("localhost", "root", "") or die("Connection Failed");
mysql_select_db("cardio")or die("Connection Failed");
$query = "SELECT units FROM units";
$result = mysql_query($query);
?>
<select name="prod_3_unit" id="prod_3_unit" class="tb3"><option></option>
<option selected="selected"> </option>
<?php
while ($line = mysql_fetch_array($result, MYSQL_ASSOC)) {
?>
<option> <?php echo $line['units'];?> </option>
 
<?php
}
?>
</select>
</td>
          <td style="text-align: center"><input name="prod_3_rate" type="text" id="prod_3_rate" size="5" class="tb3"></td>
          
          <td style="text-align: center"><span style="text-align: left">
            <?php
mysql_connect("localhost", "root", "") or die("Connection Failed");
mysql_select_db("cardio")or die("Connection Failed");
$query = "SELECT vat FROM vat";
$result = mysql_query($query);
?>
            <select name="prod_3_cgst" id="prod_3_cgst" style="text-align:left" class="tb3"><option></option>
              <?php
while ($line = mysql_fetch_array($result, MYSQL_ASSOC)) {
?>
              <option> <?php echo $line['vat'];?></option>
              <?php
}
?>
            </select>
          </span></td>
          <td style="text-align: center"><span style="text-align: left">
            <?php
mysql_connect("localhost", "root", "") or die("Connection Failed");
mysql_select_db("cardio")or die("Connection Failed");
$query = "SELECT vat FROM vat";
$result = mysql_query($query);
?>
            <select name="prod_3_sgst" id="prod_3_sgst" style="text-align:left" class="tb3"><option></option>
              <?php
while ($line = mysql_fetch_array($result, MYSQL_ASSOC)) {
?>
              <option> <?php echo $line['vat'];?></option>
              <?php
}
?>
            </select>
          </span></td>
          <td style="text-align: center"><span style="text-align: left">
            <?php
mysql_connect("localhost", "root", "") or die("Connection Failed");
mysql_select_db("cardio")or die("Connection Failed");
$query = "SELECT vat FROM vat";
$result = mysql_query($query);
?>
            <select name="prod_3_igst" id="prod_3_igst" style="text-align:left" class="tb3"><option></option>
              <?php
while ($line = mysql_fetch_array($result, MYSQL_ASSOC)) {
?>
              <option> <?php echo $line['vat'];?></option>
              <?php
}
?>
            </select>
          </span></td>
        </tr>
        <tr>
          <td style="text-align: center; padding-top:20px;"><span style="text-align: left">
            <?php
mysql_connect("localhost", "root", "") or die("Connection Failed");
mysql_select_db("cardio")or die("Connection Failed");
$query = "SELECT products FROM stock";
$result = mysql_query($query);
?>
            <select name="prod_4" id="prod_4" style="text-align:left" class="tb3"><option></option>
              <?php
while ($line = mysql_fetch_array($result, MYSQL_ASSOC)) {
?>
              <option> <?php echo $line['products'];?></option>
              <?php
}
?>
            </select>
          </span></td>
          <td align="center"><span style="text-align: center">
            <input name="prod_4_hsn" type="text" id="prod_4_hsn" size="10" class="tb3">
          </span></td>
          <td style="text-align: center"><input name="prod_4_qty" type="text" id="prod_4_qty" size="10" class="tb3"></td>
          <td style="text-align: center"><?php
mysql_connect("localhost", "root", "") or die("Connection Failed");
mysql_select_db("cardio")or die("Connection Failed");
$query = "SELECT units FROM units";
$result = mysql_query($query);
?>
<select name="prod_4_unit" id="prod_4_unit" class="tb3"><option></option>
<option selected="selected"> </option>
<?php
while ($line = mysql_fetch_array($result, MYSQL_ASSOC)) {
?>
<option> <?php echo $line['units'];?> </option>
 
<?php
}
?>
</select>
</td>
          <td style="text-align: center"><input name="prod_4_rate" type="text" id="prod_4_rate" size="5" class="tb3"></td>
         
          <td style="text-align: center"><span style="text-align: left">
            <?php
mysql_connect("localhost", "root", "") or die("Connection Failed");
mysql_select_db("cardio")or die("Connection Failed");
$query = "SELECT vat FROM vat";
$result = mysql_query($query);
?>
            <select name="prod_4_cgst" id="prod_4_cgst" style="text-align:left" class="tb3"><option></option>
              <?php
while ($line = mysql_fetch_array($result, MYSQL_ASSOC)) {
?>
              <option> <?php echo $line['vat'];?></option>
              <?php
}
?>
            </select>
          </span></td>
          <td style="text-align: center"><span style="text-align: left">
            <?php
mysql_connect("localhost", "root", "") or die("Connection Failed");
mysql_select_db("cardio")or die("Connection Failed");
$query = "SELECT vat FROM vat";
$result = mysql_query($query);
?>
            <select name="prod_4_sgst" id="prod_4_sgst" style="text-align:left" class="tb3"><option></option>
              <?php
while ($line = mysql_fetch_array($result, MYSQL_ASSOC)) {
?>
              <option> <?php echo $line['vat'];?></option>
              <?php
}
?>
            </select>
          </span></td>
          <td style="text-align: center"><span style="text-align: left">
            <?php
mysql_connect("localhost", "root", "") or die("Connection Failed");
mysql_select_db("cardio")or die("Connection Failed");
$query = "SELECT vat FROM vat";
$result = mysql_query($query);
?>
            <select name="prod_4_igst" id="prod_4_igst" style="text-align:left" class="tb3"><option></option>
              <?php
while ($line = mysql_fetch_array($result, MYSQL_ASSOC)) {
?>
              <option> <?php echo $line['vat'];?></option>
              <?php
}
?>
            </select>
          </span></td>
        </tr>
        <tr>
          <td style="text-align: center; padding-top:20px;"><span style="text-align: left">
            <?php
mysql_connect("localhost", "root", "") or die("Connection Failed");
mysql_select_db("cardio")or die("Connection Failed");
$query = "SELECT products FROM stock";
$result = mysql_query($query);
?>
            <select name="prod_5" id="prod_5" style="text-align:left" class="tb3"><option></option>
              <?php
while ($line = mysql_fetch_array($result, MYSQL_ASSOC)) {
?>
              <option> <?php echo $line['products'];?></option>
              <?php
}
?>
            </select>
          </span></td>
          <td align="center"><span style="text-align: center">
            <input name="prod_5_hsn" type="text" id="prod_5_hsn" size="10" class="tb3">
          </span></td>
          <td style="text-align: center"><input name="prod_5_qty" type="text" id="prod_5_qty" size="10" class="tb3"></td>
          <td style="text-align: center"><?php
mysql_connect("localhost", "root", "") or die("Connection Failed");
mysql_select_db("cardio")or die("Connection Failed");
$query = "SELECT units FROM units";
$result = mysql_query($query);
?>
<select name="prod_5_unit" id="prod_5_unit" class="tb3">
<option selected="selected"> </option>
<?php
while ($line = mysql_fetch_array($result, MYSQL_ASSOC)) {
?>
<option> <?php echo $line['units'];?> </option>
 
<?php
}
?>
</select>
</td>
          <td style="text-align: center"><input name="prod_5_rate" type="text" id="prod_5_rate" size="5" class="tb3"></td>
         
          <td style="text-align: center"><span style="text-align: left">
            <?php
mysql_connect("localhost", "root", "") or die("Connection Failed");
mysql_select_db("cardio")or die("Connection Failed");
$query = "SELECT vat FROM vat";
$result = mysql_query($query);
?>
            <select name="prod_5_cgst" id="prod_5_cgst" style="text-align:left" class="tb3"><option selected="selected"> </option>
              <?php
while ($line = mysql_fetch_array($result, MYSQL_ASSOC)) {
?>
              <option> <?php echo $line['vat'];?></option>
              <?php
}
?>
            </select>
          </span></td>
          <td style="text-align: center"><span style="text-align: left">
            <?php
mysql_connect("localhost", "root", "") or die("Connection Failed");
mysql_select_db("cardio")or die("Connection Failed");
$query = "SELECT vat FROM vat";
$result = mysql_query($query);
?>
            <select name="prod_5_sgst" id="prod_5_sgst" style="text-align:left" class="tb3"><option selected="selected"> </option>
              <?php
while ($line = mysql_fetch_array($result, MYSQL_ASSOC)) {
?>
              <option> <?php echo $line['vat'];?></option>
              <?php
}
?>
            </select>
          </span></td>
          <td style="text-align: center"><span style="text-align: left">
            <?php
mysql_connect("localhost", "root", "") or die("Connection Failed");
mysql_select_db("cardio")or die("Connection Failed");
$query = "SELECT vat FROM vat";
$result = mysql_query($query);
?>
            <select name="prod_5_igst" id="prod_5_isgt" style="text-align:left" class="tb3"><option selected="selected"> </option>
              <?php
while ($line = mysql_fetch_array($result, MYSQL_ASSOC)) {
?>
              <option> <?php echo $line['vat'];?></option>
              <?php
}
?>
            </select>
          </span></td>
        </tr>
        <tr>
          <td style="text-align: center; padding-top:20px;"><span style="text-align: left">
            <?php
mysql_connect("localhost", "root", "") or die("Connection Failed");
mysql_select_db("cardio")or die("Connection Failed");
$query = "SELECT products FROM stock";
$result = mysql_query($query);
?>
            <select name="prod_6" id="prod_6" style="text-align:left" class="tb3">
            <option selected="selected"> </option>
              <?php
while ($line = mysql_fetch_array($result, MYSQL_ASSOC)) {
?>
              <option> <?php echo $line['products'];?></option>
              <?php
}
?>
            </select>
          </span></td>
          <td align="center"><span style="text-align: center">
           <input name="prod_6_hsn" type="text" id="prod_6_hsn" size="10" class="tb3">
          </span></td>
          <td style="text-align: center"><input name="prod_6_qty" type="text" id="prod_6_qty" size="10" class="tb3"></td>
          <td style="text-align: center"><?php
mysql_connect("localhost", "root", "") or die("Connection Failed");
mysql_select_db("cardio")or die("Connection Failed");
$query = "SELECT units FROM units";
$result = mysql_query($query);
?>
<select name="prod_6_unit" id="prod_6_unit" class="tb3">
<option selected="selected"> </option>
<?php
while ($line = mysql_fetch_array($result, MYSQL_ASSOC)) {
?>
<option> <?php echo $line['units'];?> </option>
 
<?php
}
?>
</select>

</td>
          <td style="text-align: center"><input name="prod_6_rate" type="text" id="prod_6_rate" size="5" class="tb3"></td>
         
          <td style="text-align: center"><span style="text-align: left">
            <?php
mysql_connect("localhost", "root", "") or die("Connection Failed");
mysql_select_db("cardio")or die("Connection Failed");
$query = "SELECT vat FROM vat";
$result = mysql_query($query);
?>
            <select name="prod_6_cgst" id="prod_6_cgst" style="text-align:left" class="tb3"><option selected="selected"> </option>
              <?php
while ($line = mysql_fetch_array($result, MYSQL_ASSOC)) {
?>
              <option> <?php echo $line['vat'];?></option>
              <?php
}
?>
            </select>
          </span></td>
          <td style="text-align: center"><span style="text-align: left">
            <?php
mysql_connect("localhost", "root", "") or die("Connection Failed");
mysql_select_db("cardio")or die("Connection Failed");
$query = "SELECT vat FROM vat";
$result = mysql_query($query);
?>
            <select name="prod_6_sgst" id="prod_6_sgst" style="text-align:left" class="tb3"><option selected="selected"> </option>
              <?php
while ($line = mysql_fetch_array($result, MYSQL_ASSOC)) {
?>
              <option> <?php echo $line['vat'];?></option>
              <?php
}
?>
            </select>
          </span></td>
          <td style="text-align: center"><span style="text-align: left">
            <?php
mysql_connect("localhost", "root", "") or die("Connection Failed");
mysql_select_db("cardio")or die("Connection Failed");
$query = "SELECT vat FROM vat";
$result = mysql_query($query);
?>
            <select name="prod_6_igst" id="prod_6_isgt" style="text-align:left" class="tb3"><option selected="selected"> </option>
              <?php
while ($line = mysql_fetch_array($result, MYSQL_ASSOC)) {
?>
              <option> <?php echo $line['vat'];?></option>
              <?php
}
?>
            </select>
          </span></td>
        </tr>
        <tr>
          <td style="text-align: center; padding-top:20px;"><span style="text-align: left">
            <?php
mysql_connect("localhost", "root", "") or die("Connection Failed");
mysql_select_db("cardio")or die("Connection Failed");
$query = "SELECT products FROM stock";
$result = mysql_query($query);
?>
            <select name="prod_7" id="prod_7" style="text-align:left" class="tb3"><option selected="selected"> </option>
              <?php
while ($line = mysql_fetch_array($result, MYSQL_ASSOC)) {
?>
              <option> <?php echo $line['products'];?></option>
              <?php
}
?>
            </select>
          </span></td>
          <td align="center"><span style="text-align: center">
           <input name="prod_7_hsn" type="text" id="prod_7_hsn" size="10" class="tb3">
          </span></td>
          <td style="text-align: center"><input name="prod_7_qty" type="text" id="prod_7_qty" size="10" class="tb3"></td>
          <td style="text-align: center"><?php
mysql_connect("localhost", "root", "") or die("Connection Failed");
mysql_select_db("cardio")or die("Connection Failed");
$query = "SELECT units FROM units";
$result = mysql_query($query);
?>
<select name="prod_7_unit" id="prod_7_unit" class="tb3">
<option selected="selected"> </option>
<?php
while ($line = mysql_fetch_array($result, MYSQL_ASSOC)) {
?>
<option> <?php echo $line['units'];?> </option>
 
<?php
}
?>
</select>
</td>
          <td style="text-align: center"><input name="prod_7_rate" type="text" id="prod_7_rate" size="5" class="tb3"></td>
         
          <td style="text-align: center"><span style="text-align: left">
            <?php
mysql_connect("localhost", "root", "") or die("Connection Failed");
mysql_select_db("cardio")or die("Connection Failed");
$query = "SELECT vat FROM vat";
$result = mysql_query($query);
?>
            <select name="prod_7_cgst" id="prod_7_cgst" style="text-align:left" class="tb3"><option selected="selected"> </option>
              <?php
while ($line = mysql_fetch_array($result, MYSQL_ASSOC)) {
?>
              <option> <?php echo $line['vat'];?></option>
              <?php
}
?>
            </select>
          </span></td>
          <td style="text-align: center"><span style="text-align: left">
            <?php
mysql_connect("localhost", "root", "") or die("Connection Failed");
mysql_select_db("cardio")or die("Connection Failed");
$query = "SELECT vat FROM vat";
$result = mysql_query($query);
?>
            <select name="prod_7_sgst" id="prod_7_sgst" style="text-align:left" class="tb3"><option selected="selected"> </option>
              <?php
while ($line = mysql_fetch_array($result, MYSQL_ASSOC)) {
?>
              <option> <?php echo $line['vat'];?></option>
              <?php
}
?>
            </select>
          </span></td>
          <td style="text-align: center"><span style="text-align: left">
            <?php
mysql_connect("localhost", "root", "") or die("Connection Failed");
mysql_select_db("cardio")or die("Connection Failed");
$query = "SELECT vat FROM vat";
$result = mysql_query($query);
?>
            <select name="prod_7_isgt" id="prod_7_igst" style="text-align:left" class="tb3"><option selected="selected"> </option>
              <?php
while ($line = mysql_fetch_array($result, MYSQL_ASSOC)) {
?>
              <option> <?php echo $line['vat'];?></option>
              <?php
}
?>
            </select>
          </span></td>
        </tr>
        <tr>
          <td style="text-align: center; padding-top:20px;"><span style="text-align: left">
            <?php
mysql_connect("localhost", "root", "") or die("Connection Failed");
mysql_select_db("cardio")or die("Connection Failed");
$query = "SELECT products FROM stock";
$result = mysql_query($query);
?>
            <select name="prod_8" id="prod_8" style="text-align:left" class="tb3"><option selected="selected"> </option>
              <?php
while ($line = mysql_fetch_array($result, MYSQL_ASSOC)) {
?>
              <option> <?php echo $line['products'];?></option>
              <?php
}
?>
            </select>
          </span></td>
          <td align="center"><span style="text-align: center">
            <input name="prod_8_hsn" type="text" id="prod_8_hsn" size="10" class="tb3">
          </span></td>
          <td style="text-align: center"><input name="prod_8_qty" type="text" id="prod_8_qty" size="10" class="tb3"></td>
          <td style="text-align: center"><?php
mysql_connect("localhost", "root", "") or die("Connection Failed");
mysql_select_db("cardio")or die("Connection Failed");
$query = "SELECT units FROM units";
$result = mysql_query($query);
?>
<select name="prod_8_unit" id="prod_8_unit" class="tb3">
<option selected="selected"> </option>
<?php
while ($line = mysql_fetch_array($result, MYSQL_ASSOC)) {
?>
<option> <?php echo $line['units'];?> </option>
 
<?php

}
?>
</select>
</td>
          <td style="text-align: center"><input name="prod_8_rate" type="text" id="prod_8_rate" size="5" class="tb3"></td>
          
          <td style="text-align: center"><span style="text-align: left">
            <?php
mysql_connect("localhost", "root", "") or die("Connection Failed");
mysql_select_db("cardio")or die("Connection Failed");
$query = "SELECT vat FROM vat";
$result = mysql_query($query);
?>
            <select name="prod_8_cgst" id="prod_8_cgst" style="text-align:left" class="tb3"><option selected="selected"> </option>
              <?php
while ($line = mysql_fetch_array($result, MYSQL_ASSOC)) {
?>
              <option> <?php echo $line['vat'];?></option>
              <?php
}
?>
            </select>
          </span></td>
          <td style="text-align: center"><span style="text-align: left">
            <?php
mysql_connect("localhost", "root", "") or die("Connection Failed");
mysql_select_db("cardio")or die("Connection Failed");
$query = "SELECT vat FROM vat";
$result = mysql_query($query);
?>
            <select name="prod_8_sgst" id="prod_8_sgst" style="text-align:left" class="tb3"><option selected="selected"> </option>
              <?php
while ($line = mysql_fetch_array($result, MYSQL_ASSOC)) {
?>
              <option> <?php echo $line['vat'];?></option>
              <?php
}
?>
            </select>
          </span></td>
          <td style="text-align: center"><span style="text-align: left">
            <?php
mysql_connect("localhost", "root", "") or die("Connection Failed");
mysql_select_db("cardio")or die("Connection Failed");
$query = "SELECT vat FROM vat";
$result = mysql_query($query);
?>
            <select name="prod_8_igst" id="prod_8_igst" style="text-align:left" class="tb3"><option selected="selected"> </option>
              <?php
while ($line = mysql_fetch_array($result, MYSQL_ASSOC)) {
?>
              <option> <?php echo $line['vat'];?></option>
              <?php
}
?>
            </select>
          </span></td>
        </tr>
       
      </table>
      <p>
       <center> <input type="submit" name="submit" id="submit" value="Submit" class="button"> <a href="../tax_invoice_list.php"><input type="button"  name="Back to List" value="Back to List" class="button1"></a></center>
<span style="text-align: center"></span>      </p>
    </td>
  </tr>
</table> 
</form>
</body>
</html>