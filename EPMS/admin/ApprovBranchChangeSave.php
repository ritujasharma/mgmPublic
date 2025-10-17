<?php
$ShowPagination=1;
require_once("../shared/shared_files.php");
extract($_POST);

if(isset($_SESSION['CgId'])){ $CgId=$_SESSION['CgId']; }
if(isset($_SESSION['CfFcId'])){ $CfFcId=$_SESSION['CfFcId']; }
if(isset($_SESSION['login_id'])){ $login_id=$_SESSION['login_id']; }

if($_REQUEST['spcl_value']=='ExamName')
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["sel_faculty","ApproveStat"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("ApprovBranchChangeSave.php","#ApprovBranchChange","#TdApprov","",".body_overlay","Faculty")');
}

if($_REQUEST['spcl_value']=='Faculty')
{
    ?><script>$(".abc").hide();</script><?
    $ArrBlank=["ApproveStat"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    SelectCodes("","1","form-control input-sm","ApproveStat",'ajax_combo3("ApprovBranchChangeSave.php","#ApprovBranchChange","#StudentList","",".body_overlay","ShowStudList");','',"Approve Status","StudAppr");
}

if($_REQUEST['spcl_value']=='ShowStudList')
{
    ?><script>$(".abc").show();</script><?
    include("ApprovBranchChangeTbl.php");
}

if($_REQUEST['spcl_value']=='ApprovProfile' or $_REQUEST['spcl_value']=='RejectProfile')
{
    $UsrRoleId=$_SESSION['UsrRoleId'];
    $UsrRoleAutoId=get_val("select id from RoleMaster where role_id='$UsrRoleId' and role_type='LOGIN' limit 1","id");

    $SqlWrkFlwProcess="select WrkFlwPId, WrkFlwOrder, WrkFlwStatus, WrkFlwRole from CtWrkFlwProcess where WrkFlwId='7'";
    $ResWrkFlwProcess=fexecute($SqlWrkFlwProcess);
    while($GetWrkFlwProcess=farray_fetch($ResWrkFlwProcess))
    {
        extract($GetWrkFlwProcess);
        $ArrOfWrkFlwPId[]=$WrkFlwPId;
        $ArrOfWrkFlwOrder[]=$WrkFlwOrder;
        $ArrOfWrkFlwStatus[]=$WrkFlwStatus;
        $ArrOfWrkFlwRole[]=$WrkFlwRole;
    }

    if($_REQUEST['spcl_value']=='ApprovProfile')
    {
        $ArrOfVariousParameter=explode('_',$_REQUEST['del_id']);
        $BranchChangeRequestId=$ArrOfVariousParameter[0];
        if(in_array($UsrRoleAutoId,$ArrOfWrkFlwRole))
        {
            $IndexOfWrkFlwRole=array_search($UsrRoleAutoId,$ArrOfWrkFlwRole);
            $CurrentWrkFlwPId=$ArrOfWrkFlwPId[$IndexOfWrkFlwRole];
            $CurrentWrkFlwOrdr=$ArrOfWrkFlwOrder[$IndexOfWrkFlwRole];
            $CurrentWrkFlwStat=$ArrOfWrkFlwStatus[$IndexOfWrkFlwRole];
            if($CurrentWrkFlwStat!='E')
            {
                $LookForNextWrkFlwOrdr=$CurrentWrkFlwOrdr+1;
                $IndexOfNextWrkFlwOrdr=array_search($LookForNextWrkFlwOrdr,$ArrOfWrkFlwOrder);
                $NextWrkFlwPId=$ArrOfWrkFlwPId[$IndexOfNextWrkFlwOrdr];
            }
            else 
            {
                $ArrOfAppliedForMaster=explode("|",$ArrOfVariousParameter[3]);
                $ArrOfCurrentForMaster=explode("|",$ArrOfVariousParameter[4]);
                $AppliedBranchId=$ArrOfAppliedForMaster[3];
                $CurrentBranchId=$ArrOfCurrentForMaster[3];

                $UpdateIcrRegnForms="update icrregnforms set Batch=Branch where FormNo='$ArrOfVariousParameter[2]' and RgNo='$ArrOfVariousParameter[1]' limit 1";
                $ResultIcrRegnForms=fexecute($UpdateIcrRegnForms);

                $AppliedBranchCd=get_val("select branch_code from branch where CfBrId='$AppliedBranchId' limit 1","branch_code");

                $SqlCurrentExamMaster="select EmId, EmSrNo from Exams where CfBrId='$CurrentBranchId' and EntryStat='1'";
                $ResCurrentExamMaster=fexecute($SqlCurrentExamMaster);
                while($GetCurrentExamMaster=farray_fetch($ResCurrentExamMaster))
                {
                    extract($GetCurrentExamMaster);
                    $ArrOfCurrentEmId[]=$EmId;
                    $ArrOfCurrentEmSrNo[]=$EmSrNo;
                }

                $SqlCurrentExamMaster="select EmId, EmSrNo from Exams where CfBrId='$AppliedBranchId' and EntryStat='1'";
                $ResCurrentExamMaster=fexecute($SqlCurrentExamMaster);
                while($GetCurrentExamMaster=farray_fetch($ResCurrentExamMaster))
                {
                    extract($GetCurrentExamMaster);
                    $ArrOfAppledEmId[]=$EmId;
                    $ArrOfAppledEmSrNo[]=$EmSrNo;
                }

                foreach($ArrOfCurrentEmId as $SingleCurrentIndex => $SingleCurrentEmId)
                {
                    $CurrentEmSrNo=$ArrOfCurrentEmSrNo[$SingleCurrentIndex];
                    $IndexOfAppliedEmSrNo=array_search($CurrentEmSrNo,$ArrOfAppledEmSrNo);
                    $AppliedEmId=$ArrOfAppledEmId[$IndexOfAppliedEmSrNo];

                    $UpdateAdmsnForm="update CtAdmsnForm set NewCfBrId='$AppliedBranchId', NewEmId='$AppliedEmId' where FormNo='$ArrOfVariousParameter[2]' and RgNo='$ArrOfVariousParameter[1]' and EmId='$SingleCurrentEmId' and PassFailStat='1'";
                    $ResultAdmsnForm=fexecute($UpdateAdmsnForm);

                    $UpdateExamForm="update ExamForms set EfStrIdNew='$AppliedBranchId', EfEmIdNew='$AppliedEmId' where EfFormNo='$ArrOfVariousParameter[2]' and EfRgId='$ArrOfVariousParameter[1]'  and EfEmId='$SingleCurrentEmId' and EfResult='P'";
                    $ResultExamForm=fexecute($UpdateExamForm);

                    $UpdateIcrRegnForms="update icrregnforms set Branch='$AppliedBranchCd', EmId='$AppliedEmId' where FormNo='$ArrOfVariousParameter[2]' and RgNo='$ArrOfVariousParameter[1]' and EmId='$SingleCurrentEmId' limit 1";
                    $ResultIcrRegnForms=fexecute($UpdateIcrRegnForms);
                }

                $NextWrkFlwPId='E';
            }
        }
        
        $ChkAlredayApprovSamePrn=get_val("select BcReqId from BranchChngRequest where BcReqRgNo='' and BcReqCrntMaster like '|$sel_faculty|$sel_course|%' and (EntryStat>'$CurrentWrkFlwPId' or EntryStat='A') limit 1","");

        $Cond="EntryStat='$NextWrkFlwPId'";
    }
    elseif($_REQUEST['spcl_value']=='RejectProfile')
    {
        $BranchChangeRequestId=$_REQUEST['del_id'];
        $Cond="BcReqReject='Y'";
    }

    
    $SqlUpdateApprovalFlag="update BranchChngRequest set $Cond where BcReqId='$BranchChangeRequestId' limit 1";
    $ResUpdateApprovalFlag=fexecute($SqlUpdateApprovalFlag);
    ?><script>ajax_combo3("ApprovBranchChangeSave.php","#ApprovBranchChange","#StudentList","",".body_overlay","ShowStudList");</script><?

    if($ResUpdateApprovalFlag)
    {
        new_alert('fa fa-success', 'SUCCESS', 'Branch Change Request Approved Successfully...!', 'Green', 'close','','',''); 
        exit(); 
    }
    else
    {
        new_alert('fa fa-warning', 'WARNING', 'Branch Change Approval Failed Due To Some Technical Reasons...!', 'Red', 'close','','',''); 
        exit(); 
    }
}
?>