<!-- RegFeesOfflineSave.php -->
<?
require_once("../shared/shared_files.php");
extract($_POST);
$CurrentTime=date('Y-m-d h:i:s');
$login_id=$_SESSION['login_id'];
$SpclValue=$_REQUEST['spcl_value'];
if($_SESSION['CgId']!='')
{ 
	$sel_college=$_SESSION['CgId']; // For College Login...
}

?><script>$(".abc").hide();$("#btnAdd").prop('disabled', true); </script><?php

if($SpclValue=="Session")
{
    $ArrBlank=["FacId", "sel_level", "sel_course", "sel_branch", "EmId"];
    if($_SESSION['CgId']=='') { array_push($ArrBlank,"sel_college"); }
    foreach($ArrBlank as $Element) { ?><script>$("#<?echo $Element;?>").val("");</script><?php }
}
elseif($SpclValue=="Faculty")
{
    $ArrBlank=["sel_level", "sel_course", "sel_branch", "EmId"];
    if($_SESSION['CgId']=='') { array_push($ArrBlank,"sel_college"); }
    foreach($ArrBlank as $Element) { ?><script>$("#<?echo $Element;?>").val("");</script><?php }
}
elseif($SpclValue=="CoLevel")
{
    $ArrBlank=["sel_course", "sel_branch", "EmId"];
    if($_SESSION['CgId']=='') { array_push($ArrBlank,"sel_college"); }
    foreach($ArrBlank as $Element) { ?><script>$("#<?echo $Element;?>").val("");</script><?php }

    $condition="where CfLevelId='$sel_level' and CfFcId='$FacId'";
    if($_SESSION['CgId']!='')
    {
       $condition=$condition." and CfCoId in (select CfCoId from cocolleges where SnNo='$sel_session' and CfIntkLvl='2' and CfCgId='$sel_college' and EntryStat='1')";
    }
    if($_SESSION['CgId']=='')
    { 
        select_course($condition,"1","","","form-control input-sm",$disabled,'ajax_combo3("RegFeesOfflineSave.php","#StuEnrollReport","#DivCollege","",".body_overlay","ShowCollege");',"","","","",$IsAcad,$IsExam,$IsBoth,"1",$AllId,$AllLabel,"1","1",$selectAllActive);
        $condition="";
        }
    else
    {
        select_course($condition,"1","","","form-control input-sm",$disabled,'ajax_combo3("RegFeesOfflineSave.php","#StuEnrollReport","#DivBranch","",".body_overlay","College");',"","","","",$IsAcad,$IsExam,$IsBoth,"1",$AllId,$AllLabel,"1","1",$selectAllActive);
    }
   
}
elseif($SpclValue=="College")
{
    $ArrBlank=["sel_branch", "EmId"];
    foreach($ArrBlank as $Element) { ?><script>$("#<?echo $Element;?>").val("");</script><?php }
    
    // BranchCondition defined in shared_files.php 
    select_branch("1","","","form-control input-sm",$disabled,$BranchCondition,'ajax_combo3("RegFeesOfflineSave.php","#StuEnrollReport","#DivExam","",".body_overlay","Branch");',"",'',"1","");
}
elseif($SpclValue=="Branch")
{
    $ArrBlank=["EmId"];
    foreach($ArrBlank as $Element) { ?><script>$("#<?echo $Element;?>").val("");</script><?php }
    if(!empty($SpclId) and  $SpclId!='undefined'){ $Condition="and CfBrId='$SpclId'"; }
    $Condition=$Condition." and (EmSrNo='1' or EmLatEntry='Y')";
    select_exam("1","","","form-control input-sm",$disabled,$Condition,'ajax_combo3("RegFeesOfflineSave.php","#StuEnrollReport","#SaveMessage","",".body_overlay","Exam");',$label,"","0","");
}
elseif($SpclValue=="Exam")
{
    if($_SESSION['CgId']=='')
    {
        ?><script>ajax_combo3("RegFeesOfflineSave.php","#StuEnrollReport","#ShowStudList","",".body_overlay","ShowStudList");</script><?
    }
    elseif($_SESSION['CgId']!='')
    {
        ?><script>ajax_combo3("RegFeesOfflineSave.php","#StuEnrollReport","#ShowStudList","",".body_overlay","ShowStudList");</script><?
    }
}
elseif($SpclValue=="ShowCollege")
{
    $ArrBlank=["sel_college","sel_branch", "EmId"];
    foreach($ArrBlank as $Element) { ?><script>$("#<?echo $Element;?>").val("");</script><?php }
    $SnSrNo=GetSnSrNo($sel_session);
	$GetRecentSnNo=get_val("SELECT SnNo from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course' and SnSrNo<='$SnSrNo' and EntryStat='1' order by id desc limit 1","SnNo");
    if(COLLEGE_MASTER_MODE=='HELATH_SCIENCE')
    {
        $Condition=" where CfFcId='$FacId' and CgId In (SELECT CfCgId from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course' and SnNo='$GetRecentSnNo' and EntryStat='1')";
    }
    elseif(COLLEGE_MASTER_MODE=='TECHNICAL')
    {
        $Condition=" where CfFcId like '%|$FacId|%' and CgId in (SELECT CfCgId from cocolleges where SnNo='$GetRecentSnNo' and CfIntkLvl='2' and CfCoId='$sel_course' and CfLevelId='$sel_level' and EntryStat='1')";
    }
    // ShowClgCode defined in shared_files.php 
    select_college("1","","","form-control input-sm chosen",$disabled,$Condition,"",'ajax_combo3("RegFeesOfflineSave.php","#StuEnrollReport","#DivBranch","",".body_overlay","College");','',$AllId,$AllLabel,$ShowClgCode,"","");
    $Condition="";

    ?>
    <!-- If faculty login then after course selection show that course branch only -->
    <script type="text/javascript">ajax_combo3("RegFeesOfflineSave.php","#StuEnrollReport","#DivBranch","",".body_overlay","College")</script>
    <?
}
elseif($SpclValue=="ShowStudList")
{
    if ($sel_session == '' OR $FacId == '' OR $sel_level == '') 
    {
        new_alert('fa fa-warning', 'WARNING', 'Please Select Academic Year, Faculty & Course Level...!', 'Red', 'close');
        exit();
    }
    ?><script>$(".abc").show(); </script> <?php require("RegFeesOfflineTbl.php"); 
}
elseif($SpclValue=="SaveAll")
{
	// echo "<pre>"; print_r($_POST);
	if ( (empty(array_filter($txnNo))) OR (empty(array_filter($admDate))) OR (empty(array_filter($Fees))) )
	{
		new_alert('fa fa-warning', 'WARNING', 'Please Enter All Details...!', 'Red', 'close');
		?><script>$(".abc").show(); </script>
        <script>ajax_combo3("RegFeesOfflineSave.php","#StuEnrollReport","#ShowStudList","",".body_overlay","ShowStudList");</script><?
        exit();
	}
	$PaymentType = 2; // Defined for offline payment
	$PaymentMode="OFFLINE";
	$InitiateTime=$CurrentTime;
	$PaymentBy=$login_id;

		foreach ($StuId as $Index => $SingleStuId) 
		{
			$JsonData = json_decode($StuData[$Index]);
			// echo "<br><br>".$JsonData->$SingleStuId->Faculty; print_r($JsonData);
			$SnNo = $JsonData->$SingleStuId->session;
			$Faculty = $JsonData->$SingleStuId->Faculty;
			$CoId = $JsonData->$SingleStuId->Course;
			$EmId = $JsonData->$SingleStuId->Exam;
			$CgId = $JsonData->$SingleStuId->College;
			$UniqId = $JsonData->$SingleStuId->UniqId;

            // store Reg+late fees
            $LateAmount = $LateFees[$Index];
			$PaymentAmnt = $Fees[$Index];
			$PaymentTxnNo = $txnNo[$Index];
			$PaymentDate = $admDate[$Index];
            $StuEnrollNo = $EnrollNo[$Index];

            if ($StuEnrollNo != '') 
            {
                fexecute("UPDATE TabStuPersonal SET `StuEnrollNo` = '$StuEnrollNo' WHERE StuSnNo = '$sel_session' AND StuId = '$SingleStuId' LIMIT 1");
            }

			if ($PaymentTxnNo != '' AND $PaymentDate != '') 
			{
				// checkdup
				$SqlDup = get_val("SELECT PaymentId FROM PaymentResponse WHERE SnNo = '$sel_session' AND CoId = '$CoId' AND EmId = '$EmId' AND CgId = '$CgId' AND PaymentMode = 'OFFLINE' AND StuId = '$SingleStuId'","PaymentId");
				if ($SqlDup == '') 
				{
					$SqlResult=PaymentResponse("", 'AF', $SnNo, $ExmId, $EmId, $ShId, $RgNo, $AfId, $EfId, $StuCate, $EsId, $PaymentOrdId, $PaymentAmnt, "", $PaymentRefId, $PaymentTxnId, $PaymentTxnNo, $PaymentResCode, $PaymentType, $PaymentMode, $PaymentStat, $PaymentMsg, $PaymentRcpt, $PaymentTime, $PaymentBy, $UniqId, $PaymentDate,$SingleStuId,$PaymentReconcileStat,$PaymentReconcileBy,$PaymentReconcileTime,$PaymentBillNo,$ServiceID,$ServiceName,$CoId,$CgId,$MeritListNo,$InitiateTime,$BankTranNo,$LateAmount);
				}
				else
				{
					$SqlUpdatePay = "UPDATE PaymentResponse SET PaymentTotAmnt = '$LateAmount', PaymentTxnNo = '$PaymentTxnNo', PaymentDate = '$PaymentDate', PaymentAmnt = '$PaymentAmnt' WHERE SnNo = '$sel_session' AND CoId = '$CoId' AND EmId = '$EmId' AND CgId = '$CgId' AND PaymentMode = 'OFFLINE' AND StuId = '$SingleStuId'";
					$ResUpdate = fexecute($SqlUpdatePay);
				}
				
			}
		}
		if ($SqlResult OR $ResUpdate) 
		{
			new_alert('fa fa-check', 'SUCCESS',"Fees Data Saved Successfully...!!", 'Green', 'close');

            ?>
            <script>$(".abc").show(); </script>
            <script>ajax_combo3("RegFeesOfflineSave.php","#StuEnrollReport","#ShowStudList","",".body_overlay","ShowStudList");</script><?
			exit();
		}
}
?>

<script type="text/javascript">
    $(".chosen").chosen();
</script>