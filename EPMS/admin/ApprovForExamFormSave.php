<?
session_start();
$CgId=$_SESSION['CgId'];
$CfFcId=$_SESSION['CfFcId'];
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");
extract($_POST);

$ShowStudListFunc='ajax_combo3("ApprovForExamFormSave.php","#ExamFormApprov","#TdCollege","",".body_overlay","Course1")';
if($_SESSION['CgId']!="")
{
    $ShowStudListFunc='ajax_combo3("ApprovForExamFormSave.php","#ExamFormApprov","#TdBranch","",".body_overlay","Course2")';
}

if($_REQUEST['spcl_value']=='Session')
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["ExmId","sel_faculty","sel_course","sel_branch","EmId","sel_subject"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("ApprovForExamFormSave.php","#ExamFormApprov","#TdFaculty","",".body_overlay","ExamName")');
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
    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("ApprovForExamFormSave.php","#ExamFormApprov","#TdCourse","",".body_overlay","Faculty")');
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
    // ShowClgCode defined in shared_files.php 
    select_college("1","","","form-control input-sm chosen",$disabled," $condition ","",'ajax_combo3("ApprovForExamFormSave.php","#ExamFormApprov","#TdBranch","",".body_overlay","Course2")',"","1","College",$ShowClgCode);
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

    if($_SESSION['CgId'])
    {
        $sel_college=$CgId;
    }
    if (PARAM_CONFIG_MODE == 'BATU') 
    {
        // Branch wise Exam form assignment query 
        $SqlEmFormAssignment = " SELECT * FROM CtExamFormAssign WHERE EfaLoginId = '$login_id' AND EntryStat = 'E' AND EfaStat = 1 AND EfaSnNo = '$sel_session' AND EfaExmId = '$ExmId' AND EfaCgId = '$CgId'";
        $ResEmFormAssignment = fexecute($SqlEmFormAssignment);
        while ($RowEmFormAssignment = farray_fetch_assoc($ResEmFormAssignment)) 
        {
            extract($RowEmFormAssignment);
            $ArrAssignedBrId[] = $EfaBrId;
        }
        if (sizeof($ArrAssignedBrId) > 0) 
        {
            $EFAssignCondi = " AND CfBrId IN ( '" . implode($ArrAssignedBrId, "', '") . "' )";
        }
    }
    $Cond=" and CfBrId In (select CfBrId from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course' and CfCgId=$sel_college $EFAssignCondi)";

    select_branch("1","0","","form-control input-sm",$disabled,$Cond,'ajax_combo3("ApprovForExamFormSave.php","#ExamFormApprov","#TdExam","",".body_overlay","Branch")');
}

if($_REQUEST['spcl_value']=='Branch')
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["EmId","sel_subject"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_exam("1","0","","form-control input-sm",$disabled,'','ajax_combo3("ApprovForExamFormSave.php","#ExamFormApprov","#StudentList","",".body_overlay","StuData")');
}

if($_REQUEST['spcl_value']=='StuData' and $EmId!='')
{
    ?><script>$(".abc").show();</script><?
    include("ApprovForExamFormTbl.php");
}

if($_REQUEST['spcl_value']=='SaveHallTkt')
{
	// if(SESSION_CALENDAR=="True")
	// {
	// 	$SnDtType=DataEntryStat($ExmId, $EmId, "10", $CurrentDate, $ExtraParam, "1", "Tution Fees Approval Date Is Closed...!");
	// 	if($SnDtType=="")
	// 	{
	// 		new_alert('fa fa-warning', 'WARNING', 'Tution Fees Approval Date Is Closed...!', 'Red', 'close');
	// 		exit();
	// 	}
	// }
	
	$ExmSrNo=GetExmSrNo($ExmId);
	$CondId='12';
	$WrkFlwId=GetWrkFlwId($ExmSrNo,$EmId,$CondId);
	$GetWrkFlwStatus=CheckWrkFlwStat($ExmId,$EmId,$WrkFlwId);
	$ApprovedCount = 0;
    foreach($AllStudData as $Key => $SingleStud)
    {
        $SingleEfApprovStat=$AllEfApprovStat[$Key];
        
		if(in_array($SingleStud,$ApprovStud))
		{
            $CheckFor1="|".$ExmId."=>1|";
            $CheckFor2="|".$ExmId."=>0|";
            if($SingleEfApprovStat=='')
            {
                $EfApprovStat="|".$ExmId."=>1|";
            }
            elseif(strpos($SingleEfApprovStat,$CheckFor1) !== false)
            {
                $EfApprovStat=$SingleEfApprovStat;
            }
            elseif(strpos($SingleEfApprovStat,$CheckFor2) !== false)
            {
                $EfApprovStat=str_replace($CheckFor2,$CheckFor1,$SingleEfApprovStat);
            }
            else 
            {
                $EfApprovStat="|".$ExmId."=>1".$SingleEfApprovStat;
            }

            if ($CheckFor1 == "|".$ExmId."=>1|") 
            {
                $ApprovedCount++;
            }
			$SqlApprovHallTkt1="update CtAdmsnForm set EfApprovStat='$EfApprovStat' where AfId='$SingleStud' limit 1";
			$ResApprovHallTkt1=fexecute($SqlApprovHallTkt1);
		}
        elseif(!in_array($SingleStud,$ApprovStud))
        {
            $CheckFor1="|".$ExmId."=>0|";
            $CheckFor2="|".$ExmId."=>1|";
            if($SingleEfApprovStat=='')
            {
                $EfApprovStat="|".$ExmId."=>0|";
            }
            elseif(strpos($SingleEfApprovStat,$CheckFor1) !== false)
            {
                $EfApprovStat=$SingleEfApprovStat;
            }
            elseif(strpos($SingleEfApprovStat,$CheckFor2) !== false)
            {
                $EfApprovStat=str_replace($CheckFor2,$CheckFor1,$SingleEfApprovStat);
            }
            else 
            {
                $EfApprovStat="|".$ExmId."=>0".$SingleEfApprovStat;
            }
            if ($EfApprovStat == "|".$ExmId."=>1|") 
            {
                $ApprovedCount++;
            }
            $SqlApprovHallTkt2="update CtAdmsnForm set EfApprovStat='$EfApprovStat' where AfId='$SingleStud' limit 1";
            $ResApprovHallTkt2=fexecute($SqlApprovHallTkt2);
        }
    }

    $UpdateEfAssign = "UPDATE CtExamFormAssign SET ApprovedCount = '$ApprovedCount' WHERE EfaSnNo= '$sel_session' AND EfaExmId = '$ExmId' AND EfaBrId = '$sel_branch' AND EfaEmId = '$EmId' AND EfaCgId = '$CgId' AND EfaLoginId = '$login_id' LIMIT 1";
    $ResEfAssign=fexecute($UpdateEfAssign);
    if($ResApprovHallTkt1 or $ResApprovHallTkt2)
    {
	?>
		<script>
			ajax_combo3("ApprovForExamFormSave.php","#ExamFormApprov","#StudentList","",".body_overlay","StuData");
		</script>
	<?
        new_alert('fa fa-check', 'SUCCESS', 'Candidates Approved Successfully For Exam Form Generation...!', 'Green', 'close','','','');
        exit();
    }
    else
    {
	?>
		<script>
			ajax_combo3("ApprovForExamFormSave.php","#ExamFormApprov","#StudentList","",".body_overlay","StuData");
		</script>
	<?
        new_alert('fa fa-warning', 'WARNING', 'Failed To Approve Candidates For For Exam Form Generation...!', 'Red', 'close','','','');
        exit();
    }
}
?>