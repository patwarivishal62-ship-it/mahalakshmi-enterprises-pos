<?php

/**
* getLookupMainTableSettings - tests whether the lookup link exists between the tables
*
*  returns array with ProjectSettings class for main table if the link exists in project settings.
*  returns NULL otherwise
*/
function getLookupMainTableSettings($lookupTable, $mainTableShortName, $mainField, $desiredPage = "")
{
	global $lookupTableLinks;
	if(!isset($lookupTableLinks[$lookupTable]))
		return null;
	if(!isset($lookupTableLinks[$lookupTable][$mainTableShortName.".".$mainField]))
		return null;
	$arr = &$lookupTableLinks[$lookupTable][$mainTableShortName.".".$mainField];
	$effectivePage = $desiredPage;
	if(!isset($arr[$effectivePage]))
	{
		$effectivePage = PAGE_EDIT;
		if(!isset($arr[$effectivePage]))
		{
			if($desiredPage == "" && 0 < count($arr ?? array()))
			{
				$effectivePage = $arr[0];
			}
			else
				return null;
		}
	}
	return new ProjectSettings($arr[$effectivePage]["table"], $effectivePage);
}

/** 
* $lookupTableLinks array stores all lookup links between tables in the project
*/
function InitLookupLinks()
{
	global $lookupTableLinks;

	$lookupTableLinks = array();

	$lookupTableLinks["customers"]["dc.party_name"]["edit"] = array("table" => "dc", "field" => "party_name", "page" => "edit");
	$lookupTableLinks["customers"]["dc.party_address"]["edit"] = array("table" => "dc", "field" => "party_address", "page" => "edit");
	$lookupTableLinks["stock"]["dc.prod_1"]["edit"] = array("table" => "dc", "field" => "prod_1", "page" => "edit");
	$lookupTableLinks["stock"]["dc.prod_2"]["edit"] = array("table" => "dc", "field" => "prod_2", "page" => "edit");
	$lookupTableLinks["stock"]["dc.prod_3"]["edit"] = array("table" => "dc", "field" => "prod_3", "page" => "edit");
	$lookupTableLinks["stock"]["dc.prod_4"]["edit"] = array("table" => "dc", "field" => "prod_4", "page" => "edit");
	$lookupTableLinks["stock"]["dc.prod_5"]["edit"] = array("table" => "dc", "field" => "prod_5", "page" => "edit");
	$lookupTableLinks["stock"]["dc.prod_6"]["edit"] = array("table" => "dc", "field" => "prod_6", "page" => "edit");
	$lookupTableLinks["stock"]["dc.prod_7"]["edit"] = array("table" => "dc", "field" => "prod_7", "page" => "edit");
	$lookupTableLinks["stock"]["dc.prod_8"]["edit"] = array("table" => "dc", "field" => "prod_8", "page" => "edit");
	$lookupTableLinks["stock"]["dc.prod_9"]["edit"] = array("table" => "dc", "field" => "prod_9", "page" => "edit");
	$lookupTableLinks["stock"]["dc.prod_10"]["edit"] = array("table" => "dc", "field" => "prod_10", "page" => "edit");
	$lookupTableLinks["units"]["dc.prod_1_utp"]["edit"] = array("table" => "dc", "field" => "prod_1_utp", "page" => "edit");
	$lookupTableLinks["units"]["dc.prod_2_utp"]["edit"] = array("table" => "dc", "field" => "prod_2_utp", "page" => "edit");
	$lookupTableLinks["units"]["dc.prod_3_utp"]["edit"] = array("table" => "dc", "field" => "prod_3_utp", "page" => "edit");
	$lookupTableLinks["units"]["dc.prod_4_utp"]["edit"] = array("table" => "dc", "field" => "prod_4_utp", "page" => "edit");
	$lookupTableLinks["units"]["dc.prod_5_utp"]["edit"] = array("table" => "dc", "field" => "prod_5_utp", "page" => "edit");
	$lookupTableLinks["units"]["dc.prod_6_utp"]["edit"] = array("table" => "dc", "field" => "prod_6_utp", "page" => "edit");
	$lookupTableLinks["units"]["dc.prod_7_utp"]["edit"] = array("table" => "dc", "field" => "prod_7_utp", "page" => "edit");
	$lookupTableLinks["units"]["dc.prod_8_utp"]["edit"] = array("table" => "dc", "field" => "prod_8_utp", "page" => "edit");
	$lookupTableLinks["units"]["dc.prod_9_utp"]["edit"] = array("table" => "dc", "field" => "prod_9_utp", "page" => "edit");
	$lookupTableLinks["units"]["dc.prod_10_utp"]["edit"] = array("table" => "dc", "field" => "prod_10_utp", "page" => "edit");
	$lookupTableLinks["customers"]["tax_invoice.party_name"]["edit"] = array("table" => "tax_invoice", "field" => "party_name", "page" => "edit");
	$lookupTableLinks["stock"]["tax_invoice.prod_1"]["edit"] = array("table" => "tax_invoice", "field" => "prod_1", "page" => "edit");
	$lookupTableLinks["stock"]["tax_invoice.prod_2"]["edit"] = array("table" => "tax_invoice", "field" => "prod_2", "page" => "edit");
	$lookupTableLinks["stock"]["tax_invoice.prod_3"]["edit"] = array("table" => "tax_invoice", "field" => "prod_3", "page" => "edit");
	$lookupTableLinks["stock"]["tax_invoice.prod_4"]["edit"] = array("table" => "tax_invoice", "field" => "prod_4", "page" => "edit");
	$lookupTableLinks["stock"]["tax_invoice.prod_5"]["edit"] = array("table" => "tax_invoice", "field" => "prod_5", "page" => "edit");
	$lookupTableLinks["stock"]["tax_invoice.prod_6"]["edit"] = array("table" => "tax_invoice", "field" => "prod_6", "page" => "edit");
	$lookupTableLinks["stock"]["tax_invoice.prod_7"]["edit"] = array("table" => "tax_invoice", "field" => "prod_7", "page" => "edit");
	$lookupTableLinks["stock"]["tax_invoice.prod_8"]["edit"] = array("table" => "tax_invoice", "field" => "prod_8", "page" => "edit");
	$lookupTableLinks["units"]["tax_invoice.prod_1_unit"]["edit"] = array("table" => "tax_invoice", "field" => "prod_1_unit", "page" => "edit");
	$lookupTableLinks["units"]["tax_invoice.prod_2_unit"]["edit"] = array("table" => "tax_invoice", "field" => "prod_2_unit", "page" => "edit");
	$lookupTableLinks["units"]["tax_invoice.prod_3_unit"]["edit"] = array("table" => "tax_invoice", "field" => "prod_3_unit", "page" => "edit");
	$lookupTableLinks["units"]["tax_invoice.prod_4_unit"]["edit"] = array("table" => "tax_invoice", "field" => "prod_4_unit", "page" => "edit");
	$lookupTableLinks["units"]["tax_invoice.prod_5_unit"]["edit"] = array("table" => "tax_invoice", "field" => "prod_5_unit", "page" => "edit");
	$lookupTableLinks["units"]["tax_invoice.prod_6_unit"]["edit"] = array("table" => "tax_invoice", "field" => "prod_6_unit", "page" => "edit");
	$lookupTableLinks["units"]["tax_invoice.prod_7_unit"]["edit"] = array("table" => "tax_invoice", "field" => "prod_7_unit", "page" => "edit");
	$lookupTableLinks["units"]["tax_invoice.prod_8_unit"]["edit"] = array("table" => "tax_invoice", "field" => "prod_8_unit", "page" => "edit");
	$lookupTableLinks["vat"]["tax_invoice.vat"]["edit"] = array("table" => "tax_invoice", "field" => "vat", "page" => "edit");
}

?>