<?
session_start();
$login_id=$_SESSION['login_id'];
$sturoleid=$_SESSION['sturoleid'];

require_once("../shared/shared_files.php");
extract($_POST);


if($_REQUEST['spcl_value']=='SaveExamForm')
{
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
	if(SESSION_CALENDAR=="True")
	{
		$SnDtType=DataEntryStat($ExmId, $EmId, "2", $CurrentDate, $ExtraParam, "1", "Exam Form Filling Date Is Closed...!");
		if($SnDtType=="")
		{
			new_alert('fa fa-warning', 'WARNING', 'Exam Form Filling Date Is Closed...!', 'Red', 'close', 'ExamFormList.php');
			exit();
		}
	}


    $EfAprEsId="|".implode("|",$ArrElgEsId)."|";
    $ShId=GetShId($SnNo,$ExmId,$EmId);
	$EncodeElgId=base64_encode($ElgId);
	if(PARAM_CONFIG_MODE=="HBSU" or PARAM_CONFIG_MODE=="BATU")
	{
		$ExamForHref="ExamFormViewHBSU.php?A=".$EncodeElgId;
	}
	else 
	{
		$ExamForHref="ExamFormView.php?A=".$EncodeElgId;
	}
	if(empty($ArrElgEsId))
	{
		new_alert('fa fa-warning', 'WARNING', 'Please select appear subjects to fill exam form ...!', 'Red', 'close', $ExamForHref);exit();
	}
	$ChkDuplicate=get_val("select EfId from ExamForms where ExmId='$ExmId' and EfShId='$ShId' and EfEmId='$EmId' and EfRgId='$RgNo' limit 1","EfId");
	
	if($ChkDuplicate=="")
	{
		$EfId=GetInsExamForm($SnNo, $ExmId, $EmId, $CgId, $RgNo, $AfId, '', $EfAprEsId, $CurrentTime, $login_id, $EfPrefCent);
	}
	else 
	{
		$UpdExamForm="update ExamForms set EfAprEsId='$EfAprEsId' where EfId='$ChkDuplicate' limit 1";
        $ResUpdExamForm=fexecute($UpdExamForm);
        $EfId=$ChkDuplicate;

	}
    
	$TrackString=array("Table"=>"ExamForms","SnNo"=>$SnNo,"ExmId"=>$ExmId,"EmId"=>$EmId,"EfAprEsId"=>$EfAprEsId,"CgId"=>$CgId,"RgNo"=>$RgNo,"AfId"=>$AfId,"CurrentTime"=>$CurrentTime,"login_id"=>$login_id,"EfPrefCent"=>$EfPrefCent,"EfId"=>$EfId);
	$Module="FILLEXAMFORM";
	CreateErrorLog("ExamForm.txt",$Module,$TrackString);
    if($EfId!="")
    {
		$Href=$ExamForHref;
		?> <script> window.location.href='<? echo $Href; ?>';</script><?
        new_alert('fa fa-check', 'SUCCESS', 'Exam Form Details Saved Successfully...!', 'Green', 'close', 'ExamFormList.php');
		exit();
    }
    else
    {
        new_alert('fa fa-warning', 'WARNING', 'Failed To Save Exam Form Details...!', 'Red', 'close', 'ExamFormList.php');
		exit();
    }
}
elseif($_REQUEST['spcl_value']=='PayExamForm')
{
	$json_decode=json_decode($ExtraInfo,true);
	extract($json_decode);
	if(PAYMENT_REDIRECT_DOMAIN=='PAYMENT_REDIRECT_DOMAIN')
	{
		new_alert('fa fa-warning', 'WARNING', 'Please Configured the Payment Url...!', 'Red', 'close', 'ExamFormList.php');exit();
	}
	
	$SqlExam="SELECT  `Mobile`, `EMail`,StuId FROM `icrregnforms` WHERE RgNo='$RgNo' limit 1";
	$ResExam=fexecute($SqlExam);
	$data=farray_fetch($ResExam);
	extract($data);
	$email=$EMail;
	$mobile=$Mobile;
	
	$ArrPayInfoHeaders=["Module","PaymentAmnt","SnNo","ExmId","EmId","CgId","AfId","EsId","RgNo","EfId","MasterType","Email","Mobile","CoId","StuId","ElgId"];
	$ArrPayInfoValues=["EF",$ExamFormFees,$SnNo,$ExmId,$EmId,$CgId,$AfId,$Extra1,$RgNo,$EfId,"ExamForm",$email,$mobile,$CoId,$StuId,$ElgId];

	$StrPayInfoHeaders=implode("*", $ArrPayInfoHeaders);
	$StrPayInfoValues=implode("*", $ArrPayInfoValues);

	$ArrPayInfo=[$StrPayInfoHeaders, $StrPayInfoValues];
	$StrPayInfo=implode("^", $ArrPayInfo);
	
	$OnClick = "../MOPG/PayRequest.php?A=".base64_encode($StrPayInfo);?>
	<script> window.location.href='<? echo $OnClick;?>';</script><?
}
?>