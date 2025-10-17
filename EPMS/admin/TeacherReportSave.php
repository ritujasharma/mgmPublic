<style>
.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;display: none;}
.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
<script type="text/javascript">
		$(".chosen").chosen();
</script>
<?
require_once("../shared/shared_files.php");
extract($_POST);
session_start();
$LoginId=$_SESSION['login_id'];
$spcl_value=$_GET['spcl_value'];
$id=$_GET['del_id'];
$CgId=$_SESSION['CgId'];

if($_SESSION['CgId'])
{
	$Condition=" CgId='$CgId'";	
}
else{
	$Condition=" CgId='$sel_college'";
}
if ($spcl_value=='Session_name') 
{
	?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);</script><?
	$ArrBlank=["sel_faculty","sel_course","sel_college","sel_teacher_type"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
	select_faculty("","1","0","","form-control input-sm",$disabled,'ajax_combo3("TeacherReportSave.php","#TeacherReport","#Sel_Course","",".body_overlay","Sel_Course")'); 
}
if ($spcl_value=='Sel_Course') 
{
	?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);</script><?
	$ArrBlank=["sel_course","sel_college","sel_teacher_type"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
	select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("TeacherReportSave.php","#TeacherReport","#Sel_College","",".body_overlay","Sel_College")'); 
}
if ($spcl_value=='Sel_College') {
	?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);</script><?
	$ArrBlank=["sel_college","sel_teacher_type"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
	unset($CfCgId);
	$sql_cg="select CfCgId from cocolleges where CfCoId='$m_sel_course' and SnNo='$m_sel_session'";
	$res_sql=fexecute($sql_cg);
	while ($row=farray_fetch($res_sql)) {
		
		$CfCgId[]=$row['CfCgId'];
	}
  	select_college("1","","","form-control input-sm chosen",$disabled," where CgId in ( '" . implode($CfCgId, "', '") . "' )","",'ajax_combo3("TeacherReportSave.php","#TeacherReport","#T_type","",".body_overlay","T_type")');
}
if ($spcl_value=='T_type') {
	?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);</script><?
	$ArrBlank=["sel_teacher_type"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
	select_teacher_type("1",$required,$size,"form-control input-sm",$disabled,"where CdType='TT' order by CdSeq",'ajax_combo3("TeacherReportSave.php","#TeacherReport","#show_list","",".body_overlay","show_list")');
}
if ($spcl_value=='show_list') {
	?><script>$(".abc").hide();$("#btn_print").prop("disabled",false);</script><?
	include 'TeacherReportTbl.php';
}

?>