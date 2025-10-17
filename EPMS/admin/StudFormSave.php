<?

if($sel_nationality=='IN'){$sel_cntry='101';}
if($sel_domi=='MS'){$sel_state='21';}

$password = randomPassword();

if(PARAM_CONFIG_MODE=="MGM")
{
		$enc_password=PasswordEncryption($password,PWDKEY);
}
else{
	$enc_password = base64_encode($password);
}
$m_uniq_id=get_guid(false);
$stu_dob=implode("-", array_reverse(explode("/", $stu_dob)));
$admi_date=implode("-", array_reverse(explode("/", $admi_date)));
$SpclReservation="|".implode('|', $SpclRes)."|";
$loop=1;
$ChkCounter=get_val("select count(CId) as num  from counter where CSnNo='$sel_session' and CgCode='$CgCode' and CoCode='$CCoCode' and CounterFor='CAP' limit 1","num");
if($ChkCounter=='0')
{
	$sqlins="INSERT INTO `counter`( `CSnNo`,`CgCode`,`CoCode`,`CounterFor`, `Counter`, `CounterLock`) VALUES ('$sel_session','$CgCode','$CCoCode','CAP','0','0')";
	$Resins=fexecute($sqlins);
}
for($z=0; $z < $loop; $z++)
{
	$sql_lock="update counter set CounterLock='$m_uniq_id' where CSnNo='$sel_session' and CgCode='$CgCode' and CoCode='$CCoCode' and CounterFor='CAP' and CounterLock='0' limit 1"; 
	$res_lock=fexecute($sql_lock);
	if(mysqli_affected_rows($conn)>0)
	{
		$loop=$z;
	}
	elseif(mysqli_affected_rows($conn)==0)
	{
		$loop++;
	}
}

//Intake Counter
$intake_cap_count=get_val("select count(FormNo) as Counter from " . TABLE_ICRREGN . " where CgCode='$CgCode' and CoCode='$CCoCode' and BatchNo='$sel_session' and EmId='$EmId' and Branch='$branch_name' limit 1","Counter");

//Available Intake Assigned...
//$ActIntake=get_val("select Intake from cocolleges where CCgCode='$CgCode' and CCoCode='$CCoCode' and SnNo='$sel_session' limit 1","Intake");
$ActIntake=ChkIntakeLevel($CgCode,$sel_session,$CoId,$Branch);//anuja

if($intake_cap_count>=$ActIntake)
{
	$sql_lock1="update counter set CounterLock='0' where CSnNo='$sel_session' and CgCode='$CgCode' and CoCode='$CCoCode' and CounterFor='CAP' and CounterLock='$m_uniq_id' limit 1";
	$res_lock1=fexecute($sql_lock1);
	
	new_alert('fa fa-check','WARNING',"Sorry, Intake Capacity Over For This Course...!", 'Red', 'close','','','',$Element);exit();
}

if($txt_oth_res==''){$txt_oth_res="Not Mentioned";}

$SnSrNo=GetSnSrNo($sel_session);

$values=array($sel_session,$SnSrNo,'','','','R',$CgCode,$CgId,$CCoCode,$branch_name,'',$stu_fname,$stu_mname,$stu_mothname,$sel_gender,$stu_dob,$sel_stu_cate,$sel_nationality,$sel_cntry,'',$Addr1,'','','','','','','','','',$EmId,'','','','','','','',$mob_no,$email,$adhaar,$sel_ph,'',$enc_password,'','','','','','',$m_uniq_id,'',$last_updated,$voter,$sel_quota,$sel_domi,$sel_state,$admi_date,$sel_admi_cat,$cet_type,$cet_mark,$cet_per,$stu_lname,$txt_fname_mar,$txt_mname_mar,$txt_lname_mar,$txt_mothname_mar,$urdu_mk,$engl_mk,$phy_mark,$chem_mark,$bio_mark,$mark_pcb,$reg_elg_fee,$FcId,$CoId,'','','','',$SpclReservation,$txt_oth_res,$sel_org_donate,$txt_board,$sel_caste_cert,$sel_caste_val,$sel_creamy,$oth_details,'',$CourseJoining,$BirthPlace,$CouncilRgNo,$CouncilRgNo,$Councildate,$Councildate,$passing_month,$InServiceQuoto,$DegFromMuhs,$AquiredColg,$InternDate,$BondedStud,$BondedDate,$sel_stu_subcate,$InServiceTy,$sel_creamyDte,$ISNRI,$FullName);
$imploded_values="'".implode("','", $values)."'";
$sql="insert into " . TABLE_ICRREGN . " (`BatchNo`, `CfSnSrNo`, `Batch`, `FormNo`, `RgNo`, `Cate`, `CgCode`, `CgId`, `CoCode`, `Branch`, `Title`, `Name`, `Father`, `Mother`, `Sex`, `BirthDate`, `Caste`, `Nation`, `Country`, `Medium`, `Addr1`, `Addr2`, `Addr3`, `Place`, `Pin`, `Addr1P`, `Addr2P`, `Addr3P`, `PlaceP`, `PinP`, `EmId`, `Sub`, `ExamSkip`, `ProcFlag`, `Reli`, `Elgb`, `UID`, `LandLine`, `Mobile`, `EMail`, `Aadhar`, `PhyHand`, `Marital`, `password`, `ProfImg`, `SignImg`, `stage1`, `stage2`, `stage3`, `stage4`, `uniq_id`, `user_id`, `app_date`, `CfVoterId`, `CfQuotaId`, `CfDomicile`, `CfState`, `CfAdmiDate`, `CfAdmiCate`, `CfCetType`, `CfCetMk`, `CfCetPer`, `CfLastName`, `CfFnameMar`, `CfMnameMar`, `CfLnameMar`, `CfMotherMar`, `CfUrduMk`, `CfEngliMk`, `CfPhyMk`, `CfChemMk`, `CfBioMk`, `CfPcbMk`, `CfRegElgFee`, `CfFcId`, `CfCoId`, `CfApprovStat`, `CfIsProv`, `CfEligiDate`, `CfProvPrnRmk`, `CfSpclRes`, `CfOthRes`, `CfOrgDonate`, `CfBoardName`, `CfCastCert`, `CfCastVal`, `CfCrmLayr`, `CfOthDetails`, `CfAdmForm`, `CfJoinDate`, `BirthPlace`, `StCouncilRgNo`, `CntCouncilRgNo`, `StCouncilDate`, `CntCouncilDate`, `NeetYop`, `InSrvcQuota`, `IsMuhsStud`, `MuhsClgId`, `InternCompDt`, `BondStud`, `BondDt`, `SubCatId`, `InSrvcQuotaTyp`,`CfCrmLayrDate`,`IsNRI`,`FullName`) values ($imploded_values)";
$sql_res=fexecute($sql);
if($sql_res)
{
	$intake_cap_count=$intake_cap_count+1;
	$sql_counter="update counter set Counter='$intake_cap_count', CounterLock='0' where CSnNo='$sel_session' and CgCode='$CgCode' and CoCode='$CCoCode' and CounterFor='CAP' and CounterLock='$m_uniq_id' limit 1";
	$res_counter=fexecute($sql_counter);
	
	$InsLogin="insert into CtLogin (`uname`, `upass`, `role_id`) values ('$email','$enc_password','R25')";
	$ResLogin=fexecute($InsLogin);
}else
{
	$sql_lock1="update counter set CounterLock='0' where CSnNo='$sel_session' and CgCode='$CgCode' and CoCode='$CCoCode' and CounterFor='CAP' and CounterLock='$m_uniq_id' limit 1";
	$res_lock1=fexecute($sql_lock1);
}
?>