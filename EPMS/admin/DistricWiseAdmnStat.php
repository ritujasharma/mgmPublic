<?php
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$CgId=$_SESSION['CgId'];
$CfFcId=$_SESSION['CfFcId'];
?>
<!DOCTYPE html>
<html>
<head>
<!-- <script src="../js/jquery.min.js"></script> -->
<script src="../js/ajax_js.js"></script>
<link rel="stylesheet" href="../css/styles.css">
<script src="../js/choosen.js"></script>
<script src="../../../dist/2.8.0/Chart.min.js" type="817b45f173c2eb666c514818-text/javascript"></script>
<script src="../utils.js" type="817b45f173c2eb666c514818-text/javascript"></script>
<script src="../DashJs/Charts.min.js"></script>
<script src="../DashJs/utils.js"></script>
<script>

    function ToExcel()
	{
		document.getElementById("MyForm").target = "_blank";
		document.MyForm.action = "DistrictWiseCount.php";
		document.MyForm.submit();
	}
	
</script>
<style>
.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
.BunddleInput {
    width: 85px!important;
    height: 20px!important;
}

canvas {
		-moz-user-select: none;
		-webkit-user-select: none;
		-ms-user-select: none;
	}
</style>
</head>
<body>
<form name="MyForm" id="MyForm" method="POST" autocomplete="off" > 
<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
<div class="container-fluid">
<div class="panel panel-default">
<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
        <strong>Districtwise Admissions Statistics Report</strong>
            <!-- <button name="EntExcel" id="EntExcel" title="Excel"  onclick='ToExcel();' style="float: right;background-color: #ececec; border: #ededed;" >
                <i class="fa fa-file-excel-o" aria-hidden="true" style="color:green; height: 15px; font-size: 18px; float: right;"></i>
            </button> -->
        </div>
        <div class="panel-body" style="background-color:#EEEEEE;">
            <div class="row">
                <div class="col-md-2 form-group" id="DivSession">
                    <?
                        select_session("1","","","","form-control input-sm",$disabled,'ajax_combo3("DistricWiseAdmnStatSave.php","#MyForm","#ShowList","",".body_overlay","Session")',"1");
                    ?>
                </div>
                <div class="col-md-2 form-group" >
                    <div style="margin-top:25px;">
                        <input class="btn btn-primary btn-sm" type="button" name="Print" id="Print" value="Export"  onclick="ToExcel();">
                        <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back"  /></a>
                    </div>
                </div>
            </div>
        </div>
</div>
</div>
    <div id="ShowList" class="table-responsive abc">
    </div>
</div>

</form>
</body>
</html>