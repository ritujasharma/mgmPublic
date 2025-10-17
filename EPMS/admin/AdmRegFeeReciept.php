<?
ini_set('max_execution_time', '30000'); //300 seconds = 5 minutes
ini_set('display_errors', 1);
ob_start();
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
extract($_POST);
include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4','','',10,10,45,10,10,10);
$mpdf->useSubstitutions = false; 
$mpdf->simpleTables = true;
$mpdf->SetDisplayMode('fullpage');
$mpdf->useSubstitutions = false; 
$mpdf->simpleTables = true;

extract($_POST);
//$StuId='2159';
//$sel_session = '2';

$sel_session=base64_decode($_REQUEST['A']);
$StuId=base64_decode($_REQUEST['F']);

$header='
<table border="1" width="100%" style="border-collapse: collapse;">
    <tbody>
        <tr>
            <td align="center"><img src="'.UNIVERSITY_LOGO.'" height="13%" width="13%" /></td>
            <td align="center" colspan="3">
                <h1 style="font-size: 23px;">'.UNIVERSITY_NAME_HALLTICKET.'</h1>
                <br>
                <h2><b>Fees Receipt</b></h2>
            </td>
        </tr>

    </tbody>
</table>
';
$mpdf->SetHTMLHeader($header);

$footer='
<table width="100%" style="border:0px !important;">
    <tr>
        <td width="33.33%" align="left" style="font-size:12px !important; border:0px;">Print Date:'.$TimeStamp.'</td>
        <td width="13.33%"  style="font-size:12px; border:0px !important; text-align:center;">&nbsp;&nbsp;Page {PAGENO} of {nb}</td>
    </tr>
</table>
';
$mpdf->SetHTMLFooter($footer);
?>
<html>
<head>
<style type="text/css">
table thead tr th {
    padding:08px !important;
}
table tbody td {
    font-size: 12px;
    padding:08px !important;
}
</style>
</head>
<body>
<?
$SqlFetch = "select * from PaymentResponse where SnNo='$sel_session' and Module='MA' and StuId='$StuId' and PaymentStat='1'";
$ResFetch=fexecute($SqlFetch);
while($GetFetch=farray_fetch($ResFetch))
{
    extract($GetFetch);

    $SqlCoDetail = "SELECT * from PreAdmStudPref WHERE StudPreStudId='$StuId' AND StudPrefStat='1' AND EntryStat='E'";
    $ResCoDetail=fexecute($SqlCoDetail);
    while($RowCoDetail=farray_fetch($ResCoDetail))
    {
        extract($RowCoDetail);
        $SqlStudDetails="select StuFirstNameEng,StuMidNameEng,StuLastNameEng,StuAppNo from TabStuPersonal where StuId='$StuId'  limit 1";
        $ResStudDetails=fexecute($SqlStudDetails);
        while($RowStudDetails=farray_fetch($ResStudDetails))
        {
            extract($RowStudDetails);
            $FullName = $StuFirstNameEng." ".$StuMidNameEng." ".$StuLastNameEng;
            $StuCoName=get_val("select CoName from Courses where CfCoId='$StudPrefCoId' limit 1","CoName");
            $StuBrName=get_val("select branch_name from branch where CfBrId='$StudPrefBrId' limit 1","branch_name");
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
                <p><span>:</span>  <?= $StuCoName;?></p>
                <p><span>:</span>  <?= $StuBrName;?></p>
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
}
?>
</body>
</html>
<?
$html = ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML($html);

$blankpage = $mpdf->page + 1;
$mpdf->DeletePages($blankpage);
$mpdf->Output(); 
exit;
?>