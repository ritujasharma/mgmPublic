<!-- RegFeesOffline.php -->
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
			.text-middle{ vertical-align: middle !important; }
		</style>
		<script>
			// function ToPdf()
			// {
			// 	document.getElementById("StuEnrollReport").target = "_blank";
			// 	document.StuEnrollReport.action = "StuEnrollReportPdf.php";
			// 	document.StuEnrollReport.submit();
			// }
			function PrintExcel()
			{
			    document.getElementById("StuEnrollReport").target = "_blank";
				document.StuEnrollReport.action = "RegFeesOfflineExl.php";
				document.StuEnrollReport.submit();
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
								<strong>Add Registration Fees</strong>
							</div>
							<div class="col-md-6">
								<!-- <button name="Entpdf" id="Entpdf"  onclick='ToPdf();' style="float: right;background-color: #ececec; border: #ededed; display:none;">
									<i class="fa fa-file-pdf-o" aria-hidden="true" title="PDF" style="color:red; height: 15px; font-size: 18px; float: right;"></i>
								</button> -->
								<button type="button" onclick="return PrintExcel();" title="Excel" class="icon" id="excel">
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
								<? select_session("1","","","","form-control input-sm",$disabled,'ajax_combo3("RegFeesOfflineSave.php","#StuEnrollReport","#SaveMessage","",".body_overlay","Session")',"1"); ?>
							</div>

							<div class="form-group col-md-2 col-sm-12" id="DivFaculty">
								<? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("RegFeesOfflineSave.php","#StuEnrollReport","#SaveMessage","",".body_overlay","Faculty")',"","FacId","FacId","1"); ?>
							</div>

							<div class="form-group col-md-2 col-sm-12" id="DivCoLevel">
                        		<? select_level("","1","","","form-control input-sm",$disabled,"","","",'ajax_combo3("RegFeesOfflineSave.php","#StuEnrollReport","#DivCourse","",".body_overlay","CoLevel");',"1","","","","1"); ?>
							</div>

							<div class="form-group col-md-2 col-sm-12">
								<div id="DivCourse">
								<?
									$condition="where CfLevelId='$sel_level' and CfFcId='$FacId'";
									if($_SESSION['CgId']!='')
									{
										$condition=$condition." and CfCoId in (select CfCoId from cocolleges where SnNo='$sel_session' and CfIntkLvl='2' and CfCgId='$sel_college' and EntryStat='1')";
									}
									select_course($condition,"1","","","form-control input-sm",$disabled,'ajax_combo3("RegFeesOfflineSave.php","#StuEnrollReport","#DivBranch","",".body_overlay","Course");',"","","",'',$IsAcad,$IsExam,$IsBoth,"1",$AllId,$AllLabel,"1","1",$selectAllActive);
									$condition="";
								?>
								</div>
							</div>
							<? if($_SESSION['CgId']==''){?>
								<div class="form-group col-md-4 col-sm-12">
									<div id="DivCollege">
									<?
										$Condition=" where CfFcId like '%|$FacId|%' and CgId in (select CfCgId from cocolleges where SnNo='$sel_session' and CfIntkLvl='2' and CfCoId='$sel_course' and CfBrId='$sel_branch' and CfLevelId='$sel_level' and EntryStat='1')";
										select_college("1","","","form-control input-sm chosen",$disabled,$Condition,"",'ajax_combo3("RegFeesOfflineSave.php","#StuEnrollReport","#ShowStudList","",".body_overlay","ShowStudList");','',$AllId,$AllLabel,$IncludeCgCode,"","");
										$Condition="";
									?>
									</div>
								</div>
							<?}?>
							<div class="form-group col-md-2 col-sm-12"  id="DivBranch">
								<?php
								$BranCondi = " AND CfBrId='0'";
								select_branch("1","","","form-control input-sm",$disabled,$BranCondi,'ajax_combo3("RegFeesOfflineSave.php","#StuEnrollReport","#DivExam","",".body_overlay","Branch");',"",'',"1",""); ?>
							</div>

							<div class="form-group col-md-2 col-sm-12">
								<div id="DivExam"><? 
									select_exam("1","","","form-control input-sm",$disabled,$Condition,'ajax_combo3("RegFeesOfflineSave.php","#StuEnrollReport","#SaveMessage","",".body_overlay","Exam");',$label,"","0","");
									?>
								</div>
							</div>
							<div class="col-md-1">
		                        <input class="btn btn-success btn-sm" type="button" id="btnAdd" name="btnAdd" value="Save" style="margin-top:25px; width:100%;" onclick='ajax_combo3("RegFeesOfflineSave.php","#StuEnrollReport","#ShowStudList","",".body_overlay","SaveAll")' disabled="disabled">
		                    </div>
							<div class="col-md-1 col-sm-12">
								<input type="button" name="view" id="view" onclick='ajax_combo3("RegFeesOfflineSave.php","#StuEnrollReport","#ShowStudList","",".body_overlay","ShowStudList")' value="View" class="btn btn-info  btn-sm" style="margin-top:25px; width:100%;">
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
    $(".chosen").chosen();
</script>
	</body>
</html>
