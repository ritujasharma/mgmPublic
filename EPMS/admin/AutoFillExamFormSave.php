<?
require_once("../shared/shared_files.php");
extract($_POST);

if(isset($_SESSION['CgId'])){ $CgId=$_SESSION['CgId']; }
if(isset($_SESSION['CfFcId'])){ $CfFcId=$_SESSION['CfFcId']; }
if(isset($_SESSION['login_id'])){ $login_id=$_SESSION['login_id']; }

?><script>$("#btn_print").prop("disabled", true);</script><?
$ShowStudListFunc='ajax_combo3("AutoFillExamFormSave.php","#ExamFormApprov","#TdCollege","",".body_overlay","Course1")';
if($_SESSION['CgId']!="")
{
    $ShowStudListFunc='ajax_combo3("AutoFillExamFormSave.php","#ExamFormApprov","#TdBranch","",".body_overlay","Course2")';
}

if($_REQUEST['spcl_value']=='Session')
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["ExmId","sel_faculty","sel_course","sel_branch","EmId","sel_subject"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("AutoFillExamFormSave.php","#ExamFormApprov","#TdFaculty","",".body_overlay","ExamName")');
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
    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("AutoFillExamFormSave.php","#ExamFormApprov","#TdCourse","",".body_overlay","Faculty")');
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
    select_college("1","","","form-control input-sm chosen",$disabled," $condition ","",'ajax_combo3("AutoFillExamFormSave.php","#ExamFormApprov","#TdBranch","",".body_overlay","Course2")','','1','college',$ShowClgCode);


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
    // BranchCondition defined in shared_files.php
    select_branch("1","0","","form-control input-sm",$disabled,$BranchCondition,'ajax_combo3("AutoFillExamFormSave.php","#ExamFormApprov","#TdExam","",".body_overlay","Branch")');
}

if($_REQUEST['spcl_value']=='Branch')
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["EmId","sel_subject"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_exam("1","0","","form-control input-sm",$disabled,'','ajax_combo3("AutoFillExamFormSave.php","#ExamFormApprov","#StudentList","",".body_overlay","StuData")');
}

if($_REQUEST['spcl_value']=='StuData' and $EmId!='')
{
    ?><script>$(".abc").show();$("#btn_print").prop("disabled", false);</script><?
    include("AutoFillExamFormTbl.php");
}

if($_REQUEST['spcl_value']=='SaveHallTkt')
{
    if(sizeof($ApprovStud)==0)
    {
        new_alert('fa fa-warning', 'WARNING', 'Please Select Atleast One Candidate For Auto Examination Form Filling...!', 'Red', 'close','','','');
        exit();
    }

	if(SESSION_CALENDAR=="True")
	{
		DataEntryStat($ExmId, $EmId, "1", $CurrentDate, $ExtraParam, "0", "Examination Form Filling Date Is Closed...!");
    }
    
    $EmSrNo=GetEmSrNo($EmId);

    foreach($ApprovStud as $SingleStud)
    {
        $EfPrefCent=0;
        $Mode=0;
        $SqlStuWrkFlwElgMaster="select * from CtStuWrkFlwElgMaster where ElgStat=1 and WrkFlwId='3' and ExmId='$ExmId' and EmId='$EmId' and FormStat='0' and ElgId='$SingleStud' limit 1";
        $ResStuWrkFlwElgMaster=fexecute($SqlStuWrkFlwElgMaster);
        while($GetStuWrkFlwElgMaster=farray_fetch($ResStuWrkFlwElgMaster))
        {
            extract($GetStuWrkFlwElgMaster);
            $AutoExmFormFill=GetInsExamForm($SnNo, $ExmId, $EmId, $CgId, $RgNo, $AfId, $Mode, $Extra1, $CurrentTime, $login_id, $EfPrefCent);
        }
    }
    
    if($AutoExmFormFill)
    {
	?>
		<script>
			ajax_combo3("AutoFillExamFormSave.php","#ExamFormApprov","#StudentList","",".body_overlay","StuData");
		</script>
	<?
        new_alert('fa fa-check', 'SUCCESS', 'Auto Filling Of Examination Form Done Successfully...!', 'Green', 'close','','','');
        exit();
    }
    else
    {
	?>
		<script>
			ajax_combo3("AutoFillExamFormSave.php","#ExamFormApprov","#StudentList","",".body_overlay","StuData");
		</script>
	<?
        new_alert('fa fa-warning', 'WARNING', 'Failed To Auto Fill Examination Form...!', 'Red', 'close','','','');
        exit();
    }
}
?>