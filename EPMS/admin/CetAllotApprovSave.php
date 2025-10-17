<?
session_start();
$CgId=$_SESSION['CgId'];
$login_id=$_SESSION['login_id'];
$CfFcId=$_SESSION['CfFcId'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");
extract($_POST);
?><script>$("#Entpdf").prop("disabled", true);</script><?
?><script>$("#CetAllotList").hide();</script><?
$ShowStudListFunc='ajax_combo3("CetAllotApprovSave.php","#CetAllotApprov","#TdCollege","",".body_overlay","Course1")';
if($_SESSION['CgId']!="")
{
    $sel_college=$CgId;
    $ShowStudListFunc='ajax_combo3("CetAllotApprovSave.php","#CetAllotApprov","#TdBranch","",".body_overlay","Course2")';
}

if($_REQUEST['spcl_value']=='ExamName')
{
    $ArrBlank=["sel_faculty","sel_course","sel_branch","CapRound"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("CetAllotApprovSave.php","#CetAllotApprov","#TdCourse","",".body_overlay","Faculty")','','','','1');
}
elseif($_REQUEST['spcl_value']=='Faculty')
{
    $ArrBlank=["sel_course","sel_branch","CapRound"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_course(" and CoAdmMode='3'","1","0","","form-control input-sm chosen",$disabled,$ShowStudListFunc,'','','','1');
}
elseif($_REQUEST['spcl_value']=='Course1')
{
    $ArrBlank=["sel_college","sel_branch","EmId","sel_subject","sel_workflow_type","CapRound"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    
    if(COLLEGE_MASTER_MODE=='HELATH_SCIENCE')
    {
        $condition=" where CfFcId='$sel_faculty' and CgId In (select CfCgId from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course' and SnNo='$sel_session')";
    }
    elseif(COLLEGE_MASTER_MODE=='TECHNICAL')
    {
        $condition=" where CfFcId like '%|$sel_faculty|%' and CgId In (select CfCgId from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course' and SnNo='$sel_session')";
    }
    select_college("1","","","form-control input-sm chosen",$disabled," $condition ","",'ajax_combo3("CetAllotApprovSave.php","#CetAllotApprov","#TdBranch","",".body_overlay","Course2")','1');
    ?>
		<script type="text/javascript">
            $(".chosen").chosen();
		</script>
	<?
}
elseif($_REQUEST['spcl_value']=='Course2')
{
    $ArrBlank=["sel_branch","CapRound"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("CetAllotApprovSave.php","#CetAllotApprov","#TdCap","",".body_overlay","Branch")','','1');
}
elseif($_REQUEST['spcl_value']=='Branch')
{
    $ArrBlank=["CapRound"];

    $SqlPrefCoBranch="select EntId, ParentEntId, EntCapRounds from CtEntranceExm where CfCoId='$sel_course' and CfBrId='$sel_branch' limit 1";
    $ResPrefCoBranch=fexecute($SqlPrefCoBranch);
    $GetPrefCoBranch=farray_fetch($ResPrefCoBranch);
    extract($GetPrefCoBranch);

    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    CapRounds($condition,'1',$m_bootstrap_css,"CapRound",'ajax_combo3("CetAllotApprovSave.php","#CetAllotApprov","#CetAllotList","",".body_overlay","CetAllotList")',$compl,"Cap Round",$CdType,$disabled,$EntCapRounds);
}
elseif($_REQUEST['spcl_value']=='CetAllotList')
{
    ?><script>$("#Entpdf").prop("disabled", false);</script><?
    ?><script>$("#CetAllotList").show();</script><?
    include("CetAllotApprovTbl.php");
}
elseif($_REQUEST['spcl_value']=='Save')
{
    foreach($ArrAllotId as $SingleAllotment => $AllotmentId)
    {
        $StuMobNo=$ArrStuMobNo[$SingleAllotment];
        $StuJoinStat=$ArrJoinStat[$SingleAllotment];
        $JoinStatV=$_POST['JoinStat_'.$AllotmentId];
        if($JoinStatV!='' and $JoinStatV!=$StuJoinStat)
        {
            $SqlUpdJoinStat="update CtCetAllotMaster set JoinStat='$JoinStatV' where AllotId='$AllotmentId' limit 1";
            $ResUpdJoinStat=fexecute($SqlUpdJoinStat);

            $SqlAllotDetails="select StuId, StuRollNo, StuUniqId, AllotPrefNo, AllotCapId, AllotQuotaId, AllotQChildId, AllotQSChildId from CtCetAllotMaster where AllotId='$AllotmentId' limit 1";
            $ResAllotDetails=fexecute($SqlAllotDetails);
            $GetAllotDetails=farray_fetch($ResAllotDetails);
            extract($GetAllotDetails);

            $SqlTrack="insert into `CtCetJoinTrack`(`JoinId`, `AllotId`, `StuId`, `StuRollNo`, `StuUniqId`, `JoinStat`, `AllotPrefNo`, `AllotCapId`, `AllotQuotaId`, `AllotQChildId`, `AllotQSChildId`, `EntryStat`, `EntryBy`, `EntryTime`) values ('', '$AllotmentId', '$StuId', '$StuRollNo', '$StuUniqId', '$JoinStatV', '$AllotPrefNo', '$AllotCapId', '$AllotQuotaId', '$AllotQChildId', '$AllotQSChildId', 'E', '$login_id', '$CurrentTime')";
            $ResTrack=fexecute($SqlTrack);

            //Format Of Text Message...
            $TextMessage=rawurlencode("Dear Candidate, You Joining Status Of Preference Allotment Is Successfully Updated By ARC Center. From: ". MSG_SENDER .".");
            //Format Of Email Message...
            $Subject="Merit Based Admission";
            $EmailMessage=
            "Dear Candidate,

            Greetings from ". UNIVERSITY_TITLE .".
            Your Joining Status Of Preference Allotment Is Updated By ARC Center"."

            From,
            ". EMAIL_SENDER .".";

            TEXT_MSG($StuMobNo, $TextMessage);
            //EMAIL_MSG($StuEmailId,$SenderEmail,$SenderName,$Subject,$EmailMessage,$Path,$FileName);
        }
    }
    
    ?><script>ajax_combo3("CetAllotApprovSave.php","#CetAllotApprov","#CetAllotList","",".body_overlay","CetAllotList");</script><?
    if($ResUpdJoinStat)
    {
        new_alert('fa fa-check', 'SUCCESS', 'Joining Status Details Updated Successfully...!', 'Green', 'close','','','');
        exit();
    }
    else
    {
        new_alert('fa fa-warning', 'WARNING', 'Failed To Update Joining Details...!', 'Red', 'close','','','');
        exit();
    }
}
?>
<script type="text/javascript">
    $(".chosen").chosen();
</script>