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

    select_exm_def("1","1",$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("StudPasssingReportSave.php","#StudPassRpt","#DivFaculty","",".body_overlay","Examination")',"","1");
}
elseif($_GET['spcl_value']=='Examination')
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["sel_center", "sel_faculty", "sel_course", "sel_branch", "EmId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }

    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("StudPasssingReportSave.php","#StudPassRpt","#DivCourse","",".body_overlay","Faculty")',"","","","1");
    //select_center("1","1","","form-control input-sm",""," where CgId IN(select CgId from ". TABLE_ASSIGN_COLLEGE ." where ExmId='$ExmId')",'ajax_combo3("StudPasssingReportSave.php","#StudPassRpt","#DivFaculty","",".body_overlay","Center")',"1");
}
elseif($_GET['spcl_value']=='Faculty')
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["sel_course", "sel_branch", "EmId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }

    select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("StudPasssingReportSave.php","#StudPassRpt","#DivBranch","",".body_overlay","Course")',"","","","1");
}
elseif($_GET['spcl_value']=='Course')
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["sel_branch", "EmId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }

    select_branch("1","","0","form-control input-sm",$disabled,"",'ajax_combo3("StudPasssingReportSave.php","#StudPassRpt","#DivExam","",".body_overlay","Branch")',"","1");
}
elseif($_GET['spcl_value']=='Branch')
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["EmId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }

    select_exam("1","","","form-control input-sm","","",'ajax_combo3("StudPasssingReportSave.php","#StudPassRpt","#SaveMessage","",".body_overlay","Exam")',"","","","1");
}
elseif($_GET['spcl_value']=='Exam')
{
    if($_SESSION['CgId']=='')
    {
        ?><script>ajax_combo3("StudPasssingReportSave.php","#StudPassRpt","#DivCollege","",".body_overlay","ShowCollege");</script><?
    }
    elseif($_SESSION['CgId']!='')
    {
        ?><script>ajax_combo3("StudPasssingReportSave.php","#StudPassRpt","#ShowList","",".body_overlay","ShowList");</script><?
    }
}
elseif($_GET['spcl_value']=='ShowCollege')
{
    //$Condition=" where CfFcId like '%|$FacId|%' and CgId in (select CfCgId from cocolleges where SnNo='$sel_session' and CfCoId='$sel_course' and CfBrId='$sel_branch')";

    select_college("1","","","form-control input-sm",$disabled,$Condition,"",'ajax_combo3("StudPasssingReportSave.php","#StudPassRpt","#ShowList","",".body_overlay","ShowList");',$compl,$AllId,$AllLabel,$IncludeCgCode,"","1");
    //$Condition="";
}
elseif($_GET['spcl_value']=='ShowList')
{
    
    if ($EmId!='') 
	{
		?>
        <script>$(".abc").show();</script>
        <script>$("#Entpdf").prop("disabled", false);</script>
        <?
		require_once("StudPasssingReportTbl.php");
	}
}
/* elseif($_GET['spcl_value']=='Exam')
{
	if ($EmId!='') 
	{
		?>
        <script>$(".abc").show();</script>
        <script>$("#Entpdf").prop("disabled", false);</script>
        <?
		require_once("StudPasssingReportTbl.php");
	}
	
    /* ?><script>$(".abc").show();</script>
    <script>
    	ajax_combo3("StudPasssingReportSave.php","#StudPassRpt","#ShowList","",".body_overlay","ShowList");
	</script>
    <?
} */
/* elseif($_GET['spcl_value']=='ShowList')
{ 
	?>
        <script>$(".abc").show();</script>
        <script>$("#Entpdf").prop("disabled", false);</script>
    <?
	require_once("StudPasssingReportTbl.php");
} */
?>