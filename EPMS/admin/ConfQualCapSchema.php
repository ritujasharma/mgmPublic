<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$MCaptSchmId=base64_decode($_REQUEST['A']);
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
    // document.getElementById("ConfQualCapSchema").target = "_blank";
    // document.ConfQualCapSchema.action = "ConfQualCapSchemaPdf.php";
    // document.ConfQualCapSchema.submit();
}
</script>
</head>
<body>
<form method="post" name="ConfQualCapSchema" id="ConfQualCapSchema" autocomplete="off">
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <!-- Start Define Schema Master -->
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Configure Qualification Capturing Schema</strong>
                <!-- <button name="Entpdf" id="Entpdf"  onclick='ToPdf();' style="float: right;background-color: #ececec; border: #ededed;" disabled><i class="fa fa-file-pdf-o" aria-hidden="true" style="color:red; height: 15px; font-size: 18px; float: right;"></i></button> -->
            </div>
            <div class="panel-body" style="background-color:#eeeeee; font-size:14px !important;">
                <div class="row">
                    <div class="col-md-4">
                        <label style="padding-left:0;" class="control-label" for="textinput">Schema Name</label>
                        <? SelectMarkCaptSchema("","1","form-control input-sm","MCaptSchmId",'ajax_combo3("ConfQualCapSchemaSave.php","#ConfQualCapSchema","#SaveMessage","",".body_overlay","MCaptSchmId");'); ?>
                    </div>

                    <div class="col-md-2">
                        <label style="padding-left:0;" class="control-label" for="textinput">University</label><span style="color:red"> *</span>
                        <? SelectCodes(" and CdId<'3'","1","form-control input-sm","QualUniType",'ajax_combo3("ConfQualCapSchemaSave.php","#ConfQualCapSchema","#SaveMessage","",".body_overlay","QualUniType");',$compl,"","PRE_UNI"); ?>
                    </div>

                    <div class="col-md-6">
                        <label style="padding-left:0;" class="control-label" for="textinput">Qualification Name</label><span style="color:red"> *</span>
                        <input class="form-control input-sm" type="text" id="QualName" name="QualName" />
                    </div>
                </div>
                
                <div class="row" style="padding-top:15px;">
                    <div class="col-md-2">
                        <label style="padding-left:0;" class="control-label" for="textinput">Pattern</label><span style="color:red"> *</span>
                        <? SelectCodes("","","form-control input-sm","QualPattern",'',$compl,"","PAT"); //ajax_combo3("ConfQualCapSchemaSave.php","#ConfQualCapSchema","#SaveMessage","",".body_overlay","QualPattern"); ?>
                    </div>

                    <div class="col-md-2">
                        <label style="padding-left:0;" class="control-label" for="textinput">No. Of Years / Semesters</label><span style="color:red"> *</span>
                        <input class="form-control input-sm" type="text" id="QualDuration" name="QualDuration" />
                    </div>

                    <div class="col-md-2">
                        <label style="padding-left:0;" class="control-label" for="textinput">Totalling Mode</label><span style="color:red"> *</span>
                        <? SelectCodes("","","form-control input-sm","QualTotal",$onclick,$compl,"","QMarkTot"); ?>
                    </div>

                    <div class="col-md-2">
                        <label style="padding-left:0;" class="control-label" for="textinput">Gap Deduction Level</label><span style="color:red"> *</span>
                        <? SelectCodes("","","form-control input-sm","QualDedLvl",$onclick,$compl,"","DedLvlGap"); ?>
                    </div>

                    <div class="col-md-2">
                        <label style="padding-left:0;" class="control-label" for="textinput">Deduction Percentage</label><span style="color:red"> *</span>
                        <input class="form-control input-sm" type="text" id="QualDedPercent" name="QualDedPercent" />
                    </div>

                    <div class="col-md-2">
                        <label style="padding-left:0;" class="control-label" for="textinput">End Of Hierarchy</label><span style="color:red"> *</span>
                        <? select_yesno("","QualEndTree","QualEndTree",$disabled,$onclick); ?>
                    </div>
                </div>

                <div class="row" style="padding-top:15px;">
                    <div class="col-md-2">
                        <label style="padding-left:0;" class="control-label" for="textinput">Active Status</label><span style="color:red"> *</span>
                        <? select_yesno("","QualStat","QualStat",$disabled,$onclick); ?>
                    </div>

                    <div class="col-md-1">
                        <input type="button" class="btn btn-primary btn-sm" name="BtnSave" id="BtnSave" onclick='ajax_combo3("ConfQualCapSchemaSave.php","#ConfQualCapSchema","#SaveMessage","",".body_overlay","SaveQualSchema");' value="Save" style="width:100%; margin-top:22px;" />
                    </div>

                    <div class="col-md-1">
                        <a href="DefMarksCapSchema.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:22px; width:100%;" /></a>
                    </div>
                </div>
            </div>
        </div>
        <!-- End Define Schema Master -->

        <div id="ShowSchemaList" class="table-responsive">
            <? require("ConfQualCapSchemaTbl.php"); ?>
        </div>
    </div>
    <input type="hidden" name="QualId" id="QualId" />
    <div id="SaveMessage"></div>
</form>
<script>
    $("#MCaptSchmId").val("<? echo $MCaptSchmId; ?>")
</script>
</body>
</html>