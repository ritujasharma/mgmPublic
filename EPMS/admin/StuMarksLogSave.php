<?
session_start();
$login_id=$_SESSION['login_id'];
$SpclId=$_REQUEST['del_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");
extract($_POST);

if($_GET['spcl_value']=='Session')
{
	?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);</script><?
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["ExmId", "sel_faculty", "sel_course","sel_college", "sel_branch", "EmId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }

    select_exm_def("1","1",$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("StuMarksLogSave.php","#Mrkstatfrm","#DivFaculty","",".body_overlay","Examination")',"","1");
}
elseif($_GET['spcl_value']=='Examination')
{
	?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);</script><?
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["sel_faculty", "sel_course","sel_college", "sel_branch", "EmId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }

    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("StuMarksLogSave.php","#Mrkstatfrm","#DivCourse","",".body_overlay","Faculty")',"","","","1");
}
elseif($_GET['spcl_value']=='Faculty')
{
	?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);</script><?
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["sel_course","sel_college", "sel_branch", "EmId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }

    select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("StuMarksLogSave.php","#Mrkstatfrm","#DivCollege","",".body_overlay","Course")',"","","","1");
}
elseif($_GET['spcl_value']=='Course')
{
	?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);</script><?
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["sel_branch","sel_college", "EmId"];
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

    select_college("1","","","form-control input-sm chosen",$disabled,$condition,"",'ajax_combo3("StuMarksLogSave.php","#Mrkstatfrm","#DivBranch","",".body_overlay","College")');
}
elseif($_GET['spcl_value']=='College')
{
    ?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);</script><?
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["sel_branch", "EmId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_branch("1","","0","form-control input-sm",$disabled,"",'ajax_combo3("StuMarksLogSave.php","#Mrkstatfrm","#DivExam","",".body_overlay","Branch")',"","1");
}
elseif($_GET['spcl_value']=='Branch')
{
	?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);</script><?
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["EmId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }

    select_exam("1","","","form-control input-sm","","",'ajax_combo3("StuMarksLogSave.php","#Mrkstatfrm","#ShowList","",".body_overlay","Exam")',"","","","1");
}
elseif($_GET['spcl_value']=='Exam')
{
	?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);</script><?
    ?><script>$(".abc").show();</script>
    <script>
    	ajax_combo3("StuMarksLogSave.php","#Mrkstatfrm","#ShowList","",".body_overlay","ShowStuList");
	</script>
    <?
}
elseif($_GET['spcl_value']=='ShowStuList')
{ 
   ?><script>$(".abc").show();$("#btn_print").prop("disabled",false);</script><?
	?><script>$(".abc").show();</script>
	<style>
		table thead tr {
			background-color:#d8d6d4;
		}
		table thead th {
			font-size:12px;
			padding:3px !important;
			padding-left:05px !important;
		}
		table tbody td {
			font-size:12px;
			padding:2px !important;
			padding-left:05px !important;
		}
		.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;display: none;}
		.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
	</style><?
	require_once("StuMarksLogTbl.php");
}
?>