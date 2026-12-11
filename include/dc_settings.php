<?php
require_once(getabspath("classes/cipherer.php"));




$tdatadc = array();
	$tdatadc[".truncateText"] = true;
	$tdatadc[".NumberOfChars"] = 80;
	$tdatadc[".ShortName"] = "dc";
	$tdatadc[".OwnerID"] = "";
	$tdatadc[".OriginalTable"] = "dc";

//	field labels
$fieldLabelsdc = array();
$fieldToolTipsdc = array();
$pageTitlesdc = array();
$placeHoldersdc = array();

if(mlang_getcurrentlang()=="English")
{
	$fieldLabelsdc["English"] = array();
	$fieldToolTipsdc["English"] = array();
	$placeHoldersdc["English"] = array();
	$pageTitlesdc["English"] = array();
	$fieldLabelsdc["English"]["dc_no"] = "Dc No";
	$fieldToolTipsdc["English"]["dc_no"] = "";
	$placeHoldersdc["English"]["dc_no"] = "";
	$fieldLabelsdc["English"]["date"] = "Date";
	$fieldToolTipsdc["English"]["date"] = "";
	$placeHoldersdc["English"]["date"] = "";
	$fieldLabelsdc["English"]["party_name"] = "Party Name";
	$fieldToolTipsdc["English"]["party_name"] = "";
	$placeHoldersdc["English"]["party_name"] = "";
	$fieldLabelsdc["English"]["your_order_no"] = "Your Order No";
	$fieldToolTipsdc["English"]["your_order_no"] = "";
	$placeHoldersdc["English"]["your_order_no"] = "";
	$fieldLabelsdc["English"]["order_date"] = "Order Date";
	$fieldToolTipsdc["English"]["order_date"] = "";
	$placeHoldersdc["English"]["order_date"] = "";
	$fieldLabelsdc["English"]["dcshiping"] = "Shipping";
	$fieldToolTipsdc["English"]["dcshiping"] = "";
	$placeHoldersdc["English"]["dcshiping"] = "";
	$fieldLabelsdc["English"]["prod_1"] = "Prod 1";
	$fieldToolTipsdc["English"]["prod_1"] = "";
	$placeHoldersdc["English"]["prod_1"] = "";
	$fieldLabelsdc["English"]["prod_2"] = "Prod 2";
	$fieldToolTipsdc["English"]["prod_2"] = "";
	$placeHoldersdc["English"]["prod_2"] = "";
	$fieldLabelsdc["English"]["prod_3"] = "Prod 3";
	$fieldToolTipsdc["English"]["prod_3"] = "";
	$placeHoldersdc["English"]["prod_3"] = "";
	$fieldLabelsdc["English"]["prod_4"] = "Prod 4";
	$fieldToolTipsdc["English"]["prod_4"] = "";
	$placeHoldersdc["English"]["prod_4"] = "";
	$fieldLabelsdc["English"]["prod_5"] = "Prod 5";
	$fieldToolTipsdc["English"]["prod_5"] = "";
	$placeHoldersdc["English"]["prod_5"] = "";
	$fieldLabelsdc["English"]["prod_6"] = "Prod 6";
	$fieldToolTipsdc["English"]["prod_6"] = "";
	$placeHoldersdc["English"]["prod_6"] = "";
	$fieldLabelsdc["English"]["prod_7"] = "Prod 7";
	$fieldToolTipsdc["English"]["prod_7"] = "";
	$placeHoldersdc["English"]["prod_7"] = "";
	$fieldLabelsdc["English"]["prod_8"] = "Prod 8";
	$fieldToolTipsdc["English"]["prod_8"] = "";
	$placeHoldersdc["English"]["prod_8"] = "";
	$fieldLabelsdc["English"]["prod_9"] = "Prod 9";
	$fieldToolTipsdc["English"]["prod_9"] = "";
	$placeHoldersdc["English"]["prod_9"] = "";
	$fieldLabelsdc["English"]["prod_10"] = "Prod 10";
	$fieldToolTipsdc["English"]["prod_10"] = "";
	$placeHoldersdc["English"]["prod_10"] = "";
	$fieldLabelsdc["English"]["prod_1_qty"] = "Prod 1 Qty";
	$fieldToolTipsdc["English"]["prod_1_qty"] = "";
	$placeHoldersdc["English"]["prod_1_qty"] = "";
	$fieldLabelsdc["English"]["prod_2_qty"] = "Prod 2 Qty";
	$fieldToolTipsdc["English"]["prod_2_qty"] = "";
	$placeHoldersdc["English"]["prod_2_qty"] = "";
	$fieldLabelsdc["English"]["prod_3_qty"] = "Prod 3 Qty";
	$fieldToolTipsdc["English"]["prod_3_qty"] = "";
	$placeHoldersdc["English"]["prod_3_qty"] = "";
	$fieldLabelsdc["English"]["prod_4_qty"] = "Prod 4 Qty";
	$fieldToolTipsdc["English"]["prod_4_qty"] = "";
	$placeHoldersdc["English"]["prod_4_qty"] = "";
	$fieldLabelsdc["English"]["prod_5_qty"] = "Prod 5 Qty";
	$fieldToolTipsdc["English"]["prod_5_qty"] = "";
	$placeHoldersdc["English"]["prod_5_qty"] = "";
	$fieldLabelsdc["English"]["prod_6_qty"] = "Prod 6 Qty";
	$fieldToolTipsdc["English"]["prod_6_qty"] = "";
	$placeHoldersdc["English"]["prod_6_qty"] = "";
	$fieldLabelsdc["English"]["prod_7_qty"] = "Prod 7 Qty";
	$fieldToolTipsdc["English"]["prod_7_qty"] = "";
	$placeHoldersdc["English"]["prod_7_qty"] = "";
	$fieldLabelsdc["English"]["prod_8_qty"] = "Prod 8 Qty";
	$fieldToolTipsdc["English"]["prod_8_qty"] = "";
	$placeHoldersdc["English"]["prod_8_qty"] = "";
	$fieldLabelsdc["English"]["prod_9_qty"] = "Prod 9 Qty";
	$fieldToolTipsdc["English"]["prod_9_qty"] = "";
	$placeHoldersdc["English"]["prod_9_qty"] = "";
	$fieldLabelsdc["English"]["prod_10_qty"] = "Prod 10 Qty";
	$fieldToolTipsdc["English"]["prod_10_qty"] = "";
	$placeHoldersdc["English"]["prod_10_qty"] = "";
	$fieldLabelsdc["English"]["id"] = "Id";
	$fieldToolTipsdc["English"]["id"] = "";
	$placeHoldersdc["English"]["id"] = "";
	$fieldLabelsdc["English"]["prod_1_utp"] = "Prod 1 Utp";
	$fieldToolTipsdc["English"]["prod_1_utp"] = "";
	$placeHoldersdc["English"]["prod_1_utp"] = "";
	$fieldLabelsdc["English"]["prod_2_utp"] = "Prod 2 Utp";
	$fieldToolTipsdc["English"]["prod_2_utp"] = "";
	$placeHoldersdc["English"]["prod_2_utp"] = "";
	$fieldLabelsdc["English"]["prod_3_utp"] = "Prod 3 Utp";
	$fieldToolTipsdc["English"]["prod_3_utp"] = "";
	$placeHoldersdc["English"]["prod_3_utp"] = "";
	$fieldLabelsdc["English"]["prod_4_utp"] = "Prod 4 Utp";
	$fieldToolTipsdc["English"]["prod_4_utp"] = "";
	$placeHoldersdc["English"]["prod_4_utp"] = "";
	$fieldLabelsdc["English"]["prod_5_utp"] = "Prod 5 Utp";
	$fieldToolTipsdc["English"]["prod_5_utp"] = "";
	$placeHoldersdc["English"]["prod_5_utp"] = "";
	$fieldLabelsdc["English"]["prod_6_utp"] = "Prod 6 Utp";
	$fieldToolTipsdc["English"]["prod_6_utp"] = "";
	$placeHoldersdc["English"]["prod_6_utp"] = "";
	$fieldLabelsdc["English"]["prod_7_utp"] = "Prod 7 Utp";
	$fieldToolTipsdc["English"]["prod_7_utp"] = "";
	$placeHoldersdc["English"]["prod_7_utp"] = "";
	$fieldLabelsdc["English"]["prod_8_utp"] = "Prod 8 Utp";
	$fieldToolTipsdc["English"]["prod_8_utp"] = "";
	$placeHoldersdc["English"]["prod_8_utp"] = "";
	$fieldLabelsdc["English"]["prod_9_utp"] = "Prod 9 Utp";
	$fieldToolTipsdc["English"]["prod_9_utp"] = "";
	$placeHoldersdc["English"]["prod_9_utp"] = "";
	$fieldLabelsdc["English"]["prod_10_utp"] = "Prod 10 Utp";
	$fieldToolTipsdc["English"]["prod_10_utp"] = "";
	$placeHoldersdc["English"]["prod_10_utp"] = "";
	$fieldLabelsdc["English"]["party_address"] = "Party Address";
	$fieldToolTipsdc["English"]["party_address"] = "";
	$placeHoldersdc["English"]["party_address"] = "";
	$fieldLabelsdc["English"]["Site"] = "Site";
	$fieldToolTipsdc["English"]["Site"] = "";
	$placeHoldersdc["English"]["Site"] = "";
	$fieldLabelsdc["English"]["gstin_no"] = "Gstin No";
	$fieldToolTipsdc["English"]["gstin_no"] = "";
	$placeHoldersdc["English"]["gstin_no"] = "";
	$fieldLabelsdc["English"]["transporter"] = "Transporter";
	$fieldToolTipsdc["English"]["transporter"] = "";
	$placeHoldersdc["English"]["transporter"] = "";
	$pageTitlesdc["English"]["add"] = "Delivery Challan Form";
	if (count($fieldToolTipsdc["English"] ?? array()))
		$tdatadc[".isUseToolTips"] = true;
}
if(mlang_getcurrentlang()=="")
{
	$fieldLabelsdc[""] = array();
	$fieldToolTipsdc[""] = array();
	$placeHoldersdc[""] = array();
	$pageTitlesdc[""] = array();
	$fieldLabelsdc[""]["Site"] = "Site";
	$fieldToolTipsdc[""]["Site"] = "";
	$placeHoldersdc[""]["Site"] = "";
	$fieldLabelsdc[""]["gstin_no"] = "Gstin No";
	$fieldToolTipsdc[""]["gstin_no"] = "";
	$placeHoldersdc[""]["gstin_no"] = "";
	$fieldLabelsdc[""]["transporter"] = "Transporter";
	$fieldToolTipsdc[""]["transporter"] = "";
	$placeHoldersdc[""]["transporter"] = "";
	if (count($fieldToolTipsdc[""] ?? array()))
		$tdatadc[".isUseToolTips"] = true;
}


	$tdatadc[".NCSearch"] = true;



$tdatadc[".shortTableName"] = "dc";
$tdatadc[".nSecOptions"] = 0;
$tdatadc[".recsPerRowPrint"] = 1;
$tdatadc[".mainTableOwnerID"] = "";
$tdatadc[".moveNext"] = 1;
$tdatadc[".entityType"] = 0;

$tdatadc[".strOriginalTableName"] = "dc";

	



$tdatadc[".showAddInPopup"] = false;

$tdatadc[".showEditInPopup"] = false;

$tdatadc[".showViewInPopup"] = false;

//page's base css files names
$popupPagesLayoutNames = array();
$tdatadc[".popupPagesLayoutNames"] = $popupPagesLayoutNames;


$tdatadc[".fieldsForRegister"] = array();

$tdatadc[".listAjax"] = false;

	$tdatadc[".audit"] = false;

	$tdatadc[".locking"] = false;

$tdatadc[".edit"] = true;
$tdatadc[".afterEditAction"] = 0;
$tdatadc[".closePopupAfterEdit"] = 1;
$tdatadc[".afterEditActionDetTable"] = "Detail tables not found!";

$tdatadc[".add"] = true;
$tdatadc[".afterAddAction"] = 1;
$tdatadc[".closePopupAfterAdd"] = 1;
$tdatadc[".afterAddActionDetTable"] = "";

$tdatadc[".list"] = true;



$tdatadc[".reorderRecordsByHeader"] = true;



$tdatadc[".view"] = true;




$tdatadc[".delete"] = true;

$tdatadc[".showSimpleSearchOptions"] = false;

// Allow Show/Hide Fields in GRID
$tdatadc[".allowShowHideFields"] = false;
//

// Allow Fields Reordering in GRID
$tdatadc[".allowFieldsReordering"] = false;
//

// search Saving settings
$tdatadc[".searchSaving"] = false;
//

$tdatadc[".showSearchPanel"] = true;
		$tdatadc[".flexibleSearch"] = true;

$tdatadc[".isUseAjaxSuggest"] = true;

$tdatadc[".rowHighlite"] = true;





$tdatadc[".ajaxCodeSnippetAdded"] = false;

$tdatadc[".buttonsAdded"] = false;

$tdatadc[".addPageEvents"] = false;

// use timepicker for search panel
$tdatadc[".isUseTimeForSearch"] = false;



$tdatadc[".badgeColor"] = "D2AF80";


$tdatadc[".allSearchFields"] = array();
$tdatadc[".filterFields"] = array();
$tdatadc[".requiredSearchFields"] = array();

$tdatadc[".allSearchFields"][] = "dc_no";
	$tdatadc[".allSearchFields"][] = "date";
	$tdatadc[".allSearchFields"][] = "party_name";
	$tdatadc[".allSearchFields"][] = "party_address";
	$tdatadc[".allSearchFields"][] = "your_order_no";
	$tdatadc[".allSearchFields"][] = "order_date";
		$tdatadc[".allSearchFields"][] = "dcshiping";
	$tdatadc[".allSearchFields"][] = "prod_1";
	$tdatadc[".allSearchFields"][] = "prod_2";
	$tdatadc[".allSearchFields"][] = "prod_3";
	$tdatadc[".allSearchFields"][] = "prod_4";
	$tdatadc[".allSearchFields"][] = "prod_5";
	$tdatadc[".allSearchFields"][] = "prod_6";
	$tdatadc[".allSearchFields"][] = "prod_7";
	$tdatadc[".allSearchFields"][] = "prod_8";
	$tdatadc[".allSearchFields"][] = "prod_9";
	$tdatadc[".allSearchFields"][] = "prod_10";
	$tdatadc[".allSearchFields"][] = "prod_1_qty";
	$tdatadc[".allSearchFields"][] = "prod_2_qty";
	$tdatadc[".allSearchFields"][] = "prod_3_qty";
	$tdatadc[".allSearchFields"][] = "prod_4_qty";
	$tdatadc[".allSearchFields"][] = "prod_5_qty";
	$tdatadc[".allSearchFields"][] = "prod_6_qty";
	$tdatadc[".allSearchFields"][] = "prod_7_qty";
	$tdatadc[".allSearchFields"][] = "prod_8_qty";
	$tdatadc[".allSearchFields"][] = "prod_9_qty";
	$tdatadc[".allSearchFields"][] = "prod_10_qty";
	$tdatadc[".allSearchFields"][] = "prod_1_utp";
	$tdatadc[".allSearchFields"][] = "prod_2_utp";
	$tdatadc[".allSearchFields"][] = "prod_3_utp";
	$tdatadc[".allSearchFields"][] = "prod_4_utp";
	$tdatadc[".allSearchFields"][] = "prod_5_utp";
	$tdatadc[".allSearchFields"][] = "prod_6_utp";
	$tdatadc[".allSearchFields"][] = "prod_7_utp";
	$tdatadc[".allSearchFields"][] = "prod_8_utp";
	$tdatadc[".allSearchFields"][] = "prod_9_utp";
	$tdatadc[".allSearchFields"][] = "prod_10_utp";
	$tdatadc[".allSearchFields"][] = "Site";
	$tdatadc[".allSearchFields"][] = "gstin_no";
	$tdatadc[".allSearchFields"][] = "transporter";
	
$tdatadc[".filterFields"][] = "party_name";
$tdatadc[".filterFields"][] = "party_address";

$tdatadc[".googleLikeFields"] = array();
$tdatadc[".googleLikeFields"][] = "id";
$tdatadc[".googleLikeFields"][] = "dc_no";
$tdatadc[".googleLikeFields"][] = "date";
$tdatadc[".googleLikeFields"][] = "party_name";
$tdatadc[".googleLikeFields"][] = "party_address";
$tdatadc[".googleLikeFields"][] = "your_order_no";
$tdatadc[".googleLikeFields"][] = "order_date";
$tdatadc[".googleLikeFields"][] = "dcshiping";
$tdatadc[".googleLikeFields"][] = "prod_1";
$tdatadc[".googleLikeFields"][] = "prod_2";
$tdatadc[".googleLikeFields"][] = "prod_3";
$tdatadc[".googleLikeFields"][] = "prod_4";
$tdatadc[".googleLikeFields"][] = "prod_5";
$tdatadc[".googleLikeFields"][] = "prod_6";
$tdatadc[".googleLikeFields"][] = "prod_7";
$tdatadc[".googleLikeFields"][] = "prod_8";
$tdatadc[".googleLikeFields"][] = "prod_9";
$tdatadc[".googleLikeFields"][] = "prod_10";
$tdatadc[".googleLikeFields"][] = "prod_1_qty";
$tdatadc[".googleLikeFields"][] = "prod_2_qty";
$tdatadc[".googleLikeFields"][] = "prod_3_qty";
$tdatadc[".googleLikeFields"][] = "prod_4_qty";
$tdatadc[".googleLikeFields"][] = "prod_5_qty";
$tdatadc[".googleLikeFields"][] = "prod_6_qty";
$tdatadc[".googleLikeFields"][] = "prod_7_qty";
$tdatadc[".googleLikeFields"][] = "prod_8_qty";
$tdatadc[".googleLikeFields"][] = "prod_9_qty";
$tdatadc[".googleLikeFields"][] = "prod_10_qty";
$tdatadc[".googleLikeFields"][] = "prod_1_utp";
$tdatadc[".googleLikeFields"][] = "prod_2_utp";
$tdatadc[".googleLikeFields"][] = "prod_3_utp";
$tdatadc[".googleLikeFields"][] = "prod_4_utp";
$tdatadc[".googleLikeFields"][] = "prod_5_utp";
$tdatadc[".googleLikeFields"][] = "prod_6_utp";
$tdatadc[".googleLikeFields"][] = "prod_7_utp";
$tdatadc[".googleLikeFields"][] = "prod_8_utp";
$tdatadc[".googleLikeFields"][] = "prod_9_utp";
$tdatadc[".googleLikeFields"][] = "prod_10_utp";
$tdatadc[".googleLikeFields"][] = "Site";
$tdatadc[".googleLikeFields"][] = "gstin_no";
$tdatadc[".googleLikeFields"][] = "transporter";


$tdatadc[".advSearchFields"] = array();
$tdatadc[".advSearchFields"][] = "dc_no";
$tdatadc[".advSearchFields"][] = "date";
$tdatadc[".advSearchFields"][] = "party_name";
$tdatadc[".advSearchFields"][] = "party_address";
$tdatadc[".advSearchFields"][] = "your_order_no";
$tdatadc[".advSearchFields"][] = "order_date";
$tdatadc[".advSearchFields"][] = "dcshiping";
$tdatadc[".advSearchFields"][] = "prod_1";
$tdatadc[".advSearchFields"][] = "prod_2";
$tdatadc[".advSearchFields"][] = "prod_3";
$tdatadc[".advSearchFields"][] = "prod_4";
$tdatadc[".advSearchFields"][] = "prod_5";
$tdatadc[".advSearchFields"][] = "prod_6";
$tdatadc[".advSearchFields"][] = "prod_7";
$tdatadc[".advSearchFields"][] = "prod_8";
$tdatadc[".advSearchFields"][] = "prod_9";
$tdatadc[".advSearchFields"][] = "prod_10";
$tdatadc[".advSearchFields"][] = "prod_1_qty";
$tdatadc[".advSearchFields"][] = "prod_2_qty";
$tdatadc[".advSearchFields"][] = "prod_3_qty";
$tdatadc[".advSearchFields"][] = "prod_4_qty";
$tdatadc[".advSearchFields"][] = "prod_5_qty";
$tdatadc[".advSearchFields"][] = "prod_6_qty";
$tdatadc[".advSearchFields"][] = "prod_7_qty";
$tdatadc[".advSearchFields"][] = "prod_8_qty";
$tdatadc[".advSearchFields"][] = "prod_9_qty";
$tdatadc[".advSearchFields"][] = "prod_10_qty";
$tdatadc[".advSearchFields"][] = "prod_1_utp";
$tdatadc[".advSearchFields"][] = "prod_2_utp";
$tdatadc[".advSearchFields"][] = "prod_3_utp";
$tdatadc[".advSearchFields"][] = "prod_4_utp";
$tdatadc[".advSearchFields"][] = "prod_5_utp";
$tdatadc[".advSearchFields"][] = "prod_6_utp";
$tdatadc[".advSearchFields"][] = "prod_7_utp";
$tdatadc[".advSearchFields"][] = "prod_8_utp";
$tdatadc[".advSearchFields"][] = "prod_9_utp";
$tdatadc[".advSearchFields"][] = "prod_10_utp";
$tdatadc[".advSearchFields"][] = "Site";
$tdatadc[".advSearchFields"][] = "gstin_no";
$tdatadc[".advSearchFields"][] = "transporter";

$tdatadc[".tableType"] = "list";

$tdatadc[".printerPageOrientation"] = 0;
$tdatadc[".nPrinterPageScale"] = 100;

$tdatadc[".nPrinterSplitRecords"] = 40;

$tdatadc[".nPrinterPDFSplitRecords"] = 40;



$tdatadc[".geocodingEnabled"] = false;





$tdatadc[".listGridLayout"] = 3;





// view page pdf

// print page pdf


$tdatadc[".pageSize"] = 20;

$tdatadc[".warnLeavingPages"] = true;



$tstrOrderBy = "";
if(strlen($tstrOrderBy) && strtolower(substr($tstrOrderBy,0,8))!="order by")
	$tstrOrderBy = "order by ".$tstrOrderBy;
$tdatadc[".strOrderBy"] = $tstrOrderBy;

$tdatadc[".orderindexes"] = array();

$tdatadc[".sqlHead"] = "SELECT id,  	dc_no,  	`date`,  	party_name,  	party_address,  	your_order_no,  	order_date, dcshiping, 	prod_1,  	prod_2,  	prod_3,  	prod_4,  	prod_5,  	prod_6,  	prod_7,  	prod_8,  	prod_9,  	prod_10,  	prod_1_qty,  	prod_2_qty,  	prod_3_qty,  	prod_4_qty,  	prod_5_qty,  	prod_6_qty,  	prod_7_qty,  	prod_8_qty,  	prod_9_qty,  	prod_10_qty,  	prod_1_utp,  	prod_2_utp,  	prod_3_utp,  	prod_4_utp,  	prod_5_utp,  	prod_6_utp,  	prod_7_utp,  	prod_8_utp,  	prod_9_utp,  	prod_10_utp,  	Site,  	gstin_no,  	transporter";
$tdatadc[".sqlFrom"] = "FROM dc";
$tdatadc[".sqlWhereExpr"] = "";
$tdatadc[".sqlTail"] = "";











//fill array of records per page for list and report without group fields
$arrRPP = array();
$arrRPP[] = 10;
$arrRPP[] = 20;
$arrRPP[] = 30;
$arrRPP[] = 50;
$arrRPP[] = 100;
$arrRPP[] = 500;
$arrRPP[] = -1;
$tdatadc[".arrRecsPerPage"] = $arrRPP;

//fill array of groups per page for report with group fields
$arrGPP = array();
$arrGPP[] = 1;
$arrGPP[] = 3;
$arrGPP[] = 5;
$arrGPP[] = 10;
$arrGPP[] = 50;
$arrGPP[] = 100;
$arrGPP[] = -1;
$tdatadc[".arrGroupsPerPage"] = $arrGPP;

$tdatadc[".highlightSearchResults"] = true;

$tableKeysdc = array();
$tableKeysdc[] = "id";
$tdatadc[".Keys"] = $tableKeysdc;

$tdatadc[".listFields"] = array();
$tdatadc[".listFields"][] = "transporter";
$tdatadc[".listFields"][] = "gstin_no";
$tdatadc[".listFields"][] = "Site";
$tdatadc[".listFields"][] = "party_address";
$tdatadc[".listFields"][] = "prod_10_utp";
$tdatadc[".listFields"][] = "prod_7_utp";
$tdatadc[".listFields"][] = "prod_6_utp";
$tdatadc[".listFields"][] = "prod_4_utp";
$tdatadc[".listFields"][] = "prod_3_utp";
$tdatadc[".listFields"][] = "prod_2_utp";
$tdatadc[".listFields"][] = "prod_1_utp";
$tdatadc[".listFields"][] = "prod_5_utp";
$tdatadc[".listFields"][] = "prod_9_utp";
$tdatadc[".listFields"][] = "prod_8_utp";
$tdatadc[".listFields"][] = "dc_no";
$tdatadc[".listFields"][] = "date";
$tdatadc[".listFields"][] = "party_name";
$tdatadc[".listFields"][] = "your_order_no";
$tdatadc[".listFields"][] = "order_date";
$tdatadc[".listFields"][] = "dcshiping";
$tdatadc[".listFields"][] = "prod_1";
$tdatadc[".listFields"][] = "prod_2";
$tdatadc[".listFields"][] = "prod_3";
$tdatadc[".listFields"][] = "prod_4";
$tdatadc[".listFields"][] = "prod_5";
$tdatadc[".listFields"][] = "prod_6";
$tdatadc[".listFields"][] = "prod_7";
$tdatadc[".listFields"][] = "prod_8";
$tdatadc[".listFields"][] = "prod_9";
$tdatadc[".listFields"][] = "prod_10";
$tdatadc[".listFields"][] = "prod_1_qty";
$tdatadc[".listFields"][] = "prod_2_qty";
$tdatadc[".listFields"][] = "prod_3_qty";
$tdatadc[".listFields"][] = "prod_4_qty";
$tdatadc[".listFields"][] = "prod_5_qty";
$tdatadc[".listFields"][] = "prod_6_qty";
$tdatadc[".listFields"][] = "prod_7_qty";
$tdatadc[".listFields"][] = "prod_8_qty";
$tdatadc[".listFields"][] = "prod_9_qty";
$tdatadc[".listFields"][] = "prod_10_qty";

$tdatadc[".hideMobileList"] = array();


$tdatadc[".viewFields"] = array();
$tdatadc[".viewFields"][] = "dc_no";
$tdatadc[".viewFields"][] = "date";
$tdatadc[".viewFields"][] = "party_name";
$tdatadc[".viewFields"][] = "party_address";
$tdatadc[".viewFields"][] = "your_order_no";
$tdatadc[".viewFields"][] = "order_date";
$tdatadc[".viewFields"][] = "dcshiping";
$tdatadc[".viewFields"][] = "prod_1";
$tdatadc[".viewFields"][] = "prod_2";
$tdatadc[".viewFields"][] = "prod_3";
$tdatadc[".viewFields"][] = "prod_4";
$tdatadc[".viewFields"][] = "prod_5";
$tdatadc[".viewFields"][] = "prod_6";
$tdatadc[".viewFields"][] = "prod_7";
$tdatadc[".viewFields"][] = "prod_8";
$tdatadc[".viewFields"][] = "prod_9";
$tdatadc[".viewFields"][] = "prod_10";
$tdatadc[".viewFields"][] = "prod_1_qty";
$tdatadc[".viewFields"][] = "prod_2_qty";
$tdatadc[".viewFields"][] = "prod_3_qty";
$tdatadc[".viewFields"][] = "prod_4_qty";
$tdatadc[".viewFields"][] = "prod_5_qty";
$tdatadc[".viewFields"][] = "prod_6_qty";
$tdatadc[".viewFields"][] = "prod_7_qty";
$tdatadc[".viewFields"][] = "prod_8_qty";
$tdatadc[".viewFields"][] = "prod_9_qty";
$tdatadc[".viewFields"][] = "prod_10_qty";
$tdatadc[".viewFields"][] = "prod_1_utp";
$tdatadc[".viewFields"][] = "prod_2_utp";
$tdatadc[".viewFields"][] = "prod_3_utp";
$tdatadc[".viewFields"][] = "prod_4_utp";
$tdatadc[".viewFields"][] = "prod_5_utp";
$tdatadc[".viewFields"][] = "prod_6_utp";
$tdatadc[".viewFields"][] = "prod_7_utp";
$tdatadc[".viewFields"][] = "prod_8_utp";
$tdatadc[".viewFields"][] = "prod_9_utp";
$tdatadc[".viewFields"][] = "prod_10_utp";
$tdatadc[".viewFields"][] = "Site";
$tdatadc[".viewFields"][] = "gstin_no";
$tdatadc[".viewFields"][] = "transporter";

$tdatadc[".addFields"] = array();
$tdatadc[".addFields"][] = "dc_no";
$tdatadc[".addFields"][] = "date";
$tdatadc[".addFields"][] = "party_name";
$tdatadc[".addFields"][] = "party_address";
$tdatadc[".addFields"][] = "your_order_no";
$tdatadc[".addFields"][] = "order_date";
$tdatadc[".addFields"][] = "dcshiping";
$tdatadc[".addFields"][] = "prod_1";
$tdatadc[".addFields"][] = "prod_2";
$tdatadc[".addFields"][] = "prod_3";
$tdatadc[".addFields"][] = "prod_4";
$tdatadc[".addFields"][] = "prod_5";
$tdatadc[".addFields"][] = "prod_6";
$tdatadc[".addFields"][] = "prod_7";
$tdatadc[".addFields"][] = "prod_8";
$tdatadc[".addFields"][] = "prod_9";
$tdatadc[".addFields"][] = "prod_10";
$tdatadc[".addFields"][] = "prod_1_qty";
$tdatadc[".addFields"][] = "prod_2_qty";
$tdatadc[".addFields"][] = "prod_3_qty";
$tdatadc[".addFields"][] = "prod_4_qty";
$tdatadc[".addFields"][] = "prod_5_qty";
$tdatadc[".addFields"][] = "prod_6_qty";
$tdatadc[".addFields"][] = "prod_7_qty";
$tdatadc[".addFields"][] = "prod_8_qty";
$tdatadc[".addFields"][] = "prod_9_qty";
$tdatadc[".addFields"][] = "prod_10_qty";
$tdatadc[".addFields"][] = "prod_1_utp";
$tdatadc[".addFields"][] = "prod_2_utp";
$tdatadc[".addFields"][] = "prod_3_utp";
$tdatadc[".addFields"][] = "prod_4_utp";
$tdatadc[".addFields"][] = "prod_5_utp";
$tdatadc[".addFields"][] = "prod_6_utp";
$tdatadc[".addFields"][] = "prod_7_utp";
$tdatadc[".addFields"][] = "prod_8_utp";
$tdatadc[".addFields"][] = "prod_9_utp";
$tdatadc[".addFields"][] = "prod_10_utp";
$tdatadc[".addFields"][] = "Site";
$tdatadc[".addFields"][] = "gstin_no";
$tdatadc[".addFields"][] = "transporter";

$tdatadc[".masterListFields"] = array();
$tdatadc[".masterListFields"][] = "id";
$tdatadc[".masterListFields"][] = "dc_no";
$tdatadc[".masterListFields"][] = "date";
$tdatadc[".masterListFields"][] = "party_name";
$tdatadc[".masterListFields"][] = "party_address";
$tdatadc[".masterListFields"][] = "your_order_no";
$tdatadc[".masterListFields"][] = "order_date";
$tdatadc[".masterListFields"][] = "dcshiping";
$tdatadc[".masterListFields"][] = "prod_1";
$tdatadc[".masterListFields"][] = "prod_2";
$tdatadc[".masterListFields"][] = "prod_3";
$tdatadc[".masterListFields"][] = "prod_4";
$tdatadc[".masterListFields"][] = "prod_5";
$tdatadc[".masterListFields"][] = "prod_6";
$tdatadc[".masterListFields"][] = "prod_7";
$tdatadc[".masterListFields"][] = "prod_8";
$tdatadc[".masterListFields"][] = "prod_9";
$tdatadc[".masterListFields"][] = "prod_10";
$tdatadc[".masterListFields"][] = "prod_1_qty";
$tdatadc[".masterListFields"][] = "prod_2_qty";
$tdatadc[".masterListFields"][] = "prod_3_qty";
$tdatadc[".masterListFields"][] = "prod_4_qty";
$tdatadc[".masterListFields"][] = "prod_5_qty";
$tdatadc[".masterListFields"][] = "prod_6_qty";
$tdatadc[".masterListFields"][] = "prod_7_qty";
$tdatadc[".masterListFields"][] = "prod_8_qty";
$tdatadc[".masterListFields"][] = "prod_9_qty";
$tdatadc[".masterListFields"][] = "prod_10_qty";
$tdatadc[".masterListFields"][] = "prod_1_utp";
$tdatadc[".masterListFields"][] = "prod_2_utp";
$tdatadc[".masterListFields"][] = "prod_3_utp";
$tdatadc[".masterListFields"][] = "prod_4_utp";
$tdatadc[".masterListFields"][] = "prod_5_utp";
$tdatadc[".masterListFields"][] = "prod_6_utp";
$tdatadc[".masterListFields"][] = "prod_7_utp";
$tdatadc[".masterListFields"][] = "prod_8_utp";
$tdatadc[".masterListFields"][] = "prod_9_utp";
$tdatadc[".masterListFields"][] = "prod_10_utp";
$tdatadc[".masterListFields"][] = "Site";
$tdatadc[".masterListFields"][] = "gstin_no";
$tdatadc[".masterListFields"][] = "transporter";

$tdatadc[".inlineAddFields"] = array();

$tdatadc[".editFields"] = array();
$tdatadc[".editFields"][] = "dc_no";
$tdatadc[".editFields"][] = "date";
$tdatadc[".editFields"][] = "party_name";
$tdatadc[".editFields"][] = "party_address";
$tdatadc[".editFields"][] = "your_order_no";
$tdatadc[".editFields"][] = "order_date";
$tdatadc[".editFields"][] = "dcshiping";
$tdatadc[".editFields"][] = "prod_1";
$tdatadc[".editFields"][] = "prod_2";
$tdatadc[".editFields"][] = "prod_3";
$tdatadc[".editFields"][] = "prod_4";
$tdatadc[".editFields"][] = "prod_5";
$tdatadc[".editFields"][] = "prod_6";
$tdatadc[".editFields"][] = "prod_7";
$tdatadc[".editFields"][] = "prod_8";
$tdatadc[".editFields"][] = "prod_9";
$tdatadc[".editFields"][] = "prod_10";
$tdatadc[".editFields"][] = "prod_1_qty";
$tdatadc[".editFields"][] = "prod_2_qty";
$tdatadc[".editFields"][] = "prod_3_qty";
$tdatadc[".editFields"][] = "prod_4_qty";
$tdatadc[".editFields"][] = "prod_5_qty";
$tdatadc[".editFields"][] = "prod_6_qty";
$tdatadc[".editFields"][] = "prod_7_qty";
$tdatadc[".editFields"][] = "prod_8_qty";
$tdatadc[".editFields"][] = "prod_9_qty";
$tdatadc[".editFields"][] = "prod_10_qty";
$tdatadc[".editFields"][] = "prod_1_utp";
$tdatadc[".editFields"][] = "prod_2_utp";
$tdatadc[".editFields"][] = "prod_3_utp";
$tdatadc[".editFields"][] = "prod_4_utp";
$tdatadc[".editFields"][] = "prod_5_utp";
$tdatadc[".editFields"][] = "prod_6_utp";
$tdatadc[".editFields"][] = "prod_7_utp";
$tdatadc[".editFields"][] = "prod_8_utp";
$tdatadc[".editFields"][] = "prod_9_utp";
$tdatadc[".editFields"][] = "prod_10_utp";
$tdatadc[".editFields"][] = "Site";
$tdatadc[".editFields"][] = "gstin_no";
$tdatadc[".editFields"][] = "transporter";

$tdatadc[".inlineEditFields"] = array();

$tdatadc[".updateSelectedFields"] = array();
$tdatadc[".updateSelectedFields"][] = "dc_no";
$tdatadc[".updateSelectedFields"][] = "date";
$tdatadc[".updateSelectedFields"][] = "party_name";
$tdatadc[".updateSelectedFields"][] = "party_address";
$tdatadc[".updateSelectedFields"][] = "your_order_no";
$tdatadc[".updateSelectedFields"][] = "order_date";
$tdatadc[".updateSelectedFields"][] = "dcshiping";
$tdatadc[".updateSelectedFields"][] = "prod_1";
$tdatadc[".updateSelectedFields"][] = "prod_2";
$tdatadc[".updateSelectedFields"][] = "prod_3";
$tdatadc[".updateSelectedFields"][] = "prod_4";
$tdatadc[".updateSelectedFields"][] = "prod_5";
$tdatadc[".updateSelectedFields"][] = "prod_6";
$tdatadc[".updateSelectedFields"][] = "prod_7";
$tdatadc[".updateSelectedFields"][] = "prod_8";
$tdatadc[".updateSelectedFields"][] = "prod_9";
$tdatadc[".updateSelectedFields"][] = "prod_10";
$tdatadc[".updateSelectedFields"][] = "prod_1_qty";
$tdatadc[".updateSelectedFields"][] = "prod_2_qty";
$tdatadc[".updateSelectedFields"][] = "prod_3_qty";
$tdatadc[".updateSelectedFields"][] = "prod_4_qty";
$tdatadc[".updateSelectedFields"][] = "prod_5_qty";
$tdatadc[".updateSelectedFields"][] = "prod_6_qty";
$tdatadc[".updateSelectedFields"][] = "prod_7_qty";
$tdatadc[".updateSelectedFields"][] = "prod_8_qty";
$tdatadc[".updateSelectedFields"][] = "prod_9_qty";
$tdatadc[".updateSelectedFields"][] = "prod_10_qty";
$tdatadc[".updateSelectedFields"][] = "prod_1_utp";
$tdatadc[".updateSelectedFields"][] = "prod_2_utp";
$tdatadc[".updateSelectedFields"][] = "prod_3_utp";
$tdatadc[".updateSelectedFields"][] = "prod_4_utp";
$tdatadc[".updateSelectedFields"][] = "prod_5_utp";
$tdatadc[".updateSelectedFields"][] = "prod_6_utp";
$tdatadc[".updateSelectedFields"][] = "prod_7_utp";
$tdatadc[".updateSelectedFields"][] = "prod_8_utp";
$tdatadc[".updateSelectedFields"][] = "prod_9_utp";
$tdatadc[".updateSelectedFields"][] = "prod_10_utp";
$tdatadc[".updateSelectedFields"][] = "Site";
$tdatadc[".updateSelectedFields"][] = "gstin_no";
$tdatadc[".updateSelectedFields"][] = "transporter";


$tdatadc[".exportFields"] = array();

$tdatadc[".importFields"] = array();

$tdatadc[".printFields"] = array();

//	id
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 1;
	$fdata["strName"] = "id";
	$fdata["GoodName"] = "id";
	$fdata["ownerTable"] = "dc";
	$fdata["Label"] = GetFieldLabel("dc","id");
	$fdata["FieldType"] = 3;

	
		$fdata["AutoInc"] = true;

	
			
	
	
	
	
	
	

	
	
	
	
		$fdata["strField"] = "id";

		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "id";

	
	
			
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








	$tdatadc["id"] = $fdata;
//	dc_no
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 2;
	$fdata["strName"] = "dc_no";
	$fdata["GoodName"] = "dc_no";
	$fdata["ownerTable"] = "dc";
	$fdata["Label"] = GetFieldLabel("dc","dc_no");
	$fdata["FieldType"] = 200;

	
	
	
			
		$fdata["bListPage"] = true;

		$fdata["bAddPage"] = true;

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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
			$edata["EditParams"].= " maxlength=50";

		$edata["controlWidth"] = 100;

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




	$tdatadc["dc_no"] = $fdata;
//	date
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 3;
	$fdata["strName"] = "date";
	$fdata["GoodName"] = "date";
	$fdata["ownerTable"] = "dc";
	$fdata["Label"] = GetFieldLabel("dc","date");
	$fdata["FieldType"] = 200;

	
	
	
			
		$fdata["bListPage"] = true;

		$fdata["bAddPage"] = true;

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
		$fdata["strField"] = "date";

		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "`date`";

	
	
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




	$tdatadc["date"] = $fdata;
//	party_name
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 4;
	$fdata["strName"] = "party_name";
	$fdata["GoodName"] = "party_name";
	$fdata["ownerTable"] = "dc";
	$fdata["Label"] = GetFieldLabel("dc","party_name");
	$fdata["FieldType"] = 200;

	
	
	
			
		$fdata["bListPage"] = true;

		$fdata["bAddPage"] = true;

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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

	$edata = array("EditFormat" => "Lookup wizard");

	
	

// Begin Lookup settings
				$edata["LookupType"] = 2;
	$edata["LookupTable"] = "customers";
		$edata["autoCompleteFieldsOnEdit"] = 0;
	$edata["autoCompleteFields"] = array();
		$edata["LCType"] = 0;

		$edata["HorizontalLookup"] = true;

		
	$edata["LinkField"] = "customer_name";
	$edata["LinkFieldType"] = 0;
	$edata["DisplayField"] = "customer_name";

	
	$edata["LookupOrderBy"] = "customer_name";

	
	
	
	

	
	
		$edata["SelectSize"] = 1;

// End Lookup Settings


	
	
	
			$edata["acceptFileTypes"] = ".+$";

		$edata["maxNumberOfFiles"] = 1;

	
	
	
	
	
	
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
		$fdata["defaultSearchOption"] = "Equals";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings


//Filters settings
	$fdata["filterTotals"] = 0;
		$fdata["filterMultiSelect"] = 0;
			$fdata["filterFormat"] = "Values list";
		$fdata["showCollapsed"] = false;

		$fdata["sortValueType"] = 0;
		$fdata["numberOfVisibleItems"] = 10;

					$fdata["dependentFilterName"] = "party_address";
	$fdata["dependentFilters"] = array();
					$fdata["dependentFilters"][] = "party_address";
				;
;

	
	
//end of Filters settings


	$tdatadc["party_name"] = $fdata;
//	party_address
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 5;
	$fdata["strName"] = "party_address";
	$fdata["GoodName"] = "party_address";
	$fdata["ownerTable"] = "dc";
	$fdata["Label"] = GetFieldLabel("dc","party_address");
	$fdata["FieldType"] = 200;

	
	
	
			
		$fdata["bListPage"] = true;

		$fdata["bAddPage"] = true;

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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

	$edata = array("EditFormat" => "Lookup wizard");

	
	

// Begin Lookup settings
				$edata["LookupType"] = 2;
	$edata["LookupTable"] = "customers";
		$edata["autoCompleteFieldsOnEdit"] = 0;
	$edata["autoCompleteFields"] = array();
		$edata["autoCompleteFields"][] = array('masterF'=>"party_name", 'lookupF'=>"customer_address");
	$edata["LCType"] = 0;

	
		
	$edata["LinkField"] = "customer_address";
	$edata["LinkFieldType"] = 0;
	$edata["DisplayField"] = "customer_address";

	
	$edata["LookupOrderBy"] = "";

	
	
	
	

	
	
		$edata["SelectSize"] = 1;

// End Lookup Settings


	
	
	
			$edata["acceptFileTypes"] = ".+$";

		$edata["maxNumberOfFiles"] = 1;

	
	
	
	
	
	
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
		$fdata["defaultSearchOption"] = "Equals";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings


//Filters settings
	$fdata["filterTotals"] = 0;
		$fdata["filterMultiSelect"] = 0;
		$fdata["filterTotalFields"] = "id";
		$fdata["filterFormat"] = "Values list";
		$fdata["showCollapsed"] = false;

		$fdata["sortValueType"] = 0;
		$fdata["numberOfVisibleItems"] = 10;

			$fdata["parentFilterField"] = "party_name";
	$fdata["parentFilters"] = array();
					$fdata["parentFilters"][] = "party_name";
				;
;
	
	
	
//end of Filters settings


	$tdatadc["party_address"] = $fdata;
//	your_order_no
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 6;
	$fdata["strName"] = "your_order_no";
	$fdata["GoodName"] = "your_order_no";
	$fdata["ownerTable"] = "dc";
	$fdata["Label"] = GetFieldLabel("dc","your_order_no");
	$fdata["FieldType"] = 200;

	
	
	
			
		$fdata["bListPage"] = true;

		$fdata["bAddPage"] = true;

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
		$fdata["strField"] = "your_order_no";

		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "your_order_no";

	
	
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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings




	$tdatadc["your_order_no"] = $fdata;
//	order_date
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 7;
	$fdata["strName"] = "order_date";
	$fdata["GoodName"] = "order_date";
	$fdata["ownerTable"] = "dc";
	$fdata["Label"] = GetFieldLabel("dc","order_date");
	$fdata["FieldType"] = 200;

	
	
	
			
		$fdata["bListPage"] = true;

		$fdata["bAddPage"] = true;

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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




	$tdatadc["order_date"] = $fdata;

	//shipping
//	dcshiping
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 80;
	$fdata["strName"] = "dcshiping";
	$fdata["GoodName"] = "dcshiping";
	$fdata["ownerTable"] = "dc";
	$fdata["Label"] = GetFieldLabel("dc","dcshiping");
	$fdata["FieldType"] = 200;

	
	
	
			
		$fdata["bListPage"] = true;

		$fdata["bAddPage"] = true;

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
		$fdata["strField"] = "dcshiping";

		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "dcshiping";

	
	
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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings




	$tdatadc["dcshiping"] = $fdata;


//	prod_1
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 8;
	$fdata["strName"] = "prod_1";
	$fdata["GoodName"] = "prod_1";
	$fdata["ownerTable"] = "dc";
	$fdata["Label"] = GetFieldLabel("dc","prod_1");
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

	$edata = array("EditFormat" => "Lookup wizard");

	
	

// Begin Lookup settings
				$edata["LookupType"] = 2;
	$edata["LookupTable"] = "stock";
		$edata["autoCompleteFieldsOnEdit"] = 0;
	$edata["autoCompleteFields"] = array();
		$edata["LCType"] = 0;

	
		
	$edata["LinkField"] = "products";
	$edata["LinkFieldType"] = 0;
	$edata["DisplayField"] = "products";

	
	$edata["LookupOrderBy"] = "";

	
	
	
	

	
	
		$edata["SelectSize"] = 1;

// End Lookup Settings


	
	
	
			$edata["acceptFileTypes"] = ".+$";

		$edata["maxNumberOfFiles"] = 1;

	
	
	
	
	
	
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
		$fdata["defaultSearchOption"] = "Equals";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings




	$tdatadc["prod_1"] = $fdata;
//	prod_2
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 9;
	$fdata["strName"] = "prod_2";
	$fdata["GoodName"] = "prod_2";
	$fdata["ownerTable"] = "dc";
	$fdata["Label"] = GetFieldLabel("dc","prod_2");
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

	$edata = array("EditFormat" => "Lookup wizard");

	
	

// Begin Lookup settings
				$edata["LookupType"] = 2;
	$edata["LookupTable"] = "stock";
		$edata["autoCompleteFieldsOnEdit"] = 0;
	$edata["autoCompleteFields"] = array();
		$edata["LCType"] = 0;

	
		
	$edata["LinkField"] = "products";
	$edata["LinkFieldType"] = 0;
	$edata["DisplayField"] = "products";

	
	$edata["LookupOrderBy"] = "";

	
	
	
	

	
	
		$edata["SelectSize"] = 1;

// End Lookup Settings


	
	
	
			$edata["acceptFileTypes"] = ".+$";

		$edata["maxNumberOfFiles"] = 1;

	
	
	
	
	
	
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
		$fdata["defaultSearchOption"] = "Equals";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings




	$tdatadc["prod_2"] = $fdata;
//	prod_3
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 10;
	$fdata["strName"] = "prod_3";
	$fdata["GoodName"] = "prod_3";
	$fdata["ownerTable"] = "dc";
	$fdata["Label"] = GetFieldLabel("dc","prod_3");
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

	$edata = array("EditFormat" => "Lookup wizard");

	
	

// Begin Lookup settings
				$edata["LookupType"] = 2;
	$edata["LookupTable"] = "stock";
		$edata["autoCompleteFieldsOnEdit"] = 0;
	$edata["autoCompleteFields"] = array();
		$edata["LCType"] = 0;

	
		
	$edata["LinkField"] = "products";
	$edata["LinkFieldType"] = 0;
	$edata["DisplayField"] = "products";

	
	$edata["LookupOrderBy"] = "";

	
	
	
	

	
	
		$edata["SelectSize"] = 1;

// End Lookup Settings


	
	
	
			$edata["acceptFileTypes"] = ".+$";

		$edata["maxNumberOfFiles"] = 1;

	
	
	
	
	
	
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
		$fdata["defaultSearchOption"] = "Equals";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings




	$tdatadc["prod_3"] = $fdata;
//	prod_4
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 11;
	$fdata["strName"] = "prod_4";
	$fdata["GoodName"] = "prod_4";
	$fdata["ownerTable"] = "dc";
	$fdata["Label"] = GetFieldLabel("dc","prod_4");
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

	$edata = array("EditFormat" => "Lookup wizard");

	
	

// Begin Lookup settings
				$edata["LookupType"] = 2;
	$edata["LookupTable"] = "stock";
		$edata["autoCompleteFieldsOnEdit"] = 0;
	$edata["autoCompleteFields"] = array();
		$edata["LCType"] = 0;

	
		
	$edata["LinkField"] = "products";
	$edata["LinkFieldType"] = 0;
	$edata["DisplayField"] = "products";

	
	$edata["LookupOrderBy"] = "";

	
	
	
	

	
	
		$edata["SelectSize"] = 1;

// End Lookup Settings


	
	
	
			$edata["acceptFileTypes"] = ".+$";

		$edata["maxNumberOfFiles"] = 1;

	
	
	
	
	
	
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
		$fdata["defaultSearchOption"] = "Equals";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings




	$tdatadc["prod_4"] = $fdata;
//	prod_5
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 12;
	$fdata["strName"] = "prod_5";
	$fdata["GoodName"] = "prod_5";
	$fdata["ownerTable"] = "dc";
	$fdata["Label"] = GetFieldLabel("dc","prod_5");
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

	$edata = array("EditFormat" => "Lookup wizard");

	
	

// Begin Lookup settings
				$edata["LookupType"] = 2;
	$edata["LookupTable"] = "stock";
		$edata["autoCompleteFieldsOnEdit"] = 0;
	$edata["autoCompleteFields"] = array();
		$edata["LCType"] = 0;

	
		
	$edata["LinkField"] = "products";
	$edata["LinkFieldType"] = 0;
	$edata["DisplayField"] = "products";

	
	$edata["LookupOrderBy"] = "";

	
	
	
	

	
	
		$edata["SelectSize"] = 1;

// End Lookup Settings


	
	
	
			$edata["acceptFileTypes"] = ".+$";

		$edata["maxNumberOfFiles"] = 1;

	
	
	
	
	
	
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
		$fdata["defaultSearchOption"] = "Equals";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings




	$tdatadc["prod_5"] = $fdata;
//	prod_6
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 13;
	$fdata["strName"] = "prod_6";
	$fdata["GoodName"] = "prod_6";
	$fdata["ownerTable"] = "dc";
	$fdata["Label"] = GetFieldLabel("dc","prod_6");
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

	$edata = array("EditFormat" => "Lookup wizard");

	
	

// Begin Lookup settings
				$edata["LookupType"] = 2;
	$edata["LookupTable"] = "stock";
		$edata["autoCompleteFieldsOnEdit"] = 0;
	$edata["autoCompleteFields"] = array();
		$edata["LCType"] = 0;

	
		
	$edata["LinkField"] = "products";
	$edata["LinkFieldType"] = 0;
	$edata["DisplayField"] = "products";

	
	$edata["LookupOrderBy"] = "";

	
	
	
	

	
	
		$edata["SelectSize"] = 1;

// End Lookup Settings


	
	
	
			$edata["acceptFileTypes"] = ".+$";

		$edata["maxNumberOfFiles"] = 1;

	
	
	
	
	
	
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
		$fdata["defaultSearchOption"] = "Equals";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings




	$tdatadc["prod_6"] = $fdata;
//	prod_7
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 14;
	$fdata["strName"] = "prod_7";
	$fdata["GoodName"] = "prod_7";
	$fdata["ownerTable"] = "dc";
	$fdata["Label"] = GetFieldLabel("dc","prod_7");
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

	$edata = array("EditFormat" => "Lookup wizard");

	
	

// Begin Lookup settings
				$edata["LookupType"] = 2;
	$edata["LookupTable"] = "stock";
		$edata["autoCompleteFieldsOnEdit"] = 0;
	$edata["autoCompleteFields"] = array();
		$edata["LCType"] = 0;

	
		
	$edata["LinkField"] = "products";
	$edata["LinkFieldType"] = 0;
	$edata["DisplayField"] = "products";

	
	$edata["LookupOrderBy"] = "";

	
	
	
	

	
	
		$edata["SelectSize"] = 1;

// End Lookup Settings


	
	
	
			$edata["acceptFileTypes"] = ".+$";

		$edata["maxNumberOfFiles"] = 1;

	
	
	
	
	
	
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
		$fdata["defaultSearchOption"] = "Equals";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings




	$tdatadc["prod_7"] = $fdata;
//	prod_8
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 15;
	$fdata["strName"] = "prod_8";
	$fdata["GoodName"] = "prod_8";
	$fdata["ownerTable"] = "dc";
	$fdata["Label"] = GetFieldLabel("dc","prod_8");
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

	$edata = array("EditFormat" => "Lookup wizard");

	
	

// Begin Lookup settings
				$edata["LookupType"] = 2;
	$edata["LookupTable"] = "stock";
		$edata["autoCompleteFieldsOnEdit"] = 0;
	$edata["autoCompleteFields"] = array();
		$edata["LCType"] = 0;

	
		
	$edata["LinkField"] = "products";
	$edata["LinkFieldType"] = 0;
	$edata["DisplayField"] = "products";

	
	$edata["LookupOrderBy"] = "";

	
	
	
	

	
	
		$edata["SelectSize"] = 1;

// End Lookup Settings


	
	
	
			$edata["acceptFileTypes"] = ".+$";

		$edata["maxNumberOfFiles"] = 1;

	
	
	
	
	
	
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
		$fdata["defaultSearchOption"] = "Equals";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings




	$tdatadc["prod_8"] = $fdata;
//	prod_9
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 16;
	$fdata["strName"] = "prod_9";
	$fdata["GoodName"] = "prod_9";
	$fdata["ownerTable"] = "dc";
	$fdata["Label"] = GetFieldLabel("dc","prod_9");
	$fdata["FieldType"] = 200;

	
	
	
			
		$fdata["bListPage"] = true;

		$fdata["bAddPage"] = true;

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
		$fdata["strField"] = "prod_9";

		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "prod_9";

	
	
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

	$edata = array("EditFormat" => "Lookup wizard");

	
	

// Begin Lookup settings
				$edata["LookupType"] = 2;
	$edata["LookupTable"] = "stock";
		$edata["autoCompleteFieldsOnEdit"] = 0;
	$edata["autoCompleteFields"] = array();
		$edata["LCType"] = 0;

	
		
	$edata["LinkField"] = "products";
	$edata["LinkFieldType"] = 0;
	$edata["DisplayField"] = "products";

	
	$edata["LookupOrderBy"] = "";

	
	
	
	

	
	
		$edata["SelectSize"] = 1;

// End Lookup Settings


	
	
	
			$edata["acceptFileTypes"] = ".+$";

		$edata["maxNumberOfFiles"] = 1;

	
	
	
	
	
	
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
		$fdata["defaultSearchOption"] = "Equals";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings




	$tdatadc["prod_9"] = $fdata;
//	prod_10
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 17;
	$fdata["strName"] = "prod_10";
	$fdata["GoodName"] = "prod_10";
	$fdata["ownerTable"] = "dc";
	$fdata["Label"] = GetFieldLabel("dc","prod_10");
	$fdata["FieldType"] = 200;

	
	
	
			
		$fdata["bListPage"] = true;

		$fdata["bAddPage"] = true;

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
		$fdata["strField"] = "prod_10";

		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "prod_10";

	
	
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

	$edata = array("EditFormat" => "Lookup wizard");

	
	

// Begin Lookup settings
				$edata["LookupType"] = 2;
	$edata["LookupTable"] = "stock";
		$edata["autoCompleteFieldsOnEdit"] = 0;
	$edata["autoCompleteFields"] = array();
		$edata["LCType"] = 0;

	
		
	$edata["LinkField"] = "products";
	$edata["LinkFieldType"] = 0;
	$edata["DisplayField"] = "products";

	
	$edata["LookupOrderBy"] = "";

	
	
	
	

	
	
		$edata["SelectSize"] = 1;

// End Lookup Settings


	
	
	
			$edata["acceptFileTypes"] = ".+$";

		$edata["maxNumberOfFiles"] = 1;

	
	
	
	
	
	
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
		$fdata["defaultSearchOption"] = "Equals";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings




	$tdatadc["prod_10"] = $fdata;
//	prod_1_qty
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 18;
	$fdata["strName"] = "prod_1_qty";
	$fdata["GoodName"] = "prod_1_qty";
	$fdata["ownerTable"] = "dc";
	$fdata["Label"] = GetFieldLabel("dc","prod_1_qty");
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
			$edata["EditParams"].= " maxlength=11";

		$edata["controlWidth"] = 102;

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




	$tdatadc["prod_1_qty"] = $fdata;
//	prod_2_qty
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 19;
	$fdata["strName"] = "prod_2_qty";
	$fdata["GoodName"] = "prod_2_qty";
	$fdata["ownerTable"] = "dc";
	$fdata["Label"] = GetFieldLabel("dc","prod_2_qty");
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
			$edata["EditParams"].= " maxlength=11";

		$edata["controlWidth"] = 102;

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




	$tdatadc["prod_2_qty"] = $fdata;
//	prod_3_qty
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 20;
	$fdata["strName"] = "prod_3_qty";
	$fdata["GoodName"] = "prod_3_qty";
	$fdata["ownerTable"] = "dc";
	$fdata["Label"] = GetFieldLabel("dc","prod_3_qty");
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
			$edata["EditParams"].= " maxlength=11";

		$edata["controlWidth"] = 102;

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




	$tdatadc["prod_3_qty"] = $fdata;
//	prod_4_qty
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 21;
	$fdata["strName"] = "prod_4_qty";
	$fdata["GoodName"] = "prod_4_qty";
	$fdata["ownerTable"] = "dc";
	$fdata["Label"] = GetFieldLabel("dc","prod_4_qty");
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
			$edata["EditParams"].= " maxlength=11";

		$edata["controlWidth"] = 102;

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




	$tdatadc["prod_4_qty"] = $fdata;
//	prod_5_qty
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 22;
	$fdata["strName"] = "prod_5_qty";
	$fdata["GoodName"] = "prod_5_qty";
	$fdata["ownerTable"] = "dc";
	$fdata["Label"] = GetFieldLabel("dc","prod_5_qty");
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
			$edata["EditParams"].= " maxlength=11";

		$edata["controlWidth"] = 102;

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




	$tdatadc["prod_5_qty"] = $fdata;
//	prod_6_qty
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 23;
	$fdata["strName"] = "prod_6_qty";
	$fdata["GoodName"] = "prod_6_qty";
	$fdata["ownerTable"] = "dc";
	$fdata["Label"] = GetFieldLabel("dc","prod_6_qty");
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
			$edata["EditParams"].= " maxlength=11";

		$edata["controlWidth"] = 102;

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




	$tdatadc["prod_6_qty"] = $fdata;
//	prod_7_qty
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 24;
	$fdata["strName"] = "prod_7_qty";
	$fdata["GoodName"] = "prod_7_qty";
	$fdata["ownerTable"] = "dc";
	$fdata["Label"] = GetFieldLabel("dc","prod_7_qty");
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
			$edata["EditParams"].= " maxlength=11";

		$edata["controlWidth"] = 102;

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




	$tdatadc["prod_7_qty"] = $fdata;
//	prod_8_qty
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 25;
	$fdata["strName"] = "prod_8_qty";
	$fdata["GoodName"] = "prod_8_qty";
	$fdata["ownerTable"] = "dc";
	$fdata["Label"] = GetFieldLabel("dc","prod_8_qty");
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
			$edata["EditParams"].= " maxlength=11";

		$edata["controlWidth"] = 102;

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




	$tdatadc["prod_8_qty"] = $fdata;
//	prod_9_qty
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 26;
	$fdata["strName"] = "prod_9_qty";
	$fdata["GoodName"] = "prod_9_qty";
	$fdata["ownerTable"] = "dc";
	$fdata["Label"] = GetFieldLabel("dc","prod_9_qty");
	$fdata["FieldType"] = 200;

	
	
	
			
		$fdata["bListPage"] = true;

		$fdata["bAddPage"] = true;

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
		$fdata["strField"] = "prod_9_qty";

		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "prod_9_qty";

	
	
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

		$edata["controlWidth"] = 102;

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




	$tdatadc["prod_9_qty"] = $fdata;
//	prod_10_qty
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 27;
	$fdata["strName"] = "prod_10_qty";
	$fdata["GoodName"] = "prod_10_qty";
	$fdata["ownerTable"] = "dc";
	$fdata["Label"] = GetFieldLabel("dc","prod_10_qty");
	$fdata["FieldType"] = 200;

	
	
	
			
		$fdata["bListPage"] = true;

		$fdata["bAddPage"] = true;

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
		$fdata["strField"] = "prod_10_qty";

		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "prod_10_qty";

	
	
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

		$edata["controlWidth"] = 102;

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




	$tdatadc["prod_10_qty"] = $fdata;
//	prod_1_utp
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 28;
	$fdata["strName"] = "prod_1_utp";
	$fdata["GoodName"] = "prod_1_utp";
	$fdata["ownerTable"] = "dc";
	$fdata["Label"] = GetFieldLabel("dc","prod_1_utp");
	$fdata["FieldType"] = 200;

	
	
	
			
		$fdata["bListPage"] = true;

		$fdata["bAddPage"] = true;

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
		$fdata["strField"] = "prod_1_utp";

		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "prod_1_utp";

	
	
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

	$edata = array("EditFormat" => "Lookup wizard");

	
	

// Begin Lookup settings
				$edata["LookupType"] = 2;
	$edata["LookupTable"] = "units";
		$edata["autoCompleteFieldsOnEdit"] = 0;
	$edata["autoCompleteFields"] = array();
		$edata["LCType"] = 0;

	
		
	$edata["LinkField"] = "units";
	$edata["LinkFieldType"] = 200;
	$edata["DisplayField"] = "units";

	
	$edata["LookupOrderBy"] = "";

	
	
	
	

	
	
		$edata["SelectSize"] = 1;

// End Lookup Settings


	
	
	
			$edata["acceptFileTypes"] = ".+$";

		$edata["maxNumberOfFiles"] = 1;

	
	
	
	
	
	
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
		$fdata["defaultSearchOption"] = "Equals";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings




	$tdatadc["prod_1_utp"] = $fdata;
//	prod_2_utp
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 29;
	$fdata["strName"] = "prod_2_utp";
	$fdata["GoodName"] = "prod_2_utp";
	$fdata["ownerTable"] = "dc";
	$fdata["Label"] = GetFieldLabel("dc","prod_2_utp");
	$fdata["FieldType"] = 200;

	
	
	
			
		$fdata["bListPage"] = true;

		$fdata["bAddPage"] = true;

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
		$fdata["strField"] = "prod_2_utp";

		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "prod_2_utp";

	
	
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

	$edata = array("EditFormat" => "Lookup wizard");

	
	

// Begin Lookup settings
				$edata["LookupType"] = 2;
	$edata["LookupTable"] = "units";
		$edata["autoCompleteFieldsOnEdit"] = 0;
	$edata["autoCompleteFields"] = array();
		$edata["LCType"] = 0;

	
		
	$edata["LinkField"] = "units";
	$edata["LinkFieldType"] = 200;
	$edata["DisplayField"] = "units";

	
	$edata["LookupOrderBy"] = "";

	
	
	
	

	
	
		$edata["SelectSize"] = 1;

// End Lookup Settings


	
	
	
			$edata["acceptFileTypes"] = ".+$";

		$edata["maxNumberOfFiles"] = 1;

	
	
	
	
	
	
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
		$fdata["defaultSearchOption"] = "Equals";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings




	$tdatadc["prod_2_utp"] = $fdata;
//	prod_3_utp
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 30;
	$fdata["strName"] = "prod_3_utp";
	$fdata["GoodName"] = "prod_3_utp";
	$fdata["ownerTable"] = "dc";
	$fdata["Label"] = GetFieldLabel("dc","prod_3_utp");
	$fdata["FieldType"] = 200;

	
	
	
			
		$fdata["bListPage"] = true;

		$fdata["bAddPage"] = true;

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
		$fdata["strField"] = "prod_3_utp";

		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "prod_3_utp";

	
	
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

	$edata = array("EditFormat" => "Lookup wizard");

	
	

// Begin Lookup settings
				$edata["LookupType"] = 2;
	$edata["LookupTable"] = "units";
		$edata["autoCompleteFieldsOnEdit"] = 0;
	$edata["autoCompleteFields"] = array();
		$edata["LCType"] = 0;

	
		
	$edata["LinkField"] = "units";
	$edata["LinkFieldType"] = 200;
	$edata["DisplayField"] = "units";

	
	$edata["LookupOrderBy"] = "";

	
	
	
	

	
	
		$edata["SelectSize"] = 1;

// End Lookup Settings


	
	
	
			$edata["acceptFileTypes"] = ".+$";

		$edata["maxNumberOfFiles"] = 1;

	
	
	
	
	
	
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
		$fdata["defaultSearchOption"] = "Equals";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings




	$tdatadc["prod_3_utp"] = $fdata;
//	prod_4_utp
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 31;
	$fdata["strName"] = "prod_4_utp";
	$fdata["GoodName"] = "prod_4_utp";
	$fdata["ownerTable"] = "dc";
	$fdata["Label"] = GetFieldLabel("dc","prod_4_utp");
	$fdata["FieldType"] = 200;

	
	
	
			
		$fdata["bListPage"] = true;

		$fdata["bAddPage"] = true;

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
		$fdata["strField"] = "prod_4_utp";

		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "prod_4_utp";

	
	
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

	$edata = array("EditFormat" => "Lookup wizard");

	
	

// Begin Lookup settings
				$edata["LookupType"] = 2;
	$edata["LookupTable"] = "units";
		$edata["autoCompleteFieldsOnEdit"] = 0;
	$edata["autoCompleteFields"] = array();
		$edata["LCType"] = 0;

	
		
	$edata["LinkField"] = "units";
	$edata["LinkFieldType"] = 200;
	$edata["DisplayField"] = "units";

	
	$edata["LookupOrderBy"] = "";

	
	
	
	

	
	
		$edata["SelectSize"] = 1;

// End Lookup Settings


	
	
	
			$edata["acceptFileTypes"] = ".+$";

		$edata["maxNumberOfFiles"] = 1;

	
	
	
	
	
	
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
		$fdata["defaultSearchOption"] = "Equals";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings




	$tdatadc["prod_4_utp"] = $fdata;
//	prod_5_utp
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 32;
	$fdata["strName"] = "prod_5_utp";
	$fdata["GoodName"] = "prod_5_utp";
	$fdata["ownerTable"] = "dc";
	$fdata["Label"] = GetFieldLabel("dc","prod_5_utp");
	$fdata["FieldType"] = 200;

	
	
	
			
		$fdata["bListPage"] = true;

		$fdata["bAddPage"] = true;

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
		$fdata["strField"] = "prod_5_utp";

		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "prod_5_utp";

	
	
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

	$edata = array("EditFormat" => "Lookup wizard");

	
	

// Begin Lookup settings
				$edata["LookupType"] = 2;
	$edata["LookupTable"] = "units";
		$edata["autoCompleteFieldsOnEdit"] = 0;
	$edata["autoCompleteFields"] = array();
		$edata["LCType"] = 0;

	
		
	$edata["LinkField"] = "units";
	$edata["LinkFieldType"] = 200;
	$edata["DisplayField"] = "units";

	
	$edata["LookupOrderBy"] = "";

	
	
	
	

	
	
		$edata["SelectSize"] = 1;

// End Lookup Settings


	
	
	
			$edata["acceptFileTypes"] = ".+$";

		$edata["maxNumberOfFiles"] = 1;

	
	
	
	
	
	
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
		$fdata["defaultSearchOption"] = "Equals";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings




	$tdatadc["prod_5_utp"] = $fdata;
//	prod_6_utp
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 33;
	$fdata["strName"] = "prod_6_utp";
	$fdata["GoodName"] = "prod_6_utp";
	$fdata["ownerTable"] = "dc";
	$fdata["Label"] = GetFieldLabel("dc","prod_6_utp");
	$fdata["FieldType"] = 200;

	
	
	
			
		$fdata["bListPage"] = true;

		$fdata["bAddPage"] = true;

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
		$fdata["strField"] = "prod_6_utp";

		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "prod_6_utp";

	
	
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

	$edata = array("EditFormat" => "Lookup wizard");

	
	

// Begin Lookup settings
				$edata["LookupType"] = 2;
	$edata["LookupTable"] = "units";
		$edata["autoCompleteFieldsOnEdit"] = 0;
	$edata["autoCompleteFields"] = array();
		$edata["LCType"] = 0;

	
		
	$edata["LinkField"] = "units";
	$edata["LinkFieldType"] = 200;
	$edata["DisplayField"] = "units";

	
	$edata["LookupOrderBy"] = "";

	
	
	
	

	
	
		$edata["SelectSize"] = 1;

// End Lookup Settings


	
	
	
			$edata["acceptFileTypes"] = ".+$";

		$edata["maxNumberOfFiles"] = 1;

	
	
	
	
	
	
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
		$fdata["defaultSearchOption"] = "Equals";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings




	$tdatadc["prod_6_utp"] = $fdata;
//	prod_7_utp
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 34;
	$fdata["strName"] = "prod_7_utp";
	$fdata["GoodName"] = "prod_7_utp";
	$fdata["ownerTable"] = "dc";
	$fdata["Label"] = GetFieldLabel("dc","prod_7_utp");
	$fdata["FieldType"] = 200;

	
	
	
			
		$fdata["bListPage"] = true;

		$fdata["bAddPage"] = true;

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
		$fdata["strField"] = "prod_7_utp";

		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "prod_7_utp";

	
	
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

	$edata = array("EditFormat" => "Lookup wizard");

	
	

// Begin Lookup settings
				$edata["LookupType"] = 2;
	$edata["LookupTable"] = "units";
		$edata["autoCompleteFieldsOnEdit"] = 0;
	$edata["autoCompleteFields"] = array();
		$edata["LCType"] = 0;

	
		
	$edata["LinkField"] = "units";
	$edata["LinkFieldType"] = 200;
	$edata["DisplayField"] = "units";

	
	$edata["LookupOrderBy"] = "";

	
	
	
	

	
	
		$edata["SelectSize"] = 1;

// End Lookup Settings


	
	
	
			$edata["acceptFileTypes"] = ".+$";

		$edata["maxNumberOfFiles"] = 1;

	
	
	
	
	
	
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
		$fdata["defaultSearchOption"] = "Equals";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings




	$tdatadc["prod_7_utp"] = $fdata;
//	prod_8_utp
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 35;
	$fdata["strName"] = "prod_8_utp";
	$fdata["GoodName"] = "prod_8_utp";
	$fdata["ownerTable"] = "dc";
	$fdata["Label"] = GetFieldLabel("dc","prod_8_utp");
	$fdata["FieldType"] = 200;

	
	
	
			
		$fdata["bListPage"] = true;

		$fdata["bAddPage"] = true;

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
		$fdata["strField"] = "prod_8_utp";

		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "prod_8_utp";

	
	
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

	$edata = array("EditFormat" => "Lookup wizard");

	
	

// Begin Lookup settings
				$edata["LookupType"] = 2;
	$edata["LookupTable"] = "units";
		$edata["autoCompleteFieldsOnEdit"] = 0;
	$edata["autoCompleteFields"] = array();
		$edata["LCType"] = 0;

	
		
	$edata["LinkField"] = "units";
	$edata["LinkFieldType"] = 200;
	$edata["DisplayField"] = "units";

	
	$edata["LookupOrderBy"] = "";

	
	
	
	

	
	
		$edata["SelectSize"] = 1;

// End Lookup Settings


	
	
	
			$edata["acceptFileTypes"] = ".+$";

		$edata["maxNumberOfFiles"] = 1;

	
	
	
	
	
	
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
		$fdata["defaultSearchOption"] = "Equals";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings




	$tdatadc["prod_8_utp"] = $fdata;
//	prod_9_utp
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 36;
	$fdata["strName"] = "prod_9_utp";
	$fdata["GoodName"] = "prod_9_utp";
	$fdata["ownerTable"] = "dc";
	$fdata["Label"] = GetFieldLabel("dc","prod_9_utp");
	$fdata["FieldType"] = 200;

	
	
	
			
		$fdata["bListPage"] = true;

		$fdata["bAddPage"] = true;

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
		$fdata["strField"] = "prod_9_utp";

		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "prod_9_utp";

	
	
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

	$edata = array("EditFormat" => "Lookup wizard");

	
	

// Begin Lookup settings
				$edata["LookupType"] = 2;
	$edata["LookupTable"] = "units";
		$edata["autoCompleteFieldsOnEdit"] = 0;
	$edata["autoCompleteFields"] = array();
		$edata["LCType"] = 0;

	
		
	$edata["LinkField"] = "units";
	$edata["LinkFieldType"] = 200;
	$edata["DisplayField"] = "units";

	
	$edata["LookupOrderBy"] = "";

	
	
	
	

	
	
		$edata["SelectSize"] = 1;

// End Lookup Settings


	
	
	
			$edata["acceptFileTypes"] = ".+$";

		$edata["maxNumberOfFiles"] = 1;

	
	
	
	
	
	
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
		$fdata["defaultSearchOption"] = "Equals";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings




	$tdatadc["prod_9_utp"] = $fdata;
//	prod_10_utp
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 37;
	$fdata["strName"] = "prod_10_utp";
	$fdata["GoodName"] = "prod_10_utp";
	$fdata["ownerTable"] = "dc";
	$fdata["Label"] = GetFieldLabel("dc","prod_10_utp");
	$fdata["FieldType"] = 200;

	
	
	
			
		$fdata["bListPage"] = true;

		$fdata["bAddPage"] = true;

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
		$fdata["strField"] = "prod_10_utp";

		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "prod_10_utp";

	
	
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

	$edata = array("EditFormat" => "Lookup wizard");

	
	

// Begin Lookup settings
				$edata["LookupType"] = 2;
	$edata["LookupTable"] = "units";
		$edata["autoCompleteFieldsOnEdit"] = 0;
	$edata["autoCompleteFields"] = array();
		$edata["LCType"] = 0;

	
		
	$edata["LinkField"] = "units";
	$edata["LinkFieldType"] = 200;
	$edata["DisplayField"] = "units";

	
	$edata["LookupOrderBy"] = "";

	
	
	
	

	
	
		$edata["SelectSize"] = 1;

// End Lookup Settings


	
	
	
			$edata["acceptFileTypes"] = ".+$";

		$edata["maxNumberOfFiles"] = 1;

	
	
	
	
	
	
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
		$fdata["defaultSearchOption"] = "Equals";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings




	$tdatadc["prod_10_utp"] = $fdata;
//	Site
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 38;
	$fdata["strName"] = "Site";
	$fdata["GoodName"] = "Site";
	$fdata["ownerTable"] = "dc";
	$fdata["Label"] = GetFieldLabel("dc","Site");
	$fdata["FieldType"] = 200;

	
	
	
			
		$fdata["bListPage"] = true;

		$fdata["bAddPage"] = true;

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
		$fdata["strField"] = "Site";

		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "Site";

	
	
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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings




	$tdatadc["Site"] = $fdata;
//	gstin_no
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 39;
	$fdata["strName"] = "gstin_no";
	$fdata["GoodName"] = "gstin_no";
	$fdata["ownerTable"] = "dc";
	$fdata["Label"] = GetFieldLabel("dc","gstin_no");
	$fdata["FieldType"] = 200;

	
	
	
			
		$fdata["bListPage"] = true;

		$fdata["bAddPage"] = true;

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
		$fdata["strField"] = "gstin_no";

		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "gstin_no";

	
	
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




	$tdatadc["gstin_no"] = $fdata;
//	transporter
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 40;
	$fdata["strName"] = "transporter";
	$fdata["GoodName"] = "transporter";
	$fdata["ownerTable"] = "dc";
	$fdata["Label"] = GetFieldLabel("dc","transporter");
	$fdata["FieldType"] = 200;

	
	
	
			
		$fdata["bListPage"] = true;

		$fdata["bAddPage"] = true;

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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




	$tdatadc["transporter"] = $fdata;


$tables_data["dc"]=&$tdatadc;
$field_labels["dc"] = &$fieldLabelsdc;
$fieldToolTips["dc"] = &$fieldToolTipsdc;
$placeHolders["dc"] = &$placeHoldersdc;
$page_titles["dc"] = &$pageTitlesdc;

// -----------------start  prepare master-details data arrays ------------------------------//
// tables which are detail tables for current table (master)
$detailsTablesData["dc"] = array();

// tables which are master tables for current table (detail)
$masterTablesData["dc"] = array();


// -----------------end  prepare master-details data arrays ------------------------------//

require_once(getabspath("classes/sql.php"));










function createSqlQuery_dc()
{
$proto4=array();
$proto4["m_strHead"] = "SELECT";
$proto4["m_strFieldList"] = "id,  	dc_no,  	`date`,  	party_name,  	party_address,  	your_order_no,  	order_date, dcshiping, 	prod_1,  	prod_2,  	prod_3,  	prod_4,  	prod_5,  	prod_6,  	prod_7,  	prod_8,  	prod_9,  	prod_10,  	prod_1_qty,  	prod_2_qty,  	prod_3_qty,  	prod_4_qty,  	prod_5_qty,  	prod_6_qty,  	prod_7_qty,  	prod_8_qty,  	prod_9_qty,  	prod_10_qty,  	prod_1_utp,  	prod_2_utp,  	prod_3_utp,  	prod_4_utp,  	prod_5_utp,  	prod_6_utp,  	prod_7_utp,  	prod_8_utp,  	prod_9_utp,  	prod_10_utp,  	Site,  	gstin_no,  	transporter";
$proto4["m_strFrom"] = "FROM dc";
$proto4["m_strWhere"] = "";
$proto4["m_strOrderBy"] = "";
$proto4["m_strTail"] = "";
	
		;
			$proto4["cipherer"] = null;
$proto6=array();
$proto6["m_sql"] = "";
$proto6["m_uniontype"] = "SQLL_UNKNOWN";
	$obj = new SQLNonParsed(array(
	"m_sql" => ""
));

$proto6["m_column"]=$obj;
$proto6["m_contained"] = array();
$proto6["m_strCase"] = "";
$proto6["m_havingmode"] = false;
$proto6["m_inBrackets"] = false;
$proto6["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto6);

$proto4["m_where"] = $obj;
$proto8=array();
$proto8["m_sql"] = "";
$proto8["m_uniontype"] = "SQLL_UNKNOWN";
	$obj = new SQLNonParsed(array(
	"m_sql" => ""
));

$proto8["m_column"]=$obj;
$proto8["m_contained"] = array();
$proto8["m_strCase"] = "";
$proto8["m_havingmode"] = false;
$proto8["m_inBrackets"] = false;
$proto8["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto8);

$proto4["m_having"] = $obj;
$proto4["m_fieldlist"] = array();
						$proto10=array();
			$obj = new SQLField(array(
	"m_strName" => "id",
	"m_strTable" => "dc",
	"m_srcTableName" => "dc"
));

$proto10["m_sql"] = "id";
$proto10["m_srcTableName"] = "dc";
$proto10["m_expr"]=$obj;
$proto10["m_alias"] = "";
$obj = new SQLFieldListItem($proto10);

$proto4["m_fieldlist"][]=$obj;
						$proto12=array();
			$obj = new SQLField(array(
	"m_strName" => "dc_no",
	"m_strTable" => "dc",
	"m_srcTableName" => "dc"
));

$proto12["m_sql"] = "dc_no";
$proto12["m_srcTableName"] = "dc";
$proto12["m_expr"]=$obj;
$proto12["m_alias"] = "";
$obj = new SQLFieldListItem($proto12);

$proto4["m_fieldlist"][]=$obj;
						$proto14=array();
			$obj = new SQLField(array(
	"m_strName" => "date",
	"m_strTable" => "dc",
	"m_srcTableName" => "dc"
));

$proto14["m_sql"] = "`date`";
$proto14["m_srcTableName"] = "dc";
$proto14["m_expr"]=$obj;
$proto14["m_alias"] = "";
$obj = new SQLFieldListItem($proto14);

$proto4["m_fieldlist"][]=$obj;
						$proto16=array();
			$obj = new SQLField(array(
	"m_strName" => "party_name",
	"m_strTable" => "dc",
	"m_srcTableName" => "dc"
));

$proto16["m_sql"] = "party_name";
$proto16["m_srcTableName"] = "dc";
$proto16["m_expr"]=$obj;
$proto16["m_alias"] = "";
$obj = new SQLFieldListItem($proto16);

$proto4["m_fieldlist"][]=$obj;
						$proto18=array();
			$obj = new SQLField(array(
	"m_strName" => "party_address",
	"m_strTable" => "dc",
	"m_srcTableName" => "dc"
));

$proto18["m_sql"] = "party_address";
$proto18["m_srcTableName"] = "dc";
$proto18["m_expr"]=$obj;
$proto18["m_alias"] = "";
$obj = new SQLFieldListItem($proto18);

$proto4["m_fieldlist"][]=$obj;
						$proto20=array();
			$obj = new SQLField(array(
	"m_strName" => "your_order_no",
	"m_strTable" => "dc",
	"m_srcTableName" => "dc"
));

$proto20["m_sql"] = "your_order_no";
$proto20["m_srcTableName"] = "dc";
$proto20["m_expr"]=$obj;
$proto20["m_alias"] = "";
$obj = new SQLFieldListItem($proto20);

$proto4["m_fieldlist"][]=$obj;
						$proto22=array();
			$obj = new SQLField(array(
	"m_strName" => "order_date",
	"m_strTable" => "dc",
	"m_srcTableName" => "dc"
));

$proto22["m_sql"] = "order_date";
$proto22["m_srcTableName"] = "dc";
$proto22["m_expr"]=$obj;
$proto22["m_alias"] = "";
$obj = new SQLFieldListItem($proto22);

$proto4["m_fieldlist"][]=$obj;
						$proto22=array();
			$obj = new SQLField(array(
	"m_strName" => "dcshiping",
	"m_strTable" => "dc",
	"m_srcTableName" => "dc"
));

$proto80["m_sql"] = "dcshiping";
$proto80["m_srcTableName"] = "dc";
$proto80["m_expr"]=$obj;
$proto80["m_alias"] = "";
$obj = new SQLFieldListItem($proto80);


$proto4["m_fieldlist"][]=$obj;
						$proto24=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_1",
	"m_strTable" => "dc",
	"m_srcTableName" => "dc"
));

$proto24["m_sql"] = "prod_1";
$proto24["m_srcTableName"] = "dc";
$proto24["m_expr"]=$obj;
$proto24["m_alias"] = "";
$obj = new SQLFieldListItem($proto24);

$proto4["m_fieldlist"][]=$obj;
						$proto26=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_2",
	"m_strTable" => "dc",
	"m_srcTableName" => "dc"
));

$proto26["m_sql"] = "prod_2";
$proto26["m_srcTableName"] = "dc";
$proto26["m_expr"]=$obj;
$proto26["m_alias"] = "";
$obj = new SQLFieldListItem($proto26);

$proto4["m_fieldlist"][]=$obj;
						$proto28=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_3",
	"m_strTable" => "dc",
	"m_srcTableName" => "dc"
));

$proto28["m_sql"] = "prod_3";
$proto28["m_srcTableName"] = "dc";
$proto28["m_expr"]=$obj;
$proto28["m_alias"] = "";
$obj = new SQLFieldListItem($proto28);

$proto4["m_fieldlist"][]=$obj;
						$proto30=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_4",
	"m_strTable" => "dc",
	"m_srcTableName" => "dc"
));

$proto30["m_sql"] = "prod_4";
$proto30["m_srcTableName"] = "dc";
$proto30["m_expr"]=$obj;
$proto30["m_alias"] = "";
$obj = new SQLFieldListItem($proto30);

$proto4["m_fieldlist"][]=$obj;
						$proto32=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_5",
	"m_strTable" => "dc",
	"m_srcTableName" => "dc"
));

$proto32["m_sql"] = "prod_5";
$proto32["m_srcTableName"] = "dc";
$proto32["m_expr"]=$obj;
$proto32["m_alias"] = "";
$obj = new SQLFieldListItem($proto32);

$proto4["m_fieldlist"][]=$obj;
						$proto34=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_6",
	"m_strTable" => "dc",
	"m_srcTableName" => "dc"
));

$proto34["m_sql"] = "prod_6";
$proto34["m_srcTableName"] = "dc";
$proto34["m_expr"]=$obj;
$proto34["m_alias"] = "";
$obj = new SQLFieldListItem($proto34);

$proto4["m_fieldlist"][]=$obj;
						$proto36=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_7",
	"m_strTable" => "dc",
	"m_srcTableName" => "dc"
));

$proto36["m_sql"] = "prod_7";
$proto36["m_srcTableName"] = "dc";
$proto36["m_expr"]=$obj;
$proto36["m_alias"] = "";
$obj = new SQLFieldListItem($proto36);

$proto4["m_fieldlist"][]=$obj;
						$proto38=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_8",
	"m_strTable" => "dc",
	"m_srcTableName" => "dc"
));

$proto38["m_sql"] = "prod_8";
$proto38["m_srcTableName"] = "dc";
$proto38["m_expr"]=$obj;
$proto38["m_alias"] = "";
$obj = new SQLFieldListItem($proto38);

$proto4["m_fieldlist"][]=$obj;
						$proto40=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_9",
	"m_strTable" => "dc",
	"m_srcTableName" => "dc"
));

$proto40["m_sql"] = "prod_9";
$proto40["m_srcTableName"] = "dc";
$proto40["m_expr"]=$obj;
$proto40["m_alias"] = "";
$obj = new SQLFieldListItem($proto40);

$proto4["m_fieldlist"][]=$obj;
						$proto42=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_10",
	"m_strTable" => "dc",
	"m_srcTableName" => "dc"
));

$proto42["m_sql"] = "prod_10";
$proto42["m_srcTableName"] = "dc";
$proto42["m_expr"]=$obj;
$proto42["m_alias"] = "";
$obj = new SQLFieldListItem($proto42);

$proto4["m_fieldlist"][]=$obj;
						$proto44=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_1_qty",
	"m_strTable" => "dc",
	"m_srcTableName" => "dc"
));

$proto44["m_sql"] = "prod_1_qty";
$proto44["m_srcTableName"] = "dc";
$proto44["m_expr"]=$obj;
$proto44["m_alias"] = "";
$obj = new SQLFieldListItem($proto44);

$proto4["m_fieldlist"][]=$obj;
						$proto46=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_2_qty",
	"m_strTable" => "dc",
	"m_srcTableName" => "dc"
));

$proto46["m_sql"] = "prod_2_qty";
$proto46["m_srcTableName"] = "dc";
$proto46["m_expr"]=$obj;
$proto46["m_alias"] = "";
$obj = new SQLFieldListItem($proto46);

$proto4["m_fieldlist"][]=$obj;
						$proto48=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_3_qty",
	"m_strTable" => "dc",
	"m_srcTableName" => "dc"
));

$proto48["m_sql"] = "prod_3_qty";
$proto48["m_srcTableName"] = "dc";
$proto48["m_expr"]=$obj;
$proto48["m_alias"] = "";
$obj = new SQLFieldListItem($proto48);

$proto4["m_fieldlist"][]=$obj;
						$proto50=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_4_qty",
	"m_strTable" => "dc",
	"m_srcTableName" => "dc"
));

$proto50["m_sql"] = "prod_4_qty";
$proto50["m_srcTableName"] = "dc";
$proto50["m_expr"]=$obj;
$proto50["m_alias"] = "";
$obj = new SQLFieldListItem($proto50);

$proto4["m_fieldlist"][]=$obj;
						$proto52=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_5_qty",
	"m_strTable" => "dc",
	"m_srcTableName" => "dc"
));

$proto52["m_sql"] = "prod_5_qty";
$proto52["m_srcTableName"] = "dc";
$proto52["m_expr"]=$obj;
$proto52["m_alias"] = "";
$obj = new SQLFieldListItem($proto52);

$proto4["m_fieldlist"][]=$obj;
						$proto54=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_6_qty",
	"m_strTable" => "dc",
	"m_srcTableName" => "dc"
));

$proto54["m_sql"] = "prod_6_qty";
$proto54["m_srcTableName"] = "dc";
$proto54["m_expr"]=$obj;
$proto54["m_alias"] = "";
$obj = new SQLFieldListItem($proto54);

$proto4["m_fieldlist"][]=$obj;
						$proto56=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_7_qty",
	"m_strTable" => "dc",
	"m_srcTableName" => "dc"
));

$proto56["m_sql"] = "prod_7_qty";
$proto56["m_srcTableName"] = "dc";
$proto56["m_expr"]=$obj;
$proto56["m_alias"] = "";
$obj = new SQLFieldListItem($proto56);

$proto4["m_fieldlist"][]=$obj;
						$proto58=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_8_qty",
	"m_strTable" => "dc",
	"m_srcTableName" => "dc"
));

$proto58["m_sql"] = "prod_8_qty";
$proto58["m_srcTableName"] = "dc";
$proto58["m_expr"]=$obj;
$proto58["m_alias"] = "";
$obj = new SQLFieldListItem($proto58);

$proto4["m_fieldlist"][]=$obj;
						$proto60=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_9_qty",
	"m_strTable" => "dc",
	"m_srcTableName" => "dc"
));

$proto60["m_sql"] = "prod_9_qty";
$proto60["m_srcTableName"] = "dc";
$proto60["m_expr"]=$obj;
$proto60["m_alias"] = "";
$obj = new SQLFieldListItem($proto60);

$proto4["m_fieldlist"][]=$obj;
						$proto62=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_10_qty",
	"m_strTable" => "dc",
	"m_srcTableName" => "dc"
));

$proto62["m_sql"] = "prod_10_qty";
$proto62["m_srcTableName"] = "dc";
$proto62["m_expr"]=$obj;
$proto62["m_alias"] = "";
$obj = new SQLFieldListItem($proto62);

$proto4["m_fieldlist"][]=$obj;
						$proto64=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_1_utp",
	"m_strTable" => "dc",
	"m_srcTableName" => "dc"
));

$proto64["m_sql"] = "prod_1_utp";
$proto64["m_srcTableName"] = "dc";
$proto64["m_expr"]=$obj;
$proto64["m_alias"] = "";
$obj = new SQLFieldListItem($proto64);

$proto4["m_fieldlist"][]=$obj;
						$proto66=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_2_utp",
	"m_strTable" => "dc",
	"m_srcTableName" => "dc"
));

$proto66["m_sql"] = "prod_2_utp";
$proto66["m_srcTableName"] = "dc";
$proto66["m_expr"]=$obj;
$proto66["m_alias"] = "";
$obj = new SQLFieldListItem($proto66);

$proto4["m_fieldlist"][]=$obj;
						$proto68=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_3_utp",
	"m_strTable" => "dc",
	"m_srcTableName" => "dc"
));

$proto68["m_sql"] = "prod_3_utp";
$proto68["m_srcTableName"] = "dc";
$proto68["m_expr"]=$obj;
$proto68["m_alias"] = "";
$obj = new SQLFieldListItem($proto68);

$proto4["m_fieldlist"][]=$obj;
						$proto70=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_4_utp",
	"m_strTable" => "dc",
	"m_srcTableName" => "dc"
));

$proto70["m_sql"] = "prod_4_utp";
$proto70["m_srcTableName"] = "dc";
$proto70["m_expr"]=$obj;
$proto70["m_alias"] = "";
$obj = new SQLFieldListItem($proto70);

$proto4["m_fieldlist"][]=$obj;
						$proto72=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_5_utp",
	"m_strTable" => "dc",
	"m_srcTableName" => "dc"
));

$proto72["m_sql"] = "prod_5_utp";
$proto72["m_srcTableName"] = "dc";
$proto72["m_expr"]=$obj;
$proto72["m_alias"] = "";
$obj = new SQLFieldListItem($proto72);

$proto4["m_fieldlist"][]=$obj;
						$proto74=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_6_utp",
	"m_strTable" => "dc",
	"m_srcTableName" => "dc"
));

$proto74["m_sql"] = "prod_6_utp";
$proto74["m_srcTableName"] = "dc";
$proto74["m_expr"]=$obj;
$proto74["m_alias"] = "";
$obj = new SQLFieldListItem($proto74);

$proto4["m_fieldlist"][]=$obj;
						$proto76=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_7_utp",
	"m_strTable" => "dc",
	"m_srcTableName" => "dc"
));

$proto76["m_sql"] = "prod_7_utp";
$proto76["m_srcTableName"] = "dc";
$proto76["m_expr"]=$obj;
$proto76["m_alias"] = "";
$obj = new SQLFieldListItem($proto76);

$proto4["m_fieldlist"][]=$obj;
						$proto78=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_8_utp",
	"m_strTable" => "dc",
	"m_srcTableName" => "dc"
));

$proto78["m_sql"] = "prod_8_utp";
$proto78["m_srcTableName"] = "dc";
$proto78["m_expr"]=$obj;
$proto78["m_alias"] = "";
$obj = new SQLFieldListItem($proto78);

$proto4["m_fieldlist"][]=$obj;
						$proto80=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_9_utp",
	"m_strTable" => "dc",
	"m_srcTableName" => "dc"
));

$proto80["m_sql"] = "prod_9_utp";
$proto80["m_srcTableName"] = "dc";
$proto80["m_expr"]=$obj;
$proto80["m_alias"] = "";
$obj = new SQLFieldListItem($proto80);

$proto4["m_fieldlist"][]=$obj;
						$proto82=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_10_utp",
	"m_strTable" => "dc",
	"m_srcTableName" => "dc"
));

$proto82["m_sql"] = "prod_10_utp";
$proto82["m_srcTableName"] = "dc";
$proto82["m_expr"]=$obj;
$proto82["m_alias"] = "";
$obj = new SQLFieldListItem($proto82);

$proto4["m_fieldlist"][]=$obj;
						$proto84=array();
			$obj = new SQLField(array(
	"m_strName" => "Site",
	"m_strTable" => "dc",
	"m_srcTableName" => "dc"
));

$proto84["m_sql"] = "Site";
$proto84["m_srcTableName"] = "dc";
$proto84["m_expr"]=$obj;
$proto84["m_alias"] = "";
$obj = new SQLFieldListItem($proto84);

$proto4["m_fieldlist"][]=$obj;
						$proto86=array();
			$obj = new SQLField(array(
	"m_strName" => "gstin_no",
	"m_strTable" => "dc",
	"m_srcTableName" => "dc"
));

$proto86["m_sql"] = "gstin_no";
$proto86["m_srcTableName"] = "dc";
$proto86["m_expr"]=$obj;
$proto86["m_alias"] = "";
$obj = new SQLFieldListItem($proto86);

$proto4["m_fieldlist"][]=$obj;
						$proto88=array();
			$obj = new SQLField(array(
	"m_strName" => "transporter",
	"m_strTable" => "dc",
	"m_srcTableName" => "dc"
));

$proto88["m_sql"] = "transporter";
$proto88["m_srcTableName"] = "dc";
$proto88["m_expr"]=$obj;
$proto88["m_alias"] = "";
$obj = new SQLFieldListItem($proto88);

$proto4["m_fieldlist"][]=$obj;
$proto4["m_fromlist"] = array();
												$proto90=array();
$proto90["m_link"] = "SQLL_MAIN";
			$proto91=array();
$proto91["m_strName"] = "dc";
$proto91["m_srcTableName"] = "dc";
$proto91["m_columns"] = array();
$proto91["m_columns"][] = "id";
$proto91["m_columns"][] = "dc_no";
$proto91["m_columns"][] = "date";
$proto91["m_columns"][] = "party_name";
$proto91["m_columns"][] = "party_address";
$proto91["m_columns"][] = "your_order_no";
$proto91["m_columns"][] = "order_date";
$proto91["m_columns"][] = "dcshiping";
$proto91["m_columns"][] = "prod_1";
$proto91["m_columns"][] = "prod_2";
$proto91["m_columns"][] = "prod_3";
$proto91["m_columns"][] = "prod_4";
$proto91["m_columns"][] = "prod_5";
$proto91["m_columns"][] = "prod_6";
$proto91["m_columns"][] = "prod_7";
$proto91["m_columns"][] = "prod_8";
$proto91["m_columns"][] = "prod_9";
$proto91["m_columns"][] = "prod_10";
$proto91["m_columns"][] = "prod_1_qty";
$proto91["m_columns"][] = "prod_2_qty";
$proto91["m_columns"][] = "prod_3_qty";
$proto91["m_columns"][] = "prod_4_qty";
$proto91["m_columns"][] = "prod_5_qty";
$proto91["m_columns"][] = "prod_6_qty";
$proto91["m_columns"][] = "prod_7_qty";
$proto91["m_columns"][] = "prod_8_qty";
$proto91["m_columns"][] = "prod_9_qty";
$proto91["m_columns"][] = "prod_10_qty";
$proto91["m_columns"][] = "prod_1_utp";
$proto91["m_columns"][] = "prod_2_utp";
$proto91["m_columns"][] = "prod_3_utp";
$proto91["m_columns"][] = "prod_4_utp";
$proto91["m_columns"][] = "prod_5_utp";
$proto91["m_columns"][] = "prod_6_utp";
$proto91["m_columns"][] = "prod_7_utp";
$proto91["m_columns"][] = "prod_8_utp";
$proto91["m_columns"][] = "prod_9_utp";
$proto91["m_columns"][] = "prod_10_utp";
$proto91["m_columns"][] = "Site";
$proto91["m_columns"][] = "gstin_no";
$proto91["m_columns"][] = "transporter";
$obj = new SQLTable($proto91);

$proto90["m_table"] = $obj;
$proto90["m_sql"] = "dc";
$proto90["m_alias"] = "";
$proto90["m_srcTableName"] = "dc";
$proto92=array();
$proto92["m_sql"] = "";
$proto92["m_uniontype"] = "SQLL_UNKNOWN";
	$obj = new SQLNonParsed(array(
	"m_sql" => ""
));

$proto92["m_column"]=$obj;
$proto92["m_contained"] = array();
$proto92["m_strCase"] = "";
$proto92["m_havingmode"] = false;
$proto92["m_inBrackets"] = false;
$proto92["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto92);

$proto90["m_joinon"] = $obj;
$obj = new SQLFromListItem($proto90);

$proto4["m_fromlist"][]=$obj;
$proto4["m_groupby"] = array();
$proto4["m_orderby"] = array();
$proto4["m_srcTableName"]="dc";		
$obj = new SQLQuery($proto4);

	return $obj;
}
$queryData_dc = createSqlQuery_dc();


	
		;

																																								

$tdatadc[".sqlquery"] = $queryData_dc;

$tableEvents["dc"] = new eventsBase;
$tdatadc[".hasEvents"] = false;

?>