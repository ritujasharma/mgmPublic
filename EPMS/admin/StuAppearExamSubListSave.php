<?
session_start();
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");
extract($_POST);
if($_SESSION['CgId']!='')
{ 
    $sel_college=$_SESSION['CgId']; // For College Login...
}

if($_GET['spcl_value']=='Session')
{
	?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);</script><?
    $ArrBlank=["ExmId", "sel_faculty", "sel_course", "sel_branch", "EmId","sel_subject"];
    if($_SESSION['CgId']=='') { array_push($ArrBlank,"sel_college"); }
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_exm_def("1","1",$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("StuAppearExamSubListSave.php","#ExamApperingStud","#DivFaculty","",".body_overlay","Examination")',"","1");
}
elseif($_GET['spcl_value']=='Examination')
{
	?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);</script><?
    $ArrBlank=["sel_faculty", "sel_course", "sel_branch", "EmId","sel_subject"];
    if($_SESSION['CgId']=='') { array_push($ArrBlank,"sel_college"); }
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("StuAppearExamSubListSave.php","#ExamApperingStud","#DivCourse","",".body_overlay","Faculty")',"","","","1");
}
elseif($_GET['spcl_value']=='Faculty')
{
	?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);</script><?
    $ArrBlank=["sel_course", "sel_branch", "EmId","sel_subject"];
    if($_SESSION['CgId']=='') { array_push($ArrBlank,"sel_college"); }
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    if($_SESSION['CgId']=='') 
    { 
    	select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("StuAppearExamSubListSave.php","#ExamApperingStud","#DivCollege","",".body_overlay","Course")',"","","","1");
	}
	else
	{
		select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("StuAppearExamSubListSave.php","#ExamApperingStud","#DivBranch","",".body_overlay","College")',"","","","1");
	}
}
elseif($_GET['spcl_value']=='Course')
{
	?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);</script><?
    $ArrBlank=["sel_branch", "EmId","sel_subject"];
    if($_SESSION['CgId']=='') { array_push($ArrBlank,"sel_college"); }
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    $condition=" where CfFcId like '%|$sel_faculty|%' and CgId In (select CfCgId from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course')";

    // ShowClgCode defined in shared_files.php 
    select_college("1","","","form-control input-sm chosen",$disabled,$condition,"",'ajax_combo3("StuAppearExamSubListSave.php","#ExamApperingStud","#DivBranch","",".body_overlay","College")','','','',$ShowClgCode);
    ?>
    <!-- If faculty login then after course selection show that course branch only -->
    <script type="text/javascript">ajax_combo3("StuAppearExamSubListSave.php","#ExamApperingStud","#DivBranch","",".body_overlay","College")</script>
    <?
}
elseif($_GET['spcl_value']=='College')	
{
    ?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);</script><?
    $ArrBlank=["sel_branch", "EmId","sel_subject"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    // BranchCondition defined in shared_files.php 
    select_branch("1","","0","form-control input-sm",$disabled,$BranchConditions,'ajax_combo3("StuAppearExamSubListSave.php","#ExamApperingStud","#DivExam","",".body_overlay","Branch")',"","");
}
elseif($_GET['spcl_value']=='Branch')
{
	?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);</script><?
    $ArrBlank=["EmId","sel_subject"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }

    select_exam("1","","","form-control input-sm","","",'ajax_combo3("StuAppearExamSubListSave.php","#ExamApperingStud","#TdSubject","",".body_overlay","Exam")',"","","","");
}
elseif($_GET['spcl_value']=='Exam')
{
    $ArrBlank=["sel_subject"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_subject("1","","","form-control input-sm",$disabled,$CondEsId,'ajax_combo3("StuAppearExamSubListSave.php","#ExamApperingStud","#ShowList","",".body_overlay","Subject")');
	?>
    <script>$(".abc").hide();$("#btn_print").prop("disabled",true);</script>
    <?php
}
if($_REQUEST['spcl_value']=='Subject')
{
    $ArrBlank=["sel_session","ExmId","sel_faculty"];
    foreach($ArrBlank as $Element)
    {
        if ($$Element == '') 
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select Academic Year/Examination/Faculty...!', 'Red', 'close','','','',"");
            exit();
        }
    }
    ?>
    <script>$(".abc").hide();$("#btn_print").prop("disabled",true);</script>

    <script>
        ajax_combo3("StuAppearExamSubListSave.php","#ExamApperingStud","#ShowList","",".body_overlay","ShowStuList");
    </script>
    <?
}
elseif($_GET['spcl_value']=='ShowStuList')
{ 
   ?><script>$(".abc").show();$("#btn_print").prop("disabled",false);</script><?
	require_once("StuAppearExamSubListTbl.php");
}
?>
<script type="text/javascript">
    $(".chosen").chosen();
</script>