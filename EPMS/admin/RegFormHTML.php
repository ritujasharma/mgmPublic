<?
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
$StuUniqId=base64_decode($_REQUEST['A']);
$ReqStuId=base64_decode($_REQUEST['DD']);
$img_photo="height:120px; width:100px;";
$img_sign="height: 50px;width: auto;max-width: 100%;";
//for sign and photo///
$sqlProfSign="SELECT * from TabStuProfSign where StuUniqId='$StuUniqId' and StuStat='1' and StuId='$ReqStuId' limit 1";
$RessqlProfSign=fexecute($sqlProfSign);
while($data=farray_fetch($RessqlProfSign))
{
	extract($data);
}
//for personal details//
$sqlStuPersonal="SELECT `StuWrkFlwMode` ,`StuFirstNameEng`, `StuFirstNameMar`, `StuMidNameEng`, `StuMidNameMar`, `StuLastNameEng`, `StuLastNameMar`, `StuMothNameEng`, `StuMothNameMar`, `StuFullNameEng`, `StuFullNameMar`, `StuGender`, `StuBirthDate`, `StuBirthPlace`, `StuMaritalStat`, `StuBloodGroup`, `StuMotherTongue`, `StuReligion`,`StuAge`, `StuAppNo` from TabStuPersonal where StuUniqId='$StuUniqId' and StuStat='1' and StuId='$ReqStuId' limit 1";
$RessqlStuPersonal=fexecute($sqlStuPersonal);
while($data=farray_fetch($RessqlStuPersonal))
{
	extract($data);
}
$date=date("d-m-Y", strtotime($StuBirthDate));
$StuProfFile=get_val("SELECT StuProfFile from TabStuProfSign where StuUniqId='$StuUniqId' and StuId='$ReqStuId' limit 1","StuProfFile");
$StuSignFile=get_val("SELECT StuSignFile from TabStuProfSign where StuUniqId='$StuUniqId' and StuId='$ReqStuId' limit 1","StuSignFile");
$StuGender=get_val("SELECT CdDesc from  codes where CdCode='$StuGender' and CdType='SX' limit 1","CdDesc");
$StuMaritalStat=get_val("SELECT CdDesc from  codes where CdSeq='$StuMaritalStat' and CdType='RL' limit 1","CdDesc");
$StuBloodGroup=get_val("SELECT CdDesc from  codes where CdSeq='$StuBloodGroup' and CdType='BLD_GRP' limit 1","CdDesc");
$StuMotherTongue=get_val("SELECT LangName from  LanguageMaster where LangId='$StuMotherTongue' limit 1","LangName");
$StuReligion=get_val("SELECT ReligionName from  ReligionMaster where ReligionId='$StuReligion' limit 1","ReligionName");
$photo="../uploads/".$StuUniqId."/".$StuProfFile;//die();
$sign="../uploads/".$StuUniqId."/".$StuSignFile;//die();

//contact details//W
$sqlStuAddress="SELECT `StuAddrId`, `StuUniqId`, `StuRgNo`, `StuMobNo`, `StuLandNo`, `StuEmailId`, `StuNationality`, `StuDomicile`, `StuRegion`, `StuAddrC`, `StuCountryC`, `StuStateC`, `StuDistrictC`, `StuTehsilC`, `StuCityC`, `StuPinC`, `StuSameAddr`, `StuAddrP`, `StuCountryP`, `StuStateP`, `StuDistrictP`, `StuTehsilP`, `StuCityP`, `StuPinP` from  TabStuAddress where StuUniqId='$StuUniqId' and StuStat='1' and StuId='$ReqStuId' limit 1";
$ResStuAddress=fexecute($sqlStuAddress);
while($data=farray_fetch($ResStuAddress))
{
	extract($data);
}
$StuCountryC=get_val("SELECT CountryName from  CtCountryMaster where CountryId='$StuCountryC' limit 1","CountryName");
$StuCountryP=get_val("SELECT CountryName from  CtCountryMaster where CountryId='$StuCountryP' limit 1","CountryName");
$StuNationality=get_val("SELECT CountryName from  CtCountryMaster where CountryId='$StuNationality' limit 1","CountryName");
$StuRegion=get_val("SELECT CdDesc from  codes where CdSeq='$StuRegion'  and CdType='REGN' limit 1","CdDesc");
if($StuDomicile=='4')
{
	$StuDomicile=get_val("SELECT CdDesc from  codes where CdSeq='$StuDomicile'  and CdType='FC' limit 1","CdDesc");
}
elseif($StuDomicile!='4')
{
	$StuDomicile=get_val("SELECT CdDesc from  codes where CdSeq='$StuDomicile'  and CdType='DO' limit 1","CdDesc");
}

$StuDistrictC=get_val("SELECT DsName from  Districts where CfDsId='$StuDistrictC' limit 1","DsName");
$StuDistrictP=get_val("SELECT DsName from  Districts where CfDsId='$StuDistrictP' limit 1","DsName");
$StuTehsilC=get_val("SELECT TnName from  Towns where CfTnId='$StuTehsilC' limit 1","TnName");
$StuTehsilP=get_val("SELECT TnName from  Towns where CfTnId='$StuTehsilP' limit 1","TnName");
$StuStateC=get_val("SELECT StateName from  CtState where StateId='$StuStateC' limit 1","StateName");
$StuStateP=get_val("SELECT StateName from  CtState where StateId='$StuStateP' limit 1","StateName");

//for Academic Details//
$sqlStuAcademic="SELECT `StuUniqId`, `StuRgNo`, `StuAdmType`, `StuAcadFacId`, `StuAcadCoLvl`, `StuAcadCoId`, `StuAcadBrId`, `StuAcadEmId`, `StuAcadCgId` from  TabStuAcademic where StuUniqId='$StuUniqId' and StuStat='1' and StuId='$ReqStuId' limit 1";
$ResStuAcademic=fexecute($sqlStuAcademic);
while($data=farray_fetch($ResStuAcademic))
{
	extract($data);
}
$StuAdmType=get_val("SELECT CdDesc from  codes where CdSeq='$StuAdmType'  and CdType='DAdmTyp' limit 1","CdDesc");
$StuAcadFacId=get_val("SELECT FcDesc from Faculty where CfFacId='$StuAcadFacId' limit 1","FcDesc");
$StuAcadCoLvl=get_val("SELECT LevelName from CtCourseLevel where LevelId='$StuAcadCoLvl' limit 1","LevelName");
$StuAcadCoId=get_val("SELECT CoName from Courses where CfCoId='$StuAcadCoId' limit 1","CoName");
$StuAcadBrId=get_val("SELECT branch_name from branch where CfBrId='$StuAcadBrId' limit 1","branch_name");
$StuAcadEmId=get_val("SELECT EmName from Exams where EmId='$StuAcadEmId' limit 1","EmName");
$StuAcadCgId=get_val("SELECT CgName from Colleges where CgId='$StuAcadCgId' limit 1","CgName");

//for Reservation Details//
//$sqlReservation="SELECT `StuResId`, `StuUniqId`, `StuRgNo`, `StuConstiCate`, `StuConstiSubCate`, `StuAdmCate`, `StuAdmQuota`, `StuCasteCert`, `StuCasteValCert`, `StuNonCrmCert`, `StuNonCrmValDt`, `StuMinority`, `StuPhyHand`, `StuOrphan`, `StuSocialRes`from TabStuReservation where StuUniqId='$StuUniqId' and StuStat='1' limit 1";

$sqlReservation="SELECT `StuResId`, `StuUniqId`, `StuRgNo`, `StuConstiCate`, `StuConstiSubCate`, `StuCaste`, `StuSubCaste`, `StuAdmCate`, `StuAdmQuota`, `StuCasteCert`, `StuCasteValCert`, `StuNonCrmCert`, `StuNonCrmValDt`, `StuMinority`, `StuPhyHand`, `StuOrphan`, `StuSocialRes`, `StuOrphanType` FROM `TabStuReservation` where StuUniqId='$StuUniqId' and StuStat='1' and StuId='$ReqStuId' limit 1";
$ResReservation=fexecute($sqlReservation);
while($data=farray_fetch($ResReservation))
{
	extract($data);
	// print_r($data);
}
$StuCaste=get_val("SELECT CasteName from CasteMaster where CasteId='$StuCaste' limit 1","CasteName");
$StuConstiCate=get_val("SELECT CatName from CtCatMaster where CatId='$StuConstiCate' limit 1","CatName");
$StuAdmQuota=get_val("SELECT QuotaDscName from CtAdmsnQuota where QuotaId='$StuAdmQuota' limit 1","QuotaDscName");
$StuMinority=get_val("SELECT MinorityName from  MinorityMaster where MinorityId='$StuMinority' limit 1","MinorityName");
if ($StuSocialRes=='' || $StuSocialRes== '||')
{
	$ArrSocialRes[]='Not Applicable';
}
else
{
	$StuSocial=array_filter(explode('|', $StuSocialRes));
	foreach ($StuSocial as $key => $value)
	{
		$ArrSocialRes[]=get_val("SELECT SocialResvName from SocialResvMaster where SocialResvId='$value' limit 1","SocialResvName");
	}
}


//for addtional details
$sqlExtraInfo="SELECT `StuExtraId`, `StuUniqId`, `StuRgNo`, `StuOrgDonate`, `StuVoteId`, `StuAadhaarNo`, `StuPanNo`, `StuPassPort`, `StuFromDate`, `StuToDate`, `StuPrevUnivType`, `StuOrphan`, `StuHostelAccod`, `StuDriLiceNo`, `StuFmlyInc` FROM `TabStuExtraInfo` where StuUniqId='$StuUniqId' and StuStat='1' and StuId='$ReqStuId' limit 1 ";
$ResExtraInfo=fexecute($sqlExtraInfo);
while($data=farray_fetch($ResExtraInfo))
{
	extract($data);
}

// $StuFromDate=date("d-m-Y", strtotime($StuFromDate));
// $StuToDate=date("d-m-Y", strtotime($StuToDate));
if ($StuFromDate != '') {
	$expFromDate = explode("-", $StuFromDate);
	$StuFromDate = $expFromDate[2].'-'.$expFromDate[1].'-'.$expFromDate[0];
}

if ($StuToDate != '') {
	$expToDate = explode("-", $StuToDate);
	$StuToDate = $expToDate[2].'-'.$expToDate[1].'-'.$expToDate[0];
}


?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<style type="text/css">
	
    #StudEduDetailsTbl thead th {
		 font-size:14px;
        padding:8px 3px !important;
		border: 1px solid #000;
		text-align: center;
    }
    #StudEduDetailsTbl tbody td {
		font-size:12px;
        padding:8px 3px !important;
		text-align: center;

	}
	table th {
        text-align:left;
		padding-left:1%;
		padding-top:8px;
		padding-bottom:8px;
		border: 1px solid #000;
		font-size: 14px;
    }
    table td {
		text-align:left;
		padding-left:1%;
		padding-right: 1%;
		padding-top: 8px;
		padding-bottom: 8px;
		border: 1px solid #000;
		font-size: 14px;
    }
    .UniversityName{
    	text-align: center;
    	vertical-align: middle;
    	font-weight: bolder;
    	font-size: 15px;
    }
    a{
    	text-decoration: none !important;
    	font-size: 15px;
    	font-weight:bolder;
    	padding-left: 2%;
    }
    a:visited, a:hover, a:focus, a:focus-within, a:active{
    	color: #337ab7 !important;
    }
</style>
  <!-- <meta name="viewport" content="width=device-width, initial-scale=1.0"> -->
<link rel="stylesheet" type="text/css" href="../css/bootstrap.min.css">
</head>
<body>
<div class="container-fluid">	
	<div class="col-md-12" id="printdata">
		<!--Logo Univ Name-->
		<br>
		<table width="100%"  style="border-collapse: collapse;">
			<tbody>
			<tr>
				<td width="10%;" style="border-bottom: 0px;">
					<center><img src="<?=UNIVERSITY_LOGO;?>" style="width: 60px;height: 60px;"/></center>
				</td>
				<td class="UniversityName" colspan="3" style="border-bottom: 0px;"><?=UNIVERSITY_NAME_HALLTICKET;?></td>
				<td style="border-bottom: 0px;text-align:center;">
					<b>Application ID (अर्ज क्रमांक) : </b>
					<br>
					<?=$StuAppNo;?>
				</td>
			</tr>
			</tbody>
		</table>
		<!--Logo Univ Name-->
		
			<!--personal details-->
		<table width="100%"  style="border-collapse: collapse;">	
			<tbody>
			<tr>
				<td colspan="2"><b>Program (अभ्यासक्रम) : <? echo $StuAcadCoId; ?></b></td>
				<td colspan="2">
					<b>RG No / PRN No : </b>
						<?
							if($StuRgNo==''){
								//$StuRgNo="-";
							}elseif($StuRgNo!=''){
								$StuRgNo=$StuRgNo;
							}
							echo $StuRgNo; 
						?>
				</td>
				<td><b>CASE (प्रकरण) : <br> ENROLLMENT</b></td>
			</tr>

			<tr>
				<td colspan="4"><b>Application Date (अर्जाची तारीख) : </b></td>
				
				<td rowspan="7" width="15%"> 
					<center>
					<img src="<?=$photo;?>" style="<? echo $img_photo?>"> <br>
					<img src="<?=$sign;?>" style="<? echo $img_sign?>">
					</center>
				</td>
			</tr>
			<tr>
				<th colspan="3"><b>1.Personal Information (वैयक्तिक माहिती) : </b></th>
			</tr>
			<tr>
				<td></td>
				<td><b>Last Name (आडनाव) : </b></td>
				<td><b>First Name (स्वतःचे नाव) : </b></td>
				<td><b>Father’s/ Husband’s Name (वडिलांचे/ पतीचे नाव) : </b></td>
			</tr>
			<tr>
				<td><b>Candidate's Name (विद्यार्थ्याचे नाव) : </b></td>
				<td>
					<? echo strtoupper($StuLastNameEng);?> ( <? echo $StuLastNameMar;?> )
				</td>
				<td style="font-family: mangal;">
					<? echo strtoupper($StuFirstNameEng);?> ( <? echo $StuFirstNameMar; ?> )
				</td>
				<td style="font-family: mangal;">
					<? echo strtoupper($StuMidNameEng);?> ( <? echo $StuMidNameMar;?> )
				</td>
			</tr>
		
			<tr>
				<td><b>Mother’s Name (आईचे नाव) : </b></td>
				<td><? echo strtoupper($StuMothNameEng)?> ( <? echo $StuMothNameMar;?> )</td>
				<td><b>Previous Name (पूर्वीचे नाव) : </b></td>
				<td>Previous Name (पूर्वीचे नाव):</td>
			</tr>


			<tr>
				<th colspan="1">Full Name : </th>
				<td colspan="2"> 
					<? echo strtoupper($StuLastNameEng).' '.strtoupper($StuFirstNameEng).' '.strtoupper($StuMidNameEng);?>
				</td>
				<td style="font-family: mangal;">
					<? echo $StuLastNameMar.' '.$StuFirstNameMar.' '.$StuMidNameMar;?>
				</td>
			</tr>
			<tr>
				<td><b>Marital Status (वैवाहिक स्थिती) : </b></td>
				<td><? echo $StuMaritalStat; ?></td>
				<td><b>Mother Tongue (मातृभाषा) : </b></td>
				<td><? echo $StuMotherTongue; ?></td>
			</tr>
			<tr>
                <td><b>Place of Birth (जन्माचे ठिकाण) : </b><? echo $StuBirthPlace; ?></td>
                <td><b>Gender (लिंग) : </b><? echo $StuGender; ?></td>
                <td colspan="2"><b>Date of Birth (जन्म तारीख) : <? echo $date;?> </b></td>
                <td><b>Age : </b><? echo $StuAge; ?></td>
            </tr>

            <tr>
                <td style="border-bottom: 0px;" >
                	<b>Blood Group (रक्तगट) : <? echo $StuBloodGroup; ?></b></td>
                <td  style="border-bottom: 0px;" colspan="2"><b>Religion (धर्म) : 
                	</b> <? echo $StuReligion; ?></td>
                <td style="border-bottom: 0px;" colspan="2"><b>Country of Citizenship : </b>
                	<? echo $StuCountryC; ?>
                </td>
            </tr>
			</tbody>
			</table>
			<!-- Address -->
			<table width="100%"  style="border-collapse: collapse;">
                <tbody>
                	<tr>
                        <td colspan="3">
                            <b>Address for Correspondance (संपर्कासाठी पत्ता) : </b>
                            	<? echo $StuAddrC; ?>
                        </td>
                	</tr>
                    <tr>
                        <td style="width: 20%;">
                            <b>State (राज्य) : </b><? echo $StuStateC; ?>
                        </td>
                        <td>
                            <b>District (जिल्हा) : </b><? echo $StuDistrictC; ?>
                        </td>
                        <td>
                            <b>Tahsil (तालुका) : </b><? echo $StuTehsilC; ?>
                        </td>
                    </tr>
                    <tr>
                        <td style="width: 40%">
                            <b>City/Town/ Village (शहर/ गाव/ खेडे) : </b><? echo $StuCityC; ?>
                        </td>
                        <td>
                            <b>Location Area (स्थानाचे क्षेत्र) : </b>
                        </td>
                        <td >
                            <b>Pin Code (पिन कोड) : </b><? echo $StuPinC; ?>
                        </td>
                    </tr>
                           <tr>
                        <td colspan="3">
                            <b>Permanent Address (कायमचा पत्ता) : </b> <? echo $StuAddrP; ?>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <b>State (राज्य) : </b><? echo $StuStateP; ?>
                        </td>
                        <td>
                            <b>District (जिल्हा) : </b><? echo $StuDistrictP; ?>
                        </td>
                        <td>
                            <b>Tahsil (तालुका) : </b><? echo $StuTehsilP; ?>
                        </td>
                	</tr>

                    <tr>
                    	
                        <td  style="border-bottom: 0px">
                            <b>City/Town/ Village (शहर/ गाव/ खेडे) : </b><? echo $StuCityP; ?>
                        </td>
                        <td  style="border-bottom: 0px">
                            <b>Location Area (स्थानाचे क्षेत्र) : </b>
                        </td>
                          <td  style="border-bottom: 0px">
                            <b>Pin Code (पिन कोड) : </b><? echo $StuPinP; ?>
                        </td>
                    </tr>
                </tbody>
            </table>

			<!-- Address -->

			<!-- Contact -->
			<table width="100%"  style="border-collapse: collapse;">
	            <tbody>
	            	<tr>
	                    <td colspan="2">
	                        <b>Contact details (संपर्काचे तपशील)</b>
	                    </td>
	                </tr>
	                <tr>
	                    
	                    <td>
	                        <b>Mobile Number (भ्रमणध्वनी) : </b><? echo $StuMobNo; ?>
	                    </td>
	                    <td>
	                        <b>E-mail ID (इमेल आयडी) : </b><? echo $StuEmailId;?>
	                    </td>
	                </tr>
	                <tr>                   
	                    <td>
	                        <b>Alternate Mobile Number (वैकल्पिक भ्रमणध्वनी) : </b>
	                    </td>
	                    <td style="border-bottom: 0px">
	                        <b>Alternate E-mail ID (वैकल्पिक इमेल आयडी) : </b>
	                    </td>
	                </tr>
	             
					
					<tr>
						<td><b>Nationality : </b><? echo $StuNationality; ?></td>
						<td><b>Domicile : </b><? echo $StuDomicile; ?></td>
					</tr>
					<tr>
						<td style="border-bottom: 0px"><b>Region : </b><? echo $StuRegion; ?>
					</tr>
            	</tbody>
        	</table>
			<!-- Contact -->

			<!-- Reservation Info -->
			<table width="100%"  style="border-collapse: collapse;">
                <tbody>
                	<tr>
	                    <td colspan="3">
	                        <b>Legal Reservation Information (कायदेशीर आरक्षण माहिती)</b>
	                    </td>
                	</tr>
	                <tr>
	                    <td>
	                        <b>Category Type (जातीचा प्रकार) : </b>
	                    </td>
	                    <td>
	                        <b>Category (जातीचा प्रवर्ग) : </b><? echo $StuConstiCate; ?>
	                    </td>
	                    <td><b>Constitutional Category : </b><? echo $StuConstiCate; ?></td>
	                </tr>
	                
					<tr>
						<td><b>Caste : </b><? echo $StuCaste;?></td>
						<td><b>Caste Certificate : </b>
						
						<? 
							if($StuCasteCert=='1')
							{
								echo $StuCasteCert='Yes';
							}
							else
							{
								echo $StuCasteCert='No';
							}
						 ?>
						</td>
						<td><b>Caste Validity Certificate : </b>
							<? 
								if($StuCasteValCert=='1')
								{
									echo $StuCasteValCert='Yes';
								}
								else
								{
									echo $StuCasteValCert='No';
								}
							?>
						</td>
					</tr>
					<tr>
						<td><b>Non-creamy Layer Cartificate : </b>
							<?
								if($StuNonCrmCert=='1')
								{
									echo $StuNonCrmCert='Yes';
								}
								else
								{
									echo $StuNonCrmCert='No';
								}
							?>
						</td>
						<td><b>Non-creamy Layer Validity Date : </b>
							<?
								if($StuNonCrmValDt=='1')
								{
									echo $StuNonCrmValDt='Yes';
								}
								else
								{
									echo $StuNonCrmValDt='No';
								}
							?>
						</td>

						<td><b>Social Reservations : </b>
							<? 
								$ArrLength=sizeof($ArrSocialRes);
								if ($ArrLength == 0)
								{
									echo $ArrSocialRes[0];
								}
								else
								{
									foreach ($ArrSocialRes as $key => $value) 
									{
										$Comma='';
										if($key<$ArrLength-1)
										{
											$Comma=', ';
										}
										echo $value.$Comma;
									} 
								}
							
							?>
						</td>
					</tr>
					<tr>
						<td><b>Admission Quota : </b><? echo $StuAdmQuota; ?></td>
						<td><b>Minority : </b><? echo $StuMinority; ?></td>
						<td><b>Is Specially Abled? (दिव्यांग) : </b>
							<? 
								if($StuPhyHand=='-11' || $StuPhyHand=='0')
								{
									echo $StuPhyHand='NA';
								}
								else
								{
									echo $StuPhyHand=get_val("SELECT PhyHandName from  PhyHandMaster where PhyHandId='$StuPhyHand' limit 1","PhyHandName");
								}
							?>
						</td>
					</tr>
					
					<tr>
						<td style="border-bottom: 0px;"><b>Are You Orphan : </b>
							<? 
								if($StuOrphan=='13')
								{
									echo $StuOrphan='Yes';
								}
								else
								{
									echo $StuOrphan='No';
								}
							?>
						</td>
						<td colspan="2" style="border-bottom: 0px;"><b>Orphan Type : </b>
							<? 
								if($StuOrphan=='13')
								{
									echo $StuOrphan='Yes';
								}
								else
								{
									echo $StuOrphan='No';
								}
							?>
						</td>
					</tr>
            </tbody>
        </table>

			<!-- Reservation Info -->
		
		<!--Additonal Details-->
		<table width="100%"  style="border-collapse: collapse;">	
			<tr>
				<th colspan="2" align="left" style="font-size:15px;">Additional Info (सामाजिक माहिती)</th>
			</tr>
			<tr>
				<td><b>Voter Id : </b><? echo $StuVoteId;?></td>
				<td><b>Aadhaar Number : </b><? echo $StuAadhaarNo; ?></td>
			</tr>
			<tr>
				<td><b>PAN Number : </b> <? echo $StuPanNo;?></td>
				<td><b>Passport Number : </b> <? echo $StuPassPort; ?></td>
			</tr>
					<tr>
				<td><b>Passport Valid From : </b>
				<?
				if($StuFromDate=='0000-00-00' || $StuFromDate=='00-00-0000')
					{	
						//echo $StuFromDate='-';
					}
					else
					{
						echo $StuFromDate;
					}
				?>
				</td>
				<td><b>Passport Valid Till : </b>
				<?if($StuToDate=='0000-00-00' || $StuToDate=='00-00-0000')
					{	
						//echo $StuToDate='-';
					}
					else
					{
						echo $StuToDate;
					}?>
				</td>
			</tr>
			<tr>
				<td><b>Donate Organ : </b>
				<?
					if($StuOrgDonate=='1') 
					{
						echo $StuOrgDonate='Yes';
					}
					elseif($StuOrgDonate=='0') 
					{
						echo $StuOrgDonate='No';
					}
					else
					{
						//echo $StuOrgDonate='-';
					}
				?>
				</td>
				<td><b>Hostel Accommodation : </b>
				<? 
					if($StuHostelAccod=='1') 
					{
						echo $StuHostelAccod='Yes';
					}
					elseif($StuHostelAccod=='0') 
					{
						echo $StuHostelAccod='No';
					}
					else
					{
						//echo $StuHostelAccod='-';
					}
				?>
				</td>
			</tr>
			<tr>
				<td style="border-bottom: 0px;"><b>Driving License Number : </b><? echo $StuDriLiceNo; ?></td>
				<td style="border-bottom: 0px;"><b>Family Income : </b><? echo $StuFmlyInc; ?></td>
			</tr>
		</table>

		<!-- Academic  details-->
		<?if($StuWrkFlwMode==2)
		{?>
			<table width="100%"  style="border-collapse: collapse;">	
				<tr>
					<th colspan="3" align="left" style="font-size:15px;">Academic Details (शैक्षणिक तपशील)</th>
				</tr>
				<tr>
					<td><b>Study Mode : </b><? echo $StuAdmType; ?></td>
					<td colspan="2"><b>Course Level : </b><? echo $StuAcadCoLvl; ?></td>
				</tr>
				<tr>
					<td><b>Faculty : </b><? echo $StuAcadFacId;?></td>
					<td><b>Course : </b><? echo $StuAcadCoId; ?></td>
					<td><b>Branch : </b><? echo $StuAcadBrId; ?></td>
				</tr>
				<tr>
					<td style="border-bottom: 0px;"><b>Exam : </b><? echo $StuAcadEmId; ?></td>
					<td style="border-bottom: 0px;" colspan="2"><b>College : </b><? echo $StuAcadCgId; ?>
				</tr>
			</table>
		<?}?>


	

		<!--Qualification Details-->
		<table width="100%" id="StudEduDetailsTbl"  style="border-collapse: collapse;">	
		
	    <thead>
	    	<tr>
				<th colspan="11">Qualification Details (पात्रता तपशील)</th>
			</tr>
	        <tr>
	            <th>No.</th>
	            <th>Level</th>
	            <th>Stream</th>
	            <th>University</th>
	            <th>Name</th>
	            <th>Pass Year</th>
	            <th>Registration No.</th>
	            <th>Seat No.</th>
	            <th>Obtained Marks</th>
	            <th>Total Marks</th>
	            <th>Percentage</th>
	        </tr>
	    </thead>
	    <tbody>
	    <?
	        $ArrStuQualificationFields=['StuQualId', 'StuQualLvl', 'StuQualStr', 'StuQualUni', 'StuQualName', 'StuQualPassYr', 'StuQualRgNo', 'StuQualSeatNo', 'StuQualMarksObt', 'StuQualMarksTot','StuQualGrade', 'StuQualPercent', 'StuQualClass'];
	        $SqlTabStuQualification="SELECT `" . implode($ArrStuQualificationFields, "`, `") . "` FROM `TabStuQualification` WHERE `StuUniqId`='$StuUniqId' AND `StuStat`='1' AND `EntryStat`='E' and StuId='$ReqStuId'";
	        $ResTabStuQualification=fexecute($SqlTabStuQualification);
	        $Count=0;
	        while($RowTabStuQualification=farray_fetch($ResTabStuQualification))
	        {
	            extract($RowTabStuQualification);
				$StuQualLvlName=get_val("SELECT LevelName from CtCourseLevel where LevelId='$StuQualLvl' limit 1","LevelName");
				$StuQualCoName=get_val("SELECT CoName from Courses where CfCoId='$StuQualName' limit 1","CoName");

	            $StuQualStrName=get_val("SELECT FcDesc from Faculty where CfFacId='$StuQualStr' limit 1","FcDesc");
	            $StuQualUni=get_val("SELECT UnivBoardName from UnivBoardMaster where UnivBoardId='$StuQualUni' limit 1","UnivBoardName");
	    ?>
	        <tr>
	            <td style="text-align:center;"><? echo ++$Count; ?></td>
	            <td><? echo $StuQualLvlName; ?></td>
	            <td><? echo $StuQualStrName; ?></td>
	            <td><? echo $StuQualUni; ?></td>
	            <td><? echo $StuQualCoName; ?></td>
	            <td style="text-align:center;"><? echo $StuQualPassYr; ?></td>
	            <td style="text-align:center;"><? echo $StuQualRgNo; ?></td>
	            <td style="text-align:center;"><? echo $StuQualSeatNo; ?></td>
	            <td style="text-align:center;"><? echo $StuQualMarksObt; ?></td>
	            <td style="text-align:center;"><? echo $StuQualMarksTot; ?></td>
	            <td style="text-align:center;"><? echo $StuQualPercent; ?></td>
	        </tr>    
	    <?
	        }
	    ?>
	    </tbody>
		</table>
		<!--document details-->
		<table width="100%" style="font-size: 15px; border-collapse: collapse;">	
			
	    <thead>
	    	<tr>
				<th colspan="2" style="border-top: 0px;">
				Documents and Certificates Section (आवश्यक कागदपत्रे आणि प्रमाणपत्रे)</th>
			</tr>
	      <!--   <tr>
	            <th style="text-align:center;border-top: 0px;">No.</th>
	            <th style="border-top: 0px;">Document Name</th>
	           
	        </tr> -->
	    </thead>
	    <tbody>
	    	<tr>
	    	<td>
	    	<?

	        $SqlUpDocId="SELECT StuFileDocId from TabStuDocument where StuUniqId='$StuUniqId' and StuFileName!='' and StuDocRmkStat='0' and StuStat='1' and StuId='$ReqStuId'";
	        $SqlCtListDoc="SELECT DocName,DocId FROM `CtListDoc` WHERE DocId in($SqlUpDocId) and `DocIsDel`='0' ORDER BY `DocOrder`";
	        $ResCtListDoc=fexecute($SqlCtListDoc);
	        $Count=0;

	        while($RowCtListDoc=farray_fetch($ResCtListDoc))
	        {
	            extract($RowCtListDoc);

	            $DocNameDB = get_val("SELECT StuFileName from TabStuDocument where StuUniqId='$StuUniqId' AND StuFileDocId='$DocId' and StuId='$ReqStuId'","StuFileName");
	    	?>		
	            
	             <!--    <td style="text-align:center; vertical-align:middle;"><b><? echo ++$Count; ?></b></td>
	                <td style="text-align:left;">
						<a href="../uploads/<?=$StuUniqId;?>/<?=$DocNameDB;?>" target="_blank">
							<?echo $DocName;?>
						</a>
					</td> -->
					<? if ($StuFileName != 1 || $StuFileName != 0) { ?>
					
					<ul>
	            		<li><a href="../uploads/<?=$StuUniqId;?>/<?=$DocNameDB;?>" target="_blank"><?echo $DocName;?></a></li>
	            	</ul>
	            	<?php 
	            	}else{
	            		if ($DocNameDB == 1) {
	            			$checked = 'checked';
	            		}

	            	?>

					<ul>
						<?php 
							if ($DocNameDB != 0) {
						?>
	            		<li>
	            			<?echo $DocName;?>
	            			<!-- <input type="checkbox" <?=$checked;?> disabled> -->
	            		</li>
	            		<?php } ?>
	            	</ul>
	            	<? } ?>
	          
			<? }?>
		  	</td>
		  	</tr> 
	    </tbody>
		</table>
		<table width="100%" id="StudEduDetailsTbl" style="font-size: 15px; border-collapse: collapse;">
			<tbody>
				<tr>
					<th style="border-top: 0px;width: 30%;">Place (स्थान) : </th>
					<th style="border-top: 0px;width: 30%;">Date (तारीख) : </th>
					<th style="border-top: 0px;width: 40%;text-align: center;"><br>
						( Signature of the Candidate) (उमेदवाराची स्वाक्षरी) : 
					</th>
				</tr>
				<tr>
					<td style="border: none!important;font-size: 12px;">
						<b>Document printed on 
							<?echo date(DATE_RFC822);?>
						</b>
					</td>
				</tr>
			</tbody>
		</table>
	</div>	
</div>
<br>
		<div class="text-center">
	        <div class="form-group">
	            <input id="Submit1" type="submit" value="Print Application" class="btn btn-success" onclick="printIframe();">
	        </div>
    	</div>

<script type="text/javascript">
	  function printIframe() {
          // window.print();

              var divContents = document.getElementById("printdata").innerHTML;
            //  divContents.className = 'printclass';


            var printWindow = window.open('', '', 'height=600,width=900');
            printWindow.document.write('<html><head><style type="text/css">#StudEduDetailsTbl thead th {		 font-size:14px;padding:8px 3px !important;border: 1px solid #000;		text-align: center;}#StudEduDetailsTbl tbody td {font-size:12px;padding:8px 3px !important;text-align: center;}table th {text-align:left;padding-left:1%;		padding-top:8px;padding-bottom:8px;border: 1px solid #000;font-size: 14px;}table td {		text-align:left;padding-left:1%;padding-right: 1%;padding-top: 8px;		padding-bottom: 8px;border: 1px solid #000;font-size: 14px;}.UniversityName{    	text-align: center;vertical-align: middle;font-weight: bolder;font-size: 5px;}a{    	text-decoration: none !important;font-size: 15px;font-weight:bolder;    	padding-left: 2%;}a:visited, a:hover, a:focus, a:focus-within, a:active{color: #337ab7 !important;}</style>');
            printWindow.document.write('</head><body>');
            printWindow.document.write(divContents);
            printWindow.document.write('</body></html>');
            printWindow.document.close();
            //printWindow.print();

            printWindow.focus();
            printWindow.print();
            setTimeout('printWindow.print()', 5000);
    }
</script>
</body>
</html>
