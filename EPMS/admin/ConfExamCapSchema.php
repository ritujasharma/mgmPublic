<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$MCaptSchmId=base64_decode($_REQUEST['A']);
$QualId=base64_decode($_REQUEST['B']);
$SqlMarkCaptQualMaster="select QualUniType, QualPattern from MarkCaptQualMaster where QualId='$QualId' limit 1";
$ResMarkCaptQualMaster=fexecute($SqlMarkCaptQualMaster);
$RowMarkCaptQualMaster=farray_fetch($ResMarkCaptQualMaster);
extract($RowMarkCaptQualMaster);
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
<script type="text/javascript">
function ToPdf()
{
    // document.getElementById("ConfExamCapSchema").target = "_blank";
    // document.ConfExamCapSchema.action = "ConfExamCapSchemaPdf.php";
    // document.ConfExamCapSchema.submit();
}
</script>
</head>
<body>
<form method="post" name="ConfExamCapSchema" id="ConfExamCapSchema" autocomplete="off">
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <!-- Start Define Schema Master -->
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Configure Exam Capturing Schema</strong>
                <!-- <button name="Entpdf" id="Entpdf"  onclick='ToPdf();' style="float: right;background-color: #ececec; border: #ededed;" disabled><i class="fa fa-file-pdf-o" aria-hidden="true" style="color:red; height: 15px; font-size: 18px; float: right;"></i></button> -->
            </div>
            <div class="panel-body" style="background-color:#eeeeee; font-size:14px !important;">
                <div class="row">
                    <div class="col-md-4">
                        <label style="padding-left:0;" class="control-label" for="textinput">Schema Name</label>
                        <? SelectMarkCaptSchema("","1","form-control input-sm","MCaptSchmId",'ajax_combo3("ConfExamCapSchemaSave.php","#ConfExamCapSchema","#SaveMessage","",".body_overlay","MCaptSchmId");'); ?>
                    </div>

                    <div class="col-md-2">
                        <label style="padding-left:0;" class="control-label" for="textinput">University</label><span style="color:red"> *</span>
                        <? SelectCodes(" and CdId<'3'","1","form-control input-sm","QualUniType",'ajax_combo3("ConfExamCapSchemaSave.php","#ConfExamCapSchema","#DivQual","",".body_overlay","QualUniType");',$compl,"","PRE_UNI"); ?>
                    </div>

                    <div class="col-md-4">
                        <label style="padding-left:0;" class="control-label" for="textinput">Qualification Name</label>
                        <div id="DivQual">
                            <? SelectMarkCaptQualification(" and MCaptSchmId='$MCaptSchmId' and QualUniType='$QualUniType'","1","form-control input-sm","QualId",'ajax_combo3("ConfExamCapSchemaSave.php","#ConfExamCapSchema","#DivQualPatrn","",".body_overlay","QualId");'); ?>
                        </div>
                    </div>

                    <div class="col-md-2">
                        <label style="padding-left:0;" class="control-label" for="textinput">Pattern</label>
                        <div id="DivQualPatrn">
                            <? SelectCodes(" and CdId='$QualPattern'","1","form-control input-sm","QualPattern",'ajax_combo3("ConfExamCapSchemaSave.php","#ConfExamCapSchema","#SaveMessage","",".body_overlay","QualPattern");',$compl,"","PAT"); ?>
                        </div>
                    </div>
                </div>
                
                <div class="row" style="padding-top:15px;">
                    <div class="col-md-4">
                        <label style="padding-left:0;" class="control-label" for="textinput">Exam Name</label><span style="color:red"> *</span>
                        <input class="form-control input-sm" type="text" id="ExmName" name="ExmName" />
                    </div>

                    <div class="col-md-2">
                        <label style="padding-left:0;" class="control-label" for="textinput">Exam Serial No.</label><span style="color:red"> *</span>
                        <input class="form-control input-sm" type="text" id="ExmSrNo" name="ExmSrNo" />
                    </div>

                    <div class="col-md-2">
                        <label style="padding-left:0;" class="control-label" for="textinput">No. Of Subject</label><span style="color:red"> *</span>
                        <input class="form-control input-sm" type="text" id="ExmSub" name="ExmSub" />
                    </div>

                    <div class="col-md-2">
                        <label style="padding-left:0;" class="control-label" for="textinput">Totalling Mode</label><span style="color:red"> *</span>
                        <? SelectCodes("","","form-control input-sm","ExmTotal",$onclick,$compl,"","QMarkTot"); ?>
                    </div>

                    <div class="col-md-2">
                        <label style="padding-left:0;" class="control-label" for="textinput">Attempt Deduction Level</label><span style="color:red"> *</span>
                        <? SelectCodes("","","form-control input-sm","ExmDedLvl",$onclick,$compl,"","DedLvlAtm"); ?>
                    </div>
                </div>

                <div class="row" style="padding-top:15px;">
                    <div class="col-md-2">
                        <label style="padding-left:0;" class="control-label" for="textinput">Deduction Percentage</label><span style="color:red"> *</span>
                        <input class="form-control input-sm" type="text" id="ExmDedPercent" name="ExmDedPercent" />
                    </div>

                    <div class="col-md-2">
                        <label style="padding-left:0;" class="control-label" for="textinput">End Of Hierarchy</label><span style="color:red"> *</span>
                        <? select_yesno("","ExmEndTree","ExmEndTree",$disabled,$onclick); ?>
                    </div>

                    <div class="col-md-2">
                        <label style="padding-left:0;" class="control-label" for="textinput">Active Status</label><span style="color:red"> *</span>
                        <? select_yesno("","ExmStat","ExmStat",$disabled,$onclick); ?>
                    </div>

                    <div class="col-md-1">
                        <input type="button" class="btn btn-primary btn-sm" name="BtnSave" id="BtnSave" onclick='ajax_combo3("ConfExamCapSchemaSave.php","#ConfExamCapSchema","#SaveMessage","",".body_overlay","SaveExamSchema");' value="Save" style="width:100%; margin-top:22px;" />
                    </div>

                    <div class="col-md-1">
                        <a href="ConfQualCapSchema.php?A=<? echo base64_encode($MCaptSchmId); ?>"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:22px; width:100%;" /></a>
                    </div>
                </div>
            </div>
        </div>
        <!-- End Define Schema Master -->

        <div id="ShowSchemaList" class="table-responsive">
            <? require("ConfExamCapSchemaTbl.php"); ?>
        </div>
    </div>
    <input type="hidden" name="ExmId" id="ExmId" />
    <div id="SaveMessage"></div>
</form>
<script>
    $("#MCaptSchmId").val("<? echo $MCaptSchmId; ?>")
    $("#QualUniType").val("<? echo $QualUniType; ?>")
    $("#QualId").val("<? echo $QualId; ?>")
    $("#QualPattern").val("<? echo $QualPattern; ?>")
</script>
</body>
</html>