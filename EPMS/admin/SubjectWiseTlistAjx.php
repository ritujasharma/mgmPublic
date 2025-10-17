<script type="text/javascript">
	$(".chosen").chosen();
</script>
<?
require_once("../shared/shared_files.php");
$ShowPagination='1';
extract($_POST);
$CgId_sess=$_SESSION['CgId'];
$_SESSION['fac_id'];
if ($CgId_sess) {
	$sel_faculty=get_val("select CfFcId from Colleges where CgId='$CgId_sess' limit 1","CfFcId");
}
if ($_GET['spcl_value']=='Session') 
{
	?><script>$(".abc").hide();$("#btn_print").prop("disabled",true); $("#Excel").prop("disabled",true); </script><?
	$ValidArray=['sel_level','sel_course','sel_college','sel_dept','sel_subject'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    } 
	select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("SubjectWiseTlistAjx.php","#SubTechList","#courselevel","",".body_overlay","FacChange")');
}
if($_GET['spcl_value']=='FacChange')
{
	?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);$("#Excel").prop("disabled",true);</script><?
	$ValidArray=['sel_level','sel_course','sel_college','sel_dept','sel_subject'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    } 
    
	// sel_property("sel_level","select LevelDesc, LevelId from " . TABLE_COURSE_LEVEL,"LevelId","LevelDesc",$sel_level,"1","1","","form-control input-sm",$disabled,'ajax_combo3("SubjectWiseTlistAjx.php","#SubTechList","#td_course","",".body_overlay","DeptList")');
	select_level("","1","","","form-control input-sm",$disabled,"","","",'ajax_combo3("SubjectWiseTlistAjx.php","#SubTechList","#td_course","",".body_overlay","DeptList");','','1','','','','Course Level');
}

if($_GET['spcl_value']=='DeptList')
{
	?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);$("#Excel").prop("disabled",true);</script><?
    $ValidArray=['sel_course','sel_college','sel_dept','sel_subject'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    } 
    //select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("SubjectWiseTlistAjx.php","#SubTechList","#Sel_College","",".body_overlay","cts_course")',"","","","","","","","1");
	$ExpSelLevel=array_filter(explode("|", $sel_level));
	$ConditionCoLevel='';
	
	$ConditionCoLevel=" and CfLevelId  in ( '" . implode($ExpSelLevel, "', '") . "' )";
	select_course($ConditionCoLevel,"1","","","form-control input-sm",$disabled,'ajax_combo3("SubjectWiseTlistAjx.php","#SubTechList","#Division","",".body_overlay","ShowDivision");',"","","","","1","","","","1","Courses"); 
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

	//select_division('1','1',$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("SubjectWiseTlistAjx.php","#SubTechList","#Sel_College","",".body_overlay","cts_course")',$name,$label,'1');
	select_division('1','1',$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("SubjectWiseTlistAjx.php","#SubTechList","#Sel_College","",".body_overlay","cts_course")',$name,$label,'1','1',"Division");
	

}
if ($_GET['spcl_value']=='cts_course') 
{

	$ValidArray=['sel_college','sel_dept','sel_subject'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    } 
	$CollegeCondi='';
	unset($ArrCoId);
	$ExpSelLevel=array_filter(explode("|", $sel_level));
	$ArrCoId=array_filter(explode("|", $sel_course));
	$ExpSeldivision=array_filter(explode("|", $sel_division));
	$ConditionCoLevel='';
	$ConditionCoLevel=" and CfDivision  in ( '" . implode($ExpSeldivision, "', '") . "' )";
 	//select_college("1","","","form-control input-sm",$disabled," where  CfFcId='$sel_faculty' and CfCgAffStat='CA' and CfDivision='$sel_division'","",'ajax_combo3("SubjectWiseTlistAjx.php","#SubTechList","#Dept","",".body_overlay","college");',"","1","College");
 	select_college("1","","","form-control input-sm",$disabled," where  CfFcId='$sel_faculty' and CfCgAffStat='CA' $ConditionCoLevel ","",'ajax_combo3("SubjectWiseTlistAjx.php","#SubTechList","#Dept","",".body_overlay","college");',"","1","College");	 
}

if ($_GET['spcl_value']=='college') 
{
	?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);$("#Excel").prop("disabled",true);</script><?
	$ValidArray=['sel_dept','sel_subject'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    } 

	$ArrCoLvl=array_filter(explode("|", $sel_level));
	$condition="where DeptFac='$sel_faculty' and DeptUgPg in ( '" . implode($ArrCoLvl, "', '") . "' )";
	//select_dept($condition,"1","","","form-control input-sm",$disabled,'ajax_combo3("SubjectWiseTlistAjx.php","#SubTechList","#sub","",".body_overlay","exp_dept");',"","","","","1","Department");
	select_dept($condition,"1","","","form-control input-sm",$disabled,'ajax_combo3("SubjectWiseTlistAjx.php","#SubTechList","#sub","",".body_overlay","exp_dept");');

}

if ($_GET['spcl_value']=='exp_dept') 
{
	?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);$("#Excel").prop("disabled",true);</script><?
	$ValidArray=['sel_subject'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    } 

	$ArrCoId=array_filter(explode("|", $sel_course));
	$ArrDeptId=array_filter(explode("|", $sel_dept));
	$ArrCoLvl=array_filter(explode("|", $sel_level));
	$condition=" where CfFacId='$sel_faculty' and CfCoId in ( '" . implode($ArrCoId, "', '") . "' ) and DeptLvl in ( '" . implode($ArrCoLvl, "', '") . "' ) and DeptId in ( '" . implode($ArrDeptId, "', '") . "' )";
	acad_sub("1","","","form-control input-sm",$disabled,$condition,'ajax_combo3("SubjectWiseTlistAjx.php","#SubTechList","#ExmSub","",".body_overlay","ExamSub");',"Academic Subject","sel_subject","sel_subject","","1","Subject");


	// $condition=" where CfFacId='$sel_faculty' and CfCoId='$sel_course' and DeptLvl='$sel_level' and DeptId='$sel_dept' and IsActive='1' and EntryStat='1'"; // and DeptLvl='$sel_acad_lvl' and DeptId='$sel_acad_dept'
    // acad_sub("1","","","form-control input-sm",$disabled,$condition,'ajax_combo3("SubjectWiseTlistAjx.php","#SubTechList","#ExmSub","",".body_overlay","ExamSub")',"Academic Subject","sel_subject","sel_subject","");
}
if ($_GET['spcl_value']=='ExamSub') 
{
	$Arrsub=array_filter(explode("|", $sel_subject));
	?>
	<label>Exam Subject</label><?
	//echo $SqlExamSub="select * from ExamSub where EsId in (select ExmSubId from AcadExmSubAsgn where AcdSubId='$sel_subject' and EntryStat='E' and AcadSubStat='1') and EntryStat='1'";
	$SqlExamSub="select * from ExamSub where EsId in (select ExmSubId from AcadExmSubAsgn where AcdSubId in ( '" . implode($Arrsub, "', '") . "' ) and EntryStat='E' and AcadSubStat='1') and EntryStat='1'";
	$ResExm=fexecute($SqlExamSub);
	?><select name="ExamSub1" id="ExamSub1" class="form-control input-sm" onchange='return ajax_combo3("SubjectWiseTlistAjx.php","#SubTechList","#TeacherList","",".body_overlay","ExamSub2");'>
		<option value=""> Select</option>
		<?
	while ($Data=farray_fetch($ResExm)) 
	{
		extract($Data);
		$EsName1=get_val("select EsName from ExamSub where EsPSubId='$EsPSubId' and EsType='S'","EsName");
		?><option value="<? echo $EsId; ?>"><? echo $EsName1."-".$EsName;  ?></option><?
	}
	?></select><script type="text/javascript">ajax_combo3("SubjectWiseTlistAjx.php","#SubTechList","#TeacherList","",".body_overlay","tlist");</script> <?
}
if ($_GET['spcl_value']=='ExamSub2') 
{
	if ($ExamSub1!='') {
		?><script>$(".abc").hide();$("#btn_print").prop("disabled",false);$("#Excel").prop("disabled",false);</script><?
	}
}
if ($_GET['spcl_value']=='tlist') 
{
	if ($sel_subject!='') {
		?><script>$(".abc").show();$("#btn_print").prop("disabled",false);$("#Excel").prop("disabled",true);</script><?
		include("SubjectWiseTlistTbl.php");
	}
}

?>
