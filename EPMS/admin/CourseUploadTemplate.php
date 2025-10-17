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

$titles = array("Faculty", "Course Level", "Course Code", "Course Name", "Course Short Name", "Pattern", "No. of Years", "Max Years", "Max Sessions", "Carry Forward Marks", "Course Type", "Course Category", "Seat No. Generation", "Valuation By", "Admission Mode", "Course Medium", "Exam Department?", "Academic Department?", "Eligibility Department?","Scale Down % If Applicable","Custom Earned Credit?");
$objPHPExcel->getActiveSheet()->fromArray($titles, NULL, 'A1');

$subtitles = array("0", "1", "2", "3", "4", "5 (Y/S/M) ", "6", "7", "8", "9(Y/N)", "10(Regular/Distance)", "11", "12(Y/N) Carry forword/Not", "13", "14( use comma )", "15( use comma )", "16(Optional)(Y/N)", "17(Optional)(Y/N)", "18(Optional)(Y/N)","19(Optional)","20(Optional)(Y/N)");
$objPHPExcel->getActiveSheet()->fromArray($subtitles, NULL, 'A2');

if ($_POST['ErrorStatus'] == '1')
{
    $ArrCfFcId = explode(',', $_POST['ArrCfFcId']); //a
    $ArrCfLevelId = explode(',', $_POST['ArrCfLevelId']); //b
    $ArrCoCode = explode(',', $_POST['ArrCoCode']); // c
    $ArrCoName = explode(',', $_POST['ArrCoName']); // d
    $ArrCfCoShName = explode(',', $_POST['ArrCfCoShName']); // e
    $ArrCoPattern = explode(',', $_POST['ArrCoPattern']); // f
    $ArrCoYears = explode(',', $_POST['ArrCoYears']); // g
    $ArrCoMaxYr = explode(',', $_POST['ArrCoMaxYr']); // h
    $ArrCoMaxSn = explode(',', $_POST['ArrCoMaxSn']); // i
    $ArrCfCaryFrwrd = explode(',', $_POST['ArrCfCaryFrwrd']); // j
    $ArrCoRegDist = explode(',', $_POST['ArrCoRegDist']); // k

    $ArrCoCate = explode(',', $_POST['ArrCoCate']); // l
    $ArrCoSeatNo = explode(',', $_POST['ArrCoSeatNo']); // m
    $ArrCoMarkList = explode(',', $_POST['ArrCoMarkList']); // n
    $ArrCoAdmMode = explode('|', $_POST['ArrCoAdmMode']); // o

    $ArrCoMediums = explode('|', $_POST['ArrCoMediums']); // p
    $ArrIsExamDept = explode(',', $_POST['ArrIsExamDept']); // q
    $ArrIsAcadDept = explode(',', $_POST['ArrIsAcadDept']); // r
    $ArrIsElgDept = explode(',', $_POST['ArrIsElgDept']); // s
    $ArrIsScaleDown = explode(',', $_POST['ArrIsScaleDown']); // t
    $ArrCoCalEC = explode(',', $_POST['ArrCoCalEC']); // u

    $j=3;
    foreach(array_keys($ArrCfFcId) as $i) {
        
        $objPHPExcel->getActiveSheet()->setCellValue("A$j",$ArrCfFcId[$i]);
        $objPHPExcel->getActiveSheet()->setCellValue("B$j",$ArrCfLevelId[$i]);
        $objPHPExcel->getActiveSheet()->setCellValue("C$j",$ArrCoCode[$i]);
        $objPHPExcel->getActiveSheet()->setCellValue("D$j",$ArrCoName[$i]);
        $objPHPExcel->getActiveSheet()->setCellValue("E$j",$ArrCfCoShName[$i]);
        $objPHPExcel->getActiveSheet()->setCellValue("F$j",$ArrCoPattern[$i]);
        $objPHPExcel->getActiveSheet()->setCellValue("G$j",$ArrCoYears[$i]);
        $objPHPExcel->getActiveSheet()->setCellValue("H$j",$ArrCoMaxYr[$i]);
        $objPHPExcel->getActiveSheet()->setCellValue("I$j",$ArrCoMaxSn[$i]);
        $objPHPExcel->getActiveSheet()->setCellValue("J$j",$ArrCfCaryFrwrd[$i]);
        $objPHPExcel->getActiveSheet()->setCellValue("K$j",$ArrCoRegDist[$i]);

        $objPHPExcel->getActiveSheet()->setCellValue("L$j",$ArrCoCate[$i]);
        $objPHPExcel->getActiveSheet()->setCellValue("M$j",$ArrCoSeatNo[$i]);
        $objPHPExcel->getActiveSheet()->setCellValue("N$j",$ArrCoMarkList[$i]);
        $objPHPExcel->getActiveSheet()->setCellValue("O$j",$ArrCoAdmMode[$i]);

        $objPHPExcel->getActiveSheet()->setCellValue("P$j",$ArrCoMediums[$i]);
        $objPHPExcel->getActiveSheet()->setCellValue("Q$j",$ArrIsExamDept[$i]);
        $objPHPExcel->getActiveSheet()->setCellValue("R$j",$ArrIsAcadDept[$i]);
        $objPHPExcel->getActiveSheet()->setCellValue("S$j",$ArrIsElgDept[$i]);
        $objPHPExcel->getActiveSheet()->setCellValue("T$j",$ArrIsScaleDown[$i]);
        $objPHPExcel->getActiveSheet()->setCellValue("U$j",$ArrCoCalEC[$i]);
        $j++;
    }
}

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

for($col = 'A'; $col !== 'C'; $col++)
{
    $objPHPExcel->getActiveSheet()->getColumnDimension($col)->setAutoSize(true);
}
$SqlFaculty = "SELECT FcDesc,CfFacId FROM " .TABLE_FACULTY. " WHERE EntryStat='1'";
$QryFaculty = fexecute($SqlFaculty);

$row = 3;
while($FacultyData = farray_fetch($QryFaculty))
{
    extract($FacultyData);
    $col = 0;
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col, $row, $FcDesc);
        $col++;
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col, $row, $CfFacId);
    $row++;
}

/*********************************
 Create a new worksheet, Course Levels
**********************************/
$objPHPExcel->createSheet();

$objPHPExcel->setActiveSheetIndex(2);
$Letter = ['A','B'];
foreach ($Letter as $key => $value)
{
    $objPHPExcel->getActiveSheet()->getStyle($value.'1')->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->getStyle($value.'1')->getFont()->setSize(14);
}
$Heading = ['Course Level','Course Level Id'];
foreach ($Heading as $key => $value)
{
    $objPHPExcel->getActiveSheet()->setCellValue($Letter[$key].'1', $value);
}
/*Rename sheet*/
$objPHPExcel->getActiveSheet()->setTitle('Course Levels');

for($col = 'A'; $col !== 'C'; $col++)
{
    $objPHPExcel->getActiveSheet()->getColumnDimension($col)->setAutoSize(true);
}
$CourseLvl = "SELECT LevelDesc,LevelId FROM " .TABLE_COURSE_LEVEL. " WHERE EntryStat='E'";
$CLQry = fexecute($CourseLvl);

$row = 3;
while($CoLdata = mysqli_fetch_assoc($CLQry))
{
    extract($CoLdata);
    $col = 0;
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col, $row, $LevelDesc);
         $col++;
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col, $row, $LevelId);
    $row++;
}


/*********************************
 Create a new worksheet, Pattern
**********************************/
$objPHPExcel->createSheet();

$objPHPExcel->setActiveSheetIndex(3);
$Letter = ['A','B'];
foreach ($Letter as $key => $value)
{
    $objPHPExcel->getActiveSheet()->getStyle($value.'1')->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->getStyle($value.'1')->getFont()->setSize(14);
}
$Heading = ['Pattern','Value'];
foreach ($Heading as $key => $value)
{
    $objPHPExcel->getActiveSheet()->setCellValue($Letter[$key].'1', $value);
}
/*Rename sheet*/
$objPHPExcel->getActiveSheet()->setTitle('Pattern');

for($col = 'A'; $col !== 'C'; $col++)
{
    $objPHPExcel->getActiveSheet()->getColumnDimension($col)->setAutoSize(true);
}

$ArrPattern = array("Yearly", "Semester", "Monthly");
$ArrPatternVal = array("Y", "S", "M");

$row = 3; 
$col = 0;
foreach($ArrPattern as $key1=>$value)
{
    $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col, $row, $value);
    $row++;
}
$row = 3;
$col = 1;
foreach($ArrPatternVal as $key1=>$value)
{
    $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col, $row, $value);
    $row++;
}

/*********************************
 Create a new worksheet, Course Category
**********************************/
$objPHPExcel->createSheet();

$objPHPExcel->setActiveSheetIndex(4);
$Letter = ['A','B'];
foreach ($Letter as $key => $value)
{
    $objPHPExcel->getActiveSheet()->getStyle($value.'1')->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->getStyle($value.'1')->getFont()->setSize(14);
}
$Heading = ['Course Category','Course Category Id'];
foreach ($Heading as $key => $value)
{
    $objPHPExcel->getActiveSheet()->setCellValue($Letter[$key].'1', $value);
}
/*Rename sheet*/
$objPHPExcel->getActiveSheet()->setTitle('Course Category');
for($col = 'A'; $col !== 'C'; $col++)
{
    $objPHPExcel->getActiveSheet()->getColumnDimension($col)->setAutoSize(true);
}

$CoCat = "SELECT CdDesc,CdId FROM " .TABLE_CODES. " where CdType='CO_CATE'";
$CoCatQry = fexecute($CoCat);

$row = 3;
while($CoCatdata = mysqli_fetch_assoc($CoCatQry))
{
    extract($CoCatdata);
    $col = 0;
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col, $row, $CdDesc);
        $col++;
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col, $row, $CdId);
    $row++;
}

/*********************************
 Create a new worksheet, Valuation By
**********************************/
$objPHPExcel->createSheet();

$objPHPExcel->setActiveSheetIndex(5);
$Letter = ['A','B'];
foreach ($Letter as $key => $value)
{
    $objPHPExcel->getActiveSheet()->getStyle($value.'1')->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->getStyle($value.'1')->getFont()->setSize(14);
}
$Heading = ['Valuation By','Valuation By Id'];
foreach ($Heading as $key => $value)
{
    $objPHPExcel->getActiveSheet()->setCellValue($Letter[$key].'1', $value);
}
/*Rename sheet*/
$objPHPExcel->getActiveSheet()->setTitle('Valuation By');

for($col = 'A'; $col !== 'C'; $col++)
{
    $objPHPExcel->getActiveSheet()->getColumnDimension($col)->setAutoSize(true);
}

$SqlValType = "SELECT CdDesc,CdId FROM " .TABLE_CODES. " where CdType='VALU_TYP'";
$ValTypeQry = fexecute($SqlValType);

$row = 3;
while($ValTypeData = mysqli_fetch_assoc($ValTypeQry))
{
    extract($ValTypeData);
    $col = 0;
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col, $row, $CdDesc);
        $col++;
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col, $row, $CdId);
    $row++;
}


/*********************************
 Create a new worksheet,  Admission Mode
**********************************/
$objPHPExcel->createSheet();

$objPHPExcel->setActiveSheetIndex(6);
$Letter = ['A','B'];
foreach ($Letter as $key => $value)
{
    $objPHPExcel->getActiveSheet()->getStyle($value.'1')->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->getStyle($value.'1')->getFont()->setSize(14);
}
$Heading = ['Admission Mode','Admission Mode Id'];
foreach ($Heading as $key => $value)
{
    $objPHPExcel->getActiveSheet()->setCellValue($Letter[$key].'1', $value);
}
/*Rename sheet*/
$objPHPExcel->getActiveSheet()->setTitle('Admission Mode');

for($col = 'A'; $col !== 'C'; $col++)
{
    $objPHPExcel->getActiveSheet()->getColumnDimension($col)->setAutoSize(true);
}

$SqlAdmMode = "SELECT CdDesc,CdId FROM " .TABLE_CODES. " where CdType='ADM_TYPE'";
$AdmModeQry = fexecute($SqlAdmMode);

$row = 3;
while($AdmModeData = mysqli_fetch_assoc($AdmModeQry))
{
    extract($AdmModeData);
    $col = 0;
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col, $row, $CdDesc);
        $col++;
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col, $row, $CdId);
    $row++;
}

/*********************************
 Create a new worksheet,  Language ids
**********************************/
$objPHPExcel->createSheet();

$objPHPExcel->setActiveSheetIndex(7);
$Letter = ['A','B'];
foreach ($Letter as $key => $value)
{
    $objPHPExcel->getActiveSheet()->getStyle($value.'1')->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->getStyle($value.'1')->getFont()->setSize(14);
}
$Heading = ['Course Medium','Course Medium Id'];
foreach ($Heading as $key => $value)
{
    $objPHPExcel->getActiveSheet()->setCellValue($Letter[$key].'1', $value);
}
/*Rename sheet*/
$objPHPExcel->getActiveSheet()->setTitle('Course Medium');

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
header('Content-Disposition: attachment;filename="CourseUpload.xls"');
header('Cache-Control: max-age=0');
$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
$objWriter->save('php://output');
?>
