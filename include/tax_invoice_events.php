<?php
class eventclass_tax_invoice  extends eventsBase
{
	function __construct()
	{
	// fill list of events
		$this->events["BeforeAdd"]=true;

		$this->events["ProcessValuesView"]=true;

		$this->events["ProcessValuesAdd"]=true;


//	onscreen events

	}

//	handlers
	
		
				// Before record added
function BeforeAdd(&$values, &$message, $inline, &$pageObject)
{

		if ($values["prod_1_qty"] == "") { echo ""; } else {
$values["prod_1_total"] = $values["prod_1_qty"] * $values["prod_1_rate"];
}
if ($values["prod_2_qty"] == "") { echo ""; } else {
$values["prod_2_total"] = $values["prod_2_qty"] * $values["prod_2_rate"];
}
if ($values["prod_3_qty"] == "") { echo ""; } else {
$values["prod_3_total"] = $values["prod_3_qty"] * $values["prod_3_rate"];
}
if ($values["prod_4_qty"] == "") { echo ""; } else {
$values["prod_4_total"] = $values["prod_4_qty"] * $values["prod_4_rate"];
}
if ($values["prod_5_qty"] == "") { echo ""; } else {
$values["prod_5_total"] = $values["prod_5_qty"] * $values["prod_5_rate"];
}
if ($values["prod_6_qty"] == "") { echo ""; } else {
$values["prod_6_total"] = $values["prod_6_qty"] * $values["prod_6_rate"];
}
if ($values["prod_7_qty"] == "") { echo ""; } else {
$values["prod_7_total"] = $values["prod_7_qty"] * $values["prod_7_rate"];
}
if ($values["prod_1_qty"] == "") { echo ""; } else {
$values["prod_8_total"] = $values["prod_8_qty"] * $values["prod_8_rate"];
}
$values["total"] = $values["prod_1_total"] + $values["prod_2_total"] + $values["prod_3_total"] + $values["prod_4_total"] + $values["prod_5_total"] + $values["prod_6_total"] + $values["prod_7_total"] + $values["prod_8_total"];

$values["vat_amt"] = ($values["total"] * $values["vat"])/100;

$values["grand_total"] = $values["vat_amt"] + $values["total"];

// include class
require_once('Numbers/Words.php');
 
// create object
$nw = new Numbers_Words();
 
// convert to string
$nw->toWords($values["grand_total"]);
 
$values["rupees_in_words"]=$nw->toWords($values["grand_total"]);

;		
} // function BeforeAdd
	
		
				// Process record values
function ProcessValuesView(&$values, &$pageObject)
{

		


// Place event code here.
// Use "Add Action" button to add code snippets.
;		
} // function ProcessValuesView

				// Process record values
function ProcessValuesAdd(&$values, &$pageObject)
{

		//global $conn;

//$strSQLUpdate = "UPDATE stock SET qty = qty - '".$values["prod_1_qty"]."' WHERE products ='".$values["prod_1_qty"]."'";
//db_exec($strSQLUpdate,$conn);

// Place event code here.
// Use "Add Action" button to add code snippets.
;		
} // function ProcessValuesAdd

		
		
		
		
		
		
		
		
		
		
		
		
		
		
		
		
		
		
		
		
		
		
		
		
		
//	onscreen events







}
?>
