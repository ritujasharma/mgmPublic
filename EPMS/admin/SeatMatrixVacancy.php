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
	document.SeatAllocationMatrix.action = "SeatMatrixVacancyPdf.php";
	document.SeatAllocationMatrix.submit();
}
function ToExcl()
{
    document.getElementById("SeatAllocationMatrix").target = "_blank";
    document.SeatAllocationMatrix.action = "SeatMatrixVacancyXsl.php";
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
		<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Seat Matrix Vacancy</strong>
            <i class="fa fa-circle" style="color:green;font-size: 15px;margin-right:5px;margin-left:500px;"> Color Indidcates Total Seats</i>
            <i class="fa fa-circle" style="color:red;font-size: 15px;"> Color Indidcates Total Vacant Seats</i>
            <button title="PDF" name="Entpdf" id="Entpdf"  onclick='ToPdf();' style="float: right;background-color: #ececec; border: #ededed;" disabled><i class="fa fa-file-pdf-o" aria-hidden="true" style="color:red; height: 15px; font-size: 18px; float: right;"></i></button>
            <button title="Excel" name="Entexcl" id="Entexcl"  onclick='ToExcl();' style="float: right;background-color: #ececec; border: #ededed;" disabled><i class="fa fa-file-excel-o" aria-hidden="true" style="color:green; height: 15px; font-size: 18px; float: right;"></i></button>
            <!-- <a href="SeatAllocationMatrixXsl.php?sel_college=$sel_college" style="float: right;padding-right: 5px; margin-bottom:0px;font-size: 20px;"><i class="fa fa-file-excel-o" aria-hidden="true"></i></a> -->
            
        </div>
		<div class="panel-body" style="background-color:#eeeeee;">
        <div class="row">
                <div class="form-group col-md-2" id="td_session">
                    <? select_session("1","","","","form-control input-sm",$disabled,'ajax_combo3("SeatMatrixVacancySave.php","#SeatAllocationMatrix","#td_faculty","",".body_overlay","td_faculty")'); ?>
                </div>
                <div class="form-group col-md-2" id="td_faculty">
                    <? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("SeatMatrixVacancySave.php","#SeatAllocationMatrix","#td_College","",".body_overlay","td_College")'); ?>
                </div>
                <div class="form-group col-md-4" id="td_College">
                    <? select_college("1","","","form-control input-sm chosen",$disabled,"","",'ajax_combo3("SeatMatrixVacancySave.php","#SeatAllocationMatrix","#ShowSeatMatrix","",".body_overlay","ShowSeatMatrix")'); ?>
                </div>
                <div class="col-md-2">
                    <input class="btn btn-primary btn-sm" type="Button" name="BtnSave" value="Save Seat Matrix" onclick='ajax_combo3("SeatMatrixVacancySave.php","#SeatAllocationMatrix","#SaveMessage","",".body_overlay","SaveSeatMatrix");' style="margin-top:22px; width:100%;" />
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