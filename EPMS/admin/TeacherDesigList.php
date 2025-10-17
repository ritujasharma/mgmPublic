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
				font-size:13px;
				padding:2px !important;
				padding-left:05px !important;
			}
			.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
			.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
		</style>
		<script>
			function ToPdf()
			{
				document.getElementById("TeacherDesigList").target = "_blank";
				document.TeacherDesigList.action = "TeacherDesigListPdf.php";
				document.TeacherDesigList.submit();
			}
			function ToExcel()
			{
				document.getElementById("TeacherDesigList").target = "_blank";
				document.TeacherDesigList.action = "TeacherDesigListXsl.php";
				document.TeacherDesigList.submit();
			}
		</script>
<link rel="stylesheet" href="../jquery_confirm/dist/jquery-confirm.min.css">
<script src="../jquery_confirm/dist/jquery-confirm.min.js"></script>

    </head>
	<body>
		<form id="TeacherDesigList" name="TeacherDesigList" method="post" enctype="multipart/form-data" autocomplete="off" class="form-group">
			<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
			<div class="container-fluid">
				<!-- Panel Start -->
				<div class="panel panel-default">
					<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
						<div class="row">
							<div class="col-md-6">
								<strong>Teacher Address List</strong>
							</div>
							<div class="col-md-6">
								<button name="Entpdf" id="Entpdf"  onclick='ToPdf();' style="float: right;background-color: #ececec; border: #ededed; display:none;">
									<i class="fa fa-file-pdf-o" aria-hidden="true" title="PDF" style="color:red; height: 15px; font-size: 18px; float: right;"></i>
								</button>
								
								<button class="Print" id="Print" type="submit" onclick="ToExcel();" title="Excel" style="float: right;background-color: #ececec; border: #ededed; height: 15px; font-size: 18px; display:none;"><i class="fa fa-file-excel-o"></i></button>
								
							</div>
						</div>
					</div>
					<!-- Panel Body Start -->
					<div class="panel-body" style="background-color:#eeeeee;">
						<!-- Line One Start -->
						<div class="row">
							<div class="form-group col-md-2 col-sm-12" id="DivSession">
								<? select_session("1","","","","form-control input-sm",$disabled,'ajax_combo3("TeacherDesigListSave.php","#TeacherDesigList","#DivDivision","",".body_overlay","Session")',"1"); ?>
							</div>	

							<div class="form-group col-md-2 col-sm-12" id="DivDivision">
								<? select_division("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("TeacherDesigListSave.php","#TeacherDesigList","#DivDistrict","",".body_overlay","Division")',"sel_division","sel_division","1"); ?>
							</div>

							<div class="form-group col-md-2 col-sm-12" id="DivDistrict">
								<? select_district("1",$required,$size,"form-control input-sm",$disabled,'0','ajax_combo3("TeacherDesigListSave.php","#TeacherDesigList","#DivFaculty","",".body_overlay","District")',$dependant,"CfDsId",$sel_division,"","CfDsId","0"); ?>
							</div>

							<div class="form-group col-md-2 col-sm-12" id="DivFaculty">
								<? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("TeacherDesigListSave.php","#TeacherDesigList","#ShowStudList","",".body_overlay","Faculty")',"","FacId","FacId","1"); ?>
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
			</div>

		</form>
				<div id="ShowStudList" class="table-responsive"></div>
	</body>
</html>
