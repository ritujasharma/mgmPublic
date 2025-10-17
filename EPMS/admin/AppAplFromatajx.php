<?
require_once("../shared/shared_files.php");
$ShowPagination='1';
extract($_POST);
if($_GET['spcl_value']=='FacChange')
{
	$ValidArray=['sel_level','sel_course','sel_dept','sel_subject','form_type'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    } 
    ?>  <label>Course Level</label> <?
	sel_property("sel_level","select LevelDesc, LevelId from " . TABLE_COURSE_LEVEL,"LevelId","LevelDesc",$sel_level,"1","1","","form-control input-sm",$disabled,'ajax_combo3("AppAplFromatajx.php","#AppAprlist","#td_course","",".body_overlay","DeptList")');
}

if($_GET['spcl_value']=='DeptList')
{
    $ValidArray=['sel_course','sel_dept','sel_subject'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    } 
    select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("AppAplFromatajx.php","#AppAprlist","#Dept","",".body_overlay","cts_course")',"","","","","","","","1","","","1");
}


if ($_GET['spcl_value']=='cts_course') {

	$ValidArray=['sel_dept','sel_subject'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    } 
    $condition="where DeptFac='$sel_faculty' and DeptUgPg='$sel_level'";
    select_dept($condition,"1","","","form-control input-sm",$disabled,'ajax_combo3("AppAplFromatajx.php","#AppAprlist","#sub","",".body_overlay","exp_dept")');
   // $condition="";
}

if ($_GET['spcl_value']=='exp_dept') 
{
	$ValidArray=['sel_subject'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    } 
	$condition=" where CfFacId='$sel_faculty' and CfCoId='$sel_course' and DeptLvl='$sel_level' and DeptId='$sel_dept'"; // and DeptLvl='$sel_acad_lvl' and DeptId='$sel_acad_dept'
    acad_sub("1","","","form-control input-sm",$disabled,$condition,'ajax_combo3("AppAplFromatajx.php","#AppAprlist","#form_t","",".body_overlay","ftype")',"Subject","sel_subject","sel_subject","1");
}

if ($_GET['spcl_value']=='ftype') 
{
	?>
	<label>Select Form Type</label>
	<select class="form-control input-sm" name="form_type" id="form_type" onchange='ajax_combo3("AppAplFromatajx.php","#AppAprlist","#teacherlist","",".body_overlay","tlist")'>
		<option value="">Select</option>
		<option value="PG" <? if($form_type=='PG'){?> selected <?} ?>>PG Recognition</option>
		<option value="UG" <? if($form_type=='UG'){?> selected <?} ?>>Approval</option>
	</select>
	<?
}
if ($_GET['spcl_value']=='tlist') 
{
	if ($sel_subject!='') {
		include("AppAplFromattbl.php");
	}
}
?>