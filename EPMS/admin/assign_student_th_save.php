<?php 
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
extract($_POST);
$id=$_REQUEST['del_id'];
if (SHOW_DIV_DISTRICT=='False') 
{
	$AjaxCall='ajax_combo3("assign_student_th_save.php","#assign_student_th","#td_college","",".body_overlay","College")';
	$DisplayDivDis="display:none;";
	$DivDisCond='';
	$CentCond="";
	$StuCountCond="";
}
else
{
	$AjaxCall='ajax_combo3("assign_student_th_save.php","#assign_student_th","#td_division","",".body_overlay","Division")';
	$DisplayDivDis="";
	$DivDisCond="`CfDsId`='$sel_district' and";
	$CentCond="and Div_id='$sel_division' and Dis_id='$sel_district'";
	$StuCountCond="and`Div_id`='$sel_division'and`Dis_id`='$sel_district'";
}
$GetSnSrNo=GetSnSrNo($sel_session);
if($_GET['spcl_value']=='session')
{
	 ?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);</script><?
	$ArrBlank=['ExmId','sel_faculty','sel_course','sel_branch','sel_division','sel_district','sel_college','EmId','sel_center'];
	foreach ($ArrBlank as $Element) 
	{
		 ?><script>$("#<?echo $Element;?>").val("");</script><?
	}
	select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("assign_student_th_save.php","#assign_student_th","#td_faculty","",".body_overlay","Faculty")');
}
if($_GET['spcl_value']=='Faculty')
{
	?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);</script><?
	$ArrBlank=['sel_faculty','sel_course','sel_branch','sel_division','sel_district','sel_college','EmId','no_of_stu','sel_center'];
	foreach ($ArrBlank as $Element) 
	{
		 ?><script>$("#<?echo $Element;?>").val("");</script><?
	}
   	select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("assign_student_th_save.php","#assign_student_th","#td_course","",".body_overlay","Course")');
   	?>
   	<script type="text/javascript">ajax_combo3("assign_student_th_save.php","#assign_student_th","#td_showstud","",".body_overlay","show");</script>
   	<? 
}
if($_GET['spcl_value']=='Course')
{
	?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);</script><?
	$ArrBlank=['sel_course','sel_branch','sel_division','sel_district','sel_college','EmId','no_of_stu','sel_center'];
	foreach ($ArrBlank as $Element) 
	{
		 ?><script>$("#<?echo $Element;?>").val("");</script><?
	}
   	select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("assign_student_th_save.php","#assign_student_th","#td_branch","",".body_overlay","Branch")');
}
if($_GET['spcl_value']=='Branch')
{
	?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);</script><?
	$ArrBlank=['sel_branch','sel_division','sel_district','sel_college','EmId','no_of_stu','sel_center'];
	foreach ($ArrBlank as $Element) 
	{
		 ?><script>$("#<?echo $Element;?>").val("");</script><?
	}
   	select_branch("1","","0","form-control input-sm",$disabled,"",$AjaxCall);
}
if($_GET['spcl_value']=='Division')
{
	?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);</script><?
	$ArrBlank=['sel_division','sel_district','sel_college','EmId','no_of_stu','sel_center'];
	foreach ($ArrBlank as $Element) 
	{
		 ?><script>$("#<?echo $Element;?>").val("");</script><?
	}
	select_division("1","0","","form-control input-sm chosen",$disabled,"",'ajax_combo3("assign_student_th_save.php","#assign_student_th","#td_district","",".body_overlay","District")');
}
if($_GET['spcl_value']=='District')
{
	?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);</script><?
	$ArrBlank=['sel_district','sel_college','EmId','sel_center'];
	foreach ($ArrBlank as $Element) 
	{
		 ?><script>$("#<?echo $Element;?>").val("");</script><?
	}
	select_district("1","0","","form-control input-sm chosen",$disabled,'','ajax_combo3("assign_student_th_save.php","#assign_student_th","#td_college","",".body_overlay","College")');
} 
if($_GET['spcl_value']=='College')
{
	?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);</script><?
	if(COLLEGE_MASTER_MODE=='HELATH_SCIENCE')
	{
		$condition=" CfFcId='$sel_faculty' and CgId in (select CfCgId from cocolleges where CfCoId='$sel_course')";
	}
	elseif(COLLEGE_MASTER_MODE=='TECHNICAL')
	{
		$condition="CfFcId like '%|$sel_faculty|%' and CgId in (select CfCgId from cocolleges where CfCoId='$sel_course')";
	}
  	select_college("1","","","form-control input-sm chosen",""," where $DivDisCond $condition","",'ajax_combo3("assign_student_th_save.php","#assign_student_th","#td_examination","",".body_overlay","Examination")',"","","","1");
}  
if($_GET['spcl_value']=='Examination')
{
	?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);</script><?
	$ArrBlank=['EmId','no_of_stu','sel_center'];
	foreach ($ArrBlank as $Element) 
	{
		 ?><script>$("#<?echo $Element;?>").val("");</script><?
	}
	select_exam("1","","","form-control input-sm","","",'ajax_combo3("assign_student_th_save.php","#assign_student_th","#td_center","",".body_overlay","Center")');
}
if($_GET['spcl_value']=='Center')
{
	?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);</script><?
	$ArrBlank=['sel_center'];
	foreach ($ArrBlank as $Element) 
	{
		 ?><script>$("#<?echo $Element;?>").val("");</script><?
	}
	select_center("1","0","","form-control input-sm chosen",""," where CgId IN(SELECT CgId from ". TABLE_ASSIGN_COLLEGE ." where Centre_type='TH' $CentCond and EntryStat='1' and ExmId='$ExmId' and SnNo='$sel_session' and EntryStat='1')",'ajax_combo3("assign_student_th_save.php","#assign_student_th","#td_showstud","",".body_overlay","show")',"","","1");
	$GetExmSrNo=GetExmSrNo($ExmId);
	$ExamFormSql="select EfRgId,EfRollNo from ExamForms where SnSrNo<='$GetSnSrNo' and ExmSrNo<='$GetExmSrNo' and EfCgId='$sel_college' and EfEmId='$EmId' and EfCent='0' and EfResult=''";
	$ResExamForms=fexecute($ExamFormSql);unset($ArrOfEfRgId);
	while ($ExamFormData=farray_fetch($ResExamForms)) 
	{
		$ArrOfEfRgId[]=$ExamFormData['EfRgId'];
	}
	if (MARKS_FAIL_LEVEL=='HEAD') 
	{
		$sqlP="select EsId from ExamSub where EsEmId='$EmId' and EsStrId='$sel_branch' and EsParent='0' and EsType='S' and EsThPr='S' and EntryStat='1'";
		$ResP=fexecute($sqlP);
		while ($DataP=farray_fetch($ResP)) 
		{
			$EsIdP=$DataP['EsId'];
			$ExEsId="select EsId from ExamSub where EsParent='$EsIdP' and EsType='E' and EsThPr='EX' and EntryStat='1'";
			$ResEx=fexecute($ExEsId);
			while ($ExData=farray_fetch($ResEx)) 
			{
				$EsIdEx=$ExData['EsId'];
				$SqlHead="select EsId from ExamSub where EsParent='$EsIdEx' and EsType='H' and EsThPr='TH' and EntryStat='1'";
				$ResHead=fexecute($SqlHead);unset($ArrOfHeadEsId);unset($ArrOfEsIdP);
				while ($HeadData=farray_fetch($ResHead)) 
				{
					$ArrOfHeadEsId[]=$HeadData['EsId'];
					$HeadEsId=$HeadData['EsId'];
					$ArrOfEsIdP[]=$DataP['EsId'];
					$ArrOfGetChildEsId[]=GetChildEsId($HeadEsId);
				}
			}
			
		}

		$GetExmSrNo=GetExmSrNo($ExmId);
		if (PARAM_CONFIG_MODE=='MUHS' OR PARAM_CONFIG_MODE=='MGM') 
		{
			$SqlCtAdmsnForm="select RgNo,AdmEsId from CtAdmsnForm where EmId='$EmId' and CgId='$sel_college' and PassFailStat='0' and SnSrNo<='$GetSnSrNo' and ExmSrNo<='$GetExmSrNo' and RgNo not in ( '" . implode($ArrOfEfRgId, "', '") . "' )";
		}
		else
		{
			$SqlCtAdmsnForm="select EfRgId,EfAprEsId from ExamForms where SnSrNo<='$GetSnSrNo' and ExmSrNo<='$GetExmSrNo' and EfCgId='$sel_college' and EfEmId='$EmId' and EfCent='0' and EfResult='' and EfRollNo!='' and 	EfPayStat in ('E','S')";
		}
		$ResSqlCtAdmsnForm=fexecute($SqlCtAdmsnForm);
		while ($DataOfCtAdmsnForm=farray_fetch($ResSqlCtAdmsnForm)) 
		{
			if (PARAM_CONFIG_MODE=='MUHS' OR PARAM_CONFIG_MODE=='MGM') 
			{
				$RgNoOfCtAdm=$DataOfCtAdmsnForm['RgNo'];
				$AdmEsIdOfCtAdm=$DataOfCtAdmsnForm['AdmEsId'];
			}
			else
			{
				$RgNoOfCtAdm=$DataOfCtAdmsnForm['EfRgId'];
				$AdmEsIdOfCtAdm=$DataOfCtAdmsnForm['EfAprEsId'];
			}
			$AdmEsIdOfCtAdmExplode=array_unique(array_filter(explode("|",$AdmEsIdOfCtAdm)));
			unset($ArrOfStudentChildEsId);
			foreach ($AdmEsIdOfCtAdmExplode as $AdmEskey => $AdmEsIdValue) 
			{
				if (in_array($AdmEsIdValue, $ArrOfEsIdP)) 
				{
					$IndexOfEsId=array_search($AdmEsIdValue, $ArrOfEsIdP);
					$ArrOfStudentChildEsId[]=$ArrOfGetChildEsId[$IndexOfEsId];
				}
			}

			$SqlStuMarksMaster="select PassFailStat,ChildEsId from CtStuMarksMaster where ExmSrNo < '$GetExmSrNo' and RgNo='$RgNoOfCtAdm' and EmId='$EmId' and EntryFlag='E' and  ChildEsId in ( '" . implode($ArrOfStudentChildEsId, "', '") . "' ) order by MarksId DESC";
			$ResStuMarksMaster=fexecute($SqlStuMarksMaster);
			unset($AllReadyFailStat);unset($AllReadyCheckdChildEsId);unset($AllReadyPassStat);
			while ($DataOfStuMarksMaster=farray_fetch($ResStuMarksMaster)) 
			{
				$StuPassFailStat=$DataOfStuMarksMaster['PassFailStat'];
				$StuChildEsId=$DataOfStuMarksMaster['ChildEsId'];

				if (!in_array($StuChildEsId, $AllReadyCheckdChildEsId)) 
				{
					if ($StuPassFailStat==0) 
					{
						$AllReadyFailStat[]=$StuPassFailStat;
					}
					elseif ($StuPassFailStat==1) 
					{
						$AllReadyPassStat[]=$StuPassFailStat;
					}
					$AllReadyCheckdChildEsId[]=$StuChildEsId;
				}
			}
			
			if (sizeof($AllReadyFailStat) > 0 or sizeof($AllReadyPassStat) == 0 ) 
			{
				$IncludeMeInTheoryAssignment[]=$RgNoOfCtAdm;
				?><input type="hidden" name="IncludeMeInTheoryAssignment1[]" value="<? echo $RgNoOfCtAdm; ?>"> <?
			}
		}
		?><input type="hidden" name="GetExmSrNo" value="<? echo $GetExmSrNo; ?>"><?
		$CtAdmForm=sizeof($IncludeMeInTheoryAssignment); // student Count
	}
	elseif (MARKS_FAIL_LEVEL=='SUBJECT') 
	{
		if (PARAM_CONFIG_MODE=='MUHS') 
		{// Orignal Code 
			$ParentSql="select id from CtAssign_student_th where `SnNo`='$sel_session' and `CgId`='$sel_college' and `FacId`='$sel_faculty' and `CoId`='$sel_course' and `BrId`='$sel_branch' and `EmId`='$EmId' and ExmId='$ExmId' and EntryStat='1'";
			$ParentRes=fexecute($ParentSql);unset($ArrOfId);
			while ($DataParent=farray_fetch($ParentRes)) 
			{
				$ArrOfId[]=$DataParent['id'];
			}
			$ChildSql="select RgNo from CtAssign_student_th_child where CtAssignId in ( '" . implode($ArrOfId, "', '") . "' ) and EntryStat='1'";
			$ChildRes=fexecute($ChildSql);unset($AllreadyAssignedRgNo);
			while ($ChildData=farray_fetch($ChildRes)) 
			{
				$AllreadyAssignedRgNo[]=$ChildData['RgNo'];
			}

			$CtAdmFormSql="select RgNo from CtAdmsnForm where EmId='$EmId' and CgId='$sel_college' and PassFailStat='0' and SnSrNo<='$GetSnSrNo'  and RgNo not in ( '" . implode($AllreadyAssignedRgNo, "', '") . "' ) ";	
			$ResCtAdmForm=fexecute($CtAdmFormSql);unset($ArrOfRgNo);
			while ($AdmData=farray_fetch($ResCtAdmForm)) 
			{
				$ArrOfRgNo[]=$AdmData['RgNo'];
				?>
				<input type="hidden" name="ArrOfRgNo[]" value="<? echo $AdmData['RgNo']; ?>">
				<?
			}
			$CtAdmForm=sizeof($ArrOfRgNo);
			// End //
			// As Per MUHS REQUIREMENT we have get count from icrregnforms table // 08-09-2020
			// start
			/*$check_dpulicate=get_val("select count(*) as cnt from CtAssign_student_th where `SnNo`='$sel_session' $CentCond and `CgId`='$sel_college'and `FacId`='$sel_faculty'and `CoId`='$sel_course' and `BrId`='$sel_branch' and `EmId`='$EmId' and ExmId='$ExmId' and EntryStat='1' limit 1","cnt");
			/*if ($check_dpulicate==0) 
			{*/
				/*$GetBranchCode=get_val("SELECT branch_code  FROM `branch` WHERE `CfBrId` ='$sel_branch' and EntryStat='1' limit 1","branch_code");
				$GetStuCount=get_val("select count(*) as StuCnt from icrregnforms where BatchNo='$sel_session' and CfSnSrNo='$GetSnSrNo' and CgId='$sel_college' and EmId='$EmId' and Branch='$GetBranchCode' limit 1","StuCnt");
				$AllredyAsignStudent=get_val("select No_of_students from CtAssign_student_th where `SnNo`='$sel_session' $CentCond and `CgId`='$sel_college'and `FacId`='$sel_faculty'and `CoId`='$sel_course' and `BrId`='$sel_branch' and `EmId`='$EmId' and ExmId='$ExmId' and EntryStat='1' limit 1","No_of_students");
			//}
			/*elseif($check_dpulicate >= 1)
			{
				$CgName=get_val("select CgName from Colleges where CgId='$sel_college' limit 1","CgName");
				?><script>$("#Msg").html("** Student Allredy Assigned Of <? echo $CgName; ?>: <? echo $VacantCount; ?>");</script><?
			}
			if ($GetStuCount > $AllredyAsignStudent) 
			{
				$CtAdmForm=$GetStuCount;
			}
			else{$CtAdmForm=0;}*/ //End Here
		}
		else
		{
			$CtAdmForm=get_val("select count(EfRollNo) as RollNoCount from ExamForms where ExmId='$ExmId' and EfCgId='$sel_college' and EfEmId='$EmId' and EfCent='0' and EfResult='' and EfRollNo
				!=''","RollNoCount");
		}
	}
	?>
		<script type="text/javascript">$("#no_of_stu").val("<? echo $CtAdmForm; ?>"); </script>
		
	<?
} 
if ($_REQUEST['spcl_value']=='show') 
{		
	//if ($sel_center!='') 
	{
		?><script>$(".abc").show();</script><?
		if (STU_SHOW_CENTER=='True' and $sel_center!='') 
		{
			require_once("assign_student_list.php");
		}
			require_once("assign_student_th_tbl.php");
	}
}
if ($_REQUEST['spcl_value']=='Save') 
{
	if (SHOW_DIV_DISTRICT=='False') 
	{
		$HtmlElemntArr=['sel_session','ExmId','sel_faculty','sel_course','sel_branch','sel_college','EmId','sel_center'];
	}
	else
	{
		$HtmlElemntArr=['sel_session','ExmId','sel_faculty','sel_course','sel_branch','sel_division','sel_district','sel_college','EmId','sel_center'];
	}
	foreach($HtmlElemntArr as $Element)
    {
        if($$Element=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$Element);
            exit();
        }
    }
    if (STU_SHOW_CENTER=='True') 
	{
	    if (sizeof($ApprovStud)==0) 
	    {
	    	new_alert('fa fa-warning', 'WARNING', 'Please Select AnyOne CheckBox...!', 'Red', 'close');
			exit();
	    }
	    $no_of_stu=sizeof($ApprovStud);
	}
    if ($no_of_stu==0 or $no_of_stu=='') 
    {
    	new_alert('fa fa-warning', 'WARNING', 'Student Count Should be Greater Than Zero...!', 'Red', 'close');
		exit();
    	
    }

    $CenterCapacity=get_val("SELECT `IntekCp` FROM `CtAssiColgThEx` WHERE `SnNo`='$sel_session' and `ExmId`='$ExmId' and `CgId`='$sel_center' and `Centre_type`='TH' and EntryStat='1' limit 1","IntekCp");
    $TotalCount=get_val("SELECT SUM(No_of_students) AS TotAssStuCount FROM `CtAssign_student_th` WHERE `SnNo`='$sel_session' and `ExmId`='$ExmId' and `CenterId`='$sel_center' and EntryStat='1' limit 1","TotAssStuCount")+$no_of_stu;
    $StuCnt=get_val("select No_of_students from CtAssign_student_th where `SnNo`='$sel_session' $StuCountCond and `CgId`='$sel_college' and `FacId`='$sel_faculty' and `CoId`='$sel_course' and `BrId`='$sel_branch' and `EmId`='$EmId' and `CenterId`='$sel_center' and ExmId='$ExmId' and EntryStat='1' limit 1","No_of_students");
    
	$check_dpulicate=get_val("select count(*) as cnt from CtAssign_student_th where `SnNo`='$sel_session' $CentCond and `CgId`='$sel_college'and `FacId`='$sel_faculty'and `CoId`='$sel_course' and `BrId`='$sel_branch' and `EmId`='$EmId' and `CenterId`='$sel_center' and ExmId='$ExmId' and EntryStat='1' limit 1","cnt");
	
	/*
	if ($check_dpulicate>0) 
	{
		new_alert('fa fa-warning', 'WARNING', 'Center For Theory Exam Already Assigned...!', 'Red', 'close');
		exit();
	}else*/
	if ($TotalCount <= $CenterCapacity) 
	{
		if ($check_dpulicate > 0) 
		{
			$ToTalStuCount=$no_of_stu+$StuCnt;
			$sql_save="update CtAssign_student_th set No_of_students='$ToTalStuCount',EntryBy='$login_id',EntryTime='$CurrentTime' where `SnNo`='$sel_session' $CentCond and `CgId`='$sel_college'and `FacId`='$sel_faculty'and `CoId`='$sel_course' and `BrId`='$sel_branch' and `EmId`='$EmId' and `CenterId`='$sel_center' and ExmId='$ExmId' and EntryStat='1' ";
		}
		else
		{
			$sql_save="INSERT INTO `CtAssign_student_th`(`SnNo`, `Div_id`, `Dis_id`, `CgId`, `FacId`, `CoId`, `BrId`, `EmId`, `CenterId`, `EfRgId`,`No_of_students`,`ExmId`,`EntryBy`,`EntryTime`,`EntryStat`) VALUES ('$sel_session','$sel_division','$sel_district','$sel_college','$sel_faculty','$sel_course','$sel_branch','$EmId','$sel_center','','$no_of_stu','$ExmId','$login_id','$CurrentTime','1')";
		}	
		$res2=fexecute($sql_save); 
		if ($res2) 
		{
			if (STU_SHOW_CENTER=='True') 
			{
				$ArrId=$ApprovStud;
			}
			else
			{
				if (MARKS_FAIL_LEVEL=='HEAD') 
				{
					$ExamSub="select RgNo from CtAdmsnForm where EmId='$EmId' and CgId='$sel_college' and PassFailStat='0' and SnSrNo<='$GetSnSrNo' and ExmSrNo<='$GetExmSrNo' and RgNo in ( '" . implode($IncludeMeInTheoryAssignment1, "', '") . "' )";
				}
				elseif (MARKS_FAIL_LEVEL=='SUBJECT')
				{
					if (PARAM_CONFIG_MODE=='MUHS') 
					{
						$RecentId=get_val("select Id from CtAssign_student_th where SnNo='$sel_session' and FacId='$sel_faculty' and CoId='$sel_course' and EmId='$EmId' and ExmId='$ExmId' and CgId='$sel_college' and CenterId='$sel_center' and EntryStat='1' order by Id DESC limit 1","Id");
						foreach ($ArrOfRgNo as $key => $SingleRgNo) 
						{
							$InsetQuery="INSERT INTO `CtAssign_student_th_child`(`CtAssignId`, `RgNo`, `EntryFlag`, `EntryStat`, `EntryBy`, `EntryTime`) VALUES ('$RecentId','$SingleRgNo','E','1','$login_id','$CurrentTime')";
							$ResInsert=fexecute($InsetQuery);
						}
						$ExamSub="select RgNo from CtAdmsnForm where EmId='$EmId' and CgId='$sel_college' and PassFailStat='0' and SnSrNo<='$GetSnSrNo'";
					}
					else
					{
						$ExamSub="select RgNo from CtAdmsnForm where EmId='$EmId' and CgId='$sel_college' and PassFailStat='0' and SnSrNo<='$GetSnSrNo'";
					}
				}
				$ResExamSub=fexecute($ExamSub);unset($ArrId);
				while ($DataExamSub=farray_fetch($ResExamSub)) 
				{
					$ArrId[]=$DataExamSub['RgNo'];
				}
			}
			foreach ($ArrId as $Ekey => $ERgno) 
			{
				$EfRgIdUp="update ExamForms set EfCent='$sel_center' where ExmId='$ExmId' and EfEmId='$EmId' and EfRgId='$ERgno' and EfCent='0' limit 1";
				$ResUp=fexecute($EfRgIdUp);
			}
			$ArrBlank=['EmId','no_of_stu'];
			foreach ($ArrBlank as $Element) 
			{
				 ?><script>$("#<?echo $Element;?>").val("");</script><?
			}
			new_alert('fa fa-check', 'SUCCESS', 'Student Assigned To Theory Center Successfully...!', 'Green', 'close');
			?><script>ajax_combo3("assign_student_th_save.php","#assign_student_th","#td_center","",".body_overlay","Center");
				ajax_combo3("assign_student_th_save.php","#assign_student_th","#td_showstud","",".body_overlay","show");</script><?
		    exit();
		}
	}else
	{
		new_alert('fa fa-warning', 'WARNING', 'Student Count is Not Greater than Center Seating Capacity...!', 'Red', 'close');
		?><script>ajax_combo3("assign_student_th_save.php","#assign_student_th","#td_showstud","",".body_overlay","show");</script><?
		exit();
	}
}

if ($_REQUEST['spcl_value']=='Update') 
{
	$id=$_REQUEST['del_id'];
	$SqlEdit="select * from CtAssign_student_th where id='$id' and EntryStat='1' limit 1";
	$ResEdit=fexecute($SqlEdit);
	$EditData=farray_fetch($ResEdit);
	extract($EditData);

	?> <script type="text/javascript">$("#btn_save").val("Update");
		$('#btn_save').attr('onclick','return ajax_combo3("assign_student_th_save.php","#assign_student_th","#td_showstud","",".body_overlay","BtnEdit","<? echo $id; ?>")');
		$("#sel_session").val("<? echo $SnNo; ?>");$('#sel_session').attr("disabled",true);
		$("#ExmId").val("<? echo $ExmId; ?>");$('#ExmId').attr("disabled",true);
		$("#sel_faculty").val("<? echo $FacId; ?>");$('#sel_faculty').attr("disabled",true);
		$("#sel_course").val("<? echo $CoId; ?>");$('#sel_course').attr("disabled",true);
		$("#sel_branch").val("<? echo $BrId; ?>");$('#sel_branch').attr("disabled",true);
		$("#sel_division").val("<? echo $Div_id; ?>");$('#sel_division').attr("disabled",true);
		$("#sel_district").val("<? echo $Dis_id; ?>");$('#sel_district').attr("disabled",true);
		$("#sel_college").val("<? echo $CgId; ?>");//$('#sel_college').attr("disabled",true);
		$("#EmId").val("<? echo $EmId; ?>");$('#EmId').attr("disabled",true);
		$("#sel_center").val("<? echo $CenterId; ?>");
		$(".chosen").attr('disabled', true).trigger("chosen:updated");
		$("#sel_college").attr('onchange','');
		$("#sel_center").attr('onchange','');
	</script><?
	require_once("assign_student_th_tbl.php");
	?>
		<input type="hidden" name="sel_college" id="sel_college" value="<? echo $CgId;?>">
		<input type="hidden" name="sel_center" id="sel_center" value="<? echo $CenterId;?>">
	<?
}
if ($_REQUEST['spcl_value']=='BtnEdit') 
{
	$id=$_REQUEST['del_id'];
	$sql_up="UPDATE `CtAssign_student_th` SET  `CgId`='$sel_college',`CenterId`='$sel_center' WHERE id='$id' and EntryStat='1' ";
	$result_up=fexecute($sql_up);
	if ($result_up) 
	{
		?>
		<script type="text/javascript">
		$("#btn_save").val("Save");
		$('#sel_session').attr("disabled",false);
		$('#ExmId').attr("disabled",false);
		$("#sel_faculty").val("");$('#sel_faculty').attr("disabled",false);
		$("#sel_course").val("");$('#sel_course').attr("disabled",false);
		$("#sel_branch").val("");$('#sel_branch').attr("disabled",false);
		$("#sel_division").val("");$('#sel_division').attr("disabled",false);
		$("#sel_district").val("");$('#sel_district').attr("disabled",false);
		$("#sel_college").val("");//$('#sel_college').attr("disabled",false);
		$("#EmId").val("");$('#EmId').attr("disabled",false);
		$("#sel_center").val("");
		$(".chosen").attr('disabled', false).trigger("chosen:updated");
		</script>
		<?
		new_alert('fa fa-check', 'SUCCESS', 'Center For Theory Exam Updated Successfully...!', 'Green', 'close');
		?><script>ajax_combo3("assign_student_th_save.php","#assign_student_th","#td_showstud","",".body_overlay","show");</script><?
		exit();
	}
}

if ($_REQUEST['spcl_value']=='DeletId') 
{
	/*$GetCgId=get_val("select CgId from " . CtAssign_student_th . " where id='$id' and EntryStat='1' limit 1","CgId");
	$DependCount=get_val("select count(IntekCp) as intke from CtAssiColgThEx where CgId='$GetCgId' and Centre_type='TH' and EntryStat='1' limit 1","intke");
	if ($DependCount=='0') 
	{*/
	
	$RefFint=ReferentialIntegrity("CtAssiColgThExChild","CtAssignId","CtAssignId", $id,"1"," and CoId='$sel_course' and EntryStat='1'");
		$del_query="update " . CtAssign_student_th . " set EntryStat='0',EntryTime='$CurrentTime',EntryBy='$login_id' WHERE id='$id' limit 1";
		$result_del=fexecute($del_query);
		if ($result_del) 
		{
			if (PARAM_CONFIG_MODE=='MUHS') 
			{
				$ChildDel="update CtAssign_student_th_child set EntryStat='0',EntryTime='$CurrentTime',EntryBy='$login_id' where CtAssignId='$id'";
				$ChildRes=fexecute($ChildDel);
			}
			else
			{
				$GetEmId=get_val("select EmId from " . CtAssign_student_th . " where id='$id' limit 1","EmId");
				$GetCgId=get_val("select CgId from " . CtAssign_student_th . " where id='$id' limit 1","CgId");
				$ExamSub="select RgNo from CtAdmsnForm where EmId='$GetEmId' and CgId='$GetCgId' and PassFailStat='0' and SnSrNo<='$GetSnSrNo'";
				$ResExamSub=fexecute($ExamSub);unset($ArrId);
				while ($DataExamSub=farray_fetch($ResExamSub)) 
				{
					$ArrId[]=$DataExamSub['RgNo'];
				}
				
				foreach ($ArrId as $Ekey => $ERgno) 
				{
					$EfRgIdUp="update ExamForms set EfCent='0' where ExmId='$ExmId' and EfEmId='$GetEmId' and EfRgId='$ERgno' and EfCent!='' limit 1";
					$ResUp=fexecute($EfRgIdUp);
				}
			}
			?>
			<script type="text/javascript">
			$("#btn_save").val("Save");
			/*$('#sel_session').attr("disabled",false);
			$('#ExmId').attr("disabled",false);
			$("#sel_faculty").val("");$('#sel_faculty').attr("disabled",false);
			$("#sel_course").val("");$('#sel_course').attr("disabled",false);
			$("#sel_branch").val("");$('#sel_branch').attr("disabled",false);
			$("#sel_division").val("");$('#sel_division').attr("disabled",false);
			$("#sel_district").val("");$('#sel_district').attr("disabled",false);
			$("#sel_college").val("");//$('#sel_college').attr("disabled",false);
			$("#EmId").val("");$('#EmId').attr("disabled",false);
			$("#sel_center").val("");*/
			$(".chosen").attr('disabled', false).trigger("chosen:updated");
			</script>
			<?
			new_alert('fa fa-check', 'SUCCESS', 'Center For Theory Exam Deleted Successfully...!', 'Green', 'close');
			?><script>ajax_combo3("assign_student_th_save.php","#assign_student_th","#td_showstud","",".body_overlay","show");</script><?
			exit();
		}
	/*}else
	{
		?>
		<script type="text/javascript">
		$("#btn_save").val("Save");
		$('#sel_session').attr("disabled",false);
		$('#ExmId').attr("disabled",false);
		$("#sel_faculty").val("");$('#sel_faculty').attr("disabled",false);
		$("#sel_course").val("");$('#sel_course').attr("disabled",false);
		$("#sel_branch").val("");$('#sel_branch').attr("disabled",false);
		$("#sel_division").val("");$('#sel_division').attr("disabled",false);
		$("#sel_district").val("");$('#sel_district').attr("disabled",false);
		$("#sel_college").val("");//$('#sel_college').attr("disabled",false);
		$("#EmId").val("");$('#EmId').attr("disabled",false);
		$("#sel_center").val("");
		$(".chosen").attr('disabled', false).trigger("chosen:updated");
		</script>
		<?
		new_alert('fa fa-warning', 'WARNING', 'Please Delete Dependency First...!', 'Red', 'close');
		?><script>ajax_combo3("assign_student_th_save.php","#assign_student_th","#td_showstud","",".body_overlay","show");</script><?
		exit();
	}*/
}
?>
<script type="text/javascript">
	$(".chosen").chosen();
</script>
<?
mysqli_close($conn);
?>
