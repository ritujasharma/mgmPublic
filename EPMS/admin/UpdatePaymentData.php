<?php

$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$showStuId = $_GET['stuid'];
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

			#DivFileUpload,#DivViewUpload,#DivImportBtn,#DivPayStatus { display: none; }
			.ShowStu{ color: red; font-weight: bold; }
		</style>
	</head>
	<form name="updatePayment" id="updatePayment" method="POST" class="form-group" enctype="multipart/form-data"> 
	<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
	<div class="container-fluid">
	<!-- Panel Start -->
	<div class="panel panel-default">
		<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
			<div class="row">
				<div class="col-md-6">
					<strong>Update Payment Data</strong>
				</div>
			</div>
		</div>
		<div class="panel-body" >
			<!-- Line One Start -->
			<div class="row">
				<div class="form-group col-md-2 col-sm-12" id="DivFeeTyp">
					<label>Select Fees Type <span class="astric">*</span></label><br>
					<select name="feeTyp" id="feeTyp" class="form-control">
						<option value="">Select</option>
						<?php 
						$SqlFeeTyp = "SELECT CdCode,CdDesc FROM codes WHERE CdType='FormType' ORDER BY CdId";
						$ResFeeTyp = fexecute($SqlFeeTyp);
						while ($RowFeeTyp = farray_fetch($ResFeeTyp)) 
						{
							extract($RowFeeTyp);
							?><option value="<?php echo $CdCode; ?>" onchange='ajax_combo3("UpdatePaymentDataSave.php","#updatePayment","#AjaxResponse","",".body_overlay","feesTyp")'><?php echo $CdDesc; ?></option><?php
						}
						?>
					</select>
				</div>
				<div class="form-group col-md-2 col-sm-12" id="DivTable">
					<label>Select Table <span class="astric">*</span></label><br>
					<input type="radio" name="paymentTable" value="PaymentResponse"> Payment Response<br>
					<input type="radio" name="paymentTable" value="TempPayResUpdate"> Temp Payment Data
				</div>

				<div class="form-group col-md-1 col-sm-12" id="DivViewUpload">
					<label>View/Upload<span class="astric">*</span></label><br>
					<input type="radio" name="viewUpload" value="view" onchange='ajax_combo3("UpdatePaymentDataSave.php","#updatePayment","#DivPayStatus","",".body_overlay","StatusCombo")'> View<br>
					<input type="radio" name="viewUpload" value="import"> Import
				</div>
				<!-- File Upload -->
				<div class="form-group col-md-2 col-sm-12" id="DivFileUpload">
					<label>Upload CSV File <span class="astric">*</span></label>
					<input type="file" name="paymentCSV" id="paymentCSV" class="form-control">
				</div>
				<!-- Select Status -->
				<div class="form-group col-md-2 col-sm-12" id="DivPayStatus">
					<label>Select Payment Status<span class="astric">*</span></label>
					<?php 
					$SqlStatus = "SELECT DISTINCT(PayStat) FROM TempPayResUpdate";
					$ResStatus = fexecute($SqlStatus);
					?>
					<select name="PayStat" id="PayStat" class="form-control">
						<option value="">Select</option>
						<option value="All">All</option>
					<?php
					while ($RowStatus = farray_fetch($ResStatus)) 
					{
						extract($RowStatus);
						?><option value="<?php echo $PayStat; ?>"><?php echo $PayStat; ?></option><?php
					}
					?>
					</select>
				</div>
				<!-- Dates -->
				<div class="form-group col-md-2 col-sm-12" id="DivFromDate">
					<label>From Date <span class="astric">*</span></label>
					<input type="date" class="form-control" name="FromDate" id="FromDate" onchange='ajax_combo3("UpdatePaymentDataSave.php","#updatePayment","#AjaxResponse","",".body_overlay","From")'>
				</div>
				<div class="form-group col-md-2 col-sm-12" id="DivToDate">
					<label>To Date <span class="astric">*</span></label>
					<input type="date" class="form-control" name="ToDate" id="ToDate" onchange='ajax_combo3("UpdatePaymentDataSave.php","#updatePayment","#AjaxResponse","",".body_overlay","To")'>
				</div>
				<!-- Dates -->

				<!-- View Button -->
				<div class="form-group col-md-1 col-sm-12" id="DivViewBtn">
					<input class="btn btn-primary btn-sm btn-sty" type="button" name="View" value="View" onclick='ajax_combo3("UpdatePaymentDataSave.php","#updatePayment","#PaymentData","",".body_overlay","View")'/>
				</div>

				<!-- Update Button -->
				<div class="form-group col-md-1 col-sm-12" id="DivUpdateBtn">
					<input type="button" name="UpPayData" value="Update" class="btn btn-success btn-sm btn-sty" onclick='ajax_combo3("UpdatePaymentDataSave.php","#updatePayment","#AjaxResponse","",".body_overlay","UpdatePayResTable")'>
				</div>

				<!-- Import Button -->
				<div class="form-group col-md-1 col-sm-12" id="DivImportBtn">
					<input type="button" class="btn btn-primary btn-sm btn-sty" name="BtnImport" id="BtnImport" value="Import CSV" onclick='CSVUpload()'>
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
	<input type="hidden" name="stuIdShow" id="stuIdShow" value="<?php echo $showStuId; ?>">
</div>
</form>
<script>
	// select table
$( "input[name='paymentTable']" ).change(function()
{
  	var type = $(this).val();
  	// alert(type);
  	if (type == 'TempPayResUpdate') 
  	{ 
  		var arrHide = ['#DivFromDate','#DivToDate','#DivPayStatus'];
		$(arrHide).each(function(i){ $(arrHide[i]).hide(); });

		var arrShow = ['#DivViewUpload','#DivViewUpload'];
		$(arrShow).each(function(i){ $(arrShow[i]).show(); });

  		$("input[name='viewUpload']").prop('checked', false);
  		$("#FromDate").val("");$("#ToDate").val("");
  		$("#AjaxResponse").empty();$("#PaymentData").empty();
  	}
  	else
  	{
  		// console.log( arrHide[i] );
  		var arrHide = ['#DivViewUpload','#DivFileUpload','#DivPayStatus','#DivImportBtn'];
		$(arrHide).each(function(i){ $(arrHide[i]).hide(); });

		var arrShow = ['#DivFromDate','#DivToDate','#DivViewBtn','#DivUpdateBtn'];
		$(arrShow).each(function(i){ $(arrShow[i]).show(); });

  		$("input[name='viewUpload']").prop('checked', false);
  		$("#AjaxResponse").empty();$("#PaymentData").empty();
  	}
});
$( "input[name='viewUpload']" ).change(function()
{
  	var type = $(this).val();
  	// alert(type);
  	if (type == 'view') 
  	{ 
  		$("input[name='paymentCSV']").val("");$("#PayStat").val([]);
  		var arrHide = ['#DivFileUpload','#DivImportBtn'];
		$(arrHide).each(function(i){ $(arrHide[i]).hide(); });

		var arrShow = ['#DivViewBtn','#DivUpdateBtn','#DivPayStatus'];
		$(arrShow).each(function(i){ $(arrShow[i]).show(); });
		$("#AjaxResponse").empty();
  	}
  	else
  	{
  		$("input[name='paymentCSV']").val("");$("#PayStat").val([]);
  		var arrHide = ['#DivViewBtn','#DivUpdateBtn','#DivPayStatus'];
		$(arrHide).each(function(i){ $(arrHide[i]).hide(); });

		var arrShow = ['#DivFileUpload','#DivImportBtn'];
		$(arrShow).each(function(i){ $(arrShow[i]).show(); });
		$("#AjaxResponse").empty();$("#PaymentData").empty();
  	}
});
function CSVUpload(SaveContinue)
{
	$.ajax({
	    url: "UpdatePaymentDataSave.php?spcl_value=CSVUpload&del_id="+SaveContinue,
	    type: "POST",
	    data:  new FormData($('#updatePayment')[0]),
	    beforeSend: function() {
	        $('.body_overlay').show();
	    },
	    contentType: false,
	    processData:false,
	    success: function(response) {
	        $('#AjaxResponse').html(response);
	        $('.body_overlay').hide();
	    }           
	});
}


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
</script>
</body>
</html>