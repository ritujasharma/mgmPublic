<?php
require_once("../shared/shared_files.php");
extract($_POST);
$loginId=$_SESSION['login_id'];

if(isset($_SESSION['CgId'])){ $CgId=$_SESSION['CgId']; }
if(isset($_SESSION['CfFcId'])){ $CfFcId=$_SESSION['CfFcId']; }
if(isset($_SESSION['login_id'])){ $login_id=$_SESSION['login_id']; }

$ShowStudListFunc='ajax_combo3("ApprovHallticketSave.php","#HallTicktApprov","#TdCollege","",".body_overlay","Course1")';
if($_SESSION['CgId']!="")
{
    $ShowStudListFunc='ajax_combo3("ApprovHallticketSave.php","#HallTicktApprov","#TdBranch","",".body_overlay","Course2")';
}

if($_REQUEST['spcl_value']=='Session')
{
    ?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);</script><?
    $ArrBlank=["ExmId","sel_faculty","sel_course","sel_branch","EmId","sel_subject"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("ApprovHallticketSave.php","#HallTicktApprov","#TdFaculty","",".body_overlay","ExamName")');
    exit();
}

if($_REQUEST['spcl_value']=='ExamName')
{
    ?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);</script><?
    $ArrBlank=["sel_faculty","sel_course","sel_branch","EmId","sel_subject"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("ApprovHallticketSave.php","#HallTicktApprov","#TdCourse","",".body_overlay","Faculty")');
}

if($_REQUEST['spcl_value']=='Faculty')
{
    ?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);</script><?
    $ArrBlank=["sel_course","sel_branch","EmId","sel_subject"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_course("","1","0","","form-control input-sm",$disabled,$ShowStudListFunc);
}

if($_REQUEST['spcl_value']=='Course1')
{
    ?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);</script><?
    $ArrBlank=["sel_college","sel_branch","EmId","sel_subject"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }

    if(COLLEGE_MASTER_MODE=='HELATH_SCIENCE')
    {
        $condition=" where CfFcId='$sel_faculty' and CgId In (select CfCgId from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course')";
    }
    elseif(COLLEGE_MASTER_MODE=='TECHNICAL')
    {
        $condition=" where CfFcId like '%|$sel_faculty|%' and CgId In (select CfCgId from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course')";
    }
    // ShowClgCode defined in shared_files.php 
    select_college("1","","","form-control input-sm chosen",$disabled," $condition ","",'ajax_combo3("ApprovHallticketSave.php","#HallTicktApprov","#TdBranch","",".body_overlay","Course2")',"","","",$ShowClgCode);
    ?>
		<script type="text/javascript">
			$(".chosen").chosen();
		</script>
	<?
}

if($_REQUEST['spcl_value']=='Course2')
{
    ?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);</script><?
    $ArrBlank=["sel_branch","EmId","sel_subject"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    // BranchCondition defined in shared_files.php
    select_branch("1","0","","form-control input-sm",$disabled,$BranchCondition,'ajax_combo3("ApprovHallticketSave.php","#HallTicktApprov","#TdExam","",".body_overlay","Branch")');
}

if($_REQUEST['spcl_value']=='Branch')
{
    ?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);</script><?
    $ArrBlank=["EmId","sel_subject"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_exam("1","0","","form-control input-sm",$disabled,'','ajax_combo3("ApprovHallticketSave.php","#HallTicktApprov","#StudentList","",".body_overlay","StuData")');
}

if($_REQUEST['spcl_value']=='StuData')
{
    ?><script>$(".abc").show();$("#btn_print").prop("disabled",false);</script><?
    include("ApprovHallticketTbl.php");
}

if($_REQUEST['spcl_value']=='SaveHallTkt')
{
	if(SESSION_CALENDAR=="True")
	{
		$SnDtType=DataEntryStat($ExmId, $EmId, "11", $CurrentDate, $ExtraParam, "1", "Hallticket Approval Date Is Closed...!");
		if($SnDtType=="")
		{
			new_alert('fa fa-warning', 'WARNING', 'Hallticket Approval Date Is Closed...!', 'Red', 'close');
			exit();
		}
	}
	
	$ExmSrNo=GetExmSrNo($ExmId);
	$CondId='7'; // Condition Id For Hallticket Approval Students...
	$WrkFlwId=GetWrkFlwId($ExmSrNo,$EmId,$CondId); // To Get Workflow Id Where Approve Hallticket Condition Is Assigned...
	$GetWrkFlwStatus=CheckWrkFlwStat($ExmId,$EmId,$WrkFlwId); // To Check Whether Workflow Is Executed Atleast Once...

    foreach($AllStudData as $Key => $SingleStud)
    {
		$PrevChkBxVal=$AllOldChkBx[$Key];
		//$PrevPayStat=$AllEfPayStat[$Key];
		if(in_array($SingleStud,$ApprovStud) and $PrevChkBxVal!='1')
		{
			$SqlApprovHallTkt1="update ExamForms set EfHallTkt='1', EfPayStat='E' where EfId='$SingleStud' limit 1";//and EfPayStat='$PrevPayStat'
			$ResApprovHallTkt1=fexecute($SqlApprovHallTkt1);
            change_log($loginId,$SqlApprovHallTkt1,$RgNo,'ApprovHallTkt');
			if($GetWrkFlwStatus!='')
			{
				$RgNo=$AllStudRgId[$Key];
				ChngMarksTrack($ExmId,$EmId,$RgNo,$login_id,$CurrentTime,$WrkFlwId,$CondId);
			}
		}
        if(!in_array($SingleStud,$ApprovStud) and $PrevChkBxVal!='0')
        {
            $SqlApprovHallTkt2="update ExamForms set EfHallTkt='0' where EfId='$SingleStud' limit 1";
            $ResApprovHallTkt2=fexecute($SqlApprovHallTkt2);
            $SqlApprovHallTkt3="update ExamForms set EfPayStat='S' where EfId='$SingleStud' and EfPayStat='E' limit 1";
            $ResApprovHallTkt3=fexecute($SqlApprovHallTkt3);
            change_log($loginId,$SqlApprovHallTkt2,$RgNo,'PaymentClear');
			if($GetWrkFlwStatus!='')
			{
				$RgNo=$AllStudRgId[$Key];
				ChngMarksTrack($ExmId,$EmId,$RgNo,$login_id,$CurrentTime,$WrkFlwId,$CondId);
			}
        }
    }

    if($ResApprovHallTkt1 or $ResApprovHallTkt2)
    {
	?>
		<script>
			ajax_combo3("ApprovHallticketSave.php","#HallTicktApprov","#StudentList","",".body_overlay","StuData");
		</script>
	<?
        new_alert('fa fa-check', 'SUCCESS', 'Candidates Approved Successfully For Hallticket...!', 'Green', 'close','','','');
        exit();
    }
    else
    {
	?>
		<script>
			ajax_combo3("ApprovHallticketSave.php","#HallTicktApprov","#StudentList","",".body_overlay","StuData");
		</script>
	<?
        new_alert('fa fa-warning', 'WARNING', 'Failed To Approve Candidates For Hallticket...!', 'Red', 'close','','','');
        exit();
    }
}
?>