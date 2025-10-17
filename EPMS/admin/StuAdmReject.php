<?php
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
			.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
			.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
			#ShowStudList{
				height: 350px;
				overflow: auto;
			}
			/* For Fixed Header*/
			#myTable thead th{
				position: sticky;
				top: 0; /* Don't forget this, required for the stickiness */
				border: none !important;
			}
			.text-center{ text-align: center; }
			.text-left{ text-align: left; }
		</style>
		<script>
			function ToPdf()
			{
				document.getElementById("StuAdmCancel").target = "_blank";
				document.StuAdmCancel.action = "StuAdmCancelPdf.php";
				document.StuAdmCancel.submit();
			}
		</script>
<link rel="stylesheet" href="../jquery_confirm/dist/jquery-confirm.min.css">
<script src="../jquery_confirm/dist/jquery-confirm.min.js"></script>
</head>
<body>
	<form id="StuAdmCancel" name="StuAdmCancel" method="post" enctype="multipart/form-data" autocomplete="off" class="form-group">
		<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
		<div class="container-fluid">
			<!-- Panel Start -->
			<div class="panel panel-default">
				<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
					<div class="row">
						<div class="col-md-6">
							<strong>Cancel Student Registration</strong>
						</div>
						<!-- <div class="col-md-6">
							<button name="Entpdf" id="Entpdf"  onclick='ToPdf();' style="float: right;background-color: #FFF; border: #FFF; display:none;"><i class="fa fa-file-pdf-o" aria-hidden="true" title="PDF" style="color:red; height: 15px; font-size: 18px; float: right;"></i>
						</div> -->
					</div>
				</div>
				<!-- Panel Body Start -->
				<div class="panel-body" style="background-color:#eeeeee;">
					<!-- Line One Start -->
					<div class="row">
						<div class="form-group col-md-2 col-sm-12" id="DivSession">
							<? select_session("1","","","","form-control input-sm",$disabled,'ajax_combo3("StuAdmRejectSave.php","#StuAdmCancel","#ShowStudList","",".body_overlay","Session")',"1"); ?>
						</div>

	                    <div class="col-md-2 form-group" id="DivFaculty">
	                        <? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("StuAdmRejectSave.php","#StuAdmCancel","#DivCourse","",".body_overlay","Faculty")',"","","","1"); ?>
	                    </div>

	                    <div class="col-md-2">
	                        <div id="DivCourse">
	                            <? select_course(" and CfCoId=0","1","0","","form-control input-sm",$disabled,$ShowStudListFunc,'','','','1'); ?>
	                        </div>
	                    </div>
	                    <div class="col-md-2" id="DivBranch">
	                        <? select_branch("1","","","form-control input-sm",$disabled," and CfBrId=0",'ajax_combo3("StuAdmRejectSave.php","#StuAdmCancel","#DivExam","",".body_overlay","Branch");',"",'1',"1",""); ?>
	                    </div>
	                    <div class="col-md-2">
	                        <label for="textinput">Exam</label><span style="color:red"> *</span>
	                        <div id="DivExam">
	                            <?php 
	                                select_exam("1","","","form-control input-sm",$disabled,"",'ajax_combo3("StuAdmRejectSave.php","#StuAdmCancel","#SaveMessage","",".body_overlay","Exam");',$label,"","1");
	                            ?>
	                        </div>
	                    </div>
						<div class="form-group col-md-2 col-sm-12" id="DivFaculty">
							<label>Fees Paid/Unpaid <span style="color: red;">*</span></label>
							<select name="payTyp" id="payTyp" class="form-control input-sm" onchange='ajax_combo3("StuAdmRejectSave.php","#StuAdmCancel","#ShowStudList","",".body_overlay","feePayType");'>
								<option value="">Select</option>
								<option value="1">Paid</option>
								<?php 
								if(PARAM_CONFIG_MODE!='SSUHS')
								{
									?>
									<option value="0">Un-Paid</option>
									<?php 
								} 
								?>
							</select>
						</div>
						<div class="col-md-2">
	                        <!-- <input class="btn btn-success btn-sm" type="button" id="btn_cancelAdm" name="btn_cancelAdm" value="Cancel Admission" style="margin-top:25px; width:100%;" onclick='ajax_combo3("StuAdmRejectSave.php","#StuAdmCancel","#ShowStudList","",".body_overlay","AdmCancel")' disabled="disabled" /> -->
	                        <input class="btn btn-success btn-sm" type="button" id="btn_cancelAdm" name="btn_cancelAdm" value="Cancel Admission" style="margin-top:25px; width:100%;" onclick='CancelAdmission();' disabled="disabled" />
	                    </div>
						<div class="form-group col-md-1 col-sm-12" id="DivBackBtn">
							<a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:25px; width:100%;" /></a>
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
	</form>
	<script type="text/javascript">
		function CancelAdmission(argument) 
		{
			var typ = $("#payTyp").val();
			if (typ == 0) { var message = "Are You Sure To Un-approve Selected Students Admission?"; }
			else if (typ == 1) { var message = "Are You Sure To Cancel Selected Students Admission?"; }
		    $.confirm({
		        title: 'Confirm!',
		        content: message,
		        type: 'red',
		        buttons: 
		        {
		            Yes: function () {
		                <?php
		                $func = 'ajax_combo3("StuAdmRejectSave.php","#StuAdmCancel","#ShowStudList","",".body_overlay","AdmCancel")';
		                 echo $func; ?>
		            },
		            No: function () {
		                $("#btn_ActiveAdm").prop('disabled',false);
		            }
		        }
		    });
		}
	</script>
</body>
</html>
