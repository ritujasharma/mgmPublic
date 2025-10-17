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
		<script>
			function ToPdf()
			{
				document.getElementById("StuAdmCancel").target = "_blank";
				document.StuAdmCancel.action = "StuAdmCancelPdf.php";
				document.StuAdmCancel.submit();
			}
			function PrintExcel()
			{
			    document.getElementById("StuAdmCancel").target = "_blank";
				document.StuAdmCancel.action = "StuAdmCancelExl.php";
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
								<strong>Admission Canceled List</strong>
							</div>
							<div class="col-md-6">
								<!-- <button name="Entpdf" id="Entpdf"  onclick='ToPdf();' style="float: right;background-color: #ececec; border: #ededed; display:none;">
									<i class="fa fa-file-pdf-o" aria-hidden="true" title="PDF" style="color:red; height: 15px; font-size: 18px; float: right;"></i>
								</button> -->
								<button type="submit" onclick="return PrintExcel();" title="Excel" class="icon" id="excel"  style="display: none;">
									<i class="fa fa-file-excel-o" style="font-size: 22px;"></i>
								</button>
							</div>
						</div>
					</div>
					<!-- Panel Body Start -->
					<div class="panel-body" style="background-color:#eeeeee;">
						<!-- Line One Start -->
						<div class="row">
							<div class="form-group col-md-2 col-sm-12" id="DivSession">
								<? select_session("1","","","","form-control input-sm",$disabled,'ajax_combo3("StuAdmRejectListSave.php","#StuAdmCancel","#SaveMessage","",".body_overlay","Session")',"1"); ?>
							</div>

							<div class="form-group col-md-2 col-sm-12" id="DivFaculty">
								<? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("StuAdmRejectListSave.php","#StuAdmCancel","#DivCourse","",".body_overlay","Faculty")',"","FacId","FacId","1"); ?>
							</div>

							<div class="form-group col-md-2 col-sm-12">
								<div id="DivCourse">
								<?php
									$condition="where CfLevelId='$sel_level' and CfFcId='$FacId'";
									if($_SESSION['CgId']!='')
									{
										$condition=$condition." and CfCoId in (select CfCoId from cocolleges where SnNo='$sel_session' and CfIntkLvl='2' and CfCgId='$sel_college' and EntryStat='1')";
									}
									select_course($condition,"1","","","form-control input-sm",$disabled,'ajax_combo3("StuAdmRejectListSave.php","#StuAdmCancel","#DivBranch","",".body_overlay","Course");',"","","",'1',$IsAcad,$IsExam,$IsBoth,"1",$AllId,$AllLabel,"1","1",$selectAllActive);
									$condition="";
								?>
								</div>
							</div>
							<div class="form-group col-md-2 col-sm-12" id="DivFaculty">
								<label>Fees Paid/Unpaid <span style="color: red;">*</span></label>
								<select name="payTyp" id="payTyp" class="form-control input-sm" onchange='ajax_combo3("StuAdmRejectListSave.php","#StuAdmCancel","#ShowStudList","",".body_overlay","ShowStudList");'>
									<option value="">Select</option>
									<option value="1">Paid</option>
									<option value="0">Un-Paid</option>
								</select>
							</div>
							<div class="col-md-2">
		                       <!--  <input class="btn btn-success btn-sm" type="button" id="btn_ActiveAdm" name="btn_ActiveAdm" value="Active Admission" style="margin-top:25px; width:100%;" onclick='ajax_combo3("StuAdmRejectListSave.php","#StuAdmCancel","#SaveMessage","",".body_overlay","AdmActive")' disabled="disabled" /> -->
		                        <input class="btn btn-success btn-sm" type="button" id="btn_ActiveAdm" name="btn_ActiveAdm" value="Active Admission" style="margin-top:25px; width:100%;" onclick='Approve();' disabled="disabled" />
		                    </div>
							<!-- <div class="form-group col-md-1 col-sm-12" style="margin-top: 25px;">
								<input type="button" name="view" id="view" onclick='ajax_combo3("StuAdmRejectListSave.php","#StuAdmCancel","#ShowStudList","",".body_overlay","ShowStudList")' value="View" class="form-control btn btn-info">
							</div> -->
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
			function Approve(argument) 
			{
			    $.confirm({
			        title: 'Confirm!',
			        content: 'Are You Sure To Active Students?',
			        type: 'red',
			        buttons: 
			        {
			            Yes: function () {
			                <?php
			                $func = 'ajax_combo3("StuAdmRejectListSave.php","#StuAdmCancel","#SaveMessage","",".body_overlay","ActiveStudent");';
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
