<?require_once("../shared/shared_files.php");
extract($_POST);
$ArrColg=explode("|",$sel_college);
$ArrCourse=explode("|",$sel_course);
$ImplodeClg="'".implode("','",$ArrColg)."'";
$ImplodeCourse="'".implode("','",$ArrCourse)."'";
if($_SESSION['CgId']!='')
{
	$sel_college=$_SESSION['CgId'];
}
if($_GET['spcl_value']=='Faculty') 
{
	$ValidArray=['sel_faculty','sel_level','sel_college','sel_course'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");$('#<? echo $HtmlEle;?> option:first-child').attr("selected", "selected");</script><?
    }
	select_faculty("","1","1","","form-control input-sm","",'ajax_combo3("DataCheckListAjax.php","#app_list","#sel_level","",".body_overlay","SelLevel")');
}
elseif($_GET['spcl_value']=='SelLevel')  
{
	unset($sel_level);
	$ValidArray=['sel_level','sel_college','sel_course'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }
	$FuncCond='ajax_combo3("DataCheckListAjax.php","#app_list","#sel_college","",".body_overlay","College")';
	if($_SESSION['CgId']!='')
	{
		$FuncCond='ajax_combo3("DataCheckListAjax.php","#app_list","#sel_course","",".body_overlay","Course")';
	}
	select_level($condition,"1","1",$size,'multiselect-ui form-control input-sm','0',"Course Level",$name,$value,$FuncCond,'','','1');
}
elseif($_GET['spcl_value']=='College')
{
	$ValidArray=['sel_college','sel_course'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");$('#<? echo $HtmlEle;?> option:first-child').attr("selected", "selected");</script><?
	}
	if(!empty($sel_faculty))
	{
		$FacultyCondi='';
		if(COLLEGE_MASTER_MODE=='HELATH_SCIENCE')
		{
			$FacultyCondi="  CfFcId='$sel_faculty' AND ";
		}
		elseif(COLLEGE_MASTER_MODE=='TECHNICAL')
		{
			$FacultyCondi="  CfFcId like '%|$sel_faculty|%' AND ";
		}
	}
	else{
		$FacultyCondi="";
	}
	select_college("1",$required,$size,"form-control input-sm",$disabled," where $FacultyCondi CgId in (select distinct CfCgId from cocolleges where SnNo='$sel_session' and CfLevelId in ( '" . implode($sel_level, "', '") . "' )) ",$label,'ajax_combo3("DataCheckListAjax.php","#app_list","#sel_course","",".body_overlay","Course")',$compl,"1","Colleges", $IncludeCgCode,$name,$IsLabel,$NonAff_CgId);
}
elseif($_GET['spcl_value']=='Course')
{
	$ValidArray=['sel_course'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");$('#<? echo $HtmlEle;?> option:first-child').attr("selected", "selected");</script><?
	}
	select_course(" and CfCoId in(select CfCoId from cocolleges where SnNo='$sel_session' and CfCgId in($ImplodeClg) and CfLevelId in ( '" . implode($sel_level, "', '") . "' )) ","",$required,$size,"form-control input-sm",$disabled," and CfCgId in ( '" . implode($sel_college, "', '") . "' )) ",$label,$name,$value,$compl,$IsAcad,$IsExam,$IsBoth,$IsLevel,"1","Courses",$NoDept,$IsLabel,$selectAllActive,$multicheckbox) ;	
}
elseif($_GET['spcl_value']=='ShowTable') 
{
	if ($sel_session!="" && $sel_faculty!="" && $sel_level!="" && $sel_college!="" && $sel_course!="") 
	{
		require_once('DataCheckListTable.php');
	}
	
}
?>
<script type="text/javascript">
	$(function() {
	    $('.multiselect-ui').multiselect({
	        includeSelectAllOption: true
	    });
	});
</script>