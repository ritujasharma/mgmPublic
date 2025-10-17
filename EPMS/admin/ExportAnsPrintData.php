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
<script>
function ToExcl()
{
    document.getElementById("ExportAnsPrintData").target = "_blank";
    document.ExportAnsPrintData.action = "ExportAnsPrintDataExcel.php";
    document.ExportAnsPrintData.submit();
}
</script>
</head>
<body>
<form method="post" name="ExportAnsPrintData" id="ExportAnsPrintData" autocomplete="off" class="form-group">
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Answersheet Printing Data Generation</strong></div>
            <div class="panel-body" style="background-color:#eeeeee;">
                <div class="row">
                    <div class="form-group col-md-2">
                        <? select_session("1","","","","form-control input-sm",$disabled,'return ajax_combo3("ExportAnsPrintDataSave.php","#ExportAnsPrintData","#TdExmName","",".body_overlay","Session");','1'); ?>
                    </div>

                    <div class="form-group col-md-3" id="TdExmName">
                        <? select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("ExportAnsPrintDataSave.php","#ExportAnsPrintData","#TdFaculty","",".body_overlay","Faculty")','','1'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdFaculty">
					    <? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("ExportAnsPrintDataSave.php","#ExportAnsPrintData","#ShowData","",".body_overlay","ExamName")',"","","","1"); ?>
				    </div>

                    <div class="form-group col-md-2" id="TdGenerateData">
                        <input class="btn btn-primary btn-sm" type="button" name="BtnGenData" id="BtnGenData" value="Generate Data" style="margin-top:25px; width:100%;" onclick='return ajax_combo3("ExportAnsPrintDataSave.php","#ExportAnsPrintData","#ShowData","",".body_overlay","GenerateData");'/>
                    </div>
                    <div class="form-group col-md-2" id="TdExportData">
                        <input class="btn btn-primary btn-sm" type="button" name="ExportData" id="ExportData" value="Export Data" style="margin-top:25px; width:100%;" onclick='ToExcl();'/>
                    </div>
                    <div class="form-group col-md-1" id="DivBackBtn">
                        <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:25px; width:100%;" /></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div id="ShowData">
    </div>
</form>
</body>
</html>
<script>
$("#BtnGenData").attr("disabled",true);
$("#ExportData").attr("disabled",true);
</script>