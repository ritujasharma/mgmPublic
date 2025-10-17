<style>
.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;display: none;}
.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
<script type="text/javascript">
		$(".chosen").chosen();
</script>
<?
require_once("../shared/shared_files.php");
session_start();
$fact_login=$_SESSION['froleid'];
$scrut_login=$_SESSION['scroleid'];
$hod_login=$_SESSION['hroleid'];
extract($_POST);
$LoginId=$_SESSION['login_id'];
$spcl_value=$_GET['spcl_value'];
$id=$_GET['del_id'];
$CgId=$_SESSION['CgId'];


if ($spcl_value=='Sel_College') 
{
	select_college("1","","","form-control input-sm chosen",$disabled," where CfFcId='$sel_faculty'","",'ajax_combo3("RetiredTeacherListSave.php","#RetireTeacher_list","#Show_list","",".body_overlay","Show_list")');
	?>
	<script>
		ajax_combo3("RetiredTeacherListSave.php","#RetireTeacher_list","#Show_list","",".body_overlay","Show_list");
	</script>
	<?
}
if ($spcl_value=='Show_list') 
{
	require_once("RetiredlistTbl.php");
}

?>