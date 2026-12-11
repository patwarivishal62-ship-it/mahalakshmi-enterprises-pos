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

if(mlang_getcurrentlang()=="English")
{
	$fieldLabelsdc["English"] = array();
	$fieldToolTipsdc["English"] = array();
	$pageTitlesdc["English"] = array();
	$fieldLabelsdc["English"]["id"] = "Id";
	$fieldToolTipsdc["English"]["id"] = "";
	$fieldLabelsdc["English"]["dc_no"] = "Dc No";
	$fieldToolTipsdc["English"]["dc_no"] = "";
	$fieldLabelsdc["English"]["date"] = "Date";
	$fieldToolTipsdc["English"]["date"] = "";
	$fieldLabelsdc["English"]["party_name"] = "Party Name";
	$fieldToolTipsdc["English"]["party_name"] = "";
	$fieldLabelsdc["English"]["party_address"] = "Party Address";
	$fieldToolTipsdc["English"]["party_address"] = "";
	$fieldLabelsdc["English"]["your_order_no"] = "Your Order No";
	$fieldToolTipsdc["English"]["your_order_no"] = "";
	$fieldLabelsdc["English"]["order_date"] = "Order Date";
	$fieldToolTipsdc["English"]["order_date"] = "";
	$fieldLabelsdc["English"]["prod_1"] = "Prod 1";
	$fieldToolTipsdc["English"]["prod_1"] = "";
	$fieldLabelsdc["English"]["prod_2"] = "Prod 2";
	$fieldToolTipsdc["English"]["prod_2"] = "";
	$fieldLabelsdc["English"]["prod_3"] = "Prod 3";
	$fieldToolTipsdc["English"]["prod_3"] = "";
	$fieldLabelsdc["English"]["prod_4"] = "Prod 4";
	$fieldToolTipsdc["English"]["prod_4"] = "";
	$fieldLabelsdc["English"]["prod_5"] = "Prod 5";
	$fieldToolTipsdc["English"]["prod_5"] = "";
	$fieldLabelsdc["English"]["prod_6"] = "Prod 6";
	$fieldToolTipsdc["English"]["prod_6"] = "";
	$fieldLabelsdc["English"]["prod_7"] = "Prod 7";
	$fieldToolTipsdc["English"]["prod_7"] = "";
	$fieldLabelsdc["English"]["prod_8"] = "Prod 8";
	$fieldToolTipsdc["English"]["prod_8"] = "";
	$fieldLabelsdc["English"]["prod_9"] = "Prod 9";
	$fieldToolTipsdc["English"]["prod_9"] = "";
	$fieldLabelsdc["English"]["prod_10"] = "Prod 10";
	$fieldToolTipsdc["English"]["prod_10"] = "";
	$fieldLabelsdc["English"]["prod_1_qty"] = "Prod 1 Qty";
	$fieldToolTipsdc["English"]["prod_1_qty"] = "";
	$fieldLabelsdc["English"]["prod_2_qty"] = "Prod 2 Qty";
	$fieldToolTipsdc["English"]["prod_2_qty"] = "";
	$fieldLabelsdc["English"]["prod_3_qty"] = "Prod 3 Qty";
	$fieldToolTipsdc["English"]["prod_3_qty"] = "";
	$fieldLabelsdc["English"]["prod_4_qty"] = "Prod 4 Qty";
	$fieldToolTipsdc["English"]["prod_4_qty"] = "";
	$fieldLabelsdc["English"]["prod_5_qty"] = "Prod 5 Qty";
	$fieldToolTipsdc["English"]["prod_5_qty"] = "";
	$fieldLabelsdc["English"]["prod_6_qty"] = "Prod 6 Qty";
	$fieldToolTipsdc["English"]["prod_6_qty"] = "";
	$fieldLabelsdc["English"]["prod_7_qty"] = "Prod 7 Qty";
	$fieldToolTipsdc["English"]["prod_7_qty"] = "";
	$fieldLabelsdc["English"]["prod_8_qty"] = "Prod 8 Qty";
	$fieldToolTipsdc["English"]["prod_8_qty"] = "";
	$fieldLabelsdc["English"]["prod_9_qty"] = "Prod 9 Qty";
	$fieldToolTipsdc["English"]["prod_9_qty"] = "";
	$fieldLabelsdc["English"]["prod_10_qty"] = "Prod 10 Qty";
	$fieldToolTipsdc["English"]["prod_10_qty"] = "";
	$fieldLabelsdc["English"]["prod_1_utp"] = "Prod 1 Utp";
	$fieldToolTipsdc["English"]["prod_1_utp"] = "";
	$fieldLabelsdc["English"]["prod_2_utp"] = "Prod 2 Utp";
	$fieldToolTipsdc["English"]["prod_2_utp"] = "";
	$fieldLabelsdc["English"]["prod_3_utp"] = "Prod 3 Utp";
	$fieldToolTipsdc["English"]["prod_3_utp"] = "";
	$fieldLabelsdc["English"]["prod_4_utp"] = "Prod 4 Utp";
	$fieldToolTipsdc["English"]["prod_4_utp"] = "";
	$fieldLabelsdc["English"]["prod_5_utp"] = "Prod 5 Utp";
	$fieldToolTipsdc["English"]["prod_5_utp"] = "";
	$fieldLabelsdc["English"]["prod_6_utp"] = "Prod 6 Utp";
	$fieldToolTipsdc["English"]["prod_6_utp"] = "";
	$fieldLabelsdc["English"]["prod_7_utp"] = "Prod 7 Utp";
	$fieldToolTipsdc["English"]["prod_7_utp"] = "";
	$fieldLabelsdc["English"]["prod_8_utp"] = "Prod 8 Utp";
	$fieldToolTipsdc["English"]["prod_8_utp"] = "";
	$fieldLabelsdc["English"]["prod_9_utp"] = "Prod 9 Utp";
	$fieldToolTipsdc["English"]["prod_9_utp"] = "";
	$fieldLabelsdc["English"]["prod_10_utp"] = "Prod 10 Utp";
	$fieldToolTipsdc["English"]["prod_10_utp"] = "";
	$fieldLabelsdc["English"]["Site"] = "Site";
	$fieldToolTipsdc["English"]["Site"] = "";
	$fieldLabelsdc["English"]["gstin_no"] = "Gstin No";
	$fieldToolTipsdc["English"]["gstin_no"] = "";
	$fieldLabelsdc["English"]["transporter"] = "Transporter";
	$fieldToolTipsdc["English"]["transporter"] = "";
	if (count($fieldToolTipsdc["English"] ?? array()))
		$tdatadc[".isUseToolTips"] = true;
}
if(mlang_getcurrentlang()=="")
{
	$fieldLabelsdc[""] = array();
	$fieldToolTipsdc[""] = array();
	$pageTitlesdc[""] = array();
	$fieldLabelsdc[""]["id"] = "Id";
	$fieldToolTipsdc[""]["id"] = "";
	if (count($fieldToolTipsdc[""] ?? array()))
		$tdatadc[".isUseToolTips"] = true;
}
	
	
	$tdatadc[".NCSearch"] = true;



$tdatadc[".shortTableName"] = "dc";
$tdatadc[".nSecOptions"] = 0;
$tdatadc[".recsPerRowList"] = 1;
$tdatadc[".mainTableOwnerID"] = "";
$tdatadc[".moveNext"] = 1;
$tdatadc[".nType"] = 0;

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

$tdatadc[".list"] = true;

$tdatadc[".view"] = true;




$tdatadc[".delete"] = true;

$tdatadc[".showSimpleSearchOptions"] = false;

// search Saving settings
$tdatadc[".searchSaving"] = false;
//

$tdatadc[".showSearchPanel"] = true;
		$tdatadc[".flexibleSearch"] = true;		

if (isMobile())
	$tdatadc[".isUseAjaxSuggest"] = false;
else 
	$tdatadc[".isUseAjaxSuggest"] = true;

$tdatadc[".rowHighlite"] = true;



$tdatadc[".addPageEvents"] = false;

// use timepicker for search panel
$tdatadc[".isUseTimeForSearch"] = false;





$tdatadc[".allSearchFields"] = array();
$tdatadc[".filterFields"] = array();
$tdatadc[".requiredSearchFields"] = array();

$tdatadc[".allSearchFields"][] = "id";
	$tdatadc[".allSearchFields"][] = "dc_no";
	$tdatadc[".allSearchFields"][] = "date";
	$tdatadc[".allSearchFields"][] = "party_name";
	$tdatadc[".allSearchFields"][] = "party_address";
	$tdatadc[".allSearchFields"][] = "your_order_no";
	$tdatadc[".allSearchFields"][] = "order_date";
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
	

$tdatadc[".googleLikeFields"] = array();
$tdatadc[".googleLikeFields"][] = "id";
$tdatadc[".googleLikeFields"][] = "dc_no";
$tdatadc[".googleLikeFields"][] = "date";
$tdatadc[".googleLikeFields"][] = "party_name";
$tdatadc[".googleLikeFields"][] = "party_address";
$tdatadc[".googleLikeFields"][] = "your_order_no";
$tdatadc[".googleLikeFields"][] = "order_date";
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
$tdatadc[".advSearchFields"][] = "id";
$tdatadc[".advSearchFields"][] = "dc_no";
$tdatadc[".advSearchFields"][] = "date";
$tdatadc[".advSearchFields"][] = "party_name";
$tdatadc[".advSearchFields"][] = "party_address";
$tdatadc[".advSearchFields"][] = "your_order_no";
$tdatadc[".advSearchFields"][] = "order_date";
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





	





// view page pdf

// print page pdf


$tdatadc[".pageSize"] = 20;

$tdatadc[".warnLeavingPages"] = true;



$tstrOrderBy = "";
if(strlen($tstrOrderBy) && strtolower(substr($tstrOrderBy,0,8))!="order by")
	$tstrOrderBy = "order by ".$tstrOrderBy;
$tdatadc[".strOrderBy"] = $tstrOrderBy;

$tdatadc[".orderindexes"] = array();

$tdatadc[".sqlHead"] = "SELECT id,  	dc_no,  	`date`,  	party_name,  	party_address,  	your_order_no,  	order_date,  	prod_1,  	prod_2,  	prod_3,  	prod_4,  	prod_5,  	prod_6,  	prod_7,  	prod_8,  	prod_9,  	prod_10,  	prod_1_qty,  	prod_2_qty,  	prod_3_qty,  	prod_4_qty,  	prod_5_qty,  	prod_6_qty,  	prod_7_qty,  	prod_8_qty,  	prod_9_qty,  	prod_10_qty,  	prod_1_utp,  	prod_2_utp,  	prod_3_utp,  	prod_4_utp,  	prod_5_utp,  	prod_6_utp,  	prod_7_utp,  	prod_8_utp,  	prod_9_utp,  	prod_10_utp,  	Site,  	gstin_no,  	transporter";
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
$tdatadc[".listFields"][] = "id";
$tdatadc[".listFields"][] = "dc_no";
$tdatadc[".listFields"][] = "date";
$tdatadc[".listFields"][] = "party_name";
$tdatadc[".listFields"][] = "party_address";
$tdatadc[".listFields"][] = "your_order_no";
$tdatadc[".listFields"][] = "order_date";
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
$tdatadc[".listFields"][] = "prod_1_utp";
$tdatadc[".listFields"][] = "prod_2_utp";
$tdatadc[".listFields"][] = "prod_3_utp";
$tdatadc[".listFields"][] = "prod_4_utp";
$tdatadc[".listFields"][] = "prod_5_utp";
$tdatadc[".listFields"][] = "prod_6_utp";
$tdatadc[".listFields"][] = "prod_7_utp";
$tdatadc[".listFields"][] = "prod_8_utp";
$tdatadc[".listFields"][] = "prod_9_utp";
$tdatadc[".listFields"][] = "prod_10_utp";
$tdatadc[".listFields"][] = "Site";
$tdatadc[".listFields"][] = "gstin_no";
$tdatadc[".listFields"][] = "transporter";

$tdatadc[".hideMobileList"] = array();


$tdatadc[".viewFields"] = array();
$tdatadc[".viewFields"][] = "id";
$tdatadc[".viewFields"][] = "dc_no";
$tdatadc[".viewFields"][] = "date";
$tdatadc[".viewFields"][] = "party_name";
$tdatadc[".viewFields"][] = "party_address";
$tdatadc[".viewFields"][] = "your_order_no";
$tdatadc[".viewFields"][] = "order_date";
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

$tdatadc[".inlineAddFields"] = array();

$tdatadc[".editFields"] = array();
$tdatadc[".editFields"][] = "dc_no";
$tdatadc[".editFields"][] = "date";
$tdatadc[".editFields"][] = "party_name";
$tdatadc[".editFields"][] = "party_address";
$tdatadc[".editFields"][] = "your_order_no";
$tdatadc[".editFields"][] = "order_date";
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
	
		
				
		$fdata["bListPage"] = true; 
	
		
		
		
		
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
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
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
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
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
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatadc["order_date"] = $fdata;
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
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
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
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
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
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatadc["transporter"] = $fdata;

	
$tables_data["dc"]=&$tdatadc;
$field_labels["dc"] = &$fieldLabelsdc;
$fieldToolTips["dc"] = &$fieldToolTipsdc;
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
$proto0=array();
$proto0["m_strHead"] = "SELECT";
$proto0["m_strFieldList"] = "id,  	dc_no,  	`date`,  	party_name,  	party_address,  	your_order_no,  	order_date,  	prod_1,  	prod_2,  	prod_3,  	prod_4,  	prod_5,  	prod_6,  	prod_7,  	prod_8,  	prod_9,  	prod_10,  	prod_1_qty,  	prod_2_qty,  	prod_3_qty,  	prod_4_qty,  	prod_5_qty,  	prod_6_qty,  	prod_7_qty,  	prod_8_qty,  	prod_9_qty,  	prod_10_qty,  	prod_1_utp,  	prod_2_utp,  	prod_3_utp,  	prod_4_utp,  	prod_5_utp,  	prod_6_utp,  	prod_7_utp,  	prod_8_utp,  	prod_9_utp,  	prod_10_utp,  	Site,  	gstin_no,  	transporter";
$proto0["m_strFrom"] = "FROM dc";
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
	"m_strTable" => "dc",
	"m_srcTableName" => "dc"
));

$proto5["m_sql"] = "id";
$proto5["m_srcTableName"] = "dc";
$proto5["m_expr"]=$obj;
$proto5["m_alias"] = "";
$obj = new SQLFieldListItem($proto5);

$proto0["m_fieldlist"][]=$obj;
						$proto7=array();
			$obj = new SQLField(array(
	"m_strName" => "dc_no",
	"m_strTable" => "dc",
	"m_srcTableName" => "dc"
));

$proto7["m_sql"] = "dc_no";
$proto7["m_srcTableName"] = "dc";
$proto7["m_expr"]=$obj;
$proto7["m_alias"] = "";
$obj = new SQLFieldListItem($proto7);

$proto0["m_fieldlist"][]=$obj;
						$proto9=array();
			$obj = new SQLField(array(
	"m_strName" => "date",
	"m_strTable" => "dc",
	"m_srcTableName" => "dc"
));

$proto9["m_sql"] = "`date`";
$proto9["m_srcTableName"] = "dc";
$proto9["m_expr"]=$obj;
$proto9["m_alias"] = "";
$obj = new SQLFieldListItem($proto9);

$proto0["m_fieldlist"][]=$obj;
						$proto11=array();
			$obj = new SQLField(array(
	"m_strName" => "party_name",
	"m_strTable" => "dc",
	"m_srcTableName" => "dc"
));

$proto11["m_sql"] = "party_name";
$proto11["m_srcTableName"] = "dc";
$proto11["m_expr"]=$obj;
$proto11["m_alias"] = "";
$obj = new SQLFieldListItem($proto11);

$proto0["m_fieldlist"][]=$obj;
						$proto13=array();
			$obj = new SQLField(array(
	"m_strName" => "party_address",
	"m_strTable" => "dc",
	"m_srcTableName" => "dc"
));

$proto13["m_sql"] = "party_address";
$proto13["m_srcTableName"] = "dc";
$proto13["m_expr"]=$obj;
$proto13["m_alias"] = "";
$obj = new SQLFieldListItem($proto13);

$proto0["m_fieldlist"][]=$obj;
						$proto15=array();
			$obj = new SQLField(array(
	"m_strName" => "your_order_no",
	"m_strTable" => "dc",
	"m_srcTableName" => "dc"
));

$proto15["m_sql"] = "your_order_no";
$proto15["m_srcTableName"] = "dc";
$proto15["m_expr"]=$obj;
$proto15["m_alias"] = "";
$obj = new SQLFieldListItem($proto15);

$proto0["m_fieldlist"][]=$obj;
						$proto17=array();
			$obj = new SQLField(array(
	"m_strName" => "order_date",
	"m_strTable" => "dc",
	"m_srcTableName" => "dc"
));

$proto17["m_sql"] = "order_date";
$proto17["m_srcTableName"] = "dc";
$proto17["m_expr"]=$obj;
$proto17["m_alias"] = "";
$obj = new SQLFieldListItem($proto17);

$proto0["m_fieldlist"][]=$obj;
						$proto19=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_1",
	"m_strTable" => "dc",
	"m_srcTableName" => "dc"
));

$proto19["m_sql"] = "prod_1";
$proto19["m_srcTableName"] = "dc";
$proto19["m_expr"]=$obj;
$proto19["m_alias"] = "";
$obj = new SQLFieldListItem($proto19);

$proto0["m_fieldlist"][]=$obj;
						$proto21=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_2",
	"m_strTable" => "dc",
	"m_srcTableName" => "dc"
));

$proto21["m_sql"] = "prod_2";
$proto21["m_srcTableName"] = "dc";
$proto21["m_expr"]=$obj;
$proto21["m_alias"] = "";
$obj = new SQLFieldListItem($proto21);

$proto0["m_fieldlist"][]=$obj;
						$proto23=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_3",
	"m_strTable" => "dc",
	"m_srcTableName" => "dc"
));

$proto23["m_sql"] = "prod_3";
$proto23["m_srcTableName"] = "dc";
$proto23["m_expr"]=$obj;
$proto23["m_alias"] = "";
$obj = new SQLFieldListItem($proto23);

$proto0["m_fieldlist"][]=$obj;
						$proto25=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_4",
	"m_strTable" => "dc",
	"m_srcTableName" => "dc"
));

$proto25["m_sql"] = "prod_4";
$proto25["m_srcTableName"] = "dc";
$proto25["m_expr"]=$obj;
$proto25["m_alias"] = "";
$obj = new SQLFieldListItem($proto25);

$proto0["m_fieldlist"][]=$obj;
						$proto27=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_5",
	"m_strTable" => "dc",
	"m_srcTableName" => "dc"
));

$proto27["m_sql"] = "prod_5";
$proto27["m_srcTableName"] = "dc";
$proto27["m_expr"]=$obj;
$proto27["m_alias"] = "";
$obj = new SQLFieldListItem($proto27);

$proto0["m_fieldlist"][]=$obj;
						$proto29=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_6",
	"m_strTable" => "dc",
	"m_srcTableName" => "dc"
));

$proto29["m_sql"] = "prod_6";
$proto29["m_srcTableName"] = "dc";
$proto29["m_expr"]=$obj;
$proto29["m_alias"] = "";
$obj = new SQLFieldListItem($proto29);

$proto0["m_fieldlist"][]=$obj;
						$proto31=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_7",
	"m_strTable" => "dc",
	"m_srcTableName" => "dc"
));

$proto31["m_sql"] = "prod_7";
$proto31["m_srcTableName"] = "dc";
$proto31["m_expr"]=$obj;
$proto31["m_alias"] = "";
$obj = new SQLFieldListItem($proto31);

$proto0["m_fieldlist"][]=$obj;
						$proto33=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_8",
	"m_strTable" => "dc",
	"m_srcTableName" => "dc"
));

$proto33["m_sql"] = "prod_8";
$proto33["m_srcTableName"] = "dc";
$proto33["m_expr"]=$obj;
$proto33["m_alias"] = "";
$obj = new SQLFieldListItem($proto33);

$proto0["m_fieldlist"][]=$obj;
						$proto35=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_9",
	"m_strTable" => "dc",
	"m_srcTableName" => "dc"
));

$proto35["m_sql"] = "prod_9";
$proto35["m_srcTableName"] = "dc";
$proto35["m_expr"]=$obj;
$proto35["m_alias"] = "";
$obj = new SQLFieldListItem($proto35);

$proto0["m_fieldlist"][]=$obj;
						$proto37=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_10",
	"m_strTable" => "dc",
	"m_srcTableName" => "dc"
));

$proto37["m_sql"] = "prod_10";
$proto37["m_srcTableName"] = "dc";
$proto37["m_expr"]=$obj;
$proto37["m_alias"] = "";
$obj = new SQLFieldListItem($proto37);

$proto0["m_fieldlist"][]=$obj;
						$proto39=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_1_qty",
	"m_strTable" => "dc",
	"m_srcTableName" => "dc"
));

$proto39["m_sql"] = "prod_1_qty";
$proto39["m_srcTableName"] = "dc";
$proto39["m_expr"]=$obj;
$proto39["m_alias"] = "";
$obj = new SQLFieldListItem($proto39);

$proto0["m_fieldlist"][]=$obj;
						$proto41=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_2_qty",
	"m_strTable" => "dc",
	"m_srcTableName" => "dc"
));

$proto41["m_sql"] = "prod_2_qty";
$proto41["m_srcTableName"] = "dc";
$proto41["m_expr"]=$obj;
$proto41["m_alias"] = "";
$obj = new SQLFieldListItem($proto41);

$proto0["m_fieldlist"][]=$obj;
						$proto43=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_3_qty",
	"m_strTable" => "dc",
	"m_srcTableName" => "dc"
));

$proto43["m_sql"] = "prod_3_qty";
$proto43["m_srcTableName"] = "dc";
$proto43["m_expr"]=$obj;
$proto43["m_alias"] = "";
$obj = new SQLFieldListItem($proto43);

$proto0["m_fieldlist"][]=$obj;
						$proto45=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_4_qty",
	"m_strTable" => "dc",
	"m_srcTableName" => "dc"
));

$proto45["m_sql"] = "prod_4_qty";
$proto45["m_srcTableName"] = "dc";
$proto45["m_expr"]=$obj;
$proto45["m_alias"] = "";
$obj = new SQLFieldListItem($proto45);

$proto0["m_fieldlist"][]=$obj;
						$proto47=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_5_qty",
	"m_strTable" => "dc",
	"m_srcTableName" => "dc"
));

$proto47["m_sql"] = "prod_5_qty";
$proto47["m_srcTableName"] = "dc";
$proto47["m_expr"]=$obj;
$proto47["m_alias"] = "";
$obj = new SQLFieldListItem($proto47);

$proto0["m_fieldlist"][]=$obj;
						$proto49=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_6_qty",
	"m_strTable" => "dc",
	"m_srcTableName" => "dc"
));

$proto49["m_sql"] = "prod_6_qty";
$proto49["m_srcTableName"] = "dc";
$proto49["m_expr"]=$obj;
$proto49["m_alias"] = "";
$obj = new SQLFieldListItem($proto49);

$proto0["m_fieldlist"][]=$obj;
						$proto51=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_7_qty",
	"m_strTable" => "dc",
	"m_srcTableName" => "dc"
));

$proto51["m_sql"] = "prod_7_qty";
$proto51["m_srcTableName"] = "dc";
$proto51["m_expr"]=$obj;
$proto51["m_alias"] = "";
$obj = new SQLFieldListItem($proto51);

$proto0["m_fieldlist"][]=$obj;
						$proto53=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_8_qty",
	"m_strTable" => "dc",
	"m_srcTableName" => "dc"
));

$proto53["m_sql"] = "prod_8_qty";
$proto53["m_srcTableName"] = "dc";
$proto53["m_expr"]=$obj;
$proto53["m_alias"] = "";
$obj = new SQLFieldListItem($proto53);

$proto0["m_fieldlist"][]=$obj;
						$proto55=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_9_qty",
	"m_strTable" => "dc",
	"m_srcTableName" => "dc"
));

$proto55["m_sql"] = "prod_9_qty";
$proto55["m_srcTableName"] = "dc";
$proto55["m_expr"]=$obj;
$proto55["m_alias"] = "";
$obj = new SQLFieldListItem($proto55);

$proto0["m_fieldlist"][]=$obj;
						$proto57=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_10_qty",
	"m_strTable" => "dc",
	"m_srcTableName" => "dc"
));

$proto57["m_sql"] = "prod_10_qty";
$proto57["m_srcTableName"] = "dc";
$proto57["m_expr"]=$obj;
$proto57["m_alias"] = "";
$obj = new SQLFieldListItem($proto57);

$proto0["m_fieldlist"][]=$obj;
						$proto59=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_1_utp",
	"m_strTable" => "dc",
	"m_srcTableName" => "dc"
));

$proto59["m_sql"] = "prod_1_utp";
$proto59["m_srcTableName"] = "dc";
$proto59["m_expr"]=$obj;
$proto59["m_alias"] = "";
$obj = new SQLFieldListItem($proto59);

$proto0["m_fieldlist"][]=$obj;
						$proto61=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_2_utp",
	"m_strTable" => "dc",
	"m_srcTableName" => "dc"
));

$proto61["m_sql"] = "prod_2_utp";
$proto61["m_srcTableName"] = "dc";
$proto61["m_expr"]=$obj;
$proto61["m_alias"] = "";
$obj = new SQLFieldListItem($proto61);

$proto0["m_fieldlist"][]=$obj;
						$proto63=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_3_utp",
	"m_strTable" => "dc",
	"m_srcTableName" => "dc"
));

$proto63["m_sql"] = "prod_3_utp";
$proto63["m_srcTableName"] = "dc";
$proto63["m_expr"]=$obj;
$proto63["m_alias"] = "";
$obj = new SQLFieldListItem($proto63);

$proto0["m_fieldlist"][]=$obj;
						$proto65=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_4_utp",
	"m_strTable" => "dc",
	"m_srcTableName" => "dc"
));

$proto65["m_sql"] = "prod_4_utp";
$proto65["m_srcTableName"] = "dc";
$proto65["m_expr"]=$obj;
$proto65["m_alias"] = "";
$obj = new SQLFieldListItem($proto65);

$proto0["m_fieldlist"][]=$obj;
						$proto67=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_5_utp",
	"m_strTable" => "dc",
	"m_srcTableName" => "dc"
));

$proto67["m_sql"] = "prod_5_utp";
$proto67["m_srcTableName"] = "dc";
$proto67["m_expr"]=$obj;
$proto67["m_alias"] = "";
$obj = new SQLFieldListItem($proto67);

$proto0["m_fieldlist"][]=$obj;
						$proto69=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_6_utp",
	"m_strTable" => "dc",
	"m_srcTableName" => "dc"
));

$proto69["m_sql"] = "prod_6_utp";
$proto69["m_srcTableName"] = "dc";
$proto69["m_expr"]=$obj;
$proto69["m_alias"] = "";
$obj = new SQLFieldListItem($proto69);

$proto0["m_fieldlist"][]=$obj;
						$proto71=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_7_utp",
	"m_strTable" => "dc",
	"m_srcTableName" => "dc"
));

$proto71["m_sql"] = "prod_7_utp";
$proto71["m_srcTableName"] = "dc";
$proto71["m_expr"]=$obj;
$proto71["m_alias"] = "";
$obj = new SQLFieldListItem($proto71);

$proto0["m_fieldlist"][]=$obj;
						$proto73=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_8_utp",
	"m_strTable" => "dc",
	"m_srcTableName" => "dc"
));

$proto73["m_sql"] = "prod_8_utp";
$proto73["m_srcTableName"] = "dc";
$proto73["m_expr"]=$obj;
$proto73["m_alias"] = "";
$obj = new SQLFieldListItem($proto73);

$proto0["m_fieldlist"][]=$obj;
						$proto75=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_9_utp",
	"m_strTable" => "dc",
	"m_srcTableName" => "dc"
));

$proto75["m_sql"] = "prod_9_utp";
$proto75["m_srcTableName"] = "dc";
$proto75["m_expr"]=$obj;
$proto75["m_alias"] = "";
$obj = new SQLFieldListItem($proto75);

$proto0["m_fieldlist"][]=$obj;
						$proto77=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_10_utp",
	"m_strTable" => "dc",
	"m_srcTableName" => "dc"
));

$proto77["m_sql"] = "prod_10_utp";
$proto77["m_srcTableName"] = "dc";
$proto77["m_expr"]=$obj;
$proto77["m_alias"] = "";
$obj = new SQLFieldListItem($proto77);

$proto0["m_fieldlist"][]=$obj;
						$proto79=array();
			$obj = new SQLField(array(
	"m_strName" => "Site",
	"m_strTable" => "dc",
	"m_srcTableName" => "dc"
));

$proto79["m_sql"] = "Site";
$proto79["m_srcTableName"] = "dc";
$proto79["m_expr"]=$obj;
$proto79["m_alias"] = "";
$obj = new SQLFieldListItem($proto79);

$proto0["m_fieldlist"][]=$obj;
						$proto81=array();
			$obj = new SQLField(array(
	"m_strName" => "gstin_no",
	"m_strTable" => "dc",
	"m_srcTableName" => "dc"
));

$proto81["m_sql"] = "gstin_no";
$proto81["m_srcTableName"] = "dc";
$proto81["m_expr"]=$obj;
$proto81["m_alias"] = "";
$obj = new SQLFieldListItem($proto81);

$proto0["m_fieldlist"][]=$obj;
						$proto83=array();
			$obj = new SQLField(array(
	"m_strName" => "transporter",
	"m_strTable" => "dc",
	"m_srcTableName" => "dc"
));

$proto83["m_sql"] = "transporter";
$proto83["m_srcTableName"] = "dc";
$proto83["m_expr"]=$obj;
$proto83["m_alias"] = "";
$obj = new SQLFieldListItem($proto83);

$proto0["m_fieldlist"][]=$obj;
$proto0["m_fromlist"] = array();
												$proto85=array();
$proto85["m_link"] = "SQLL_MAIN";
			$proto86=array();
$proto86["m_strName"] = "dc";
$proto86["m_srcTableName"] = "dc";
$proto86["m_columns"] = array();
$proto86["m_columns"][] = "id";
$proto86["m_columns"][] = "dc_no";
$proto86["m_columns"][] = "date";
$proto86["m_columns"][] = "party_name";
$proto86["m_columns"][] = "party_address";
$proto86["m_columns"][] = "your_order_no";
$proto86["m_columns"][] = "order_date";
$proto86["m_columns"][] = "prod_1";
$proto86["m_columns"][] = "prod_2";
$proto86["m_columns"][] = "prod_3";
$proto86["m_columns"][] = "prod_4";
$proto86["m_columns"][] = "prod_5";
$proto86["m_columns"][] = "prod_6";
$proto86["m_columns"][] = "prod_7";
$proto86["m_columns"][] = "prod_8";
$proto86["m_columns"][] = "prod_9";
$proto86["m_columns"][] = "prod_10";
$proto86["m_columns"][] = "prod_1_qty";
$proto86["m_columns"][] = "prod_2_qty";
$proto86["m_columns"][] = "prod_3_qty";
$proto86["m_columns"][] = "prod_4_qty";
$proto86["m_columns"][] = "prod_5_qty";
$proto86["m_columns"][] = "prod_6_qty";
$proto86["m_columns"][] = "prod_7_qty";
$proto86["m_columns"][] = "prod_8_qty";
$proto86["m_columns"][] = "prod_9_qty";
$proto86["m_columns"][] = "prod_10_qty";
$proto86["m_columns"][] = "prod_1_utp";
$proto86["m_columns"][] = "prod_2_utp";
$proto86["m_columns"][] = "prod_3_utp";
$proto86["m_columns"][] = "prod_4_utp";
$proto86["m_columns"][] = "prod_5_utp";
$proto86["m_columns"][] = "prod_6_utp";
$proto86["m_columns"][] = "prod_7_utp";
$proto86["m_columns"][] = "prod_8_utp";
$proto86["m_columns"][] = "prod_9_utp";
$proto86["m_columns"][] = "prod_10_utp";
$proto86["m_columns"][] = "Site";
$proto86["m_columns"][] = "gstin_no";
$proto86["m_columns"][] = "transporter";
$obj = new SQLTable($proto86);

$proto85["m_table"] = $obj;
$proto85["m_sql"] = "dc";
$proto85["m_alias"] = "";
$proto85["m_srcTableName"] = "dc";
$proto87=array();
$proto87["m_sql"] = "";
$proto87["m_uniontype"] = "SQLL_UNKNOWN";
	$obj = new SQLNonParsed(array(
	"m_sql" => ""
));

$proto87["m_column"]=$obj;
$proto87["m_contained"] = array();
$proto87["m_strCase"] = "";
$proto87["m_havingmode"] = false;
$proto87["m_inBrackets"] = false;
$proto87["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto87);

$proto85["m_joinon"] = $obj;
$obj = new SQLFromListItem($proto85);

$proto0["m_fromlist"][]=$obj;
$proto0["m_groupby"] = array();
$proto0["m_orderby"] = array();
$proto0["m_srcTableName"]="dc";		
$obj = new SQLQuery($proto0);

	return $obj;
}
$queryData_dc = createSqlQuery_dc();


	
																																								
	
$tdatadc[".sqlquery"] = $queryData_dc;

$tableEvents["dc"] = new eventsBase;
$tdatadc[".hasEvents"] = false;

?>