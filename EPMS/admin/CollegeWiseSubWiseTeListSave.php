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

if($_GET['spcl_value']=='College')
{
	?><script>$("#teacherlist").hide();$("#btn_print").prop("disabled",false);$("#Excel").prop("disabled",true);</script><?
	$ValidArray=['sel_college','sel_subject'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    } 
    
	select_college("1","","","form-control input-sm chosen",$disabled," where CfFcId='$sel_faculty' and CfCgAffStat='CA'","",'ajax_combo3("CollegeWiseSubWiseTeListSave.php","#CoTechList","#Sub","",".body_overlay","Subject")');
}

if ($_GET['spcl_value']=='Subject') 
{
	?><script>$("#teacherlist").hide();$("#btn_print").prop("disabled",false);$("#Excel").prop("disabled",true);</script><?
	$sqlcourse="SELECT distinct(CfCoId) FROM `cocolleges` where CfCgId='$sel_college' and EntryStat=1";
	$rescourse=fexecute($sqlcourse);unset($ArrOFCfCoId);
	while ($coursedata=farray_fetch($rescourse)) 
	{
		$ArrOFCfCoId[]=$coursedata['CfCoId'];
	}

	$ValidArray=['sel_subject'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    } 
	$condition=" where CfFacId='$sel_faculty' and CfCoId in ( '" . implode($ArrOFCfCoId, "', '") . "' ) and IsActive='1' and EntryStat='1'"; // and DeptLvl='$sel_acad_lvl' and DeptId='$sel_acad_dept'
    acad_sub("1","","","form-control input-sm",$disabled,$condition,'ajax_combo3("CollegeWiseSubWiseTeListSave.php","#CoTechList","#teacherlist","",".body_overlay","tlist")',"Academic Subject","sel_subject","sel_subject","","1");
}

if ($_GET['spcl_value']=='tlist') 
{
	$Sub=array_filter(explode("|", $sel_subject));
	if ($sel_subject!='') {
		?><script>$("#teacherlist").show();$("#btn_print").prop("disabled",false);$("#Excel").prop("disabled",false);</script><?
		include("CollegeWiseSubWiseTeListTbl.php");
	}
}

if ($_GET['spcl_value']=='cts_course') 
{
	?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);$("#Excel").prop("disabled",true);
		/* var o = new Option("Other", "OTH");
		/// jquerify the DOM object 'o' so we can use the html method
		$(o).html("Other");
		$("#tch_clg").append(o); */
		
		$("<option value='All'>All Colleges</option>").insertAfter("#sel_college option:first");

	</script>

	<?
	$ValidArray=['sel_college','sel_dept','sel_subject'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    } 
	unset($CfCgId);
	$sql_cg="select CfCgId from cocolleges where CfCoId='$m_sel_course' and SnNo='$sel_session' and CfLevelId='$sel_level'";
	$res_sql=fexecute($sql_cg);
	while ($row=farray_fetch($res_sql)) 
	{
		
		$CfCgId[]=$row['CfCgId'];
	}
 	select_college("1","","","form-control input-sm",$disabled," where CgId in ( '" . implode($CfCgId, "', '") . "' ) and CfFcId='$sel_faculty' and CfCgAffStat='CA'","",'ajax_combo3("SubjectWiseTlistAjx.php","#SubTechList","#Dept","",".body_overlay","college")');

}

if ($_GET['spcl_value']=='college') 
{
	?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);$("#Excel").prop("disabled",true);</script><?
	$ValidArray=['sel_dept','sel_subject'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    } 
    $condition="where DeptFac='$sel_faculty' and DeptUgPg='$sel_level'";
    select_dept($condition,"1","","","form-control input-sm",$disabled,'ajax_combo3("SubjectWiseTlistAjx.php","#SubTechList","#sub","",".body_overlay","exp_dept")');
    $condition="";
    if ($sel_college=='All') 
	{
		$sql_cg="select CgId from Colleges where CfCgAffTo='1' and CfCgAffStat='CA' and CfFcId='$sel_faculty' and CgId in ( select CfCgId from cocolleges where CfCoId='$m_sel_course' and SnNo='$sel_session' and CfLevelId='$sel_level' ) order by CgCode";
		$res_sql=fexecute($sql_cg);
		while ($row=farray_fetch($res_sql)) 
		{
			$Arrsel_college[]=$row['CgId'];
		}
		foreach ($Arrsel_college as $key => $value) 
		{
			?> <input type="hidden" name="CgId_arr[]" value="<? echo $value;  ?>"> <?
		}
	}
	else
	{
		?> <input type="hidden" name="CgId_arr[]" value="<? echo $sel_college;  ?>"> <?
	}
}


?>
