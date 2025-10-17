<?php
$ShowPagination=1;
require_once("../shared/shared_files.php");

if(isset($_SESSION['CgId'])){ $CgId=$_SESSION['CgId']; }
if(isset($_SESSION['CfFcId'])){ $CfFcId=$_SESSION['CfFcId']; }
if(isset($_SESSION['login_id'])){ $login_id=$_SESSION['login_id']; }
extract($_POST);
?><script>$("#rowcount").val('');</script><?
$ShowStudListFunc='ajax_combo3("RepeaterSubjectSave.php","#RepeaterSub","#TdCollege","",".body_overlay","Course1")';
if($_SESSION['CgId']!="")
{
    $ShowStudListFunc='ajax_combo3("RepeaterSubjectSave.php","#RepeaterSub","#TdBranch","",".body_overlay","Course2")';
}

if($_REQUEST['spcl_value']=='Session')
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["ExmId","sel_faculty","sel_course","sel_branch","EmId","sel_subject"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("RepeaterSubjectSave.php","#RepeaterSub","#TdFaculty","",".body_overlay","ExamName")');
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
    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("RepeaterSubjectSave.php","#RepeaterSub","#TdCourse","",".body_overlay","Faculty")');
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
    $ArrBlank=["sel_college","sel_branch","EmId","sel_subject"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    
    $SnSrNo=GetSnSrNo($sel_session);
	$GetRecentSnNo=get_val("select SnNo from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course' and SnSrNo<='$SnSrNo' order by id desc limit 1","SnNo");
    if(COLLEGE_MASTER_MODE=='HELATH_SCIENCE')
    {
        $Condition=" where CfFcId='$sel_faculty' and CgId In (select CfCgId from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course' and SnNo='$GetRecentSnNo')";
    }
    elseif(COLLEGE_MASTER_MODE=='TECHNICAL')
    {
        $Condition=" where CfFcId like '%|$sel_faculty|%' and CgId in (select CfCgId from cocolleges where SnNo='$GetRecentSnNo' and CfIntkLvl='2' and CfCoId='$sel_course')";
    }
    select_college("1","","","form-control input-sm chosen",$disabled," $Condition ","",'ajax_combo3("RepeaterSubjectSave.php","#RepeaterSub","#TdBranch","",".body_overlay","Course2")');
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
    select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("RepeaterSubjectSave.php","#RepeaterSub","#TdExam","",".body_overlay","Branch")');
}

if($_REQUEST['spcl_value']=='Branch')
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["EmId","sel_subject"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_exam("1","0","","form-control input-sm",$disabled,'','ajax_combo3("RepeaterSubjectSave.php","#RepeaterSub","#StudentList","",".body_overlay","ShowRegistrationList")');
}

if($_REQUEST['spcl_value']=='ShowRegistrationList')
{
    ?><script>$(".abc").hide();</script><?
    include("RepeaterSubjectTbl.php");
}

if($_REQUEST['spcl_value']=='SaveRepeatSubjects')
{
    foreach($RgNo as $SingleRgNo)
    {
        unset($ArrOfSubjects);
        unset($ArrOfOpCode);
        unset($ArrOfEsId);
        $ArrOfSubjects=$_REQUEST["SubSelection_".$SingleRgNo];
        foreach($ArrOfSubjects as $Index1 => $SingleSubject)
        {
            $ArrOfSingleSubject=explode("*",$SingleSubject);
            $ArrOfOpCode[]=$ArrOfSingleSubject[0];
            $ArrOfEsId[]=$ArrOfSingleSubject[1];
        }

        $PipeOpCode="|".implode("|",$ArrOfOpCode)."|";
        $PipeSubjects="|".implode("|",$ArrOfEsId)."|";

        $SqlWrkElgMast="update CtStuWrkFlwElgMaster set Extra1='$PipeSubjects' where ElgStat=1 and WrkFlwId=2 and SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and RgNo='$SingleRgNo' limit 1";
        $ResWrkElgMast=fexecute($SqlWrkElgMast);

        $SqlAdmForm="update CtAdmsnForm set AdmEsOpCode='$PipeOpCode', AdmEsId='$PipeSubjects', ExmEsId='$PipeSubjects', AtndEsId='$PipeSubjects' where  SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and RgNo='$SingleRgNo' limit 1";
        $ResAdmForm=fexecute($SqlAdmForm);

        if(PARAM_CONFIG_MODE=='SEBA' OR PARAM_CONFIG_MODE=='HBSU' OR PARAM_CONFIG_MODE=='BATU')
        {
            $SqlAdmForm="update ExamForms set EfAprEsId='$PipeSubjects' where  ExmId='$ExmId' and EfEmId='$EmId' and EfRgId='$SingleRgNo' limit 1";
            $ResAdmForm=fexecute($SqlAdmForm);
			
			$SqlWrkElgMast="update CtStuWrkFlwElgMaster set Extra1='$PipeSubjects' where WrkFlwId IN ('3','5') and SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and RgNo='$SingleRgNo' limit 2";
            $ResWrkElgMast=fexecute($SqlWrkElgMast);
        }
        change_log($login_id,$SqlWrkElgMast,$SingleRgNo,'SubjectChange');
    }
    
    ?><script>
        var complex = <?php echo ($page_href); ?>;
        //ajax_combo3("ClgStudMarksSave.php","#StudMarks","#StudentMarksList","",".body_overlay","ShowStudList");
        getresult('RepeaterSubjectTbl.php?page='+complex,'#RepeaterSub','#StudentList','.body_overlay');
    </script><?

    if(sizeof($ArrRgNoS)>0)
    {
        ?><script>$(".abc").show();</script><?
        new_alert('fa fa-check', 'SUCCESS', 'Appearing Subject Details Saved Successfully...!', 'Green', 'close');
        ?><script>//ajax_combo3("RepeaterSubjectSave.php","#RepeaterSub","#StudentList","",".body_overlay","ShowRegistrationList");</script><?
        exit();
    }
    else 
    {
        ?><script>$(".abc").show();</script><?
        new_alert('fa fa-check', 'SUCCESS', 'Appearing Subject Details Saved Successfully...!', 'Green', 'close');
        ?><script>//ajax_combo3("RepeaterSubjectSave.php","#RepeaterSub","#StudentList","",".body_overlay","ShowRegistrationList");</script><?
        exit();
    }
}
?>