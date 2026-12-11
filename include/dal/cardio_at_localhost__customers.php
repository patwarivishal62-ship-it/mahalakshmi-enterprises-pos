<?php
$dalTablecustomers = array();
$dalTablecustomers["id"] = array("type"=>3,"varname"=>"id");
$dalTablecustomers["customer_name"] = array("type"=>200,"varname"=>"customer_name");
$dalTablecustomers["customer_address"] = array("type"=>200,"varname"=>"customer_address");
	$dalTablecustomers["id"]["key"]=true;

$dal_info["cardio_at_localhost__customers"] = &$dalTablecustomers;
?>