<script type="text/javascript">
	$(".chosen").chosen();
</script>
<?
require_once("../shared/shared_files.php");
$ShowPagination='1';
extract($_POST);
$CgId_sess=$_SESSION['CgId'];
$_SESSION['fac_id'];
$loginId=$_SESSION['login_id'];
$TimeStamp=date('Y-m-d h:i:sa');
$SpclTId=$_REQUEST['del_id'];
if ($CgId_sess) {
	$sel_faculty=get_val("select CfFcId from Colleges where CgId='$CgId_sess' limit 1","CfFcId");
}
if ($_GET['spcl_value']=='Session') 
{
	?><script>$(".abc").hide();$("").hide();$("#btn_print").prop("disabled",true); $("#Excel").prop("disabled",true); </script><?
	$ValidArray=['AcadSelFaculty','sel_level','AcadCourse','sel_college','sel_dept','sel_subject','TaughtFaculty','TaughtCourse','sel_branch','EmId'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    } 
	select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("TeacherTaughtSave.php","#TaughtSub","#courselevel","",".body_overlay","FacChange")','','AcadSelFaculty');
}
if($_GET['spcl_value']=='FacChange')
{
	?><script>$(".abc").hide();$("").hide();$("#btn_print").prop("disabled",true);$("#Excel").prop("disabled",true);</script><?
	$ValidArray=['sel_level','AcadCourse','sel_college','sel_dept','sel_subject','TaughtFaculty','TaughtCourse','sel_branch','EmId'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    } 
    ?>  <label>Course Level</label> <?
	sel_property("sel_level","select LevelDesc, LevelId from " . TABLE_COURSE_LEVEL,"LevelId","LevelDesc",$sel_level,"1","1","","form-control input-sm",$disabled,'ajax_combo3("TeacherTaughtSave.php","#TaughtSub","#td_course","",".body_overlay","DeptList")');
}

if($_GET['spcl_value']=='DeptList')
{
	?><script>$(".abc").hide();$("").hide();$("#btn_print").prop("disabled",true);$("#Excel").prop("disabled",true);</script><?
    $ValidArray=['sel_college','sel_dept','sel_subject','TaughtFaculty','TaughtCourse','sel_branch','EmId'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    } 

    select_course("where CfFcId='$AcadSelFaculty' and  IsAcadDept='1' and CoStat='1' and CfLevelId='$sel_level'","1",$required,$size," form-control input-sm chosen",$disabled,'ajax_combo3("TeacherTaughtSave.php","#TaughtSub","#Sel_College","",".body_overlay","cts_course")',$label,'AcadCourse',$value,$compl,'1',$IsExam,$IsBoth,$IsLevel,$AllId,$AllLabel,$NoDept,'1',$selectAllActive,$multicheckbox);
    ?>
    	<script type="text/javascript">
        	ajax_combo3("TeacherTaughtSave.php","#TaughtSub","#Dept","",".body_overlay","college");
        </script>
    	 <?
}
if ($_GET['spcl_value']=='cts_course') 
{
	?><script>$(".abc").hide();$("").hide();$("#btn_print").prop("disabled",true);$("#Excel").prop("disabled",true);
		/* var o = new Option("Other", "OTH");
		/// jquerify the DOM object 'o' so we can use the html method
		$(o).html("Other");
		$("#tch_clg").append(o); */
		
		$("<option value='All'>All Colleges</option>").insertAfter("#sel_college option:first");

	</script>

	<?
	$ValidArray=['sel_dept','sel_subject','TaughtFaculty','TaughtCourse','sel_branch','EmId'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    } 
	unset($CfCgId);
	$sql_cg="select CfCgId from cocolleges where CfCoId='$AcadCourse' and SnNo='$sel_session' and CfLevelId='$sel_level'";
	$res_sql=fexecute($sql_cg);
	while ($row=farray_fetch($res_sql)) 
	{
		
		$CfCgId[]=$row['CfCgId'];
	}
 	select_college("1","","","form-control input-sm",$disabled," where CgId in ( '" . implode($CfCgId, "', '") . "' ) and CfFcId='$AcadSelFaculty' and CfCgAffStat='CA'","",'ajax_combo3("TeacherTaughtSave.php","#TaughtSub","#Dept","",".body_overlay","college")');

}

if ($_GET['spcl_value']=='college') 
{
	?><script>$(".abc").hide();$("").hide();$("#btn_print").prop("disabled",true);$("#Excel").prop("disabled",true);</script><?
	$ValidArray=['sel_subject','TaughtFaculty','TaughtCourse','sel_branch','EmId'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    } 
    $condition="where DeptFac='$AcadSelFaculty' and DeptUgPg='$sel_level'";
    select_dept($condition,"1","","","form-control input-sm",$disabled,'ajax_combo3("TeacherTaughtSave.php","#TaughtSub","#sub","",".body_overlay","exp_dept")');
    $condition="";
    if ($sel_college=='All') 
	{
		$sql_cg="select CgId from Colleges where CfCgAffTo='1' and CfCgAffStat='CA' and CfFcId='$AcadSelFaculty' and CgId in ( select CfCgId from cocolleges where CfCoId='$AcadCourse' and SnNo='$sel_session' and CfLevelId='$sel_level' ) order by CgCode";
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

if ($_GET['spcl_value']=='exp_dept') 
{
	?><script>$(".abc").hide();$("").hide();$("#btn_print").prop("disabled",true);$("#Excel").prop("disabled",true);</script><?
	$ValidArray=['TaughtFaculty','TaughtCourse','sel_branch','EmId'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    } 
	$condition=" where CfFacId='$AcadSelFaculty' and CfCoId='$AcadCourse' and DeptLvl='$sel_level' and DeptId='$sel_dept' and IsActive='1' and EntryStat='1'"; // and DeptLvl='$sel_acad_lvl' and DeptId='$sel_acad_dept'
    acad_sub("1","","","form-control input-sm",$disabled,$condition,'ajax_combo3("TeacherTaughtSave.php","#TaughtSub","#TeacherList","",".body_overlay","tlist1")',"Academic Subject","acad_subject","acad_subject","");
}
if($_GET['spcl_value']=="ExmFac")
{
    ?><script type="text/javascript">$(".abc").hide();</script><?
    $ValidArray=['ExmSelCourse','sel_branch','EmId'];
    foreach($ValidArray as $key => $HtmlEle)
    {
        ?><script>$('#<? echo $HtmlEle;?>').val('').trigger('chosen:updated');</script><?
    }
    select_course("where  CfFcId='$ExmSelFaculty' and CoStat='1'","1",$required,$size,"form-control input-sm chosen",$disabled,'ajax_combo3("TeacherTaughtSave.php","#TaughtSub","#DivExmSelBranch","",".body_overlay","ExmCourse")',"",'ExmSelCourse',$value,$compl,'',$IsExam,$IsBoth,$IsLevel,$AllId,$AllLabel,$NoDept,'1',$selectAllActive,$multicheckbox);
    
}
if($_GET['spcl_value']=="FetchBranch")
{
    ?><script type="text/javascript">$(".abc").hide();</script><?
    $ValidArray=['AcadSubId','sel_dept','ExmSelFaculty','ExmSelCourse','sel_branch','EmId'];
    foreach($ValidArray as $key => $HtmlEle)
    {
        ?><script>$('#<? echo $HtmlEle;?>').val('').trigger('chosen:updated');</script><?
    }
    select_branch("1","","","form-control input-sm",""," and CfCoId='$AcadCourse' and PBrId='0'",'ajax_combo3("TeacherTaughtSave.php","#TaughtSub","#SaveMsg","",".body_overlay","EmptyField")',$label,'',$IsLabel,"Acadranch");   
}
if($_GET['spcl_value']=="EmptyField")
{
    ?><script type="text/javascript">$(".abc").hide();</script><?
    $ValidArray=['AcadSubId','sel_dept','ExmSelFaculty','ExmSelCourse','sel_branch','EmId'];
    foreach($ValidArray as $key => $HtmlEle)
    {
        ?><script>$('#<? echo $HtmlEle;?>').val('').trigger('chosen:updated');</script><?
    }?><script type="text/javascript">ajax_combo3("TeacherTaughtSave.php","#TaughtSub","#AcadSubList","",".body_overlay","ShowTbl");</script><?
}
if($_GET['spcl_value']=="ExmCourse")
{
    ?><script type="text/javascript">$(".abc").hide();</script><?
    $ValidArray=['sel_branch','EmId'];
    foreach($ValidArray as $key => $HtmlEle)
    {
        ?><script>$('#<? echo $HtmlEle;?>').val('').trigger('chosen:updated');</script><?
    }
    select_branch("1","0","","form-control input-sm",$disabled,"and CfCoId='$ExmSelCourse' ",'ajax_combo3("TeacherTaughtSave.php","#TaughtSub","#DivExmExam","",".body_overlay","Exmbranch")','','','');?>
    <script type="text/javascript">ajax_combo3("TeacherTaughtSave.php","#TaughtSub","#AcadSubList","",".body_overlay","ShowTbl");</script><? 
}

if($_GET['spcl_value']=="Exmbranch")
{
    ?><script type="text/javascript">$(".abc").hide();</script><?
    $ValidArray=['EmId'];
    foreach($ValidArray as $key => $HtmlEle)
    {
        ?><script>$('#<? echo $HtmlEle;?>').val('').trigger('chosen:updated');</script><?
    }
    select_exam("1","0","","form-control input-sm",$disabled,"and CfCoId='$ExmSelCourse' ",'ajax_combo3("TeacherTaughtSave.php","#TaughtSub","#TdSubject","",".body_overlay","Exam")');?>
    <script type="text/javascript">ajax_combo3("TeacherTaughtSave.php","#TaughtSub","#AcadSubList","",".body_overlay","ShowTbl");</script><?
}
if ($_GET['spcl_value']=='Exam') 
{
	    ?><script>
        $(".abc").hide();
        $("#btn_print").prop("disabled",true);
        $("#btn_print_blnk").prop("disabled",true);
        $("#btn_save").prop("disabled",true);
        $("#MarkExcel").prop("disabled",true);
        $("#btn_prcprint").prop("disabled",true);
    </script><?
    $ArrBlank=["sel_subject","SelPart","SelHead","SelPaper","SelSection","SelSubSection"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    
    select_subject("1","","","form-control input-sm",$disabled,$CondEsId,'ajax_combo3("TeacherTaughtSave.php","#TaughtSub","#Paper","",".body_overlay","Subject")');
}

if ($_GET['spcl_value']=='Subject') 
{
    ?><script type="text/javascript">$(".abc").hide();</script><?
	$EsId_Part=get_val("select EsId from ". TABLE_EXAMSUB ." where EsType='E' and EsParent='$sel_subject' and EsThPr='EX' and EsEmId='$EmId'","EsId");
	$EsId_Th=get_val("select EsId from ". TABLE_EXAMSUB ." where EsEmId='$EmId' and EsParent='$EsId_Part' and EsThPr='TH' and EsType='H'","EsId");
	$sql_paper="select * from ". TABLE_EXAMSUB ." where EsEmId='$EmId' and EsType='P' and EsParent='$EsId_Th'";
	$PaperCount=get_val("select count(*) as PCount from ". TABLE_EXAMSUB ." where EsEmId='$EmId' and EsType='P' and EsParent='$EsId_Th'","PCount");
	sel_property("sel_paper",$sql_paper,"EsId","EsName",$sel_paper,"1","0","","form-control input-sm",$disabled,'ajax_combo3("TeacherTaughtSave.php","#TaughtSub","#TeacherList","",".body_overlay","tlist")');
}

if ($_GET['spcl_value']=='tlist') 
{
    ?><script type="text/javascript">$(".abc").show();</script><?
	require_once('TeacherTaughtTbl.php');
	?><script>$("#btn_print").prop("disabled",false);</script><?	
}


?>
