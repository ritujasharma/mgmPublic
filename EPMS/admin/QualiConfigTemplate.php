<?php 
$template = '1';
require_once("../shared/excel_common.php");
require_once("../shared/table_config.php");
require_once("../shared/ParamConfig.php");

// 1 = session, 2= faculty, 3=course, 4=branch
$ElCoVal = explode(',', $_GET['data']);

$session = $ElCoVal[0];
$faculty = $ElCoVal[1];
$course = $ElCoVal[2];
$branch = $ElCoVal[3];
$exam = $ElCoVal[4];
$SnSrNo=get_val("select SnSrNo from Sessions where SnNo='$session' limit 1","SnSrNo");
$EmSrNo=get_val("select EmSrNo from Exams where EmId='$exam' limit 1","EmSrNo");


/* Create new PHPExcel object*/
$objPHPExcel = new PHPExcel();

for($col = 'A'; $col !== 'BZ'; $col++) {		
    $objPHPExcel->getActiveSheet()
        ->getColumnDimension($col)
        ->setAutoSize(true);
}

/* Create a first sheet */
$objPHPExcel->setActiveSheetIndex(0);

$titles = array("PRN/RG.No","Course Level","Course Name","Subject Name","Board/University","College / School Name ","Pass Year","Registration Number","Seat Number","Obtained Marks","Total Marks","Grade","CGPI","Class","Place");
$subtitles = array("0", "1", "2", "3", "4", "5", "6", "7", "8", "9", "10", "11", "12", "13", "14");
$objPHPExcel->getActiveSheet()->fromArray($subtitles, NULL, 'A2');

$objPHPExcel->getActiveSheet()->fromArray($titles, NULL, 'A1');

/*Rename sheet*/
$objPHPExcel->getActiveSheet()->setTitle('Enter Qualification Details');


/*********************************
 Create a new worksheet, Qualification list
**********************************/
$objPHPExcel->createSheet();

$objPHPExcel->setActiveSheetIndex(1);


$objPHPExcel->getActiveSheet()->getStyle('A1:B1')->getFont()->setBold(true);
$objPHPExcel->getActiveSheet()->getStyle('A1:B1')->getFont()->setSize(14);

$objPHPExcel->getActiveSheet()->setCellValue('B1', 'Id');
$objPHPExcel->getActiveSheet()->setCellValue('A1', 'Course Level');

/*Rename sheet*/
$objPHPExcel->getActiveSheet()->setTitle('Course Level');

for($col = 'A'; $col !== 'Z'; $col++) {
    $objPHPExcel->getActiveSheet()
        ->getColumnDimension($col)
        ->setAutoSize(true);
}

// Get Course Mapping
$condi = "AND ElgCoSnNo='$session' AND AdmCoId='$course' AND AdmBrId='$branch' AND AdmEmSrNo='$EmSrNo'";
$EliCorse = "SELECT ElgCoLevel,ElgCoId,ElgCoName FROM CoursesElg WHERE ElgCoStat='1' $condi";
$CQry = fexecute($EliCorse);
while($Codata = mysqli_fetch_assoc($CQry)) {
	extract($Codata);
	$ArrCoLvl[] = $ElgCoLevel;
	$ArrElgCoId[] = $ElgCoId; // Auto Id
	$ArrElgCoName[] = $ElgCoName;

}

if(SHOW_COURSE_FORMAT=='TEXT')
{
	$CourseLevel = "select LevelDesc,LevelId from ". TABLE_COURSE_LEVEL ." ORDER BY LevelSeq ";
}
else
{
	// Get Course Levels From Master
	$condition =" WHERE LevelId  in ( '" . implode($ArrCoLvl, "', '") . "' )  and EntryStat='E'";
	$CourseLevel = "select LevelDesc,LevelId from ". TABLE_COURSE_LEVEL ." ".$condition. " ORDER BY LevelSeq ";
}

$CLvlQry = fexecute($CourseLevel);
$row=3;
while($Codata = mysqli_fetch_assoc($CLvlQry)) {
    $col = 0;
    foreach($Codata as $key=>$value) {
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col, $row, $value);
        $col++;
    }
    $row++;
}

   

if(SHOW_COURSE_FORMAT=='COMBO')
{
	/*********************************
	 Create a new worksheet, Course Name list
	**********************************/
	$objPHPExcel->createSheet();

	$objPHPExcel->setActiveSheetIndex(2);


	$objPHPExcel->getActiveSheet()->getStyle('A1:B1')->getFont()->setBold(true);
	$objPHPExcel->getActiveSheet()->getStyle('A1:B1')->getFont()->setSize(14);

	$objPHPExcel->getActiveSheet()->setCellValue('B1', 'Id');
	$objPHPExcel->getActiveSheet()->setCellValue('A1', 'Course Name');

	/*Rename sheet*/
	$objPHPExcel->getActiveSheet()->setTitle('Course List');

	for($col = 'A'; $col !== 'Z'; $col++) {
	    $objPHPExcel->getActiveSheet()
	        ->getColumnDimension($col)
	        ->setAutoSize(true);
	}

	$row = 3;
	$col = 0;
	foreach($ArrElgCoName as $key=>$value) {
	    $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col, $row, $value);
	    $row++;
	}

	$row = 3;
	$col = 1;
	foreach($ArrElgCoId as $key=>$value) {
	    $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col, $row, $value);
	    $row++;
	}

}

if(SHOW_BOARD_OR_UNIVERSITY_FORMAT=='COMBO')
{

	/*********************************
	 Create a new worksheet,University Name list
	**********************************/
	$objPHPExcel->createSheet();

	$objPHPExcel->setActiveSheetIndex(2);


	$objPHPExcel->getActiveSheet()->getStyle('A1:B1')->getFont()->setBold(true);
	$objPHPExcel->getActiveSheet()->getStyle('A1:B1')->getFont()->setSize(14);

	$objPHPExcel->getActiveSheet()->setCellValue('B1', 'Id');
	$objPHPExcel->getActiveSheet()->setCellValue('A1', 'University-Board Name');

	/*Rename sheet*/
	$objPHPExcel->getActiveSheet()->setTitle('University-Board List');

	for($col = 'A'; $col !== 'Z'; $col++) {
	    $objPHPExcel->getActiveSheet()
	        ->getColumnDimension($col)
	        ->setAutoSize(true);
	}
	$Univsql="SELECT UnivBoardName,UnivBoardId FROM `UnivBoardMaster` where UnivBoardStat='1'";
	$UnivQry = fexecute($Univsql);
	$row=3;
	while($UnivData = mysqli_fetch_assoc($UnivQry)) {
	    $col = 0;
	    foreach($UnivData as $key=>$value) {
	        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col, $row, $value);
	        $col++;
	    }
	    $row++;
	}

}

/* Redirect output to a client’s web browser (Excel5)*/
header('Content-Type: application/vnd.ms-excel');
header('Content-Disposition: attachment;filename="QualificationDetail.xls"');
header('Cache-Control: max-age=0');
$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
$objWriter->save('php://output');
?>