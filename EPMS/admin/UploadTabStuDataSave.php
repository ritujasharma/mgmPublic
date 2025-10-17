<?
session_start();
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
$upload_date=date('d_m_y');
$upload = '1';
require_once("../shared/shared_files.php");
require_once("../shared/excel_common.php");
// Function To Display Errors
function Display_Error($RowCounter,$FullName)
{
	global $ErrorIdss,$StuFullName,$DntInsert;
	$ErrorIdss[]=$RowCounter;
	$StuFullName[]=$FullName;
	$DntInsert="True";
}

//for codes(martialstat,bloodgroup,domicile,region)//
$SqlCodes="SELECT * from " .TABLE_CODES. " where CdType IN ('RL','BLD_GRP','DO','FC','REGN')";
$ResCodes=fexecute($SqlCodes);
while($GetCodes = farray_fetch($ResCodes))
{
	extract($GetCodes);
	$CdType_arr[]=$CdType;
	$CdId_arr[]=$CdId;
	$CdCode_arr[]=$CdCode;
}

$ArrCasteCerti=['2','10','11']; //Cast where Cert.is not required
$ArrCasteValCerti=['2','10','11']; //Cast where ValidityCert.is not required
$ArrNonCreamyCerti=['2','10','11','3','4']; //Cast where NonCreamyCert.is not required
$ArrNonCreamyValDt=['2','10','11','3','4']; //Cast where NonCreamyDate.is not required


if($_REQUEST['spcl_value']=='BtnSave')
{
    $Insert=0;
    $RowCounter = 0;
    $ErrorIdss = "";   // Array To Dispy Error Rows
	$StuFullName = ""; // Array of Name

	$FileName = $_FILES['StudentData']['name'];
    $TempFileName = $_FILES['StudentData']['tmp_name'];
    $FileType = $_FILES["StudentData"]["type"];

    if ($FileName != '')
    {
    	$path="../DataUpload/".$upload_date;
        $target_path = $path."/".$FileName; 

    	$ext = strtolower(end(explode('.', $FileName)));
		if($ext==='xls' || $ext==='xlsx')
	    {
			if (!file_exists($path)){ mkdir($path, 0777, true); } 
		  	move_uploaded_file($TempFileName,$target_path);

            $Reader = new SpreadsheetReader($target_path);
            $Reader->ChangeSheet(0);
            // to skip first 2 row
            $counter = 1; 
            foreach ($Reader as $column)
            {
	            if ($counter > 2)
	    		{
					++$RowCounter;
					$StuFirstNameEng=strtoupper($column[0]);
					$StuMidNameEng=strtoupper($column[1]);
					$StuLastNameEng=strtoupper($column[2]);
					$StuMothNameEng=strtoupper($column[3]);
					$StuFullNameEng=strtoupper($column[4]);
					$StuGender=$column[5];
					$StuBirthDate=$column[6];
					// $date = DateTime::createFromFormat('d-m-Y', $StuBirthDate);
					// $dob=$date->format('Y-m-d');
					$StuBirthPlace=$column[7];
					$StuMaritalStat=$column[8];
					$StuBloodGroup=$column[9];
					$StuMotherTongueCode=$column[10];
					$StuReligionCode=$column[11];
					$StuRgNo=$column[12];
					$StuMobNo=$column[13];
					$StuEmailId=$column[14];
					$StuNationality=$column[15];
					$StuDomicile=$column[16];
					$StuRegion=$column[17];
					$StuAddrC=$column[18];
					$StuCountryC=$column[19];
					$StuStateC=$column[20];
					$StuDistrictC=$column[21];
					$StuTehsilC=$column[22];
					$StuCityC=$column[23];
					$StuPinC=$column[24];
					$StuSameAddr=$column[25];
					$StuAddrP=$column[26];
					$StuCountryP=$column[27];
					$StuStateP=$column[28];
					$StuDistrictP=$column[29];
					$StuTehsilP=$column[30];
					$StuCityP=$column[31];
					$StuPinP=$column[32];

					$StuConstiCateCode=$column[33];
					$StuConstiSubCate=$column[34];
					$StuCaste=$column[35];
					$StuCasteCert=$column[36];
					$StuCasteValCert=$column[37];
					$StuNonCrmCert=$column[38];
					$StuNonCrmValDt=$column[39];
					$StuAdmQuota=$column[40];
					$dblct=$column[41];
					$MinorityTypeId=$column[42];
					$StuMinority=$column[43];
					$SpAbled=$column[44];
					$StuPhyHand=$column[45];
					$StuOrphan=$column[46];
					$StuOrphanType=$column[47];
					$SResv1=$column[48];
					$SResv2=$column[49];
					$SResv3=$column[50];
					$SResv4=$column[51];
					$SResv5=$column[52];
					$SResv6=$column[53];
					$SResv7=$column[54];
					$StuAdmType=$column[55]; // Study Mode Regular/Late
					$StuAcadEmId=$column[56];
					$StuAcadCgCode=$column[57];

					$StuVoteId=$column[58];
					$StuAadhaarNo=$column[59];
					$StuPanNo=$column[60];
					$StuPassPort=$column[61];
					$StuFromDate=$column[62];
					$StuToDate=$column[63];
					$StuOrgDonate=$column[64];
					$StuHostelAccod=$column[65];
					$StuDriLiceNo=$column[66];
					$StuFmlyInc=$column[67];
					$PassIssueCountry=$column[68];
					$StuVisa=$column[69];
					$StuVisaFromDate=$column[70];
					$StuVisaToDate=$column[71];

					$StuBankAcntNo=$column[72];
					$StuBankIfsc=$column[73];
					$StuBankAcntType=$column[74];
					$StuBankAddr=$column[75];
					$StuBankName=$column[76];
					$StuBankBrName=$column[77];
					$StuBankMIcr=$column[78];
					$StuBankPanNo=$column[79];
					$StuBankAcntHoldName=$column[80];

					$StuNomineeName=$column[81];
					$StuNomineeDOB=$column[82];
					$StuNomineeRelation=$column[83];
					$StuGuardName=$column[84];
					$StuGuardOccupation=$column[85];
					$StuGuardMob=$column[86];
					$StuGuardRelation=$column[87];

					$DntInsert="False";  //Flag which becomes true on any validation failure

					$FullName = $StuFirstNameEng.' '.$StuMidNameEng.' '.$StuLastNameEng;
					if(sizeof($column)!='88')
					{
						$ErrorType[]="Invalid_Row_Count";
						Display_Error($RowCounter,$FullName);
					}

					$CheckDupMob=get_val("select StuUniqId from TabStuAddress where StuStat='1' and StuMobNo='$StuMobNo' limit 1","StuUniqId");
					if($CheckDupMob!='' and $DntInsert!="True")
					{
						$ErrorType[]="Duplicate_Mobile_No";
						Display_Error($RowCounter,$FullName);
						continue;
					}

					$CheckDupEmail=get_val("select StuUniqId from TabStuAddress where StuStat='1' and StuEmailId='$StuEmailId' limit 1","StuUniqId");
					if($CheckDupEmail!='' and $DntInsert!="True")
					{
						$ErrorType[]="Duplicate_Email_Id";
						Display_Error($RowCounter,$FullName);
						continue;
					}
					if($StuFirstNameEng=="" and $DntInsert!="True")
					{
						$ErrorType[]="Empty_First_Name";
						Display_Error($RowCounter,$FullName);
						continue;
					}
					if($StuMidNameEng=="" and $DntInsert!="True")
					{
						$ErrorType[]="Empty_Middle_Name";
						Display_Error($RowCounter,$FullName);
						continue;
					}
					if($StuLastNameEng=="" and $DntInsert!="True")
					{
						$ErrorType[]="Empty_Last_Name";
						Display_Error($RowCounter,$FullName);
						continue;
					}
					if($StuFullNameEng=="" and $DntInsert!="True")
					{
						$ErrorType[]="Empty_Full Name";
						Display_Error($RowCounter,$FullName);
						continue;
					}

					if($StuBirthDate=="" and $DntInsert!="True")
					{
						$ErrorType[]="Empty_date_Of_birth";
						Display_Error($RowCounter,$FullName);
						continue;
					}
					else
					{
						if (preg_match('/[\'^£$%&*()}{@#~?.><>|=_+]/', $StuBirthDate))
						{
							$ErrorType[]="Invalid_Date Of Birth, Use only (-) in DOB";
							Display_Error($RowCounter,$FullName);
							continue;
						}
						else
						{
							$dob = date("Y-m-d", strtotime($StuBirthDate));
						}
					}

					if($StuMaritalStat=="" and $DntInsert!="True")
					{
						$ErrorType[]="Empty_Martial_status";
						Display_Error($RowCounter,$FullName);
						continue;
					}			

					if($StuMotherTongueCode=="" and $DntInsert!="True")
					{
						$ErrorType[]="Empty_Mother_Tongue_Code";
						Display_Error($RowCounter,$FullName);
						continue;
					}
					else
					{
						//reusable array of language master
						if (!in_array($StuMotherTongueCode, $ArrLangId) and 
							$DntInsert!='True')
						{
							$GetMotherTong = get_val("SELECT LangId from LanguageMaster where LangId='$StuMotherTongueCode' and LangStat='1' limit 1","LangId");
							if (empty($GetMotherTong)) {
								$ErrorType[]="Invalid_Mother_Tongue_Code";
								Display_Error($RowCounter,$FullName);
								continue;
							}
							else
							{
								$ArrLangId[]=$GetMotherTong;
							}
							
						}
						$IndexMoTung=array_search($StuMotherTongueCode,$ArrLangId);
						$StuMotherTongue=$ArrLangId[$IndexMoTung];
					}

					if($StuReligionCode=="" and $DntInsert!="True")
					{
						$ErrorType[]="Empty_Religion_Code";
						Display_Error($RowCounter,$FullName);
						continue;
					}
					else
					{
						// reusable array of Religion master
						if (!in_array($StuReligionCode, $ArrReliId) and $DntInsert!='True')
						{
							$GetReligion = get_val("SELECT ReligionId from ReligionMaster where ReligionId='$StuReligionCode' and ReligionStat='1' limit 1","ReligionId");
							if (empty($GetReligion))
							{
								$ErrorType[]="Invalid_Religion_Code";
								Display_Error($RowCounter,$FullName);
								continue;
							}
							else
							{
								$ArrReliId[]=$GetReligion;
							}
							
						}
						$IndexReligionCode=array_search($StuReligionCode,$ArrReliId);
						$StuReligion=$ArrReliId[$IndexReligionCode];
					}
					$MobNoValid=mob_no_validation($StuMobNo);
					if($MobNoValid=="False" and $DntInsert!="True")
					{
						$ErrorType[]="Invalid_Mobile_No";
						Display_Error($RowCounter,$FullName);
						continue;
					}

					$EmailIdValid=email_validation($StuEmailId);
					if($EmailIdValid=="False" and $DntInsert!="True")
					{
						$ErrorType[]="Invalid_Email_Id";
						Display_Error($RowCounter,$FullName);
						continue;
					}		

					if($StuNationality=="" and $DntInsert!="True")
					{
						$ErrorType[]="Empty_Nationality";
						Display_Error($RowCounter,$FullName);
						continue;
					}
					else{
						// reusable array of nationality
						if (!in_array($StuNationality, $ArrNationId) and 
							$DntInsert!='True')
						{
							$GetNation = get_val("SELECT CountryId FROM CtCountryMaster WHERE CountryId='$StuNationality'","CountryId");
							
							if (empty($GetNation)) {
								$ErrorType[]="Invalid_Nation_Value";
								Display_Error($RowCounter,$FullName);
								continue;
							}
							else
							{
								$ArrNationId[]=$GetNation;
							}
						}
						$IndexNation=array_search($StuNationality,$ArrNationId);
						$StuNationality=$ArrNationId[$IndexNation];
					}

					if($StuCountryC=="" and $DntInsert!="True")
					{
						$ErrorType[]="Empty_Country";
						Display_Error($RowCounter,$FullName);
						continue;
					}
					else
					{
						// reusable array of country
						if (!in_array($StuCountryC, $ArrCountryId) and 
							$DntInsert!='True')
						{
							$GetCountry = get_val("SELECT CountryId FROM CtCountryMaster WHERE CountryId='$StuCountryC'","CountryId");
							if (empty($GetCountry)) {
								$ErrorType[]="Invalid_Country_Value";
								Display_Error($RowCounter,$FullName);
								continue;
							}
							else
							{
								$ArrCountryId[]=$GetCountry;
							}
						}
						$IndexCountry=array_search($StuCountryC,$ArrCountryId);
						$StuCountryC=$ArrCountryId[$IndexCountry];
					}

					if ($StuCountryC == '77')
					{
						// District
						if($StuDistrictC=="" and $DntInsert!="True")
						{
							$ErrorType[]="Empty_District";
							Display_Error($RowCounter,$FullName);
							continue;
						}
						else
						{
							// reusable array of district
							if (!in_array($StuDistrictC, $ArrDistId) and $DntInsert!='True')
							{
								$DependCond=" where CfDivId in (SELECT DivId from CfDivision where StateId='$StuStateC')";
								$GetDistrict = get_val("SELECT CfDsId from ". TABLE_DISTRICT . " $DependCond and DsStat='1' AND CfDsId='$StuDistrictC' order by DsName","CfDsId");
								if (empty($GetDistrict))
								{
									$ErrorType[]="Invalid_District_Value";
									Display_Error($RowCounter,$FullName);
									continue;
								}
								else
								{
									$ArrDistId[]=$GetDistrict;
								}
							}
							$IndexDist=array_search($StuDistrictC,$ArrDistId);
							$StuDistrictC=$ArrDistId[$IndexDist];
						}

						// Tehsil
						if($StuTehsilC=="" and $DntInsert!="True")
						{
							$ErrorType[]="Empty_Tehsil";
							Display_Error($RowCounter,$FullName);
							continue;

						}
						else
						{
							// reusable array of Tehsil
							if (!in_array($StuTehsilC, $ArrTehsilId) and 
								$DntInsert!='True')
							{
								$GetTehsil = get_val("SELECT CfTnId from ". TABLE_TOWNS . "  where CfTnDsId='$StuDistrictC' and CfTnId='$StuTehsilC' and TnStat='1'","CfTnId");
								if (empty($GetTehsil)) {
									$ErrorType[]="Invalid_Tehsil_Value";
									Display_Error($RowCounter,$FullName);
									continue;
								}
								else
								{
									$ArrTehsilId[]=$GetTehsil;
								}
							}
							$IndexTehsil=array_search($StuTehsilC,$ArrTehsilId);
							$StuTehsilC=$ArrTehsilId[$IndexTehsil];
						}
					}
					else
					{
						$StuStateC='';$StuDistrictC=''; $StuTehsilC='';
					}

					$ArrSameAddr = ['1','0'];
					if(!in_array($StuSameAddr, $ArrSameAddr) and $DntInsert!="True")
					{
						$ErrorType[]="Wrong_Same_as_Correspondence_Value";
						Display_Error($RowCounter,$FullName);
						continue;
					}
					else
					{
						if ($StuSameAddr == 1) {
							$StuAddrP = ''; $StuCountryP=''; $StuStateP='';
							$StuDistrictP=''; $StuTehsilP=''; $StuCityP=''; $StuPinP='';
						}
					}

					if($StuConstiCateCode=="" and $DntInsert!="True")
					{
						$ErrorType[]="Empty_Constitutional_Category";
						Display_Error($RowCounter,$FullName);
						continue;
					}
					else
					{
						//reusable array of category
						if (!in_array($StuConstiCateCode, $ArrCatId) and 
							$DntInsert!='True')
						{
							$GetConcate = get_val("SELECT CatId from CtCatMaster where CatId='$StuConstiCateCode' limit 1","CatId");
							if (empty($GetConcate))
							{
								$ErrorType[]="Invalid_Constitutional_Category";
								Display_Error($RowCounter,$FullName);
								continue;
							}
							else
							{
								$ArrCatId[]=$CatId;
							}
							
						}
						$IndexConCate=array_search($StuConstiCateCode,$ArrCatId);
						$StuConstiCate=$ArrCatId[$IndexConCate];
					}

					// if category is not in above array then it is compulsory to enter other values..
					if(!in_array($StuConstiCate,$ArrCasteCerti) AND $StuConstiCate!='')
					{ 
						if ($StuCasteCert=='' and $DntInsert!='True')
						{
							$ErrorType[]="Empty_Cast_Certificate";
							Display_Error($RowCounter,$FullName);
							continue;
						}
						elseif($StuCasteCert == 'N' || $StuCasteCert == 'n')
						{
							$StuCasteCert = 0;
						}
						elseif($StuCasteCert == 'Y' || $StuCasteCert == 'y')
						{
							$StuCasteCert = 1;
						}
						else
						{
							$ErrorType[]="Invalid_Cast_Certificate_Value";
							Display_Error($RowCounter,$FullName);
							continue;
						}
					}
					else
					{
						// Other values not compulsory.. but user mistakly entered.. then empty variable
						if ($StuCasteCert!='')
						{
							$StuCasteCert = '';	
				    	}
					}


				    if(!in_array($StuConstiCate,$ArrCasteValCerti) AND $StuConstiCate!='')
				    { 
				    	if ($StuCasteValCert=='' and $DntInsert!='True')
						{
							$ErrorType[]="Empty_Caste_Validity_Certificate";
							Display_Error($RowCounter,$FullName);
							continue;
						}
						elseif($StuCasteValCert == 'N' || $StuCasteValCert == 'n')
						{
							$StuCasteValCert = 0;
						}
						elseif($StuCasteValCert == 'Y' || $StuCasteValCert == 'y')
						{
							$StuCasteValCert = 1;
						}
						else
						{
							$ErrorType[]="Invalid_Caste_Validity_Certificate";
							Display_Error($RowCounter,$FullName);
							continue;
						}
				    }
				    else
					{
						// Other values not compulsory.. but user mistakly entered.. then empty variable
						if ($StuCasteValCert!='')
						{
							$StuCasteValCert = '';	
				    	}
					}

				    if(!in_array($StuConstiCate,$ArrNonCreamyCerti) AND $StuConstiCate!='')
				    { 
				    	if ($StuNonCrmCert=='' and $DntInsert!='True')
						{
							$ErrorType[]="Empty_Non-creamy_Layer_Cartificate";
							Display_Error($RowCounter,$FullName);
							continue;
						}
						elseif($StuNonCrmCert == 'N' || $StuNonCrmCert == 'n')
						{
							$StuNonCrmCert = 0;
						}
						elseif($StuNonCrmCert == 'Y' || $StuNonCrmCert == 'y')
						{
							$StuNonCrmCert = 1;
						}
						else
						{
							$ErrorType[]="Invalid_Non-creamy_Layer_Cartificate";
							Display_Error($RowCounter,$FullName);
							continue;
						}
				    }
				    else
					{
						// Other values not compulsory.. but user mistakly entered.. then empty variable
						if ($StuNonCrmCert!='')
						{
							$StuNonCrmCert = '';	
				    	}
					}

				    if(!in_array($StuConstiCate,$ArrNonCreamyValDt))
				    {
				    	if ($StuNonCrmValDt=='' and $DntInsert!='True')
						{
							$ErrorType[]="Empty_Non-creamy_Layer_Validity_Date";
							Display_Error($RowCounter,$FullName);
							continue;
						}
				    }
				    else
					{
						// Other values not compulsory.. but user mistakly entered.. then empty variable
						if ($StuNonCrmValDt!='')
						{
							$StuNonCrmValDt = '';	
				    	}
					}

					// codes

					foreach($CdCode_arr as $CdCodeIndex => $SingleCdCode)
					{
						//to get maritial status id
						if($StuMaritalStat==$SingleCdCode and $CdType_arr[$CdCodeIndex]=='RL')
						{
							$StuMaritialStatId=$CdId_arr[$CdCodeIndex];
						}
						
						//to get blood group id
						if($StuBloodGroup==$SingleCdCode and $CdType_arr[$CdCodeIndex]=='BLD_GRP')
						{
							$StuBloodGroupId=$CdId_arr[$CdCodeIndex];
						}
						
						//to get domicile id
						$HomeCountry=get_val("SELECT CountryId FROM `CtCountryMaster` where CountryHome='1' and CountryStat='1' and EntryStat='E' order by CountryId desc limit 1","CountryId");
						if ($StuNationality == $HomeCountry)
						{
							if($StuDomicile==$SingleCdCode and $CdType_arr[$CdCodeIndex]=='DO')
							{
								$StuDomicileId=$CdId_arr[$CdCodeIndex];
							}
						}
						else
						{
							if($StuDomicile==$SingleCdCode and $CdType_arr[$CdCodeIndex]=='FC')
							{
								$StuDomicileId=$CdId_arr[$CdCodeIndex];
							}
						}
					
						//to get region id
						if($StuRegion==$SingleCdCode and $CdType_arr[$CdCodeIndex]=='REGN')
						{
							$StuRegionId=$CdId_arr[$CdCodeIndex];
						}
					}
					
					if($StuMaritalStat=="" and $DntInsert!="True")
					{
						$ErrorType[]="Invalid_Martial_status";
						Display_Error($RowCounter,$FullName);
						continue;
					}
					
					if($StuBloodGroup=="" and $DntInsert!="True")
					{
						$ErrorType[]="Invalid_BloodGroup";
						Display_Error($RowCounter,$FullName);
						continue;
					}
					
					if($StuDomicileId=="" and $DntInsert!="True")
					{
						$ErrorType[]="Invalid_Domicile_Code";
						Display_Error($RowCounter,$FullName);
						continue;
					}
					
					if($StuRegion=="" and $DntInsert!="True")
					{
						$ErrorType[]="Invalid_Region";
						Display_Error($RowCounter,$FullName);
						continue;
					}

					if($StuAdmQuota=="" and $DntInsert!="True")
					{
						$ErrorType[]="Empty_Admission_Quota";
						Display_Error($RowCounter,$FullName);
						continue;
					}
					else
					{
						// Reusable array of Admission Quota
						if (!in_array($StuAdmQuota, $ArrQuotaId) and 
							$DntInsert!='True')
						{
							$GetAdmQta = get_val("SELECT QuotaId FROM `CtAdmsnQuota` WHERE QuotaId='$StuAdmQuota'","QuotaId");
							if (empty($GetAdmQta))
							{
								$ErrorType[]="Invalid_Admission_Quota_Value";
								Display_Error($RowCounter,$FullName);
								continue;
							}
							else
							{
								$ArrQuotaId[]=$QuotaId;
							}
							
						}
						$IndexQuotaId=array_search($StuAdmQuota,$ArrQuotaId);
						$StuAdmQuota=$ArrQuotaId[$IndexQuotaId];
					}

					if($dblct=="" and $DntInsert!="True")
					{
						$ErrorType[]="Empty_Do You Belongs To Any Minority";
						Display_Error($RowCounter,$FullName);
						continue;
					}

					if ($dblct == 'Y' || $dblct == 'y')
					{
						if($MinorityTypeId=="" and $DntInsert!="True")
						{
							$ErrorType[]="Empty_Minority_Type";
							Display_Error($RowCounter,$FullName);
							continue;
						}
						if ($MinorityTypeId != '') {
							if($StuMinority=="" and $DntInsert!="True")
							{
								$ErrorType[]="Empty_Minority";
								Display_Error($RowCounter,$FullName);
								continue;
							}
						}
						
					}
					else
					{
						$MinorityTypeId = ''; $StuMinority = '';
					}


					if($SpAbled=="" and $DntInsert!="True")
					{
						$ErrorType[]="Empty_Specially_abled";
						Display_Error($RowCounter,$FullName);
						continue;
					}

					if($SpAbled=='Y' || $SpAbled=='y')
					{
						if($StuPhyHand=="" and $DntInsert!="True")
						{
							$ErrorType[]="Empty_Specially_abled_Type";
							Display_Error($RowCounter,$FullName);
							continue;
						}
						
					}
					else
					{
						$StuPhyHand = '';
					}

					if($StuOrphan=="" and $DntInsert!="True")
					{
						$ErrorType[]="Empty_Are You Orphan";
						Display_Error($RowCounter,$FullName);
						continue;
					}

					if($StuOrphan=='Y' || $StuOrphan=='y')
					{
						if($StuOrphanType=="" and $DntInsert!="True")
						{
							$ErrorType[]="Empty_Orphan Type";
							Display_Error($RowCounter,$FullName);
							continue;
						}
						
					}
					else
					{
						$StuOrphanType = '';
					}

					unset($StuSocialRes);
					$StuSocialRes = '|';
					
					$ArrSocialResvId = ['48','49','50','51','52','53','54'];
					$i = 1;
					foreach ($ArrSocialResvId as $Rkey => $Rvalue)
					{
						if ($column[$Rvalue] != '' AND ($column[$Rvalue] == 'Y' || $column[$Rvalue] == 'y') )
						{
							$StuSocialRes .= $i.'|';
						}
						$i++;
					}

					if ($StuSocialRes == '|') {
						$StuSocialRes = '';
					}else{
						$StuSocialRes;
					}

					if($StuAcadEmId=="" and $DntInsert!="True")
					{
						$ErrorType[]="Empty_Exam_Code";
						Display_Error($RowCounter,$FullName);
						continue;
					}
					else
					{
						// Reusable array of exam master
						if (!in_array($StuAcadEmId, $ArrEmId) and $DntInsert!='True')
						{
							///for exam data//
							$SqlExm="SELECT EmCode,CfCoId,CfBrId from Exams where EmId='$StuAcadEmId' limit 1";
							$ResExm=fexecute($SqlExm);
							
							if (fnum_rows($ResExm) > 0)
							{
								$GetExm=farray_fetch($ResExm);
								extract($GetExm);
								$ArrCfCoId[]=$CfCoId;
								$ArrCfBrId[]=$CfBrId;
								$ArrEmCode[]=$EmCode;
								$ArrEmId[] = $StuAcadEmId;
							
								//for course data//
								$SqlCourse="SELECT CfFcId,CfLevelId from Courses where CfCoId='$CfCoId' limit 1";
								$ResCourse=fexecute($SqlCourse);
								$GetCourse=farray_fetch($ResCourse);
								extract($GetCourse);
								$ArrCfFcId[]=$CfFcId;
								$ArrCfLevelId[]=$CfLevelId;
							}
						}
						$MasterIndex=array_search($StuAcadEmId,$ArrEmId); 

						// To get the position of master
						$StuAcadFacId=$ArrCfFcId[$MasterIndex]; // To get faculty
						$StuAcadCoLvl=$ArrCfLevelId[$MasterIndex]; // To get course level
						$StuAcadCoId=$ArrCfCoId[$MasterIndex]; // To get course id
						$StuAcadBrId=$ArrCfBrId[$MasterIndex]; // To get branch id
						$StuAcadEmId=$ArrEmId[$MasterIndex]; // To get exam id
					}

					if($StuAcadEmId=="" and $DntInsert!="True")
					{
						$ErrorType[]="Invalid_Exam_Code";
						Display_Error($RowCounter,$FullName);
						continue;
					}

					if($StuAcadCgCode=="" and $DntInsert!="True")
					{
						$ErrorType[]="Empty_College_Id";
						Display_Error($RowCounter,$FullName);
						continue;
					}
					else
					{
						// Reusable array of college master
						if (!in_array($StuAcadCgCode, $ArrCgId) and $DntInsert!='True')
						{
							$Condition=" CfFcId like '%|$StuAcadFacId|%' and CgId='$StuAcadCgCode'";
							$GetCollegeId = get_val("SELECT CgId from Colleges where $Condition limit 1","CgId");
							$GetCoClg = get_val("SELECT CfCgId from cocolleges where CfCgId='$GetCollegeId' AND SnNo='$sel_session' and CfIntkLvl='2' and CfCoId='$StuAcadCoId' and CfBrId='$StuAcadBrId' and CfLevelId='$StuAcadCoLvl' limit 1","CfCgId");
							if (empty($GetCollegeId))
							{
								$ErrorType[]="Invalid_College_Id";
								Display_Error($RowCounter,$FullName);
								continue;
							}
							elseif(empty($GetCoClg))
							{
								$ErrorType[]="Course_Is_Not_Available_In_This_College";
								Display_Error($RowCounter,$FullName);
								continue;
							}
							else
							{
								$ArrCgId[]=$GetCollegeId;
							}
							
						}
						$IndexCg=array_search($StuAcadCgCode,$ArrCgId);
						$StuAcadCgId=$ArrCgId[$IndexCg];
					}
					
				 	if($StuAadhaarNo!='')
				    {
				        $AadhaarValid=aadhaar_validation($StuAadhaarNo);
				        if(!$AadhaarValid)
				        {
				            $ErrorType[]="Invalid_Aadhar_Number";
							Display_Error($RowCounter,$FullName);
							continue;
				        }
				    }
				    if($StuPanNo!='')
				    {
				        $PanNoValid=pan_card_validation($StuPanNo);
				        if($PanNoValid=="False")
				        {
				            $ErrorType[]="Invalid_PAN_Number";
							Display_Error($RowCounter,$FullName);
							continue;
				        }
				    }

				    if($StuPassPort!='')
				    {
				        if (preg_match('/[\'^£$%&*()}{@#~?><>!,|=_+¬-]/', $StuVisa))
				        {
				            $ErrorType[]="Invalid_Passport_Number";
							Display_Error($RowCounter,$FullName);
							continue;
				        }
				    }

				    // If Nationality And Home Country is not matched Then Student is Foreigner
				    if ($StuNationality != $HomeCountry)
					{
					    if($StuVisa=="" and $DntInsert!="True")
						{
							$ErrorType[]="Empty_Visa_Number";
							Display_Error($RowCounter,$FullName);
							continue;
						}
						else
						{
							if (preg_match('/[\'^£$%&*()}{@#~?><>!,|=_+¬-]/', $StuVisa))
					        {
					            $ErrorType[]="Invalid_Visa_Number";
								Display_Error($RowCounter,$FullName);
								continue;
					        }
						}
					}

					if($StuOrgDonate == 'Y' || $StuOrgDonate == 'y')
					{
						$StuOrgDonate = 1;
					}
					else
					{
						$StuOrgDonate = 0;
					}

					if($StuHostelAccod == 'Y' || $StuHostelAccod == 'y')
					{
						$StuHostelAccod = 1;
					}
					else
					{
						$StuHostelAccod = 0;
					}

					if (PARAM_CONFIG_MODE == 'SUK')
					{
						if($StuBankAcntNo=="" and $DntInsert!="True")
						{
							$ErrorType[]="Empty_Bank_Account_Number";
							Display_Error($RowCounter,$FullName);
							continue;
						}
						if($StuBankIfsc=="" and $DntInsert!="True")
						{
							$ErrorType[]="Empty_IFSC Code";
							Display_Error($RowCounter,$FullName);
							continue;
						}
						if($StuBankAcntType=="" and $DntInsert!="True")
						{
							$ErrorType[]="Empty_Account_Type";
							Display_Error($RowCounter,$FullName);
							continue;
						}
						else
						{
							if($StuBankAcntType=="S" || $StuBankAcntType=="s")
							{
								$StuBankAcntType = 'SB';
							}
							elseif($StuBankAcntType=="C" || $StuBankAcntType=="c")
							{
								$StuBankAcntType = 'CA';
							}
							else
							{
								$ErrorType[]="Invalid_Account_Type";
								Display_Error($RowCounter,$FullName);
								continue;
							}

						}


						if($StuBankName=="" and $DntInsert!="True")
						{
							$ErrorType[]="Empty_Bank_Name";
							Display_Error($RowCounter,$FullName);
							continue;
						}
						if($StuBankBrName=="" and $DntInsert!="True")
						{
							$ErrorType[]="Empty_Branch_Name";
							Display_Error($RowCounter,$FullName);
							continue;
						}
						if($StuBankAcntHoldName=="" and $DntInsert!="True")
						{
							$ErrorType[]="Empty_Account_Holder_Name";
							Display_Error($RowCounter,$FullName);
							continue;
						}
					}
					if($DntInsert!="True")
					{
						$StuUniqId=guid();
						$FirstWrkFlwPid=get_val("select WrkFlwPId from CtWrkFlwProcess where WrkFlwId='2' and WrkFlwOrder='1' limit 1","WrkFlwPId");
						
						$SqlPersonalDetails="INSERT INTO `TabStuPersonal` (`StuSnNo`, `StuUniqId` $T_PRN ,`StuRgNo`, `StuAdmMode`, `StuWrkFlwMode`, `StuTitleEng`, `StuTitleMar`, `StuFirstNameEng`, `StuFirstNameMar`, `StuMidNameEng`, `StuMidNameMar`, `StuLastNameEng`, `StuLastNameMar`, `StuMothNameEng`, `StuMothNameMar`, `StuFullNameEng`, `StuFullNameMar`, `StuGender`, `StuBirthDate`, `StuBirthPlace`, `StuMaritalStat`, `StuBloodGroup`, `StuMotherTongue`, `StuReligion`, `StuStat`, `EntryRemark`, `EntryStat`, `EntryBy`, `EntryTime`) VALUES ('$sel_session', '$StuUniqId' $V_PRN , '$StuRgNo', '1', '2', '$StuTitleEng', '$StuTitleMar', '$StuFirstNameEng', '$StuFirstNameMar', '$StuMidNameEng', '$StuMidNameMar', '$StuLastNameEng', '$StuLastNameMar', '$StuMothNameEng', '$StuMothNameMar', '$StuFullNameEng', '$StuFullNameMar', '$StuGender', '$dob', '$StuBirthPlace', '$StuMaritialStatId', '$StuBloodGroupId', '$StuMotherTongue', '$StuReligion', '1', '$EntryRemark', '$FirstWrkFlwPid', '$login_id', '$CurrentTime')";
						$ResPersonalDetails=fexecute($SqlPersonalDetails);
						$StuId=get_val("select StuId from TabStuPersonal where StuUniqId='$StuUniqId' limit 1","StuId");
						//address details//
						if($StuSameAddr=='1')
						{
							$SqlAddressDetails="INSERT INTO `TabStuAddress`(`StuUniqId`, `StuRgNo`,`StuId`, `StuMobNo`, `StuLandNo`, `StuEmailId`, `StuNationality`, `StuDomicile`, `StuRegion`, `StuAddrC`, `StuCountryC`, `StuStateC`, `StuDistrictC`, `StuTehsilC`, `StuCityC`, `StuPinC`, `StuSameAddr`, `StuAddrP`, `StuCountryP`, `StuStateP`, `StuDistrictP`, `StuTehsilP`, `StuCityP`, `StuPinP`, `StuStat`, `EntryRemark`, `EntryStat`, `EntryBy`, `EntryTime`) VALUES ('$StuUniqId', '$StuRgNo','$StuId', '$StuMobNo', '$StuLandNo', '$StuEmailId', '$StuNationality', '$StuDomicile', '$StuRegionId', '$StuAddrC', '$StuCountryC', '$StuStateC', '$StuDistrictC', '$StuTehsilC', '$StuCityC', '$StuPinC', '$StuSameAddr', '$StuAddrC', '$StuCountryC', '$StuStateC', '$StuDistrictC', '$StuTehsilC', '$StuCityC', '$StuPinC', '1', '$EntryRemark', 'E', '$login_id', '$CurrentTime')";
						}
						elseif($StuSameAddr!='1')
						{
							$SqlAddressDetails="INSERT INTO `TabStuAddress`(`StuId`,`StuUniqId`, `StuRgNo`, `StuMobNo`, `StuLandNo`, `StuEmailId`, `StuNationality`, `StuDomicile`, `StuRegion`, `StuAddrC`, `StuCountryC`, `StuStateC`, `StuDistrictC`, `StuTehsilC`, `StuCityC`, `StuPinC`, `StuSameAddr`, `StuAddrP`, `StuCountryP`, `StuStateP`, `StuDistrictP`, `StuTehsilP`, `StuCityP`, `StuPinP`, `StuStat`, `EntryRemark`, `EntryStat`, `EntryBy`, `EntryTime`) VALUES ('$StuId','$StuUniqId', '$StuRgNo', '$StuMobNo', '$StuLandNo', '$StuEmailId', '$StuNationality', '$StuDomicile', '$StuRegionId', '$StuAddrC', '$StuCountryC', '$StuStateC', '$StuDistrictC', '$StuTehsilC', '$StuCityC', '$StuPinC', '$StuSameAddr', '$StuAddrP', '$StuCountryP', '$StuStateP', '$StuDistrictP', '$StuTehsilP', '$StuCityP', '$StuPinP', '1', '$EntryRemark', 'E', '$login_id', '$CurrentTime')";
						}
						$ResAddressDetails=fexecute($SqlAddressDetails);
						
						//academic details//
						$SqlAcademicDetails="INSERT INTO `TabStuAcademic`(`StuId`,`StuUniqId` $T_PRN , `StuRgNo`, `StuAdmType`, `StuAcadFacId`, `StuAcadCoLvl`, `StuAcadCoId`, `StuAcadBrId`, `StuAcadEmId`, `StuAcadCgId`, `StuStat`, `EntryRemark`, `EntryStat`, `EntryBy`, `EntryTime`) VALUES ('$StuId','$StuUniqId' $V_PRN ,'$StuRgNo', '$StuAdmType', '$StuAcadFacId', '$StuAcadCoLvl', '$StuAcadCoId', '$StuAcadBrId', '$StuAcadEmId', '$StuAcadCgId', '1', '', 'E', '$login_id', '$CurrentTime')";
						$ResAcademicDetails=fexecute($SqlAcademicDetails);
						
						//reservation details//
						$SqlReservationDetails="INSERT INTO `TabStuReservation`(`StuId`,`StuUniqId`, `StuRgNo`, `StuConstiCate`, `StuConstiSubCate`, `StuCasteCert`, `StuCasteValCert`, `StuNonCrmCert`, `StuNonCrmValDt`, `StuAdmQuota`, `StuMinority`, `StuPhyHand`, `StuOrphan`, `StuSocialRes`, `StuStat`, `EntryRemark`, `EntryStat`, `EntryBy`, `EntryTime`) VALUES ('$StuId','$StuUniqId', '$StuRgNo', '$StuConstiCate', '$StuConstiSubCate', '$StuCasteCert', '$StuCasteValCert', '$StuNonCrmCert', '$StuNonCrmValDt', '$StuAdmQuota', '$StuMinority', '$StuPhyHand', '$StuOrphan', '$StuSocialRes', '1', '$EntryRemark', 'E', '$login_id', '$CurrentTime')";
						$ResReservationDetails=fexecute($SqlReservationDetails);

						// Additional Details
						$SqlAdditionalDetails = "INSERT INTO `TabStuExtraInfo`(`StuUniqId`, `StuId`, `StuRgNo`, `StuOrgDonate`, `StuVoteId`, `StuAadhaarNo`, `StuPanNo`, `StuPassPort`, `StuFromDate`, `StuToDate`, 
						`StuHostelAccod`, `StuStat`, `EntryRemark`, `EntryStat`, `EntryBy`, `EntryTime`, `StuDriLiceNo`, `StuFmlyInc`, `StuVisa`, `StuVisaFromDate`, `StuVisaToDate`, `PassIssueCountry`) VALUES ('$StuUniqId','$StuId','$StuRgNo','$StuOrgDonate','$StuVoteId', '$StuAadhaarNo', '$StuPanNo', '$StuPassPort', '$StuFromDate', '$StuToDate','$StuHostelAccod', '1', '$EntryRemark', 'E', '$login_id', '$CurrentTime', '$StuDriLiceNo', '$StuFmlyInc', '$StuVisa', '$StuVisaFromDate', '$StuVisaToDate', '$PassIssueCountry')";
						$ResAdditionalDetails=fexecute($SqlAdditionalDetails);

						if (PARAM_CONFIG_MODE == 'SUK') {

							// Bank Detail
							$SqlBankDetails = "INSERT INTO `TabStuBank`(`StuUniqId`, `StuId`, `StuRgNo`, `StuBankAcntNo`, `StuBankIfsc`, `StuBankAcntType`, `StuBankName`, `StuBankAddr`, `StuBankBrName`, `StuBankMIcr`, `StuBankPanNo`, `StuBankAcntHoldName`, `StuBankPassBookFile`, `StuBankCheqBookFile`, `StuStat`, `EntryRemark`, `EntryStat`, `EntryBy`, `EntryTime`) VALUES ('$StuUniqId', '$StuId', '$StuRgNo', '$StuBankAcntNo', '$StuBankIfsc', '$StuBankAcntType', '$StuBankName', '$StuBankAddr', '$StuBankBrNam', '$StuBankMIcr', '$StuBankPanNo', '$StuBankAcntHoldName', '$StuBankPassBookFile', '$StuBankCheqBookFile', '1', '$EntryRemark', 'E', '$login_id', '$CurrentTime')";
							$ResBankDetails=fexecute($SqlBankDetails);

							// Insurance Detail

							$SqlInsuranceDetails = "INSERT INTO `TabStuGuardInfo`(`StuGuardId`, `StuUniqId`, `StuId`, `StuRgNo`, `StuGuardRelation`, `StuGuardName`, `StuGuardMob`, `StuGuardEmail`, `StuGuardOccupation`, `StuGuardIncmAnnual`, `StuGuardIncmSource`, `StuGuardAddress`, `StuGuardStat`, `StuNomineeName`, `StuNomineeDOB`, `StuNomineeRelation`, `StuNomineeStat`, `EntryRemark`, `EntryStat`, `EntryBy`, `EntryTime`) VALUES ('$StuUniqId', '$StuId', '$StuRgNo', '$StuGuardRelation', '$StuGuardName', '$StuGuardMob', '$StuGuardEmail', '$StuGuardOccupation', '$StuGuardIncmAnnual', '$StuGuardIncmSource', '$StuGuardAddress', '$StuGuardStat', '$StuNomineeName', '$StuNomineeDOB', '$StuNomineeRelation', '$StuNomineeStat', '$EntryRemark', 'E', '$login_id', '$CurrentTime')";
							$ResInsuranceDetails=fexecute($SqlInsuranceDetails);


						}
						
						$Insert++;
					} // if DntInsert end 

				}
            	$counter = $counter + 1;
            }

            $DistinctErrorTypes=array_unique($ErrorType);
			foreach($DistinctErrorTypes as $SingleDistErrorType)
			{
				echo "<br><font color='red' style='margin-left:20px;'>Error --> ".$SingleDistErrorType."</font>";
				foreach($ErrorType as $Index1 => $SingleErrorType)
				{
					if($SingleDistErrorType==$SingleErrorType)
					{
						echo "<br><font color='green' style='margin-left:40px;'>Error Row --> ".$ErrorIdss[$Index1]."  -->  ".$StuFullName[$Index1]."</font>";

						?><script type="text/javascript">$('#StudentData').val('');</script><?
					}
				}
			}

			if($Insert!='')
			{
				?><script type="text/javascript">$('#StudentData').val('');</script><?

				echo "<br><font color='blue' style='margin-left:40px;'>".$Insert." Records Inserted Successfully</font>";
			}

		} // if excel file end
		else
		{
			?><script type="text/javascript">$('#StudentData').val('');</script><?
			 new_alert('fa fa-warning', 'Warning', "Please Upload Excel File Only...!", 'Red', 'close','','','','');
		    exit();
		}
	}
	else
	{
  		?>
  		<script type="text/javascript">$('#StudentData').val('');</script><?
  	    new_alert('fa fa-warning', 'Warning', "Please Upload File...!", 'Red', 'close','','','','');
  	    exit();
  	}
	



}
?>