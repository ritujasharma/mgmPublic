<?php
ob_start();
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
$StuId = base64_decode($_GET['F']);
$SessionNo = base64_decode($_GET['A']);

date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');

include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4-L','','',10,10,55,10,10,10);
$mpdf->SetDisplayMode('fullpage');
$mpdf->setFooter("||Print Date: $TimeStamp");

//$ModuleName=get_val("SELECT CdDesc FROM `codes` WHERE `CdType`='FormType' AND CdCode='CET' limit 1","CdDesc");
?>
<?
$header='
<table border="1" width="100%" style="border-collapse: collapse;">
    <tbody>
        <tr>
            <td align="center"><img src="'.UNIVERSITY_LOGO.'" height="13%" width="13%" /></td>
            <td align="center" colspan="3">
                <h3>'.UNIVERSITY_NAME_HALLTICKET.'</h3>
                <br>
                <h4><b>Registration Fees Receipt</b></h4>
            </td>
        </tr>

    </tbody>
</table>
';
$mpdf->SetHTMLHeader($header);

$footer='
<p style="float: left;">Computer Generated Provisional Receipt</p>
<p>||Print Date:'. $TimeStamp.'</p>
';
//&nbsp;&nbsp;Page {PAGENO} of {nb}
$mpdf->setFooter($footer);
?>
<html>
<head>
    <style type="text/css">
    body{
        font-family: Arial;
    }
    table tr tr {
    background-color:#d8d6d4;
    }
    table tr th {
    font-size:12px;
    padding:3px !important;
    padding-left:05px !important;
    }
    table tbody td {
    font-size:12px;
    padding:2px !important;
    padding-left:05px !important;
    }
    </style>
</head>
<body>
<?
$Module='CET';
$SqlCetFees = "SELECT pr.Module,pr.SnNo,pr.UniqId,pr.RgNo,pr.StuId,pr.PaymentAmnt,pr.PaymentStat,pr.PaymentMsg,pr.PaymentTxnId,pr.PaymentTime,sr.StudReqSnNo,sr.StudReqAdmMode,sr.StudReqAdmModeId,sr.StudReqStuId,sr.StudReqUniqId,sr.StudReqAmnt,sr.StudReqPayStat,sr.StudReqStat,sr.EntryStat from PaymentResponse AS pr JOIN PreAdmStudRequest AS sr ON pr.StuId=sr.StudReqStuId where SnNo='$SessionNo' AND StudReqSnNo='$SessionNo' AND StuId='$StuId' AND StudReqStuId='$StuId' and Module='$Module' AND StudReqStat='1' AND PaymentStat='1' AND StudReqAdmModeId IN ($StuAdmModId) GROUP BY StudReqAdmModeId";
// and PaymentStat='1'
$ResCetFees=fexecute($SqlCetFees);
while($GetCetFees=farray_fetch($ResCetFees))
{
    extract($GetCetFees);
    $CetExamName = get_val("SELECT AdmModeName FROM AdmModeConfig WHERE AdmModeType=3 AND AdmModeId='$StudReqAdmModeId'","AdmModeName");
    $ArrCetExam[] = $CetExamName;
    $ArrPayStatus[] = $PaymentMsg;
    if($PaymentTxnId != ''){$TranxId=$PaymentTxnId;}else{$TranxId='NA';}
    $ArrTxnId[] = $TranxId;
    $ArrPayTime[] = $PaymentTime;
    $ArrPayAmt[] = $PaymentAmnt; // PaymentAmnt, StudReqAmnt
    if($PaymentTxnNo != ''){$TranxNo=$PaymentTxnNo;}else{$TranxNo='NA';}
    $ArrTxnNo[] = $TranxNo;
}
    $FullName = get_val("SELECT CONCAT(StuFirstNameEng, ' ' ,StuMidNameEng, ' ' ,StuLastNameEng) AS Name FROM  TabStuPersonal WHERE StuId='$StuId' limit 1","Name");
    $AppNo = get_val("SELECT StuAppNo FROM  TabStuPersonal WHERE StuId='$StuId'  limit 1","StuAppNo");
    if ($AppNo!='') {$StuAppNo=$AppNo;}else{$StuAppNo='-';}
?>  

<h4>Student Name: <?= $FullName;?></h4>
<table style="width: 100%;border-collapse: collapse;" cellpadding="5px" cellspacing="5px" border="1">
    <thead>
        <tr>
            <th style="text-align: center;">Sr. No</th>
            <th style="text-align: left;">Program</th>
            <th style="text-align: center;">Form No</th>
            <th style="text-align: center;">Payment Status</th>
            <th style="text-align: center;">Payment Date</th>
            <th style="text-align: center;">Application Fee (Rs.Ps)</th>
            <th style="text-align: center;">Payment Transaction ID</th>
            <th style="text-align: center;">Payment Gateway Transaction ID</th>
        </tr>
    </thead>
   
    <?php
    $i = 1;
    foreach ($ArrCetExam as $key => $value)
    {
        ?>
        <tr>
        <td style="text-align: center;"><?php echo $i;?></td>
        <td style="text-align: left;"><?php echo $ArrCetExam[$key];?></td>
        <td style="text-align: center;"><?php echo $StuAppNo;?></td>
        <td style="text-align: center;"><?php echo $ArrPayStatus[$key];?></td>
        <td style="text-align: center;"><?= date('d-m-Y', strtotime($ArrPayTime[$key])); ?></td>
        <td style="text-align: center;">&#x20B9;<?php echo $ArrPayAmt[$key];?></td>
        <td style="text-align: center;"><?php echo $ArrTxnNo[$key]; ?></td>
        <td style="text-align: center;"><?php echo $ArrTxnId[$key]; ?></td> 
        </tr>
        <?
        $i++;
    }
    ?>  
</table>
<!-- <p><span>:</span>  <?= $PaymentAmnt;?></p> -->
<!-- <th >Payment Gateway Transaction ID <?php echo $ArrTxnNo[$key]; ?></th>
<th >Payment Transaction ID <?php echo $ArrTxnId[$key]; ?></th> -->
</body>
</html>
<?
$html = ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML($html);

// $blankpage = $mpdf->page + 1;
// $mpdf->DeletePages($blankpage);
$mpdf->Output(); 
exit;
?>