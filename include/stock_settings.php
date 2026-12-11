<?php
require_once(getabspath("classes/cipherer.php"));




$tdatastock = array();
	$tdatastock[".truncateText"] = true;
	$tdatastock[".NumberOfChars"] = 80;
	$tdatastock[".ShortName"] = "stock";
	$tdatastock[".OwnerID"] = "";
	$tdatastock[".OriginalTable"] = "stock";

//	field labels
$fieldLabelsstock = array();
$fieldToolTipsstock = array();
$pageTitlesstock = array();
$placeHoldersstock = array();

if(mlang_getcurrentlang()=="English")
{
	$fieldLabelsstock["English"] = array();
	$fieldToolTipsstock["English"] = array();
	$placeHoldersstock["English"] = array();
	$pageTitlesstock["English"] = array();
	$fieldLabelsstock["English"]["id"] = "Id";
	$fieldToolTipsstock["English"]["id"] = "";
	$placeHoldersstock["English"]["id"] = "";
	$fieldLabelsstock["English"]["products"] = "Products";
	$fieldToolTipsstock["English"]["products"] = "";
	$placeHoldersstock["English"]["products"] = "";
	$fieldLabelsstock["English"]["qty"] = "Quantity";
	$fieldToolTipsstock["English"]["qty"] = "";
	$placeHoldersstock["English"]["qty"] = "";
	if (count($fieldToolTipsstock["English"] ?? array()))
		$tdatastock[".isUseToolTips"] = true;
}
if(mlang_getcurrentlang()=="")
{
	$fieldLabelsstock[""] = array();
	$fieldToolTipsstock[""] = array();
	$placeHoldersstock[""] = array();
	$pageTitlesstock[""] = array();
	if (count($fieldToolTipsstock[""] ?? array()))
		$tdatastock[".isUseToolTips"] = true;
}


	$tdatastock[".NCSearch"] = true;



$tdatastock[".shortTableName"] = "stock";
$tdatastock[".nSecOptions"] = 0;
$tdatastock[".recsPerRowPrint"] = 1;
$tdatastock[".mainTableOwnerID"] = "";
$tdatastock[".moveNext"] = 1;
$tdatastock[".entityType"] = 0;

$tdatastock[".strOriginalTableName"] = "stock";

	



$tdatastock[".showAddInPopup"] = false;

$tdatastock[".showEditInPopup"] = false;

$tdatastock[".showViewInPopup"] = false;

//page's base css files names
$popupPagesLayoutNames = array();
$tdatastock[".popupPagesLayoutNames"] = $popupPagesLayoutNames;


$tdatastock[".fieldsForRegister"] = array();

$tdatastock[".listAjax"] = false;

	$tdatastock[".audit"] = false;

	$tdatastock[".locking"] = false;

$tdatastock[".edit"] = true;
$tdatastock[".afterEditAction"] = 1;
$tdatastock[".closePopupAfterEdit"] = 1;
$tdatastock[".afterEditActionDetTable"] = "";

$tdatastock[".add"] = true;
$tdatastock[".afterAddAction"] = 1;
$tdatastock[".closePopupAfterAdd"] = 1;
$tdatastock[".afterAddActionDetTable"] = "Detail tables not found!";

$tdatastock[".list"] = true;



$tdatastock[".reorderRecordsByHeader"] = true;



$tdatastock[".view"] = true;



$tdatastock[".printFriendly"] = true;

$tdatastock[".delete"] = true;

$tdatastock[".showSimpleSearchOptions"] = false;

// Allow Show/Hide Fields in GRID
$tdatastock[".allowShowHideFields"] = false;
//

// Allow Fields Reordering in GRID
$tdatastock[".allowFieldsReordering"] = false;
//

// search Saving settings
$tdatastock[".searchSaving"] = false;
//

$tdatastock[".showSearchPanel"] = true;
		$tdatastock[".flexibleSearch"] = true;

$tdatastock[".isUseAjaxSuggest"] = true;

$tdatastock[".rowHighlite"] = true;





$tdatastock[".ajaxCodeSnippetAdded"] = false;

$tdatastock[".buttonsAdded"] = false;

$tdatastock[".addPageEvents"] = false;

// use timepicker for search panel
$tdatastock[".isUseTimeForSearch"] = false;





$tdatastock[".allSearchFields"] = array();
$tdatastock[".filterFields"] = array();
$tdatastock[".requiredSearchFields"] = array();

$tdatastock[".allSearchFields"][] = "id";
	$tdatastock[".allSearchFields"][] = "products";
	$tdatastock[".allSearchFields"][] = "qty";
	

$tdatastock[".googleLikeFields"] = array();
$tdatastock[".googleLikeFields"][] = "id";
$tdatastock[".googleLikeFields"][] = "products";
$tdatastock[".googleLikeFields"][] = "qty";


$tdatastock[".advSearchFields"] = array();
$tdatastock[".advSearchFields"][] = "id";
$tdatastock[".advSearchFields"][] = "products";
$tdatastock[".advSearchFields"][] = "qty";

$tdatastock[".tableType"] = "list";

$tdatastock[".printerPageOrientation"] = 0;
$tdatastock[".nPrinterPageScale"] = 100;

$tdatastock[".nPrinterSplitRecords"] = 40;

$tdatastock[".nPrinterPDFSplitRecords"] = 40;



$tdatastock[".geocodingEnabled"] = false;





$tdatastock[".listGridLayout"] = 3;





// view page pdf

// print page pdf


$tdatastock[".pageSize"] = 20;

$tdatastock[".warnLeavingPages"] = true;



$tstrOrderBy = "";
if(strlen($tstrOrderBy) && strtolower(substr($tstrOrderBy,0,8))!="order by")
	$tstrOrderBy = "order by ".$tstrOrderBy;
$tdatastock[".strOrderBy"] = $tstrOrderBy;

$tdatastock[".orderindexes"] = array();

$tdatastock[".sqlHead"] = "SELECT id,  	products,  	qty";
$tdatastock[".sqlFrom"] = "FROM stock";
$tdatastock[".sqlWhereExpr"] = "";
$tdatastock[".sqlTail"] = "";











//fill array of records per page for list and report without group fields
$arrRPP = array();
$arrRPP[] = 10;
$arrRPP[] = 20;
$arrRPP[] = 30;
$arrRPP[] = 50;
$arrRPP[] = 100;
$arrRPP[] = 500;
$arrRPP[] = -1;
$tdatastock[".arrRecsPerPage"] = $arrRPP;

//fill array of groups per page for report with group fields
$arrGPP = array();
$arrGPP[] = 1;
$arrGPP[] = 3;
$arrGPP[] = 5;
$arrGPP[] = 10;
$arrGPP[] = 50;
$arrGPP[] = 100;
$arrGPP[] = -1;
$tdatastock[".arrGroupsPerPage"] = $arrGPP;

$tdatastock[".highlightSearchResults"] = true;

$tableKeysstock = array();
$tableKeysstock[] = "id";
$tdatastock[".Keys"] = $tableKeysstock;

$tdatastock[".listFields"] = array();
$tdatastock[".listFields"][] = "id";
$tdatastock[".listFields"][] = "products";
$tdatastock[".listFields"][] = "qty";

$tdatastock[".hideMobileList"] = array();


$tdatastock[".viewFields"] = array();
$tdatastock[".viewFields"][] = "id";
$tdatastock[".viewFields"][] = "products";
$tdatastock[".viewFields"][] = "qty";

$tdatastock[".addFields"] = array();
$tdatastock[".addFields"][] = "id";
$tdatastock[".addFields"][] = "products";
$tdatastock[".addFields"][] = "qty";

$tdatastock[".masterListFields"] = array();
$tdatastock[".masterListFields"][] = "id";
$tdatastock[".masterListFields"][] = "products";
$tdatastock[".masterListFields"][] = "qty";

$tdatastock[".inlineAddFields"] = array();

$tdatastock[".editFields"] = array();
$tdatastock[".editFields"][] = "id";
$tdatastock[".editFields"][] = "products";
$tdatastock[".editFields"][] = "qty";

$tdatastock[".inlineEditFields"] = array();

$tdatastock[".updateSelectedFields"] = array();
$tdatastock[".updateSelectedFields"][] = "id";
$tdatastock[".updateSelectedFields"][] = "products";
$tdatastock[".updateSelectedFields"][] = "qty";


$tdatastock[".exportFields"] = array();

$tdatastock[".importFields"] = array();

$tdatastock[".printFields"] = array();
$tdatastock[".printFields"][] = "id";
$tdatastock[".printFields"][] = "products";
$tdatastock[".printFields"][] = "qty";

//	id
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 1;
	$fdata["strName"] = "id";
	$fdata["GoodName"] = "id";
	$fdata["ownerTable"] = "stock";
	$fdata["Label"] = GetFieldLabel("stock","id");
	$fdata["FieldType"] = 3;

	
		$fdata["AutoInc"] = true;

	
			
		$fdata["bListPage"] = true;

		$fdata["bAddPage"] = true;

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

		$fdata["bPrinterPage"] = true;

	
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




	$tdatastock["id"] = $fdata;
//	products
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 2;
	$fdata["strName"] = "products";
	$fdata["GoodName"] = "products";
	$fdata["ownerTable"] = "stock";
	$fdata["Label"] = GetFieldLabel("stock","products");
	$fdata["FieldType"] = 200;

	
	
	
			
		$fdata["bListPage"] = true;

		$fdata["bAddPage"] = true;

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

		$fdata["bPrinterPage"] = true;

	
		$fdata["strField"] = "products";

		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "products";

	
	
				$fdata["FieldPermissions"] = true;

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




	$tdatastock["products"] = $fdata;
//	qty
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 3;
	$fdata["strName"] = "qty";
	$fdata["GoodName"] = "qty";
	$fdata["ownerTable"] = "stock";
	$fdata["Label"] = GetFieldLabel("stock","qty");
	$fdata["FieldType"] = 3;

	
	
	
			
		$fdata["bListPage"] = true;

		$fdata["bAddPage"] = true;

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

		$fdata["bPrinterPage"] = true;

	
		$fdata["strField"] = "qty";

		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "qty";

	
	
				$fdata["FieldPermissions"] = true;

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




	$tdatastock["qty"] = $fdata;


$tables_data["stock"]=&$tdatastock;
$field_labels["stock"] = &$fieldLabelsstock;
$fieldToolTips["stock"] = &$fieldToolTipsstock;
$placeHolders["stock"] = &$placeHoldersstock;
$page_titles["stock"] = &$pageTitlesstock;

// -----------------start  prepare master-details data arrays ------------------------------//
// tables which are detail tables for current table (master)
$detailsTablesData["stock"] = array();

// tables which are master tables for current table (detail)
$masterTablesData["stock"] = array();


// -----------------end  prepare master-details data arrays ------------------------------//

require_once(getabspath("classes/sql.php"));










function createSqlQuery_stock()
{
$proto0=array();
$proto0["m_strHead"] = "SELECT";
$proto0["m_strFieldList"] = "id,  	products,  	qty";
$proto0["m_strFrom"] = "FROM stock";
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
	"m_strTable" => "stock",
	"m_srcTableName" => "stock"
));

$proto6["m_sql"] = "id";
$proto6["m_srcTableName"] = "stock";
$proto6["m_expr"]=$obj;
$proto6["m_alias"] = "";
$obj = new SQLFieldListItem($proto6);

$proto0["m_fieldlist"][]=$obj;
						$proto8=array();
			$obj = new SQLField(array(
	"m_strName" => "products",
	"m_strTable" => "stock",
	"m_srcTableName" => "stock"
));

$proto8["m_sql"] = "products";
$proto8["m_srcTableName"] = "stock";
$proto8["m_expr"]=$obj;
$proto8["m_alias"] = "";
$obj = new SQLFieldListItem($proto8);

$proto0["m_fieldlist"][]=$obj;
						$proto10=array();
			$obj = new SQLField(array(
	"m_strName" => "qty",
	"m_strTable" => "stock",
	"m_srcTableName" => "stock"
));

$proto10["m_sql"] = "qty";
$proto10["m_srcTableName"] = "stock";
$proto10["m_expr"]=$obj;
$proto10["m_alias"] = "";
$obj = new SQLFieldListItem($proto10);

$proto0["m_fieldlist"][]=$obj;
$proto0["m_fromlist"] = array();
												$proto12=array();
$proto12["m_link"] = "SQLL_MAIN";
			$proto13=array();
$proto13["m_strName"] = "stock";
$proto13["m_srcTableName"] = "stock";
$proto13["m_columns"] = array();
$proto13["m_columns"][] = "id";
$proto13["m_columns"][] = "products";
$proto13["m_columns"][] = "qty";
$obj = new SQLTable($proto13);

$proto12["m_table"] = $obj;
$proto12["m_sql"] = "stock";
$proto12["m_alias"] = "";
$proto12["m_srcTableName"] = "stock";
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
$proto0["m_srcTableName"]="stock";		
$obj = new SQLQuery($proto0);

	return $obj;
}
$queryData_stock = createSqlQuery_stock();


	
		;

			

$tdatastock[".sqlquery"] = $queryData_stock;

$tableEvents["stock"] = new eventsBase;
$tdatastock[".hasEvents"] = false;

?>