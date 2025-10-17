<?
session_start();
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");
$CgId=$_SESSION['CgId'];
$CfFcId=$_SESSION['CfFcId'];
extract($_POST);

if($_GET['spcl_value']=='Exam')
{
	$ValidArray=['ExmId','sel_faculty','sel_course','sel_branch','EmId','sel_subject'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    } 
	select_exm_def("1",0,"","form-control input-sm",$disabled," where ExmStat='1' and SnNo='$sel_session'",
        'ajax_combo3("SubWiseReportSave.php","#SubReport","#Faculty","",".body_overlay","Faculty")');
}

elseif($_GET['spcl_value']=='Faculty')
{
    $ValidArray=['sel_faculty','sel_course','sel_branch','EmId','sel_subject'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    } 
    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("SubWiseReportSave.php","#SubReport","#TdCourse","",".body_overlay","Course")');
}
elseif($_GET['spcl_value']=='Course')
{
	$ValidArray=['sel_course','sel_branch','EmId','sel_subject'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    } 
    select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("SubWiseReportSave.php","#SubReport","#TdBranch","",".body_overlay","Branch")');
}
elseif($_GET['spcl_value']=='Branch')
{
	$ValidArray=['sel_branch','EmId','sel_subject'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    } 
	select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("SubWiseReportSave.php","#SubReport","#TdExam","",".body_overlay","Exam1")');
}
elseif($_GET['spcl_value']=='Exam1')
{
	$ValidArray=['EmId','sel_center','sel_subject'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }
	select_exam("1","0","","form-control input-sm",$disabled,'','ajax_combo3("SubWiseReportSave.php","#SubReport","#ShowList","",".body_overlay","ShowList")');
}
/*elseif ($_GET['spcl_value']=='Subject') 
{
    select_subject("1","","","form-control input-sm",$disabled,"",'ajax_combo3("SubWiseReportSave.php","#SubReport","#ShowList","",".body_overlay","ShowList")');
}*/
elseif($_GET['spcl_value']=='ShowList')
{
	if ($EmId!="") 
	{ 
		?><script type="text/javascript">$(".abc").show(); </script>  <?
		include 'SubWiseReportTbl.php';
	}
}

?>