<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
extract($_POST);
?>
<html>
<head>
<link rel="stylesheet" href="../css/styles.css">
<script src="../js/choosen.js"></script>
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
<script>
    function MsReport(mode)
    {
        document.getElementById("MarkSheetMaster").target = "_blank";
        document.MarkSheetMaster.action = "MarkSheetMasterReport.php?mode="+mode;
    }
</script>
</head>
<body>
<form method="post" name="MarkSheetMaster" id="MarkSheetMaster" autocomplete="off" class="form-group">
<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
                <div class="row">
                    <div class="form-group col-md-12" style="margin-bottom:0px;">
                        <strong>Mark Sheet Configuration</strong>
                        <button name="Entpdf" id="Entpdf" onclick='MsReport("pdf");' style="float: right;background-color: transparent; border: none;">
                            <i class="fa fa-file-pdf-o" aria-hidden="true" title="PDF" style="color:red; height: 15px; font-size: 18px;padding: 0px 5px;"></i>
                        </button>
                        <button name="excel" id="excel" onclick='MsReport("excel");' title="Excel" class="icon">
                            <i class="fa fa-file-excel-o" style="font-size: 18px;"></i>
                        </button>

                        <a href="MarkSheetConfig.php" ><input type="button" value="Define New Marksheet" style="float:right;" class="btn btn-primary btn-xs"></a>
                    </div>
                </div>
            </div>
            <div class="panel-body" style="background-color:#eeeeee;">
                <div id="FeesMasterTbl" class="col-md-10 col-md-offset-1">
                <? include("MarkSheetMasterTbl.php"); ?>
                </div>
            </div>
        </div>
    </div>
</div>
<div id="ShowMsg"></div>
</form>
</body>
</html>