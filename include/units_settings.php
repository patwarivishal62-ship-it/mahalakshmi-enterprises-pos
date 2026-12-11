<?php
require_once(getabspath("classes/cipherer.php"));




$tdataunits = array();
	$tdataunits[".truncateText"] = true;
	$tdataunits[".NumberOfChars"] = 80;
	$tdataunits[".ShortName"] = "units";
	$tdataunits[".OwnerID"] = "";
	$tdataunits[".OriginalTable"] = "units";

//	field labels
$fieldLabelsunits = array();
$fieldToolTipsunits = array();
$pageTitlesunits = array();
$placeHoldersunits = array();

if(mlang_getcurrentlang()=="English")
{
	$fieldLabelsunits["English"] = array();
	$fieldToolTipsunits["English"] = array();
	$placeHoldersunits["English"] = array();
	$pageTitlesunits["English"] = array();
	$fieldLabelsunits["English"]["id"] = "Id";
	$fieldToolTipsunits["English"]["id"] = "";
	$placeHoldersunits["English"]["id"] = "";
	$fieldLabelsunits["English"]["units"] = "Units";
	$fieldToolTipsunits["English"]["units"] = "";
	$placeHoldersunits["English"]["units"] = "";
	if (count($fieldToolTipsunits["English"] ?? array()))
		$tdataunits[".isUseToolTips"] = true;
}
if(mlang_getcurrentlang()=="")
{
	$fieldLabelsunits[""] = array();
	$fieldToolTipsunits[""] = array();
	$placeHoldersunits[""] = array();
	$pageTitlesunits[""] = array();
	if (count($fieldToolTipsunits[""] ?? array()))
		$tdataunits[".isUseToolTips"] = true;
}


	$tdataunits[".NCSearch"] = true;



$tdataunits[".shortTableName"] = "units";
$tdataunits[".nSecOptions"] = 0;
$tdataunits[".recsPerRowPrint"] = 1;
$tdataunits[".mainTableOwnerID"] = "";
$tdataunits[".moveNext"] = 1;
$tdataunits[".entityType"] = 0;

$tdataunits[".strOriginalTableName"] = "units";

	



$tdataunits[".showAddInPopup"] = false;

$tdataunits[".showEditInPopup"] = false;

$tdataunits[".showViewInPopup"] = false;

//page's base css files names
$popupPagesLayoutNames = array();
$tdataunits[".popupPagesLayoutNames"] = $popupPagesLayoutNames;


$tdataunits[".fieldsForRegister"] = array();

$tdataunits[".listAjax"] = false;

	$tdataunits[".audit"] = false;

	$tdataunits[".locking"] = false;

$tdataunits[".edit"] = true;
$tdataunits[".afterEditAction"] = 1;
$tdataunits[".closePopupAfterEdit"] = 1;
$tdataunits[".afterEditActionDetTable"] = "";

$tdataunits[".add"] = true;
$tdataunits[".afterAddAction"] = 1;
$tdataunits[".closePopupAfterAdd"] = 1;
$tdataunits[".afterAddActionDetTable"] = "";

$tdataunits[".list"] = true;



$tdataunits[".reorderRecordsByHeader"] = true;



$tdataunits[".view"] = true;

$tdataunits[".import"] = true;

$tdataunits[".exportTo"] = true;

$tdataunits[".printFriendly"] = true;

$tdataunits[".delete"] = true;

$tdataunits[".showSimpleSearchOptions"] = false;

// Allow Show/Hide Fields in GRID
$tdataunits[".allowShowHideFields"] = false;
//

// Allow Fields Reordering in GRID
$tdataunits[".allowFieldsReordering"] = false;
//

// search Saving settings
$tdataunits[".searchSaving"] = false;
//

$tdataunits[".showSearchPanel"] = true;
		$tdataunits[".flexibleSearch"] = true;

$tdataunits[".isUseAjaxSuggest"] = true;

$tdataunits[".rowHighlite"] = true;





$tdataunits[".ajaxCodeSnippetAdded"] = false;

$tdataunits[".buttonsAdded"] = false;

$tdataunits[".addPageEvents"] = false;

// use timepicker for search panel
$tdataunits[".isUseTimeForSearch"] = false;





$tdataunits[".allSearchFields"] = array();
$tdataunits[".filterFields"] = array();
$tdataunits[".requiredSearchFields"] = array();

$tdataunits[".allSearchFields"][] = "id";
	$tdataunits[".allSearchFields"][] = "units";
	

$tdataunits[".googleLikeFields"] = array();
$tdataunits[".googleLikeFields"][] = "id";
$tdataunits[".googleLikeFields"][] = "units";


$tdataunits[".advSearchFields"] = array();
$tdataunits[".advSearchFields"][] = "id";
$tdataunits[".advSearchFields"][] = "units";

$tdataunits[".tableType"] = "list";

$tdataunits[".printerPageOrientation"] = 0;
$tdataunits[".nPrinterPageScale"] = 100;

$tdataunits[".nPrinterSplitRecords"] = 40;

$tdataunits[".nPrinterPDFSplitRecords"] = 40;



$tdataunits[".geocodingEnabled"] = false;





$tdataunits[".listGridLayout"] = 3;





// view page pdf

// print page pdf


$tdataunits[".pageSize"] = 20;

$tdataunits[".warnLeavingPages"] = true;



$tstrOrderBy = "";
if(strlen($tstrOrderBy) && strtolower(substr($tstrOrderBy,0,8))!="order by")
	$tstrOrderBy = "order by ".$tstrOrderBy;
$tdataunits[".strOrderBy"] = $tstrOrderBy;

$tdataunits[".orderindexes"] = array();

$tdataunits[".sqlHead"] = "SELECT id,  	units";
$tdataunits[".sqlFrom"] = "FROM units";
$tdataunits[".sqlWhereExpr"] = "";
$tdataunits[".sqlTail"] = "";











//fill array of records per page for list and report without group fields
$arrRPP = array();
$arrRPP[] = 10;
$arrRPP[] = 20;
$arrRPP[] = 30;
$arrRPP[] = 50;
$arrRPP[] = 100;
$arrRPP[] = 500;
$arrRPP[] = -1;
$tdataunits[".arrRecsPerPage"] = $arrRPP;

//fill array of groups per page for report with group fields
$arrGPP = array();
$arrGPP[] = 1;
$arrGPP[] = 3;
$arrGPP[] = 5;
$arrGPP[] = 10;
$arrGPP[] = 50;
$arrGPP[] = 100;
$arrGPP[] = -1;
$tdataunits[".arrGroupsPerPage"] = $arrGPP;

$tdataunits[".highlightSearchResults"] = true;

$tableKeysunits = array();
$tableKeysunits[] = "id";
$tdataunits[".Keys"] = $tableKeysunits;

$tdataunits[".listFields"] = array();
$tdataunits[".listFields"][] = "id";
$tdataunits[".listFields"][] = "units";

$tdataunits[".hideMobileList"] = array();


$tdataunits[".viewFields"] = array();
$tdataunits[".viewFields"][] = "id";
$tdataunits[".viewFields"][] = "units";

$tdataunits[".addFields"] = array();
$tdataunits[".addFields"][] = "units";

$tdataunits[".masterListFields"] = array();
$tdataunits[".masterListFields"][] = "id";
$tdataunits[".masterListFields"][] = "units";

$tdataunits[".inlineAddFields"] = array();
$tdataunits[".inlineAddFields"][] = "units";

$tdataunits[".editFields"] = array();
$tdataunits[".editFields"][] = "units";

$tdataunits[".inlineEditFields"] = array();
$tdataunits[".inlineEditFields"][] = "units";

$tdataunits[".updateSelectedFields"] = array();
$tdataunits[".updateSelectedFields"][] = "units";


$tdataunits[".exportFields"] = array();
$tdataunits[".exportFields"][] = "id";
$tdataunits[".exportFields"][] = "units";

$tdataunits[".importFields"] = array();
$tdataunits[".importFields"][] = "id";
$tdataunits[".importFields"][] = "units";

$tdataunits[".printFields"] = array();
$tdataunits[".printFields"][] = "id";
$tdataunits[".printFields"][] = "units";

//	id
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 1;
	$fdata["strName"] = "id";
	$fdata["GoodName"] = "id";
	$fdata["ownerTable"] = "units";
	$fdata["Label"] = GetFieldLabel("units","id");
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




	$tdataunits["id"] = $fdata;
//	units
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 2;
	$fdata["strName"] = "units";
	$fdata["GoodName"] = "units";
	$fdata["ownerTable"] = "units";
	$fdata["Label"] = GetFieldLabel("units","units");
	$fdata["FieldType"] = 200;

	
	
	
			
		$fdata["bListPage"] = true;

		$fdata["bAddPage"] = true;

		$fdata["bInlineAdd"] = true;

		$fdata["bEditPage"] = true;

		$fdata["bInlineEdit"] = true;

		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

		$fdata["bPrinterPage"] = true;

		$fdata["bExportPage"] = true;

		$fdata["strField"] = "units";

		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "units";

	
	
				$fdata["FieldPermissions"] = true;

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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings




	$tdataunits["units"] = $fdata;


$tables_data["units"]=&$tdataunits;
$field_labels["units"] = &$fieldLabelsunits;
$fieldToolTips["units"] = &$fieldToolTipsunits;
$placeHolders["units"] = &$placeHoldersunits;
$page_titles["units"] = &$pageTitlesunits;

// -----------------start  prepare master-details data arrays ------------------------------//
// tables which are detail tables for current table (master)
$detailsTablesData["units"] = array();

// tables which are master tables for current table (detail)
$masterTablesData["units"] = array();


// -----------------end  prepare master-details data arrays ------------------------------//

require_once(getabspath("classes/sql.php"));










function createSqlQuery_units()
{
$proto0=array();
$proto0["m_strHead"] = "SELECT";
$proto0["m_strFieldList"] = "id,  	units";
$proto0["m_strFrom"] = "FROM units";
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
	"m_strTable" => "units",
	"m_srcTableName" => "units"
));

$proto6["m_sql"] = "id";
$proto6["m_srcTableName"] = "units";
$proto6["m_expr"]=$obj;
$proto6["m_alias"] = "";
$obj = new SQLFieldListItem($proto6);

$proto0["m_fieldlist"][]=$obj;
						$proto8=array();
			$obj = new SQLField(array(
	"m_strName" => "units",
	"m_strTable" => "units",
	"m_srcTableName" => "units"
));

$proto8["m_sql"] = "units";
$proto8["m_srcTableName"] = "units";
$proto8["m_expr"]=$obj;
$proto8["m_alias"] = "";
$obj = new SQLFieldListItem($proto8);

$proto0["m_fieldlist"][]=$obj;
$proto0["m_fromlist"] = array();
												$proto10=array();
$proto10["m_link"] = "SQLL_MAIN";
			$proto11=array();
$proto11["m_strName"] = "units";
$proto11["m_srcTableName"] = "units";
$proto11["m_columns"] = array();
$proto11["m_columns"][] = "id";
$proto11["m_columns"][] = "units";
$obj = new SQLTable($proto11);

$proto10["m_table"] = $obj;
$proto10["m_sql"] = "units";
$proto10["m_alias"] = "";
$proto10["m_srcTableName"] = "units";
$proto12=array();
$proto12["m_sql"] = "";
$proto12["m_uniontype"] = "SQLL_UNKNOWN";
	$obj = new SQLNonParsed(array(
	"m_sql" => ""
));

$proto12["m_column"]=$obj;
$proto12["m_contained"] = array();
$proto12["m_strCase"] = "";
$proto12["m_havingmode"] = false;
$proto12["m_inBrackets"] = false;
$proto12["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto12);

$proto10["m_joinon"] = $obj;
$obj = new SQLFromListItem($proto10);

$proto0["m_fromlist"][]=$obj;
$proto0["m_groupby"] = array();
$proto0["m_orderby"] = array();
$proto0["m_srcTableName"]="units";		
$obj = new SQLQuery($proto0);

	return $obj;
}
$queryData_units = createSqlQuery_units();


	
		;

		

$tdataunits[".sqlquery"] = $queryData_units;

$tableEvents["units"] = new eventsBase;
$tdataunits[".hasEvents"] = false;

?>