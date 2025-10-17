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

    select_exm_def("1","1",$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("StudNoMarksSave.php","#NoMrkstatfrm","#DivFaculty","",".body_overlay","Examination")',"","1");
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

    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("StudNoMarksSave.php","#NoMrkstatfrm","#DivCourse","",".body_overlay","Faculty")',"","","","1");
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

    select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("StudNoMarksSave.php","#NoMrkstatfrm","#DivCollege","",".body_overlay","Course")',"","","","1");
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

    select_college("1","","","form-control input-sm chosen",$disabled,"","",'ajax_combo3("StudNoMarksSave.php","#NoMrkstatfrm","#DivBranch","",".body_overlay","College")');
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
    select_branch("1","","0","form-control input-sm",$disabled,"",'ajax_combo3("StudNoMarksSave.php","#NoMrkstatfrm","#DivExam","",".body_overlay","Branch")',"","1");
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

    select_exam("1","","","form-control input-sm","","",'ajax_combo3("StudNoMarksSave.php","#NoMrkstatfrm","#ShowList","",".body_overlay","Exam")',"","","","1");
}
elseif($_GET['spcl_value']=='Exam')
{
	?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);</script><?
    ?><script>$(".abc").show();</script>
    <script>
    	ajax_combo3("StudNoMarksSave.php","#NoMrkstatfrm","#ShowList","",".body_overlay","ShowStuList");
	</script>
    <?
}
elseif($_GET['spcl_value']=='ShowStuList')
{ 
   ?><script>$(".abc").show();$("#btn_print").prop("disabled",false);</script><?
	?><script>$(".abc").show();</script><?
	//require_once("StuMarkStatTbl.php");
	require_once("StudNoMarksTbl.php");
}
?>