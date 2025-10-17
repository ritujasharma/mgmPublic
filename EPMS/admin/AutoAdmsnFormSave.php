<?php
require_once("../shared/shared_files.php");
extract($_POST);

if(isset($_SESSION['CgId'])){ $CgId=$_SESSION['CgId']; }
if(isset($_SESSION['CfFcId'])){ $CfFcId=$_SESSION['CfFcId']; }
if(isset($_SESSION['login_id'])){ $login_id=$_SESSION['login_id']; }

?><script>$("#btn_print").prop("disabled", true);</script><?
$ShowStudListFunc='ajax_combo3("AutoAdmsnFormSave.php","#ExamFormApprov","#TdCollege","",".body_overlay","Course1")';
if($_SESSION['CgId']!="")
{
    $ShowStudListFunc='ajax_combo3("AutoAdmsnFormSave.php","#ExamFormApprov","#TdBranch","",".body_overlay","Course2")';
}

if($_REQUEST['spcl_value']=='Session')
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["ExmId","sel_faculty","sel_course","sel_branch","EmId","sel_subject"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("AutoAdmsnFormSave.php","#ExamFormApprov","#TdFaculty","",".body_overlay","ExamName")');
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
    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("AutoAdmsnFormSave.php","#ExamFormApprov","#TdCourse","",".body_overlay","Faculty")');
}

if($_REQUEST['spcl_value']=='Faculty')
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["sel_course","sel_branch","EmId","sel_subject"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_course("","1","0","","form-control input-sm chosen",$disabled,$ShowStudListFunc);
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
    select_college("1","","","form-control input-sm chosen",$disabled," $condition ","",'ajax_combo3("AutoAdmsnFormSave.php","#ExamFormApprov","#TdBranch","",".body_overlay","Course2")','','1','college',$ShowClgCode);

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
    select_branch("1","0","","form-control input-sm",$disabled,$BranchCondition,'ajax_combo3("AutoAdmsnFormSave.php","#ExamFormApprov","#TdExam","",".body_overlay","Branch")');
}

if($_REQUEST['spcl_value']=='Branch')
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["EmId","sel_subject"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_exam("1","0","","form-control input-sm",$disabled,'','ajax_combo3("AutoAdmsnFormSave.php","#ExamFormApprov","#StudentList","",".body_overlay","StuData")');
}

if($_REQUEST['spcl_value']=='StuData' and $EmId!='')
{
    ?><script>$(".abc").show(); $("#btn_print").prop("disabled", false);</script><?
    include("AutoAdmsnFormTbl.php");
}
//print_r($ApprovStud);
if($_REQUEST['spcl_value']=='SaveHallTkt')
{
    if(sizeof($ApprovStud)==0)
    {
        new_alert('fa fa-warning', 'WARNING', 'Please Select Atleast One Candidate For Auto Admission Form Filling...!', 'Red', 'close','','','');
        exit();
    }

	if(SESSION_CALENDAR=="True")
	{
		DataEntryStat($ExmId, $EmId, "1", $CurrentDate, $ExtraParam, "0", "Admission Form Filling Date Is Closed...!");
    }
    
    $EmSrNo=GetEmSrNo($EmId);
    
    // if($CgId=='')
    // {
    //     $CgId=$sel_college;
    // }
    
    if(SHOW_SUB_IN_TAB_FORM!='True')
	{
        unset($ArrOfAdmEsId);
        unset($ArrOfAdmEsOpCode);
        $SqlExamSub="select EsId, EsOpCode from ExamSub where EsType='S' and EsThPr='S' and EsEmId='$EmId' and EntryStat='1'";
        $ResExamSub=fexecute($SqlExamSub);
        while($GetExamSub=farray_fetch($ResExamSub))
        {
            extract($GetExamSub);
            $ArrOfAdmEsId[]=$EsId;
            $ArrOfAdmEsOpCode[]='-11';
        }

        if(sizeof($ArrOfAdmEsId)>0)
        {
            $ArrOfAdmEsId=array_unique(array_filter($ArrOfAdmEsId));
            $AdmEsId="|".implode("|",$ArrOfAdmEsId)."|";
            $AdmEsOpCode="|".implode("|",$ArrOfAdmEsOpCode)."|";
        }
        else
        {
            new_alert('fa fa-warning', 'Warning', 'Subject Master Is Not Defined For This Exam...!', 'Red', 'close','','','');
            exit();
        }
    }
            
	$EntryFlag='E';
    foreach($ApprovStud as $Key => $SingleStud)
    {
        //print_r($ApprovStud);
		if(SHOW_SUB_IN_TAB_FORM=='True' and $EmSrNo=='1')
		{
			echo $SqlAdmEsId="select StuAcadEsId, StuAcadOpCode from TabStuAcademic where StuRgNo='$SingleStud' and StuAcadEmId='$EmId' and StuStat='1' and EntryStat='E' limit 1";
			$ResAdmEsId=fexecute($SqlAdmEsId);
			$GetAdmEsId=farray_fetch($ResAdmEsId);
			extract($GetAdmEsId);
			$AdmEsOpCode=$StuAcadOpCode;
			$AdmEsId=$AtndEsId=$ExmEsId=$StuAcadEsId;
        }
        $CgId=$StudentWiseColgDet[$SingleStud];
        $CtAdmsnForm=InsertAdmsnForm($sel_session, $ExmId, $CgId, $EmId, $SingleStud, $AdmEsId, $AdmEsId, $AdmEsId, $EntryFlag, $CurrentTime, $EntryUser, $AdmEsOpCode);
    }
    
    if($CtAdmsnForm)
    {
	?>
		<script>
			ajax_combo3("AutoAdmsnFormSave.php","#ExamFormApprov","#StudentList","",".body_overlay","StuData");
		</script>
	<?
        new_alert('fa fa-check', 'SUCCESS', 'Auto Filling Of Admission Form Done Successfully...!', 'Green', 'close','','','');
        exit();
    }
    else
    {
	?>
		<script>
			ajax_combo3("AutoAdmsnFormSave.php","#ExamFormApprov","#StudentList","",".body_overlay","StuData");
		</script>
	<?
        new_alert('fa fa-warning', 'WARNING', 'Failed To Auto Fill Admission Form...!', 'Red', 'close','','','');
        exit();
    }
}
?>