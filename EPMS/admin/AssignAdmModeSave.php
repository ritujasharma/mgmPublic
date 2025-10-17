<?
session_start();
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");
extract($_POST);
$del_id=$_REQUEST['del_id'];
?><script>//$("#PrintPdf1").prop("disabled", true);</script><?
if($_REQUEST['spcl_value']=='Session')
{
    ?><script>$("#PrintPdf1").prop("disabled", true);</script><?
    $ArrBlank=["AdmModeType","AdmModeLevel","AdmModeId","sel_faculty","sel_course","sel_branch","AdmEmSrNo"];
    foreach($ArrBlank as $Element)
    {
        ?><script>//$("#<?echo $Element;?>").val("");</script><?
    }
    ?><script>ajax_combo3("AssignAdmModeSave.php","#AssignAdmMode","#ShowTbl","",".body_overlay","ShowTbl");</script><?
}
elseif($_REQUEST['spcl_value']=='FlushTextBoxes1')
{
    ?><script>$("#PrintPdf1").prop("disabled", true);</script><?
    $ArrBlank=["AdmModeLevel","AdmModeId","sel_faculty","sel_course","sel_branch","AdmEmSrNo"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ?><script>ajax_combo3("AssignAdmModeSave.php","#AssignAdmMode","#ShowTbl","",".body_overlay","ShowTbl");</script><?
}
elseif($_REQUEST['spcl_value']=='ShowAdmModeTyp')
{
    ?><script>$("#PrintPdf1").prop("disabled", true);</script><?
    $ArrBlank=["AdmModeId","sel_faculty","sel_course","sel_branch","AdmEmSrNo"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    SelectAdmModeType(" and AdmModeLevel='$AdmModeLevel' and AdmModeType='$AdmModeType' and AdmModeId in (SELECT CShAdmModeId FROM `CoSchedules` where CShSnNo='$sel_session' and CShStatus>='1') ",'1',"form-control input-sm",'AdmModeId','ajax_combo3("AssignAdmModeSave.php","#AssignAdmMode","#Res","",".body_overlay","FlushVar2")','1',"Admission Mode Child");
    ?><script>ajax_combo3("AssignAdmModeSave.php","#AssignAdmMode","#ShowTbl","",".body_overlay","ShowTbl");</script><?
}
elseif($_REQUEST['spcl_value']=='FlushVar2')
{
    ?><script>$("#PrintPdf1").prop("disabled", true);</script><?
    if($AdmModeId!=''){
    ?><script>$("#PrintPdf1").prop("disabled", false);</script><? }
    $ArrBlank=["sel_faculty","sel_course","sel_branch","AdmEmSrNo"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ?><script>ajax_combo3("AssignAdmModeSave.php","#AssignAdmMode","#ShowTbl","",".body_overlay","ShowTbl");</script><?
}
elseif($_REQUEST['spcl_value']=='Faculty')
{
    $ArrBlank=["sel_course","sel_branch","AdmEmSrNo"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ?><script>ajax_combo3("AssignAdmModeSave.php","#AssignAdmMode","#ShowTbl","",".body_overlay","ShowTbl");</script><?
    select_course(" and CfLevelId='$AdmModeLevel' and CoAdmMode like '%|$AdmModeType|%' ","1","0","","form-control input-sm",$disabled,'ajax_combo3("AssignAdmModeSave.php","#AssignAdmMode","#TdBranch","",".body_overlay","Course")',"","","","1");
}
elseif($_REQUEST['spcl_value']=='Course')
{
    $ArrBlank=["sel_branch","AdmEmSrNo"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ?><script>ajax_combo3("AssignAdmModeSave.php","#AssignAdmMode","#ShowTbl","",".body_overlay","ShowTbl");</script><?
    select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("AssignAdmModeSave.php","#AssignAdmMode","#TdExam","",".body_overlay","Branch")',"","1");
}
elseif($_REQUEST['spcl_value']=='Branch')
{
    $ArrBlank=["AdmEmSrNo"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_exam('1','1',$size,'form-control input-sm',$disabled," and CfBrId='$sel_branch' ",'ajax_combo3("AssignAdmModeSave.php","#AssignAdmMode","#Res","",".body_overlay","CheckSrnNo")','Exam','AdmEmSrNo',$IsLabel,'1',$multicheckbox,'EmSrNo');
   ?><script> ajax_combo3("AssignAdmModeSave.php","#AssignAdmMode","#ShowTbl","",".body_overlay","ShowTbl");   </script><?
}
elseif($_REQUEST['spcl_value']=='CheckSrnNo')
{
    $MaxEmSrno=get_val("SELECT EmSrNo FROM `Exams` WHERE `CfBrId` ='$sel_branch' order by EmSrNo desc limit 1","EmSrNo");
    if($AdmEmSrNo >$MaxEmSrno)
    {
        new_alert('fa fa-warning', 'WARNING', 'Exam Serial Number Must Be Less Than Or Equal To '.$MaxEmSrno.' ...!', 'Red', 'close','','','','AdmEmSrNo','AdmEmSrNo');
        ?><script>ajax_combo3("AssignAdmModeSave.php","#AssignAdmMode","#ShowTbl","",".body_overlay","ShowTbl")</script><? exit();
    }
    ?><script>ajax_combo3("AssignAdmModeSave.php","#AssignAdmMode","#ShowTbl","",".body_overlay","ShowTbl")</script><?
}
elseif($_REQUEST['spcl_value']=='ShowTbl' and !empty($AdmEmSrNo))
{
   include 'AssignAdmModeTbl.php';
}
elseif($_REQUEST['spcl_value']=='AssignClg')
{
    $ArrBlank=["AdmModeType","AdmModeLevel","AdmModeId","sel_faculty","sel_course","sel_branch","AdmEmSrNo"];
    foreach($ArrBlank as $Element)
    {
       if(empty($$Element))
       {
            ?><script>ajax_combo3("AssignAdmModeSave.php","#AssignAdmMode","#ShowTbl","",".body_overlay","ShowTbl")</script><?
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All The Fields...!', 'Red', 'close','','','','',$Element); exit();
       }
    }
    
    if($mode=='fresh' and empty($ActionChk))
    {
        new_alert('fa fa-warning', 'WARNING', 'Please Select Atleast One College...!', 'Red', 'close','','','','',$Element); exit();
    }

    foreach($ActionChk as $CgIdKey => $CgId)
    {
        $Intake=$PrefAdmIntake[$CgId];
        $TotalIntake=$ArrCgIntake[$CgId];
        if(empty($Intake))
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Enter Intake For Selected College ...!', 'Red', 'close','','','','',$Element); exit();
        }
        elseif($TotalIntake < $Intake)
        {
            new_alert('fa fa-warning', 'WARNING', 'Intake Should Not Be Greater Than Total Intake ...!', 'Red', 'close','','','','',$Element); exit();
        }
    }
    $GetSnSrNo=GetSnSrNo($sel_session);
    foreach($ArrCgId as  $McgKey=>$MCgId)
    {
        $ChkLog=get_val("SELECT StudPreStudId FROM `PreAdmStudPref` where StudPrefSnNo='$sel_session' and StudPrefAdmMode='$AdmModeType' and StudPrefAdmModeId='$AdmModeId' and StudPrefCoId='$sel_course' and StudPrefBrId='$sel_branch' and StudPrefCgId='$MCgId' and StudPrefStat='1' and EntryStat='E' limit 1 ","StudPreStudId");
        if(empty($ChkLog))
        {
            $SqlUpdate="update AdmModePref set PrefAdmStat='0' where PrefSnNo='$sel_session' and PrefAdmMode='$AdmModeType' and PrefAdmModeId='$AdmModeId' and PrefAdmBrId='$sel_branch'  and PrefAdmCoId='$sel_course' and PrefAdmEmSrNo='$AdmEmSrNo' and PrefAdmStat='1' and PrefAdmCgId='$MCgId'" ; echo "<br>";
            $ResUnset=fexecute($SqlUpdate);
            if(in_array($MCgId,$ActionChk) and empty($ChkLog))
            {
                $Intake=$PrefAdmIntake[$MCgId];
                
                $SqlInsert="INSERT INTO `AdmModePref`(`PrefSnNo`, `PrefSnSrNo`, `PrefAdmMode`, `PrefAdmModeId`, `PrefAdmFacId`, `PrefAdmCoId`, `PrefAdmBrId`, `PrefAdmEmSrNo`, `PrefAdmCgId`, `PrefAdmIntake`, `PrefAdmStat`, `EntryStat`, `EntryBy`, `EntryTime`) VALUES ('$sel_session','$GetSnSrNo','$AdmModeType','$AdmModeId','$sel_faculty','$sel_course','$sel_branch','$AdmEmSrNo','$MCgId','$Intake','1','E','$login_id','$TimeStamp')";
                $ResInsert=fexecute($SqlInsert);
            }
        }
    }
    ?><script>ajax_combo3("AssignAdmModeSave.php","#AssignAdmMode","#ShowTbl","",".body_overlay","ShowTbl")</script><?
    if($ResUnset and $ResInsert)
    {
        new_alert('fa fa-check', 'Success', 'Admission Mode Assignment Done Successfully...!', 'Green', 'close','','','','',''); exit(); 
    }
    elseif(!$ResUnset and $ResInsert)
    {
        new_alert('fa fa-check', 'Success', 'Admission Mode Assignment Done Successfully...!', 'Green', 'close','','','','',''); exit(); 
    }
    elseif($ResUnset and !$ResInsert)
    {
        new_alert('fa fa-check', 'Success', 'Admission Mode Assignment Removed Successfully...!', 'Red', 'close','','','','',''); exit(); 
    }
    else {
        new_alert('fa fa-warning', 'WARNING', 'Something Went Wrong Please Try Again...!', 'Red', 'close','','','','',''); exit(); 
    }

}
?>
