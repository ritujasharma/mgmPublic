
<?php
ob_start();
ini_set('max_execution_time', 99999990);
$JqueryInclude=1;
$ShowFooter=$ShowHeader='0';
require_once("../shared/shared_files.php");

require_once "../QrCode/qrlib.php"; 
$PNG_WEB_DIR = '../uploads/QRCode/';
if (!file_exists($PNG_WEB_DIR))
{
    mkdir($PNG_WEB_DIR);
}

$sel_session = isset($_REQUEST['sel_session']) ? $_REQUEST['sel_session'] :  base64_decode($_REQUEST['s']);
$ExmId = isset($_REQUEST['ExmId']) ? $_REQUEST['ExmId'] :base64_decode($_REQUEST['ex']);
$EmId = isset($_REQUEST['EmId']) ? $_REQUEST['EmId'] :base64_decode($_REQUEST['em']);

$login_id   = $_SESSION['login_id'];
$UsrRoleId  = $_SESSION['UsrRoleId'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
$date = date("d-m-Y");
$EfId=base64_decode($_REQUEST['A']);
if(empty($login_id))
{
	$message="Error Code : 401 Unauthorized...!";
	alert_fail('../shared/logout.php', $message);
	exit();
}
include('../MPDF/mpdf.php');
// $mpdf= new mPDF('win-1252','A4','','',5,5,35,25,10,10);//A4 page in portrait for landscape add -L.
$mpdf= new mPDF('win-1252','A4','','',10,5,55,5,10,10);//A4 page in portrait for landscape add -L.
$mpdf->SetDisplayMode('fullpage');
// $mpdf->setFooter("| Page {PAGENO} of {nb}|Print Date: $date");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Statement of Marks</title>
    <style>
        
        body {
            font-family: Arial, sans-serif;
            font-size:11px;
        }
        .marksheet {
            width: 100%;
            max-width: 800px;
            margin: 0 auto;
            padding: 10px;
            /* padding: 20px; */
            /* border: 1px solid #000; Outer border */
        }
        .marksheet-header {
            text-align: left;
        }
        .marksheet-header p {
            margin: 5px 0;
        } 
        .marksheet table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            /* margin-bottom: 10%; */
            /* table-layout: fixed; */
        }
        .marksheet th, .marksheet td {
            /* padding: 8px; */
            text-align: left;
            border-left: 1px solid #000; /* Left border */
            border-right: 1px solid #000; /* Right border */
            /* text-align:center; */
            padding-left: 10px
        }
        .marksheet td:first-child {
            text-align: left; /* Left align only the first td in each row */
        }
        .marksheet-footer {
            margin-top: 20px;
            text-align: center;
        }
        .marksheet th {
            text-transform: uppercase; /* Converts text to uppercase */
            font-size:11px;
            text-align:center;
        }
        .marksheet td {
            font-size:11px;
            text-align:center;
        }
        /* tr {
            page-break-inside: avoid;
        } */
        .marksheet-header .highlight {
            font-size: 12px; /* or your desired font size */
        }
        .arial-font {
            font-family: Arial, sans-serif !important;
        }
    </style>
</head>
<body>
    <?php 
    // Examdate query start
        $ExmDate=get_val("select ExmDate from CtExmTimeMaster where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId'  order by ExmDate asc limit 1","ExmDate");
        if ($ExmDate=='')
        {
        $ExmDate=get_val("select EfExmHeldDt as ExmDate from ExamForms where SnNo='$sel_session' and ExmId='$ExmId' and EfEmId='$EmId'  order by EfExmHeldDt asc limit 1","ExmDate");
        }
        if ($ExmDate!='0000-00-00' and !empty($ExmDate)) 
        {
            $ExmDatetime=strtotime($ExmDate);
            $Exmmonth=date("F",$ExmDatetime);
            $Exmyear=date("Y",$ExmDatetime);
        }
        $SqlSessions="select ExmName as DbExmName,ExmId as DbExmId,ExmSrNo as DbExmSrNo,ExmShName as DbExmShName from CtDefExam" ;
        $ResSessions=fexecute($SqlSessions);
        $ArrExmSrNo=array(); 
        while($GetSessions=farray_fetch($ResSessions))
        {
            extract($GetSessions);
            $ArrExmSrNo[$DbExmId]=$DbExmSrNo;
        }
    // Examdate query end
    if(!empty($EfId))
    {
        $AllStudData[]=$EfId; //for single pdf
    }
    else
    {
        extract($_POST); //for bulk pdf 
    }

    $SqlExamFormsChild = "SELECT EfId, MarksInfo, MarksType FROM `ExamFormsChild` WHERE `EfId` IN ('" . implode($AllStudData, "', '") . "') AND MarksType IN ('1')";
    $ResExamFormsChild = fexecute($SqlExamFormsChild);
    
    while ($DataExamFormsChild = farray_fetch($ResExamFormsChild)) {
        $EfId = $DataExamFormsChild['EfId'];
        $marksInfo[$EfId] = json_decode($DataExamFormsChild['MarksInfo'], true);
        $marksObt[$EfId] = $marksInfo[$EfId]['MarksObt'];
        $marksTot[$EfId] = $marksInfo[$EfId]['MarksTot'];
        $Percent[$EfId] = $marksInfo[$EfId]['Percent'];
    }
    // function to determine classes
    function classifyMark($mark, $ClassValuesArry, $EfResult) {
        if (!is_array($ClassValuesArry) || count($ClassValuesArry) < 4) {
            return "Error: Insufficient class values";
        }
        if ($EfResult === 'F') {
            return "Fail";
        } elseif ($EfResult === 'P') {
            // Classify the mark based on the provided class boundaries
            if ($mark >= $ClassValuesArry[0]) {
                return "Distinction Class";
            } elseif ($mark >= $ClassValuesArry[1]) {
                return "First Class";
            } elseif ($mark >= $ClassValuesArry[2]) {
                return "Second Class";
            } elseif ($mark >= $ClassValuesArry[3]) {
                return "Pass";
            } else {
                return "Fail";
            }
        } else {
            return "Error: Invalid EfResult value";
        }
    }
    // Define a function to determine the display text based on conditions
    function getDisplayText($i, $HEsThPr) {
        if ($i == 1) {
            return $HEsThPr == 'PR' ? 'PR' : ($HEsThPr == 'TH' ? 'TH' : $HEsThPr);
        }
        if ($i == 2) {
            return $HEsThPr == 'PR' ? 'PM' : ($HEsThPr == 'TH' ? 'TM' : $HEsThPr);
        }
        return $HEsThPr;
    }
    $count_studata = count($AllStudData);
    $loop_cnt = 0;
    foreach($AllStudData as $k => $EfId) {
        ?>
        <div class="marksheet"><?php
            $SqlExmForm = "SELECT SnNo, SnSrNo, ExmSrNo, EfRollNo, ExmId, EfCgId, EfEmId, EfRgId,EfCate, EfResDeclDt, EfResult,EfAprEsId,EfPasEsId FROM ExamForms WHERE EfId='$EfId' AND EfStatus='E' AND ResProStat='1' AND EfRollNo!='' ORDER BY EfRollNo LIMIT 1";
            $ResExmForm = fexecute($SqlExmForm);
            while ($DataExmForm = farray_fetch($ResExmForm)) {
                extract($DataExmForm);
                $ArrForEfPasEsId        = array_filter(explode('|',$EfPasEsId));
				$ArrForEfAprEsId        = array_filter(explode('|',$EfAprEsId));
             
				$ArrForFailedSubjectId  = array_diff($ArrForEfAprEsId,$ArrForEfPasEsId);
				$ArrForFailedSubjectId2  = array_diff($ArrForEfPasEsId,$ArrForEfAprEsId);
            
                $EmId               = $DataExmForm['EfEmId'];
                $sel_course         = GetCfCoId($EmId);
                $EfResDeclDt        = $DataExmForm['EfResDeclDt'];
                $Queryicrregnforms  = "SELECT CONCAT(CfLastName, ' ', Name, ' ') AS FullName,FullName AS FullNameSsuhs, CfIsProv,Father,Mother FROM icrregnforms WHERE RgNo='$EfRgId' AND CfCoId='$sel_course' LIMIT 1";

                $ResQueryicrregnforms   = fexecute($Queryicrregnforms);
                $DataQueryicrregnforms  = farray_fetch($ResQueryicrregnforms);
                $StudName[$EfId]        = $DataQueryicrregnforms['FullName'];
                $Father[$EfId]          = $DataQueryicrregnforms['Father'];
                $Mother[$EfId]          = $DataQueryicrregnforms['Mother'];
                $ExmName                = GetExmName($ExmId);
                $sel_branch             = GetCfBrId($EmId);
                $EmName                 = GetEmName($EfEmId);
                $CoName                 = GetMasterName('Courses', $sel_course);
                $ExmSrNo                = $ArrExmSrNo[$ExmId];

                if($EfCate == 'R'){
                    $QueryCtStuMarksMaster  = "SELECT ExmId,MarksId, ObtMarks,RgNo, Grace, ChildEsId, ChildSeq, ObtCG, GradePoints, GradeName, GradeDesc, EsId, EarnedCredit, PassFailStat, SGrace, PassMarks, MaxMarks FROM CtStuMarksMaster WHERE ExmSrNo <= '$ExmSrNo' AND EmId='$EfEmId' AND RgNo='$EfRgId' AND EntryFlag='E' ORDER BY MarksId DESC";  
                }elseif($EfCate =='X'){
                    $QueryCtStuMarksMaster  = "SELECT ExmId,MarksId, ObtMarks,RgNo, Grace, ChildEsId, ChildSeq, ObtCG, GradePoints, GradeName, GradeDesc, EsId, EarnedCredit, PassFailStat, SGrace, PassMarks, MaxMarks FROM CtStuMarksMaster WHERE ExmSrNo <= '$ExmSrNo' AND EmId='$EfEmId' AND ExmId = '$ExmId' AND EsId IN ('" . implode($ArrForEfAprEsId, "', '") . "') AND RgNo='$EfRgId' AND EntryFlag='E' ORDER BY MarksId DESC"; 
                    $QueryCtStuMarksMaster2  = "SELECT ExmId,MarksId, ObtMarks,RgNo, Grace, ChildEsId, ChildSeq, ObtCG, GradePoints, GradeName, GradeDesc, EsId, EarnedCredit, PassFailStat, SGrace, PassMarks, MaxMarks FROM CtStuMarksMaster WHERE ExmSrNo <= '$ExmSrNo' AND EmId='$EfEmId' AND EsId IN ('" . implode($ArrForFailedSubjectId2, "', '") . "') AND RgNo='$EfRgId' AND EntryFlag='E' ORDER BY MarksId DESC"; 
                }
                $ResCtStuMarksMaster    = fexecute($QueryCtStuMarksMaster);
                while($GetCtStuMarksMaster = farray_fetch($ResCtStuMarksMaster)) {
                    // echo "<pre>";
                    // print_r($GetCtStuMarksMaster);
                    $RgNo                       = $GetCtStuMarksMaster['RgNo'];
                    $ChildEsId                  = $GetCtStuMarksMaster['ChildEsId'];
                    $dataList                   = substr($ChildEsId, 1, -1);
                    $pieces                     = explode('|', $dataList);
                    $last_ChildEsId             = array_pop($pieces);
                    $Grace[$last_ChildEsId]     = intval($GetCtStuMarksMaster['Grace']);
                    $ObtMarks[$last_ChildEsId]  = $GetCtStuMarksMaster['ObtMarks'];
                    $ObtMarksEfRgId[$RgNo][$last_ChildEsId]         = $GetCtStuMarksMaster['ObtMarks'];
                    
                }
                $ResCtStuMarksMaster2    = fexecute($QueryCtStuMarksMaster2);
                while($GetCtStuMarksMaster2 = farray_fetch($ResCtStuMarksMaster2)) {
                    $RgNo                       = $GetCtStuMarksMaster2['RgNo'];
                    $ChildEsId                  = $GetCtStuMarksMaster2['ChildEsId'];
                    $dataList                   = substr($ChildEsId, 1, -1);
                    $pieces                     = explode('|', $dataList);
                    $last_ChildEsId             = array_pop($pieces);
                    $Grace[$last_ChildEsId]     = intval($GetCtStuMarksMaster2['Grace']);
                    $ObtMarks[$last_ChildEsId]  = $GetCtStuMarksMaster2['ObtMarks'];
                    $ObtMarksEfRgId[$RgNo][$last_ChildEsId]         = $GetCtStuMarksMaster2['ObtMarks'];

                }
           
                $EfClassVal         = get_val("SELECT EfClassVal FROM Exams WHERE EmId='$EmId'", "EfClassVal");
                $EfClassVal         = substr($EfClassVal, 1, -1);
                $ClassValuesArry    = explode('|', $EfClassVal);

                $sqlSubjectName = "SELECT * FROM ExamSub WHERE EsType='S' AND EsThPr='S' AND EsEmId='$EmId' AND EsStrId='$sel_branch' AND EntryStat='1' ORDER BY EsPrint";
                $resSubjectName = fexecute($sqlSubjectName);
    
                // $Key = encode('0', $EfRgId, $EfRgId, '1');
                $Key = $EfRgId;
                $Source1 = "https://bwipjs-api.metafloor.com/?bcid=code128&text=" . urlencode($Key) . "&scale=3&rotate=&includetext.png";
                //QRCODE logic starts
                    $errorCorrectionLevel ='L';   //array('L','M','Q','H')
                    $matrixPointSize = 4;
                    unset($QRData);
                    $QRData=array("Name"=>$StudName[$EfId],"Father"=>$Father[$EfId],"Mother"=>$Mother[$EfId],"PRN"=>$EfRgId,"Month"=>$Exmmonth,"Year"=>$Exmyear,"SeatNo"=>$EfRollNo);
                    $QRData=json_encode($QRData);
                    if($_SESSION['UsrRoleId']!='R2')
                    {
                        $QRData=custom_encrypt($QRData);
                    }
                    $filename='';
                    $filename = $PNG_WEB_DIR.'QR_Marksheet_'.$EfId.'.png';
                    QRcode::png($QRData, $filename, $errorCorrectionLevel, $matrixPointSize, 2);   
                    $ParameterWisedStudentInfo['SQRCODE']=$filename;
                //
                ?>
                <!-- Student Personal Details -->
                    <div class="marksheet-header">
                        <span align="left" style="font-family: Georgia, serif; margin-top: 1rem;margin-bottom: 1rem;" class="highlight"> MR./ MS. <?php echo htmlspecialchars($StudName[$EfId], ENT_QUOTES, 'UTF-8'); ?>
                        <?php echo '<img style="vertical-align:top; float: right;"  width="10%"  height="10%" src="'.$ParameterWisedStudentInfo['SQRCODE'].'" />'; ?></span> <br>
                        <span class="highlight">PRN </span>&nbsp;<?= htmlspecialchars($EfRgId, ENT_QUOTES, 'UTF-8'); ?>&nbsp;&nbsp;&nbsp;
                        <span class="highlight">EXAMINATION</span>&nbsp;<?= ($EfResDeclDt ? date("d/m/Y", strtotime($EfResDeclDt)) : '- - / - - / - - '); ?>&nbsp;&nbsp;&nbsp;
                        <span class="highlight">SEAT NO.</span>&nbsp;<?= htmlspecialchars($EfRollNo, ENT_QUOTES, 'UTF-8'); ?>&nbsp;&nbsp;&nbsp;
                        <span style="text-transform: uppercase;"><?= htmlspecialchars($EmName, ENT_QUOTES, 'UTF-8'); ?></span>
                        <br>
                        <span class="highlight">COURSE</span> <?= htmlspecialchars($CoName, ENT_QUOTES, 'UTF-8'); ?>
                    </div>
                <!--  -->
                <!-- Subject Table Start -->
                    <table>
                        <thead>
                            <tr style="border: 1px solid #000; border-bottom: 1px solid #000;">
                                <th width="65%">Title of Subjects</th>
                                <th style="font-family: Arial, sans-serif;" width="10%">Subject Head</th>
                                <th width="10%">Max. Marks</th>
                                <th width="10%">Min.<br> Marks</th>
                                <th width="10%">Marks Obtained</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $row_cnt = 0;
                            $dataSubjectNameCnt = mysqli_num_rows($resSubjectName);
                            $num = fnum_rows($resSubjectName);
                            while($dataSubjectName=farray_fetch($resSubjectName)) {
                                $EsMaxMarks = $dataSubjectName['EsMaxMarks'];
                                $EsPassMarks = $dataSubjectName['EsPassMarks'];
                                $cssClass = ''; 
                                if ($row_cnt == $dataSubjectNameCnt - 1) {
                                    $cssClass = 'border-bottom: 1px solid #000;';
                                }
                                if ($row_cnt == $dataSubjectNameCnt -1) {
                                    $cssClassSnd = 'border-left: none;border-right: none';
                                }
                                if($row_cnt == 0){ ?>
                                    <tr>
                                        <td style="height: 10px;"></td>
                                        <td style="height: 10px;"></td>
                                        <td style="height: 10px;"></td>
                                        <td style="height: 10px;"></td>
                                        <td style="height: 10px;"></td>
                                    </tr>
                                <?php
                                }
                                ?>
                                <tr >
                                    <td rowspan="3" style="text-align: left;text-transform: uppercase;vertical-align: top;"><?=$dataSubjectName['EsName'];?></td>
                                    <?php
                                    $i = 1; 
                                    $EsId = $dataSubjectName['EsId'];
                                    $sql1 = "select * from ExamSub where EsType='E' and EsParent='$EsId' and EntryStat='1' ORDER BY EsId DESC";
                                    $res1 = fexecute($sql1);
                                    if($data1 = farray_fetch($res1)) {
                                        $EsId_tbl       = $data1['EsId'];
                                        $EEsThPr        = $data1['EsThPr']; 
                                        $EEsThPr        = get_val("select CdDesc from ". TABLE_CODES ." where CdType='part' and CdCode='$EEsThPr' limit 1", "CdDesc");
                                        $EEsMaxMarks    = $data1['EsMaxMarks'];
                                        $EEsPassMarks   = $data1['EsPassMarks'];
                                        $EEsId          =$data1['EsId'];
                                        //
                                            $sql2="select * from ExamSub where EsType='H' and EsParent='$EEsId' and EntryStat='1' ORDER BY EsId";
                                            $res2=fexecute($sql2);
                                            $data2=farray_fetch($res2);
                                            $HEsThPr=$data2['EsThPr'];
                                        //
                                        $displayText = getDisplayText($i, $HEsThPr);
                                    ?>
                                    <td><?php echo $displayText; ?></td>
                                    <td><?php  
                                    // floor($EEsMaxMarks); 
                                    // echo sprintf("%03d", floor($EEsMaxMarks))
                                    echo (floor($EEsMaxMarks) == $EEsMaxMarks) 
                                    ? sprintf("%03d", $EEsMaxMarks)  // Apply sprintf for integer values
                                    : $EEsMaxMarks;
                                    ?></td> 
                                    <td><?php  
                                    // floor($EEsPassMarks);
                                    // echo sprintf("%03d", floor($EEsPassMarks))
                                    echo (floor($EEsPassMarks) == $EEsPassMarks) 
                                    ? sprintf("%03d", $EEsPassMarks)  // Apply sprintf for integer values
                                    : $EEsPassMarks;
                                    ?></td> 
                                    <td><?php
                                        $fil_arr = ($EfCate == 'R') ? $ArrForFailedSubjectId : $ArrForFailedSubjectId2;
                                        $status = ($EfCate == 'R') ? '' : '#';
                                        // $mark = isset($ObtMarks[$EsId_tbl])
                                        $mark = isset($ObtMarksEfRgId[$EfRgId][$EsId_tbl])   
                                        ? ($ObtMarksEfRgId[$EfRgId][$EsId_tbl] == '-12' 
                                            ? 'NA' 
                                            : ($ObtMarksEfRgId[$EfRgId][$EsId_tbl] == '-11' || $ObtMarksEfRgId[$EfRgId][$EsId_tbl] == '-11.11' 
                                                ? 'AB' 
                                                : ($ObtMarksEfRgId[$EfRgId][$EsId_tbl] == '-13' 
                                                    ? 'UF' 
                                                    : ($ObtMarksEfRgId[$EfRgId][$EsId_tbl] == '11.11' 
                                                        ? 'AB' 
                                                        // : sprintf("%03d", floor($ObtMarksEfRgId[$EfRgId][$EsId_tbl]))
                                                        : (floor($ObtMarksEfRgId[$EfRgId][$EsId_tbl]) == $ObtMarksEfRgId[$EfRgId][$EsId_tbl] 
                                                        ? sprintf("%03d", $ObtMarksEfRgId[$EfRgId][$EsId_tbl]) 
                                                        : round($ObtMarksEfRgId[$EfRgId][$EsId_tbl],1)
                                                        )
                                                    )
                                                )
                                            )
                                        ) 
                                        : '- -';
                                        if(!in_array($EsId, $ArrForEfPasEsId) && !in_array($EsId, $ArrForEfAprEsId)) {
                                            $mark = 'NE';
                                        }
                                        $failed = in_array($EsId, $fil_arr) ? $status : '';
                                
                                        ?>
                                        <span style="color: <?= $failed === 'F' ? 'red' : 'inherit'; ?>;">
                                            <?= $mark . $failed; ?>
                                        </span>
                                    </td>
                                </tr>
                                <?php $i++;
                                    }
                                    while($data1 = farray_fetch($res1)) {
                                        $EsId_tbl       = $data1['EsId'];
                                        $EEsThPr        = $data1['EsThPr']; 
                                        $EEsThPr        = get_val("select CdDesc from ". TABLE_CODES ." where CdType='part' and CdCode='$EEsThPr' limit 1", "CdDesc");
                                        $EEsId          =$data1['EsId'];
                                        $EEsMaxMarks    = $data1['EsMaxMarks'];
                                        $EEsPassMarks   = $data1['EsPassMarks'];
                                        $displayText = getDisplayText($i, $HEsThPr);
                                ?>
                                <tr>
                                    <td><?php echo $displayText; ?></td>
                                    <td><?php 
                                        // echo sprintf("%03d", floor($EEsMaxMarks));
                                        echo (floor($EEsMaxMarks) == $EEsMaxMarks) 
                                        ? sprintf("%03d", $EEsMaxMarks)  
                                        : $EEsMaxMarks;
                                    ?></td>
                                    <td><?php 
                                    //  echo sprintf("%03d", floor($EEsPassMarks));
                                     echo (floor($EEsPassMarks) == $EEsPassMarks) 
                                     ? sprintf("%03d", $EEsPassMarks)  
                                     : $EEsPassMarks;
                                     ?>
                                     </td> 
                                    <td><?php 
                                    // echo $ObtMarksEfRgId[$EfRgId][$EsId_tbl];
                                    $fil_arr = ($EfCate == 'R') ? $ArrForFailedSubjectId : $ArrForFailedSubjectId2;
                                    $status = ($EfCate == 'R') ? '' : '#';
                                    $mark = isset($ObtMarksEfRgId[$EfRgId][$EsId_tbl]) 
                                        ? ($ObtMarksEfRgId[$EfRgId][$EsId_tbl] == '-12' 
                                            ? 'NA' 
                                            : ($ObtMarksEfRgId[$EfRgId][$EsId] == '-11' || $ObtMarksEfRgId[$EfRgId][$EsId_tbl] == '-11.11' 
                                                ? 'AB' 
                                                : ($ObtMarksEfRgId[$EfRgId][$EsId] == '-13' 
                                                    ? 'UF' 
                                                    : ($ObtMarksEfRgId[$EfRgId][$EsId_tbl] == '11.11' 
                                                        ? 'AB' 
                                                        // :sprintf("%03d", floor($ObtMarksEfRgId[$EfRgId][$EsId_tbl]))
                                                        : (floor($ObtMarksEfRgId[$EfRgId][$EsId_tbl]) == $ObtMarksEfRgId[$EfRgId][$EsId_tbl] 
                                                        ? sprintf("%03d", $ObtMarksEfRgId[$EfRgId][$EsId_tbl]) 
                                                        : round($ObtMarksEfRgId[$EfRgId][$EsId_tbl],1)
                                                        )
                                                    )
                                                )
                                            )
                                        ) 
                                        : '- -';
                                    if(!in_array($EsId, $ArrForEfPasEsId) && !in_array($EsId, $ArrForEfAprEsId)) {
                                        $mark = 'NE';
                                    }
                                    $failed = in_array($EsId, $fil_arr) ? $status : '';
                                    ?>
                                    <span style="color: <?= $failed === 'F' ? 'red' : 'inherit'; ?>;">
                                        <?= $mark . $failed; ?>
                                    </span>
                                    </td>
                                </tr>
                                <?php  $i++;
                                    }
                                    $row_cnt++;
                                ?>
                                <tr>
                                    <td >AG</td>
                                    <td ><?php
                                    //  echo sprintf("%03d", floor($EsMaxMarks));
                                     echo (floor($EsMaxMarks) == $EsMaxMarks) 
                                     ? sprintf("%03d", $EsMaxMarks)  
                                     : $EsMaxMarks;
                                     ?></td>
                                    <td ><?php 
                                    // echo sprintf("%03d", floor($EsPassMarks));
                                    echo (floor($EsPassMarks) == $EsPassMarks) 
                                    ? sprintf("%03d", $EsPassMarks)  
                                    : $EsPassMarks;

                                    ?></td>
                                    <td >
                                        <?php 
                                        $fil_arr = ($EfCate == 'R') ? $ArrForFailedSubjectId : $ArrForFailedSubjectId2;
                                        $status = ($EfCate == 'R') ? 'F' : '#';
                                        $mark = isset($ObtMarksEfRgId[$EfRgId][$EsId]) 
                                            ? ($ObtMarksEfRgId[$EfRgId][$EsId] == '-12' 
                                                ? 'NA' 
                                                : ($ObtMarksEfRgId[$EfRgId][$EsId] == '-11' || $ObtMarksEfRgId[$EfRgId][$EsId] == '-11.11' 
                                                    ? 'AB' 
                                                    : ($ObtMarksEfRgId[$EfRgId][$EsId] == '-13' 
                                                        ? 'UF' 
                                                        : ($ObtMarksEfRgId[$EfRgId][$EsId] == '11.11' 
                                                            ? 'AB' 
                                                            // : sprintf("%03d", floor($ObtMarksEfRgId[$EfRgId][$EsId]))
                                                            : (floor($ObtMarksEfRgId[$EfRgId][$EsId]) == $ObtMarksEfRgId[$EfRgId][$EsId] 
                                                            ? sprintf("%03d", $ObtMarksEfRgId[$EfRgId][$EsId]) 
                                                            : round($ObtMarksEfRgId[$EfRgId][$EsId],1)
                                                            )
                                                        )
                                                    )
                                                )
                                            ) 
                                            : '- -';

                                        if(!in_array($EsId, $ArrForEfPasEsId) && !in_array($EsId, $ArrForEfAprEsId)) {
                                            $mark = 'NE';
                                            $Grace[$EsId] = 0;
                                        }

                                        $failed = in_array($EsId, $fil_arr) ? $status : '';

                                        if(isset($Grace[$EsId]) && $Grace[$EsId] > 0) {
                                            $mark = $mark . " + " . $Grace[$EsId];
                                        }
                                        ?>
                                        <span style="color: <?= $failed === 'F' ? '' : 'inherit'; ?>;">
                                            <?= $mark. $failed; ?>
                                        </span>
                                    </td>
                                </tr>
                                <?php if (($num) == $row_cnt) {
                                    for ($i = 0; $i < 3; $i++) { 
                                        $cssClass = ($i == 2) ? 'border-bottom: 1px solid #000;' : ''; // Add border-bottom to the last row
                                        ?>
                                        <tr>
                                            <td style="<?= $cssClass; ?>"></td>
                                            <td style="<?= $cssClass; ?>"></td>
                                            <td style="<?= $cssClass; ?>"></td>
                                            <td style="<?= $cssClass; ?>"></td>
                                            <td style="<?= $cssClass; ?>"></td>
                                            <!-- <td style="height: 20px; <?= $cssClass; ?>">&nbsp;</td>
                                            <td style="height: 20px; <?= $cssClass; ?>">&nbsp;</td>
                                            <td style="height: 20px; <?= $cssClass; ?>">&nbsp;</td>
                                            <td style="height: 20px; <?= $cssClass; ?>">&nbsp;</td>
                                            <td style="height: 20px; <?= $cssClass; ?>">&nbsp;</td> -->
                                        </tr>
                                    <?php }
                                    }
                                } ?>
                            <tr>
                                <td style="border-right: none;text-align: left;">Date : <?=  (($EfResDeclDt) ? date("d/m/Y", strtotime($EfResDeclDt)):'- - / - - / - - ');?></td>
                                <td style="<?= $cssClassSnd; ?>"></td>
                                <th style="<?= $cssClass; ?>">Total Max. Marks</th>
                                <th >Result with %</th>
                                <th style="<?= $cssClass; ?>">Total marks Obtained</th>
                            </tr>
                            <tr >
                                <td style="border-right: none;"></td>
                                <td style="<?= $cssClassSnd; ?>"></td>
                                <td align=center style="<?= $cssClass; ?>padding-bottom:4%;"><strong><?= $marksTot[$EfId]?></strong></td>
                                <td align=center style="padding-bottom:4%;"><strong>  <?= ($EfResult != 'F') ? $Percent[$EfId] : ''; ?></strong></td>
                                <td align=center style="<?= $cssClass; ?>padding-bottom:4%;"><strong><?= $marksObt[$EfId];?></strong></td>
                            </tr>
                            <tr>
                                <td style="border-left: 1px solid #000;border-right: none;"></td>
                                <td style="border-left: none;border-right: none;"></td>
                                <td style="border-left: none;border-right: 1px solid #000;padding-top: 2%;padding-bottom: 2%;text-transform: uppercase;" colspan ="3" ><?=classifyMark($Percent[$EfId],$ClassValuesArry,$EfResult);?></td>
                            </tr>
                            <tr>
                                <th style ="border-bottom: 1px solid #000;text-transform: uppercase;padding-top: 2%;" colspan ="5" >Controller of Examinations</th>
                            </tr>
                        </tbody>
                    </table>
                <!-- Subject Table End -->
                <!-- Instructions Table start -->
                <?php
                // Define the table data
                $abbreviations = [
                    ['TH', 'Theory', 'TM', 'Theory Test Marks', 'PR', 'Practical', 'PM', 'Practical Test Marks'],
                    ['AG', 'Aggregate', 'F', 'Failure Marks', '#', 'Carry Forward Marks', 'AB', 'Absent'],
                    ['Ex', 'Exemption', '%', 'Percentage of Marks', 'WFLY', 'Result Withheld Due to Pending Lower Year', '', ''],
                    ['A.T.K.T.', 'Allowed to Keep Term', 'DIST.', 'Distinction', '', '', '', '']
                ];
        
                ?>
                    <table width="100%" style="border-collapse: collapse; margin-top:10px;">
                        <tbody>
                            <tr >
                                <th colspan=8 style="text-align: center;text-decoration: underline;border-top: 1px solid #000;font-size: 10px;">
                                    INSTRUCTIONS
                                </th>
                            </tr>
                            <tr>
                                <td colspan=4 style="width: 50%;font-size: 10px;vertical-align: top;border-right: none; text-align: left;font-size: 8px;">
                                    1. Report any discrepancy in this certificate to head of Institution.
                                </td>
                                <td colspan=4 style="width: 50%;font-size:  10px;vertical-align: top;border-left: none; text-align: left;font-size: 8px;">
                                    2. This certificate of marks is issued as per prevailing rules and regulations of MGMIHS at the time of this Exam.
                                </td>
                            </tr>
                        </tbody>
                        <tbody>
                            <tr>
                                <th colspan="8" style="
                                    text-align: center; 
                                    font-size: 10px; 
                                    text-decoration: underline; 
                                    border: 1px solid #000; /* Border for the header cell */
                                    border-bottom: none; /* No bottom border to avoid double border effect */">
                                    ABBREVIATION DETAILS
                                </th>
                            </tr>
                            <?php foreach ($abbreviations as $rowIndex => $row): ?>
                                <tr>
                                    <?php foreach ($row as $colIndex => $cell): ?>
                                        <td style="
                                            width: <?= ($colIndex % 2 == 0) ? '10%' : '15%'; ?>; 
                                            font-size: 8px; 
                                            vertical-align: top; 
                                            text-align: left; /* Align text to the left */
                                            border: 0; /* No internal border */
                                            <?= ($rowIndex == 0) ? '' : ''; ?>
                                            <?= ($rowIndex == count($abbreviations) - 1) ? 'border-bottom: 1px solid #000;' : ''; ?>
                                            <?= ($colIndex == 0) ? 'border-left: 1px solid #000;' : ''; ?>
                                            <?= ($colIndex == count($row) - 1) ? 'border-right: 1px solid #000;' : ''; ?>">
                                            <?= htmlspecialchars($cell); ?>
                                        </td>
                                    <?php endforeach; ?>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <!-- Instructions Table End -->
                <?php
            } 
            ?> 
        </div>
        <?php 
        // if(($loop_cnt == $k) && ($k < $count_studata - 1)){ 
            ?>
            <!-- <div style="page-break-after: always;"></div> For pagebreak -->
        <?php 
        // }
        // $loop_cnt++;
    } 
  ?>
</body>
</html>
<?php 
    $html = ob_get_contents();
    ob_end_clean();
    $mpdf->SetHTMLFooter($footerTable);
    $mpdf->WriteHTML($html);
    if(!empty(base64_decode($_REQUEST['A'])))
    {
        $mpdf->Output('mark_sheet_'.$EfRollNo.'.pdf', 'I');
    }
    else
    {
        $mpdf->Output('BulkMarksheet.pdf', 'I');
    }
   
?>
