<?php 
$XLMode="True";
$JqueryInclude='1';
require_once("../shared/config.php");
require_once("../shared/funclib/func_fetch.php");
require_once("../shared/ParamConfig.php");
require_once("../shared/table_config.php");


// Download Excel Template
if ($template == '1') {
	require_once '../PHPExcel/Classes/PHPExcel.php';
	require_once '../PHPExcel/Classes/PHPExcel/IOFactory.php';
}

//Upload excel data
if($upload == '1'){
	require_once'../PHPExcel/vendor/php-excel-reader/excel_reader2.php';
	require_once'../PHPExcel/vendor/SpreadsheetReader.php';
}
 ?>