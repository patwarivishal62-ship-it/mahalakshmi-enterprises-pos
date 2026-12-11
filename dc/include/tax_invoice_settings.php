<?php
require_once(getabspath("classes/cipherer.php"));




$tdatatax_invoice = array();	
	$tdatatax_invoice[".truncateText"] = true;
	$tdatatax_invoice[".NumberOfChars"] = 80; 
	$tdatatax_invoice[".ShortName"] = "tax_invoice";
	$tdatatax_invoice[".OwnerID"] = "";
	$tdatatax_invoice[".OriginalTable"] = "tax_invoice";

//	field labels
$fieldLabelstax_invoice = array();
$fieldToolTipstax_invoice = array();
$pageTitlestax_invoice = array();

if(mlang_getcurrentlang()=="English")
{
	$fieldLabelstax_invoice["English"] = array();
	$fieldToolTipstax_invoice["English"] = array();
	$pageTitlestax_invoice["English"] = array();
	$fieldLabelstax_invoice["English"]["id"] = "Id";
	$fieldToolTipstax_invoice["English"]["id"] = "";
	$fieldLabelstax_invoice["English"]["party_name"] = "Party Name";
	$fieldToolTipstax_invoice["English"]["party_name"] = "";
	$fieldLabelstax_invoice["English"]["party_address"] = "Party Address";
	$fieldToolTipstax_invoice["English"]["party_address"] = "";
	$fieldLabelstax_invoice["English"]["invoice_no"] = "Invoice No";
	$fieldToolTipstax_invoice["English"]["invoice_no"] = "";
	$fieldLabelstax_invoice["English"]["invoice_date"] = "Invoice Date";
	$fieldToolTipstax_invoice["English"]["invoice_date"] = "";
	$fieldLabelstax_invoice["English"]["dc_no"] = "Dc No";
	$fieldToolTipstax_invoice["English"]["dc_no"] = "";
	$fieldLabelstax_invoice["English"]["dc_date"] = "Dc Date";
	$fieldToolTipstax_invoice["English"]["dc_date"] = "";
	$fieldLabelstax_invoice["English"]["order_no"] = "Order No";
	$fieldToolTipstax_invoice["English"]["order_no"] = "";
	$fieldLabelstax_invoice["English"]["order_date"] = "Order Date";
	$fieldToolTipstax_invoice["English"]["order_date"] = "";
	$fieldLabelstax_invoice["English"]["tin_no"] = "Tin No";
	$fieldToolTipstax_invoice["English"]["tin_no"] = "";
	$fieldLabelstax_invoice["English"]["prod_1"] = "Prod 1";
	$fieldToolTipstax_invoice["English"]["prod_1"] = "";
	$fieldLabelstax_invoice["English"]["prod_2"] = "Prod 2";
	$fieldToolTipstax_invoice["English"]["prod_2"] = "";
	$fieldLabelstax_invoice["English"]["prod_3"] = "Prod 3";
	$fieldToolTipstax_invoice["English"]["prod_3"] = "";
	$fieldLabelstax_invoice["English"]["prod_4"] = "Prod 4";
	$fieldToolTipstax_invoice["English"]["prod_4"] = "";
	$fieldLabelstax_invoice["English"]["prod_5"] = "Prod 5";
	$fieldToolTipstax_invoice["English"]["prod_5"] = "";
	$fieldLabelstax_invoice["English"]["prod_6"] = "Prod 6";
	$fieldToolTipstax_invoice["English"]["prod_6"] = "";
	$fieldLabelstax_invoice["English"]["prod_7"] = "Prod 7";
	$fieldToolTipstax_invoice["English"]["prod_7"] = "";
	$fieldLabelstax_invoice["English"]["prod_8"] = "Prod 8";
	$fieldToolTipstax_invoice["English"]["prod_8"] = "";
	$fieldLabelstax_invoice["English"]["prod_1_qty"] = "Prod 1 Qty";
	$fieldToolTipstax_invoice["English"]["prod_1_qty"] = "";
	$fieldLabelstax_invoice["English"]["prod_2_qty"] = "Prod 2 Qty";
	$fieldToolTipstax_invoice["English"]["prod_2_qty"] = "";
	$fieldLabelstax_invoice["English"]["prod_3_qty"] = "Prod 3 Qty";
	$fieldToolTipstax_invoice["English"]["prod_3_qty"] = "";
	$fieldLabelstax_invoice["English"]["prod_4_qty"] = "Prod 4 Qty";
	$fieldToolTipstax_invoice["English"]["prod_4_qty"] = "";
	$fieldLabelstax_invoice["English"]["prod_5_qty"] = "Prod 5 Qty";
	$fieldToolTipstax_invoice["English"]["prod_5_qty"] = "";
	$fieldLabelstax_invoice["English"]["prod_6_qty"] = "Prod 6 Qty";
	$fieldToolTipstax_invoice["English"]["prod_6_qty"] = "";
	$fieldLabelstax_invoice["English"]["prod_7_qty"] = "Prod 7 Qty";
	$fieldToolTipstax_invoice["English"]["prod_7_qty"] = "";
	$fieldLabelstax_invoice["English"]["prod_8_qty"] = "Prod 8 Qty";
	$fieldToolTipstax_invoice["English"]["prod_8_qty"] = "";
	$fieldLabelstax_invoice["English"]["prod_1_unit"] = "Prod 1 Unit";
	$fieldToolTipstax_invoice["English"]["prod_1_unit"] = "";
	$fieldLabelstax_invoice["English"]["prod_2_unit"] = "Prod 2 Unit";
	$fieldToolTipstax_invoice["English"]["prod_2_unit"] = "";
	$fieldLabelstax_invoice["English"]["prod_3_unit"] = "Prod 3 Unit";
	$fieldToolTipstax_invoice["English"]["prod_3_unit"] = "";
	$fieldLabelstax_invoice["English"]["prod_4_unit"] = "Prod 4 Unit";
	$fieldToolTipstax_invoice["English"]["prod_4_unit"] = "";
	$fieldLabelstax_invoice["English"]["prod_5_unit"] = "Prod 5 Unit";
	$fieldToolTipstax_invoice["English"]["prod_5_unit"] = "";
	$fieldLabelstax_invoice["English"]["prod_6_unit"] = "Prod 6 Unit";
	$fieldToolTipstax_invoice["English"]["prod_6_unit"] = "";
	$fieldLabelstax_invoice["English"]["prod_7_unit"] = "Prod 7 Unit";
	$fieldToolTipstax_invoice["English"]["prod_7_unit"] = "";
	$fieldLabelstax_invoice["English"]["prod_8_unit"] = "Prod 8 Unit";
	$fieldToolTipstax_invoice["English"]["prod_8_unit"] = "";
	$fieldLabelstax_invoice["English"]["prod_1_rate"] = "Prod 1 Rate";
	$fieldToolTipstax_invoice["English"]["prod_1_rate"] = "";
	$fieldLabelstax_invoice["English"]["prod_2_rate"] = "Prod 2 Rate";
	$fieldToolTipstax_invoice["English"]["prod_2_rate"] = "";
	$fieldLabelstax_invoice["English"]["prod_3_rate"] = "Prod 3 Rate";
	$fieldToolTipstax_invoice["English"]["prod_3_rate"] = "";
	$fieldLabelstax_invoice["English"]["prod_4_rate"] = "Prod 4 Rate";
	$fieldToolTipstax_invoice["English"]["prod_4_rate"] = "";
	$fieldLabelstax_invoice["English"]["prod_5_rate"] = "Prod 5 Rate";
	$fieldToolTipstax_invoice["English"]["prod_5_rate"] = "";
	$fieldLabelstax_invoice["English"]["prod_6_rate"] = "Prod 6 Rate";
	$fieldToolTipstax_invoice["English"]["prod_6_rate"] = "";
	$fieldLabelstax_invoice["English"]["prod_7_rate"] = "Prod 7 Rate";
	$fieldToolTipstax_invoice["English"]["prod_7_rate"] = "";
	$fieldLabelstax_invoice["English"]["prod_8_rate"] = "Prod 8 Rate";
	$fieldToolTipstax_invoice["English"]["prod_8_rate"] = "";
	$fieldLabelstax_invoice["English"]["prod_1_total"] = "Prod 1 Total";
	$fieldToolTipstax_invoice["English"]["prod_1_total"] = "";
	$fieldLabelstax_invoice["English"]["prod_2_total"] = "Prod 2 Total";
	$fieldToolTipstax_invoice["English"]["prod_2_total"] = "";
	$fieldLabelstax_invoice["English"]["prod_3_total"] = "Prod 3 Total";
	$fieldToolTipstax_invoice["English"]["prod_3_total"] = "";
	$fieldLabelstax_invoice["English"]["prod_4_total"] = "Prod 4 Total";
	$fieldToolTipstax_invoice["English"]["prod_4_total"] = "";
	$fieldLabelstax_invoice["English"]["prod_5_total"] = "Prod 5 Total";
	$fieldToolTipstax_invoice["English"]["prod_5_total"] = "";
	$fieldLabelstax_invoice["English"]["prod_6_total"] = "Prod 6 Total";
	$fieldToolTipstax_invoice["English"]["prod_6_total"] = "";
	$fieldLabelstax_invoice["English"]["prod_7_total"] = "Prod 7 Total";
	$fieldToolTipstax_invoice["English"]["prod_7_total"] = "";
	$fieldLabelstax_invoice["English"]["prod_8_total"] = "Prod 8 Total";
	$fieldToolTipstax_invoice["English"]["prod_8_total"] = "";
	$fieldLabelstax_invoice["English"]["total"] = "Total";
	$fieldToolTipstax_invoice["English"]["total"] = "";
	$fieldLabelstax_invoice["English"]["vat"] = "Vat";
	$fieldToolTipstax_invoice["English"]["vat"] = "";
	$fieldLabelstax_invoice["English"]["vat_amt"] = "Vat Amt";
	$fieldToolTipstax_invoice["English"]["vat_amt"] = "";
	$fieldLabelstax_invoice["English"]["grand_total"] = "Grand Total";
	$fieldToolTipstax_invoice["English"]["grand_total"] = "";
	$fieldLabelstax_invoice["English"]["rupees_in_words"] = "Rupees In Words";
	$fieldToolTipstax_invoice["English"]["rupees_in_words"] = "";
	$fieldLabelstax_invoice["English"]["invoice_type"] = "Invoice Type";
	$fieldToolTipstax_invoice["English"]["invoice_type"] = "";
	$fieldLabelstax_invoice["English"]["prod_1_cgst"] = "Prod 1 Cgst";
	$fieldToolTipstax_invoice["English"]["prod_1_cgst"] = "";
	$fieldLabelstax_invoice["English"]["prod_2_cgst"] = "Prod 2 Cgst";
	$fieldToolTipstax_invoice["English"]["prod_2_cgst"] = "";
	$fieldLabelstax_invoice["English"]["prod_3_cgst"] = "Prod 3 Cgst";
	$fieldToolTipstax_invoice["English"]["prod_3_cgst"] = "";
	$fieldLabelstax_invoice["English"]["prod_4_cgst"] = "Prod 4 Cgst";
	$fieldToolTipstax_invoice["English"]["prod_4_cgst"] = "";
	$fieldLabelstax_invoice["English"]["prod_5_cgst"] = "Prod 5 Cgst";
	$fieldToolTipstax_invoice["English"]["prod_5_cgst"] = "";
	$fieldLabelstax_invoice["English"]["prod_6_cgst"] = "Prod 6 Cgst";
	$fieldToolTipstax_invoice["English"]["prod_6_cgst"] = "";
	$fieldLabelstax_invoice["English"]["prod_7_cgst"] = "Prod 7 Cgst";
	$fieldToolTipstax_invoice["English"]["prod_7_cgst"] = "";
	$fieldLabelstax_invoice["English"]["prod_8_cgst"] = "Prod 8 Cgst";
	$fieldToolTipstax_invoice["English"]["prod_8_cgst"] = "";
	$fieldLabelstax_invoice["English"]["prod_1_sgst"] = "Prod 1 Sgst";
	$fieldToolTipstax_invoice["English"]["prod_1_sgst"] = "";
	$fieldLabelstax_invoice["English"]["prod_2_sgst"] = "Prod 2 Sgst";
	$fieldToolTipstax_invoice["English"]["prod_2_sgst"] = "";
	$fieldLabelstax_invoice["English"]["prod_3_sgst"] = "Prod 3 Sgst";
	$fieldToolTipstax_invoice["English"]["prod_3_sgst"] = "";
	$fieldLabelstax_invoice["English"]["prod_4_sgst"] = "Prod 4 Sgst";
	$fieldToolTipstax_invoice["English"]["prod_4_sgst"] = "";
	$fieldLabelstax_invoice["English"]["prod_5_sgst"] = "Prod 5 Sgst";
	$fieldToolTipstax_invoice["English"]["prod_5_sgst"] = "";
	$fieldLabelstax_invoice["English"]["prod_6_sgst"] = "Prod 6 Sgst";
	$fieldToolTipstax_invoice["English"]["prod_6_sgst"] = "";
	$fieldLabelstax_invoice["English"]["prod_7_sgst"] = "Prod 7 Sgst";
	$fieldToolTipstax_invoice["English"]["prod_7_sgst"] = "";
	$fieldLabelstax_invoice["English"]["prod_8_sgst"] = "Prod 8 Sgst";
	$fieldToolTipstax_invoice["English"]["prod_8_sgst"] = "";
	$fieldLabelstax_invoice["English"]["prod_1_igst"] = "Prod 1 Igst";
	$fieldToolTipstax_invoice["English"]["prod_1_igst"] = "";
	$fieldLabelstax_invoice["English"]["prod_2_igst"] = "Prod 2 Igst";
	$fieldToolTipstax_invoice["English"]["prod_2_igst"] = "";
	$fieldLabelstax_invoice["English"]["prod_3_igst"] = "Prod 3 Igst";
	$fieldToolTipstax_invoice["English"]["prod_3_igst"] = "";
	$fieldLabelstax_invoice["English"]["prod_4_igst"] = "Prod 4 Igst";
	$fieldToolTipstax_invoice["English"]["prod_4_igst"] = "";
	$fieldLabelstax_invoice["English"]["prod_5_igst"] = "Prod 5 Igst";
	$fieldToolTipstax_invoice["English"]["prod_5_igst"] = "";
	$fieldLabelstax_invoice["English"]["prod_6_igst"] = "Prod 6 Igst";
	$fieldToolTipstax_invoice["English"]["prod_6_igst"] = "";
	$fieldLabelstax_invoice["English"]["prod_7_igst"] = "Prod 7 Igst";
	$fieldToolTipstax_invoice["English"]["prod_7_igst"] = "";
	$fieldLabelstax_invoice["English"]["prod_8_igst"] = "Prod 8 Igst";
	$fieldToolTipstax_invoice["English"]["prod_8_igst"] = "";
	$fieldLabelstax_invoice["English"]["prod_1_hsn"] = "Prod 1 Hsn";
	$fieldToolTipstax_invoice["English"]["prod_1_hsn"] = "";
	$fieldLabelstax_invoice["English"]["prod_2_hsn"] = "Prod 2 Hsn";
	$fieldToolTipstax_invoice["English"]["prod_2_hsn"] = "";
	$fieldLabelstax_invoice["English"]["prod_3_hsn"] = "Prod 3 Hsn";
	$fieldToolTipstax_invoice["English"]["prod_3_hsn"] = "";
	$fieldLabelstax_invoice["English"]["prod_4_hsn"] = "Prod 4 Hsn";
	$fieldToolTipstax_invoice["English"]["prod_4_hsn"] = "";
	$fieldLabelstax_invoice["English"]["prod_5_hsn"] = "Prod 5 Hsn";
	$fieldToolTipstax_invoice["English"]["prod_5_hsn"] = "";
	$fieldLabelstax_invoice["English"]["prod_6_hsn"] = "Prod 6 Hsn";
	$fieldToolTipstax_invoice["English"]["prod_6_hsn"] = "";
	$fieldLabelstax_invoice["English"]["prod_7_hsn"] = "Prod 7 Hsn";
	$fieldToolTipstax_invoice["English"]["prod_7_hsn"] = "";
	$fieldLabelstax_invoice["English"]["prod_8_hsn"] = "Prod 8 Hsn";
	$fieldToolTipstax_invoice["English"]["prod_8_hsn"] = "";
	$fieldLabelstax_invoice["English"]["prod_1_cgst_amt"] = "Prod 1 Cgst Amt";
	$fieldToolTipstax_invoice["English"]["prod_1_cgst_amt"] = "";
	$fieldLabelstax_invoice["English"]["prod_2_cgst_amt"] = "Prod 2 Cgst Amt";
	$fieldToolTipstax_invoice["English"]["prod_2_cgst_amt"] = "";
	$fieldLabelstax_invoice["English"]["prod_3_cgst_amt"] = "Prod 3 Cgst Amt";
	$fieldToolTipstax_invoice["English"]["prod_3_cgst_amt"] = "";
	$fieldLabelstax_invoice["English"]["prod_4_cgst_amt"] = "Prod 4 Cgst Amt";
	$fieldToolTipstax_invoice["English"]["prod_4_cgst_amt"] = "";
	$fieldLabelstax_invoice["English"]["prod_5_cgst_amt"] = "Prod 5 Cgst Amt";
	$fieldToolTipstax_invoice["English"]["prod_5_cgst_amt"] = "";
	$fieldLabelstax_invoice["English"]["prod_6_cgst_amt"] = "Prod 6 Cgst Amt";
	$fieldToolTipstax_invoice["English"]["prod_6_cgst_amt"] = "";
	$fieldLabelstax_invoice["English"]["prod_7_cgst_amt"] = "Prod 7 Cgst Amt";
	$fieldToolTipstax_invoice["English"]["prod_7_cgst_amt"] = "";
	$fieldLabelstax_invoice["English"]["prod_8_cgst_amt"] = "Prod 8 Cgst Amt";
	$fieldToolTipstax_invoice["English"]["prod_8_cgst_amt"] = "";
	$fieldLabelstax_invoice["English"]["prod_1_sgst_amt"] = "Prod 1 Sgst Amt";
	$fieldToolTipstax_invoice["English"]["prod_1_sgst_amt"] = "";
	$fieldLabelstax_invoice["English"]["prod_2_sgst_amt"] = "Prod 2 Sgst Amt";
	$fieldToolTipstax_invoice["English"]["prod_2_sgst_amt"] = "";
	$fieldLabelstax_invoice["English"]["prod_3_sgst_amt"] = "Prod 3 Sgst Amt";
	$fieldToolTipstax_invoice["English"]["prod_3_sgst_amt"] = "";
	$fieldLabelstax_invoice["English"]["prod_4_sgst_amt"] = "Prod 4 Sgst Amt";
	$fieldToolTipstax_invoice["English"]["prod_4_sgst_amt"] = "";
	$fieldLabelstax_invoice["English"]["prod_5_sgst_amt"] = "Prod 5 Sgst Amt";
	$fieldToolTipstax_invoice["English"]["prod_5_sgst_amt"] = "";
	$fieldLabelstax_invoice["English"]["prod_6_sgst_amt"] = "Prod 6 Sgst Amt";
	$fieldToolTipstax_invoice["English"]["prod_6_sgst_amt"] = "";
	$fieldLabelstax_invoice["English"]["prod_7_sgst_amt"] = "Prod 7 Sgst Amt";
	$fieldToolTipstax_invoice["English"]["prod_7_sgst_amt"] = "";
	$fieldLabelstax_invoice["English"]["prod_8_sgst_amt"] = "Prod 8 Sgst Amt";
	$fieldToolTipstax_invoice["English"]["prod_8_sgst_amt"] = "";
	$fieldLabelstax_invoice["English"]["prod_1_igst_amt"] = "Prod 1 Igst Amt";
	$fieldToolTipstax_invoice["English"]["prod_1_igst_amt"] = "";
	$fieldLabelstax_invoice["English"]["prod_2_igst_amt"] = "Prod 2 Igst Amt";
	$fieldToolTipstax_invoice["English"]["prod_2_igst_amt"] = "";
	$fieldLabelstax_invoice["English"]["prod_3_igst_amt"] = "Prod 3 Igst Amt";
	$fieldToolTipstax_invoice["English"]["prod_3_igst_amt"] = "";
	$fieldLabelstax_invoice["English"]["prod_4_igst_amt"] = "Prod 4 Igst Amt";
	$fieldToolTipstax_invoice["English"]["prod_4_igst_amt"] = "";
	$fieldLabelstax_invoice["English"]["prod_5_igst_amt"] = "Prod 5 Igst Amt";
	$fieldToolTipstax_invoice["English"]["prod_5_igst_amt"] = "";
	$fieldLabelstax_invoice["English"]["prod_6_igst_amt"] = "Prod 6 Igst Amt";
	$fieldToolTipstax_invoice["English"]["prod_6_igst_amt"] = "";
	$fieldLabelstax_invoice["English"]["prod_7_igst_amt"] = "Prod 7 Igst Amt";
	$fieldToolTipstax_invoice["English"]["prod_7_igst_amt"] = "";
	$fieldLabelstax_invoice["English"]["prod_8_igst_amt"] = "Prod 8 Igst Amt";
	$fieldToolTipstax_invoice["English"]["prod_8_igst_amt"] = "";
	$fieldLabelstax_invoice["English"]["cgst_total"] = "Cgst Total";
	$fieldToolTipstax_invoice["English"]["cgst_total"] = "";
	$fieldLabelstax_invoice["English"]["sgst_total"] = "Sgst Total";
	$fieldToolTipstax_invoice["English"]["sgst_total"] = "";
	$fieldLabelstax_invoice["English"]["igst_total"] = "Igst Total";
	$fieldToolTipstax_invoice["English"]["igst_total"] = "";
	$fieldLabelstax_invoice["English"]["prod_1_gtotal"] = "Prod 1 Gtotal";
	$fieldToolTipstax_invoice["English"]["prod_1_gtotal"] = "";
	$fieldLabelstax_invoice["English"]["prod_2_gtotal"] = "Prod 2 Gtotal";
	$fieldToolTipstax_invoice["English"]["prod_2_gtotal"] = "";
	$fieldLabelstax_invoice["English"]["prod_3_gtotal"] = "Prod 3 Gtotal";
	$fieldToolTipstax_invoice["English"]["prod_3_gtotal"] = "";
	$fieldLabelstax_invoice["English"]["prod_4_gtotal"] = "Prod 4 Gtotal";
	$fieldToolTipstax_invoice["English"]["prod_4_gtotal"] = "";
	$fieldLabelstax_invoice["English"]["prod_5_gtotal"] = "Prod 5 Gtotal";
	$fieldToolTipstax_invoice["English"]["prod_5_gtotal"] = "";
	$fieldLabelstax_invoice["English"]["prod_6_gtotal"] = "Prod 6 Gtotal";
	$fieldToolTipstax_invoice["English"]["prod_6_gtotal"] = "";
	$fieldLabelstax_invoice["English"]["prod_7_gtotal"] = "Prod 7 Gtotal";
	$fieldToolTipstax_invoice["English"]["prod_7_gtotal"] = "";
	$fieldLabelstax_invoice["English"]["prod_8_gtotal"] = "Prod 8 Gtotal";
	$fieldToolTipstax_invoice["English"]["prod_8_gtotal"] = "";
	$fieldLabelstax_invoice["English"]["grand_grand_total"] = "Grand Grand Total";
	$fieldToolTipstax_invoice["English"]["grand_grand_total"] = "";
	$fieldLabelstax_invoice["English"]["total_gst"] = "Total Gst";
	$fieldToolTipstax_invoice["English"]["total_gst"] = "";
	$fieldLabelstax_invoice["English"]["transporter"] = "Transporter";
	$fieldToolTipstax_invoice["English"]["transporter"] = "";
	$fieldLabelstax_invoice["English"]["vehicle_no"] = "Vehicle No";
	$fieldToolTipstax_invoice["English"]["vehicle_no"] = "";
	$fieldLabelstax_invoice["English"]["state_code"] = "State Code";
	$fieldToolTipstax_invoice["English"]["state_code"] = "";
	if (count($fieldToolTipstax_invoice["English"] ?? array()))
		$tdatatax_invoice[".isUseToolTips"] = true;
}
if(mlang_getcurrentlang()=="")
{
	$fieldLabelstax_invoice[""] = array();
	$fieldToolTipstax_invoice[""] = array();
	$pageTitlestax_invoice[""] = array();
	if (count($fieldToolTipstax_invoice[""] ?? array()))
		$tdatatax_invoice[".isUseToolTips"] = true;
}
	
	
	$tdatatax_invoice[".NCSearch"] = true;



$tdatatax_invoice[".shortTableName"] = "tax_invoice";
$tdatatax_invoice[".nSecOptions"] = 0;
$tdatatax_invoice[".recsPerRowList"] = 1;
$tdatatax_invoice[".mainTableOwnerID"] = "";
$tdatatax_invoice[".moveNext"] = 1;
$tdatatax_invoice[".nType"] = 0;

$tdatatax_invoice[".strOriginalTableName"] = "tax_invoice";




$tdatatax_invoice[".showAddInPopup"] = false;

$tdatatax_invoice[".showEditInPopup"] = false;

$tdatatax_invoice[".showViewInPopup"] = false;

//page's base css files names
$popupPagesLayoutNames = array();
$tdatatax_invoice[".popupPagesLayoutNames"] = $popupPagesLayoutNames;


$tdatatax_invoice[".fieldsForRegister"] = array();

$tdatatax_invoice[".listAjax"] = false;

	$tdatatax_invoice[".audit"] = false;

	$tdatatax_invoice[".locking"] = false;

$tdatatax_invoice[".edit"] = true;

$tdatatax_invoice[".list"] = true;

$tdatatax_invoice[".inlineEdit"] = true;
$tdatatax_invoice[".inlineAdd"] = true;
$tdatatax_invoice[".view"] = true;




$tdatatax_invoice[".delete"] = true;

$tdatatax_invoice[".showSimpleSearchOptions"] = false;

// search Saving settings
$tdatatax_invoice[".searchSaving"] = false;
//

$tdatatax_invoice[".showSearchPanel"] = true;
		$tdatatax_invoice[".flexibleSearch"] = true;		

if (isMobile())
	$tdatatax_invoice[".isUseAjaxSuggest"] = false;
else 
	$tdatatax_invoice[".isUseAjaxSuggest"] = true;

$tdatatax_invoice[".rowHighlite"] = true;



$tdatatax_invoice[".addPageEvents"] = false;

// use timepicker for search panel
$tdatatax_invoice[".isUseTimeForSearch"] = false;





$tdatatax_invoice[".allSearchFields"] = array();
$tdatatax_invoice[".filterFields"] = array();
$tdatatax_invoice[".requiredSearchFields"] = array();

$tdatatax_invoice[".allSearchFields"][] = "id";
	$tdatatax_invoice[".allSearchFields"][] = "party_name";
	$tdatatax_invoice[".allSearchFields"][] = "party_address";
	$tdatatax_invoice[".allSearchFields"][] = "invoice_no";
	$tdatatax_invoice[".allSearchFields"][] = "invoice_date";
	$tdatatax_invoice[".allSearchFields"][] = "dc_no";
	$tdatatax_invoice[".allSearchFields"][] = "dc_date";
	$tdatatax_invoice[".allSearchFields"][] = "order_no";
	$tdatatax_invoice[".allSearchFields"][] = "order_date";
	$tdatatax_invoice[".allSearchFields"][] = "tin_no";
	$tdatatax_invoice[".allSearchFields"][] = "prod_1";
	$tdatatax_invoice[".allSearchFields"][] = "prod_2";
	$tdatatax_invoice[".allSearchFields"][] = "prod_3";
	$tdatatax_invoice[".allSearchFields"][] = "prod_4";
	$tdatatax_invoice[".allSearchFields"][] = "prod_5";
	$tdatatax_invoice[".allSearchFields"][] = "prod_6";
	$tdatatax_invoice[".allSearchFields"][] = "prod_7";
	$tdatatax_invoice[".allSearchFields"][] = "prod_8";
	$tdatatax_invoice[".allSearchFields"][] = "prod_1_qty";
	$tdatatax_invoice[".allSearchFields"][] = "prod_2_qty";
	$tdatatax_invoice[".allSearchFields"][] = "prod_3_qty";
	$tdatatax_invoice[".allSearchFields"][] = "prod_4_qty";
	$tdatatax_invoice[".allSearchFields"][] = "prod_5_qty";
	$tdatatax_invoice[".allSearchFields"][] = "prod_6_qty";
	$tdatatax_invoice[".allSearchFields"][] = "prod_7_qty";
	$tdatatax_invoice[".allSearchFields"][] = "prod_8_qty";
	$tdatatax_invoice[".allSearchFields"][] = "prod_1_unit";
	$tdatatax_invoice[".allSearchFields"][] = "prod_2_unit";
	$tdatatax_invoice[".allSearchFields"][] = "prod_3_unit";
	$tdatatax_invoice[".allSearchFields"][] = "prod_4_unit";
	$tdatatax_invoice[".allSearchFields"][] = "prod_5_unit";
	$tdatatax_invoice[".allSearchFields"][] = "prod_6_unit";
	$tdatatax_invoice[".allSearchFields"][] = "prod_7_unit";
	$tdatatax_invoice[".allSearchFields"][] = "prod_8_unit";
	$tdatatax_invoice[".allSearchFields"][] = "prod_1_rate";
	$tdatatax_invoice[".allSearchFields"][] = "prod_2_rate";
	$tdatatax_invoice[".allSearchFields"][] = "prod_3_rate";
	$tdatatax_invoice[".allSearchFields"][] = "prod_4_rate";
	$tdatatax_invoice[".allSearchFields"][] = "prod_5_rate";
	$tdatatax_invoice[".allSearchFields"][] = "prod_6_rate";
	$tdatatax_invoice[".allSearchFields"][] = "prod_7_rate";
	$tdatatax_invoice[".allSearchFields"][] = "prod_8_rate";
	$tdatatax_invoice[".allSearchFields"][] = "prod_1_total";
	$tdatatax_invoice[".allSearchFields"][] = "prod_2_total";
	$tdatatax_invoice[".allSearchFields"][] = "prod_3_total";
	$tdatatax_invoice[".allSearchFields"][] = "prod_4_total";
	$tdatatax_invoice[".allSearchFields"][] = "prod_5_total";
	$tdatatax_invoice[".allSearchFields"][] = "prod_6_total";
	$tdatatax_invoice[".allSearchFields"][] = "prod_7_total";
	$tdatatax_invoice[".allSearchFields"][] = "prod_8_total";
	$tdatatax_invoice[".allSearchFields"][] = "total";
	$tdatatax_invoice[".allSearchFields"][] = "vat";
	$tdatatax_invoice[".allSearchFields"][] = "vat_amt";
	$tdatatax_invoice[".allSearchFields"][] = "grand_total";
	$tdatatax_invoice[".allSearchFields"][] = "rupees_in_words";
	$tdatatax_invoice[".allSearchFields"][] = "invoice_type";
	$tdatatax_invoice[".allSearchFields"][] = "prod_1_cgst";
	$tdatatax_invoice[".allSearchFields"][] = "prod_2_cgst";
	$tdatatax_invoice[".allSearchFields"][] = "prod_3_cgst";
	$tdatatax_invoice[".allSearchFields"][] = "prod_4_cgst";
	$tdatatax_invoice[".allSearchFields"][] = "prod_5_cgst";
	$tdatatax_invoice[".allSearchFields"][] = "prod_6_cgst";
	$tdatatax_invoice[".allSearchFields"][] = "prod_7_cgst";
	$tdatatax_invoice[".allSearchFields"][] = "prod_8_cgst";
	$tdatatax_invoice[".allSearchFields"][] = "prod_1_sgst";
	$tdatatax_invoice[".allSearchFields"][] = "prod_2_sgst";
	$tdatatax_invoice[".allSearchFields"][] = "prod_3_sgst";
	$tdatatax_invoice[".allSearchFields"][] = "prod_4_sgst";
	$tdatatax_invoice[".allSearchFields"][] = "prod_5_sgst";
	$tdatatax_invoice[".allSearchFields"][] = "prod_6_sgst";
	$tdatatax_invoice[".allSearchFields"][] = "prod_7_sgst";
	$tdatatax_invoice[".allSearchFields"][] = "prod_8_sgst";
	$tdatatax_invoice[".allSearchFields"][] = "prod_1_igst";
	$tdatatax_invoice[".allSearchFields"][] = "prod_2_igst";
	$tdatatax_invoice[".allSearchFields"][] = "prod_3_igst";
	$tdatatax_invoice[".allSearchFields"][] = "prod_4_igst";
	$tdatatax_invoice[".allSearchFields"][] = "prod_5_igst";
	$tdatatax_invoice[".allSearchFields"][] = "prod_6_igst";
	$tdatatax_invoice[".allSearchFields"][] = "prod_7_igst";
	$tdatatax_invoice[".allSearchFields"][] = "prod_8_igst";
	$tdatatax_invoice[".allSearchFields"][] = "prod_1_hsn";
	$tdatatax_invoice[".allSearchFields"][] = "prod_2_hsn";
	$tdatatax_invoice[".allSearchFields"][] = "prod_3_hsn";
	$tdatatax_invoice[".allSearchFields"][] = "prod_4_hsn";
	$tdatatax_invoice[".allSearchFields"][] = "prod_5_hsn";
	$tdatatax_invoice[".allSearchFields"][] = "prod_6_hsn";
	$tdatatax_invoice[".allSearchFields"][] = "prod_7_hsn";
	$tdatatax_invoice[".allSearchFields"][] = "prod_8_hsn";
	$tdatatax_invoice[".allSearchFields"][] = "prod_1_cgst_amt";
	$tdatatax_invoice[".allSearchFields"][] = "prod_2_cgst_amt";
	$tdatatax_invoice[".allSearchFields"][] = "prod_3_cgst_amt";
	$tdatatax_invoice[".allSearchFields"][] = "prod_4_cgst_amt";
	$tdatatax_invoice[".allSearchFields"][] = "prod_5_cgst_amt";
	$tdatatax_invoice[".allSearchFields"][] = "prod_6_cgst_amt";
	$tdatatax_invoice[".allSearchFields"][] = "prod_7_cgst_amt";
	$tdatatax_invoice[".allSearchFields"][] = "prod_8_cgst_amt";
	$tdatatax_invoice[".allSearchFields"][] = "prod_1_sgst_amt";
	$tdatatax_invoice[".allSearchFields"][] = "prod_2_sgst_amt";
	$tdatatax_invoice[".allSearchFields"][] = "prod_3_sgst_amt";
	$tdatatax_invoice[".allSearchFields"][] = "prod_4_sgst_amt";
	$tdatatax_invoice[".allSearchFields"][] = "prod_5_sgst_amt";
	$tdatatax_invoice[".allSearchFields"][] = "prod_6_sgst_amt";
	$tdatatax_invoice[".allSearchFields"][] = "prod_7_sgst_amt";
	$tdatatax_invoice[".allSearchFields"][] = "prod_8_sgst_amt";
	$tdatatax_invoice[".allSearchFields"][] = "prod_1_igst_amt";
	$tdatatax_invoice[".allSearchFields"][] = "prod_2_igst_amt";
	$tdatatax_invoice[".allSearchFields"][] = "prod_3_igst_amt";
	$tdatatax_invoice[".allSearchFields"][] = "prod_4_igst_amt";
	$tdatatax_invoice[".allSearchFields"][] = "prod_5_igst_amt";
	$tdatatax_invoice[".allSearchFields"][] = "prod_6_igst_amt";
	$tdatatax_invoice[".allSearchFields"][] = "prod_7_igst_amt";
	$tdatatax_invoice[".allSearchFields"][] = "prod_8_igst_amt";
	$tdatatax_invoice[".allSearchFields"][] = "cgst_total";
	$tdatatax_invoice[".allSearchFields"][] = "sgst_total";
	$tdatatax_invoice[".allSearchFields"][] = "igst_total";
	$tdatatax_invoice[".allSearchFields"][] = "prod_1_gtotal";
	$tdatatax_invoice[".allSearchFields"][] = "prod_2_gtotal";
	$tdatatax_invoice[".allSearchFields"][] = "prod_3_gtotal";
	$tdatatax_invoice[".allSearchFields"][] = "prod_4_gtotal";
	$tdatatax_invoice[".allSearchFields"][] = "prod_5_gtotal";
	$tdatatax_invoice[".allSearchFields"][] = "prod_6_gtotal";
	$tdatatax_invoice[".allSearchFields"][] = "prod_7_gtotal";
	$tdatatax_invoice[".allSearchFields"][] = "prod_8_gtotal";
	$tdatatax_invoice[".allSearchFields"][] = "grand_grand_total";
	$tdatatax_invoice[".allSearchFields"][] = "total_gst";
	$tdatatax_invoice[".allSearchFields"][] = "transporter";
	$tdatatax_invoice[".allSearchFields"][] = "vehicle_no";
	$tdatatax_invoice[".allSearchFields"][] = "state_code";
	

$tdatatax_invoice[".googleLikeFields"] = array();
$tdatatax_invoice[".googleLikeFields"][] = "id";
$tdatatax_invoice[".googleLikeFields"][] = "party_name";
$tdatatax_invoice[".googleLikeFields"][] = "party_address";
$tdatatax_invoice[".googleLikeFields"][] = "invoice_no";
$tdatatax_invoice[".googleLikeFields"][] = "invoice_date";
$tdatatax_invoice[".googleLikeFields"][] = "dc_no";
$tdatatax_invoice[".googleLikeFields"][] = "dc_date";
$tdatatax_invoice[".googleLikeFields"][] = "order_no";
$tdatatax_invoice[".googleLikeFields"][] = "order_date";
$tdatatax_invoice[".googleLikeFields"][] = "tin_no";
$tdatatax_invoice[".googleLikeFields"][] = "prod_1";
$tdatatax_invoice[".googleLikeFields"][] = "prod_2";
$tdatatax_invoice[".googleLikeFields"][] = "prod_3";
$tdatatax_invoice[".googleLikeFields"][] = "prod_4";
$tdatatax_invoice[".googleLikeFields"][] = "prod_5";
$tdatatax_invoice[".googleLikeFields"][] = "prod_6";
$tdatatax_invoice[".googleLikeFields"][] = "prod_7";
$tdatatax_invoice[".googleLikeFields"][] = "prod_8";
$tdatatax_invoice[".googleLikeFields"][] = "prod_1_qty";
$tdatatax_invoice[".googleLikeFields"][] = "prod_2_qty";
$tdatatax_invoice[".googleLikeFields"][] = "prod_3_qty";
$tdatatax_invoice[".googleLikeFields"][] = "prod_4_qty";
$tdatatax_invoice[".googleLikeFields"][] = "prod_5_qty";
$tdatatax_invoice[".googleLikeFields"][] = "prod_6_qty";
$tdatatax_invoice[".googleLikeFields"][] = "prod_7_qty";
$tdatatax_invoice[".googleLikeFields"][] = "prod_8_qty";
$tdatatax_invoice[".googleLikeFields"][] = "prod_1_unit";
$tdatatax_invoice[".googleLikeFields"][] = "prod_2_unit";
$tdatatax_invoice[".googleLikeFields"][] = "prod_3_unit";
$tdatatax_invoice[".googleLikeFields"][] = "prod_4_unit";
$tdatatax_invoice[".googleLikeFields"][] = "prod_5_unit";
$tdatatax_invoice[".googleLikeFields"][] = "prod_6_unit";
$tdatatax_invoice[".googleLikeFields"][] = "prod_7_unit";
$tdatatax_invoice[".googleLikeFields"][] = "prod_8_unit";
$tdatatax_invoice[".googleLikeFields"][] = "prod_1_rate";
$tdatatax_invoice[".googleLikeFields"][] = "prod_2_rate";
$tdatatax_invoice[".googleLikeFields"][] = "prod_3_rate";
$tdatatax_invoice[".googleLikeFields"][] = "prod_4_rate";
$tdatatax_invoice[".googleLikeFields"][] = "prod_5_rate";
$tdatatax_invoice[".googleLikeFields"][] = "prod_6_rate";
$tdatatax_invoice[".googleLikeFields"][] = "prod_7_rate";
$tdatatax_invoice[".googleLikeFields"][] = "prod_8_rate";
$tdatatax_invoice[".googleLikeFields"][] = "prod_1_total";
$tdatatax_invoice[".googleLikeFields"][] = "prod_2_total";
$tdatatax_invoice[".googleLikeFields"][] = "prod_3_total";
$tdatatax_invoice[".googleLikeFields"][] = "prod_4_total";
$tdatatax_invoice[".googleLikeFields"][] = "prod_5_total";
$tdatatax_invoice[".googleLikeFields"][] = "prod_6_total";
$tdatatax_invoice[".googleLikeFields"][] = "prod_7_total";
$tdatatax_invoice[".googleLikeFields"][] = "prod_8_total";
$tdatatax_invoice[".googleLikeFields"][] = "total";
$tdatatax_invoice[".googleLikeFields"][] = "vat";
$tdatatax_invoice[".googleLikeFields"][] = "vat_amt";
$tdatatax_invoice[".googleLikeFields"][] = "grand_total";
$tdatatax_invoice[".googleLikeFields"][] = "rupees_in_words";
$tdatatax_invoice[".googleLikeFields"][] = "invoice_type";
$tdatatax_invoice[".googleLikeFields"][] = "prod_1_cgst";
$tdatatax_invoice[".googleLikeFields"][] = "prod_2_cgst";
$tdatatax_invoice[".googleLikeFields"][] = "prod_3_cgst";
$tdatatax_invoice[".googleLikeFields"][] = "prod_4_cgst";
$tdatatax_invoice[".googleLikeFields"][] = "prod_5_cgst";
$tdatatax_invoice[".googleLikeFields"][] = "prod_6_cgst";
$tdatatax_invoice[".googleLikeFields"][] = "prod_7_cgst";
$tdatatax_invoice[".googleLikeFields"][] = "prod_8_cgst";
$tdatatax_invoice[".googleLikeFields"][] = "prod_1_sgst";
$tdatatax_invoice[".googleLikeFields"][] = "prod_2_sgst";
$tdatatax_invoice[".googleLikeFields"][] = "prod_3_sgst";
$tdatatax_invoice[".googleLikeFields"][] = "prod_4_sgst";
$tdatatax_invoice[".googleLikeFields"][] = "prod_5_sgst";
$tdatatax_invoice[".googleLikeFields"][] = "prod_6_sgst";
$tdatatax_invoice[".googleLikeFields"][] = "prod_7_sgst";
$tdatatax_invoice[".googleLikeFields"][] = "prod_8_sgst";
$tdatatax_invoice[".googleLikeFields"][] = "prod_1_igst";
$tdatatax_invoice[".googleLikeFields"][] = "prod_2_igst";
$tdatatax_invoice[".googleLikeFields"][] = "prod_3_igst";
$tdatatax_invoice[".googleLikeFields"][] = "prod_4_igst";
$tdatatax_invoice[".googleLikeFields"][] = "prod_5_igst";
$tdatatax_invoice[".googleLikeFields"][] = "prod_6_igst";
$tdatatax_invoice[".googleLikeFields"][] = "prod_7_igst";
$tdatatax_invoice[".googleLikeFields"][] = "prod_8_igst";
$tdatatax_invoice[".googleLikeFields"][] = "prod_1_hsn";
$tdatatax_invoice[".googleLikeFields"][] = "prod_2_hsn";
$tdatatax_invoice[".googleLikeFields"][] = "prod_3_hsn";
$tdatatax_invoice[".googleLikeFields"][] = "prod_4_hsn";
$tdatatax_invoice[".googleLikeFields"][] = "prod_5_hsn";
$tdatatax_invoice[".googleLikeFields"][] = "prod_6_hsn";
$tdatatax_invoice[".googleLikeFields"][] = "prod_7_hsn";
$tdatatax_invoice[".googleLikeFields"][] = "prod_8_hsn";
$tdatatax_invoice[".googleLikeFields"][] = "prod_1_cgst_amt";
$tdatatax_invoice[".googleLikeFields"][] = "prod_2_cgst_amt";
$tdatatax_invoice[".googleLikeFields"][] = "prod_3_cgst_amt";
$tdatatax_invoice[".googleLikeFields"][] = "prod_4_cgst_amt";
$tdatatax_invoice[".googleLikeFields"][] = "prod_5_cgst_amt";
$tdatatax_invoice[".googleLikeFields"][] = "prod_6_cgst_amt";
$tdatatax_invoice[".googleLikeFields"][] = "prod_7_cgst_amt";
$tdatatax_invoice[".googleLikeFields"][] = "prod_8_cgst_amt";
$tdatatax_invoice[".googleLikeFields"][] = "prod_1_sgst_amt";
$tdatatax_invoice[".googleLikeFields"][] = "prod_2_sgst_amt";
$tdatatax_invoice[".googleLikeFields"][] = "prod_3_sgst_amt";
$tdatatax_invoice[".googleLikeFields"][] = "prod_4_sgst_amt";
$tdatatax_invoice[".googleLikeFields"][] = "prod_5_sgst_amt";
$tdatatax_invoice[".googleLikeFields"][] = "prod_6_sgst_amt";
$tdatatax_invoice[".googleLikeFields"][] = "prod_7_sgst_amt";
$tdatatax_invoice[".googleLikeFields"][] = "prod_8_sgst_amt";
$tdatatax_invoice[".googleLikeFields"][] = "prod_1_igst_amt";
$tdatatax_invoice[".googleLikeFields"][] = "prod_2_igst_amt";
$tdatatax_invoice[".googleLikeFields"][] = "prod_3_igst_amt";
$tdatatax_invoice[".googleLikeFields"][] = "prod_4_igst_amt";
$tdatatax_invoice[".googleLikeFields"][] = "prod_5_igst_amt";
$tdatatax_invoice[".googleLikeFields"][] = "prod_6_igst_amt";
$tdatatax_invoice[".googleLikeFields"][] = "prod_7_igst_amt";
$tdatatax_invoice[".googleLikeFields"][] = "prod_8_igst_amt";
$tdatatax_invoice[".googleLikeFields"][] = "cgst_total";
$tdatatax_invoice[".googleLikeFields"][] = "sgst_total";
$tdatatax_invoice[".googleLikeFields"][] = "igst_total";
$tdatatax_invoice[".googleLikeFields"][] = "prod_1_gtotal";
$tdatatax_invoice[".googleLikeFields"][] = "prod_2_gtotal";
$tdatatax_invoice[".googleLikeFields"][] = "prod_3_gtotal";
$tdatatax_invoice[".googleLikeFields"][] = "prod_4_gtotal";
$tdatatax_invoice[".googleLikeFields"][] = "prod_5_gtotal";
$tdatatax_invoice[".googleLikeFields"][] = "prod_6_gtotal";
$tdatatax_invoice[".googleLikeFields"][] = "prod_7_gtotal";
$tdatatax_invoice[".googleLikeFields"][] = "prod_8_gtotal";
$tdatatax_invoice[".googleLikeFields"][] = "grand_grand_total";
$tdatatax_invoice[".googleLikeFields"][] = "total_gst";
$tdatatax_invoice[".googleLikeFields"][] = "transporter";
$tdatatax_invoice[".googleLikeFields"][] = "vehicle_no";
$tdatatax_invoice[".googleLikeFields"][] = "state_code";


$tdatatax_invoice[".advSearchFields"] = array();
$tdatatax_invoice[".advSearchFields"][] = "id";
$tdatatax_invoice[".advSearchFields"][] = "party_name";
$tdatatax_invoice[".advSearchFields"][] = "party_address";
$tdatatax_invoice[".advSearchFields"][] = "invoice_no";
$tdatatax_invoice[".advSearchFields"][] = "invoice_date";
$tdatatax_invoice[".advSearchFields"][] = "dc_no";
$tdatatax_invoice[".advSearchFields"][] = "dc_date";
$tdatatax_invoice[".advSearchFields"][] = "order_no";
$tdatatax_invoice[".advSearchFields"][] = "order_date";
$tdatatax_invoice[".advSearchFields"][] = "tin_no";
$tdatatax_invoice[".advSearchFields"][] = "prod_1";
$tdatatax_invoice[".advSearchFields"][] = "prod_2";
$tdatatax_invoice[".advSearchFields"][] = "prod_3";
$tdatatax_invoice[".advSearchFields"][] = "prod_4";
$tdatatax_invoice[".advSearchFields"][] = "prod_5";
$tdatatax_invoice[".advSearchFields"][] = "prod_6";
$tdatatax_invoice[".advSearchFields"][] = "prod_7";
$tdatatax_invoice[".advSearchFields"][] = "prod_8";
$tdatatax_invoice[".advSearchFields"][] = "prod_1_qty";
$tdatatax_invoice[".advSearchFields"][] = "prod_2_qty";
$tdatatax_invoice[".advSearchFields"][] = "prod_3_qty";
$tdatatax_invoice[".advSearchFields"][] = "prod_4_qty";
$tdatatax_invoice[".advSearchFields"][] = "prod_5_qty";
$tdatatax_invoice[".advSearchFields"][] = "prod_6_qty";
$tdatatax_invoice[".advSearchFields"][] = "prod_7_qty";
$tdatatax_invoice[".advSearchFields"][] = "prod_8_qty";
$tdatatax_invoice[".advSearchFields"][] = "prod_1_unit";
$tdatatax_invoice[".advSearchFields"][] = "prod_2_unit";
$tdatatax_invoice[".advSearchFields"][] = "prod_3_unit";
$tdatatax_invoice[".advSearchFields"][] = "prod_4_unit";
$tdatatax_invoice[".advSearchFields"][] = "prod_5_unit";
$tdatatax_invoice[".advSearchFields"][] = "prod_6_unit";
$tdatatax_invoice[".advSearchFields"][] = "prod_7_unit";
$tdatatax_invoice[".advSearchFields"][] = "prod_8_unit";
$tdatatax_invoice[".advSearchFields"][] = "prod_1_rate";
$tdatatax_invoice[".advSearchFields"][] = "prod_2_rate";
$tdatatax_invoice[".advSearchFields"][] = "prod_3_rate";
$tdatatax_invoice[".advSearchFields"][] = "prod_4_rate";
$tdatatax_invoice[".advSearchFields"][] = "prod_5_rate";
$tdatatax_invoice[".advSearchFields"][] = "prod_6_rate";
$tdatatax_invoice[".advSearchFields"][] = "prod_7_rate";
$tdatatax_invoice[".advSearchFields"][] = "prod_8_rate";
$tdatatax_invoice[".advSearchFields"][] = "prod_1_total";
$tdatatax_invoice[".advSearchFields"][] = "prod_2_total";
$tdatatax_invoice[".advSearchFields"][] = "prod_3_total";
$tdatatax_invoice[".advSearchFields"][] = "prod_4_total";
$tdatatax_invoice[".advSearchFields"][] = "prod_5_total";
$tdatatax_invoice[".advSearchFields"][] = "prod_6_total";
$tdatatax_invoice[".advSearchFields"][] = "prod_7_total";
$tdatatax_invoice[".advSearchFields"][] = "prod_8_total";
$tdatatax_invoice[".advSearchFields"][] = "total";
$tdatatax_invoice[".advSearchFields"][] = "vat";
$tdatatax_invoice[".advSearchFields"][] = "vat_amt";
$tdatatax_invoice[".advSearchFields"][] = "grand_total";
$tdatatax_invoice[".advSearchFields"][] = "rupees_in_words";
$tdatatax_invoice[".advSearchFields"][] = "invoice_type";
$tdatatax_invoice[".advSearchFields"][] = "prod_1_cgst";
$tdatatax_invoice[".advSearchFields"][] = "prod_2_cgst";
$tdatatax_invoice[".advSearchFields"][] = "prod_3_cgst";
$tdatatax_invoice[".advSearchFields"][] = "prod_4_cgst";
$tdatatax_invoice[".advSearchFields"][] = "prod_5_cgst";
$tdatatax_invoice[".advSearchFields"][] = "prod_6_cgst";
$tdatatax_invoice[".advSearchFields"][] = "prod_7_cgst";
$tdatatax_invoice[".advSearchFields"][] = "prod_8_cgst";
$tdatatax_invoice[".advSearchFields"][] = "prod_1_sgst";
$tdatatax_invoice[".advSearchFields"][] = "prod_2_sgst";
$tdatatax_invoice[".advSearchFields"][] = "prod_3_sgst";
$tdatatax_invoice[".advSearchFields"][] = "prod_4_sgst";
$tdatatax_invoice[".advSearchFields"][] = "prod_5_sgst";
$tdatatax_invoice[".advSearchFields"][] = "prod_6_sgst";
$tdatatax_invoice[".advSearchFields"][] = "prod_7_sgst";
$tdatatax_invoice[".advSearchFields"][] = "prod_8_sgst";
$tdatatax_invoice[".advSearchFields"][] = "prod_1_igst";
$tdatatax_invoice[".advSearchFields"][] = "prod_2_igst";
$tdatatax_invoice[".advSearchFields"][] = "prod_3_igst";
$tdatatax_invoice[".advSearchFields"][] = "prod_4_igst";
$tdatatax_invoice[".advSearchFields"][] = "prod_5_igst";
$tdatatax_invoice[".advSearchFields"][] = "prod_6_igst";
$tdatatax_invoice[".advSearchFields"][] = "prod_7_igst";
$tdatatax_invoice[".advSearchFields"][] = "prod_8_igst";
$tdatatax_invoice[".advSearchFields"][] = "prod_1_hsn";
$tdatatax_invoice[".advSearchFields"][] = "prod_2_hsn";
$tdatatax_invoice[".advSearchFields"][] = "prod_3_hsn";
$tdatatax_invoice[".advSearchFields"][] = "prod_4_hsn";
$tdatatax_invoice[".advSearchFields"][] = "prod_5_hsn";
$tdatatax_invoice[".advSearchFields"][] = "prod_6_hsn";
$tdatatax_invoice[".advSearchFields"][] = "prod_7_hsn";
$tdatatax_invoice[".advSearchFields"][] = "prod_8_hsn";
$tdatatax_invoice[".advSearchFields"][] = "prod_1_cgst_amt";
$tdatatax_invoice[".advSearchFields"][] = "prod_2_cgst_amt";
$tdatatax_invoice[".advSearchFields"][] = "prod_3_cgst_amt";
$tdatatax_invoice[".advSearchFields"][] = "prod_4_cgst_amt";
$tdatatax_invoice[".advSearchFields"][] = "prod_5_cgst_amt";
$tdatatax_invoice[".advSearchFields"][] = "prod_6_cgst_amt";
$tdatatax_invoice[".advSearchFields"][] = "prod_7_cgst_amt";
$tdatatax_invoice[".advSearchFields"][] = "prod_8_cgst_amt";
$tdatatax_invoice[".advSearchFields"][] = "prod_1_sgst_amt";
$tdatatax_invoice[".advSearchFields"][] = "prod_2_sgst_amt";
$tdatatax_invoice[".advSearchFields"][] = "prod_3_sgst_amt";
$tdatatax_invoice[".advSearchFields"][] = "prod_4_sgst_amt";
$tdatatax_invoice[".advSearchFields"][] = "prod_5_sgst_amt";
$tdatatax_invoice[".advSearchFields"][] = "prod_6_sgst_amt";
$tdatatax_invoice[".advSearchFields"][] = "prod_7_sgst_amt";
$tdatatax_invoice[".advSearchFields"][] = "prod_8_sgst_amt";
$tdatatax_invoice[".advSearchFields"][] = "prod_1_igst_amt";
$tdatatax_invoice[".advSearchFields"][] = "prod_2_igst_amt";
$tdatatax_invoice[".advSearchFields"][] = "prod_3_igst_amt";
$tdatatax_invoice[".advSearchFields"][] = "prod_4_igst_amt";
$tdatatax_invoice[".advSearchFields"][] = "prod_5_igst_amt";
$tdatatax_invoice[".advSearchFields"][] = "prod_6_igst_amt";
$tdatatax_invoice[".advSearchFields"][] = "prod_7_igst_amt";
$tdatatax_invoice[".advSearchFields"][] = "prod_8_igst_amt";
$tdatatax_invoice[".advSearchFields"][] = "cgst_total";
$tdatatax_invoice[".advSearchFields"][] = "sgst_total";
$tdatatax_invoice[".advSearchFields"][] = "igst_total";
$tdatatax_invoice[".advSearchFields"][] = "prod_1_gtotal";
$tdatatax_invoice[".advSearchFields"][] = "prod_2_gtotal";
$tdatatax_invoice[".advSearchFields"][] = "prod_3_gtotal";
$tdatatax_invoice[".advSearchFields"][] = "prod_4_gtotal";
$tdatatax_invoice[".advSearchFields"][] = "prod_5_gtotal";
$tdatatax_invoice[".advSearchFields"][] = "prod_6_gtotal";
$tdatatax_invoice[".advSearchFields"][] = "prod_7_gtotal";
$tdatatax_invoice[".advSearchFields"][] = "prod_8_gtotal";
$tdatatax_invoice[".advSearchFields"][] = "grand_grand_total";
$tdatatax_invoice[".advSearchFields"][] = "total_gst";
$tdatatax_invoice[".advSearchFields"][] = "transporter";
$tdatatax_invoice[".advSearchFields"][] = "vehicle_no";
$tdatatax_invoice[".advSearchFields"][] = "state_code";

$tdatatax_invoice[".tableType"] = "list";

$tdatatax_invoice[".printerPageOrientation"] = 0;
$tdatatax_invoice[".nPrinterPageScale"] = 100;

$tdatatax_invoice[".nPrinterSplitRecords"] = 40;

$tdatatax_invoice[".nPrinterPDFSplitRecords"] = 40;





	





// view page pdf

// print page pdf


$tdatatax_invoice[".pageSize"] = 20;

$tdatatax_invoice[".warnLeavingPages"] = true;



$tstrOrderBy = "";
if(strlen($tstrOrderBy) && strtolower(substr($tstrOrderBy,0,8))!="order by")
	$tstrOrderBy = "order by ".$tstrOrderBy;
$tdatatax_invoice[".strOrderBy"] = $tstrOrderBy;

$tdatatax_invoice[".orderindexes"] = array();

$tdatatax_invoice[".sqlHead"] = "SELECT id,  	party_name,  	party_address,  	invoice_no,  	invoice_date,  	dc_no,  	dc_date,  	order_no,  	order_date,  	tin_no,  	prod_1,  	prod_2,  	prod_3,  	prod_4,  	prod_5,  	prod_6,  	prod_7,  	prod_8,  	prod_1_qty,  	prod_2_qty,  	prod_3_qty,  	prod_4_qty,  	prod_5_qty,  	prod_6_qty,  	prod_7_qty,  	prod_8_qty,  	prod_1_unit,  	prod_2_unit,  	prod_3_unit,  	prod_4_unit,  	prod_5_unit,  	prod_6_unit,  	prod_7_unit,  	prod_8_unit,  	prod_1_rate,  	prod_2_rate,  	prod_3_rate,  	prod_4_rate,  	prod_5_rate,  	prod_6_rate,  	prod_7_rate,  	prod_8_rate,  	prod_1_total,  	prod_2_total,  	prod_3_total,  	prod_4_total,  	prod_5_total,  	prod_6_total,  	prod_7_total,  	prod_8_total,  	total,  	vat,  	vat_amt,  	grand_total,  	rupees_in_words,  	invoice_type,  	prod_1_cgst,  	prod_2_cgst,  	prod_3_cgst,  	prod_4_cgst,  	prod_5_cgst,  	prod_6_cgst,  	prod_7_cgst,  	prod_8_cgst,  	prod_1_sgst,  	prod_2_sgst,  	prod_3_sgst,  	prod_4_sgst,  	prod_5_sgst,  	prod_6_sgst,  	prod_7_sgst,  	prod_8_sgst,  	prod_1_igst,  	prod_2_igst,  	prod_3_igst,  	prod_4_igst,  	prod_5_igst,  	prod_6_igst,  	prod_7_igst,  	prod_8_igst,  	prod_1_hsn,  	prod_2_hsn,  	prod_3_hsn,  	prod_4_hsn,  	prod_5_hsn,  	prod_6_hsn,  	prod_7_hsn,  	prod_8_hsn,  	prod_1_cgst_amt,  	prod_2_cgst_amt,  	prod_3_cgst_amt,  	prod_4_cgst_amt,  	prod_5_cgst_amt,  	prod_6_cgst_amt,  	prod_7_cgst_amt,  	prod_8_cgst_amt,  	prod_1_sgst_amt,  	prod_2_sgst_amt,  	prod_3_sgst_amt,  	prod_4_sgst_amt,  	prod_5_sgst_amt,  	prod_6_sgst_amt,  	prod_7_sgst_amt,  	prod_8_sgst_amt,  	prod_1_igst_amt,  	prod_2_igst_amt,  	prod_3_igst_amt,  	prod_4_igst_amt,  	prod_5_igst_amt,  	prod_6_igst_amt,  	prod_7_igst_amt,  	prod_8_igst_amt,  	cgst_total,  	sgst_total,  	igst_total,  	prod_1_gtotal,  	prod_2_gtotal,  	prod_3_gtotal,  	prod_4_gtotal,  	prod_5_gtotal,  	prod_6_gtotal,  	prod_7_gtotal,  	prod_8_gtotal,  	grand_grand_total,  	total_gst,  	transporter,  	vehicle_no,  	state_code";
$tdatatax_invoice[".sqlFrom"] = "FROM tax_invoice";
$tdatatax_invoice[".sqlWhereExpr"] = "";
$tdatatax_invoice[".sqlTail"] = "";




//fill array of records per page for list and report without group fields
$arrRPP = array();
$arrRPP[] = 10;
$arrRPP[] = 20;
$arrRPP[] = 30;
$arrRPP[] = 50;
$arrRPP[] = 100;
$arrRPP[] = 500;
$arrRPP[] = -1;
$tdatatax_invoice[".arrRecsPerPage"] = $arrRPP;

//fill array of groups per page for report with group fields
$arrGPP = array();
$arrGPP[] = 1;
$arrGPP[] = 3;
$arrGPP[] = 5;
$arrGPP[] = 10;
$arrGPP[] = 50;
$arrGPP[] = 100;
$arrGPP[] = -1;
$tdatatax_invoice[".arrGroupsPerPage"] = $arrGPP;

$tdatatax_invoice[".highlightSearchResults"] = true;

$tableKeystax_invoice = array();
$tableKeystax_invoice[] = "id";
$tdatatax_invoice[".Keys"] = $tableKeystax_invoice;

$tdatatax_invoice[".listFields"] = array();
$tdatatax_invoice[".listFields"][] = "id";
$tdatatax_invoice[".listFields"][] = "party_name";
$tdatatax_invoice[".listFields"][] = "party_address";
$tdatatax_invoice[".listFields"][] = "invoice_no";
$tdatatax_invoice[".listFields"][] = "invoice_date";
$tdatatax_invoice[".listFields"][] = "dc_no";
$tdatatax_invoice[".listFields"][] = "dc_date";
$tdatatax_invoice[".listFields"][] = "order_no";
$tdatatax_invoice[".listFields"][] = "order_date";
$tdatatax_invoice[".listFields"][] = "tin_no";
$tdatatax_invoice[".listFields"][] = "prod_1";
$tdatatax_invoice[".listFields"][] = "prod_2";
$tdatatax_invoice[".listFields"][] = "prod_3";
$tdatatax_invoice[".listFields"][] = "prod_4";
$tdatatax_invoice[".listFields"][] = "prod_5";
$tdatatax_invoice[".listFields"][] = "prod_6";
$tdatatax_invoice[".listFields"][] = "prod_7";
$tdatatax_invoice[".listFields"][] = "prod_8";
$tdatatax_invoice[".listFields"][] = "prod_1_qty";
$tdatatax_invoice[".listFields"][] = "prod_2_qty";
$tdatatax_invoice[".listFields"][] = "prod_3_qty";
$tdatatax_invoice[".listFields"][] = "prod_4_qty";
$tdatatax_invoice[".listFields"][] = "prod_5_qty";
$tdatatax_invoice[".listFields"][] = "prod_6_qty";
$tdatatax_invoice[".listFields"][] = "prod_7_qty";
$tdatatax_invoice[".listFields"][] = "prod_8_qty";
$tdatatax_invoice[".listFields"][] = "prod_1_unit";
$tdatatax_invoice[".listFields"][] = "prod_2_unit";
$tdatatax_invoice[".listFields"][] = "prod_3_unit";
$tdatatax_invoice[".listFields"][] = "prod_4_unit";
$tdatatax_invoice[".listFields"][] = "prod_5_unit";
$tdatatax_invoice[".listFields"][] = "prod_6_unit";
$tdatatax_invoice[".listFields"][] = "prod_7_unit";
$tdatatax_invoice[".listFields"][] = "prod_8_unit";
$tdatatax_invoice[".listFields"][] = "prod_1_rate";
$tdatatax_invoice[".listFields"][] = "prod_2_rate";
$tdatatax_invoice[".listFields"][] = "prod_3_rate";
$tdatatax_invoice[".listFields"][] = "prod_4_rate";
$tdatatax_invoice[".listFields"][] = "prod_5_rate";
$tdatatax_invoice[".listFields"][] = "prod_6_rate";
$tdatatax_invoice[".listFields"][] = "prod_7_rate";
$tdatatax_invoice[".listFields"][] = "prod_8_rate";
$tdatatax_invoice[".listFields"][] = "prod_1_total";
$tdatatax_invoice[".listFields"][] = "prod_2_total";
$tdatatax_invoice[".listFields"][] = "prod_3_total";
$tdatatax_invoice[".listFields"][] = "prod_4_total";
$tdatatax_invoice[".listFields"][] = "prod_5_total";
$tdatatax_invoice[".listFields"][] = "prod_6_total";
$tdatatax_invoice[".listFields"][] = "prod_7_total";
$tdatatax_invoice[".listFields"][] = "prod_8_total";
$tdatatax_invoice[".listFields"][] = "total";
$tdatatax_invoice[".listFields"][] = "vat";
$tdatatax_invoice[".listFields"][] = "vat_amt";
$tdatatax_invoice[".listFields"][] = "grand_total";
$tdatatax_invoice[".listFields"][] = "rupees_in_words";
$tdatatax_invoice[".listFields"][] = "invoice_type";
$tdatatax_invoice[".listFields"][] = "prod_1_cgst";
$tdatatax_invoice[".listFields"][] = "prod_2_cgst";
$tdatatax_invoice[".listFields"][] = "prod_3_cgst";
$tdatatax_invoice[".listFields"][] = "prod_4_cgst";
$tdatatax_invoice[".listFields"][] = "prod_5_cgst";
$tdatatax_invoice[".listFields"][] = "prod_6_cgst";
$tdatatax_invoice[".listFields"][] = "prod_7_cgst";
$tdatatax_invoice[".listFields"][] = "prod_8_cgst";
$tdatatax_invoice[".listFields"][] = "prod_1_sgst";
$tdatatax_invoice[".listFields"][] = "prod_2_sgst";
$tdatatax_invoice[".listFields"][] = "prod_3_sgst";
$tdatatax_invoice[".listFields"][] = "prod_4_sgst";
$tdatatax_invoice[".listFields"][] = "prod_5_sgst";
$tdatatax_invoice[".listFields"][] = "prod_6_sgst";
$tdatatax_invoice[".listFields"][] = "prod_7_sgst";
$tdatatax_invoice[".listFields"][] = "prod_8_sgst";
$tdatatax_invoice[".listFields"][] = "prod_1_igst";
$tdatatax_invoice[".listFields"][] = "prod_2_igst";
$tdatatax_invoice[".listFields"][] = "prod_3_igst";
$tdatatax_invoice[".listFields"][] = "prod_4_igst";
$tdatatax_invoice[".listFields"][] = "prod_5_igst";
$tdatatax_invoice[".listFields"][] = "prod_6_igst";
$tdatatax_invoice[".listFields"][] = "prod_7_igst";
$tdatatax_invoice[".listFields"][] = "prod_8_igst";
$tdatatax_invoice[".listFields"][] = "prod_1_hsn";
$tdatatax_invoice[".listFields"][] = "prod_2_hsn";
$tdatatax_invoice[".listFields"][] = "prod_3_hsn";
$tdatatax_invoice[".listFields"][] = "prod_4_hsn";
$tdatatax_invoice[".listFields"][] = "prod_5_hsn";
$tdatatax_invoice[".listFields"][] = "prod_6_hsn";
$tdatatax_invoice[".listFields"][] = "prod_7_hsn";
$tdatatax_invoice[".listFields"][] = "prod_8_hsn";
$tdatatax_invoice[".listFields"][] = "prod_1_cgst_amt";
$tdatatax_invoice[".listFields"][] = "prod_2_cgst_amt";
$tdatatax_invoice[".listFields"][] = "prod_3_cgst_amt";
$tdatatax_invoice[".listFields"][] = "prod_4_cgst_amt";
$tdatatax_invoice[".listFields"][] = "prod_5_cgst_amt";
$tdatatax_invoice[".listFields"][] = "prod_6_cgst_amt";
$tdatatax_invoice[".listFields"][] = "prod_7_cgst_amt";
$tdatatax_invoice[".listFields"][] = "prod_8_cgst_amt";
$tdatatax_invoice[".listFields"][] = "prod_1_sgst_amt";
$tdatatax_invoice[".listFields"][] = "prod_2_sgst_amt";
$tdatatax_invoice[".listFields"][] = "prod_3_sgst_amt";
$tdatatax_invoice[".listFields"][] = "prod_4_sgst_amt";
$tdatatax_invoice[".listFields"][] = "prod_5_sgst_amt";
$tdatatax_invoice[".listFields"][] = "prod_6_sgst_amt";
$tdatatax_invoice[".listFields"][] = "prod_7_sgst_amt";
$tdatatax_invoice[".listFields"][] = "prod_8_sgst_amt";
$tdatatax_invoice[".listFields"][] = "prod_1_igst_amt";
$tdatatax_invoice[".listFields"][] = "prod_2_igst_amt";
$tdatatax_invoice[".listFields"][] = "prod_3_igst_amt";
$tdatatax_invoice[".listFields"][] = "prod_4_igst_amt";
$tdatatax_invoice[".listFields"][] = "prod_5_igst_amt";
$tdatatax_invoice[".listFields"][] = "prod_6_igst_amt";
$tdatatax_invoice[".listFields"][] = "prod_7_igst_amt";
$tdatatax_invoice[".listFields"][] = "prod_8_igst_amt";
$tdatatax_invoice[".listFields"][] = "cgst_total";
$tdatatax_invoice[".listFields"][] = "sgst_total";
$tdatatax_invoice[".listFields"][] = "igst_total";
$tdatatax_invoice[".listFields"][] = "prod_1_gtotal";
$tdatatax_invoice[".listFields"][] = "prod_2_gtotal";
$tdatatax_invoice[".listFields"][] = "prod_3_gtotal";
$tdatatax_invoice[".listFields"][] = "prod_4_gtotal";
$tdatatax_invoice[".listFields"][] = "prod_5_gtotal";
$tdatatax_invoice[".listFields"][] = "prod_6_gtotal";
$tdatatax_invoice[".listFields"][] = "prod_7_gtotal";
$tdatatax_invoice[".listFields"][] = "prod_8_gtotal";
$tdatatax_invoice[".listFields"][] = "grand_grand_total";
$tdatatax_invoice[".listFields"][] = "total_gst";
$tdatatax_invoice[".listFields"][] = "transporter";
$tdatatax_invoice[".listFields"][] = "vehicle_no";
$tdatatax_invoice[".listFields"][] = "state_code";

$tdatatax_invoice[".hideMobileList"] = array();


$tdatatax_invoice[".viewFields"] = array();
$tdatatax_invoice[".viewFields"][] = "id";
$tdatatax_invoice[".viewFields"][] = "party_name";
$tdatatax_invoice[".viewFields"][] = "party_address";
$tdatatax_invoice[".viewFields"][] = "invoice_no";
$tdatatax_invoice[".viewFields"][] = "invoice_date";
$tdatatax_invoice[".viewFields"][] = "dc_no";
$tdatatax_invoice[".viewFields"][] = "dc_date";
$tdatatax_invoice[".viewFields"][] = "order_no";
$tdatatax_invoice[".viewFields"][] = "order_date";
$tdatatax_invoice[".viewFields"][] = "tin_no";
$tdatatax_invoice[".viewFields"][] = "prod_1";
$tdatatax_invoice[".viewFields"][] = "prod_2";
$tdatatax_invoice[".viewFields"][] = "prod_3";
$tdatatax_invoice[".viewFields"][] = "prod_4";
$tdatatax_invoice[".viewFields"][] = "prod_5";
$tdatatax_invoice[".viewFields"][] = "prod_6";
$tdatatax_invoice[".viewFields"][] = "prod_7";
$tdatatax_invoice[".viewFields"][] = "prod_8";
$tdatatax_invoice[".viewFields"][] = "prod_1_qty";
$tdatatax_invoice[".viewFields"][] = "prod_2_qty";
$tdatatax_invoice[".viewFields"][] = "prod_3_qty";
$tdatatax_invoice[".viewFields"][] = "prod_4_qty";
$tdatatax_invoice[".viewFields"][] = "prod_5_qty";
$tdatatax_invoice[".viewFields"][] = "prod_6_qty";
$tdatatax_invoice[".viewFields"][] = "prod_7_qty";
$tdatatax_invoice[".viewFields"][] = "prod_8_qty";
$tdatatax_invoice[".viewFields"][] = "prod_1_unit";
$tdatatax_invoice[".viewFields"][] = "prod_2_unit";
$tdatatax_invoice[".viewFields"][] = "prod_3_unit";
$tdatatax_invoice[".viewFields"][] = "prod_4_unit";
$tdatatax_invoice[".viewFields"][] = "prod_5_unit";
$tdatatax_invoice[".viewFields"][] = "prod_6_unit";
$tdatatax_invoice[".viewFields"][] = "prod_7_unit";
$tdatatax_invoice[".viewFields"][] = "prod_8_unit";
$tdatatax_invoice[".viewFields"][] = "prod_1_rate";
$tdatatax_invoice[".viewFields"][] = "prod_2_rate";
$tdatatax_invoice[".viewFields"][] = "prod_3_rate";
$tdatatax_invoice[".viewFields"][] = "prod_4_rate";
$tdatatax_invoice[".viewFields"][] = "prod_5_rate";
$tdatatax_invoice[".viewFields"][] = "prod_6_rate";
$tdatatax_invoice[".viewFields"][] = "prod_7_rate";
$tdatatax_invoice[".viewFields"][] = "prod_8_rate";
$tdatatax_invoice[".viewFields"][] = "prod_1_total";
$tdatatax_invoice[".viewFields"][] = "prod_2_total";
$tdatatax_invoice[".viewFields"][] = "prod_3_total";
$tdatatax_invoice[".viewFields"][] = "prod_4_total";
$tdatatax_invoice[".viewFields"][] = "prod_5_total";
$tdatatax_invoice[".viewFields"][] = "prod_6_total";
$tdatatax_invoice[".viewFields"][] = "prod_7_total";
$tdatatax_invoice[".viewFields"][] = "prod_8_total";
$tdatatax_invoice[".viewFields"][] = "total";
$tdatatax_invoice[".viewFields"][] = "vat";
$tdatatax_invoice[".viewFields"][] = "vat_amt";
$tdatatax_invoice[".viewFields"][] = "grand_total";
$tdatatax_invoice[".viewFields"][] = "rupees_in_words";
$tdatatax_invoice[".viewFields"][] = "invoice_type";
$tdatatax_invoice[".viewFields"][] = "prod_1_cgst";
$tdatatax_invoice[".viewFields"][] = "prod_2_cgst";
$tdatatax_invoice[".viewFields"][] = "prod_3_cgst";
$tdatatax_invoice[".viewFields"][] = "prod_4_cgst";
$tdatatax_invoice[".viewFields"][] = "prod_5_cgst";
$tdatatax_invoice[".viewFields"][] = "prod_6_cgst";
$tdatatax_invoice[".viewFields"][] = "prod_7_cgst";
$tdatatax_invoice[".viewFields"][] = "prod_8_cgst";
$tdatatax_invoice[".viewFields"][] = "prod_1_sgst";
$tdatatax_invoice[".viewFields"][] = "prod_2_sgst";
$tdatatax_invoice[".viewFields"][] = "prod_3_sgst";
$tdatatax_invoice[".viewFields"][] = "prod_4_sgst";
$tdatatax_invoice[".viewFields"][] = "prod_5_sgst";
$tdatatax_invoice[".viewFields"][] = "prod_6_sgst";
$tdatatax_invoice[".viewFields"][] = "prod_7_sgst";
$tdatatax_invoice[".viewFields"][] = "prod_8_sgst";
$tdatatax_invoice[".viewFields"][] = "prod_1_igst";
$tdatatax_invoice[".viewFields"][] = "prod_2_igst";
$tdatatax_invoice[".viewFields"][] = "prod_3_igst";
$tdatatax_invoice[".viewFields"][] = "prod_4_igst";
$tdatatax_invoice[".viewFields"][] = "prod_5_igst";
$tdatatax_invoice[".viewFields"][] = "prod_6_igst";
$tdatatax_invoice[".viewFields"][] = "prod_7_igst";
$tdatatax_invoice[".viewFields"][] = "prod_8_igst";
$tdatatax_invoice[".viewFields"][] = "prod_1_hsn";
$tdatatax_invoice[".viewFields"][] = "prod_2_hsn";
$tdatatax_invoice[".viewFields"][] = "prod_3_hsn";
$tdatatax_invoice[".viewFields"][] = "prod_4_hsn";
$tdatatax_invoice[".viewFields"][] = "prod_5_hsn";
$tdatatax_invoice[".viewFields"][] = "prod_6_hsn";
$tdatatax_invoice[".viewFields"][] = "prod_7_hsn";
$tdatatax_invoice[".viewFields"][] = "prod_8_hsn";
$tdatatax_invoice[".viewFields"][] = "prod_1_cgst_amt";
$tdatatax_invoice[".viewFields"][] = "prod_2_cgst_amt";
$tdatatax_invoice[".viewFields"][] = "prod_3_cgst_amt";
$tdatatax_invoice[".viewFields"][] = "prod_4_cgst_amt";
$tdatatax_invoice[".viewFields"][] = "prod_5_cgst_amt";
$tdatatax_invoice[".viewFields"][] = "prod_6_cgst_amt";
$tdatatax_invoice[".viewFields"][] = "prod_7_cgst_amt";
$tdatatax_invoice[".viewFields"][] = "prod_8_cgst_amt";
$tdatatax_invoice[".viewFields"][] = "prod_1_sgst_amt";
$tdatatax_invoice[".viewFields"][] = "prod_2_sgst_amt";
$tdatatax_invoice[".viewFields"][] = "prod_3_sgst_amt";
$tdatatax_invoice[".viewFields"][] = "prod_4_sgst_amt";
$tdatatax_invoice[".viewFields"][] = "prod_5_sgst_amt";
$tdatatax_invoice[".viewFields"][] = "prod_6_sgst_amt";
$tdatatax_invoice[".viewFields"][] = "prod_7_sgst_amt";
$tdatatax_invoice[".viewFields"][] = "prod_8_sgst_amt";
$tdatatax_invoice[".viewFields"][] = "prod_1_igst_amt";
$tdatatax_invoice[".viewFields"][] = "prod_2_igst_amt";
$tdatatax_invoice[".viewFields"][] = "prod_3_igst_amt";
$tdatatax_invoice[".viewFields"][] = "prod_4_igst_amt";
$tdatatax_invoice[".viewFields"][] = "prod_5_igst_amt";
$tdatatax_invoice[".viewFields"][] = "prod_6_igst_amt";
$tdatatax_invoice[".viewFields"][] = "prod_7_igst_amt";
$tdatatax_invoice[".viewFields"][] = "prod_8_igst_amt";
$tdatatax_invoice[".viewFields"][] = "cgst_total";
$tdatatax_invoice[".viewFields"][] = "sgst_total";
$tdatatax_invoice[".viewFields"][] = "igst_total";
$tdatatax_invoice[".viewFields"][] = "prod_1_gtotal";
$tdatatax_invoice[".viewFields"][] = "prod_2_gtotal";
$tdatatax_invoice[".viewFields"][] = "prod_3_gtotal";
$tdatatax_invoice[".viewFields"][] = "prod_4_gtotal";
$tdatatax_invoice[".viewFields"][] = "prod_5_gtotal";
$tdatatax_invoice[".viewFields"][] = "prod_6_gtotal";
$tdatatax_invoice[".viewFields"][] = "prod_7_gtotal";
$tdatatax_invoice[".viewFields"][] = "prod_8_gtotal";
$tdatatax_invoice[".viewFields"][] = "grand_grand_total";
$tdatatax_invoice[".viewFields"][] = "total_gst";
$tdatatax_invoice[".viewFields"][] = "transporter";
$tdatatax_invoice[".viewFields"][] = "vehicle_no";
$tdatatax_invoice[".viewFields"][] = "state_code";

$tdatatax_invoice[".addFields"] = array();
$tdatatax_invoice[".addFields"][] = "party_name";
$tdatatax_invoice[".addFields"][] = "party_address";
$tdatatax_invoice[".addFields"][] = "invoice_no";
$tdatatax_invoice[".addFields"][] = "invoice_date";
$tdatatax_invoice[".addFields"][] = "dc_no";
$tdatatax_invoice[".addFields"][] = "dc_date";
$tdatatax_invoice[".addFields"][] = "order_no";
$tdatatax_invoice[".addFields"][] = "order_date";
$tdatatax_invoice[".addFields"][] = "tin_no";
$tdatatax_invoice[".addFields"][] = "prod_1";
$tdatatax_invoice[".addFields"][] = "prod_2";
$tdatatax_invoice[".addFields"][] = "prod_3";
$tdatatax_invoice[".addFields"][] = "prod_4";
$tdatatax_invoice[".addFields"][] = "prod_5";
$tdatatax_invoice[".addFields"][] = "prod_6";
$tdatatax_invoice[".addFields"][] = "prod_7";
$tdatatax_invoice[".addFields"][] = "prod_8";
$tdatatax_invoice[".addFields"][] = "prod_1_qty";
$tdatatax_invoice[".addFields"][] = "prod_2_qty";
$tdatatax_invoice[".addFields"][] = "prod_3_qty";
$tdatatax_invoice[".addFields"][] = "prod_4_qty";
$tdatatax_invoice[".addFields"][] = "prod_5_qty";
$tdatatax_invoice[".addFields"][] = "prod_6_qty";
$tdatatax_invoice[".addFields"][] = "prod_7_qty";
$tdatatax_invoice[".addFields"][] = "prod_8_qty";
$tdatatax_invoice[".addFields"][] = "prod_1_unit";
$tdatatax_invoice[".addFields"][] = "prod_2_unit";
$tdatatax_invoice[".addFields"][] = "prod_3_unit";
$tdatatax_invoice[".addFields"][] = "prod_4_unit";
$tdatatax_invoice[".addFields"][] = "prod_5_unit";
$tdatatax_invoice[".addFields"][] = "prod_6_unit";
$tdatatax_invoice[".addFields"][] = "prod_7_unit";
$tdatatax_invoice[".addFields"][] = "prod_8_unit";
$tdatatax_invoice[".addFields"][] = "prod_1_rate";
$tdatatax_invoice[".addFields"][] = "prod_2_rate";
$tdatatax_invoice[".addFields"][] = "prod_3_rate";
$tdatatax_invoice[".addFields"][] = "prod_4_rate";
$tdatatax_invoice[".addFields"][] = "prod_5_rate";
$tdatatax_invoice[".addFields"][] = "prod_6_rate";
$tdatatax_invoice[".addFields"][] = "prod_7_rate";
$tdatatax_invoice[".addFields"][] = "prod_8_rate";
$tdatatax_invoice[".addFields"][] = "prod_1_total";
$tdatatax_invoice[".addFields"][] = "prod_2_total";
$tdatatax_invoice[".addFields"][] = "prod_3_total";
$tdatatax_invoice[".addFields"][] = "prod_4_total";
$tdatatax_invoice[".addFields"][] = "prod_5_total";
$tdatatax_invoice[".addFields"][] = "prod_6_total";
$tdatatax_invoice[".addFields"][] = "prod_7_total";
$tdatatax_invoice[".addFields"][] = "prod_8_total";
$tdatatax_invoice[".addFields"][] = "total";
$tdatatax_invoice[".addFields"][] = "vat";
$tdatatax_invoice[".addFields"][] = "vat_amt";
$tdatatax_invoice[".addFields"][] = "grand_total";
$tdatatax_invoice[".addFields"][] = "rupees_in_words";
$tdatatax_invoice[".addFields"][] = "invoice_type";
$tdatatax_invoice[".addFields"][] = "prod_1_cgst";
$tdatatax_invoice[".addFields"][] = "prod_2_cgst";
$tdatatax_invoice[".addFields"][] = "prod_3_cgst";
$tdatatax_invoice[".addFields"][] = "prod_4_cgst";
$tdatatax_invoice[".addFields"][] = "prod_5_cgst";
$tdatatax_invoice[".addFields"][] = "prod_6_cgst";
$tdatatax_invoice[".addFields"][] = "prod_7_cgst";
$tdatatax_invoice[".addFields"][] = "prod_8_cgst";
$tdatatax_invoice[".addFields"][] = "prod_1_sgst";
$tdatatax_invoice[".addFields"][] = "prod_2_sgst";
$tdatatax_invoice[".addFields"][] = "prod_3_sgst";
$tdatatax_invoice[".addFields"][] = "prod_4_sgst";
$tdatatax_invoice[".addFields"][] = "prod_5_sgst";
$tdatatax_invoice[".addFields"][] = "prod_6_sgst";
$tdatatax_invoice[".addFields"][] = "prod_7_sgst";
$tdatatax_invoice[".addFields"][] = "prod_8_sgst";
$tdatatax_invoice[".addFields"][] = "prod_1_igst";
$tdatatax_invoice[".addFields"][] = "prod_2_igst";
$tdatatax_invoice[".addFields"][] = "prod_3_igst";
$tdatatax_invoice[".addFields"][] = "prod_4_igst";
$tdatatax_invoice[".addFields"][] = "prod_5_igst";
$tdatatax_invoice[".addFields"][] = "prod_6_igst";
$tdatatax_invoice[".addFields"][] = "prod_7_igst";
$tdatatax_invoice[".addFields"][] = "prod_8_igst";
$tdatatax_invoice[".addFields"][] = "prod_1_hsn";
$tdatatax_invoice[".addFields"][] = "prod_2_hsn";
$tdatatax_invoice[".addFields"][] = "prod_3_hsn";
$tdatatax_invoice[".addFields"][] = "prod_4_hsn";
$tdatatax_invoice[".addFields"][] = "prod_5_hsn";
$tdatatax_invoice[".addFields"][] = "prod_6_hsn";
$tdatatax_invoice[".addFields"][] = "prod_7_hsn";
$tdatatax_invoice[".addFields"][] = "prod_8_hsn";
$tdatatax_invoice[".addFields"][] = "prod_1_cgst_amt";
$tdatatax_invoice[".addFields"][] = "prod_2_cgst_amt";
$tdatatax_invoice[".addFields"][] = "prod_3_cgst_amt";
$tdatatax_invoice[".addFields"][] = "prod_4_cgst_amt";
$tdatatax_invoice[".addFields"][] = "prod_5_cgst_amt";
$tdatatax_invoice[".addFields"][] = "prod_6_cgst_amt";
$tdatatax_invoice[".addFields"][] = "prod_7_cgst_amt";
$tdatatax_invoice[".addFields"][] = "prod_8_cgst_amt";
$tdatatax_invoice[".addFields"][] = "prod_1_sgst_amt";
$tdatatax_invoice[".addFields"][] = "prod_2_sgst_amt";
$tdatatax_invoice[".addFields"][] = "prod_3_sgst_amt";
$tdatatax_invoice[".addFields"][] = "prod_4_sgst_amt";
$tdatatax_invoice[".addFields"][] = "prod_5_sgst_amt";
$tdatatax_invoice[".addFields"][] = "prod_6_sgst_amt";
$tdatatax_invoice[".addFields"][] = "prod_7_sgst_amt";
$tdatatax_invoice[".addFields"][] = "prod_8_sgst_amt";
$tdatatax_invoice[".addFields"][] = "prod_1_igst_amt";
$tdatatax_invoice[".addFields"][] = "prod_2_igst_amt";
$tdatatax_invoice[".addFields"][] = "prod_3_igst_amt";
$tdatatax_invoice[".addFields"][] = "prod_4_igst_amt";
$tdatatax_invoice[".addFields"][] = "prod_5_igst_amt";
$tdatatax_invoice[".addFields"][] = "prod_6_igst_amt";
$tdatatax_invoice[".addFields"][] = "prod_7_igst_amt";
$tdatatax_invoice[".addFields"][] = "prod_8_igst_amt";
$tdatatax_invoice[".addFields"][] = "cgst_total";
$tdatatax_invoice[".addFields"][] = "sgst_total";
$tdatatax_invoice[".addFields"][] = "igst_total";
$tdatatax_invoice[".addFields"][] = "prod_1_gtotal";
$tdatatax_invoice[".addFields"][] = "prod_2_gtotal";
$tdatatax_invoice[".addFields"][] = "prod_3_gtotal";
$tdatatax_invoice[".addFields"][] = "prod_4_gtotal";
$tdatatax_invoice[".addFields"][] = "prod_5_gtotal";
$tdatatax_invoice[".addFields"][] = "prod_6_gtotal";
$tdatatax_invoice[".addFields"][] = "prod_7_gtotal";
$tdatatax_invoice[".addFields"][] = "prod_8_gtotal";
$tdatatax_invoice[".addFields"][] = "grand_grand_total";
$tdatatax_invoice[".addFields"][] = "total_gst";
$tdatatax_invoice[".addFields"][] = "transporter";
$tdatatax_invoice[".addFields"][] = "vehicle_no";
$tdatatax_invoice[".addFields"][] = "state_code";

$tdatatax_invoice[".inlineAddFields"] = array();
$tdatatax_invoice[".inlineAddFields"][] = "party_name";
$tdatatax_invoice[".inlineAddFields"][] = "party_address";
$tdatatax_invoice[".inlineAddFields"][] = "invoice_no";
$tdatatax_invoice[".inlineAddFields"][] = "invoice_date";
$tdatatax_invoice[".inlineAddFields"][] = "dc_no";
$tdatatax_invoice[".inlineAddFields"][] = "dc_date";
$tdatatax_invoice[".inlineAddFields"][] = "order_no";
$tdatatax_invoice[".inlineAddFields"][] = "order_date";
$tdatatax_invoice[".inlineAddFields"][] = "tin_no";
$tdatatax_invoice[".inlineAddFields"][] = "prod_1";
$tdatatax_invoice[".inlineAddFields"][] = "prod_2";
$tdatatax_invoice[".inlineAddFields"][] = "prod_3";
$tdatatax_invoice[".inlineAddFields"][] = "prod_4";
$tdatatax_invoice[".inlineAddFields"][] = "prod_5";
$tdatatax_invoice[".inlineAddFields"][] = "prod_6";
$tdatatax_invoice[".inlineAddFields"][] = "prod_7";
$tdatatax_invoice[".inlineAddFields"][] = "prod_8";
$tdatatax_invoice[".inlineAddFields"][] = "prod_1_qty";
$tdatatax_invoice[".inlineAddFields"][] = "prod_2_qty";
$tdatatax_invoice[".inlineAddFields"][] = "prod_3_qty";
$tdatatax_invoice[".inlineAddFields"][] = "prod_4_qty";
$tdatatax_invoice[".inlineAddFields"][] = "prod_5_qty";
$tdatatax_invoice[".inlineAddFields"][] = "prod_6_qty";
$tdatatax_invoice[".inlineAddFields"][] = "prod_7_qty";
$tdatatax_invoice[".inlineAddFields"][] = "prod_8_qty";
$tdatatax_invoice[".inlineAddFields"][] = "prod_1_unit";
$tdatatax_invoice[".inlineAddFields"][] = "prod_2_unit";
$tdatatax_invoice[".inlineAddFields"][] = "prod_3_unit";
$tdatatax_invoice[".inlineAddFields"][] = "prod_4_unit";
$tdatatax_invoice[".inlineAddFields"][] = "prod_5_unit";
$tdatatax_invoice[".inlineAddFields"][] = "prod_6_unit";
$tdatatax_invoice[".inlineAddFields"][] = "prod_7_unit";
$tdatatax_invoice[".inlineAddFields"][] = "prod_8_unit";
$tdatatax_invoice[".inlineAddFields"][] = "prod_1_rate";
$tdatatax_invoice[".inlineAddFields"][] = "prod_2_rate";
$tdatatax_invoice[".inlineAddFields"][] = "prod_3_rate";
$tdatatax_invoice[".inlineAddFields"][] = "prod_4_rate";
$tdatatax_invoice[".inlineAddFields"][] = "prod_5_rate";
$tdatatax_invoice[".inlineAddFields"][] = "prod_6_rate";
$tdatatax_invoice[".inlineAddFields"][] = "prod_7_rate";
$tdatatax_invoice[".inlineAddFields"][] = "prod_8_rate";
$tdatatax_invoice[".inlineAddFields"][] = "prod_1_total";
$tdatatax_invoice[".inlineAddFields"][] = "prod_2_total";
$tdatatax_invoice[".inlineAddFields"][] = "prod_3_total";
$tdatatax_invoice[".inlineAddFields"][] = "prod_4_total";
$tdatatax_invoice[".inlineAddFields"][] = "prod_5_total";
$tdatatax_invoice[".inlineAddFields"][] = "prod_6_total";
$tdatatax_invoice[".inlineAddFields"][] = "prod_7_total";
$tdatatax_invoice[".inlineAddFields"][] = "prod_8_total";
$tdatatax_invoice[".inlineAddFields"][] = "total";
$tdatatax_invoice[".inlineAddFields"][] = "vat";
$tdatatax_invoice[".inlineAddFields"][] = "vat_amt";
$tdatatax_invoice[".inlineAddFields"][] = "grand_total";
$tdatatax_invoice[".inlineAddFields"][] = "rupees_in_words";
$tdatatax_invoice[".inlineAddFields"][] = "invoice_type";
$tdatatax_invoice[".inlineAddFields"][] = "prod_1_cgst";
$tdatatax_invoice[".inlineAddFields"][] = "prod_2_cgst";
$tdatatax_invoice[".inlineAddFields"][] = "prod_3_cgst";
$tdatatax_invoice[".inlineAddFields"][] = "prod_4_cgst";
$tdatatax_invoice[".inlineAddFields"][] = "prod_5_cgst";
$tdatatax_invoice[".inlineAddFields"][] = "prod_6_cgst";
$tdatatax_invoice[".inlineAddFields"][] = "prod_7_cgst";
$tdatatax_invoice[".inlineAddFields"][] = "prod_8_cgst";
$tdatatax_invoice[".inlineAddFields"][] = "prod_1_sgst";
$tdatatax_invoice[".inlineAddFields"][] = "prod_2_sgst";
$tdatatax_invoice[".inlineAddFields"][] = "prod_3_sgst";
$tdatatax_invoice[".inlineAddFields"][] = "prod_4_sgst";
$tdatatax_invoice[".inlineAddFields"][] = "prod_5_sgst";
$tdatatax_invoice[".inlineAddFields"][] = "prod_6_sgst";
$tdatatax_invoice[".inlineAddFields"][] = "prod_7_sgst";
$tdatatax_invoice[".inlineAddFields"][] = "prod_8_sgst";
$tdatatax_invoice[".inlineAddFields"][] = "prod_1_igst";
$tdatatax_invoice[".inlineAddFields"][] = "prod_2_igst";
$tdatatax_invoice[".inlineAddFields"][] = "prod_3_igst";
$tdatatax_invoice[".inlineAddFields"][] = "prod_4_igst";
$tdatatax_invoice[".inlineAddFields"][] = "prod_5_igst";
$tdatatax_invoice[".inlineAddFields"][] = "prod_6_igst";
$tdatatax_invoice[".inlineAddFields"][] = "prod_7_igst";
$tdatatax_invoice[".inlineAddFields"][] = "prod_8_igst";
$tdatatax_invoice[".inlineAddFields"][] = "prod_1_hsn";
$tdatatax_invoice[".inlineAddFields"][] = "prod_2_hsn";
$tdatatax_invoice[".inlineAddFields"][] = "prod_3_hsn";
$tdatatax_invoice[".inlineAddFields"][] = "prod_4_hsn";
$tdatatax_invoice[".inlineAddFields"][] = "prod_5_hsn";
$tdatatax_invoice[".inlineAddFields"][] = "prod_6_hsn";
$tdatatax_invoice[".inlineAddFields"][] = "prod_7_hsn";
$tdatatax_invoice[".inlineAddFields"][] = "prod_8_hsn";
$tdatatax_invoice[".inlineAddFields"][] = "prod_1_cgst_amt";
$tdatatax_invoice[".inlineAddFields"][] = "prod_2_cgst_amt";
$tdatatax_invoice[".inlineAddFields"][] = "prod_3_cgst_amt";
$tdatatax_invoice[".inlineAddFields"][] = "prod_4_cgst_amt";
$tdatatax_invoice[".inlineAddFields"][] = "prod_5_cgst_amt";
$tdatatax_invoice[".inlineAddFields"][] = "prod_6_cgst_amt";
$tdatatax_invoice[".inlineAddFields"][] = "prod_7_cgst_amt";
$tdatatax_invoice[".inlineAddFields"][] = "prod_8_cgst_amt";
$tdatatax_invoice[".inlineAddFields"][] = "prod_1_sgst_amt";
$tdatatax_invoice[".inlineAddFields"][] = "prod_2_sgst_amt";
$tdatatax_invoice[".inlineAddFields"][] = "prod_3_sgst_amt";
$tdatatax_invoice[".inlineAddFields"][] = "prod_4_sgst_amt";
$tdatatax_invoice[".inlineAddFields"][] = "prod_5_sgst_amt";
$tdatatax_invoice[".inlineAddFields"][] = "prod_6_sgst_amt";
$tdatatax_invoice[".inlineAddFields"][] = "prod_7_sgst_amt";
$tdatatax_invoice[".inlineAddFields"][] = "prod_8_sgst_amt";
$tdatatax_invoice[".inlineAddFields"][] = "prod_1_igst_amt";
$tdatatax_invoice[".inlineAddFields"][] = "prod_2_igst_amt";
$tdatatax_invoice[".inlineAddFields"][] = "prod_3_igst_amt";
$tdatatax_invoice[".inlineAddFields"][] = "prod_4_igst_amt";
$tdatatax_invoice[".inlineAddFields"][] = "prod_5_igst_amt";
$tdatatax_invoice[".inlineAddFields"][] = "prod_6_igst_amt";
$tdatatax_invoice[".inlineAddFields"][] = "prod_7_igst_amt";
$tdatatax_invoice[".inlineAddFields"][] = "prod_8_igst_amt";
$tdatatax_invoice[".inlineAddFields"][] = "cgst_total";
$tdatatax_invoice[".inlineAddFields"][] = "sgst_total";
$tdatatax_invoice[".inlineAddFields"][] = "igst_total";
$tdatatax_invoice[".inlineAddFields"][] = "prod_1_gtotal";
$tdatatax_invoice[".inlineAddFields"][] = "prod_2_gtotal";
$tdatatax_invoice[".inlineAddFields"][] = "prod_3_gtotal";
$tdatatax_invoice[".inlineAddFields"][] = "prod_4_gtotal";
$tdatatax_invoice[".inlineAddFields"][] = "prod_5_gtotal";
$tdatatax_invoice[".inlineAddFields"][] = "prod_6_gtotal";
$tdatatax_invoice[".inlineAddFields"][] = "prod_7_gtotal";
$tdatatax_invoice[".inlineAddFields"][] = "prod_8_gtotal";
$tdatatax_invoice[".inlineAddFields"][] = "grand_grand_total";
$tdatatax_invoice[".inlineAddFields"][] = "total_gst";
$tdatatax_invoice[".inlineAddFields"][] = "transporter";
$tdatatax_invoice[".inlineAddFields"][] = "vehicle_no";
$tdatatax_invoice[".inlineAddFields"][] = "state_code";

$tdatatax_invoice[".editFields"] = array();
$tdatatax_invoice[".editFields"][] = "party_name";
$tdatatax_invoice[".editFields"][] = "party_address";
$tdatatax_invoice[".editFields"][] = "invoice_no";
$tdatatax_invoice[".editFields"][] = "invoice_date";
$tdatatax_invoice[".editFields"][] = "dc_no";
$tdatatax_invoice[".editFields"][] = "dc_date";
$tdatatax_invoice[".editFields"][] = "order_no";
$tdatatax_invoice[".editFields"][] = "order_date";
$tdatatax_invoice[".editFields"][] = "tin_no";
$tdatatax_invoice[".editFields"][] = "prod_1";
$tdatatax_invoice[".editFields"][] = "prod_2";
$tdatatax_invoice[".editFields"][] = "prod_3";
$tdatatax_invoice[".editFields"][] = "prod_4";
$tdatatax_invoice[".editFields"][] = "prod_5";
$tdatatax_invoice[".editFields"][] = "prod_6";
$tdatatax_invoice[".editFields"][] = "prod_7";
$tdatatax_invoice[".editFields"][] = "prod_8";
$tdatatax_invoice[".editFields"][] = "prod_1_qty";
$tdatatax_invoice[".editFields"][] = "prod_2_qty";
$tdatatax_invoice[".editFields"][] = "prod_3_qty";
$tdatatax_invoice[".editFields"][] = "prod_4_qty";
$tdatatax_invoice[".editFields"][] = "prod_5_qty";
$tdatatax_invoice[".editFields"][] = "prod_6_qty";
$tdatatax_invoice[".editFields"][] = "prod_7_qty";
$tdatatax_invoice[".editFields"][] = "prod_8_qty";
$tdatatax_invoice[".editFields"][] = "prod_1_unit";
$tdatatax_invoice[".editFields"][] = "prod_2_unit";
$tdatatax_invoice[".editFields"][] = "prod_3_unit";
$tdatatax_invoice[".editFields"][] = "prod_4_unit";
$tdatatax_invoice[".editFields"][] = "prod_5_unit";
$tdatatax_invoice[".editFields"][] = "prod_6_unit";
$tdatatax_invoice[".editFields"][] = "prod_7_unit";
$tdatatax_invoice[".editFields"][] = "prod_8_unit";
$tdatatax_invoice[".editFields"][] = "prod_1_rate";
$tdatatax_invoice[".editFields"][] = "prod_2_rate";
$tdatatax_invoice[".editFields"][] = "prod_3_rate";
$tdatatax_invoice[".editFields"][] = "prod_4_rate";
$tdatatax_invoice[".editFields"][] = "prod_5_rate";
$tdatatax_invoice[".editFields"][] = "prod_6_rate";
$tdatatax_invoice[".editFields"][] = "prod_7_rate";
$tdatatax_invoice[".editFields"][] = "prod_8_rate";
$tdatatax_invoice[".editFields"][] = "prod_1_total";
$tdatatax_invoice[".editFields"][] = "prod_2_total";
$tdatatax_invoice[".editFields"][] = "prod_3_total";
$tdatatax_invoice[".editFields"][] = "prod_4_total";
$tdatatax_invoice[".editFields"][] = "prod_5_total";
$tdatatax_invoice[".editFields"][] = "prod_6_total";
$tdatatax_invoice[".editFields"][] = "prod_7_total";
$tdatatax_invoice[".editFields"][] = "prod_8_total";
$tdatatax_invoice[".editFields"][] = "total";
$tdatatax_invoice[".editFields"][] = "vat";
$tdatatax_invoice[".editFields"][] = "vat_amt";
$tdatatax_invoice[".editFields"][] = "grand_total";
$tdatatax_invoice[".editFields"][] = "rupees_in_words";
$tdatatax_invoice[".editFields"][] = "invoice_type";
$tdatatax_invoice[".editFields"][] = "prod_1_cgst";
$tdatatax_invoice[".editFields"][] = "prod_2_cgst";
$tdatatax_invoice[".editFields"][] = "prod_3_cgst";
$tdatatax_invoice[".editFields"][] = "prod_4_cgst";
$tdatatax_invoice[".editFields"][] = "prod_5_cgst";
$tdatatax_invoice[".editFields"][] = "prod_6_cgst";
$tdatatax_invoice[".editFields"][] = "prod_7_cgst";
$tdatatax_invoice[".editFields"][] = "prod_8_cgst";
$tdatatax_invoice[".editFields"][] = "prod_1_sgst";
$tdatatax_invoice[".editFields"][] = "prod_2_sgst";
$tdatatax_invoice[".editFields"][] = "prod_3_sgst";
$tdatatax_invoice[".editFields"][] = "prod_4_sgst";
$tdatatax_invoice[".editFields"][] = "prod_5_sgst";
$tdatatax_invoice[".editFields"][] = "prod_6_sgst";
$tdatatax_invoice[".editFields"][] = "prod_7_sgst";
$tdatatax_invoice[".editFields"][] = "prod_8_sgst";
$tdatatax_invoice[".editFields"][] = "prod_1_igst";
$tdatatax_invoice[".editFields"][] = "prod_2_igst";
$tdatatax_invoice[".editFields"][] = "prod_3_igst";
$tdatatax_invoice[".editFields"][] = "prod_4_igst";
$tdatatax_invoice[".editFields"][] = "prod_5_igst";
$tdatatax_invoice[".editFields"][] = "prod_6_igst";
$tdatatax_invoice[".editFields"][] = "prod_7_igst";
$tdatatax_invoice[".editFields"][] = "prod_8_igst";
$tdatatax_invoice[".editFields"][] = "prod_1_hsn";
$tdatatax_invoice[".editFields"][] = "prod_2_hsn";
$tdatatax_invoice[".editFields"][] = "prod_3_hsn";
$tdatatax_invoice[".editFields"][] = "prod_4_hsn";
$tdatatax_invoice[".editFields"][] = "prod_5_hsn";
$tdatatax_invoice[".editFields"][] = "prod_6_hsn";
$tdatatax_invoice[".editFields"][] = "prod_7_hsn";
$tdatatax_invoice[".editFields"][] = "prod_8_hsn";
$tdatatax_invoice[".editFields"][] = "prod_1_cgst_amt";
$tdatatax_invoice[".editFields"][] = "prod_2_cgst_amt";
$tdatatax_invoice[".editFields"][] = "prod_3_cgst_amt";
$tdatatax_invoice[".editFields"][] = "prod_4_cgst_amt";
$tdatatax_invoice[".editFields"][] = "prod_5_cgst_amt";
$tdatatax_invoice[".editFields"][] = "prod_6_cgst_amt";
$tdatatax_invoice[".editFields"][] = "prod_7_cgst_amt";
$tdatatax_invoice[".editFields"][] = "prod_8_cgst_amt";
$tdatatax_invoice[".editFields"][] = "prod_1_sgst_amt";
$tdatatax_invoice[".editFields"][] = "prod_2_sgst_amt";
$tdatatax_invoice[".editFields"][] = "prod_3_sgst_amt";
$tdatatax_invoice[".editFields"][] = "prod_4_sgst_amt";
$tdatatax_invoice[".editFields"][] = "prod_5_sgst_amt";
$tdatatax_invoice[".editFields"][] = "prod_6_sgst_amt";
$tdatatax_invoice[".editFields"][] = "prod_7_sgst_amt";
$tdatatax_invoice[".editFields"][] = "prod_8_sgst_amt";
$tdatatax_invoice[".editFields"][] = "prod_1_igst_amt";
$tdatatax_invoice[".editFields"][] = "prod_2_igst_amt";
$tdatatax_invoice[".editFields"][] = "prod_3_igst_amt";
$tdatatax_invoice[".editFields"][] = "prod_4_igst_amt";
$tdatatax_invoice[".editFields"][] = "prod_5_igst_amt";
$tdatatax_invoice[".editFields"][] = "prod_6_igst_amt";
$tdatatax_invoice[".editFields"][] = "prod_7_igst_amt";
$tdatatax_invoice[".editFields"][] = "prod_8_igst_amt";
$tdatatax_invoice[".editFields"][] = "cgst_total";
$tdatatax_invoice[".editFields"][] = "sgst_total";
$tdatatax_invoice[".editFields"][] = "igst_total";
$tdatatax_invoice[".editFields"][] = "prod_1_gtotal";
$tdatatax_invoice[".editFields"][] = "prod_2_gtotal";
$tdatatax_invoice[".editFields"][] = "prod_3_gtotal";
$tdatatax_invoice[".editFields"][] = "prod_4_gtotal";
$tdatatax_invoice[".editFields"][] = "prod_5_gtotal";
$tdatatax_invoice[".editFields"][] = "prod_6_gtotal";
$tdatatax_invoice[".editFields"][] = "prod_7_gtotal";
$tdatatax_invoice[".editFields"][] = "prod_8_gtotal";
$tdatatax_invoice[".editFields"][] = "grand_grand_total";
$tdatatax_invoice[".editFields"][] = "total_gst";
$tdatatax_invoice[".editFields"][] = "transporter";
$tdatatax_invoice[".editFields"][] = "vehicle_no";
$tdatatax_invoice[".editFields"][] = "state_code";

$tdatatax_invoice[".inlineEditFields"] = array();
$tdatatax_invoice[".inlineEditFields"][] = "party_name";
$tdatatax_invoice[".inlineEditFields"][] = "party_address";
$tdatatax_invoice[".inlineEditFields"][] = "invoice_no";
$tdatatax_invoice[".inlineEditFields"][] = "invoice_date";
$tdatatax_invoice[".inlineEditFields"][] = "dc_no";
$tdatatax_invoice[".inlineEditFields"][] = "dc_date";
$tdatatax_invoice[".inlineEditFields"][] = "order_no";
$tdatatax_invoice[".inlineEditFields"][] = "order_date";
$tdatatax_invoice[".inlineEditFields"][] = "tin_no";
$tdatatax_invoice[".inlineEditFields"][] = "prod_1";
$tdatatax_invoice[".inlineEditFields"][] = "prod_2";
$tdatatax_invoice[".inlineEditFields"][] = "prod_3";
$tdatatax_invoice[".inlineEditFields"][] = "prod_4";
$tdatatax_invoice[".inlineEditFields"][] = "prod_5";
$tdatatax_invoice[".inlineEditFields"][] = "prod_6";
$tdatatax_invoice[".inlineEditFields"][] = "prod_7";
$tdatatax_invoice[".inlineEditFields"][] = "prod_8";
$tdatatax_invoice[".inlineEditFields"][] = "prod_1_qty";
$tdatatax_invoice[".inlineEditFields"][] = "prod_2_qty";
$tdatatax_invoice[".inlineEditFields"][] = "prod_3_qty";
$tdatatax_invoice[".inlineEditFields"][] = "prod_4_qty";
$tdatatax_invoice[".inlineEditFields"][] = "prod_5_qty";
$tdatatax_invoice[".inlineEditFields"][] = "prod_6_qty";
$tdatatax_invoice[".inlineEditFields"][] = "prod_7_qty";
$tdatatax_invoice[".inlineEditFields"][] = "prod_8_qty";
$tdatatax_invoice[".inlineEditFields"][] = "prod_1_unit";
$tdatatax_invoice[".inlineEditFields"][] = "prod_2_unit";
$tdatatax_invoice[".inlineEditFields"][] = "prod_3_unit";
$tdatatax_invoice[".inlineEditFields"][] = "prod_4_unit";
$tdatatax_invoice[".inlineEditFields"][] = "prod_5_unit";
$tdatatax_invoice[".inlineEditFields"][] = "prod_6_unit";
$tdatatax_invoice[".inlineEditFields"][] = "prod_7_unit";
$tdatatax_invoice[".inlineEditFields"][] = "prod_8_unit";
$tdatatax_invoice[".inlineEditFields"][] = "prod_1_rate";
$tdatatax_invoice[".inlineEditFields"][] = "prod_2_rate";
$tdatatax_invoice[".inlineEditFields"][] = "prod_3_rate";
$tdatatax_invoice[".inlineEditFields"][] = "prod_4_rate";
$tdatatax_invoice[".inlineEditFields"][] = "prod_5_rate";
$tdatatax_invoice[".inlineEditFields"][] = "prod_6_rate";
$tdatatax_invoice[".inlineEditFields"][] = "prod_7_rate";
$tdatatax_invoice[".inlineEditFields"][] = "prod_8_rate";
$tdatatax_invoice[".inlineEditFields"][] = "prod_1_total";
$tdatatax_invoice[".inlineEditFields"][] = "prod_2_total";
$tdatatax_invoice[".inlineEditFields"][] = "prod_3_total";
$tdatatax_invoice[".inlineEditFields"][] = "prod_4_total";
$tdatatax_invoice[".inlineEditFields"][] = "prod_5_total";
$tdatatax_invoice[".inlineEditFields"][] = "prod_6_total";
$tdatatax_invoice[".inlineEditFields"][] = "prod_7_total";
$tdatatax_invoice[".inlineEditFields"][] = "prod_8_total";
$tdatatax_invoice[".inlineEditFields"][] = "total";
$tdatatax_invoice[".inlineEditFields"][] = "vat";
$tdatatax_invoice[".inlineEditFields"][] = "vat_amt";
$tdatatax_invoice[".inlineEditFields"][] = "grand_total";
$tdatatax_invoice[".inlineEditFields"][] = "rupees_in_words";
$tdatatax_invoice[".inlineEditFields"][] = "invoice_type";
$tdatatax_invoice[".inlineEditFields"][] = "prod_1_cgst";
$tdatatax_invoice[".inlineEditFields"][] = "prod_2_cgst";
$tdatatax_invoice[".inlineEditFields"][] = "prod_3_cgst";
$tdatatax_invoice[".inlineEditFields"][] = "prod_4_cgst";
$tdatatax_invoice[".inlineEditFields"][] = "prod_5_cgst";
$tdatatax_invoice[".inlineEditFields"][] = "prod_6_cgst";
$tdatatax_invoice[".inlineEditFields"][] = "prod_7_cgst";
$tdatatax_invoice[".inlineEditFields"][] = "prod_8_cgst";
$tdatatax_invoice[".inlineEditFields"][] = "prod_1_sgst";
$tdatatax_invoice[".inlineEditFields"][] = "prod_2_sgst";
$tdatatax_invoice[".inlineEditFields"][] = "prod_3_sgst";
$tdatatax_invoice[".inlineEditFields"][] = "prod_4_sgst";
$tdatatax_invoice[".inlineEditFields"][] = "prod_5_sgst";
$tdatatax_invoice[".inlineEditFields"][] = "prod_6_sgst";
$tdatatax_invoice[".inlineEditFields"][] = "prod_7_sgst";
$tdatatax_invoice[".inlineEditFields"][] = "prod_8_sgst";
$tdatatax_invoice[".inlineEditFields"][] = "prod_1_igst";
$tdatatax_invoice[".inlineEditFields"][] = "prod_2_igst";
$tdatatax_invoice[".inlineEditFields"][] = "prod_3_igst";
$tdatatax_invoice[".inlineEditFields"][] = "prod_4_igst";
$tdatatax_invoice[".inlineEditFields"][] = "prod_5_igst";
$tdatatax_invoice[".inlineEditFields"][] = "prod_6_igst";
$tdatatax_invoice[".inlineEditFields"][] = "prod_7_igst";
$tdatatax_invoice[".inlineEditFields"][] = "prod_8_igst";
$tdatatax_invoice[".inlineEditFields"][] = "prod_1_hsn";
$tdatatax_invoice[".inlineEditFields"][] = "prod_2_hsn";
$tdatatax_invoice[".inlineEditFields"][] = "prod_3_hsn";
$tdatatax_invoice[".inlineEditFields"][] = "prod_4_hsn";
$tdatatax_invoice[".inlineEditFields"][] = "prod_5_hsn";
$tdatatax_invoice[".inlineEditFields"][] = "prod_6_hsn";
$tdatatax_invoice[".inlineEditFields"][] = "prod_7_hsn";
$tdatatax_invoice[".inlineEditFields"][] = "prod_8_hsn";
$tdatatax_invoice[".inlineEditFields"][] = "prod_1_cgst_amt";
$tdatatax_invoice[".inlineEditFields"][] = "prod_2_cgst_amt";
$tdatatax_invoice[".inlineEditFields"][] = "prod_3_cgst_amt";
$tdatatax_invoice[".inlineEditFields"][] = "prod_4_cgst_amt";
$tdatatax_invoice[".inlineEditFields"][] = "prod_5_cgst_amt";
$tdatatax_invoice[".inlineEditFields"][] = "prod_6_cgst_amt";
$tdatatax_invoice[".inlineEditFields"][] = "prod_7_cgst_amt";
$tdatatax_invoice[".inlineEditFields"][] = "prod_8_cgst_amt";
$tdatatax_invoice[".inlineEditFields"][] = "prod_1_sgst_amt";
$tdatatax_invoice[".inlineEditFields"][] = "prod_2_sgst_amt";
$tdatatax_invoice[".inlineEditFields"][] = "prod_3_sgst_amt";
$tdatatax_invoice[".inlineEditFields"][] = "prod_4_sgst_amt";
$tdatatax_invoice[".inlineEditFields"][] = "prod_5_sgst_amt";
$tdatatax_invoice[".inlineEditFields"][] = "prod_6_sgst_amt";
$tdatatax_invoice[".inlineEditFields"][] = "prod_7_sgst_amt";
$tdatatax_invoice[".inlineEditFields"][] = "prod_8_sgst_amt";
$tdatatax_invoice[".inlineEditFields"][] = "prod_1_igst_amt";
$tdatatax_invoice[".inlineEditFields"][] = "prod_2_igst_amt";
$tdatatax_invoice[".inlineEditFields"][] = "prod_3_igst_amt";
$tdatatax_invoice[".inlineEditFields"][] = "prod_4_igst_amt";
$tdatatax_invoice[".inlineEditFields"][] = "prod_5_igst_amt";
$tdatatax_invoice[".inlineEditFields"][] = "prod_6_igst_amt";
$tdatatax_invoice[".inlineEditFields"][] = "prod_7_igst_amt";
$tdatatax_invoice[".inlineEditFields"][] = "prod_8_igst_amt";
$tdatatax_invoice[".inlineEditFields"][] = "cgst_total";
$tdatatax_invoice[".inlineEditFields"][] = "sgst_total";
$tdatatax_invoice[".inlineEditFields"][] = "igst_total";
$tdatatax_invoice[".inlineEditFields"][] = "prod_1_gtotal";
$tdatatax_invoice[".inlineEditFields"][] = "prod_2_gtotal";
$tdatatax_invoice[".inlineEditFields"][] = "prod_3_gtotal";
$tdatatax_invoice[".inlineEditFields"][] = "prod_4_gtotal";
$tdatatax_invoice[".inlineEditFields"][] = "prod_5_gtotal";
$tdatatax_invoice[".inlineEditFields"][] = "prod_6_gtotal";
$tdatatax_invoice[".inlineEditFields"][] = "prod_7_gtotal";
$tdatatax_invoice[".inlineEditFields"][] = "prod_8_gtotal";
$tdatatax_invoice[".inlineEditFields"][] = "grand_grand_total";
$tdatatax_invoice[".inlineEditFields"][] = "total_gst";
$tdatatax_invoice[".inlineEditFields"][] = "transporter";
$tdatatax_invoice[".inlineEditFields"][] = "vehicle_no";
$tdatatax_invoice[".inlineEditFields"][] = "state_code";

$tdatatax_invoice[".exportFields"] = array();
$tdatatax_invoice[".exportFields"][] = "id";
$tdatatax_invoice[".exportFields"][] = "party_name";
$tdatatax_invoice[".exportFields"][] = "party_address";
$tdatatax_invoice[".exportFields"][] = "invoice_no";
$tdatatax_invoice[".exportFields"][] = "invoice_date";
$tdatatax_invoice[".exportFields"][] = "dc_no";
$tdatatax_invoice[".exportFields"][] = "dc_date";
$tdatatax_invoice[".exportFields"][] = "order_no";
$tdatatax_invoice[".exportFields"][] = "order_date";
$tdatatax_invoice[".exportFields"][] = "tin_no";
$tdatatax_invoice[".exportFields"][] = "prod_1";
$tdatatax_invoice[".exportFields"][] = "prod_2";
$tdatatax_invoice[".exportFields"][] = "prod_3";
$tdatatax_invoice[".exportFields"][] = "prod_4";
$tdatatax_invoice[".exportFields"][] = "prod_5";
$tdatatax_invoice[".exportFields"][] = "prod_6";
$tdatatax_invoice[".exportFields"][] = "prod_7";
$tdatatax_invoice[".exportFields"][] = "prod_8";
$tdatatax_invoice[".exportFields"][] = "prod_1_qty";
$tdatatax_invoice[".exportFields"][] = "prod_2_qty";
$tdatatax_invoice[".exportFields"][] = "prod_3_qty";
$tdatatax_invoice[".exportFields"][] = "prod_4_qty";
$tdatatax_invoice[".exportFields"][] = "prod_5_qty";
$tdatatax_invoice[".exportFields"][] = "prod_6_qty";
$tdatatax_invoice[".exportFields"][] = "prod_7_qty";
$tdatatax_invoice[".exportFields"][] = "prod_8_qty";
$tdatatax_invoice[".exportFields"][] = "prod_1_unit";
$tdatatax_invoice[".exportFields"][] = "prod_2_unit";
$tdatatax_invoice[".exportFields"][] = "prod_3_unit";
$tdatatax_invoice[".exportFields"][] = "prod_4_unit";
$tdatatax_invoice[".exportFields"][] = "prod_5_unit";
$tdatatax_invoice[".exportFields"][] = "prod_6_unit";
$tdatatax_invoice[".exportFields"][] = "prod_7_unit";
$tdatatax_invoice[".exportFields"][] = "prod_8_unit";
$tdatatax_invoice[".exportFields"][] = "prod_1_rate";
$tdatatax_invoice[".exportFields"][] = "prod_2_rate";
$tdatatax_invoice[".exportFields"][] = "prod_3_rate";
$tdatatax_invoice[".exportFields"][] = "prod_4_rate";
$tdatatax_invoice[".exportFields"][] = "prod_5_rate";
$tdatatax_invoice[".exportFields"][] = "prod_6_rate";
$tdatatax_invoice[".exportFields"][] = "prod_7_rate";
$tdatatax_invoice[".exportFields"][] = "prod_8_rate";
$tdatatax_invoice[".exportFields"][] = "prod_1_total";
$tdatatax_invoice[".exportFields"][] = "prod_2_total";
$tdatatax_invoice[".exportFields"][] = "prod_3_total";
$tdatatax_invoice[".exportFields"][] = "prod_4_total";
$tdatatax_invoice[".exportFields"][] = "prod_5_total";
$tdatatax_invoice[".exportFields"][] = "prod_6_total";
$tdatatax_invoice[".exportFields"][] = "prod_7_total";
$tdatatax_invoice[".exportFields"][] = "prod_8_total";
$tdatatax_invoice[".exportFields"][] = "total";
$tdatatax_invoice[".exportFields"][] = "vat";
$tdatatax_invoice[".exportFields"][] = "vat_amt";
$tdatatax_invoice[".exportFields"][] = "grand_total";
$tdatatax_invoice[".exportFields"][] = "rupees_in_words";
$tdatatax_invoice[".exportFields"][] = "invoice_type";
$tdatatax_invoice[".exportFields"][] = "prod_1_cgst";
$tdatatax_invoice[".exportFields"][] = "prod_2_cgst";
$tdatatax_invoice[".exportFields"][] = "prod_3_cgst";
$tdatatax_invoice[".exportFields"][] = "prod_4_cgst";
$tdatatax_invoice[".exportFields"][] = "prod_5_cgst";
$tdatatax_invoice[".exportFields"][] = "prod_6_cgst";
$tdatatax_invoice[".exportFields"][] = "prod_7_cgst";
$tdatatax_invoice[".exportFields"][] = "prod_8_cgst";
$tdatatax_invoice[".exportFields"][] = "prod_1_sgst";
$tdatatax_invoice[".exportFields"][] = "prod_2_sgst";
$tdatatax_invoice[".exportFields"][] = "prod_3_sgst";
$tdatatax_invoice[".exportFields"][] = "prod_4_sgst";
$tdatatax_invoice[".exportFields"][] = "prod_5_sgst";
$tdatatax_invoice[".exportFields"][] = "prod_6_sgst";
$tdatatax_invoice[".exportFields"][] = "prod_7_sgst";
$tdatatax_invoice[".exportFields"][] = "prod_8_sgst";
$tdatatax_invoice[".exportFields"][] = "prod_1_igst";
$tdatatax_invoice[".exportFields"][] = "prod_2_igst";
$tdatatax_invoice[".exportFields"][] = "prod_3_igst";
$tdatatax_invoice[".exportFields"][] = "prod_4_igst";
$tdatatax_invoice[".exportFields"][] = "prod_5_igst";
$tdatatax_invoice[".exportFields"][] = "prod_6_igst";
$tdatatax_invoice[".exportFields"][] = "prod_7_igst";
$tdatatax_invoice[".exportFields"][] = "prod_8_igst";
$tdatatax_invoice[".exportFields"][] = "prod_1_hsn";
$tdatatax_invoice[".exportFields"][] = "prod_2_hsn";
$tdatatax_invoice[".exportFields"][] = "prod_3_hsn";
$tdatatax_invoice[".exportFields"][] = "prod_4_hsn";
$tdatatax_invoice[".exportFields"][] = "prod_5_hsn";
$tdatatax_invoice[".exportFields"][] = "prod_6_hsn";
$tdatatax_invoice[".exportFields"][] = "prod_7_hsn";
$tdatatax_invoice[".exportFields"][] = "prod_8_hsn";
$tdatatax_invoice[".exportFields"][] = "prod_1_cgst_amt";
$tdatatax_invoice[".exportFields"][] = "prod_2_cgst_amt";
$tdatatax_invoice[".exportFields"][] = "prod_3_cgst_amt";
$tdatatax_invoice[".exportFields"][] = "prod_4_cgst_amt";
$tdatatax_invoice[".exportFields"][] = "prod_5_cgst_amt";
$tdatatax_invoice[".exportFields"][] = "prod_6_cgst_amt";
$tdatatax_invoice[".exportFields"][] = "prod_7_cgst_amt";
$tdatatax_invoice[".exportFields"][] = "prod_8_cgst_amt";
$tdatatax_invoice[".exportFields"][] = "prod_1_sgst_amt";
$tdatatax_invoice[".exportFields"][] = "prod_2_sgst_amt";
$tdatatax_invoice[".exportFields"][] = "prod_3_sgst_amt";
$tdatatax_invoice[".exportFields"][] = "prod_4_sgst_amt";
$tdatatax_invoice[".exportFields"][] = "prod_5_sgst_amt";
$tdatatax_invoice[".exportFields"][] = "prod_6_sgst_amt";
$tdatatax_invoice[".exportFields"][] = "prod_7_sgst_amt";
$tdatatax_invoice[".exportFields"][] = "prod_8_sgst_amt";
$tdatatax_invoice[".exportFields"][] = "prod_1_igst_amt";
$tdatatax_invoice[".exportFields"][] = "prod_2_igst_amt";
$tdatatax_invoice[".exportFields"][] = "prod_3_igst_amt";
$tdatatax_invoice[".exportFields"][] = "prod_4_igst_amt";
$tdatatax_invoice[".exportFields"][] = "prod_5_igst_amt";
$tdatatax_invoice[".exportFields"][] = "prod_6_igst_amt";
$tdatatax_invoice[".exportFields"][] = "prod_7_igst_amt";
$tdatatax_invoice[".exportFields"][] = "prod_8_igst_amt";
$tdatatax_invoice[".exportFields"][] = "cgst_total";
$tdatatax_invoice[".exportFields"][] = "sgst_total";
$tdatatax_invoice[".exportFields"][] = "igst_total";
$tdatatax_invoice[".exportFields"][] = "prod_1_gtotal";
$tdatatax_invoice[".exportFields"][] = "prod_2_gtotal";
$tdatatax_invoice[".exportFields"][] = "prod_3_gtotal";
$tdatatax_invoice[".exportFields"][] = "prod_4_gtotal";
$tdatatax_invoice[".exportFields"][] = "prod_5_gtotal";
$tdatatax_invoice[".exportFields"][] = "prod_6_gtotal";
$tdatatax_invoice[".exportFields"][] = "prod_7_gtotal";
$tdatatax_invoice[".exportFields"][] = "prod_8_gtotal";
$tdatatax_invoice[".exportFields"][] = "grand_grand_total";
$tdatatax_invoice[".exportFields"][] = "total_gst";
$tdatatax_invoice[".exportFields"][] = "transporter";
$tdatatax_invoice[".exportFields"][] = "vehicle_no";
$tdatatax_invoice[".exportFields"][] = "state_code";

$tdatatax_invoice[".importFields"] = array();
$tdatatax_invoice[".importFields"][] = "id";
$tdatatax_invoice[".importFields"][] = "party_name";
$tdatatax_invoice[".importFields"][] = "party_address";
$tdatatax_invoice[".importFields"][] = "invoice_no";
$tdatatax_invoice[".importFields"][] = "invoice_date";
$tdatatax_invoice[".importFields"][] = "dc_no";
$tdatatax_invoice[".importFields"][] = "dc_date";
$tdatatax_invoice[".importFields"][] = "order_no";
$tdatatax_invoice[".importFields"][] = "order_date";
$tdatatax_invoice[".importFields"][] = "tin_no";
$tdatatax_invoice[".importFields"][] = "prod_1";
$tdatatax_invoice[".importFields"][] = "prod_2";
$tdatatax_invoice[".importFields"][] = "prod_3";
$tdatatax_invoice[".importFields"][] = "prod_4";
$tdatatax_invoice[".importFields"][] = "prod_5";
$tdatatax_invoice[".importFields"][] = "prod_6";
$tdatatax_invoice[".importFields"][] = "prod_7";
$tdatatax_invoice[".importFields"][] = "prod_8";
$tdatatax_invoice[".importFields"][] = "prod_1_qty";
$tdatatax_invoice[".importFields"][] = "prod_2_qty";
$tdatatax_invoice[".importFields"][] = "prod_3_qty";
$tdatatax_invoice[".importFields"][] = "prod_4_qty";
$tdatatax_invoice[".importFields"][] = "prod_5_qty";
$tdatatax_invoice[".importFields"][] = "prod_6_qty";
$tdatatax_invoice[".importFields"][] = "prod_7_qty";
$tdatatax_invoice[".importFields"][] = "prod_8_qty";
$tdatatax_invoice[".importFields"][] = "prod_1_unit";
$tdatatax_invoice[".importFields"][] = "prod_2_unit";
$tdatatax_invoice[".importFields"][] = "prod_3_unit";
$tdatatax_invoice[".importFields"][] = "prod_4_unit";
$tdatatax_invoice[".importFields"][] = "prod_5_unit";
$tdatatax_invoice[".importFields"][] = "prod_6_unit";
$tdatatax_invoice[".importFields"][] = "prod_7_unit";
$tdatatax_invoice[".importFields"][] = "prod_8_unit";
$tdatatax_invoice[".importFields"][] = "prod_1_rate";
$tdatatax_invoice[".importFields"][] = "prod_2_rate";
$tdatatax_invoice[".importFields"][] = "prod_3_rate";
$tdatatax_invoice[".importFields"][] = "prod_4_rate";
$tdatatax_invoice[".importFields"][] = "prod_5_rate";
$tdatatax_invoice[".importFields"][] = "prod_6_rate";
$tdatatax_invoice[".importFields"][] = "prod_7_rate";
$tdatatax_invoice[".importFields"][] = "prod_8_rate";
$tdatatax_invoice[".importFields"][] = "prod_1_total";
$tdatatax_invoice[".importFields"][] = "prod_2_total";
$tdatatax_invoice[".importFields"][] = "prod_3_total";
$tdatatax_invoice[".importFields"][] = "prod_4_total";
$tdatatax_invoice[".importFields"][] = "prod_5_total";
$tdatatax_invoice[".importFields"][] = "prod_6_total";
$tdatatax_invoice[".importFields"][] = "prod_7_total";
$tdatatax_invoice[".importFields"][] = "prod_8_total";
$tdatatax_invoice[".importFields"][] = "total";
$tdatatax_invoice[".importFields"][] = "vat";
$tdatatax_invoice[".importFields"][] = "vat_amt";
$tdatatax_invoice[".importFields"][] = "grand_total";
$tdatatax_invoice[".importFields"][] = "rupees_in_words";
$tdatatax_invoice[".importFields"][] = "invoice_type";
$tdatatax_invoice[".importFields"][] = "prod_1_cgst";
$tdatatax_invoice[".importFields"][] = "prod_2_cgst";
$tdatatax_invoice[".importFields"][] = "prod_3_cgst";
$tdatatax_invoice[".importFields"][] = "prod_4_cgst";
$tdatatax_invoice[".importFields"][] = "prod_5_cgst";
$tdatatax_invoice[".importFields"][] = "prod_6_cgst";
$tdatatax_invoice[".importFields"][] = "prod_7_cgst";
$tdatatax_invoice[".importFields"][] = "prod_8_cgst";
$tdatatax_invoice[".importFields"][] = "prod_1_sgst";
$tdatatax_invoice[".importFields"][] = "prod_2_sgst";
$tdatatax_invoice[".importFields"][] = "prod_3_sgst";
$tdatatax_invoice[".importFields"][] = "prod_4_sgst";
$tdatatax_invoice[".importFields"][] = "prod_5_sgst";
$tdatatax_invoice[".importFields"][] = "prod_6_sgst";
$tdatatax_invoice[".importFields"][] = "prod_7_sgst";
$tdatatax_invoice[".importFields"][] = "prod_8_sgst";
$tdatatax_invoice[".importFields"][] = "prod_1_igst";
$tdatatax_invoice[".importFields"][] = "prod_2_igst";
$tdatatax_invoice[".importFields"][] = "prod_3_igst";
$tdatatax_invoice[".importFields"][] = "prod_4_igst";
$tdatatax_invoice[".importFields"][] = "prod_5_igst";
$tdatatax_invoice[".importFields"][] = "prod_6_igst";
$tdatatax_invoice[".importFields"][] = "prod_7_igst";
$tdatatax_invoice[".importFields"][] = "prod_8_igst";
$tdatatax_invoice[".importFields"][] = "prod_1_hsn";
$tdatatax_invoice[".importFields"][] = "prod_2_hsn";
$tdatatax_invoice[".importFields"][] = "prod_3_hsn";
$tdatatax_invoice[".importFields"][] = "prod_4_hsn";
$tdatatax_invoice[".importFields"][] = "prod_5_hsn";
$tdatatax_invoice[".importFields"][] = "prod_6_hsn";
$tdatatax_invoice[".importFields"][] = "prod_7_hsn";
$tdatatax_invoice[".importFields"][] = "prod_8_hsn";
$tdatatax_invoice[".importFields"][] = "prod_1_cgst_amt";
$tdatatax_invoice[".importFields"][] = "prod_2_cgst_amt";
$tdatatax_invoice[".importFields"][] = "prod_3_cgst_amt";
$tdatatax_invoice[".importFields"][] = "prod_4_cgst_amt";
$tdatatax_invoice[".importFields"][] = "prod_5_cgst_amt";
$tdatatax_invoice[".importFields"][] = "prod_6_cgst_amt";
$tdatatax_invoice[".importFields"][] = "prod_7_cgst_amt";
$tdatatax_invoice[".importFields"][] = "prod_8_cgst_amt";
$tdatatax_invoice[".importFields"][] = "prod_1_sgst_amt";
$tdatatax_invoice[".importFields"][] = "prod_2_sgst_amt";
$tdatatax_invoice[".importFields"][] = "prod_3_sgst_amt";
$tdatatax_invoice[".importFields"][] = "prod_4_sgst_amt";
$tdatatax_invoice[".importFields"][] = "prod_5_sgst_amt";
$tdatatax_invoice[".importFields"][] = "prod_6_sgst_amt";
$tdatatax_invoice[".importFields"][] = "prod_7_sgst_amt";
$tdatatax_invoice[".importFields"][] = "prod_8_sgst_amt";
$tdatatax_invoice[".importFields"][] = "prod_1_igst_amt";
$tdatatax_invoice[".importFields"][] = "prod_2_igst_amt";
$tdatatax_invoice[".importFields"][] = "prod_3_igst_amt";
$tdatatax_invoice[".importFields"][] = "prod_4_igst_amt";
$tdatatax_invoice[".importFields"][] = "prod_5_igst_amt";
$tdatatax_invoice[".importFields"][] = "prod_6_igst_amt";
$tdatatax_invoice[".importFields"][] = "prod_7_igst_amt";
$tdatatax_invoice[".importFields"][] = "prod_8_igst_amt";
$tdatatax_invoice[".importFields"][] = "cgst_total";
$tdatatax_invoice[".importFields"][] = "sgst_total";
$tdatatax_invoice[".importFields"][] = "igst_total";
$tdatatax_invoice[".importFields"][] = "prod_1_gtotal";
$tdatatax_invoice[".importFields"][] = "prod_2_gtotal";
$tdatatax_invoice[".importFields"][] = "prod_3_gtotal";
$tdatatax_invoice[".importFields"][] = "prod_4_gtotal";
$tdatatax_invoice[".importFields"][] = "prod_5_gtotal";
$tdatatax_invoice[".importFields"][] = "prod_6_gtotal";
$tdatatax_invoice[".importFields"][] = "prod_7_gtotal";
$tdatatax_invoice[".importFields"][] = "prod_8_gtotal";
$tdatatax_invoice[".importFields"][] = "grand_grand_total";
$tdatatax_invoice[".importFields"][] = "total_gst";
$tdatatax_invoice[".importFields"][] = "transporter";
$tdatatax_invoice[".importFields"][] = "vehicle_no";
$tdatatax_invoice[".importFields"][] = "state_code";

$tdatatax_invoice[".printFields"] = array();
$tdatatax_invoice[".printFields"][] = "id";
$tdatatax_invoice[".printFields"][] = "party_name";
$tdatatax_invoice[".printFields"][] = "party_address";
$tdatatax_invoice[".printFields"][] = "invoice_no";
$tdatatax_invoice[".printFields"][] = "invoice_date";
$tdatatax_invoice[".printFields"][] = "dc_no";
$tdatatax_invoice[".printFields"][] = "dc_date";
$tdatatax_invoice[".printFields"][] = "order_no";
$tdatatax_invoice[".printFields"][] = "order_date";
$tdatatax_invoice[".printFields"][] = "tin_no";
$tdatatax_invoice[".printFields"][] = "prod_1";
$tdatatax_invoice[".printFields"][] = "prod_2";
$tdatatax_invoice[".printFields"][] = "prod_3";
$tdatatax_invoice[".printFields"][] = "prod_4";
$tdatatax_invoice[".printFields"][] = "prod_5";
$tdatatax_invoice[".printFields"][] = "prod_6";
$tdatatax_invoice[".printFields"][] = "prod_7";
$tdatatax_invoice[".printFields"][] = "prod_8";
$tdatatax_invoice[".printFields"][] = "prod_1_qty";
$tdatatax_invoice[".printFields"][] = "prod_2_qty";
$tdatatax_invoice[".printFields"][] = "prod_3_qty";
$tdatatax_invoice[".printFields"][] = "prod_4_qty";
$tdatatax_invoice[".printFields"][] = "prod_5_qty";
$tdatatax_invoice[".printFields"][] = "prod_6_qty";
$tdatatax_invoice[".printFields"][] = "prod_7_qty";
$tdatatax_invoice[".printFields"][] = "prod_8_qty";
$tdatatax_invoice[".printFields"][] = "prod_1_unit";
$tdatatax_invoice[".printFields"][] = "prod_2_unit";
$tdatatax_invoice[".printFields"][] = "prod_3_unit";
$tdatatax_invoice[".printFields"][] = "prod_4_unit";
$tdatatax_invoice[".printFields"][] = "prod_5_unit";
$tdatatax_invoice[".printFields"][] = "prod_6_unit";
$tdatatax_invoice[".printFields"][] = "prod_7_unit";
$tdatatax_invoice[".printFields"][] = "prod_8_unit";
$tdatatax_invoice[".printFields"][] = "prod_1_rate";
$tdatatax_invoice[".printFields"][] = "prod_2_rate";
$tdatatax_invoice[".printFields"][] = "prod_3_rate";
$tdatatax_invoice[".printFields"][] = "prod_4_rate";
$tdatatax_invoice[".printFields"][] = "prod_5_rate";
$tdatatax_invoice[".printFields"][] = "prod_6_rate";
$tdatatax_invoice[".printFields"][] = "prod_7_rate";
$tdatatax_invoice[".printFields"][] = "prod_8_rate";
$tdatatax_invoice[".printFields"][] = "prod_1_total";
$tdatatax_invoice[".printFields"][] = "prod_2_total";
$tdatatax_invoice[".printFields"][] = "prod_3_total";
$tdatatax_invoice[".printFields"][] = "prod_4_total";
$tdatatax_invoice[".printFields"][] = "prod_5_total";
$tdatatax_invoice[".printFields"][] = "prod_6_total";
$tdatatax_invoice[".printFields"][] = "prod_7_total";
$tdatatax_invoice[".printFields"][] = "prod_8_total";
$tdatatax_invoice[".printFields"][] = "total";
$tdatatax_invoice[".printFields"][] = "vat";
$tdatatax_invoice[".printFields"][] = "vat_amt";
$tdatatax_invoice[".printFields"][] = "grand_total";
$tdatatax_invoice[".printFields"][] = "rupees_in_words";
$tdatatax_invoice[".printFields"][] = "invoice_type";
$tdatatax_invoice[".printFields"][] = "prod_1_cgst";
$tdatatax_invoice[".printFields"][] = "prod_2_cgst";
$tdatatax_invoice[".printFields"][] = "prod_3_cgst";
$tdatatax_invoice[".printFields"][] = "prod_4_cgst";
$tdatatax_invoice[".printFields"][] = "prod_5_cgst";
$tdatatax_invoice[".printFields"][] = "prod_6_cgst";
$tdatatax_invoice[".printFields"][] = "prod_7_cgst";
$tdatatax_invoice[".printFields"][] = "prod_8_cgst";
$tdatatax_invoice[".printFields"][] = "prod_1_sgst";
$tdatatax_invoice[".printFields"][] = "prod_2_sgst";
$tdatatax_invoice[".printFields"][] = "prod_3_sgst";
$tdatatax_invoice[".printFields"][] = "prod_4_sgst";
$tdatatax_invoice[".printFields"][] = "prod_5_sgst";
$tdatatax_invoice[".printFields"][] = "prod_6_sgst";
$tdatatax_invoice[".printFields"][] = "prod_7_sgst";
$tdatatax_invoice[".printFields"][] = "prod_8_sgst";
$tdatatax_invoice[".printFields"][] = "prod_1_igst";
$tdatatax_invoice[".printFields"][] = "prod_2_igst";
$tdatatax_invoice[".printFields"][] = "prod_3_igst";
$tdatatax_invoice[".printFields"][] = "prod_4_igst";
$tdatatax_invoice[".printFields"][] = "prod_5_igst";
$tdatatax_invoice[".printFields"][] = "prod_6_igst";
$tdatatax_invoice[".printFields"][] = "prod_7_igst";
$tdatatax_invoice[".printFields"][] = "prod_8_igst";
$tdatatax_invoice[".printFields"][] = "prod_1_hsn";
$tdatatax_invoice[".printFields"][] = "prod_2_hsn";
$tdatatax_invoice[".printFields"][] = "prod_3_hsn";
$tdatatax_invoice[".printFields"][] = "prod_4_hsn";
$tdatatax_invoice[".printFields"][] = "prod_5_hsn";
$tdatatax_invoice[".printFields"][] = "prod_6_hsn";
$tdatatax_invoice[".printFields"][] = "prod_7_hsn";
$tdatatax_invoice[".printFields"][] = "prod_8_hsn";
$tdatatax_invoice[".printFields"][] = "prod_1_cgst_amt";
$tdatatax_invoice[".printFields"][] = "prod_2_cgst_amt";
$tdatatax_invoice[".printFields"][] = "prod_3_cgst_amt";
$tdatatax_invoice[".printFields"][] = "prod_4_cgst_amt";
$tdatatax_invoice[".printFields"][] = "prod_5_cgst_amt";
$tdatatax_invoice[".printFields"][] = "prod_6_cgst_amt";
$tdatatax_invoice[".printFields"][] = "prod_7_cgst_amt";
$tdatatax_invoice[".printFields"][] = "prod_8_cgst_amt";
$tdatatax_invoice[".printFields"][] = "prod_1_sgst_amt";
$tdatatax_invoice[".printFields"][] = "prod_2_sgst_amt";
$tdatatax_invoice[".printFields"][] = "prod_3_sgst_amt";
$tdatatax_invoice[".printFields"][] = "prod_4_sgst_amt";
$tdatatax_invoice[".printFields"][] = "prod_5_sgst_amt";
$tdatatax_invoice[".printFields"][] = "prod_6_sgst_amt";
$tdatatax_invoice[".printFields"][] = "prod_7_sgst_amt";
$tdatatax_invoice[".printFields"][] = "prod_8_sgst_amt";
$tdatatax_invoice[".printFields"][] = "prod_1_igst_amt";
$tdatatax_invoice[".printFields"][] = "prod_2_igst_amt";
$tdatatax_invoice[".printFields"][] = "prod_3_igst_amt";
$tdatatax_invoice[".printFields"][] = "prod_4_igst_amt";
$tdatatax_invoice[".printFields"][] = "prod_5_igst_amt";
$tdatatax_invoice[".printFields"][] = "prod_6_igst_amt";
$tdatatax_invoice[".printFields"][] = "prod_7_igst_amt";
$tdatatax_invoice[".printFields"][] = "prod_8_igst_amt";
$tdatatax_invoice[".printFields"][] = "cgst_total";
$tdatatax_invoice[".printFields"][] = "sgst_total";
$tdatatax_invoice[".printFields"][] = "igst_total";
$tdatatax_invoice[".printFields"][] = "prod_1_gtotal";
$tdatatax_invoice[".printFields"][] = "prod_2_gtotal";
$tdatatax_invoice[".printFields"][] = "prod_3_gtotal";
$tdatatax_invoice[".printFields"][] = "prod_4_gtotal";
$tdatatax_invoice[".printFields"][] = "prod_5_gtotal";
$tdatatax_invoice[".printFields"][] = "prod_6_gtotal";
$tdatatax_invoice[".printFields"][] = "prod_7_gtotal";
$tdatatax_invoice[".printFields"][] = "prod_8_gtotal";
$tdatatax_invoice[".printFields"][] = "grand_grand_total";
$tdatatax_invoice[".printFields"][] = "total_gst";
$tdatatax_invoice[".printFields"][] = "transporter";
$tdatatax_invoice[".printFields"][] = "vehicle_no";
$tdatatax_invoice[".printFields"][] = "state_code";

//	id
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 1;
	$fdata["strName"] = "id";
	$fdata["GoodName"] = "id";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","id"); 
	$fdata["FieldType"] = 3;
	
		
		$fdata["AutoInc"] = true;
	
		
				
		$fdata["bListPage"] = true; 
	
		
		
		
		
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "id"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "id";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		$edata["IsRequired"] = true; 
	
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "number";
	
		$edata["EditParams"] = "";
			
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
				$edata["validateAs"]["basicValidate"][] = getJsValidatorName("Number");	
						$edata["validateAs"]["basicValidate"][] = "IsRequired";
			
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Equals", "More than", "Less than", "Between");
// the end of search options settings	

	

	
	$tdatatax_invoice["id"] = $fdata;
//	party_name
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 2;
	$fdata["strName"] = "party_name";
	$fdata["GoodName"] = "party_name";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","party_name"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "party_name"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "party_name";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=400";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["party_name"] = $fdata;
//	party_address
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 3;
	$fdata["strName"] = "party_address";
	$fdata["GoodName"] = "party_address";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","party_address"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "party_address"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "party_address";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=500";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["party_address"] = $fdata;
//	invoice_no
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 4;
	$fdata["strName"] = "invoice_no";
	$fdata["GoodName"] = "invoice_no";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","invoice_no"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "invoice_no"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "invoice_no";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=11";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["invoice_no"] = $fdata;
//	invoice_date
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 5;
	$fdata["strName"] = "invoice_date";
	$fdata["GoodName"] = "invoice_date";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","invoice_date"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "invoice_date"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "invoice_date";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=11";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["invoice_date"] = $fdata;
//	dc_no
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 6;
	$fdata["strName"] = "dc_no";
	$fdata["GoodName"] = "dc_no";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","dc_no"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "dc_no"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "dc_no";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=11";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["dc_no"] = $fdata;
//	dc_date
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 7;
	$fdata["strName"] = "dc_date";
	$fdata["GoodName"] = "dc_date";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","dc_date"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "dc_date"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "dc_date";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=25";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["dc_date"] = $fdata;
//	order_no
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 8;
	$fdata["strName"] = "order_no";
	$fdata["GoodName"] = "order_no";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","order_no"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "order_no"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "order_no";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=11";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["order_no"] = $fdata;
//	order_date
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 9;
	$fdata["strName"] = "order_date";
	$fdata["GoodName"] = "order_date";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","order_date"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "order_date"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "order_date";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=11";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["order_date"] = $fdata;
//	tin_no
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 10;
	$fdata["strName"] = "tin_no";
	$fdata["GoodName"] = "tin_no";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","tin_no"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "tin_no"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "tin_no";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=20";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["tin_no"] = $fdata;
//	prod_1
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 11;
	$fdata["strName"] = "prod_1";
	$fdata["GoodName"] = "prod_1";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","prod_1"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "prod_1"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "prod_1";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=400";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["prod_1"] = $fdata;
//	prod_2
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 12;
	$fdata["strName"] = "prod_2";
	$fdata["GoodName"] = "prod_2";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","prod_2"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "prod_2"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "prod_2";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=400";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["prod_2"] = $fdata;
//	prod_3
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 13;
	$fdata["strName"] = "prod_3";
	$fdata["GoodName"] = "prod_3";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","prod_3"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "prod_3"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "prod_3";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=400";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["prod_3"] = $fdata;
//	prod_4
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 14;
	$fdata["strName"] = "prod_4";
	$fdata["GoodName"] = "prod_4";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","prod_4"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "prod_4"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "prod_4";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=400";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["prod_4"] = $fdata;
//	prod_5
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 15;
	$fdata["strName"] = "prod_5";
	$fdata["GoodName"] = "prod_5";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","prod_5"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "prod_5"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "prod_5";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=400";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["prod_5"] = $fdata;
//	prod_6
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 16;
	$fdata["strName"] = "prod_6";
	$fdata["GoodName"] = "prod_6";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","prod_6"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "prod_6"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "prod_6";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=400";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["prod_6"] = $fdata;
//	prod_7
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 17;
	$fdata["strName"] = "prod_7";
	$fdata["GoodName"] = "prod_7";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","prod_7"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "prod_7"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "prod_7";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=400";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["prod_7"] = $fdata;
//	prod_8
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 18;
	$fdata["strName"] = "prod_8";
	$fdata["GoodName"] = "prod_8";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","prod_8"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "prod_8"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "prod_8";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=400";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["prod_8"] = $fdata;
//	prod_1_qty
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 19;
	$fdata["strName"] = "prod_1_qty";
	$fdata["GoodName"] = "prod_1_qty";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","prod_1_qty"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "prod_1_qty"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "prod_1_qty";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=11";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["prod_1_qty"] = $fdata;
//	prod_2_qty
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 20;
	$fdata["strName"] = "prod_2_qty";
	$fdata["GoodName"] = "prod_2_qty";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","prod_2_qty"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "prod_2_qty"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "prod_2_qty";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=11";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["prod_2_qty"] = $fdata;
//	prod_3_qty
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 21;
	$fdata["strName"] = "prod_3_qty";
	$fdata["GoodName"] = "prod_3_qty";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","prod_3_qty"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "prod_3_qty"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "prod_3_qty";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=11";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["prod_3_qty"] = $fdata;
//	prod_4_qty
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 22;
	$fdata["strName"] = "prod_4_qty";
	$fdata["GoodName"] = "prod_4_qty";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","prod_4_qty"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "prod_4_qty"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "prod_4_qty";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=11";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["prod_4_qty"] = $fdata;
//	prod_5_qty
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 23;
	$fdata["strName"] = "prod_5_qty";
	$fdata["GoodName"] = "prod_5_qty";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","prod_5_qty"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "prod_5_qty"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "prod_5_qty";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=11";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["prod_5_qty"] = $fdata;
//	prod_6_qty
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 24;
	$fdata["strName"] = "prod_6_qty";
	$fdata["GoodName"] = "prod_6_qty";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","prod_6_qty"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "prod_6_qty"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "prod_6_qty";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=11";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["prod_6_qty"] = $fdata;
//	prod_7_qty
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 25;
	$fdata["strName"] = "prod_7_qty";
	$fdata["GoodName"] = "prod_7_qty";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","prod_7_qty"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "prod_7_qty"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "prod_7_qty";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=11";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["prod_7_qty"] = $fdata;
//	prod_8_qty
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 26;
	$fdata["strName"] = "prod_8_qty";
	$fdata["GoodName"] = "prod_8_qty";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","prod_8_qty"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "prod_8_qty"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "prod_8_qty";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=11";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["prod_8_qty"] = $fdata;
//	prod_1_unit
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 27;
	$fdata["strName"] = "prod_1_unit";
	$fdata["GoodName"] = "prod_1_unit";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","prod_1_unit"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "prod_1_unit"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "prod_1_unit";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=50";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["prod_1_unit"] = $fdata;
//	prod_2_unit
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 28;
	$fdata["strName"] = "prod_2_unit";
	$fdata["GoodName"] = "prod_2_unit";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","prod_2_unit"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "prod_2_unit"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "prod_2_unit";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=50";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["prod_2_unit"] = $fdata;
//	prod_3_unit
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 29;
	$fdata["strName"] = "prod_3_unit";
	$fdata["GoodName"] = "prod_3_unit";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","prod_3_unit"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "prod_3_unit"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "prod_3_unit";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=50";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["prod_3_unit"] = $fdata;
//	prod_4_unit
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 30;
	$fdata["strName"] = "prod_4_unit";
	$fdata["GoodName"] = "prod_4_unit";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","prod_4_unit"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "prod_4_unit"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "prod_4_unit";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=50";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["prod_4_unit"] = $fdata;
//	prod_5_unit
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 31;
	$fdata["strName"] = "prod_5_unit";
	$fdata["GoodName"] = "prod_5_unit";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","prod_5_unit"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "prod_5_unit"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "prod_5_unit";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=50";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["prod_5_unit"] = $fdata;
//	prod_6_unit
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 32;
	$fdata["strName"] = "prod_6_unit";
	$fdata["GoodName"] = "prod_6_unit";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","prod_6_unit"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "prod_6_unit"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "prod_6_unit";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=50";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["prod_6_unit"] = $fdata;
//	prod_7_unit
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 33;
	$fdata["strName"] = "prod_7_unit";
	$fdata["GoodName"] = "prod_7_unit";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","prod_7_unit"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "prod_7_unit"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "prod_7_unit";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=50";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["prod_7_unit"] = $fdata;
//	prod_8_unit
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 34;
	$fdata["strName"] = "prod_8_unit";
	$fdata["GoodName"] = "prod_8_unit";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","prod_8_unit"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "prod_8_unit"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "prod_8_unit";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=50";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["prod_8_unit"] = $fdata;
//	prod_1_rate
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 35;
	$fdata["strName"] = "prod_1_rate";
	$fdata["GoodName"] = "prod_1_rate";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","prod_1_rate"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "prod_1_rate"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "prod_1_rate";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=11";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["prod_1_rate"] = $fdata;
//	prod_2_rate
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 36;
	$fdata["strName"] = "prod_2_rate";
	$fdata["GoodName"] = "prod_2_rate";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","prod_2_rate"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "prod_2_rate"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "prod_2_rate";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=11";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["prod_2_rate"] = $fdata;
//	prod_3_rate
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 37;
	$fdata["strName"] = "prod_3_rate";
	$fdata["GoodName"] = "prod_3_rate";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","prod_3_rate"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "prod_3_rate"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "prod_3_rate";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=11";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["prod_3_rate"] = $fdata;
//	prod_4_rate
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 38;
	$fdata["strName"] = "prod_4_rate";
	$fdata["GoodName"] = "prod_4_rate";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","prod_4_rate"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "prod_4_rate"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "prod_4_rate";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=11";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["prod_4_rate"] = $fdata;
//	prod_5_rate
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 39;
	$fdata["strName"] = "prod_5_rate";
	$fdata["GoodName"] = "prod_5_rate";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","prod_5_rate"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "prod_5_rate"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "prod_5_rate";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=11";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["prod_5_rate"] = $fdata;
//	prod_6_rate
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 40;
	$fdata["strName"] = "prod_6_rate";
	$fdata["GoodName"] = "prod_6_rate";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","prod_6_rate"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "prod_6_rate"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "prod_6_rate";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=11";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["prod_6_rate"] = $fdata;
//	prod_7_rate
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 41;
	$fdata["strName"] = "prod_7_rate";
	$fdata["GoodName"] = "prod_7_rate";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","prod_7_rate"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "prod_7_rate"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "prod_7_rate";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=11";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["prod_7_rate"] = $fdata;
//	prod_8_rate
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 42;
	$fdata["strName"] = "prod_8_rate";
	$fdata["GoodName"] = "prod_8_rate";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","prod_8_rate"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "prod_8_rate"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "prod_8_rate";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=11";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["prod_8_rate"] = $fdata;
//	prod_1_total
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 43;
	$fdata["strName"] = "prod_1_total";
	$fdata["GoodName"] = "prod_1_total";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","prod_1_total"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "prod_1_total"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "prod_1_total";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=20";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["prod_1_total"] = $fdata;
//	prod_2_total
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 44;
	$fdata["strName"] = "prod_2_total";
	$fdata["GoodName"] = "prod_2_total";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","prod_2_total"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "prod_2_total"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "prod_2_total";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=11";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["prod_2_total"] = $fdata;
//	prod_3_total
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 45;
	$fdata["strName"] = "prod_3_total";
	$fdata["GoodName"] = "prod_3_total";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","prod_3_total"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "prod_3_total"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "prod_3_total";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=11";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["prod_3_total"] = $fdata;
//	prod_4_total
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 46;
	$fdata["strName"] = "prod_4_total";
	$fdata["GoodName"] = "prod_4_total";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","prod_4_total"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "prod_4_total"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "prod_4_total";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=11";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["prod_4_total"] = $fdata;
//	prod_5_total
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 47;
	$fdata["strName"] = "prod_5_total";
	$fdata["GoodName"] = "prod_5_total";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","prod_5_total"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "prod_5_total"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "prod_5_total";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=11";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["prod_5_total"] = $fdata;
//	prod_6_total
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 48;
	$fdata["strName"] = "prod_6_total";
	$fdata["GoodName"] = "prod_6_total";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","prod_6_total"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "prod_6_total"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "prod_6_total";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=11";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["prod_6_total"] = $fdata;
//	prod_7_total
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 49;
	$fdata["strName"] = "prod_7_total";
	$fdata["GoodName"] = "prod_7_total";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","prod_7_total"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "prod_7_total"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "prod_7_total";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=11";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["prod_7_total"] = $fdata;
//	prod_8_total
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 50;
	$fdata["strName"] = "prod_8_total";
	$fdata["GoodName"] = "prod_8_total";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","prod_8_total"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "prod_8_total"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "prod_8_total";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=11";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["prod_8_total"] = $fdata;
//	total
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 51;
	$fdata["strName"] = "total";
	$fdata["GoodName"] = "total";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","total"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "total"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "total";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=20";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["total"] = $fdata;
//	vat
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 52;
	$fdata["strName"] = "vat";
	$fdata["GoodName"] = "vat";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","vat"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "vat"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "vat";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=11";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["vat"] = $fdata;
//	vat_amt
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 53;
	$fdata["strName"] = "vat_amt";
	$fdata["GoodName"] = "vat_amt";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","vat_amt"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "vat_amt"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "vat_amt";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=20";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["vat_amt"] = $fdata;
//	grand_total
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 54;
	$fdata["strName"] = "grand_total";
	$fdata["GoodName"] = "grand_total";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","grand_total"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "grand_total"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "grand_total";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=11";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["grand_total"] = $fdata;
//	rupees_in_words
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 55;
	$fdata["strName"] = "rupees_in_words";
	$fdata["GoodName"] = "rupees_in_words";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","rupees_in_words"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "rupees_in_words"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "rupees_in_words";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=100";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["rupees_in_words"] = $fdata;
//	invoice_type
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 56;
	$fdata["strName"] = "invoice_type";
	$fdata["GoodName"] = "invoice_type";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","invoice_type"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "invoice_type"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "invoice_type";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=10";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["invoice_type"] = $fdata;
//	prod_1_cgst
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 57;
	$fdata["strName"] = "prod_1_cgst";
	$fdata["GoodName"] = "prod_1_cgst";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","prod_1_cgst"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "prod_1_cgst"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "prod_1_cgst";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=50";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["prod_1_cgst"] = $fdata;
//	prod_2_cgst
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 58;
	$fdata["strName"] = "prod_2_cgst";
	$fdata["GoodName"] = "prod_2_cgst";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","prod_2_cgst"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "prod_2_cgst"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "prod_2_cgst";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=50";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["prod_2_cgst"] = $fdata;
//	prod_3_cgst
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 59;
	$fdata["strName"] = "prod_3_cgst";
	$fdata["GoodName"] = "prod_3_cgst";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","prod_3_cgst"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "prod_3_cgst"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "prod_3_cgst";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=50";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["prod_3_cgst"] = $fdata;
//	prod_4_cgst
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 60;
	$fdata["strName"] = "prod_4_cgst";
	$fdata["GoodName"] = "prod_4_cgst";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","prod_4_cgst"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "prod_4_cgst"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "prod_4_cgst";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=50";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["prod_4_cgst"] = $fdata;
//	prod_5_cgst
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 61;
	$fdata["strName"] = "prod_5_cgst";
	$fdata["GoodName"] = "prod_5_cgst";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","prod_5_cgst"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "prod_5_cgst"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "prod_5_cgst";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=50";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["prod_5_cgst"] = $fdata;
//	prod_6_cgst
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 62;
	$fdata["strName"] = "prod_6_cgst";
	$fdata["GoodName"] = "prod_6_cgst";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","prod_6_cgst"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "prod_6_cgst"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "prod_6_cgst";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=50";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["prod_6_cgst"] = $fdata;
//	prod_7_cgst
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 63;
	$fdata["strName"] = "prod_7_cgst";
	$fdata["GoodName"] = "prod_7_cgst";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","prod_7_cgst"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "prod_7_cgst"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "prod_7_cgst";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=50";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["prod_7_cgst"] = $fdata;
//	prod_8_cgst
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 64;
	$fdata["strName"] = "prod_8_cgst";
	$fdata["GoodName"] = "prod_8_cgst";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","prod_8_cgst"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "prod_8_cgst"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "prod_8_cgst";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=50";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["prod_8_cgst"] = $fdata;
//	prod_1_sgst
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 65;
	$fdata["strName"] = "prod_1_sgst";
	$fdata["GoodName"] = "prod_1_sgst";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","prod_1_sgst"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "prod_1_sgst"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "prod_1_sgst";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=50";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["prod_1_sgst"] = $fdata;
//	prod_2_sgst
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 66;
	$fdata["strName"] = "prod_2_sgst";
	$fdata["GoodName"] = "prod_2_sgst";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","prod_2_sgst"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "prod_2_sgst"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "prod_2_sgst";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=50";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["prod_2_sgst"] = $fdata;
//	prod_3_sgst
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 67;
	$fdata["strName"] = "prod_3_sgst";
	$fdata["GoodName"] = "prod_3_sgst";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","prod_3_sgst"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "prod_3_sgst"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "prod_3_sgst";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=50";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["prod_3_sgst"] = $fdata;
//	prod_4_sgst
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 68;
	$fdata["strName"] = "prod_4_sgst";
	$fdata["GoodName"] = "prod_4_sgst";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","prod_4_sgst"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "prod_4_sgst"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "prod_4_sgst";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=50";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["prod_4_sgst"] = $fdata;
//	prod_5_sgst
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 69;
	$fdata["strName"] = "prod_5_sgst";
	$fdata["GoodName"] = "prod_5_sgst";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","prod_5_sgst"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "prod_5_sgst"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "prod_5_sgst";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=50";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["prod_5_sgst"] = $fdata;
//	prod_6_sgst
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 70;
	$fdata["strName"] = "prod_6_sgst";
	$fdata["GoodName"] = "prod_6_sgst";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","prod_6_sgst"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "prod_6_sgst"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "prod_6_sgst";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=50";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["prod_6_sgst"] = $fdata;
//	prod_7_sgst
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 71;
	$fdata["strName"] = "prod_7_sgst";
	$fdata["GoodName"] = "prod_7_sgst";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","prod_7_sgst"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "prod_7_sgst"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "prod_7_sgst";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=50";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["prod_7_sgst"] = $fdata;
//	prod_8_sgst
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 72;
	$fdata["strName"] = "prod_8_sgst";
	$fdata["GoodName"] = "prod_8_sgst";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","prod_8_sgst"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "prod_8_sgst"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "prod_8_sgst";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=50";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["prod_8_sgst"] = $fdata;
//	prod_1_igst
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 73;
	$fdata["strName"] = "prod_1_igst";
	$fdata["GoodName"] = "prod_1_igst";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","prod_1_igst"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "prod_1_igst"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "prod_1_igst";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=50";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["prod_1_igst"] = $fdata;
//	prod_2_igst
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 74;
	$fdata["strName"] = "prod_2_igst";
	$fdata["GoodName"] = "prod_2_igst";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","prod_2_igst"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "prod_2_igst"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "prod_2_igst";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=50";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["prod_2_igst"] = $fdata;
//	prod_3_igst
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 75;
	$fdata["strName"] = "prod_3_igst";
	$fdata["GoodName"] = "prod_3_igst";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","prod_3_igst"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "prod_3_igst"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "prod_3_igst";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=50";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["prod_3_igst"] = $fdata;
//	prod_4_igst
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 76;
	$fdata["strName"] = "prod_4_igst";
	$fdata["GoodName"] = "prod_4_igst";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","prod_4_igst"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "prod_4_igst"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "prod_4_igst";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=50";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["prod_4_igst"] = $fdata;
//	prod_5_igst
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 77;
	$fdata["strName"] = "prod_5_igst";
	$fdata["GoodName"] = "prod_5_igst";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","prod_5_igst"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "prod_5_igst"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "prod_5_igst";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=50";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["prod_5_igst"] = $fdata;
//	prod_6_igst
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 78;
	$fdata["strName"] = "prod_6_igst";
	$fdata["GoodName"] = "prod_6_igst";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","prod_6_igst"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "prod_6_igst"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "prod_6_igst";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=50";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["prod_6_igst"] = $fdata;
//	prod_7_igst
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 79;
	$fdata["strName"] = "prod_7_igst";
	$fdata["GoodName"] = "prod_7_igst";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","prod_7_igst"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "prod_7_igst"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "prod_7_igst";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=50";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["prod_7_igst"] = $fdata;
//	prod_8_igst
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 80;
	$fdata["strName"] = "prod_8_igst";
	$fdata["GoodName"] = "prod_8_igst";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","prod_8_igst"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "prod_8_igst"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "prod_8_igst";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=50";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["prod_8_igst"] = $fdata;
//	prod_1_hsn
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 81;
	$fdata["strName"] = "prod_1_hsn";
	$fdata["GoodName"] = "prod_1_hsn";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","prod_1_hsn"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "prod_1_hsn"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "prod_1_hsn";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=50";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["prod_1_hsn"] = $fdata;
//	prod_2_hsn
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 82;
	$fdata["strName"] = "prod_2_hsn";
	$fdata["GoodName"] = "prod_2_hsn";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","prod_2_hsn"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "prod_2_hsn"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "prod_2_hsn";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=50";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["prod_2_hsn"] = $fdata;
//	prod_3_hsn
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 83;
	$fdata["strName"] = "prod_3_hsn";
	$fdata["GoodName"] = "prod_3_hsn";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","prod_3_hsn"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "prod_3_hsn"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "prod_3_hsn";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=50";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["prod_3_hsn"] = $fdata;
//	prod_4_hsn
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 84;
	$fdata["strName"] = "prod_4_hsn";
	$fdata["GoodName"] = "prod_4_hsn";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","prod_4_hsn"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "prod_4_hsn"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "prod_4_hsn";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=50";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["prod_4_hsn"] = $fdata;
//	prod_5_hsn
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 85;
	$fdata["strName"] = "prod_5_hsn";
	$fdata["GoodName"] = "prod_5_hsn";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","prod_5_hsn"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "prod_5_hsn"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "prod_5_hsn";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=50";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["prod_5_hsn"] = $fdata;
//	prod_6_hsn
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 86;
	$fdata["strName"] = "prod_6_hsn";
	$fdata["GoodName"] = "prod_6_hsn";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","prod_6_hsn"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "prod_6_hsn"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "prod_6_hsn";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=50";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["prod_6_hsn"] = $fdata;
//	prod_7_hsn
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 87;
	$fdata["strName"] = "prod_7_hsn";
	$fdata["GoodName"] = "prod_7_hsn";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","prod_7_hsn"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "prod_7_hsn"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "prod_7_hsn";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=50";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["prod_7_hsn"] = $fdata;
//	prod_8_hsn
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 88;
	$fdata["strName"] = "prod_8_hsn";
	$fdata["GoodName"] = "prod_8_hsn";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","prod_8_hsn"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "prod_8_hsn"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "prod_8_hsn";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=50";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["prod_8_hsn"] = $fdata;
//	prod_1_cgst_amt
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 89;
	$fdata["strName"] = "prod_1_cgst_amt";
	$fdata["GoodName"] = "prod_1_cgst_amt";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","prod_1_cgst_amt"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "prod_1_cgst_amt"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "prod_1_cgst_amt";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=50";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["prod_1_cgst_amt"] = $fdata;
//	prod_2_cgst_amt
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 90;
	$fdata["strName"] = "prod_2_cgst_amt";
	$fdata["GoodName"] = "prod_2_cgst_amt";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","prod_2_cgst_amt"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "prod_2_cgst_amt"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "prod_2_cgst_amt";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=50";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["prod_2_cgst_amt"] = $fdata;
//	prod_3_cgst_amt
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 91;
	$fdata["strName"] = "prod_3_cgst_amt";
	$fdata["GoodName"] = "prod_3_cgst_amt";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","prod_3_cgst_amt"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "prod_3_cgst_amt"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "prod_3_cgst_amt";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=50";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["prod_3_cgst_amt"] = $fdata;
//	prod_4_cgst_amt
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 92;
	$fdata["strName"] = "prod_4_cgst_amt";
	$fdata["GoodName"] = "prod_4_cgst_amt";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","prod_4_cgst_amt"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "prod_4_cgst_amt"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "prod_4_cgst_amt";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=50";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["prod_4_cgst_amt"] = $fdata;
//	prod_5_cgst_amt
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 93;
	$fdata["strName"] = "prod_5_cgst_amt";
	$fdata["GoodName"] = "prod_5_cgst_amt";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","prod_5_cgst_amt"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "prod_5_cgst_amt"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "prod_5_cgst_amt";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=50";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["prod_5_cgst_amt"] = $fdata;
//	prod_6_cgst_amt
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 94;
	$fdata["strName"] = "prod_6_cgst_amt";
	$fdata["GoodName"] = "prod_6_cgst_amt";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","prod_6_cgst_amt"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "prod_6_cgst_amt"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "prod_6_cgst_amt";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=50";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["prod_6_cgst_amt"] = $fdata;
//	prod_7_cgst_amt
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 95;
	$fdata["strName"] = "prod_7_cgst_amt";
	$fdata["GoodName"] = "prod_7_cgst_amt";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","prod_7_cgst_amt"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "prod_7_cgst_amt"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "prod_7_cgst_amt";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=50";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["prod_7_cgst_amt"] = $fdata;
//	prod_8_cgst_amt
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 96;
	$fdata["strName"] = "prod_8_cgst_amt";
	$fdata["GoodName"] = "prod_8_cgst_amt";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","prod_8_cgst_amt"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "prod_8_cgst_amt"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "prod_8_cgst_amt";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=50";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["prod_8_cgst_amt"] = $fdata;
//	prod_1_sgst_amt
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 97;
	$fdata["strName"] = "prod_1_sgst_amt";
	$fdata["GoodName"] = "prod_1_sgst_amt";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","prod_1_sgst_amt"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "prod_1_sgst_amt"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "prod_1_sgst_amt";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=50";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["prod_1_sgst_amt"] = $fdata;
//	prod_2_sgst_amt
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 98;
	$fdata["strName"] = "prod_2_sgst_amt";
	$fdata["GoodName"] = "prod_2_sgst_amt";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","prod_2_sgst_amt"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "prod_2_sgst_amt"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "prod_2_sgst_amt";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=50";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["prod_2_sgst_amt"] = $fdata;
//	prod_3_sgst_amt
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 99;
	$fdata["strName"] = "prod_3_sgst_amt";
	$fdata["GoodName"] = "prod_3_sgst_amt";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","prod_3_sgst_amt"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "prod_3_sgst_amt"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "prod_3_sgst_amt";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=50";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["prod_3_sgst_amt"] = $fdata;
//	prod_4_sgst_amt
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 100;
	$fdata["strName"] = "prod_4_sgst_amt";
	$fdata["GoodName"] = "prod_4_sgst_amt";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","prod_4_sgst_amt"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "prod_4_sgst_amt"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "prod_4_sgst_amt";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=50";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["prod_4_sgst_amt"] = $fdata;
//	prod_5_sgst_amt
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 101;
	$fdata["strName"] = "prod_5_sgst_amt";
	$fdata["GoodName"] = "prod_5_sgst_amt";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","prod_5_sgst_amt"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "prod_5_sgst_amt"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "prod_5_sgst_amt";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=50";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["prod_5_sgst_amt"] = $fdata;
//	prod_6_sgst_amt
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 102;
	$fdata["strName"] = "prod_6_sgst_amt";
	$fdata["GoodName"] = "prod_6_sgst_amt";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","prod_6_sgst_amt"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "prod_6_sgst_amt"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "prod_6_sgst_amt";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=50";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["prod_6_sgst_amt"] = $fdata;
//	prod_7_sgst_amt
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 103;
	$fdata["strName"] = "prod_7_sgst_amt";
	$fdata["GoodName"] = "prod_7_sgst_amt";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","prod_7_sgst_amt"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "prod_7_sgst_amt"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "prod_7_sgst_amt";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=50";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["prod_7_sgst_amt"] = $fdata;
//	prod_8_sgst_amt
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 104;
	$fdata["strName"] = "prod_8_sgst_amt";
	$fdata["GoodName"] = "prod_8_sgst_amt";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","prod_8_sgst_amt"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "prod_8_sgst_amt"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "prod_8_sgst_amt";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=50";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["prod_8_sgst_amt"] = $fdata;
//	prod_1_igst_amt
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 105;
	$fdata["strName"] = "prod_1_igst_amt";
	$fdata["GoodName"] = "prod_1_igst_amt";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","prod_1_igst_amt"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "prod_1_igst_amt"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "prod_1_igst_amt";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=50";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["prod_1_igst_amt"] = $fdata;
//	prod_2_igst_amt
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 106;
	$fdata["strName"] = "prod_2_igst_amt";
	$fdata["GoodName"] = "prod_2_igst_amt";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","prod_2_igst_amt"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "prod_2_igst_amt"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "prod_2_igst_amt";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=50";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["prod_2_igst_amt"] = $fdata;
//	prod_3_igst_amt
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 107;
	$fdata["strName"] = "prod_3_igst_amt";
	$fdata["GoodName"] = "prod_3_igst_amt";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","prod_3_igst_amt"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "prod_3_igst_amt"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "prod_3_igst_amt";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=50";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["prod_3_igst_amt"] = $fdata;
//	prod_4_igst_amt
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 108;
	$fdata["strName"] = "prod_4_igst_amt";
	$fdata["GoodName"] = "prod_4_igst_amt";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","prod_4_igst_amt"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "prod_4_igst_amt"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "prod_4_igst_amt";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=50";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["prod_4_igst_amt"] = $fdata;
//	prod_5_igst_amt
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 109;
	$fdata["strName"] = "prod_5_igst_amt";
	$fdata["GoodName"] = "prod_5_igst_amt";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","prod_5_igst_amt"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "prod_5_igst_amt"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "prod_5_igst_amt";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=50";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["prod_5_igst_amt"] = $fdata;
//	prod_6_igst_amt
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 110;
	$fdata["strName"] = "prod_6_igst_amt";
	$fdata["GoodName"] = "prod_6_igst_amt";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","prod_6_igst_amt"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "prod_6_igst_amt"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "prod_6_igst_amt";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=50";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["prod_6_igst_amt"] = $fdata;
//	prod_7_igst_amt
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 111;
	$fdata["strName"] = "prod_7_igst_amt";
	$fdata["GoodName"] = "prod_7_igst_amt";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","prod_7_igst_amt"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "prod_7_igst_amt"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "prod_7_igst_amt";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=50";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["prod_7_igst_amt"] = $fdata;
//	prod_8_igst_amt
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 112;
	$fdata["strName"] = "prod_8_igst_amt";
	$fdata["GoodName"] = "prod_8_igst_amt";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","prod_8_igst_amt"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "prod_8_igst_amt"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "prod_8_igst_amt";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=50";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["prod_8_igst_amt"] = $fdata;
//	cgst_total
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 113;
	$fdata["strName"] = "cgst_total";
	$fdata["GoodName"] = "cgst_total";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","cgst_total"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "cgst_total"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "cgst_total";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=32";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["cgst_total"] = $fdata;
//	sgst_total
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 114;
	$fdata["strName"] = "sgst_total";
	$fdata["GoodName"] = "sgst_total";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","sgst_total"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "sgst_total"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "sgst_total";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=50";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["sgst_total"] = $fdata;
//	igst_total
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 115;
	$fdata["strName"] = "igst_total";
	$fdata["GoodName"] = "igst_total";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","igst_total"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "igst_total"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "igst_total";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=50";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["igst_total"] = $fdata;
//	prod_1_gtotal
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 116;
	$fdata["strName"] = "prod_1_gtotal";
	$fdata["GoodName"] = "prod_1_gtotal";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","prod_1_gtotal"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "prod_1_gtotal"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "prod_1_gtotal";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=32";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["prod_1_gtotal"] = $fdata;
//	prod_2_gtotal
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 117;
	$fdata["strName"] = "prod_2_gtotal";
	$fdata["GoodName"] = "prod_2_gtotal";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","prod_2_gtotal"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "prod_2_gtotal"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "prod_2_gtotal";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=50";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["prod_2_gtotal"] = $fdata;
//	prod_3_gtotal
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 118;
	$fdata["strName"] = "prod_3_gtotal";
	$fdata["GoodName"] = "prod_3_gtotal";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","prod_3_gtotal"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "prod_3_gtotal"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "prod_3_gtotal";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=50";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["prod_3_gtotal"] = $fdata;
//	prod_4_gtotal
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 119;
	$fdata["strName"] = "prod_4_gtotal";
	$fdata["GoodName"] = "prod_4_gtotal";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","prod_4_gtotal"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "prod_4_gtotal"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "prod_4_gtotal";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=50";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["prod_4_gtotal"] = $fdata;
//	prod_5_gtotal
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 120;
	$fdata["strName"] = "prod_5_gtotal";
	$fdata["GoodName"] = "prod_5_gtotal";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","prod_5_gtotal"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "prod_5_gtotal"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "prod_5_gtotal";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=50";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["prod_5_gtotal"] = $fdata;
//	prod_6_gtotal
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 121;
	$fdata["strName"] = "prod_6_gtotal";
	$fdata["GoodName"] = "prod_6_gtotal";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","prod_6_gtotal"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "prod_6_gtotal"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "prod_6_gtotal";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=50";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["prod_6_gtotal"] = $fdata;
//	prod_7_gtotal
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 122;
	$fdata["strName"] = "prod_7_gtotal";
	$fdata["GoodName"] = "prod_7_gtotal";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","prod_7_gtotal"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "prod_7_gtotal"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "prod_7_gtotal";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=50";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["prod_7_gtotal"] = $fdata;
//	prod_8_gtotal
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 123;
	$fdata["strName"] = "prod_8_gtotal";
	$fdata["GoodName"] = "prod_8_gtotal";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","prod_8_gtotal"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "prod_8_gtotal"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "prod_8_gtotal";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=50";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["prod_8_gtotal"] = $fdata;
//	grand_grand_total
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 124;
	$fdata["strName"] = "grand_grand_total";
	$fdata["GoodName"] = "grand_grand_total";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","grand_grand_total"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "grand_grand_total"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "grand_grand_total";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=50";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["grand_grand_total"] = $fdata;
//	total_gst
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 125;
	$fdata["strName"] = "total_gst";
	$fdata["GoodName"] = "total_gst";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","total_gst"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "total_gst"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "total_gst";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=50";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["total_gst"] = $fdata;
//	transporter
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 126;
	$fdata["strName"] = "transporter";
	$fdata["GoodName"] = "transporter";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","transporter"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "transporter"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "transporter";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=200";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["transporter"] = $fdata;
//	vehicle_no
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 127;
	$fdata["strName"] = "vehicle_no";
	$fdata["GoodName"] = "vehicle_no";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","vehicle_no"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "vehicle_no"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "vehicle_no";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=50";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["vehicle_no"] = $fdata;
//	state_code
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 128;
	$fdata["strName"] = "state_code";
	$fdata["GoodName"] = "state_code";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","state_code"); 
	$fdata["FieldType"] = 200;
	
		
		
		
				
		$fdata["bListPage"] = true; 
	
		$fdata["bAddPage"] = true; 
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
		$fdata["strField"] = "state_code"; 
	
		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "state_code";
	
		
		
				$fdata["FieldPermissions"] = true;
	
				$fdata["UploadFolder"] = "files";
		
//  Begin View Formats
	$fdata["ViewFormats"] = array();
	
	$vdata = array("ViewFormat" => "");
	
		
		
		
		
		
		
		
		
		
		
		
		$vdata["NeedEncode"] = true;
	
	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats 	
	$fdata["EditFormats"] = array();
	
	$edata = array("EditFormat" => "Text field");
	
			
	
	


		
		
		
		
			$edata["acceptFileTypes"] = ".+$";
	
		$edata["maxNumberOfFiles"] = 1;
	
		
		
		
		
			$edata["HTML5InuptType"] = "text";
	
		$edata["EditParams"] = "";
			$edata["EditParams"].= " maxlength=50";
	
		$edata["controlWidth"] = 200;
	
//	Begin validation
	$edata["validateAs"] = array();
	$edata["validateAs"]["basicValidate"] = array();
	$edata["validateAs"]["customMessages"] = array();
		
		
	//	End validation
	
		
				
		
	
		
	$fdata["EditFormats"]["edit"] = $edata;
//	End Edit Formats
	
	
	$fdata["isSeparate"] = false;
	
	
	
	
// the field's search options settings
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatatax_invoice["state_code"] = $fdata;

	
$tables_data["tax_invoice"]=&$tdatatax_invoice;
$field_labels["tax_invoice"] = &$fieldLabelstax_invoice;
$fieldToolTips["tax_invoice"] = &$fieldToolTipstax_invoice;
$page_titles["tax_invoice"] = &$pageTitlestax_invoice;

// -----------------start  prepare master-details data arrays ------------------------------//
// tables which are detail tables for current table (master)
$detailsTablesData["tax_invoice"] = array();
	
// tables which are master tables for current table (detail)
$masterTablesData["tax_invoice"] = array();


// -----------------end  prepare master-details data arrays ------------------------------//

require_once(getabspath("classes/sql.php"));










function createSqlQuery_tax_invoice()
{
$proto0=array();
$proto0["m_strHead"] = "SELECT";
$proto0["m_strFieldList"] = "id,  	party_name,  	party_address,  	invoice_no,  	invoice_date,  	dc_no,  	dc_date,  	order_no,  	order_date,  	tin_no,  	prod_1,  	prod_2,  	prod_3,  	prod_4,  	prod_5,  	prod_6,  	prod_7,  	prod_8,  	prod_1_qty,  	prod_2_qty,  	prod_3_qty,  	prod_4_qty,  	prod_5_qty,  	prod_6_qty,  	prod_7_qty,  	prod_8_qty,  	prod_1_unit,  	prod_2_unit,  	prod_3_unit,  	prod_4_unit,  	prod_5_unit,  	prod_6_unit,  	prod_7_unit,  	prod_8_unit,  	prod_1_rate,  	prod_2_rate,  	prod_3_rate,  	prod_4_rate,  	prod_5_rate,  	prod_6_rate,  	prod_7_rate,  	prod_8_rate,  	prod_1_total,  	prod_2_total,  	prod_3_total,  	prod_4_total,  	prod_5_total,  	prod_6_total,  	prod_7_total,  	prod_8_total,  	total,  	vat,  	vat_amt,  	grand_total,  	rupees_in_words,  	invoice_type,  	prod_1_cgst,  	prod_2_cgst,  	prod_3_cgst,  	prod_4_cgst,  	prod_5_cgst,  	prod_6_cgst,  	prod_7_cgst,  	prod_8_cgst,  	prod_1_sgst,  	prod_2_sgst,  	prod_3_sgst,  	prod_4_sgst,  	prod_5_sgst,  	prod_6_sgst,  	prod_7_sgst,  	prod_8_sgst,  	prod_1_igst,  	prod_2_igst,  	prod_3_igst,  	prod_4_igst,  	prod_5_igst,  	prod_6_igst,  	prod_7_igst,  	prod_8_igst,  	prod_1_hsn,  	prod_2_hsn,  	prod_3_hsn,  	prod_4_hsn,  	prod_5_hsn,  	prod_6_hsn,  	prod_7_hsn,  	prod_8_hsn,  	prod_1_cgst_amt,  	prod_2_cgst_amt,  	prod_3_cgst_amt,  	prod_4_cgst_amt,  	prod_5_cgst_amt,  	prod_6_cgst_amt,  	prod_7_cgst_amt,  	prod_8_cgst_amt,  	prod_1_sgst_amt,  	prod_2_sgst_amt,  	prod_3_sgst_amt,  	prod_4_sgst_amt,  	prod_5_sgst_amt,  	prod_6_sgst_amt,  	prod_7_sgst_amt,  	prod_8_sgst_amt,  	prod_1_igst_amt,  	prod_2_igst_amt,  	prod_3_igst_amt,  	prod_4_igst_amt,  	prod_5_igst_amt,  	prod_6_igst_amt,  	prod_7_igst_amt,  	prod_8_igst_amt,  	cgst_total,  	sgst_total,  	igst_total,  	prod_1_gtotal,  	prod_2_gtotal,  	prod_3_gtotal,  	prod_4_gtotal,  	prod_5_gtotal,  	prod_6_gtotal,  	prod_7_gtotal,  	prod_8_gtotal,  	grand_grand_total,  	total_gst,  	transporter,  	vehicle_no,  	state_code";
$proto0["m_strFrom"] = "FROM tax_invoice";
$proto0["m_strWhere"] = "";
$proto0["m_strOrderBy"] = "";
$proto0["m_strTail"] = "";
			$proto0["cipherer"] = null;
$proto1=array();
$proto1["m_sql"] = "";
$proto1["m_uniontype"] = "SQLL_UNKNOWN";
	$obj = new SQLNonParsed(array(
	"m_sql" => ""
));

$proto1["m_column"]=$obj;
$proto1["m_contained"] = array();
$proto1["m_strCase"] = "";
$proto1["m_havingmode"] = false;
$proto1["m_inBrackets"] = false;
$proto1["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto1);

$proto0["m_where"] = $obj;
$proto3=array();
$proto3["m_sql"] = "";
$proto3["m_uniontype"] = "SQLL_UNKNOWN";
	$obj = new SQLNonParsed(array(
	"m_sql" => ""
));

$proto3["m_column"]=$obj;
$proto3["m_contained"] = array();
$proto3["m_strCase"] = "";
$proto3["m_havingmode"] = false;
$proto3["m_inBrackets"] = false;
$proto3["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto3);

$proto0["m_having"] = $obj;
$proto0["m_fieldlist"] = array();
						$proto5=array();
			$obj = new SQLField(array(
	"m_strName" => "id",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto5["m_sql"] = "id";
$proto5["m_srcTableName"] = "tax_invoice";
$proto5["m_expr"]=$obj;
$proto5["m_alias"] = "";
$obj = new SQLFieldListItem($proto5);

$proto0["m_fieldlist"][]=$obj;
						$proto7=array();
			$obj = new SQLField(array(
	"m_strName" => "party_name",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto7["m_sql"] = "party_name";
$proto7["m_srcTableName"] = "tax_invoice";
$proto7["m_expr"]=$obj;
$proto7["m_alias"] = "";
$obj = new SQLFieldListItem($proto7);

$proto0["m_fieldlist"][]=$obj;
						$proto9=array();
			$obj = new SQLField(array(
	"m_strName" => "party_address",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto9["m_sql"] = "party_address";
$proto9["m_srcTableName"] = "tax_invoice";
$proto9["m_expr"]=$obj;
$proto9["m_alias"] = "";
$obj = new SQLFieldListItem($proto9);

$proto0["m_fieldlist"][]=$obj;
						$proto11=array();
			$obj = new SQLField(array(
	"m_strName" => "invoice_no",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto11["m_sql"] = "invoice_no";
$proto11["m_srcTableName"] = "tax_invoice";
$proto11["m_expr"]=$obj;
$proto11["m_alias"] = "";
$obj = new SQLFieldListItem($proto11);

$proto0["m_fieldlist"][]=$obj;
						$proto13=array();
			$obj = new SQLField(array(
	"m_strName" => "invoice_date",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto13["m_sql"] = "invoice_date";
$proto13["m_srcTableName"] = "tax_invoice";
$proto13["m_expr"]=$obj;
$proto13["m_alias"] = "";
$obj = new SQLFieldListItem($proto13);

$proto0["m_fieldlist"][]=$obj;
						$proto15=array();
			$obj = new SQLField(array(
	"m_strName" => "dc_no",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto15["m_sql"] = "dc_no";
$proto15["m_srcTableName"] = "tax_invoice";
$proto15["m_expr"]=$obj;
$proto15["m_alias"] = "";
$obj = new SQLFieldListItem($proto15);

$proto0["m_fieldlist"][]=$obj;
						$proto17=array();
			$obj = new SQLField(array(
	"m_strName" => "dc_date",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto17["m_sql"] = "dc_date";
$proto17["m_srcTableName"] = "tax_invoice";
$proto17["m_expr"]=$obj;
$proto17["m_alias"] = "";
$obj = new SQLFieldListItem($proto17);

$proto0["m_fieldlist"][]=$obj;
						$proto19=array();
			$obj = new SQLField(array(
	"m_strName" => "order_no",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto19["m_sql"] = "order_no";
$proto19["m_srcTableName"] = "tax_invoice";
$proto19["m_expr"]=$obj;
$proto19["m_alias"] = "";
$obj = new SQLFieldListItem($proto19);

$proto0["m_fieldlist"][]=$obj;
						$proto21=array();
			$obj = new SQLField(array(
	"m_strName" => "order_date",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto21["m_sql"] = "order_date";
$proto21["m_srcTableName"] = "tax_invoice";
$proto21["m_expr"]=$obj;
$proto21["m_alias"] = "";
$obj = new SQLFieldListItem($proto21);

$proto0["m_fieldlist"][]=$obj;
						$proto23=array();
			$obj = new SQLField(array(
	"m_strName" => "tin_no",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto23["m_sql"] = "tin_no";
$proto23["m_srcTableName"] = "tax_invoice";
$proto23["m_expr"]=$obj;
$proto23["m_alias"] = "";
$obj = new SQLFieldListItem($proto23);

$proto0["m_fieldlist"][]=$obj;
						$proto25=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_1",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto25["m_sql"] = "prod_1";
$proto25["m_srcTableName"] = "tax_invoice";
$proto25["m_expr"]=$obj;
$proto25["m_alias"] = "";
$obj = new SQLFieldListItem($proto25);

$proto0["m_fieldlist"][]=$obj;
						$proto27=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_2",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto27["m_sql"] = "prod_2";
$proto27["m_srcTableName"] = "tax_invoice";
$proto27["m_expr"]=$obj;
$proto27["m_alias"] = "";
$obj = new SQLFieldListItem($proto27);

$proto0["m_fieldlist"][]=$obj;
						$proto29=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_3",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto29["m_sql"] = "prod_3";
$proto29["m_srcTableName"] = "tax_invoice";
$proto29["m_expr"]=$obj;
$proto29["m_alias"] = "";
$obj = new SQLFieldListItem($proto29);

$proto0["m_fieldlist"][]=$obj;
						$proto31=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_4",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto31["m_sql"] = "prod_4";
$proto31["m_srcTableName"] = "tax_invoice";
$proto31["m_expr"]=$obj;
$proto31["m_alias"] = "";
$obj = new SQLFieldListItem($proto31);

$proto0["m_fieldlist"][]=$obj;
						$proto33=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_5",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto33["m_sql"] = "prod_5";
$proto33["m_srcTableName"] = "tax_invoice";
$proto33["m_expr"]=$obj;
$proto33["m_alias"] = "";
$obj = new SQLFieldListItem($proto33);

$proto0["m_fieldlist"][]=$obj;
						$proto35=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_6",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto35["m_sql"] = "prod_6";
$proto35["m_srcTableName"] = "tax_invoice";
$proto35["m_expr"]=$obj;
$proto35["m_alias"] = "";
$obj = new SQLFieldListItem($proto35);

$proto0["m_fieldlist"][]=$obj;
						$proto37=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_7",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto37["m_sql"] = "prod_7";
$proto37["m_srcTableName"] = "tax_invoice";
$proto37["m_expr"]=$obj;
$proto37["m_alias"] = "";
$obj = new SQLFieldListItem($proto37);

$proto0["m_fieldlist"][]=$obj;
						$proto39=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_8",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto39["m_sql"] = "prod_8";
$proto39["m_srcTableName"] = "tax_invoice";
$proto39["m_expr"]=$obj;
$proto39["m_alias"] = "";
$obj = new SQLFieldListItem($proto39);

$proto0["m_fieldlist"][]=$obj;
						$proto41=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_1_qty",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto41["m_sql"] = "prod_1_qty";
$proto41["m_srcTableName"] = "tax_invoice";
$proto41["m_expr"]=$obj;
$proto41["m_alias"] = "";
$obj = new SQLFieldListItem($proto41);

$proto0["m_fieldlist"][]=$obj;
						$proto43=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_2_qty",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto43["m_sql"] = "prod_2_qty";
$proto43["m_srcTableName"] = "tax_invoice";
$proto43["m_expr"]=$obj;
$proto43["m_alias"] = "";
$obj = new SQLFieldListItem($proto43);

$proto0["m_fieldlist"][]=$obj;
						$proto45=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_3_qty",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto45["m_sql"] = "prod_3_qty";
$proto45["m_srcTableName"] = "tax_invoice";
$proto45["m_expr"]=$obj;
$proto45["m_alias"] = "";
$obj = new SQLFieldListItem($proto45);

$proto0["m_fieldlist"][]=$obj;
						$proto47=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_4_qty",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto47["m_sql"] = "prod_4_qty";
$proto47["m_srcTableName"] = "tax_invoice";
$proto47["m_expr"]=$obj;
$proto47["m_alias"] = "";
$obj = new SQLFieldListItem($proto47);

$proto0["m_fieldlist"][]=$obj;
						$proto49=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_5_qty",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto49["m_sql"] = "prod_5_qty";
$proto49["m_srcTableName"] = "tax_invoice";
$proto49["m_expr"]=$obj;
$proto49["m_alias"] = "";
$obj = new SQLFieldListItem($proto49);

$proto0["m_fieldlist"][]=$obj;
						$proto51=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_6_qty",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto51["m_sql"] = "prod_6_qty";
$proto51["m_srcTableName"] = "tax_invoice";
$proto51["m_expr"]=$obj;
$proto51["m_alias"] = "";
$obj = new SQLFieldListItem($proto51);

$proto0["m_fieldlist"][]=$obj;
						$proto53=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_7_qty",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto53["m_sql"] = "prod_7_qty";
$proto53["m_srcTableName"] = "tax_invoice";
$proto53["m_expr"]=$obj;
$proto53["m_alias"] = "";
$obj = new SQLFieldListItem($proto53);

$proto0["m_fieldlist"][]=$obj;
						$proto55=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_8_qty",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto55["m_sql"] = "prod_8_qty";
$proto55["m_srcTableName"] = "tax_invoice";
$proto55["m_expr"]=$obj;
$proto55["m_alias"] = "";
$obj = new SQLFieldListItem($proto55);

$proto0["m_fieldlist"][]=$obj;
						$proto57=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_1_unit",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto57["m_sql"] = "prod_1_unit";
$proto57["m_srcTableName"] = "tax_invoice";
$proto57["m_expr"]=$obj;
$proto57["m_alias"] = "";
$obj = new SQLFieldListItem($proto57);

$proto0["m_fieldlist"][]=$obj;
						$proto59=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_2_unit",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto59["m_sql"] = "prod_2_unit";
$proto59["m_srcTableName"] = "tax_invoice";
$proto59["m_expr"]=$obj;
$proto59["m_alias"] = "";
$obj = new SQLFieldListItem($proto59);

$proto0["m_fieldlist"][]=$obj;
						$proto61=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_3_unit",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto61["m_sql"] = "prod_3_unit";
$proto61["m_srcTableName"] = "tax_invoice";
$proto61["m_expr"]=$obj;
$proto61["m_alias"] = "";
$obj = new SQLFieldListItem($proto61);

$proto0["m_fieldlist"][]=$obj;
						$proto63=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_4_unit",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto63["m_sql"] = "prod_4_unit";
$proto63["m_srcTableName"] = "tax_invoice";
$proto63["m_expr"]=$obj;
$proto63["m_alias"] = "";
$obj = new SQLFieldListItem($proto63);

$proto0["m_fieldlist"][]=$obj;
						$proto65=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_5_unit",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto65["m_sql"] = "prod_5_unit";
$proto65["m_srcTableName"] = "tax_invoice";
$proto65["m_expr"]=$obj;
$proto65["m_alias"] = "";
$obj = new SQLFieldListItem($proto65);

$proto0["m_fieldlist"][]=$obj;
						$proto67=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_6_unit",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto67["m_sql"] = "prod_6_unit";
$proto67["m_srcTableName"] = "tax_invoice";
$proto67["m_expr"]=$obj;
$proto67["m_alias"] = "";
$obj = new SQLFieldListItem($proto67);

$proto0["m_fieldlist"][]=$obj;
						$proto69=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_7_unit",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto69["m_sql"] = "prod_7_unit";
$proto69["m_srcTableName"] = "tax_invoice";
$proto69["m_expr"]=$obj;
$proto69["m_alias"] = "";
$obj = new SQLFieldListItem($proto69);

$proto0["m_fieldlist"][]=$obj;
						$proto71=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_8_unit",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto71["m_sql"] = "prod_8_unit";
$proto71["m_srcTableName"] = "tax_invoice";
$proto71["m_expr"]=$obj;
$proto71["m_alias"] = "";
$obj = new SQLFieldListItem($proto71);

$proto0["m_fieldlist"][]=$obj;
						$proto73=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_1_rate",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto73["m_sql"] = "prod_1_rate";
$proto73["m_srcTableName"] = "tax_invoice";
$proto73["m_expr"]=$obj;
$proto73["m_alias"] = "";
$obj = new SQLFieldListItem($proto73);

$proto0["m_fieldlist"][]=$obj;
						$proto75=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_2_rate",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto75["m_sql"] = "prod_2_rate";
$proto75["m_srcTableName"] = "tax_invoice";
$proto75["m_expr"]=$obj;
$proto75["m_alias"] = "";
$obj = new SQLFieldListItem($proto75);

$proto0["m_fieldlist"][]=$obj;
						$proto77=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_3_rate",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto77["m_sql"] = "prod_3_rate";
$proto77["m_srcTableName"] = "tax_invoice";
$proto77["m_expr"]=$obj;
$proto77["m_alias"] = "";
$obj = new SQLFieldListItem($proto77);

$proto0["m_fieldlist"][]=$obj;
						$proto79=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_4_rate",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto79["m_sql"] = "prod_4_rate";
$proto79["m_srcTableName"] = "tax_invoice";
$proto79["m_expr"]=$obj;
$proto79["m_alias"] = "";
$obj = new SQLFieldListItem($proto79);

$proto0["m_fieldlist"][]=$obj;
						$proto81=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_5_rate",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto81["m_sql"] = "prod_5_rate";
$proto81["m_srcTableName"] = "tax_invoice";
$proto81["m_expr"]=$obj;
$proto81["m_alias"] = "";
$obj = new SQLFieldListItem($proto81);

$proto0["m_fieldlist"][]=$obj;
						$proto83=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_6_rate",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto83["m_sql"] = "prod_6_rate";
$proto83["m_srcTableName"] = "tax_invoice";
$proto83["m_expr"]=$obj;
$proto83["m_alias"] = "";
$obj = new SQLFieldListItem($proto83);

$proto0["m_fieldlist"][]=$obj;
						$proto85=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_7_rate",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto85["m_sql"] = "prod_7_rate";
$proto85["m_srcTableName"] = "tax_invoice";
$proto85["m_expr"]=$obj;
$proto85["m_alias"] = "";
$obj = new SQLFieldListItem($proto85);

$proto0["m_fieldlist"][]=$obj;
						$proto87=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_8_rate",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto87["m_sql"] = "prod_8_rate";
$proto87["m_srcTableName"] = "tax_invoice";
$proto87["m_expr"]=$obj;
$proto87["m_alias"] = "";
$obj = new SQLFieldListItem($proto87);

$proto0["m_fieldlist"][]=$obj;
						$proto89=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_1_total",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto89["m_sql"] = "prod_1_total";
$proto89["m_srcTableName"] = "tax_invoice";
$proto89["m_expr"]=$obj;
$proto89["m_alias"] = "";
$obj = new SQLFieldListItem($proto89);

$proto0["m_fieldlist"][]=$obj;
						$proto91=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_2_total",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto91["m_sql"] = "prod_2_total";
$proto91["m_srcTableName"] = "tax_invoice";
$proto91["m_expr"]=$obj;
$proto91["m_alias"] = "";
$obj = new SQLFieldListItem($proto91);

$proto0["m_fieldlist"][]=$obj;
						$proto93=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_3_total",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto93["m_sql"] = "prod_3_total";
$proto93["m_srcTableName"] = "tax_invoice";
$proto93["m_expr"]=$obj;
$proto93["m_alias"] = "";
$obj = new SQLFieldListItem($proto93);

$proto0["m_fieldlist"][]=$obj;
						$proto95=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_4_total",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto95["m_sql"] = "prod_4_total";
$proto95["m_srcTableName"] = "tax_invoice";
$proto95["m_expr"]=$obj;
$proto95["m_alias"] = "";
$obj = new SQLFieldListItem($proto95);

$proto0["m_fieldlist"][]=$obj;
						$proto97=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_5_total",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto97["m_sql"] = "prod_5_total";
$proto97["m_srcTableName"] = "tax_invoice";
$proto97["m_expr"]=$obj;
$proto97["m_alias"] = "";
$obj = new SQLFieldListItem($proto97);

$proto0["m_fieldlist"][]=$obj;
						$proto99=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_6_total",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto99["m_sql"] = "prod_6_total";
$proto99["m_srcTableName"] = "tax_invoice";
$proto99["m_expr"]=$obj;
$proto99["m_alias"] = "";
$obj = new SQLFieldListItem($proto99);

$proto0["m_fieldlist"][]=$obj;
						$proto101=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_7_total",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto101["m_sql"] = "prod_7_total";
$proto101["m_srcTableName"] = "tax_invoice";
$proto101["m_expr"]=$obj;
$proto101["m_alias"] = "";
$obj = new SQLFieldListItem($proto101);

$proto0["m_fieldlist"][]=$obj;
						$proto103=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_8_total",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto103["m_sql"] = "prod_8_total";
$proto103["m_srcTableName"] = "tax_invoice";
$proto103["m_expr"]=$obj;
$proto103["m_alias"] = "";
$obj = new SQLFieldListItem($proto103);

$proto0["m_fieldlist"][]=$obj;
						$proto105=array();
			$obj = new SQLField(array(
	"m_strName" => "total",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto105["m_sql"] = "total";
$proto105["m_srcTableName"] = "tax_invoice";
$proto105["m_expr"]=$obj;
$proto105["m_alias"] = "";
$obj = new SQLFieldListItem($proto105);

$proto0["m_fieldlist"][]=$obj;
						$proto107=array();
			$obj = new SQLField(array(
	"m_strName" => "vat",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto107["m_sql"] = "vat";
$proto107["m_srcTableName"] = "tax_invoice";
$proto107["m_expr"]=$obj;
$proto107["m_alias"] = "";
$obj = new SQLFieldListItem($proto107);

$proto0["m_fieldlist"][]=$obj;
						$proto109=array();
			$obj = new SQLField(array(
	"m_strName" => "vat_amt",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto109["m_sql"] = "vat_amt";
$proto109["m_srcTableName"] = "tax_invoice";
$proto109["m_expr"]=$obj;
$proto109["m_alias"] = "";
$obj = new SQLFieldListItem($proto109);

$proto0["m_fieldlist"][]=$obj;
						$proto111=array();
			$obj = new SQLField(array(
	"m_strName" => "grand_total",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto111["m_sql"] = "grand_total";
$proto111["m_srcTableName"] = "tax_invoice";
$proto111["m_expr"]=$obj;
$proto111["m_alias"] = "";
$obj = new SQLFieldListItem($proto111);

$proto0["m_fieldlist"][]=$obj;
						$proto113=array();
			$obj = new SQLField(array(
	"m_strName" => "rupees_in_words",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto113["m_sql"] = "rupees_in_words";
$proto113["m_srcTableName"] = "tax_invoice";
$proto113["m_expr"]=$obj;
$proto113["m_alias"] = "";
$obj = new SQLFieldListItem($proto113);

$proto0["m_fieldlist"][]=$obj;
						$proto115=array();
			$obj = new SQLField(array(
	"m_strName" => "invoice_type",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto115["m_sql"] = "invoice_type";
$proto115["m_srcTableName"] = "tax_invoice";
$proto115["m_expr"]=$obj;
$proto115["m_alias"] = "";
$obj = new SQLFieldListItem($proto115);

$proto0["m_fieldlist"][]=$obj;
						$proto117=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_1_cgst",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto117["m_sql"] = "prod_1_cgst";
$proto117["m_srcTableName"] = "tax_invoice";
$proto117["m_expr"]=$obj;
$proto117["m_alias"] = "";
$obj = new SQLFieldListItem($proto117);

$proto0["m_fieldlist"][]=$obj;
						$proto119=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_2_cgst",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto119["m_sql"] = "prod_2_cgst";
$proto119["m_srcTableName"] = "tax_invoice";
$proto119["m_expr"]=$obj;
$proto119["m_alias"] = "";
$obj = new SQLFieldListItem($proto119);

$proto0["m_fieldlist"][]=$obj;
						$proto121=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_3_cgst",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto121["m_sql"] = "prod_3_cgst";
$proto121["m_srcTableName"] = "tax_invoice";
$proto121["m_expr"]=$obj;
$proto121["m_alias"] = "";
$obj = new SQLFieldListItem($proto121);

$proto0["m_fieldlist"][]=$obj;
						$proto123=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_4_cgst",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto123["m_sql"] = "prod_4_cgst";
$proto123["m_srcTableName"] = "tax_invoice";
$proto123["m_expr"]=$obj;
$proto123["m_alias"] = "";
$obj = new SQLFieldListItem($proto123);

$proto0["m_fieldlist"][]=$obj;
						$proto125=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_5_cgst",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto125["m_sql"] = "prod_5_cgst";
$proto125["m_srcTableName"] = "tax_invoice";
$proto125["m_expr"]=$obj;
$proto125["m_alias"] = "";
$obj = new SQLFieldListItem($proto125);

$proto0["m_fieldlist"][]=$obj;
						$proto127=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_6_cgst",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto127["m_sql"] = "prod_6_cgst";
$proto127["m_srcTableName"] = "tax_invoice";
$proto127["m_expr"]=$obj;
$proto127["m_alias"] = "";
$obj = new SQLFieldListItem($proto127);

$proto0["m_fieldlist"][]=$obj;
						$proto129=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_7_cgst",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto129["m_sql"] = "prod_7_cgst";
$proto129["m_srcTableName"] = "tax_invoice";
$proto129["m_expr"]=$obj;
$proto129["m_alias"] = "";
$obj = new SQLFieldListItem($proto129);

$proto0["m_fieldlist"][]=$obj;
						$proto131=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_8_cgst",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto131["m_sql"] = "prod_8_cgst";
$proto131["m_srcTableName"] = "tax_invoice";
$proto131["m_expr"]=$obj;
$proto131["m_alias"] = "";
$obj = new SQLFieldListItem($proto131);

$proto0["m_fieldlist"][]=$obj;
						$proto133=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_1_sgst",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto133["m_sql"] = "prod_1_sgst";
$proto133["m_srcTableName"] = "tax_invoice";
$proto133["m_expr"]=$obj;
$proto133["m_alias"] = "";
$obj = new SQLFieldListItem($proto133);

$proto0["m_fieldlist"][]=$obj;
						$proto135=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_2_sgst",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto135["m_sql"] = "prod_2_sgst";
$proto135["m_srcTableName"] = "tax_invoice";
$proto135["m_expr"]=$obj;
$proto135["m_alias"] = "";
$obj = new SQLFieldListItem($proto135);

$proto0["m_fieldlist"][]=$obj;
						$proto137=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_3_sgst",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto137["m_sql"] = "prod_3_sgst";
$proto137["m_srcTableName"] = "tax_invoice";
$proto137["m_expr"]=$obj;
$proto137["m_alias"] = "";
$obj = new SQLFieldListItem($proto137);

$proto0["m_fieldlist"][]=$obj;
						$proto139=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_4_sgst",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto139["m_sql"] = "prod_4_sgst";
$proto139["m_srcTableName"] = "tax_invoice";
$proto139["m_expr"]=$obj;
$proto139["m_alias"] = "";
$obj = new SQLFieldListItem($proto139);

$proto0["m_fieldlist"][]=$obj;
						$proto141=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_5_sgst",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto141["m_sql"] = "prod_5_sgst";
$proto141["m_srcTableName"] = "tax_invoice";
$proto141["m_expr"]=$obj;
$proto141["m_alias"] = "";
$obj = new SQLFieldListItem($proto141);

$proto0["m_fieldlist"][]=$obj;
						$proto143=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_6_sgst",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto143["m_sql"] = "prod_6_sgst";
$proto143["m_srcTableName"] = "tax_invoice";
$proto143["m_expr"]=$obj;
$proto143["m_alias"] = "";
$obj = new SQLFieldListItem($proto143);

$proto0["m_fieldlist"][]=$obj;
						$proto145=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_7_sgst",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto145["m_sql"] = "prod_7_sgst";
$proto145["m_srcTableName"] = "tax_invoice";
$proto145["m_expr"]=$obj;
$proto145["m_alias"] = "";
$obj = new SQLFieldListItem($proto145);

$proto0["m_fieldlist"][]=$obj;
						$proto147=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_8_sgst",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto147["m_sql"] = "prod_8_sgst";
$proto147["m_srcTableName"] = "tax_invoice";
$proto147["m_expr"]=$obj;
$proto147["m_alias"] = "";
$obj = new SQLFieldListItem($proto147);

$proto0["m_fieldlist"][]=$obj;
						$proto149=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_1_igst",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto149["m_sql"] = "prod_1_igst";
$proto149["m_srcTableName"] = "tax_invoice";
$proto149["m_expr"]=$obj;
$proto149["m_alias"] = "";
$obj = new SQLFieldListItem($proto149);

$proto0["m_fieldlist"][]=$obj;
						$proto151=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_2_igst",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto151["m_sql"] = "prod_2_igst";
$proto151["m_srcTableName"] = "tax_invoice";
$proto151["m_expr"]=$obj;
$proto151["m_alias"] = "";
$obj = new SQLFieldListItem($proto151);

$proto0["m_fieldlist"][]=$obj;
						$proto153=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_3_igst",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto153["m_sql"] = "prod_3_igst";
$proto153["m_srcTableName"] = "tax_invoice";
$proto153["m_expr"]=$obj;
$proto153["m_alias"] = "";
$obj = new SQLFieldListItem($proto153);

$proto0["m_fieldlist"][]=$obj;
						$proto155=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_4_igst",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto155["m_sql"] = "prod_4_igst";
$proto155["m_srcTableName"] = "tax_invoice";
$proto155["m_expr"]=$obj;
$proto155["m_alias"] = "";
$obj = new SQLFieldListItem($proto155);

$proto0["m_fieldlist"][]=$obj;
						$proto157=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_5_igst",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto157["m_sql"] = "prod_5_igst";
$proto157["m_srcTableName"] = "tax_invoice";
$proto157["m_expr"]=$obj;
$proto157["m_alias"] = "";
$obj = new SQLFieldListItem($proto157);

$proto0["m_fieldlist"][]=$obj;
						$proto159=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_6_igst",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto159["m_sql"] = "prod_6_igst";
$proto159["m_srcTableName"] = "tax_invoice";
$proto159["m_expr"]=$obj;
$proto159["m_alias"] = "";
$obj = new SQLFieldListItem($proto159);

$proto0["m_fieldlist"][]=$obj;
						$proto161=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_7_igst",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto161["m_sql"] = "prod_7_igst";
$proto161["m_srcTableName"] = "tax_invoice";
$proto161["m_expr"]=$obj;
$proto161["m_alias"] = "";
$obj = new SQLFieldListItem($proto161);

$proto0["m_fieldlist"][]=$obj;
						$proto163=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_8_igst",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto163["m_sql"] = "prod_8_igst";
$proto163["m_srcTableName"] = "tax_invoice";
$proto163["m_expr"]=$obj;
$proto163["m_alias"] = "";
$obj = new SQLFieldListItem($proto163);

$proto0["m_fieldlist"][]=$obj;
						$proto165=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_1_hsn",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto165["m_sql"] = "prod_1_hsn";
$proto165["m_srcTableName"] = "tax_invoice";
$proto165["m_expr"]=$obj;
$proto165["m_alias"] = "";
$obj = new SQLFieldListItem($proto165);

$proto0["m_fieldlist"][]=$obj;
						$proto167=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_2_hsn",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto167["m_sql"] = "prod_2_hsn";
$proto167["m_srcTableName"] = "tax_invoice";
$proto167["m_expr"]=$obj;
$proto167["m_alias"] = "";
$obj = new SQLFieldListItem($proto167);

$proto0["m_fieldlist"][]=$obj;
						$proto169=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_3_hsn",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto169["m_sql"] = "prod_3_hsn";
$proto169["m_srcTableName"] = "tax_invoice";
$proto169["m_expr"]=$obj;
$proto169["m_alias"] = "";
$obj = new SQLFieldListItem($proto169);

$proto0["m_fieldlist"][]=$obj;
						$proto171=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_4_hsn",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto171["m_sql"] = "prod_4_hsn";
$proto171["m_srcTableName"] = "tax_invoice";
$proto171["m_expr"]=$obj;
$proto171["m_alias"] = "";
$obj = new SQLFieldListItem($proto171);

$proto0["m_fieldlist"][]=$obj;
						$proto173=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_5_hsn",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto173["m_sql"] = "prod_5_hsn";
$proto173["m_srcTableName"] = "tax_invoice";
$proto173["m_expr"]=$obj;
$proto173["m_alias"] = "";
$obj = new SQLFieldListItem($proto173);

$proto0["m_fieldlist"][]=$obj;
						$proto175=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_6_hsn",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto175["m_sql"] = "prod_6_hsn";
$proto175["m_srcTableName"] = "tax_invoice";
$proto175["m_expr"]=$obj;
$proto175["m_alias"] = "";
$obj = new SQLFieldListItem($proto175);

$proto0["m_fieldlist"][]=$obj;
						$proto177=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_7_hsn",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto177["m_sql"] = "prod_7_hsn";
$proto177["m_srcTableName"] = "tax_invoice";
$proto177["m_expr"]=$obj;
$proto177["m_alias"] = "";
$obj = new SQLFieldListItem($proto177);

$proto0["m_fieldlist"][]=$obj;
						$proto179=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_8_hsn",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto179["m_sql"] = "prod_8_hsn";
$proto179["m_srcTableName"] = "tax_invoice";
$proto179["m_expr"]=$obj;
$proto179["m_alias"] = "";
$obj = new SQLFieldListItem($proto179);

$proto0["m_fieldlist"][]=$obj;
						$proto181=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_1_cgst_amt",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto181["m_sql"] = "prod_1_cgst_amt";
$proto181["m_srcTableName"] = "tax_invoice";
$proto181["m_expr"]=$obj;
$proto181["m_alias"] = "";
$obj = new SQLFieldListItem($proto181);

$proto0["m_fieldlist"][]=$obj;
						$proto183=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_2_cgst_amt",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto183["m_sql"] = "prod_2_cgst_amt";
$proto183["m_srcTableName"] = "tax_invoice";
$proto183["m_expr"]=$obj;
$proto183["m_alias"] = "";
$obj = new SQLFieldListItem($proto183);

$proto0["m_fieldlist"][]=$obj;
						$proto185=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_3_cgst_amt",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto185["m_sql"] = "prod_3_cgst_amt";
$proto185["m_srcTableName"] = "tax_invoice";
$proto185["m_expr"]=$obj;
$proto185["m_alias"] = "";
$obj = new SQLFieldListItem($proto185);

$proto0["m_fieldlist"][]=$obj;
						$proto187=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_4_cgst_amt",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto187["m_sql"] = "prod_4_cgst_amt";
$proto187["m_srcTableName"] = "tax_invoice";
$proto187["m_expr"]=$obj;
$proto187["m_alias"] = "";
$obj = new SQLFieldListItem($proto187);

$proto0["m_fieldlist"][]=$obj;
						$proto189=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_5_cgst_amt",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto189["m_sql"] = "prod_5_cgst_amt";
$proto189["m_srcTableName"] = "tax_invoice";
$proto189["m_expr"]=$obj;
$proto189["m_alias"] = "";
$obj = new SQLFieldListItem($proto189);

$proto0["m_fieldlist"][]=$obj;
						$proto191=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_6_cgst_amt",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto191["m_sql"] = "prod_6_cgst_amt";
$proto191["m_srcTableName"] = "tax_invoice";
$proto191["m_expr"]=$obj;
$proto191["m_alias"] = "";
$obj = new SQLFieldListItem($proto191);

$proto0["m_fieldlist"][]=$obj;
						$proto193=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_7_cgst_amt",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto193["m_sql"] = "prod_7_cgst_amt";
$proto193["m_srcTableName"] = "tax_invoice";
$proto193["m_expr"]=$obj;
$proto193["m_alias"] = "";
$obj = new SQLFieldListItem($proto193);

$proto0["m_fieldlist"][]=$obj;
						$proto195=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_8_cgst_amt",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto195["m_sql"] = "prod_8_cgst_amt";
$proto195["m_srcTableName"] = "tax_invoice";
$proto195["m_expr"]=$obj;
$proto195["m_alias"] = "";
$obj = new SQLFieldListItem($proto195);

$proto0["m_fieldlist"][]=$obj;
						$proto197=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_1_sgst_amt",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto197["m_sql"] = "prod_1_sgst_amt";
$proto197["m_srcTableName"] = "tax_invoice";
$proto197["m_expr"]=$obj;
$proto197["m_alias"] = "";
$obj = new SQLFieldListItem($proto197);

$proto0["m_fieldlist"][]=$obj;
						$proto199=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_2_sgst_amt",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto199["m_sql"] = "prod_2_sgst_amt";
$proto199["m_srcTableName"] = "tax_invoice";
$proto199["m_expr"]=$obj;
$proto199["m_alias"] = "";
$obj = new SQLFieldListItem($proto199);

$proto0["m_fieldlist"][]=$obj;
						$proto201=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_3_sgst_amt",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto201["m_sql"] = "prod_3_sgst_amt";
$proto201["m_srcTableName"] = "tax_invoice";
$proto201["m_expr"]=$obj;
$proto201["m_alias"] = "";
$obj = new SQLFieldListItem($proto201);

$proto0["m_fieldlist"][]=$obj;
						$proto203=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_4_sgst_amt",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto203["m_sql"] = "prod_4_sgst_amt";
$proto203["m_srcTableName"] = "tax_invoice";
$proto203["m_expr"]=$obj;
$proto203["m_alias"] = "";
$obj = new SQLFieldListItem($proto203);

$proto0["m_fieldlist"][]=$obj;
						$proto205=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_5_sgst_amt",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto205["m_sql"] = "prod_5_sgst_amt";
$proto205["m_srcTableName"] = "tax_invoice";
$proto205["m_expr"]=$obj;
$proto205["m_alias"] = "";
$obj = new SQLFieldListItem($proto205);

$proto0["m_fieldlist"][]=$obj;
						$proto207=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_6_sgst_amt",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto207["m_sql"] = "prod_6_sgst_amt";
$proto207["m_srcTableName"] = "tax_invoice";
$proto207["m_expr"]=$obj;
$proto207["m_alias"] = "";
$obj = new SQLFieldListItem($proto207);

$proto0["m_fieldlist"][]=$obj;
						$proto209=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_7_sgst_amt",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto209["m_sql"] = "prod_7_sgst_amt";
$proto209["m_srcTableName"] = "tax_invoice";
$proto209["m_expr"]=$obj;
$proto209["m_alias"] = "";
$obj = new SQLFieldListItem($proto209);

$proto0["m_fieldlist"][]=$obj;
						$proto211=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_8_sgst_amt",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto211["m_sql"] = "prod_8_sgst_amt";
$proto211["m_srcTableName"] = "tax_invoice";
$proto211["m_expr"]=$obj;
$proto211["m_alias"] = "";
$obj = new SQLFieldListItem($proto211);

$proto0["m_fieldlist"][]=$obj;
						$proto213=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_1_igst_amt",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto213["m_sql"] = "prod_1_igst_amt";
$proto213["m_srcTableName"] = "tax_invoice";
$proto213["m_expr"]=$obj;
$proto213["m_alias"] = "";
$obj = new SQLFieldListItem($proto213);

$proto0["m_fieldlist"][]=$obj;
						$proto215=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_2_igst_amt",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto215["m_sql"] = "prod_2_igst_amt";
$proto215["m_srcTableName"] = "tax_invoice";
$proto215["m_expr"]=$obj;
$proto215["m_alias"] = "";
$obj = new SQLFieldListItem($proto215);

$proto0["m_fieldlist"][]=$obj;
						$proto217=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_3_igst_amt",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto217["m_sql"] = "prod_3_igst_amt";
$proto217["m_srcTableName"] = "tax_invoice";
$proto217["m_expr"]=$obj;
$proto217["m_alias"] = "";
$obj = new SQLFieldListItem($proto217);

$proto0["m_fieldlist"][]=$obj;
						$proto219=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_4_igst_amt",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto219["m_sql"] = "prod_4_igst_amt";
$proto219["m_srcTableName"] = "tax_invoice";
$proto219["m_expr"]=$obj;
$proto219["m_alias"] = "";
$obj = new SQLFieldListItem($proto219);

$proto0["m_fieldlist"][]=$obj;
						$proto221=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_5_igst_amt",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto221["m_sql"] = "prod_5_igst_amt";
$proto221["m_srcTableName"] = "tax_invoice";
$proto221["m_expr"]=$obj;
$proto221["m_alias"] = "";
$obj = new SQLFieldListItem($proto221);

$proto0["m_fieldlist"][]=$obj;
						$proto223=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_6_igst_amt",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto223["m_sql"] = "prod_6_igst_amt";
$proto223["m_srcTableName"] = "tax_invoice";
$proto223["m_expr"]=$obj;
$proto223["m_alias"] = "";
$obj = new SQLFieldListItem($proto223);

$proto0["m_fieldlist"][]=$obj;
						$proto225=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_7_igst_amt",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto225["m_sql"] = "prod_7_igst_amt";
$proto225["m_srcTableName"] = "tax_invoice";
$proto225["m_expr"]=$obj;
$proto225["m_alias"] = "";
$obj = new SQLFieldListItem($proto225);

$proto0["m_fieldlist"][]=$obj;
						$proto227=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_8_igst_amt",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto227["m_sql"] = "prod_8_igst_amt";
$proto227["m_srcTableName"] = "tax_invoice";
$proto227["m_expr"]=$obj;
$proto227["m_alias"] = "";
$obj = new SQLFieldListItem($proto227);

$proto0["m_fieldlist"][]=$obj;
						$proto229=array();
			$obj = new SQLField(array(
	"m_strName" => "cgst_total",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto229["m_sql"] = "cgst_total";
$proto229["m_srcTableName"] = "tax_invoice";
$proto229["m_expr"]=$obj;
$proto229["m_alias"] = "";
$obj = new SQLFieldListItem($proto229);

$proto0["m_fieldlist"][]=$obj;
						$proto231=array();
			$obj = new SQLField(array(
	"m_strName" => "sgst_total",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto231["m_sql"] = "sgst_total";
$proto231["m_srcTableName"] = "tax_invoice";
$proto231["m_expr"]=$obj;
$proto231["m_alias"] = "";
$obj = new SQLFieldListItem($proto231);

$proto0["m_fieldlist"][]=$obj;
						$proto233=array();
			$obj = new SQLField(array(
	"m_strName" => "igst_total",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto233["m_sql"] = "igst_total";
$proto233["m_srcTableName"] = "tax_invoice";
$proto233["m_expr"]=$obj;
$proto233["m_alias"] = "";
$obj = new SQLFieldListItem($proto233);

$proto0["m_fieldlist"][]=$obj;
						$proto235=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_1_gtotal",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto235["m_sql"] = "prod_1_gtotal";
$proto235["m_srcTableName"] = "tax_invoice";
$proto235["m_expr"]=$obj;
$proto235["m_alias"] = "";
$obj = new SQLFieldListItem($proto235);

$proto0["m_fieldlist"][]=$obj;
						$proto237=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_2_gtotal",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto237["m_sql"] = "prod_2_gtotal";
$proto237["m_srcTableName"] = "tax_invoice";
$proto237["m_expr"]=$obj;
$proto237["m_alias"] = "";
$obj = new SQLFieldListItem($proto237);

$proto0["m_fieldlist"][]=$obj;
						$proto239=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_3_gtotal",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto239["m_sql"] = "prod_3_gtotal";
$proto239["m_srcTableName"] = "tax_invoice";
$proto239["m_expr"]=$obj;
$proto239["m_alias"] = "";
$obj = new SQLFieldListItem($proto239);

$proto0["m_fieldlist"][]=$obj;
						$proto241=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_4_gtotal",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto241["m_sql"] = "prod_4_gtotal";
$proto241["m_srcTableName"] = "tax_invoice";
$proto241["m_expr"]=$obj;
$proto241["m_alias"] = "";
$obj = new SQLFieldListItem($proto241);

$proto0["m_fieldlist"][]=$obj;
						$proto243=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_5_gtotal",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto243["m_sql"] = "prod_5_gtotal";
$proto243["m_srcTableName"] = "tax_invoice";
$proto243["m_expr"]=$obj;
$proto243["m_alias"] = "";
$obj = new SQLFieldListItem($proto243);

$proto0["m_fieldlist"][]=$obj;
						$proto245=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_6_gtotal",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto245["m_sql"] = "prod_6_gtotal";
$proto245["m_srcTableName"] = "tax_invoice";
$proto245["m_expr"]=$obj;
$proto245["m_alias"] = "";
$obj = new SQLFieldListItem($proto245);

$proto0["m_fieldlist"][]=$obj;
						$proto247=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_7_gtotal",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto247["m_sql"] = "prod_7_gtotal";
$proto247["m_srcTableName"] = "tax_invoice";
$proto247["m_expr"]=$obj;
$proto247["m_alias"] = "";
$obj = new SQLFieldListItem($proto247);

$proto0["m_fieldlist"][]=$obj;
						$proto249=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_8_gtotal",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto249["m_sql"] = "prod_8_gtotal";
$proto249["m_srcTableName"] = "tax_invoice";
$proto249["m_expr"]=$obj;
$proto249["m_alias"] = "";
$obj = new SQLFieldListItem($proto249);

$proto0["m_fieldlist"][]=$obj;
						$proto251=array();
			$obj = new SQLField(array(
	"m_strName" => "grand_grand_total",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto251["m_sql"] = "grand_grand_total";
$proto251["m_srcTableName"] = "tax_invoice";
$proto251["m_expr"]=$obj;
$proto251["m_alias"] = "";
$obj = new SQLFieldListItem($proto251);

$proto0["m_fieldlist"][]=$obj;
						$proto253=array();
			$obj = new SQLField(array(
	"m_strName" => "total_gst",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto253["m_sql"] = "total_gst";
$proto253["m_srcTableName"] = "tax_invoice";
$proto253["m_expr"]=$obj;
$proto253["m_alias"] = "";
$obj = new SQLFieldListItem($proto253);

$proto0["m_fieldlist"][]=$obj;
						$proto255=array();
			$obj = new SQLField(array(
	"m_strName" => "transporter",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto255["m_sql"] = "transporter";
$proto255["m_srcTableName"] = "tax_invoice";
$proto255["m_expr"]=$obj;
$proto255["m_alias"] = "";
$obj = new SQLFieldListItem($proto255);

$proto0["m_fieldlist"][]=$obj;
						$proto257=array();
			$obj = new SQLField(array(
	"m_strName" => "vehicle_no",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto257["m_sql"] = "vehicle_no";
$proto257["m_srcTableName"] = "tax_invoice";
$proto257["m_expr"]=$obj;
$proto257["m_alias"] = "";
$obj = new SQLFieldListItem($proto257);

$proto0["m_fieldlist"][]=$obj;
						$proto259=array();
			$obj = new SQLField(array(
	"m_strName" => "state_code",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto259["m_sql"] = "state_code";
$proto259["m_srcTableName"] = "tax_invoice";
$proto259["m_expr"]=$obj;
$proto259["m_alias"] = "";
$obj = new SQLFieldListItem($proto259);

$proto0["m_fieldlist"][]=$obj;
$proto0["m_fromlist"] = array();
												$proto261=array();
$proto261["m_link"] = "SQLL_MAIN";
			$proto262=array();
$proto262["m_strName"] = "tax_invoice";
$proto262["m_srcTableName"] = "tax_invoice";
$proto262["m_columns"] = array();
$proto262["m_columns"][] = "id";
$proto262["m_columns"][] = "party_name";
$proto262["m_columns"][] = "party_address";
$proto262["m_columns"][] = "invoice_no";
$proto262["m_columns"][] = "invoice_date";
$proto262["m_columns"][] = "dc_no";
$proto262["m_columns"][] = "dc_date";
$proto262["m_columns"][] = "order_no";
$proto262["m_columns"][] = "order_date";
$proto262["m_columns"][] = "tin_no";
$proto262["m_columns"][] = "prod_1";
$proto262["m_columns"][] = "prod_2";
$proto262["m_columns"][] = "prod_3";
$proto262["m_columns"][] = "prod_4";
$proto262["m_columns"][] = "prod_5";
$proto262["m_columns"][] = "prod_6";
$proto262["m_columns"][] = "prod_7";
$proto262["m_columns"][] = "prod_8";
$proto262["m_columns"][] = "prod_1_qty";
$proto262["m_columns"][] = "prod_2_qty";
$proto262["m_columns"][] = "prod_3_qty";
$proto262["m_columns"][] = "prod_4_qty";
$proto262["m_columns"][] = "prod_5_qty";
$proto262["m_columns"][] = "prod_6_qty";
$proto262["m_columns"][] = "prod_7_qty";
$proto262["m_columns"][] = "prod_8_qty";
$proto262["m_columns"][] = "prod_1_unit";
$proto262["m_columns"][] = "prod_2_unit";
$proto262["m_columns"][] = "prod_3_unit";
$proto262["m_columns"][] = "prod_4_unit";
$proto262["m_columns"][] = "prod_5_unit";
$proto262["m_columns"][] = "prod_6_unit";
$proto262["m_columns"][] = "prod_7_unit";
$proto262["m_columns"][] = "prod_8_unit";
$proto262["m_columns"][] = "prod_1_rate";
$proto262["m_columns"][] = "prod_2_rate";
$proto262["m_columns"][] = "prod_3_rate";
$proto262["m_columns"][] = "prod_4_rate";
$proto262["m_columns"][] = "prod_5_rate";
$proto262["m_columns"][] = "prod_6_rate";
$proto262["m_columns"][] = "prod_7_rate";
$proto262["m_columns"][] = "prod_8_rate";
$proto262["m_columns"][] = "prod_1_total";
$proto262["m_columns"][] = "prod_2_total";
$proto262["m_columns"][] = "prod_3_total";
$proto262["m_columns"][] = "prod_4_total";
$proto262["m_columns"][] = "prod_5_total";
$proto262["m_columns"][] = "prod_6_total";
$proto262["m_columns"][] = "prod_7_total";
$proto262["m_columns"][] = "prod_8_total";
$proto262["m_columns"][] = "total";
$proto262["m_columns"][] = "vat";
$proto262["m_columns"][] = "vat_amt";
$proto262["m_columns"][] = "grand_total";
$proto262["m_columns"][] = "rupees_in_words";
$proto262["m_columns"][] = "invoice_type";
$proto262["m_columns"][] = "prod_1_cgst";
$proto262["m_columns"][] = "prod_2_cgst";
$proto262["m_columns"][] = "prod_3_cgst";
$proto262["m_columns"][] = "prod_4_cgst";
$proto262["m_columns"][] = "prod_5_cgst";
$proto262["m_columns"][] = "prod_6_cgst";
$proto262["m_columns"][] = "prod_7_cgst";
$proto262["m_columns"][] = "prod_8_cgst";
$proto262["m_columns"][] = "prod_1_sgst";
$proto262["m_columns"][] = "prod_2_sgst";
$proto262["m_columns"][] = "prod_3_sgst";
$proto262["m_columns"][] = "prod_4_sgst";
$proto262["m_columns"][] = "prod_5_sgst";
$proto262["m_columns"][] = "prod_6_sgst";
$proto262["m_columns"][] = "prod_7_sgst";
$proto262["m_columns"][] = "prod_8_sgst";
$proto262["m_columns"][] = "prod_1_igst";
$proto262["m_columns"][] = "prod_2_igst";
$proto262["m_columns"][] = "prod_3_igst";
$proto262["m_columns"][] = "prod_4_igst";
$proto262["m_columns"][] = "prod_5_igst";
$proto262["m_columns"][] = "prod_6_igst";
$proto262["m_columns"][] = "prod_7_igst";
$proto262["m_columns"][] = "prod_8_igst";
$proto262["m_columns"][] = "prod_1_hsn";
$proto262["m_columns"][] = "prod_2_hsn";
$proto262["m_columns"][] = "prod_3_hsn";
$proto262["m_columns"][] = "prod_4_hsn";
$proto262["m_columns"][] = "prod_5_hsn";
$proto262["m_columns"][] = "prod_6_hsn";
$proto262["m_columns"][] = "prod_7_hsn";
$proto262["m_columns"][] = "prod_8_hsn";
$proto262["m_columns"][] = "prod_1_cgst_amt";
$proto262["m_columns"][] = "prod_2_cgst_amt";
$proto262["m_columns"][] = "prod_3_cgst_amt";
$proto262["m_columns"][] = "prod_4_cgst_amt";
$proto262["m_columns"][] = "prod_5_cgst_amt";
$proto262["m_columns"][] = "prod_6_cgst_amt";
$proto262["m_columns"][] = "prod_7_cgst_amt";
$proto262["m_columns"][] = "prod_8_cgst_amt";
$proto262["m_columns"][] = "prod_1_sgst_amt";
$proto262["m_columns"][] = "prod_2_sgst_amt";
$proto262["m_columns"][] = "prod_3_sgst_amt";
$proto262["m_columns"][] = "prod_4_sgst_amt";
$proto262["m_columns"][] = "prod_5_sgst_amt";
$proto262["m_columns"][] = "prod_6_sgst_amt";
$proto262["m_columns"][] = "prod_7_sgst_amt";
$proto262["m_columns"][] = "prod_8_sgst_amt";
$proto262["m_columns"][] = "prod_1_igst_amt";
$proto262["m_columns"][] = "prod_2_igst_amt";
$proto262["m_columns"][] = "prod_3_igst_amt";
$proto262["m_columns"][] = "prod_4_igst_amt";
$proto262["m_columns"][] = "prod_5_igst_amt";
$proto262["m_columns"][] = "prod_6_igst_amt";
$proto262["m_columns"][] = "prod_7_igst_amt";
$proto262["m_columns"][] = "prod_8_igst_amt";
$proto262["m_columns"][] = "cgst_total";
$proto262["m_columns"][] = "sgst_total";
$proto262["m_columns"][] = "igst_total";
$proto262["m_columns"][] = "prod_1_gtotal";
$proto262["m_columns"][] = "prod_2_gtotal";
$proto262["m_columns"][] = "prod_3_gtotal";
$proto262["m_columns"][] = "prod_4_gtotal";
$proto262["m_columns"][] = "prod_5_gtotal";
$proto262["m_columns"][] = "prod_6_gtotal";
$proto262["m_columns"][] = "prod_7_gtotal";
$proto262["m_columns"][] = "prod_8_gtotal";
$proto262["m_columns"][] = "grand_grand_total";
$proto262["m_columns"][] = "total_gst";
$proto262["m_columns"][] = "transporter";
$proto262["m_columns"][] = "vehicle_no";
$proto262["m_columns"][] = "state_code";
$obj = new SQLTable($proto262);

$proto261["m_table"] = $obj;
$proto261["m_sql"] = "tax_invoice";
$proto261["m_alias"] = "";
$proto261["m_srcTableName"] = "tax_invoice";
$proto263=array();
$proto263["m_sql"] = "";
$proto263["m_uniontype"] = "SQLL_UNKNOWN";
	$obj = new SQLNonParsed(array(
	"m_sql" => ""
));

$proto263["m_column"]=$obj;
$proto263["m_contained"] = array();
$proto263["m_strCase"] = "";
$proto263["m_havingmode"] = false;
$proto263["m_inBrackets"] = false;
$proto263["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto263);

$proto261["m_joinon"] = $obj;
$obj = new SQLFromListItem($proto261);

$proto0["m_fromlist"][]=$obj;
$proto0["m_groupby"] = array();
$proto0["m_orderby"] = array();
$proto0["m_srcTableName"]="tax_invoice";		
$obj = new SQLQuery($proto0);

	return $obj;
}
$queryData_tax_invoice = createSqlQuery_tax_invoice();


	
																																																																																																																																
	
$tdatatax_invoice[".sqlquery"] = $queryData_tax_invoice;

$tableEvents["tax_invoice"] = new eventsBase;
$tdatatax_invoice[".hasEvents"] = false;

?>