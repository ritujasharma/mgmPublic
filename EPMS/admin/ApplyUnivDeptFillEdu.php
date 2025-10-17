<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$Mode=$_REQUEST['M'];
if($Mode=="Edit")
{
    $StuUniqId=base64_decode($_REQUEST['D']);
    $StuSnNo = base64_decode($_REQUEST['E']);
}
else
{
    $StuSnNo = get_val("select SnNo from Sessions where SnStatus='O' limit 1","SnNo");
}

$MCaptSchmId=base64_decode($_REQUEST['A']);
$StuCoId=base64_decode($_REQUEST['B']);
$StuCgId=base64_decode($_REQUEST['C']);

if($MCaptSchmId=='')
{
    $SnSrNo=GetSnSrNo($StuSnNo);

    $SqlGetDetails="select CfCoId, CgId from UnivDeptPrefMaster where StuUniqId='$StuUniqId' limit 1";
    $ResGetDetails=fexecute($SqlGetDetails);
    $DatGetDetails=farray_fetch($ResGetDetails);
    extract($DatGetDetails);
	$StuCoId=$CfCoId;
	$StuCgId=$CgId;
    $MCaptSchmId=get_val("select MCaptSchmId from MarkCaptSchmAssign where SnSrNo<='$SnSrNo' and CfCoId='$CfCoId' and AsgnSchmStat='1' and EntryStat='E' order by AsgnSchmId desc limit 1","MCaptSchmId");    
}

?>
<html>
<head>
<style>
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
<script type="text/javascript">
    function ToPdf()
    {
        document.getElementById("ApplyUnivDeptFillEdu").target = "_blank";
        document.ApplyUnivDeptFillEdu.action = "ApplyUnivDeptFillEduPdf.php";
        document.ApplyUnivDeptFillEdu.submit();
    }
</script>
</head>
<body>
	<form method="post" name="ApplyUnivDeptFillEdu" id="ApplyUnivDeptFillEdu" autocomplete="off" class="form-group">
		<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
		<div class="container-fluid">
            <div class="panel panel-default">
                <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
                    <div class="row">
                        <div class="form-group col-md-11" style="margin-bottom:0px;">
                            <strong>Qualification Details</strong>
                        </div>
                    </div>
                </div>
                <div class="panel-body" style="background-color:#eeeeee;">
                    <div class="row">
                        <div class="form-group col-md-2 col-sm-12">
                            <label style="padding-left:0;" class="control-label" for="textinput">University</label><span style="color:red"> *</span>
                            <div id="DivUniversity">
                                <? SelectCodes(" and CdId in (select distinct(QualUniType) from MarkCaptQualMaster where MCaptSchmId='$MCaptSchmId')","1","form-control input-sm","QualUniType",'ajax_combo3("ApplyUnivDeptFillEduSave.php","#ApplyUnivDeptFillEdu","#DivPattern","",".body_overlay","University")',$compl,"","PRE_UNI"); ?>
                            </div>
                        </div>

                        <div class="form-group col-md-2 col-sm-12">
                            <label style="padding-left:0;" class="control-label" for="textinput">Pattern</label><span style="color:red"> *</span>
                            <div id="DivPattern">
                                <? SelectCodes(" and CdId in (select distinct(QualUniType) from MarkCaptQualMaster where MCaptSchmId='$MCaptSchmId')","1","form-control input-sm","QualPattern",'ajax_combo3("ApplyUnivDeptFillEduSave.php","#ApplyUnivDeptFillEdu","#DivQualification","",".body_overlay","Pattern");',$compl,"","PAT"); ?>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <label style="padding-left:0;" class="control-label" for="textinput">Qualification</label><span style="color:red"> *</span>
                            <div id="DivQualification">
                                <? SelectMarkCaptQualification(" and MCaptSchmId='$MCaptSchmId' and QualUniType='$QualUniType' and QualPattern='$QualPattern'","1","form-control input-sm","QualId",'ajax_combo3("ApplyUnivDeptFillEduSave.php","#ApplyUnivDeptFillEdu","#SaveMsg","",".body_overlay","Qualification")'); ?>
                            </div>
                        </div>

                        <div class="col-md-2">
                            <label style="padding-left:0;" class="control-label" for="textinput">No. Of Gap</label><span style="color:red"> *</span>
                            <input class="form-control input-sm" type="text" id="QualGap" name="QualGap" />
                        </div>

                        <div class="col-md-2">
                            <label style="padding-left:0;" class="control-label" for="textinput">Exam</label><span style="color:red"> *</span>
                            <div id="DivExam">
                                <? SelectMarkCaptExam(" and MCaptSchmId='$MCaptSchmId' and QualId='$QualId'","1","form-control input-sm","ExmId",'ajax_combo3("ApplyUnivDeptFillEduSave.php","#ApplyUnivDeptFillEdu","#SaveMsg","",".body_overlay","Exam")'); ?>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-2">
                            <label style="padding-left:0;" class="control-label" for="textinput">No. Of Attempts</label><span style="color:red"> *</span>
                            <input class="form-control input-sm" type="text" id="ExmAtmpt" name="ExmAtmpt" />
                        </div>
                    </div>
                </div>
            </div>
		</div>
		<input type="hidden" name="StuSnNo" id="StuSnNo" value="<? echo $StuSnNo; ?>" />
        <input type="hidden" name="MCaptSchmId" id="MCaptSchmId" value="<? echo $MCaptSchmId; ?>" />
        <input type="hidden" name="StuCoId" id="StuCoId" value="<? echo $StuCoId; ?>" />
        <input type="hidden" name="StuCgId" id="StuCgId" value="<? echo $StuCgId; ?>" />
        <input type="hidden" name="StuUniqId" id="StuUniqId" value="<? echo $StuUniqId; ?>" />
        <input type="hidden" name="Mode" id="Mode" value="<? echo $Mode; ?>" />
		<div id='DivEnterMarks'></div>
        <div id='SaveMsg'></div>
	</form>
</body>
</html>