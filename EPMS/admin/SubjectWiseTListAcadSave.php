<?
session_start();
$login_id=$_SESSION['login_id'];
require_once("../shared/shared_files.php");
extract($_POST);
$del_id=$_REQUEST['del_id'];
if ($_SESSION['CgId']!='') 
{
    $AjaxFunct='ajax_combo3("SubjectWiseTListAcadSave.php","#SubTechList","#DivDept","",".body_overlay","College")';  
}
else{
    $AjaxFunct='ajax_combo3("SubjectWiseTListAcadSave.php","#SubTechList","#DivCollege","",".body_overlay","Course")'; 
}
if($_REQUEST['spcl_value']=='ReportType')
{
	?><script>$(".abc").hide();$("#ExpXls").prop("disabled", true);</script><?
	$ArrBlank=["sel_session","sel_faculty","sel_level", "sel_course",'sel_division', "sel_college", "sel_dept", "sel_subject"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
	}
	$ArrBlankClass=["CArrCoLvl", "CArrCoId", "CArrCgId", "CArrDeptId", "CArrSubId"];
	foreach($ArrBlankClass as $Element)
    {
        ?><script>$(".<?echo $Element;?>").val("");</script><?
	}
	select_session("1","","","","form-control input-sm",$disabled,'ajax_combo3("SubjectWiseTListAcadSave.php","#SubTechList","#DivFaculty","",".body_overlay","Session");');
}

if($_REQUEST['spcl_value']=='Session')
{
	?><script>$(".abc").hide();$("#ExpXls").prop("disabled", true);</script><?
	$ArrBlank=["sel_faculty","sel_level", "sel_course",'sel_division', "sel_college", "sel_dept", "sel_subject"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
	}
	$ArrBlankClass=["CArrCoLvl", "CArrCoId", "CArrCgId", "CArrDeptId", "CArrSubId"];
	foreach($ArrBlankClass as $Element)
    {
        ?><script>$(".<?echo $Element;?>").val("");</script><?
	}
	select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("SubjectWiseTListAcadSave.php","#SubTechList","#DivCourseLvl","",".body_overlay","Faculty");');
}

if($_REQUEST['spcl_value']=='Faculty')
{
	?><script>
		$(".abc").hide();	$("#ExpXls").prop("disabled", true);</script><?
	$ArrBlank=["sel_level", "sel_course",'sel_division' , "sel_college", "sel_dept", "sel_subject"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
	}
	$ArrBlankClass=["CArrCoLvl", "CArrCoId", "CArrCgId", "CArrDeptId", "CArrSubId"];
	foreach($ArrBlankClass as $Element)
    {
        ?><script>$(".<?echo $Element;?>").val("");</script><?
	}
	select_level("","1","","","form-control input-sm",$disabled,"","","",'ajax_combo3("SubjectWiseTListAcadSave.php","#SubTechList","#DivCourse","",".body_overlay","CourseLevel");','','1','','','','Course Level');
}

if($_REQUEST['spcl_value']=='CourseLevel')
{
	?><script>$(".abc").hide();$("#ExpXls").prop("disabled", true);</script><?
	$ArrBlank=["sel_course",'sel_division', "sel_college", "sel_dept", "sel_subject"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
	}
	$ArrBlankClass=["CArrCoId", "CArrCgId", "CArrDeptId", "CArrSubId"];
	foreach($ArrBlankClass as $Element)
    {
        ?><script>$(".<?echo $Element;?>").val("");</script><?
	}
	$ExpSelLevel=array_filter(explode("|", $sel_level));
	$ConditionCoLevel='';
	
	$ConditionCoLevel=" and CfLevelId  in ( '" . implode($ExpSelLevel, "', '") . "' )";
	select_course($ConditionCoLevel,"1","","","form-control input-sm",$disabled,'ajax_combo3("SubjectWiseTListAcadSave.php","#SubTechList","#Division","",".body_overlay","ShowDivision");',"","","","","1","","","","1","Courses");
}
if($_REQUEST['spcl_value']=='ShowDivision')
{
	$ArrBlank=['sel_division',"sel_college", "sel_dept", "sel_subject"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
	}
	$ArrBlankClass=["CArrCgId", "CArrDeptId", "CArrSubId"];
	foreach($ArrBlankClass as $Element)
    {
        ?><script>$(".<?echo $Element;?>").val("");</script><?
	}

	select_division('1','1',$size,"form-control input-sm",$disabled,$condition,$AjaxFunct,$name,$label,'1');
}
if($_REQUEST['spcl_value']=='Course')
{
	?><script>	$(".abc").hide();$("#ExpXls").prop("disabled", true);	</script><?
	$ArrBlank=["sel_college", "sel_dept", "sel_subject"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
	}
	$ArrBlankClass=["CArrCgId", "CArrDeptId", "CArrSubId"];
	foreach($ArrBlankClass as $Element)
    {
        ?><script>$(".<?echo $Element;?>").val("");</script><?
	}

	$CollegeCondi='';
	unset($ArrCoId);
	$ExpSelLevel=array_filter(explode("|", $sel_level));
	$ArrCoId=array_filter(explode("|", $sel_course));
	//$CollegeCondi="CgId in (select distinct CfCgId from cocolleges where SnNo='$sel_session' and CfLevelId in ( '" . implode($ExpSelLevel, "', '") . "' ) and CfCoId in ( '" . implode($ArrCoId, "', '") . "' ) $CfCgIdCond)";
	select_college("1","","","form-control input-sm",$disabled," where CfFcId='$sel_faculty' and CfCgAffStat='CA' and CfDivision='$sel_division'","",'ajax_combo3("SubjectWiseTListAcadSave.php","#SubTechList","#DivDept","",".body_overlay","College");',"","1","College");
}

if($_REQUEST['spcl_value']=='College')
{
	?><script>$(".abc").hide();$("#ExpXls").prop("disabled", true);	</script><?
	$ArrBlank=["sel_dept", "sel_subject"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
	}
	$ArrBlankClass=["CArrDeptId", "CArrSubId"];
	foreach($ArrBlankClass as $Element)
    {
        ?><script>$(".<?echo $Element;?>").val("");</script><?
	}

	$ArrCoLvl=array_filter(explode("|", $sel_level));
	$condition="where DeptFac='$sel_faculty' and DeptUgPg in ( '" . implode($ArrCoLvl, "', '") . "' )";
	select_dept($condition,"1","","","form-control input-sm",$disabled,'ajax_combo3("SubjectWiseTListAcadSave.php","#SubTechList","#DivSub","",".body_overlay","Department");',"","","","","1","Department");
}

if($_REQUEST['spcl_value']=='Department')
{
	?><script>$(".abc").hide();	$("#ExpXls").prop("disabled", true);</script><?
	$ArrBlank=["sel_subject"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
	}
	$ArrBlankClass=["CArrSubId"];
	foreach($ArrBlankClass as $Element)
    {
        ?><script>$(".<?echo $Element;?>").val("");</script><?
	}
	$ArrCoId=array_filter(explode("|", $sel_course));
	$ArrDeptId=array_filter(explode("|", $sel_dept));
	$ArrCoLvl=array_filter(explode("|", $sel_level));
	$condition=" where CfFacId='$sel_faculty' and CfCoId in ( '" . implode($ArrCoId, "', '") . "' ) and DeptLvl in ( '" . implode($ArrCoLvl, "', '") . "' ) and DeptId in ( '" . implode($ArrDeptId, "', '") . "' )";
	acad_sub("1","","","form-control input-sm",$disabled,$condition,'ajax_combo3("SubjectWiseTListAcadSave.php","#SubTechList","#TeacherList","",".body_overlay","ShowTeacherList");',"Subject","sel_subject","sel_subject","","1","Subject");
}
if($_REQUEST['spcl_value']=='ShowTeacherList')
{
	?><script>
		$(".abc").show();
		$("#ExpXls").prop("disabled", false);
	</script><?
	if(!empty($sel_subject)){
		require("SubjectWiseTListAcadTbl.php");
			
	}
	
	//require("SubjectWiseTListAcadTblTest.php");
	/*unset($ArrSubId);
	if($sel_subject=='All')
	{
		$SqlAcadSub="select Id from " . TABLE_ACADSUB ." where CfFacId='$sel_faculty' and CfCoId in ( '" . implode($ArrCoId, "', '") . "' ) and DeptLvl in ( '" . implode($ArrCoLvl, "', '") . "' ) and DeptId in ( '" . implode($ArrDeptId, "', '") . "' )";
		$ResSqlAcadSub=fexecute($SqlAcadSub);
		while($RowSqlAcadSub=farray_fetch($ResSqlAcadSub))
		{
			$ArrSubId[]=$SingleSubId=$RowSqlAcadSub['Id'];
		?>
			<input type="hidden" name="ArrSubId[]" class="CArrSubId" value="<? echo $SingleSubId; ?>" />
		<?
		}
	}
	elseif($sel_subject!='')
	{
		$ArrSubId[]=$sel_subject;
		?>
			<input type="hidden" name="ArrSubId[]" class="CArrSubId" value="<? echo $sel_subject; ?>" />
		<?
	}
	if(!empty($ArrSubId))
	{
		?><script>
			$(".abc").show();
			$("#ExpXls").prop("disabled", false);
		</script><?
		require("SubjectWiseTListAcadTbl.php");
	}*/
}
?>