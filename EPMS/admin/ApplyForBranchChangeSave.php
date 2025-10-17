<?
require_once("../shared/shared_files.php");
extract($_POST);

if(isset($_SESSION['CgId'])){ $CgId=$_SESSION['CgId']; }
if(isset($_SESSION['CfFcId'])){ $CfFcId=$_SESSION['CfFcId']; }
if(isset($_SESSION['login_id'])){ $login_id=$_SESSION['login_id']; }

if($_REQUEST['spcl_value']=='ExamName')
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["sel_faculty","sel_course","sel_branch","ToBrId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("ApplyForBranchChangeSave.php","#ApplyForBranchChange","#TdCourse","",".body_overlay","Faculty")');
}

if($_REQUEST['spcl_value']=='Faculty')
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["sel_course","sel_branch","ToBrId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("ApplyForBranchChangeSave.php","#ApplyForBranchChange","#TdBranch","",".body_overlay","Course2")');
}

if($_REQUEST['spcl_value']=='Course2')
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["sel_branch","ToBrId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("ApplyForBranchChangeSave.php","#ApplyForBranchChange","#SaveMsg","",".body_overlay","SearchPrnTextBox")','Apply To Branch - Pattern','','','');
}

if($_REQUEST['spcl_value']=='SearchPrnTextBox')
{
    ?><script>$(".abc").hide();</script><?
    ?><script>$('#LookForPRN').prop('readonly',false);</script><?
    ?><script>$('#btn_save').attr('disabled',false);</script><?
    ?><script>$('#LookForPRN').val('');</script><?
}

if($_REQUEST['spcl_value']=='ShowData' and $LookForPRN!='')
{
    ?><script>$(".abc").show();</script><?
    include("ApplyForBranchChangeTbl.php");
}

if($_REQUEST['spcl_value']=='ApplyForBranchChange')
{
    $ChkDuplicateRequest=get_val("select BcReqId from BranchChngRequest where BcReqStuId='$BcReqStuId' and BcReqFormNo='$BcReqFormNo' and BcReqRgNo='$LookForPRN' and BcReqCrntMaster='$BcReqCrntMaster' and BcReqStat='1' and BcReqReject='N' limit 1","BcReqId"); // and BcReqApldMaster='$BcReqApldMaster'
    if($ChkDuplicateRequest=='')
    {
        $SqlAdmsnForm="select EmId from CtAdmsnForm where FormNo='$BcReqFormNo' and RgNo='$LookForPRN' order by AfId";
        $ResAdmsnForm=fexecute($SqlAdmsnForm);
        while($GetAdmsnForm=farray_fetch($ResAdmsnForm))
        {
            extract($GetAdmsnForm);
            $ArrOfCurrentEmId[]=$EmId;

            $EmSrNo=get_val("select EmSrNo from Exams where EmId='$EmId' and EntryStat='1' limit 1","EmSrNo");
            $ArrOfAppliedEmId[]=get_val("select EmId from Exams where CfBrId='$sel_branch' and EmSrNo='$EmSrNo' and EntryStat='1' limit 1","EmId");
        }

        $PipeCurrentEmId="|".implode("|",$ArrOfCurrentEmId)."|";
        $PipeAppliedEmId="|".implode("|",$ArrOfAppliedEmId)."|";

        $EntryStat=get_val("select WrkFlwPId from CtWrkFlwProcess where WrkFlwId='7' and WrkFlwOrder='2' limit 1","WrkFlwPId");
        $SqlInsertBrChngReq="INSERT INTO `BranchChngRequest`(`BcReqId`, `BcReqSnNo`, `BcReqFormNo`, `BcReqRgNo`, `BcReqStuId`, `BcReqCrntMaster`, `BcReqApldMaster`, `BcReqStat`, `EntryStat`, `EntryBy`, `EntryTime`, `BcReqCrntEmId`, `BcReqApldEmId`) VALUES ('', '$sel_session', '$BcReqFormNo', '$BcReqRgNo', '$BcReqStuId', '$BcReqCrntMaster', '$BcReqApldMaster', '1', '$EntryStat', '$login_id', '$CurrentTime', '$PipeCurrentEmId', '$PipeAppliedEmId')";
        $ResInsertBrChngReq=fexecute($SqlInsertBrChngReq);
    }
    

    $ArrOfFlush=['sel_session','sel_faculty','sel_course','sel_branch','LookForPRN','BcReqCrntMaster','BcReqApldMaster','BcReqFormNo','BcReqStuId','BcReqRgNo'];
    foreach($ArrOfFlush as $SingleFlush)
    {
        ?><script>$("#<?echo $SingleFlush;?>").val("");</script><?
        ?><script>$("#<?echo $SingleFlush;?>").prop('readonly',false);</script><?
        ?><script>$("#<?echo $SingleFlush;?>").attr('disabled',false);</script><?
    }

    ?><script>$(".abc").hide('');</script><?

    if($ResInsertBrChngReq)
    {
        new_alert('fa fa-success', 'SUCCESS', 'Branch Change Request Submitted Successfully...!', 'Green', 'close','','',''); 
        exit(); 
    }
    elseif($ChkDuplicateRequest!='')
    {
        new_alert('fa fa-warning', 'warning', 'Candidate Already Applied For Branch Change...!', 'Red', 'close','','',''); 
        exit(); 
    }
    else
    {
        new_alert('fa fa-warning', 'WARNING', 'Branch Change Request Failed Due To Some Technical Reasons...!', 'Red', 'close','','',''); 
        exit(); 
    }
}
?>