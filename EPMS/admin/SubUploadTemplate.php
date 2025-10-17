<?php  
$template = '1';
require_once("../shared/excel_common.php");

/* Create new PHPExcel object*/
$objPHPExcel = new PHPExcel();

for($col = 'A'; $col !== 'BZ'; $col++) {
    $objPHPExcel->getActiveSheet()
        ->getColumnDimension($col)
        ->setAutoSize(true);
}

/* Create a first sheet */
$objPHPExcel->setActiveSheetIndex(0);

$titles = array("Faculty","Course","Branch","Exam","Subject Code","Subject Name","Passing Marks","Total Marks","Distinction Marks","Credits","Print Sequence","Subject Medium","Option Codes","College Level Subject","Not Count In Grand Total","Non Core Subject","Is LMS?","Must Pass?","End Of Hierarchy","Is Exam?","Is Revaluation?","Is Answersheet?");
$objPHPExcel->getActiveSheet()->fromArray($titles, NULL, 'A1');

$subtitles = array("0", "1", "2", "3", "4", "5", "6", "7", "8(Optional)", "9(Optional)", "10", "11 (Use Comma) (Optional) ", "12 (Optional)", "13 (Optional) (Y/N)", "14 (Optional) (Y/N)", "15 (Optional) (Y/N)", "16 (Optional) (Y/N)", "17 (Optional) (Y/N)", "18 (Optional) (Y/N)","19 (Optional) (Y/N)","20 (Optional) (Y/N)","21 (Optional) (Y/N)");
$objPHPExcel->getActiveSheet()->fromArray($subtitles, NULL, 'A2');

/*Rename sheet*/
$objPHPExcel->getActiveSheet()->setTitle('Enter Details');
    /*********************************
     Create a new worksheet, Faculty list
    **********************************/
    $objPHPExcel->createSheet();

    $objPHPExcel->setActiveSheetIndex(1);

    $Letter = ['A','B'];
    foreach ($Letter as $key => $value)
    {
        $objPHPExcel->getActiveSheet()->getStyle($value.'1')->getFont()->setBold(true);
        $objPHPExcel->getActiveSheet()->getStyle($value.'1')->getFont()->setSize(14);
    }
    $Heading = ['Faculty','Faculty Id'];
    foreach ($Heading as $key => $value)
    {
        $objPHPExcel->getActiveSheet()->setCellValue($Letter[$key].'1', $value);
    }
    /*Rename sheet*/
    $objPHPExcel->getActiveSheet()->setTitle('Faculty List');
    // to adjust auto width
    for($col = 'A'; $col !== 'C'; $col++)
    {
        $objPHPExcel->getActiveSheet()->getColumnDimension($col)->setAutoSize(true);
    }

    $sql = "SELECT FcDesc,CfFacId FROM " .TABLE_FACULTY. " WHERE EntryStat='1' ORDER BY CfFacId";
    $Qry = fexecute($sql);
    $row = 3;
    while($data = farray_fetch($Qry))
    {
        extract($data);
        $col = 0;
            $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col, $row, $FcDesc);
            $col++;
            $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col, $row, $CfFacId);
        $row++;
    }


	/*********************************
	 Create a new worksheet, Course list
	**********************************/
	$objPHPExcel->createSheet();

	$objPHPExcel->setActiveSheetIndex(2);

	$Letter = ['A','B','C'];
	foreach ($Letter as $key => $value) {
	    $objPHPExcel->getActiveSheet()->getStyle($value.'1')->getFont()->setBold(true);
	    $objPHPExcel->getActiveSheet()->getStyle($value.'1')->getFont()->setSize(14);
	}

    $Heading = ['Course','Course Id','Faculty Id'];
    foreach ($Heading as $key => $value)
    {
        $objPHPExcel->getActiveSheet()->setCellValue($Letter[$key].'1', $value);
    }

	/*Rename sheet*/
	$objPHPExcel->getActiveSheet()->setTitle('Courses List');

	// to adjust auto width
	for($col = 'A'; $col !== 'D'; $col++) {
	    $objPHPExcel->getActiveSheet()->getColumnDimension($col)->setAutoSize(true);
	}
	$sql = "SELECT CoName,CfCoId,CfFcId FROM " .TABLE_COURSES. " WHERE EntryStat='1' ORDER BY CfFcId";
	$Qry = fexecute($sql);

	$row = 3; // 1-based index
	while($data = farray_fetch($Qry))
	{
	    extract($data);
	    $col = 0;
	        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col, $row, $CoName);
	        $col++;
	        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col, $row, $CfCoId);
	        $col++;
	        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col, $row, $CfFcId);
	    $row++;
	}

	/*********************************
	New Sheet, Branch
	**********************************/
	$objPHPExcel->createSheet();

	$objPHPExcel->setActiveSheetIndex(3);

	$Letter = ['A','B','C'];
	foreach ($Letter as $key => $value) {
	    $objPHPExcel->getActiveSheet()->getStyle($value.'1')->getFont()->setBold(true);
	    $objPHPExcel->getActiveSheet()->getStyle($value.'1')->getFont()->setSize(14);
	}
	$Heading = ['Branch','Branch Id','Course Id'];
    foreach ($Heading as $key => $value)
    {
        $objPHPExcel->getActiveSheet()->setCellValue($Letter[$key].'1', $value);
    }

	/*Rename sheet*/
	$objPHPExcel->getActiveSheet()->setTitle('Branch');

	// to adjust auto width
	for($col = 'A'; $col !== 'D'; $col++) {
	    $objPHPExcel->getActiveSheet()
	        ->getColumnDimension($col)
	        ->setAutoSize(true);
	}


	$sql = "SELECT branch_name,CfBrId,CfCoId FROM " .TABLE_BRANCH. " WHERE IsActive='1'";
	$Qry = fexecute($sql);

	$row = 3; // 1-based index
	while($data = farray_fetch($Qry))
	{
	    extract($data);
	    $col = 0;
	        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col, $row, $branch_name);
	        $col++;
	        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col, $row, $CfBrId);
	        $col++;
	        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col, $row, $CfCoId);
	    $row++;
	}

	/*********************************
	New Sheet, Exam
	**********************************/
	$objPHPExcel->createSheet();

	$objPHPExcel->setActiveSheetIndex(4);

	$Letter = ['A','B','C'];
	foreach ($Letter as $key => $value) {
	    $objPHPExcel->getActiveSheet()->getStyle($value.'1')->getFont()->setBold(true);
	    $objPHPExcel->getActiveSheet()->getStyle($value.'1')->getFont()->setSize(14);
	}
	$Heading = ['Exam','Exam Id','Branch Id'];
    foreach ($Heading as $key => $value)
    {
        $objPHPExcel->getActiveSheet()->setCellValue($Letter[$key].'1', $value);
    }

	/*Rename sheet*/
	$objPHPExcel->getActiveSheet()->setTitle('Exam');

	// to adjust auto width
	for($col = 'A'; $col !== 'D'; $col++) {
	    $objPHPExcel->getActiveSheet()
	        ->getColumnDimension($col)
	        ->setAutoSize(true);
	}


	$sql = "SELECT EmName,EmId,CfBrId FROM " .TABLE_EXAMS. " WHERE EntryStat='1'";
	$Qry = fexecute($sql);

	$row = 3; // 1-based index
	while($data = farray_fetch($Qry))
	{
	    extract($data);
	    $col = 0;
	        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col, $row, $EmName);
	        $col++;
	        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col, $row, $EmId);
	        $col++;
	        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col, $row, $CfBrId);
	    $row++;
	}

	/*********************************
	 Create a new worksheet,  Language ids
	**********************************/
	$objPHPExcel->createSheet();

	$objPHPExcel->setActiveSheetIndex(5);

	$Letter = ['A','B'];
	foreach ($Letter as $key => $value) {
	    $objPHPExcel->getActiveSheet()->getStyle($value.'1')->getFont()->setBold(true);
	    $objPHPExcel->getActiveSheet()->getStyle($value.'1')->getFont()->setSize(14);
	}
	$Heading = ['Subject Medium','Subject Medium Id'];
    foreach ($Heading as $key => $value)
    {
        $objPHPExcel->getActiveSheet()->setCellValue($Letter[$key].'1', $value);
    }

	/*Rename sheet*/
	$objPHPExcel->getActiveSheet()->setTitle('Subject Medium');

	for($col = 'A'; $col !== 'C'; $col++) 
	{
		$objPHPExcel->getActiveSheet()->getColumnDimension($col)->setAutoSize(true);
	}

	$SqlCoMedium = "SELECT LangName,LangId FROM LanguageMaster";
	$MediumQry = fexecute($SqlCoMedium);

	$row = 3;
	while($CoMediumData = mysqli_fetch_assoc($MediumQry))
	{
	    extract($CoMediumData);
	    $col = 0;
	        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col, $row, $LangName);
	        $col++;
	        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col, $row, $LangId);
	    $row++;
	}

/* Redirect output to a client’s web browser (Excel5)*/
header('Content-Type: application/vnd.ms-excel');
header('Content-Disposition: attachment;filename="SubjectUpload.xls"');
header('Cache-Control: max-age=0');
$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
$objWriter->save('php://output');
?>
