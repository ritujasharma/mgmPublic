<?
require_once("../shared/shared_files.php");
?>
<?
extract($_POST);
if ($_GET['spcl_value']=='Faculty') 
{
	$ValidArray=['sel_faculty','sel_level','sel_college','sel_course'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");$('#<? echo $HtmlEle;?> option:first-child').attr("selected", "selected");</script><?
    }
	select_faculty("","1","1","","form-control input-sm","",'ajax_combo3("stu_enrollementAjx.php","#app_list","#sel_level","",".body_overlay","SelLevel")');
}
if ($_GET['spcl_value']=='SelLevel')  
{
	$ValidArray=['sel_level','sel_college','sel_course'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }
	$FuncCond='ajax_combo3("stu_enrollementAjx.php","#app_list","#sel_college","",".body_overlay","College")';
	if($_SESSION['CgId']!='')
	{
		$FuncCond='ajax_combo3("stu_enrollementAjx.php","#app_list","#sel_course","",".body_overlay","Course")';
	}
	select_level($condition,"1","1",$size,'multiselect-ui form-control input-sm','0',"Course Level",$name,$value,$FuncCond,'','','1');
}
if($_GET['spcl_value']=='College')
{
	$ValidArray=['sel_college','sel_course'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");$('#<? echo $HtmlEle;?> option:first-child').attr("selected", "selected");</script><?
    }
    $Condition="where CfFcId='$sel_faculty' and  CgId IN (select distinct CfCgId from cocolleges where SnNo='$sel_session' and CfLevelId='$sel_level')"
	select_college("1","1","","form-control input-sm",$Condition,"",'ajax_combo3("stu_enrollementAjx.php","#app_list","#sel_course","",".body_overlay","Course")');
		
}
?>
<script type="text/javascript">
	$(function() {
	    $('.multiselect-ui').multiselect({
	        includeSelectAllOption: true
	    });
	});
</script>