<?
$ShowPagination=1;
require_once("../shared/shared_files.php");
extract($_POST);
if(isset($_SESSION['CgId'])){ $CgId=$_SESSION['CgId']; }
if(isset($_SESSION['CfFcId'])){ $CfFcId=$_SESSION['CfFcId']; }
if(isset($_SESSION['login_id'])){ $login_id=$_SESSION['login_id']; }

?>
<script>$('#UtilitySpace').hide();</script>
<?php

$ShowStudListFunc='ajax_combo3("MessageBroadcastSave.php","#MessageBoradcast","#TdCollege","",".body_overlay","Course1")';
if($_SESSION['CgId']!="")
{
    $ShowStudListFunc='ajax_combo3("MessageBroadcastSave.php","#MessageBoradcast","#TdBranch","",".body_overlay","Course2")';
}

if($_REQUEST['spcl_value']=='MasterLevel'){

    $ArrBlank=["sel_session","ExmId","sel_faculty","sel_course","sel_college","sel_branch","EmId","BroadCastId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }

    $ArrOfShow=['TdCourse','TdCollege','TdBranch','TdExam'];
    foreach($ArrOfShow as $Element)
    {
        ?><script>$("#<?echo $Element;?>").show();</script><?
    }

    if($LevelMaster==1){
        $ArrOfHide=['TdCourse','TdCollege','TdBranch','TdExam'];
    }elseif($LevelMaster==2){
        $ArrOfHide=['TdCollege','TdBranch','TdExam'];
    }elseif($LevelMaster==3){
        $ArrOfHide=['TdExam'];
    }

    foreach($ArrOfHide as $Element)
    {
        ?><script>$("#<?echo $Element;?>").hide();</script><?
    }
}

if($_REQUEST['spcl_value']=='Session')
{
    $ArrBlank=["ExmId","sel_faculty","sel_course","sel_college","sel_branch","EmId","BroadCastId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }

    select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("MessageBroadcastSave.php","#MessageBoradcast","#TdFaculty","",".body_overlay","ExamName")');
}

if($_REQUEST['spcl_value']=='ExamName')
{
    $ArrBlank=["sel_faculty","sel_course","sel_branch","EmId","BroadCastId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    
    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("MessageBroadcastSave.php","#MessageBoradcast","#TdCourse","",".body_overlay","Faculty")');
}

if($_REQUEST['spcl_value']=='Faculty')
{
    $ArrBlank=["sel_course","sel_branch","EmId","BroadCastId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    
    select_course("","1","0","","form-control input-sm",$disabled,$ShowStudListFunc);
}

if($_REQUEST['spcl_value']=='Course1')
{
    $ArrBlank=["sel_college","sel_branch","EmId","BroadCastId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }

    if(COLLEGE_MASTER_MODE=='HELATH_SCIENCE')
    {
        $condition=" where CfFcId='$sel_faculty' and CgId In (select CfCgId from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course')";
    }
    elseif(COLLEGE_MASTER_MODE=='TECHNICAL')
    {
        $condition=" where CfFcId like '%|$sel_faculty|%' and CgId In (select CfCgId from ". TABLE_COCOLLEGES ." where CfCoId='$sel_course')";
    }
    select_college("1","","","form-control input-sm chosen",$disabled," $condition ","",'ajax_combo3("MessageBroadcastSave.php","#MessageBoradcast","#TdBranch","",".body_overlay","Course2")',"","","","1");
    ?>
		<script type="text/javascript">
            setTimeout(function(){ $('#sel_college').prepend(new Option('All College', '-11')) }, 300);
		</script>
	<?
}

if($_REQUEST['spcl_value']=='Course2')
{
    $ArrBlank=["sel_branch","EmId","BroadCastId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    
    select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("MessageBroadcastSave.php","#MessageBoradcast","#TdExam","",".body_overlay","Branch")');
}

if($_REQUEST['spcl_value']=='Branch')
{
    $ArrBlank=["EmId","BroadCastId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    
    select_exam("1","0","","form-control input-sm",$disabled,'','ajax_combo3("MessageBroadcastSave.php","#MessageBoradcast","#StudentMarksList","",".body_overlay","Exam")');
}

if($_REQUEST['spcl_value']=='Exam')
{
    $ArrBlank=["BroadCastId"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
}

if($_REQUEST['spcl_value']=='ShowInfo'){
    ?>
    <script>$('#UtilitySpace').show();</script>
    <?php
    include("MessageBroadcastTbl.php");
}

if($_REQUEST['spcl_value']=='SendMessage'){
    ?>
    <script>$('#UtilitySpace').show();</script>
    <?php
    $SqlFetchBroadCastData="select BroadCastData from BroadcastInformation where BroadCastId=$BroadCastId and EntryActive=1 and EntryStat=1 limit 1";
    $ResFetchBroadCastData=fexecute($SqlFetchBroadCastData);
    $GetFetchBroadCastData=farray_fetch($ResFetchBroadCastData);
    extract($GetFetchBroadCastData);
    $BroadCastDataArr=json_decode($BroadCastData);

    $EmailSubDraft=$BroadCastDataArr->EmailSubDraft;
    $EmailBodyDraft=$BroadCastDataArr->EmailBodyDraft;
    $SmsTextDraft=$BroadCastDataArr->SmsTextDraft;
    $EmailPdfAttach=$BroadCastDataArr->EmailPdfAttach;

    if($EmailPdfAttach!=0){
        $FileName=uuid().".pdf";
    }else{
        $EmailPdfAttach='';
        $FileName='';
    }

    $FacultyName=GetMasterName('Faculty',$sel_faculty);
    $CourseName=GetMasterName('Courses',$sel_course);
    $CollegeName=GetMasterName('Colleges',$sel_college);
    $BranchName=GetMasterName('branch',$sel_branch);
    $ExamName=GetMasterName('Exams',$EmId);
    $InternalCounter=1;
    foreach($ApprovStud as $DataIndex => $SingleStudent){

        $MobileToIntimate=$_POST['ArrOfMobileNo_'.$SingleStudent];
        $EMailNoToIntimate=$_POST['ArrOfEmailIds_'.$SingleStudent];

        $MobileToIntimate='9960663654';
        $EMailNoToIntimate="ashutoshgirase92@gmail.com";
        
        TEXT_MSG($MobileToIntimate,$SmsTextDraft);
        EMAIL_MSG($EMailNoToIntimate,$SenderEmail,$SenderName,$EmailSubDraft,$SmsTextDraft,$EmailPdfAttach,$FileName);

        $CommaVariable=",";
        if(sizeof($ApprovStud)==$InternalCounter){
            $CommaVariable="";
        }

        $BroadCastTo=json_encode(array("SnNo"=>$sel_session,"ExmId"=>$ExmId,"FacultyId"=>$sel_faculty,"FacultyName"=>$FacultyName,"CourseId"=>$sel_course,"CourseName"=>$CourseName,"CollegeId"=>$sel_college,"CollegeName"=>$CollegeName,"BranchId"=>$sel_branch,"BranchName"=>$BranchName,"ExamId"=>$EmId,"ExamName"=>$ExamName,"BroadCastId"=>$BroadCastId,"RgNo"=>$SingleStudent));
        $BroadCastTo=mysqli_real_escape_string($conn, $BroadCastTo);
        $SqlInsertLogBody=$SqlInsertLogBody." ('', '$BroadCastId', '$BroadCastTo', '$CurrentTime', '$login_id')".$CommaVariable;
        $InternalCounter++;
    }

    $SqlInsertLog="insert into BroadcastInformationLog (`LogId`, `BroadCastId`, `BroadCastTo`, `BroadCastTime`, `BroadCastBy`)  values ".$SqlInsertLogBody;
    $ResInsertLog=fexecute($SqlInsertLog);

    new_alert('fa fa-check', 'SUCCESS', 'Message Broadcasting Completed...!', 'Green', 'close');
}
?>