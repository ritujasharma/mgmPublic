<?php 
require_once("../shared/config.php");
require_once("../shared/funclib/func_chklogs.php");
require_once("../shared/funclib/func_fetch.php");
require_once("../shared/funclib/func_alert.php");
require_once("../shared/table_config.php");
require_once("form_post.php");
$btn_val=$_POST["btn_save"];
extract($_POST);


if($clg_level==''){ $clg_level='N';}
if($count_tot==''){ $count_tot='N';}

//Subject
if($sel_subject_mast=='N')
{
	$sel_entry='S';
	$check_dup=get_val("select EsId from ExamSub where EsCode='$sub_code' and EsType='$sel_entry' and EsEmId='$EmId' and EsStrId='$sel_branch' and EsThPr='$sel_entry' limit 1","EsId");
	if($check_dup!='')
	{
		alert_sucess("create_subject_new.php?sel_faculty=$sel_faculty&sel_course=$sel_course&EmId=$EmId&sel_branch=$sel_branch","Duplicate Subject Data Found...!");
		exit();
	}
	$sql="INSERT INTO ExamSub (EsId, EsEmId, EsStrId, EsType, EsCode, EsName, EsShName, EsLang, EsExempt, EsOpCode, EsCombCode, EsParent, EsPrint, EsSeq, EsLevel, EsOrder, EsPSubCode, EsPSubId, EsHOM, EsMarkGrd, EsCollUni, EsMarksBy, EsGrades, EsMaxMarks, EsQMarks, EsExclTot, EsACF, EsPassMarks, EsPassPC, EsExmMarks, EsExmPC, EsExmAdd, EsDistMarks, EsDistPC, EsDistRem, EsGrdPts, EsCredit, EsMapLEsId, EsSpFlag, EsPartMarks, EsDeAct, EsNoComb, EsThPr, CfEsHead, CfGroupId, EsOldCode, EsConv, EsSubTot, EsSeSr, EsMustPass, EsCsSelType, EsCsMin, EsCsMax, CfExmLvl, CfDontCount, CfNoChld) VALUES ('', '$EmId', '$sel_branch', '$sel_entry', '$sub_code', '$sub_name', '', '', '', '', '', 'S', '', '', '', '', '0', '', '', '', '', '', '', '$tot_marks', '', '', '', '$pass_marks', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '$sel_entry', '', '', '', '', '', '', '', '', '', '', '$clg_level', '$count_tot','$no_ppr')";
	$res=fexecute($sql);
	if($res)
	{
		alert_sucess("create_subject_new.php?sel_faculty=$sel_faculty&sel_course=$sel_course&EmId=$EmId&sel_branch=$sel_branch","Subject Details Saved Successfully...!");
		exit();
	}
}

//Parts-> Internal / External
elseif($sel_entry=='E')
{
	$sub_code=get_val("select EsCode from ExamSub where EsId='$sel_subject_mast' limit 1","EsCode");
	$sub_name=get_val("select EsName from ExamSub where EsId='$sel_subject_mast' limit 1","EsName");
	$check_dup=get_val("select EsId from ExamSub where EsCode='$sub_code' and EsType='$sel_entry' and EsEmId='$EmId' and EsStrId='$sel_branch' and EsThPr='$sel_part_type' limit 1","EsId");
	if($check_dup!='')
	{
		alert_sucess("create_subject_new.php?sel_faculty=$sel_faculty&sel_course=$sel_course&EmId=$EmId&sel_branch=$sel_branch","Duplicate Part Data Found...!");
		exit();
	}
	if($endofsub!="Y"){$endofsub="N";}
	$sql="INSERT INTO ExamSub (EsId, EsEmId, EsStrId, EsType, EsCode, EsName, EsShName, EsLang, EsExempt, EsOpCode, EsCombCode, EsParent, EsPrint, EsSeq, EsLevel, EsOrder, EsPSubCode, EsPSubId, EsHOM, EsMarkGrd, EsCollUni, EsMarksBy, EsGrades, EsMaxMarks, EsQMarks, EsExclTot, EsACF, EsPassMarks, EsPassPC, EsExmMarks, EsExmPC, EsExmAdd, EsDistMarks, EsDistPC, EsDistRem, EsGrdPts, EsCredit, EsMapLEsId, EsSpFlag, EsPartMarks, EsDeAct, EsNoComb, EsThPr, CfEsHead, CfGroupId, EsOldCode, EsConv, EsSubTot, EsSeSr, EsMustPass, EsCsSelType, EsCsMin, EsCsMax, CfExmLvl, CfDontCount, CfNoChld, CfEndOfSub) VALUES ('', '$EmId', '$sel_branch', 'E', '$sub_code', '$sub_name', '', '', '', '', '', '$sel_subject_mast', '', '', '', '', '$sub_code', '', '', '', '', '', '', '$tot_marks', '', '', '', '$pass_marks', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '$sel_part_type', '', '', '', '', '', '', '', '', '', '', '$clg_level', '$count_tot','$no_ppr','$endofsub')";
	$res=fexecute($sql);
	if($res)
	{
		alert_sucess("create_subject_new.php?sel_faculty=$sel_faculty&sel_course=$sel_course&EmId=$EmId&sel_branch=$sel_branch&sel_subject_mast=$sel_subject_mast&sel_entry=$sel_entry","Part Details Saved Successfully...!");
		exit();
	}
}

//Heads-> Theory / Practical / Termwork / Project / Viva / Oral / Dessertation
elseif($sel_entry=='H')
{
	$sel_type=$sel_entry;
	$sub_code=get_val("select EsCode from ExamSub where EsId='$sel_subject_mast' limit 1","EsCode");
	$sub_name=get_val("select EsName from ExamSub where EsId='$sel_subject_mast' limit 1","EsName");
	$EsParent=get_val("select EsId from ExamSub where EsType='E' and EsThPr='$sel_part_type' and EsCode='$sub_code'  and EsEmId='$EmId' and EsStrId='$sel_branch' limit 1","EsId");
	$check_dup=get_val("select EsId from ExamSub where EsCode='$sub_code' and EsParent='$EsParent' and EsType='$sel_entry' and EsEmId='$EmId' and EsStrId='$sel_branch' and EsThPr='$sel_part_type' limit 1","EsId");
	if($check_dup!='')
	{
		alert_sucess("create_subject_new.php?sel_faculty=$sel_faculty&sel_course=$sel_course&EmId=$EmId&sel_branch=$sel_branch&sel_entry=$sel_entry&sel_part_type=$sel_part_type&sel_subject_mast=$sel_subject_mast&sel_ppr=$sel_ppr","Duplicate Head Data Found...!");
		exit();
	}
	if($endofsub!="Y"){$endofsub="N";}
	$sql="INSERT INTO ExamSub (EsId, EsEmId, EsStrId, EsType, EsCode, EsName, EsShName, EsLang, EsExempt, EsOpCode, EsCombCode, EsParent, EsPrint, EsSeq, EsLevel, EsOrder, EsPSubCode, EsPSubId, EsHOM, EsMarkGrd, EsCollUni, EsMarksBy, EsGrades, EsMaxMarks, EsQMarks, EsExclTot, EsACF, EsPassMarks, EsPassPC, EsExmMarks, EsExmPC, EsExmAdd, EsDistMarks, EsDistPC, EsDistRem, EsGrdPts, EsCredit, EsMapLEsId, EsSpFlag, EsPartMarks, EsDeAct, EsNoComb, EsThPr, CfEsHead, CfGroupId, EsOldCode, EsConv, EsSubTot, EsSeSr, EsMustPass, EsCsSelType, EsCsMin, EsCsMax, CfExmLvl, CfDontCount, CfNoChld, CfEndOfSub) VALUES ('', '$EmId', '$sel_branch', '$sel_type', '$sub_code', '$sub_name', '', '', '', '', '', '$EsParent', '', '', '', '', '$sub_code', '', '', '', '', '', '', '$tot_marks', '', '', '', '$pass_marks', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '$sel_head', '', '', '', '', '', '', '', '', '', '', '$clg_level', '$count_tot','$no_ppr','$endofsub')";
	$res=fexecute($sql);
	if($res)
	{
		alert_sucess("create_subject_new.php?sel_faculty=$sel_faculty&sel_course=$sel_course&EmId=$EmId&sel_branch=$sel_branch&sel_entry=$sel_entry&sel_part_type=$sel_part_type&sel_subject_mast=$sel_subject_mast&sel_ppr=$sel_ppr","Head Details Saved Successfully...!");
		exit();
	}
}

//Papers Paper - 1 / Paper - 2 / Not Applicable
elseif($sel_entry=='P')
{
	$sel_type=$sel_entry;
	$sub_code=get_val("select EsCode from ExamSub where EsId='$sel_subject_mast' limit 1","EsCode");
	$sub_name=get_val("select EsName from ExamSub where EsId='$sel_subject_mast' limit 1","EsName");
	$EsParent=get_val_new("select EsId from ExamSub where EsParent='$sel_subject_mast' and EsThPr='$sel_part_type' and EsType='E'  and EsEmId='$EmId' and EsStrId='$sel_branch'","EsId");
	$parent_id=get_val("select EsId from ExamSub where EsParent='$EsParent' and EsThPr='$sel_head' and EsCode='$sub_code' and EsType='H' limit 1","EsId");
	$check_dup=get_val("select EsId from ExamSub where EsCode='$sub_code' and EsParent='$parent_id' and EsType='$sel_entry' and EsEmId='$EmId' and EsStrId='$sel_branch' and EsThPr='$sel_ppr' limit 1","EsId");
	if($check_dup!='')
	{
		alert_sucess("create_subject_new.php?sel_faculty=$sel_faculty&sel_course=$sel_course&EmId=$EmId&sel_branch=$sel_branch","Duplicate Paper Data Found...!");
		exit();
	}
	if($endofsub!="Y"){$endofsub="N";}
	$sql="INSERT INTO ExamSub (EsId, EsEmId, EsStrId, EsType, EsCode, EsName, EsShName, EsLang, EsExempt, EsOpCode, EsCombCode, EsParent, EsPrint, EsSeq, EsLevel, EsOrder, EsPSubCode, EsPSubId, EsHOM, EsMarkGrd, EsCollUni, EsMarksBy, EsGrades, EsMaxMarks, EsQMarks, EsExclTot, EsACF, EsPassMarks, EsPassPC, EsExmMarks, EsExmPC, EsExmAdd, EsDistMarks, EsDistPC, EsDistRem, EsGrdPts, EsCredit, EsMapLEsId, EsSpFlag, EsPartMarks, EsDeAct, EsNoComb, EsThPr, CfEsHead, CfGroupId, EsOldCode, EsConv, EsSubTot, EsSeSr, EsMustPass, EsCsSelType, EsCsMin, EsCsMax, CfExmLvl, CfDontCount, CfNoChld, CfEndOfSub) VALUES ('', '$EmId', '$sel_branch', '$sel_type', '$sub_code', '$sub_name', '', '', '', '', '', '$parent_id', '', '', '', '', '$sub_code', '', '', '', '', '', '', '$tot_marks', '', '', '', '$pass_marks', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '$sel_ppr', '', '', '', '', '', '', '', '', '', '', '$clg_level', '$count_tot','$no_ppr','$endofsub')";
	$res=fexecute($sql);
	if($res)
	{
		alert_sucess("create_subject_new.php?sel_faculty=$sel_faculty&sel_course=$sel_course&EmId=$EmId&sel_branch=$sel_branch&sel_entry=$sel_entry&sel_part_type=$sel_part_type&sel_subject_mast=$sel_subject_mast&sel_head=$sel_head","Paper Details Saved Successfully...!");
		exit();
	}
}

//Section A / B / C / D
elseif($sel_entry=='Sx')
{
	$sel_type=$sel_entry;
	$sub_code=get_val("select EsCode from ExamSub where EsId='$sel_subject_mast' limit 1","EsCode");
	$sub_name=get_val("select EsName from ExamSub where EsId='$sel_subject_mast' limit 1","EsName");
	$PartAutoId=get_val("select EsId from ExamSub where EsParent='$sel_subject_mast' and EsStrId='$sel_branch' and EsEmId='$EmId' and EsType='E' and EsThPr='$sel_part_type'","EsId");
	$HeadAutoId=get_val("select EsId from ExamSub where EsParent='$PartAutoId' and EsStrId='$sel_branch' and EsEmId='$EmId' and EsType='H' and EsThPr='$sel_head'","EsId");
	$EsParent=get_val("select EsId from ExamSub where EsParent='$HeadAutoId' and EsStrId='$sel_branch' and EsEmId='$EmId' and EsType='P' and EsThPr='$sel_ppr'","EsId");
	$check_dup=get_val("select EsId from ExamSub where EsCode='$sub_code' and EsParent='$EsParent' and EsType='$sel_entry' and EsEmId='$EmId' and EsStrId='$sel_branch' and EsThPr='$sel_section' limit 1","EsId");
	if($check_dup!='')
	{
		alert_sucess("create_subject_new.php?sel_faculty=$sel_faculty&sel_course=$sel_course&EmId=$EmId&sel_branch=$sel_branch&sel_entry=$sel_entry&sel_part_type=$sel_part_type&sel_subject_mast=$sel_subject_mast&sel_ppr=$sel_ppr&sel_head=$sel_head","Duplicate Section Data Found...!");
		exit();
	}
	if($endofsub!="Y"){$endofsub="N";}
	$sql="INSERT INTO ExamSub (EsId, EsEmId, EsStrId, EsType, EsCode, EsName, EsShName, EsLang, EsExempt, EsOpCode, EsCombCode, EsParent, EsPrint, EsSeq, EsLevel, EsOrder, EsPSubCode, EsPSubId, EsHOM, EsMarkGrd, EsCollUni, EsMarksBy, EsGrades, EsMaxMarks, EsQMarks, EsExclTot, EsACF, EsPassMarks, EsPassPC, EsExmMarks, EsExmPC, EsExmAdd, EsDistMarks, EsDistPC, EsDistRem, EsGrdPts, EsCredit, EsMapLEsId, EsSpFlag, EsPartMarks, EsDeAct, EsNoComb, EsThPr, CfEsHead, CfGroupId, EsOldCode, EsConv, EsSubTot, EsSeSr, EsMustPass, EsCsSelType, EsCsMin, EsCsMax, CfExmLvl, CfDontCount, CfNoChld, CfEndOfSub) VALUES ('', '$EmId', '$sel_branch', '$sel_type', '$sub_code', '$sub_name', '', '', '', '', '', '$EsParent', '', '', '', '', '$sub_code', '', '', '', '', '', '', '$tot_marks', '', '', '', '$pass_marks', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '$sel_section', '', '', '', '', '', '', '', '', '', '', '$clg_level', '$count_tot','$no_ppr','$endofsub')";
	$res=fexecute($sql);
	if($res)
	{
		alert_sucess("create_subject_new.php?sel_faculty=$sel_faculty&sel_course=$sel_course&EmId=$EmId&sel_branch=$sel_branch&sel_entry=$sel_entry&sel_part_type=$sel_part_type&sel_subject_mast=$sel_subject_mast&sel_ppr=$sel_ppr&sel_head=$sel_head","Section Details Saved Successfully...!");
		exit();
	}
}
//Sub Section I / II / III / IV / V / VI
elseif($sel_entry=='Sbx')
{
	$sel_type=$sel_entry;
	$sub_code=get_val("select EsCode from ExamSub where EsId='$sel_subject_mast' limit 1","EsCode");
	$sub_name=get_val("select EsName from ExamSub where EsId='$sel_subject_mast' limit 1","EsName");
	$CfPartId=get_val("select EsId from ExamSub where  EsCode='$sub_code' and EsThPr='$sel_part_type' and EsType='E' and EsEmId='$EmId' and EsStrId='$sel_branch' limit 1","EsId");
	$CfParentHead=get_val("select EsId from ExamSub where EsCode='$sub_code' and EsParent='$CfPartId' and EsThPr='$sel_head' and EsType='H' and EsEmId='$EmId' and EsStrId='$sel_branch' limit 1","EsId");
	$CfParents=get_val("select EsId from ExamSub where EsCode='$sub_code' and EsParent='$CfParentHead' and EsThPr='$sel_ppr' and EsType='P' and EsEmId='$EmId' and EsStrId='$sel_branch' limit 1","EsId");
	$CfParent=get_val("select EsId from ExamSub where EsCode='$sub_code' and EsThPr='$sel_section' and EsType='Sx' and EsParent='$CfParents'  and EsEmId='$EmId' and EsStrId='$sel_branch' limit 1","EsId");
	$check_dup=get_val("select EsId from ExamSub where EsCode='$sub_code' and EsParent='$CfParent' and EsType='$sel_entry' and EsEmId='$EmId' and EsStrId='$sel_branch' and EsThPr='$sel_sub_sect' limit 1","EsId");
	if($check_dup!='')
	{
		alert_sucess("create_subject_new.php?sel_faculty=$sel_faculty&sel_course=$sel_course&EmId=$EmId&sel_branch=$sel_branch&sel_entry=$sel_entry&sel_part_type=$sel_part_type&sel_subject_mast=$sel_subject_mast&sel_ppr=$sel_ppr&sel_head=$sel_head&sel_section=$sel_section","Duplicate Sub Section Data Found...!");
		exit();
	}
	if($endofsub!="Y"){$endofsub="N";}
	$sql="INSERT INTO ExamSub (EsId, EsEmId, EsStrId, EsType, EsCode, EsName, EsShName, EsLang, EsExempt, EsOpCode, EsCombCode, EsParent, EsPrint, EsSeq, EsLevel, EsOrder, EsPSubCode, EsPSubId, EsHOM, EsMarkGrd, EsCollUni, EsMarksBy, EsGrades, EsMaxMarks, EsQMarks, EsExclTot, EsACF, EsPassMarks, EsPassPC, EsExmMarks, EsExmPC, EsExmAdd, EsDistMarks, EsDistPC, EsDistRem, EsGrdPts, EsCredit, EsMapLEsId, EsSpFlag, EsPartMarks, EsDeAct, EsNoComb, EsThPr, CfEsHead, CfGroupId, EsOldCode, EsConv, EsSubTot, EsSeSr, EsMustPass, EsCsSelType, EsCsMin, EsCsMax, CfExmLvl, CfDontCount, CfNoChld, CfEndOfSub) VALUES ('', '$EmId', '$sel_branch', '$sel_type', '$sub_code', '$sub_name', '', '', '', '', '', '$CfParent', '', '', '', '', '$sub_code', '', '', '', '', '', '', '$tot_marks', '', '', '', '$pass_marks', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '$sel_sub_sect', '', '', '', '', '', '', '', '', '', '', '$clg_level', '$count_tot','$no_ppr','$endofsub')";
	$res=fexecute($sql);
	if($res)
	{
		alert_sucess("create_subject_new.php?sel_faculty=$sel_faculty&sel_course=$sel_course&EmId=$EmId&sel_branch=$sel_branch&sel_entry=$sel_entry&sel_part_type=$sel_part_type&sel_subject_mast=$sel_subject_mast&sel_ppr=$sel_ppr&sel_head=$sel_head&sel_section=$sel_section","Sub Section Details Saved Successfully...!");
		exit();
	}
}
F_db_close($conn); ?>