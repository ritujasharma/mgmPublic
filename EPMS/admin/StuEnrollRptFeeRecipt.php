<?
$ShowHeader='1';
$ShowFooter='1';
require("../shared/shared_files.php");
?>

<!DOCTYPE html>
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
			.text-center{text-align: center;}
			.text-left{ text-align: left; }
			.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
			.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
		</style>

<link rel="stylesheet" href="../jquery_confirm/dist/jquery-confirm.min.css">
<script src="../jquery_confirm/dist/jquery-confirm.min.js"></script>
<script type="text/javascript">
$(document).ready(function (e) {
    $("#StuEnrollReport").on('submit',(function(e){
        e.preventDefault();
        var mobile = $("#mobile").val();
        var email = $("#email").val();
        if (mobile != '' || email != '')
        { 
	        $.ajax({
	            url: "StuEnrollRptFeeReciptSave.php?spcl_value=ShowStudList",
	            type: "POST",
	            data:  new FormData(this),
	            beforeSend: function() {
	                $('.body_overlay').show();
	            },
	            contentType: false,
	            processData:false,
	            success: function(response) {
	                $('.body_overlay').hide();
	                $('#ShowStudList').html(response);
	            }           
	        });
	    }
	    else
	    {
	    	alert('Please Enter Email/Mobile...!'); return false; 
	    }
    }));
});
</script>
    </head>
	<body>
		<form id="StuEnrollReport" name="StuEnrollReport" method="post" enctype="multipart/form-data" autocomplete="off" class="form-group">
			<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
			<div class="container-fluid">
				<!-- Panel Start -->
				<div class="panel panel-default">
					<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
						<div class="row">
							<div class="col-md-6">
								<strong>Student Enrollment Report ( Fees Receipt )</strong>
							</div>
							<div class="col-md-6">
								<button name="Entpdf" id="Entpdf"  onclick='ToPdf();' style="float: right;background-color: #ececec; border: #ededed; display:none;">
									<i class="fa fa-file-pdf-o" aria-hidden="true" title="PDF" style="color:red; height: 15px; font-size: 18px; float: right;"></i>
								</button>
							</div>
						</div>
					</div>
					<!-- Panel Body Start -->
					<div class="panel-body" style="background-color:#eeeeee;">
						<!-- Line One Start -->
						<div class="row">
							<div class="col-md-3">
								<input type="text" name="mobile" id="mobile" class="form-control input-sm" placeholder="Enter Mobile Number/Application ID">
							</div>
							<div class="col-md-1" style="width: 15px; padding: 5px 0px;"> OR </div>
							<div class="col-md-3">
								<input type="text" name="email" id="email" class="form-control input-sm" placeholder="Enter Email/Track ID">
							</div>
							<div class="col-md-1">
								<input class="btn btn-primary btn-sm" type="button" name="ShowList" id="ShowList" value="Search" style="width: 100%;" onclick='return ajax_combo3("StuEnrollRptFeeReciptSave.php","#StuEnrollReport","#ShowStudList","",".body_overlay","ShowStudList");'>
							</div>
							<div class="form-group col-md-1 col-sm-12" id="DivBackBtn">
								<a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="width:100%;" /></a>
							</div>
						</div>
						<!-- Line One End -->
					</div>
					<!-- Panel Body End -->
				</div>
				<!-- Panel End -->
				<div id="ShowStudList" class="table-responsive abc"></div>
			</div>
			<div id="SaveMessage"></div>

			<?php
				if($_GET['GetReceiptM']!='')
				{
					$SearchId=base64_decode($_GET['GetReceiptM']);
					$EleId = "mobile";
				}
				elseif($_GET['GetReceiptE']!='')
				{
					$SearchId=base64_decode($_GET['GetReceiptE']);
					$EleId = "email";
				}
				?>
				<script>
					setTimeout($("#<?php echo $EleId; ?>").val("<?php echo $SearchId; ?>"), 200);
					setTimeout(ajax_combo3("StuEnrollRptFeeReciptSave.php","#StuEnrollReport","#ShowStudList","",".body_overlay","ShowStudList"), 500);
				</script>
				<?php
			?>

		</form>
	</body>
</html>
