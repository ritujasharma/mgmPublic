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
	select_faculty("","1","1","","form-control input-sm","",'ajax_combo3("TestAdmitedStatAjx.php","#app_list","#sel_level","",".body_overlay","SelLevel")');
}
if ($_GET['spcl_value']=='SelLevel')  
{
	$ValidArray=['sel_level','sel_college','sel_course'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }
	
	select_level($condition,"1","1",$size,'multiselect-ui form-control input-sm','0',"Course Level",$name,$value,'ajax_combo3("TestAdmitedStatAjx.php","#app_list","#sel_college","",".body_overlay","College")','','','1');
}
if($_GET['spcl_value']=='College')
{
	$ValidArray=['sel_college','sel_course'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");$('#<? echo $HtmlEle;?> option:first-child').attr("selected", "selected");</script><?
    }
	$SqlColleges = "select CgId , CgName,CgCode from Colleges where CfFcId='$sel_faculty' and CgId in (select distinct CfCgId from cocolleges where SnNo='$sel_session' and CfLevelId in ( '" . implode($sel_level, "', '") . "' )) ORDER BY CgName REGEXP '^[A-Za-z]+$' ,CAST(CgName as SIGNED INTEGER) ,CAST(REPLACE(CgName,'-','')AS SIGNED INTEGER) ,CgName";
	$ResColleges = fexecute($SqlColleges);
	unset($ArrCgId);
	unset($ArrCgName);
	while ($GetResColleges=farray_fetch($ResColleges)) 
	{
		extract($GetResColleges);
		$ArrCgId[]=$CgId;
		$ArrCgName[]=$CgName;
		$ArrCgCode[]=$CgCode;
	}
	if(empty($_SESSION['CgCode']))
	{
		?>
		<label>College</label>
		<select class="form-control input-sm" name="sel_college" id="sel_college"  
		onchange='ajax_combo3("TestAdmitedStatAjx.php","#app_list","#sel_course","",".body_overlay","Course")'>
			<option value="">Select</option>
			<option value="All" <? if($sel_college=="All"){?> selected <?}?> >All</option>
			<? foreach ($ArrCgId as $key2 => $value2) { ?>
			 <option value="<?echo $value2; ?>" <? if($sel_college==$value2){?> selected <?}?> ><?echo /*$ArrCgCode[$key2]." - ".*/$ArrCgName[$key2]; ?></option>
			<? } ?>
		</select>
		<?
	}
}
if($_GET['spcl_value']=='Course')
{
	$ValidArray=['sel_course'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");$('#<? echo $HtmlEle;?> option:first-child').attr("selected", "selected");</script><?
    }
	if($sel_college!='All'){
		$SqlCourses = "select CfCoId , CoName ,CoCode from Courses where CfCoId in(select CfCoId from cocolleges where SnNo='$sel_session' and CfCgId='$sel_college' and CfLevelId in ( '" . implode($sel_level, "', '") . "' )) ORDER BY CoName REGEXP '^[A-Za-z]+$' ,CAST(CoName as SIGNED INTEGER) ,CAST(REPLACE(CoName,'-','')AS SIGNED INTEGER) ,CoName";
	}elseif ($sel_college=='All') {
		$SqlCourses = "select CfCoId , CoName ,CoCode from Courses where CfFcId='$sel_faculty' and CfLevelId in ( '" . implode($sel_level, "', '") . "' ) and IsExamDept='1' ORDER BY CoName REGEXP '^[A-Za-z]+$' ,CAST(CoName as SIGNED INTEGER) ,CAST(REPLACE(CoName,'-','')AS SIGNED INTEGER) ,CoName";
	}
	
		//$SqlCourses = "select CfCoId , CoName ,CoCode from Courses where CfFcId='$sel_faculty' and CfLevelId in ( '" . implode($sel_level, "', '") . "' ) and IsExamDept='1'";
	$ResCourses = fexecute($SqlCourses);
	unset($ArrCfCoId);
	unset($ArrCoName);
	unset($ArrCoCode);
	unset($ArrCfCoIdall);
	unset($ArrCoNameall);
	unset($ArrCoCodeall);
	while ($GetResCourses=farray_fetch($ResCourses)) 
	{
		extract($GetResCourses);
		$ArrCfCoId[]=$CfCoId;
		$ArrCoName[]=$CoName;
		$ArrCoCode[]=$CoCode;
		$ArrCfCoIdall[]=$CfCoId;
		$ArrCoNameall[]=$CoName;
		$ArrCoCodeall[]=$CoCode;
	}
	?>
	<label>Course</label>
	<?if($sel_college!='All')
	{?>
		<!-- onchange='ajax_combo3("TestAdmitedStatAjx.php","#app_list","#showtable","",".body_overlay","ShowTable")' -->
		<select class="form-control input-sm" name="sel_course" id="sel_course" >
			<option value="">Select</option>
			<option value="All"  <? if($sel_course=="All"){?> selected <?}?> >All</option>
			<? foreach ($ArrCfCoId as $key => $value) 
			{ ?>
			<option value="<?echo $value; ?>" <? if($sel_course==$value){?> selected <?}?> ><?echo $ArrCoName[$key]; ?></option>
		 <? } ?>
		</select>

<?	}
	elseif($sel_college=='All')
	{
		?>
		<!-- onchange='ajax_combo3("TestAdmitedStatAjx.php","#app_list","#showtable","",".body_overlay","ShowTable")' -->
		<select class="form-control input-sm" name="sel_course" id="sel_course">
			<option value="">Select</option>
			<option value="All"  <? if($sel_course=="All"){?> selected <?}?> >All</option>
			<? foreach ($ArrCfCoIdall as $key => $value) 
			{ ?>
				<option value="<?echo $value; ?>" <? if($sel_course==$value){?> selected <?}?> >
					<?echo $ArrCoNameall[$key]; ?></option>
		 <? } ?>
		</select>
  <?} 	
		
}
if($_GET['spcl_value']=='ShowTable') 
{
	$SqlColleges = "select CgId , CgName,CgCode from Colleges where CfFcId='$sel_faculty' and CgId in (select distinct CfCgId from cocolleges where SnNo='$sel_session' and CfLevelId in ( '" . implode($sel_level, "', '") . "' ))  ORDER BY CgName REGEXP '^[A-Za-z]+$' ,CAST(CgName as SIGNED INTEGER) ,CAST(REPLACE(CgName,'-','')AS SIGNED INTEGER) ,CgName";
	$ResColleges = fexecute($SqlColleges);
	unset($ArrCgId);
	unset($ArrCgName);
	while ($GetResColleges=farray_fetch($ResColleges)) 
	{
		extract($GetResColleges);
		$ArrCgId[]=$CgId;
		$ArrCgName[]=$CgName;
		$ArrCgCode[]=$CgCode;
	}
	if($sel_college!='All'){
		$SqlCourses = "select CfCoId , CoName ,CoCode from Courses where CfCoId in(select CfCoId from cocolleges where SnNo='$sel_session' and CfCgId='$sel_college' and CfLevelId in ( '" . implode($sel_level, "', '") . "' )) ORDER BY CoName REGEXP '^[A-Za-z]+$' ,CAST(CoName as SIGNED INTEGER) ,CAST(REPLACE(CoName,'-','')AS SIGNED INTEGER) ,CoName";
	}elseif ($sel_college=='All') {
		$SqlCourses = "select CfCoId , CoName ,CoCode from Courses where CfFcId='$sel_faculty' and CfLevelId in ( '" . implode($sel_level, "', '") . "' ) and IsExamDept='1' ORDER BY CoName REGEXP '^[A-Za-z]+$' ,CAST(CoName as SIGNED INTEGER) ,CAST(REPLACE(CoName,'-','')AS SIGNED INTEGER) ,CoName";
	}
	
		//$SqlCourses = "select CfCoId , CoName ,CoCode from Courses where CfFcId='$sel_faculty' and CfLevelId in ( '" . implode($sel_level, "', '") . "' ) and IsExamDept='1'";
	$ResCourses = fexecute($SqlCourses);
	unset($ArrCfCoId);
	unset($ArrCoName);
	unset($ArrCoCode);
	unset($ArrCfCoIdall);
	unset($ArrCoNameall);
	unset($ArrCoCodeall);
	while ($GetResCourses=farray_fetch($ResCourses)) 
	{
		extract($GetResCourses);
		$ArrCfCoId[]=$CfCoId;
		$ArrCoName[]=$CoName;
		$ArrCoCode[]=$CoCode;
		$ArrCfCoIdall[]=$CfCoId;
		$ArrCoNameall[]=$CoName;
		$ArrCoCodeall[]=$CoCode;
	}
	//include('TestAdmitedStatTbl.php');
	if ($sel_session!="" && $sel_faculty!="" && $sel_level!="" && $sel_college!="" && $sel_course!="") 
	{
		require_once('TestAdmitedStatTbl.php');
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