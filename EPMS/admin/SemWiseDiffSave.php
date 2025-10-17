<?session_start();
$CgId=$_SESSION['CgId'];
$CfFcId=$_SESSION['CfFcId'];
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");
extract($_POST);

if($_REQUEST['spcl_value']=='Session')
{
    ?><script>//$(".abc").hide();</script><?
    $ArrBlank=["ExmId","sel_faculty","sel_course","sel_branch","EmId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("SemWiseDiffSave.php","#MyForm","#TdFaculty","",".body_overlay","ExamName")');
    exit();
}
elseif($_REQUEST['spcl_value']=='ExamName')
{
    ?><script>//$(".abc").hide();</script><?
    $ArrBlank=["sel_faculty","sel_course","sel_branch","EmId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("SemWiseDiffSave.php","#MyForm","#TdCourse","",".body_overlay","Faculty")');
}

elseif($_REQUEST['spcl_value']=='Faculty')
{
    ?><script>//$(".abc").hide();</script><?
    $ArrBlank=["sel_course","sel_branch","EmId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("SemWiseDiffSave.php","#MyForm","#TdBranch","",".body_overlay","Course")');
}

elseif($_REQUEST['spcl_value']=='Course')
{
    ?><script>//$(".abc").hide();</script><?
    $ArrBlank=["sel_branch","EmId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("SemWiseDiffSave.php","#MyForm","#TdExam","",".body_overlay","Branch")');
}

elseif($_REQUEST['spcl_value']=='Branch')
{
   /*  ?><script>$(".abc").hide();</script><?
    $ArrBlank=["EmId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    } */

    $SqlExam="select EmName, EmId from " . TABLE_EXAMS . " where CfBrId='$sel_branch' $CouCondi  and EntryStat='1' $condition";?>
    <label>Exam</label>
    <select name="Exam[]" id="Exam" class="form-control input-sm" multiple="multiple" required="">
        <?
        $ResExam=fexecute($SqlExam);
        while($GetExam=farray_fetch($ResExam))
        {
            //extract($GetHeadTyp);
            $aa1 = $GetExam['EmId'];
            $aa2 = $GetExam['EmName'];
            ?><option <? if(in_array($aa1,$CdId)){?> selected <?}?> value="<?=$aa1;?>"><?=$aa2;?></option><?
        }
    //select_exam("1","0","","form-control input-sm",$disabled,'','ajax_combo3("SemWiseDiffSave.php","#MyForm","#ShowList","",".body_overlay","ShowList")');
}
elseif($_REQUEST['spcl_value']=='ShowList')
{
    $Lenth=sizeof($Exam);
    if($Lenth!='2')
    {
        new_alert('fa fa-success', 'warning', 'Please Select Any Two Semester...!', 'red', 'close','','','','');
        //exit();
        
    }
    else {
        include("SemWiseDiffTbl.php");
    }
   
}


?>