<?

$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
extract($_POST);
$CgId=$_SESSION['CgId'];
$CfFcId=$_SESSION['CfFcId'];
$login_id=$_SESSION['login_id'];
$sturoleid=$_SESSION['sturoleid'];
$EfId=base64_decode($_REQUEST['A']);


if($_SESSION['sturoleid']=='')
{
    $RgNo=base64_decode($_REQUEST['B']);
    $C=base64_decode($_REQUEST['C']);
    $D=base64_decode($_REQUEST['D']);
    $E=base64_decode($_REQUEST['E']);
    $F=base64_decode($_REQUEST['F']);
    $G=base64_decode($_REQUEST['G']);
    $H=base64_decode($_REQUEST['H']);
    $I=base64_decode($_REQUEST['I']);
    $BackBtnUrl="ApplyForReval.php?sel_session=$C&ExmId=$D&sel_faculty=$E&sel_course=$F&sel_college=$G&sel_branch=$H&EmId=$I";
    ?><script>ajax_combo3("StudRevalFormSave.php", "#RevalForm","#RevalShowMsg","", ".body_overlay", "StuData");</script><?
    $DisplayBlock="";

    $Queryicrregnforms="select concat(Name,' ',Father,' ',CfLastName) as FullName,CfIsProv from icrregnforms where RgNo='$RgNo' limit 1";
    $ResQueryicrregnforms=fexecute($Queryicrregnforms);
    $DataQueryicrregnforms=farray_fetch($ResQueryicrregnforms);
    $StudName=$DataQueryicrregnforms['FullName'];
    $CfIsProv=$DataQueryicrregnforms['CfIsProv'];
    $PROV_PRN_IDENTIFIER='';

    if(SHOW_PROV_PRN_IDENTIFIER=='True' and $CfIsProv=='Y')
    {
        $PROV_PRN_IDENTIFIER=PROV_PRN_IDENTIFIER;
    }
}
elseif($_SESSION['sturoleid']!='')
{
    $BackBtnUrl="StuRevalReqst.php";
    $DisplayBlock="display:none;";
}

?><script>
    function BackButton()
    {
        document.RevalForm.action = "<?echo $BackBtnUrl;?>";
        document.RevalForm.submit();
    }
</script><?
$SqlExmFormDet="select a.SnNo, a.ExmId, a.EfCgId, a.EfAprEsId, a.EfEmId, a.EfCate, a.EfRgId as RgNo, a.EfRollNo, b.Extra1 from ExamForms as a inner join CtStuWrkFlwElgMaster as b  where a.EfId='$EfId' and a.EfRgId=b.RgNo and a.EfEmId=b.EmId and a.ExmId=b.ExmId and b.WrkFlwId='5' and b.ElgStat='1' limit 1";
$ResExmFormDet=fexecute($SqlExmFormDet);
$GetExmFormDet=farray_fetch($ResExmFormDet);
extract($GetExmFormDet);

$SnName=GetSnName($SnNo);
$ExmName=GetExmName($ExmId);
$ExmSrNo=GetExmSrNo($ExmId);
$EmName=GetEmName($EfEmId);
$ShId=GetShId($SnNo,$ExmId,$EmId);
$EfAprEsIdArray=array_filter(explode("|",$Extra1));
$EmId=$EfEmId;

$GetDisp=GetExamLevelSub($EfEmId);
foreach($GetDisp as $SingleRow => $Value)
{
    $ArrayOfEsId[]=$Value['EsPSubId'];
    $ArrayOfEsExmLvlId[]=$Value['EsExmLvlId'];
    $ArrayOfEsExmLvlName[]=$Value['EsExmLvlName'];
}

$SqlRevalTypes="select CdDesc, CdId from codes where CdType='REVAL' order by CdSeq";
$ResRevalTypes=fexecute($SqlRevalTypes);
while($GetRevalTypes=farray_fetch($ResRevalTypes))
{
    extract($GetRevalTypes);
    $ArrOfCdDesc[]=$CdDesc;
    $ArrOfCdId[]=$CdId;
}

?>
<html>
<head>
<style type="text/css">
    table thead tr {
        background-color:#d8d6d4;
    }
    table thead th {
        font-size:12px;
        padding:3px !important;
        padding-left:05px !important;
    }
    table tbody td {
        font-size:12px;
        padding:2px !important;
        padding-left:05px !important;
    }
	.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
	.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
</head>
<body>
<form method="post" name="RevalForm" id="RevalForm" autocomplete="off" class="form-group">
<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Revaluation Form</strong></div>
            <div class="panel-body" style="background-color:#eeeeee;">
                <div class="row">
                    <div class="form-group col-md-4">
                        <label>Academic Year</label>
                        <input type="text" class="form-control input-sm" value="<?echo $SnName;?>" readonly/>
                    </div>
                    <div class="form-group col-md-4">
                        <label>Name Of Examination</label>
                        <input type="text" class="form-control input-sm" value="<?echo $ExmName;?>" readonly/>
                    </div>
                    <div class="form-group col-md-4">
                        <label>Exam</label>
                        <input type="text" class="form-control input-sm" value="<?echo $EmName;?>" readonly/>
                    </div>
                </div>
                <div class="row" style="<? echo $DisplayBlock; ?>">
                    <div class="form-group col-md-4">
                        <label>Name Of Candidate</label>
                        <input type="text" class="form-control input-sm" value="<?echo $StudName;?>" readonly/>
                    </div>
                    <div class="form-group col-md-4">
                        <label>PR No.</label>
                        <input type="text" class="form-control input-sm" value="<?echo $RgNo;?>" readonly/>
                    </div>
                    <div class="form-group col-md-4">
                        <label>Seat No.</label>
                        <input type="text" class="form-control input-sm" value="<?echo $EfRollNo;?>" readonly/>
                    </div>
                </div>
            </div>
        </div>
        <div id="SubTable">
        <? include("StudRevalFormTbl.php"); ?>
        </div>
    <div id='RevalShowMsg'>
    </div>
    <input type="hidden" name="CgId" id="CgId" value="<?echo $EfCgId;?>" />
    <input type="hidden" name="EmId" id="EmId" value="<?echo $EmId;?>" />
    <input type="hidden" name="SnNo" id="SnNo" value="<?echo $SnNo;?>" />
    <input type="hidden" name="ExmId" id="ExmId" value="<?echo $ExmId;?>" />
    <input type="hidden" name="ExmSrNo" id="ExmSrNo" value="<?echo $ExmSrNo;?>" />
    <input type="hidden" name="RgNo" id="RgNo" value="<?echo $RgNo;?>" />
    <input type="hidden" name="EfId" id="EfId" value="<?echo $EfId;?>" />
</form>
</body>
</html>