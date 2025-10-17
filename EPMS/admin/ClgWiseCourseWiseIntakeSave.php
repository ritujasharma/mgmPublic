<?
session_start();
$CgId=$_SESSION['CgId'];
$CfFcId=$_SESSION['CfFcId'];
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");
extract($_POST);

if($_REQUEST['spcl_value']=='Session')
{
	?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);</script><?
	$ArrBlank=["sel_faculty","sel_level","sel_college"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
	select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("ClgWiseCourseWiseIntakeSave.php","#ClgWCourseWIntakeReport","#TdCollege","",".body_overlay","Faculty")');
}

if($_REQUEST['spcl_value']=='Faculty')
{
	?>
		<script>$(".abc").hide();$("#btn_print").prop("disabled",true);$(".chosen").chosen();</script>
	<?
	$ArrBlank=["sel_college"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
	
	$Condition=" where CfFcId='$sel_faculty'";
	select_college("1","","","form-control input-sm chosen",$disabled,$Condition,"",'ajax_combo3("ClgWiseCourseWiseIntakeSave.php","#ClgWCourseWIntakeReport","#ClgWiseCourseList","",".body_overlay","ShowList")');
}

if($_REQUEST['spcl_value']=='ShowList')
{
	?><script>$(".abc").hide();$("#btn_print").prop("disabled",false);</script><?
	if($sel_session!="" and $sel_faculty!="" and $sel_college!="")
	{
		?><script>$(".abc").show();</script><?
		require("ClgWiseCourseWiseIntakeTbl.php");
	}
}
?>