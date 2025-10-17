<?php
$ShowHeader='1';
$ShowFooter='1';
require("../shared/shared_files.php");

// To transfer wrongly admitted students ( for internal use only )
$Mode = $_GET['mode'];
if ($Mode == 'transfer') 
{
	$UserDep = "5";
	$SnUsrDep = $_SESSION['UserDeptVal'];
	$UsrRoleId = $_SESSION['UsrRoleId'];
	if (!in_array($UserDep, $SnUsrDep) OR $UsrRoleId != 'R2') 
	{
		// Only available for internal user
		echo "<center style='color:red;'>You Are Not Authorised Person To Access This Menu...!</center>";
		die();
	}
}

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
			.ExcelBtn
			{
				float: right;
			    margin-left: 10px;
			    border-radius: 0px;
			    font-size: 12px;
			    padding: 5px;
			}
			.text-center{text-align: center;}
			.text-left{ text-align: left; }
			.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
			.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
		</style>
		<script>
			function ToPdf()
			{
				document.getElementById("StuEnrollReport").target = "_blank";
				document.StuEnrollReport.action = "StuEnrollReportPdf.php";
				document.StuEnrollReport.submit();
			}
			function PrintExcel(type)
			{
			    document.getElementById("StuEnrollReport").target = "_blank";
				document.StuEnrollReport.action = "StuEnrollReportExl.php?ReportType="+type;
				document.StuEnrollReport.submit();
			}
			function ShowTransferedStudents()
			{
			    document.getElementById("StuEnrollReport").target = "_blank";
				document.StuEnrollReport.action = "StuEnrollTransfer.php";
				document.StuEnrollReport.submit();
			}
		</script>
<link rel="stylesheet" href="../css/styles.css">
<script src="../js/choosen.js"></script>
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
								<strong>Student Enrollment Report</strong>
							</div>
							<div class="col-md-6">
								<!-- <button name="Entpdf" id="Entpdf"  onclick='ToPdf();' style="float: right;background-color: #ececec; border: #ededed; display:none;">
									<i class="fa fa-file-pdf-o" aria-hidden="true" title="PDF" style="color:red; height: 15px; font-size: 18px; float: right;"></i>
								</button> -->
								<button type="button" onclick="return PrintExcel('all');" title="Excel" class="btn btn-info ExcelBtn">
									Regular Enrolled Student
								</button>
								<button type="button" onclick="return PrintExcel('single');" title="Excel" class="btn btn-info ExcelBtn" id="excel">
									Fresh/Lateral Enrolled Student
								</button>
							</div>
						</div>
					</div>
					<!-- Panel Body Start -->
					<div class="panel-body" style="background-color:#eeeeee;">
						<!-- Line One Start -->
						<div class="row">
							<div class="form-group col-md-2 col-sm-12" id="DivSession">
								<? select_session("1","","","","form-control input-sm",$disabled,'ajax_combo3("StuEnrollReportSave.php","#StuEnrollReport","#SaveMessage","",".body_overlay","Session")',"1"); ?>
							</div>

							<div class="form-group col-md-2 col-sm-12" id="DivFaculty">
								<? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("StuEnrollReportSave.php","#StuEnrollReport","#SaveMessage","",".body_overlay","Faculty")',"","FacId","FacId","1"); ?>
							</div>

							<div class="form-group col-md-2 col-sm-12" id="DivCoLevel">
                        		<? select_level("","1","","","form-control input-sm",$disabled,"","","",'ajax_combo3("StuEnrollReportSave.php","#StuEnrollReport","#DivCourse","",".body_overlay","CoLevel");',"1","","","","1"); ?>
							</div>

							<div class="form-group col-md-2 col-sm-12">
								<div id="DivCourse">
								<?
									$condition="where CfLevelId='$sel_level' and CfFcId='$FacId'";
									if($_SESSION['CgId']!='')
									{
										$condition=$condition." and CfCoId in (select CfCoId from cocolleges where SnNo='$sel_session' and CfIntkLvl='2' and CfCgId='$sel_college' and EntryStat='1')";
									}
									select_course($condition,"1","","","form-control input-sm",$disabled,'ajax_combo3("StuEnrollReportSave.php","#StuEnrollReport","#DivBranch","",".body_overlay","Course");',"","","",'',$IsAcad,$IsExam,$IsBoth,"1",$AllId,$AllLabel,"1","1",$selectAllActive);
									$condition="";
								?>
								</div>
							</div>
							<? if($_SESSION['CgId']==''){?>
								<div class="form-group col-md-4 col-sm-12">
									<div id="DivCollege">
									<?
										$Condition=" where CfFcId like '%|$FacId|%' and CgId in (select CfCgId from cocolleges where SnNo='$sel_session' and CfIntkLvl='2' and CfCoId='$sel_course' and CfBrId='$sel_branch' and CfLevelId='$sel_level' and EntryStat='1')";
										select_college("1","","","form-control input-sm chosen",$disabled,$Condition,"",'ajax_combo3("StuEnrollReportSave.php","#StuEnrollReport","#ShowStudList","",".body_overlay","ShowStudList");','',$AllId,$AllLabel,$IncludeCgCode,"","");
										$Condition="";
									?>
									</div>
								</div>
							<?}?>
							<div class="form-group col-md-2 col-sm-12"  id="DivBranch">
								<?php
								$BranCondi = " AND CfBrId='0'";
								select_branch("1","","","form-control input-sm",$disabled,$BranCondi,'ajax_combo3("StuEnrollReportSave.php","#StuEnrollReport","#DivExam","",".body_overlay","Branch");',"",'',"1",""); ?>
							</div>

							<div class="form-group col-md-2 col-sm-12">
								<div id="DivExam"><? 
									select_exam("1","","","form-control input-sm",$disabled,$Condition,'ajax_combo3("StuEnrollReportSave.php","#StuEnrollReport","#SaveMessage","",".body_overlay","Exam");',$label,"","0","");
									?>
								</div>
							</div>
							<div class="form-group col-md-1 col-sm-12" style="margin-top: 25px;">
								<input type="button" name="view" id="view" onclick='ajax_combo3("StuEnrollReportSave.php","#StuEnrollReport","#ShowStudList","",".body_overlay","ShowStudList")' value="View" class="form-control btn btn-info">
								<input type="hidden" name="Mode" id="Mode" value="<?php echo $Mode; ?>">
							</div>
						</div>
						<!-- Line One End -->
					</div>
					<!-- Panel Body End -->
				</div>
				<!-- Panel End -->

				<?php 
				if ($Mode == 'transfer') { ?>
				<!-- Seconf Panel Start -->
				<div class="panel panel-default">
					<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
						<div class="row">
							<div class="col-md-6">
								<strong>Transfer Student To</strong>
							</div>
						</div>
					</div>
					<!-- Panel Body Start -->
					<div class="panel-body" style="background-color:#eeeeee;">
						<!-- Line One Start -->
						<div class="row">
							<? if($_SESSION['CgId']==''){?>
								<div class="form-group col-md-4 col-sm-12">
									<div id="TransferDivCollege">
									<?
										$Condition=" where CfFcId like '%|$FacId|%' and CgId in (select CfCgId from cocolleges where SnNo='$sel_session' and CfIntkLvl='2' and CfCoId='$sel_course' and CfBrId='$sel_branch' and CfLevelId='$sel_level' and EntryStat='1')";
										select_college("1","","","form-control input-sm chosen",$disabled,$Condition,"",'ajax_combo3("StuEnrollReportSave.php","#StuEnrollReport","#TransferDivBranch","",".body_overlay","TransferBranch")','',$AllId,$AllLabel,$IncludeCgCode,"NewCollege","");
										$Condition="";
									?>
									</div>
								</div>
							<?}?>
							<div class="form-group col-md-2 col-sm-12"  id="TransferDivBranch">
								<?php
								$BranCondi = " AND CfBrId='0'";
								select_branch("1","","","form-control input-sm",$disabled,$BranCondi,'ajax_combo3("StuEnrollReportSave.php","#StuEnrollReport","#TransferDivExam","",".body_overlay","TransferExam")',"",'',"1","NewBranch"); ?>
							</div>

							<div class="form-group col-md-2 col-sm-12">
								<div id="TransferDivExam">
									<? 
									select_exam("1","","","form-control input-sm",$disabled,$Condition,'ajax_combo3("StuEnrollReportSave.php","#StuEnrollReport","#TransferStuMessage","",".body_overlay","NewExam")',$label,"NewExam","0","");
									?>
								</div>
							</div>
							<div class="form-group col-md-1 col-sm-12" style="margin-top: 25px;">
								<input type="button" name="transferStu" id="transferStu" onclick='ajax_combo3("StuEnrollReportSave.php","#StuEnrollReport","#TransferStuMessage","",".body_overlay","TransferStudents")' value="Transfer" class="form-control btn btn-primary btn-sm">
							</div>
							<div class="form-group col-md-2 col-sm-12" style="margin-top: 25px;">
								<input type="button" name="transferedStuList" id="transferedStuList" onclick='ShowTransferedStudents()' value="Show Transfered Students" class="form-control btn btn-success btn-sm">
							</div>
							<input type="hidden" name="Mode" id="Mode" value="<?php echo $Mode; ?>">
						</div>
						<!-- Line One End -->
					</div>
					<!-- Panel Body End -->
				</div>
				<!-- Seconf Panel End -->
				<?php } ?>
				<div id="ShowStudList" class="table-responsive abc"></div>
			</div>
			<div id="SaveMessage"></div>
			<div id="TransferStuMessage"></div>
		</form>
	<script>
		$(".chosen").chosen();
		function SelectAllStu()
		{
			var checkboxes = document.getElementsByName('Transfer[]');
			var button = document.getElementById('SelectAll');

			if(button.value == 'Select All'){
				button.value = 'Remove All';
				for (var i in checkboxes){
					checkboxes[i].checked = 'FALSE';
				}
			}
			else{
				button.value = 'Select All';
				for (var i in checkboxes){
					checkboxes[i].checked = '';
				}
			}
		}
	</script>
	<?php
	if ($Mode == 'transfer') 
	{
		?><script>$(".chosen").chosen();</script><?php
	}
	?>
</body>
</html>
