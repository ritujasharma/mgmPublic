<?php

ob_start();
require_once("../shared/shared_files.php");

$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A'); 
extract($_POST);

if($Mode=='')
{
	include('../MPDF/mpdf.php');
	$mpdf=new mPDF('win-1252','A4','','',8,8,10,10,5,5);
	$mpdf->SetDisplayMode('fullpage');
	$mpdf->SetHTMLFooter("Print Date: $TimeStamp");
	$RgNo=$_SESSION['RgNo'];
	
}
if(!empty($_REQUEST['A']))
{
	$ElgId=base64_decode($_REQUEST['A']);
}
// mamta ( reference StuEnrollRptFeeReciptSave.php page )
$PayCondi = "";
if(!empty($_REQUEST['B']))
{
	$PayResAutoId=base64_decode($_REQUEST['B']);
	$PayCondi = " and PaymentId = '$PayResAutoId'";
}
	$WrkFlwElgStud=GetWrkFlwElgStud($ElgId, "1");
	foreach($WrkFlwElgStud as $Index => $Value)
	{
		$SnNo=$Value['SnNo'];
		$ExmId=$Value['ExmId'];
		$EmId=$Value['EmId'];
		$CgId=$Value['CgId'];
		$AfId=$Value['AfId'];
		$Extra1=$Value['Extra1'];
		$RgNo=$Value['RgNo'];
	}
	$ShId=GetShId($SnNo,$ExmId,$EmId);
	$EfId=GetInsExamForm($SnNo, $ExmId, $EmId, $CgId, $RgNo, $AfId, '1', $Extra1);

	$SqlExam="select * from PaymentResponse where RgNo='$RgNo' and EfId='$EfId' and PaymentStat='1' and module='EF' $PayCondi limit 1";
	$ResultExam=fexecute($SqlExam);
	$DataExam=farray_fetch($ResultExam);
	extract($DataExam);
	$NewExtra1=get_val("SELECT EfAprEsId FROM `ExamForms` WHERE `EfId` ='$EfId' limit 1","EfAprEsId");
	$PrintEsId=explode("|",$NewExtra1);
	
	$SnName=GetSnName($SnNo);
	$ExmName=GetExmName($ExmId);
	$ExmSrNo=GetExmSrNo($ExmId);
	$EmName=GetEmName($EmId);
	$Branch=GetCfBrId($EmId);

	//Fetch Student Data From 'icrregnforms' Table...
	$form="select Name,Father,Mother,CfLastName,CgId,CfCoId,Sex,EMail from  icrregnforms where RgNo='$RgNo' limit 1";
	$result=fexecute($form);
	$data=farray_fetch($result);
	extract($data);
	
	$CandidateName=$Name." ".$Father." ".$CfLastName;
	$Gender=get_val("select CdDesc from codes where CdType='SX' and CdCode='$Sex' limit 1","CdDesc");
	$course=get_val("select CoName from Courses where CfCoId='$CfCoId' limit 1 ","CoName"); 
	$BrName=get_val("select branch_name from branch where CfBrId='$Branch' limit 1 ","branch_name"); 
	$colg_name=get_val("select CgName from Colleges where CgId='$CgId' limit 1", "CgName");
?>
<html>
<head>
<style>
table, th, td {
    border: 1px solid black;
    border-collapse: collapse;
    padding: 5px;
}
table tr td{font-size:12px;}
</style>
</head>
<body>
<div class="container" style="padding-top:30px;">
	<? 
	if(file_exists('ExamFormReceiptTbl.php'))
	{
		include 'ExamFormReceiptTbl.php';
	}
	elseif(file_exists('../admin/ExamFormReceiptTbl.php'))
	{
		
		include '../admin/ExamFormReceiptTbl.php';
	}
	
	?>
</div>
</body>
</div>
</html>
<?
if($Mode=='')
{
	
	$html=ob_get_contents();
	ob_end_clean();
	$mpdf->WriteHTML(utf8_encode($html)); // HTML contains invalid UTF-8 character(s) - this error we added this line
	$mpdf->Output();
}
?>