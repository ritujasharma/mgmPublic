<?php
session_start();
$CgId=$_SESSION['CgId'];
$CfFcId=$_SESSION['CfFcId'];
$login_id=$_SESSION['login_id'];
$RoleAutoId=$_SESSION['RoleAutoId'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");
extract($_POST);

if($_REQUEST['spcl_value']=='FetchData' and $sel_session!='')
{
    include("ApproveRepeatYearTbl.php");
}
elseif($_REQUEST['spcl_value']=='ApproveCandidate')
{
    $ArrJsonToPass=json_decode(base64_decode($_REQUEST['del_id']));

    foreach($ArrJsonToPass as $IndexName => $SingleData){
        $$IndexName=$SingleData;
    }
    
    $ArrOfRepeatEmId=explode("|",$RepeatEmId);

    if($UpdateStatus=='A'){
        $SqlHigherEmSrNo="select max(EmSrNo) as HighEmSrNo from Exams where EmId IN ( '" . implode($ArrOfRepeatEmId, "', '") . "' ) and EntryStat=1";
        $ResHigherEmSrNo=fexecute($SqlHigherEmSrNo);
        $GetHigherEmSrNo=farray_fetch($ResHigherEmSrNo);
        extract($GetHigherEmSrNo);
        
        $SqlAllHighEmId="select EmId as HighEmId, EmName as HighEmName from Exams where EmSrNo>$HighEmSrNo and CfBrId IN (select CfBrId from Exams where EmId=$ArrOfRepeatEmId[0]) and EntryStat=1";
        $ResAllHighEmId=fexecute($SqlAllHighEmId);
        $GetAllHighEmId=farray_fetch($ResAllHighEmId);
        extract($GetAllHighEmId);
        $ArrOfHighEmId[]=$HighEmId;
        $ArrOfHighEmName[$HighEmId]=$HighEmName;
        
        $SqlStuWrkFlow="select ElgId as HighEmElgId, EmId as HighElgEmId from CtStuWrkFlwElgMaster where RgNo='$StuPRN' and EmId IN ( '" . implode($ArrOfHighEmId, "', '") . "' ) and ElgStat=1 limit 1";
        $ResStuWrkFlow=fexecute($SqlStuWrkFlow);
        $GetStuWrkFlow=farray_fetch($ResStuWrkFlow);
        extract($GetStuWrkFlow);
        if($HighEmElgId>0){
            new_alert('fa fa-warning', 'WARNING', "Unable to approve candidate. Selected candidate found for $ArrOfHighEmName[$HighElgEmId] Semester / Year higher exam...!", 'Red', 'close');
            die();
        }
        
        $SqlFlushAdmsnForm="update CtAdmsnForm set RgNo=concat('-',RgNo), FormNo=concat('-',FormNo), EmId=concat('-',EmId), CfCoId=concat('-',CfCoId), CfBrId=concat('-',CfBrId), CgId=concat('-',CgId) where EmId IN ( '" . implode($ArrOfRepeatEmId, "', '") . "' ) and RgNo='$StuPRN'";
        $ResFlushAdmsnForm=fexecute($SqlFlushAdmsnForm);
    
        $SqlExamForms="update ExamForms set EfRgId=concat('-',EfRgId), EfStrId=concat('-',EfStrId), EfEmId=concat('-',EfEmId), EfRollNo=concat('-',EfRollNo) where EfEmId IN ( '" . implode($ArrOfRepeatEmId, "', '") . "' ) and EfRgId='$StuPRN'";
        $ResExamForms=fexecute($SqlExamForms);
    
        $SqlFlushElgData="update CtStuWrkFlwElgMaster set RgNo=concat('-',RgNo), EmId=concat('-',EmId), CgId=concat('-',CgId), WrkFlwId=concat('-',WrkFlwId), AfId=concat('-',AfId), FormStat=0 where EmId IN ( '" . implode($ArrOfRepeatEmId, "', '") . "' ) and RgNo='$StuPRN'";
        $ResFlushElgData=fexecute($SqlFlushElgData);
        
        $SqlFlushMarks="update CtStuMarksMaster set RgNo=concat('-',RgNo), EmId=concat('-',EmId), CgId=concat('-',CgId), EsId=concat('-',EsId), ChildEsId=concat('-',ChildEsId), AfId=concat('-',AfId), EfId=concat('-',EfId) where EmId IN ( '" . implode($ArrOfRepeatEmId, "', '") . "' ) and RgNo='$StuPRN'";
        $ResFlushMarks=fexecute($SqlFlushMarks);
    
        $SqlIcrForms="update icrregnforms set CfAdmForm=0 where RgNo='$StuPRN' and EmId IN ( '" . implode($ArrOfRepeatEmId, "', '") . "' ) limit 1";
        $ResIcrForms=fexecute($SqlIcrForms);
    }

    $SqlUpdateStatus="update CorrectionRequest set ApproveStat='$UpdateStatus', ApproveTime='$TimeStamp', ApproveBy='$login_id' where ReqId=$RecordId and StuPRN='$StuPRN' and ApproveStat='$CurrentStatus' limit 1";
    $ResUpdateStatus=fexecute($SqlUpdateStatus);
    ?><script>ajax_combo3("ApproveRepeatYearSave.php","#RepeatYearFormApprov","#StudentList","",".body_overlay","FetchData");</script><?php
    if($ResUpdateStatus)
	{
		new_alert('fa fa-success', 'Success', 'Application Approved Successfully...!', 'Green', 'close','','','','');
		exit();
	}
	else
    {
        new_alert('fa fa-warning', 'WARNING', 'Failed To Approve Application...!', 'Red', 'close');
        die();
    }
}
?>