<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");

$SqlAllotMaster="select CgId, CfCoId, CfBrId, CgCoBrKey, PrefNo, AllotQuotaId, AllotQChildId from CtCetAllotMaster where StuUniqId='$StuUniqId' and AllotStat='A' limit 1";
$ResAllotMaster=fexecute($SqlAllotMaster);
$GetAllotMaster=farray_fetch($ResAllotMaster);
extract($GetAllotMaster);
if($CgId!='')
{
    $SqlPersonal="select StuSnNo, StuId, StuFirstNameEng, StuMidNameEng, StuLastNameEng, StuMothNameEng, StuGender, StuBirthDate from TabStuPersonal where StuUniqId='$StuUniqId' limit 1";
    $ResPersonal=fexecute($SqlPersonal);
    $GetPersonal=farray_fetch($ResPersonal);
    extract($GetPersonal);
    $SnSrNo=GetSnSrNo($StuSnNo);

    $SqlColleges="select CgName, CfCgWeb, CfCgPrinContact from Colleges where CgId='$CgId' limit 1";
    $ResColleges=fexecute($SqlColleges);
    $GetColleges=farray_fetch($ResColleges);
    extract($GetColleges);

    $CoName=get_val("select CoName from Courses where CfCoId='$CfCoId' limit 1","CoName");
    $BrName=get_val("select branch_name from branch where CfBrId='$CfBrId' limit 1","branch_name");
    $QuotaName=get_val("select QuotaName from CtAdmsnQuota where QuotaId='$AllotQuotaId' limit 1","QuotaName");
    $AdmCate=get_val("select CandidateCateName from CtAdmsnQuotaChild where QuotaId='$AllotQuotaId' and CandidateCateId='$AllotQChildId' limit 1","CandidateCateName");
}
?>
<html>
<head>
<link rel="stylesheet" href="../css/styles.css">
<script src="../js/choosen.js"></script>
<style>
	.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
	.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
<script type="text/javascript">
function ToPdf()
{
    document.getElementById("CetPrefForm").target = "_blank";
    document.CetPrefForm.action = "CetPrefAllotPdf.php";
    document.CetPrefForm.submit();
}
</script>
</head>
<body>
<form method="post" name="CetPrefForm" id="CetPrefForm" autocomplete="off" class="form-group" action="BarcodeAtndSheetPdf.php">
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
        <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
            <div class="row">
                <div class="form-group col-md-12" style="margin-bottom:0px;">
                    <strong>CET Allotment Report</strong>
                     <button name="Entpdf" id="Entpdf"  onclick='ToPdf();' style="float: right;background-color: #ececec; border: #ededed;"><i class="fa fa-file-pdf-o" aria-hidden="true" style="color:red; height: 15px; font-size: 18px;"></i></button>
                </div>
            </div>
        </div>
        <div class="panel-body" style="background-color:#eeeeee;">
            <div class="col-md-12">
<pre>
<? if($CgId!=''){ ?>
Dear Candidate,
Congratulations, You are eligible to take admission for <font color='green'><? echo $CoName." ".$BrName; ?></font> course in <font color='green'><? echo $CgName; ?></font> College.

-----------------------------------------------------------------------------------------------------------------------------

Details of allotment are here given below:-

Candidate Name:             <? echo $StuFirstNameEng." ".$StuMidNameEng." ".$StuLastNameEng." ".$StuMothNameEng;?>

Gender:                     <? echo $StuGender; ?>

Date of Birth:              <? echo date("d-m-Y", strtotime($StuBirthDate)); ?>

Admission Quota:            <? echo $QuotaName; ?>

Admission Category:         <? echo $AdmCate; ?>

Preference No.:             <? echo $PrefNo; ?>


-----------------------------------------------------------------------------------------------------------------------------

College contact details:-

College Website Address:   <? echo $CfCgWeb; ?>

College Phone No.:         <? echo $CfCgPrinContact; ?>


Please carry printout of Allotment Letter with yourself for further process.
<? } else{?>

Dear Candidate,
Sorry, You are not eligible to take admission in any course. Better luck next time.
<? } ?>
</pre> 
            </div> 
        </div>
    </div>
</form>
</body>
</html>