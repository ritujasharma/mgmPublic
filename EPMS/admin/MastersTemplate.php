<?php  
$template = '1';
require_once("../shared/excel_common.php");

/* Create new PHPExcel object*/
$objPHPExcel = new PHPExcel();
/*********************************
 Create a new worksheet,  Language ids
**********************************/
$objPHPExcel->createSheet();

$objPHPExcel->setActiveSheetIndex(0);

$Letter = ['A','B'];
foreach ($Letter as $key => $value) {
    $objPHPExcel->getActiveSheet()->getStyle($value.'1')->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->getStyle($value.'1')->getFont()->setSize(14);
}
$Heading = ['Languages','Language Id'];
foreach ($Heading as $key => $value)
{
    $objPHPExcel->getActiveSheet()->setCellValue($Letter[$key].'1', $value);
}
/*Rename sheet*/
$objPHPExcel->getActiveSheet()->setTitle('Languages');

for($col = 'A'; $col !== 'C'; $col++)
{
    $objPHPExcel->getActiveSheet()->getColumnDimension($col)->setAutoSize(true);
}

$languages = "SELECT LangName,LangId FROM LanguageMaster";
$LangQry = fexecute($languages);

$row = 3; // 1-based index
while($Langdata = farray_fetch($LangQry))
{
    extract($Langdata);
    $col = 0;
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col, $row, $LangName);
        $col++;
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col, $row, $LangId);
    $row++;
}
/*********************************
 Create a new worksheet,  Domicile
**********************************/
$objPHPExcel->createSheet();

$objPHPExcel->setActiveSheetIndex(1);

$Letter = ['A','B'];
foreach ($Letter as $key => $value) {
    $objPHPExcel->getActiveSheet()->getStyle($value.'1')->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->getStyle($value.'1')->getFont()->setSize(14);
}
$Heading = ['Domicile','Domicile Id'];
foreach ($Heading as $key => $value)
{
    $objPHPExcel->getActiveSheet()->setCellValue($Letter[$key].'1', $value);
}

/*Rename sheet*/
$objPHPExcel->getActiveSheet()->setTitle('Domicile');

for($col = 'A'; $col !== 'C'; $col++)
{
    $objPHPExcel->getActiveSheet()->getColumnDimension($col)->setAutoSize(true);
}

$Domicile = "SELECT CdDesc,CdCode  from " .TABLE_CODES. " where CdType IN ('DO','FC')";
$DomicileQry = fexecute($Domicile);

$row = 3; // 1-based index
while($Domiciledata = farray_fetch($DomicileQry))
{
    extract($Domiciledata);
    $col = 0;
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col, $row, $CdDesc);
        $col++;
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col, $row, $CdCode);
    $row++;
}

/*********************************
 Create a new worksheet, Country list
**********************************/
$objPHPExcel->createSheet();

$objPHPExcel->setActiveSheetIndex(2);
$Letter = ['A','B'];
foreach ($Letter as $key => $value) {
    $objPHPExcel->getActiveSheet()->getStyle($value.'1')->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->getStyle($value.'1')->getFont()->setSize(14);
}
$Heading = ['Country','Country Id'];
foreach ($Heading as $key => $value)
{
    $objPHPExcel->getActiveSheet()->setCellValue($Letter[$key].'1', $value);
}

/*Rename sheet*/
$objPHPExcel->getActiveSheet()->setTitle('Country List');
for($col = 'A'; $col !== 'C'; $col++)
{
    $objPHPExcel->getActiveSheet()->getColumnDimension($col)->setAutoSize(true);
}

$Country = "SELECT CountryName,CountryId FROM " .TABLE_COUNTRYMASTER. " WHERE CountryStat='1'";
$CQry = fexecute($Country);

$row = 3; // 1-based index
while($Codata = farray_fetch($CQry))
{
    extract($Codata);
    $col = 0;
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col, $row, $CountryName);
        $col++;
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col, $row, $CountryId);
    $row++;
}

/*********************************
 Create a new worksheet, State list
**********************************/
$objPHPExcel->createSheet();

$objPHPExcel->setActiveSheetIndex(3);

$Letter = ['A','B'];
foreach ($Letter as $key => $value) {
    $objPHPExcel->getActiveSheet()->getStyle($value.'1')->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->getStyle($value.'1')->getFont()->setSize(14);
}
$Heading = ['State','State Code'];
foreach ($Heading as $key => $value)
{
    $objPHPExcel->getActiveSheet()->setCellValue($Letter[$key].'1', $value);
}

/*Rename sheet*/
$objPHPExcel->getActiveSheet()->setTitle('State List');

for($col = 'A'; $col !== 'C'; $col++)
{
    $objPHPExcel->getActiveSheet()->getColumnDimension($col)->setAutoSize(true);
}
$State = "SELECT StateName,StateId FROM " .TABLE_STATE. " WHERE StateStat='1'";
$SQry = fexecute($State);

$row = 3; // 1-based index
while($Statedata = farray_fetch($SQry))
{
    extract($Statedata);
    $col = 0;
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col, $row, $StateName);
        $col++;
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col, $row, $StateId);
    $row++;
}

/*********************************
 Create a new worksheet, District List
**********************************/
$objPHPExcel->createSheet();

$objPHPExcel->setActiveSheetIndex(4);
$Letter = ['A','B'];
foreach ($Letter as $key => $value) {
    $objPHPExcel->getActiveSheet()->getStyle($value.'1')->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->getStyle($value.'1')->getFont()->setSize(14);
}
$Heading = ['District','District Id'];
foreach ($Heading as $key => $value)
{
    $objPHPExcel->getActiveSheet()->setCellValue($Letter[$key].'1', $value);
}

/*Rename sheet*/
$objPHPExcel->getActiveSheet()->setTitle('District');

for($col = 'A'; $col !== 'C'; $col++)
{
    $objPHPExcel->getActiveSheet()->getColumnDimension($col)->setAutoSize(true);
}
$Districts = "SELECT DsName,CfDsId FROM " .TABLE_DISTRICT. " WHERE DsStat='1'";
$DisQry = fexecute($Districts);

$row = 3; // 1-based index
while($Disdata = farray_fetch($DisQry))
{
    extract($Disdata);
    $col = 0;
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col, $row, $DsName);
        $col++;
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col, $row, $CfDsId);
    $row++;
}

/*********************************
 Create a new worksheet, Town List
**********************************/
$objPHPExcel->createSheet();

$objPHPExcel->setActiveSheetIndex(5);
$Letter = ['A','B'];
foreach ($Letter as $key => $value) {
    $objPHPExcel->getActiveSheet()->getStyle($value.'1')->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->getStyle($value.'1')->getFont()->setSize(14);
}
$Heading = ['Town','Town Id'];
foreach ($Heading as $key => $value)
{
    $objPHPExcel->getActiveSheet()->setCellValue($Letter[$key].'1', $value);
}

/*Rename sheet*/
$objPHPExcel->getActiveSheet()->setTitle('Town');
for($col = 'A'; $col !== 'C'; $col++)
{
    $objPHPExcel->getActiveSheet()->getColumnDimension($col)->setAutoSize(true);
}

$Towns = "SELECT TnName,CfTnId FROM " .TABLE_TOWNS. " WHERE TnStat='1'";
$TownsQry = fexecute($Towns);

$row = 3; // 1-based index
while($TownsData = farray_fetch($TownsQry))
{
    extract($TownsData);
    $col = 0;
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col, $row, $TnName);
        $col++;
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col, $row, $CfTnId);
    $row++;
}

/*********************************
 Create a new worksheet, Religion
**********************************/
$objPHPExcel->createSheet();

$objPHPExcel->setActiveSheetIndex(6);

$Letter = ['A','B'];
foreach ($Letter as $key => $value) {
    $objPHPExcel->getActiveSheet()->getStyle($value.'1')->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->getStyle($value.'1')->getFont()->setSize(14);
}
$Heading = ['Religion','Religion Id'];
foreach ($Heading as $key => $value)
{
    $objPHPExcel->getActiveSheet()->setCellValue($Letter[$key].'1', $value);
}

/*Rename sheet*/
$objPHPExcel->getActiveSheet()->setTitle('Religion');

for($col = 'A'; $col !== 'C'; $col++)
{
    $objPHPExcel->getActiveSheet()->getColumnDimension($col)->setAutoSize(true);
}

$SqlReligion="SELECT ReligionName,ReligionId from ReligionMaster where ReligionStat='1' order by ReligionName";
$ReligionQry = fexecute($SqlReligion);

$row = 3; // 1-based index
while($Religiondata = farray_fetch($ReligionQry))
{
    extract($Religiondata);
    $col = 0;
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col, $row, $ReligionName);
        $col++;
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col, $row, $ReligionId);
    $row++;
}
/*********************************
 Create a new worksheet, Category
**********************************/
$objPHPExcel->createSheet();

$objPHPExcel->setActiveSheetIndex(7);
$Letter = ['A','B'];
foreach ($Letter as $key => $value) {
    $objPHPExcel->getActiveSheet()->getStyle($value.'1')->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->getStyle($value.'1')->getFont()->setSize(14);
}
$Heading = ['Category','Category Id'];
foreach ($Heading as $key => $value)
{
    $objPHPExcel->getActiveSheet()->setCellValue($Letter[$key].'1', $value);
}

/*Rename sheet*/
$objPHPExcel->getActiveSheet()->setTitle('Category');

for($col = 'A'; $col !== 'C'; $col++)
{
    $objPHPExcel->getActiveSheet()->getColumnDimension($col)->setAutoSize(true);
}

$CoCat = "SELECT CatName,CatId FROM " .TABLE_CATEMASTER. "";
$CoCatQry = fexecute($CoCat);

$row = 3; // 1-based index
while($CoCatdata = farray_fetch($CoCatQry))
{
    extract($CoCatdata);
    $col = 0;
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col, $row, $CatName);
        $col++;
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col, $row, $CatId);
    $row++;
}

/*********************************
 Create a new worksheet,  Admission Quota
**********************************/
$objPHPExcel->createSheet();

$objPHPExcel->setActiveSheetIndex(8);

$Letter = ['A','B'];
foreach ($Letter as $key => $value) {
    $objPHPExcel->getActiveSheet()->getStyle($value.'1')->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->getStyle($value.'1')->getFont()->setSize(14);
}
$Heading = ['Admission Quota','Admission Quota Id'];
foreach ($Heading as $key => $value)
{
    $objPHPExcel->getActiveSheet()->setCellValue($Letter[$key].'1', $value);
}

/*Rename sheet*/
$objPHPExcel->getActiveSheet()->setTitle('Admission Quota');

for($col = 'A'; $col !== 'C'; $col++)
{
    $objPHPExcel->getActiveSheet()->getColumnDimension($col)->setAutoSize(true);
}

$AdmsnQuota="SELECT `QuotaDscName`,`QuotaId` FROM `CtAdmsnQuota` WHERE `QuotaStat`='1' ORDER BY `QuotaSrNo`";
$AdmsnQuotaQry = fexecute($AdmsnQuota);

$row = 3; // 1-based index
while($AdmsnQuotaData = farray_fetch($AdmsnQuotaQry))
{
    extract($AdmsnQuotaData);
    $col = 0;
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col, $row, $QuotaDscName);
        $col++;
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col, $row, $QuotaId);
    $row++;
}

/*********************************
 Create a new worksheet,  Minority Type
**********************************/
$objPHPExcel->createSheet();

$objPHPExcel->setActiveSheetIndex(9);

$Letter = ['A','B'];
foreach ($Letter as $key => $value) {
    $objPHPExcel->getActiveSheet()->getStyle($value.'1')->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->getStyle($value.'1')->getFont()->setSize(14);
}
$Heading = ['Minority Type','Minority Type Id'];
foreach ($Heading as $key => $value)
{
    $objPHPExcel->getActiveSheet()->setCellValue($Letter[$key].'1', $value);
}

/*Rename sheet*/
$objPHPExcel->getActiveSheet()->setTitle('Minority Type');

for($col = 'A'; $col !== 'C'; $col++)
{
    $objPHPExcel->getActiveSheet()->getColumnDimension($col)->setAutoSize(true);
}

$MinTyp="SELECT CdDesc,CdId from " .TABLE_CODES. " where CdType='MIN_TYP' ORDER BY CdSeq";
$MinTypQry = fexecute($MinTyp);

$row = 3; // 1-based index
while($MinTypData = farray_fetch($MinTypQry))
{
    extract($MinTypData);
    $col = 0;
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col, $row, $CdDesc);
        $col++;
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col, $row, $CdId);
    $row++;
}

/*********************************
 Create a new worksheet,  Minority
**********************************/
$objPHPExcel->createSheet();

$objPHPExcel->setActiveSheetIndex(10);

$Letter = ['A','B'];
foreach ($Letter as $key => $value) {
    $objPHPExcel->getActiveSheet()->getStyle($value.'1')->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->getStyle($value.'1')->getFont()->setSize(14);
}
$Heading = ['Minority','Minority Id'];
foreach ($Heading as $key => $value)
{
    $objPHPExcel->getActiveSheet()->setCellValue($Letter[$key].'1', $value);
}

/*Rename sheet*/
$objPHPExcel->getActiveSheet()->setTitle('Minority');

for($col = 'A'; $col !== 'C'; $col++)
{
    $objPHPExcel->getActiveSheet()->getColumnDimension($col)->setAutoSize(true);
}

$SqlMinorityMaster="SELECT MinorityName,MinorityId FROM `MinorityMaster` WHERE MinorityStat='1'";
$MinoritypQry = fexecute($SqlMinorityMaster);

$row = 3; // 1-based index
while($MinorityData = farray_fetch($MinoritypQry))
{
    extract($MinorityData);
    $col = 0;
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col, $row, $MinorityName);
        $col++;
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col, $row, $MinorityId);
    $row++;
}


/*********************************
 Create a new worksheet,  Specially Abled Type
**********************************/
$objPHPExcel->createSheet();

$objPHPExcel->setActiveSheetIndex(11);

$Letter = ['A','B'];
foreach ($Letter as $key => $value) {
    $objPHPExcel->getActiveSheet()->getStyle($value.'1')->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->getStyle($value.'1')->getFont()->setSize(14);
}
$Heading = ['Specially Abled Type','Specially Abled Type Id'];
foreach ($Heading as $key => $value)
{
    $objPHPExcel->getActiveSheet()->setCellValue($Letter[$key].'1', $value);
}

/*Rename sheet*/
$objPHPExcel->getActiveSheet()->setTitle('Specially Abled Type');

for($col = 'A'; $col !== 'C'; $col++)
{
    $objPHPExcel->getActiveSheet()->getColumnDimension($col)->setAutoSize(true);
}

$SqlPhyHandMaster="SELECT PhyHandName,PhyHandId FROM `PhyHandMaster` WHERE PhyHandStat='1'";
$PhyHandQry = fexecute($SqlPhyHandMaster);

$row = 3; // 1-based index
while($PhyHandData = farray_fetch($PhyHandQry))
{
    extract($PhyHandData);
    $col = 0;
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col, $row, $PhyHandName);
        $col++;
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col, $row, $PhyHandId);
    $row++;
}


/*********************************
 Create a new worksheet,  Orphan Type
**********************************/
$objPHPExcel->createSheet();

$objPHPExcel->setActiveSheetIndex(12);

$Letter = ['A','B'];
foreach ($Letter as $key => $value) {
    $objPHPExcel->getActiveSheet()->getStyle($value.'1')->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->getStyle($value.'1')->getFont()->setSize(14);
}
$Heading = ['Orphan Type','Orphan Type Id'];
foreach ($Heading as $key => $value)
{
    $objPHPExcel->getActiveSheet()->setCellValue($Letter[$key].'1', $value);
}

/*Rename sheet*/
$objPHPExcel->getActiveSheet()->setTitle('Orphan Type');

for($col = 'A'; $col !== 'C'; $col++)
{
    $objPHPExcel->getActiveSheet()->getColumnDimension($col)->setAutoSize(true);
}

$sqlOrphan="SELECT CdDesc,CdId from " .TABLE_CODES. " where CdType='OrphanType' ORDER BY CdSeq";
$OrphanQry = fexecute($sqlOrphan);

$row = 3; // 1-based index
while($OrphanData = farray_fetch($OrphanQry))
{
    extract($OrphanData);
    $col = 0;
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col, $row, $CdDesc);
        $col++;
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col, $row, $CdId);
    $row++;
}


/*********************************
 Create a new worksheet,  Course Level
**********************************/
$objPHPExcel->createSheet();

$objPHPExcel->setActiveSheetIndex(13);

$Letter = ['A','B'];
foreach ($Letter as $key => $value) {
    $objPHPExcel->getActiveSheet()->getStyle($value.'1')->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->getStyle($value.'1')->getFont()->setSize(14);
}
$Heading = ['CourseLevel','CourseLevel Id'];
foreach ($Heading as $key => $value)
{
    $objPHPExcel->getActiveSheet()->setCellValue($Letter[$key].'1', $value);
}

/*Rename sheet*/
$objPHPExcel->getActiveSheet()->setTitle('CourseLevel');

for($col = 'A'; $col !== 'C'; $col++)
{
    $objPHPExcel->getActiveSheet()->getColumnDimension($col)->setAutoSize(true);
}

$CoLvl = "SELECT LevelName,LevelId FROM " .TABLE_COURSE_LEVEL. " WHERE EntryStat='E'";
$CoLvlQry = fexecute($CoLvl);

$row = 3; // 1-based index
while($CoLvlData = farray_fetch($CoLvlQry))
{
    extract($CoLvlData);
    $col = 0;
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col, $row, $LevelName);
        $col++;
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col, $row, $LevelId);
    $row++;
}

/*********************************
 Create a new worksheet,  Study Mode
**********************************/
$objPHPExcel->createSheet();

$objPHPExcel->setActiveSheetIndex(14);

$Letter = ['A','B'];
foreach ($Letter as $key => $value) {
    $objPHPExcel->getActiveSheet()->getStyle($value.'1')->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->getStyle($value.'1')->getFont()->setSize(14);
}
$Heading = ['Study Mode','Study Mode Id'];
foreach ($Heading as $key => $value)
{
    $objPHPExcel->getActiveSheet()->setCellValue($Letter[$key].'1', $value);
}

/*Rename sheet*/
$objPHPExcel->getActiveSheet()->setTitle('Study Mode');

for($col = 'A'; $col !== 'C'; $col++)
{
    $objPHPExcel->getActiveSheet()->getColumnDimension($col)->setAutoSize(true);
}

$sqlStuMode="SELECT CdDesc,CdId from " .TABLE_CODES. " where CdType='DAdmTyp' ORDER BY CdSeq";
$StuModeQry = fexecute($sqlStuMode);

$row = 3; // 1-based index
while($StuModeData = farray_fetch($StuModeQry))
{
    extract($StuModeData);
    $col = 0;
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col, $row, $CdDesc);
        $col++;
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col, $row, $CdId);
    $row++;
}


/*********************************
 Create a new worksheet, Faculty list
**********************************/
$objPHPExcel->createSheet();

$objPHPExcel->setActiveSheetIndex(15);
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

for($col = 'A'; $col !== 'C'; $col++)
{
    $objPHPExcel->getActiveSheet()->getColumnDimension($col)->setAutoSize(true);
}

$SQLFaculty = "SELECT FcDesc,CfFacId FROM " .TABLE_FACULTY. " WHERE EntryStat='1'";
$FacQry = fexecute($SQLFaculty);

$row = 3; // 1-based index
while($Facdata = farray_fetch($FacQry))
{
    extract($Facdata);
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

$objPHPExcel->setActiveSheetIndex(16);

$Letter = ['A','B'];
foreach ($Letter as $key => $value) {
    $objPHPExcel->getActiveSheet()->getStyle($value.'1')->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->getStyle($value.'1')->getFont()->setSize(14);
}
$Heading = ['Course','Course Id'];
foreach ($Heading as $key => $value)
{
    $objPHPExcel->getActiveSheet()->setCellValue($Letter[$key].'1', $value);
}

/*Rename sheet*/
$objPHPExcel->getActiveSheet()->setTitle('Courses List');

// to adjust auto width
for($col = 'A'; $col !== 'C'; $col++)
{
    $objPHPExcel->getActiveSheet()->getColumnDimension($col)->setAutoSize(true);
}
$coursessql = "SELECT CoName,CfCoId FROM " .TABLE_COURSES. " WHERE EntryStat='1'";
$coursesQry = fexecute($coursessql);

$row = 3; // 1-based index
while($coursesdata = farray_fetch($coursesQry))
{
    extract($coursesdata);
    $col = 0;
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col, $row, $CoName);
        $col++;
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col, $row, $CfCoId);
    $row++;
}

/*********************************
New Sheet, Branch
**********************************/

$objPHPExcel->createSheet();

$objPHPExcel->setActiveSheetIndex(17);

$Letter = ['A','B'];
foreach ($Letter as $key => $value) {
    $objPHPExcel->getActiveSheet()->getStyle($value.'1')->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->getStyle($value.'1')->getFont()->setSize(14);
}
$Heading = ['Branch','Branch Id'];
foreach ($Heading as $key => $value)
{
    $objPHPExcel->getActiveSheet()->setCellValue($Letter[$key].'1', $value);
}

/*Rename sheet*/
$objPHPExcel->getActiveSheet()->setTitle('Branch');

// to adjust auto width
for($col = 'A'; $col !== 'C'; $col++)
{
    $objPHPExcel->getActiveSheet()->getColumnDimension($col)->setAutoSize(true);
}
$Branchsql = "SELECT branch_name,CfBrId FROM " .TABLE_BRANCH. " WHERE IsActive='1' AND EntryStat='1'";
$BranchQry = fexecute($Branchsql);

$row = 3; // 1-based index
while($Branchdata = farray_fetch($BranchQry))
{
    extract($Branchdata);
    $col = 0;
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col, $row, $branch_name);
        $col++;
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col, $row, $CfBrId);
    $row++;
}

/*********************************
New Sheet, College List
**********************************/

$objPHPExcel->createSheet();

$objPHPExcel->setActiveSheetIndex(18);

$Letter = ['A','B'];
foreach ($Letter as $key => $value) {
    $objPHPExcel->getActiveSheet()->getStyle($value.'1')->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->getStyle($value.'1')->getFont()->setSize(14);
}
$Heading = ['College','College Id'];
foreach ($Heading as $key => $value)
{
    $objPHPExcel->getActiveSheet()->setCellValue($Letter[$key].'1', $value);
}

/*Rename sheet*/
$objPHPExcel->getActiveSheet()->setTitle('College');

// to adjust auto width
for($col = 'A'; $col !== 'C'; $col++)
{
    $objPHPExcel->getActiveSheet()->getColumnDimension($col)->setAutoSize(true);
}
$CollegeSql = "SELECT `CgName`,`CgId` FROM `".TABLE_COLLEGE."` WHERE `EntryStat`='1'";
$CollegeQry = fexecute($CollegeSql);

$row = 3; // 1-based index
while($CollegeData = farray_fetch($CollegeQry))
{
    extract($CollegeData);
    $col = 0;
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col, $row, $CgName);
        $col++;
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col, $row, $CgId);
    $row++;
}

/*********************************
New Sheet, Exams List
**********************************/

$objPHPExcel->createSheet();

$objPHPExcel->setActiveSheetIndex(19);

$Letter = ['A','B'];
foreach ($Letter as $key => $value) {
    $objPHPExcel->getActiveSheet()->getStyle($value.'1')->getFont()->setBold(true);
    $objPHPExcel->getActiveSheet()->getStyle($value.'1')->getFont()->setSize(14);
}
$Heading = ['Exams','Exams Id'];
foreach ($Heading as $key => $value)
{
    $objPHPExcel->getActiveSheet()->setCellValue($Letter[$key].'1', $value);
}

/*Rename sheet*/
$objPHPExcel->getActiveSheet()->setTitle('Exams');

// to adjust auto width
for($col = 'A'; $col !== 'C'; $col++)
{
    $objPHPExcel->getActiveSheet()->getColumnDimension($col)->setAutoSize(true);
}

$ExamSql = "SELECT `EmName`,`EmId` FROM `".TABLE_EXAMS."` WHERE `EntryStat`='1'";
$ExamQry = fexecute($ExamSql);

$row = 3; // 1-based index
while($ExamData = farray_fetch($ExamQry))
{
    extract($ExamData);
    $col = 0;
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col, $row, $EmName);
        $col++;
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col, $row, $EmId);
    $row++;
}


/* Redirect output to a client’s web browser (Excel5)*/
header('Content-Type: application/vnd.ms-excel');
header('Content-Disposition: attachment;filename="Masters Data.xls"');
header('Cache-Control: max-age=0');
$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
$objWriter->save('php://output');


?>