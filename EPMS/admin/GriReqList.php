<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$CgId=$_SESSION['CgId'];
$CfFcId=$_SESSION['CfFcId'];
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
    .Print{
	border: none;
    background-color: #f5f5f5;
	float: right;
	font-size: 20px;
	}
</style>
<script>
function ToPdf()
{
    document.getElementById("StudenG").target = "_blank";
    document.StudenG.action = "GriReqListPdf.php";
}
</script>
</head>
<body>
<form method="post" name="StudenG" id="StudenG" autocomplete="off" class="form-group" enctype="multipart/form-data">
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
                <div class="row">
                    <div class="form-group col-md-12" style="margin-bottom:0px;">
                        <strong>Grievance Request </strong>
                        <button  class="Print" name="Entpdf" id="Entpdf"  onclick='ToPdf();' ><i class="fa fa-file-pdf-o" aria-hidden="true" title="PDF" style="color:red;"></i></button>
                    </div>
					
                </div>
            </div> 
        </div>
        <div id="ShowGlist" class="table_responsive abc">
            <? require("GriReqListTbl.php"); ?>
        </div>
        <div id="SaveMsg"></div>
    </div>
</form>
</body>
</html>