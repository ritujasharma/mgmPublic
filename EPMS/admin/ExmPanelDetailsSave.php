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
if ($_GET['spcl_value']=='TCourse') 
{
	?><script>$(".abc").hide();$("#Sublist").hide();$("#Save1").prop("disabled",true);$("#Excel").prop("disabled",true);</script><?
	$ValidArray=['TaughtCourse','sel_branch','EmId','sel_subject','SelPaper'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }
	
	select_course("where  CfFcId='$TaughtFaculty' and IsAcadDept='1' and CoStat='1'","1",$required,$size,"chosen form-control input-sm",$disabled,'ajax_combo3("ExmPanelDetailsSave.php","#ExamPanel","#taughtbranch","",".body_overlay","TBranch")',"Course",'TaughtCourse',$value,$compl,'1',$IsExam,$IsBoth,$IsLevel,$AllId,$AllLabel,$NoDept,'1',$selectAllActive,$multicheckbox);
}
if ($_GET['spcl_value']=='TBranch') 
{
	?><script>$(".abc").hide();$("#Sublist").hide();$("#Save1").prop("disabled",true);$("#Excel").prop("disabled",true);</script><?
	$ValidArray=['sel_branch','EmId','sel_subject','SelPaper'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }
	select_branch("1",$required,$size,"form-control input-sm",$disabled," and CfCoId='$TaughtCourse' ",'ajax_combo3("ExmPanelDetailsSave.php","#ExamPanel","#taughtExam","",".body_overlay","TExam")',$label,$compl,$IsLabel,$name);
}
if ($_GET['spcl_value']=='TExam') 
{
	?><script>$(".abc").hide();$("#Sublist").hide();$("#Save1").prop("disabled",true);$("#Excel").prop("disabled",true);
		</script><?//$("<option value='All'>All Exam</option>").insertAfter("#EmId option:first");
	$ValidArray=['EmId','sel_subject','SelPaper'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }
	select_exam("1",$required,$size,"form-control input-sm","","",'ajax_combo3("ExmPanelDetailsSave.php","#ExamPanel","#sel_sub","",".body_overlay","Subject")',$label,$value,$IsLabel,$compl,$multicheckbox);
}
if ($_GET['spcl_value']=='Subject') 
{
	/*if ($EmId=='All') 
	{
		$sql_sem="select EmId from " . TABLE_EXAMS . " where  EntryStat='1' and CfBrId='$sel_branch'";
		$res_sem=fexecute($sql_sem);
		while ($semdata=farray_fetch($res_sem)) 
		{
			$EmId=$semdata['EmId'];
			?><input type="text" name="ArrOfEmId[]" value="<? echo $EmId; ?>"> <?
		}
	}
	else
	{
		?><input type="text" name="ArrOfEmId[]" value="<? echo $EmId; ?>"> <?
	}*/
	?><script type="text/javascript">$("#Save1").prop("disabled",true);</script> <?
	$ValidArray=['sel_subject','SelPaper'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }
    select_subject("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("ExmPanelDetailsSave.php","#ExamPanel","#sel_paper","",".body_overlay","Paper")',$multicheckbox);
                            
}
if ($_GET['spcl_value']=='Paper') 
{
	?><script type="text/javascript">$("#Save1").prop("disabled",true);</script> <?
	$ValidArray=['SelPaper'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }
    $ExternalParId=get_val("SELECT EsId FROM `ExamSub` where EsEmId='$EmId' and EsStrId='$sel_branch' and EsParent='$sel_subject' and EsType='E' and EsName='External' limit 1","EsId");

    $SelHead=get_val("SELECT EsId FROM `ExamSub` where EsEmId='$EmId' and EsStrId='$sel_branch' and EsParent='$ExternalParId' and EsType='H' and EsName='Theory' limit 1","EsId");

    $EsCount=get_val("SELECT count(EsId) as EsSubCount FROM `ExamSub` where EsEmId='$EmId' and EsStrId='$sel_branch' and EsType='P' and EsParent='$SelHead' order by EsId asc limit 1","EsSubCount");
    if ($EsCount==0) 
    {
    	$SelPaper=$sel_subject;
    }
    SelectPaper("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("ExmPanelDetailsSave.php","#ExamPanel","#teacherlist","",".body_overlay","Tlist")',$compl);
}

if ($_GET['spcl_value']=='Tlist') 
{
	$Query="select distinct(TeacherId),AcadEsId from TeacherTaughtExp where TauCoId='$TaughtCourse' and TauStrId='$sel_branch' and TauEmId='$EmId' and TauEsId='$SelPaper' and EntryStat='1' ";	
	$ResQuery=fexecute($Query);
	while ($QeryData=farray_fetch($ResQuery)) 
	{
		$TId=$QeryData['TeacherId'];
		$AcadEsId=$QeryData['AcadEsId'];
		$sql="select * From TeacherProfile where IsRelieved='0' and TId='$TId'";
	    $sql_res=fexecute($sql);
		$Count=fnum_rows($sql_res);
		if($Count>0)
		{
			
		}
	}
}
?>
