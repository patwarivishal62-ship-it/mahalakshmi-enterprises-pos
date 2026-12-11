<?php
require_once(getabspath("classes/cipherer.php"));




$tdatavat = array();	
	$tdatavat[".truncateText"] = true;
	$tdatavat[".NumberOfChars"] = 80; 
	$tdatavat[".ShortName"] = "vat";
	$tdatavat[".OwnerID"] = "";
	$tdatavat[".OriginalTable"] = "vat";

//	field labels
$fieldLabelsvat = array();
$fieldToolTipsvat = array();
$pageTitlesvat = array();

if(mlang_getcurrentlang()=="English")
{
	$fieldLabelsvat["English"] = array();
	$fieldToolTipsvat["English"] = array();
	$pageTitlesvat["English"] = array();
	$fieldLabelsvat["English"]["id"] = "Id";
	$fieldToolTipsvat["English"]["id"] = "";
	$fieldLabelsvat["English"]["vat"] = "Vat";
	$fieldToolTipsvat["English"]["vat"] = "";
	if (count($fieldToolTipsvat["English"] ?? array()))
		$tdatavat[".isUseToolTips"] = true;
}
if(mlang_getcurrentlang()=="")
{
	$fieldLabelsvat[""] = array();
	$fieldToolTipsvat[""] = array();
	$pageTitlesvat[""] = array();
	if (count($fieldToolTipsvat[""] ?? array()))
		$tdatavat[".isUseToolTips"] = true;
}
	
	
	$tdatavat[".NCSearch"] = true;



$tdatavat[".shortTableName"] = "vat";
$tdatavat[".nSecOptions"] = 0;
$tdatavat[".recsPerRowList"] = 1;
$tdatavat[".mainTableOwnerID"] = "";
$tdatavat[".moveNext"] = 1;
$tdatavat[".nType"] = 0;

$tdatavat[".strOriginalTableName"] = "vat";




$tdatavat[".showAddInPopup"] = false;

$tdatavat[".showEditInPopup"] = false;

$tdatavat[".showViewInPopup"] = false;

//page's base css files names
$popupPagesLayoutNames = array();
$tdatavat[".popupPagesLayoutNames"] = $popupPagesLayoutNames;


$tdatavat[".fieldsForRegister"] = array();

$tdatavat[".listAjax"] = false;

	$tdatavat[".audit"] = false;

	$tdatavat[".locking"] = false;

$tdatavat[".edit"] = true;

$tdatavat[".list"] = true;

$tdatavat[".inlineEdit"] = true;
$tdatavat[".inlineAdd"] = true;
$tdatavat[".view"] = true;




$tdatavat[".delete"] = true;

$tdatavat[".showSimpleSearchOptions"] = false;

// search Saving settings
$tdatavat[".searchSaving"] = false;
//

$tdatavat[".showSearchPanel"] = true;
		$tdatavat[".flexibleSearch"] = true;		

if (isMobile())
	$tdatavat[".isUseAjaxSuggest"] = false;
else 
	$tdatavat[".isUseAjaxSuggest"] = true;

$tdatavat[".rowHighlite"] = true;



$tdatavat[".addPageEvents"] = false;

// use timepicker for search panel
$tdatavat[".isUseTimeForSearch"] = false;





$tdatavat[".allSearchFields"] = array();
$tdatavat[".filterFields"] = array();
$tdatavat[".requiredSearchFields"] = array();

$tdatavat[".allSearchFields"][] = "id";
	$tdatavat[".allSearchFields"][] = "vat";
	

$tdatavat[".googleLikeFields"] = array();
$tdatavat[".googleLikeFields"][] = "id";
$tdatavat[".googleLikeFields"][] = "vat";


$tdatavat[".advSearchFields"] = array();
$tdatavat[".advSearchFields"][] = "id";
$tdatavat[".advSearchFields"][] = "vat";

$tdatavat[".tableType"] = "list";

$tdatavat[".printerPageOrientation"] = 0;
$tdatavat[".nPrinterPageScale"] = 100;

$tdatavat[".nPrinterSplitRecords"] = 40;

$tdatavat[".nPrinterPDFSplitRecords"] = 40;





	





// view page pdf

// print page pdf


$tdatavat[".pageSize"] = 20;

$tdatavat[".warnLeavingPages"] = true;



$tstrOrderBy = "";
if(strlen($tstrOrderBy) && strtolower(substr($tstrOrderBy,0,8))!="order by")
	$tstrOrderBy = "order by ".$tstrOrderBy;
$tdatavat[".strOrderBy"] = $tstrOrderBy;

$tdatavat[".orderindexes"] = array();

$tdatavat[".sqlHead"] = "SELECT id,  	vat";
$tdatavat[".sqlFrom"] = "FROM vat";
$tdatavat[".sqlWhereExpr"] = "";
$tdatavat[".sqlTail"] = "";




//fill array of records per page for list and report without group fields
$arrRPP = array();
$arrRPP[] = 10;
$arrRPP[] = 20;
$arrRPP[] = 30;
$arrRPP[] = 50;
$arrRPP[] = 100;
$arrRPP[] = 500;
$arrRPP[] = -1;
$tdatavat[".arrRecsPerPage"] = $arrRPP;

//fill array of groups per page for report with group fields
$arrGPP = array();
$arrGPP[] = 1;
$arrGPP[] = 3;
$arrGPP[] = 5;
$arrGPP[] = 10;
$arrGPP[] = 50;
$arrGPP[] = 100;
$arrGPP[] = -1;
$tdatavat[".arrGroupsPerPage"] = $arrGPP;

$tdatavat[".highlightSearchResults"] = true;

$tableKeysvat = array();
$tableKeysvat[] = "id";
$tdatavat[".Keys"] = $tableKeysvat;

$tdatavat[".listFields"] = array();
$tdatavat[".listFields"][] = "id";
$tdatavat[".listFields"][] = "vat";

$tdatavat[".hideMobileList"] = array();


$tdatavat[".viewFields"] = array();
$tdatavat[".viewFields"][] = "id";
$tdatavat[".viewFields"][] = "vat";

$tdatavat[".addFields"] = array();
$tdatavat[".addFields"][] = "vat";

$tdatavat[".inlineAddFields"] = array();
$tdatavat[".inlineAddFields"][] = "vat";

$tdatavat[".editFields"] = array();
$tdatavat[".editFields"][] = "vat";

$tdatavat[".inlineEditFields"] = array();
$tdatavat[".inlineEditFields"][] = "vat";

$tdatavat[".exportFields"] = array();
$tdatavat[".exportFields"][] = "id";
$tdatavat[".exportFields"][] = "vat";

$tdatavat[".importFields"] = array();
$tdatavat[".importFields"][] = "id";
$tdatavat[".importFields"][] = "vat";

$tdatavat[".printFields"] = array();
$tdatavat[".printFields"][] = "id";
$tdatavat[".printFields"][] = "vat";

//	id
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 1;
	$fdata["strName"] = "id";
	$fdata["GoodName"] = "id";
	$fdata["ownerTable"] = "vat";
	$fdata["Label"] = GetFieldLabel("vat","id"); 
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

	

	
	$tdatavat["id"] = $fdata;
//	vat
//	Custom field settings
	$fdata = array();
	$fdata["Index"] = 2;
	$fdata["strName"] = "vat";
	$fdata["GoodName"] = "vat";
	$fdata["ownerTable"] = "vat";
	$fdata["Label"] = GetFieldLabel("vat","vat"); 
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

	

	
	$tdatavat["vat"] = $fdata;

	
$tables_data["vat"]=&$tdatavat;
$field_labels["vat"] = &$fieldLabelsvat;
$fieldToolTips["vat"] = &$fieldToolTipsvat;
$page_titles["vat"] = &$pageTitlesvat;

// -----------------start  prepare master-details data arrays ------------------------------//
// tables which are detail tables for current table (master)
$detailsTablesData["vat"] = array();
	
// tables which are master tables for current table (detail)
$masterTablesData["vat"] = array();


// -----------------end  prepare master-details data arrays ------------------------------//

require_once(getabspath("classes/sql.php"));










function createSqlQuery_vat()
{
$proto0=array();
$proto0["m_strHead"] = "SELECT";
$proto0["m_strFieldList"] = "id,  	vat";
$proto0["m_strFrom"] = "FROM vat";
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
	"m_strTable" => "vat",
	"m_srcTableName" => "vat"
));

$proto5["m_sql"] = "id";
$proto5["m_srcTableName"] = "vat";
$proto5["m_expr"]=$obj;
$proto5["m_alias"] = "";
$obj = new SQLFieldListItem($proto5);

$proto0["m_fieldlist"][]=$obj;
						$proto7=array();
			$obj = new SQLField(array(
	"m_strName" => "vat",
	"m_strTable" => "vat",
	"m_srcTableName" => "vat"
));

$proto7["m_sql"] = "vat";
$proto7["m_srcTableName"] = "vat";
$proto7["m_expr"]=$obj;
$proto7["m_alias"] = "";
$obj = new SQLFieldListItem($proto7);

$proto0["m_fieldlist"][]=$obj;
$proto0["m_fromlist"] = array();
												$proto9=array();
$proto9["m_link"] = "SQLL_MAIN";
			$proto10=array();
$proto10["m_strName"] = "vat";
$proto10["m_srcTableName"] = "vat";
$proto10["m_columns"] = array();
$proto10["m_columns"][] = "id";
$proto10["m_columns"][] = "vat";
$obj = new SQLTable($proto10);

$proto9["m_table"] = $obj;
$proto9["m_sql"] = "vat";
$proto9["m_alias"] = "";
$proto9["m_srcTableName"] = "vat";
$proto11=array();
$proto11["m_sql"] = "";
$proto11["m_uniontype"] = "SQLL_UNKNOWN";
	$obj = new SQLNonParsed(array(
	"m_sql" => ""
));

$proto11["m_column"]=$obj;
$proto11["m_contained"] = array();
$proto11["m_strCase"] = "";
$proto11["m_havingmode"] = false;
$proto11["m_inBrackets"] = false;
$proto11["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto11);

$proto9["m_joinon"] = $obj;
$obj = new SQLFromListItem($proto9);

$proto0["m_fromlist"][]=$obj;
$proto0["m_groupby"] = array();
$proto0["m_orderby"] = array();
$proto0["m_srcTableName"]="vat";		
$obj = new SQLQuery($proto0);

	return $obj;
}
$queryData_vat = createSqlQuery_vat();


	
		
	
$tdatavat[".sqlquery"] = $queryData_vat;

$tableEvents["vat"] = new eventsBase;
$tdatavat[".hasEvents"] = false;

?>