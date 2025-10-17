<?
session_start();
$login_id=$_SESSION['login_id'];
$SpclId=$_REQUEST['del_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");
extract($_POST);
if($_SESSION['CgId']!='')
{
    $sel_college=$_SESSION['CgId']; // For College Login...
}

?>
<script>$("#Entpdf").prop("disabled", true);</script>

<?
if($_GET['spcl_value']=='Session')
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["ExmId", "sel_center", "sel_faculty", "sel_course", "sel_branch", "EmId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }

    select_exm_def("1","1",$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("GradewiseStudentReportSave.php","#GradeWiseStudPassRpt","#DivCenter","",".body_overlay","Examination")',"","1");
}
elseif($_GET['spcl_value']=='Examination')
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["ExmId", "sel_center", "sel_faculty", "sel_course", "sel_branch", "EmId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }

    select_center("1","1","","form-control input-sm",""," where CgId IN(select CgId from ". TABLE_ASSIGN_COLLEGE ." where ExmId='$ExmId')",'ajax_combo3("GradewiseStudentReportSave.php","#GradeWiseStudPassRpt","#DivFaculty","",".body_overlay","Center")',"1");
}
elseif($_GET['spcl_value']=='Faculty')
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["sel_course", "sel_branch", "EmId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }

    select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("GradewiseStudentReportSave.php","#GradeWiseStudPassRpt","#DivBranch","",".body_overlay","Course")',"","","","1");
}
elseif($_GET['spcl_value']=='Course')
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["sel_branch", "EmId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }

    select_branch("1","","0","form-control input-sm",$disabled,"",'ajax_combo3("GradewiseStudentReportSave.php","#GradeWiseStudPassRpt","#DivExam","",".body_overlay","Branch")',"","1");
}
elseif($_GET['spcl_value']=='Branch')
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["EmId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }

    select_exam("1","","","form-control input-sm","","",'ajax_combo3("GradewiseStudentReportSave.php","#GradeWiseStudPassRpt","#SaveMessage","",".body_overlay","Exam")',"","","","1");
  // select_exam("1","","","form-control input-sm","","",'ajax_combo3("GradewiseStudentReportSave.php","#GradeWiseStudPassRpt","#ShowList","",".body_overlay","ShowList")',"","","","1");
}
elseif($_GET['spcl_value']=='Exam')
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["sel_college"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    if($_SESSION['CgId']=='')
    {
        ?><script>ajax_combo3("GradewiseStudentReportSave.php","#GradeWiseStudPassRpt","#DivCollege","",".body_overlay","ShowCollege");</script><?
    }
    elseif($_SESSION['CgId']!='')
    {
        ?><script>ajax_combo3("GradewiseStudentReportSave.php","#GradeWiseStudPassRpt","#ShowList","",".body_overlay","ShowList");</script><?
    }
}
elseif($_GET['spcl_value']=='ShowCollege')
{
    $CheckIfBrIdExist = get_val("SELECT CfBrId FROM " .TABLE_COCOLLEGES. " WHERE SnNo='$sel_session' and CfCoId='$sel_course' AND CfBrId = '$sel_branch' LIMIT 1","CfBrId");
    if (!empty($CheckIfBrIdExist)){ $ColBrCondi = " and CfBrId='$sel_branch'"; }
    else{ $ColBrCondi = ""; }
    $ColgCondition=" where CgId in (select CfCgId from cocolleges where SnNo='$sel_session' and CfCoId='$sel_course' $ColBrCondi)";

    // ShowClgCode defined in shared_files.php 
    select_college("1","","","form-control input-sm",$disabled,$ColgCondition,"",'ajax_combo3("GradewiseStudentReportSave.php","#GradeWiseStudPassRpt","#ShowList","",".body_overlay","ShowList");',$compl,"1","",$ShowClgCode,"","1");
}
elseif($_GET['spcl_value']=='ShowList')
{
    
    if ($sel_college!='') 
	{
		?>
        <script>$(".abc").show();</script>
        <script>$("#Entpdf").prop("disabled", false);</script>
        <?
		require_once("GradewiseStudentReportTbl.php");
	}
}
?>