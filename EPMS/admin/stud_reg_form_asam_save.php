<?php
$stu_name = $stu_name;
$fath_name = $fath_name;
$moth_name = $moth_name;
$password = randomPassword();
$enc_password = base64_encode($password);
$m_uniq_id=get_guid(false);
$SnSrNo=GetSnSrNo($sel_session);
$FcId = $sel_faculty;
$CoId = $sel_course;
$CCoCode = get_val("select CoCode from Courses where CfCoId='$CoId' limit 1","CoCode");
$branch_name = get_val("select branch_name from branch where CfBrId='$sel_branch' limit 1","branch_name");
$CgId = $sel_college;
$CgCode = get_val("select CgCode from Colleges where CgId='$CgId' limit 1","CgCode");

if($mode=='add')
{
	/*$values=array($sel_session,$SnSrNo,'','','','',$CgCode,$CgId,$CCoCode,$branch_name,'',$stu_name,$fath_name,$moth_name,$sel_gender,$stu_dob,$sel_stu_cate,$sel_nationality,$sel_cntry,'',$Addr1,'','','','','','','','','',$EmId,'','','','','','','',$mob_no,$email,$adhaar,$sel_ph,'',$enc_password,'','','','','','',$m_uniq_id,'',$last_updated,$voter,$sel_quota,$sel_domi,$sel_state,$admi_date,$sel_admi_cat,$cet_type,$cet_mark,$cet_per,$stu_lname,$txt_fname_mar,$txt_mname_mar,$txt_lname_mar,$txt_mothname_mar,$urdu_mk,$engl_mk,$phy_mark,$chem_mark,$bio_mark,$mark_pcb,$reg_elg_fee,$FcId,$CoId,'','','','',$SpclReservation,$txt_oth_res,$sel_org_donate,$txt_board,$sel_caste_cert,$sel_caste_val,$sel_creamy,$oth_details,'',$CourseJoining,$BirthPlace,$CouncilRgNo,$CouncilRgNo,$Councildate,$Councildate,$passing_month,$InServiceQuoto,$DegFromMuhs,$AquiredColg,$InternDate,$BondedStud,$BondedDate,$sel_stu_subcate,$MigUniv,$MigCaus,$Remrk,$AdmDate);
	$imploded_values="'".implode("','", $values)."'";
	$sql="insert into " . TABLE_ICRREGN . " values ($imploded_values)";*/
	$sql= "INSERT INTO `icrregnforms`(`BatchNo`, `CfSnSrNo`, `Batch`, `FormNo`, `RgNo`, `Cate`, `CgCode`, `CgId`, `CoCode`, `Branch`, `Title`, `Name`, `Father`, `Mother`, `Sex`, `BirthDate`, `Caste`, `Nation`, `Country`, `Medium`, `Addr1`, `Addr2`, `Addr3`, `Place`, `Pin`, `Addr1P`, `Addr2P`, `Addr3P`, `PlaceP`, `PinP`, `EmId`, `Sub`, `ExamSkip`, `ProcFlag`, `Reli`, `Elgb`, `UID`, `LandLine`, `Mobile`, `EMail`, `Aadhar`, `PhyHand`, `Marital`, `password`, `ProfImg`, `SignImg`, `stage1`, `stage2`, `stage3`, `stage4`, `uniq_id`, `user_id`, `app_date`, `CfVoterId`, `CfQuotaId`, `CfDomicile`, `CfState`, `CfAdmiDate`, `CfAdmiCate`, `CfCetType`, `CfCetMk`, `CfCetPer`, `CfLastName`, `CfFnameMar`, `CfMnameMar`, `CfLnameMar`, `CfMotherMar`, `CfUrduMk`, `CfEngliMk`, `CfPhyMk`, `CfChemMk`, `CfBioMk`, `CfPcbMk`, `CfRegElgFee`, `CfFcId`, `CfCoId`, `CfApprovStat`, `CfIsProv`, `CfEligiDate`, `CfProvPrnRmk`, `CfSpclRes`, `CfOthRes`, `CfOrgDonate`, `CfBoardName`, `CfCastCert`, `CfCastVal`, `CfCrmLayr`, `CfOthDetails`, `CfAdmForm`, `CfJoinDate`, `BirthPlace`, `StCouncilRgNo`, `CntCouncilRgNo`, `StCouncilDate`, `CntCouncilDate`, `NeetYop`, `InSrvcQuota`, `IsMuhsStud`, `MuhsClgId`, `InternCompDt`, `BondStud`, `BondDt`, `SubCatId`, `MigUniv`, `MigCaus`, `Remrk`) VALUE ('$sel_session','$SnSrNo','','','','','$CgCode','$CgId','$CCoCode','$branch_name','','$stu_name','$fath_name','$moth_name','$sel_gender','$stu_dob','$sel_stu_cate','$sel_nationality','$sel_cntry','','$Addr1','','','','','','','','','','$EmId','','','','','','','','$mob_no','$email','$adhaar','$sel_ph','','$enc_password','','','','','','','$m_uniq_id','','$last_updated','$voter','$sel_quota','$sel_domi','$sel_state','$CfAdmiDate','$sel_admi_cat','$cet_type','$cet_mark','$cet_per','$stu_lname','$txt_fname_mar','$txt_mname_mar','$txt_lname_mar','$txt_mothname_mar','$urdu_mk','$engl_mk','$phy_mark','$chem_mark','$bio_mark','$mark_pcb','$reg_elg_fee','$FcId','$CoId','','','','','$SpclReservation','$txt_oth_res','$sel_org_donate','$txt_board','$sel_caste_cert','$sel_caste_val','$sel_creamy','$oth_details','','$CourseJoining','$BirthPlace','$CouncilRgNo','$CouncilRgNo','$Councildate','$Councildate','$passing_month','$InServiceQuoto','$DegFromMuhs','$AquiredColg','$InternDate','$BondedStud','$BondedDate','$sel_stu_subcate','$MigUniv','$MigCaus','$Remrk')";
	$sql_res=fexecute($sql);

	if ($sql_res) 
	{
	
		$InsLogin="insert into CtLogin (`uname`, `upass`, `role_id`) values ('$email','$enc_password','R25')";
		$ResLogin=fexecute($InsLogin);

		$GetFormNo=get_val("select FormNo from " . TABLE_ICRREGN . " where uniq_id='$m_uniq_id' limit 1","FormNo");
		$password=base64_decode(get_val("select password from " . TABLE_ICRREGN . " where uniq_id='$m_uniq_id' limit 1","password"));

		$FetchSql="select * from CtTempPassedExm where ExmRand='$ExmRand'";
		$FetchRes=fexecute($FetchSql);
		$m_query ="N";
		while($Fetchdata =farray_fetch($FetchRes))
		{
			extract($Fetchdata);
			if ($m_query=="N")
			{
				$m_query = "('','$GetFormNo','$m_uniq_id','$PassEId','$ExmUnivName','$ExmPassYr','$ExmRNo','$ExmDiv','$ExmClg','$ExmRand','$login_id','$date')";
			}
			else
			{
				$m_query =  $m_query.","."('','$GetFormNo','$m_uniq_id','$PassEId','$ExmUnivName','$ExmPassYr','$ExmRNo','$ExmDiv','$ExmClg','$ExmRand','$login_id','$date')";
			}
		}

		$InsSql= "INSERT into CtPassedExm (`id`, `FormNo`, `uniq_id`, `PassEId`, `ExmUnivName`, `ExmPassYr`, `ExmRNo`, `ExmDiv`, `ExmClg`, `ExmRand`, `EntryUser`, `EntryTime`) values ".$m_query;
		$InsRes=fexecute($InsSql);
		if ($InsRes) 
		{
			$sql_del = "delete from CtTempPassedExm where ExmRand='$ExmRand'";
			$res_del = fexecute($sql_del);
			
			$href='stu_enrollement.php?sel_session='.$sel_session.'&sel_faculty='.$sel_faculty.'&sel_college='.$sel_college.'&sel_course='.$sel_course.'&sel_branch='.$sel_branch.'&EmId='.$EmId;

			alert_sucess($href, 'Form Submitted Successfully.....!!');
		}
	}
	else
	{
		$href='stu_enrollement.php?sel_session='.$sel_session.'&sel_faculty='.$sel_faculty.'&sel_college='.$sel_college.'&sel_course='.$sel_course.'&sel_branch='.$sel_branch.'&EmId='.$EmId;
		alert_fail($href, 'Unable To Sumbit The Form..!!');
	}
	
}
