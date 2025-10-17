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
			.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
			.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
		</style>
		<script>
			function To_TabStudRegForm(StuUniqId,Mode)
			{
				// document.getElementById("DirectStudentEnrollment").target = "_blank";
				var SubQueryString='';
				if(Mode!='')
				{  
					var SubQueryString="&DPA="+Mode;
				}
				document.DirectStudentEnrollment.action="TabStudRegForm.php?A="+StuUniqId+SubQueryString;
				document.DirectStudentEnrollment.submit();
			}

			function ToPdf()
			{
				document.getElementById("DirectStudentEnrollment").target = "_blank";
				document.DirectStudentEnrollment.action = "TabStudRegFormBulkPdf.php";
				document.DirectStudentEnrollment.submit();
			}

			function FormAPdf()
			{
				document.getElementById("DirectStudentEnrollment").target = "_blank";
				document.DirectStudentEnrollment.action = "FormAReport.php";
				document.DirectStudentEnrollment.submit();
			}

			function FormBPdf()
			{
				document.getElementById("DirectStudentEnrollment").target = "_blank";
				document.DirectStudentEnrollment.action = "FormBReport.php";
				document.DirectStudentEnrollment.submit();
			}

			function ToExcel()
			{
				document.getElementById("DirectStudentEnrollment").target = "_blank";
				document.DirectStudentEnrollment.action = "TabStudRegFormBulkXml.php";
				document.DirectStudentEnrollment.submit();
			}
			function ToExcel1()
			{
				document.getElementById("DirectStudentEnrollment").target = "_blank";
				document.DirectStudentEnrollment.action = "TabStudRegFormBulkPending.php";
				document.DirectStudentEnrollment.submit();
			}
			
			function ToExcelEn()
			{
				document.getElementById("DirectStudentEnrollment").target = "_blank";
				document.DirectStudentEnrollment.action = "TabStudRegFormBulkXmlNew.php?status=En";
				document.DirectStudentEnrollment.submit();
			}

			function ToExcelAdm()
			{
				document.getElementById("DirectStudentEnrollment").target = "_blank";
				document.DirectStudentEnrollment.action = "TabStudRegFormBulkXmlNew.php?status=Adm";
				document.DirectStudentEnrollment.submit();
			}

			function ToExcelEx()
			{
				document.getElementById("DirectStudentEnrollment").target = "_blank";
				document.DirectStudentEnrollment.action = "TabStudRegFormBulkXmlNew.php?status=Ex";
				document.DirectStudentEnrollment.submit();
			}
			function PendingSubmisiion()
			{
				document.getElementById("DirectStudentEnrollment").target = "_blank";
				document.DirectStudentEnrollment.action = "TabStudRegFormBulkPending.php";
				document.DirectStudentEnrollment.submit();
			}
			function PrintPdf()
			{
				document.getElementById("DirectStudentEnrollment").target = "_blank";
				document.DirectStudentEnrollment.action = "BulkEnrollFormPdf.php";
				document.DirectStudentEnrollment.submit();
			}
			
			function del_Stud(StuUniqId)
			{
			$.confirm({
			icon: 'fa fa-trash',
			title: 'Delete',
			content: 'Are You Sure?',
			type: 'red',
			typeAnimated: true,
			buttons: {
				yes: function () {
					ajax_combo3('DirectStudentEnrollmentSave.php','#DirectStudentEnrollment','#ShowStudList','#DelMsg','.body_overlay','DeleteStud',StuUniqId);
				},
				cancel: function () {
				}
			}
			});
			}
		</script>
<link rel="stylesheet" href="../jquery_confirm/dist/jquery-confirm.min.css">
<script src="../jquery_confirm/dist/jquery-confirm.min.js"></script>

    </head>
	<body>
		<form id="DirectStudentEnrollment" name="DirectStudentEnrollment" method="post" enctype="multipart/form-data" autocomplete="off" class="form-group">
			<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
			<div class="container-fluid">
				<!-- Panel Start -->
				<div class="panel panel-default">
					<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
						<div class="row">
							<div class="col-md-6">
								<strong>Direct Student Enrollment</strong>
							</div>
							<div class="col-md-6">
								<button name="Entpdf" id="Entpdf"  onclick='ToPdf();' style="float: right;background-color: #ececec; border: #ededed; display:none;" class='DontShowForSSUHS'>
									<i class="fa fa-file-pdf-o" aria-hidden="true" title="PDF" style="color:red; height: 15px; font-size: 18px; float: right;"></i>
								</button>


								<button class="Print" id="Print" type="submit" onclick="ToExcel();" title="Excel" style="float: right;background-color: #ececec; border: #ededed; height: 15px; font-size: 18px; display:none;"><i class="fa fa-file-excel-o"></i></button>
								
								<button class="Print" id="PendingSubmisiion" type="submit" onclick="ToExcel1();" title="Excel" style="float: right;background-color: #ececec; border: #ededed; height: 15px; font-size: 18px; display:none;"><span style=" font-size: 13px;">Pending Form</span></button>
								
								
								
								
								<!-- total count of Exam student -->
								<button class="Print" type="submit" onclick="ToExcelEx();" title="Excel" style="float: right;background-color: #ececec; border: #ededed; height: 15px; font-size: 18px; display:none;"><span style=" font-size: 13px;">Exam Count </span><i class="fa fa-file-excel-o"></i></button>

								<!-- total count of Admitted student -->
								<button class="Print" type="submit" onclick="ToExcelAdm();" title="Excel" style="float: right;background-color: #ececec; border: #ededed; height: 15px; font-size: 18px; display:none;"><span style=" font-size: 13px;">Admission Count </span><i class="fa fa-file-excel-o"></i></button>

								<!-- total count of enrollment student -->
								<button class="Print" type="submit" onclick="ToExcelEn();" title="Excel" style="float: right;background-color: #ececec; border: #ededed; height: 15px; font-size: 18px; display:none;"><span style=" font-size: 13px;">Enrollment Count </span><i class="fa fa-file-excel-o"></i></button>
								
							</div>
						</div>
					</div>
					<!-- Panel Body Start -->
					<div class="panel-body" style="background-color:#eeeeee;">
						<!-- Line One Start -->
						<div class="row">
							<div class="form-group col-md-2 col-sm-12" id="DivSession">
								<? select_session("1","","","","form-control input-sm",$disabled,'ajax_combo3("DirectStudentEnrollmentSave.php","#DirectStudentEnrollment","#SaveMessage","",".body_overlay","Session")',"1"); ?>
							</div>

							<div class="form-group col-md-2 col-sm-12" id="DivFaculty">
								<? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("DirectStudentEnrollmentSave.php","#DirectStudentEnrollment","#SaveMessage","",".body_overlay","Faculty")',"","FacId","FacId","1"); ?>
							</div>

							<div class="form-group col-md-2 col-sm-12" id="DivCoLevel">
                        		<? select_level("","1","","","form-control input-sm",$disabled,"","","",'ajax_combo3("DirectStudentEnrollmentSave.php","#DirectStudentEnrollment","#DivCourse","",".body_overlay","CoLevel");',"1","","","","1"); ?>
							</div>

							<div class="form-group col-md-2 col-sm-12">
								<div id="DivCourse">
								<?
									$condition="where CfLevelId='$sel_level' and CfFcId='$FacId'";
									if($_SESSION['CgId']!='')
									{
										$condition=$condition." and CfCoId in (select CfCoId from cocolleges where SnNo='$sel_session' and CfIntkLvl='2' and CfCgId='$sel_college' and EntryStat='1')";
									}
									select_course($condition,"1","","","form-control input-sm",$disabled,'ajax_combo3("DirectStudentEnrollmentSave.php","#DirectStudentEnrollment","#DivBranch","",".body_overlay","Course");',"","","",'1',$IsAcad,$IsExam,$IsBoth,"1",$AllId,$AllLabel,"1","1",$selectAllActive);
									$condition="";
								?>
								</div>
							</div>
							<div class="form-group col-md-2 col-sm-12"  id="DivBranch"><? 
								select_branch("1","","","form-control input-sm",$disabled,"",'ajax_combo3("DirectStudentEnrollmentSave.php","#DirectStudentEnrollment","#DivExam","",".body_overlay","Branch");',"",'1',"1",""); ?>
							</div>

							<div class="form-group col-md-2 col-sm-12">
								<div id="DivExam"><? 
									select_exam("1","","","form-control input-sm",$disabled," and EmId in (select EmId from Exams where CfCoId='$sel_course' and CfBrId='$sel_branch' and EntryStat='1')",'ajax_combo3("DirectStudentEnrollmentSave.php","#DirectStudentEnrollment","#SaveMessage","",".body_overlay","Exam");',$label,"1","0",'1');?>
								</div>
							</div>
						</div>
						<!-- Line One End -->

						<!-- Line Two Start -->
						<div class="row">
							

							<? if($_SESSION['CgId']==''){?>
								<div class="form-group col-md-3 col-sm-12">
									<div id="DivCollege">
									<?
										$Condition=" where CfFcId like '%|$FacId|%' and CgId in (select CfCgId from cocolleges where SnNo='$sel_session' and CfIntkLvl='2' and CfCoId='$sel_course' and CfBrId='$sel_branch' and CfLevelId='$sel_level' and EntryStat='1')";
										select_college("1","","","form-control input-sm",$disabled,$Condition,"",'ajax_combo3("DirectStudentEnrollmentSave.php","#DirectStudentEnrollment","#ShowStudList","",".body_overlay","ShowStudList");','1',$AllId,$AllLabel,$IncludeCgCode,"","");
										$Condition="";
									?>
									</div>
								</div>
							<?}?>

							<div class="form-group col-md-1 col-sm-12" id="DivEnrollBtn">
								<?
									$EnrollMode='DirectEnroll';
									$DualMode=base64_decode($_REQUEST['DPA']);
									if($DualMode=='DUALFORM')
									{
										$StuUniqId=base64_decode($_REQUEST['AA']);
										$EnrollMode='';
									}
									else
									{
										$StuUniqId=guid();
										
									}
								?>
								<input type="button" class="btn btn-primary btn-sm" name="BtnEnrollStud" id="BtnEnrollStud" onclick='return To_TabStudRegForm("<? echo base64_encode($StuUniqId); ?>","<? echo base64_encode($DualMode); ?>");' value="Enrol" style="width:100%; margin-top:25px;" disabled />
							</div>

							<div class="form-group col-md-1 col-sm-12 DontShowForSSUHS" id="DivSendCredBtn">
								<input type="button" class="btn btn-primary btn-sm" name="BtnSendCred" id="BtnSendCred" onclick='ajax_combo3("DirectStudentEnrollmentSave.php","#DirectStudentEnrollment","#SaveMessage","",".body_overlay","SendStudentCred");' value="Send" style="width:100%; margin-top:25px;" />
							</div>
							<div class="form-group col-md-1 col-sm-12" id="DivBackBtn">
								<a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:25px; width:100%;" /></a>
							</div>
							<div class="form-group col-md-1 col-sm-12 DontShowForSSUHS" id="DivFormABtn">
								<button name="Entpdf" id="Entpdf" onclick='FormAPdf();' class="btn btn-primary btn-sm" style="margin-top:25px;border-radius: 0;" >
									Form A Report
								</button>
							</div>
							<div class="form-group col-md-1 col-sm-12 DontShowForSSUHS" id="DivFormABtn">
								<button name="Entpdf" id="Entpdf" onclick='FormBPdf();' class="btn btn-primary btn-sm" style="margin-top:25px;border-radius: 0;" >
									Form B Report
								</button>
							</div>
							<div class="col-md-2"  id="DivBulkEnroll">
								<input class="btn btn-primary btn-sm"  onclick="return PrintPdf();" type="button" name="Entpdf1" value="Bulk Enrollment Form" style="margin-top:25px;" />
							</div>
						</div>
						<!-- Line Two End -->
						
						<!-- Line Three Start -->
						<div class="row">
							<div class="form-group col-md-3 col-sm-12" id="CutoffErrMsg" style="margin-bottom:0px;">
								
							</div>
							
							<div class="form-group col-md-3 col-sm-12" id="TotalStudMsg" style="margin-bottom:0px; color:green;">
								
							</div>

							<div class="form-group col-md-3 col-sm-12" id="EnrollStudMsg" style="margin-bottom:0px; color:green;">
								
							</div>

							<div class="form-group col-md-3 col-sm-12" id="VacantStudMsg" style="margin-bottom:0px; color:green;">
								
							</div>
						</div>
						<!-- Line Three End -->
					</div>
					<!-- Panel Body End -->
				</div>
				<!-- Panel End -->
				<div id="ShowStudList" class="table-responsive abc"></div>
			</div>
			<div id="SaveMessage"></div>
			<div id="DelMsg"></div>
			<input type="hidden" name="Mode" id="Mode" value="<? $EnrollMode?>" />
			<input type="hidden" name="VacantSeat" id="VacantSeat" />
			<input type="hidden" name="DPA" id="DPA" />
			<input type="hidden" name="AA" id="AA" /> 

		<?
			if($_REQUEST['A']!='')
			{
				$ArrStuAcademicFields=['sel_session', 'FacId', 'sel_level', 'sel_course', 'sel_branch', 'EmId', 'sel_college'];
				$A=base64_decode($_REQUEST['A']);//session
				$B=base64_decode($_REQUEST['B']);//FACULTY
				$C=base64_decode($_REQUEST['C']);//COURSE LEVLE
				$D=base64_decode($_REQUEST['D']);//COURSE
				$E=base64_decode($_REQUEST['E']);//BRANCH
				$F=base64_decode($_REQUEST['F']);//EMID
				if($_SESSION['CgId']=='')
				{
					$G=base64_decode($_REQUEST['G']);//CGID
				}
				else {
					$G=$_SESSION['CgId'];
				}?>
				<script>
					$(".body_overlay").show();
					setTimeout(function(){ $(".body_overlay").hide(); }, 10000);

					ajax_combo3("DirectStudentEnrollmentSave.php","#DirectStudentEnrollment","#DivCourse","","","CoLevel","<? echo '|'.$B.'|'.$C.'|'.$A.'|'.$G.'|'; ?>","#sel_course");
					ajax_combo3("DirectStudentEnrollmentSave.php","#DirectStudentEnrollment","#DivBranch","","","Course","<? echo $D.'|'.$A; ?>","#sel_branch");
					ajax_combo3("DirectStudentEnrollmentSave.php","#DirectStudentEnrollment","#DivExam","","","Branch","<? echo $E; ?>","#EmId");
					ajax_combo3("DirectStudentEnrollmentSave.php","#DirectStudentEnrollment","#DivCollege","","","ShowCollege","<? echo '|'.$A.'|'.$D.'|'.$E.'|'.$B.'|'.$C.'|'; ?>","#sel_college");
					
					setTimeout(function(){
                
						$("#sel_session").val("<? echo $A; ?>");
						$("#FacId").val("<? echo $B; ?>");
						$("#sel_level").val("<? echo $C; ?>");
						$("#sel_course").val("<? echo $D; ?>");
						$("#EmId").val("<? echo $F; ?>");
						$("#sel_branch").val("<? echo $E; ?>");
						$("#sel_college").val("<? echo $G; ?>");
						ajax_combo3("DirectStudentEnrollmentSave.php","#DirectStudentEnrollment","#ShowStudList","","","ShowStudList");
					}, 10000);
				</script>
		<?
			}
		?>
		</form>
	</body>
</html>
<script>
	$("#AA").val("<? echo $_REQUEST['AA']; ?>");
	$("#DPA").val("<? echo $_REQUEST['DPA']; ?>");
 	$(document).on("click", ".ModalForRemark", function () {
            var Path = $(this).data('id');
            var DocumentName = $(this).data('prod-id');
           // $('p#Remark').text(Path)
			ajax_combo3("DirectStudentEnrollmentSave.php","#DirectStudentEnrollment","#"+DocumentName,"","","ShowRemarkPopUp",Path);
    });  

</script>
<?
if(PARAM_CONFIG_MODE=='SSUHS')
{
?>
<script>
    $(".DontShowForSSUHS").hide();
</script>
<?
}
?>
