<?
require_once("../shared/shared_files.php");
// print_r($_POST);
if ($_REQUEST['spcl_value'] == 'viewForm') {
		 if($Student_PRN=='')
		 	{
			 	new_alert('fa fa-warning', 'WARNING', 'Please Enter Student Name/PRN/Application Form No..!', 'Red', 'close','','','');
				exit();
			}

$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
// $StuUniqId=base64_decode($_REQUEST['A']);
$StuSearch = $_POST['Student_PRN'];

// $StuUniqId = get_val("SELECT uniq_id from icrregnforms where RgNo='$StuSearch' AND CfAdmForm='1'","uniq_id");

// $StudName = get_val("SELECT CONCAT(StuFirstNameEng,' ',StuMidNameEng,' ',StuLastNameEng) AS fullname from TabStuPersonal where fullname='$StuSearch' AND StuStat='1'","fullname");

// $StuAppNo = get_val("SELECT StuAppNo from TabStuPersonal where StuAppNo='$StuSearch' AND StuStat='1'","StuAppNo");

$StuUniqId = "SELECT StuUniqId,StuFirstNameEng,StuMidNameEng,StuLastNameEng,StuRgNo,StuAppNo FROM TabStuPersonal where StuAppNo LIKE'%$StuSearch%' OR StuRgNo LIKE'%$StuSearch%' OR CONCAT(StuFirstNameEng,' ',StuMidNameEng,' ',StuLastNameEng) LIKE'%$StuSearch%' OR StuFirstNameEng LIKE'%$StuSearch%' OR StuMidNameEng LIKE'%$StuSearch%' OR StuLastNameEng LIKE'%$StuSearch%'";
$Qry = fexecute($StuUniqId);
$Res = farray_fetch($Qry);
extract($Res);
$NumRow = fnum_rows($Qry);


if ($NumRow == 0) {
	new_alert('fa fa-warning', 'WARNING', 'No Record Found...!', 'Red', 'close','','','','Student_PRN','Student_PRN');
	exit();
}
else
{
$img_photo="height:120px; width:100px;";
$img_sign="height: 70px;width: auto;";
//for sign and photo///
$sqlProfSign="SELECT * from TabStuProfSign where StuUniqId='$StuUniqId' and StuSRgNotat='1' limit 1";
$RessqlProfSign=fexecute($sqlProfSign);
while($data=farray_fetch($RessqlProfSign))
{
	extract($data);
}
//for personal details//
$sqlStuPersonal="SELECT `StuWrkFlwMode` ,`StuFirstNameEng`, `StuFirstNameMar`, `StuMidNameEng`, `StuMidNameMar`, `StuLastNameEng`, `StuLastNameMar`, `StuMothNameEng`, `StuMothNameMar`, `StuFullNameEng`, `StuFullNameMar`, `StuGender`, `StuBirthDate`, `StuBirthPlace`, `StuMaritalStat`, `StuBloodGroup`, `StuMotherTongue`, `StuReligion`,`StuAge`, `StuAppNo` from TabStuPersonal where StuUniqId='$StuUniqId' and StuStat='1' limit 1";
$RessqlStuPersonal=fexecute($sqlStuPersonal);
while($data=farray_fetch($RessqlStuPersonal))
{
	extract($data);
}
$date=date("d-m-Y", strtotime($StuBirthDate));
$StuProfFile=get_val("SELECT StuProfFile from TabStuProfSign where StuUniqId='$StuUniqId' limit 1","StuProfFile");
$StuSignFile=get_val("SELECT StuSignFile from TabStuProfSign where StuUniqId='$StuUniqId' limit 1","StuSignFile");
$StuGender=get_val("SELECT CdDesc from  codes where CdCode='$StuGender' and CdType='SX' limit 1","CdDesc");
$StuMaritalStat=get_val("SELECT CdDesc from  codes where CdSeq='$StuMaritalStat' and CdType='RL' limit 1","CdDesc");
$StuBloodGroup=get_val("SELECT CdDesc from  codes where CdSeq='$StuBloodGroup' and CdType='BLD_GRP' limit 1","CdDesc");
$StuMotherTongue=get_val("SELECT LangName from  LanguageMaster where LangId='$StuMotherTongue' limit 1","LangName");
$StuReligion=get_val("SELECT ReligionName from  ReligionMaster where ReligionId='$StuReligion' limit 1","ReligionName");
$photo="../uploads/".$StuUniqId."/".$StuProfFile;//die();
$sign="../uploads/".$StuUniqId."/".$StuSignFile;//die();

//contact details//W
$sqlStuAddress="SELECT `StuAddrId`, `StuUniqId`, `StuRgNo`, `StuMobNo`, `StuLandNo`, `StuEmailId`, `StuNationality`, `StuDomicile`, `StuRegion`, `StuAddrC`, `StuCountryC`, `StuStateC`, `StuDistrictC`, `StuTehsilC`, `StuCityC`, `StuPinC`, `StuSameAddr`, `StuAddrP`, `StuCountryP`, `StuStateP`, `StuDistrictP`, `StuTehsilP`, `StuCityP`, `StuPinP` from  TabStuAddress where StuUniqId='$StuUniqId' and StuStat='1' limit 1";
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
$sqlStuAcademic="SELECT `StuUniqId`, `StuRgNo`, `StuAdmType`, `StuAcadFacId`, `StuAcadCoLvl`, `StuAcadCoId`, `StuAcadBrId`, `StuAcadEmId`, `StuAcadCgId` from  TabStuAcademic where StuUniqId='$StuUniqId' and StuStat='1' limit 1";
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

$sqlReservation="SELECT `StuResId`, `StuUniqId`, `StuRgNo`, `StuConstiCate`, `StuConstiSubCate`, `StuCaste`, `StuSubCaste`, `StuAdmCate`, `StuAdmQuota`, `StuCasteCert`, `StuCasteValCert`, `StuNonCrmCert`, `StuNonCrmValDt`, `StuMinority`, `StuPhyHand`, `StuOrphan`, `StuSocialRes`, `StuOrphanType` FROM `TabStuReservation` where StuUniqId='$StuUniqId' and StuStat='1' limit 1";
$ResReservation=fexecute($sqlReservation);
while($data=farray_fetch($ResReservation))
{
	extract($data);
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
$sqlExtraInfo="SELECT `StuExtraId`, `StuUniqId`, `StuRgNo`, `StuOrgDonate`, `StuVoteId`, `StuAadhaarNo`, `StuPanNo`, `StuPassPort`, `StuFromDate`, `StuToDate`, `StuPhyHand`, `StuPrevUnivType`, `StuOrphan`, `StuHostelAccod`, `StuDriLiceNo`, `StuFmlyInc` FROM `TabStuExtraInfo` where StuUniqId='$StuUniqId' and StuStat='1' limit 1 ";
$ResExtraInfo=fexecute($sqlExtraInfo);
while($data=farray_fetch($ResExtraInfo))
{
	extract($data);
}

// $StuFromDate=date("d-m-Y", strtotime($StuFromDate));
// $StuToDate=date("d-m-Y", strtotime($StuToDate));	
$expFromDate = explode("-", $StuFromDate);
$StuFromDate = $expFromDate[2].'-'.$expFromDate[1].'-'.$expFromDate[0];

$expToDate = explode("-", $StuToDate);
$StuToDate = $expToDate[2].'-'.$expToDate[1].'-'.$expToDate[0];
?>

<div class="container-fluid">	

	<fieldset>
	  	<legend>Form Details : </legend>
		<!-- **************** -->
		
	  <div class="panel-group" id="accordion">
	  	<!-- Personal Detail -->
	    <div class="panel panel-default">
	      <div class="panel-heading">
	        <h4 class="panel-title">
	          <a data-toggle="collapse" data-parent="#accordion" href="#collapse1">
	          Personal Details (वैयक्तिक माहिती)</a>
	        </h4>
	      </div>
	      <div id="collapse1" class="panel-collapse collapse in">
	        <div class="panel-body">
	        	<table class="table table-bordered">	
				<tbody>
				<tr>
					
					<td colspan="2">
						<b>RG No / PRN No :&nbsp;</b>
							<?
								if($StuRgNo==''){
									$StuRgNo="-";
								}elseif($StuRgNo!=''){
									$StuRgNo=$StuRgNo;
								}
								echo $StuRgNo; 
							?>
					</td>
					<td colspan="2">
						<b>Application ID (अर्ज क्रमांक) :&nbsp;</b>
						<?=$StuAppNo;?>
					</td>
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
						<? echo strtoupper($StuLastNameEng);?> (<? echo $StuLastNameMar;?>)
					</td>
					<td style="font-family: mangal;">
						<? echo strtoupper($StuFirstNameEng);?> (<? echo $StuFirstNameMar; ?>)
					</td>
					<td style="font-family: mangal;">
						<? echo strtoupper($StuMidNameEng);?> (<? echo $StuMidNameMar;?>)
					</td>
				</tr>
			
				<tr>
					<td><b>Mother’s Name (आईचे नाव) :</b></td>
					<td><? echo strtoupper($StuMothNameEng)?> (<? echo $StuMothNameMar;?>)</td>
					<td colspan="2"><b>Previous Name (पूर्वीचे नाव) : </b></td>
					
				</tr>


				<tr>
					<td colspan="2"> <b>Full Name : </b>
						<? echo strtoupper($StuLastNameEng).' '.strtoupper($StuFirstNameEng).' '.strtoupper($StuMidNameEng);?>
					</td>
					<td colspan="2" style="font-family: mangal;">
						<b>Full Name Marathi : </b>
						<? echo $StuLastNameMar.' '.$StuFirstNameMar.' '.$StuMidNameMar;?>
					</td>
				</tr>
				<tr>
					<td><b>Marital Status (वैवाहिक स्थिती) :</b></td>
					<td><? echo $StuMaritalStat; ?></td>
					<td><b>Mother Tongue (मातृभाषा) : </b></td>
					<td><? echo $StuMotherTongue; ?></td>
				</tr>
				<tr>
	                <td><b>Place of Birth (जन्माचे ठिकाण) : </b><? echo $StuBirthPlace; ?></td>
	                <td><b>Gender (लिंग): </b><? echo $StuGender; ?></td>
	                <td><b>Date of Birth (जन्म तारीख) : <? echo $date;?> </b></td>
	                <td><b>Age : </b><? echo $StuAge; ?></td>
	            </tr>

	            <tr>
	                <td style="border-bottom: 0px;" ><b>Blood Group (रक्तगट) : <? echo $StuBloodGroup; ?>
	                	
	                </b></td>
	                <td><b>Mobile Number (भ्रमणध्वनी) : </b><? echo $StuMobNo; ?></td>
		            <td colspan="2"><b>E-mail ID (इमेल आयडी) : </b><? echo $StuEmailId;?></td>
	           
	            </tr>
				</tbody>
				</table>

	        </div>
	      </div>
	    </div>
	    <!-- Personal Detail -->


	    <!-- Contact -->
	    <div class="panel panel-default">
	      <div class="panel-heading">
	        <h4 class="panel-title">
	          <a data-toggle="collapse" data-parent="#accordion" href="#collapse2">
	          Contact Details (संपर्काचे तपशील)</a>
	        </h4>
	      </div>
	      <div id="collapse2" class="panel-collapse collapse">
	        <div class="panel-body">
				<table class="table table-bordered">
		            <tbody>
						<tr>
							<td><b>Nationality : </b><? echo $StuNationality; ?></td>
							<td><b>Domicile : </b><? echo $StuDomicile; ?></td>
							<td><b>Region : </b><? echo $StuRegion; ?>
						</tr>
						<tr>
	                        <td colspan="3">
	                            <b>Address for Correspondance (संपर्कासाठी पत्ता) : </b> 
	                            <?=$StuAddrC;?>
	                        </td>
	                	</tr>
	                    <tr>
	                        <td>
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
	                    	
	                        <td>
	                            <b>City/Town/ Village (शहर/ गाव/ खेडे) : </b> <? echo $StuCityC; ?>
	                        </td>
	                        <td>
	                            <b>Location Area (स्थानाचे क्षेत्र) : </b>
	                        </td>
	                          <td>
	                            <b>Pin Code (पिन कोड) : </b> <? echo $StuPinC; ?>
	                        </td>
	                    </tr>
	                    <tr>
	                        <td colspan="3">
	                            <b>Permanent Address (कायमचा पत्ता) : </b> 
	                             <? echo $StuAddrP; ?>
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
	                    	
	                        <td>
	                            <b>City/Town/ Village (शहर/ गाव/ खेडे) : </b><? echo $StuCityP; ?>
	                        </td>
	                        <td>
	                            <b>Location Area (स्थानाचे क्षेत्र) : </b>
	                        </td>
	                          <td>
	                            <b>Pin Code (पिन कोड) : </b> <? echo $StuPinP; ?>
	                        </td>
	                    </tr>
	             
	            	</tbody>
	        	</table>
	        </div>
	      </div>
	    </div>
	    <!-- Contact -->

	    <!-- Academic  details-->
	    <div class="panel panel-default">
	      <div class="panel-heading">
	        <h4 class="panel-title">
	          <a data-toggle="collapse" data-parent="#accordion" href="#collapse3">
	          Academic Details (शैक्षणिक तपशील)</a>
	        </h4>
	      </div>
	      <div id="collapse3" class="panel-collapse collapse">
	        <div class="panel-body">
			<?if($StuWrkFlwMode==2)
			{?>
				<table class="table table-bordered">

					<tr>
						<td class="UniversityName" colspan="3" style="border-bottom: 0px;">
							<b>University :</b>
							<?=UNIVERSITY_NAME_HALLTICKET;?></td>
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
	        </div>
	      </div>
	    </div>
	    <!-- Academic  details-->


	    <!-- Reservation Details-->
	    <div class="panel panel-default">
	      <div class="panel-heading">
	        <h4 class="panel-title">
	          <a data-toggle="collapse" data-parent="#accordion" href="#collapse4">
	          Reservation Details (आरक्षण माहिती)</a>
	        </h4>
	      </div>
	      <div id="collapse4" class="panel-collapse collapse">
	        <div class="panel-body">
				<table class="table table-bordered">
	                <tbody>
		                <tr>
		                	<td><b>Religion (धर्म) : </b> <? echo $StuReligion; ?></td>
		                    <td>
		                        <b>Category Type (जातीचा प्रकार) : </b>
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
							<td><b>Caste Validity Certificate :</b>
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
							<td><b>Non-creamy Layer Cartificate :</b>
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
							<td colspan="2"><b>Non-creamy Layer Validity Date :</b>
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
						</tr>
						<tr>
							<td><b>Admission Quota : </b><? echo $StuAdmQuota; ?></td>
							<td><b>Minority : </b>
								<? 
								if ($StuMinority == '') {
									echo ' -- ';
								}else{
									echo $StuMinority;
								}
								

								?>
							</td>
							<td><b>Is Specially Abled? (दिव्यांग) : </b>
								<? 
									if($StuPhyHand=='-11')
									{
										echo $StuPhyHand='NA';
									}
									elseif($StuPhyHand=='')
									{
										echo $StuPhyHand = ' -- ';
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
						<tr>
							<td colspan="3"><b>Social Reservations : </b>
								<? 
									$ArrLength=sizeof($ArrSocialRes);
									foreach ($ArrSocialRes as $key => $value) 
									{
										$Comma='';
										if($key<$ArrLength-1)
										{
											$Comma=', ';
										}
										echo $value.$Comma;
									} 
								?>
							</td>
						</tr>
	            	</tbody>
	        	</table>
	        </div>
	      </div>
	    </div>
	    <!-- Reservation Details-->

	    <!-- Additional Details-->
	    <div class="panel panel-default">
	      <div class="panel-heading">
	        <h4 class="panel-title">
	          <a data-toggle="collapse" data-parent="#accordion" href="#collapse5">
	          Additional Details (सामाजिक माहिती)</a>
	        </h4>
	      </div>
	      <div id="collapse5" class="panel-collapse collapse">
	        <div class="panel-body">
				<table class="table table-bordered">	
				<tr>
					<td><b>Voter Id : </b>
						<? 
						if ($StuVoteId == '') {
							echo ' -- ';
						}else{
							echo $StuVoteId;
						}
						?>
					</td>
					<td><b>Aadhaar Number : </b>
						<? 
						if ($StuAadhaarNo == '') {
							echo ' -- ';
						}else{
							echo $StuAadhaarNo;
						}
						?>
					</td>
				</tr>
				<tr>
					<td><b>PAN Number : </b>
						<? 
						if ($StuPanNo == '') {
							echo ' -- ';
						}else{
							echo $StuPanNo;
						}
						?>
					</td>
					<td><b>Passport Number : </b>
					 <? 
					 	if ($StuPassPort == '') {
							echo ' -- ';
						}else{
							echo $StuPassPort;
						}?>
					</td>
				</tr>
				<tr>
					<td><b>Passport Valid From : </b>
					<?
					//echo $StuFromDate ;die();
					if($StuFromDate=='0000-00-00' || $StuFromDate=='00-00-0000')
						{	
							echo $StuFromDate=' -- ';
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
							echo $StuToDate=' -- ';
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
							echo '&nbsp;&nbsp;'.$StuOrgDonate=' -- ';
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
							echo '&nbsp;&nbsp;'.$StuHostelAccod=' -- ';
						}
					?>
					</td>
				</tr>
				<tr>
					<td style="border-bottom: 0px;"><b>Driving License Number : </b>
						<? 
						if ($StuDriLiceNo=='') {
							echo ' -- ';
						}else{
							echo $StuDriLiceNo;
						}
						
						?>
					</td>
					<td style="border-bottom: 0px;"><b>Family Income : </b><? echo $StuFmlyInc; ?></td>
				</tr>
			</table>
	        </div>
	      </div>
	    </div>
	    <!-- Additional Details-->

	    <!-- Qualification Details-->
	    <div class="panel panel-default">
	      <div class="panel-heading">
	        <h4 class="panel-title">
	          <a data-toggle="collapse" data-parent="#accordion" href="#collapse6">
	          Qualification Details (पात्रता तपशील)</a>
	        </h4>
	      </div>
	      <div id="collapse6" class="panel-collapse collapse">
	        <div class="panel-body">
			<table class="table table-bordered">	
				
			        <tr>
			            <td><b>No.</b></td>
			            <td><b>Level</b></td>
			            <td><b>Stream</b></td>
			            <td><b>University</b></td>
			            <td><b>Name</b></td>
			            <td><b>Pass Year</b></td>
			            <td><b>Registration No.</b></td>
			            <td><b>Seat No.</b></th>
			            <td><b>Obtained Marks</b></td>
			            <td><b>Total Marks</b></td>
			            <td><b>Percentage</b></td>
			        </tr>
			  
			    <tbody>
			    <?
			        $ArrStuQualificationFields=['StuQualId', 'StuQualLvl', 'StuQualStr', 'StuQualUni', 'StuQualName', 'StuQualPassYr', 'StuQualRgNo', 'StuQualSeatNo', 'StuQualMarksObt', 'StuQualMarksTot','StuQualGrade', 'StuQualPercent', 'StuQualClass'];
			        $SqlTabStuQualification="SELECT `" . implode($ArrStuQualificationFields, "`, `") . "` FROM `TabStuQualification` WHERE `StuUniqId`='$StuUniqId' AND `StuStat`='1' AND `EntryStat`='E'";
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
	        </div>
	      </div>
	    </div>
	    <!-- Qualification Details-->

	    <!-- Photo & Signature -->
	    <div class="panel panel-default">
	      <div class="panel-heading">
	        <h4 class="panel-title">
	          <a data-toggle="collapse" data-parent="#accordion" href="#collapse7">
	          Photo & Signature (फोटो आणि स्वाक्षरी)</a>
	        </h4>
	      </div>
	      <div id="collapse7" class="panel-collapse collapse">
	        <div class="panel-body">
			<table class="table table-bordered">	
				<tbody>
					<tr>
						<td colspan="2"><b>Application Date (अर्जाची तारीख) : </b></td>
					</tr>
					<tr>
						<td> 
							<center>
								<img src="<?=$photo;?>" style="<? echo $img_photo?>">	
							</center>
						</td>
						<td>
							<center>
								<img src="<?=$sign;?>" style="<? echo $img_sign?>">
							</center>
						</td>
					</tr>
				</tbody>
			    
			</table>
	        </div>
	      </div>
	    </div>
	    <!-- Photo & Signature -->

	    <!-- Document Upload -->
	    <div class="panel panel-default">
	      <div class="panel-heading">
	        <h4 class="panel-title">
	          <a data-toggle="collapse" data-parent="#accordion" href="#collapse8">
	          Documents and Certificates Section (आवश्यक कागदपत्रे आणि प्रमाणपत्रे)</a>
	        </h4>
	      </div>
	      <div id="collapse8" class="panel-collapse collapse">
	        <div class="panel-body">
				<table class="table table-bordered">
		    <tbody>
		    	<tr>
		    	<td>
		    	<?

		        $SqlUpDocId="SELECT StuFileDocId from TabStuDocument where StuUniqId='$StuUniqId' and StuFileName!='' and StuDocRmkStat='0' and StuStat='1'";
		        $SqlCtListDoc="SELECT DocName,DocId FROM `CtListDoc` WHERE DocId in($SqlUpDocId) and `DocIsDel`='0' ORDER BY `DocOrder`";
		        $ResCtListDoc=fexecute($SqlCtListDoc);
		        $Count=0;

		        while($RowCtListDoc=farray_fetch($ResCtListDoc))
		        {
		            extract($RowCtListDoc);

		            $DocNameDB = get_val("SELECT StuFileName from TabStuDocument where StuUniqId='$StuUniqId' AND StuFileDocId='$DocId'","StuFileName");
		    		?>	
						<?php 
						if (AUTO_FILE_UPLOAD != 'false') {
						?>
						<ul>
		            		<li>
		            	<!-- 	<a href="../uploads/<?=$StuUniqId;?>/<?=$DocNameDB;?>" target="_blank">
		            				<?echo $DocName;?>
		            					
		            				</a>  -->
		            		<a href="#" data-toggle="modal" 
		            		data-target="#doc_<?=$Count;?>"><?echo $DocName;?></a>
		            		
		            		</li>
		            	</ul>
		            	
		          		  <!-- Modal -->
							  <div class="modal fade" id="doc_<?=$Count;?>" role="dialog">
							    <div class="modal-dialog custom-modal modal-lg">
							    
							      <!-- Modal content-->
							      <div class="modal-content custom-content">
							        <div class="modal-header">
							          <button type="button" class="close custom-close" data-dismiss="modal">
							          &times;</button>
							          <h4 class="modal-title"><?echo $DocName;?></h4>
							        </div>
							        <div class="modal-body">
							          <img src="../uploads/<?=$StuUniqId;?>/<?=$DocNameDB;?>" 
							          class="modal-image">
							        </div>

							      </div>
							      
							    </div>
							  </div>

					<? }else{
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
						<? }
						$Count++;
				
				}?>
			  	</td>
			  	</tr> 
		    </tbody>
			</table>
	        </div>
	      </div>
	    </div>
	    <!-- Document Upload -->
	</fieldset>

	<!-- Exam Details  -->
		<fieldset>
	  		<legend>Exam Details : </legend>
	    <div class="panel panel-default">
	      <div class="panel-heading">
	      	<h4 class="panel-title">
	          <a data-toggle="collapse" data-parent="#accordion" href="#collapse9" style="text-decoration: none !important;">
	          Exam </a>
	        </h4>
	      </div>
	      <div id="collapse9" class="panel-collapse collapse">
	        <div class="panel-body">
				<table class="table table-bordered">
					<thead>
						<tr>
							<th><b>Academic Year</b></th>
							<th><b>Name of Examination</b></th>
							<th><b>Exam Name</b></th>
							<th><b>Branch</b></th>
							<th><b>College</b></th>
							<th><b>Course</b></th>
							<th><b>Subject</b></th>
							<th><b>Result</b></th>
						</tr>
					</thead>
		    <tbody>
		    	<?php 
		    	$Exam = "SELECT * from ExamForms where EfRgId='$StuRgNo'";
		    	$query = fexecute($Exam);
		    	while ($data = farray_fetch($query))
		    	{
		    		extract($data);
		    		$examination = get_val("SELECT ExmFullName from " . TABLE_DEFINE_EXM . " WHERE ExmId='$ExmId'","ExmFullName");
		    		$session = get_val("SELECT SnYear from Sessions WHERE SnNo='$SnNo'","SnYear"); 
		    		$branch = get_val("SELECT branch_name from branch WHERE CfBrId='$EfStrId'","branch_name"); 
		    		$CollegeName = get_val("SELECT CgName from Colleges WHERE CgId='$EfCgId'","CgName"); 
		    		$ExamName = get_val("SELECT EmName from Exams WHERE EmId='$EfEmId'","EmName"); 

		    		$AppearSubjects = explode('|', $EfAprEsId);
		    		$PassedSubjects = explode('|', $EfPasEsId);
		    		

		    		
		    	
		    		foreach ($AppearSubjects as $key => $value)
		    		{
		    			if ($EfResult != '') {
		    				
			    			if (in_array($value, $PassedSubjects))
			    			{
			    				$Result = 'Pass';
			    			}
			    			else
			    			{
			    				$Result = 'Fail';
			    			}
		    			}else{
		    				$Result = ' -- ';
		    			}

			    		$ArrAprSub = get_val("SELECT EsName from ExamSub where EsId='$value'","EsName");

			    		if ($ArrAprSub == '') {
			    			
			    		}
			    		else
			    		{
				    		?>
				    			<tr>
					    			<td><?=$session;?></td>
					    			<td><?=$examination;?></td>
					    			<td><?=$ExamName;?></td>
					    			<td><?=$branch;?></td>
					    			<td><?=$CollegeName;?></td>
					    			<td><?=$StuAcadCoId;?></td>	
					    			<td><?=$ArrAprSub;?></td>
					    			<td><?=$Result;?></td>
				    			</tr>
				    		<? 
			    		}
		    		}

		    		if ($ResProStat == 1) {
		    			$MarkSheet[] = $EfId;
		    			$Examination[] = $examination;
		    			$Sem[] = $ExamName;
		    		}
		    
		    	}

		    	?>
		    </tbody>
			</table>

				<div class="panel-heading">
			      	<h4 class="panel-title">
			          Marksheet 
			        </h4>
			    </div>
				<table  class="table table-bordered">
					<tr>
						<th>Examination</th>
						<th>Exam</th>
						<th>Marksheet</th>
					</tr>
			
					<?php 
					foreach ($MarkSheet as $MSkey => $MSval)
					{ ?>
						<tr>
						<td><?=$Examination[$MSkey];?></td>
						<td><?=$Sem[$MSkey];?></td>
						<td><a href="ApprovMarkStatementBulk.php?A=<?echo base64_encode($MSval);?>" target="_blank">
							<i class="fa fa-file-pdf-o" aria-hidden="true" title="New Marksheet" 
		        		style="color:red; height: 15px; font-size: 18px; float: center;"></i></a>
		        		</td>
		        	</tr>
					<? } ?>
				</table>
	        </div>
	      </div>
	    </div>
	 	</fieldset>
	<!-- Exam Details  -->


  </div> 

<?
}
}