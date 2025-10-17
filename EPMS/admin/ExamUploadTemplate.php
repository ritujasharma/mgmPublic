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

$titles = array("Faculty", "Course", "Branch", "Exam Sr No.", "Exam Code", "Exam Name", "Total Subjects", "Total Marks", "Minimum Credits", "Maximum Credits", "Passing Percentage", "Distinction Percentage", "First Class Percentage", "Higher Second Class Percentage", "Second Class Percentage", "Evaluation Criteria", "Evaluation Deviation (%)", "College Level Exam", "Allow Lateral Entry", "Is Professional Internship?", "Revaluation Available or Not?", "Division for 1st Attempt pass? ", "Division for 1st Attempt Marks", "Revaluation Subjects Count", "Revaluation Threshold (%)", "Class Improvement", "Totalling Level", "Is Convocation","Appear All Subject If Failed");
$objPHPExcel->getActiveSheet()->fromArray($titles, NULL, 'A1');

$subtitles = array("0", "1", "2", "3", "4", "5", "6", "7", "8(optional)", "9(optional)", "10", "11", "12", "13", "14", "15(optional)", "16(optional)", "17(Y/N)", "18(Y/N)", "19(Y/N)", "20(Y/N)(optional)", "21(optional)", "22(optional)", "23(optional)", "24(optional)", "25(optional)", "26(optional)","27(Y/N)(optional)", "28(Y/N)(optional)" );
$objPHPExcel->getActiveSheet()->fromArray($subtitles, NULL, 'A2');

if ($_POST['ErrorStatus'] == '1') {
    $ArrFcCode = explode(',', $_POST['ArrFcCode']); //a
    $ArrEmCoCode = explode(',', $_POST['ArrEmCoCode']); //b
    $ArrCfBrId = explode(',', $_POST['ArrCfBrId']); // c
    $ArrEmSrNo = explode(',', $_POST['ArrEmSrNo']); // d
    $ArrEmCode = explode(',', $_POST['ArrEmCode']); // e
    $ArrEmName = explode(',', $_POST['ArrEmName']); // f
    $ArrEmTotSub = explode(',', $_POST['ArrEmTotSub']); // g
    $ArrEmMaxTot = explode(',', $_POST['ArrEmMaxTot']); // h
    $ArrEmMinCr = explode(',', $_POST['ArrEmMinCr']); // i
    $ArrEmMaxCr = explode(',', $_POST['ArrEmMaxCr']); // j
    $ArrEmPassPC = explode(',', $_POST['ArrEmPassPC']); // k

    $ArrDisPer = explode(',', $_POST['ArrDisPer']); // l
    $ArrFcPer = explode(',', $_POST['ArrFcPer']); // m
    $ArrHScPer = explode(',', $_POST['ArrHScPer']); // n
    $ArrScPer = explode(',', $_POST['ArrScPer']); // o

    $ArrEmVal = explode(',', $_POST['ArrEmVal']); // p
    $ArrEmValDev = explode(',', $_POST['ArrEmValDev']); // q
    $ArrEmColg = explode(',', $_POST['ArrEmColg']); // r
    $ArrEmLatEntry = explode(',', $_POST['ArrEmLatEntry']); // s
    $ArrCfIntrnShpExam = explode(',', $_POST['ArrCfIntrnShpExam']); // t
    $ArrCfIsReval = explode(',', $_POST['ArrCfIsReval']); // u
    $ArrEmDivFirstAtt = explode(',', $_POST['ArrEmDivFirstAtt']); // v
    $ArrEmDivFirstMrk = explode(',', $_POST['ArrEmDivFirstMrk']); // w
    $ArrRevalEsCount = explode(',', $_POST['ArrRevalEsCount']); // x
    $ArrRevalThreshold = explode(',', $_POST['ArrRevalThreshold']); // y
    $ArrCfIsImprov = explode(',', $_POST['ArrCfIsImprov']); // z
    $ArrCfTotLvl = explode(',', $_POST['ArrCfTotLvl']); // AA
    $ArrEmConv = explode(',', $_POST['ArrEmConv']); // AB
    $ArrEmSpFlag = explode(',', $_POST['ArrEmSpFlag']); // AC

    $j=3;
    foreach(array_keys($ArrFcCode) as $i) {
        
        $objPHPExcel->getActiveSheet()->setCellValue("A$j",$ArrFcCode[$i]);
        $objPHPExcel->getActiveSheet()->setCellValue("B$j",$ArrEmCoCode[$i]);
        $objPHPExcel->getActiveSheet()->setCellValue("C$j",$ArrCfBrId[$i]);
        $objPHPExcel->getActiveSheet()->setCellValue("D$j",$ArrEmSrNo[$i]);
        $objPHPExcel->getActiveSheet()->setCellValue("E$j",$ArrEmCode[$i]);
        $objPHPExcel->getActiveSheet()->setCellValue("F$j",$ArrEmName[$i]);
        $objPHPExcel->getActiveSheet()->setCellValue("G$j",$ArrEmTotSub[$i]);
        $objPHPExcel->getActiveSheet()->setCellValue("H$j",$ArrEmMaxTot[$i]);
        $objPHPExcel->getActiveSheet()->setCellValue("I$j",$ArrEmMinCr[$i]);
        $objPHPExcel->getActiveSheet()->setCellValue("J$j",$ArrEmMaxCr[$i]);
        $objPHPExcel->getActiveSheet()->setCellValue("K$j",$ArrEmPassPC[$i]);

        $objPHPExcel->getActiveSheet()->setCellValue("L$j",$ArrDisPer[$i]);
        $objPHPExcel->getActiveSheet()->setCellValue("M$j",$ArrFcPer[$i]);
        $objPHPExcel->getActiveSheet()->setCellValue("N$j",$ArrHScPer[$i]);
        $objPHPExcel->getActiveSheet()->setCellValue("O$j",$ArrScPer[$i]);

        $objPHPExcel->getActiveSheet()->setCellValue("P$j",$ArrEmVal[$i]);
        $objPHPExcel->getActiveSheet()->setCellValue("Q$j",$ArrEmValDev[$i]);
        $objPHPExcel->getActiveSheet()->setCellValue("R$j",$ArrEmColg[$i]);
        $objPHPExcel->getActiveSheet()->setCellValue("S$j",$ArrEmLatEntry[$i]);
        $objPHPExcel->getActiveSheet()->setCellValue("T$j",$ArrCfIntrnShpExam[$i]);
        $objPHPExcel->getActiveSheet()->setCellValue("U$j",$ArrCfIsReval[$i]);
        $objPHPExcel->getActiveSheet()->setCellValue("V$j",$ArrEmDivFirstAtt[$i]);
        $objPHPExcel->getActiveSheet()->setCellValue("W$j",$ArrEmDivFirstMrk[$i]);
        $objPHPExcel->getActiveSheet()->setCellValue("X$j",$ArrRevalEsCount[$i]);
        $objPHPExcel->getActiveSheet()->setCellValue("Y$j",$ArrRevalThreshold[$i]);
        $objPHPExcel->getActiveSheet()->setCellValue("Z$j",$ArrCfIsImprov[$i]);
        $objPHPExcel->getActiveSheet()->setCellValue("AA$j",$ArrCfTotLvl[$i]);
        $objPHPExcel->getActiveSheet()->setCellValue("AB$j",$ArrEmConv[$i]);
        $objPHPExcel->getActiveSheet()->setCellValue("AC$j",$ArrEmSpFlag[$i]);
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
foreach ($Letter as $key => $value) {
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

$row = 3; // 1-based index
while($data = farray_fetch($Qry)) {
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
for($col = 'A'; $col !== 'D'; $col++)
{
    $objPHPExcel->getActiveSheet()->getColumnDimension($col)->setAutoSize(true);
}
$sql = "SELECT CoName,CfCoId,CfFcId FROM " .TABLE_COURSES. " WHERE EntryStat='1' ORDER BY CfFcId";
$Qry = fexecute($sql);

$row = 3; // 1-based index
while($data = farray_fetch($Qry)) {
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
for($col = 'A'; $col !== 'D'; $col++)
{
    $objPHPExcel->getActiveSheet()->getColumnDimension($col)->setAutoSize(true);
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
New Sheet, Evaluation Criteria
**********************************/
$objPHPExcel->createSheet();

$objPHPExcel->setActiveSheetIndex(4);

$Letter = ['A','B'];
foreach ($Letter as $key => $value) {
    $objPHPExcel->getActiveSheet()->getStyle($value.'1')->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->getStyle($value.'1')->getFont()->setSize(14);
}
$Heading = ['Evaluation Criteria','Evaluation Criteria Id'];
foreach ($Heading as $key => $value)
{
    $objPHPExcel->getActiveSheet()->setCellValue($Letter[$key].'1', $value);
}

/*Rename sheet*/
$objPHPExcel->getActiveSheet()->setTitle('Evaluation Criteria');

// to adjust auto width
for($col = 'A'; $col !== 'C'; $col++)
{
    $objPHPExcel->getActiveSheet()->getColumnDimension($col)->setAutoSize(true);
}

$sql = "SELECT EvalCritName,EvalCritId FROM EvalCritMaster WHERE EvalCritStat='1'";
$Qry = fexecute($sql);

$row = 3; // 1-based index
while($data = farray_fetch($Qry)) {
    extract($data);
    $col = 0;
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col, $row, $EvalCritName);
        $col++;
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col, $row, $EvalCritId);
    $row++;
}

/*********************************
New Sheet, Class Improvement
**********************************/
$objPHPExcel->createSheet();

$objPHPExcel->setActiveSheetIndex(5);

$Letter = ['A','B'];
foreach ($Letter as $key => $value) {
    $objPHPExcel->getActiveSheet()->getStyle($value.'1')->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->getStyle($value.'1')->getFont()->setSize(14);
}
$Heading = ['Class Improvement','Class Improvement Id'];
foreach ($Heading as $key => $value)
{
    $objPHPExcel->getActiveSheet()->setCellValue($Letter[$key].'1', $value);
}

/*Rename sheet*/
$objPHPExcel->getActiveSheet()->setTitle('Class Improvement');

// to adjust auto width
for($col = 'A'; $col !== 'C'; $col++)
{
    $objPHPExcel->getActiveSheet()->getColumnDimension($col)->setAutoSize(true);
}

$sql = "SELECT CdDesc,CdId from " .TABLE_CODES. " where CdType='CL_IMP'";
$Qry = fexecute($sql);

$row = 3; // 1-based index
while($data = farray_fetch($Qry)) {
    extract($data);
    $col = 0;
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col, $row, $CdDesc);
        $col++;
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col, $row, $CdId);
    $row++;
}

/*********************************
New Sheet, Totalling Level
**********************************/
$objPHPExcel->createSheet();

$objPHPExcel->setActiveSheetIndex(6);

$Letter = ['A','B'];
foreach ($Letter as $key => $value) {
    $objPHPExcel->getActiveSheet()->getStyle($value.'1')->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->getStyle($value.'1')->getFont()->setSize(14);
}
$Heading = ['Totalling Level','Totalling Level Id'];
foreach ($Heading as $key => $value)
{
    $objPHPExcel->getActiveSheet()->setCellValue($Letter[$key].'1', $value);
}

/*Rename sheet*/
$objPHPExcel->getActiveSheet()->setTitle('Totalling Level');

// to adjust auto width
for($col = 'A'; $col !== 'C'; $col++)
{
    $objPHPExcel->getActiveSheet()->getColumnDimension($col)->setAutoSize(true);
}

$sql = "SELECT CdDesc,CdId from " .TABLE_CODES. " where CdType='EmTotLvl'";
$Qry = fexecute($sql);

$row = 3; // 1-based index
while($data = farray_fetch($Qry)) {
    extract($data);
    $col = 0;
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col, $row, $CdDesc);
        $col++;
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col, $row, $CdId);
    $row++;
}

/* Redirect output to a client’s web browser (Excel5)*/
 header('Content-Type: application/vnd.ms-excel');
 header('Content-Disposition: attachment;filename="ExamUpload.xls"');
 header('Cache-Control: max-age=0');
 $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
 $objWriter->save('php://output');
?>
