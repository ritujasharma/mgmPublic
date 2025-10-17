<?
require_once("../shared/shared_files.php");
extract($_POST);
$ArrForSInjection=[$StuFirstNameEng,$StuMidNameEng,$StuLastNameEng,$StuMothNameEng,$StuFullNameEng,$StuFirstNameMar,$StuMidNameMar,$StuLastNameMar,$StuMothNameMar,$StuFullNameMar,$StuGender,$StuBirthDate,$StuAge,$StuBirthPlace,$StuMaritalStat,$StuBloodGroup,$StuMotherTongue,$StuRgNo,$ChkStuMobNo,$ChkStuEmailId,$sel_session,$StuId,$StuAdmMode,$ChkStuWhtAppMobNo,$StuUnivRegYear];

$ArrForSInjectionMsg=['First Name','Middle / Husband / Guardian Name','Last Name','Mother Name','Full Name','पहिले नाव','वडिलांचे / पतीचे / पालकाचे नाव','आडनाव','आईचे नाव','पूर्ण नाव','Gender','Date Of Birth','Age','Birth Place','Marital Status','Blood Group','Mother Tongue','RgNo','Mobile Number','Email Address','Hidden Element','Hidden Element','Hidden Element','WhatsApp Mobile Number','University Registration Year'];

SqlInjectionChk($ArrForSInjection,$ArrForSInjectionMsg);

$login_id=$_SESSION['login_id'];
$SpclId=$_REQUEST['del_id'];
$SpclValue=$_REQUEST['spcl_value'];
$CounterFor='DENROLL';
if($_SESSION['CgId']!='')
{
	$StuAcadCgId=$_SESSION['CgId'];
}

if($SpclValue=='EmailValidation' and $ChkStuEmailId!='')
{
	$EmailIdValid=email_validation($ChkStuEmailId);
	if($EmailIdValid=="False")
	{
		new_alert('fa fa-warning', 'Warning', 'Please Enter Valid Email Id...!', 'Red', 'close','','','','ChkStuEmailId','ChkStuEmailId');
		?><script>$("#StuEmailId").val("");</script><?
		exit();
	}
}

if($SpclValue=='MobNoValidation' and $ChkStuMobNo!='')
{
	$MobNoValid=mob_no_validation($ChkStuMobNo);
	if($MobNoValid=="False")
	{
		new_alert('fa fa-warning', 'Warning', 'Please Enter Valid Mobile Number...!', 'Red', 'close','','','','ChkStuMobNo','ChkStuMobNo');
		?><script>$("#StuMobNo").val("");</script><?
		exit();
	}
}

if($SpclValue=='W_MobNoValidation' and $ChkStuWhtAppMobNo!='')
{
	$W_MobNoValid=mob_no_validation($ChkStuWhtAppMobNo);
	if($W_MobNoValid=="False")
	{
		new_alert('fa fa-warning', 'Warning', 'Please Enter Valid WhatsApp Mobile Number...!', 'Red', 'close','','','','ChkStuWhtAppMobNo','ChkStuWhtAppMobNo');
		?><script>$("#ChkStuWhtAppMobNo").val("");</script><?
		exit();
	}
	else
	{
		?>
		<script type="text/javascript">
		ajax_combo3("TabStudPersDetailsSave.php","#FormTabMenu","#DivResponse","",".body_overlay","SavePersonalDetails","0");
		</script>
		<?php
	}
}

if($SpclValue=='SavePersonalDetails')
{
	$CurrentDate=date('Y-m-d');
	$date1 = strtotime($CurrentDate);  
	$date2 = strtotime($StuBirthDate); 

	$diff = abs($date2 - $date1);  
	$years = floor($diff / (365*60*60*24));  
	if($years < 14)
	{
		new_alert('fa fa-warning', 'Warning', 'Dear Student , You Are Not Eligible For Admission...!', 'Red', 'close','','','','StuBirthDate','StuBirthDate');exit();
	}

    // Validation Starts...
    $ValidArray=['StuFirstNameEng','StuMothNameEng','StuGender','StuBirthDate','StuFullNameEng'];
   
    if ($StuAdmMode!='7') 
    {
    	array_push($ValidArray,"StuMaritalStat");
	}
	
	if(PARAM_CONFIG_MODE!='SSUHS' and PARAM_CONFIG_MODE!='BATU')
	{
		array_push($ValidArray,"StuLastNameEng","ChkStuMobNo","ChkStuEmailId");
		if(PARAM_CONFIG_MODE!='BATU' and PARAM_CONFIG_MODE!='KKH')
		{
			array_push($ValidArray,"StuFirstNameMar","StuLastNameMar","StuMothNameMar");
		}
	}
	if (PARAM_CONFIG_MODE!='KKH') 
	{
		array_push($ValidArray,"StuMotherTongue");
	}
	if (PARAM_CONFIG_MODE == 'KKH') 
	{
		// Remove element from array
        $RemoveEle = array("StuMaritalStat");
        $ValidArray = array_diff($ValidArray, $RemoveEle);
	}
	if (PARAM_CONFIG_MODE=='RS') 
	{
		array_push($ValidArray,"DteNo");
	}
	if (PARAM_CONFIG_MODE=='SSUHS') 
	{
		//array_push($ValidArray,"StuRgNo");
		// Remove element from array
        $RemoveEle = array("StuFirstNameEng");
        $ValidArray = array_diff($ValidArray, $RemoveEle);
	}

    foreach($ValidArray as $HtmlEle)
    {
        if(trim($$HtmlEle)=='')
        {	
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$HtmlEle); exit();
        }
	}
	
	if (false === $date2) 
	{ 
        new_alert('fa fa-warning', 'Warning', 'Incorrect Date...!', 'Red', 'close','','','','StuBirthDate','StuBirthDate');
        exit();
    }
	// Validation Ends...
	
	if($sel_session!='')
	{
		$StuSnNo=$sel_session;
	}
	elseif($sel_session=='')
	{
		$StuSnNo=get_val("select SnNo from Sessions where SnStatus='O' and SnAdmStat='1' limit 1","SnNo");
	}
	
	if($StuSnNo=='')
	{
		new_alert('fa fa-warning', 'Warning', 'Session Admission Status Is Not Open. Please Contact To University...!', 'Red', 'close','','','','ChkStuEmailId','ChkStuMobNo');
		exit();
	}
	
	$StuFirstNameEng=strtoupper($StuFirstNameEng);
	$StuMidNameEng=strtoupper($StuMidNameEng);
	$StuLastNameEng=strtoupper($StuLastNameEng);
	$StuMothNameEng=strtoupper($StuMothNameEng);
	$StuFullNameEng=strtoupper($StuFullNameEng);
	
	if($Mode=="DirectEnroll")
	{
		if($StuId=='')
		{
			$T_PRN=""; $V_PRN="";
			if(PRN_TEXTBOX=="True")
			{
				$T_PRN=", `StuRgNo`";
				$V_PRN=", '$StuRgNo'";
			}
			
			$FirstWrkFlwPid=get_val("select WrkFlwPId from CtWrkFlwProcess where WrkFlwId='2' and WrkFlwOrder='1' limit 1","WrkFlwPId");

			$CheckDupMob=get_val("select StuUniqId from TabStuAddress where StuStat='1' and StuMobNo='$ChkStuMobNo' and StuUniqId!='$StuUniqId' limit 1","StuUniqId");
			if($CheckDupMob!='' and PARAM_CONFIG_MODE!='SSUHS')
			{
				new_alert('fa fa-warning', 'Warning', 'Mobile No. Already In Use...!', 'Red', 'close','','','','ChkStuMobNo','ChkStuMobNo');
				exit();
			}
			$CheckDupEmail=get_val("select StuUniqId from TabStuAddress where StuStat='1' and StuEmailId='$ChkStuEmailId' and StuUniqId!='$StuUniqId' limit 1","StuUniqId");
			if($CheckDupEmail!='' and PARAM_CONFIG_MODE!='SSUHS')
			{
				new_alert('fa fa-warning', 'Warning', 'Email Address Already In Use...!', 'Red', 'close','','','','ChkStuEmailId','ChkStuEmailId');
				exit();
			}
			
			if(PARAM_CONFIG_MODE!='SSUHS')
			{
				$MobNoValid=mob_no_validation($ChkStuMobNo);
				$EmailIdValid=email_validation($ChkStuEmailId);
				if($MobNoValid=="False" or $ChkStuMobNo=='')
				{
					new_alert('fa fa-warning', 'Warning', 'Please Enter Valid Mobile Number...!', 'Red', 'close','','','','ChkStuMobNo','ChkStuMobNo');
					?><script>$("#StuMobNo").val("");</script><?
					exit();
				}
				elseif($EmailIdValid=="False" or $ChkStuEmailId=='')
				{
					new_alert('fa fa-warning', 'Warning', 'Please Enter Valid Email Id...!', 'Red', 'close','','','','ChkStuEmailId','ChkStuEmailId');
					?><script>$("#StuEmailId").val("");</script><?
					exit();
				}
				
			}
			
			$ChkDupliForAcad=get_val("select StuId from TabStuAcademic where StuId='$LastInsId' limit 1","StuId");
			$StuAdmDate = date('Y-m-d');
			
			$VacantCount=ToChkIntakeCapacity($StuSnNo,$StuAcadFacId,$StuAcadCoLvl,$StuAcadCoId,$StuAcadBrId,$StuAcadEmId,$StuAcadCgId);
			
			if($VacantCount > 0)
			{
				$UserNameCounter=UserNameCreation('LOCK', $StuSnNo, '-11');
				
				$uname=$UserNameCounter[0];
				$CounterId=$UserNameCounter[1];
				$Lock=$UserNameCounter[2];

				$StuPassword=$ChkStuMobNo;
				
				if(PARAM_CONFIG_MODE=="MGM")
				{
					$EncPassword=PasswordEncryption($StuPassword,PWDKEY);
				}
				else{
					$EncPassword=base64_encode($StuPassword);
				}

				if($ChkStuMobNo=='')
				{
					function randomPassword()
					{
						$alphabet = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ1234567890';
						$pass = array();
						$alphaLength = strlen($alphabet) - 1;
						for ($i = 0; $i < 6; $i++) 
						{
							$n = rand(0, $alphaLength);
							$pass[] = $alphabet[$n];
						}
						return implode($pass);
					}

					$StuPassword=randomPassword();
					
					if(PARAM_CONFIG_MODE=="MGM")
					{
						$EncPassword=PasswordEncryption($StuPassword,PWDKEY);
					}
					else{
						$EncPassword=base64_encode($StuPassword);
					}
				}

				$SsoStat=$ApiArrOfSsoDetails[0];
				if($SsoStat=='1')
				{
					$SsoUrl=$ApiArrOfSsoDetails[1];
					$SsoPwd=$ApiArrOfSsoDetails[2];

					$Name= $StuFirstNameEng." ".$StuMidNameEng." ".$StuLastNameEng;
					$SsoStat=SsoLogin($SsoUrl, $SsoPwd, $Name, $ChkStuMobNo, $ChkStuEmailId, $uname, $StuPassword, 'i', '166', '0');
					
					$Status=$SsoStat['status'];
					$Payload=$SsoStat['payload'];
					$Stat=$Payload['status'];
					$Msg=$Payload['message'];
					if($Msg=='JLIB_DATABASE_ERROR_EMAIL_INUSE')
					{
						$CounterId--;
						UserNameCreation('RELEASE', $StuSnNo, $CounterId, $Lock);
						new_alert('fa fa-warning', 'WARNING', 'SSO Error : Mobile No. / Email Id Already In Use...!<br>'.$Msg, 'Red', 'close','','','');
						exit();
					}
					elseif($Stat!='1')
					{
						$CounterId--;
						UserNameCreation('RELEASE', $StuSnNo, $CounterId, $Lock); 
						new_alert('fa fa-warning', 'WARNING', 'SSO Error : Unable To Register, Please Try Again...!<br>'.$Msg, 'Red', 'close','','','');
						exit();
					}
				}

				$SqlLogin="insert into CtLogin (`login_id`,`uname`,`upass`,`role_id`) values ('','$uname','$EncPassword','R25')";
				$ResLogin=fexecute($SqlLogin);
				$StuLoginId = $conn->insert_id;
				UserNameCreation('RELEASE', $StuSnNo, $CounterId, $Lock); 
				$AdmModeName=get_val("select CdDesc from codes where CdType='ADM_TYPE' and CdId='1' limit 1","CdDesc");
		
				//if intimation variable is set to True in ParamConfig.php
				if(STU_INTIMATE_LOGIN_CRED=='True')
				{
					//Format Of Text Message...
					$TextMessage=rawurlencode("Dear Candidate, You Have Successfully Registered For ". $AdmModeName ." Online Portal. Your Username Is ".$uname." And Password Is ".$StuPassword.". From: ". MSG_SENDER .".");

					//Format Of Email Message...
					$Subject=$AdmModeName;
					$EmailMessage=
					"Dear Candidate,

					Greetings From ". UNIVERSITY_TITLE .".
					You Have Successfully Registered For ". $AdmModeName ." Online Portal. Your Username Is ".$uname." And Password Is ".$StuPassword.".

					From,
					". EMAIL_SENDER .".";

					TEXT_MSG($ChkStuMobNo, $TextMessage);
					EMAIL_MSG($ChkStuEmailId,$SenderEmail,$SenderName,$Subject,$EmailMessage,$Path,$FileName);
				}
				?>
				<script>
					$("#StuMobNo").val("<? echo $ChkStuMobNo; ?>");
					$("#ChkStuMobNo").prop("readonly",true);
					$("#StuEmailId").val("<? echo $ChkStuEmailId; ?>");
					$("#ChkStuEmailId").prop("readonly",true);
				</script>
				<?
				$SqlPersonalDetails="INSERT INTO `TabStuPersonal` (`StuSnNo`, `StuUniqId` $T_PRN , `StuAdmMode`, `StuWrkFlwMode`, `StuTitleEng`, `StuTitleMar`, `StuFirstNameEng`, `StuFirstNameMar`, `StuMidNameEng`, `StuMidNameMar`, `StuLastNameEng`, `StuLastNameMar`, `StuMothNameEng`, `StuMothNameMar`, `StuFullNameEng`, `StuFullNameMar`, `StuGender`, `StuBirthDate`, `StuBirthPlace`, `StuMaritalStat`, `StuBloodGroup`, `StuMotherTongue`, `StuReligion`, `StuStat`, `EntryRemark`, `EntryStat`, `EntryBy`, `EntryTime`, `StuAge`, `StuAdmDate`, `StuLoginId`,`DteNo`,`StuUnivRegYear`) VALUES ('$StuSnNo', '$StuUniqId' $V_PRN , '1', '2', '$StuTitleEng', '$StuTitleMar', '$StuFirstNameEng', '$StuFirstNameMar', '$StuMidNameEng', '$StuMidNameMar', '$StuLastNameEng', '$StuLastNameMar', '$StuMothNameEng', '$StuMothNameMar', '$StuFullNameEng', '$StuFullNameMar', '$StuGender', '$StuBirthDate', '$StuBirthPlace', '$StuMaritalStat', '$StuBloodGroup', '$StuMotherTongue', '$StuReligion', '1', '$EntryRemark', '$FirstWrkFlwPid', '$login_id', '$CurrentTime','$StuAge','$StuAdmDate', '$StuLoginId','$DteNo','$StuUnivRegYear')";
				$ResPersonalDetails=fexecute($SqlPersonalDetails);
				$LastInsIdPers=$LastInsId=$conn->insert_id;
				?><script>$("#StuId").val("<? echo $LastInsId; ?>");$("#HidStuId").val("<? echo $LastInsId; ?>"); $('.NextPersTab').show();</script><?

				$ChkDupliForAdd=get_val("select StuId from TabStuAcademic where StuId='$HidStuId' limit 1","StuId");
				if(empty($ChkDupliForAdd))
				{
					$SqlAddressDetails="INSERT INTO `TabStuAddress`(`StuUniqId`, `StuRgNo`, `StuMobNo`, `StuEmailId`, `StuStat`, `EntryRemark`, `EntryStat`, `EntryBy`, `EntryTime`,`StuId`,`StuWhtAppMobNo`) VALUES ('$StuUniqId', '$StuRgNo', '$StuMobNo', '$StuEmailId', '1', '$EntryRemark', 'E', '$login_id', '$CurrentTime','$LastInsIdPers','$ChkStuWhtAppMobNo')";
					$ResAddressDetails=fexecute($SqlAddressDetails);
					$LastInsIdAddress=$conn->insert_id;
				}
				else
				{
					$LastInsIdAddress=$ChkDupliForAdd;
				}
				?><script>$("#StuAddrId").val("<? echo $LastInsIdAddress; ?>"); $('.NextAddrTab').show();</script><?

				$SuccessMessage="Student Personal Details Saved Successfully...!";
				$FailureMessage="Unable To Save Student Personal Details...!";
				$StuAdmType='1'; // For Direct Admission - Admission Type Will Always Be Regular i.e., 1
				$EmLatEntry=get_val("SELECT EmLatEntry  FROM `Exams` where EntryStat='1' and EmId='$StuAcadEmId' limit 1","EmLatEntry");
				if($EmLatEntry=='Y')
				{
					$StuAdmType=2;
				}
				$ChkDupliForAcad=get_val("select StuId from TabStuAcademic where StuId='$LastInsId' limit 1","StuId");
				if(empty($ChkDupliForAcad))
				{
					$SqlAcademicDetails="INSERT INTO `TabStuAcademic`(`StuUniqId` $T_PRN , `StuAdmType`, `StuAcadFacId`, `StuAcadCoLvl`, `StuAcadCoId`, `StuAcadBrId`, `StuAcadEmId`, `StuAcadCgId`, `StuStat`, `EntryRemark`, `EntryStat`, `EntryBy`, `EntryTime`,`StuId`) VALUES ('$StuUniqId' $V_PRN , '$StuAdmType', '$StuAcadFacId', '$StuAcadCoLvl', '$StuAcadCoId', '$StuAcadBrId', '$StuAcadEmId', '$StuAcadCgId', '1', '', 'E', '$login_id', '$CurrentTime','$LastInsId')";
					$ResAcademicDetails=fexecute($SqlAcademicDetails);
					$LastAcadInsId=$conn->insert_id;
					?><script>$('.NextAcadTab').show();</script><?
				}
				else
				{
					$LastAcadInsId=$ChkDupliForAcad;
				}
				?>
				<script>$("#StuAcadId").val("<? echo $LastAcadInsId; ?>");</script><?
				$StuAdmType='';
			}
			else
			{
				new_alert('fa fa-warning', 'Warning', 'Dear Student ,Course Intake Capacity Has Been Fulled...!', 'Red', 'close','','','','');
				exit();
			}
		}
		else
		{
			$U_PRN="";
			if(PRN_TEXTBOX=="True") // and $StuRgNo!=''
			{
				$U_PRN="`StuRgNo`='$StuRgNo',";
				// To Update Pr No. in ICR table...
				$UpdIcr="UPDATE `icrregnforms` SET `RgNo`='$StuRgNo' WHERE uniq_id='$StuUniqId' and StuId='$LastInsIdPers' LIMIT 1";
				$ResUpdIcr=fexecute($UpdIcr);
			}

			$CheckDupMob=get_val("select StuUniqId from TabStuAddress where StuUniqId!='$StuUniqId' and StuStat='1' and StuMobNo='$ChkStuMobNo' limit 1","StuUniqId");
			if($CheckDupMob!='' and PARAM_CONFIG_MODE!='SSUHS')
			{
				new_alert('fa fa-warning', 'Warning', 'Mobile No. Already In Use...!', 'Red', 'close','','','','');
				exit();
			}

			$CheckDupEmail=get_val("select StuUniqId from TabStuAddress where StuUniqId!='$StuUniqId' and StuStat='1' and StuEmailId='$ChkStuEmailId' limit 1","StuUniqId");
			if($CheckDupEmail!='' and PARAM_CONFIG_MODE!='SSUHS')
			{
				new_alert('fa fa-warning', 'Warning', 'Email Address Already In Use...!', 'Red', 'close','','','','');
				exit();
			}
		
			if(PARAM_CONFIG_MODE!='SSUHS')
			{
				$MobNoValid=mob_no_validation($ChkStuMobNo);
				$EmailIdValid=email_validation($ChkStuEmailId);
				if($MobNoValid=="False")
				{
					new_alert('fa fa-warning', 'Warning', 'Please Enter Valid Mobile Number...!', 'Red', 'close','','','','ChkStuMobNo','ChkStuMobNo');
					?><script>
					$("#StuMobNo").val("");
					</script><?
					exit();
				}
				elseif($EmailIdValid=="False" and $ChkStuEmailId!='')
				{
					new_alert('fa fa-warning', 'Warning', 'Please Enter Valid Email Id...!', 'Red', 'close','','','','ChkStuEmailId','ChkStuEmailId');
					?><script>
					$("#StuEmailId").val("");
					</script><?
					exit();
				}
			}
			?>
			<script>
				$("#StuMobNo").val("<? echo $ChkStuMobNo; ?>");
				$("#StuEmailId").val("<? echo $ChkStuEmailId; ?>");
				$('.NextPersTab').show();
			</script>
			<?

			$SqlPersonalDetails="UPDATE `TabStuPersonal` SET $U_PRN `StuTitleEng`='$StuTitleEng', `StuTitleMar`='$StuTitleMar', `StuFirstNameEng`='$StuFirstNameEng', `StuFirstNameMar`='$StuFirstNameMar', `StuMidNameEng`='$StuMidNameEng', `StuMidNameMar`='$StuMidNameMar', `StuLastNameEng`='$StuLastNameEng', `StuLastNameMar`='$StuLastNameMar', `StuMothNameEng`='$StuMothNameEng', `StuMothNameMar`='$StuMothNameMar', `StuFullNameEng`='$StuFullNameEng', `StuFullNameMar`='$StuFullNameMar', `StuGender`='$StuGender', `StuBirthDate`='$StuBirthDate', `StuBirthPlace`='$StuBirthPlace', `StuMaritalStat`='$StuMaritalStat', `StuBloodGroup`='$StuBloodGroup', `StuMotherTongue`='$StuMotherTongue', `StuReligion`='$StuReligion', `StuStat`='1', `EntryRemark`='$EntryRemark', `EntryBy`='$login_id', `EntryTime`='$CurrentTime', `StuAge`='$StuAge', `DteNo` = '$DteNo', `StuUnivRegYear`='$StuUnivRegYear' WHERE `StuId`='$StuId' LIMIT 1";
			$ResPersonalDetails=fexecute($SqlPersonalDetails);

			if($ChkStuWhtAppMobNo!="")
			{
				$SqlStudAddrDet = "UPDATE TabStuAddress SET StuWhtAppMobNo='$ChkStuWhtAppMobNo' WHERE `StuId`='$StuId' LIMIT 1";
				$ResStudAddrDet = fexecute($SqlStudAddrDet);
			}

			$SuccessMessage="Student Personal Details Updated Successfully...!";
			$FailureMessage="Unable To Update Student Personal Details...!";
		}
	}//CLOSENIFmode=='directenroll'
	else
	{

		if($StuId=='')
		{
			$T_PRN=""; $V_PRN="";
			if(PRN_TEXTBOX=="True")
			{
				$T_PRN=", `StuRgNo`";
				$V_PRN=", '$StuRgNo'";
			}

			$CheckDupMob=get_val("select StuUniqId from TabStuAddress where StuStat='1' and StuMobNo='$ChkStuMobNo' and StuUniqId!='$StuUniqId' limit 1","StuUniqId");
			if($CheckDupMob!='' and PARAM_CONFIG_MODE!='SSUHS')
			{
				new_alert('fa fa-warning', 'Warning', 'Mobile No. Already In Use...!', 'Red', 'close','','','','ChkStuEmailId','ChkStuMobNo');
				exit();
			}
			$CheckDupEmail=get_val("select StuUniqId from TabStuAddress where StuStat='1' and StuEmailId='$ChkStuEmailId' and StuUniqId!='$StuUniqId' limit 1","StuUniqId");
			if($CheckDupEmail!='' and $ChkStuEmailId!='' and PARAM_CONFIG_MODE!='SSUHS')
			{
				new_alert('fa fa-warning', 'Warning', 'Email Address Already In Use...!', 'Red', 'close','','','','ChkStuEmailId','ChkStuMobNo');
				exit();
			}

			$MobNoValid=mob_no_validation($ChkStuMobNo);
			$EmailIdValid=email_validation($ChkStuEmailId);
			if($MobNoValid=="False")
			{
				new_alert('fa fa-warning', 'Warning', 'Please Enter Valid Mobile Number...!', 'Red', 'close','','','','ChkStuMobNo','ChkStuMobNo');
				?><script>
				$("#StuMobNo").val("");
				</script>
				<?
				exit();
			}
			elseif($EmailIdValid=="False" and $ChkStuEmailId!='')
			{
				new_alert('fa fa-warning', 'Warning', 'Please Enter Valid Email Id...!', 'Red', 'close','','','','ChkStuEmailId','ChkStuEmailId');
				?><script>
				$("#StuEmailId").val("");
				</script><?
				exit();
			}
	
			?>
			<script>
				$("#StuMobNo").val("<? echo $ChkStuMobNo; ?>");
				$("#StuEmailId").val("<? echo $ChkStuEmailId; ?>");
			</script>
			<?

			$StuAdmDate = date('Y-m-d');
			if($DualMode!='DUALFORM')
			{
				$StuUniqId=guid();
			}
			
			if($sel_session!='')
			{
				$StuSnNo=$sel_session;
			}
			elseif($sel_session=='')
			{
				$StuSnNo=get_val("select SnNo from Sessions where SnStatus='O' and SnAdmStat='1' limit 1","SnNo");
			}
			
			if($StuSnNo=='')
			{
				new_alert('fa fa-warning', 'Warning', 'Session Admission Status Is Not Open. Please Contact To University...!', 'Red', 'close','','','','ChkStuEmailId','ChkStuMobNo');
				exit();
			}
			
			if($DualMode=='DUALFORM')
            {
                $StuLoginId=get_val("select StuLoginId from TabStuPersonal where StuUniqId='$StuUniqId' limit 1","StuLoginId");
            }
			$SqlPersonalDetails="INSERT INTO `TabStuPersonal` (`StuLoginId`,`StuWrkFlwMode`,`StuAdmMode`,`StuSnNo`,`StuUniqId` $T_PRN , `StuTitleEng`, `StuTitleMar`, `StuFirstNameEng`, `StuFirstNameMar`, `StuMidNameEng`, `StuMidNameMar`, `StuLastNameEng`, `StuLastNameMar`, `StuMothNameEng`, `StuMothNameMar`, `StuFullNameEng`, `StuFullNameMar`, `StuGender`, `StuBirthDate`, `StuBirthPlace`, `StuMaritalStat`, `StuBloodGroup`, `StuMotherTongue`, `StuReligion`, `StuStat`, `EntryRemark`, `EntryStat`, `EntryBy`, `EntryTime`,`StuAge`,`StuAdmDate`,`DteNo`,`StuUnivRegYear`) VALUES ('$StuLoginId','2','1','$StuSnNo','$StuUniqId' $V_PRN , '$StuTitleEng', '$StuTitleMar', '$StuFirstNameEng', '$StuFirstNameMar', '$StuMidNameEng', '$StuMidNameMar', '$StuLastNameEng', '$StuLastNameMar', '$StuMothNameEng', '$StuMothNameMar', '$StuFullNameEng', '$StuFullNameMar', '$StuGender', '$StuBirthDate', '$StuBirthPlace', '$StuMaritalStat', '$StuBloodGroup', '$StuMotherTongue', '$StuReligion', '1', '$EntryRemark', 'N', '$login_id', '$CurrentTime','$StuAge','$StuAdmDate','$DteNo','$StuUnivRegYear')";
			$ResPersonalDetails=fexecute($SqlPersonalDetails);
			$LastInsId=$conn->insert_id;
			?><script>$("#StuId").val("<? echo $LastInsId; ?>"); $("#HidStuId").val("<? echo $LastInsId; ?>"); $('.NextPersTab').show();</script><?
			$SuccessMessage="Student Personal Details Saved Successfully...!";
			$FailureMessage="Unable To Save Student Personal Details...!";
			
			$StuAdmType='1'; // For Direct Admission - Admission Type Will Always Be Regular i.e., 1
			
			$ChkDupliForAcad=get_val("select StuId from TabStuAcademic where StuId='$LastInsId' limit 1","StuId");
			if(empty($ChkDupliForAcad))
			{
				$SqlAcademicDetails="INSERT INTO `TabStuAcademic`(`StuUniqId` $T_PRN , `StuAdmType`, `StuAcadFacId`, `StuAcadCoLvl`, `StuAcadCoId`, `StuAcadBrId`, `StuAcadEmId`, `StuAcadCgId`, `StuStat`, `EntryRemark`, `EntryStat`, `EntryBy`, `EntryTime`,`StuId`) VALUES ('$StuUniqId' $V_PRN , '$StuAdmType', '$StuAcadFacId', '$StuAcadCoLvl', '$StuAcadCoId', '$StuAcadBrId', '$StuAcadEmId', '$StuAcadCgId', '1', '', 'E', '$login_id', '$CurrentTime','$LastInsId')";
				$ResAcademicDetails=fexecute($SqlAcademicDetails);
				$LastInsId=$conn->insert_id;
			}
			else
			{
				$LastInsId=$ChkDupliForAcad;
			}?>
			<script>$("#StuAcadId").val("<? echo $LastInsId; ?>");</script><?	
		}
		else
		{
			$U_PRN="";
			if(PRN_TEXTBOX=="True" and $StuRgNo!='')
			{
				$U_PRN="`StuRgNo`='$StuRgNo',";
				// To Update Pr No. in ICR table...
				$UpdIcr="UPDATE `icrregnforms` SET `RgNo`='$StuRgNo' WHERE uniq_id='$StuUniqId' and StuId='$LastInsId' LIMIT 1";
				$ResUpdIcr=fexecute($UpdIcr);
			}

			if (PARAM_CONFIG_MODE!='SSUHS') 
			{
				$CheckDupMob=get_val("select StuUniqId from TabStuAddress where StuUniqId!='$StuUniqId' and StuStat='1' and StuMobNo='$ChkStuMobNo' limit 1","StuUniqId");
				if($CheckDupMob!='')
				{
					new_alert('fa fa-warning', 'Warning', 'Mobile No. Already In Use...!', 'Red', 'close','','','','');
					exit();
				}
				$CheckDupEmail=get_val("select StuUniqId from TabStuAddress where StuUniqId!='$StuUniqId' and StuStat='1' and StuEmailId='$ChkStuEmailId' limit 1","StuUniqId");
				if($CheckDupEmail!='' and $ChkStuEmailId!='')
				{
					new_alert('fa fa-warning', 'Warning', 'Email Address Already In Use...!', 'Red', 'close','','','','');
					exit();
				}
			
				$MobNoValid=mob_no_validation($ChkStuMobNo);
				$EmailIdValid=email_validation($ChkStuEmailId);
				if($MobNoValid=="False")
				{
					new_alert('fa fa-warning', 'Warning', 'sadas Please Enter Valid Mobile Number...!', 'Red', 'close','','','','ChkStuMobNo','ChkStuMobNo');
					?><script>
					$("#StuMobNo").val("");
					</script><?
					exit();
				}
				elseif($EmailIdValid=="False" and $ChkStuEmailId!='')
				{
					new_alert('fa fa-warning', 'Warning', 'Please Enter Valid Email Id...!', 'Red', 'close','','','','ChkStuEmailId','ChkStuEmailId');
					?><script>
					$("#StuEmailId").val("");
					</script><?
					exit();
				}
			}
			?>
			<script>
				$("#StuMobNo").val("<? echo $ChkStuMobNo; ?>");
				$("#StuEmailId").val("<? echo $ChkStuEmailId; ?>");
				$('.NextPersTab').show();
			</script>
			<?
			
			$SqlPersonalDetails="UPDATE `TabStuPersonal` SET $U_PRN `StuTitleEng`='$StuTitleEng', `StuTitleMar`='$StuTitleMar', `StuFirstNameEng`='$StuFirstNameEng', `StuFirstNameMar`='$StuFirstNameMar', `StuMidNameEng`='$StuMidNameEng', `StuMidNameMar`='$StuMidNameMar', `StuLastNameEng`='$StuLastNameEng', `StuLastNameMar`='$StuLastNameMar', `StuMothNameEng`='$StuMothNameEng', `StuMothNameMar`='$StuMothNameMar', `StuFullNameEng`='$StuFullNameEng', `StuFullNameMar`='$StuFullNameMar', `StuGender`='$StuGender', `StuBirthDate`='$StuBirthDate', `StuBirthPlace`='$StuBirthPlace', `StuMaritalStat`='$StuMaritalStat', `StuBloodGroup`='$StuBloodGroup', `StuMotherTongue`='$StuMotherTongue', `StuReligion`='$StuReligion', `StuStat`='1', `EntryRemark`='$EntryRemark', `EntryBy`='$login_id', `EntryTime`='$CurrentTime', `StuAge`='$StuAge', `DteNo` = '$DteNo', `StuUnivRegYear`='$StuUnivRegYear' WHERE `StuId`='$StuId' LIMIT 1";
			$ResPersonalDetails=fexecute($SqlPersonalDetails);
			if($ChkStuWhtAppMobNo!="")
			{
				$SqlStudAddrDet = "UPDATE TabStuAddress SET StuWhtAppMobNo='$ChkStuWhtAppMobNo' WHERE `StuId`='$StuId' LIMIT 1";
				$ResStudAddrDet = fexecute($SqlStudAddrDet);
			}
			$SuccessMessage="Student Personal Details Updated Successfully...!";
			$FailureMessage="Unable To Update Student Personal Details...!";
		}
	}

    if($ResPersonalDetails)
    {
    	?>
        <script>
            $("#StuUniqId").val('<? echo $StuUniqId; ?>');
        </script>
    	<?
        if($SpclId==1)
        {
            ?><script>
                ajax_combo3("TabStudRegFormSave.php","#FormTabMenu","#DivResponse","",".body_overlay",'<? echo $NextTabPersDets; ?>');
            </script><?
		}
		$UpdateIcr="update icrregnforms set Name='$StuFirstNameEng', Father='$StuMidNameEng', CfLastName='$StuLastNameEng' ,FullName='$StuFullNameEng' ,CfFnameMar='$StuFirstNameMar', CfMnameMar='$StuMidNameMar', CfLnameMar='$StuLastNameMar', CfMotherMar='$StuMothNameMar', Mother='$StuMothNameEng', Sex='$StuGender', BirthDate='$StuBirthDate', BirthPlace='$StuBirthPlace', Marital='$StuMaritalStat', BldGrp='$StuBloodGroup', LangId='$StuMotherTongue', Reli='$StuReligion', Mobile='$ChkStuMobNo', EMail='$ChkStuEmailId' where uniq_id='$StuUniqId' and `StuId`='$StuId' LIMIT 1"; 
		$ResUpdate=fexecute($UpdateIcr);

		//if (!empty($ChkStuMobNo) AND !empty($ChkStuEmailId)) 
		{
		
			$UpdateAddress="update TabStuAddress set StuMobNo='$ChkStuMobNo' , StuEmailId='$ChkStuEmailId' where StuUniqId='$StuUniqId' and `StuId`='$StuId' LIMIT 1"; 
			$ResUpdate2=fexecute($UpdateAddress);

			new_alert('fa fa-check', 'Success', $SuccessMessage, 'Green', 'close','','','','');
			exit();
		}
    }
    else
    {
        new_alert('fa fa-warning', 'Warning', $FailureMessage, 'Red', 'close','','','','');
        exit();
    }
}
?>