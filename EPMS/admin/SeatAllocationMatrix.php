<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
?>
<html>
<head>
<link rel="stylesheet" href="../css/styles.css">
<script src="../js/choosen.js"></script>
<script>
function ToPdf()
{
	document.getElementById("SeatAllocationMatrix").target = "_blank";
	document.SeatAllocationMatrix.action = "SeatAllocationMatrixPdf.php";
	document.SeatAllocationMatrix.submit();
}
function ToExcl()
{
    document.getElementById("SeatAllocationMatrix").target = "_blank";
    document.SeatAllocationMatrix.action = "SeatAllocationMatrixXsl.php";
    document.SeatAllocationMatrix.submit();
}
</script>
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
</head>
<body>
<form method="post" name="SeatAllocationMatrix" id="SeatAllocationMatrix" autocomplete="off" class="form-group">
<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
<div class="container-fluid">
  	<div class="panel panel-default">
		<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Seat Allocation Matrix</strong></div>
		<div class="panel-body" style="background-color:#eeeeee;">
        <div class="row">
                <div class="form-group col-md-2" id="TdSession">
                    <? select_session("1","","","","form-control input-sm",$disabled,'ajax_combo3("SeatAllocationMatrixSave.php","#SeatAllocationMatrix","#SaveMessage","",".body_overlay","AdmMode")',"1"); ?>
                </div>
                <div class="form-group col-md-2" id="TdAdmMode">
					<? SelectCodes("","1","form-control input-sm","AdmModeType",'return ajax_combo3("SeatAllocationMatrixSave.php","#SeatAllocationMatrix","#TdAdmModeType","",".body_overlay","AdmModeChild");',$compl,"Admission Mode<font color='red'>*</font>","ADM_TYPE"); ?>
				</div>
				<div class="form-group col-md-3" id="TdAdmModeType">
					<? SelectAdmModeType($condition,'1',"form-control input-sm","AdmModeId",'ajax_combo3("SeatAllocationMatrixSave.php","#SeatAllocationMatrix","#TdFaculty","",".body_overlay","TdFaculty")','1',"Admission Mode Child") ?>
				</div>
                <div class="form-group col-md-2" id="TdFaculty">
                    <? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("SeatAllocationMatrixSave.php","#SeatAllocationMatrix","#TdCollege","",".body_overlay","TdCollege")',"","","","1"); ?>
                </div>
                <div class="form-group col-md-3" id="TdCollege">
                    <? select_college("1","","","form-control input-sm chosen",$disabled,"","",'ajax_combo3("SeatAllocationMatrixSave.php","#SeatAllocationMatrix","#ShowSeatMatrix","",".body_overlay","ShowSeatMatrix")','1'); ?>
                </div>
                <div class="col-md-2">
                    <input class="btn btn-primary btn-sm" type="Button" name="BtnSave" value="Save Seat Matrix" onclick='ajax_combo3("SeatAllocationMatrixSave.php","#SeatAllocationMatrix","#SaveMessage","",".body_overlay","SaveSeatMatrix");' style="margin-top:22px; width:100%;" />
                </div>
                <div class="col-md-1">
                     <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:22px; width:100%;" /></a>
                </div>
            </div>
		</div>
	</div>
</div>
<div class="col-md-12" id="ShowSeatMatrix">
</div>

<div class="col-md-12" id="SaveMessage">
</div>
</form>
</body>
</html>
<script type="text/javascript">
    $(".chosen").chosen();
</script>