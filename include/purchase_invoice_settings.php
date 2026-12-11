<?php
require_once(getabspath("classes/cipherer.php"));




$tdatapurchase_invoice = array();
	$tdatapurchase_invoice[".truncateText"] = true;
	$tdatapurchase_invoice[".NumberOfChars"] = 80;
	$tdatapurchase_invoice[".ShortName"] = "purchase_invoice";
	$tdatapurchase_invoice[".OwnerID"] = "";
	$tdatapurchase_invoice[".OriginalTable"] = "purchase_invoice";

//	field labels
$fieldLabelspurchase_invoice = array();
$fieldToolTipspurchase_invoice = array();
$pageTitlespurchase_invoice = array();
$placeHolderspurchase_invoice = array();

if(mlang_getcurrentlang()=="English")
{
	$fieldLabelspurchase_invoice["English"] = array();
	$fieldToolTipspurchase_invoice["English"] = array();
	$placeHolderspurchase_invoice["English"] = array();
	$pageTitlespurchase_invoice["English"] = array();
	$fieldLabelspurchase_invoice["English"]["id"] = "Id";
	$fieldToolTipspurchase_invoice["English"]["id"] = "";
	$placeHolderspurchase_invoice["English"]["id"] = "";
	$fieldLabelspurchase_invoice["English"]["seller"] = "Seller";
	$fieldToolTipspurchase_invoice["English"]["seller"] = "";
	$placeHolderspurchase_invoice["English"]["seller"] = "";
	$fieldLabelspurchase_invoice["English"]["po_date"] = "Po Date";
	$fieldToolTipspurchase_invoice["English"]["po_date"] = "";
	$placeHolderspurchase_invoice["English"]["po_date"] = "";
	$fieldLabelspurchase_invoice["English"]["po_no"] = "Po No";
	$fieldToolTipspurchase_invoice["English"]["po_no"] = "";
	$placeHolderspurchase_invoice["English"]["po_no"] = "";
	$fieldLabelspurchase_invoice["English"]["shipping_address"] = "Shipping Address";
	$fieldToolTipspurchase_invoice["English"]["shipping_address"] = "";
	$placeHolderspurchase_invoice["English"]["shipping_address"] = "";
	$fieldLabelspurchase_invoice["English"]["s1"] = "S1";
	$fieldToolTipspurchase_invoice["English"]["s1"] = "";
	$placeHolderspurchase_invoice["English"]["s1"] = "";
	$fieldLabelspurchase_invoice["English"]["s2"] = "S2";
	$fieldToolTipspurchase_invoice["English"]["s2"] = "";
	$placeHolderspurchase_invoice["English"]["s2"] = "";
	$fieldLabelspurchase_invoice["English"]["s3"] = "S3";
	$fieldToolTipspurchase_invoice["English"]["s3"] = "";
	$placeHolderspurchase_invoice["English"]["s3"] = "";
	$fieldLabelspurchase_invoice["English"]["s4"] = "S4";
	$fieldToolTipspurchase_invoice["English"]["s4"] = "";
	$placeHolderspurchase_invoice["English"]["s4"] = "";
	$fieldLabelspurchase_invoice["English"]["s5"] = "S5";
	$fieldToolTipspurchase_invoice["English"]["s5"] = "";
	$placeHolderspurchase_invoice["English"]["s5"] = "";
	$fieldLabelspurchase_invoice["English"]["s6"] = "S6";
	$fieldToolTipspurchase_invoice["English"]["s6"] = "";
	$placeHolderspurchase_invoice["English"]["s6"] = "";
	$fieldLabelspurchase_invoice["English"]["s7"] = "S7";
	$fieldToolTipspurchase_invoice["English"]["s7"] = "";
	$placeHolderspurchase_invoice["English"]["s7"] = "";
	$fieldLabelspurchase_invoice["English"]["s8"] = "S8";
	$fieldToolTipspurchase_invoice["English"]["s8"] = "";
	$placeHolderspurchase_invoice["English"]["s8"] = "";
	$fieldLabelspurchase_invoice["English"]["prod_1"] = "Prod 1";
	$fieldToolTipspurchase_invoice["English"]["prod_1"] = "";
	$placeHolderspurchase_invoice["English"]["prod_1"] = "";
	$fieldLabelspurchase_invoice["English"]["prod_2"] = "Prod 2";
	$fieldToolTipspurchase_invoice["English"]["prod_2"] = "";
	$placeHolderspurchase_invoice["English"]["prod_2"] = "";
	$fieldLabelspurchase_invoice["English"]["prod_3"] = "Prod 3";
	$fieldToolTipspurchase_invoice["English"]["prod_3"] = "";
	$placeHolderspurchase_invoice["English"]["prod_3"] = "";
	$fieldLabelspurchase_invoice["English"]["prod_4"] = "Prod 4";
	$fieldToolTipspurchase_invoice["English"]["prod_4"] = "";
	$placeHolderspurchase_invoice["English"]["prod_4"] = "";
	$fieldLabelspurchase_invoice["English"]["prod_5"] = "Prod 5";
	$fieldToolTipspurchase_invoice["English"]["prod_5"] = "";
	$placeHolderspurchase_invoice["English"]["prod_5"] = "";
	$fieldLabelspurchase_invoice["English"]["prod_6"] = "Prod 6";
	$fieldToolTipspurchase_invoice["English"]["prod_6"] = "";
	$placeHolderspurchase_invoice["English"]["prod_6"] = "";
	$fieldLabelspurchase_invoice["English"]["prod_7"] = "Prod 7";
	$fieldToolTipspurchase_invoice["English"]["prod_7"] = "";
	$placeHolderspurchase_invoice["English"]["prod_7"] = "";
	$fieldLabelspurchase_invoice["English"]["prod_8"] = "Prod 8";
	$fieldToolTipspurchase_invoice["English"]["prod_8"] = "";
	$placeHolderspurchase_invoice["English"]["prod_8"] = "";
	$fieldLabelspurchase_invoice["English"]["prod_1_qty"] = "Prod 1 Qty";
	$fieldToolTipspurchase_invoice["English"]["prod_1_qty"] = "";
	$placeHolderspurchase_invoice["English"]["prod_1_qty"] = "";
	$fieldLabelspurchase_invoice["English"]["prod_2_qty"] = "Prod 2 Qty";
	$fieldToolTipspurchase_invoice["English"]["prod_2_qty"] = "";
	$placeHolderspurchase_invoice["English"]["prod_2_qty"] = "";
	$fieldLabelspurchase_invoice["English"]["prod_3_qty"] = "Prod 3 Qty";
	$fieldToolTipspurchase_invoice["English"]["prod_3_qty"] = "";
	$placeHolderspurchase_invoice["English"]["prod_3_qty"] = "";
	$fieldLabelspurchase_invoice["English"]["prod_4_qty"] = "Prod 4 Qty";
	$fieldToolTipspurchase_invoice["English"]["prod_4_qty"] = "";
	$placeHolderspurchase_invoice["English"]["prod_4_qty"] = "";
	$fieldLabelspurchase_invoice["English"]["prod_5_qty"] = "Prod 5 Qty";
	$fieldToolTipspurchase_invoice["English"]["prod_5_qty"] = "";
	$placeHolderspurchase_invoice["English"]["prod_5_qty"] = "";
	$fieldLabelspurchase_invoice["English"]["prod_6_qty"] = "Prod 6 Qty";
	$fieldToolTipspurchase_invoice["English"]["prod_6_qty"] = "";
	$placeHolderspurchase_invoice["English"]["prod_6_qty"] = "";
	$fieldLabelspurchase_invoice["English"]["prod_7_qty"] = "Prod 7 Qty";
	$fieldToolTipspurchase_invoice["English"]["prod_7_qty"] = "";
	$placeHolderspurchase_invoice["English"]["prod_7_qty"] = "";
	$fieldLabelspurchase_invoice["English"]["prod_8_qty"] = "Prod 8 Qty";
	$fieldToolTipspurchase_invoice["English"]["prod_8_qty"] = "";
	$placeHolderspurchase_invoice["English"]["prod_8_qty"] = "";
	$fieldLabelspurchase_invoice["English"]["prod_1_unit"] = "Prod 1 Unit";
	$fieldToolTipspurchase_invoice["English"]["prod_1_unit"] = "";
	$placeHolderspurchase_invoice["English"]["prod_1_unit"] = "";
	$fieldLabelspurchase_invoice["English"]["prod_2_unit"] = "Prod 2 Unit";
	$fieldToolTipspurchase_invoice["English"]["prod_2_unit"] = "";
	$placeHolderspurchase_invoice["English"]["prod_2_unit"] = "";
	$fieldLabelspurchase_invoice["English"]["prod_3_unit"] = "Prod 3 Unit";
	$fieldToolTipspurchase_invoice["English"]["prod_3_unit"] = "";
	$placeHolderspurchase_invoice["English"]["prod_3_unit"] = "";
	$fieldLabelspurchase_invoice["English"]["prod_4_unit"] = "Prod 4 Unit";
	$fieldToolTipspurchase_invoice["English"]["prod_4_unit"] = "";
	$placeHolderspurchase_invoice["English"]["prod_4_unit"] = "";
	$fieldLabelspurchase_invoice["English"]["prod_5_unit"] = "Prod 5 Unit";
	$fieldToolTipspurchase_invoice["English"]["prod_5_unit"] = "";
	$placeHolderspurchase_invoice["English"]["prod_5_unit"] = "";
	$fieldLabelspurchase_invoice["English"]["prod_6_unit"] = "Prod 6 Unit";
	$fieldToolTipspurchase_invoice["English"]["prod_6_unit"] = "";
	$placeHolderspurchase_invoice["English"]["prod_6_unit"] = "";
	$fieldLabelspurchase_invoice["English"]["prod_7_unit"] = "Prod 7 Unit";
	$fieldToolTipspurchase_invoice["English"]["prod_7_unit"] = "";
	$placeHolderspurchase_invoice["English"]["prod_7_unit"] = "";
	$fieldLabelspurchase_invoice["English"]["prod_8_unit"] = "Prod 8 Unit";
	$fieldToolTipspurchase_invoice["English"]["prod_8_unit"] = "";
	$placeHolderspurchase_invoice["English"]["prod_8_unit"] = "";
	$fieldLabelspurchase_invoice["English"]["prod_1_rate"] = "Prod 1 Rate";
	$fieldToolTipspurchase_invoice["English"]["prod_1_rate"] = "";
	$placeHolderspurchase_invoice["English"]["prod_1_rate"] = "";
	$fieldLabelspurchase_invoice["English"]["prod_2_rate"] = "Prod 2 Rate";
	$fieldToolTipspurchase_invoice["English"]["prod_2_rate"] = "";
	$placeHolderspurchase_invoice["English"]["prod_2_rate"] = "";
	$fieldLabelspurchase_invoice["English"]["prod_3_rate"] = "Prod 3 Rate";
	$fieldToolTipspurchase_invoice["English"]["prod_3_rate"] = "";
	$placeHolderspurchase_invoice["English"]["prod_3_rate"] = "";
	$fieldLabelspurchase_invoice["English"]["prod_4_rate"] = "Prod 4 Rate";
	$fieldToolTipspurchase_invoice["English"]["prod_4_rate"] = "";
	$placeHolderspurchase_invoice["English"]["prod_4_rate"] = "";
	$fieldLabelspurchase_invoice["English"]["prod_5_rate"] = "Prod 5 Rate";
	$fieldToolTipspurchase_invoice["English"]["prod_5_rate"] = "";
	$placeHolderspurchase_invoice["English"]["prod_5_rate"] = "";
	$fieldLabelspurchase_invoice["English"]["prod_6_rate"] = "Prod 6 Rate";
	$fieldToolTipspurchase_invoice["English"]["prod_6_rate"] = "";
	$placeHolderspurchase_invoice["English"]["prod_6_rate"] = "";
	$fieldLabelspurchase_invoice["English"]["prod_7_rate"] = "Prod 7 Rate";
	$fieldToolTipspurchase_invoice["English"]["prod_7_rate"] = "";
	$placeHolderspurchase_invoice["English"]["prod_7_rate"] = "";
	$fieldLabelspurchase_invoice["English"]["prod_8_rate"] = "Prod 8 Rate";
	$fieldToolTipspurchase_invoice["English"]["prod_8_rate"] = "";
	$placeHolderspurchase_invoice["English"]["prod_8_rate"] = "";
	$fieldLabelspurchase_invoice["English"]["prod_1_total"] = "Prod 1 Total";
	$fieldToolTipspurchase_invoice["English"]["prod_1_total"] = "";
	$placeHolderspurchase_invoice["English"]["prod_1_total"] = "";
	$fieldLabelspurchase_invoice["English"]["prod_2_total"] = "Prod 2 Total";
	$fieldToolTipspurchase_invoice["English"]["prod_2_total"] = "";
	$placeHolderspurchase_invoice["English"]["prod_2_total"] = "";
	$fieldLabelspurchase_invoice["English"]["prod_3_total"] = "Prod 3 Total";
	$fieldToolTipspurchase_invoice["English"]["prod_3_total"] = "";
	$placeHolderspurchase_invoice["English"]["prod_3_total"] = "";
	$fieldLabelspurchase_invoice["English"]["prod_4_total"] = "Prod 4 Total";
	$fieldToolTipspurchase_invoice["English"]["prod_4_total"] = "";
	$placeHolderspurchase_invoice["English"]["prod_4_total"] = "";
	$fieldLabelspurchase_invoice["English"]["prod_5_total"] = "Prod 5 Total";
	$fieldToolTipspurchase_invoice["English"]["prod_5_total"] = "";
	$placeHolderspurchase_invoice["English"]["prod_5_total"] = "";
	$fieldLabelspurchase_invoice["English"]["prod_6_total"] = "Prod 6 Total";
	$fieldToolTipspurchase_invoice["English"]["prod_6_total"] = "";
	$placeHolderspurchase_invoice["English"]["prod_6_total"] = "";
	$fieldLabelspurchase_invoice["English"]["prod_7_total"] = "Prod 7 Total";
	$fieldToolTipspurchase_invoice["English"]["prod_7_total"] = "";
	$placeHolderspurchase_invoice["English"]["prod_7_total"] = "";
	$fieldLabelspurchase_invoice["English"]["prod_8_total"] = "Prod 8 Total";
	$fieldToolTipspurchase_invoice["English"]["prod_8_total"] = "";
	$placeHolderspurchase_invoice["English"]["prod_8_total"] = "";
	$fieldLabelspurchase_invoice["English"]["total"] = "Total";
	$fieldToolTipspurchase_invoice["English"]["total"] = "";
	$placeHolderspurchase_invoice["English"]["total"] = "";
	$fieldLabelspurchase_invoice["English"]["vat_value"] = "Vat Value";
	$fieldToolTipspurchase_invoice["English"]["vat_value"] = "";
	$placeHolderspurchase_invoice["English"]["vat_value"] = "";
	$fieldLabelspurchase_invoice["English"]["vat_amt"] = "Vat Amt";
	$fieldToolTipspurchase_invoice["English"]["vat_amt"] = "";
	$placeHolderspurchase_invoice["English"]["vat_amt"] = "";
	$fieldLabelspurchase_invoice["English"]["shipping_chgs"] = "Shipping Chgs";
	$fieldToolTipspurchase_invoice["English"]["shipping_chgs"] = "";
	$placeHolderspurchase_invoice["English"]["shipping_chgs"] = "";
	$fieldLabelspurchase_invoice["English"]["grand_total"] = "Grand Total";
	$fieldToolTipspurchase_invoice["English"]["grand_total"] = "";
	$placeHolderspurchase_invoice["English"]["grand_total"] = "";
	$fieldLabelspurchase_invoice["English"]["rupees_in_words"] = "Rupees In Words";
	$fieldToolTipspurchase_invoice["English"]["rupees_in_words"] = "";
	$placeHolderspurchase_invoice["English"]["rupees_in_words"] = "";
	if (count($fieldToolTipspurchase_invoice["English"] ?? array()))
		$tdatapurchase_invoice[".isUseToolTips"] = true;
}
if(mlang_getcurrentlang()=="")
{
	$fieldLabelspurchase_invoice[""] = array();
	$fieldToolTipspurchase_invoice[""] = array();
	$placeHolderspurchase_invoice[""] = array();
	$pageTitlespurchase_invoice[""] = array();
	if (count($fieldToolTipspurchase_invoice[""] ?? array()))
		$tdatapurchase_invoice[".isUseToolTips"] = true;
}


	$tdatapurchase_invoice[".NCSearch"] = true;



$tdatapurchase_invoice[".shortTableName"] = "purchase_invoice";
$tdatapurchase_invoice[".nSecOptions"] = 0;
$tdatapurchase_invoice[".recsPerRowPrint"] = 1;
$tdatapurchase_invoice[".mainTableOwnerID"] = "";
$tdatapurchase_invoice[".moveNext"] = 1;
$tdatapurchase_invoice[".entityType"] = 0;

$tdatapurchase_invoice[".strOriginalTableName"] = "purchase_invoice";

	



$tdatapurchase_invoice[".showAddInPopup"] = false;

$tdatapurchase_invoice[".showEditInPopup"] = false;

$tdatapurchase_invoice[".showViewInPopup"] = false;

//page's base css files names
$popupPagesLayoutNames = array();
$tdatapurchase_invoice[".popupPagesLayoutNames"] = $popupPagesLayoutNames;


$tdatapurchase_invoice[".fieldsForRegister"] = array();

$tdatapurchase_invoice[".listAjax"] = false;

	$tdatapurchase_invoice[".audit"] = false;

	$tdatapurchase_invoice[".locking"] = false;

$tdatapurchase_invoice[".edit"] = true;
$tdatapurchase_invoice[".afterEditAction"] = 1;
$tdatapurchase_invoice[".closePopupAfterEdit"] = 1;
$tdatapurchase_invoice[".afterEditActionDetTable"] = "";

$tdatapurchase_invoice[".add"] = true;
$tdatapurchase_invoice[".afterAddAction"] = 1;
$tdatapurchase_invoice[".closePopupAfterAdd"] = 1;
$tdatapurchase_invoice[".afterAddActionDetTable"] = "";

$tdatapurchase_invoice[".list"] = true;



$tdatapurchase_invoice[".reorderRecordsByHeader"] = true;



$tdatapurchase_invoice[".view"] = true;




$tdatapurchase_invoice[".delete"] = true;

$tdatapurchase_invoice[".showSimpleSearchOptions"] = false;

// Allow Show/Hide Fields in GRID
$tdatapurchase_invoice[".allowShowHideFields"] = false;
//

// Allow Fields Reordering in GRID
$tdatapurchase_invoice[".allowFieldsReordering"] = false;
//

// search Saving settings
$tdatapurchase_invoice[".searchSaving"] = false;
//

$tdatapurchase_invoice[".showSearchPanel"] = true;
		$tdatapurchase_invoice[".flexibleSearch"] = true;

$tdatapurchase_invoice[".isUseAjaxSuggest"] = true;

$tdatapurchase_invoice[".rowHighlite"] = true;





$tdatapurchase_invoice[".ajaxCodeSnippetAdded"] = false;

$tdatapurchase_invoice[".buttonsAdded"] = false;

$tdatapurchase_invoice[".addPageEvents"] = false;

// use timepicker for search panel
$tdatapurchase_invoice[".isUseTimeForSearch"] = false;





$tdatapurchase_invoice[".allSearchFields"] = array();
$tdatapurchase_invoice[".filterFields"] = array();
$tdatapurchase_invoice[".requiredSearchFields"] = array();

$tdatapurchase_invoice[".allSearchFields"][] = "id";
	$tdatapurchase_invoice[".allSearchFields"][] = "seller";
	$tdatapurchase_invoice[".allSearchFields"][] = "po_date";
	$tdatapurchase_invoice[".allSearchFields"][] = "po_no";
	$tdatapurchase_invoice[".allSearchFields"][] = "shipping_address";
	$tdatapurchase_invoice[".allSearchFields"][] = "s1";
	$tdatapurchase_invoice[".allSearchFields"][] = "s2";
	$tdatapurchase_invoice[".allSearchFields"][] = "s3";
	$tdatapurchase_invoice[".allSearchFields"][] = "s4";
	$tdatapurchase_invoice[".allSearchFields"][] = "s5";
	$tdatapurchase_invoice[".allSearchFields"][] = "s6";
	$tdatapurchase_invoice[".allSearchFields"][] = "s7";
	$tdatapurchase_invoice[".allSearchFields"][] = "s8";
	$tdatapurchase_invoice[".allSearchFields"][] = "prod_1";
	$tdatapurchase_invoice[".allSearchFields"][] = "prod_2";
	$tdatapurchase_invoice[".allSearchFields"][] = "prod_3";
	$tdatapurchase_invoice[".allSearchFields"][] = "prod_4";
	$tdatapurchase_invoice[".allSearchFields"][] = "prod_5";
	$tdatapurchase_invoice[".allSearchFields"][] = "prod_6";
	$tdatapurchase_invoice[".allSearchFields"][] = "prod_7";
	$tdatapurchase_invoice[".allSearchFields"][] = "prod_8";
	$tdatapurchase_invoice[".allSearchFields"][] = "prod_1_qty";
	$tdatapurchase_invoice[".allSearchFields"][] = "prod_2_qty";
	$tdatapurchase_invoice[".allSearchFields"][] = "prod_3_qty";
	$tdatapurchase_invoice[".allSearchFields"][] = "prod_4_qty";
	$tdatapurchase_invoice[".allSearchFields"][] = "prod_5_qty";
	$tdatapurchase_invoice[".allSearchFields"][] = "prod_6_qty";
	$tdatapurchase_invoice[".allSearchFields"][] = "prod_7_qty";
	$tdatapurchase_invoice[".allSearchFields"][] = "prod_8_qty";
	$tdatapurchase_invoice[".allSearchFields"][] = "prod_1_unit";
	$tdatapurchase_invoice[".allSearchFields"][] = "prod_2_unit";
	$tdatapurchase_invoice[".allSearchFields"][] = "prod_3_unit";
	$tdatapurchase_invoice[".allSearchFields"][] = "prod_4_unit";
	$tdatapurchase_invoice[".allSearchFields"][] = "prod_5_unit";
	$tdatapurchase_invoice[".allSearchFields"][] = "prod_6_unit";
	$tdatapurchase_invoice[".allSearchFields"][] = "prod_7_unit";
	$tdatapurchase_invoice[".allSearchFields"][] = "prod_8_unit";
	$tdatapurchase_invoice[".allSearchFields"][] = "prod_1_rate";
	$tdatapurchase_invoice[".allSearchFields"][] = "prod_2_rate";
	$tdatapurchase_invoice[".allSearchFields"][] = "prod_3_rate";
	$tdatapurchase_invoice[".allSearchFields"][] = "prod_4_rate";
	$tdatapurchase_invoice[".allSearchFields"][] = "prod_5_rate";
	$tdatapurchase_invoice[".allSearchFields"][] = "prod_6_rate";
	$tdatapurchase_invoice[".allSearchFields"][] = "prod_7_rate";
	$tdatapurchase_invoice[".allSearchFields"][] = "prod_8_rate";
	$tdatapurchase_invoice[".allSearchFields"][] = "prod_1_total";
	$tdatapurchase_invoice[".allSearchFields"][] = "prod_2_total";
	$tdatapurchase_invoice[".allSearchFields"][] = "prod_3_total";
	$tdatapurchase_invoice[".allSearchFields"][] = "prod_4_total";
	$tdatapurchase_invoice[".allSearchFields"][] = "prod_5_total";
	$tdatapurchase_invoice[".allSearchFields"][] = "prod_6_total";
	$tdatapurchase_invoice[".allSearchFields"][] = "prod_7_total";
	$tdatapurchase_invoice[".allSearchFields"][] = "prod_8_total";
	$tdatapurchase_invoice[".allSearchFields"][] = "total";
	$tdatapurchase_invoice[".allSearchFields"][] = "vat_value";
	$tdatapurchase_invoice[".allSearchFields"][] = "vat_amt";
	$tdatapurchase_invoice[".allSearchFields"][] = "shipping_chgs";
	$tdatapurchase_invoice[".allSearchFields"][] = "grand_total";
	$tdatapurchase_invoice[".allSearchFields"][] = "rupees_in_words";
	

$tdatapurchase_invoice[".googleLikeFields"] = array();
$tdatapurchase_invoice[".googleLikeFields"][] = "id";
$tdatapurchase_invoice[".googleLikeFields"][] = "seller";
$tdatapurchase_invoice[".googleLikeFields"][] = "po_date";
$tdatapurchase_invoice[".googleLikeFields"][] = "po_no";
$tdatapurchase_invoice[".googleLikeFields"][] = "shipping_address";
$tdatapurchase_invoice[".googleLikeFields"][] = "s1";
$tdatapurchase_invoice[".googleLikeFields"][] = "s2";
$tdatapurchase_invoice[".googleLikeFields"][] = "s3";
$tdatapurchase_invoice[".googleLikeFields"][] = "s4";
$tdatapurchase_invoice[".googleLikeFields"][] = "s5";
$tdatapurchase_invoice[".googleLikeFields"][] = "s6";
$tdatapurchase_invoice[".googleLikeFields"][] = "s7";
$tdatapurchase_invoice[".googleLikeFields"][] = "s8";
$tdatapurchase_invoice[".googleLikeFields"][] = "prod_1";
$tdatapurchase_invoice[".googleLikeFields"][] = "prod_2";
$tdatapurchase_invoice[".googleLikeFields"][] = "prod_3";
$tdatapurchase_invoice[".googleLikeFields"][] = "prod_4";
$tdatapurchase_invoice[".googleLikeFields"][] = "prod_5";
$tdatapurchase_invoice[".googleLikeFields"][] = "prod_6";
$tdatapurchase_invoice[".googleLikeFields"][] = "prod_7";
$tdatapurchase_invoice[".googleLikeFields"][] = "prod_8";
$tdatapurchase_invoice[".googleLikeFields"][] = "prod_1_qty";
$tdatapurchase_invoice[".googleLikeFields"][] = "prod_2_qty";
$tdatapurchase_invoice[".googleLikeFields"][] = "prod_3_qty";
$tdatapurchase_invoice[".googleLikeFields"][] = "prod_4_qty";
$tdatapurchase_invoice[".googleLikeFields"][] = "prod_5_qty";
$tdatapurchase_invoice[".googleLikeFields"][] = "prod_6_qty";
$tdatapurchase_invoice[".googleLikeFields"][] = "prod_7_qty";
$tdatapurchase_invoice[".googleLikeFields"][] = "prod_8_qty";
$tdatapurchase_invoice[".googleLikeFields"][] = "prod_1_unit";
$tdatapurchase_invoice[".googleLikeFields"][] = "prod_2_unit";
$tdatapurchase_invoice[".googleLikeFields"][] = "prod_3_unit";
$tdatapurchase_invoice[".googleLikeFields"][] = "prod_4_unit";
$tdatapurchase_invoice[".googleLikeFields"][] = "prod_5_unit";
$tdatapurchase_invoice[".googleLikeFields"][] = "prod_6_unit";
$tdatapurchase_invoice[".googleLikeFields"][] = "prod_7_unit";
$tdatapurchase_invoice[".googleLikeFields"][] = "prod_8_unit";
$tdatapurchase_invoice[".googleLikeFields"][] = "prod_1_rate";
$tdatapurchase_invoice[".googleLikeFields"][] = "prod_2_rate";
$tdatapurchase_invoice[".googleLikeFields"][] = "prod_3_rate";
$tdatapurchase_invoice[".googleLikeFields"][] = "prod_4_rate";
$tdatapurchase_invoice[".googleLikeFields"][] = "prod_5_rate";
$tdatapurchase_invoice[".googleLikeFields"][] = "prod_6_rate";
$tdatapurchase_invoice[".googleLikeFields"][] = "prod_7_rate";
$tdatapurchase_invoice[".googleLikeFields"][] = "prod_8_rate";
$tdatapurchase_invoice[".googleLikeFields"][] = "prod_1_total";
$tdatapurchase_invoice[".googleLikeFields"][] = "prod_2_total";
$tdatapurchase_invoice[".googleLikeFields"][] = "prod_3_total";
$tdatapurchase_invoice[".googleLikeFields"][] = "prod_4_total";
$tdatapurchase_invoice[".googleLikeFields"][] = "prod_5_total";
$tdatapurchase_invoice[".googleLikeFields"][] = "prod_6_total";
$tdatapurchase_invoice[".googleLikeFields"][] = "prod_7_total";
$tdatapurchase_invoice[".googleLikeFields"][] = "prod_8_total";
$tdatapurchase_invoice[".googleLikeFields"][] = "total";
$tdatapurchase_invoice[".googleLikeFields"][] = "vat_value";
$tdatapurchase_invoice[".googleLikeFields"][] = "vat_amt";
$tdatapurchase_invoice[".googleLikeFields"][] = "shipping_chgs";
$tdatapurchase_invoice[".googleLikeFields"][] = "grand_total";
$tdatapurchase_invoice[".googleLikeFields"][] = "rupees_in_words";


$tdatapurchase_invoice[".advSearchFields"] = array();
$tdatapurchase_invoice[".advSearchFields"][] = "id";
$tdatapurchase_invoice[".advSearchFields"][] = "seller";
$tdatapurchase_invoice[".advSearchFields"][] = "po_date";
$tdatapurchase_invoice[".advSearchFields"][] = "po_no";
$tdatapurchase_invoice[".advSearchFields"][] = "shipping_address";
$tdatapurchase_invoice[".advSearchFields"][] = "s1";
$tdatapurchase_invoice[".advSearchFields"][] = "s2";
$tdatapurchase_invoice[".advSearchFields"][] = "s3";
$tdatapurchase_invoice[".advSearchFields"][] = "s4";
$tdatapurchase_invoice[".advSearchFields"][] = "s5";
$tdatapurchase_invoice[".advSearchFields"][] = "s6";
$tdatapurchase_invoice[".advSearchFields"][] = "s7";
$tdatapurchase_invoice[".advSearchFields"][] = "s8";
$tdatapurchase_invoice[".advSearchFields"][] = "prod_1";
$tdatapurchase_invoice[".advSearchFields"][] = "prod_2";
$tdatapurchase_invoice[".advSearchFields"][] = "prod_3";
$tdatapurchase_invoice[".advSearchFields"][] = "prod_4";
$tdatapurchase_invoice[".advSearchFields"][] = "prod_5";
$tdatapurchase_invoice[".advSearchFields"][] = "prod_6";
$tdatapurchase_invoice[".advSearchFields"][] = "prod_7";
$tdatapurchase_invoice[".advSearchFields"][] = "prod_8";
$tdatapurchase_invoice[".advSearchFields"][] = "prod_1_qty";
$tdatapurchase_invoice[".advSearchFields"][] = "prod_2_qty";
$tdatapurchase_invoice[".advSearchFields"][] = "prod_3_qty";
$tdatapurchase_invoice[".advSearchFields"][] = "prod_4_qty";
$tdatapurchase_invoice[".advSearchFields"][] = "prod_5_qty";
$tdatapurchase_invoice[".advSearchFields"][] = "prod_6_qty";
$tdatapurchase_invoice[".advSearchFields"][] = "prod_7_qty";
$tdatapurchase_invoice[".advSearchFields"][] = "prod_8_qty";
$tdatapurchase_invoice[".advSearchFields"][] = "prod_1_unit";
$tdatapurchase_invoice[".advSearchFields"][] = "prod_2_unit";
$tdatapurchase_invoice[".advSearchFields"][] = "prod_3_unit";
$tdatapurchase_invoice[".advSearchFields"][] = "prod_4_unit";
$tdatapurchase_invoice[".advSearchFields"][] = "prod_5_unit";
$tdatapurchase_invoice[".advSearchFields"][] = "prod_6_unit";
$tdatapurchase_invoice[".advSearchFields"][] = "prod_7_unit";
$tdatapurchase_invoice[".advSearchFields"][] = "prod_8_unit";
$tdatapurchase_invoice[".advSearchFields"][] = "prod_1_rate";
$tdatapurchase_invoice[".advSearchFields"][] = "prod_2_rate";
$tdatapurchase_invoice[".advSearchFields"][] = "prod_3_rate";
$tdatapurchase_invoice[".advSearchFields"][] = "prod_4_rate";
$tdatapurchase_invoice[".advSearchFields"][] = "prod_5_rate";
$tdatapurchase_invoice[".advSearchFields"][] = "prod_6_rate";
$tdatapurchase_invoice[".advSearchFields"][] = "prod_7_rate";
$tdatapurchase_invoice[".advSearchFields"][] = "prod_8_rate";
$tdatapurchase_invoice[".advSearchFields"][] = "prod_1_total";
$tdatapurchase_invoice[".advSearchFields"][] = "prod_2_total";
$tdatapurchase_invoice[".advSearchFields"][] = "prod_3_total";
$tdatapurchase_invoice[".advSearchFields"][] = "prod_4_total";
$tdatapurchase_invoice[".advSearchFields"][] = "prod_5_total";
$tdatapurchase_invoice[".advSearchFields"][] = "prod_6_total";
$tdatapurchase_invoice[".advSearchFields"][] = "prod_7_total";
$tdatapurchase_invoice[".advSearchFields"][] = "prod_8_total";
$tdatapurchase_invoice[".advSearchFields"][] = "total";
$tdatapurchase_invoice[".advSearchFields"][] = "vat_value";
$tdatapurchase_invoice[".advSearchFields"][] = "vat_amt";
$tdatapurchase_invoice[".advSearchFields"][] = "shipping_chgs";
$tdatapurchase_invoice[".advSearchFields"][] = "grand_total";
$tdatapurchase_invoice[".advSearchFields"][] = "rupees_in_words";

$tdatapurchase_invoice[".tableType"] = "list";

$tdatapurchase_invoice[".printerPageOrientation"] = 0;
$tdatapurchase_invoice[".nPrinterPageScale"] = 100;

$tdatapurchase_invoice[".nPrinterSplitRecords"] = 40;

$tdatapurchase_invoice[".nPrinterPDFSplitRecords"] = 40;



$tdatapurchase_invoice[".geocodingEnabled"] = false;





$tdatapurchase_invoice[".listGridLayout"] = 3;





// view page pdf

// print page pdf


$tdatapurchase_invoice[".pageSize"] = 20;

$tdatapurchase_invoice[".warnLeavingPages"] = true;



$tstrOrderBy = "";
if(strlen($tstrOrderBy) && strtolower(substr($tstrOrderBy,0,8))!="order by")
	$tstrOrderBy = "order by ".$tstrOrderBy;
$tdatapurchase_invoice[".strOrderBy"] = $tstrOrderBy;

$tdatapurchase_invoice[".orderindexes"] = array();

$tdatapurchase_invoice[".sqlHead"] = "SELECT id,  	seller,  	po_date,  	po_no,  	shipping_address,  	s1,  	s2,  	s3,  	s4,  	s5,  	s6,  	s7,  	s8,  	prod_1,  	prod_2,  	prod_3,  	prod_4,  	prod_5,  	prod_6,  	prod_7,  	prod_8,  	prod_1_qty,  	prod_2_qty,  	prod_3_qty,  	prod_4_qty,  	prod_5_qty,  	prod_6_qty,  	prod_7_qty,  	prod_8_qty,  	prod_1_unit,  	prod_2_unit,  	prod_3_unit,  	prod_4_unit,  	prod_5_unit,  	prod_6_unit,  	prod_7_unit,  	prod_8_unit,  	prod_1_rate,  	prod_2_rate,  	prod_3_rate,  	prod_4_rate,  	prod_5_rate,  	prod_6_rate,  	prod_7_rate,  	prod_8_rate,  	prod_1_total,  	prod_2_total,  	prod_3_total,  	prod_4_total,  	prod_5_total,  	prod_6_total,  	prod_7_total,  	prod_8_total,  	total,  	vat_value,  	vat_amt,  	shipping_chgs,  	grand_total,  	rupees_in_words";
$tdatapurchase_invoice[".sqlFrom"] = "FROM purchase_invoice";
$tdatapurchase_invoice[".sqlWhereExpr"] = "";
$tdatapurchase_invoice[".sqlTail"] = "";











//fill array of records per page for list and report without group fields
$arrRPP = array();
$arrRPP[] = 10;
$arrRPP[] = 20;
$arrRPP[] = 30;
$arrRPP[] = 50;
$arrRPP[] = 100;
$arrRPP[] = 500;
$arrRPP[] = -1;
$tdatapurchase_invoice[".arrRecsPerPage"] = $arrRPP;

//fill array of groups per page for report with group fields
$arrGPP = array();
$arrGPP[] = 1;
$arrGPP[] = 3;
$arrGPP[] = 5;
$arrGPP[] = 10;
$arrGPP[] = 50;
$arrGPP[] = 100;
$arrGPP[] = -1;
$tdatapurchase_invoice[".arrGroupsPerPage"] = $arrGPP;

$tdatapurchase_invoice[".highlightSearchResults"] = true;

$tableKeyspurchase_invoice = array();
$tableKeyspurchase_invoice[] = "id";
$tdatapurchase_invoice[".Keys"] = $tableKeyspurchase_invoice;

$tdatapurchase_invoice[".listFields"] = array();
$tdatapurchase_invoice[".listFields"][] = "s3";
$tdatapurchase_invoice[".listFields"][] = "grand_total";
$tdatapurchase_invoice[".listFields"][] = "po_date";
$tdatapurchase_invoice[".listFields"][] = "po_no";
$tdatapurchase_invoice[".listFields"][] = "shipping_address";
$tdatapurchase_invoice[".listFields"][] = "s1";
$tdatapurchase_invoice[".listFields"][] = "s2";
$tdatapurchase_invoice[".listFields"][] = "prod_2";
$tdatapurchase_invoice[".listFields"][] = "s4";
$tdatapurchase_invoice[".listFields"][] = "s5";
$tdatapurchase_invoice[".listFields"][] = "s6";
$tdatapurchase_invoice[".listFields"][] = "s7";
$tdatapurchase_invoice[".listFields"][] = "s8";
$tdatapurchase_invoice[".listFields"][] = "prod_1";
$tdatapurchase_invoice[".listFields"][] = "rupees_in_words";
$tdatapurchase_invoice[".listFields"][] = "prod_3";
$tdatapurchase_invoice[".listFields"][] = "prod_4";
$tdatapurchase_invoice[".listFields"][] = "prod_5";
$tdatapurchase_invoice[".listFields"][] = "prod_6";
$tdatapurchase_invoice[".listFields"][] = "prod_7";
$tdatapurchase_invoice[".listFields"][] = "prod_8";
$tdatapurchase_invoice[".listFields"][] = "prod_1_qty";
$tdatapurchase_invoice[".listFields"][] = "prod_2_qty";
$tdatapurchase_invoice[".listFields"][] = "prod_3_qty";
$tdatapurchase_invoice[".listFields"][] = "prod_4_qty";
$tdatapurchase_invoice[".listFields"][] = "prod_5_qty";
$tdatapurchase_invoice[".listFields"][] = "prod_6_qty";
$tdatapurchase_invoice[".listFields"][] = "prod_7_qty";
$tdatapurchase_invoice[".listFields"][] = "prod_8_qty";
$tdatapurchase_invoice[".listFields"][] = "prod_1_unit";
$tdatapurchase_invoice[".listFields"][] = "prod_2_unit";
$tdatapurchase_invoice[".listFields"][] = "prod_3_unit";
$tdatapurchase_invoice[".listFields"][] = "prod_4_unit";
$tdatapurchase_invoice[".listFields"][] = "prod_5_unit";
$tdatapurchase_invoice[".listFields"][] = "prod_6_unit";
$tdatapurchase_invoice[".listFields"][] = "prod_7_unit";
$tdatapurchase_invoice[".listFields"][] = "prod_8_unit";
$tdatapurchase_invoice[".listFields"][] = "prod_1_rate";
$tdatapurchase_invoice[".listFields"][] = "prod_2_rate";
$tdatapurchase_invoice[".listFields"][] = "prod_3_rate";
$tdatapurchase_invoice[".listFields"][] = "prod_4_rate";
$tdatapurchase_invoice[".listFields"][] = "prod_5_rate";
$tdatapurchase_invoice[".listFields"][] = "prod_6_rate";
$tdatapurchase_invoice[".listFields"][] = "prod_7_rate";
$tdatapurchase_invoice[".listFields"][] = "prod_8_rate";
$tdatapurchase_invoice[".listFields"][] = "prod_1_total";
$tdatapurchase_invoice[".listFields"][] = "prod_2_total";
$tdatapurchase_invoice[".listFields"][] = "prod_3_total";
$tdatapurchase_invoice[".listFields"][] = "prod_4_total";
$tdatapurchase_invoice[".listFields"][] = "prod_5_total";
$tdatapurchase_invoice[".listFields"][] = "prod_6_total";
$tdatapurchase_invoice[".listFields"][] = "prod_7_total";
$tdatapurchase_invoice[".listFields"][] = "prod_8_total";
$tdatapurchase_invoice[".listFields"][] = "total";
$tdatapurchase_invoice[".listFields"][] = "vat_value";
$tdatapurchase_invoice[".listFields"][] = "vat_amt";
$tdatapurchase_invoice[".listFields"][] = "shipping_chgs";
$tdatapurchase_invoice[".listFields"][] = "id";
$tdatapurchase_invoice[".listFields"][] = "seller";

$tdatapurchase_invoice[".hideMobileList"] = array();


$tdatapurchase_invoice[".viewFields"] = array();
$tdatapurchase_invoice[".viewFields"][] = "id";
$tdatapurchase_invoice[".viewFields"][] = "seller";
$tdatapurchase_invoice[".viewFields"][] = "po_date";
$tdatapurchase_invoice[".viewFields"][] = "po_no";
$tdatapurchase_invoice[".viewFields"][] = "shipping_address";
$tdatapurchase_invoice[".viewFields"][] = "s1";
$tdatapurchase_invoice[".viewFields"][] = "s2";
$tdatapurchase_invoice[".viewFields"][] = "s3";
$tdatapurchase_invoice[".viewFields"][] = "s4";
$tdatapurchase_invoice[".viewFields"][] = "s5";
$tdatapurchase_invoice[".viewFields"][] = "s6";
$tdatapurchase_invoice[".viewFields"][] = "s7";
$tdatapurchase_invoice[".viewFields"][] = "s8";
$tdatapurchase_invoice[".viewFields"][] = "prod_1";
$tdatapurchase_invoice[".viewFields"][] = "prod_2";
$tdatapurchase_invoice[".viewFields"][] = "prod_3";
$tdatapurchase_invoice[".viewFields"][] = "prod_4";
$tdatapurchase_invoice[".viewFields"][] = "prod_5";
$tdatapurchase_invoice[".viewFields"][] = "prod_6";
$tdatapurchase_invoice[".viewFields"][] = "prod_7";
$tdatapurchase_invoice[".viewFields"][] = "prod_8";
$tdatapurchase_invoice[".viewFields"][] = "prod_1_qty";
$tdatapurchase_invoice[".viewFields"][] = "prod_2_qty";
$tdatapurchase_invoice[".viewFields"][] = "prod_3_qty";
$tdatapurchase_invoice[".viewFields"][] = "prod_4_qty";
$tdatapurchase_invoice[".viewFields"][] = "prod_5_qty";
$tdatapurchase_invoice[".viewFields"][] = "prod_6_qty";
$tdatapurchase_invoice[".viewFields"][] = "prod_7_qty";
$tdatapurchase_invoice[".viewFields"][] = "prod_8_qty";
$tdatapurchase_invoice[".viewFields"][] = "prod_1_unit";
$tdatapurchase_invoice[".viewFields"][] = "prod_2_unit";
$tdatapurchase_invoice[".viewFields"][] = "prod_3_unit";
$tdatapurchase_invoice[".viewFields"][] = "prod_4_unit";
$tdatapurchase_invoice[".viewFields"][] = "prod_5_unit";
$tdatapurchase_invoice[".viewFields"][] = "prod_6_unit";
$tdatapurchase_invoice[".viewFields"][] = "prod_7_unit";
$tdatapurchase_invoice[".viewFields"][] = "prod_8_unit";
$tdatapurchase_invoice[".viewFields"][] = "prod_1_rate";
$tdatapurchase_invoice[".viewFields"][] = "prod_2_rate";
$tdatapurchase_invoice[".viewFields"][] = "prod_3_rate";
$tdatapurchase_invoice[".viewFields"][] = "prod_4_rate";
$tdatapurchase_invoice[".viewFields"][] = "prod_5_rate";
$tdatapurchase_invoice[".viewFields"][] = "prod_6_rate";
$tdatapurchase_invoice[".viewFields"][] = "prod_7_rate";
$tdatapurchase_invoice[".viewFields"][] = "prod_8_rate";
$tdatapurchase_invoice[".viewFields"][] = "prod_1_total";
$tdatapurchase_invoice[".viewFields"][] = "prod_2_total";
$tdatapurchase_invoice[".viewFields"][] = "prod_3_total";
$tdatapurchase_invoice[".viewFields"][] = "prod_4_total";
$tdatapurchase_invoice[".viewFields"][] = "prod_5_total";
$tdatapurchase_invoice[".viewFields"][] = "prod_6_total";
$tdatapurchase_invoice[".viewFields"][] = "prod_7_total";
$tdatapurchase_invoice[".viewFields"][] = "prod_8_total";
$tdatapurchase_invoice[".viewFields"][] = "total";
$tdatapurchase_invoice[".viewFields"][] = "vat_value";
$tdatapurchase_invoice[".viewFields"][] = "vat_amt";
$tdatapurchase_invoice[".viewFields"][] = "shipping_chgs";
$tdatapurchase_invoice[".viewFields"][] = "grand_total";
$tdatapurchase_invoice[".viewFields"][] = "rupees_in_words";

$tdatapurchase_invoice[".addFields"] = array();
$tdatapurchase_invoice[".addFields"][] = "seller";
$tdatapurchase_invoice[".addFields"][] = "po_date";
$tdatapurchase_invoice[".addFields"][] = "po_no";
$tdatapurchase_invoice[".addFields"][] = "shipping_address";
$tdatapurchase_invoice[".addFields"][] = "s1";
$tdatapurchase_invoice[".addFields"][] = "s2";
$tdatapurchase_invoice[".addFields"][] = "s3";
$tdatapurchase_invoice[".addFields"][] = "s4";
$tdatapurchase_invoice[".addFields"][] = "s5";
$tdatapurchase_invoice[".addFields"][] = "s6";
$tdatapurchase_invoice[".addFields"][] = "s7";
$tdatapurchase_invoice[".addFields"][] = "s8";
$tdatapurchase_invoice[".addFields"][] = "prod_1";
$tdatapurchase_invoice[".addFields"][] = "prod_2";
$tdatapurchase_invoice[".addFields"][] = "prod_3";
$tdatapurchase_invoice[".addFields"][] = "prod_4";
$tdatapurchase_invoice[".addFields"][] = "prod_5";
$tdatapurchase_invoice[".addFields"][] = "prod_6";
$tdatapurchase_invoice[".addFields"][] = "prod_7";
$tdatapurchase_invoice[".addFields"][] = "prod_8";
$tdatapurchase_invoice[".addFields"][] = "prod_1_qty";
$tdatapurchase_invoice[".addFields"][] = "prod_2_qty";
$tdatapurchase_invoice[".addFields"][] = "prod_3_qty";
$tdatapurchase_invoice[".addFields"][] = "prod_4_qty";
$tdatapurchase_invoice[".addFields"][] = "prod_5_qty";
$tdatapurchase_invoice[".addFields"][] = "prod_6_qty";
$tdatapurchase_invoice[".addFields"][] = "prod_7_qty";
$tdatapurchase_invoice[".addFields"][] = "prod_8_qty";
$tdatapurchase_invoice[".addFields"][] = "prod_1_unit";
$tdatapurchase_invoice[".addFields"][] = "prod_2_unit";
$tdatapurchase_invoice[".addFields"][] = "prod_3_unit";
$tdatapurchase_invoice[".addFields"][] = "prod_4_unit";
$tdatapurchase_invoice[".addFields"][] = "prod_5_unit";
$tdatapurchase_invoice[".addFields"][] = "prod_6_unit";
$tdatapurchase_invoice[".addFields"][] = "prod_7_unit";
$tdatapurchase_invoice[".addFields"][] = "prod_8_unit";
$tdatapurchase_invoice[".addFields"][] = "prod_1_rate";
$tdatapurchase_invoice[".addFields"][] = "prod_2_rate";
$tdatapurchase_invoice[".addFields"][] = "prod_3_rate";
$tdatapurchase_invoice[".addFields"][] = "prod_4_rate";
$tdatapurchase_invoice[".addFields"][] = "prod_5_rate";
$tdatapurchase_invoice[".addFields"][] = "prod_6_rate";
$tdatapurchase_invoice[".addFields"][] = "prod_7_rate";
$tdatapurchase_invoice[".addFields"][] = "prod_8_rate";
$tdatapurchase_invoice[".addFields"][] = "prod_1_total";
$tdatapurchase_invoice[".addFields"][] = "prod_2_total";
$tdatapurchase_invoice[".addFields"][] = "prod_3_total";
$tdatapurchase_invoice[".addFields"][] = "prod_4_total";
$tdatapurchase_invoice[".addFields"][] = "prod_5_total";
$tdatapurchase_invoice[".addFields"][] = "prod_6_total";
$tdatapurchase_invoice[".addFields"][] = "prod_7_total";
$tdatapurchase_invoice[".addFields"][] = "prod_8_total";
$tdatapurchase_invoice[".addFields"][] = "total";
$tdatapurchase_invoice[".addFields"][] = "vat_value";
$tdatapurchase_invoice[".addFields"][] = "vat_amt";
$tdatapurchase_invoice[".addFields"][] = "shipping_chgs";
$tdatapurchase_invoice[".addFields"][] = "grand_total";
$tdatapurchase_invoice[".addFields"][] = "rupees_in_words";

$tdatapurchase_invoice[".masterListFields"] = array();
$tdatapurchase_invoice[".masterListFields"][] = "id";
$tdatapurchase_invoice[".masterListFields"][] = "seller";
$tdatapurchase_invoice[".masterListFields"][] = "po_date";
$tdatapurchase_invoice[".masterListFields"][] = "po_no";
$tdatapurchase_invoice[".masterListFields"][] = "shipping_address";
$tdatapurchase_invoice[".masterListFields"][] = "s1";
$tdatapurchase_invoice[".masterListFields"][] = "s2";
$tdatapurchase_invoice[".masterListFields"][] = "s3";
$tdatapurchase_invoice[".masterListFields"][] = "s4";
$tdatapurchase_invoice[".masterListFields"][] = "s5";
$tdatapurchase_invoice[".masterListFields"][] = "s6";
$tdatapurchase_invoice[".masterListFields"][] = "s7";
$tdatapurchase_invoice[".masterListFields"][] = "s8";
$tdatapurchase_invoice[".masterListFields"][] = "prod_1";
$tdatapurchase_invoice[".masterListFields"][] = "prod_2";
$tdatapurchase_invoice[".masterListFields"][] = "prod_3";
$tdatapurchase_invoice[".masterListFields"][] = "prod_4";
$tdatapurchase_invoice[".masterListFields"][] = "prod_5";
$tdatapurchase_invoice[".masterListFields"][] = "prod_6";
$tdatapurchase_invoice[".masterListFields"][] = "prod_7";
$tdatapurchase_invoice[".masterListFields"][] = "prod_8";
$tdatapurchase_invoice[".masterListFields"][] = "prod_1_qty";
$tdatapurchase_invoice[".masterListFields"][] = "prod_2_qty";
$tdatapurchase_invoice[".masterListFields"][] = "prod_3_qty";
$tdatapurchase_invoice[".masterListFields"][] = "prod_4_qty";
$tdatapurchase_invoice[".masterListFields"][] = "prod_5_qty";
$tdatapurchase_invoice[".masterListFields"][] = "prod_6_qty";
$tdatapurchase_invoice[".masterListFields"][] = "prod_7_qty";
$tdatapurchase_invoice[".masterListFields"][] = "prod_8_qty";
$tdatapurchase_invoice[".masterListFields"][] = "prod_1_unit";
$tdatapurchase_invoice[".masterListFields"][] = "prod_2_unit";
$tdatapurchase_invoice[".masterListFields"][] = "prod_3_unit";
$tdatapurchase_invoice[".masterListFields"][] = "prod_4_unit";
$tdatapurchase_invoice[".masterListFields"][] = "prod_5_unit";
$tdatapurchase_invoice[".masterListFields"][] = "prod_6_unit";
$tdatapurchase_invoice[".masterListFields"][] = "prod_7_unit";
$tdatapurchase_invoice[".masterListFields"][] = "prod_8_unit";
$tdatapurchase_invoice[".masterListFields"][] = "prod_1_rate";
$tdatapurchase_invoice[".masterListFields"][] = "prod_2_rate";
$tdatapurchase_invoice[".masterListFields"][] = "prod_3_rate";
$tdatapurchase_invoice[".masterListFields"][] = "prod_4_rate";
$tdatapurchase_invoice[".masterListFields"][] = "prod_5_rate";
$tdatapurchase_invoice[".masterListFields"][] = "prod_6_rate";
$tdatapurchase_invoice[".masterListFields"][] = "prod_7_rate";
$tdatapurchase_invoice[".masterListFields"][] = "prod_8_rate";
$tdatapurchase_invoice[".masterListFields"][] = "prod_1_total";
$tdatapurchase_invoice[".masterListFields"][] = "prod_2_total";
$tdatapurchase_invoice[".masterListFields"][] = "prod_3_total";
$tdatapurchase_invoice[".masterListFields"][] = "prod_4_total";
$tdatapurchase_invoice[".masterListFields"][] = "prod_5_total";
$tdatapurchase_invoice[".masterListFields"][] = "prod_6_total";
$tdatapurchase_invoice[".masterListFields"][] = "prod_7_total";
$tdatapurchase_invoice[".masterListFields"][] = "prod_8_total";
$tdatapurchase_invoice[".masterListFields"][] = "total";
$tdatapurchase_invoice[".masterListFields"][] = "vat_value";
$tdatapurchase_invoice[".masterListFields"][] = "vat_amt";
$tdatapurchase_invoice[".masterListFields"][] = "shipping_chgs";
$tdatapurchase_invoice[".masterListFields"][] = "grand_total";
$tdatapurchase_invoice[".masterListFields"][] = "rupees_in_words";

$tdatapurchase_invoice[".inlineAddFields"] = array();

$tdatapurchase_invoice[".editFields"] = array();
$tdatapurchase_invoice[".editFields"][] = "id";
$tdatapurchase_invoice[".editFields"][] = "seller";
$tdatapurchase_invoice[".editFields"][] = "po_date";
$tdatapurchase_invoice[".editFields"][] = "po_no";
$tdatapurchase_invoice[".editFields"][] = "shipping_address";
$tdatapurchase_invoice[".editFields"][] = "s1";
$tdatapurchase_invoice[".editFields"][] = "s2";
$tdatapurchase_invoice[".editFields"][] = "s3";
$tdatapurchase_invoice[".editFields"][] = "s4";
$tdatapurchase_invoice[".editFields"][] = "s5";
$tdatapurchase_invoice[".editFields"][] = "s6";
$tdatapurchase_invoice[".editFields"][] = "s7";
$tdatapurchase_invoice[".editFields"][] = "s8";
$tdatapurchase_invoice[".editFields"][] = "prod_1";
$tdatapurchase_invoice[".editFields"][] = "prod_2";
$tdatapurchase_invoice[".editFields"][] = "prod_3";
$tdatapurchase_invoice[".editFields"][] = "prod_4";
$tdatapurchase_invoice[".editFields"][] = "prod_5";
$tdatapurchase_invoice[".editFields"][] = "prod_6";
$tdatapurchase_invoice[".editFields"][] = "prod_7";
$tdatapurchase_invoice[".editFields"][] = "prod_8";
$tdatapurchase_invoice[".editFields"][] = "prod_1_qty";
$tdatapurchase_invoice[".editFields"][] = "prod_2_qty";
$tdatapurchase_invoice[".editFields"][] = "prod_3_qty";
$tdatapurchase_invoice[".editFields"][] = "prod_4_qty";
$tdatapurchase_invoice[".editFields"][] = "prod_5_qty";
$tdatapurchase_invoice[".editFields"][] = "prod_6_qty";
$tdatapurchase_invoice[".editFields"][] = "prod_7_qty";
$tdatapurchase_invoice[".editFields"][] = "prod_8_qty";
$tdatapurchase_invoice[".editFields"][] = "prod_1_unit";
$tdatapurchase_invoice[".editFields"][] = "prod_2_unit";
$tdatapurchase_invoice[".editFields"][] = "prod_3_unit";
$tdatapurchase_invoice[".editFields"][] = "prod_4_unit";
$tdatapurchase_invoice[".editFields"][] = "prod_5_unit";
$tdatapurchase_invoice[".editFields"][] = "prod_6_unit";
$tdatapurchase_invoice[".editFields"][] = "prod_7_unit";
$tdatapurchase_invoice[".editFields"][] = "prod_8_unit";
$tdatapurchase_invoice[".editFields"][] = "prod_1_rate";
$tdatapurchase_invoice[".editFields"][] = "prod_2_rate";
$tdatapurchase_invoice[".editFields"][] = "prod_3_rate";
$tdatapurchase_invoice[".editFields"][] = "prod_4_rate";
$tdatapurchase_invoice[".editFields"][] = "prod_5_rate";
$tdatapurchase_invoice[".editFields"][] = "prod_6_rate";
$tdatapurchase_invoice[".editFields"][] = "prod_7_rate";
$tdatapurchase_invoice[".editFields"][] = "prod_8_rate";
$tdatapurchase_invoice[".editFields"][] = "prod_1_total";
$tdatapurchase_invoice[".editFields"][] = "prod_2_total";
$tdatapurchase_invoice[".editFields"][] = "prod_3_total";
$tdatapurchase_invoice[".editFields"][] = "prod_4_total";
$tdatapurchase_invoice[".editFields"][] = "prod_5_total";
$tdatapurchase_invoice[".editFields"][] = "prod_6_total";
$tdatapurchase_invoice[".editFields"][] = "prod_7_total";
$tdatapurchase_invoice[".editFields"][] = "prod_8_total";
$tdatapurchase_invoice[".editFields"][] = "total";
$tdatapurchase_invoice[".editFields"][] = "vat_value";
$tdatapurchase_invoice[".editFields"][] = "vat_amt";
$tdatapurchase_invoice[".editFields"][] = "shipping_chgs";
$tdatapurchase_invoice[".editFields"][] = "grand_total";
$tdatapurchase_invoice[".editFields"][] = "rupees_in_words";

$tdatapurchase_invoice[".inlineEditFields"] = array();

$tdatapurchase_invoice[".updateSelectedFields"] = array();
$tdatapurchase_invoice[".updateSelectedFields"][] = "id";
$tdatapurchase_invoice[".updateSelectedFields"][] = "seller";
$tdatapurchase_invoice[".updateSelectedFields"][] = "po_date";
$tdatapurchase_invoice[".updateSelectedFields"][] = "po_no";
$tdatapurchase_invoice[".updateSelectedFields"][] = "shipping_address";
$tdatapurchase_invoice[".updateSelectedFields"][] = "s1";
$tdatapurchase_invoice[".updateSelectedFields"][] = "s2";
$tdatapurchase_invoice[".updateSelectedFields"][] = "s3";
$tdatapurchase_invoice[".updateSelectedFields"][] = "s4";
$tdatapurchase_invoice[".updateSelectedFields"][] = "s5";
$tdatapurchase_invoice[".updateSelectedFields"][] = "s6";
$tdatapurchase_invoice[".updateSelectedFields"][] = "s7";
$tdatapurchase_invoice[".updateSelectedFields"][] = "s8";
$tdatapurchase_invoice[".updateSelectedFields"][] = "prod_1";
$tdatapurchase_invoice[".updateSelectedFields"][] = "prod_2";
$tdatapurchase_invoice[".updateSelectedFields"][] = "prod_3";
$tdatapurchase_invoice[".updateSelectedFields"][] = "prod_4";
$tdatapurchase_invoice[".updateSelectedFields"][] = "prod_5";
$tdatapurchase_invoice[".updateSelectedFields"][] = "prod_6";
$tdatapurchase_invoice[".updateSelectedFields"][] = "prod_7";
$tdatapurchase_invoice[".updateSelectedFields"][] = "prod_8";
$tdatapurchase_invoice[".updateSelectedFields"][] = "prod_1_qty";
$tdatapurchase_invoice[".updateSelectedFields"][] = "prod_2_qty";
$tdatapurchase_invoice[".updateSelectedFields"][] = "prod_3_qty";
$tdatapurchase_invoice[".updateSelectedFields"][] = "prod_4_qty";
$tdatapurchase_invoice[".updateSelectedFields"][] = "prod_5_qty";
$tdatapurchase_invoice[".updateSelectedFields"][] = "prod_6_qty";
$tdatapurchase_invoice[".updateSelectedFields"][] = "prod_7_qty";
$tdatapurchase_invoice[".updateSelectedFields"][] = "prod_8_qty";
$tdatapurchase_invoice[".updateSelectedFields"][] = "prod_1_unit";
$tdatapurchase_invoice[".updateSelectedFields"][] = "prod_2_unit";
$tdatapurchase_invoice[".updateSelectedFields"][] = "prod_3_unit";
$tdatapurchase_invoice[".updateSelectedFields"][] = "prod_4_unit";
$tdatapurchase_invoice[".updateSelectedFields"][] = "prod_5_unit";
$tdatapurchase_invoice[".updateSelectedFields"][] = "prod_6_unit";
$tdatapurchase_invoice[".updateSelectedFields"][] = "prod_7_unit";
$tdatapurchase_invoice[".updateSelectedFields"][] = "prod_8_unit";
$tdatapurchase_invoice[".updateSelectedFields"][] = "prod_1_rate";
$tdatapurchase_invoice[".updateSelectedFields"][] = "prod_2_rate";
$tdatapurchase_invoice[".updateSelectedFields"][] = "prod_3_rate";
$tdatapurchase_invoice[".updateSelectedFields"][] = "prod_4_rate";
$tdatapurchase_invoice[".updateSelectedFields"][] = "prod_5_rate";
$tdatapurchase_invoice[".updateSelectedFields"][] = "prod_6_rate";
$tdatapurchase_invoice[".updateSelectedFields"][] = "prod_7_rate";
$tdatapurchase_invoice[".updateSelectedFields"][] = "prod_8_rate";
$tdatapurchase_invoice[".updateSelectedFields"][] = "prod_1_total";
$tdatapurchase_invoice[".updateSelectedFields"][] = "prod_2_total";
$tdatapurchase_invoice[".updateSelectedFields"][] = "prod_3_total";
$tdatapurchase_invoice[".updateSelectedFields"][] = "prod_4_total";
$tdatapurchase_invoice[".updateSelectedFields"][] = "prod_5_total";
$tdatapurchase_invoice[".updateSelectedFields"][] = "prod_6_total";
$tdatapurchase_invoice[".updateSelectedFields"][] = "prod_7_total";
$tdatapurchase_invoice[".updateSelectedFields"][] = "prod_8_total";
$tdatapurchase_invoice[".updateSelectedFields"][] = "total";
$tdatapurchase_invoice[".updateSelectedFields"][] = "vat_value";
$tdatapurchase_invoice[".updateSelectedFields"][] = "vat_amt";
$tdatapurchase_invoice[".updateSelectedFields"][] = "shipping_chgs";
$tdatapurchase_invoice[".updateSelectedFields"][] = "grand_total";
$tdatapurchase_invoice[".updateSelectedFields"][] = "rupees_in_words";


$tdatapurchase_invoice[".exportFields"] = array();

$tdatapurchase_invoice[".importFields"] = array();

$tdatapurchase_invoice[".printFields"] = array();

//	id
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 1;
	$fdata["strName"] = "id";
	$fdata["GoodName"] = "id";
	$fdata["ownerTable"] = "purchase_invoice";
	$fdata["Label"] = GetFieldLabel("purchase_invoice","id");
	$fdata["FieldType"] = 3;

	
		$fdata["AutoInc"] = true;

	
			
		$fdata["bListPage"] = true;

	
	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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

	
	
	
	
			$edata["HTML5InuptType"] = "text";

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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings




	$tdatapurchase_invoice["id"] = $fdata;
//	seller
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 2;
	$fdata["strName"] = "seller";
	$fdata["GoodName"] = "seller";
	$fdata["ownerTable"] = "purchase_invoice";
	$fdata["Label"] = GetFieldLabel("purchase_invoice","seller");
	$fdata["FieldType"] = 200;

	
	
	
			
		$fdata["bListPage"] = true;

		$fdata["bAddPage"] = true;

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
		$fdata["strField"] = "seller";

		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "seller";

	
	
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
			$edata["EditParams"].= " maxlength=255";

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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings




	$tdatapurchase_invoice["seller"] = $fdata;
//	po_date
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 3;
	$fdata["strName"] = "po_date";
	$fdata["GoodName"] = "po_date";
	$fdata["ownerTable"] = "purchase_invoice";
	$fdata["Label"] = GetFieldLabel("purchase_invoice","po_date");
	$fdata["FieldType"] = 200;

	
	
	
			
		$fdata["bListPage"] = true;

		$fdata["bAddPage"] = true;

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
		$fdata["strField"] = "po_date";

		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "po_date";

	
	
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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings




	$tdatapurchase_invoice["po_date"] = $fdata;
//	po_no
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 4;
	$fdata["strName"] = "po_no";
	$fdata["GoodName"] = "po_no";
	$fdata["ownerTable"] = "purchase_invoice";
	$fdata["Label"] = GetFieldLabel("purchase_invoice","po_no");
	$fdata["FieldType"] = 200;

	
	
	
			
		$fdata["bListPage"] = true;

		$fdata["bAddPage"] = true;

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
		$fdata["strField"] = "po_no";

		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "po_no";

	
	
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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings




	$tdatapurchase_invoice["po_no"] = $fdata;
//	shipping_address
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 5;
	$fdata["strName"] = "shipping_address";
	$fdata["GoodName"] = "shipping_address";
	$fdata["ownerTable"] = "purchase_invoice";
	$fdata["Label"] = GetFieldLabel("purchase_invoice","shipping_address");
	$fdata["FieldType"] = 200;

	
	
	
			
		$fdata["bListPage"] = true;

		$fdata["bAddPage"] = true;

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
		$fdata["strField"] = "shipping_address";

		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "shipping_address";

	
	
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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings




	$tdatapurchase_invoice["shipping_address"] = $fdata;
//	s1
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 6;
	$fdata["strName"] = "s1";
	$fdata["GoodName"] = "s1";
	$fdata["ownerTable"] = "purchase_invoice";
	$fdata["Label"] = GetFieldLabel("purchase_invoice","s1");
	$fdata["FieldType"] = 200;

	
	
	
			
		$fdata["bListPage"] = true;

		$fdata["bAddPage"] = true;

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
		$fdata["strField"] = "s1";

		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "s1";

	
	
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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings




	$tdatapurchase_invoice["s1"] = $fdata;
//	s2
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 7;
	$fdata["strName"] = "s2";
	$fdata["GoodName"] = "s2";
	$fdata["ownerTable"] = "purchase_invoice";
	$fdata["Label"] = GetFieldLabel("purchase_invoice","s2");
	$fdata["FieldType"] = 200;

	
	
	
			
		$fdata["bListPage"] = true;

		$fdata["bAddPage"] = true;

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
		$fdata["strField"] = "s2";

		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "s2";

	
	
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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings




	$tdatapurchase_invoice["s2"] = $fdata;
//	s3
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 8;
	$fdata["strName"] = "s3";
	$fdata["GoodName"] = "s3";
	$fdata["ownerTable"] = "purchase_invoice";
	$fdata["Label"] = GetFieldLabel("purchase_invoice","s3");
	$fdata["FieldType"] = 200;

	
	
	
			
		$fdata["bListPage"] = true;

		$fdata["bAddPage"] = true;

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
		$fdata["strField"] = "s3";

		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "s3";

	
	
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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings




	$tdatapurchase_invoice["s3"] = $fdata;
//	s4
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 9;
	$fdata["strName"] = "s4";
	$fdata["GoodName"] = "s4";
	$fdata["ownerTable"] = "purchase_invoice";
	$fdata["Label"] = GetFieldLabel("purchase_invoice","s4");
	$fdata["FieldType"] = 200;

	
	
	
			
		$fdata["bListPage"] = true;

		$fdata["bAddPage"] = true;

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
		$fdata["strField"] = "s4";

		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "s4";

	
	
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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings




	$tdatapurchase_invoice["s4"] = $fdata;
//	s5
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 10;
	$fdata["strName"] = "s5";
	$fdata["GoodName"] = "s5";
	$fdata["ownerTable"] = "purchase_invoice";
	$fdata["Label"] = GetFieldLabel("purchase_invoice","s5");
	$fdata["FieldType"] = 200;

	
	
	
			
		$fdata["bListPage"] = true;

		$fdata["bAddPage"] = true;

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
		$fdata["strField"] = "s5";

		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "s5";

	
	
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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings




	$tdatapurchase_invoice["s5"] = $fdata;
//	s6
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 11;
	$fdata["strName"] = "s6";
	$fdata["GoodName"] = "s6";
	$fdata["ownerTable"] = "purchase_invoice";
	$fdata["Label"] = GetFieldLabel("purchase_invoice","s6");
	$fdata["FieldType"] = 200;

	
	
	
			
		$fdata["bListPage"] = true;

		$fdata["bAddPage"] = true;

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
		$fdata["strField"] = "s6";

		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "s6";

	
	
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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings




	$tdatapurchase_invoice["s6"] = $fdata;
//	s7
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 12;
	$fdata["strName"] = "s7";
	$fdata["GoodName"] = "s7";
	$fdata["ownerTable"] = "purchase_invoice";
	$fdata["Label"] = GetFieldLabel("purchase_invoice","s7");
	$fdata["FieldType"] = 200;

	
	
	
			
		$fdata["bListPage"] = true;

		$fdata["bAddPage"] = true;

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
		$fdata["strField"] = "s7";

		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "s7";

	
	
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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings




	$tdatapurchase_invoice["s7"] = $fdata;
//	s8
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 13;
	$fdata["strName"] = "s8";
	$fdata["GoodName"] = "s8";
	$fdata["ownerTable"] = "purchase_invoice";
	$fdata["Label"] = GetFieldLabel("purchase_invoice","s8");
	$fdata["FieldType"] = 200;

	
	
	
			
		$fdata["bListPage"] = true;

		$fdata["bAddPage"] = true;

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
		$fdata["strField"] = "s8";

		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "s8";

	
	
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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings




	$tdatapurchase_invoice["s8"] = $fdata;
//	prod_1
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 14;
	$fdata["strName"] = "prod_1";
	$fdata["GoodName"] = "prod_1";
	$fdata["ownerTable"] = "purchase_invoice";
	$fdata["Label"] = GetFieldLabel("purchase_invoice","prod_1");
	$fdata["FieldType"] = 200;

	
	
	
			
		$fdata["bListPage"] = true;

		$fdata["bAddPage"] = true;

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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
			$edata["EditParams"].= " maxlength=250";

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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings




	$tdatapurchase_invoice["prod_1"] = $fdata;
//	prod_2
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 15;
	$fdata["strName"] = "prod_2";
	$fdata["GoodName"] = "prod_2";
	$fdata["ownerTable"] = "purchase_invoice";
	$fdata["Label"] = GetFieldLabel("purchase_invoice","prod_2");
	$fdata["FieldType"] = 200;

	
	
	
			
		$fdata["bListPage"] = true;

		$fdata["bAddPage"] = true;

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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
			$edata["EditParams"].= " maxlength=250";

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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings




	$tdatapurchase_invoice["prod_2"] = $fdata;
//	prod_3
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 16;
	$fdata["strName"] = "prod_3";
	$fdata["GoodName"] = "prod_3";
	$fdata["ownerTable"] = "purchase_invoice";
	$fdata["Label"] = GetFieldLabel("purchase_invoice","prod_3");
	$fdata["FieldType"] = 200;

	
	
	
			
		$fdata["bListPage"] = true;

		$fdata["bAddPage"] = true;

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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
			$edata["EditParams"].= " maxlength=250";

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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings




	$tdatapurchase_invoice["prod_3"] = $fdata;
//	prod_4
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 17;
	$fdata["strName"] = "prod_4";
	$fdata["GoodName"] = "prod_4";
	$fdata["ownerTable"] = "purchase_invoice";
	$fdata["Label"] = GetFieldLabel("purchase_invoice","prod_4");
	$fdata["FieldType"] = 200;

	
	
	
			
		$fdata["bListPage"] = true;

		$fdata["bAddPage"] = true;

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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
			$edata["EditParams"].= " maxlength=250";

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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings




	$tdatapurchase_invoice["prod_4"] = $fdata;
//	prod_5
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 18;
	$fdata["strName"] = "prod_5";
	$fdata["GoodName"] = "prod_5";
	$fdata["ownerTable"] = "purchase_invoice";
	$fdata["Label"] = GetFieldLabel("purchase_invoice","prod_5");
	$fdata["FieldType"] = 200;

	
	
	
			
		$fdata["bListPage"] = true;

		$fdata["bAddPage"] = true;

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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
			$edata["EditParams"].= " maxlength=250";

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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings




	$tdatapurchase_invoice["prod_5"] = $fdata;
//	prod_6
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 19;
	$fdata["strName"] = "prod_6";
	$fdata["GoodName"] = "prod_6";
	$fdata["ownerTable"] = "purchase_invoice";
	$fdata["Label"] = GetFieldLabel("purchase_invoice","prod_6");
	$fdata["FieldType"] = 200;

	
	
	
			
		$fdata["bListPage"] = true;

		$fdata["bAddPage"] = true;

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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
			$edata["EditParams"].= " maxlength=250";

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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings




	$tdatapurchase_invoice["prod_6"] = $fdata;
//	prod_7
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 20;
	$fdata["strName"] = "prod_7";
	$fdata["GoodName"] = "prod_7";
	$fdata["ownerTable"] = "purchase_invoice";
	$fdata["Label"] = GetFieldLabel("purchase_invoice","prod_7");
	$fdata["FieldType"] = 200;

	
	
	
			
		$fdata["bListPage"] = true;

		$fdata["bAddPage"] = true;

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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
			$edata["EditParams"].= " maxlength=250";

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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings




	$tdatapurchase_invoice["prod_7"] = $fdata;
//	prod_8
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 21;
	$fdata["strName"] = "prod_8";
	$fdata["GoodName"] = "prod_8";
	$fdata["ownerTable"] = "purchase_invoice";
	$fdata["Label"] = GetFieldLabel("purchase_invoice","prod_8");
	$fdata["FieldType"] = 200;

	
	
	
			
		$fdata["bListPage"] = true;

		$fdata["bAddPage"] = true;

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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
			$edata["EditParams"].= " maxlength=250";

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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings




	$tdatapurchase_invoice["prod_8"] = $fdata;
//	prod_1_qty
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 22;
	$fdata["strName"] = "prod_1_qty";
	$fdata["GoodName"] = "prod_1_qty";
	$fdata["ownerTable"] = "purchase_invoice";
	$fdata["Label"] = GetFieldLabel("purchase_invoice","prod_1_qty");
	$fdata["FieldType"] = 200;

	
	
	
			
		$fdata["bListPage"] = true;

		$fdata["bAddPage"] = true;

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings




	$tdatapurchase_invoice["prod_1_qty"] = $fdata;
//	prod_2_qty
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 23;
	$fdata["strName"] = "prod_2_qty";
	$fdata["GoodName"] = "prod_2_qty";
	$fdata["ownerTable"] = "purchase_invoice";
	$fdata["Label"] = GetFieldLabel("purchase_invoice","prod_2_qty");
	$fdata["FieldType"] = 200;

	
	
	
			
		$fdata["bListPage"] = true;

		$fdata["bAddPage"] = true;

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings




	$tdatapurchase_invoice["prod_2_qty"] = $fdata;
//	prod_3_qty
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 24;
	$fdata["strName"] = "prod_3_qty";
	$fdata["GoodName"] = "prod_3_qty";
	$fdata["ownerTable"] = "purchase_invoice";
	$fdata["Label"] = GetFieldLabel("purchase_invoice","prod_3_qty");
	$fdata["FieldType"] = 200;

	
	
	
			
		$fdata["bListPage"] = true;

		$fdata["bAddPage"] = true;

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings




	$tdatapurchase_invoice["prod_3_qty"] = $fdata;
//	prod_4_qty
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 25;
	$fdata["strName"] = "prod_4_qty";
	$fdata["GoodName"] = "prod_4_qty";
	$fdata["ownerTable"] = "purchase_invoice";
	$fdata["Label"] = GetFieldLabel("purchase_invoice","prod_4_qty");
	$fdata["FieldType"] = 200;

	
	
	
			
		$fdata["bListPage"] = true;

		$fdata["bAddPage"] = true;

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings




	$tdatapurchase_invoice["prod_4_qty"] = $fdata;
//	prod_5_qty
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 26;
	$fdata["strName"] = "prod_5_qty";
	$fdata["GoodName"] = "prod_5_qty";
	$fdata["ownerTable"] = "purchase_invoice";
	$fdata["Label"] = GetFieldLabel("purchase_invoice","prod_5_qty");
	$fdata["FieldType"] = 200;

	
	
	
			
		$fdata["bListPage"] = true;

		$fdata["bAddPage"] = true;

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings




	$tdatapurchase_invoice["prod_5_qty"] = $fdata;
//	prod_6_qty
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 27;
	$fdata["strName"] = "prod_6_qty";
	$fdata["GoodName"] = "prod_6_qty";
	$fdata["ownerTable"] = "purchase_invoice";
	$fdata["Label"] = GetFieldLabel("purchase_invoice","prod_6_qty");
	$fdata["FieldType"] = 200;

	
	
	
			
		$fdata["bListPage"] = true;

		$fdata["bAddPage"] = true;

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings




	$tdatapurchase_invoice["prod_6_qty"] = $fdata;
//	prod_7_qty
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 28;
	$fdata["strName"] = "prod_7_qty";
	$fdata["GoodName"] = "prod_7_qty";
	$fdata["ownerTable"] = "purchase_invoice";
	$fdata["Label"] = GetFieldLabel("purchase_invoice","prod_7_qty");
	$fdata["FieldType"] = 200;

	
	
	
			
		$fdata["bListPage"] = true;

		$fdata["bAddPage"] = true;

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings




	$tdatapurchase_invoice["prod_7_qty"] = $fdata;
//	prod_8_qty
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 29;
	$fdata["strName"] = "prod_8_qty";
	$fdata["GoodName"] = "prod_8_qty";
	$fdata["ownerTable"] = "purchase_invoice";
	$fdata["Label"] = GetFieldLabel("purchase_invoice","prod_8_qty");
	$fdata["FieldType"] = 200;

	
	
	
			
		$fdata["bListPage"] = true;

		$fdata["bAddPage"] = true;

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings




	$tdatapurchase_invoice["prod_8_qty"] = $fdata;
//	prod_1_unit
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 30;
	$fdata["strName"] = "prod_1_unit";
	$fdata["GoodName"] = "prod_1_unit";
	$fdata["ownerTable"] = "purchase_invoice";
	$fdata["Label"] = GetFieldLabel("purchase_invoice","prod_1_unit");
	$fdata["FieldType"] = 200;

	
	
	
			
		$fdata["bListPage"] = true;

		$fdata["bAddPage"] = true;

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings




	$tdatapurchase_invoice["prod_1_unit"] = $fdata;
//	prod_2_unit
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 31;
	$fdata["strName"] = "prod_2_unit";
	$fdata["GoodName"] = "prod_2_unit";
	$fdata["ownerTable"] = "purchase_invoice";
	$fdata["Label"] = GetFieldLabel("purchase_invoice","prod_2_unit");
	$fdata["FieldType"] = 200;

	
	
	
			
		$fdata["bListPage"] = true;

		$fdata["bAddPage"] = true;

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings




	$tdatapurchase_invoice["prod_2_unit"] = $fdata;
//	prod_3_unit
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 32;
	$fdata["strName"] = "prod_3_unit";
	$fdata["GoodName"] = "prod_3_unit";
	$fdata["ownerTable"] = "purchase_invoice";
	$fdata["Label"] = GetFieldLabel("purchase_invoice","prod_3_unit");
	$fdata["FieldType"] = 200;

	
	
	
			
		$fdata["bListPage"] = true;

		$fdata["bAddPage"] = true;

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings




	$tdatapurchase_invoice["prod_3_unit"] = $fdata;
//	prod_4_unit
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 33;
	$fdata["strName"] = "prod_4_unit";
	$fdata["GoodName"] = "prod_4_unit";
	$fdata["ownerTable"] = "purchase_invoice";
	$fdata["Label"] = GetFieldLabel("purchase_invoice","prod_4_unit");
	$fdata["FieldType"] = 200;

	
	
	
			
		$fdata["bListPage"] = true;

		$fdata["bAddPage"] = true;

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings




	$tdatapurchase_invoice["prod_4_unit"] = $fdata;
//	prod_5_unit
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 34;
	$fdata["strName"] = "prod_5_unit";
	$fdata["GoodName"] = "prod_5_unit";
	$fdata["ownerTable"] = "purchase_invoice";
	$fdata["Label"] = GetFieldLabel("purchase_invoice","prod_5_unit");
	$fdata["FieldType"] = 200;

	
	
	
			
		$fdata["bListPage"] = true;

		$fdata["bAddPage"] = true;

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings




	$tdatapurchase_invoice["prod_5_unit"] = $fdata;
//	prod_6_unit
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 35;
	$fdata["strName"] = "prod_6_unit";
	$fdata["GoodName"] = "prod_6_unit";
	$fdata["ownerTable"] = "purchase_invoice";
	$fdata["Label"] = GetFieldLabel("purchase_invoice","prod_6_unit");
	$fdata["FieldType"] = 200;

	
	
	
			
		$fdata["bListPage"] = true;

		$fdata["bAddPage"] = true;

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings




	$tdatapurchase_invoice["prod_6_unit"] = $fdata;
//	prod_7_unit
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 36;
	$fdata["strName"] = "prod_7_unit";
	$fdata["GoodName"] = "prod_7_unit";
	$fdata["ownerTable"] = "purchase_invoice";
	$fdata["Label"] = GetFieldLabel("purchase_invoice","prod_7_unit");
	$fdata["FieldType"] = 200;

	
	
	
			
		$fdata["bListPage"] = true;

		$fdata["bAddPage"] = true;

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings




	$tdatapurchase_invoice["prod_7_unit"] = $fdata;
//	prod_8_unit
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 37;
	$fdata["strName"] = "prod_8_unit";
	$fdata["GoodName"] = "prod_8_unit";
	$fdata["ownerTable"] = "purchase_invoice";
	$fdata["Label"] = GetFieldLabel("purchase_invoice","prod_8_unit");
	$fdata["FieldType"] = 200;

	
	
	
			
		$fdata["bListPage"] = true;

		$fdata["bAddPage"] = true;

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings




	$tdatapurchase_invoice["prod_8_unit"] = $fdata;
//	prod_1_rate
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 38;
	$fdata["strName"] = "prod_1_rate";
	$fdata["GoodName"] = "prod_1_rate";
	$fdata["ownerTable"] = "purchase_invoice";
	$fdata["Label"] = GetFieldLabel("purchase_invoice","prod_1_rate");
	$fdata["FieldType"] = 200;

	
	
	
			
		$fdata["bListPage"] = true;

		$fdata["bAddPage"] = true;

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings




	$tdatapurchase_invoice["prod_1_rate"] = $fdata;
//	prod_2_rate
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 39;
	$fdata["strName"] = "prod_2_rate";
	$fdata["GoodName"] = "prod_2_rate";
	$fdata["ownerTable"] = "purchase_invoice";
	$fdata["Label"] = GetFieldLabel("purchase_invoice","prod_2_rate");
	$fdata["FieldType"] = 200;

	
	
	
			
		$fdata["bListPage"] = true;

		$fdata["bAddPage"] = true;

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings




	$tdatapurchase_invoice["prod_2_rate"] = $fdata;
//	prod_3_rate
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 40;
	$fdata["strName"] = "prod_3_rate";
	$fdata["GoodName"] = "prod_3_rate";
	$fdata["ownerTable"] = "purchase_invoice";
	$fdata["Label"] = GetFieldLabel("purchase_invoice","prod_3_rate");
	$fdata["FieldType"] = 200;

	
	
	
			
		$fdata["bListPage"] = true;

		$fdata["bAddPage"] = true;

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings




	$tdatapurchase_invoice["prod_3_rate"] = $fdata;
//	prod_4_rate
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 41;
	$fdata["strName"] = "prod_4_rate";
	$fdata["GoodName"] = "prod_4_rate";
	$fdata["ownerTable"] = "purchase_invoice";
	$fdata["Label"] = GetFieldLabel("purchase_invoice","prod_4_rate");
	$fdata["FieldType"] = 200;

	
	
	
			
		$fdata["bListPage"] = true;

		$fdata["bAddPage"] = true;

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings




	$tdatapurchase_invoice["prod_4_rate"] = $fdata;
//	prod_5_rate
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 42;
	$fdata["strName"] = "prod_5_rate";
	$fdata["GoodName"] = "prod_5_rate";
	$fdata["ownerTable"] = "purchase_invoice";
	$fdata["Label"] = GetFieldLabel("purchase_invoice","prod_5_rate");
	$fdata["FieldType"] = 200;

	
	
	
			
		$fdata["bListPage"] = true;

		$fdata["bAddPage"] = true;

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings




	$tdatapurchase_invoice["prod_5_rate"] = $fdata;
//	prod_6_rate
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 43;
	$fdata["strName"] = "prod_6_rate";
	$fdata["GoodName"] = "prod_6_rate";
	$fdata["ownerTable"] = "purchase_invoice";
	$fdata["Label"] = GetFieldLabel("purchase_invoice","prod_6_rate");
	$fdata["FieldType"] = 200;

	
	
	
			
		$fdata["bListPage"] = true;

		$fdata["bAddPage"] = true;

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings




	$tdatapurchase_invoice["prod_6_rate"] = $fdata;
//	prod_7_rate
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 44;
	$fdata["strName"] = "prod_7_rate";
	$fdata["GoodName"] = "prod_7_rate";
	$fdata["ownerTable"] = "purchase_invoice";
	$fdata["Label"] = GetFieldLabel("purchase_invoice","prod_7_rate");
	$fdata["FieldType"] = 200;

	
	
	
			
		$fdata["bListPage"] = true;

		$fdata["bAddPage"] = true;

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings




	$tdatapurchase_invoice["prod_7_rate"] = $fdata;
//	prod_8_rate
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 45;
	$fdata["strName"] = "prod_8_rate";
	$fdata["GoodName"] = "prod_8_rate";
	$fdata["ownerTable"] = "purchase_invoice";
	$fdata["Label"] = GetFieldLabel("purchase_invoice","prod_8_rate");
	$fdata["FieldType"] = 200;

	
	
	
			
		$fdata["bListPage"] = true;

		$fdata["bAddPage"] = true;

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings




	$tdatapurchase_invoice["prod_8_rate"] = $fdata;
//	prod_1_total
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 46;
	$fdata["strName"] = "prod_1_total";
	$fdata["GoodName"] = "prod_1_total";
	$fdata["ownerTable"] = "purchase_invoice";
	$fdata["Label"] = GetFieldLabel("purchase_invoice","prod_1_total");
	$fdata["FieldType"] = 200;

	
	
	
			
		$fdata["bListPage"] = true;

		$fdata["bAddPage"] = true;

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings




	$tdatapurchase_invoice["prod_1_total"] = $fdata;
//	prod_2_total
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 47;
	$fdata["strName"] = "prod_2_total";
	$fdata["GoodName"] = "prod_2_total";
	$fdata["ownerTable"] = "purchase_invoice";
	$fdata["Label"] = GetFieldLabel("purchase_invoice","prod_2_total");
	$fdata["FieldType"] = 200;

	
	
	
			
		$fdata["bListPage"] = true;

		$fdata["bAddPage"] = true;

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings




	$tdatapurchase_invoice["prod_2_total"] = $fdata;
//	prod_3_total
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 48;
	$fdata["strName"] = "prod_3_total";
	$fdata["GoodName"] = "prod_3_total";
	$fdata["ownerTable"] = "purchase_invoice";
	$fdata["Label"] = GetFieldLabel("purchase_invoice","prod_3_total");
	$fdata["FieldType"] = 200;

	
	
	
			
		$fdata["bListPage"] = true;

		$fdata["bAddPage"] = true;

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings




	$tdatapurchase_invoice["prod_3_total"] = $fdata;
//	prod_4_total
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 49;
	$fdata["strName"] = "prod_4_total";
	$fdata["GoodName"] = "prod_4_total";
	$fdata["ownerTable"] = "purchase_invoice";
	$fdata["Label"] = GetFieldLabel("purchase_invoice","prod_4_total");
	$fdata["FieldType"] = 200;

	
	
	
			
		$fdata["bListPage"] = true;

		$fdata["bAddPage"] = true;

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings




	$tdatapurchase_invoice["prod_4_total"] = $fdata;
//	prod_5_total
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 50;
	$fdata["strName"] = "prod_5_total";
	$fdata["GoodName"] = "prod_5_total";
	$fdata["ownerTable"] = "purchase_invoice";
	$fdata["Label"] = GetFieldLabel("purchase_invoice","prod_5_total");
	$fdata["FieldType"] = 200;

	
	
	
			
		$fdata["bListPage"] = true;

		$fdata["bAddPage"] = true;

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings




	$tdatapurchase_invoice["prod_5_total"] = $fdata;
//	prod_6_total
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 51;
	$fdata["strName"] = "prod_6_total";
	$fdata["GoodName"] = "prod_6_total";
	$fdata["ownerTable"] = "purchase_invoice";
	$fdata["Label"] = GetFieldLabel("purchase_invoice","prod_6_total");
	$fdata["FieldType"] = 200;

	
	
	
			
		$fdata["bListPage"] = true;

		$fdata["bAddPage"] = true;

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings




	$tdatapurchase_invoice["prod_6_total"] = $fdata;
//	prod_7_total
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 52;
	$fdata["strName"] = "prod_7_total";
	$fdata["GoodName"] = "prod_7_total";
	$fdata["ownerTable"] = "purchase_invoice";
	$fdata["Label"] = GetFieldLabel("purchase_invoice","prod_7_total");
	$fdata["FieldType"] = 200;

	
	
	
			
		$fdata["bListPage"] = true;

		$fdata["bAddPage"] = true;

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings




	$tdatapurchase_invoice["prod_7_total"] = $fdata;
//	prod_8_total
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 53;
	$fdata["strName"] = "prod_8_total";
	$fdata["GoodName"] = "prod_8_total";
	$fdata["ownerTable"] = "purchase_invoice";
	$fdata["Label"] = GetFieldLabel("purchase_invoice","prod_8_total");
	$fdata["FieldType"] = 200;

	
	
	
			
		$fdata["bListPage"] = true;

		$fdata["bAddPage"] = true;

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings




	$tdatapurchase_invoice["prod_8_total"] = $fdata;
//	total
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 54;
	$fdata["strName"] = "total";
	$fdata["GoodName"] = "total";
	$fdata["ownerTable"] = "purchase_invoice";
	$fdata["Label"] = GetFieldLabel("purchase_invoice","total");
	$fdata["FieldType"] = 200;

	
	
	
			
		$fdata["bListPage"] = true;

		$fdata["bAddPage"] = true;

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings




	$tdatapurchase_invoice["total"] = $fdata;
//	vat_value
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 55;
	$fdata["strName"] = "vat_value";
	$fdata["GoodName"] = "vat_value";
	$fdata["ownerTable"] = "purchase_invoice";
	$fdata["Label"] = GetFieldLabel("purchase_invoice","vat_value");
	$fdata["FieldType"] = 200;

	
	
	
			
		$fdata["bListPage"] = true;

		$fdata["bAddPage"] = true;

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
		$fdata["strField"] = "vat_value";

		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "vat_value";

	
	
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
			$edata["EditParams"].= " maxlength=5";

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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings




	$tdatapurchase_invoice["vat_value"] = $fdata;
//	vat_amt
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 56;
	$fdata["strName"] = "vat_amt";
	$fdata["GoodName"] = "vat_amt";
	$fdata["ownerTable"] = "purchase_invoice";
	$fdata["Label"] = GetFieldLabel("purchase_invoice","vat_amt");
	$fdata["FieldType"] = 200;

	
	
	
			
		$fdata["bListPage"] = true;

		$fdata["bAddPage"] = true;

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings




	$tdatapurchase_invoice["vat_amt"] = $fdata;
//	shipping_chgs
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 57;
	$fdata["strName"] = "shipping_chgs";
	$fdata["GoodName"] = "shipping_chgs";
	$fdata["ownerTable"] = "purchase_invoice";
	$fdata["Label"] = GetFieldLabel("purchase_invoice","shipping_chgs");
	$fdata["FieldType"] = 200;

	
	
	
			
		$fdata["bListPage"] = true;

		$fdata["bAddPage"] = true;

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
		$fdata["strField"] = "shipping_chgs";

		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "shipping_chgs";

	
	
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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings




	$tdatapurchase_invoice["shipping_chgs"] = $fdata;
//	grand_total
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 58;
	$fdata["strName"] = "grand_total";
	$fdata["GoodName"] = "grand_total";
	$fdata["ownerTable"] = "purchase_invoice";
	$fdata["Label"] = GetFieldLabel("purchase_invoice","grand_total");
	$fdata["FieldType"] = 200;

	
	
	
			
		$fdata["bListPage"] = true;

		$fdata["bAddPage"] = true;

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings




	$tdatapurchase_invoice["grand_total"] = $fdata;
//	rupees_in_words
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 59;
	$fdata["strName"] = "rupees_in_words";
	$fdata["GoodName"] = "rupees_in_words";
	$fdata["ownerTable"] = "purchase_invoice";
	$fdata["Label"] = GetFieldLabel("purchase_invoice","rupees_in_words");
	$fdata["FieldType"] = 200;

	
	
	
			
		$fdata["bListPage"] = true;

		$fdata["bAddPage"] = true;

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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
			$edata["EditParams"].= " maxlength=255";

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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings




	$tdatapurchase_invoice["rupees_in_words"] = $fdata;


$tables_data["purchase_invoice"]=&$tdatapurchase_invoice;
$field_labels["purchase_invoice"] = &$fieldLabelspurchase_invoice;
$fieldToolTips["purchase_invoice"] = &$fieldToolTipspurchase_invoice;
$placeHolders["purchase_invoice"] = &$placeHolderspurchase_invoice;
$page_titles["purchase_invoice"] = &$pageTitlespurchase_invoice;

// -----------------start  prepare master-details data arrays ------------------------------//
// tables which are detail tables for current table (master)
$detailsTablesData["purchase_invoice"] = array();

// tables which are master tables for current table (detail)
$masterTablesData["purchase_invoice"] = array();


// -----------------end  prepare master-details data arrays ------------------------------//

require_once(getabspath("classes/sql.php"));










function createSqlQuery_purchase_invoice()
{
$proto0=array();
$proto0["m_strHead"] = "SELECT";
$proto0["m_strFieldList"] = "id,  	seller,  	po_date,  	po_no,  	shipping_address,  	s1,  	s2,  	s3,  	s4,  	s5,  	s6,  	s7,  	s8,  	prod_1,  	prod_2,  	prod_3,  	prod_4,  	prod_5,  	prod_6,  	prod_7,  	prod_8,  	prod_1_qty,  	prod_2_qty,  	prod_3_qty,  	prod_4_qty,  	prod_5_qty,  	prod_6_qty,  	prod_7_qty,  	prod_8_qty,  	prod_1_unit,  	prod_2_unit,  	prod_3_unit,  	prod_4_unit,  	prod_5_unit,  	prod_6_unit,  	prod_7_unit,  	prod_8_unit,  	prod_1_rate,  	prod_2_rate,  	prod_3_rate,  	prod_4_rate,  	prod_5_rate,  	prod_6_rate,  	prod_7_rate,  	prod_8_rate,  	prod_1_total,  	prod_2_total,  	prod_3_total,  	prod_4_total,  	prod_5_total,  	prod_6_total,  	prod_7_total,  	prod_8_total,  	total,  	vat_value,  	vat_amt,  	shipping_chgs,  	grand_total,  	rupees_in_words";
$proto0["m_strFrom"] = "FROM purchase_invoice";
$proto0["m_strWhere"] = "";
$proto0["m_strOrderBy"] = "";
$proto0["m_strTail"] = "";
	
		;
			$proto0["cipherer"] = null;
$proto2=array();
$proto2["m_sql"] = "";
$proto2["m_uniontype"] = "SQLL_UNKNOWN";
	$obj = new SQLNonParsed(array(
	"m_sql" => ""
));

$proto2["m_column"]=$obj;
$proto2["m_contained"] = array();
$proto2["m_strCase"] = "";
$proto2["m_havingmode"] = false;
$proto2["m_inBrackets"] = false;
$proto2["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto2);

$proto0["m_where"] = $obj;
$proto4=array();
$proto4["m_sql"] = "";
$proto4["m_uniontype"] = "SQLL_UNKNOWN";
	$obj = new SQLNonParsed(array(
	"m_sql" => ""
));

$proto4["m_column"]=$obj;
$proto4["m_contained"] = array();
$proto4["m_strCase"] = "";
$proto4["m_havingmode"] = false;
$proto4["m_inBrackets"] = false;
$proto4["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto4);

$proto0["m_having"] = $obj;
$proto0["m_fieldlist"] = array();
						$proto6=array();
			$obj = new SQLField(array(
	"m_strName" => "id",
	"m_strTable" => "purchase_invoice",
	"m_srcTableName" => "purchase_invoice"
));

$proto6["m_sql"] = "id";
$proto6["m_srcTableName"] = "purchase_invoice";
$proto6["m_expr"]=$obj;
$proto6["m_alias"] = "";
$obj = new SQLFieldListItem($proto6);

$proto0["m_fieldlist"][]=$obj;
						$proto8=array();
			$obj = new SQLField(array(
	"m_strName" => "seller",
	"m_strTable" => "purchase_invoice",
	"m_srcTableName" => "purchase_invoice"
));

$proto8["m_sql"] = "seller";
$proto8["m_srcTableName"] = "purchase_invoice";
$proto8["m_expr"]=$obj;
$proto8["m_alias"] = "";
$obj = new SQLFieldListItem($proto8);

$proto0["m_fieldlist"][]=$obj;
						$proto10=array();
			$obj = new SQLField(array(
	"m_strName" => "po_date",
	"m_strTable" => "purchase_invoice",
	"m_srcTableName" => "purchase_invoice"
));

$proto10["m_sql"] = "po_date";
$proto10["m_srcTableName"] = "purchase_invoice";
$proto10["m_expr"]=$obj;
$proto10["m_alias"] = "";
$obj = new SQLFieldListItem($proto10);

$proto0["m_fieldlist"][]=$obj;
						$proto12=array();
			$obj = new SQLField(array(
	"m_strName" => "po_no",
	"m_strTable" => "purchase_invoice",
	"m_srcTableName" => "purchase_invoice"
));

$proto12["m_sql"] = "po_no";
$proto12["m_srcTableName"] = "purchase_invoice";
$proto12["m_expr"]=$obj;
$proto12["m_alias"] = "";
$obj = new SQLFieldListItem($proto12);

$proto0["m_fieldlist"][]=$obj;
						$proto14=array();
			$obj = new SQLField(array(
	"m_strName" => "shipping_address",
	"m_strTable" => "purchase_invoice",
	"m_srcTableName" => "purchase_invoice"
));

$proto14["m_sql"] = "shipping_address";
$proto14["m_srcTableName"] = "purchase_invoice";
$proto14["m_expr"]=$obj;
$proto14["m_alias"] = "";
$obj = new SQLFieldListItem($proto14);

$proto0["m_fieldlist"][]=$obj;
						$proto16=array();
			$obj = new SQLField(array(
	"m_strName" => "s1",
	"m_strTable" => "purchase_invoice",
	"m_srcTableName" => "purchase_invoice"
));

$proto16["m_sql"] = "s1";
$proto16["m_srcTableName"] = "purchase_invoice";
$proto16["m_expr"]=$obj;
$proto16["m_alias"] = "";
$obj = new SQLFieldListItem($proto16);

$proto0["m_fieldlist"][]=$obj;
						$proto18=array();
			$obj = new SQLField(array(
	"m_strName" => "s2",
	"m_strTable" => "purchase_invoice",
	"m_srcTableName" => "purchase_invoice"
));

$proto18["m_sql"] = "s2";
$proto18["m_srcTableName"] = "purchase_invoice";
$proto18["m_expr"]=$obj;
$proto18["m_alias"] = "";
$obj = new SQLFieldListItem($proto18);

$proto0["m_fieldlist"][]=$obj;
						$proto20=array();
			$obj = new SQLField(array(
	"m_strName" => "s3",
	"m_strTable" => "purchase_invoice",
	"m_srcTableName" => "purchase_invoice"
));

$proto20["m_sql"] = "s3";
$proto20["m_srcTableName"] = "purchase_invoice";
$proto20["m_expr"]=$obj;
$proto20["m_alias"] = "";
$obj = new SQLFieldListItem($proto20);

$proto0["m_fieldlist"][]=$obj;
						$proto22=array();
			$obj = new SQLField(array(
	"m_strName" => "s4",
	"m_strTable" => "purchase_invoice",
	"m_srcTableName" => "purchase_invoice"
));

$proto22["m_sql"] = "s4";
$proto22["m_srcTableName"] = "purchase_invoice";
$proto22["m_expr"]=$obj;
$proto22["m_alias"] = "";
$obj = new SQLFieldListItem($proto22);

$proto0["m_fieldlist"][]=$obj;
						$proto24=array();
			$obj = new SQLField(array(
	"m_strName" => "s5",
	"m_strTable" => "purchase_invoice",
	"m_srcTableName" => "purchase_invoice"
));

$proto24["m_sql"] = "s5";
$proto24["m_srcTableName"] = "purchase_invoice";
$proto24["m_expr"]=$obj;
$proto24["m_alias"] = "";
$obj = new SQLFieldListItem($proto24);

$proto0["m_fieldlist"][]=$obj;
						$proto26=array();
			$obj = new SQLField(array(
	"m_strName" => "s6",
	"m_strTable" => "purchase_invoice",
	"m_srcTableName" => "purchase_invoice"
));

$proto26["m_sql"] = "s6";
$proto26["m_srcTableName"] = "purchase_invoice";
$proto26["m_expr"]=$obj;
$proto26["m_alias"] = "";
$obj = new SQLFieldListItem($proto26);

$proto0["m_fieldlist"][]=$obj;
						$proto28=array();
			$obj = new SQLField(array(
	"m_strName" => "s7",
	"m_strTable" => "purchase_invoice",
	"m_srcTableName" => "purchase_invoice"
));

$proto28["m_sql"] = "s7";
$proto28["m_srcTableName"] = "purchase_invoice";
$proto28["m_expr"]=$obj;
$proto28["m_alias"] = "";
$obj = new SQLFieldListItem($proto28);

$proto0["m_fieldlist"][]=$obj;
						$proto30=array();
			$obj = new SQLField(array(
	"m_strName" => "s8",
	"m_strTable" => "purchase_invoice",
	"m_srcTableName" => "purchase_invoice"
));

$proto30["m_sql"] = "s8";
$proto30["m_srcTableName"] = "purchase_invoice";
$proto30["m_expr"]=$obj;
$proto30["m_alias"] = "";
$obj = new SQLFieldListItem($proto30);

$proto0["m_fieldlist"][]=$obj;
						$proto32=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_1",
	"m_strTable" => "purchase_invoice",
	"m_srcTableName" => "purchase_invoice"
));

$proto32["m_sql"] = "prod_1";
$proto32["m_srcTableName"] = "purchase_invoice";
$proto32["m_expr"]=$obj;
$proto32["m_alias"] = "";
$obj = new SQLFieldListItem($proto32);

$proto0["m_fieldlist"][]=$obj;
						$proto34=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_2",
	"m_strTable" => "purchase_invoice",
	"m_srcTableName" => "purchase_invoice"
));

$proto34["m_sql"] = "prod_2";
$proto34["m_srcTableName"] = "purchase_invoice";
$proto34["m_expr"]=$obj;
$proto34["m_alias"] = "";
$obj = new SQLFieldListItem($proto34);

$proto0["m_fieldlist"][]=$obj;
						$proto36=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_3",
	"m_strTable" => "purchase_invoice",
	"m_srcTableName" => "purchase_invoice"
));

$proto36["m_sql"] = "prod_3";
$proto36["m_srcTableName"] = "purchase_invoice";
$proto36["m_expr"]=$obj;
$proto36["m_alias"] = "";
$obj = new SQLFieldListItem($proto36);

$proto0["m_fieldlist"][]=$obj;
						$proto38=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_4",
	"m_strTable" => "purchase_invoice",
	"m_srcTableName" => "purchase_invoice"
));

$proto38["m_sql"] = "prod_4";
$proto38["m_srcTableName"] = "purchase_invoice";
$proto38["m_expr"]=$obj;
$proto38["m_alias"] = "";
$obj = new SQLFieldListItem($proto38);

$proto0["m_fieldlist"][]=$obj;
						$proto40=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_5",
	"m_strTable" => "purchase_invoice",
	"m_srcTableName" => "purchase_invoice"
));

$proto40["m_sql"] = "prod_5";
$proto40["m_srcTableName"] = "purchase_invoice";
$proto40["m_expr"]=$obj;
$proto40["m_alias"] = "";
$obj = new SQLFieldListItem($proto40);

$proto0["m_fieldlist"][]=$obj;
						$proto42=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_6",
	"m_strTable" => "purchase_invoice",
	"m_srcTableName" => "purchase_invoice"
));

$proto42["m_sql"] = "prod_6";
$proto42["m_srcTableName"] = "purchase_invoice";
$proto42["m_expr"]=$obj;
$proto42["m_alias"] = "";
$obj = new SQLFieldListItem($proto42);

$proto0["m_fieldlist"][]=$obj;
						$proto44=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_7",
	"m_strTable" => "purchase_invoice",
	"m_srcTableName" => "purchase_invoice"
));

$proto44["m_sql"] = "prod_7";
$proto44["m_srcTableName"] = "purchase_invoice";
$proto44["m_expr"]=$obj;
$proto44["m_alias"] = "";
$obj = new SQLFieldListItem($proto44);

$proto0["m_fieldlist"][]=$obj;
						$proto46=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_8",
	"m_strTable" => "purchase_invoice",
	"m_srcTableName" => "purchase_invoice"
));

$proto46["m_sql"] = "prod_8";
$proto46["m_srcTableName"] = "purchase_invoice";
$proto46["m_expr"]=$obj;
$proto46["m_alias"] = "";
$obj = new SQLFieldListItem($proto46);

$proto0["m_fieldlist"][]=$obj;
						$proto48=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_1_qty",
	"m_strTable" => "purchase_invoice",
	"m_srcTableName" => "purchase_invoice"
));

$proto48["m_sql"] = "prod_1_qty";
$proto48["m_srcTableName"] = "purchase_invoice";
$proto48["m_expr"]=$obj;
$proto48["m_alias"] = "";
$obj = new SQLFieldListItem($proto48);

$proto0["m_fieldlist"][]=$obj;
						$proto50=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_2_qty",
	"m_strTable" => "purchase_invoice",
	"m_srcTableName" => "purchase_invoice"
));

$proto50["m_sql"] = "prod_2_qty";
$proto50["m_srcTableName"] = "purchase_invoice";
$proto50["m_expr"]=$obj;
$proto50["m_alias"] = "";
$obj = new SQLFieldListItem($proto50);

$proto0["m_fieldlist"][]=$obj;
						$proto52=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_3_qty",
	"m_strTable" => "purchase_invoice",
	"m_srcTableName" => "purchase_invoice"
));

$proto52["m_sql"] = "prod_3_qty";
$proto52["m_srcTableName"] = "purchase_invoice";
$proto52["m_expr"]=$obj;
$proto52["m_alias"] = "";
$obj = new SQLFieldListItem($proto52);

$proto0["m_fieldlist"][]=$obj;
						$proto54=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_4_qty",
	"m_strTable" => "purchase_invoice",
	"m_srcTableName" => "purchase_invoice"
));

$proto54["m_sql"] = "prod_4_qty";
$proto54["m_srcTableName"] = "purchase_invoice";
$proto54["m_expr"]=$obj;
$proto54["m_alias"] = "";
$obj = new SQLFieldListItem($proto54);

$proto0["m_fieldlist"][]=$obj;
						$proto56=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_5_qty",
	"m_strTable" => "purchase_invoice",
	"m_srcTableName" => "purchase_invoice"
));

$proto56["m_sql"] = "prod_5_qty";
$proto56["m_srcTableName"] = "purchase_invoice";
$proto56["m_expr"]=$obj;
$proto56["m_alias"] = "";
$obj = new SQLFieldListItem($proto56);

$proto0["m_fieldlist"][]=$obj;
						$proto58=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_6_qty",
	"m_strTable" => "purchase_invoice",
	"m_srcTableName" => "purchase_invoice"
));

$proto58["m_sql"] = "prod_6_qty";
$proto58["m_srcTableName"] = "purchase_invoice";
$proto58["m_expr"]=$obj;
$proto58["m_alias"] = "";
$obj = new SQLFieldListItem($proto58);

$proto0["m_fieldlist"][]=$obj;
						$proto60=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_7_qty",
	"m_strTable" => "purchase_invoice",
	"m_srcTableName" => "purchase_invoice"
));

$proto60["m_sql"] = "prod_7_qty";
$proto60["m_srcTableName"] = "purchase_invoice";
$proto60["m_expr"]=$obj;
$proto60["m_alias"] = "";
$obj = new SQLFieldListItem($proto60);

$proto0["m_fieldlist"][]=$obj;
						$proto62=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_8_qty",
	"m_strTable" => "purchase_invoice",
	"m_srcTableName" => "purchase_invoice"
));

$proto62["m_sql"] = "prod_8_qty";
$proto62["m_srcTableName"] = "purchase_invoice";
$proto62["m_expr"]=$obj;
$proto62["m_alias"] = "";
$obj = new SQLFieldListItem($proto62);

$proto0["m_fieldlist"][]=$obj;
						$proto64=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_1_unit",
	"m_strTable" => "purchase_invoice",
	"m_srcTableName" => "purchase_invoice"
));

$proto64["m_sql"] = "prod_1_unit";
$proto64["m_srcTableName"] = "purchase_invoice";
$proto64["m_expr"]=$obj;
$proto64["m_alias"] = "";
$obj = new SQLFieldListItem($proto64);

$proto0["m_fieldlist"][]=$obj;
						$proto66=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_2_unit",
	"m_strTable" => "purchase_invoice",
	"m_srcTableName" => "purchase_invoice"
));

$proto66["m_sql"] = "prod_2_unit";
$proto66["m_srcTableName"] = "purchase_invoice";
$proto66["m_expr"]=$obj;
$proto66["m_alias"] = "";
$obj = new SQLFieldListItem($proto66);

$proto0["m_fieldlist"][]=$obj;
						$proto68=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_3_unit",
	"m_strTable" => "purchase_invoice",
	"m_srcTableName" => "purchase_invoice"
));

$proto68["m_sql"] = "prod_3_unit";
$proto68["m_srcTableName"] = "purchase_invoice";
$proto68["m_expr"]=$obj;
$proto68["m_alias"] = "";
$obj = new SQLFieldListItem($proto68);

$proto0["m_fieldlist"][]=$obj;
						$proto70=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_4_unit",
	"m_strTable" => "purchase_invoice",
	"m_srcTableName" => "purchase_invoice"
));

$proto70["m_sql"] = "prod_4_unit";
$proto70["m_srcTableName"] = "purchase_invoice";
$proto70["m_expr"]=$obj;
$proto70["m_alias"] = "";
$obj = new SQLFieldListItem($proto70);

$proto0["m_fieldlist"][]=$obj;
						$proto72=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_5_unit",
	"m_strTable" => "purchase_invoice",
	"m_srcTableName" => "purchase_invoice"
));

$proto72["m_sql"] = "prod_5_unit";
$proto72["m_srcTableName"] = "purchase_invoice";
$proto72["m_expr"]=$obj;
$proto72["m_alias"] = "";
$obj = new SQLFieldListItem($proto72);

$proto0["m_fieldlist"][]=$obj;
						$proto74=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_6_unit",
	"m_strTable" => "purchase_invoice",
	"m_srcTableName" => "purchase_invoice"
));

$proto74["m_sql"] = "prod_6_unit";
$proto74["m_srcTableName"] = "purchase_invoice";
$proto74["m_expr"]=$obj;
$proto74["m_alias"] = "";
$obj = new SQLFieldListItem($proto74);

$proto0["m_fieldlist"][]=$obj;
						$proto76=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_7_unit",
	"m_strTable" => "purchase_invoice",
	"m_srcTableName" => "purchase_invoice"
));

$proto76["m_sql"] = "prod_7_unit";
$proto76["m_srcTableName"] = "purchase_invoice";
$proto76["m_expr"]=$obj;
$proto76["m_alias"] = "";
$obj = new SQLFieldListItem($proto76);

$proto0["m_fieldlist"][]=$obj;
						$proto78=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_8_unit",
	"m_strTable" => "purchase_invoice",
	"m_srcTableName" => "purchase_invoice"
));

$proto78["m_sql"] = "prod_8_unit";
$proto78["m_srcTableName"] = "purchase_invoice";
$proto78["m_expr"]=$obj;
$proto78["m_alias"] = "";
$obj = new SQLFieldListItem($proto78);

$proto0["m_fieldlist"][]=$obj;
						$proto80=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_1_rate",
	"m_strTable" => "purchase_invoice",
	"m_srcTableName" => "purchase_invoice"
));

$proto80["m_sql"] = "prod_1_rate";
$proto80["m_srcTableName"] = "purchase_invoice";
$proto80["m_expr"]=$obj;
$proto80["m_alias"] = "";
$obj = new SQLFieldListItem($proto80);

$proto0["m_fieldlist"][]=$obj;
						$proto82=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_2_rate",
	"m_strTable" => "purchase_invoice",
	"m_srcTableName" => "purchase_invoice"
));

$proto82["m_sql"] = "prod_2_rate";
$proto82["m_srcTableName"] = "purchase_invoice";
$proto82["m_expr"]=$obj;
$proto82["m_alias"] = "";
$obj = new SQLFieldListItem($proto82);

$proto0["m_fieldlist"][]=$obj;
						$proto84=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_3_rate",
	"m_strTable" => "purchase_invoice",
	"m_srcTableName" => "purchase_invoice"
));

$proto84["m_sql"] = "prod_3_rate";
$proto84["m_srcTableName"] = "purchase_invoice";
$proto84["m_expr"]=$obj;
$proto84["m_alias"] = "";
$obj = new SQLFieldListItem($proto84);

$proto0["m_fieldlist"][]=$obj;
						$proto86=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_4_rate",
	"m_strTable" => "purchase_invoice",
	"m_srcTableName" => "purchase_invoice"
));

$proto86["m_sql"] = "prod_4_rate";
$proto86["m_srcTableName"] = "purchase_invoice";
$proto86["m_expr"]=$obj;
$proto86["m_alias"] = "";
$obj = new SQLFieldListItem($proto86);

$proto0["m_fieldlist"][]=$obj;
						$proto88=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_5_rate",
	"m_strTable" => "purchase_invoice",
	"m_srcTableName" => "purchase_invoice"
));

$proto88["m_sql"] = "prod_5_rate";
$proto88["m_srcTableName"] = "purchase_invoice";
$proto88["m_expr"]=$obj;
$proto88["m_alias"] = "";
$obj = new SQLFieldListItem($proto88);

$proto0["m_fieldlist"][]=$obj;
						$proto90=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_6_rate",
	"m_strTable" => "purchase_invoice",
	"m_srcTableName" => "purchase_invoice"
));

$proto90["m_sql"] = "prod_6_rate";
$proto90["m_srcTableName"] = "purchase_invoice";
$proto90["m_expr"]=$obj;
$proto90["m_alias"] = "";
$obj = new SQLFieldListItem($proto90);

$proto0["m_fieldlist"][]=$obj;
						$proto92=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_7_rate",
	"m_strTable" => "purchase_invoice",
	"m_srcTableName" => "purchase_invoice"
));

$proto92["m_sql"] = "prod_7_rate";
$proto92["m_srcTableName"] = "purchase_invoice";
$proto92["m_expr"]=$obj;
$proto92["m_alias"] = "";
$obj = new SQLFieldListItem($proto92);

$proto0["m_fieldlist"][]=$obj;
						$proto94=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_8_rate",
	"m_strTable" => "purchase_invoice",
	"m_srcTableName" => "purchase_invoice"
));

$proto94["m_sql"] = "prod_8_rate";
$proto94["m_srcTableName"] = "purchase_invoice";
$proto94["m_expr"]=$obj;
$proto94["m_alias"] = "";
$obj = new SQLFieldListItem($proto94);

$proto0["m_fieldlist"][]=$obj;
						$proto96=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_1_total",
	"m_strTable" => "purchase_invoice",
	"m_srcTableName" => "purchase_invoice"
));

$proto96["m_sql"] = "prod_1_total";
$proto96["m_srcTableName"] = "purchase_invoice";
$proto96["m_expr"]=$obj;
$proto96["m_alias"] = "";
$obj = new SQLFieldListItem($proto96);

$proto0["m_fieldlist"][]=$obj;
						$proto98=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_2_total",
	"m_strTable" => "purchase_invoice",
	"m_srcTableName" => "purchase_invoice"
));

$proto98["m_sql"] = "prod_2_total";
$proto98["m_srcTableName"] = "purchase_invoice";
$proto98["m_expr"]=$obj;
$proto98["m_alias"] = "";
$obj = new SQLFieldListItem($proto98);

$proto0["m_fieldlist"][]=$obj;
						$proto100=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_3_total",
	"m_strTable" => "purchase_invoice",
	"m_srcTableName" => "purchase_invoice"
));

$proto100["m_sql"] = "prod_3_total";
$proto100["m_srcTableName"] = "purchase_invoice";
$proto100["m_expr"]=$obj;
$proto100["m_alias"] = "";
$obj = new SQLFieldListItem($proto100);

$proto0["m_fieldlist"][]=$obj;
						$proto102=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_4_total",
	"m_strTable" => "purchase_invoice",
	"m_srcTableName" => "purchase_invoice"
));

$proto102["m_sql"] = "prod_4_total";
$proto102["m_srcTableName"] = "purchase_invoice";
$proto102["m_expr"]=$obj;
$proto102["m_alias"] = "";
$obj = new SQLFieldListItem($proto102);

$proto0["m_fieldlist"][]=$obj;
						$proto104=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_5_total",
	"m_strTable" => "purchase_invoice",
	"m_srcTableName" => "purchase_invoice"
));

$proto104["m_sql"] = "prod_5_total";
$proto104["m_srcTableName"] = "purchase_invoice";
$proto104["m_expr"]=$obj;
$proto104["m_alias"] = "";
$obj = new SQLFieldListItem($proto104);

$proto0["m_fieldlist"][]=$obj;
						$proto106=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_6_total",
	"m_strTable" => "purchase_invoice",
	"m_srcTableName" => "purchase_invoice"
));

$proto106["m_sql"] = "prod_6_total";
$proto106["m_srcTableName"] = "purchase_invoice";
$proto106["m_expr"]=$obj;
$proto106["m_alias"] = "";
$obj = new SQLFieldListItem($proto106);

$proto0["m_fieldlist"][]=$obj;
						$proto108=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_7_total",
	"m_strTable" => "purchase_invoice",
	"m_srcTableName" => "purchase_invoice"
));

$proto108["m_sql"] = "prod_7_total";
$proto108["m_srcTableName"] = "purchase_invoice";
$proto108["m_expr"]=$obj;
$proto108["m_alias"] = "";
$obj = new SQLFieldListItem($proto108);

$proto0["m_fieldlist"][]=$obj;
						$proto110=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_8_total",
	"m_strTable" => "purchase_invoice",
	"m_srcTableName" => "purchase_invoice"
));

$proto110["m_sql"] = "prod_8_total";
$proto110["m_srcTableName"] = "purchase_invoice";
$proto110["m_expr"]=$obj;
$proto110["m_alias"] = "";
$obj = new SQLFieldListItem($proto110);

$proto0["m_fieldlist"][]=$obj;
						$proto112=array();
			$obj = new SQLField(array(
	"m_strName" => "total",
	"m_strTable" => "purchase_invoice",
	"m_srcTableName" => "purchase_invoice"
));

$proto112["m_sql"] = "total";
$proto112["m_srcTableName"] = "purchase_invoice";
$proto112["m_expr"]=$obj;
$proto112["m_alias"] = "";
$obj = new SQLFieldListItem($proto112);

$proto0["m_fieldlist"][]=$obj;
						$proto114=array();
			$obj = new SQLField(array(
	"m_strName" => "vat_value",
	"m_strTable" => "purchase_invoice",
	"m_srcTableName" => "purchase_invoice"
));

$proto114["m_sql"] = "vat_value";
$proto114["m_srcTableName"] = "purchase_invoice";
$proto114["m_expr"]=$obj;
$proto114["m_alias"] = "";
$obj = new SQLFieldListItem($proto114);

$proto0["m_fieldlist"][]=$obj;
						$proto116=array();
			$obj = new SQLField(array(
	"m_strName" => "vat_amt",
	"m_strTable" => "purchase_invoice",
	"m_srcTableName" => "purchase_invoice"
));

$proto116["m_sql"] = "vat_amt";
$proto116["m_srcTableName"] = "purchase_invoice";
$proto116["m_expr"]=$obj;
$proto116["m_alias"] = "";
$obj = new SQLFieldListItem($proto116);

$proto0["m_fieldlist"][]=$obj;
						$proto118=array();
			$obj = new SQLField(array(
	"m_strName" => "shipping_chgs",
	"m_strTable" => "purchase_invoice",
	"m_srcTableName" => "purchase_invoice"
));

$proto118["m_sql"] = "shipping_chgs";
$proto118["m_srcTableName"] = "purchase_invoice";
$proto118["m_expr"]=$obj;
$proto118["m_alias"] = "";
$obj = new SQLFieldListItem($proto118);

$proto0["m_fieldlist"][]=$obj;
						$proto120=array();
			$obj = new SQLField(array(
	"m_strName" => "grand_total",
	"m_strTable" => "purchase_invoice",
	"m_srcTableName" => "purchase_invoice"
));

$proto120["m_sql"] = "grand_total";
$proto120["m_srcTableName"] = "purchase_invoice";
$proto120["m_expr"]=$obj;
$proto120["m_alias"] = "";
$obj = new SQLFieldListItem($proto120);

$proto0["m_fieldlist"][]=$obj;
						$proto122=array();
			$obj = new SQLField(array(
	"m_strName" => "rupees_in_words",
	"m_strTable" => "purchase_invoice",
	"m_srcTableName" => "purchase_invoice"
));

$proto122["m_sql"] = "rupees_in_words";
$proto122["m_srcTableName"] = "purchase_invoice";
$proto122["m_expr"]=$obj;
$proto122["m_alias"] = "";
$obj = new SQLFieldListItem($proto122);

$proto0["m_fieldlist"][]=$obj;
$proto0["m_fromlist"] = array();
												$proto124=array();
$proto124["m_link"] = "SQLL_MAIN";
			$proto125=array();
$proto125["m_strName"] = "purchase_invoice";
$proto125["m_srcTableName"] = "purchase_invoice";
$proto125["m_columns"] = array();
$proto125["m_columns"][] = "id";
$proto125["m_columns"][] = "seller";
$proto125["m_columns"][] = "po_date";
$proto125["m_columns"][] = "po_no";
$proto125["m_columns"][] = "shipping_address";
$proto125["m_columns"][] = "s1";
$proto125["m_columns"][] = "s2";
$proto125["m_columns"][] = "s3";
$proto125["m_columns"][] = "s4";
$proto125["m_columns"][] = "s5";
$proto125["m_columns"][] = "s6";
$proto125["m_columns"][] = "s7";
$proto125["m_columns"][] = "s8";
$proto125["m_columns"][] = "prod_1";
$proto125["m_columns"][] = "prod_2";
$proto125["m_columns"][] = "prod_3";
$proto125["m_columns"][] = "prod_4";
$proto125["m_columns"][] = "prod_5";
$proto125["m_columns"][] = "prod_6";
$proto125["m_columns"][] = "prod_7";
$proto125["m_columns"][] = "prod_8";
$proto125["m_columns"][] = "prod_1_qty";
$proto125["m_columns"][] = "prod_2_qty";
$proto125["m_columns"][] = "prod_3_qty";
$proto125["m_columns"][] = "prod_4_qty";
$proto125["m_columns"][] = "prod_5_qty";
$proto125["m_columns"][] = "prod_6_qty";
$proto125["m_columns"][] = "prod_7_qty";
$proto125["m_columns"][] = "prod_8_qty";
$proto125["m_columns"][] = "prod_1_unit";
$proto125["m_columns"][] = "prod_2_unit";
$proto125["m_columns"][] = "prod_3_unit";
$proto125["m_columns"][] = "prod_4_unit";
$proto125["m_columns"][] = "prod_5_unit";
$proto125["m_columns"][] = "prod_6_unit";
$proto125["m_columns"][] = "prod_7_unit";
$proto125["m_columns"][] = "prod_8_unit";
$proto125["m_columns"][] = "prod_1_rate";
$proto125["m_columns"][] = "prod_2_rate";
$proto125["m_columns"][] = "prod_3_rate";
$proto125["m_columns"][] = "prod_4_rate";
$proto125["m_columns"][] = "prod_5_rate";
$proto125["m_columns"][] = "prod_6_rate";
$proto125["m_columns"][] = "prod_7_rate";
$proto125["m_columns"][] = "prod_8_rate";
$proto125["m_columns"][] = "prod_1_total";
$proto125["m_columns"][] = "prod_2_total";
$proto125["m_columns"][] = "prod_3_total";
$proto125["m_columns"][] = "prod_4_total";
$proto125["m_columns"][] = "prod_5_total";
$proto125["m_columns"][] = "prod_6_total";
$proto125["m_columns"][] = "prod_7_total";
$proto125["m_columns"][] = "prod_8_total";
$proto125["m_columns"][] = "total";
$proto125["m_columns"][] = "vat_value";
$proto125["m_columns"][] = "vat_amt";
$proto125["m_columns"][] = "shipping_chgs";
$proto125["m_columns"][] = "grand_total";
$proto125["m_columns"][] = "rupees_in_words";
$obj = new SQLTable($proto125);

$proto124["m_table"] = $obj;
$proto124["m_sql"] = "purchase_invoice";
$proto124["m_alias"] = "";
$proto124["m_srcTableName"] = "purchase_invoice";
$proto126=array();
$proto126["m_sql"] = "";
$proto126["m_uniontype"] = "SQLL_UNKNOWN";
	$obj = new SQLNonParsed(array(
	"m_sql" => ""
));

$proto126["m_column"]=$obj;
$proto126["m_contained"] = array();
$proto126["m_strCase"] = "";
$proto126["m_havingmode"] = false;
$proto126["m_inBrackets"] = false;
$proto126["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto126);

$proto124["m_joinon"] = $obj;
$obj = new SQLFromListItem($proto124);

$proto0["m_fromlist"][]=$obj;
$proto0["m_groupby"] = array();
$proto0["m_orderby"] = array();
$proto0["m_srcTableName"]="purchase_invoice";		
$obj = new SQLQuery($proto0);

	return $obj;
}
$queryData_purchase_invoice = createSqlQuery_purchase_invoice();


	
		;

																																																											

$tdatapurchase_invoice[".sqlquery"] = $queryData_purchase_invoice;

$tableEvents["purchase_invoice"] = new eventsBase;
$tdatapurchase_invoice[".hasEvents"] = false;

?>