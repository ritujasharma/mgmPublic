<?
$ShowHeader='1';
$ShowFooter='1';
require("../shared/shared_files.php");
?>
<!DOCTYPE html>
<html>
    <head>
    	<script src="../js/jquery.min.js"></script>
		<script src="../js/ajax_js.js"></script>
		<link rel="stylesheet" href="../css/styles.css">
		<script src="../js/choosen.js"></script>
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
		<script type="text/javascript">
			function del_sess(Id)
			{
				$.confirm({
					icon: 'fa fa-trash',
					title: 'Delete',
					content: 'Are You Sure?',
					type: 'red',
					typeAnimated: true,
					buttons: {
						yes: function () {
							ajax_combo3("PrTimeTableSave.php","#PrTimeTable","#ShowTList","",".body_overlay","DeletPr",Id);
						},
						cancel: function () {
						}
					}
				});
			}

			function ToPdf()
			{
				document.PrTimeTable.action="PrTimeTablePrint.php";
				return true;
			}
		</script>
    </head>
	<body>
		<form id="PrTimeTable" name="PrTimeTable" method="post" enctype="multipart/form-data" autocomplete="off" class="form-group">
			<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
			<div class="container-fluid">
				<!-- Panel Start -->
				<div class="panel panel-default">
					<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
						<strong>Define Practical Time Table</strong>
					</div>
					<!-- Panel Body Start -->
					<div class="panel-body" style="background-color:#eeeeee;">
						<!-- Line One Start -->
						<div class="row">
							<div class="form-group col-md-2">
	                        <? select_session("1","","","","form-control input-sm",$disabled,'ajax_combo3("PrTimeTableSave.php","#PrTimeTable","#td_exam","",".body_overlay","Td_Exam")','1'); ?>
	                   		</div>
	                   		<div class="col-md-2 form-group" id="td_exam">
								<? select_exm_def("",$required,$size,"form-control input-sm",$disabled,$condition,'','','1'); ?>
							</div>
							<div class="form-group col-md-3 col-sm-12" id="DivFaculty">
								<? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("PrTimeTableSave.php","#PrTimeTable","#DivCoLevel","",".body_overlay","Faculty")',"","FacId","FacId","1"); ?>
							</div>

							<div class="form-group col-md-2 col-sm-12" id="DivCoLevel">
                        		<? select_level("","1","","","form-control input-sm",$disabled,"","","",'ajax_combo3("PrTimeTableSave.php","#PrTimeTable","#DivCourse","",".body_overlay","CoLevel");',$compl,"","","1","1"); ?>
							</div>

							<div class="form-group col-md-3 col-sm-12">
								<div id="DivCourse">
								<?
									$condition="where CfLevelId='$sel_level' and CfFcId='$FacId'";
									select_course($condition,"1","","","form-control input-sm",$disabled,'ajax_combo3("PrTimeTableSave.php","#PrTimeTable","#DivBranch","",".body_overlay","Course");',"","","","1",$IsAcad,$IsExam,$IsBoth,"1",$AllId,$AllLabel,"1","1",$selectAllActive);
									$condition="";
								?>
								</div>
							</div>
							
						</div>
						<!-- Line One End -->

						<!-- Line Two Start -->
						<div class="row">
							<div class="form-group col-md-1 col-sm-12">
								<div id="DivBranch">
									<? select_branch("1","","","form-control input-sm",$disabled," ",'ajax_combo3("PrTimeTableSave.php","#PrTimeTable","#DivExam","",".body_overlay","Branch");',"",$compl,"1",""); ?>
								</div>
							</div>
							<div class="form-group col-md-2 col-sm-12">
								<label style="padding-left:0;" class="control-label" for="textinput">Exam</label><span style="color:red"> *</span>
								<div id="DivExam">
									<? 
										select_exam("1","","","form-control input-sm",$disabled," and EmId in (select EmId from Exams where CfCoId='$sel_course' and CfBrId='$sel_branch' and EntryStat='1')",'ajax_combo3("PrTimeTableSave.php","#PrTimeTable","#Sel_College","",".body_overlay","college");',$label,"","1");
									?>
								</div>
								
							</div>
	                        <div class="col-md-3 form-group" id="Sel_College">
							<?
							  select_center("1","0","","form-control input-sm chosen",""," where CgId IN(SELECT CgId from ". TABLE_ASSIGN_COLLEGE ." where Centre_type='PR' and SnNo='$sel_session' and FcId='$FacId' and CoId='$sel_course' and BrId='$sel_branch' and EmId='$EmId')",'ajax_combo3("PrTimeTableSave.php","#PrTimeTable","#ClubCent","",".body_overlay","ClubCent")','1');

							  ?>
							</div>
							<div class="col-md-6" id="ClubCent">
								<?
									select_clubcenter($ClubCenter,"",$required,$size,"form-control input-sm",$disabled,$condition,'','1');
								?>
							</div>
							
							<div class="form-group col-md-3 col-sm-12" id="DivSendCredBtn" style="margin-top:23px;">
								<input type="button" name="print" id="btn_print" value="Save" class="btn btn-primary btn-sm"  onclick='return ajax_combo3("PrTimeTableSave.php","#PrTimeTable","#SaveMessage","",".body_overlay","SaveData")' />
								<a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" /></a>
								<input class="btn btn-primary btn-sm" type="submit" name="btn_back" formtarget="_blank" id="btn_printpdf" onclick="return ToPdf();" value="Print" disabled />
							</div>
						</div>
						<!-- Line Two End -->

					</div>
					<!-- Panel Body End -->
				</div>
				<!-- Panel End -->
			</div>
			<div id="ShowTList" class="table-responsive abc"></div>
			<div id="SaveMessage"></div>
		</form>
		<script type="text/javascript">
			$(".chosen").chosen();
		</script>
	</body>
</html>
