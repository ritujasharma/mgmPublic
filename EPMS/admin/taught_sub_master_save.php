<?
require_once("../shared/config.php");
require_once("../shared/funclib/func_chklogs.php");
require_once("../shared/funclib/func_fetch.php");
require_once("../shared/funclib/func_alert.php");
require_once("../shared/table_config.php");
require_once("form_post.php");
$btn_val=$_POST["btn_save"];
$mode = $_REQUEST['mode'];
$EsId = $_REQUEST['hid_esid'];
$EsThPr = $_REQUEST['EsThPr'];
$del_EsId = $_REQUEST['EsId'];

$faculty = $_REQUEST['faculty'];
$course = $_REQUEST['course'];
$branch = $_REQUEST['branch'];
$exam = $_REQUEST['exam'];
$entry_type =$_REQUEST['entry_type'];
$subject =$_REQUEST['subject'];

extract($_POST);
//For Update Subject Details
if($mode =='edit'){
	$sql ="UPDATE  CtTaughtSub SET EsName = '$sub_name', EsCode='$sub_code' where EsId ='$EsId' limit 1";
	$sql2 ="UPDATE  CtTaughtSub SET EsCode='$sub_code' where EsParent ='$EsId'";
	$res=fexecute($sql);
	$res2=fexecute($sql2);
	if($res and $res2)
	{
		alert_sucess("taught_subject_master.php?sel_faculty=$faculty&sel_course=$course&EmId=$exam&sel_branch=$branch","Subject Details Updated Successfully...!");
		exit();
	}
}
//For Update Paper Details
if($mode =='editP'){
	$sqlP ="UPDATE  CtTaughtSub SET EsName = '$ppr_name'  where EsId ='$EsId' and EsType= 'P' limit 1 ";
	$resP=fexecute($sqlP);

	if($resP)
	{
		alert_sucess("taught_subject_master.php?sel_faculty=$faculty&sel_course=$course&EmId=$exam&sel_branch=$branch&sel_entry=$entry_type&sel_subject_mast=$subject","Paper Details Updated Successfully...!");
		exit();
	}
}
//For Delete Subject Or Paper
if($mode =='delete')
{
	$sql_delete="Delete from CtTaughtSub where EsId='$del_EsId' limit 1";
	$sql_delete2="Delete from CtTaughtSub where EsParent='$del_EsId' limit 1";
	$res_delete=fexecute($sql_delete);
	$res_delete2=fexecute($sql_delete2);
	if($res_delete or $res_delete2){
			alert_sucess("taught_subject_master.php","Data Deleted Successfully...!!");
		}
		else{
			alert_fail("taught_subject_master.php","Unable To Delete Data...!!");
		}
}

//For New Subject Entry
if($sel_subject_mast=='N')
{
	$sel_entry='S';
	$check_dupli=get_val("select EsId from CtTaughtSub where EsCode='$sub_code' and EsType='$sel_entry' and EsEmId='$EmId' and EsStrId='$sel_branch' and EsThPr='$sel_entry' limit 1","EsId");
	if($check_dupli!='')
	{
		alert_sucess("taught_subject_master.php?sel_faculty=$sel_faculty&sel_course=$sel_course&EmId=$EmId&sel_branch=$sel_branch","Duplicate Subject Data Found...!");
		exit();
	}
	/*$sql ="INSERT INTO CtTaughtSub(EsId, EsEmId, EsStrId, EsType, EsCode, EsName, EsShName, EsLang, EsExempt, EsOpCode, EsCombCode, EsParent, EsPrint, EsSeq, EsLevel, EsOrder, EsPSubCode, EsPSubId, EsHOM, EsMarkGrd, EsCollUni, EsMarksBy, EsGrades, EsMaxMarks, EsQMarks, EsExclTot, EsACF, EsPassMarks, EsPassPC, EsExmMarks, EsExmPC, EsExmAdd, EsDistMarks, EsDistPC, EsDistRem, EsGrdPts, EsCredit, EsMapLEsId, EsSpFlag, EsPartMarks, EsDeAct, EsNoComb, EsThPr, CfEsHead, CfGroupId, EsOldCode, EsConv, EsSubTot, EsSeSr, EsMustPass, EsCsSelType, EsCsMin, EsCsMax, CfExmLvl, CfDontCount, CfNoChld, CfEndOfSub) VALUES ('','$EmId','$sel_branch','S','$sub_code','$sub_name','','','','','','S','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','','S','','','','','','','','','','','','','$no_of_paper','')";*/
	$sql ="INSERT INTO CtTaughtSub (EsId, EsEmId, EsStrId, EsType, EsCode, EsName, EsParent, EsThPr,CfNoChld) VALUES ('', '$EmId', '$sel_branch', '$sel_entry', '$sub_code', '$sub_name','S','S','$no_of_paper')";
	$res=fexecute($sql);
	if($res)
	{
		alert_sucess("taught_subject_master.php?sel_faculty=$sel_faculty&sel_course=$sel_course&EmId=$EmId&sel_branch=$sel_branch","Subject Details Saved Successfully...!");
		exit();
	}
}
elseif ($sel_entry='P') {
	$sub_code =get_val("select EsCode from CtTaughtSub where EsId ='$sel_subject_mast' limit 1","EsCode");
	$check_dupli=get_val("select EsId from CtTaughtSub where EsCode='$sub_code' and EsType='$sel_entry' and EsEmId='$EmId' and EsStrId='$sel_branch' and EsThPr='$sel_ppr' and EsParent ='$sel_subject_mast' limit 1","EsId");
	if($check_dupli!='')
	{
		alert_sucess("taught_subject_master.php?sel_faculty=$sel_faculty&sel_course=$sel_course&EmId=$EmId&sel_branch=$sel_branch","Duplicate Paper Data Found...!");
		exit();die();
	}
	if($ppr_name ==""){
		$sql ="INSERT INTO CtTaughtSub(EsId, EsEmId, EsStrId, EsType, EsCode, EsName,EsParent, EsThPr, CfNoChld) VALUES ('','$EmId','$sel_branch','$sel_entry','$sub_code','NA','$sel_subject_mast','$sel_ppr','$no_of_paper')";
	}else{
		$sql ="INSERT INTO CtTaughtSub(EsId, EsEmId, EsStrId, EsType, EsCode, EsName,EsParent, EsThPr, CfNoChld) VALUES ('','$EmId','$sel_branch','$sel_entry','$sub_code','$ppr_name','$sel_subject_mast','$sel_ppr','$no_of_paper')";
	}
	$res=fexecute($sql);
	if($res)
	{
		alert_sucess("taught_subject_master.php?sel_faculty=$sel_faculty&sel_course=$sel_course&EmId=$EmId&sel_branch=$sel_branch&sel_entry=$sel_entry&sel_subject_mast=$sel_subject_mast","Paper Details Saved Successfully...!");
		exit();
	}
}


?>