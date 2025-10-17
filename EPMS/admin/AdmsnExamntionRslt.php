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
	function ToPdf()
	{
		document.getElementById("AdmExmFrm").target = "_blank";
		document.AdmExmFrm.action = "AdmsnExamntionRsltPdf.php";
		document.AdmExmFrm.submit();
	}

	function CourseWisePdf()
	{
		document.getElementById("AdmExmFrm").target = "_blank";
		document.AdmExmFrm.action = "AdmsnExamCoursePdf.php";
		document.AdmExmFrm.submit();
	}

    function ToExcel()
	{
		document.getElementById("AdmExmFrm").target = "_blank";
		document.AdmExmFrm.action = "AdmsnExamntionRsltExcel.php";
		document.AdmExmFrm.submit();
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
<form name="AdmExmFrm" id="AdmExmFrm" method="POST" autocomplete="off" > 
<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
<div class="container-fluid">
<div class="panel panel-default">
<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
        <strong>Admission Examination Result Report</strong>
            <button name="Entpdf" id="Entpdf" title="PDF"  onclick='ToPdf();' style="float: right;background-color: #ececec; border: #ededed;" >
                <i class="fa fa-file-pdf-o" aria-hidden="true" style="color:red; height: 15px; font-size: 18px; float: right;"></i>
            </button>
            <button name="EntExcel" id="EntExcel" title="Excel"  onclick='ToExcel();' style="float: right;background-color: #ececec; border: #ededed;" >
                <i class="fa fa-file-excel-o" aria-hidden="true" style="color:green; height: 15px; font-size: 18px; float: right;"></i>
            </button>
        </div>
        <div class="panel-body" style="background-color:#EEEEEE;">
            <div class="row">
                <div class="col-md-2 form-group" id="DivSession">
                    <?
                        select_session("1","","","","form-control input-sm",$disabled,'ajax_combo3("AdmsnExamntionRsltSave.php","#AdmExmFrm","#ShowList","",".body_overlay","Session")',"1");
                    ?>
                </div>
                <div class="col-md-2 form-group" >
                    <div style="margin-top:25px;">
                        <input class="btn btn-primary btn-sm" type="button" name="Print" id="Print" value="Coursewise Report"  onclick="CourseWisePdf();">
						<!-- <input class="btn btn-primary btn-sm" type="button" name="Excel" id="Excel" value=" Excel"  onclick="ToExcel();"> -->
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
<?echo "".$AdmitedStudCount;?>
<!-- <span id="AdmitedStudCount"></span>
<div id="canvas-holder" style="width:40%">
    <canvas id="chart-area"></canvas>
    <canvas id="myChart" width="400" height="400"></canvas>
</div> -->

<script type="text/javascript">
		var randomScalingFactor = function() {
			return Math.round(Math.random() * 100);
		};

		var config = {
			type: 'doughnut',
			data: {
				datasets: [{
					data: [100,300],
					backgroundColor: [
						"#53e2a0", "#dcddc1", "#af342d", "#54120e", "#ed9268", "#e5e1a5", "#7842a5" ,"#b5a7a1", "#ff021b", "#14e0e0","#d2f2f2"
						
					],
					label: 'Dataset 1'
				}],
				labels: ["Admitted Students","Appeared Students"]
			},
			options: {
				responsive: true,
				legend: {
					position: 'top',
				},
				title: {
					display: true,
					text: 'Chart.js Doughnut Chart'
				},
				animation: {
					animateScale: true,
					animateRotate: true
				}
			}
		};

		window.onload = function() {
			var ctx = document.getElementById('chart-area').getContext('2d');
			window.myDoughnut = new Chart(ctx, config);
		};
    </script>
</form>
</body>
</html>