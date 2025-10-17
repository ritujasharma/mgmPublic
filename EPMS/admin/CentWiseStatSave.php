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
	$ValidArray=['ExmId','sel_faculty','sel_course','sel_branch','EmId','sel_center'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    } 
	select_exm_def("1",0,"","form-control input-sm",$disabled," where ExmStat='1' and SnNo='$sel_session'",
        'ajax_combo3("CentWiseStatSave.php","#CenterStat","#Faculty","",".body_overlay","Faculty")');
}

elseif($_GET['spcl_value']=='Faculty')
{
    $ValidArray=['sel_faculty','sel_course','sel_branch','EmId'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    } 
    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("CentWiseStatSave.php","#CenterStat","#TdCourse","",".body_overlay","Course")');
}
elseif($_GET['spcl_value']=='Course')
{
	$ValidArray=['sel_course','sel_branch','EmId'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    } 
    select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("CentWiseStatSave.php","#CenterStat","#TdBranch","",".body_overlay","Branch")');
}
elseif($_GET['spcl_value']=='Branch')
{
	$ValidArray=['sel_branch','EmId'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    } 
	select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("CentWiseStatSave.php","#CenterStat","#TdExam","",".body_overlay","Exam1")');
}
elseif($_GET['spcl_value']=='Exam1')
{
	$ValidArray=['EmId','sel_center'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }
	select_exam("1","0","","form-control input-sm",$disabled,'','ajax_combo3("CentWiseStatSave.php","#CenterStat","#ShowList","",".body_overlay","ShowList")');
}
/*elseif($_GET['spcl_value']=='Center')
{
	$ValidArray=['sel_center'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }
    ?><script type="text/javascript">$(".abc").hide(); </script>  <?
    $ExmSrNo=GetExmSrNo($ExmId);
	$CtDefSql="select ExmId from CtDefExam where ExmSrNo='$ExmSrNo' and ExmStat='1'";
	$CtDefRes=fexecute($CtDefSql);unset($ArrExmId);
	while($CtDefData=farray_fetch($CtDefRes))
	{
		$ArrExmId[]=$CtDefData['ExmId'];
	}
	if ($_SESSION['CgId']!='')
    {
    	$CgId=$_SESSION['CgId'];
    	$CentCond="and CenterId='$CgId'";
    }
	$RecentExmId=get_val("select ExmId from CtAssiColgThEx where Centre_type='TH' and EntryStat='1' and ExmId in ( '" . implode($ArrExmId, "', '") . "' ) order by id desc limit 1","ExmId");
	select_center("1","0","","form-control input-sm","","  where CgId IN(SELECT distinct(CenterId) from CtAssign_student_th where EntryStat='1' and ExmId='$ExmId' and SnNo='$sel_session' $CentCond)",'ajax_combo3("CentWiseStatSave.php","#AssignBlock","#ShowList","",".body_overlay","ShowList")');
	
}*/
elseif($_GET['spcl_value']=='ShowList')
{
	if ($EmId!="") 
	{ 
		?><script type="text/javascript">$(".abc").show(); </script>  <?
		include 'CentWiseStatTbl.php';
	}
}

?>