<?php
session_start();
$login_id=$_SESSION['login_id'];
$sturoleid=$_SESSION['sturoleid'];
$sid=$_SESSION['FormNo'];
$StuUniqId=$uniq_id=$_SESSION['uniq_id'];

require_once("../shared/config.php");
require_once("../shared/shared_files.php");
require_once("../shared/header_menu2.php");
require_once("../shared/ParamConfig.php");
$login_id=$_SESSION['login_id'];
if($_SESSION['login_id']=='')
{
    header('Location: ../index.php');
    ?><script>window.location.href="../index.php";</script><?php
	exit();
}
if(PARAM_CONFIG_MODE!='MGM' and PARAM_CONFIG_MODE!='MUHS')
{
	$SqlAddrDetails="select StuMobNo, StuEmailId from TabStuAddress where StuUniqId='$StuUniqId' and StuStat='1' limit 1";
	$ResAddrDetails=fexecute($SqlAddrDetails);
	$GetAddrDetails=farray_fetch($ResAddrDetails);
	extract($GetAddrDetails);

	$SqlPersDetails="select StuId as ReqStuId, StuAdmMode, StuWrkFlwMode, StuSnNo,EntryStat from TabStuPersonal where StuUniqId='$StuUniqId' and StuStat='1' limit 1";
	$ResPersDetails=fexecute($SqlPersDetails);
	$GetPersDetails=farray_fetch($ResPersDetails);
	extract($GetPersDetails);

	if($EntryStat=="12")
	{
		$StuProfFilled ="True";
	}
	else
	{
		$StuProfFilled ="False";
	}
	
	$MeritList = "2";
	$MeritListCondition = " and pref.StudPreStudId IN (SELECT StuId from TempAllotMaster where MeritListNo='$MeritList')";
	$GetStuPrefAllotStat = get_val("SELECT count(*) as Cnt FROM `PreAdmStudRequest` as req join `PreAdmStudPref` as pref on req.StudReqStuId = pref.StudPreStudId where req.StudReqUniqId='$StuUniqId' and pref.StuPrefAllotStat ='4' and req.StudReqPayStat ='1' and req.StudReqStat='1' and req.EntryStat='E' and pref.StudPrefStat='1' and pref.EntryStat='E' $MeritListCondition ","Cnt");
	if ($GetStuPrefAllotStat>"0") 
	{
		$StuAlloted = "True";
	}
	else
	{
		$StuAlloted = "False";
		$AlertMessage="Your Eligibility Is Not Proceed Yet.";
	}
	?>
	<html>
	<script src="../js/jquery.validate.min.js"></script>
	<body onload="changeHashOnLoad();">
	<?php

	$SArrayOfChildRelatedPage[]="TabStudRegForm.php";
	$_SESSION['SArrayOfChildRelatedPage']=$SArrayOfChildRelatedPage;
	if($StuWrkFlwMode=='2')
	{ 
		include 'stu_dashboard.php';
	}
	elseif($StuWrkFlwMode=='3')
	{
		include 'ModeOfAdmissions.php';
	}
	if (PARAM_CONFIG_MODE!='SSUHS') 
	{
		if($sid=='')
		{
			include("EmailMobValidation.php");
		}
	}
}
?>
</body>
<footer id="main">
	<?php require_once("../shared/footer.php"); ?>
</footer>
</html>
