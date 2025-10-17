<?php 
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$TblArray[]='ExamSub';
$TabFields=array('EsCode','EsName','EsOmrCode');

$DisplayAnsLengthTextBox="style='display:none'";
if(ANS_LENGTH=='TRUE')
{
	$DisplayAnsLengthTextBox="style='display:block'";
}
?>
<html>
<head>
<style type="text/css">
	.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
	.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
<script src="../js/sub_mast.js"></script>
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
<body onload="changeHashOnLoad();">
<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
<form method="post" name="subject" id="subject" autocomplete="off" class="form-group">
	<div class="container-fluid">
		<div class="panel panel-default">
			<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><b>Add Subject</b></div>
			<div class="panel-body" style="background-color:#EEEEEE;">
				<div class="col-md-12" >
					<div class="form-group col-md-2" id="td_faculty">
						<? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("ajax_create_subject.php","#subject","#td_course","",".body_overlay","cts_faculty")'); ?>
					</div>
					<div class="form-group col-md-2" id="td_course">
						<? select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("ajax_create_subject.php","#subject","#td_branch","",".body_overlay","cts_course")'); ?>
					</div>
					<div class="form-group col-md-2" id="td_branch">
						<? select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("ajax_create_subject.php","#subject","#td_exam","",".body_overlay","cts_branch")'); ?>
					</div>
					<div class="form-group col-md-2" id="td_exam">
						<? select_exam("1","0","","form-control input-sm",$disabled,'','ajax_combo3("ajax_create_subject.php","#subject","#td_sub","",".body_overlay","cts_exams")'); ?>
					</div>
					<div class="form-group col-md-2" id="td_sub">
						<? subject_master("",$required,$size,"form-control input-sm",$disabled,$condition,"return onsub_change();"); ?>
					</div>
					<div class="form-group col-md-2" id="td_entry_typ" style="display:none;">
						<? select_entry_typ("","0","","form-control input-sm",$disabled,"","",$order); ?>
					</div>
					<div class="form-group col-md-2" id="td_part_typ" style="display:none;">
						<? select_part_type("","0","","form-control input-sm",$disabled,"","return onchng_part();"); ?>
					</div>
					<div class="form-group col-md-2" id="td_head_typ" style="display:none;">
						<? select_head("1","0","","form-control input-sm",$disabled,"","return onchng_head();"); ?>
					</div>
					<div class="form-group col-md-2" id="td_ppr" style="display:none;">
						<? select_paper("0","0","","form-control input-sm",$disabled,"","return onppr_change();","","","","1"); ?>
					</div>
					<div class="form-group col-md-2" id="td_section" style="display:none;">
						<? select_section("0","0","","form-control input-sm",$disabled,"","return onsect_change();"); ?>
					</div>
					<div class="form-group col-md-2" id="td_subsection" style="display:none;">
						<? select_sub_sect("0","0","","form-control input-sm",$disabled,"","return onchng_subsect();"); ?>
					</div>
					<div class="form-group col-md-2" id="td_child" style="display:none;">
						<label id="child_label"></label>
						<input type="text" name="CfNoChild" id="CfNoChild" class="form-control input-sm">
					</div>
					<div class="form-group col-md-2" id="td_sub_code" style="display:none;">
						<label id="escode_label">Subject Code</label>
						<input type="text" name="subject_code" id="subject_code" class="form-control input-sm">
					</div>
					<div class="form-group col-md-2" id="td_omrsub_code" style="display:none;">
						<label id="escode_label">OMR Subject Code</label>
						<input type="text" name="EsOmrCode" id="EsOmrCode" class="form-control input-sm" >
					</div>
					<input type="hidden" name="OMR_CODE" id="OMR_CODE" value='<? echo OMR_CODE;?>' > 
					<div class="form-group col-md-2" id="td_sub_name" style="display:none;">
						<label id="esname_label">Subject Name</label>
						<input type="text" name="subject_name" id="subject_name" class="form-control input-sm">
					</div>
					<div class="form-group col-md-2" id="td_pass_marks" style="display:none;">
						<label>Passing Marks</label>
						<input type="number" name="pass_marks" id="pass_marks" class="form-control input-sm"> <!-- onkeypress="if ( isNaN( String.fromCharCode(event.keyCode) )) return false;" -->
					</div>
					<div class="form-group col-md-2" id="td_tot_marks" style="display:none;">
						<label>Total Marks</label>
						<input type="number" name="tot_marks" id="tot_marks" class="form-control input-sm">
					</div>
					<div class="form-group col-md-2" id="td_dist_marks" style="display:none;">
						<label>Distinction Marks</label>
						<input type="number" name="DistinctionMks" id="DistinctionMks" class="form-control input-sm">
					</div>
					<div class="form-group col-md-1" id="td_EsCredit" style="display:none;">
						<label>Credits</label>
						<input type="number" name="EsCredit" id="EsCredit" class="form-control input-sm">
					</div>
					<div class="form-group col-md-1" id="td_AnsLength"  <?php echo $DisplayAnsLengthTextBox; ?>>
						<label>Ans. Size</label>
						<input type="number" name="EsAnsLength" id="EsAnsLength" class="form-control input-sm">
					</div>
					<div class="form-group col-md-1" id="td_EsPrint" style="display:none;">
						<label>Print Seq.</label>
						<input type="number" name="EsPrint" id="EsPrint" class="form-control input-sm">
					</div>
					<div class="form-group col-md-2" id="CoMediumsId" style="display:none;">
						<label>Medium<!-- <font color="red">*</font> --></label><?
						$SqlLang="select LangId, LangName from LanguageMaster where LangStat='1' order by LangSeq";
						sel_property("EsMediums",$SqlLang,'LangId','LangName',$EsMediums,'0','0','','form-control input-sm multiselect-ui','',$onclick,$AllId,$AllLabel,"1");
						?>
					</div>
					<div class="form-group col-md-2" id="td_must_pass" style="display:none;">
						<label>Must Pass Subject</label>
						<select name="ArrMustPassEsId[]" id="MustPassEsId" style="width:100%;font-size:10px;" size="7" class="form-control input-sm">
						<?php
						$SqlExamSub="select EsName, EsId from ExamSub where EsEmId='$EmId' and EntryStat='1' and EsType='S' and EsId!='$sel_Subject'";
						$ResExamSub=fexecute($SqlExamSub);
						while($GetExamSub=farray_fetch($ResExamSub))
						{
							extract($GetExamSub);
							?><option value="<? echo $EsId; ?>"><? echo $EsName; ?></option><?php
						}
						?>
						</select>
					</div>
					<div class="form-group col-md-3" id="td_opcode" style="display:none;">
						<?php
						if(OP_SUB_CODE=="SINGLE")
						{
							select_op_code("",$refresh,$required,$size,"form-control input-sm",$disabled,$onclick); 
						}
						elseif(OP_SUB_CODE=="MULTI")
						{
							$SqlOpCode="select OpCode from EsOptions where OpEmId='$EmId' and OpStrId='$sel_branch'";
							$ResOpCode=fexecute($SqlOpCode);
							while($GetOpCode=farray_fetch($ResOpCode))
							{
								extract($GetOpCode);
								$ArrOpCode[]=$OpCode;
							}
							?>
							<label>Specialization | Elective Group</label>
							<select name="ArrOpCode[]" id="ArrOpCode" style="width:100%;font-size:10px;" size="7">
								<option value="">None</option>
								<?
								foreach($ArrOpCode as $SingleOpCode)
								{
									?><option value="<? echo $SingleOpCode; ?>"><? echo $SingleOpCode; ?></option><?
								}
								?>
							</select>
							<?
						}
						?>
					</div>
					<div class="form-group col-md-2" id="td_colg_level" style="display:none;">
						<input type="checkbox" name="CfExmLvl" id="CfExmLvl" value="C"> College Level Subject?<br>
						<input type="checkbox" name="CfDontCount" id="CfDontCount" value="Y"> Exclude In Grand Total?<br>
						<input type="checkbox" name="CfCoreSub" id="CfCoreSub" value="Y"> Non Core Subject?<br>
						<input type="checkbox" name="CfIsLmss" id="CfIsLmss" value="1"> LMS Subject?<br>
						<!-- <input type="checkbox" name="EsMustPass" id="EsMustPass" value="1"> Must Pass This Subject?<br> -->
						<input type="checkbox" name="EsCsSelTypes" id="EsCsSelTypes" value="1"> Compulsory Subject?
					</div>
					<div class="form-group col-md-2" id="td_hierarchy" style="display:none;">
						<input type="checkbox" name="EndOfChild" id="EndOfChild" value="Y"> Do Marks Entry Here?<br>
						<!-- <input type="checkbox" name="CfIsExams" id="CfIsExams" value="1"> Conduct Exam Here?<br> -->
						<input type="checkbox" name="CfIsRevals" id="CfIsRevals" value="1"> Do Revaluation Here?<br>
						<input type="checkbox" name="CfIsAnss" id="CfIsAnss" value="1"> Print Answersheet Here?<br>
						<span id="SpanOfEsExclTot" style="display:none;">
							<input type="checkbox" name="EsExclTots" id="EsExclTots" value="Y"> Calculate Grand Total<br>
						</span>
						<span id="SpanOfRemedialExm" style="display:none;">
							<input type="checkbox" name="RemedialExam" id="RemedialExam" value="Y"> Remedial Exam?<br>
						</span>
						<input type="checkbox" name="DontMarkFailIfAbsent" id="DontMarkFailIfAbsent" value="1"> Don’t Mark Fail If Absent<br>
						<span id="DivApprAllHeadIfFailAtSub">
						<input type="checkbox" name="AppearAllHeadIfFailAtSubject" id="AppearAllHeadIfFailAtSubject" value="1"> Appear All Head If Failed In Subject<br>
						<span id="SpanOfEsExclTot" style="display:none;">
					</div>
					
					<div class="col-md-1">
                        <div style="margin-top:22px;" id="Btn">
                            <input style="width:100%;" class="btn btn-primary btn-sm" type="button" id="btn_save" name="btn_save" onclick='return on_final_submit();' value="Save" />
						</div>
                    </div>
                    <!-- <div class="col-md-1">
                         <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="BtnBack" value="Back" style="margin-top:22px; width:100%;" /></a>
                    </div> -->
				</div>
			</div>
		</div>
		<div id="show_subject">
		</div>
		<div id="messages">
		</div>
		<div id="edit_msg">
		</div>
		<div id="dropDownSelect"></div>
	</div>
	<input type="hidden" name="IsRemedial" id="IsRemedial">
	<input type="hidden" name="RemedialLevel" id="RemedialLevel">
</form><?
$InfoSchem=GetINFORMATION_SCHEMA($TblArray,$TabFields,$mysql_database,'1');

foreach($InfoSchem as $Key => $schem)
{
	if($Key=='EsCode'){ $COLUMN_NAME='subject_code';}
	elseif($Key=='EsOmrCode'){ $COLUMN_NAME='EsOmrCode';}
	elseif($Key=='EsName'){ $COLUMN_NAME='subject_name';}
	?> <script> $("#<? echo $COLUMN_NAME?>").attr('maxlength','<? echo $schem;?>');</script><?
}
?>
</body>
</html>