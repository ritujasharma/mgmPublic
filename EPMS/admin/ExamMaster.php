<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$TblArray[]='Exams';
?>
<html>
<head>

<script>
	$(document).ready(function(){
		$("#EmDivFirstAtt").change(function()
		{
			var EmDivFirstAtt =$("#EmDivFirstAtt").val();
			if(EmDivFirstAtt=='1')
			{
				$("#EmDivFirstMrk").attr("readonly",false);
				$("#EmDivFirstMrk").val("");
			}
			else if(EmDivFirstAtt=='0')
			{
				$("#EmDivFirstMrk").attr("readonly",true);
				$("#EmDivFirstMrk").val("");
			}
		});

		$("#EmVal").change(function()
		{
			var EmVal =$("#EmVal").val();
			if(EmVal=='7' || EmVal=='8')
			{
				$("#EmValDev").attr("readonly",false);
				$("#EmValDev").val("");
			}
			else
			{
				$("#EmValDev").attr("readonly",true);
				$("#EmValDev").val("");
			}

		});
    });

	function IsOptional(GrpCnt)
	{
		$("#CfCmpGrpCnt").attr("readonly",true);
		$("#CfOptCompSub").attr("readonly",true);
		$("#CfOptMaxSub").attr("readonly",true);
		$("#CfCmpGrpCnt").val("0");
		$("#CfOptCompSub").val("0");
		$("#CfOptMaxSub").val("0");
		if(parseInt(GrpCnt)>0)
		{
			$("#CfCmpGrpCnt").attr("readonly",false);
			$("#CfOptCompSub").attr("readonly",false);
			$("#CfOptMaxSub").attr("readonly",false);
		}
		ajax_combo3("ExamMasterSave.php","#ExmMatser","#OptionTbl","",".body_overlay","ShowOptionTbl");
	}

	function ToPdf()
	{
		document.getElementById("ExmMatser").target = "_blank";
		document.ExmMatser.action = "ExamMasterPdf.php";
		document.ExmMatser.submit();
	}
</script>
<style>
table tr tr {
	background-color:#d8d6d4;
}
table thead tr th
{
    text-align: center;
}
table tr th {
	font-size:12px;
	padding:3px !important;
	padding-left:05px !important;
}
table tbody td {
	font-size:12px;
	padding:2px !important;
	padding-left:05px !important;
}

.Print{
	border: none;
	background-color: #f5f5f5;
	float: right;
	font-size: 20px;
}
.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
</head>
<body>
<form name="ExmMatser" id="ExmMatser" method="post" autocomplete="off">
	<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
		<div class="container-fluid">
			<div class="panel panel-default">
				<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Exam Master</strong>
				<button class="Print" name="Entpdf" id="Entpdf"  onclick='ToPdf();' ><i class="fa fa-file-pdf-o" aria-hidden="true" title="PDF" style="color:red;"></i></button>
					<a href="ExamMasterXls.php" style="float: right;font-size: 20px;" title="Excel"><i style="color:#006600;" class="fa fa-file-excel-o" aria-hidden="true"></i></a>
				</div>
				<div class="panel-body" style="background-color:#eeeeee;">
						<div class="col-md-2">
							<? select_faculty($condition,"1","","","form-control input-sm","",'ajax_combo3("ExamMasterSave.php","#ExmMatser","#td_course","",".body_overlay","ShowCourse")',$FacTitle,$name,$value,'1',$IsLabel,$multicheckbox,$AllFaculty);?>
						</div>
						<div class="col-md-3" id="td_course">
							<? select_course("","1","","","form-control input-sm","",'ajax_combo3("ExamMasterSave.php","#ExmMatser","#td_branch","",".body_overlay","ShowBranch");ajax_combo3("ExamMasterSave.php","#ExmMatser","#td_course_yr","",".body_overlay","ShowCourseYear");',$label,$name,$value,'1',$IsAcad,$IsExam,$IsBoth,$IsLevel,$AllId,$AllLabel,$NoDept,$IsLabel,$selectAllActive,$multicheckbox); 
							?>
						</div>
						<div class="col-md-2" id="td_branch">
							<? select_branch("1","","","form-control input-sm","","",'ajax_combo3("ExamMasterSave.php","#ExmMatser","#show_sublist","",".body_overlay","ShowExams")',$label,'1',$IsLabel,$name); ?>
						</div>
						<div class="col-md-2" id="td_course_yr">
							<? select_course_year('0',$required,$size,"form-control input-sm",$disabled," and CoId='0'",$onclick,$multicheckbox,$CourseCaption." Year"); ?>
						</div>
                        <div class="form-group col-md-1">
					        <label>Serial No<span style="color:red">*</span></label>
							<input type="number" name="EmSrNo" id="EmSrNo" value="<? echo $EmSrNo;?>" class="form-control input-sm" min="0" oninput="validity.valid||(value='');" <? if(AUTOCLGCODE=='True'){ ?>onblur='ajax_combo3("ExamMasterSave.php","#ExmMatser","#GenEmCode","",".body_overlay","GenEmCode")' <? } ?> >
				        </div>
                        <div class="form-group col-md-2">
					        <label>Exam Code <span style="color:red">*</span></label>
					        <input type="text" name="EmCode" id="EmCode" value="<? echo $EmCode;?>" class="form-control input-sm"  <?if(AUTOCLGCODE=='True'){?> readonly <? }?>>
				        </div>
                        <div class="form-group col-md-4">
					        <label>Exam Name <span style="color:red">*</span></label>
					        <input type="text" name="EmName" id="EmName" value="<? echo $EmName;?>" class="form-control input-sm">
				        </div>
                        <div class="form-group col-md-2">
					        <label>Total Subjects <span style="color:red">*</span></label>
					        <input type="number" name="EmTotSub" id="EmTotSub" value="<? echo $EmTotSub;?>" class="form-control input-sm">
				        </div>
                        <div class="form-group col-md-2">
					        <label>Total Marks <span style="color:red">*</span></label>
					        <input type="number" name="EmMaxTot" id="EmMaxTot" value="<? echo $EmMaxTot;?>" class="form-control input-sm">
				        </div>
						<div class="form-group col-md-2">
					        <label>Minimum Credit</label>
					        <input type="number" name="EmMinCr" id="EmMinCr" value="<? echo $EmMinCr;?>" class="form-control input-sm">
				        </div>
						<div class="form-group col-md-2">
					        <label>Maximum Credit</label>
					        <input type="number" name="EmMaxCr" id="EmMaxCr" value="<? echo $EmMaxCr;?>" class="form-control input-sm">
				        </div>
						<div class="form-group col-md-2">
							<?php SelectCodes($condition,"1","form-control input-sm","EmRejImpr",'ajax_combo3("ExamMasterSave.php","#ExmMatser","#GenEmCode","",".body_overlay","GenerateCgpaExamSrNo")',$compl,"Grade Type<font color='red'>*</font>","GRD_CAL"); ?>
						</div>
                        <div class="form-group col-md-2">
					        <label id="LabelForPassing">Passing Percentage<span style="color:red">*</span></label>
					        <input type="number" name="EmPassPC" id="EmPassPC" value="<? echo $EmPassPC;?>" class="form-control input-sm">
				        </div>
						<div class="form-group col-md-2">
					        <label id="LabelForDisti">Distinction Percentage<span style="color:red">*</span></label>
					        <input type="number" name="EmDistincPC" id="EmDistincPC" value="<? echo $EmDistincPC;?>" class="form-control input-sm">
				        </div>
						<div class="form-group col-md-2">
					        <label id="LabelForFirstCls">First Class / Division<span style="color:red">*</span></label>
					        <input type="number" name="EmFirstClsPC" id="EmFirstClsPC" value="<? echo $EmFirstClsPC;?>" class="form-control input-sm">
				        </div>

						<div class="form-group col-md-2">
					        <label id="LabelForHSecCls">Second Class / Division<span style="color:red">*</span></label>
					        <input type="number" name="EmHighSecClsPC" id="EmHighSecClsPC" value="<? echo $EmHighSecClsPC;?>" class="form-control input-sm">
				        </div>
						<div class="form-group col-md-2">
					        <label id="LabelForSecCls">Third Class / Division<span style="color:red">*</span></label>
					        <input type="number" name="EmSecClsPC" id="EmSecClsPC" value="<? echo $EmSecClsPC;?>" class="form-control input-sm">
				        </div>
						
						<div class="form-group col-md-2">
							<?SelectEvalCrit($condition,$refresh,$m_bootstrap_css,"EmVal",$onclick,$compl,"Evaluation Criteria",$disabled,$multicheckbox);?>
				        </div>
						<div class="form-group col-md-2">
					        <label id="LabelForSecCls">Evaluation Deviation(%)</label>
					        <input type="number" name="EmValDev" id="EmValDev" value="<? echo $EmValDev;?>" class="form-control input-sm">
				        </div>
                        <div class="form-group col-md-2">
                            <label>College Level Exam</label><span style="color:red">*</span>
                            <select name='EmColg' id='EmColg' value='<? echo $EmColg; ?>' class="form-control input-sm">
                                <option value="">Select</option>
                                <option value="N">No</option>
                                <option value="Y">Yes</option>
                            </select>
                        </div> 
                        <div class="form-group col-md-2">
                            <label>Allow Lateral Entry</label><span style="color:red">*</span>
                            <select name='EmLatEntry' id='EmLatEntry' value='<? echo $EmLatEntry; ?>' class="form-control input-sm">
                                <option value="">Select</option>
                                <option value="N">No</option>
                                <option value="Y">Yes</option>
                            </select>
				        </div>
						<div class="form-group col-md-2">
                            <label>Professional Internship?</label><span style="color:red">*</span>
                            <select name='CfIntrnShpExam' id='CfIntrnShpExam' value='<? echo $CfIntrnShpExam; ?>' class="form-control input-sm">
                                <option value="">Select</option>
                                <option value="N">No</option>
                                <option value="Y">Yes</option>
                            </select>
				        </div>
						<div class="form-group col-md-2">
						<?
							select_yesno("Revaluation Available?","CfIsReval","CfIsReval",$disabled,'ajax_combo3("ExamMasterSave.php","#ExmMatser","#DivRevalSub","",".body_overlay","ShowRevalOpt")',$ymsg,$nmsg,$compl,'1');
						?>
						</div>
						<div class="form-group col-md-2" id="DivRevalSub">
							<label>Revaluation Subjects Count</label>
							<input type="number" name="RevalEsCount" id="RevalEsCount" value="<? echo $EmDivFirstMrk;?>" class="form-control input-sm" disabled >
						</div>
						<div class="form-group col-md-2" id="DivRevalThrshl">
							<label>Revaluation Threshold (%)</label>
							<input type="number" name="RevalThreshold" id="RevalThreshold" value="100" class="form-control input-sm" disabled >
						</div>
						<div class="form-group col-md-2" style="display:none">
						<?
							select_yesno("Division for 1st Attempt pass?","EmDivFirstAtt","EmDivFirstAtt",$disabled,$onclick,$ymsg,$nmsg,$compl);
						?>
						</div>
						<div class="form-group col-md-2" style="display:none">
							<label >Division for 1st Attempt Marks</label>
					        <input type="number" name="EmDivFirstMrk" id="EmDivFirstMrk" value="<? echo $EmDivFirstMrk;?>" class="form-control input-sm">
						</div>
						
						<div class="form-group col-md-2">
						<?
							SelectCodes($condition,"0","form-control input-sm","CfIsImprov",$onclick,$compl,"Class Improvement <span style='color:red'>*</span>","CL_IMP");
						?>
						</div>
						<div class="form-group col-md-2">
						<?
							select_yesno("Remedial Exam Allowed?","IsRemedial","IsRemedial",$disabled,'ajax_combo3("ExamMasterSave.php","#ExmMatser","#GenEmCode","",".body_overlay","RemedialExamDetails")',$ymsg,$nmsg,"1","1");
						?>
						</div>
						<div class="form-group col-md-2">
						<?
							select_entry_typ("","0","","form-control input-sm","disabled","","",$order,"Remedial Exam Level");
						?>
						</div>
						<div class="form-group col-md-2">
							<label>Grand Total Exam Sr. No.</label>
							<input type="text" name="CfTotLvl" id="CfTotLvl" class="form-control input-sm" placeholder='Comma separated format 1,2,3,4'/>
						</div>
						<div class="form-group col-md-2">
							<label>CGPA Exam Sr. No.</label>
							<input type="text" name="CgpaCalcExamSrNo" id="CgpaCalcExamSrNo" class="form-control input-sm" placeholder='Comma separated format 1,2,3,4'/>
						</div>
						<div class="form-group col-md-2" >
							<label>Counter For PRN</label>
							<input type="number" name="EmRgNoCnt" id="EmRgNoCnt" class="form-control input-sm" value="0" />
						</div>
						<div class="form-group col-md-2">
							<label>No. Of Groups</label>
							<input type="number" name="CfOptGrpCnt" id="CfOptGrpCnt" class="form-control input-sm" value="0" onkeyup='return IsOptional(this.value);' />
						</div>
					
						<div class="form-group col-md-2">
							<label>Compulsory Groups</label>
							<input type="number" name="CfCmpGrpCnt" id="CfCmpGrpCnt" class="form-control input-sm" value="0" readonly />
						</div>
						<div class="form-group col-md-2" style="display:none;">
							<label>Optional Compulsory Subjects</label>
							<input type="number" name="CfOptCompSub" id="CfOptCompSub" class="form-control input-sm" value="0" readonly />
						</div>
						<div class="form-group col-md-2" style="display:none;">
							<label>Optional Maximum Subjects</label>
							<input type="number" name="CfOptMaxSub" id="CfOptMaxSub" class="form-control input-sm" value="0" readonly />
						</div>
						
						<div class="form-group col-md-2" style="margin-top:05px;">
							<input type="checkbox" name="EmConv" id="EmConv" value="Y" /> <label style="font-size:12px;"> Convocation applicable?</label><br>
							<input type="checkbox" name="EmSpFlag" id="EmSpFlag" value="Y" /> <label style="font-size:12px;"> Appear all subject if failed</label>
						</div>
						
						<div class="form-group col-md-2" style="margin-top:05px;">
							<input type="checkbox" name="EmGrpClg" id="EmGrpClg" value="1" /> <label style="font-size:12px;"> Group selection at college</label><br>
							<input type="checkbox" name="IsThesisFlag" id="IsThesisFlag" value="1" /> <label style="font-size:12px;"> Submit Thesis?</label>
						</div>
						<div class="form-group col-md-8 table-responsive" id="OptionTbl" style="margin-top:10px;">
						</div>
                        <div class="col-md-1">
							<div style="margin-top:17px;">
								<input class="btn btn-primary btn-sm" type="button" name="btn_save" id="btn_save" value="Save" style="margin-top:5px; width:100%;" onclick='return ajax_combo3("ExamMasterSave.php","#ExmMatser","#ShowExams","",".body_overlay","SaveExmas");'/>
							</div>
				        </div>
				        <div class="col-md-1">
							<div style="margin-top:17px;">
								<a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:5px; width:100%;" /></a>
							</div>
				        </div>
					<input type="hidden" name="del_id1" id="del_id1" />
					<input type="hidden" name="HidEmSrNo" id="HidEmSrNo" />
				</div>
			</div>
		</div>
		<div id="ShowExams">
		</div>
		<div id="GenEmCode" class="table-responsive">
		</div>
	</form>
	<?$InfoSchem=GetINFORMATION_SCHEMA($TblArray,$TabFields,$mysql_database);?>
</body>
</html>