<?php
///ob_start();
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];

date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');

/*include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4','','',10,10,45,10,10,10);
$mpdf->SetDisplayMode('fullpage');
$mpdf->setFooter("||Print Date: $TimeStamp");*/

if($_SESSION['CgId']!='') 
{
    $CgId=$_SESSION['CgId'];
}
else
{
    $CgId = $sel_college;
    $ColgCondi = " and acad.StuAcadCgId='$CgId'"; 
}
$CoName=GetMasterName("Courses",$sel_course);
$BrName=GetMasterName("branch",$sel_branch);
$ModuleName=get_val("SELECT CdDesc FROM `codes` WHERE `CdType`='FormType' and CdId='$FeeFormType' limit 1","CdDesc");
?>
<?
$header='
<table border="1" width="100%" style="border-collapse: collapse;">
    <tbody>
        <tr>
            <td align="center"><img src="'.UNIVERSITY_LOGO.'" height="13%" width="13%" /></td>
            <td align="center" colspan="3">
                <h1 style="font-size: 23px;">'.UNIVERSITY_NAME_HALLTICKET.'</h1>
                <br>
                <h2><b>'.$ModuleName.' Fees Receipt</b></h2>
            </td>
        </tr>

    </tbody>
</table>
';
/// $mpdf->SetHTMLHeader($header);
echo $header;
$footer='
<p style="float: left;">Computer Generated Provisional Receipt</p>
<p>||Print Date:'. $TimeStamp.'</p>
';
//&nbsp;&nbsp;Page {PAGENO} of {nb}
///$mpdf->setFooter($footer);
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
if($SingleReceipt == 1){
    $condition=" and StuId='$StuId' ";
}else{
    $condition=" "; 
}
$count=0;
$Module=get_val("SELECT CdCode FROM `codes` WHERE `CdType`='FormType' and CdId='$FeeFormType' limit 1","CdCode");
$SqlFetch = "select * from PaymentResponse where SnNo='$sel_session' and EmId='$EmId' and Module='$Module' and PaymentStat='1' $condition";
$ResFetch=fexecute($SqlFetch);
while($GetFetch=farray_fetch($ResFetch))
{
    extract($GetFetch);
    echo $SqlStudDetails="select per.StuFirstNameEng,per.StuMidNameEng,per.StuLastNameEng,per.StuRgNo,per.StuId,per.StuAppNo,per.StuSnNo,per.StuGender, res.StuPhyHand,res.StuSocialRes,res.StuConstiCate,acad.StuAcadFacId,acad.StuAcadCoId,acad.StuAcadBrId,acad.StuAcadEmId,acad.StuAcadCgId from  TabStuPersonal as per join TabStuReservation as  res ON per.StuId = res.StuId join TabStuAcademic as acad ON per.StuId = acad.StuId where per.StuId='$StuId' and acad.StuAcadFacId='$sel_faculty' and acad.StuAcadCoId='$sel_course' and acad.StuAcadBrId='$sel_branch' and acad.StuAcadEmId='$EmId' $ColgCondi  limit 1";
    $ResStudDetails=fexecute($SqlStudDetails);
    while($RowStudDetails=farray_fetch($ResStudDetails))
    {
        extract($RowStudDetails);
        echo $FullName = $StuFirstNameEng." ".$StuMidNameEng." ".$StuLastNameEng;
    ?>
        <div class="col-sm-6" style="width: 35%; float: left;">
            <p><b>Student Name</b></p>
            <p><b>Program</b></p>
            <p><b>Specialization</b></p>
            <p><b>Form No</b></p>
            <p><b>Payment Status </b></p>
            <p><b>Payment Transaction ID</b></p>
            <p><b>Payment Date</b></p>
            <p><b>Application Fee (Rs.Ps) </b></p>
            <p><b>Payment Gateway Transaction ID</b></p>
        </div>
        <div class="col-sm-6" style="width: 65%; float: left;">
            <p><span>:</span>  <?= $FullName;?></p>
            <p><span>:</span>  <?= $CoName;?></p>
            <p><span>:</span>  <?= $BrName;?></p>
            <p><span>:</span>  <?= $StuAppNo;?></p>
            <p><span>:</span>  <?= $PaymentMsg;?></p>
            <? if($PaymentTxnId != ''){$TranxId=$PaymentTxnId;}else{$TranxId='NA';}?>
            <p><span>:</span>  <?= $TranxId; ?></p>
            <p><span>:</span>  <?= date('d-m-Y', strtotime($PaymentTime)); ?></p>
            <p><span>:</span>  <?= $PaymentAmnt;?></p>
            <? if($PaymentTxnNo != ''){$TranxNo=$PaymentTxnNo;}else{$TranxNo='NA';}?>
            <p><span>:</span>  <?= $TranxNo; ?></p>
        </div>
        <pagebreak />
    <?
    }
        
}

?>  
</body>
</html>
<? echo $html;die();


$html = ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML($html);
$blankpage = $mpdf->page + 1;
$mpdf->DeletePages($blankpage);
$mpdf->Output(); 
exit;

?>