<?
session_start();
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");
$CgId=$_SESSION['CgId'];
$CfFcId=$_SESSION['CfFcId'];
extract($_POST);
$ShowStudListFunc='ajax_combo3("CourseWiseStuReportSave.php","#CourseWiseStuR","#TdCenter","",".body_overlay","Center")';
if($_SESSION['CgId']!="")
{
    $ShowStudListFunc='ajax_combo3("CourseWiseStuReportSave.php","#CourseWiseStuR","#ShowList","",".body_overlay","ShowList")';
}
if($_GET['spcl_value']=='Exam')
{
	$ValidArray=['ExmId','sel_faculty','sel_course','sel_branch','EmId','sel_center'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    } 
	select_exm_def("1",0,"","form-control input-sm",$disabled," where ExmStat='1' and SnNo='$sel_session'",
        'ajax_combo3("CourseWiseStuReportSave.php","#CourseWiseStuR","#Faculty","",".body_overlay","Faculty")');
}

elseif($_GET['spcl_value']=='Faculty')
{
    $ValidArray=['sel_faculty','sel_course','sel_branch','EmId'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    } 
    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("CourseWiseStuReportSave.php","#CourseWiseStuR","#TdCourse","",".body_overlay","Course")');
}
elseif($_GET['spcl_value']=='Course')
{
	$ValidArray=['sel_course','sel_branch','EmId'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    } 
    select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("CourseWiseStuReportSave.php","#CourseWiseStuR","#TdBranch","",".body_overlay","Branch")');
}
elseif($_GET['spcl_value']=='Branch')
{
	$ValidArray=['sel_branch','EmId'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    } 
	select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("CourseWiseStuReportSave.php","#CourseWiseStuR","#TdExam","",".body_overlay","Exam1")');
}
elseif($_GET['spcl_value']=='Exam1')
{
	$ValidArray=['EmId','sel_center'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }
	select_exam("1","0","","form-control input-sm",$disabled,'',$ShowStudListFunc);
}
elseif($_GET['spcl_value']=='Center')
{
	if(COLLEGE_MASTER_MODE=='HELATH_SCIENCE')
    {
        echo $condition=" where CfFcId='$sel_faculty' and CgId In (select CfCgId from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course')";
    }
    elseif(COLLEGE_MASTER_MODE=='TECHNICAL')
    {
        $condition=" where CfFcId like '%|$sel_faculty|%' and CgId In (select CfCgId from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course')";
    }
    select_college("1","","","form-control input-sm chosen",$disabled," $condition ","",'ajax_combo3("CourseWiseStuReportSave.php","#CourseWiseStuR","#ShowList","",".body_overlay","ShowList")');
    ?>
		<script type="text/javascript">
            $(".chosen").chosen();
            $(".abc").hide(); 
		</script>
	<?   
}
elseif($_GET['spcl_value']=='ShowList')
{
	if ($EmId!="") 
	{ 
		?><script type="text/javascript">$(".abc").show(); </script>  <?
		include 'CourseWiseStuReportTbl.php';
	}
}

?>