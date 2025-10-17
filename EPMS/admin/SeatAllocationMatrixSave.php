<?
$ShowHeader='0';
$ShowFooter='0';
require_once("../shared/shared_files.php");
extract($_POST);
$login_id=$_SESSION['login_id'];
?><script>$("#abcd").hide();$("#Entpdf").prop("disabled", true);$("#Entexcl").prop("disabled", true);</script><?


if($_REQUEST['spcl_value']=='AdmMode')
{
    $ValidArray=['AdmModeType','AdmModeId','sel_faculty','sel_college'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }
}
elseif($_REQUEST['spcl_value']=='AdmModeChild')
{
    $ValidArray=['AdmModeId','sel_faculty','sel_college'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }
    SelectAdmModeType(" and AdmModeType='$AdmModeType' and AdmModeId in (SELECT CShAdmModeId FROM `CoSchedules` where CShSnNo='$sel_session' and CShStatus>='1') ",'1',"form-control input-sm",'AdmModeId','ajax_combo3("SeatAllocationMatrixSave.php","#SeatAllocationMatrix","#TdFaculty","",".body_overlay","TdFaculty")','1',"Admission Mode Child");
}
elseif($_REQUEST['spcl_value']=='TdFaculty')
{   
    $ValidArray=['sel_faculty','sel_college'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }
    select_faculty(" and CfFacId IN ( select PrefAdmFacId from AdmModePref where PrefSnNo='$sel_session' and PrefAdmModeId='$AdmModeId' and PrefAdmStat='1' and EntryStat='E')","1","","","form-control input-sm",$disabled,'ajax_combo3("SeatAllocationMatrixSave.php","#SeatAllocationMatrix","#TdCollege","",".body_overlay","TdCollege")',"","","","1");
}
elseif($_REQUEST['spcl_value']=='TdCollege')
{
    $ValidArray=['sel_college'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }
    $condition=" where CfFcId like '%|$sel_faculty|%'";
    select_college("1","","","form-control input-sm chosen",$disabled,$condition,"",'ajax_combo3("SeatAllocationMatrixSave.php","#SeatAllocationMatrix","#ShowSeatMatrix","",".body_overlay","ShowSeatMatrix")','1');
}
elseif($_REQUEST['spcl_value']=='ShowSeatMatrix')
{
    ?><script>$("#abcd").show();$("#Entpdf").prop("disabled", false);$("#Entexcl").prop("disabled", false);</script><?
    include("SeatAllocationMatrixTbl.php");
}
elseif($_REQUEST['spcl_value']=='SaveSeatMatrix')
{
    $SnSrNo=GetSnSrNo($sel_session);

    $SqlUpdSeatMatrix="update CtAdmsnSeatMatrix set SMatrixStat='0' where SnNo='$sel_session' and CgId='$sel_college'  and AdmModeId='$AdmModeId' and CoId in (select CfCoId from Courses where CfFcId='$sel_faculty')";
    $ResUpdSeatMatrix=fexecute($SqlUpdSeatMatrix);

    $SqlDelSeatMaster="delete from CtAdmsnSeatMaster where SnNo='$sel_session' and CgId='$sel_college' and AdmModeId='$AdmModeId'";
    $ResDelSeatMaster=fexecute($SqlDelSeatMaster);

    foreach($ArrHtmlVariableName1 as $IndexHtml1 => $HtmlVariableName1)
    {
        unset($ArryOfDetails);
        $HtmlVariableName2=$ArrHtmlVariableName2[$IndexHtml1];
        $CgCoBrKey=$ArrCgCoBrKey[$IndexHtml1];
        $AllocatSeque=$ArrAllocatSeque[$IndexHtml1];
        $EmSrNo=$ArrEmSrNo[$IndexHtml1];
        $RecognizIntake=$_POST[$HtmlVariableName2];
        $ApprovedIntake=$_POST[$HtmlVariableName1];
        $ArryOfDetails=explode("_",$HtmlVariableName1);
        
        $CfCoId=$ArryOfDetails[0];
        $CfBrId=$ArryOfDetails[1];
        $QuotaAutoIds=$ArryOfDetails[2];
        $SingleCandidateCateIdss=$ArryOfDetails[3];

        $SqlSeatMatrix="insert into `CtAdmsnSeatMatrix`(`SMatrixId`, `SnNo`, `SnSrNo`, `CgId`, `CoId`, `BrId`, `QuotaId`, `QChildId`, `TotIntake`, `RecogIntake`, `ApprvIntake`, `SMatrixStat`, `EntryStat`, `EntryBy`, `EntryTime`, `AdmModeId`, `EmSrNo`) values ('', '$sel_session', '$SnSrNo', '$sel_college', '$CfCoId', '$CfBrId', '$QuotaAutoIds', '$SingleCandidateCateIdss', '', '$RecognizIntake', '$ApprovedIntake','1','E','$login_id','$CurrentTime','$AdmModeId','$EmSrNo')";
        $ResSeatMatrix=fexecute($SqlSeatMatrix);

        $SqlSeatMaster="insert into `CtAdmsnSeatMaster`(`Id`, `SnNo`, `QuotaId`, `CfCoId`, `CfBrId`, `CgId`, `CgCoBrKey`, `QChildId`, `QSChildId`, `ApprvIntake`, `VacIntake`, `AllocSeq`, `AdmModeId`, `EmSrNo`)  VALUES ('','$sel_session','$QuotaAutoIds','$CfCoId','$CfBrId','$sel_college','$CgCoBrKey','$SingleCandidateCateIdss','','$ApprovedIntake','$ApprovedIntake','$AllocatSeque','$AdmModeId','$EmSrNo')";
        $ResSeatMaster=fexecute($SqlSeatMaster);
    }

    ?><script>ajax_combo3("SeatAllocationMatrixSave.php","#SeatAllocationMatrix","#ShowSeatMatrix","",".body_overlay","ShowSeatMatrix");</script><?
    if($ResSeatMatrix)
    {
        new_alert('fa fa-success', 'Success', 'Seat Matrix Details Saved successfully...!', 'Green', 'close','','','','');
        exit();
    }
    else 
    {
        new_alert('fa fa-warning', 'WARNING', 'Unable To Save Seat Matrix Details...!', 'Red', 'close','','','','');
        exit();
    }
}
?>
<script type="text/javascript">
    $(".chosen").chosen();
</script>