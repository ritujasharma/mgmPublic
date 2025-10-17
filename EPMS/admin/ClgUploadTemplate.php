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

if(COLLEGE_MASTER_MODE=='TECHNICAL')
{
    $titles = array("Faculty","College Status","College Category","College Type","College Minority Type","State","Division","District","Taluka","Affilated To","Affilation Status","College Code","College Name","College Address","Principal Name","Principal Email ID","Principal Contact No.","Website Address");
    $objPHPExcel->getActiveSheet()->fromArray($titles, NULL, 'A1');
    $subtitles = array("0 (Use Comma) ", "1 (Use Comma) ", "2 (Use Comma) ", "3 (Use Comma) ", "4", "5", "6", "7", "8", "9", "10", "11", "12", "13", "14", "15", "16", "17 Use (https://)");
    $objPHPExcel->getActiveSheet()->fromArray($subtitles, NULL, 'A2');

}

if(COLLEGE_MASTER_MODE=='HELATH_SCIENCE')
{
    // CollegeMaster1.php
    $titles = array("Super Faculty", "Faculty","College Code","College Name","College Address","State","Division","District","Taluka","Principal Name","Principal Email ID","Principal Contact No.","Website Address","College Type","Affilated To","Affilation Status");
    $objPHPExcel->getActiveSheet()->fromArray($titles, NULL, 'A1');

    $subtitles = array("0", "1", "2", "3", "4", "5", "6", "7", "8", "9", "10", "11", "12", "13", "14","15");
    $objPHPExcel->getActiveSheet()->fromArray($subtitles, NULL, 'A2');

}

    /*Rename sheet*/
    $objPHPExcel->getActiveSheet()->setTitle('Enter Details');

if ($_POST['ErrorStatus'] == '1')
{
    if(COLLEGE_MASTER_MODE=='TECHNICAL')
    {
        $ArrCfFcId = explode('|', $_POST['ArrCfFcId']); //a
        $ArrCfCgStat = explode('|', $_POST['ArrCfCgStat']); //b
        $ArrCfCgCate = explode('|', $_POST['ArrCfCgCate']); // c
        $ArrCfCgType = explode('|', $_POST['ArrCfCgType']); // d
        $ArrCfCgMin = explode(',', $_POST['ArrCfCgMin']); // e
        $ArrCfState = explode(',', $_POST['ArrCfState']); // f
        $ArrDivision = explode(',', $_POST['ArrDivision']); // g
        $ArrCfDsId = explode(',', $_POST['ArrCfDsId']); // h
        $ArrCfTnId = explode(',', $_POST['ArrCfTnId']); // i
        $ArrCfCgAffTo = explode(',', $_POST['ArrCfCgAffTo']); // j
        $ArrAffStat = explode(',', $_POST['ArrAffStat']); // k
        $ArrCgCode = explode(',', $_POST['ArrCgCode']); // l
        $ArrCgName = explode(',', $_POST['ArrCgName']); // m
        $ArrCgAddress = explode('|', $_POST['ArrCgAddress']); // n
        $ArrCfCgPrinName = explode(',', $_POST['ArrCfCgPrinName']); // o
        $ArrCfCgPrinEmail = explode(',', $_POST['ArrCfCgPrinEmail']); // p
        $ArrCfCgPrinContact = explode(',', $_POST['ArrCfCgPrinContact']); // q
        $ArrCfCgWeb = explode(',', $_POST['ArrCfCgWeb']); // r

        $j=3;
        foreach(array_keys($ArrCfFcId) as $i)
        {
            $objPHPExcel->getActiveSheet()->setCellValue("A$j",$ArrCfFcId[$i]);
            $objPHPExcel->getActiveSheet()->setCellValue("B$j",$ArrCfCgStat[$i]);
            $objPHPExcel->getActiveSheet()->setCellValue("C$j",$ArrCfCgCate[$i]);
            $objPHPExcel->getActiveSheet()->setCellValue("D$j",$ArrCfCgType[$i]);
            $objPHPExcel->getActiveSheet()->setCellValue("E$j",$ArrCfCgMin[$i]);
            $objPHPExcel->getActiveSheet()->setCellValue("F$j",$ArrCfState[$i]);
            $objPHPExcel->getActiveSheet()->setCellValue("G$j",$ArrDivision[$i]);
            $objPHPExcel->getActiveSheet()->setCellValue("H$j",$ArrCfDsId[$i]);
            $objPHPExcel->getActiveSheet()->setCellValue("I$j",$ArrCfTnId[$i]);
            $objPHPExcel->getActiveSheet()->setCellValue("J$j",$ArrCfCgAffTo[$i]);
            $objPHPExcel->getActiveSheet()->setCellValue("K$j",$ArrAffStat[$i]);
            $objPHPExcel->getActiveSheet()->setCellValue("L$j",$ArrCgCode[$i]);
            $objPHPExcel->getActiveSheet()->setCellValue("M$j",$ArrCgName[$i]);
            $objPHPExcel->getActiveSheet()->setCellValue("N$j",$ArrCgAddress[$i]);
            $objPHPExcel->getActiveSheet()->setCellValue("O$j",$ArrCfCgPrinName[$i]);
            $objPHPExcel->getActiveSheet()->setCellValue("P$j",$ArrCfCgPrinEmail[$i]);
            $objPHPExcel->getActiveSheet()->setCellValue("Q$j",$ArrCfCgPrinContact[$i]);
            $objPHPExcel->getActiveSheet()->setCellValue("R$j",$ArrCfCgWeb[$i]);
            $j++;
        }

    }
    else
    {
        $ArrSuperFac = explode(',', $_POST['ArrSuperFac']); //a
        $ArrFac = explode(',', $_POST['ArrFac']); //b
        $ArrCgCode = explode(',', $_POST['ArrCgCode']); // c
        $ArrCgName = explode(',', $_POST['ArrCgName']); // d
        $ArrCgAddress = explode(',', $_POST['ArrCgAddress']); // e
        $ArrCfState = explode(',', $_POST['ArrCfState']); // f
        $ArrDivision = explode(',', $_POST['ArrDivision']); // g
        $ArrCfDsId = explode(',', $_POST['ArrCfDsId']); // h
        $ArrCfTnId = explode(',', $_POST['ArrCfTnId']); // i
        $ArrCfCgPrinName = explode(',', $_POST['ArrCfCgPrinName']); // j
        $ArrCfCgPrinEmail = explode(',', $_POST['ArrCfCgPrinEmail']); // k
        $ArrCfCgPrinContact = explode(',', $_POST['ArrCfCgPrinContact']); // l
        $ArrCfCgWeb = explode(',', $_POST['ArrCfCgWeb']); // m
        $ArrCfCgType = explode('|', $_POST['ArrCfCgType']); // n
        $ArrCfCgAffTo = explode(',', $_POST['ArrCfCgAffTo']); // o
        $ArrAffStat = explode(',', $_POST['ArrAffStat']); // p

        $j=3;
        foreach(array_keys($ArrSuperFac) as $i)
        {
            $objPHPExcel->getActiveSheet()->setCellValue("A$j",$ArrSuperFac[$i]);
            $objPHPExcel->getActiveSheet()->setCellValue("B$j",$ArrFac[$i]);
            $objPHPExcel->getActiveSheet()->setCellValue("C$j",$ArrCgCode[$i]);
            $objPHPExcel->getActiveSheet()->setCellValue("D$j",$ArrCgName[$i]);
            $objPHPExcel->getActiveSheet()->setCellValue("E$j",$ArrCfCgMin[$i]);
            $objPHPExcel->getActiveSheet()->setCellValue("F$j",$ArrCfState[$i]);
            $objPHPExcel->getActiveSheet()->setCellValue("G$j",$ArrDivision[$i]);
            $objPHPExcel->getActiveSheet()->setCellValue("H$j",$ArrCfDsId[$i]);
            $objPHPExcel->getActiveSheet()->setCellValue("I$j",$ArrCfTnId[$i]);
            $objPHPExcel->getActiveSheet()->setCellValue("J$j",$ArrCfCgAffTo[$i]);
            $objPHPExcel->getActiveSheet()->setCellValue("K$j",$ArrAffStat[$i]);
            $objPHPExcel->getActiveSheet()->setCellValue("L$j",$ArrCgCode[$i]);
            $objPHPExcel->getActiveSheet()->setCellValue("M$j",$ArrCgName[$i]);
            $objPHPExcel->getActiveSheet()->setCellValue("N$j",$ArrCgAddress[$i]);
            $objPHPExcel->getActiveSheet()->setCellValue("O$j",$ArrCfCgPrinName[$i]);
            $objPHPExcel->getActiveSheet()->setCellValue("P$j",$ArrCfCgPrinEmail[$i]);
            $j++;
        }
    }
}

if(COLLEGE_MASTER_MODE=='TECHNICAL')
{
	// CollegeMaster2.php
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
    Create a new worksheet,College Status
    **********************************/
    $objPHPExcel->createSheet();

    $objPHPExcel->setActiveSheetIndex(2);

    $Letter = ['A','B'];
    foreach ($Letter as $key => $value) {
        $objPHPExcel->getActiveSheet()->getStyle($value.'1')->getFont()->setBold(true);
        $objPHPExcel->getActiveSheet()->getStyle($value.'1')->getFont()->setSize(14);
    }
    $Heading = ['College Status','College Status Id'];
    foreach ($Heading as $key => $value)
    {
        $objPHPExcel->getActiveSheet()->setCellValue($Letter[$key].'1', $value);
    }

    /*Rename sheet*/
    $objPHPExcel->getActiveSheet()->setTitle('College Status');

    // to adjust auto width
    for($col = 'A'; $col !== 'C'; $col++)
    {
        $objPHPExcel->getActiveSheet()->getColumnDimension($col)->setAutoSize(true);
    }

    $sql="SELECT CdDesc,CdId from " .TABLE_CODES. " where CdType='ClgStat' ORDER BY CdId";
    $Qry = fexecute($sql);

    $row = 3; // 1-based index
    while($data = farray_fetch($Qry))
    {
        extract($data);
        $col = 0;
            $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col, $row, $CdDesc);
            $col++;
            $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col, $row, $CdId);
        $row++;
    }

    /*********************************
    Create a new worksheet,College Category
    **********************************/
    $objPHPExcel->createSheet();

    $objPHPExcel->setActiveSheetIndex(3);

    $Letter = ['A','B'];
    foreach ($Letter as $key => $value) {
        $objPHPExcel->getActiveSheet()->getStyle($value.'1')->getFont()->setBold(true);
        $objPHPExcel->getActiveSheet()->getStyle($value.'1')->getFont()->setSize(14);
    }
    $Heading = ['College Category','College Category Id'];
    foreach ($Heading as $key => $value)
    {
        $objPHPExcel->getActiveSheet()->setCellValue($Letter[$key].'1', $value);
    }

    /*Rename sheet*/
    $objPHPExcel->getActiveSheet()->setTitle('College Category');

    // to adjust auto width
    for($col = 'A'; $col !== 'C'; $col++)
    {
        $objPHPExcel->getActiveSheet()->getColumnDimension($col)->setAutoSize(true);
    }

    $sql="SELECT CdDesc,CdId from " .TABLE_CODES. " where CdType='ClgCate' ORDER BY CdId";
    $Qry = fexecute($sql);

    $row = 3; // 1-based index
    while($data = farray_fetch($Qry))
    {
        extract($data);
        $col = 0;
            $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col, $row, $CdDesc);
            $col++;
            $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col, $row, $CdId);
        $row++;
    }

    /*********************************
    Create a new worksheet,College Type
    **********************************/
    $objPHPExcel->createSheet();

    $objPHPExcel->setActiveSheetIndex(4);

    $Letter = ['A','B'];
    foreach ($Letter as $key => $value) {
        $objPHPExcel->getActiveSheet()->getStyle($value.'1')->getFont()->setBold(true);
        $objPHPExcel->getActiveSheet()->getStyle($value.'1')->getFont()->setSize(14);
    }
    $Heading = ['College Type','College Type Id'];
    foreach ($Heading as $key => $value)
    {
        $objPHPExcel->getActiveSheet()->setCellValue($Letter[$key].'1', $value);
    }

    /*Rename sheet*/
    $objPHPExcel->getActiveSheet()->setTitle('College Type');

    // to adjust auto width
    for($col = 'A'; $col !== 'C'; $col++)
    {
        $objPHPExcel->getActiveSheet()->getColumnDimension($col)->setAutoSize(true);
    }

    $sql="SELECT CoType,CTypeId from " .TABLE_COL_TYPE. " where EntryStat='E' ORDER BY CTypeId";
    $Qry = fexecute($sql);

    $row = 3; // 1-based index
    while($data = farray_fetch($Qry))
    {
        extract($data);
        $col = 0;
            $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col, $row, $CoType);
            $col++;
            $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col, $row, $CTypeId);
        $row++;
    }
    /*********************************
    Create a new worksheet,College Minority
    **********************************/
    $objPHPExcel->createSheet();

    $objPHPExcel->setActiveSheetIndex(5);

    $Letter = ['A','B'];
    foreach ($Letter as $key => $value) {
        $objPHPExcel->getActiveSheet()->getStyle($value.'1')->getFont()->setBold(true);
        $objPHPExcel->getActiveSheet()->getStyle($value.'1')->getFont()->setSize(14);
    }

    $Heading = ['College Minority','College Minority Id'];
    foreach ($Heading as $key => $value)
    {
        $objPHPExcel->getActiveSheet()->setCellValue($Letter[$key].'1', $value);
    }

    /*Rename sheet*/
    $objPHPExcel->getActiveSheet()->setTitle('College Minority');

    // to adjust auto width
    for($col = 'A'; $col !== 'Z'; $col++)
    {
        $objPHPExcel->getActiveSheet()->getColumnDimension($col)->setAutoSize(true);
    }

    $sql="SELECT MinorityName,MinorityId FROM `MinorityMaster` WHERE MinorityStat='1' ORDER BY MinorityId";
    $Qry = fexecute($sql);

    $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow('0', '3', 'Not Aplicable');
    $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow('1', '3', 'na');

    $row = 4; // 1-based index
    while($data = farray_fetch($Qry))
    {
        extract($data);
        $col = 0;
            $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col, $row, $MinorityName);
            $col++;
            $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col, $row, $MinorityId);
        $row++;
    }
    
}

if(COLLEGE_MASTER_MODE=='HELATH_SCIENCE')
{
	// CollegeMaster1.php

    /*********************************
     Create a new worksheet, Super Faculty list
    **********************************/

    $objPHPExcel->createSheet();

    $objPHPExcel->setActiveSheetIndex(1);


    $Letter = ['A','B'];
    foreach ($Letter as $key => $value)
    {
        $objPHPExcel->getActiveSheet()->getStyle($value.'1')->getFont()->setBold(true);
        $objPHPExcel->getActiveSheet()->getStyle($value.'1')->getFont()->setSize(14);
    }

    $Heading = ['Super Faculty','Super Faculty Id'];
    foreach ($Heading as $key => $value)
    {
        $objPHPExcel->getActiveSheet()->setCellValue($Letter[$key].'1', $value);
    }

    /*Rename sheet*/
    $objPHPExcel->getActiveSheet()->setTitle('Super Faculty List');

    // to adjust auto width
    for($col = 'A'; $col !== 'C'; $col++)
    {
        $objPHPExcel->getActiveSheet()->getColumnDimension($col)->setAutoSize(true);
    }

    $sql = "SELECT SFacName,SFacId FROM `CtSuperFaculty` WHERE EntryStat='1' ORDER BY SFacId";
    $Qry = fexecute($sql);

    $row = 3; // 1-based index
    while($data = farray_fetch($Qry))
    {
        extract($data);
        $col = 0;
            $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col, $row, $SFacName);
            $col++;
            $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col, $row, $SFacId);
        $row++;
    }

    /*********************************
     Create a new worksheet, Faculty list
    **********************************/
    $objPHPExcel->createSheet();

    $objPHPExcel->setActiveSheetIndex(2);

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
    while($data = farray_fetch($Qry))
    {
        extract($data);
        $col = 0;
            $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col, $row, $FcDesc);
            $col++;
            $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col, $row, $CfFacId);
        $row++;
    }
}

// ***************** COMMON MASTER ********************* 
    /*********************************
     Create a new worksheet, State list
    **********************************/
    if(COLLEGE_MASTER_MODE=='TECHNICAL'){$SheetIndex = '6';}
    else{ $SheetIndex = '3';}
    $objPHPExcel->createSheet();

    $objPHPExcel->setActiveSheetIndex($SheetIndex);

    $Letter = ['A','B'];
    foreach ($Letter as $key => $value)
    {
        $objPHPExcel->getActiveSheet()->getStyle($value.'1')->getFont()->setBold(true);
        $objPHPExcel->getActiveSheet()->getStyle($value.'1')->getFont()->setSize(14);
    }
    $Heading = ['State','State Id'];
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
    Create a new worksheet,Division
    **********************************/
    if(COLLEGE_MASTER_MODE=='TECHNICAL'){$SheetIndex = '7';}
    else{ $SheetIndex = '4';}
    $objPHPExcel->createSheet();

    $objPHPExcel->setActiveSheetIndex($SheetIndex);

    $Letter = ['A','B','C'];
    foreach ($Letter as $key => $value)
    {
        $objPHPExcel->getActiveSheet()->getStyle($value.'1')->getFont()->setBold(true);
        $objPHPExcel->getActiveSheet()->getStyle($value.'1')->getFont()->setSize(14);
    }

    $Heading = ['Division','Division Id','State Id'];
    foreach ($Heading as $key => $value)
    {
        $objPHPExcel->getActiveSheet()->setCellValue($Letter[$key].'1', $value);
    }

    /*Rename sheet*/
    $objPHPExcel->getActiveSheet()->setTitle('Division');

    // to adjust auto width
    for($col = 'A'; $col !== 'D'; $col++)
    {
        $objPHPExcel->getActiveSheet()->getColumnDimension($col)->setAutoSize(true);
    }

    $sql="SELECT DivName,DivId,StateId from ". TABLE_DIVISION ." WHERE EntryStat='E' AND DivStat='1' ORDER BY DivId";
    $Qry = fexecute($sql);

    $row = 3; // 1-based index
    while($data = farray_fetch($Qry))
    {
        extract($data);
        $col = 0;
            $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col, $row, $DivName);
            $col++;
            $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col, $row, $DivId);
            $col++;
            $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col, $row, $StateId);
        $ArrDivisionId[] = $DivId;
        $row++;
    }

    /*********************************
    Create a new worksheet, Districts
    **********************************/
    if(COLLEGE_MASTER_MODE=='TECHNICAL'){$SheetIndex = '8';}
    else{ $SheetIndex = '5';}
    $objPHPExcel->createSheet();

    $objPHPExcel->setActiveSheetIndex($SheetIndex);

    $Letter = ['A','B','C'];
    foreach ($Letter as $key => $value)
    {
        $objPHPExcel->getActiveSheet()->getStyle($value.'1')->getFont()->setBold(true);
        $objPHPExcel->getActiveSheet()->getStyle($value.'1')->getFont()->setSize(14);
    }
    $Heading = ['Districts','Districts Id','Division Id'];
    foreach ($Heading as $key => $value)
    {
        $objPHPExcel->getActiveSheet()->setCellValue($Letter[$key].'1', $value);
    }

    /*Rename sheet*/
    $objPHPExcel->getActiveSheet()->setTitle('Districts');

    // to adjust auto width
    for($col = 'A'; $col !== 'D'; $col++)
    {
        $objPHPExcel->getActiveSheet()->getColumnDimension($col)->setAutoSize(true);
    }

    $sql="SELECT DsName,CfDsId,CfDivId from ". TABLE_DISTRICT . " WHERE EntryStat='E' AND CfDivId IN ( '" . implode($ArrDivisionId, "', '") . "' ) ORDER BY CfDivId";
    $Qry = fexecute($sql);
    $row = 3; // 1-based index
    while($data = farray_fetch($Qry))
    {
        extract($data);
        $col = 0;
            $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col, $row, $DsName);
            $col++;
            $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col, $row, $CfDsId);
            $col++;
            $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col, $row, $CfDivId);
        $ArrDistrictId[] = $CfDsId;
        $row++;
    }

    /*********************************
    Create a new worksheet, Town/Taluka
    **********************************/
    if(COLLEGE_MASTER_MODE=='TECHNICAL'){$SheetIndex = '9';}
    else{ $SheetIndex = '6';}
    $objPHPExcel->createSheet();

    $objPHPExcel->setActiveSheetIndex($SheetIndex);

    $Letter = ['A','B','C'];
    foreach ($Letter as $key => $value) {
        $objPHPExcel->getActiveSheet()->getStyle($value.'1')->getFont()->setBold(true);
        $objPHPExcel->getActiveSheet()->getStyle($value.'1')->getFont()->setSize(14);
    }

    $Heading = ['Taluka','Taluka Id','District Id'];
    foreach ($Heading as $key => $value)
    {
        $objPHPExcel->getActiveSheet()->setCellValue($Letter[$key].'1', $value);
    }

    /*Rename sheet*/
    $objPHPExcel->getActiveSheet()->setTitle('Taluka');

    // to adjust auto width
    for($col = 'A'; $col !== 'D'; $col++)
    {
        $objPHPExcel->getActiveSheet()->getColumnDimension($col)->setAutoSize(true);
    }

    $sql="SELECT TnName,CfTnId,CfTnDsId from ". TABLE_TOWNS. " WHERE EntryStat='E' AND CfTnDsId IN ( '" . implode($ArrDistrictId, "', '") . "' ) ORDER BY CfTnDsId";
    $Qry = fexecute($sql);
    $row = 3; // 1-based index
    while($data = farray_fetch($Qry))
    {
        extract($data);
        $col = 0;
            $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col, $row, $TnName);
            $col++;
            $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col, $row, $CfTnId);
            $col++;
            $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col, $row, $CfTnDsId);
        $row++;
    }

    /*********************************
    Create a new worksheet, Affilated To
    **********************************/
    if(COLLEGE_MASTER_MODE=='TECHNICAL'){$SheetIndex = '10';}
    else{ $SheetIndex = '7';}
    $objPHPExcel->createSheet();

    $objPHPExcel->setActiveSheetIndex($SheetIndex);

    $Letter = ['A','B'];
    foreach ($Letter as $key => $value)
    {
        $objPHPExcel->getActiveSheet()->getStyle($value.'1')->getFont()->setBold(true);
        $objPHPExcel->getActiveSheet()->getStyle($value.'1')->getFont()->setSize(14);
    }
    $Heading = ['Affilated To','Affilated Id'];
    foreach ($Heading as $key => $value)
    {
        $objPHPExcel->getActiveSheet()->setCellValue($Letter[$key].'1', $value);
    }

    /*Rename sheet*/
    $objPHPExcel->getActiveSheet()->setTitle('Affilated To');

    // to adjust auto width
    for($col = 'A'; $col !== 'C'; $col++)
    {
        $objPHPExcel->getActiveSheet()->getColumnDimension($col)->setAutoSize(true);
    }
    $AffiTo = array("University", "Other Than University");
    $AffiToVal = array("1", "0");

    $row = 3;
    $col = 0;
    foreach($AffiTo as $key1=>$value) {
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col, $row, $value);
        $row++;
    }
    $row = 3;
    $col = 1;
    foreach($AffiToVal as $key1=>$value)
    {
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col, $row, $value);
        $row++;
    }

    /*********************************
    Create a new worksheet, Affilation Status
    **********************************/
    if(COLLEGE_MASTER_MODE=='TECHNICAL'){$SheetIndex = '11';}
    else{ $SheetIndex = '8';}
    $objPHPExcel->createSheet();

    $objPHPExcel->setActiveSheetIndex($SheetIndex);

    $Letter = ['A','B'];
    foreach ($Letter as $key => $value)
    {
        $objPHPExcel->getActiveSheet()->getStyle($value.'1')->getFont()->setBold(true);
        $objPHPExcel->getActiveSheet()->getStyle($value.'1')->getFont()->setSize(14);
    }

    $Heading = ['Affilation Status','Affilation Status Value'];
    foreach ($Heading as $key => $value)
    {
        $objPHPExcel->getActiveSheet()->setCellValue($Letter[$key].'1', $value);
    }

    /*Rename sheet*/
    $objPHPExcel->getActiveSheet()->setTitle('Affilation Status');

    // to adjust auto width
    for($col = 'A'; $col !== 'C'; $col++)
    {
        $objPHPExcel->getActiveSheet()->getColumnDimension($col)->setAutoSize(true);
    }

    $ArrCgAffStat = ['Currently Affiliated','Previously Affiliated','De Affiliated','Deemed University','Other Than Maharashtra','Not Verified'];
    $ArrCfCgAffStatVal = ['CA','PA','NA','DU','OM','NV'];
    $row = 3;
    $col = 0;
    foreach($ArrCgAffStat as $key1=>$value)
    {
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col, $row, $value);
        $row++;
    }

    $row = 3;
    $col = 1;
    foreach($ArrCfCgAffStatVal as $key1=>$value)
    {
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col, $row, $value);
        $row++;
    }

    if (COLLEGE_MASTER_MODE!='TECHNICAL')
    {
        /*********************************
        Create a new worksheet,College Type
        **********************************/
        $objPHPExcel->createSheet();

        $objPHPExcel->setActiveSheetIndex(9);

        $Letter = ['A','B'];
        foreach ($Letter as $key => $value) {
            $objPHPExcel->getActiveSheet()->getStyle($value.'1')->getFont()->setBold(true);
            $objPHPExcel->getActiveSheet()->getStyle($value.'1')->getFont()->setSize(14);
        }
        $Heading = ['College Type','College Type Id'];
        foreach ($Heading as $key => $value)
        {
            $objPHPExcel->getActiveSheet()->setCellValue($Letter[$key].'1', $value);
        }

        /*Rename sheet*/
        $objPHPExcel->getActiveSheet()->setTitle('College Type');

        // to adjust auto width
        for($col = 'A'; $col !== 'C'; $col++)
        {
            $objPHPExcel->getActiveSheet()->getColumnDimension($col)->setAutoSize(true);
        }

        $sql="SELECT CoType,CTypeId from " .TABLE_COL_TYPE. " where EntryStat='E' ORDER BY CTypeId";
        $Qry = fexecute($sql);

        $row = 3; // 1-based index
        while($data = farray_fetch($Qry))
        {
            extract($data);
            $col = 0;
                $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col, $row, $CoType);
                $col++;
                $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($col, $row, $CTypeId);
            $row++;
        }
    }

// ***************** COMMON MASTER ********************* 

/* Redirect output to a client’s web browser (Excel5)*/
 header('Content-Type: application/vnd.ms-excel');
 header('Content-Disposition: attachment;filename="CollegeUpload.xls"');
 header('Cache-Control: max-age=0');
 $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
 $objWriter->save('php://output');
?>
