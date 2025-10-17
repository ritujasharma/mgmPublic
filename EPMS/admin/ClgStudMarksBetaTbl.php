<?php
if(isset($_SESSION['CgId'])){ $CgId=$_SESSION['CgId']; $sel_college=$CgId; }
if(isset($_SESSION['CfFcId'])){ $CfFcId=$_SESSION['CfFcId']; }
if(isset($_SESSION['UsrRoleId'])){ $check_login=$_SESSION['UsrRoleId']; }
$login_id=$_SESSION['login_id'];

extract($_POST);

$ShowPagination=1;
require_once("../shared/shared_files.php");

$RevalMode=$_POST['RevalMode'];
$SnSrNo=GetSnSrNo($sel_session);
$ExmSrNo=GetExmSrNo($ExmId);

$ExplodeAnsChildEsId=array_filter(explode("|",$ChildEsId));
$EndOfSeq=$ExplodeAnsChildEsId[sizeof($ExplodeAnsChildEsId)];

$SqlExamSub="select EsPassMarks, EsMaxMarks from ExamSub where EsId='$EndOfSeq' limit 1";
$ResExamSub=fexecute($SqlExamSub);
$DataExamSub=farray_fetch($ResExamSub);
extract($DataExamSub);

//code for approval status or marks entry status for revaluation mode
if($RevalMode=='Reval' and $_SESSION['CgId']=='')
{
    $UsrRoleId=$_SESSION['UsrRoleId'];
    $UsrRoleAutoId=get_val("select id from RoleMaster where role_id='$UsrRoleId' and role_type='LOGIN' limit 1","id");

    $SqlWrkFlwMaster="select WrkFlwPId, WrkFlwOrder from CtWrkFlwProcess where WrkFlwId='6' and WrkFlwRole='$UsrRoleAutoId'";
    $ResWrkFlwMaster=fexecute($SqlWrkFlwMaster);
    while($GetWrkFlwMaster=farray_fetch($ResWrkFlwMaster))
    {
        extract($GetWrkFlwMaster);
        $GetOrderOfThisRole=$WrkFlwOrder;
        $GetWrkFlwPId=$WrkFlwPId;
    }
}

//Code to fetch marks entry user if marks are entered by specific user
if(ASGN_COLG_MARK_ENTRY_USER=='1' and $_SESSION['CgId']!="" and $RevalMode!='Reval')
{
    $ChkMeChildEsId=get_val("select MeChildEsId from MarksEntryUser where MeExmId='$ExmId' and MeEmId='$EmId' and MeCgId='$CgId' and MeLoginId='$login_id' and MeChildEsId='$ChildEsId' and MeStat='1' limit 1","MeChildEsId");
    if($ChildEsId!=$ChkMeChildEsId)
    {
        echo "<font color='red'><center>Dear User, You Are Not An Authorized Person To Do The Marks Entry For Selected Combination...!</center></font>";
        ?><script>
            $("#btn_print").prop("disabled",true);
            $("#btn_print_blnk").prop("disabled",true);
            $("#btn_save").prop("disabled",true);
            $("#MarkExcel").prop("disabled",true);
            //$("#btn_prcprint").prop("disabled",true);
        </script><?
        die();
    }
}

if ($CentId!="")  // for muhs
{
    $CgId=$CentId;
    $RoleId=get_val("select RoleId from CtAssignRole where TeId='$TId' and Centre_type='PR' and AcptStat='Y' and Batch='1' and SnNo='$sel_session' and ExmId='$ExmId' and FcId='$sel_faculty' and EmId='$EmId' and EsId='$sel_subject' order by id DESC limit 1","RoleId");
}

//Batch Wise Marks Entry For External Practical...
$BatchCondition="";
$CenterCondition="and a.CgId='$CgId'";    //College Wise Students... (If Other Than External Practical)
$CheckPartType=$PEsThPr=get_val("select EsThPr from ExamSub where EsId='$SelPart' limit 1","EsThPr");
$HEsThPr=get_val("select EsThPr from ExamSub where EsId='$SelHead' limit 1","EsThPr");
if($PEsThPr=="EX" and ($HEsThPr=="PR" or $HEsThPr=="OR") and MARK_ENTRY_BATCH_MODE=="True")
{
    if(PARAM_CONFIG_MODE=='MGM' and $_SESSION['CgId']!='')
    {
        $HideStudentName='True';
    }

    if ($TId!='' and $RoleId=='R10') 
    {
        $SqlBatchMaster="SELECT Batch FROM `CtScheduleBatch` WHERE SnNo='$sel_session' and FcId='$sel_faculty' and CoId='$sel_course' and EmId='$EmId'  and EsId='$sel_subject' and CentreId='$CgId' and TId='$TId' and ExmId='$ExmId' and EntryStat='1' and Date='$CurrentDate' "; 
       // for assigned batch for that teacher
        $ResBatchMaster=fexecute($SqlBatchMaster);unset($ArrBatch);
        while($DataBatchMaster=farray_fetch($ResBatchMaster))
        {
            extract($DataBatchMaster);
            $ArrBatch[]=$Batch;
            $Batch_name=$Batch;
            ?><input type="hidden" name="PrintBatch[]" value="<? echo $Batch;?>"><?
        }
        
    }
    else
    {
        $SqlBatchMaster="select Batch_name from BatchMaster where From_date='$CurrentDate' and SnNo='$sel_session' and ExmId='$ExmId' and FacId='$sel_faculty' and CoId='$sel_course' and BrId='$sel_branch' and EmId='$EmId' and EsId='$sel_subject' and Centre_id='$CgId'";
        $ResBatchMaster=fexecute($SqlBatchMaster);unset($ArrBatch);
        while($DataBatchMaster=farray_fetch($ResBatchMaster))
        {
            extract($DataBatchMaster);
            $ArrBatch[]=$Batch_name;
        }
    }
    if (!empty($ArrBatch)) 
    {
        $SqlCtAssignBatch="select Studid from CtAssignBatch where SnNo='$sel_session' and ExmId='$ExmId' and FcId='$sel_faculty' and CoId='$sel_course' and BrId='$sel_branch' and EmId='$EmId' and EsId='$sel_subject' and CentreId='$CgId' and Batch in ( '" . implode($ArrBatch, "', '") . "' )";
        $ResCtAssignBatch=fexecute($SqlCtAssignBatch);
    }
    unset($ArrBatchRgNo);
    while($DataCtAssignBatch=farray_fetch($ResCtAssignBatch))
    {
        extract($DataCtAssignBatch);
        $ArrBatchRgNo[]=$Studid;
    }
    
    $BatchCondition=" and a.RgNo in ( '" . implode($ArrBatchRgNo, "', '") . "' )"; // don't comment batchcondtition.
}
if ($check_login=="R99") 
{
    $BatchCondition="";
    $Batch_name="";
}

if(SESSION_CALENDAR=="True")
{
    DataEntryStat($ExmId, $EmId, "6", $CurrentDate, $ExtraParam, "0", "Internal Marks Entry Date Is Closed...!");
}

$WrkFlwId=2;
if($WrkFlwId==2)
{
    $SqlWrkFlwStudData="select RgNo from CtStuWrkFlwElgMaster where WrkFlwId=$WrkFlwId and EmId=$EmId and CgId=$sel_college and ElgStat=1 and Extra1 like '%|$sel_subject|%'";
    $ResWrkFlwStudData=fexecute($SqlWrkFlwStudData);
    while($GetWrkFlwStudData=farray_fetch($ResWrkFlwStudData))
    {
        extract($GetWrkFlwStudData);
        $ArrOfElgRgNo[]=$RgNo;
    }
}
elseif($WrkFlwId==3)
{
    $SqlWrkFlwStudData="select RgNo from CtStuWrkFlwElgMaster where WrkFlwId=$WrkFlwId and EmId=$EmId and CgId=$sel_college and ElgStat=1 and Extra1 like '%|$sel_subject|%'";
    $ResWrkFlwStudData=fexecute($SqlWrkFlwStudData);
    while($GetWrkFlwStudData=farray_fetch($ResWrkFlwStudData))
    {
        extract($GetWrkFlwStudData);
        $ArrOfElgRgNo[]=$RgNo;
    }
}
elseif($WrkFlwId==5)
{
    $SqlWrkFlwStudData="select RgNo from CtStuWrkFlwElgMaster where WrkFlwId=$WrkFlwId and EmId=$EmId and CgId=$sel_college and ElgStat=1 and Extra1 like '%|$sel_subject|%'";
    $ResWrkFlwStudData=fexecute($SqlWrkFlwStudData);
    while($GetWrkFlwStudData=farray_fetch($ResWrkFlwStudData))
    {
        extract($GetWrkFlwStudData);
        $ArrOfElgRgNo[]=$RgNo;
    }
}
?>