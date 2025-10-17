<?php
	require_once("../shared/shared_files.php");
?>
<!DOCTYPE html>
<html>
<body>
	<head>
		<style type="text/css">
			table thead tr {
				background-color:#d8d6d4;
			}
			table thead th {
				font-size:14px;
				padding:3px !important;
				padding-left:05px !important;
			}
			table tbody td {
				font-size:12px;
				padding:2px !important;
				padding-left:05px !important;
			}
			.astric { color: red; }
			.btn-sty { margin-top: 25px; width: 100%; }
			.text-center{text-align: center;}
			.text-left{ text-align: left; }
			.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
			.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}

		</style>
		<link rel="stylesheet" type="text/css" href="../bootstrap/css/bootstrap.css">
	</head>
	<form name="paymentlog" id="paymentlog" method="POST" class="form-group" enctype="multipart/form-data"> 
	<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
	<div class="container-fluid">
	<!-- Panel Start -->
	<div class="panel panel-default">
		<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
			<div class="row">
				<div class="col-md-6">
					<strong>Change Log Report</strong>
				</div>
			</div>
		</div>
		<div class="panel-body" >
			<!-- Line One Start -->
			<div class="row">
				<div class="form-group col-md-2 col-sm-12" id="DivFeeTyp">
					<label>Select Type <span class="astric">*</span></label><br>
					<select name="feeTyp" id="feeTyp" class="form-control" 
					onchange='ajax_combo3("PayResLogReportSave.php","#paymentlog","#AjaxResponse","",".body_overlay","feeTyp")'>
						<option value="">Select</option>
						<?php 
						$SqlFeeTyp = "SELECT CdCode,CdDesc FROM codes WHERE CdType='FormType' ORDER BY CdId";
						$ResFeeTyp = fexecute($SqlFeeTyp);
						while ($RowFeeTyp = farray_fetch($ResFeeTyp)) 
						{
							extract($RowFeeTyp);
							?><option value="<?php echo $CdCode; ?>" onchange='ajax_combo3("PayResLogReportSave.php","#paymentlog","#AjaxResponse","",".body_overlay","feesTyp")'><?php echo $CdDesc; ?></option><?php
						}
						?>
					</select>
				</div>
				<!-- Select Status -->
				<div class="form-group col-md-2 col-sm-12" id="DivPayStatus">
					<label>Record Update Type<span class="astric">*</span></label>
					<?php 
					$ArrUpdateTyp = ['1','2','3','4'];
					$ArrUpdateValue = ['Payment Gateway Response','Status Api','Excel Import Update','Student login update'];
					?>
					<select name="PayStat" id="PayStat" class="form-control" 
					onchange='ajax_combo3("PayResLogReportSave.php","#paymentlog","#AjaxResponse","",".body_overlay","From")'>
						<option value="">Select</option>
						<option value="All">All</option>
					<?php
					foreach ($ArrUpdateTyp as $key => $PayStat) 
					{
						?>
							<option value="<?php echo $PayStat; ?>">
								<?php echo $ArrUpdateValue[$key]; ?>
							</option>
						<?php
					}
					?>
					</select>
				</div>

				<!-- View Button -->
				<div class="form-group col-md-1 col-sm-12" id="DivViewBtn">
					<input class="btn btn-primary btn-sm btn-sty" type="button" name="View" value="View" onclick='ajax_combo3("PayResLogReportSave.php","#paymentlog","#PaymentData","",".body_overlay","View")'/>
				</div>

                <div class="form-group col-md-1" id="TdExportData">
                    <input class="btn btn-primary btn-sm" type="button" name="Excel" id="Excel" value="Excel" style="margin-top:25px; width:100%;" onclick='ToExcl();' disabled="disabled" />
                </div>
				<!-- Back Button -->
				<div class="form-group col-md-1 col-sm-12" id="DivBackBtn">
					<a href="univ_home.php"><input class="btn btn-danger btn-sm btn-sty" type="button" name="btn_back" value="Back"/></a>
				</div>
			</div>
			<!-- Line One End -->
		</div>
	</div>
	<div  id="AjaxResponse"> </div>
	<div id="PaymentData" class="table-responsive abc"></div>
	<!-- Pagination -->
	<input type="hidden" name="rowcount" id="rowcount" />
	<!-- Pagination -->
</div>
</form>
<script src="../js/jquery.min.js"></script>
<script src="../js/ajax_js.js"></script>
<script src="../js/bootstrap.min.js"></script>
<script src="../js/bootstrap.js"></script>
<script>

function getresult(Url,FormId,ResponseId,LoaderClass) {
        
        $.ajax({
            url: Url,
            type: "POST",
            data: $(FormId).serialize(),
            beforeSend: function(){$(LoaderClass).show();},
            success: function(data){
                $(ResponseId).html(data);
                $(LoaderClass).hide();
            },
            error: function() 
            {}          
        });
    }

function ToExcl()
{
    document.getElementById("paymentlog").target = "_blank";
    document.paymentlog.action = "PayResLogReportExl.php";
    document.paymentlog.submit();
}
</script>
</body>
</html>

<!-- UI PART -->

<?php
exit;
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");

?>
<!DOCTYPE html>
<html>
<body>
	<head>
		<style type="text/css">
			table thead tr {
				background-color:#d8d6d4;
			}
			table thead th {
				font-size:14px;
				padding:3px !important;
				padding-left:05px !important;
			}
			table tbody td {
				font-size:12px;
				padding:2px !important;
				padding-left:05px !important;
			}
			.astric { color: red; }
			.btn-sty { margin-top: 25px; width: 100%; }
			.text-center{text-align: center;}
			.text-left{ text-align: left; }
			.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
			.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}

		</style>
	</head>
	<form name="paymentlog" id="paymentlog" method="POST" class="form-group" enctype="multipart/form-data"> 
	<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
	<div class="container-fluid">
	<!-- Panel Start -->
	<div class="panel panel-default">
		<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
			<div class="row">
				<div class="col-md-6">
					<strong>Payment Response Log Report</strong>
				</div>
			</div>
		</div>
		<div class="panel-body" >
			<!-- Line One Start -->
			<div class="row">
				<div class="form-group col-md-2 col-sm-12" id="DivFeeTyp">
					<label>Select Type <span class="astric">*</span></label><br>
					<select name="feeTyp" id="feeTyp" class="form-control" 
					onchange='ajax_combo3("PayResLogReportSave.php","#paymentlog","#AjaxResponse","",".body_overlay","feeTyp")'>
						<option value="">Select</option>
						<?php 
						$SqlFeeTyp = "SELECT CdCode,CdDesc FROM codes WHERE CdType='FormType' ORDER BY CdId";
						$ResFeeTyp = fexecute($SqlFeeTyp);
						while ($RowFeeTyp = farray_fetch($ResFeeTyp)) 
						{
							extract($RowFeeTyp);
							?><option value="<?php echo $CdCode; ?>" onchange='ajax_combo3("PayResLogReportSave.php","#paymentlog","#AjaxResponse","",".body_overlay","feesTyp")'><?php echo $CdDesc; ?></option><?php
						}
						?>
					</select>
				</div>
				<!-- Select Status -->
				<div class="form-group col-md-2 col-sm-12" id="DivPayStatus">
					<label>Record Update Type<span class="astric">*</span></label>
					<?php 
					$ArrUpdateTyp = ['1','2','3','4'];
					$ArrUpdateValue = ['Payment Gateway Response','Status Api','Excel Import Update','Student login update'];
					?>
					<select name="PayStat" id="PayStat" class="form-control" 
					onchange='ajax_combo3("PayResLogReportSave.php","#paymentlog","#AjaxResponse","",".body_overlay","From")'>
						<option value="">Select</option>
						<option value="All">All</option>
					<?php
					foreach ($ArrUpdateTyp as $key => $PayStat) 
					{
						?>
							<option value="<?php echo $PayStat; ?>">
								<?php echo $ArrUpdateValue[$key]; ?>
							</option>
						<?php
					}
					?>
					</select>
				</div>
				<!-- Dates -->
				<!-- <div class="form-group col-md-2 col-sm-12" id="DivFromDate">
					<label>From Date <span class="astric">*</span></label>
					<input type="date" class="form-control" name="FromDate" id="FromDate" onchange='ajax_combo3("PayResLogReportSave.php","#paymentlog","#AjaxResponse","",".body_overlay","From")'>
				</div>
				<div class="form-group col-md-2 col-sm-12" id="DivToDate">
					<label>To Date <span class="astric">*</span></label>
					<input type="date" class="form-control" name="ToDate" id="ToDate" onchange='ajax_combo3("PayResLogReportSave.php","#paymentlog","#AjaxResponse","",".body_overlay","To")'>
				</div> -->
				<!-- Dates -->

				<!-- View Button -->
				<div class="form-group col-md-1 col-sm-12" id="DivViewBtn">
					<input class="btn btn-primary btn-sm btn-sty" type="button" name="View" value="View" onclick='ajax_combo3("PayResLogReportSave.php","#paymentlog","#PaymentData","",".body_overlay","View")'/>
				</div>

                <div class="form-group col-md-1" id="TdExportData">
                    <input class="btn btn-primary btn-sm" type="button" name="Excel" id="Excel" value="Excel" style="margin-top:25px; width:100%;" onclick='ToExcl();' disabled="disabled" />
                </div>
				<!-- Back Button -->
				<div class="form-group col-md-1 col-sm-12" id="DivBackBtn">
					<a href="univ_home.php"><input class="btn btn-danger btn-sm btn-sty" type="button" name="btn_back" value="Back"/></a>
				</div>
			</div>
			<!-- Line One End -->
		</div>
	</div>
	<div  id="AjaxResponse"> </div>
	<div id="PaymentData" class="table-responsive abc"></div>
	<!-- Pagination -->
	<input type="hidden" name="rowcount" id="rowcount" />
	<!-- Pagination -->
</div>
</form>
<script>

function getresult(Url,FormId,ResponseId,LoaderClass) {
        
        $.ajax({
            url: Url,
            type: "POST",
            data: $(FormId).serialize(),
            beforeSend: function(){$(LoaderClass).show();},
            success: function(data){
                $(ResponseId).html(data);
                $(LoaderClass).hide();
            },
            error: function() 
            {}          
        });
    }

function ToExcl()
{
    document.getElementById("paymentlog").target = "_blank";
    document.paymentlog.action = "PayResLogReportExl.php";
    document.paymentlog.submit();
}
</script>
</body>
</html>