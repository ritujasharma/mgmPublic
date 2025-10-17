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
$objPHPExcel->getActiveSheet()->setCellValue('B1', 'Branch Id');
$objPHPExcel->getActiveSheet()->setCellValue('C1', 'Pattern Code');
$objPHPExcel->getActiveSheet()->setCellValue('D1', 'Pattern Name');
$objPHPExcel->getActiveSheet()->setCellValue('E1', 'Is Admission Open?');
$objPHPExcel->getActiveSheet()->setCellValue('E2', '(Y/N)');
$objPHPExcel->getActiveSheet()->setTitle('Pattern Data');
$objPHPExcel->createSheet();


/* Add some data to the second sheet, resembling some different data types*/
$objPHPExcel->setActiveSheetIndex(1);
$objPHPExcel->getActiveSheet()->setCellValue('A1', 'Course Id');
$objPHPExcel->getActiveSheet()->setCellValue("B1",'Course Name');
$objPHPExcel->getActiveSheet()->setCellValue("C1",'Branch Id');
$objPHPExcel->getActiveSheet()->setCellValue('D1', 'Branch Name');
$QuerySubject="SELECT * FROM branch where PBrId='0' and EntryStat='1'";
$ResQSubject=fexecute($QuerySubject);
$i=2;
while($row1=farray_fetch($ResQSubject))
{
	extract($row1);
	$QueryCoName="SELECT * FROM Courses where CfCoId='$CfCoId' and EntryStat='1'";
	$ResCoName=fexecute($QueryCoName);
	while($row2=farray_fetch($ResCoName))
	{
		extract($row2);
		$objPHPExcel->getActiveSheet()->setCellValue("A$i",$CfCoId);
		$objPHPExcel->getActiveSheet()->setCellValue("B$i",$CoName);
	}
	$objPHPExcel->getActiveSheet()->setCellValue("C$i",$CfBrId);
	$objPHPExcel->getActiveSheet()->setCellValue("D$i",$branch_name);
	$i++;
}

$objPHPExcel->getActiveSheet()->setTitle('Course Code Reference');


header('Content-Type: application/vnd.ms-excel');

header('Content-Disposition: attachment;filename="PatternExcelTemplate.xls" ');

header('Cache-Control: max-age=0');
$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
$objWriter->save('php://output');
