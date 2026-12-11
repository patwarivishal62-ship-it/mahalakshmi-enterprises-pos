<?php
require_once(getabspath("classes/cipherer.php"));




$tdatacustomers = array();
	$tdatacustomers[".truncateText"] = true;
	$tdatacustomers[".NumberOfChars"] = 80;
	$tdatacustomers[".ShortName"] = "customers";
	$tdatacustomers[".OwnerID"] = "";
	$tdatacustomers[".OriginalTable"] = "customers";

//	field labels
$fieldLabelscustomers = array();
$fieldToolTipscustomers = array();
$pageTitlescustomers = array();
$placeHolderscustomers = array();

if(mlang_getcurrentlang()=="English")
{
	$fieldLabelscustomers["English"] = array();
	$fieldToolTipscustomers["English"] = array();
	$placeHolderscustomers["English"] = array();
	$pageTitlescustomers["English"] = array();
	$fieldLabelscustomers["English"]["customer_name"] = "Customer Name ";
	$fieldToolTipscustomers["English"]["customer_name"] = "";
	$placeHolderscustomers["English"]["customer_name"] = "";
	$fieldLabelscustomers["English"]["id"] = "Id";
	$fieldToolTipscustomers["English"]["id"] = "";
	$placeHolderscustomers["English"]["id"] = "";
	$fieldLabelscustomers["English"]["customer_address"] = "Customer Address";
	$fieldToolTipscustomers["English"]["customer_address"] = "";
	$placeHolderscustomers["English"]["customer_address"] = "";
	if (count($fieldToolTipscustomers["English"] ?? array()))
		$tdatacustomers[".isUseToolTips"] = true;
}
if(mlang_getcurrentlang()=="")
{
	$fieldLabelscustomers[""] = array();
	$fieldToolTipscustomers[""] = array();
	$placeHolderscustomers[""] = array();
	$pageTitlescustomers[""] = array();
	if (count($fieldToolTipscustomers[""] ?? array()))
		$tdatacustomers[".isUseToolTips"] = true;
}


	$tdatacustomers[".NCSearch"] = true;



$tdatacustomers[".shortTableName"] = "customers";
$tdatacustomers[".nSecOptions"] = 0;
$tdatacustomers[".recsPerRowPrint"] = 1;
$tdatacustomers[".mainTableOwnerID"] = "";
$tdatacustomers[".moveNext"] = 1;
$tdatacustomers[".entityType"] = 0;

$tdatacustomers[".strOriginalTableName"] = "customers";

	



$tdatacustomers[".showAddInPopup"] = false;

$tdatacustomers[".showEditInPopup"] = false;

$tdatacustomers[".showViewInPopup"] = false;

//page's base css files names
$popupPagesLayoutNames = array();
$tdatacustomers[".popupPagesLayoutNames"] = $popupPagesLayoutNames;


$tdatacustomers[".fieldsForRegister"] = array();

$tdatacustomers[".listAjax"] = false;

	$tdatacustomers[".audit"] = false;

	$tdatacustomers[".locking"] = false;

$tdatacustomers[".edit"] = true;
$tdatacustomers[".afterEditAction"] = 1;
$tdatacustomers[".closePopupAfterEdit"] = 1;
$tdatacustomers[".afterEditActionDetTable"] = "";

$tdatacustomers[".add"] = true;
$tdatacustomers[".afterAddAction"] = 0;
$tdatacustomers[".closePopupAfterAdd"] = 1;
$tdatacustomers[".afterAddActionDetTable"] = "Detail tables not found!";

$tdatacustomers[".list"] = true;



$tdatacustomers[".reorderRecordsByHeader"] = true;



$tdatacustomers[".view"] = true;




$tdatacustomers[".delete"] = true;

$tdatacustomers[".showSimpleSearchOptions"] = false;

// Allow Show/Hide Fields in GRID
$tdatacustomers[".allowShowHideFields"] = false;
//

// Allow Fields Reordering in GRID
$tdatacustomers[".allowFieldsReordering"] = false;
//

// search Saving settings
$tdatacustomers[".searchSaving"] = false;
//

$tdatacustomers[".showSearchPanel"] = true;
		$tdatacustomers[".flexibleSearch"] = true;

$tdatacustomers[".isUseAjaxSuggest"] = true;

$tdatacustomers[".rowHighlite"] = true;





$tdatacustomers[".ajaxCodeSnippetAdded"] = false;

$tdatacustomers[".buttonsAdded"] = false;

$tdatacustomers[".addPageEvents"] = false;

// use timepicker for search panel
$tdatacustomers[".isUseTimeForSearch"] = false;



$tdatacustomers[".badgeColor"] = "DB7093";


$tdatacustomers[".allSearchFields"] = array();
$tdatacustomers[".filterFields"] = array();
$tdatacustomers[".requiredSearchFields"] = array();

$tdatacustomers[".allSearchFields"][] = "customer_name";
	$tdatacustomers[".allSearchFields"][] = "id";
	$tdatacustomers[".allSearchFields"][] = "customer_address";
	

$tdatacustomers[".googleLikeFields"] = array();
$tdatacustomers[".googleLikeFields"][] = "customer_name";
$tdatacustomers[".googleLikeFields"][] = "id";
$tdatacustomers[".googleLikeFields"][] = "customer_address";


$tdatacustomers[".advSearchFields"] = array();
$tdatacustomers[".advSearchFields"][] = "customer_name";
$tdatacustomers[".advSearchFields"][] = "id";
$tdatacustomers[".advSearchFields"][] = "customer_address";

$tdatacustomers[".tableType"] = "list";

$tdatacustomers[".printerPageOrientation"] = 0;
$tdatacustomers[".nPrinterPageScale"] = 100;

$tdatacustomers[".nPrinterSplitRecords"] = 40;

$tdatacustomers[".nPrinterPDFSplitRecords"] = 40;



$tdatacustomers[".geocodingEnabled"] = false;





$tdatacustomers[".listGridLayout"] = 3;





// view page pdf

// print page pdf


$tdatacustomers[".pageSize"] = 20;

$tdatacustomers[".warnLeavingPages"] = true;



$tstrOrderBy = "";
if(strlen($tstrOrderBy) && strtolower(substr($tstrOrderBy,0,8))!="order by")
	$tstrOrderBy = "order by ".$tstrOrderBy;
$tdatacustomers[".strOrderBy"] = $tstrOrderBy;

$tdatacustomers[".orderindexes"] = array();

$tdatacustomers[".sqlHead"] = "SELECT customer_name,  id,  customer_address";
$tdatacustomers[".sqlFrom"] = "FROM customers";
$tdatacustomers[".sqlWhereExpr"] = "";
$tdatacustomers[".sqlTail"] = "";











//fill array of records per page for list and report without group fields
$arrRPP = array();
$arrRPP[] = 10;
$arrRPP[] = 20;
$arrRPP[] = 30;
$arrRPP[] = 50;
$arrRPP[] = 100;
$arrRPP[] = 500;
$arrRPP[] = -1;
$tdatacustomers[".arrRecsPerPage"] = $arrRPP;

//fill array of groups per page for report with group fields
$arrGPP = array();
$arrGPP[] = 1;
$arrGPP[] = 3;
$arrGPP[] = 5;
$arrGPP[] = 10;
$arrGPP[] = 50;
$arrGPP[] = 100;
$arrGPP[] = -1;
$tdatacustomers[".arrGroupsPerPage"] = $arrGPP;

$tdatacustomers[".highlightSearchResults"] = true;

$tableKeyscustomers = array();
$tableKeyscustomers[] = "id";
$tdatacustomers[".Keys"] = $tableKeyscustomers;

$tdatacustomers[".listFields"] = array();
$tdatacustomers[".listFields"][] = "customer_address";
$tdatacustomers[".listFields"][] = "customer_name";
$tdatacustomers[".listFields"][] = "id";

$tdatacustomers[".hideMobileList"] = array();


$tdatacustomers[".viewFields"] = array();
$tdatacustomers[".viewFields"][] = "customer_name";
$tdatacustomers[".viewFields"][] = "id";
$tdatacustomers[".viewFields"][] = "customer_address";

$tdatacustomers[".addFields"] = array();
$tdatacustomers[".addFields"][] = "customer_name";
$tdatacustomers[".addFields"][] = "customer_address";

$tdatacustomers[".masterListFields"] = array();
$tdatacustomers[".masterListFields"][] = "customer_name";
$tdatacustomers[".masterListFields"][] = "id";
$tdatacustomers[".masterListFields"][] = "customer_address";

$tdatacustomers[".inlineAddFields"] = array();

$tdatacustomers[".editFields"] = array();
$tdatacustomers[".editFields"][] = "customer_name";
$tdatacustomers[".editFields"][] = "id";
$tdatacustomers[".editFields"][] = "customer_address";

$tdatacustomers[".inlineEditFields"] = array();

$tdatacustomers[".updateSelectedFields"] = array();
$tdatacustomers[".updateSelectedFields"][] = "customer_name";
$tdatacustomers[".updateSelectedFields"][] = "id";
$tdatacustomers[".updateSelectedFields"][] = "customer_address";


$tdatacustomers[".exportFields"] = array();

$tdatacustomers[".importFields"] = array();

$tdatacustomers[".printFields"] = array();

//	customer_name
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 1;
	$fdata["strName"] = "customer_name";
	$fdata["GoodName"] = "customer_name";
	$fdata["ownerTable"] = "customers";
	$fdata["Label"] = GetFieldLabel("customers","customer_name");
	$fdata["FieldType"] = 200;

	
	
	
			
		$fdata["bListPage"] = true;

		$fdata["bAddPage"] = true;

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
		$fdata["strField"] = "customer_name";

		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "customer_name";

	
	
				$fdata["FieldPermissions"] = true;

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




	$tdatacustomers["customer_name"] = $fdata;
//	id
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 2;
	$fdata["strName"] = "id";
	$fdata["GoodName"] = "id";
	$fdata["ownerTable"] = "customers";
	$fdata["Label"] = GetFieldLabel("customers","id");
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




	$tdatacustomers["id"] = $fdata;
//	customer_address
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 3;
	$fdata["strName"] = "customer_address";
	$fdata["GoodName"] = "customer_address";
	$fdata["ownerTable"] = "customers";
	$fdata["Label"] = GetFieldLabel("customers","customer_address");
	$fdata["FieldType"] = 200;

	
	
	
			
		$fdata["bListPage"] = true;

		$fdata["bAddPage"] = true;

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
		$fdata["strField"] = "customer_address";

		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "customer_address";

	
	
				$fdata["FieldPermissions"] = true;

				$fdata["UploadFolder"] = "files";

//  Begin View Formats
	$fdata["ViewFormats"] = array();

	$vdata = array("ViewFormat" => "");

	
	
	
	
	
	
	
	
	
	
	
		$vdata["NeedEncode"] = true;

	$fdata["ViewFormats"]["view"] = $vdata;
//  End View Formats

//	Begin Edit Formats
	$fdata["EditFormats"] = array();

	$edata = array("EditFormat" => "Text area");

	
	



	
	
	
			$edata["acceptFileTypes"] = ".+$";

		$edata["maxNumberOfFiles"] = 1;

	
	
	
				$edata["nRows"] = 100;
			$edata["nCols"] = 200;

	
	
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




	$tdatacustomers["customer_address"] = $fdata;


$tables_data["customers"]=&$tdatacustomers;
$field_labels["customers"] = &$fieldLabelscustomers;
$fieldToolTips["customers"] = &$fieldToolTipscustomers;
$placeHolders["customers"] = &$placeHolderscustomers;
$page_titles["customers"] = &$pageTitlescustomers;

// -----------------start  prepare master-details data arrays ------------------------------//
// tables which are detail tables for current table (master)
$detailsTablesData["customers"] = array();

// tables which are master tables for current table (detail)
$masterTablesData["customers"] = array();


// -----------------end  prepare master-details data arrays ------------------------------//

require_once(getabspath("classes/sql.php"));










function createSqlQuery_customers()
{
$proto0=array();
$proto0["m_strHead"] = "SELECT";
$proto0["m_strFieldList"] = "customer_name,  id,  customer_address";
$proto0["m_strFrom"] = "FROM customers";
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
	"m_strName" => "customer_name",
	"m_strTable" => "customers",
	"m_srcTableName" => "customers"
));

$proto6["m_sql"] = "customer_name";
$proto6["m_srcTableName"] = "customers";
$proto6["m_expr"]=$obj;
$proto6["m_alias"] = "";
$obj = new SQLFieldListItem($proto6);

$proto0["m_fieldlist"][]=$obj;
						$proto8=array();
			$obj = new SQLField(array(
	"m_strName" => "id",
	"m_strTable" => "customers",
	"m_srcTableName" => "customers"
));

$proto8["m_sql"] = "id";
$proto8["m_srcTableName"] = "customers";
$proto8["m_expr"]=$obj;
$proto8["m_alias"] = "";
$obj = new SQLFieldListItem($proto8);

$proto0["m_fieldlist"][]=$obj;
						$proto10=array();
			$obj = new SQLField(array(
	"m_strName" => "customer_address",
	"m_strTable" => "customers",
	"m_srcTableName" => "customers"
));

$proto10["m_sql"] = "customer_address";
$proto10["m_srcTableName"] = "customers";
$proto10["m_expr"]=$obj;
$proto10["m_alias"] = "";
$obj = new SQLFieldListItem($proto10);

$proto0["m_fieldlist"][]=$obj;
$proto0["m_fromlist"] = array();
												$proto12=array();
$proto12["m_link"] = "SQLL_MAIN";
			$proto13=array();
$proto13["m_strName"] = "customers";
$proto13["m_srcTableName"] = "customers";
$proto13["m_columns"] = array();
$proto13["m_columns"][] = "id";
$proto13["m_columns"][] = "customer_name";
$proto13["m_columns"][] = "customer_address";
$obj = new SQLTable($proto13);

$proto12["m_table"] = $obj;
$proto12["m_sql"] = "customers";
$proto12["m_alias"] = "";
$proto12["m_srcTableName"] = "customers";
$proto14=array();
$proto14["m_sql"] = "";
$proto14["m_uniontype"] = "SQLL_UNKNOWN";
	$obj = new SQLNonParsed(array(
	"m_sql" => ""
));

$proto14["m_column"]=$obj;
$proto14["m_contained"] = array();
$proto14["m_strCase"] = "";
$proto14["m_havingmode"] = false;
$proto14["m_inBrackets"] = false;
$proto14["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto14);

$proto12["m_joinon"] = $obj;
$obj = new SQLFromListItem($proto12);

$proto0["m_fromlist"][]=$obj;
$proto0["m_groupby"] = array();
$proto0["m_orderby"] = array();
$proto0["m_srcTableName"]="customers";		
$obj = new SQLQuery($proto0);

	return $obj;
}
$queryData_customers = createSqlQuery_customers();


	
		;

			

$tdatacustomers[".sqlquery"] = $queryData_customers;

$tableEvents["customers"] = new eventsBase;
$tdatacustomers[".hasEvents"] = false;

?>