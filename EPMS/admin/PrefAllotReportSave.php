<?
session_start();
$CgId=$_SESSION['CgId'];
$login_id=$_SESSION['login_id'];
$CfFcId=$_SESSION['CfFcId'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");
extract($_POST);
?><script>$("#Entpdf").prop("disabled", true);</script><?
$ShowStudListFunc='ajax_combo3("PrefAllotReportSave.php","#PrefAllotFrm","#DivCollege","",".body_overlay","Course1")';
if($_SESSION['CgId']!='')
{
	$ShowStudListFunc='ajax_combo3("PrefAllotReportSave.php","#PrefAllotFrm","#DivBranch","",".body_overlay","Course2")';
}
?>
<?
if($_REQUEST['spcl_value']=='Session')
{
	$ArrBlank=["sel_faculty","sel_course","sel_branch"];
	foreach($ArrBlank as $Element)
	{
		?><script>$("#<?echo $Element;?>").val("");</script><?
	}
	select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("PrefAllotReportSave.php","#PrefAllotFrm","#DivCourse","",".body_overlay","Faculty")');
}
elseif($_REQUEST['spcl_value']=='Faculty')
{
	$ArrBlank=["sel_course","sel_branch"];
	foreach($ArrBlank as $Element)
	{
		?><script>$("#<?echo $Element;?>").val("");</script><?
	}
	select_course("","1","0","","form-control input-sm chosen",$disabled,$ShowStudListFunc);
}
elseif($_REQUEST['spcl_value']=='Course1')
{
	$ArrBlank=["sel_college","sel_branch","EmId","sel_subject","sel_workflow_type"];
	foreach($ArrBlank as $Element)
	{
		?><script>$("#<?echo $Element;?>").val("");</script><?
	}
	if(COLLEGE_MASTER_MODE=='HELATH_SCIENCE')
    {
        $condition=" where CfFcId='$sel_faculty' and CgId In (select CfCgId from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course' and SnNo='$sel_session')";
    }
    elseif(COLLEGE_MASTER_MODE=='TECHNICAL')
    {
        $condition=" where CfFcId like '%|$sel_faculty|%' and CgId In (select CfCgId from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course' and SnNo='$sel_session')";
    }
    select_college("1","","","form-control input-sm chosen",$disabled," $condition ","",'ajax_combo3("PrefAllotReportSave.php","#PrefAllotFrm","#DivBranch","",".body_overlay","Course2")');
}
elseif($_REQUEST['spcl_value']=='Course2')
{
	$ArrBlank=["sel_branch"];
	foreach($ArrBlank as $Element)
	{
		?><script>$("#<?echo $Element;?>").val("");</script><?
	}
	select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("PrefAllotReportSave.php","#PrefAllotFrm","#PrefAllotList","",".body_overlay","PrefAllotList")');
}
elseif($_REQUEST['spcl_value']=='PrefAllotList')
{
	?><script>$("#Entpdf").prop("disabled", false);</script><?
	 include("PrefAllotReportTbl.php");
}
?>
<script type="text/javascript">
    $(".chosen").chosen();
</script>