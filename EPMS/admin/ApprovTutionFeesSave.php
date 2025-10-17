<?php
require_once("../shared/shared_files.php");
extract($_POST);

if(isset($_SESSION['CgId'])){ $CgId=$_SESSION['CgId']; }
if(isset($_SESSION['CfFcId'])){ $CfFcId=$_SESSION['CfFcId']; }
if(isset($_SESSION['login_id'])){ $login_id=$_SESSION['login_id']; }

$ShowStudListFunc='ajax_combo3("ApprovTutionFeesSave.php","#TutionFeesApprov","#TdCollege","",".body_overlay","Course1")';
if($_SESSION['CgId']!="")
{
    $ShowStudListFunc='ajax_combo3("ApprovTutionFeesSave.php","#TutionFeesApprov","#TdBranch","",".body_overlay","Course2")';
}

if($_REQUEST['spcl_value']=='Session')
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["ExmId","sel_faculty","sel_course","sel_branch","EmId","sel_subject"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("ApprovTutionFeesSave.php","#TutionFeesApprov","#TdFaculty","",".body_overlay","ExamName")');
    exit();
}

if($_REQUEST['spcl_value']=='ExamName')
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["sel_faculty","sel_course","sel_branch","EmId","sel_subject"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("ApprovTutionFeesSave.php","#TutionFeesApprov","#TdCourse","",".body_overlay","Faculty")');
}

if($_REQUEST['spcl_value']=='Faculty')
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["sel_course","sel_branch","EmId","sel_subject"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_course("","1","0","","form-control input-sm",$disabled,$ShowStudListFunc);
}

if($_REQUEST['spcl_value']=='Course1')
{
    ?><script>$(".abc").hide();</script><?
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
    select_college("1","","","form-control input-sm chosen",$disabled," $condition ","",'ajax_combo3("ApprovTutionFeesSave.php","#TutionFeesApprov","#TdBranch","",".body_overlay","Course2")');
    ?>
		<script type="text/javascript">
			$(".chosen").chosen();
		</script>
	<?
}

if($_REQUEST['spcl_value']=='Course2')
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["sel_branch","EmId","sel_subject"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("ApprovTutionFeesSave.php","#TutionFeesApprov","#TdExam","",".body_overlay","Branch")');
}

if($_REQUEST['spcl_value']=='Branch')
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["EmId","sel_subject"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_exam("1","0","","form-control input-sm",$disabled,'','ajax_combo3("ApprovTutionFeesSave.php","#TutionFeesApprov","#StudentList","",".body_overlay","StuData")');
}

if($_REQUEST['spcl_value']=='StuData')
{
    ?><script>$(".abc").show();</script><?
    include("ApprovTutionFeesTbl.php");
}

if($_REQUEST['spcl_value']=='SaveHallTkt')
{
	if(SESSION_CALENDAR=="True")
	{
		$SnDtType=DataEntryStat($ExmId, $EmId, "10", $CurrentDate, $ExtraParam, "1", "Tution Fees Approval Date Is Closed...!");
		if($SnDtType=="")
		{
			new_alert('fa fa-warning', 'WARNING', 'Tution Fees Approval Date Is Closed...!', 'Red', 'close');
			exit();
		}
	}
	
	$ExmSrNo=GetExmSrNo($ExmId);
	$CondId='8'; // Condition Id For Tution Fees Approval Students...
	$WrkFlwId=GetWrkFlwId($ExmSrNo,$EmId,$CondId); // To Get Workflow Id Where Approve Tution Fees Condition Is Assigned...
	$GetWrkFlwStatus=CheckWrkFlwStat($ExmId,$EmId,$WrkFlwId); // To Check Whether Workflow Is Executed Atleast Once...
	
    foreach($AllStudData as $Key => $SingleStud)
    {
		$PrevChkBxVal=$AllOldChkBx[$Key];
		if(in_array($SingleStud,$ApprovStud) and $PrevChkBxVal!='1')
		{
			$SqlApprovHallTkt1="update CtAdmsnForm set TutionFees='1' where AfId='$SingleStud' limit 1";
			$ResApprovHallTkt1=fexecute($SqlApprovHallTkt1);
			if($GetWrkFlwStatus!='')
			{
				$RgNo=$AllStudRgId[$Key];
				ChngMarksTrack($ExmId,$EmId,$RgNo,$login_id,$CurrentTime,$WrkFlwId,$CondId);
			}
		}
        elseif(!in_array($SingleStud,$ApprovStud) and $PrevChkBxVal!='0')
        {
            $SqlApprovHallTkt2="update CtAdmsnForm set TutionFees='0' where AfId='$SingleStud' limit 1";
            $ResApprovHallTkt2=fexecute($SqlApprovHallTkt2);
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
			ajax_combo3("ApprovTutionFeesSave.php","#TutionFeesApprov","#StudentList","",".body_overlay","StuData");
		</script>
	<?
        new_alert('fa fa-check', 'SUCCESS', 'Candidates Approved Successfully For Tution Fees...!', 'Green', 'close','','','');
        exit();
    }
    else
    {
	?>
		<script>
			ajax_combo3("ApprovTutionFeesSave.php","#TutionFeesApprov","#StudentList","",".body_overlay","StuData");
		</script>
	<?
        new_alert('fa fa-warning', 'WARNING', 'Failed To Approve Candidates For Tution Fees...!', 'Red', 'close','','','');
        exit();
    }
}
?>