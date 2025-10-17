<?php
$ShowPagination=1;
require_once("../shared/shared_files.php");
extract($_POST);

if(isset($_SESSION['CgId'])){ $CgId=$_SESSION['CgId']; }
if(isset($_SESSION['CfFcId'])){ $CfFcId=$_SESSION['CfFcId']; }
if(isset($_SESSION['login_id'])){ $login_id=$_SESSION['login_id']; }

if($login_id=='')
{
    $login_id=$HidLoginId;
}

?><script>$("#rowcount").val('');</script><?
$ShowStudListFunc='ajax_combo3("ClgStudMarksBetaSave.php","#StudMarks","#TdCollege","",".body_overlay","Course1")';
if($_SESSION['CgId']!="")
{
    $ShowStudListFunc='ajax_combo3("ClgStudMarksBetaSave.php","#StudMarks","#TdBranch","",".body_overlay","Course2")';   
}
elseif($_REQUEST['spcl_value']=='Session')
{
    $ArrBlank=['ExmId','sel_faculty','sel_course','sel_branch','EmId','sel_subject','AnsChildEsId'];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("ClgStudMarksBetaSave.php","#StudMarks","#TdFaculty","",".body_overlay","ExamName")','','1');
}
elseif($_REQUEST['spcl_value']=='ExamName')
{
    $ArrBlank=['sel_faculty','sel_course','sel_branch','EmId','sel_subject','AnsChildEsId'];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("ClgStudMarksBetaSave.php","#StudMarks","#TdCourse","",".body_overlay","Faculty")','','','','1');
}
elseif($_REQUEST['spcl_value']=='Faculty')
{
    $ArrBlank=['sel_course','sel_branch','EmId','sel_subject','AnsChildEsId'];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_course($cond,"1","0","","form-control input-sm",$disabled,$ShowStudListFunc,'','','','1');
}
elseif($_REQUEST['spcl_value']=='Course1')
{
    $ArrBlank=['sel_college','sel_branch','EmId','sel_subject','AnsChildEsId'];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
	$SnSrNo=GetSnSrNo($sel_session);
    $GetRecentSnNo=get_val("select SnNo from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course' and SnSrNo<='$SnSrNo' order by id desc limit 1","SnNo");
    if(COLLEGE_MASTER_MODE=='HELATH_SCIENCE')
    {
        $condition=" where CfFcId='$sel_faculty' and CgId In (select CfCgId from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course' and SnNo='$GetRecentSnNo')";
    }
    elseif(COLLEGE_MASTER_MODE=='TECHNICAL')
    {
        $condition=" where CfFcId like '%|$sel_faculty|%' and CgId In (select CfCgId from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course' and SnNo='$GetRecentSnNo')";
    }
    select_college("1","","","form-control input-sm chosen",$disabled," $condition ","",'ajax_combo3("ClgStudMarksBetaSave.php","#StudMarks","#TdBranch","",".body_overlay","Course2")','1');
    ?>
		<script type="text/javascript">
			$(".chosen").chosen();
		</script>
	<?
}
elseif($_REQUEST['spcl_value']=='Course2')
{
    $ArrBlank=['sel_branch','EmId','sel_subject','AnsChildEsId'];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_branch("1","0","","form-control input-sm",$disabled,$CondCfBrId,'ajax_combo3("ClgStudMarksBetaSave.php","#StudMarks","#TdExam","",".body_overlay","Branch")','','1');
}
elseif($_REQUEST['spcl_value']=='Branch')
{
    $ArrBlank=['EmId','sel_subject','AnsChildEsId'];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }

    if($RevalMode=='Reval')
    {
        $CondEmId = " and CfIsReval='1'";
    }
    select_exam("1","0","","form-control input-sm",$disabled,$CondEmId,'ajax_combo3("ClgStudMarksBetaSave.php","#StudMarks","#TdSub","",".body_overlay","Exam")','','','','1');
}
elseif($_REQUEST['spcl_value']=='Exam')
{
    $ArrBlank=['sel_subject','AnsChildEsId'];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }

    if($RevalMode=='Reval')
    {
        $CondEmId = " and CfIsReval='1'";
    }
    select_subject("1","","","form-control input-sm",$disabled,$CondEsId,'ajax_combo3("ClgStudMarksBetaSave.php","#StudMarks","#TdSubDetails","",".body_overlay","TdSubDetails")');
}
elseif($_REQUEST['spcl_value']=='TdSubDetails')
{
    $ArrBlank=['AnsChildEsId'];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ?>
    <lable><b>Subject Details<font color='red'> *</font></b></label>
    <select name="ChildEsId" id="ChildEsId" class="form-control input-sm" onchange='ajax_combo3("ClgStudMarksBetaSave.php","#StudMarks","#StudentMarksDiv","",".body_overlay","ShowStudentList");' style="margin-top:5px;">
        <option value="">Select</option>
        <?php
        $SqlExamSubIsAns="select EsId, EsPSubId from ExamSub where EsEmId='$EmId' and CfEndOfSub='Y' and EntryStat='1' and EsPSubId='$sel_subject'";
        $ResExamSubIsAns=fexecute($SqlExamSubIsAns);
        while($GetExamSubIsAns=farray_fetch($ResExamSubIsAns))
        {
            extract($GetExamSubIsAns);
            $SingleChildEsId=GetChildEsId($EsId);
            $SingleChildEsNm=GetMasterName('ExamSub',$EsPSubId)."|".implode("|",GetHeaderName($SingleChildEsId,'','1'));
            ?><option value="<?php echo $SingleChildEsId; ?>"><?php echo $SingleChildEsNm; ?></option><?php
        } 
        ?>
    </select>
    <?php
}
elseif($_REQUEST['spcl_value']=='ShowStudentList')
{
    require("ClgStudMarksBetaTbl.php");
}
?>