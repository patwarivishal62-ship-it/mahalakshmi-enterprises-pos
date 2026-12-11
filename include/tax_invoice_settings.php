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
$placeHolderstax_invoice = array();

if(mlang_getcurrentlang()=="English")
{
	$fieldLabelstax_invoice["English"] = array();
	$fieldToolTipstax_invoice["English"] = array();
	$placeHolderstax_invoice["English"] = array();
	$pageTitlestax_invoice["English"] = array();
	$fieldLabelstax_invoice["English"]["id"] = "Id";
	$fieldToolTipstax_invoice["English"]["id"] = "";
	$placeHolderstax_invoice["English"]["id"] = "";
	$fieldLabelstax_invoice["English"]["party_name"] = "Party Name";
	$fieldToolTipstax_invoice["English"]["party_name"] = "";
	$placeHolderstax_invoice["English"]["party_name"] = "";
	$fieldLabelstax_invoice["English"]["invoice_no"] = "Invoice No";
	$fieldToolTipstax_invoice["English"]["invoice_no"] = "";
	$placeHolderstax_invoice["English"]["invoice_no"] = "";
	$fieldLabelstax_invoice["English"]["invoice_date"] = "Invoice Date";
	$fieldToolTipstax_invoice["English"]["invoice_date"] = "";
	$placeHolderstax_invoice["English"]["invoice_date"] = "";
	$fieldLabelstax_invoice["English"]["dc_no"] = "Dc No";
	$fieldToolTipstax_invoice["English"]["dc_no"] = "";
	$placeHolderstax_invoice["English"]["dc_no"] = "";
	$fieldLabelstax_invoice["English"]["order_no"] = "Order No";
	$fieldToolTipstax_invoice["English"]["order_no"] = "";
	$placeHolderstax_invoice["English"]["order_no"] = "";
	$fieldLabelstax_invoice["English"]["order_date"] = "Order Date";
	$fieldToolTipstax_invoice["English"]["order_date"] = "";
	$placeHolderstax_invoice["English"]["order_date"] = "";
	$fieldLabelstax_invoice["English"]["shipping"] = "Shipping Address";
	$fieldToolTipstax_invoice["English"]["shipping"] = "";
	$placeHolderstax_invoice["English"]["shipping"] = "";
	$fieldLabelstax_invoice["English"]["prod_1"] = "Prod 1";
	$fieldToolTipstax_invoice["English"]["prod_1"] = "";
	$placeHolderstax_invoice["English"]["prod_1"] = "";
	$fieldLabelstax_invoice["English"]["prod_2"] = "Prod 2";
	$fieldToolTipstax_invoice["English"]["prod_2"] = "";
	$placeHolderstax_invoice["English"]["prod_2"] = "";
	$fieldLabelstax_invoice["English"]["prod_3"] = "Prod 3";
	$fieldToolTipstax_invoice["English"]["prod_3"] = "";
	$placeHolderstax_invoice["English"]["prod_3"] = "";
	$fieldLabelstax_invoice["English"]["prod_4"] = "Prod 4";
	$fieldToolTipstax_invoice["English"]["prod_4"] = "";
	$placeHolderstax_invoice["English"]["prod_4"] = "";
	$fieldLabelstax_invoice["English"]["prod_5"] = "Prod 5";
	$fieldToolTipstax_invoice["English"]["prod_5"] = "";
	$placeHolderstax_invoice["English"]["prod_5"] = "";
	$fieldLabelstax_invoice["English"]["prod_6"] = "Prod 6";
	$fieldToolTipstax_invoice["English"]["prod_6"] = "";
	$placeHolderstax_invoice["English"]["prod_6"] = "";
	$fieldLabelstax_invoice["English"]["prod_7"] = "Prod 7";
	$fieldToolTipstax_invoice["English"]["prod_7"] = "";
	$placeHolderstax_invoice["English"]["prod_7"] = "";
	$fieldLabelstax_invoice["English"]["prod_8"] = "Prod 8";
	$fieldToolTipstax_invoice["English"]["prod_8"] = "";
	$placeHolderstax_invoice["English"]["prod_8"] = "";
	$fieldLabelstax_invoice["English"]["prod_1_qty"] = "Prod 1 Qty";
	$fieldToolTipstax_invoice["English"]["prod_1_qty"] = "";
	$placeHolderstax_invoice["English"]["prod_1_qty"] = "";
	$fieldLabelstax_invoice["English"]["prod_2_qty"] = "Prod 2 Qty";
	$fieldToolTipstax_invoice["English"]["prod_2_qty"] = "";
	$placeHolderstax_invoice["English"]["prod_2_qty"] = "";
	$fieldLabelstax_invoice["English"]["prod_3_qty"] = "Prod 3 Qty";
	$fieldToolTipstax_invoice["English"]["prod_3_qty"] = "";
	$placeHolderstax_invoice["English"]["prod_3_qty"] = "";
	$fieldLabelstax_invoice["English"]["prod_4_qty"] = "Prod 4 Qty";
	$fieldToolTipstax_invoice["English"]["prod_4_qty"] = "";
	$placeHolderstax_invoice["English"]["prod_4_qty"] = "";
	$fieldLabelstax_invoice["English"]["prod_5_qty"] = "Prod 5 Qty";
	$fieldToolTipstax_invoice["English"]["prod_5_qty"] = "";
	$placeHolderstax_invoice["English"]["prod_5_qty"] = "";
	$fieldLabelstax_invoice["English"]["prod_6_qty"] = "Prod 6 Qty";
	$fieldToolTipstax_invoice["English"]["prod_6_qty"] = "";
	$placeHolderstax_invoice["English"]["prod_6_qty"] = "";
	$fieldLabelstax_invoice["English"]["prod_7_qty"] = "Prod 7 Qty";
	$fieldToolTipstax_invoice["English"]["prod_7_qty"] = "";
	$placeHolderstax_invoice["English"]["prod_7_qty"] = "";
	$fieldLabelstax_invoice["English"]["prod_8_qty"] = "Prod 8 Qty";
	$fieldToolTipstax_invoice["English"]["prod_8_qty"] = "";
	$placeHolderstax_invoice["English"]["prod_8_qty"] = "";
	$fieldLabelstax_invoice["English"]["prod_1_unit"] = "Prod 1 Unit";
	$fieldToolTipstax_invoice["English"]["prod_1_unit"] = "";
	$placeHolderstax_invoice["English"]["prod_1_unit"] = "";
	$fieldLabelstax_invoice["English"]["prod_2_unit"] = "Prod 2 Unit";
	$fieldToolTipstax_invoice["English"]["prod_2_unit"] = "";
	$placeHolderstax_invoice["English"]["prod_2_unit"] = "";
	$fieldLabelstax_invoice["English"]["prod_3_unit"] = "Prod 3 Unit";
	$fieldToolTipstax_invoice["English"]["prod_3_unit"] = "";
	$placeHolderstax_invoice["English"]["prod_3_unit"] = "";
	$fieldLabelstax_invoice["English"]["prod_4_unit"] = "Prod 4 Unit";
	$fieldToolTipstax_invoice["English"]["prod_4_unit"] = "";
	$placeHolderstax_invoice["English"]["prod_4_unit"] = "";
	$fieldLabelstax_invoice["English"]["prod_5_unit"] = "Prod 5 Unit";
	$fieldToolTipstax_invoice["English"]["prod_5_unit"] = "";
	$placeHolderstax_invoice["English"]["prod_5_unit"] = "";
	$fieldLabelstax_invoice["English"]["prod_6_unit"] = "Prod 6 Unit";
	$fieldToolTipstax_invoice["English"]["prod_6_unit"] = "";
	$placeHolderstax_invoice["English"]["prod_6_unit"] = "";
	$fieldLabelstax_invoice["English"]["prod_7_unit"] = "Prod 7 Unit";
	$fieldToolTipstax_invoice["English"]["prod_7_unit"] = "";
	$placeHolderstax_invoice["English"]["prod_7_unit"] = "";
	$fieldLabelstax_invoice["English"]["prod_8_unit"] = "Prod 8 Unit";
	$fieldToolTipstax_invoice["English"]["prod_8_unit"] = "";
	$placeHolderstax_invoice["English"]["prod_8_unit"] = "";
	$fieldLabelstax_invoice["English"]["prod_1_rate"] = "Prod 1 Rate";
	$fieldToolTipstax_invoice["English"]["prod_1_rate"] = "";
	$placeHolderstax_invoice["English"]["prod_1_rate"] = "";
	$fieldLabelstax_invoice["English"]["prod_2_rate"] = "Prod 2 Rate";
	$fieldToolTipstax_invoice["English"]["prod_2_rate"] = "";
	$placeHolderstax_invoice["English"]["prod_2_rate"] = "";
	$fieldLabelstax_invoice["English"]["prod_3_rate"] = "Prod 3 Rate";
	$fieldToolTipstax_invoice["English"]["prod_3_rate"] = "";
	$placeHolderstax_invoice["English"]["prod_3_rate"] = "";
	$fieldLabelstax_invoice["English"]["prod_4_rate"] = "Prod 4 Rate";
	$fieldToolTipstax_invoice["English"]["prod_4_rate"] = "";
	$placeHolderstax_invoice["English"]["prod_4_rate"] = "";
	$fieldLabelstax_invoice["English"]["prod_5_rate"] = "Prod 5 Rate";
	$fieldToolTipstax_invoice["English"]["prod_5_rate"] = "";
	$placeHolderstax_invoice["English"]["prod_5_rate"] = "";
	$fieldLabelstax_invoice["English"]["prod_6_rate"] = "Prod 6 Rate";
	$fieldToolTipstax_invoice["English"]["prod_6_rate"] = "";
	$placeHolderstax_invoice["English"]["prod_6_rate"] = "";
	$fieldLabelstax_invoice["English"]["prod_7_rate"] = "Prod 7 Rate";
	$fieldToolTipstax_invoice["English"]["prod_7_rate"] = "";
	$placeHolderstax_invoice["English"]["prod_7_rate"] = "";
	$fieldLabelstax_invoice["English"]["prod_8_rate"] = "Prod 8 Rate";
	$fieldToolTipstax_invoice["English"]["prod_8_rate"] = "";
	$placeHolderstax_invoice["English"]["prod_8_rate"] = "";
	$fieldLabelstax_invoice["English"]["prod_1_total"] = "Prod 1 Total";
	$fieldToolTipstax_invoice["English"]["prod_1_total"] = "";
	$placeHolderstax_invoice["English"]["prod_1_total"] = "";
	$fieldLabelstax_invoice["English"]["prod_2_total"] = "Prod 2 Total";
	$fieldToolTipstax_invoice["English"]["prod_2_total"] = "";
	$placeHolderstax_invoice["English"]["prod_2_total"] = "";
	$fieldLabelstax_invoice["English"]["prod_3_total"] = "Prod 3 Total";
	$fieldToolTipstax_invoice["English"]["prod_3_total"] = "";
	$placeHolderstax_invoice["English"]["prod_3_total"] = "";
	$fieldLabelstax_invoice["English"]["prod_4_total"] = "Prod 4 Total";
	$fieldToolTipstax_invoice["English"]["prod_4_total"] = "";
	$placeHolderstax_invoice["English"]["prod_4_total"] = "";
	$fieldLabelstax_invoice["English"]["prod_5_total"] = "Prod 5 Total";
	$fieldToolTipstax_invoice["English"]["prod_5_total"] = "";
	$placeHolderstax_invoice["English"]["prod_5_total"] = "";
	$fieldLabelstax_invoice["English"]["prod_6_total"] = "Prod 6 Total";
	$fieldToolTipstax_invoice["English"]["prod_6_total"] = "";
	$placeHolderstax_invoice["English"]["prod_6_total"] = "";
	$fieldLabelstax_invoice["English"]["prod_7_total"] = "Prod 7 Total";
	$fieldToolTipstax_invoice["English"]["prod_7_total"] = "";
	$placeHolderstax_invoice["English"]["prod_7_total"] = "";
	$fieldLabelstax_invoice["English"]["prod_8_total"] = "Prod 8 Total";
	$fieldToolTipstax_invoice["English"]["prod_8_total"] = "";
	$placeHolderstax_invoice["English"]["prod_8_total"] = "";
	$fieldLabelstax_invoice["English"]["total"] = "Total";
	$fieldToolTipstax_invoice["English"]["total"] = "";
	$placeHolderstax_invoice["English"]["total"] = "";
	$fieldLabelstax_invoice["English"]["vat"] = "Vat";
	$fieldToolTipstax_invoice["English"]["vat"] = "";
	$placeHolderstax_invoice["English"]["vat"] = "";
	$fieldLabelstax_invoice["English"]["grand_total"] = "Grand Total";
	$fieldToolTipstax_invoice["English"]["grand_total"] = "";
	$placeHolderstax_invoice["English"]["grand_total"] = "";
	$fieldLabelstax_invoice["English"]["rupees_in_words"] = "Rupees In Words";
	$fieldToolTipstax_invoice["English"]["rupees_in_words"] = "";
	$placeHolderstax_invoice["English"]["rupees_in_words"] = "";
	$fieldLabelstax_invoice["English"]["dc_date"] = "Dc Date";
	$fieldToolTipstax_invoice["English"]["dc_date"] = "";
	$placeHolderstax_invoice["English"]["dc_date"] = "";
	$fieldLabelstax_invoice["English"]["vat_amt"] = "Vat Amt";
	$fieldToolTipstax_invoice["English"]["vat_amt"] = "";
	$placeHolderstax_invoice["English"]["vat_amt"] = "";
	$fieldLabelstax_invoice["English"]["invoice_type"] = "Invoice Type";
	$fieldToolTipstax_invoice["English"]["invoice_type"] = "";
	$placeHolderstax_invoice["English"]["invoice_type"] = "";
	$fieldLabelstax_invoice["English"]["party_address"] = "Party Address";
	$fieldToolTipstax_invoice["English"]["party_address"] = "";
	$placeHolderstax_invoice["English"]["party_address"] = "";
	$fieldLabelstax_invoice["English"]["tin_no"] = "Tin No";
	$fieldToolTipstax_invoice["English"]["tin_no"] = "";
	$placeHolderstax_invoice["English"]["tin_no"] = "";
	$fieldLabelstax_invoice["English"]["prod_1_cgst"] = "Prod 1 Cgst";
	$fieldToolTipstax_invoice["English"]["prod_1_cgst"] = "";
	$placeHolderstax_invoice["English"]["prod_1_cgst"] = "";
	$fieldLabelstax_invoice["English"]["prod_2_cgst"] = "Prod 2 Cgst";
	$fieldToolTipstax_invoice["English"]["prod_2_cgst"] = "";
	$placeHolderstax_invoice["English"]["prod_2_cgst"] = "";
	$fieldLabelstax_invoice["English"]["prod_3_cgst"] = "Prod 3 Cgst";
	$fieldToolTipstax_invoice["English"]["prod_3_cgst"] = "";
	$placeHolderstax_invoice["English"]["prod_3_cgst"] = "";
	$fieldLabelstax_invoice["English"]["prod_4_cgst"] = "Prod 4 Cgst";
	$fieldToolTipstax_invoice["English"]["prod_4_cgst"] = "";
	$placeHolderstax_invoice["English"]["prod_4_cgst"] = "";
	$fieldLabelstax_invoice["English"]["prod_5_cgst"] = "Prod 5 Cgst";
	$fieldToolTipstax_invoice["English"]["prod_5_cgst"] = "";
	$placeHolderstax_invoice["English"]["prod_5_cgst"] = "";
	$fieldLabelstax_invoice["English"]["prod_6_cgst"] = "Prod 6 Cgst";
	$fieldToolTipstax_invoice["English"]["prod_6_cgst"] = "";
	$placeHolderstax_invoice["English"]["prod_6_cgst"] = "";
	$fieldLabelstax_invoice["English"]["prod_7_cgst"] = "Prod 7 Cgst";
	$fieldToolTipstax_invoice["English"]["prod_7_cgst"] = "";
	$placeHolderstax_invoice["English"]["prod_7_cgst"] = "";
	$fieldLabelstax_invoice["English"]["prod_8_cgst"] = "Prod 8 Cgst";
	$fieldToolTipstax_invoice["English"]["prod_8_cgst"] = "";
	$placeHolderstax_invoice["English"]["prod_8_cgst"] = "";
	$fieldLabelstax_invoice["English"]["prod_1_sgst"] = "Prod 1 Sgst";
	$fieldToolTipstax_invoice["English"]["prod_1_sgst"] = "";
	$placeHolderstax_invoice["English"]["prod_1_sgst"] = "";
	$fieldLabelstax_invoice["English"]["prod_2_sgst"] = "Prod 2 Sgst";
	$fieldToolTipstax_invoice["English"]["prod_2_sgst"] = "";
	$placeHolderstax_invoice["English"]["prod_2_sgst"] = "";
	$fieldLabelstax_invoice["English"]["prod_3_sgst"] = "Prod 3 Sgst";
	$fieldToolTipstax_invoice["English"]["prod_3_sgst"] = "";
	$placeHolderstax_invoice["English"]["prod_3_sgst"] = "";
	$fieldLabelstax_invoice["English"]["prod_4_sgst"] = "Prod 4 Sgst";
	$fieldToolTipstax_invoice["English"]["prod_4_sgst"] = "";
	$placeHolderstax_invoice["English"]["prod_4_sgst"] = "";
	$fieldLabelstax_invoice["English"]["prod_5_sgst"] = "Prod 5 Sgst";
	$fieldToolTipstax_invoice["English"]["prod_5_sgst"] = "";
	$placeHolderstax_invoice["English"]["prod_5_sgst"] = "";
	$fieldLabelstax_invoice["English"]["prod_6_sgst"] = "Prod 6 Sgst";
	$fieldToolTipstax_invoice["English"]["prod_6_sgst"] = "";
	$placeHolderstax_invoice["English"]["prod_6_sgst"] = "";
	$fieldLabelstax_invoice["English"]["prod_7_sgst"] = "Prod 7 Sgst";
	$fieldToolTipstax_invoice["English"]["prod_7_sgst"] = "";
	$placeHolderstax_invoice["English"]["prod_7_sgst"] = "";
	$fieldLabelstax_invoice["English"]["prod_8_sgst"] = "Prod 8 Sgst";
	$fieldToolTipstax_invoice["English"]["prod_8_sgst"] = "";
	$placeHolderstax_invoice["English"]["prod_8_sgst"] = "";
	$fieldLabelstax_invoice["English"]["prod_1_igst"] = "Prod 1 Igst";
	$fieldToolTipstax_invoice["English"]["prod_1_igst"] = "";
	$placeHolderstax_invoice["English"]["prod_1_igst"] = "";
	$fieldLabelstax_invoice["English"]["prod_2_igst"] = "Prod 2 Igst";
	$fieldToolTipstax_invoice["English"]["prod_2_igst"] = "";
	$placeHolderstax_invoice["English"]["prod_2_igst"] = "";
	$fieldLabelstax_invoice["English"]["prod_3_igst"] = "Prod 3 Igst";
	$fieldToolTipstax_invoice["English"]["prod_3_igst"] = "";
	$placeHolderstax_invoice["English"]["prod_3_igst"] = "";
	$fieldLabelstax_invoice["English"]["prod_4_igst"] = "Prod 4 Igst";
	$fieldToolTipstax_invoice["English"]["prod_4_igst"] = "";
	$placeHolderstax_invoice["English"]["prod_4_igst"] = "";
	$fieldLabelstax_invoice["English"]["prod_5_igst"] = "Prod 5 Igst";
	$fieldToolTipstax_invoice["English"]["prod_5_igst"] = "";
	$placeHolderstax_invoice["English"]["prod_5_igst"] = "";
	$fieldLabelstax_invoice["English"]["prod_6_igst"] = "Prod 6 Igst";
	$fieldToolTipstax_invoice["English"]["prod_6_igst"] = "";
	$placeHolderstax_invoice["English"]["prod_6_igst"] = "";
	$fieldLabelstax_invoice["English"]["prod_7_igst"] = "Prod 7 Igst";
	$fieldToolTipstax_invoice["English"]["prod_7_igst"] = "";
	$placeHolderstax_invoice["English"]["prod_7_igst"] = "";
	$fieldLabelstax_invoice["English"]["prod_8_igst"] = "Prod 8 Igst";
	$fieldToolTipstax_invoice["English"]["prod_8_igst"] = "";
	$placeHolderstax_invoice["English"]["prod_8_igst"] = "";
	$fieldLabelstax_invoice["English"]["prod_1_hsn"] = "Prod 1 Hsn";
	$fieldToolTipstax_invoice["English"]["prod_1_hsn"] = "";
	$placeHolderstax_invoice["English"]["prod_1_hsn"] = "";
	$fieldLabelstax_invoice["English"]["prod_2_hsn"] = "Prod 2 Hsn";
	$fieldToolTipstax_invoice["English"]["prod_2_hsn"] = "";
	$placeHolderstax_invoice["English"]["prod_2_hsn"] = "";
	$fieldLabelstax_invoice["English"]["prod_3_hsn"] = "Prod 3 Hsn";
	$fieldToolTipstax_invoice["English"]["prod_3_hsn"] = "";
	$placeHolderstax_invoice["English"]["prod_3_hsn"] = "";
	$fieldLabelstax_invoice["English"]["prod_4_hsn"] = "Prod 4 Hsn";
	$fieldToolTipstax_invoice["English"]["prod_4_hsn"] = "";
	$placeHolderstax_invoice["English"]["prod_4_hsn"] = "";
	$fieldLabelstax_invoice["English"]["prod_5_hsn"] = "Prod 5 Hsn";
	$fieldToolTipstax_invoice["English"]["prod_5_hsn"] = "";
	$placeHolderstax_invoice["English"]["prod_5_hsn"] = "";
	$fieldLabelstax_invoice["English"]["prod_6_hsn"] = "Prod 6 Hsn";
	$fieldToolTipstax_invoice["English"]["prod_6_hsn"] = "";
	$placeHolderstax_invoice["English"]["prod_6_hsn"] = "";
	$fieldLabelstax_invoice["English"]["prod_7_hsn"] = "Prod 7 Hsn";
	$fieldToolTipstax_invoice["English"]["prod_7_hsn"] = "";
	$placeHolderstax_invoice["English"]["prod_7_hsn"] = "";
	$fieldLabelstax_invoice["English"]["prod_8_hsn"] = "Prod 8 Hsn";
	$fieldToolTipstax_invoice["English"]["prod_8_hsn"] = "";
	$placeHolderstax_invoice["English"]["prod_8_hsn"] = "";
	$fieldLabelstax_invoice["English"]["prod_1_cgst_amt"] = "Prod 1 Cgst Amt";
	$fieldToolTipstax_invoice["English"]["prod_1_cgst_amt"] = "";
	$placeHolderstax_invoice["English"]["prod_1_cgst_amt"] = "";
	$fieldLabelstax_invoice["English"]["prod_2_cgst_amt"] = "Prod 2 Cgst Amt";
	$fieldToolTipstax_invoice["English"]["prod_2_cgst_amt"] = "";
	$placeHolderstax_invoice["English"]["prod_2_cgst_amt"] = "";
	$fieldLabelstax_invoice["English"]["prod_3_cgst_amt"] = "Prod 3 Cgst Amt";
	$fieldToolTipstax_invoice["English"]["prod_3_cgst_amt"] = "";
	$placeHolderstax_invoice["English"]["prod_3_cgst_amt"] = "";
	$fieldLabelstax_invoice["English"]["prod_4_cgst_amt"] = "Prod 4 Cgst Amt";
	$fieldToolTipstax_invoice["English"]["prod_4_cgst_amt"] = "";
	$placeHolderstax_invoice["English"]["prod_4_cgst_amt"] = "";
	$fieldLabelstax_invoice["English"]["prod_5_cgst_amt"] = "Prod 5 Cgst Amt";
	$fieldToolTipstax_invoice["English"]["prod_5_cgst_amt"] = "";
	$placeHolderstax_invoice["English"]["prod_5_cgst_amt"] = "";
	$fieldLabelstax_invoice["English"]["prod_6_cgst_amt"] = "Prod 6 Cgst Amt";
	$fieldToolTipstax_invoice["English"]["prod_6_cgst_amt"] = "";
	$placeHolderstax_invoice["English"]["prod_6_cgst_amt"] = "";
	$fieldLabelstax_invoice["English"]["prod_7_cgst_amt"] = "Prod 7 Cgst Amt";
	$fieldToolTipstax_invoice["English"]["prod_7_cgst_amt"] = "";
	$placeHolderstax_invoice["English"]["prod_7_cgst_amt"] = "";
	$fieldLabelstax_invoice["English"]["prod_8_cgst_amt"] = "Prod 8 Cgst Amt";
	$fieldToolTipstax_invoice["English"]["prod_8_cgst_amt"] = "";
	$placeHolderstax_invoice["English"]["prod_8_cgst_amt"] = "";
	$fieldLabelstax_invoice["English"]["prod_1_sgst_amt"] = "Prod 1 Sgst Amt";
	$fieldToolTipstax_invoice["English"]["prod_1_sgst_amt"] = "";
	$placeHolderstax_invoice["English"]["prod_1_sgst_amt"] = "";
	$fieldLabelstax_invoice["English"]["prod_2_sgst_amt"] = "Prod 2 Sgst Amt";
	$fieldToolTipstax_invoice["English"]["prod_2_sgst_amt"] = "";
	$placeHolderstax_invoice["English"]["prod_2_sgst_amt"] = "";
	$fieldLabelstax_invoice["English"]["prod_3_sgst_amt"] = "Prod 3 Sgst Amt";
	$fieldToolTipstax_invoice["English"]["prod_3_sgst_amt"] = "";
	$placeHolderstax_invoice["English"]["prod_3_sgst_amt"] = "";
	$fieldLabelstax_invoice["English"]["prod_4_sgst_amt"] = "Prod 4 Sgst Amt";
	$fieldToolTipstax_invoice["English"]["prod_4_sgst_amt"] = "";
	$placeHolderstax_invoice["English"]["prod_4_sgst_amt"] = "";
	$fieldLabelstax_invoice["English"]["prod_5_sgst_amt"] = "Prod 5 Sgst Amt";
	$fieldToolTipstax_invoice["English"]["prod_5_sgst_amt"] = "";
	$placeHolderstax_invoice["English"]["prod_5_sgst_amt"] = "";
	$fieldLabelstax_invoice["English"]["prod_6_sgst_amt"] = "Prod 6 Sgst Amt";
	$fieldToolTipstax_invoice["English"]["prod_6_sgst_amt"] = "";
	$placeHolderstax_invoice["English"]["prod_6_sgst_amt"] = "";
	$fieldLabelstax_invoice["English"]["prod_7_sgst_amt"] = "Prod 7 Sgst Amt";
	$fieldToolTipstax_invoice["English"]["prod_7_sgst_amt"] = "";
	$placeHolderstax_invoice["English"]["prod_7_sgst_amt"] = "";
	$fieldLabelstax_invoice["English"]["prod_8_sgst_amt"] = "Prod 8 Sgst Amt";
	$fieldToolTipstax_invoice["English"]["prod_8_sgst_amt"] = "";
	$placeHolderstax_invoice["English"]["prod_8_sgst_amt"] = "";
	$fieldLabelstax_invoice["English"]["prod_1_igst_amt"] = "Prod 1 Igst Amt";
	$fieldToolTipstax_invoice["English"]["prod_1_igst_amt"] = "";
	$placeHolderstax_invoice["English"]["prod_1_igst_amt"] = "";
	$fieldLabelstax_invoice["English"]["prod_2_igst_amt"] = "Prod 2 Igst Amt";
	$fieldToolTipstax_invoice["English"]["prod_2_igst_amt"] = "";
	$placeHolderstax_invoice["English"]["prod_2_igst_amt"] = "";
	$fieldLabelstax_invoice["English"]["prod_3_igst_amt"] = "Prod 3 Igst Amt";
	$fieldToolTipstax_invoice["English"]["prod_3_igst_amt"] = "";
	$placeHolderstax_invoice["English"]["prod_3_igst_amt"] = "";
	$fieldLabelstax_invoice["English"]["prod_4_igst_amt"] = "Prod 4 Igst Amt";
	$fieldToolTipstax_invoice["English"]["prod_4_igst_amt"] = "";
	$placeHolderstax_invoice["English"]["prod_4_igst_amt"] = "";
	$fieldLabelstax_invoice["English"]["prod_5_igst_amt"] = "Prod 5 Igst Amt";
	$fieldToolTipstax_invoice["English"]["prod_5_igst_amt"] = "";
	$placeHolderstax_invoice["English"]["prod_5_igst_amt"] = "";
	$fieldLabelstax_invoice["English"]["prod_6_igst_amt"] = "Prod 6 Igst Amt";
	$fieldToolTipstax_invoice["English"]["prod_6_igst_amt"] = "";
	$placeHolderstax_invoice["English"]["prod_6_igst_amt"] = "";
	$fieldLabelstax_invoice["English"]["prod_7_igst_amt"] = "Prod 7 Igst Amt";
	$fieldToolTipstax_invoice["English"]["prod_7_igst_amt"] = "";
	$placeHolderstax_invoice["English"]["prod_7_igst_amt"] = "";
	$fieldLabelstax_invoice["English"]["prod_8_igst_amt"] = "Prod 8 Igst Amt";
	$fieldToolTipstax_invoice["English"]["prod_8_igst_amt"] = "";
	$placeHolderstax_invoice["English"]["prod_8_igst_amt"] = "";
	$fieldLabelstax_invoice["English"]["cgst_total"] = "Cgst Total";
	$fieldToolTipstax_invoice["English"]["cgst_total"] = "";
	$placeHolderstax_invoice["English"]["cgst_total"] = "";
	$fieldLabelstax_invoice["English"]["sgst_total"] = "Sgst Total";
	$fieldToolTipstax_invoice["English"]["sgst_total"] = "";
	$placeHolderstax_invoice["English"]["sgst_total"] = "";
	$fieldLabelstax_invoice["English"]["igst_total"] = "Igst Total";
	$fieldToolTipstax_invoice["English"]["igst_total"] = "";
	$placeHolderstax_invoice["English"]["igst_total"] = "";
	$fieldLabelstax_invoice["English"]["prod_1_gtotal"] = "Prod 1 Gtotal";
	$fieldToolTipstax_invoice["English"]["prod_1_gtotal"] = "";
	$placeHolderstax_invoice["English"]["prod_1_gtotal"] = "";
	$fieldLabelstax_invoice["English"]["prod_2_gtotal"] = "Prod 2 Gtotal";
	$fieldToolTipstax_invoice["English"]["prod_2_gtotal"] = "";
	$placeHolderstax_invoice["English"]["prod_2_gtotal"] = "";
	$fieldLabelstax_invoice["English"]["prod_3_gtotal"] = "Prod 3 Gtotal";
	$fieldToolTipstax_invoice["English"]["prod_3_gtotal"] = "";
	$placeHolderstax_invoice["English"]["prod_3_gtotal"] = "";
	$fieldLabelstax_invoice["English"]["prod_4_gtotal"] = "Prod 4 Gtotal";
	$fieldToolTipstax_invoice["English"]["prod_4_gtotal"] = "";
	$placeHolderstax_invoice["English"]["prod_4_gtotal"] = "";
	$fieldLabelstax_invoice["English"]["prod_5_gtotal"] = "Prod 5 Gtotal";
	$fieldToolTipstax_invoice["English"]["prod_5_gtotal"] = "";
	$placeHolderstax_invoice["English"]["prod_5_gtotal"] = "";
	$fieldLabelstax_invoice["English"]["prod_6_gtotal"] = "Prod 6 Gtotal";
	$fieldToolTipstax_invoice["English"]["prod_6_gtotal"] = "";
	$placeHolderstax_invoice["English"]["prod_6_gtotal"] = "";
	$fieldLabelstax_invoice["English"]["prod_7_gtotal"] = "Prod 7 Gtotal";
	$fieldToolTipstax_invoice["English"]["prod_7_gtotal"] = "";
	$placeHolderstax_invoice["English"]["prod_7_gtotal"] = "";
	$fieldLabelstax_invoice["English"]["prod_8_gtotal"] = "Prod 8 Gtotal";
	$fieldToolTipstax_invoice["English"]["prod_8_gtotal"] = "";
	$placeHolderstax_invoice["English"]["prod_8_gtotal"] = "";
	$fieldLabelstax_invoice["English"]["grand_grand_total"] = "Grand Total";
	$fieldToolTipstax_invoice["English"]["grand_grand_total"] = "";
	$placeHolderstax_invoice["English"]["grand_grand_total"] = "";
	$fieldLabelstax_invoice["English"]["total_gst"] = "Total Gst";
	$fieldToolTipstax_invoice["English"]["total_gst"] = "";
	$placeHolderstax_invoice["English"]["total_gst"] = "";
	$fieldLabelstax_invoice["English"]["transporter"] = "Transporter";
	$fieldToolTipstax_invoice["English"]["transporter"] = "";
	$placeHolderstax_invoice["English"]["transporter"] = "";
	$fieldLabelstax_invoice["English"]["vehicle_no"] = "Vehicle No";
	$fieldToolTipstax_invoice["English"]["vehicle_no"] = "";
	$placeHolderstax_invoice["English"]["vehicle_no"] = "";
	$fieldLabelstax_invoice["English"]["state_code"] = "State Code";
	$fieldToolTipstax_invoice["English"]["state_code"] = "";
	$placeHolderstax_invoice["English"]["state_code"] = "";
	if (count($fieldToolTipstax_invoice["English"] ?? array()))
		$tdatatax_invoice[".isUseToolTips"] = true;
}
if(mlang_getcurrentlang()=="")
{
	$fieldLabelstax_invoice[""] = array();
	$fieldToolTipstax_invoice[""] = array();
	$placeHolderstax_invoice[""] = array();
	$pageTitlestax_invoice[""] = array();
	$fieldLabelstax_invoice[""]["transporter"] = "Transporter";
	$fieldToolTipstax_invoice[""]["transporter"] = "";
	$placeHolderstax_invoice[""]["transporter"] = "";
	$fieldLabelstax_invoice[""]["vehicle_no"] = "Vehicle No";
	$fieldToolTipstax_invoice[""]["vehicle_no"] = "";
	$placeHolderstax_invoice[""]["vehicle_no"] = "";
	$fieldLabelstax_invoice[""]["state_code"] = "State Code";
	$fieldToolTipstax_invoice[""]["state_code"] = "";
	$placeHolderstax_invoice[""]["state_code"] = "";
	if (count($fieldToolTipstax_invoice[""] ?? array()))
		$tdatatax_invoice[".isUseToolTips"] = true;
}


	$tdatatax_invoice[".NCSearch"] = true;



$tdatatax_invoice[".shortTableName"] = "tax_invoice";
$tdatatax_invoice[".nSecOptions"] = 0;
$tdatatax_invoice[".recsPerRowPrint"] = 1;
$tdatatax_invoice[".mainTableOwnerID"] = "";
$tdatatax_invoice[".moveNext"] = 1;
$tdatatax_invoice[".entityType"] = 0;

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
$tdatatax_invoice[".afterEditAction"] = 1;
$tdatatax_invoice[".closePopupAfterEdit"] = 1;
$tdatatax_invoice[".afterEditActionDetTable"] = "";

$tdatatax_invoice[".add"] = true;
$tdatatax_invoice[".afterAddAction"] = 1;
$tdatatax_invoice[".closePopupAfterAdd"] = 1;
$tdatatax_invoice[".afterAddActionDetTable"] = "";

$tdatatax_invoice[".list"] = true;



$tdatatax_invoice[".reorderRecordsByHeader"] = true;



$tdatatax_invoice[".view"] = true;




$tdatatax_invoice[".delete"] = true;

$tdatatax_invoice[".showSimpleSearchOptions"] = false;

// Allow Show/Hide Fields in GRID
$tdatatax_invoice[".allowShowHideFields"] = false;
//

// Allow Fields Reordering in GRID
$tdatatax_invoice[".allowFieldsReordering"] = false;
//

// search Saving settings
$tdatatax_invoice[".searchSaving"] = false;
//

$tdatatax_invoice[".showSearchPanel"] = true;
		$tdatatax_invoice[".flexibleSearch"] = true;

$tdatatax_invoice[".isUseAjaxSuggest"] = true;

$tdatatax_invoice[".rowHighlite"] = true;





$tdatatax_invoice[".ajaxCodeSnippetAdded"] = false;

$tdatatax_invoice[".buttonsAdded"] = false;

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
		$tdatatax_invoice[".allSearchFields"][] = "shipping";

	$tdatatax_invoice[".allSearchFields"][] = "tin_no";
	$tdatatax_invoice[".allSearchFields"][] = "shipping";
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
$tdatatax_invoice[".googleLikeFields"][] = "shipping";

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
$tdatatax_invoice[".advSearchFields"][] = "shipping";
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



$tdatatax_invoice[".geocodingEnabled"] = false;





$tdatatax_invoice[".listGridLayout"] = 3;





// view page pdf

// print page pdf


$tdatatax_invoice[".pageSize"] = 20;

$tdatatax_invoice[".warnLeavingPages"] = true;



$tstrOrderBy = "";
if(strlen($tstrOrderBy) && strtolower(substr($tstrOrderBy,0,8))!="order by")
	$tstrOrderBy = "order by ".$tstrOrderBy;
$tdatatax_invoice[".strOrderBy"] = $tstrOrderBy;

$tdatatax_invoice[".orderindexes"] = array();

$tdatatax_invoice[".sqlHead"] = "SELECT id,  	party_name,  	party_address,  	invoice_no,  	invoice_date,  	dc_no,  	dc_date,  	order_no,  	order_date,  	tin_no,  	prod_1,  	prod_2,  	prod_3,  	prod_4,  	prod_5,  	prod_6,  	prod_7,  	prod_8,  	prod_1_qty,  	prod_2_qty,  	prod_3_qty,  	prod_4_qty,  	prod_5_qty,  	prod_6_qty,  	prod_7_qty,  	prod_8_qty,  	prod_1_unit,  	prod_2_unit,  	prod_3_unit,  	prod_4_unit,  	prod_5_unit,  	prod_6_unit,  	prod_7_unit,  	prod_8_unit,  	prod_1_rate,  	prod_2_rate,  	prod_3_rate,  	prod_4_rate,  	prod_5_rate,  	prod_6_rate,  	prod_7_rate,  	prod_8_rate,  	prod_1_total,  	prod_2_total,  	prod_3_total,  	prod_4_total,  	prod_5_total,  	prod_6_total,  	prod_7_total,  	prod_8_total,  	total,  	vat,  	vat_amt,  	grand_total,  	rupees_in_words,  	invoice_type,  	prod_1_cgst,  	prod_2_cgst,  	prod_3_cgst,  	prod_4_cgst,  	prod_5_cgst,  	prod_6_cgst,  	prod_7_cgst,  	prod_8_cgst,  	prod_1_sgst,  	prod_2_sgst,  	prod_3_sgst,  	prod_4_sgst,  	prod_5_sgst,  	prod_6_sgst,  	prod_7_sgst,  	prod_8_sgst,  	prod_1_igst,  	prod_2_igst,  	prod_3_igst,  	prod_4_igst,  	prod_5_igst,  	prod_6_igst,  	prod_7_igst,  	prod_8_igst,  	prod_1_hsn,  	prod_2_hsn,  	prod_3_hsn,  	prod_4_hsn,  	prod_5_hsn,  	prod_6_hsn,  	prod_7_hsn,  	prod_8_hsn,  	prod_1_cgst_amt,  	prod_2_cgst_amt,  	prod_3_cgst_amt,  	prod_4_cgst_amt,  	prod_5_cgst_amt,  	prod_6_cgst_amt,  	prod_7_cgst_amt,  	prod_8_cgst_amt,  	prod_1_sgst_amt,  	prod_2_sgst_amt,  	prod_3_sgst_amt,  	prod_4_sgst_amt,  	prod_5_sgst_amt,  	prod_6_sgst_amt,  	prod_7_sgst_amt,  	prod_8_sgst_amt,  	prod_1_igst_amt,  	prod_2_igst_amt,  	prod_3_igst_amt,  	prod_4_igst_amt,  	prod_5_igst_amt,  	prod_6_igst_amt,  	prod_7_igst_amt,  	prod_8_igst_amt,  	cgst_total,  	sgst_total,  	igst_total,  	prod_1_gtotal,  	prod_2_gtotal,  	prod_3_gtotal,  	prod_4_gtotal,  	prod_5_gtotal,  	prod_6_gtotal,  	prod_7_gtotal,  	prod_8_gtotal,  	grand_grand_total,  	total_gst,  	transporter,  	vehicle_no,  	state_code, shipping";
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
$tdatatax_invoice[".listFields"][] = "prod_3_igst";
$tdatatax_invoice[".listFields"][] = "prod_4_igst";
$tdatatax_invoice[".listFields"][] = "party_address";
$tdatatax_invoice[".listFields"][] = "prod_5_igst";
$tdatatax_invoice[".listFields"][] = "prod_6_igst";
$tdatatax_invoice[".listFields"][] = "prod_7_igst";
$tdatatax_invoice[".listFields"][] = "prod_8_igst";
$tdatatax_invoice[".listFields"][] = "prod_2_hsn";
$tdatatax_invoice[".listFields"][] = "prod_3_hsn";
$tdatatax_invoice[".listFields"][] = "tin_no";
$tdatatax_invoice[".listFields"][] = "prod_4_hsn";
$tdatatax_invoice[".listFields"][] = "prod_5_hsn";
$tdatatax_invoice[".listFields"][] = "prod_6_hsn";
$tdatatax_invoice[".listFields"][] = "prod_7_hsn";
$tdatatax_invoice[".listFields"][] = "prod_8_hsn";
$tdatatax_invoice[".listFields"][] = "prod_1_cgst_amt";
$tdatatax_invoice[".listFields"][] = "prod_1_hsn";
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
$tdatatax_invoice[".listFields"][] = "cgst_total";
$tdatatax_invoice[".listFields"][] = "sgst_total";
$tdatatax_invoice[".listFields"][] = "igst_total";
$tdatatax_invoice[".listFields"][] = "prod_1_gtotal";
$tdatatax_invoice[".listFields"][] = "prod_2_gtotal";
$tdatatax_invoice[".listFields"][] = "prod_3_gtotal";
$tdatatax_invoice[".listFields"][] = "prod_4_gtotal";
$tdatatax_invoice[".listFields"][] = "prod_5_gtotal";
$tdatatax_invoice[".listFields"][] = "prod_6_gtotal";
$tdatatax_invoice[".listFields"][] = "prod_1_sgst";
$tdatatax_invoice[".listFields"][] = "prod_7_gtotal";
$tdatatax_invoice[".listFields"][] = "prod_8_gtotal";
$tdatatax_invoice[".listFields"][] = "grand_grand_total";
$tdatatax_invoice[".listFields"][] = "total_gst";
$tdatatax_invoice[".listFields"][] = "transporter";
$tdatatax_invoice[".listFields"][] = "vehicle_no";
$tdatatax_invoice[".listFields"][] = "state_code";
$tdatatax_invoice[".listFields"][] = "prod_1_cgst";
$tdatatax_invoice[".listFields"][] = "prod_2_cgst";
$tdatatax_invoice[".listFields"][] = "prod_3_cgst";
$tdatatax_invoice[".listFields"][] = "prod_4_cgst";
$tdatatax_invoice[".listFields"][] = "prod_5_cgst";
$tdatatax_invoice[".listFields"][] = "prod_6_cgst";
$tdatatax_invoice[".listFields"][] = "prod_7_cgst";
$tdatatax_invoice[".listFields"][] = "prod_8_cgst";
$tdatatax_invoice[".listFields"][] = "prod_8_igst_amt";
$tdatatax_invoice[".listFields"][] = "prod_2_sgst";
$tdatatax_invoice[".listFields"][] = "prod_3_sgst";
$tdatatax_invoice[".listFields"][] = "prod_4_sgst";
$tdatatax_invoice[".listFields"][] = "prod_5_sgst";
$tdatatax_invoice[".listFields"][] = "prod_6_sgst";
$tdatatax_invoice[".listFields"][] = "prod_7_sgst";
$tdatatax_invoice[".listFields"][] = "prod_8_sgst";
$tdatatax_invoice[".listFields"][] = "prod_1_igst";
$tdatatax_invoice[".listFields"][] = "prod_2_igst";
$tdatatax_invoice[".listFields"][] = "id";
$tdatatax_invoice[".listFields"][] = "party_name";
$tdatatax_invoice[".listFields"][] = "invoice_no";
$tdatatax_invoice[".listFields"][] = "invoice_date";
$tdatatax_invoice[".listFields"][] = "dc_no";
$tdatatax_invoice[".listFields"][] = "dc_date";
$tdatatax_invoice[".listFields"][] = "order_no";
$tdatatax_invoice[".listFields"][] = "order_date";
$tdatatax_invoice[".listFields"][] = "shipping";

$tdatatax_invoice[".listFields"][] = "prod_1";
$tdatatax_invoice[".listFields"][] = "prod_1_qty";
$tdatatax_invoice[".listFields"][] = "prod_1_unit";
$tdatatax_invoice[".listFields"][] = "prod_1_rate";
$tdatatax_invoice[".listFields"][] = "prod_1_total";
$tdatatax_invoice[".listFields"][] = "prod_2";
$tdatatax_invoice[".listFields"][] = "prod_2_qty";
$tdatatax_invoice[".listFields"][] = "prod_2_unit";
$tdatatax_invoice[".listFields"][] = "prod_2_rate";
$tdatatax_invoice[".listFields"][] = "prod_2_total";
$tdatatax_invoice[".listFields"][] = "prod_3";
$tdatatax_invoice[".listFields"][] = "prod_3_qty";
$tdatatax_invoice[".listFields"][] = "prod_3_unit";
$tdatatax_invoice[".listFields"][] = "prod_3_rate";
$tdatatax_invoice[".listFields"][] = "prod_3_total";
$tdatatax_invoice[".listFields"][] = "prod_4";
$tdatatax_invoice[".listFields"][] = "prod_4_qty";
$tdatatax_invoice[".listFields"][] = "prod_4_unit";
$tdatatax_invoice[".listFields"][] = "prod_4_rate";
$tdatatax_invoice[".listFields"][] = "prod_4_total";
$tdatatax_invoice[".listFields"][] = "prod_5";
$tdatatax_invoice[".listFields"][] = "prod_5_qty";
$tdatatax_invoice[".listFields"][] = "prod_5_unit";
$tdatatax_invoice[".listFields"][] = "prod_5_rate";
$tdatatax_invoice[".listFields"][] = "prod_5_total";
$tdatatax_invoice[".listFields"][] = "prod_6";
$tdatatax_invoice[".listFields"][] = "prod_6_qty";
$tdatatax_invoice[".listFields"][] = "prod_6_unit";
$tdatatax_invoice[".listFields"][] = "prod_6_rate";
$tdatatax_invoice[".listFields"][] = "prod_6_total";
$tdatatax_invoice[".listFields"][] = "prod_7";
$tdatatax_invoice[".listFields"][] = "prod_7_qty";
$tdatatax_invoice[".listFields"][] = "prod_7_unit";
$tdatatax_invoice[".listFields"][] = "prod_7_rate";
$tdatatax_invoice[".listFields"][] = "prod_7_total";
$tdatatax_invoice[".listFields"][] = "prod_8";
$tdatatax_invoice[".listFields"][] = "prod_8_qty";
$tdatatax_invoice[".listFields"][] = "prod_8_unit";
$tdatatax_invoice[".listFields"][] = "prod_8_rate";
$tdatatax_invoice[".listFields"][] = "prod_8_total";
$tdatatax_invoice[".listFields"][] = "total";
$tdatatax_invoice[".listFields"][] = "invoice_type";
$tdatatax_invoice[".listFields"][] = "vat";
$tdatatax_invoice[".listFields"][] = "vat_amt";
$tdatatax_invoice[".listFields"][] = "grand_total";
$tdatatax_invoice[".listFields"][] = "rupees_in_words";

$tdatatax_invoice[".hideMobileList"] = array();


$tdatatax_invoice[".viewFields"] = array();
$tdatatax_invoice[".viewFields"][] = "party_address";
$tdatatax_invoice[".viewFields"][] = "tin_no";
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
$tdatatax_invoice[".viewFields"][] = "id";
$tdatatax_invoice[".viewFields"][] = "party_name";
$tdatatax_invoice[".viewFields"][] = "invoice_no";
$tdatatax_invoice[".viewFields"][] = "invoice_date";
$tdatatax_invoice[".viewFields"][] = "dc_no";
$tdatatax_invoice[".viewFields"][] = "dc_date";
$tdatatax_invoice[".viewFields"][] = "order_no";
$tdatatax_invoice[".viewFields"][] = "order_date";
$tdatatax_invoice[".viewFields"][] = "shipping";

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

$tdatatax_invoice[".addFields"] = array();
$tdatatax_invoice[".addFields"][] = "party_name";
$tdatatax_invoice[".addFields"][] = "party_address";
$tdatatax_invoice[".addFields"][] = "invoice_no";
$tdatatax_invoice[".addFields"][] = "invoice_date";
$tdatatax_invoice[".addFields"][] = "dc_no";
$tdatatax_invoice[".addFields"][] = "dc_date";
$tdatatax_invoice[".addFields"][] = "order_no";
$tdatatax_invoice[".addFields"][] = "order_date";
$tdatatax_invoice[".addFields"][] = "shipping";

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

$tdatatax_invoice[".masterListFields"] = array();
$tdatatax_invoice[".masterListFields"][] = "id";
$tdatatax_invoice[".masterListFields"][] = "party_name";
$tdatatax_invoice[".masterListFields"][] = "party_address";
$tdatatax_invoice[".masterListFields"][] = "invoice_no";
$tdatatax_invoice[".masterListFields"][] = "invoice_date";
$tdatatax_invoice[".masterListFields"][] = "dc_no";
$tdatatax_invoice[".masterListFields"][] = "dc_date";
$tdatatax_invoice[".masterListFields"][] = "order_no";
$tdatatax_invoice[".masterListFields"][] = "order_date";
$tdatatax_invoice[".masterListFields"][] = "shipping";

$tdatatax_invoice[".masterListFields"][] = "tin_no";
$tdatatax_invoice[".masterListFields"][] = "prod_1";
$tdatatax_invoice[".masterListFields"][] = "prod_2";
$tdatatax_invoice[".masterListFields"][] = "prod_3";
$tdatatax_invoice[".masterListFields"][] = "prod_4";
$tdatatax_invoice[".masterListFields"][] = "prod_5";
$tdatatax_invoice[".masterListFields"][] = "prod_6";
$tdatatax_invoice[".masterListFields"][] = "prod_7";
$tdatatax_invoice[".masterListFields"][] = "prod_8";
$tdatatax_invoice[".masterListFields"][] = "prod_1_qty";
$tdatatax_invoice[".masterListFields"][] = "prod_2_qty";
$tdatatax_invoice[".masterListFields"][] = "prod_3_qty";
$tdatatax_invoice[".masterListFields"][] = "prod_4_qty";
$tdatatax_invoice[".masterListFields"][] = "prod_5_qty";
$tdatatax_invoice[".masterListFields"][] = "prod_6_qty";
$tdatatax_invoice[".masterListFields"][] = "prod_7_qty";
$tdatatax_invoice[".masterListFields"][] = "prod_8_qty";
$tdatatax_invoice[".masterListFields"][] = "prod_1_unit";
$tdatatax_invoice[".masterListFields"][] = "prod_2_unit";
$tdatatax_invoice[".masterListFields"][] = "prod_3_unit";
$tdatatax_invoice[".masterListFields"][] = "prod_4_unit";
$tdatatax_invoice[".masterListFields"][] = "prod_5_unit";
$tdatatax_invoice[".masterListFields"][] = "prod_6_unit";
$tdatatax_invoice[".masterListFields"][] = "prod_7_unit";
$tdatatax_invoice[".masterListFields"][] = "prod_8_unit";
$tdatatax_invoice[".masterListFields"][] = "prod_1_rate";
$tdatatax_invoice[".masterListFields"][] = "prod_2_rate";
$tdatatax_invoice[".masterListFields"][] = "prod_3_rate";
$tdatatax_invoice[".masterListFields"][] = "prod_4_rate";
$tdatatax_invoice[".masterListFields"][] = "prod_5_rate";
$tdatatax_invoice[".masterListFields"][] = "prod_6_rate";
$tdatatax_invoice[".masterListFields"][] = "prod_7_rate";
$tdatatax_invoice[".masterListFields"][] = "prod_8_rate";
$tdatatax_invoice[".masterListFields"][] = "prod_1_total";
$tdatatax_invoice[".masterListFields"][] = "prod_2_total";
$tdatatax_invoice[".masterListFields"][] = "prod_3_total";
$tdatatax_invoice[".masterListFields"][] = "prod_4_total";
$tdatatax_invoice[".masterListFields"][] = "prod_5_total";
$tdatatax_invoice[".masterListFields"][] = "prod_6_total";
$tdatatax_invoice[".masterListFields"][] = "prod_7_total";
$tdatatax_invoice[".masterListFields"][] = "prod_8_total";
$tdatatax_invoice[".masterListFields"][] = "total";
$tdatatax_invoice[".masterListFields"][] = "vat";
$tdatatax_invoice[".masterListFields"][] = "vat_amt";
$tdatatax_invoice[".masterListFields"][] = "grand_total";
$tdatatax_invoice[".masterListFields"][] = "rupees_in_words";
$tdatatax_invoice[".masterListFields"][] = "invoice_type";
$tdatatax_invoice[".masterListFields"][] = "prod_1_cgst";
$tdatatax_invoice[".masterListFields"][] = "prod_2_cgst";
$tdatatax_invoice[".masterListFields"][] = "prod_3_cgst";
$tdatatax_invoice[".masterListFields"][] = "prod_4_cgst";
$tdatatax_invoice[".masterListFields"][] = "prod_5_cgst";
$tdatatax_invoice[".masterListFields"][] = "prod_6_cgst";
$tdatatax_invoice[".masterListFields"][] = "prod_7_cgst";
$tdatatax_invoice[".masterListFields"][] = "prod_8_cgst";
$tdatatax_invoice[".masterListFields"][] = "prod_1_sgst";
$tdatatax_invoice[".masterListFields"][] = "prod_2_sgst";
$tdatatax_invoice[".masterListFields"][] = "prod_3_sgst";
$tdatatax_invoice[".masterListFields"][] = "prod_4_sgst";
$tdatatax_invoice[".masterListFields"][] = "prod_5_sgst";
$tdatatax_invoice[".masterListFields"][] = "prod_6_sgst";
$tdatatax_invoice[".masterListFields"][] = "prod_7_sgst";
$tdatatax_invoice[".masterListFields"][] = "prod_8_sgst";
$tdatatax_invoice[".masterListFields"][] = "prod_1_igst";
$tdatatax_invoice[".masterListFields"][] = "prod_2_igst";
$tdatatax_invoice[".masterListFields"][] = "prod_3_igst";
$tdatatax_invoice[".masterListFields"][] = "prod_4_igst";
$tdatatax_invoice[".masterListFields"][] = "prod_5_igst";
$tdatatax_invoice[".masterListFields"][] = "prod_6_igst";
$tdatatax_invoice[".masterListFields"][] = "prod_7_igst";
$tdatatax_invoice[".masterListFields"][] = "prod_8_igst";
$tdatatax_invoice[".masterListFields"][] = "prod_1_hsn";
$tdatatax_invoice[".masterListFields"][] = "prod_2_hsn";
$tdatatax_invoice[".masterListFields"][] = "prod_3_hsn";
$tdatatax_invoice[".masterListFields"][] = "prod_4_hsn";
$tdatatax_invoice[".masterListFields"][] = "prod_5_hsn";
$tdatatax_invoice[".masterListFields"][] = "prod_6_hsn";
$tdatatax_invoice[".masterListFields"][] = "prod_7_hsn";
$tdatatax_invoice[".masterListFields"][] = "prod_8_hsn";
$tdatatax_invoice[".masterListFields"][] = "prod_1_cgst_amt";
$tdatatax_invoice[".masterListFields"][] = "prod_2_cgst_amt";
$tdatatax_invoice[".masterListFields"][] = "prod_3_cgst_amt";
$tdatatax_invoice[".masterListFields"][] = "prod_4_cgst_amt";
$tdatatax_invoice[".masterListFields"][] = "prod_5_cgst_amt";
$tdatatax_invoice[".masterListFields"][] = "prod_6_cgst_amt";
$tdatatax_invoice[".masterListFields"][] = "prod_7_cgst_amt";
$tdatatax_invoice[".masterListFields"][] = "prod_8_cgst_amt";
$tdatatax_invoice[".masterListFields"][] = "prod_1_sgst_amt";
$tdatatax_invoice[".masterListFields"][] = "prod_2_sgst_amt";
$tdatatax_invoice[".masterListFields"][] = "prod_3_sgst_amt";
$tdatatax_invoice[".masterListFields"][] = "prod_4_sgst_amt";
$tdatatax_invoice[".masterListFields"][] = "prod_5_sgst_amt";
$tdatatax_invoice[".masterListFields"][] = "prod_6_sgst_amt";
$tdatatax_invoice[".masterListFields"][] = "prod_7_sgst_amt";
$tdatatax_invoice[".masterListFields"][] = "prod_8_sgst_amt";
$tdatatax_invoice[".masterListFields"][] = "prod_1_igst_amt";
$tdatatax_invoice[".masterListFields"][] = "prod_2_igst_amt";
$tdatatax_invoice[".masterListFields"][] = "prod_3_igst_amt";
$tdatatax_invoice[".masterListFields"][] = "prod_4_igst_amt";
$tdatatax_invoice[".masterListFields"][] = "prod_5_igst_amt";
$tdatatax_invoice[".masterListFields"][] = "prod_6_igst_amt";
$tdatatax_invoice[".masterListFields"][] = "prod_7_igst_amt";
$tdatatax_invoice[".masterListFields"][] = "prod_8_igst_amt";
$tdatatax_invoice[".masterListFields"][] = "cgst_total";
$tdatatax_invoice[".masterListFields"][] = "sgst_total";
$tdatatax_invoice[".masterListFields"][] = "igst_total";
$tdatatax_invoice[".masterListFields"][] = "prod_1_gtotal";
$tdatatax_invoice[".masterListFields"][] = "prod_2_gtotal";
$tdatatax_invoice[".masterListFields"][] = "prod_3_gtotal";
$tdatatax_invoice[".masterListFields"][] = "prod_4_gtotal";
$tdatatax_invoice[".masterListFields"][] = "prod_5_gtotal";
$tdatatax_invoice[".masterListFields"][] = "prod_6_gtotal";
$tdatatax_invoice[".masterListFields"][] = "prod_7_gtotal";
$tdatatax_invoice[".masterListFields"][] = "prod_8_gtotal";
$tdatatax_invoice[".masterListFields"][] = "grand_grand_total";
$tdatatax_invoice[".masterListFields"][] = "total_gst";
$tdatatax_invoice[".masterListFields"][] = "transporter";
$tdatatax_invoice[".masterListFields"][] = "vehicle_no";
$tdatatax_invoice[".masterListFields"][] = "state_code";

$tdatatax_invoice[".inlineAddFields"] = array();

$tdatatax_invoice[".editFields"] = array();
$tdatatax_invoice[".editFields"][] = "id";
$tdatatax_invoice[".editFields"][] = "party_address";
$tdatatax_invoice[".editFields"][] = "tin_no";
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
$tdatatax_invoice[".editFields"][] = "party_name";
$tdatatax_invoice[".editFields"][] = "invoice_no";
$tdatatax_invoice[".editFields"][] = "invoice_date";
$tdatatax_invoice[".editFields"][] = "dc_no";
$tdatatax_invoice[".editFields"][] = "dc_date";
$tdatatax_invoice[".editFields"][] = "order_no";
$tdatatax_invoice[".editFields"][] = "order_date";
$tdatatax_invoice[".editFields"][] = "shipping";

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

$tdatatax_invoice[".inlineEditFields"] = array();

$tdatatax_invoice[".updateSelectedFields"] = array();
$tdatatax_invoice[".updateSelectedFields"][] = "id";
$tdatatax_invoice[".updateSelectedFields"][] = "party_address";
$tdatatax_invoice[".updateSelectedFields"][] = "tin_no";
$tdatatax_invoice[".updateSelectedFields"][] = "prod_1_cgst";
$tdatatax_invoice[".updateSelectedFields"][] = "prod_2_cgst";
$tdatatax_invoice[".updateSelectedFields"][] = "prod_3_cgst";
$tdatatax_invoice[".updateSelectedFields"][] = "prod_4_cgst";
$tdatatax_invoice[".updateSelectedFields"][] = "prod_5_cgst";
$tdatatax_invoice[".updateSelectedFields"][] = "prod_6_cgst";
$tdatatax_invoice[".updateSelectedFields"][] = "prod_7_cgst";
$tdatatax_invoice[".updateSelectedFields"][] = "prod_8_cgst";
$tdatatax_invoice[".updateSelectedFields"][] = "prod_1_sgst";
$tdatatax_invoice[".updateSelectedFields"][] = "prod_2_sgst";
$tdatatax_invoice[".updateSelectedFields"][] = "prod_3_sgst";
$tdatatax_invoice[".updateSelectedFields"][] = "prod_4_sgst";
$tdatatax_invoice[".updateSelectedFields"][] = "prod_5_sgst";
$tdatatax_invoice[".updateSelectedFields"][] = "prod_6_sgst";
$tdatatax_invoice[".updateSelectedFields"][] = "prod_7_sgst";
$tdatatax_invoice[".updateSelectedFields"][] = "prod_8_sgst";
$tdatatax_invoice[".updateSelectedFields"][] = "prod_1_igst";
$tdatatax_invoice[".updateSelectedFields"][] = "prod_2_igst";
$tdatatax_invoice[".updateSelectedFields"][] = "prod_3_igst";
$tdatatax_invoice[".updateSelectedFields"][] = "prod_4_igst";
$tdatatax_invoice[".updateSelectedFields"][] = "prod_5_igst";
$tdatatax_invoice[".updateSelectedFields"][] = "prod_6_igst";
$tdatatax_invoice[".updateSelectedFields"][] = "prod_7_igst";
$tdatatax_invoice[".updateSelectedFields"][] = "prod_8_igst";
$tdatatax_invoice[".updateSelectedFields"][] = "prod_1_hsn";
$tdatatax_invoice[".updateSelectedFields"][] = "prod_2_hsn";
$tdatatax_invoice[".updateSelectedFields"][] = "prod_3_hsn";
$tdatatax_invoice[".updateSelectedFields"][] = "prod_4_hsn";
$tdatatax_invoice[".updateSelectedFields"][] = "prod_5_hsn";
$tdatatax_invoice[".updateSelectedFields"][] = "prod_6_hsn";
$tdatatax_invoice[".updateSelectedFields"][] = "prod_7_hsn";
$tdatatax_invoice[".updateSelectedFields"][] = "prod_8_hsn";
$tdatatax_invoice[".updateSelectedFields"][] = "prod_1_cgst_amt";
$tdatatax_invoice[".updateSelectedFields"][] = "prod_2_cgst_amt";
$tdatatax_invoice[".updateSelectedFields"][] = "prod_3_cgst_amt";
$tdatatax_invoice[".updateSelectedFields"][] = "prod_4_cgst_amt";
$tdatatax_invoice[".updateSelectedFields"][] = "prod_5_cgst_amt";
$tdatatax_invoice[".updateSelectedFields"][] = "prod_6_cgst_amt";
$tdatatax_invoice[".updateSelectedFields"][] = "prod_7_cgst_amt";
$tdatatax_invoice[".updateSelectedFields"][] = "prod_8_cgst_amt";
$tdatatax_invoice[".updateSelectedFields"][] = "prod_1_sgst_amt";
$tdatatax_invoice[".updateSelectedFields"][] = "prod_2_sgst_amt";
$tdatatax_invoice[".updateSelectedFields"][] = "prod_3_sgst_amt";
$tdatatax_invoice[".updateSelectedFields"][] = "prod_4_sgst_amt";
$tdatatax_invoice[".updateSelectedFields"][] = "prod_5_sgst_amt";
$tdatatax_invoice[".updateSelectedFields"][] = "prod_6_sgst_amt";
$tdatatax_invoice[".updateSelectedFields"][] = "prod_7_sgst_amt";
$tdatatax_invoice[".updateSelectedFields"][] = "prod_8_sgst_amt";
$tdatatax_invoice[".updateSelectedFields"][] = "prod_1_igst_amt";
$tdatatax_invoice[".updateSelectedFields"][] = "prod_2_igst_amt";
$tdatatax_invoice[".updateSelectedFields"][] = "prod_3_igst_amt";
$tdatatax_invoice[".updateSelectedFields"][] = "prod_4_igst_amt";
$tdatatax_invoice[".updateSelectedFields"][] = "prod_5_igst_amt";
$tdatatax_invoice[".updateSelectedFields"][] = "prod_6_igst_amt";
$tdatatax_invoice[".updateSelectedFields"][] = "prod_7_igst_amt";
$tdatatax_invoice[".updateSelectedFields"][] = "prod_8_igst_amt";
$tdatatax_invoice[".updateSelectedFields"][] = "cgst_total";
$tdatatax_invoice[".updateSelectedFields"][] = "sgst_total";
$tdatatax_invoice[".updateSelectedFields"][] = "igst_total";
$tdatatax_invoice[".updateSelectedFields"][] = "prod_1_gtotal";
$tdatatax_invoice[".updateSelectedFields"][] = "prod_2_gtotal";
$tdatatax_invoice[".updateSelectedFields"][] = "prod_3_gtotal";
$tdatatax_invoice[".updateSelectedFields"][] = "prod_4_gtotal";
$tdatatax_invoice[".updateSelectedFields"][] = "prod_5_gtotal";
$tdatatax_invoice[".updateSelectedFields"][] = "prod_6_gtotal";
$tdatatax_invoice[".updateSelectedFields"][] = "prod_7_gtotal";
$tdatatax_invoice[".updateSelectedFields"][] = "prod_8_gtotal";
$tdatatax_invoice[".updateSelectedFields"][] = "grand_grand_total";
$tdatatax_invoice[".updateSelectedFields"][] = "total_gst";
$tdatatax_invoice[".updateSelectedFields"][] = "transporter";
$tdatatax_invoice[".updateSelectedFields"][] = "vehicle_no";
$tdatatax_invoice[".updateSelectedFields"][] = "state_code";
$tdatatax_invoice[".updateSelectedFields"][] = "party_name";
$tdatatax_invoice[".updateSelectedFields"][] = "invoice_no";
$tdatatax_invoice[".updateSelectedFields"][] = "invoice_date";
$tdatatax_invoice[".updateSelectedFields"][] = "dc_no";
$tdatatax_invoice[".updateSelectedFields"][] = "dc_date";
$tdatatax_invoice[".updateSelectedFields"][] = "order_no";
$tdatatax_invoice[".updateSelectedFields"][] = "order_date";
$tdatatax_invoice[".updateSelectedFields"][] = "shipping";
$tdatatax_invoice[".updateSelectedFields"][] = "prod_1";
$tdatatax_invoice[".updateSelectedFields"][] = "prod_2";
$tdatatax_invoice[".updateSelectedFields"][] = "prod_3";
$tdatatax_invoice[".updateSelectedFields"][] = "prod_4";
$tdatatax_invoice[".updateSelectedFields"][] = "prod_5";
$tdatatax_invoice[".updateSelectedFields"][] = "prod_6";
$tdatatax_invoice[".updateSelectedFields"][] = "prod_7";
$tdatatax_invoice[".updateSelectedFields"][] = "prod_8";
$tdatatax_invoice[".updateSelectedFields"][] = "prod_1_qty";
$tdatatax_invoice[".updateSelectedFields"][] = "prod_2_qty";
$tdatatax_invoice[".updateSelectedFields"][] = "prod_3_qty";
$tdatatax_invoice[".updateSelectedFields"][] = "prod_4_qty";
$tdatatax_invoice[".updateSelectedFields"][] = "prod_5_qty";
$tdatatax_invoice[".updateSelectedFields"][] = "prod_6_qty";
$tdatatax_invoice[".updateSelectedFields"][] = "prod_7_qty";
$tdatatax_invoice[".updateSelectedFields"][] = "prod_8_qty";
$tdatatax_invoice[".updateSelectedFields"][] = "prod_1_unit";
$tdatatax_invoice[".updateSelectedFields"][] = "prod_2_unit";
$tdatatax_invoice[".updateSelectedFields"][] = "prod_3_unit";
$tdatatax_invoice[".updateSelectedFields"][] = "prod_4_unit";
$tdatatax_invoice[".updateSelectedFields"][] = "prod_5_unit";
$tdatatax_invoice[".updateSelectedFields"][] = "prod_6_unit";
$tdatatax_invoice[".updateSelectedFields"][] = "prod_7_unit";
$tdatatax_invoice[".updateSelectedFields"][] = "prod_8_unit";
$tdatatax_invoice[".updateSelectedFields"][] = "prod_1_rate";
$tdatatax_invoice[".updateSelectedFields"][] = "prod_2_rate";
$tdatatax_invoice[".updateSelectedFields"][] = "prod_3_rate";
$tdatatax_invoice[".updateSelectedFields"][] = "prod_4_rate";
$tdatatax_invoice[".updateSelectedFields"][] = "prod_5_rate";
$tdatatax_invoice[".updateSelectedFields"][] = "prod_6_rate";
$tdatatax_invoice[".updateSelectedFields"][] = "prod_7_rate";
$tdatatax_invoice[".updateSelectedFields"][] = "prod_8_rate";
$tdatatax_invoice[".updateSelectedFields"][] = "prod_1_total";
$tdatatax_invoice[".updateSelectedFields"][] = "prod_2_total";
$tdatatax_invoice[".updateSelectedFields"][] = "prod_3_total";
$tdatatax_invoice[".updateSelectedFields"][] = "prod_4_total";
$tdatatax_invoice[".updateSelectedFields"][] = "prod_5_total";
$tdatatax_invoice[".updateSelectedFields"][] = "prod_6_total";
$tdatatax_invoice[".updateSelectedFields"][] = "prod_7_total";
$tdatatax_invoice[".updateSelectedFields"][] = "prod_8_total";
$tdatatax_invoice[".updateSelectedFields"][] = "total";
$tdatatax_invoice[".updateSelectedFields"][] = "vat";
$tdatatax_invoice[".updateSelectedFields"][] = "vat_amt";
$tdatatax_invoice[".updateSelectedFields"][] = "grand_total";
$tdatatax_invoice[".updateSelectedFields"][] = "rupees_in_words";
$tdatatax_invoice[".updateSelectedFields"][] = "invoice_type";


$tdatatax_invoice[".exportFields"] = array();

$tdatatax_invoice[".importFields"] = array();

$tdatatax_invoice[".printFields"] = array();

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
		$edata["LCType"] = 2;

	
		
	$edata["LinkField"] = "customer_name";
	$edata["LinkFieldType"] = 0;
	$edata["DisplayField"] = "customer_name";

	
	$edata["LookupOrderBy"] = "";

	
	
	
	

	
	
	
// End Lookup Settings


	
	
	
			$edata["acceptFileTypes"] = ".+$";

		$edata["maxNumberOfFiles"] = 1;

	
	
	
	
	
	
		$edata["controlWidth"] = 232;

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

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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

		$edata["controlWidth"] = 98;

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

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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

		$edata["controlWidth"] = 107;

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

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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

		$edata["controlWidth"] = 132;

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

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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

		$edata["controlWidth"] = 112;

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
			$edata["EditParams"].= " maxlength=11";

		$edata["controlWidth"] = 112;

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




	$tdatatax_invoice["order_date"] = $fdata;
//shipping
	//Custom field settings
	$fdata = array();
	$fdata["Index"] = 83;
	$fdata["strName"] = "shipping";
	$fdata["GoodName"] = "shipping";
	$fdata["ownerTable"] = "tax_invoice";
	$fdata["Label"] = GetFieldLabel("tax_invoice","shipping");
	$fdata["FieldType"] = 400;

	
	
	
			
		$fdata["bListPage"] = true;

		$fdata["bAddPage"] = true;

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
		$fdata["strField"] = "shipping";

		$fdata["isSQLExpression"] = true;
	$fdata["FullName"] = "shipping";

	
	
				$fdata["FieldPermissions"] = true;

				$fdata["UploadFolder"] = "files";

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

		$edata["controlWidth"] = 112;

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

	$tdatatax_invoice["shipping"] = $fdata;

//shiping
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

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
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
		$edata["LCType"] = 1;

	
		
	$edata["LinkField"] = "products";
	$edata["LinkFieldType"] = 0;
	$edata["DisplayField"] = "products";

	
	$edata["LookupOrderBy"] = "";

	
	
	
	

	
	
	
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
		$edata["LCType"] = 1;

	
		
	$edata["LinkField"] = "products";
	$edata["LinkFieldType"] = 0;
	$edata["DisplayField"] = "products";

	
	$edata["LookupOrderBy"] = "";

	
	
	
	

	
	
	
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
		$edata["LCType"] = 1;

	
		
	$edata["LinkField"] = "products";
	$edata["LinkFieldType"] = 0;
	$edata["DisplayField"] = "products";

	
	$edata["LookupOrderBy"] = "";

	
	
	
	

	
	
	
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
		$edata["LCType"] = 1;

	
		
	$edata["LinkField"] = "products";
	$edata["LinkFieldType"] = 0;
	$edata["DisplayField"] = "products";

	
	$edata["LookupOrderBy"] = "";

	
	
	
	

	
	
	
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
		$edata["LCType"] = 1;

	
		
	$edata["LinkField"] = "products";
	$edata["LinkFieldType"] = 0;
	$edata["DisplayField"] = "products";

	
	$edata["LookupOrderBy"] = "";

	
	
	
	

	
	
	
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
		$edata["LCType"] = 1;

	
		
	$edata["LinkField"] = "products";
	$edata["LinkFieldType"] = 0;
	$edata["DisplayField"] = "products";

	
	$edata["LookupOrderBy"] = "";

	
	
	
	

	
	
	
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
		$edata["LCType"] = 1;

	
		
	$edata["LinkField"] = "products";
	$edata["LinkFieldType"] = 0;
	$edata["DisplayField"] = "products";

	
	$edata["LookupOrderBy"] = "";

	
	
	
	

	
	
	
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
		$edata["LCType"] = 1;

	
		
	$edata["LinkField"] = "products";
	$edata["LinkFieldType"] = 0;
	$edata["DisplayField"] = "products";

	
	$edata["LookupOrderBy"] = "";

	
	
	
	

	
	
	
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

		$edata["controlWidth"] = 98;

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

		$edata["controlWidth"] = 98;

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

		$edata["controlWidth"] = 98;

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

		$edata["controlWidth"] = 98;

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

		$edata["controlWidth"] = 98;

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

		$edata["controlWidth"] = 98;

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

		$edata["controlWidth"] = 98;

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

		$edata["controlWidth"] = 98;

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

	
	
	
	
	
	
		$edata["controlWidth"] = 98;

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

	
	
	
	
	
	
		$edata["controlWidth"] = 98;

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

	
	
	
	
	
	
		$edata["controlWidth"] = 98;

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

	
	
	
	
	
	
		$edata["controlWidth"] = 98;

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

	
	
	
	
	
	
		$edata["controlWidth"] = 98;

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

	
	
	
	
	
	
		$edata["controlWidth"] = 98;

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

	
	
	
	
	
	
		$edata["controlWidth"] = 98;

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

	
	
	
	
	
	
		$edata["controlWidth"] = 98;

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

	$vdata = array("ViewFormat" => "Number");

	
	
	
	
	
	
		$vdata["DecimalDigits"] = 2;

	
	
	
	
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
			$edata["EditParams"].= " maxlength=11";

		$edata["controlWidth"] = 102;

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

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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

	$edata = array("EditFormat" => "Lookup wizard");

	
	

// Begin Lookup settings
				$edata["LookupType"] = 2;
	$edata["LookupTable"] = "vat";
		$edata["autoCompleteFieldsOnEdit"] = 0;
	$edata["autoCompleteFields"] = array();
		$edata["LCType"] = 0;

	
		
	$edata["LinkField"] = "vat";
	$edata["LinkFieldType"] = 200;
	$edata["DisplayField"] = "vat";

	
	$edata["LookupOrderBy"] = "";

	
	
	
	

	
	
		$edata["SelectSize"] = 1;

// End Lookup Settings


	
	
	
			$edata["acceptFileTypes"] = ".+$";

		$edata["maxNumberOfFiles"] = 1;

	
	
	
	
	
	
		$edata["controlWidth"] = 119;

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
			$edata["EditParams"].= " maxlength=100";

		$edata["controlWidth"] = 322;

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

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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

	$edata = array("EditFormat" => "Lookup wizard");

	
	

// Begin Lookup settings
		$edata["LookupType"] = 0;
		$edata["autoCompleteFieldsOnEdit"] = 0;
	$edata["autoCompleteFields"] = array();
		$edata["LCType"] = 0;

	
	
		$edata["LookupValues"] = array();
	$edata["LookupValues"][] = "VAT";
	$edata["LookupValues"][] = "CST";

	
		$edata["SelectSize"] = 1;

// End Lookup Settings


	
	
	
			$edata["acceptFileTypes"] = ".+$";

		$edata["maxNumberOfFiles"] = 1;

	
	
	
	
	
	
		$edata["controlWidth"] = 122;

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

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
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

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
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

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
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

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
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

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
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

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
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

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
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

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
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

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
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

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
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

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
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

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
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

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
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

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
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

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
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

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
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

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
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

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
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

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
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

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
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

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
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

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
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

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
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

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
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

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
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

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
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

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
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

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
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

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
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

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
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

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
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

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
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

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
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

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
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

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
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

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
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

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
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

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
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

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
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

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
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

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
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

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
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

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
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

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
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

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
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

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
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

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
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

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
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

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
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

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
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

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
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

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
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

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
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

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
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

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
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

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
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

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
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

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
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

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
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

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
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

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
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

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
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

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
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

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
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

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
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

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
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

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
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

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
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

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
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

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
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

	
		$fdata["bEditPage"] = true;

	
		$fdata["bUpdateSelected"] = true;


		$fdata["bViewPage"] = true;

		$fdata["bAdvancedSearch"] = true;

	
	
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
		$fdata["defaultSearchOption"] = "Contains";

			// the default search options list
				$fdata["searchOptionsList"] = array("Contains", "Equals", "Starts with", "More than", "Less than", "Between", "Empty", NOT_EMPTY);
// the end of search options settings




	$tdatatax_invoice["state_code"] = $fdata;


$tables_data["tax_invoice"]=&$tdatatax_invoice;
$field_labels["tax_invoice"] = &$fieldLabelstax_invoice;
$fieldToolTips["tax_invoice"] = &$fieldToolTipstax_invoice;
$placeHolders["tax_invoice"] = &$placeHolderstax_invoice;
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
$proto0["m_strFieldList"] = "id,  	party_name,  	party_address,  	invoice_no,  	invoice_date,  	dc_no,  	dc_date,  	order_no,  	order_date, shipping,  	tin_no,  	prod_1,  	prod_2,  	prod_3,  	prod_4,  	prod_5,  	prod_6,  	prod_7,  	prod_8,  	prod_1_qty,  	prod_2_qty,  	prod_3_qty,  	prod_4_qty,  	prod_5_qty,  	prod_6_qty,  	prod_7_qty,  	prod_8_qty,  	prod_1_unit,  	prod_2_unit,  	prod_3_unit,  	prod_4_unit,  	prod_5_unit,  	prod_6_unit,  	prod_7_unit,  	prod_8_unit,  	prod_1_rate,  	prod_2_rate,  	prod_3_rate,  	prod_4_rate,  	prod_5_rate,  	prod_6_rate,  	prod_7_rate,  	prod_8_rate,  	prod_1_total,  	prod_2_total,  	prod_3_total,  	prod_4_total,  	prod_5_total,  	prod_6_total,  	prod_7_total,  	prod_8_total,  	total,  	vat,  	vat_amt,  	grand_total,  	rupees_in_words,  	invoice_type,  	prod_1_cgst,  	prod_2_cgst,  	prod_3_cgst,  	prod_4_cgst,  	prod_5_cgst,  	prod_6_cgst,  	prod_7_cgst,  	prod_8_cgst,  	prod_1_sgst,  	prod_2_sgst,  	prod_3_sgst,  	prod_4_sgst,  	prod_5_sgst,  	prod_6_sgst,  	prod_7_sgst,  	prod_8_sgst,  	prod_1_igst,  	prod_2_igst,  	prod_3_igst,  	prod_4_igst,  	prod_5_igst,  	prod_6_igst,  	prod_7_igst,  	prod_8_igst,  	prod_1_hsn,  	prod_2_hsn,  	prod_3_hsn,  	prod_4_hsn,  	prod_5_hsn,  	prod_6_hsn,  	prod_7_hsn,  	prod_8_hsn,  	prod_1_cgst_amt,  	prod_2_cgst_amt,  	prod_3_cgst_amt,  	prod_4_cgst_amt,  	prod_5_cgst_amt,  	prod_6_cgst_amt,  	prod_7_cgst_amt,  	prod_8_cgst_amt,  	prod_1_sgst_amt,  	prod_2_sgst_amt,  	prod_3_sgst_amt,  	prod_4_sgst_amt,  	prod_5_sgst_amt,  	prod_6_sgst_amt,  	prod_7_sgst_amt,  	prod_8_sgst_amt,  	prod_1_igst_amt,  	prod_2_igst_amt,  	prod_3_igst_amt,  	prod_4_igst_amt,  	prod_5_igst_amt,  	prod_6_igst_amt,  	prod_7_igst_amt,  	prod_8_igst_amt,  	cgst_total,  	sgst_total,  	igst_total,  	prod_1_gtotal,  	prod_2_gtotal,  	prod_3_gtotal,  	prod_4_gtotal,  	prod_5_gtotal,  	prod_6_gtotal,  	prod_7_gtotal,  	prod_8_gtotal,  	grand_grand_total,  	total_gst,  	transporter,  	vehicle_no,  	state_code";
$proto0["m_strFrom"] = "FROM tax_invoice";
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
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto6["m_sql"] = "id";
$proto6["m_srcTableName"] = "tax_invoice";
$proto6["m_expr"]=$obj;
$proto6["m_alias"] = "";
$obj = new SQLFieldListItem($proto6);

$proto0["m_fieldlist"][]=$obj;
						$proto8=array();
			$obj = new SQLField(array(
	"m_strName" => "party_name",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto8["m_sql"] = "party_name";
$proto8["m_srcTableName"] = "tax_invoice";
$proto8["m_expr"]=$obj;
$proto8["m_alias"] = "";
$obj = new SQLFieldListItem($proto8);

$proto0["m_fieldlist"][]=$obj;
						$proto10=array();
			$obj = new SQLField(array(
	"m_strName" => "party_address",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto10["m_sql"] = "party_address";
$proto10["m_srcTableName"] = "tax_invoice";
$proto10["m_expr"]=$obj;
$proto10["m_alias"] = "";
$obj = new SQLFieldListItem($proto10);



$proto0["m_fieldlist"][]=$obj;
						$proto10=array();
			$obj = new SQLField(array(
	"m_strName" => "shipping",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto10["m_sql"] = "shipping";
$proto10["m_srcTableName"] = "tax_invoice";
$proto10["m_expr"]=$obj;
$proto10["m_alias"] = "";
$obj = new SQLFieldListItem($proto10);




$proto0["m_fieldlist"][]=$obj;
						$proto12=array();
			$obj = new SQLField(array(
	"m_strName" => "invoice_no",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto12["m_sql"] = "invoice_no";
$proto12["m_srcTableName"] = "tax_invoice";
$proto12["m_expr"]=$obj;
$proto12["m_alias"] = "";
$obj = new SQLFieldListItem($proto12);

$proto0["m_fieldlist"][]=$obj;
						$proto14=array();
			$obj = new SQLField(array(
	"m_strName" => "invoice_date",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto14["m_sql"] = "invoice_date";
$proto14["m_srcTableName"] = "tax_invoice";
$proto14["m_expr"]=$obj;
$proto14["m_alias"] = "";
$obj = new SQLFieldListItem($proto14);

$proto0["m_fieldlist"][]=$obj;
						$proto16=array();
			$obj = new SQLField(array(
	"m_strName" => "dc_no",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto16["m_sql"] = "dc_no";
$proto16["m_srcTableName"] = "tax_invoice";
$proto16["m_expr"]=$obj;
$proto16["m_alias"] = "";
$obj = new SQLFieldListItem($proto16);

$proto0["m_fieldlist"][]=$obj;
						$proto18=array();
			$obj = new SQLField(array(
	"m_strName" => "dc_date",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto18["m_sql"] = "dc_date";
$proto18["m_srcTableName"] = "tax_invoice";
$proto18["m_expr"]=$obj;
$proto18["m_alias"] = "";
$obj = new SQLFieldListItem($proto18);

$proto0["m_fieldlist"][]=$obj;
						$proto20=array();
			$obj = new SQLField(array(
	"m_strName" => "order_no",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto20["m_sql"] = "order_no";
$proto20["m_srcTableName"] = "tax_invoice";
$proto20["m_expr"]=$obj;
$proto20["m_alias"] = "";
$obj = new SQLFieldListItem($proto20);

$proto0["m_fieldlist"][]=$obj;
						$proto22=array();
			$obj = new SQLField(array(
	"m_strName" => "order_date",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto22["m_sql"] = "order_date";
$proto22["m_srcTableName"] = "tax_invoice";
$proto22["m_expr"]=$obj;
$proto22["m_alias"] = "";
$obj = new SQLFieldListItem($proto22);

$proto0["m_fieldlist"][]=$obj;
						$proto24=array();
			$obj = new SQLField(array(
	"m_strName" => "tin_no",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto24["m_sql"] = "tin_no";
$proto24["m_srcTableName"] = "tax_invoice";
$proto24["m_expr"]=$obj;
$proto24["m_alias"] = "";
$obj = new SQLFieldListItem($proto24);

$proto0["m_fieldlist"][]=$obj;
						$proto26=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_1",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto26["m_sql"] = "prod_1";
$proto26["m_srcTableName"] = "tax_invoice";
$proto26["m_expr"]=$obj;
$proto26["m_alias"] = "";
$obj = new SQLFieldListItem($proto26);

$proto0["m_fieldlist"][]=$obj;
						$proto28=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_2",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto28["m_sql"] = "prod_2";
$proto28["m_srcTableName"] = "tax_invoice";
$proto28["m_expr"]=$obj;
$proto28["m_alias"] = "";
$obj = new SQLFieldListItem($proto28);

$proto0["m_fieldlist"][]=$obj;
						$proto30=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_3",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto30["m_sql"] = "prod_3";
$proto30["m_srcTableName"] = "tax_invoice";
$proto30["m_expr"]=$obj;
$proto30["m_alias"] = "";
$obj = new SQLFieldListItem($proto30);

$proto0["m_fieldlist"][]=$obj;
						$proto32=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_4",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto32["m_sql"] = "prod_4";
$proto32["m_srcTableName"] = "tax_invoice";
$proto32["m_expr"]=$obj;
$proto32["m_alias"] = "";
$obj = new SQLFieldListItem($proto32);

$proto0["m_fieldlist"][]=$obj;
						$proto34=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_5",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto34["m_sql"] = "prod_5";
$proto34["m_srcTableName"] = "tax_invoice";
$proto34["m_expr"]=$obj;
$proto34["m_alias"] = "";
$obj = new SQLFieldListItem($proto34);

$proto0["m_fieldlist"][]=$obj;
						$proto36=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_6",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto36["m_sql"] = "prod_6";
$proto36["m_srcTableName"] = "tax_invoice";
$proto36["m_expr"]=$obj;
$proto36["m_alias"] = "";
$obj = new SQLFieldListItem($proto36);

$proto0["m_fieldlist"][]=$obj;
						$proto38=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_7",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto38["m_sql"] = "prod_7";
$proto38["m_srcTableName"] = "tax_invoice";
$proto38["m_expr"]=$obj;
$proto38["m_alias"] = "";
$obj = new SQLFieldListItem($proto38);

$proto0["m_fieldlist"][]=$obj;
						$proto40=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_8",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto40["m_sql"] = "prod_8";
$proto40["m_srcTableName"] = "tax_invoice";
$proto40["m_expr"]=$obj;
$proto40["m_alias"] = "";
$obj = new SQLFieldListItem($proto40);

$proto0["m_fieldlist"][]=$obj;
						$proto42=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_1_qty",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto42["m_sql"] = "prod_1_qty";
$proto42["m_srcTableName"] = "tax_invoice";
$proto42["m_expr"]=$obj;
$proto42["m_alias"] = "";
$obj = new SQLFieldListItem($proto42);

$proto0["m_fieldlist"][]=$obj;
						$proto44=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_2_qty",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto44["m_sql"] = "prod_2_qty";
$proto44["m_srcTableName"] = "tax_invoice";
$proto44["m_expr"]=$obj;
$proto44["m_alias"] = "";
$obj = new SQLFieldListItem($proto44);

$proto0["m_fieldlist"][]=$obj;
						$proto46=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_3_qty",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto46["m_sql"] = "prod_3_qty";
$proto46["m_srcTableName"] = "tax_invoice";
$proto46["m_expr"]=$obj;
$proto46["m_alias"] = "";
$obj = new SQLFieldListItem($proto46);

$proto0["m_fieldlist"][]=$obj;
						$proto48=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_4_qty",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto48["m_sql"] = "prod_4_qty";
$proto48["m_srcTableName"] = "tax_invoice";
$proto48["m_expr"]=$obj;
$proto48["m_alias"] = "";
$obj = new SQLFieldListItem($proto48);

$proto0["m_fieldlist"][]=$obj;
						$proto50=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_5_qty",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto50["m_sql"] = "prod_5_qty";
$proto50["m_srcTableName"] = "tax_invoice";
$proto50["m_expr"]=$obj;
$proto50["m_alias"] = "";
$obj = new SQLFieldListItem($proto50);

$proto0["m_fieldlist"][]=$obj;
						$proto52=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_6_qty",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto52["m_sql"] = "prod_6_qty";
$proto52["m_srcTableName"] = "tax_invoice";
$proto52["m_expr"]=$obj;
$proto52["m_alias"] = "";
$obj = new SQLFieldListItem($proto52);

$proto0["m_fieldlist"][]=$obj;
						$proto54=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_7_qty",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto54["m_sql"] = "prod_7_qty";
$proto54["m_srcTableName"] = "tax_invoice";
$proto54["m_expr"]=$obj;
$proto54["m_alias"] = "";
$obj = new SQLFieldListItem($proto54);

$proto0["m_fieldlist"][]=$obj;
						$proto56=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_8_qty",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto56["m_sql"] = "prod_8_qty";
$proto56["m_srcTableName"] = "tax_invoice";
$proto56["m_expr"]=$obj;
$proto56["m_alias"] = "";
$obj = new SQLFieldListItem($proto56);

$proto0["m_fieldlist"][]=$obj;
						$proto58=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_1_unit",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto58["m_sql"] = "prod_1_unit";
$proto58["m_srcTableName"] = "tax_invoice";
$proto58["m_expr"]=$obj;
$proto58["m_alias"] = "";
$obj = new SQLFieldListItem($proto58);

$proto0["m_fieldlist"][]=$obj;
						$proto60=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_2_unit",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto60["m_sql"] = "prod_2_unit";
$proto60["m_srcTableName"] = "tax_invoice";
$proto60["m_expr"]=$obj;
$proto60["m_alias"] = "";
$obj = new SQLFieldListItem($proto60);

$proto0["m_fieldlist"][]=$obj;
						$proto62=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_3_unit",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto62["m_sql"] = "prod_3_unit";
$proto62["m_srcTableName"] = "tax_invoice";
$proto62["m_expr"]=$obj;
$proto62["m_alias"] = "";
$obj = new SQLFieldListItem($proto62);

$proto0["m_fieldlist"][]=$obj;
						$proto64=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_4_unit",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto64["m_sql"] = "prod_4_unit";
$proto64["m_srcTableName"] = "tax_invoice";
$proto64["m_expr"]=$obj;
$proto64["m_alias"] = "";
$obj = new SQLFieldListItem($proto64);

$proto0["m_fieldlist"][]=$obj;
						$proto66=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_5_unit",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto66["m_sql"] = "prod_5_unit";
$proto66["m_srcTableName"] = "tax_invoice";
$proto66["m_expr"]=$obj;
$proto66["m_alias"] = "";
$obj = new SQLFieldListItem($proto66);

$proto0["m_fieldlist"][]=$obj;
						$proto68=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_6_unit",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto68["m_sql"] = "prod_6_unit";
$proto68["m_srcTableName"] = "tax_invoice";
$proto68["m_expr"]=$obj;
$proto68["m_alias"] = "";
$obj = new SQLFieldListItem($proto68);

$proto0["m_fieldlist"][]=$obj;
						$proto70=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_7_unit",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto70["m_sql"] = "prod_7_unit";
$proto70["m_srcTableName"] = "tax_invoice";
$proto70["m_expr"]=$obj;
$proto70["m_alias"] = "";
$obj = new SQLFieldListItem($proto70);

$proto0["m_fieldlist"][]=$obj;
						$proto72=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_8_unit",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto72["m_sql"] = "prod_8_unit";
$proto72["m_srcTableName"] = "tax_invoice";
$proto72["m_expr"]=$obj;
$proto72["m_alias"] = "";
$obj = new SQLFieldListItem($proto72);

$proto0["m_fieldlist"][]=$obj;
						$proto74=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_1_rate",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto74["m_sql"] = "prod_1_rate";
$proto74["m_srcTableName"] = "tax_invoice";
$proto74["m_expr"]=$obj;
$proto74["m_alias"] = "";
$obj = new SQLFieldListItem($proto74);

$proto0["m_fieldlist"][]=$obj;
						$proto76=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_2_rate",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto76["m_sql"] = "prod_2_rate";
$proto76["m_srcTableName"] = "tax_invoice";
$proto76["m_expr"]=$obj;
$proto76["m_alias"] = "";
$obj = new SQLFieldListItem($proto76);

$proto0["m_fieldlist"][]=$obj;
						$proto78=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_3_rate",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto78["m_sql"] = "prod_3_rate";
$proto78["m_srcTableName"] = "tax_invoice";
$proto78["m_expr"]=$obj;
$proto78["m_alias"] = "";
$obj = new SQLFieldListItem($proto78);

$proto0["m_fieldlist"][]=$obj;
						$proto80=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_4_rate",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto80["m_sql"] = "prod_4_rate";
$proto80["m_srcTableName"] = "tax_invoice";
$proto80["m_expr"]=$obj;
$proto80["m_alias"] = "";
$obj = new SQLFieldListItem($proto80);

$proto0["m_fieldlist"][]=$obj;
						$proto82=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_5_rate",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto82["m_sql"] = "prod_5_rate";
$proto82["m_srcTableName"] = "tax_invoice";
$proto82["m_expr"]=$obj;
$proto82["m_alias"] = "";
$obj = new SQLFieldListItem($proto82);

$proto0["m_fieldlist"][]=$obj;
						$proto84=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_6_rate",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto84["m_sql"] = "prod_6_rate";
$proto84["m_srcTableName"] = "tax_invoice";
$proto84["m_expr"]=$obj;
$proto84["m_alias"] = "";
$obj = new SQLFieldListItem($proto84);

$proto0["m_fieldlist"][]=$obj;
						$proto86=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_7_rate",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto86["m_sql"] = "prod_7_rate";
$proto86["m_srcTableName"] = "tax_invoice";
$proto86["m_expr"]=$obj;
$proto86["m_alias"] = "";
$obj = new SQLFieldListItem($proto86);

$proto0["m_fieldlist"][]=$obj;
						$proto88=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_8_rate",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto88["m_sql"] = "prod_8_rate";
$proto88["m_srcTableName"] = "tax_invoice";
$proto88["m_expr"]=$obj;
$proto88["m_alias"] = "";
$obj = new SQLFieldListItem($proto88);

$proto0["m_fieldlist"][]=$obj;
						$proto90=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_1_total",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto90["m_sql"] = "prod_1_total";
$proto90["m_srcTableName"] = "tax_invoice";
$proto90["m_expr"]=$obj;
$proto90["m_alias"] = "";
$obj = new SQLFieldListItem($proto90);

$proto0["m_fieldlist"][]=$obj;
						$proto92=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_2_total",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto92["m_sql"] = "prod_2_total";
$proto92["m_srcTableName"] = "tax_invoice";
$proto92["m_expr"]=$obj;
$proto92["m_alias"] = "";
$obj = new SQLFieldListItem($proto92);

$proto0["m_fieldlist"][]=$obj;
						$proto94=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_3_total",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto94["m_sql"] = "prod_3_total";
$proto94["m_srcTableName"] = "tax_invoice";
$proto94["m_expr"]=$obj;
$proto94["m_alias"] = "";
$obj = new SQLFieldListItem($proto94);

$proto0["m_fieldlist"][]=$obj;
						$proto96=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_4_total",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto96["m_sql"] = "prod_4_total";
$proto96["m_srcTableName"] = "tax_invoice";
$proto96["m_expr"]=$obj;
$proto96["m_alias"] = "";
$obj = new SQLFieldListItem($proto96);

$proto0["m_fieldlist"][]=$obj;
						$proto98=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_5_total",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto98["m_sql"] = "prod_5_total";
$proto98["m_srcTableName"] = "tax_invoice";
$proto98["m_expr"]=$obj;
$proto98["m_alias"] = "";
$obj = new SQLFieldListItem($proto98);

$proto0["m_fieldlist"][]=$obj;
						$proto100=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_6_total",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto100["m_sql"] = "prod_6_total";
$proto100["m_srcTableName"] = "tax_invoice";
$proto100["m_expr"]=$obj;
$proto100["m_alias"] = "";
$obj = new SQLFieldListItem($proto100);

$proto0["m_fieldlist"][]=$obj;
						$proto102=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_7_total",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto102["m_sql"] = "prod_7_total";
$proto102["m_srcTableName"] = "tax_invoice";
$proto102["m_expr"]=$obj;
$proto102["m_alias"] = "";
$obj = new SQLFieldListItem($proto102);

$proto0["m_fieldlist"][]=$obj;
						$proto104=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_8_total",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto104["m_sql"] = "prod_8_total";
$proto104["m_srcTableName"] = "tax_invoice";
$proto104["m_expr"]=$obj;
$proto104["m_alias"] = "";
$obj = new SQLFieldListItem($proto104);

$proto0["m_fieldlist"][]=$obj;
						$proto106=array();
			$obj = new SQLField(array(
	"m_strName" => "total",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto106["m_sql"] = "total";
$proto106["m_srcTableName"] = "tax_invoice";
$proto106["m_expr"]=$obj;
$proto106["m_alias"] = "";
$obj = new SQLFieldListItem($proto106);

$proto0["m_fieldlist"][]=$obj;
						$proto108=array();
			$obj = new SQLField(array(
	"m_strName" => "vat",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto108["m_sql"] = "vat";
$proto108["m_srcTableName"] = "tax_invoice";
$proto108["m_expr"]=$obj;
$proto108["m_alias"] = "";
$obj = new SQLFieldListItem($proto108);

$proto0["m_fieldlist"][]=$obj;
						$proto110=array();
			$obj = new SQLField(array(
	"m_strName" => "vat_amt",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto110["m_sql"] = "vat_amt";
$proto110["m_srcTableName"] = "tax_invoice";
$proto110["m_expr"]=$obj;
$proto110["m_alias"] = "";
$obj = new SQLFieldListItem($proto110);

$proto0["m_fieldlist"][]=$obj;
						$proto112=array();
			$obj = new SQLField(array(
	"m_strName" => "grand_total",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto112["m_sql"] = "grand_total";
$proto112["m_srcTableName"] = "tax_invoice";
$proto112["m_expr"]=$obj;
$proto112["m_alias"] = "";
$obj = new SQLFieldListItem($proto112);

$proto0["m_fieldlist"][]=$obj;
						$proto114=array();
			$obj = new SQLField(array(
	"m_strName" => "rupees_in_words",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto114["m_sql"] = "rupees_in_words";
$proto114["m_srcTableName"] = "tax_invoice";
$proto114["m_expr"]=$obj;
$proto114["m_alias"] = "";
$obj = new SQLFieldListItem($proto114);

$proto0["m_fieldlist"][]=$obj;
						$proto116=array();
			$obj = new SQLField(array(
	"m_strName" => "invoice_type",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto116["m_sql"] = "invoice_type";
$proto116["m_srcTableName"] = "tax_invoice";
$proto116["m_expr"]=$obj;
$proto116["m_alias"] = "";
$obj = new SQLFieldListItem($proto116);

$proto0["m_fieldlist"][]=$obj;
						$proto118=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_1_cgst",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto118["m_sql"] = "prod_1_cgst";
$proto118["m_srcTableName"] = "tax_invoice";
$proto118["m_expr"]=$obj;
$proto118["m_alias"] = "";
$obj = new SQLFieldListItem($proto118);

$proto0["m_fieldlist"][]=$obj;
						$proto120=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_2_cgst",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto120["m_sql"] = "prod_2_cgst";
$proto120["m_srcTableName"] = "tax_invoice";
$proto120["m_expr"]=$obj;
$proto120["m_alias"] = "";
$obj = new SQLFieldListItem($proto120);

$proto0["m_fieldlist"][]=$obj;
						$proto122=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_3_cgst",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto122["m_sql"] = "prod_3_cgst";
$proto122["m_srcTableName"] = "tax_invoice";
$proto122["m_expr"]=$obj;
$proto122["m_alias"] = "";
$obj = new SQLFieldListItem($proto122);

$proto0["m_fieldlist"][]=$obj;
						$proto124=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_4_cgst",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto124["m_sql"] = "prod_4_cgst";
$proto124["m_srcTableName"] = "tax_invoice";
$proto124["m_expr"]=$obj;
$proto124["m_alias"] = "";
$obj = new SQLFieldListItem($proto124);

$proto0["m_fieldlist"][]=$obj;
						$proto126=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_5_cgst",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto126["m_sql"] = "prod_5_cgst";
$proto126["m_srcTableName"] = "tax_invoice";
$proto126["m_expr"]=$obj;
$proto126["m_alias"] = "";
$obj = new SQLFieldListItem($proto126);

$proto0["m_fieldlist"][]=$obj;
						$proto128=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_6_cgst",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto128["m_sql"] = "prod_6_cgst";
$proto128["m_srcTableName"] = "tax_invoice";
$proto128["m_expr"]=$obj;
$proto128["m_alias"] = "";
$obj = new SQLFieldListItem($proto128);

$proto0["m_fieldlist"][]=$obj;
						$proto130=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_7_cgst",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto130["m_sql"] = "prod_7_cgst";
$proto130["m_srcTableName"] = "tax_invoice";
$proto130["m_expr"]=$obj;
$proto130["m_alias"] = "";
$obj = new SQLFieldListItem($proto130);

$proto0["m_fieldlist"][]=$obj;
						$proto132=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_8_cgst",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto132["m_sql"] = "prod_8_cgst";
$proto132["m_srcTableName"] = "tax_invoice";
$proto132["m_expr"]=$obj;
$proto132["m_alias"] = "";
$obj = new SQLFieldListItem($proto132);

$proto0["m_fieldlist"][]=$obj;
						$proto134=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_1_sgst",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto134["m_sql"] = "prod_1_sgst";
$proto134["m_srcTableName"] = "tax_invoice";
$proto134["m_expr"]=$obj;
$proto134["m_alias"] = "";
$obj = new SQLFieldListItem($proto134);

$proto0["m_fieldlist"][]=$obj;
						$proto136=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_2_sgst",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto136["m_sql"] = "prod_2_sgst";
$proto136["m_srcTableName"] = "tax_invoice";
$proto136["m_expr"]=$obj;
$proto136["m_alias"] = "";
$obj = new SQLFieldListItem($proto136);

$proto0["m_fieldlist"][]=$obj;
						$proto138=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_3_sgst",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto138["m_sql"] = "prod_3_sgst";
$proto138["m_srcTableName"] = "tax_invoice";
$proto138["m_expr"]=$obj;
$proto138["m_alias"] = "";
$obj = new SQLFieldListItem($proto138);

$proto0["m_fieldlist"][]=$obj;
						$proto140=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_4_sgst",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto140["m_sql"] = "prod_4_sgst";
$proto140["m_srcTableName"] = "tax_invoice";
$proto140["m_expr"]=$obj;
$proto140["m_alias"] = "";
$obj = new SQLFieldListItem($proto140);

$proto0["m_fieldlist"][]=$obj;
						$proto142=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_5_sgst",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto142["m_sql"] = "prod_5_sgst";
$proto142["m_srcTableName"] = "tax_invoice";
$proto142["m_expr"]=$obj;
$proto142["m_alias"] = "";
$obj = new SQLFieldListItem($proto142);

$proto0["m_fieldlist"][]=$obj;
						$proto144=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_6_sgst",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto144["m_sql"] = "prod_6_sgst";
$proto144["m_srcTableName"] = "tax_invoice";
$proto144["m_expr"]=$obj;
$proto144["m_alias"] = "";
$obj = new SQLFieldListItem($proto144);

$proto0["m_fieldlist"][]=$obj;
						$proto146=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_7_sgst",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto146["m_sql"] = "prod_7_sgst";
$proto146["m_srcTableName"] = "tax_invoice";
$proto146["m_expr"]=$obj;
$proto146["m_alias"] = "";
$obj = new SQLFieldListItem($proto146);

$proto0["m_fieldlist"][]=$obj;
						$proto148=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_8_sgst",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto148["m_sql"] = "prod_8_sgst";
$proto148["m_srcTableName"] = "tax_invoice";
$proto148["m_expr"]=$obj;
$proto148["m_alias"] = "";
$obj = new SQLFieldListItem($proto148);

$proto0["m_fieldlist"][]=$obj;
						$proto150=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_1_igst",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto150["m_sql"] = "prod_1_igst";
$proto150["m_srcTableName"] = "tax_invoice";
$proto150["m_expr"]=$obj;
$proto150["m_alias"] = "";
$obj = new SQLFieldListItem($proto150);

$proto0["m_fieldlist"][]=$obj;
						$proto152=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_2_igst",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto152["m_sql"] = "prod_2_igst";
$proto152["m_srcTableName"] = "tax_invoice";
$proto152["m_expr"]=$obj;
$proto152["m_alias"] = "";
$obj = new SQLFieldListItem($proto152);

$proto0["m_fieldlist"][]=$obj;
						$proto154=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_3_igst",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto154["m_sql"] = "prod_3_igst";
$proto154["m_srcTableName"] = "tax_invoice";
$proto154["m_expr"]=$obj;
$proto154["m_alias"] = "";
$obj = new SQLFieldListItem($proto154);

$proto0["m_fieldlist"][]=$obj;
						$proto156=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_4_igst",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto156["m_sql"] = "prod_4_igst";
$proto156["m_srcTableName"] = "tax_invoice";
$proto156["m_expr"]=$obj;
$proto156["m_alias"] = "";
$obj = new SQLFieldListItem($proto156);

$proto0["m_fieldlist"][]=$obj;
						$proto158=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_5_igst",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto158["m_sql"] = "prod_5_igst";
$proto158["m_srcTableName"] = "tax_invoice";
$proto158["m_expr"]=$obj;
$proto158["m_alias"] = "";
$obj = new SQLFieldListItem($proto158);

$proto0["m_fieldlist"][]=$obj;
						$proto160=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_6_igst",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto160["m_sql"] = "prod_6_igst";
$proto160["m_srcTableName"] = "tax_invoice";
$proto160["m_expr"]=$obj;
$proto160["m_alias"] = "";
$obj = new SQLFieldListItem($proto160);

$proto0["m_fieldlist"][]=$obj;
						$proto162=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_7_igst",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto162["m_sql"] = "prod_7_igst";
$proto162["m_srcTableName"] = "tax_invoice";
$proto162["m_expr"]=$obj;
$proto162["m_alias"] = "";
$obj = new SQLFieldListItem($proto162);

$proto0["m_fieldlist"][]=$obj;
						$proto164=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_8_igst",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto164["m_sql"] = "prod_8_igst";
$proto164["m_srcTableName"] = "tax_invoice";
$proto164["m_expr"]=$obj;
$proto164["m_alias"] = "";
$obj = new SQLFieldListItem($proto164);

$proto0["m_fieldlist"][]=$obj;
						$proto166=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_1_hsn",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto166["m_sql"] = "prod_1_hsn";
$proto166["m_srcTableName"] = "tax_invoice";
$proto166["m_expr"]=$obj;
$proto166["m_alias"] = "";
$obj = new SQLFieldListItem($proto166);

$proto0["m_fieldlist"][]=$obj;
						$proto168=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_2_hsn",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto168["m_sql"] = "prod_2_hsn";
$proto168["m_srcTableName"] = "tax_invoice";
$proto168["m_expr"]=$obj;
$proto168["m_alias"] = "";
$obj = new SQLFieldListItem($proto168);

$proto0["m_fieldlist"][]=$obj;
						$proto170=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_3_hsn",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto170["m_sql"] = "prod_3_hsn";
$proto170["m_srcTableName"] = "tax_invoice";
$proto170["m_expr"]=$obj;
$proto170["m_alias"] = "";
$obj = new SQLFieldListItem($proto170);

$proto0["m_fieldlist"][]=$obj;
						$proto172=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_4_hsn",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto172["m_sql"] = "prod_4_hsn";
$proto172["m_srcTableName"] = "tax_invoice";
$proto172["m_expr"]=$obj;
$proto172["m_alias"] = "";
$obj = new SQLFieldListItem($proto172);

$proto0["m_fieldlist"][]=$obj;
						$proto174=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_5_hsn",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto174["m_sql"] = "prod_5_hsn";
$proto174["m_srcTableName"] = "tax_invoice";
$proto174["m_expr"]=$obj;
$proto174["m_alias"] = "";
$obj = new SQLFieldListItem($proto174);

$proto0["m_fieldlist"][]=$obj;
						$proto176=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_6_hsn",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto176["m_sql"] = "prod_6_hsn";
$proto176["m_srcTableName"] = "tax_invoice";
$proto176["m_expr"]=$obj;
$proto176["m_alias"] = "";
$obj = new SQLFieldListItem($proto176);

$proto0["m_fieldlist"][]=$obj;
						$proto178=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_7_hsn",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto178["m_sql"] = "prod_7_hsn";
$proto178["m_srcTableName"] = "tax_invoice";
$proto178["m_expr"]=$obj;
$proto178["m_alias"] = "";
$obj = new SQLFieldListItem($proto178);

$proto0["m_fieldlist"][]=$obj;
						$proto180=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_8_hsn",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto180["m_sql"] = "prod_8_hsn";
$proto180["m_srcTableName"] = "tax_invoice";
$proto180["m_expr"]=$obj;
$proto180["m_alias"] = "";
$obj = new SQLFieldListItem($proto180);

$proto0["m_fieldlist"][]=$obj;
						$proto182=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_1_cgst_amt",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto182["m_sql"] = "prod_1_cgst_amt";
$proto182["m_srcTableName"] = "tax_invoice";
$proto182["m_expr"]=$obj;
$proto182["m_alias"] = "";
$obj = new SQLFieldListItem($proto182);

$proto0["m_fieldlist"][]=$obj;
						$proto184=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_2_cgst_amt",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto184["m_sql"] = "prod_2_cgst_amt";
$proto184["m_srcTableName"] = "tax_invoice";
$proto184["m_expr"]=$obj;
$proto184["m_alias"] = "";
$obj = new SQLFieldListItem($proto184);

$proto0["m_fieldlist"][]=$obj;
						$proto186=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_3_cgst_amt",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto186["m_sql"] = "prod_3_cgst_amt";
$proto186["m_srcTableName"] = "tax_invoice";
$proto186["m_expr"]=$obj;
$proto186["m_alias"] = "";
$obj = new SQLFieldListItem($proto186);

$proto0["m_fieldlist"][]=$obj;
						$proto188=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_4_cgst_amt",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto188["m_sql"] = "prod_4_cgst_amt";
$proto188["m_srcTableName"] = "tax_invoice";
$proto188["m_expr"]=$obj;
$proto188["m_alias"] = "";
$obj = new SQLFieldListItem($proto188);

$proto0["m_fieldlist"][]=$obj;
						$proto190=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_5_cgst_amt",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto190["m_sql"] = "prod_5_cgst_amt";
$proto190["m_srcTableName"] = "tax_invoice";
$proto190["m_expr"]=$obj;
$proto190["m_alias"] = "";
$obj = new SQLFieldListItem($proto190);

$proto0["m_fieldlist"][]=$obj;
						$proto192=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_6_cgst_amt",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto192["m_sql"] = "prod_6_cgst_amt";
$proto192["m_srcTableName"] = "tax_invoice";
$proto192["m_expr"]=$obj;
$proto192["m_alias"] = "";
$obj = new SQLFieldListItem($proto192);

$proto0["m_fieldlist"][]=$obj;
						$proto194=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_7_cgst_amt",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto194["m_sql"] = "prod_7_cgst_amt";
$proto194["m_srcTableName"] = "tax_invoice";
$proto194["m_expr"]=$obj;
$proto194["m_alias"] = "";
$obj = new SQLFieldListItem($proto194);

$proto0["m_fieldlist"][]=$obj;
						$proto196=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_8_cgst_amt",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto196["m_sql"] = "prod_8_cgst_amt";
$proto196["m_srcTableName"] = "tax_invoice";
$proto196["m_expr"]=$obj;
$proto196["m_alias"] = "";
$obj = new SQLFieldListItem($proto196);

$proto0["m_fieldlist"][]=$obj;
						$proto198=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_1_sgst_amt",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto198["m_sql"] = "prod_1_sgst_amt";
$proto198["m_srcTableName"] = "tax_invoice";
$proto198["m_expr"]=$obj;
$proto198["m_alias"] = "";
$obj = new SQLFieldListItem($proto198);

$proto0["m_fieldlist"][]=$obj;
						$proto200=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_2_sgst_amt",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto200["m_sql"] = "prod_2_sgst_amt";
$proto200["m_srcTableName"] = "tax_invoice";
$proto200["m_expr"]=$obj;
$proto200["m_alias"] = "";
$obj = new SQLFieldListItem($proto200);

$proto0["m_fieldlist"][]=$obj;
						$proto202=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_3_sgst_amt",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto202["m_sql"] = "prod_3_sgst_amt";
$proto202["m_srcTableName"] = "tax_invoice";
$proto202["m_expr"]=$obj;
$proto202["m_alias"] = "";
$obj = new SQLFieldListItem($proto202);

$proto0["m_fieldlist"][]=$obj;
						$proto204=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_4_sgst_amt",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto204["m_sql"] = "prod_4_sgst_amt";
$proto204["m_srcTableName"] = "tax_invoice";
$proto204["m_expr"]=$obj;
$proto204["m_alias"] = "";
$obj = new SQLFieldListItem($proto204);

$proto0["m_fieldlist"][]=$obj;
						$proto206=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_5_sgst_amt",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto206["m_sql"] = "prod_5_sgst_amt";
$proto206["m_srcTableName"] = "tax_invoice";
$proto206["m_expr"]=$obj;
$proto206["m_alias"] = "";
$obj = new SQLFieldListItem($proto206);

$proto0["m_fieldlist"][]=$obj;
						$proto208=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_6_sgst_amt",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto208["m_sql"] = "prod_6_sgst_amt";
$proto208["m_srcTableName"] = "tax_invoice";
$proto208["m_expr"]=$obj;
$proto208["m_alias"] = "";
$obj = new SQLFieldListItem($proto208);

$proto0["m_fieldlist"][]=$obj;
						$proto210=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_7_sgst_amt",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto210["m_sql"] = "prod_7_sgst_amt";
$proto210["m_srcTableName"] = "tax_invoice";
$proto210["m_expr"]=$obj;
$proto210["m_alias"] = "";
$obj = new SQLFieldListItem($proto210);

$proto0["m_fieldlist"][]=$obj;
						$proto212=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_8_sgst_amt",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto212["m_sql"] = "prod_8_sgst_amt";
$proto212["m_srcTableName"] = "tax_invoice";
$proto212["m_expr"]=$obj;
$proto212["m_alias"] = "";
$obj = new SQLFieldListItem($proto212);

$proto0["m_fieldlist"][]=$obj;
						$proto214=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_1_igst_amt",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto214["m_sql"] = "prod_1_igst_amt";
$proto214["m_srcTableName"] = "tax_invoice";
$proto214["m_expr"]=$obj;
$proto214["m_alias"] = "";
$obj = new SQLFieldListItem($proto214);

$proto0["m_fieldlist"][]=$obj;
						$proto216=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_2_igst_amt",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto216["m_sql"] = "prod_2_igst_amt";
$proto216["m_srcTableName"] = "tax_invoice";
$proto216["m_expr"]=$obj;
$proto216["m_alias"] = "";
$obj = new SQLFieldListItem($proto216);

$proto0["m_fieldlist"][]=$obj;
						$proto218=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_3_igst_amt",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto218["m_sql"] = "prod_3_igst_amt";
$proto218["m_srcTableName"] = "tax_invoice";
$proto218["m_expr"]=$obj;
$proto218["m_alias"] = "";
$obj = new SQLFieldListItem($proto218);

$proto0["m_fieldlist"][]=$obj;
						$proto220=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_4_igst_amt",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto220["m_sql"] = "prod_4_igst_amt";
$proto220["m_srcTableName"] = "tax_invoice";
$proto220["m_expr"]=$obj;
$proto220["m_alias"] = "";
$obj = new SQLFieldListItem($proto220);

$proto0["m_fieldlist"][]=$obj;
						$proto222=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_5_igst_amt",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto222["m_sql"] = "prod_5_igst_amt";
$proto222["m_srcTableName"] = "tax_invoice";
$proto222["m_expr"]=$obj;
$proto222["m_alias"] = "";
$obj = new SQLFieldListItem($proto222);

$proto0["m_fieldlist"][]=$obj;
						$proto224=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_6_igst_amt",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto224["m_sql"] = "prod_6_igst_amt";
$proto224["m_srcTableName"] = "tax_invoice";
$proto224["m_expr"]=$obj;
$proto224["m_alias"] = "";
$obj = new SQLFieldListItem($proto224);

$proto0["m_fieldlist"][]=$obj;
						$proto226=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_7_igst_amt",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto226["m_sql"] = "prod_7_igst_amt";
$proto226["m_srcTableName"] = "tax_invoice";
$proto226["m_expr"]=$obj;
$proto226["m_alias"] = "";
$obj = new SQLFieldListItem($proto226);

$proto0["m_fieldlist"][]=$obj;
						$proto228=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_8_igst_amt",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto228["m_sql"] = "prod_8_igst_amt";
$proto228["m_srcTableName"] = "tax_invoice";
$proto228["m_expr"]=$obj;
$proto228["m_alias"] = "";
$obj = new SQLFieldListItem($proto228);

$proto0["m_fieldlist"][]=$obj;
						$proto230=array();
			$obj = new SQLField(array(
	"m_strName" => "cgst_total",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto230["m_sql"] = "cgst_total";
$proto230["m_srcTableName"] = "tax_invoice";
$proto230["m_expr"]=$obj;
$proto230["m_alias"] = "";
$obj = new SQLFieldListItem($proto230);

$proto0["m_fieldlist"][]=$obj;
						$proto232=array();
			$obj = new SQLField(array(
	"m_strName" => "sgst_total",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto232["m_sql"] = "sgst_total";
$proto232["m_srcTableName"] = "tax_invoice";
$proto232["m_expr"]=$obj;
$proto232["m_alias"] = "";
$obj = new SQLFieldListItem($proto232);

$proto0["m_fieldlist"][]=$obj;
						$proto234=array();
			$obj = new SQLField(array(
	"m_strName" => "igst_total",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto234["m_sql"] = "igst_total";
$proto234["m_srcTableName"] = "tax_invoice";
$proto234["m_expr"]=$obj;
$proto234["m_alias"] = "";
$obj = new SQLFieldListItem($proto234);

$proto0["m_fieldlist"][]=$obj;
						$proto236=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_1_gtotal",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto236["m_sql"] = "prod_1_gtotal";
$proto236["m_srcTableName"] = "tax_invoice";
$proto236["m_expr"]=$obj;
$proto236["m_alias"] = "";
$obj = new SQLFieldListItem($proto236);

$proto0["m_fieldlist"][]=$obj;
						$proto238=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_2_gtotal",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto238["m_sql"] = "prod_2_gtotal";
$proto238["m_srcTableName"] = "tax_invoice";
$proto238["m_expr"]=$obj;
$proto238["m_alias"] = "";
$obj = new SQLFieldListItem($proto238);

$proto0["m_fieldlist"][]=$obj;
						$proto240=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_3_gtotal",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto240["m_sql"] = "prod_3_gtotal";
$proto240["m_srcTableName"] = "tax_invoice";
$proto240["m_expr"]=$obj;
$proto240["m_alias"] = "";
$obj = new SQLFieldListItem($proto240);

$proto0["m_fieldlist"][]=$obj;
						$proto242=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_4_gtotal",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto242["m_sql"] = "prod_4_gtotal";
$proto242["m_srcTableName"] = "tax_invoice";
$proto242["m_expr"]=$obj;
$proto242["m_alias"] = "";
$obj = new SQLFieldListItem($proto242);

$proto0["m_fieldlist"][]=$obj;
						$proto244=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_5_gtotal",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto244["m_sql"] = "prod_5_gtotal";
$proto244["m_srcTableName"] = "tax_invoice";
$proto244["m_expr"]=$obj;
$proto244["m_alias"] = "";
$obj = new SQLFieldListItem($proto244);

$proto0["m_fieldlist"][]=$obj;
						$proto246=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_6_gtotal",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto246["m_sql"] = "prod_6_gtotal";
$proto246["m_srcTableName"] = "tax_invoice";
$proto246["m_expr"]=$obj;
$proto246["m_alias"] = "";
$obj = new SQLFieldListItem($proto246);

$proto0["m_fieldlist"][]=$obj;
						$proto248=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_7_gtotal",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto248["m_sql"] = "prod_7_gtotal";
$proto248["m_srcTableName"] = "tax_invoice";
$proto248["m_expr"]=$obj;
$proto248["m_alias"] = "";
$obj = new SQLFieldListItem($proto248);

$proto0["m_fieldlist"][]=$obj;
						$proto250=array();
			$obj = new SQLField(array(
	"m_strName" => "prod_8_gtotal",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto250["m_sql"] = "prod_8_gtotal";
$proto250["m_srcTableName"] = "tax_invoice";
$proto250["m_expr"]=$obj;
$proto250["m_alias"] = "";
$obj = new SQLFieldListItem($proto250);

$proto0["m_fieldlist"][]=$obj;
						$proto252=array();
			$obj = new SQLField(array(
	"m_strName" => "grand_grand_total",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto252["m_sql"] = "grand_grand_total";
$proto252["m_srcTableName"] = "tax_invoice";
$proto252["m_expr"]=$obj;
$proto252["m_alias"] = "";
$obj = new SQLFieldListItem($proto252);

$proto0["m_fieldlist"][]=$obj;
						$proto254=array();
			$obj = new SQLField(array(
	"m_strName" => "total_gst",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto254["m_sql"] = "total_gst";
$proto254["m_srcTableName"] = "tax_invoice";
$proto254["m_expr"]=$obj;
$proto254["m_alias"] = "";
$obj = new SQLFieldListItem($proto254);

$proto0["m_fieldlist"][]=$obj;
						$proto256=array();
			$obj = new SQLField(array(
	"m_strName" => "transporter",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto256["m_sql"] = "transporter";
$proto256["m_srcTableName"] = "tax_invoice";
$proto256["m_expr"]=$obj;
$proto256["m_alias"] = "";
$obj = new SQLFieldListItem($proto256);

$proto0["m_fieldlist"][]=$obj;
						$proto258=array();
			$obj = new SQLField(array(
	"m_strName" => "vehicle_no",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto258["m_sql"] = "vehicle_no";
$proto258["m_srcTableName"] = "tax_invoice";
$proto258["m_expr"]=$obj;
$proto258["m_alias"] = "";
$obj = new SQLFieldListItem($proto258);

$proto0["m_fieldlist"][]=$obj;
						$proto260=array();
			$obj = new SQLField(array(
	"m_strName" => "state_code",
	"m_strTable" => "tax_invoice",
	"m_srcTableName" => "tax_invoice"
));

$proto260["m_sql"] = "state_code";
$proto260["m_srcTableName"] = "tax_invoice";
$proto260["m_expr"]=$obj;
$proto260["m_alias"] = "";
$obj = new SQLFieldListItem($proto260);

$proto0["m_fieldlist"][]=$obj;
$proto0["m_fromlist"] = array();
												$proto262=array();
$proto262["m_link"] = "SQLL_MAIN";
			$proto263=array();
$proto263["m_strName"] = "tax_invoice";
$proto263["m_srcTableName"] = "tax_invoice";
$proto263["m_columns"] = array();
$proto263["m_columns"][] = "id";
$proto263["m_columns"][] = "party_name";
$proto263["m_columns"][] = "party_address";
$proto263["m_columns"][] = "invoice_no";
$proto263["m_columns"][] = "invoice_date";
$proto263["m_columns"][] = "dc_no";
$proto263["m_columns"][] = "dc_date";
$proto263["m_columns"][] = "order_no";
$proto263["m_columns"][] = "order_date";
$proto263["m_columns"][] = "shipping";

$proto263["m_columns"][] = "tin_no";
$proto263["m_columns"][] = "prod_1";
$proto263["m_columns"][] = "prod_2";
$proto263["m_columns"][] = "prod_3";
$proto263["m_columns"][] = "prod_4";
$proto263["m_columns"][] = "prod_5";
$proto263["m_columns"][] = "prod_6";
$proto263["m_columns"][] = "prod_7";
$proto263["m_columns"][] = "prod_8";
$proto263["m_columns"][] = "prod_1_qty";
$proto263["m_columns"][] = "prod_2_qty";
$proto263["m_columns"][] = "prod_3_qty";
$proto263["m_columns"][] = "prod_4_qty";
$proto263["m_columns"][] = "prod_5_qty";
$proto263["m_columns"][] = "prod_6_qty";
$proto263["m_columns"][] = "prod_7_qty";
$proto263["m_columns"][] = "prod_8_qty";
$proto263["m_columns"][] = "prod_1_unit";
$proto263["m_columns"][] = "prod_2_unit";
$proto263["m_columns"][] = "prod_3_unit";
$proto263["m_columns"][] = "prod_4_unit";
$proto263["m_columns"][] = "prod_5_unit";
$proto263["m_columns"][] = "prod_6_unit";
$proto263["m_columns"][] = "prod_7_unit";
$proto263["m_columns"][] = "prod_8_unit";
$proto263["m_columns"][] = "prod_1_rate";
$proto263["m_columns"][] = "prod_2_rate";
$proto263["m_columns"][] = "prod_3_rate";
$proto263["m_columns"][] = "prod_4_rate";
$proto263["m_columns"][] = "prod_5_rate";
$proto263["m_columns"][] = "prod_6_rate";
$proto263["m_columns"][] = "prod_7_rate";
$proto263["m_columns"][] = "prod_8_rate";
$proto263["m_columns"][] = "prod_1_total";
$proto263["m_columns"][] = "prod_2_total";
$proto263["m_columns"][] = "prod_3_total";
$proto263["m_columns"][] = "prod_4_total";
$proto263["m_columns"][] = "prod_5_total";
$proto263["m_columns"][] = "prod_6_total";
$proto263["m_columns"][] = "prod_7_total";
$proto263["m_columns"][] = "prod_8_total";
$proto263["m_columns"][] = "total";
$proto263["m_columns"][] = "vat";
$proto263["m_columns"][] = "vat_amt";
$proto263["m_columns"][] = "grand_total";
$proto263["m_columns"][] = "rupees_in_words";
$proto263["m_columns"][] = "invoice_type";
$proto263["m_columns"][] = "prod_1_cgst";
$proto263["m_columns"][] = "prod_2_cgst";
$proto263["m_columns"][] = "prod_3_cgst";
$proto263["m_columns"][] = "prod_4_cgst";
$proto263["m_columns"][] = "prod_5_cgst";
$proto263["m_columns"][] = "prod_6_cgst";
$proto263["m_columns"][] = "prod_7_cgst";
$proto263["m_columns"][] = "prod_8_cgst";
$proto263["m_columns"][] = "prod_1_sgst";
$proto263["m_columns"][] = "prod_2_sgst";
$proto263["m_columns"][] = "prod_3_sgst";
$proto263["m_columns"][] = "prod_4_sgst";
$proto263["m_columns"][] = "prod_5_sgst";
$proto263["m_columns"][] = "prod_6_sgst";
$proto263["m_columns"][] = "prod_7_sgst";
$proto263["m_columns"][] = "prod_8_sgst";
$proto263["m_columns"][] = "prod_1_igst";
$proto263["m_columns"][] = "prod_2_igst";
$proto263["m_columns"][] = "prod_3_igst";
$proto263["m_columns"][] = "prod_4_igst";
$proto263["m_columns"][] = "prod_5_igst";
$proto263["m_columns"][] = "prod_6_igst";
$proto263["m_columns"][] = "prod_7_igst";
$proto263["m_columns"][] = "prod_8_igst";
$proto263["m_columns"][] = "prod_1_hsn";
$proto263["m_columns"][] = "prod_2_hsn";
$proto263["m_columns"][] = "prod_3_hsn";
$proto263["m_columns"][] = "prod_4_hsn";
$proto263["m_columns"][] = "prod_5_hsn";
$proto263["m_columns"][] = "prod_6_hsn";
$proto263["m_columns"][] = "prod_7_hsn";
$proto263["m_columns"][] = "prod_8_hsn";
$proto263["m_columns"][] = "prod_1_cgst_amt";
$proto263["m_columns"][] = "prod_2_cgst_amt";
$proto263["m_columns"][] = "prod_3_cgst_amt";
$proto263["m_columns"][] = "prod_4_cgst_amt";
$proto263["m_columns"][] = "prod_5_cgst_amt";
$proto263["m_columns"][] = "prod_6_cgst_amt";
$proto263["m_columns"][] = "prod_7_cgst_amt";
$proto263["m_columns"][] = "prod_8_cgst_amt";
$proto263["m_columns"][] = "prod_1_sgst_amt";
$proto263["m_columns"][] = "prod_2_sgst_amt";
$proto263["m_columns"][] = "prod_3_sgst_amt";
$proto263["m_columns"][] = "prod_4_sgst_amt";
$proto263["m_columns"][] = "prod_5_sgst_amt";
$proto263["m_columns"][] = "prod_6_sgst_amt";
$proto263["m_columns"][] = "prod_7_sgst_amt";
$proto263["m_columns"][] = "prod_8_sgst_amt";
$proto263["m_columns"][] = "prod_1_igst_amt";
$proto263["m_columns"][] = "prod_2_igst_amt";
$proto263["m_columns"][] = "prod_3_igst_amt";
$proto263["m_columns"][] = "prod_4_igst_amt";
$proto263["m_columns"][] = "prod_5_igst_amt";
$proto263["m_columns"][] = "prod_6_igst_amt";
$proto263["m_columns"][] = "prod_7_igst_amt";
$proto263["m_columns"][] = "prod_8_igst_amt";
$proto263["m_columns"][] = "cgst_total";
$proto263["m_columns"][] = "sgst_total";
$proto263["m_columns"][] = "igst_total";
$proto263["m_columns"][] = "prod_1_gtotal";
$proto263["m_columns"][] = "prod_2_gtotal";
$proto263["m_columns"][] = "prod_3_gtotal";
$proto263["m_columns"][] = "prod_4_gtotal";
$proto263["m_columns"][] = "prod_5_gtotal";
$proto263["m_columns"][] = "prod_6_gtotal";
$proto263["m_columns"][] = "prod_7_gtotal";
$proto263["m_columns"][] = "prod_8_gtotal";
$proto263["m_columns"][] = "grand_grand_total";
$proto263["m_columns"][] = "total_gst";
$proto263["m_columns"][] = "transporter";
$proto263["m_columns"][] = "vehicle_no";
$proto263["m_columns"][] = "state_code";
$obj = new SQLTable($proto263);

$proto262["m_table"] = $obj;
$proto262["m_sql"] = "tax_invoice";
$proto262["m_alias"] = "";
$proto262["m_srcTableName"] = "tax_invoice";
$proto264=array();
$proto264["m_sql"] = "";
$proto264["m_uniontype"] = "SQLL_UNKNOWN";
	$obj = new SQLNonParsed(array(
	"m_sql" => ""
));

$proto264["m_column"]=$obj;
$proto264["m_contained"] = array();
$proto264["m_strCase"] = "";
$proto264["m_havingmode"] = false;
$proto264["m_inBrackets"] = false;
$proto264["m_useAlias"] = false;
$obj = new SQLLogicalExpr($proto264);

$proto262["m_joinon"] = $obj;
$obj = new SQLFromListItem($proto262);

$proto0["m_fromlist"][]=$obj;
$proto0["m_groupby"] = array();
$proto0["m_orderby"] = array();
$proto0["m_srcTableName"]="tax_invoice";		
$obj = new SQLQuery($proto0);

	return $obj;
}
$queryData_tax_invoice = createSqlQuery_tax_invoice();


	
		;

																																																																																																																																

$tdatatax_invoice[".sqlquery"] = $queryData_tax_invoice;

include_once(getabspath("include/tax_invoice_events.php"));
$tableEvents["tax_invoice"] = new eventclass_tax_invoice;
$tdatatax_invoice[".hasEvents"] = true;

?>