<?
require_once("../shared/shared_files.php");
extract($_POST);
$SpclReservation="|".implode('|', $SpclRes)."|";

$upd="update  icrregnforms set CfFnameMar='$txt_fname_mar',CfMnameMar='$txt_mname_mar',CfLnameMar='$txt_lname_mar',CfMotherMar='$txt_mothname_mar',CfAdmiCate='$sel_admi_cat' ,CfSpclRes='$SpclReservation', CfBoardName='$txt_board',CfCastCert='$sel_caste_cert' ,CfCastVal='$sel_caste_val',CfCrmLayr='$sel_creamy',CfQuotaId='$sel_quota',CfDomicile='$sel_domi',CfState='$sel_state' where FormNo='$FormNo' and uniq_id='$m_uniq_id'";
$resultupd=fexecute($upd);

/*
$sql_doc="select * from doc_upload where FormNo='$FormNo' and uniq_id='$m_uniq_id'";
$res_doc=fexecute($sql_doc);
while($data_doc=farray_fetch($res_doc))
{
	$DocId=$data_doc['DocId'];
	$var='checkbox_'.$DocId;
	$FileName=$_POST[$var];
	
	if($FileName!=$DocId)
	{
		$dupd="update doc_upload set uniq_id='' where  FormNo='$FormNo' and uniq_id='$m_uniq_id' and DocId='$DocId' ";
		$resdupd=fexecute($dupd);
	}
}*/
if($resultupd)
{
	//alert_sucess("stu_enrollement.php?sel_course=$CoId&sel_session=$sel_session&sel_branch=$Branch&EmId=$EmId", "Application Form Submitted Successfully...!");
	alert_sucess("EngToMar.php?page=enroll&mode=edit&FormNo=$FormNo&UniqId=$m_uniq_id", "Application Form Submitted Successfully...!");
}