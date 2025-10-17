<?php
ini_set("display_errors","0");
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$hod_login=$_SESSION['hroleid'];
$disabledP="";
if($sel_faculty=="")
{
	$disabledP="disabled";
}
if (SHOW_DIVISION=='False') 
{
?>
	<script type="text/javascript">
		$(document).ready(function(){
		    $('#div_division').css('display','none');
		    $('#div_dist').css('display','none');
		});
	</script>
<?
}
?>
<html>
<head>
<link rel="stylesheet" href="../css/styles.css">
<script src="../js/choosen.js"></script>
<script>
$(document).ready(function(){
  $("#myInput").on("keyup", function() {
    var value = $(this).val().toLowerCase();
    $("#myTable tr").filter(function() {
      $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
    });
  });
});
</script>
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
	.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: absolute;left: 0;top: 0;width: 100%;height: 100%;display: none;}
	.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
	.table-hover > tbody > tr:hover {
		background: #b9b0b0;
	}
	.text-left{text-align: left;}
.text-center{text-align: center;}
</style>
								
<script>
function print_cocolg()
{
	document.asign_cocolg.action="AssiCoClgReportPdf.php";
	return true;
}
function PrintExcel()
{
    document.asign_cocolg.action="AssiCoClgReportXl.php";
    return true;
}
</script>
</head>
<body onload="changeHashOnLoad();">
	<form id="asign_cocolg" name="asign_cocolg" method="POST" autocomplete="off">
		<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
		<div class="container-fluid" style="margin-top:-05px">
			<div class="panel panel-default">
				<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
					<div class="row">
						<div class="col-md-9"><strong>Assigned Courses Report</strong></div>
					
					<div class="col-md-1" style="width: 4%;">
	    				<label>Search</label>
	    			</div>
	    			<div class="col-md-2">
	    				<input style="height:22px; display: inline;" id="myInput" type="text" placeholder="Enter To Search..." class="form-control">
 					</div>
					</div>
				</div>
				<div class="panel-body" style="background-color:#EEEEEE;">
					<div class="row">
						<div class="col-md-2 form-group" id="td_session">
							<? 
							select_session("1","","","","form-control input-sm",$disabled,'return ajax_combo3("AssiCoClgReportSave.php","#asign_cocolg","#CourseList","",".body_overlay","session")'); 
							?>
						</div>
						
						<div class="col-md-1 form-group" style="margin-top: 25px;">
							<input style="width:100%" type="submit" name="btn_print" id="btn_print" class="btn btn-primary btn-sm" formtarget="_blank" value="Print" onclick="return print_cocolg();" disabled>
						</div>
						<div class="col-md-1 form-group" style="margin-top: 25px;">
							<input style="width:100%" type="submit" name="excel" id="excel" class="btn btn-primary btn-sm" formtarget="_blank" value="Excel" onclick="return PrintExcel();" disabled>
						</div>
					</div>
					
				</div>
				
			</div>
			<div id="CourseList" class="table_responsive">
			</div>
			<div id="SaveMsg"></div>
		</div>
	</form>
	<script type="text/javascript">
		$(".chosen").chosen();
	</script>
</body>
</html>