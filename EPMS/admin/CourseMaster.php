<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$TblArray[]='Courses';
?>
<html>
<head>
<script>
function ChngYrsLabel()
{
	var CoPattern=$("#CoPattern").val();
	if(CoPattern=='Y')
	{
		$("#MaxYrLabel").html("No. of Years<font color='red'>*</font>");
	}
	else if(CoPattern=='S')
	{
		$("#MaxYrLabel").html("No. of Semesters<font color='red'>*</font>");
	}
	else if(CoPattern=='M')
	{
		$("#MaxYrLabel").html("No. of Months<font color='red'>*</font>");
	}
}
function ToPdf()
{
	document.getElementById("course_info").target = "_blank";
	document.course_info.action = "CourseMasterPdf.php";
	document.course_info.submit();
}
function PrintCurriculam()
{
	document.getElementById("course_info").target = "_blank";
	document.course_info.action = "CourseCurriculuam.php";
	document.course_info.submit();
}
function PrintExcel()
{
	document.course_info.action="CourseMasterXls.php";
	return true;
}
</script>
<style type="text/css">
	.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
	.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
.Print{
	border: none;
    background-color: #f5f5f5;
    color: green;
    float: right;
    font-size: 20px;
}
</style>
<link rel="stylesheet" href="../css/multiselect.css" type="text/css">
<script type="text/javascript" src="../js/multiselect.js"></script>
<script type="text/javascript">
$(function() 
{
	$('.multiselect-ui').multiselect({
		includeSelectAllOption: true
	});
});
</script>
</head>
<body>
<form method="post" name="course_info" id="course_info" autocomplete="off" class="form-group">
<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
<div class="container-fluid" style="font-size:14px;">
  	<div class="panel panel-default">
		<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong><? echo $CourseCaption; ?> Master</strong>
			<button name="Entpdf" id="Entpdf"  onclick='PrintCurriculam();' class="btn btn-primary btn-xs" style="float: right;"><? echo $CourseCaption; ?> Curriculum </button>
			<button name="Entpdf" id="Entpdf"  onclick='ToPdf();' style="float: right;background-color: #ececec; border: #ededed;" ><i class="fa fa-file-pdf-o" aria-hidden="true" title="PDF" style="color:red; height: 15px; font-size: 20px; float: right;"></i></button>
			<button class="Print" type="submit" onclick="return PrintExcel();" title="Excel"><i class="fa fa-file-excel-o"></i></button>
		</div>
		<div class="panel-body" style="background-color:#eeeeee;">
			<div class="row">
				<div class="form-group col-md-2">
					<? select_faculty("","1","","","form-control input-sm",$disabled,'return ajax_combo3("AjaxSaveCourse.php","#course_info","#course_display","",".body_overlay","show_course");',$FacTitle,"","","1"); ?>
				</div>
				<div class="form-group col-md-2">
					<? select_level($condition,"1","","","form-control input-sm",$disabled,$CoLevelTitle,"CfLevelId","CfLevelId",'return ajax_combo3("AjaxSaveCourse.php","#course_info","#CoCode","",".body_overlay","CourseCode")');?>
				</div>
				<div class="form-group col-md-2">
					<label><? echo $CourseCaption; ?> Code<font color="red">*</font></label>
					<input type="text" name="CoCode" id="CoCode" value="<? echo $CoCode;?>" class="form-control input-sm" <? if(AUTOCLGCODE=='True'){?> readonly <? }?>>
				</div>
				<div class="form-group col-md-2">
					<label><? echo $CourseCaption; ?> Name<font color="red">*</font></label>
					<input type="text" name="CoName" id="CoName" value="<? echo $CoName;?>" class="form-control input-sm">
				</div>
				<div class="form-group col-md-2">
					<label><? echo $CourseCaption; ?> Short Name<font color="red">*</font></label>
					<input type="text" name="CfCoShName" id="CfCoShName" value="<? echo $CfCoShName;?>" class="form-control input-sm">
				</div>
				<div class="form-group col-md-2">
					<label for="Pattern">Pattern<font color="red">*</font></label>
					<select class="form-control input-sm" name="CoPattern" id="CoPattern" class="form-control input-sm" onchange="return ChngYrsLabel();">
						<option value="">Select</option>
						<option value="Y" <?if($CoPattern =='yearly') {?> selected <?}?>> Yearly</option>
						<option value="S" <?if($CoPattern =='semester') {?> selected <?}?>> Semester</option>
						<option value="M" <?if($CoPattern =='monthly') {?> selected <?}?>> Monthly</option>
					</select>
				</div>
				<div class="form-group col-md-2">
					<label id="MaxYrLabel">No. of Years <font color="red">*</font></label>
					<input type="Number" name="CoYears" id="CoYears" value="<? echo $CoYears;?>" class="form-control input-sm">
				</div>
				<div class="form-group col-md-2">
					<label id="CoDuration"><? echo $CourseCaption; ?> Duration - Years <font color="red">*</font></label>
					<input type="Number" name="CoDuYears" id="CoDuYears" value="<? echo $CoDuYears;?>" onkeyup='ajax_combo3("AjaxSaveCourse.php","#course_info","#CourseYearMaster","",".body_overlay","CourseYearMaster");' class="form-control input-sm">
				</div>
				<div class="form-group col-md-2">
					<label>Max Years <font color="red">*</font></label>
					<input type="Number" name="CoMaxYr" id="CoMaxYr" value="<? echo $CoMaxYr;?>" class="form-control input-sm">
				</div>
				<div class="form-group col-md-2">
					<label id="maxsession">Max Sessions <font color="red">*</font></label>
					<input type="Number" name="CoMaxSn" id="CoMaxSn" value="<? echo $CoMaxSn;?>" class="form-control input-sm">
				</div>
				<div class="form-group col-md-2">
				<?
					select_yesno("Carry Forward Marks<font color='red'>*</font>",'CfCaryFrwrd','CfCaryFrwrd',$disabled,$onclick,$ymsg,$nmsg,$compl)
				?>
				</div>
				<div class="form-group col-md-2">
				<?
				if (PARAM_CONFIG_MODE != 'KKH') { $condition = " AND CdCode != 'B'"; }
					SelectCodes($condition,"0","form-control input-sm","CoRegDist",$onclick,$compl,$CourseCaption."Type<font color='red'>*</font>","CO_TYPE");
				?>
				</div>
				
				<div class="form-group col-md-2">
				<?
					SelectCodes($condition,"0","form-control input-sm","CoCate",$onclick,$compl,$CourseCaption." Category<font color='red'>*</font>","CO_CATE");
				?>
				</div>

				<div class="form-group col-md-2">
				<?
				if (PARAM_CONFIG_MODE != 'KKH' ) { $compl = '1'; }
					
					SelectCodes($condition,"0","form-control input-sm","CoSeatNo",$onclick,$compl,"Seat No. Generation","CO_SEAT_TY"); 
				?>
				</div>
				<div class="form-group col-md-2">
				<?
					SelectCodes($condition,"0","form-control input-sm","CoMarkList",$onclick,$compl,"Valuation By","VALU_TYP"); 
				?>
				</div>

				<div class="form-group col-md-2" id="DivCapThPref">
					<label>Scaling Down %</label>
					<input type="Number" name="IsScaleDown" id="IsScaleDown" value="0" min="0" oninput="validity.valid||(value='');" class="form-control input-sm">
				</div>
				<div class="form-group col-md-2">
					<input type="checkbox" name="IsExamDept" id="IsExamDept" value="Y" style="margin-top:15px;" />&nbsp;&nbsp;Exam Department?
					<br>
					<input type="checkbox" name="IsAcadDept" id="IsAcadDept" value="Y" style="margin-top:05px;" />&nbsp;&nbsp;Academic Department?
				</div>
				<div class="form-group col-md-2">
					<input type="checkbox" name="IsElgDept" id="IsElgDept" value="Y" style="margin-top:15px;" />&nbsp;&nbsp;Eligibility Department?
					<br>
					<input type="checkbox" name="CoCalEC" id="CoCalEC" value="Y" style="margin-top:05px;" />&nbsp;&nbsp;Custom Earned Credit?
					<br>
					<input type="checkbox" name="CoStat" id="CoStat" value="1" style="margin-top:05px;" />Is Active?
				</div>

				<div class="form-group col-md-2">
					<label>Admission Mode<font color="red">*</font></label>
					<?
						$SqlAdmMode="select CdId, CdDesc from codes where CdType='ADM_TYPE' order by CdSeq";
						sel_property("CoAdmMode",$SqlAdmMode,'CdId','CdDesc',$CoAdmMode,'0','0','','multiselect-ui form-control input-sm','',$onclick,$AllId,$AllLabel,"1");
					?>
				</div>
				<div class="form-group col-md-2">
					<label><? echo $CourseCaption; ?> Medium<font color="red">*</font></label>
					<?
						$SqlLang="select LangId, LangName from LanguageMaster where LangStat='1' order by LangSeq";
						sel_property("CoMediums",$SqlLang,'LangId','LangName',$CoMediums,'0','0','','multiselect-ui form-control input-sm','',$onclick,$AllId,$AllLabel,"1");
					?>
				</div>
				<div class="form-group col-md-6" id='CourseYearMaster' style="margin-top:24px;">
				</div>
				<div class="col-md-1">
					<input class="btn btn-primary btn-sm" type="button" name="btn_save" id="btn_save" value="Save" style="margin-top:22px; width:100%;" onclick='return ajax_combo3("AjaxSaveCourse.php","#course_info","#course_display","",".body_overlay","save_course");'/>
				</div>
				<div class="col-md-1">
					 <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:22px; width:100%;" /></a>
				</div>
			</div>
		</div>
	</div>
	<div id="course_display"></div>
	<div id="dropDownSelect"></div>
</div>
</form>
<?php if (PARAM_CONFIG_MODE == 'KKH') { ?>
<script type="text/javascript">
	$(document).ready(function(){
		$("#maxsession font").css("display","none");
	});
</script>
<?php } ?>
<?$InfoSchem=GetINFORMATION_SCHEMA($TblArray,$TabFields,$mysql_database);?>
</body>
</html>