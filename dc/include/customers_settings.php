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

if(mlang_getcurrentlang()=="English")
{
	$fieldLabelscustomers["English"] = array();
	$fieldToolTipscustomers["English"] = array();
	$pageTitlescustomers["English"] = array();
	$fieldLabelscustomers["English"]["id"] = "Id";
	$fieldToolTipscustomers["English"]["id"] = "";
	$fieldLabelscustomers["English"]["customer_name"] = "Customer Name";
	$fieldToolTipscustomers["English"]["customer_name"] = "";
	$fieldLabelscustomers["English"]["customer_address"] = "Customer Address";
	$fieldToolTipscustomers["English"]["customer_address"] = "";
	if (count($fieldToolTipscustomers["English"] ?? array()))
		$tdatacustomers[".isUseToolTips"] = true;
}
if(mlang_getcurrentlang()=="")
{
	$fieldLabelscustomers[""] = array();
	$fieldToolTipscustomers[""] = array();
	$pageTitlescustomers[""] = array();
	if (count($fieldToolTipscustomers[""] ?? array()))
		$tdatacustomers[".isUseToolTips"] = true;
}
	
	
	$tdatacustomers[".NCSearch"] = true;



$tdatacustomers[".shortTableName"] = "customers";
$tdatacustomers[".nSecOptions"] = 0;
$tdatacustomers[".recsPerRowList"] = 1;
$tdatacustomers[".mainTableOwnerID"] = "";
$tdatacustomers[".moveNext"] = 1;
$tdatacustomers[".nType"] = 0;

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

$tdatacustomers[".list"] = true;

$tdatacustomers[".inlineEdit"] = true;
$tdatacustomers[".inlineAdd"] = true;
$tdatacustomers[".view"] = true;




$tdatacustomers[".delete"] = true;

$tdatacustomers[".showSimpleSearchOptions"] = false;

// search Saving settings
$tdatacustomers[".searchSaving"] = false;
//

$tdatacustomers[".showSearchPanel"] = true;
		$tdatacustomers[".flexibleSearch"] = true;		

if (isMobile())
	$tdatacustomers[".isUseAjaxSuggest"] = false;
else 
	$tdatacustomers[".isUseAjaxSuggest"] = true;

$tdatacustomers[".rowHighlite"] = true;



$tdatacustomers[".addPageEvents"] = false;

// use timepicker for search panel
$tdatacustomers[".isUseTimeForSearch"] = false;





$tdatacustomers[".allSearchFields"] = array();
$tdatacustomers[".filterFields"] = array();
$tdatacustomers[".requiredSearchFields"] = array();

$tdatacustomers[".allSearchFields"][] = "id";
	$tdatacustomers[".allSearchFields"][] = "customer_name";
	$tdatacustomers[".allSearchFields"][] = "customer_address";
	

$tdatacustomers[".googleLikeFields"] = array();
$tdatacustomers[".googleLikeFields"][] = "id";
$tdatacustomers[".googleLikeFields"][] = "customer_name";
$tdatacustomers[".googleLikeFields"][] = "customer_address";


$tdatacustomers[".advSearchFields"] = array();
$tdatacustomers[".advSearchFields"][] = "id";
$tdatacustomers[".advSearchFields"][] = "customer_name";
$tdatacustomers[".advSearchFields"][] = "customer_address";

$tdatacustomers[".tableType"] = "list";

$tdatacustomers[".printerPageOrientation"] = 0;
$tdatacustomers[".nPrinterPageScale"] = 100;

$tdatacustomers[".nPrinterSplitRecords"] = 40;

$tdatacustomers[".nPrinterPDFSplitRecords"] = 40;





	





// view page pdf

// print page pdf


$tdatacustomers[".pageSize"] = 20;

$tdatacustomers[".warnLeavingPages"] = true;



$tstrOrderBy = "";
if(strlen($tstrOrderBy) && strtolower(substr($tstrOrderBy,0,8))!="order by")
	$tstrOrderBy = "order by ".$tstrOrderBy;
$tdatacustomers[".strOrderBy"] = $tstrOrderBy;

$tdatacustomers[".orderindexes"] = array();

$tdatacustomers[".sqlHead"] = "SELECT id,  	customer_name,  	customer_address";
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
$tdatacustomers[".listFields"][] = "id";
$tdatacustomers[".listFields"][] = "customer_name";
$tdatacustomers[".listFields"][] = "customer_address";

$tdatacustomers[".hideMobileList"] = array();


$tdatacustomers[".viewFields"] = array();
$tdatacustomers[".viewFields"][] = "id";
$tdatacustomers[".viewFields"][] = "customer_name";
$tdatacustomers[".viewFields"][] = "customer_address";

$tdatacustomers[".addFields"] = array();
$tdatacustomers[".addFields"][] = "customer_name";
$tdatacustomers[".addFields"][] = "customer_address";

$tdatacustomers[".inlineAddFields"] = array();
$tdatacustomers[".inlineAddFields"][] = "customer_name";
$tdatacustomers[".inlineAddFields"][] = "customer_address";

$tdatacustomers[".editFields"] = array();
$tdatacustomers[".editFields"][] = "customer_name";
$tdatacustomers[".editFields"][] = "customer_address";

$tdatacustomers[".inlineEditFields"] = array();
$tdatacustomers[".inlineEditFields"][] = "customer_name";
$tdatacustomers[".inlineEditFields"][] = "customer_address";

$tdatacustomers[".exportFields"] = array();
$tdatacustomers[".exportFields"][] = "id";
$tdatacustomers[".exportFields"][] = "customer_name";
$tdatacustomers[".exportFields"][] = "customer_address";

$tdatacustomers[".importFields"] = array();
$tdatacustomers[".importFields"][] = "id";
$tdatacustomers[".importFields"][] = "customer_name";
$tdatacustomers[".importFields"][] = "customer_address";

$tdatacustomers[".printFields"] = array();
$tdatacustomers[".printFields"][] = "id";
$tdatacustomers[".printFields"][] = "customer_name";
$tdatacustomers[".printFields"][] = "customer_address";

//	id
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 1;
	$fdata["strName"] = "id";
	$fdata["GoodName"] = "id";
	$fdata["ownerTable"] = "customers";
	$fdata["Label"] = GetFieldLabel("customers","id"); 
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

	

	
	$tdatacustomers["id"] = $fdata;
//	customer_name
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 2;
	$fdata["strName"] = "customer_name";
	$fdata["GoodName"] = "customer_name";
	$fdata["ownerTable"] = "customers";
	$fdata["Label"] = GetFieldLabel("customers","customer_name"); 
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
		
			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Empty");
// the end of search options settings	

	

	
	$tdatacustomers["customer_name"] = $fdata;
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
	
		$fdata["bInlineAdd"] = true; 
	
		$fdata["bEditPage"] = true; 
	
		$fdata["bInlineEdit"] = true; 
	
		$fdata["bViewPage"] = true; 
	
		$fdata["bAdvancedSearch"] = true; 
	
		$fdata["bPrinterPage"] = true; 
	
		$fdata["bExportPage"] = true; 
	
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

	

	
	$tdatacustomers["customer_address"] = $fdata;

	
$tables_data["customers"]=&$tdatacustomers;
$field_labels["customers"] = &$fieldLabelscustomers;
$fieldToolTips["customers"] = &$fieldToolTipscustomers;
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
$proto0["m_strFieldList"] = "id,  	customer_name,  	customer_address";
$proto0["m_strFrom"] = "FROM customers";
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
	"m_strTable" => "customers",
	"m_srcTableName" => "customers"
));

$proto5["m_sql"] = "id";
$proto5["m_srcTableName"] = "customers";
$proto5["m_expr"]=$obj;
$proto5["m_alias"] = "";
$obj = new SQLFieldListItem($proto5);

$proto0["m_fieldlist"][]=$obj;
						$proto7=array();
			$obj = new SQLField(array(
	"m_strName" => "customer_name",
	"m_strTable" => "customers",
	"m_srcTableName" => "customers"
));

$proto7["m_sql"] = "customer_name";
$proto7["m_srcTableName"] = "customers";
$proto7["m_expr"]=$obj;
$proto7["m_alias"] = "";
$obj = new SQLFieldListItem($proto7);

$proto0["m_fieldlist"][]=$obj;
						$proto9=array();
			$obj = new SQLField(array(
	"m_strName" => "customer_address",
	"m_strTable" => "customers",
	"m_srcTableName" => "customers"
));

$proto9["m_sql"] = "customer_address";
$proto9["m_srcTableName"] = "customers";
$proto9["m_expr"]=$obj;
$proto9["m_alias"] = "";
$obj = new SQLFieldListItem($proto9);

$proto0["m_fieldlist"][]=$obj;
$proto0["m_fromlist"] = array();
												$proto11=array();
$proto11["m_link"] = "SQLL_MAIN";
			$proto12=array();
$proto12["m_strName"] = "customers";
$proto12["m_srcTableName"] = "customers";
$proto12["m_columns"] = array();
$proto12["m_columns"][] = "id";
$proto12["m_columns"][] = "customer_name";
$proto12["m_columns"][] = "customer_address";
$obj = new SQLTable($proto12);

$proto11["m_table"] = $obj;
$proto11["m_sql"] = "customers";
$proto11["m_alias"] = "";
$proto11["m_srcTableName"] = "customers";
$proto13=array();
$proto13["m_sql"] = "";
$proto13["m_uniontype"] = "SQLL_UNKNOWN";
	$obj = new SQLNonParsed(array(
	"m_sql" => ""
));

$proto13["m_column"]=$obj;
$proto13["m_contained"] = array();
$proto13["m_strCase"] = "";
$proto13["m_havingmode"] = false;
$proto13["m_inBrackets"] = false;
$proto13["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto13);

$proto11["m_joinon"] = $obj;
$obj = new SQLFromListItem($proto11);

$proto0["m_fromlist"][]=$obj;
$proto0["m_groupby"] = array();
$proto0["m_orderby"] = array();
$proto0["m_srcTableName"]="customers";		
$obj = new SQLQuery($proto0);

	return $obj;
}
$queryData_customers = createSqlQuery_customers();


	
			
	
$tdatacustomers[".sqlquery"] = $queryData_customers;

$tableEvents["customers"] = new eventsBase;
$tdatacustomers[".hasEvents"] = false;

?>