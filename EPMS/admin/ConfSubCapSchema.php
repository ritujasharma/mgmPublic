<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$MCaptSchmId=base64_decode($_REQUEST['A']);
$QualId=base64_decode($_REQUEST['B']);
$ExmId=base64_decode($_REQUEST['C']);
// $MCaptSchmName=get_val("select MCaptSchmName from MarkCaptSchmMaster where MCaptSchmId='$MCaptSchmId' limit 1","MCaptSchmName");
$SqlMarkCaptQualMaster="select QualUniType, QualPattern from MarkCaptQualMaster where QualId='$QualId' limit 1";
$ResMarkCaptQualMaster=fexecute($SqlMarkCaptQualMaster);
$RowMarkCaptQualMaster=farray_fetch($ResMarkCaptQualMaster);
extract($RowMarkCaptQualMaster);
// $QualUniTypeVal=get_val("select CdDesc from codes where CdType='PRE_UNI' and CdId='$QualUniType' limit 1","CdDesc");
// $QualPatternVal=get_val("select CdDesc from codes where CdType='PAT' and CdId='$QualPattern' limit 1","CdDesc");
// $ExmName=get_val("select ExmName from MarkCaptExmMaster where ExmId='$ExmId' limit 1","ExmName");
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
    // document.getElementById("ConfSubCapSchema").target = "_blank";
    // document.ConfSubCapSchema.action = "ConfSubCapSchemaPdf.php";
    // document.ConfSubCapSchema.submit();
}
</script>
</head>
<body>
<form method="post" name="ConfSubCapSchema" id="ConfSubCapSchema" autocomplete="off">
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <!-- Start Define Schema Master -->
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Configure Subject Capturing Schema</strong>
                <!-- <button name="Entpdf" id="Entpdf"  onclick='ToPdf();' style="float: right;background-color: #ececec; border: #ededed;" disabled><i class="fa fa-file-pdf-o" aria-hidden="true" style="color:red; height: 15px; font-size: 18px; float: right;"></i></button> -->
            </div>
            <div class="panel-body" style="background-color:#eeeeee; font-size:14px !important;">
                <div class="row">
                    <div class="col-md-4">
                        <label style="padding-left:0;" class="control-label" for="textinput">Schema Name</label>
                        <? SelectMarkCaptSchema("","1","form-control input-sm","MCaptSchmId",'ajax_combo3("ConfSubCapSchemaSave.php","#ConfSubCapSchema","#SaveMessage","",".body_overlay","MCaptSchmId");'); ?>
                    </div>

                    <div class="col-md-2">
                        <label style="padding-left:0;" class="control-label" for="textinput">University</label>
                        <? SelectCodes(" and CdId<'3'","1","form-control input-sm","QualUniType",'ajax_combo3("ConfSubCapSchemaSave.php","#ConfSubCapSchema","#DivQual","",".body_overlay","QualUniType");',$compl,"","PRE_UNI"); ?>
                    </div>

                    <div class="col-md-4">
                        <label style="padding-left:0;" class="control-label" for="textinput">Qualification Name</label>
                        <div id="DivQual">
                            <? SelectMarkCaptQualification(" and MCaptSchmId='$MCaptSchmId' and QualUniType='$QualUniType'","1","form-control input-sm","QualId",'ajax_combo3("ConfSubCapSchemaSave.php","#ConfSubCapSchema","#DivQualPatrn","",".body_overlay","QualId");'); ?>
                        </div>
                    </div>

                    <div class="col-md-2">
                        <label style="padding-left:0;" class="control-label" for="textinput">Pattern</label>
                        <div id="DivQualPatrn">
                            <? SelectCodes(" and CdId='$QualPattern'","1","form-control input-sm","QualPattern",'ajax_combo3("ConfSubCapSchemaSave.php","#ConfSubCapSchema","#DivExam","",".body_overlay","QualPattern");',$compl,"","PAT"); ?>
                        </div>
                    </div>
                </div>
                
                <div class="row" style="padding-top:15px;">
                    <div class="col-md-2">
                        <label style="padding-left:0;" class="control-label" for="textinput">Exam Name</label>
                        <div id="DivExam">
                            <? SelectMarkCaptExam(" and MCaptSchmId='$MCaptSchmId' and QualId='$QualId'","1","form-control input-sm","ExmId",'ajax_combo3("ConfSubCapSchemaSave.php","#ConfSubCapSchema","#SaveMessage","",".body_overlay","ExmId");'); ?>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <label style="padding-left:0;" class="control-label" for="textinput">Subject Name</label><span style="color:red"> *</span>
                        <input class="form-control input-sm" type="text" id="SubName" name="SubName" />
                    </div>

                    <div class="col-md-2">
                        <label style="padding-left:0;" class="control-label" for="textinput">Totalling Mode</label><span style="color:red"> *</span>
                        <? SelectCodes("","","form-control input-sm","SubTotal",$onclick,$compl,"","QMarkTot"); ?>
                    </div>

                    <div class="col-md-2">
                        <label style="padding-left:0;" class="control-label" for="textinput">Mark Mode</label><span style="color:red"> *</span>
                        <? SelectCodes("","1","form-control input-sm","SubMarkMode",'ajax_combo3("ConfSubCapSchemaSave.php","#ConfSubCapSchema","#DivChild","",".body_overlay","MarkMode")',$compl,"","MkMode"); ?>
                    </div>

                    <div class="col-md-2">
                        <label style="padding-left:0;" class="control-label" for="textinput">Child</label><span style="color:red"> *</span>
                        <div id="DivChild">
                        <select id="SubChild" name="SubChild[]" class="form-control input-sm" multiple style="height:60px;">
                            <?
                            $SqlCodes="select CdId, CdDesc from codes where CdType='MkModeVal' and CdSpFlag like '%|$SubMarkMode|%' order by CdSeq";
                            $ResCodes=fexecute($SqlCodes);
                            while($GetCodes=farray_fetch($ResCodes))
                            {
                                extract($GetCodes);
                                ?><option value="<? echo $CdId; ?>"><? echo $CdDesc; ?></option><?
                            }
                            ?>
                        </select>
                        </div>
                    </div>
                </div>

                <div class="row" style="padding-top:15px;">
                    <div class="col-md-2">
                        <label style="padding-left:0;" class="control-label" for="textinput">End Of Hierarchy</label><span style="color:red"> *</span>
                        <? select_yesno("","SubEndTree","SubEndTree",$disabled,$onclick); ?>
                    </div>
                    
                    <div class="col-md-2">
                        <label style="padding-left:0;" class="control-label" for="textinput">Active Status</label><span style="color:red"> *</span>
                        <? select_yesno("","SubStat","SubStat",$disabled,$onclick); ?>
                    </div>

                    <div class="col-md-1">
                        <input type="button" class="btn btn-primary btn-sm" name="BtnSave" id="BtnSave" onclick='ajax_combo3("ConfSubCapSchemaSave.php","#ConfSubCapSchema","#SaveMessage","",".body_overlay","SaveSubSchema");' value="Save" style="width:100%; margin-top:22px;" />
                    </div>

                    <div class="col-md-1">
                        <a href="ConfExamCapSchema.php?A=<? echo base64_encode($MCaptSchmId); ?>&B=<? echo base64_encode($QualId); ?>"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:22px; width:100%;" /></a>
                    </div>
                </div>
            </div>
        </div>
        <!-- End Define Schema Master -->

        <div id="ShowSchemaList" class="table-responsive">
            <? require("ConfSubCapSchemaTbl.php"); ?>
        </div>
    </div>
    <input type="hidden" name="SubId" id="SubId" />
    <div id="SaveMessage"></div>
</form>
<script>
    $("#MCaptSchmId").val("<? echo $MCaptSchmId; ?>");
    $("#QualUniType").val("<? echo $QualUniType; ?>");
    $("#QualId").val("<? echo $QualId; ?>");
    $("#QualPattern").val("<? echo $QualPattern; ?>");
    $("#ExmId").val("<? echo $ExmId; ?>");
</script>
</body>
</html>