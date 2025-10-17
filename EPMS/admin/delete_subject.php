<script>
function flush()
{
	$('#sel_subject_mast').val('');
	$('#EsCredit').val('');
	$('#EsPrint').val('');
	$('#EsAnsLength').val('');
	$("#td_entry_typ").css("display","none");
	$("#td_part_typ").css("display","none");
	$("#td_head_typ").css("display","none");
	$("#td_ppr").css("display","none");
	$("#td_section").css("display","none");
	$("#td_subsection").css("display","none");
	$("#td_child").css("display","none");
	$("#td_EsCredit").css("display","none");
	$("#td_EsPrint").css("display","none");
	$("#CoMediumsId").css("display","none");
	$("#td_must_pass").css("display","none");
	ajax_combo3("ajax_create_subject.php","#subject","#td_sub","",".body_overlay","cts_exams");
}
</script>
<?php 
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
$EsId=$_REQUEST['spcl_value'];
$ChkDependency=get_val("select EsType from ExamSub where EsParent='$EsId' and EntryStat='1' limit 1","EsType");
$GetEsPSubId=get_val("select EsPSubId  from ExamSub  where EsId='$EsId' limit 1","EsPSubId");

$SubjectMaster=ReferentialIntegrity("ExamSub","EsType","EsParent","$EsId","1"," and EntryStat='1'");
$TabForm=ReferentialIntegrity("TabStuAcademic","StuAcadId","StuAcadEsId","|$GetEsPSubId|","3");
$Admission=ReferentialIntegrity("CtAdmsnForm","AfId","AdmEsId","|$GetEsPSubId|","3");


if($SubjectMaster=='True' or $TabForm=='True' or $Admission=='True')
{
	?><script>flush();</script><?
	new_alert('fa fa-warning', 'WARNING', 'Subject Is Already Used In Transactions...!', 'Red', 'close');
	exit;
}
else
{
	$sql_delete="update ExamSub set EntryStat='0' where EsId='$EsId' limit 1";
	$res_delete=fexecute($sql_delete);
	?><script>
		//After Update Success/Failure Hide All Elements...
		var ArrayEnableF=['sel_faculty','sel_course','sel_branch','EmId','sel_subject_mast','sel_entry','sel_part_type','sel_head','sel_ppr','sel_section'];
		//Calling To Enable Function...
		ArrayEnableF.forEach(enableFunction);
		
		$('#sel_subject_mast').val("");
		$('#btn_save').val("Save");
		$('#btn_save').attr('onclick','return on_final_submit()');
		ajax_combo3("ajax_create_subject.php","#subject","#td_sub","",".body_overlay","cts_exams");
		ajax_combo3("sub_desc.php","#subject","#show_subject","",".body_overlay","show_subject");
	</script><?
	if($res_delete)
	{
		$Master="Subject";
		$Data=array('Mode'=>'D', 'SmbId' =>$EsId);
		WebApi(WEB_API_MODE, $Master, $Data);
			
		?><script>flush();</script><?
		new_alert('fa fa-check', 'SUCCESS', 'Subject Details Deleted Successfully...!', 'Green', 'close');
		exit;
	}
	else
	{
		?><script>flush();</script><?
		new_alert('fa fa-warning', 'WARNING', 'Unable To Delete Subject Details...!', 'Red', 'close');
		exit;
	}
}
F_db_close($conn);
?>