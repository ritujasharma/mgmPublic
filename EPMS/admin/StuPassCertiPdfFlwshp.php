<?php
ob_start();
require_once("../shared/shared_files.php");
require_once("numtoword.php");
include "../QrCode/qrlib.php"; 
$PNG_WEB_DIR = '../uploads/QRCode/';
$login_id=$_SESSION['login_id'];
if(empty($login_id))
{
	$message="Error Code : 401 Unauthorized...!";
	alert_fail('../shared/logout.php', $message);
	exit();
}
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
$SesnYear=get_val("select SnYear from Sessions where SnNo='$sel_session' limit 1","SnYear");
$CgName=get_val("select CgName from " . TABLE_COLLEGE . " where CgId='$sel_college' limit 1","CgName");
$BrName=get_val("select branch_name from branch where CfBrId = '$sel_branch' limit 1","branch_name");
// echo "<h1>".$CgName."</h1>";
include('../MPDF/mpdf.php');
// $mpdf=new mPDF('win-1252','A4','','',25,25,75,25,15,15);
$mpdf=new mPDF('win-1252','A4','','',13,13,75,25,15,15);
$mpdf->SetDisplayMode('fullpage');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fellowship Certificate</title>
    <style>
        table thead tr {
            background-color:#d8d6d4;
        }
        table thead th {
            font-size:10px;
            padding:3px !important;
            padding-left:05px !important;
        }
        table tbody tr td {
            font-size:10px;
            padding:2px !important;
            padding-left:05px !important;
        }
        *{ box-sizing: border-box;margin: 0px;padding: 0px; }
        #main{ width: 100%;}
        #prn{ width: 50%; float: left; }
        #roll{ width: 50%; float: left; text-align: right; }
        #DivProfile { width: 50%; float: left;padding-top:3%;}
        #DivQrCode { width: 50%; float: left; text-align: right;padding-top:3%;}
        #centerContent { text-align: center;padding-top: 5%;float: center;}
        #certitle{ text-transform: uppercase;text-decoration: underline; letter-spacing: 1px; margin: 10px 0px;font-size: 18px; font-weight: bolder;text-align: center; }
        #content{ font-size: 15px; }
        #profile{ height: 80px; width: 80px; }
        #QrCode{ height: 70px; width: 70px;float: right; }
        #stuName{ font-size: 17px; margin:  5px 0px; letter-spacing: 1px; }
        .italicFont{ font-size: 12px; line-height: 28px; letter-spacing: 1px; font-family: 'Tangerine', cursive; }
        .italicFontSecnd{ font-size: 12px; line-height: 28px; letter-spacing: 1px; text-align: center;, cursive; }
        #Quali { font-size: 20px; }
        .word-space { word-spacing: 10px; }
        .uppercase{ text-transform: uppercase; }
        .bold-text{ font-weight: bold !important; }
        .set-center{ text-align: center; }
        .signature-table {
            width: 100%;
            margin-top: 30%;
            border-collapse: collapse;
        }

        .signature-table td {
            text-align: center;
            vertical-align: top;
            /* padding: 10px; */
            padding: 5px;
            width: 33%; /* Ensure equal width for all columns */
        }

        .signature-table p {
            margin: 5px 0;
        }
       
    </style>
</head>
<body>
<?php 
$ArrGender = ['S/o','D/o'];
    if ($_GET['StuData'] != '') 
    {
        $StuArr = unserialize(urldecode(base64_decode($_GET['StuData'])));
        $RollNo = $StuArr['Roll']; 
        $IcrId = $StuArr['FormId'];
        $SqlIcrData = "SELECT CgId, CfCoId FROM icrregnforms WHERE FormNo=$IcrId LIMIT 1";
        $ResIcrData = fexecute($SqlIcrData);
        $RowIcrData = farray_fetch($ResIcrData); extract($RowIcrData);
        $ArrOfStuImg[$StuArr['Rg']] = $StuArr['StuImg'];
        if (!file_exists($ArrOfStuImg[$StuArr['Rg']])) { $ProfilePath='../uploads/NoImgProf.PNG'; }
        $sel_college = $CgId; $sel_course = $CfCoId;
        $CgName=get_val("select CgName from " . TABLE_COLLEGE . " where CgId='$CgId' limit 1","CgName");
        $ArrStuRgNo[] = $StuArr['Rg'];
        $ArrStuRollNo[] = $RollNo;
        $ArrOfStudentName[] = $StuArr['StuName'];
        $StuFullName = explode('_', $ArrOfStudentName[0]);
        $ExamDate = $StuArr['ExamDate'];
        $ArrOfStuPrefix[] = $StuArr['Prefix'];
        $ArrOfHidChkBox[$StuArr['Rg']] = "1_1";
        $sel_branch_get = $StuArr['branch_id'];
        $BrName=get_val("select branch_name from branch where CfBrId = '$sel_branch_get' limit 1","branch_name");
        $BranchName = $StuArr['Branch'];
        $ArrStuCGPA[] = $StuArr['CGPA'];
        $JsonData[$StuArr['Rg']] = $StuArr['jsonData'];
        $DeptData[] = $StuArr['DeptData'];
        $SesnYear=get_val("select SnYear from Sessions where SnNo='".$StuArr['session']."' limit 1","SnYear");
    }
    // print_r($_POST);die;
    foreach($ArrStuRgNo as $IndexRg => $RgNo) 
    { 
        $CheckBox = $ArrOfHidChkBox[$RgNo];
        $CertFormIdStat = explode('_', $CheckBox);
        if ($CertFormIdStat[1] != 1) { continue; }
        $StuFullName = explode('_', $ArrOfStudentName[$IndexRg]);
        $StudentName = $StuFullName[0];
        $StuFatherName = $StuFullName[1];
        $StuMotherName = $StuFullName[2];
        $StuGender = $StuFullName[3];
        $StuRoll = $ArrStuRollNo[$IndexRg];
        $salutation = $ArrOfStuPrefix[$IndexRg];
        $CertiNumber = json_decode($JsonData[$RgNo]);
        $DeptDataArr = json_decode($DeptData[$RgNo]);
        $CertiNumber = $CertiNumber->CertNo;
        // $deptdata = json_decode($DeptData[$IndexRg]);
        //         echo($deptdata->department);
        //         echo($deptdata->startdate);
        //         echo($deptdata->enddate);
        //   print_r($DeptData);die;
        if ($_GET['StuData'] == '') 
        {
            $deptdata = json_decode($_POST['DeptDatahide'][$RgNo]);
        }else{
            $deptdata = json_decode($DeptData[$IndexRg]); 
        }
        ?>
        <div id="main">
            <div id="prn">P. R. No:&nbsp;&nbsp;&nbsp;<b><?php echo $RgNo; ?></b></div>
            <div id="roll">Seat No:&nbsp;&nbsp;&nbsp;<b><?php echo $StuRoll; ?></b></div>
        </div>
        <div style="width: 100%;">
            <div id="DivProfile">
                <?php 
                    if (file_exists($ArrOfStuImg[$RgNo])) 
                    {
                        ?><img id="profile" src="<?php echo $ArrOfStuImg[$RgNo]; ?>"><?php
                    }
                    else
                    {
                        ?><img id="profile" src="<?php echo $ProfilePath; ?>"><?php
                    }
                    ?>
            </div>
            <div id="DivQrCode">
                <?php 
                    $errorCorrectionLevel ='L';   //array('L','M','Q','H')
                    $matrixPointSize = 4;
                    unset($QRData);
                    $QRData=array("rollno"=>$StuRoll,"prn"=>$RgNo);
                    $QRData=json_encode($QRData);
                    $filename='';
                    $filename = $PNG_WEB_DIR.'QR_Marksheet_'.$RgNo.'.png';
                    QRcode::png($QRData, $filename, $errorCorrectionLevel, $matrixPointSize, 2);
                    ?><img id="QrCode" src="<?php echo $filename; ?>" /><?php
                ?>
            </div>
            <h4 id="certitle"><strong>FELLOWSHIP CERTIFICATE</strong></h4>
            <div id="centerContent">
                <p id="content">This Certificate is awarded to</p>
                <p style="font-family: Georgia, serif;" id="stuName"> <strong><?php echo $salutation.' '.$StudentName; ?></strong></p>
                <p class="italicFont"> 
                    <?php 
                        if ($StuGender == 'M') 
                        {
                            $prefix = $ArrGender[0]; 
                        } 
                        else 
                        { 
                            $prefix = $ArrGender[1]; 
                        }
                        echo $prefix.'  '.$StuFatherName.' and '.$StuMotherName; 
                    ?>
                </p>
                <p class="italicFontSecnd">
                For successful completion of the skill enhancement Fellowship in <?php if ($BrName != '') { echo $BrName; } ?> from <? echo  $deptdata->startdate;?> to <? echo $deptdata->enddate;?> under <?
                  $CgName = ucwords(strtolower($CgName));
                  $CgName = preg_replace_callback('/\((.*?)\)|Mgm/', function($matches) {
                      if (isset($matches[0]) && $matches[0] === 'Mgm') {
                          return 'MGM';
                      }
                      return '(' . ucwords($matches[1]) . ')';
                  }, $CgName);
                  echo $CgName;
                ?>.
                </p>
            </div>

        </div>
        <table class="signature-table">
            <tr>
                <td class="sig-block">
                    <p><strong>Professor & Head</strong></p><br>
                    <p style="font-size:12px">Dept of <?= $deptdata->department;?></p>
                    <p  style="margin-top: 50px;font-size:12px"><?php 
                    $CgName = ucwords(strtolower($CgName));
                    $CgName = preg_replace_callback('/\((.*?)\)|Mgm/', function($matches) {
                        if (isset($matches[0]) && $matches[0] === 'Mgm') {
                            return 'MGM';
                        }
                        return '(' . ucwords($matches[1]) . ')';
                    }, $CgName);
                    echo $CgName;
                    ?></p>
                </td>
                <td class="sig-block">
                    <p > <strong>Dean</strong></p><br>
                    <p style="padding-top: 10px;font-size:12px"><?php
                    $CgName = ucwords(strtolower($CgName));
                    $CgName = preg_replace_callback('/\((.*?)\)|Mgm/', function($matches) {
                        if (isset($matches[0]) && $matches[0] === 'Mgm') {
                            return 'MGM';
                        }
                        return '(' . ucwords($matches[1]) . ')';
                    }, $CgName);
                    echo $CgName;
                     ?></p>
                </td>
                <td class="sig-block">
                    <p><strong>Registrar</strong></p> <!-- Bolded Registrar --><br>
                    <p style="padding-top: 10px;font-size:12px">MGM Institute of Health Sciences, <br>Navi Mumbai</p>
                </td>
            </tr>
        </table>
       <?php
        if ($IndexRg < count($ArrStuRgNo) - 1) {
        echo '<pagebreak />';
        }
    } 
?>
</body>
</html>
<?php
    $html = ob_get_contents();
    ob_end_clean();
    $mpdf->SetHTMLFooter($footerTable);
    $mpdf->WriteHTML($html);
    $mpdf->Output('FellowshipCertificate.pdf','I');
?>