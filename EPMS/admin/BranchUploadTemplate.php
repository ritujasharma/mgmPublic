<?php

$BranchMode = base64_decode($_GET["BMD"]);

$template = '1';

require_once("../shared/excel_common.php");

$objPHPExcel = new PHPExcel();

for($col = 'A'; $col !== 'BZ'; $col++) {
	$objPHPExcel->getActiveSheet()
	->getColumnDimension($col)
	->setAutoSize(true);
}

$objPHPExcel->setActiveSheetIndex(0);
$objPHPExcel->getActiveSheet()->setCellValue('A1', 'Course Id');
$objPHPExcel->getActiveSheet()->setCellValue('B1', 'Branch Code');
$objPHPExcel->getActiveSheet()->setCellValue('C1', 'Branch Name');
$objPHPExcel->getActiveSheet()->setCellValue('D1', 'Admission Open?');
$objPHPExcel->getActiveSheet()->setCellValue('D2', '(Y/N)');
$objPHPExcel->getActiveSheet()->setTitle('Branch Data');
$objPHPExcel->createSheet();

/* Add some data to the second sheet, resembling some different data types*/
$objPHPExcel->setActiveSheetIndex(1);
$objPHPExcel->getActiveSheet()->setCellValue('A1', 'Course Id');
$objPHPExcel->getActiveSheet()->setCellValue("B1",'Course Name');
$QuerySubject="SELECT * FROM Courses where EntryStat='1'";
$ResQSubject=fexecute($QuerySubject);
$i=2;
while($row1=farray_fetch($ResQSubject))
{
	$CoId=$row1['CfCoId'];
	$CoName=$row1['CoName'];
	$objPHPExcel->getActiveSheet()->setCellValue("A$i",$CoId);
	$objPHPExcel->getActiveSheet()->setCellValue("B$i",$CoName);
	$i++;
}

$objPHPExcel->getActiveSheet()->setTitle('Course Id Reference');

header('Content-Type: application/vnd.ms-excel');
header('Content-Disposition: attachment;filename="BranchExcelTemplate.xls" ');
header('Cache-Control: max-age=0');
$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
$objWriter->save('php://output');
