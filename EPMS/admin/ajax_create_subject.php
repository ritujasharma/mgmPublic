<?
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
extract($_POST);
if($_GET['spcl_value']=="cts_faculty")
{
	?><script>
		$("#sel_course").val('');
		$("#sel_branch").val('');
		$("#EmId").val('');
		$("#sel_subject_mast").val('');
		$("#subject_code").val('');
		$("#EsOmrCode").val('');
		$("#subject_name").val('');
		$("#pass_marks").val('');
		$("#tot_marks").val('');	
		$("#td_sub_code").css("display","none");
		$("#td_omrsub_code").css("display","none");
		$("#td_sub_name").css("display","none");
		$("#td_pass_marks").css("display","none");
		$("#td_tot_marks").css("display","none");
		$("#td_dist_marks").css("display","none");
		$("#td_colg_level").css("display","none");
		$("#td_hierarchy").css("display","none");
		$("#td_child").css("display","none");
		$("#td_ppr").css("display","none");
		$("#td_section").css("display","none");
		$("#td_subsection").css("display","none");
		$("#td_entry_typ").css("display","none");
		$("#td_part_typ").css("display","none");
		$("#td_head_typ").css("display","none");
		$("#td_opcode").css("display","none");
		$("#CoMediums").val('');
		$("#CoMediumsId").css("display","none");
	</script><?
	select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("ajax_create_subject.php","#subject","#td_branch","",".body_overlay","cts_course")');
}

if($_GET['spcl_value']=="cts_course")
{
	?><script>
		$("#sel_branch").val('');
		$("#EmId").val('');
		$("#sel_subject_mast").val('');
		$("#subject_code").val('');
		$("#EsOmrCode").val('');
		$("#subject_name").val('');
		$("#pass_marks").val('');
		$("#tot_marks").val('');
		$("#td_sub_code").css("display","none");
		$("#td_omrsub_code").css("display","none");
		$("#td_sub_name").css("display","none");
		$("#td_pass_marks").css("display","none");
		$("#td_tot_marks").css("display","none");
		$("#td_dist_marks").css("display","none");
		$("#td_colg_level").css("display","none");
		$("#td_hierarchy").css("display","none");
		$("#td_child").css("display","none");
		$("#td_ppr").css("display","none");
		$("#td_section").css("display","none");
		$("#td_subsection").css("display","none");
		$("#td_entry_typ").css("display","none");
		$("#td_part_typ").css("display","none");
		$("#td_head_typ").css("display","none");
		$("#td_opcode").css("display","none");
		$("#CoMediums").val('');
		$("#CoMediumsId").css("display","none");
	</script><?
	select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("ajax_create_subject.php","#subject","#td_exam","",".body_overlay","cts_branch")');
}

if($_GET['spcl_value']=="cts_branch")
{
	?><script>
		$("#EmId").val('');
		$("#sel_subject_mast").val('');
		$("#subject_code").val('');
		$("#EsOmrCode").val('');
		$("#subject_name").val('');
		$("#pass_marks").val('');
		$("#tot_marks").val('');
		$("#td_sub_code").css("display","none");
		$("#td_omrsub_code").css("display","none");
		$("#td_sub_name").css("display","none");
		$("#td_pass_marks").css("display","none");
		$("#td_tot_marks").css("display","none");
		$("#td_dist_marks").css("display","none");
		$("#td_colg_level").css("display","none");
		$("#td_hierarchy").css("display","none");
		$("#td_child").css("display","none");
		$("#td_ppr").css("display","none");
		$("#td_section").css("display","none");
		$("#td_subsection").css("display","none");
		$("#td_entry_typ").css("display","none");
		$("#td_part_typ").css("display","none");
		$("#td_head_typ").css("display","none");
		$("#td_opcode").css("display","none");
		$("#CoMediums").val('');
		$("#CoMediumsId").css("display","none");
	</script><?
	select_exam("1","0","","form-control input-sm",$disabled,'','ajax_combo3("ajax_create_subject.php","#subject","#td_sub","",".body_overlay","cts_exams")');
}

if($_GET['spcl_value']=='cts_exams')
{	?><script>
		$("#sel_subject_mast").val('');
		$("#subject_code").val('');
		$("#EsOmrCode").val('');
		$("#subject_name").val('');
		$("#pass_marks").val('');
		$("#tot_marks").val('');
		$("#td_dist_marks").val('');
		$("#EndOfChild").prop('checked', false);
		$("#td_sub_code").css("display","none");
		$("#td_omrsub_code").css("display","none");
		$("#td_sub_name").css("display","none");
		$("#td_pass_marks").css("display","none");
		$("#td_tot_marks").css("display","none");
		$("#td_dist_marks").css("display","none");
		$("#td_colg_level").css("display","none");
		$("#td_hierarchy").css("display","none");
		$("#td_child").css("display","none");
		$("#td_ppr").css("display","none");
		$("#td_section").css("display","none");
		$("#td_subsection").css("display","none");
		$("#td_entry_typ").css("display","none");
		$("#td_part_typ").css("display","none");
		$("#td_head_typ").css("display","none");
		$("#CoMediums").val('');
		$("#CoMediumsId").css("display","none");
		$("#td_opcode").css("display","none");
	</script>
	<?php
	$SqlExams="select EmConfig from Exams where EmId=$EmId limit 1";
	$ResExams=fexecute($SqlExams);
	$GetExams=farray_fetch($ResExams);
	extract($GetExams);
	$ArrOfEmConfig=json_decode($EmConfig);
	$IsRemedial=$ArrOfEmConfig[0]->IsRemedial;
	$RemedialLevel=$ArrOfEmConfig[0]->RemedialLevel;
	?><script>$("#IsRemedial").val("<?php echo $IsRemedial; ?>");</script><?php
	?><script>$("#RemedialLevel").val("<?php echo $RemedialLevel; ?>");</script><?php

	subject_master("",$required,$size,"form-control input-sm",$disabled,$condition,"return onsub_change();");
}

if($_GET['spcl_value']=='cts_heads')
{
	if($sel_entry=='P' or $sel_entry=='Sx' or $sel_entry=='Sbx')
	{
		$EsPCode=get_val("select EsPSubCode from ExamSub where EsId='$sel_subject_mast' and EntryStat='1' limit 1","EsPSubCode");
		$EsParentHead=get_val("select EsId from ExamSub where EsEmId='$EmId' and EsParent='$sel_subject_mast' and EsPSubCode='$EsPCode' and EsType='E' and EsThPr='$sel_part_type' and EntryStat='1' limit 1","EsId");
		$SqlCond="select distinct(EsThPr) from ExamSub where EsEmId='$EmId' and EsPSubCode='$EsPCode' and EsType='H' and EsParent='$EsParentHead' and EntryStat='1'";
		$ResCond=fexecute($SqlCond);
		while($DataCond=farray_fetch($ResCond))
		{
			$PartTypes[]=$DataCond['EsThPr'];
		}
		$condition=" and CdCode IN ( '" . implode($PartTypes, "', '") . "' )";
	}
	select_head("1","0","","form-control input-sm",$disabled,$condition,"return onchng_head();");
}

if($_GET['spcl_value']=='cts_ppr')
{
	select_paper("0","0","","form-control input-sm",$disabled,"","return onppr_change();","","","","1");
}

if($_GET['spcl_value']=='cts_ppr_edit')
{
	select_paper("0","0","","form-control input-sm",$disabled,"","return onppr_change();","","","1","1","1");
}

if($_GET['spcl_value']=='cts_section')
{
	select_section("0","0","","form-control input-sm",$disabled,"","return onsect_change();");
}

if($_GET['spcl_value']=='cts_section_edit')
{
	select_section("0","0","","form-control input-sm","","","return onsect_change();","","","","1");
}

if($_GET['spcl_value']=='cts_subsection')
{
	select_sub_sect("0","0","","form-control input-sm",$disabled,"","return onchng_subsect();");
}

if($_GET['spcl_value']=='cts_subsection_edit')
{
	select_sub_sect("0","0","","form-control input-sm","","","return onchng_subsect();","1");
}

if($_GET['spcl_value']=='MustPassEsId')
{
	$Arrdel_id=explode(',',$_REQUEST['del_id']);
	$MustPassEsId=explode('|',$Arrdel_id[1]);
	?>
	<label>Must Pass Subject</label>
	<select name="ArrMustPassEsId[]" id="MustPassEsId"  style="width:100%;font-size:10px;" size="7" class="multiselect-ui" multiple="multiple">
	<?php
	$SqlExamSub="select EsName, EsId from ExamSub where EsEmId='$EmId' and EntryStat='1' and EsType='S' and EsId!='$Arrdel_id[0]'";
	$ResExamSub=fexecute($SqlExamSub);
	while($GetExamSub=farray_fetch($ResExamSub))
	{
		extract($GetExamSub);
		?><option value="<? echo $EsId; ?>" <? if(in_array($EsId,$MustPassEsId)){ ?> selected <?}?> ><? echo $EsName; ?></option><?php
	}
	?>
	</select>
	<?php
}

 if ($_GET['spcl_value']=='EsMediumSelect') 
{
	 $ArrEsMedium='"'.implode('","',array_filter(explode("|",$_REQUEST['del_id']))).'"';
	?>
	<label>Medium<!-- <font color="red">*</font> --></label><?
	$SqlLang="select LangId, LangName from LanguageMaster where LangStat='1' order by LangSeq";
	sel_property("EsMediums",$SqlLang,'LangId','LangName',$EsMediums,'0','0','','form-control input-sm multiselect-ui','',$onclick,$AllId,$AllLabel,"1");
	?> <script>  $("#EsMediums").val([<? echo $ArrEsMedium; ?>]); </script><?
}
if($_GET['spcl_value']=='cts_op_code')
{
	$Arrdel_id=array_filter(explode('|',$_REQUEST['del_id']));
	if(OP_SUB_CODE=="SINGLE")
	{
		select_op_code("",$refresh,$required,$size,"form-control input-sm",$disabled,$onclick); 
	}
	elseif(OP_SUB_CODE=="MULTI")
	{
		unset($ArrOpCode);
		$SqlOpCode="select OpCode, OpGrpName, OpSpFlag from EsOptions where OpEmId='$EmId' and OpStrId='$sel_branch'";
		$ResOpCode=fexecute($SqlOpCode);
		while($GetOpCode=farray_fetch($ResOpCode))
		{
			extract($GetOpCode);
			$ArrOpCode[]=$OpCode;
			$ArrOpGrpName[]=$OpGrpName;

			if($OpSpFlag=='NA')
			{
				$ArrOpSpecial[]="Not Applicable | ";
			}
			elseif($OpSpFlag!='NA' and $OpSpFlag!='')
			{
				$ArrOpSpecial[]="".get_val("select SpecName from SpecializationMaster where EntryStat='1' and SpecBrId='$sel_branch' and SpecId='$OpSpFlag' limit 1","SpecName")." | "; 
			}
		}?>
		<label>Specialization | Elective Group</label>
		<select name="ArrOpCode[]" id="ArrOpCode"  style="width:100%;font-size:10px;" size="7" class="multiselect-ui"  multiple="multiple">
			<option value="" <? if(empty($Arrdel_id)){ ?> selected <?}?>>Not Applicable</option><?
			foreach($ArrOpCode as $Key=> $SingleOpCode)
			{ 
				$SingleOpGrpName= $ArrOpGrpName[$Key];
				$SingleOpSpecial= $ArrOpSpecial[$Key];
				?><option value="<? echo $SingleOpCode; ?>" <? if(in_array($SingleOpCode,$Arrdel_id)){ ?> selected <?}?> ><? echo $SingleOpSpecial.$SingleOpGrpName; ?></option><?
			}?>
		</select><?
	}
}

if($_GET['spcl_value']=='show_subject' and $tot_marks<$pass_marks)
{
	?><script>$("#pass_marks").val(''); $("#tot_marks").val(''); ajax_combo3("sub_desc.php","#subject","#show_subject","",".body_overlay","show_subject");</script><?
	new_alert('fa fa-warning', 'WARNING', 'Passing Marks Should Always Be Less Than Total Marks...!', 'Red', 'close');
	exit();
}

if($_GET['spcl_value']=='show_subject' and $CfNoChild=='1')
{
	?><script>$("#CfNoChild").val(''); ajax_combo3("sub_desc.php","#subject","#show_subject","",".body_overlay","show_subject");</script><?
	new_alert('fa fa-warning', 'WARNING', 'Please Enter Valid No. of Papers / Sections / Sub Sections...!', 'Red', 'close');
	exit();
}

if($_GET['spcl_value']=='show_subject')
{
	if($sel_subject_mast=='N'){ $EsParent='0'; $EsType='S'; $EsThPr='S'; $EsCode=$subject_code; $msg="Subject Details Already Exists...!";}
	else
	{
		$EsType=$sel_entry;
		$EsPCode=get_val("select EsPSubCode from ExamSub where EsId='$sel_subject_mast' and EntryStat='1' limit 1","EsPSubCode");
		
		if($sel_entry=='E')
		{ 
			$EsParent=$sel_subject_mast; $msg="Part Details Already Exists...!"; $EsThPr=$sel_part_type;
		}
		if($sel_entry=='H')
		{ 
			$EsParent=get_val("select EsId from ExamSub where EsParent='$sel_subject_mast' and EsEmId='$EmId' and EsStrId='$sel_branch' and EsThPr='$sel_part_type' and EntryStat='1' limit 1","EsId"); $EsThPr=$sel_head;
			$msg="Head Details Already Exists...!";
		}
		if($sel_entry=='P')
		{ 
			$EsCode=$subject_code;
			$EsName="";
			$EsPartId=get_val("select EsId from ExamSub where EsParent='$sel_subject_mast' and EsEmId='$EmId' and EsStrId='$sel_branch' and EsThPr='$sel_part_type' and EntryStat='1' limit 1","EsId");
			$EsParent=get_val("select EsId from ExamSub where EsParent='$EsPartId' and EsEmId='$EmId' and EsStrId='$sel_branch' and EsThPr='$sel_head' and EntryStat='1' limit 1","EsId");
			$EsThPr=$sel_ppr;
			$msg="Paper Details Already Exists...!";
		}
		if($sel_entry=='Sx')
		{ 
			$EsCode=$subject_code;
			$EsName="";
			$EsPartId=get_val("select EsId from ExamSub where EsParent='$sel_subject_mast' and EsEmId='$EmId' and EsStrId='$sel_branch' and EsThPr='$sel_part_type' and EntryStat='1' limit 1","EsId");
			$EsHeadId=get_val("select EsId from ExamSub where EsParent='$EsPartId' and EsEmId='$EmId' and EsStrId='$sel_branch' and EsThPr='$sel_head' and EntryStat='1' limit 1","EsId");
			$EsParent=get_val("select EsId from ExamSub where EsParent='$EsHeadId' and EsEmId='$EmId' and EsStrId='$sel_branch' and EsThPr='$sel_ppr' and EntryStat='1' limit 1","EsId");
			$EsThPr=$sel_section;
			$msg="Section Details Already Exists...!";
		}
		if($sel_entry=='Sbx')
		{ 
			$EsCode=$subject_code;
			$EsName="";
			$EsPartId=get_val("select EsId from ExamSub where EsParent='$sel_subject_mast' and EsEmId='$EmId' and EsStrId='$sel_branch' and EsThPr='$sel_part_type' and EntryStat='1' limit 1","EsId");
			$EsHeadId=get_val("select EsId from ExamSub where EsParent='$EsPartId' and EsEmId='$EmId' and EsStrId='$sel_branch' and EsThPr='$sel_head' and EntryStat='1' limit 1","EsId");
			$EsPaper=get_val("select EsId from ExamSub where EsParent='$EsHeadId' and EsEmId='$EmId' and EsStrId='$sel_branch' and EsThPr='$sel_ppr' and EntryStat='1' limit 1","EsId");
			$EsParent=get_val("select EsId from ExamSub where EsParent='$EsPaper' and EsEmId='$EmId' and EsStrId='$sel_branch' and EsThPr='$sel_section' and EntryStat='1' limit 1","EsId");
			$EsThPr=$sel_sub_sect;
			$msg="Sub Section Details Already Exists...!";
		}
		
		$ChkDuplicate=get_val("select EsId from ExamSub where EsPSubCode='$EsPCode' and EsEmId='$EmId' and EsStrId='$sel_branch' and EsType='$EsType' and EsThPr='$EsThPr' and EsParent='$EsParent' and EntryStat='1' limit 1","EsId");
		$ChkMarksValid=get_val("select EsMaxMarks from ExamSub where EsId='$EsParent' and EsEmId='$EmId' and EsStrId='$sel_branch' and EntryStat='1' limit 1","EsMaxMarks");
		if($tot_marks > $ChkMarksValid)
		{
			?><script>$("#pass_marks").val(''); $("#tot_marks").val(''); ajax_combo3("sub_desc.php","#subject","#show_subject","",".body_overlay","show_subject");</script><?
			new_alert('fa fa-warning', 'WARNING', 'Marks Should Be Less Than '.$ChkMarksValid.'...!', 'Red', 'close');
			exit();
		}

		
	}
}

if($ChkDuplicate=='')
{
	$CheckEsConfig = ['DontMarkFailIfAbsent','RemedialExam'];
    if ($EsType == 'S') 
    {
        array_push($CheckEsConfig,'AppearAllHeadIfFailAtSubject');
    }
    $ArrOfTrueFalseValues = array();
    foreach ($CheckEsConfig as $IndexEsCon => $EsConfigHtmlEle) 
    {
        if (isset($$EsConfigHtmlEle) AND !empty($$EsConfigHtmlEle)) 
        {
            $SetTrueFalse = 1;
            $ArrOfTrueFalseValues[$EsConfigHtmlEle] = $SetTrueFalse;
        }
        else
        {
            $SetTrueFalse = 0;
            $ArrOfTrueFalseValues[$EsConfigHtmlEle] = $SetTrueFalse;
        }
    }
    $ArrEsConfig[] = $ArrOfTrueFalseValues;
    $JsonEsConfig = json_encode($ArrEsConfig);
    $CondiEsConfig = "$JsonEsConfig";

	if($_GET['spcl_value']=='show_subject' and $EsType=='S')
	{
		$subject_code=trim($subject_code);
    	$subject_code = mysqli_real_escape_string($conn, $subject_code);
		$subject_name=trim($subject_name);
    	$subject_name = mysqli_real_escape_string($conn, $subject_name);

		if($CfExmLvl==''){ $CfExmLvl='U';}
		if($CfDontCount==''){ $CfDontCount='N';}
		if($EsCsSelTypes==''){ $EsCsSelTypes='0';}
		$EmTotSub=get_val("select EmTotSub from Exams where EmId='$EmId' and EntryStat='1' limit 1","EmTotSub");
		$EsTotSub=get_val("select count(EsId) as Cnt1 from ExamSub where EsEmId='$EmId' and EsType='S' and EntryStat='1'","Cnt1");
		if($EmTotSub < $EsTotSub+1)
		{
			new_alert('fa fa-warning', 'WARNING', 'Only '.$EmTotSub. ' Subjects Allowed Under This Exam As Per Defined In Exam Master...!', 'Red', 'close','');
			exit();
		}

		if(PARAM_CONFIG_MODE=='BATU')
		{
			$CheckDupEsCode=get_val("select EsId from ExamSub where EsCode='$subject_code' and EsEmId IN (select EmId from Exams where CfCoId=$sel_course and CfBrId=$sel_branch and EntryStat=1) and EntryStat='1' limit 1","EsId");
			if($CheckDupEsCode!='')
			{
				$msg="Within Same Branch Subject Code Shuld Be Unique...!";
				new_alert('fa fa-warning', 'WARNING', $msg, 'Red', 'close','');
				exit();
			}
		}
		elseif(PARAM_CONFIG_MODE!='KKSU' and PARAM_CONFIG_MODE!='KKSU-ODL')
		{
			$CheckDupEsCode=get_val("select EsId from ExamSub where EsCode='$subject_code' and EntryStat='1' limit 1","EsId");
			if($CheckDupEsCode!='')
			{
				$msg="Subject Code Shuld Be Unique...!";
				new_alert('fa fa-warning', 'WARNING', $msg, 'Red', 'close','');
				exit();
			}
		}

		$CheckDupEsPrntSq=get_val("select EsId from ExamSub where EsPrint='$EsPrint' and EsEmId='$EmId'  and EntryStat='1' limit 1","EsId");
		if($CheckDupEsPrntSq!='')
		{
			$msg="Print Sequence Should Be Unique...!";
			new_alert('fa fa-warning', 'WARNING', $msg, 'Red', 'close','');
			exit();
		}

		if(OP_SUB_CODE!="MULTI")
		{
			// if($TotCompSub<=$TotCompSubEntr and $EsOpCode=='' and CfCoreSub!=='Y')
			// {
			// 	$msg="Only ". $TotCompSub ." Compulsory Subjects Allowed Under This Exam...!";
			// 	?> <script>//$('#subject').trigger("reset"); </script> <?
			// 	new_alert('fa fa-warning', 'WARNING', $msg, 'Red', 'close');
			// 	exit();
			// }
			
			if($subject_code=='')
			{
				$msg="Please Enter Subject Code...!";
				new_alert('fa fa-warning', 'WARNING', $msg, 'Red', 'close','subject_code');
				exit();
			}
			if($EsOmrCode=='' and OMR_CODE=='1')
			{
				$msg="Please Enter OMR Subject Code...!";
				new_alert('fa fa-warning', 'WARNING', $msg, 'Red', 'close','EsOmrCode');
				exit();
			}
		}
		
		if($CfCoreSub!='Y'){ $CfCoreSub='N'; }
		$EmSrNo=get_val("select EmSrNo from Exams where EmId='$EmId' limit 1","EmSrNo");

		if($EndOfChild==''){ $EndOfChild='N';}

		if(OP_SUB_CODE=="MULTI" and sizeof($ArrOpCode)!=0)
		{
			$EsOpCode="|".implode("|",array_filter($ArrOpCode))."|";
			if($EsOpCode=='||'){$EsOpCode='';}
		}

		if(sizeof($ArrMustPassEsId)!=0)
		{
			$EsMustPassEsId="|". implode("|",$ArrMustPassEsId)."|";
		}
		if(sizeof($EsMediums)!=0)
		{
			$ImplodeEsMediums="|". implode("|",$EsMediums)."|";
		}
		
		$sql_sub="INSERT INTO `ExamSub` (`EsId`, `EsEmId`, `EsStrId`, `EsType`, `EsCode`, `EsName`, `EsMediums`, `EsSeq`, `EsPSubCode`, `EsPSubId`, `EsMarkGrd`, `EsMaxMarks`, `EsPassMarks`, `EsThPr`, `EsSeSr`, `EsMustPass`, `CfExmLvl`, `CfDontCount`, `CfNoChld`, `CfEndOfSub`, `EsParent`, `CfCoreSub`, `EsOpCode`, `CfIsExam`, `EsCredit`, `CfIsReval`, `EsPrint`, `CfIsLms`,`EntryBy`,`EntryTime`,`EntryStat`,`CfIsAns`,`EsOmrCode`,`EsDistMarks`,`EsCsSelType`,`EsMustPassEsId`,`EsAnsLength`,`EsConfig`)
		values('', '$EmId', '$sel_branch', '$EsType', '$subject_code', '$subject_name', '$ImplodeEsMediums','', '$subject_code', '$sel_subject_mast', 'M', '$tot_marks', '$pass_marks', 'S', '$EmSrNo', '$EsMustPass', '$CfExmLvl', '$CfDontCount', '$CfNoChld', '$EndOfChild', '','$CfCoreSub', '$EsOpCode', '$CfIsExams', '$EsCredit', '$CfIsRevals','$EsPrint','$CfIsLmss','$login_id','$CurrentTime','1','$CfIsAnss','$EsOmrCode','$DistinctionMks','$EsCsSelTypes','$EsMustPassEsId','$EsAnsLength','$CondiEsConfig')";
		$res_sub=fexecute($sql_sub); 
		$GetEsId=get_val("select EsId from ExamSub where EsCode='$subject_code' and EsEmId='$EmId' and EsType='S' and EntryStat='1' limit 1","EsId");

		$UpdateEsPSubId="update ExamSub set EsPSubId='$GetEsId' where EsId='$GetEsId' limit 1"; 
		$ResultEsPSubId=fexecute($UpdateEsPSubId);
		$msg="Subject Details Saved Successfully...!";
	}
	elseif($_GET['spcl_value']=='show_subject' and $EsType=='E')
	{
		$EsCode=trim($EsCode);
    	$EsCode = mysqli_real_escape_string($conn, $EsCode);
		$EsName=trim($EsName);
    	$EsName = mysqli_real_escape_string($conn, $EsName);

		$EmSrNo=get_val("select EmSrNo from Exams where EmId='$EmId' limit 1","EmSrNo");
		if($EndOfChild==''){ $EndOfChild='N';}
		if($EsExclTots==''){ $EsExclTots='N';}
		$sql_sub="INSERT INTO `ExamSub` (`EsId`, `EsEmId`, `EsStrId`, `EsType`, `EsCode`, `EsName`, `EsSeq`, `EsPSubCode`, `EsPSubId`, `EsMarkGrd`, `EsMaxMarks`, `EsPassMarks`, `EsThPr`, `EsSeSr`, `CfExmLvl`, `CfDontCount`, `CfNoChld`, `CfEndOfSub`, `EsParent`, `CfIsExam`, `EsCredit`, `CfIsReval`,`EntryBy`,`EntryTime`,`EntryStat`,`CfIsAns`,`EsAnsLength`,`EsExclTot`,`EsConfig`,`EsDistMarks`)
		values('', '$EmId', '$sel_branch', '$EsType', '$EsCode', '$EsName', '', '$EsPCode', '$sel_subject_mast', 'M', '$tot_marks', '$pass_marks', '$EsThPr', '$EmSrNo', '$CfExmLvl', '$CfDontCount', '$CfNoChld', '$EndOfChild', '$EsParent', '$CfIsExams', '$EsCredit', '$CfIsRevals','$login_id','$CurrentTime','1','$CfIsAnss','$EsAnsLength','$EsExclTots','$CondiEsConfig','$DistinctionMks')"; 
		$res_sub=fexecute($sql_sub);

		$SqlUpdate="update `ExamSub` set EsName='External' where EsType='E' and EsThPr='EX' and EsName='' and EsEmId='$EmId' and EsPSubId='$sel_subject_mast'";
		$ResUpdate=fexecute($SqlUpdate);

		$SqlUpdate="update `ExamSub` set EsName='Internal' where EsType='E' and EsThPr='IN' and EsName='' and EsEmId='$EmId' and EsPSubId='$sel_subject_mast'";
		$ResUpdate=fexecute($SqlUpdate);

		$msg="Internal / External Details Saved Successfully...!";
	}
	elseif($_GET['spcl_value']=='show_subject' and $EsType=='H')
	{
		$EsCode=trim($EsCode);
    	$EsCode = mysqli_real_escape_string($conn, $EsCode);
		$EsName=trim($EsName);
    	$EsName = mysqli_real_escape_string($conn, $EsName);

		$EmSrNo=get_val("select EmSrNo from Exams where EmId='$EmId' limit 1","EmSrNo");
		if($EndOfChild==''){ $EndOfChild='N';}
		$sql_sub="INSERT INTO `ExamSub` (`EsId`, `EsEmId`, `EsStrId`, `EsType`, `EsCode`, `EsName`, `EsSeq`, `EsPSubCode`, `EsPSubId`, `EsMarkGrd`, `EsMaxMarks`, `EsPassMarks`, `EsThPr`, `EsSeSr`,`CfExmLvl`, `CfDontCount`, `CfNoChld`, `CfEndOfSub`, `EsParent`, `CfIsExam`, `EsCredit`, `CfIsReval`,`EntryBy`,`EntryTime`,`EntryStat`,`CfIsAns`,`EsAnsLength`,`EsConfig`)
		values('', '$EmId', '$sel_branch', '$EsType', '$EsCode', '$EsName', '', '$EsPCode', '$sel_subject_mast', 'M', '$tot_marks', '$pass_marks', '$EsThPr', '$EmSrNo', '$CfExmLvl', '$CfDontCount', '$CfNoChild', '$EndOfChild', '$EsParent', '$CfIsExams', '$EsCredit', '$CfIsRevals','$login_id','$CurrentTime','1','$CfIsAnss','$EsAnsLength','$CondiEsConfig')";  
		$res_sub=fexecute($sql_sub);

		$SqlForCodes="SELECT CdCode,CdDesc FROM `codes` WHERE `CdType`='EHIH'";
		$ResForCodes=fexecute($SqlForCodes);
		$ArrForEsNameThPr=array();
		while($DataForCode=farray_fetch($ResForCodes))
		{
			extract($DataForCode);
			$ArrForEsNameThPr[$CdCode]=$CdDesc;
		}

		foreach($ArrForEsNameThPr as $KeyThPr =>$EsNameVal)
		{
			$SqlUpdate="update `ExamSub` set EsName='$EsNameVal' where EsThPr='$KeyThPr' and EsName='' and EsTYpe='H' and EsEmId='$EmId' and EsPSubId='$sel_subject_mast'";
			$ResUpdate=fexecute($SqlUpdate);
		}
		
		$msg="Head Details Saved Successfully...!";
	}
	elseif($_GET['spcl_value']=='show_subject' and $EsType=='P')
	{
		$EsCode=trim($EsCode);
    	$EsCode = mysqli_real_escape_string($conn, $EsCode);
		$EsName=trim($EsName);
    	$EsName = mysqli_real_escape_string($conn, $EsName);

		if($EsThPr=='NA'){ $EsName=str_replace("NA","Not Applicable",$EsThPr); }
		elseif($EsThPr!='NA' and $subject_name==''){ $EsName=str_replace("P","Paper - ",$EsThPr); }
		elseif($EsThPr!='NA' and $subject_name!=''){ $EsName=$subject_name; }

		$EmSrNo=get_val("select EmSrNo from Exams where EmId='$EmId' limit 1","EmSrNo");
		if($EndOfChild==''){ $EndOfChild='N';}
		$sql_sub="INSERT INTO `ExamSub` (`EsId`, `EsEmId`, `EsStrId`, `EsType`, `EsCode`, `EsName`, `EsSeq`, `EsPSubCode`, `EsPSubId`, `EsMarkGrd`, `EsMaxMarks`, `EsPassMarks`, `EsThPr`, `EsSeSr`, `CfExmLvl`, `CfDontCount`, `CfNoChld`, `CfEndOfSub`, `EsParent`, `CfIsExam`, `EsCredit`, `CfIsReval`,`EntryBy`,`EntryTime`,`EntryStat`,`CfIsAns`,`EsAnsLength`,`EsConfig`)
		values('', '$EmId', '$sel_branch', '$EsType', '$EsCode', '$EsName', '', '$EsPCode', '$sel_subject_mast', 'M', '$tot_marks', '$pass_marks', '$EsThPr', '$EmSrNo', '$CfExmLvl', '$CfDontCount', '$CfNoChild', '$EndOfChild', '$EsParent', '$CfIsExams', '$EsCredit', '$CfIsRevals','$login_id','$CurrentTime','1','$CfIsAnss','$EsAnsLength','$CondiEsConfig')";  
		$res_sub=fexecute($sql_sub);
		$msg="Paper Details Saved Successfully...!";
	}
	elseif($_GET['spcl_value']=='show_subject' and $EsType=='Sx')
	{
		$EsCode=trim($EsCode);
    	$EsCode = mysqli_real_escape_string($conn, $EsCode);
		$subject_name=trim($subject_name);
    	$subject_name = mysqli_real_escape_string($conn, $subject_name);

		if($EsThPr=='NA'){ $EsName=str_replace("NA","Not Applicable",$EsThPr); }
		elseif($EsThPr!='NA' and $subject_name==''){ $EsName="Section - ".$EsThPr; }
		elseif($EsThPr!='NA' and $subject_name!=''){ $EsName=$subject_name; }
		if($EndOfChild==''){ $EndOfChild='N';}
		$EmSrNo=get_val("select EmSrNo from Exams where EmId='$EmId' limit 1","EmSrNo");
		$sql_sub="INSERT INTO `ExamSub` (`EsId`, `EsEmId`, `EsStrId`, `EsType`, `EsCode`, `EsName`, `EsSeq`, `EsPSubCode`, `EsPSubId`, `EsMarkGrd`, `EsMaxMarks`, `EsPassMarks`, `EsThPr`, `EsSeSr`, `CfExmLvl`, `CfDontCount`, `CfNoChld`, `CfEndOfSub`, `EsParent`, `CfIsExam`, `EsCredit`, `CfIsReval`,`EntryBy`,`EntryTime`,`EntryStat`,`CfIsAns`,`EsAnsLength`,`EsConfig`)
		values('', '$EmId', '$sel_branch', '$EsType', '$EsCode', '$subject_name', '', '$EsPCode', '$sel_subject_mast', 'M', '$tot_marks', '$pass_marks', '$EsThPr', '$EmSrNo','$CfExmLvl', '$CfDontCount', '$CfNoChild', '$EndOfChild', '$EsParent', '$CfIsExams', '$EsCredit', '$CfIsRevals','$login_id','$CurrentTime','1','$CfIsAnss','$EsAnsLength','$CondiEsConfig')";  
		$res_sub=fexecute($sql_sub);

		$SqlUpdate="update `ExamSub` set EsName=concat('Section - ', EsThPr) where EsType='Sx' and EsName='' and EsEmId='$EmId' and EsPSubId='$sel_subject_mast'";
		$ResUpdate=fexecute($SqlUpdate);
		
		$msg="Section Details Saved Successfully...!";
	}
	elseif($_GET['spcl_value']=='show_subject' and $EsType=='Sbx')
	{
		$EsCode=trim($EsCode);
    	$EsCode = mysqli_real_escape_string($conn, $EsCode);
		$subject_name=trim($subject_name);
    	$subject_name = mysqli_real_escape_string($conn, $subject_name);

		if($EsThPr=='NA'){ $EsName=str_replace("NA","Not Applicable",$EsThPr); }
		elseif($EsThPr!='NA' and $subject_name==''){ $EsName="Sub Section - ".$EsThPr; }
		elseif($EsThPr!='NA' and $subject_name!=''){ $EsName=$subject_name; }
		if($EndOfChild==''){ $EndOfChild='N';}
		$EmSrNo=get_val("select EmSrNo from Exams where EmId='$EmId' limit 1","EmSrNo");
		$sql_sub="INSERT INTO `ExamSub` (`EsId`, `EsEmId`, `EsStrId`, `EsType`, `EsCode`, `EsName`, `EsSeq`, `EsPSubCode`, `EsPSubId`, `EsMarkGrd`, `EsMaxMarks`, `EsPassMarks`, `EsThPr`, `EsSeSr`, `CfExmLvl`, `CfDontCount`, `CfNoChld`, `CfEndOfSub`, `EsParent`, `CfIsExam`, `EsCredit`, `CfIsReval`,`EntryBy`,`EntryTime`,`EntryStat`,`CfIsAns`,`EsAnsLength`,`EsConfig`)
		values('', '$EmId', '$sel_branch', '$EsType', '$EsCode', '$subject_name', '', '$EsPCode', '$sel_subject_mast', 'M', '$tot_marks', '$pass_marks', '$EsThPr', '$EmSrNo', '$CfExmLvl', '$CfDontCount', '$CfNoChild', '$EndOfChild', '$EsParent', '$CfIsExams', '$EsCredit', '$CfIsRevals','$login_id','$CurrentTime','1','$CfIsAnss','$EsAnsLength','$CondiEsConfig')";  
		$res_sub=fexecute($sql_sub);
		$msg="Sub Section Details Saved Successfully...!";
	}
	
}

if($msg)
{
	?><script> 
		$("#sel_subject_mast").val('');
		$("#subject_code").val('');
		$("#EsOmrCode").val('');
		$("#subject_name").val('');
		$("#pass_marks").val('');
		$("#tot_marks").val('');
		$("#sel_part_type").val('');
		$("#CfNoChild").val('');
		$("#sel_entry").val('');
		$("#sel_head").val('');
		$("#sel_ppr").val('');
		$("#sel_section").val('');
		$("#sel_sub_section").val('');
		$("#EsOpCode").val('');
		$("#EsCredit").val('');
		$("#EsPrint").val('');
		$("#EsAnsLength").val('');
		$('input[type=checkbox]').prop('checked', false);
		$("#td_sub_code").css("display","none");
		$("#td_omrsub_code").css("display","none");
		$("#td_sub_name").css("display","none");
		$("#td_pass_marks").css("display","none");
		$("#td_tot_marks").css("display","none");
		$("#td_entry_typ").css("display","none");
		$("#td_part_typ").css("display","none");
		$("#td_child").css("display","none");
		$("#td_head_typ").css("display","none");
		$("#td_ppr").css("display","none");
		$("#td_section").css("display","none");
		$("#td_subsection").css("display","none");
		$("#td_colg_level").css("display","none");
		$("#td_opcode").css("display","none");
		$("#td_EsCredit").css("display","none");
		$("#td_EsPrint").css("display","none");
		$("#td_CfIsLms").css("display","none");
		$("#td_must_pass").css("display","none");
		ajax_combo3("ajax_create_subject.php","#subject","#td_sub","",".body_overlay","cts_exams");
	</script>
	<?
	if($ChkDuplicate!='')
	{
		?> <script>$('#subject').trigger("reset"); </script> <?
		new_alert('fa fa-warning', 'WARNING', $msg, 'Red', 'close');
		exit();
	}
	elseif($res_sub)
	{
		new_alert('fa fa-check', 'SUCCESS', $msg, 'Green', 'close');
		exit();
	}
	else
	{
		new_alert('fa fa-warning', 'WARNING', 'OOPS Something Went Wrong...!', 'Red', 'close');
		exit();
	}
}
?>

<script type="text/javascript" src="../js/multiselect.js"></script>
<script type="text/javascript">
	$(function() 
	{
		$('.multiselect-ui').multiselect({
			
			includeSelectAllOption: true
		});
	});
	
</script>