<?
$ShowHeader='0';
$ShowFooter='0';
require_once("../shared/shared_files.php");
extract($_POST);
$login_id=$_SESSION['login_id'];
?><script>$("#abcd").hide();$("#Entpdf").prop("disabled", true);$("#Entexcl").prop("disabled", true);</script><?
if($_REQUEST['spcl_value']=='td_faculty')
{
    $ValidArray=['sel_faculty','sel_college'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }
    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("SeatMatrixVacancySave.php","#SeatAllocationMatrix","#td_College","",".body_overlay","td_College")');
}
elseif($_REQUEST['spcl_value']=='td_College')
{
    $ValidArray=['sel_college'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }
    $condition=" where CfFcId like '%|$sel_faculty|%'";
    select_college("1","","","form-control input-sm chosen",$disabled,$condition,"",'ajax_combo3("SeatMatrixVacancySave.php","#SeatAllocationMatrix","#ShowSeatMatrix","",".body_overlay","ShowSeatMatrix")');
}
elseif($_REQUEST['spcl_value']=='ShowSeatMatrix')
{
    ?><script>$("#abcd").show();$("#Entpdf").prop("disabled", false);$("#Entexcl").prop("disabled", false);</script><?
    include("SeatMatrixVacancyTbl.php");
}
elseif($_REQUEST['spcl_value']=='SaveSeatMatrix')
{
    $SnSrNo=GetSnSrNo($sel_session);

    $SqlUpdSeatMatrix="update CtAdmsnSeatMatrix set SMatrixStat='0' where SnNo='$sel_session' and CgId='$sel_college' and CoId in (select CfCoId from Courses where CfFcId='$sel_faculty')";
    $ResUpdSeatMatrix=fexecute($SqlUpdSeatMatrix);

    $SqlDelSeatMaster="delete from CtAdmsnSeatMaster where SnNo='$sel_session' and CgId='$sel_college'";
    $ResDelSeatMaster=fexecute($SqlDelSeatMaster);

    foreach($ArrHtmlVariableName1 as $IndexHtml1 => $HtmlVariableName1)
    {
        unset($ArryOfDetails);
        $HtmlVariableName2=$ArrHtmlVariableName2[$IndexHtml1];
        $CgCoBrKey=$ArrCgCoBrKey[$IndexHtml1];
        $AllocatSeque=$ArrAllocatSeque[$IndexHtml1];
        $RecognizIntake=$_POST[$HtmlVariableName2];
        $ApprovedIntake=$_POST[$HtmlVariableName1];
        $ArryOfDetails=explode("_",$HtmlVariableName1);
        
        $CfCoId=$ArryOfDetails[0];
        $CfBrId=$ArryOfDetails[1];
        $QuotaAutoIds=$ArryOfDetails[2];
        $SingleCandidateCateIdss=$ArryOfDetails[3];

        $SqlSeatMatrix="insert into `CtAdmsnSeatMatrix`(`SMatrixId`, `SnNo`, `SnSrNo`, `CgId`, `CoId`, `BrId`, `QuotaId`, `QChildId`, `TotIntake`, `RecogIntake`, `ApprvIntake`, `SMatrixStat`, `EntryStat`, `EntryBy`, `EntryTime`) values ('', '$sel_session', '$SnSrNo', '$sel_college', '$CfCoId', '$CfBrId', '$QuotaAutoIds', '$SingleCandidateCateIdss', '', '$RecognizIntake', '$ApprovedIntake','1','E','$login_id','$CurrentTime')";
        $ResSeatMatrix=fexecute($SqlSeatMatrix);

        $SqlSeatMaster="insert into `CtAdmsnSeatMaster`(`Id`, `SnNo`, `QuotaId`, `CfCoId`, `CfBrId`, `CgId`, `CgCoBrKey`, `QChildId`, `QSChildId`, `ApprvIntake`, `VacIntake`, `AllocSeq`)  VALUES ('','$sel_session','$QuotaAutoIds','$CfCoId','$CfBrId','$sel_college','$CgCoBrKey','$SingleCandidateCateIdss','','$ApprovedIntake','$ApprovedIntake','$AllocatSeque')";
        $ResSeatMaster=fexecute($SqlSeatMaster);
    }

    ?><script>ajax_combo3("SeatMatrixVacancySave.php","#SeatAllocationMatrix","#ShowSeatMatrix","",".body_overlay","ShowSeatMatrix");</script><?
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