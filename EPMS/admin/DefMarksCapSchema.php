<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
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
    // document.getElementById("DefMarksCapSchema").target = "_blank";
    // document.DefMarksCapSchema.action = "DefMarksCapSchemaPdf.php";
    // document.DefMarksCapSchema.submit();
}
</script>
</head>
<body>
<form method="post" name="DefMarksCapSchema" id="DefMarksCapSchema" autocomplete="off">
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <!-- Start Define Schema Master -->
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Define Marks Capturing Schema</strong>
                <!-- <button name="Entpdf" id="Entpdf"  onclick='ToPdf();' style="float: right;background-color: #ececec; border: #ededed;" disabled><i class="fa fa-file-pdf-o" aria-hidden="true" style="color:red; height: 15px; font-size: 18px; float: right;"></i></button> -->
            </div>
            <div class="panel-body" style="background-color:#eeeeee; font-size:14px !important;">
                <div class="row">
                    <div class="col-md-4">
                        <label style="padding-left:0;" class="control-label" for="textinput">Schema Name</label><span style="color:red"> *</span>
                        <input class="form-control input-sm" type="text" id="MCaptSchmName" name="MCaptSchmName" />
                    </div>

                    <div class="col-md-4">
                        <label style="padding-left:0;" class="control-label" for="textinput">Schema Description</label><span style="color:red"> *</span>
                        <input class="form-control input-sm" type="text" id="MCaptSchmDesc" name="MCaptSchmDesc" />
                    </div>

                    <div class="col-md-2">
                        <label style="padding-left:0;" class="control-label" for="textinput">Active Status</label><span style="color:red"> *</span>
                        <? select_yesno("","MCaptSchmStat","MCaptSchmStat",$disabled,$onclick); ?>
                    </div>

                    <div class="col-md-1">
                        <input type="button" class="btn btn-primary btn-sm" name="BtnSchemaSave" id="BtnSchemaSave" onclick='ajax_combo3("DefMarksCapSchemaSave.php","#DefMarksCapSchema","#SaveMessage","",".body_overlay","SaveSchema");' value="Save" style="width:100%; margin-top:22px;" />
                    </div>

                    <div class="col-md-1">
                        <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:22px; width:100%;" /></a>
                    </div>
                </div>
            </div>
        </div>
        <!-- End Define Schema Master -->

        <div id="ShowSchemaList" class="table-responsive">
            <? require("DefMarksCapSchemaTbl.php"); ?>
        </div>
    </div>
    <div id="SaveMessage"></div>
</form>
</body>
</html>