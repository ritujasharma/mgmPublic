<?php
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
$StuUniqId = base64_decode($_GET['uid']);
$StuId = base64_decode($_GET['stuid']);
$EntryStat = $_GET['ES'];
$StuStat = $_GET['StuStat'];
$commCondi = " StuUniqId='$StuUniqId' and StuId='$StuId' and StuStat='1'";
$SidUid = " StuUniqId='$StuUniqId' and StuId='$StuId'";
?>
<!DOCTYPE html>
<html>
<head>
	<title>Student Form View</title>
	<style type="text/css">
		.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
		.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
		  
		.modal.in .custom-modal {
		    -webkit-transform: translate(-110%,-6%);
		    -ms-transform: translate(-110%,-6%);
		   transform: translate(-110%,-6%);
		}
		.custom-close{
			color: black !important;
		}
		.modal-image{
			height: 100%;
			width: 100%;
			
		}
	    table td {
	        font-size:12px !important;
	    }
	 
	</style>
<script>
 $(document).on("click", ".ModalDocumentViewerEdu", function () {
            var Path = $(this).data('id');
            var DocumentName = $(this).data('prod-id');
            jQuery('embed#ShowEdu').attr('src', Path);
            $('p#TitleEdu').text(DocumentName)
        });
</script>
</head>
<body>
<div class="container-fluid">	
	<?php

	$img_sign="height: 70px;width: auto;";

	$sqlStuPersonal="SELECT `StuWrkFlwMode` ,`StuFirstNameEng`, `StuFirstNameMar`, `StuMidNameEng`, `StuMidNameMar`, `StuLastNameEng`, `StuLastNameMar`, `StuMothNameEng`, `StuMothNameMar`, `StuFullNameEng`, `StuFullNameMar`, `StuGender`, `StuBirthDate`, `StuBirthPlace`, `StuMaritalStat`, `StuBloodGroup`, `StuMotherTongue`, `StuReligion`,`StuAge`, `StuAppNo` from TabStuPersonal where $commCondi limit 1";
	$RessqlStuPersonal=fexecute($sqlStuPersonal);
	while($dataPersonal=farray_fetch($RessqlStuPersonal)) { extract($dataPersonal); }
	$date=date("d-m-Y", strtotime($StuBirthDate));
	$StuProfFile=get_val("SELECT StuProfFile from TabStuProfSign where $SidUid limit 1","StuProfFile");
	$StuSignFile=get_val("SELECT StuSignFile from TabStuProfSign where $SidUid limit 1","StuSignFile");
	$StuGender=get_val("SELECT CdDesc from  codes where CdCode='$StuGender' and CdType='SX' limit 1","CdDesc");
	$StuMaritalStat=get_val("SELECT CdDesc from  codes where CdSeq='$StuMaritalStat' and CdType='RL' limit 1","CdDesc");
	$StuBloodGroup=get_val("SELECT CdDesc from  codes where CdSeq='$StuBloodGroup' and CdType='BLD_GRP' limit 1","CdDesc");
	$StuMotherTongue=get_val("SELECT LangName from  LanguageMaster where LangId='$StuMotherTongue' limit 1","LangName");
	$StuReligion=get_val("SELECT ReligionName from  ReligionMaster where ReligionId='$StuReligion' limit 1","ReligionName");
	$photo="../uploads/".$StuUniqId."/".$StuProfFile;//die();
	$sign="../uploads/".$StuUniqId."/".$StuSignFile;//die();

	//contact details
	$sqlStuAddress="SELECT `StuAddrId`, `StuUniqId`, `StuRgNo`, `StuMobNo`, `StuLandNo`, `StuEmailId`, `StuNationality`, `StuDomicile`, `StuRegion`, `StuAddrC`, `StuCountryC`, `StuStateC`, `StuDistrictC`, `StuTehsilC`, `StuCityC`, `StuPinC`, `StuSameAddr`, `StuAddrP`, `StuCountryP`, `StuStateP`, `StuDistrictP`, `StuTehsilP`, `StuCityP`, `StuPinP` from  TabStuAddress where $commCondi limit 1";
	$ResStuAddress=fexecute($sqlStuAddress);
	while($data=farray_fetch($ResStuAddress)) { extract($data); }
	$StuCountryC=get_val("SELECT CountryName from  CtCountryMaster where CountryId='$StuCountryC' limit 1","CountryName");
	$StuCountryP=get_val("SELECT CountryName from  CtCountryMaster where CountryId='$StuCountryP' limit 1","CountryName");
	$StuNationality=get_val("SELECT CountryName from  CtCountryMaster where CountryId='$StuNationality' limit 1","CountryName");
	$StuRegion=get_val("SELECT CdDesc from  codes where CdSeq='$StuRegion'  and CdType='REGN' limit 1","CdDesc");
	if($StuDomicile=='4')
	{
		$StuDomicile=get_val("SELECT CdDesc from  codes where CdSeq='$StuDomicile' and CdType='FC' limit 1","CdDesc");
	}
	elseif($StuDomicile!='4')
	{
		$StuDomicile=get_val("SELECT CdDesc from  codes where CdSeq='$StuDomicile' and CdType='DO' limit 1","CdDesc");
	}

	$StuDistrictC=get_val("SELECT DsName from  Districts where CfDsId='$StuDistrictC' limit 1","DsName");
	$StuDistrictP=get_val("SELECT DsName from  Districts where CfDsId='$StuDistrictP' limit 1","DsName");
	$StuTehsilC=get_val("SELECT TnName from  Towns where CfTnId='$StuTehsilC' limit 1","TnName");
	$StuTehsilP=get_val("SELECT TnName from  Towns where CfTnId='$StuTehsilP' limit 1","TnName");
	$StuStateC=get_val("SELECT StateName from  CtState where StateId='$StuStateC' limit 1","StateName");
	$StuStateP=get_val("SELECT StateName from  CtState where StateId='$StuStateP' limit 1","StateName");

	//for Academic Details//
	$sqlStuAcademic="SELECT `StuUniqId`, `StuRgNo`, `StuAdmType`, `StuAcadFacId`, `StuAcadCoLvl`, `StuAcadCoId`, `StuAcadBrId`, `StuAcadEmId`, `StuAcadCgId` from  TabStuAcademic where $commCondi limit 1";
	$ResStuAcademic=fexecute($sqlStuAcademic);
	while($dataAcademic=farray_fetch($ResStuAcademic)) { extract($dataAcademic); }
	$StuAdmType=get_val("SELECT CdDesc from  codes where CdSeq='$StuAdmType'  and CdType='DAdmTyp' limit 1","CdDesc");
	$Faculty=GetMasterName('Faculty',$StuAcadFacId);
	$CourseLevel=GetMasterName('CtCourseLevel',$StuAcadCoLvl);
	$Course=GetMasterName('Courses',$StuAcadCoId);
	$Branch=GetMasterName('branch',$StuAcadBrId);
	$Exam=GetMasterName('Exams',$StuAcadEmId);
	$College=GetMasterName('Colleges',$StuAcadCgId);

	//for Reservation Details//
	$sqlReservation="SELECT `StuResId`, `StuUniqId`, `StuRgNo`, `StuConstiCate`, `StuConstiSubCate`, `StuCaste`, `StuSubCaste`, `StuAdmCate`, `StuAdmQuota`, `StuCasteCert`, `StuCasteValCert`, `StuNonCrmCert`, `StuNonCrmValDt`, `StuMinority`, `StuPhyHand`, `StuOrphan`, `StuSocialRes`, `StuOrphanType` FROM `TabStuReservation` where $commCondi limit 1";
	$ResReservation=fexecute($sqlReservation);
	while($dataReservation=farray_fetch($ResReservation)) { extract($dataReservation); }
	$StuCaste=get_val("SELECT CasteName from CasteMaster where CasteId='$StuCaste' limit 1","CasteName");
	$StuConstiCate=get_val("SELECT CatName from CtCatMaster where CatId='$StuConstiCate' limit 1","CatName");
	$StuAdmQuota=get_val("SELECT QuotaDscName from CtAdmsnQuota where QuotaId='$StuAdmQuota' limit 1","QuotaDscName");
	$StuMinority=get_val("SELECT MinorityName from  MinorityMaster where MinorityId='$StuMinority' limit 1","MinorityName");
	if ($StuSocialRes=='' || $StuSocialRes== '||') { $ArrSocialRes[]='Not Applicable'; }
	else 
	{
		$StuSocial=array_filter(explode('|', $StuSocialRes));
		foreach ($StuSocial as $key => $value)
		{
			$ArrSocialRes[]=get_val("SELECT SocialResvName from SocialResvMaster where SocialResvId='$value' limit 1","SocialResvName");
		}
	}

	//for addtional details
	$sqlExtraInfo="SELECT `StuExtraId`, `StuUniqId`, `StuRgNo`, `StuOrgDonate`, `StuVoteId`, `StuAadhaarNo`, `StuPanNo`, `StuPassPort`, `StuFromDate`, `StuToDate`, `StuPhyHand`, `StuPrevUnivType`, `StuOrphan`, `StuHostelAccod`, `StuDriLiceNo`, `StuFmlyInc` FROM `TabStuExtraInfo` where $commCondi limit 1 ";
	$ResExtraInfo=fexecute($sqlExtraInfo);
	while($dataExtraInfo=farray_fetch($ResExtraInfo)) { extract($dataExtraInfo); }
	$expFromDate = explode("-", $StuFromDate);
	$StuFromDate = $expFromDate[2].'-'.$expFromDate[1].'-'.$expFromDate[0];

	$expToDate = explode("-", $StuToDate);
	$StuToDate = $expToDate[2].'-'.$expToDate[1].'-'.$expToDate[0];
	?>

		<fieldset>
		  	<legend>Form Details : </legend>
			<!-- **************** -->
			
		  <div class="panel-group" id="accordion">
		  	<!-- Personal Detail -->
		    <div class="panel panel-default">
		      <div class="panel-heading">
		        <h4 class="panel-title">
		          <a data-toggle="collapse" data-parent="#accordion" href="#collapse1_<?=$StuId;?>">
		          Personal Details (वैयक्तिक माहिती)</a>
		        </h4>
		      </div>
		      <div id="collapse1_<?=$StuId;?>" class="panel-collapse collapse in">
		        <div class="panel-body">
		        	<table class="table table-bordered">	
					<tbody>
					<tr>
						
						<td colspan="2">
							<b>RG No / PRN No :&nbsp;</b>
							<?php
								$CfIsProv=get_val("SELECT CfIsProv from icrregnforms where RgNo='$StuRgNo' limit 1","CfIsProv");
								$PROV_PRN_IDENTIFIER='';

								if(SHOW_PROV_PRN_IDENTIFIER=='True' and $CfIsProv=='Y')
								{
								    $PROV_PRN_IDENTIFIER=PROV_PRN_IDENTIFIER;
								}

								if($StuRgNo=='') { $StuRgNo="-"; }
								else
								{
									if (!empty($PROV_PRN_IDENTIFIER)) { echo $PROV_PRN_IDENTIFIER.$StuRgNo; }
									else { echo $StuRgNo; }
								}									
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
		          <a data-toggle="collapse" data-parent="#accordion" href="#collapse2_<?=$StuId;?>">
		          Contact Details (संपर्काचे तपशील)</a>
		        </h4>
		      </div>
		      <div id="collapse2_<?=$StuId;?>" class="panel-collapse collapse">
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
		          <a data-toggle="collapse" data-parent="#accordion" href="#collapse3_<?=$StuId;?>">
		          Academic Details (शैक्षणिक तपशील)</a>
		        </h4>
		      </div>
		      <div id="collapse3_<?=$StuId;?>" class="panel-collapse collapse">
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
							<td colspan="2"><b>Course Level : </b><? echo $CourseLevel; ?></td>
						</tr>
						<tr>
							<td><b>Faculty : </b><? echo $Faculty;?></td>
							<td><b>Course : </b><? echo $Course; ?></td>
							<td><b>Branch : </b><? echo $Branch; ?></td>
						</tr>
						<tr>
							<td style="border-bottom: 0px;"><b>Exam : </b><? echo $Exam; ?></td>
							<td style="border-bottom: 0px;" colspan="2"><b>College : </b><? echo $College; ?>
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
		          <a data-toggle="collapse" data-parent="#accordion" href="#collapse4_<?=$StuId;?>">
		          Reservation Details (आरक्षण माहिती)</a>
		        </h4>
		      </div>
		      <div id="collapse4_<?=$StuId;?>" class="panel-collapse collapse">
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
								<?php
									if($StuCasteCert=='1') { echo $StuCasteCert='Yes'; }
									else { echo $StuCasteCert='No'; }
								 ?>
								</td>
								<td><b>Caste Validity Certificate :</b>
									<?php
										if($StuCasteValCert=='1') { echo $StuCasteValCert='Yes'; }
										else { echo $StuCasteValCert='No'; }
									?>
								</td>
							</tr>
							<tr>
								<td><b>Non-creamy Layer Cartificate :</b>
									<?php
										if($StuNonCrmCert=='1') { echo $StuNonCrmCert='Yes'; }
										else { echo $StuNonCrmCert='No'; }
									?>
								</td>
								<td colspan="2"><b>Non-creamy Layer Validity Date :</b>
									<?php
										if($StuNonCrmValDt=='1') { echo $StuNonCrmValDt='Yes'; }
										else { echo $StuNonCrmValDt='No'; }
									?>
								</td>
							</tr>
							<tr>
								<td><b>Admission Quota : </b><? echo $StuAdmQuota; ?></td>
								<td><b>Minority : </b>
									<?php
										if ($StuMinority == '') { echo ' -- '; }
										else{ echo $StuMinority; }
									?>
								</td>
								<td><b>Is Specially Abled? (दिव्यांग) : </b>
									<?php
										if($StuPhyHand=='-11') { echo $StuPhyHand='NA'; }
										elseif($StuPhyHand=='') { echo $StuPhyHand = ' -- '; }
										else { echo $StuPhyHand=get_val("SELECT PhyHandName from  PhyHandMaster where PhyHandId='$StuPhyHand' limit 1","PhyHandName"); }
									?>
								</td>
							</tr>
							<tr>
								<td style="border-bottom: 0px;"><b>Are You Orphan : </b>
									<?php
										if($StuOrphan=='13') { echo $StuOrphan='Yes'; }
										else { echo $StuOrphan='No'; }
									?>
								</td>
								<td colspan="2" style="border-bottom: 0px;"><b>Orphan Type : </b>
									<?php 
										if($StuOrphan=='13') { echo $StuOrphan='Yes'; }
										else { echo $StuOrphan='No'; }
									?>
								</td>
							</tr>
							<tr>
								<td colspan="3"><b>Social Reservations : </b>
									<?php
										$ArrLength=sizeof($ArrSocialRes);
										foreach ($ArrSocialRes as $key => $value) 
										{
											$Comma='';
											if($key<$ArrLength-1) { $Comma=', '; }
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
		          <a data-toggle="collapse" data-parent="#accordion" href="#collapse5_<?=$StuId;?>">
		          Additional Details (सामाजिक माहिती)</a>
		        </h4>
		      </div>
		      <div id="collapse5_<?=$StuId;?>" class="panel-collapse collapse">
		        <div class="panel-body">
					<table class="table table-bordered">	
					<tr>
						<td><b>Voter Id : </b>
							<?php if ($StuVoteId == '') { echo ' -- '; }else{ echo $StuVoteId; } ?>
						</td>
						<td><b>Aadhaar Number : </b>
							<?php if ($StuAadhaarNo == '') { echo ' -- '; } else{ echo $StuAadhaarNo; } ?>
						</td>
					</tr>
					<tr>
						<td><b>PAN Number : </b>
							<?php if ($StuPanNo == '') { echo ' -- '; }else{ echo $StuPanNo; } ?>
						</td>
						<td><b>Passport Number : </b>
						 <?php  if ($StuPassPort == '') { echo ' -- '; }else{ echo $StuPassPort; } ?>
						</td>
					</tr>
					<tr>
						<td><b>Passport Valid From : </b>
						<?php
						//echo $StuFromDate ;die();
						if($StuFromDate=='0000-00-00' || $StuFromDate=='00-00-0000') { echo $StuFromDate=' -- '; }
						else { echo $StuFromDate; }
						?>
						</td>
						<td><b>Passport Valid Till : </b>
						<?php
							if($StuToDate=='0000-00-00' || $StuToDate=='00-00-0000') { echo $StuToDate=' -- '; }
							else { echo $StuToDate; }?>
						</td>
					</tr>
					<tr>
						<td><b>Donate Organ : </b>
						<?php
							if($StuOrgDonate=='1') { echo $StuOrgDonate='Yes'; }
							elseif($StuOrgDonate=='0') { echo $StuOrgDonate='No'; }
							else { echo '&nbsp;&nbsp;'.$StuOrgDonate=' -- '; }
						?>
						</td>
						<td><b>Hostel Accommodation : </b>
						<?php
							if($StuHostelAccod=='1') { echo $StuHostelAccod='Yes'; }
							elseif($StuHostelAccod=='0') { echo $StuHostelAccod='No'; }
							else { echo '&nbsp;&nbsp;'.$StuHostelAccod=' -- '; }
						?>
						</td>
					</tr>
					<tr>
						<td style="border-bottom: 0px;"><b>Driving License Number : </b>
							<?php 
								if ($StuDriLiceNo=='') { echo ' -- '; }else{ echo $StuDriLiceNo; }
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
		          <a data-toggle="collapse" data-parent="#accordion" href="#collapse6_<?=$StuId;?>">
		          Qualification Details (पात्रता तपशील)</a>
		        </h4>
		      </div>
		      <div id="collapse6_<?=$StuId;?>" class="panel-collapse collapse">
		        <div class="panel-body">
					<table id="StudEduDetailsTbl" class="table table-hover">
					    <thead>
					        <tr>
					            <th style="text-align:center;">No.</th>
					            <th>Board / University</th><?
					            if(SHOW_COLLEGE_NAME=='1')
					            {
					                ?><th>College / School</th><?
					            }?>
					            <th>Course</th>
					            <th style="text-align:center;">Pass Year</th>
					            <th style="text-align:center;">Obt Marks</th>
					            <th style="text-align:center;">Tot Marks</th>
					            <th style="text-align:center;">Percent</th>
					            <th style="text-align:center;">Document</th>
					            <th style="text-align:center;">Action</th>
					        </tr>
					    </thead>
					    <tbody>
					    <?
					        $PERSONAL_EntrySTAT=get_val("SELECT  EntryStat from TabStuPersonal where $commCondi limit 1","EntryStat");
					        $ArrLockForStudLogin=$_SESSION['ArrLockForStudLogin'];
					        $LogInWrkFlwPid=$_SESSION['LogInWrkFlwPid'];
					        $ArrStuQualificationFields=['StuQualId', 'StuQualLvl', 'StuQualStr', 'StuQualUni', 'StuQualName', 'StuQualPassYr', 'StuQualRgNo', 'StuQualSeatNo', 'StuQualMarksObt', 'StuQualMarksTot', 'StuQualPercent', 'StuQualClass','StuQualGrade','StuQualSubjName','StuQualPlace','StuQualDoc','StuQualClg','StuQualMarksJsonData'];
					        $SqlTabStuQualification="SELECT `" . implode($ArrStuQualificationFields, "`, `") . "` FROM `TabStuQualification` WHERE $commCondi LIMIT 1";
					        $ResTabStuQualification=fexecute($SqlTabStuQualification);
					        $Count=0;
					        while($RowTabStuQualification=farray_fetch($ResTabStuQualification))
					        {
					            extract($RowTabStuQualification);
					            $StuQualLvlName=get_val("select LevelName from CtCourseLevel where LevelId='$StuQualLvl' limit 1","LevelName");
					            if(is_numeric($StuQualName))
					            {
					                if($StuWrkFlwMode=='2' OR $StuWrkFlwMode=='3')
					                {
					                    $StuQualCoName=get_val("select ElgCoName from CoursesElg where ElgCoPId='$StuQualName' limit 1","ElgCoName");
					                    ?><input type="hidden" name="QualifiedCoId[]"  value="<? echo $StuQualName;?>"><?
					                }
					                else{
					                    $StuQualCoName=get_val("select CoName from Courses where CfCoId='$StuQualName' limit 1","CoName");
					                }
					            }
					            else
					            {
					                $StuQualCoName=$StuQualName;
					            }
					            if(is_numeric($StuQualUni))
					            {
					                $StuQualUniName=get_val("select UnivBoardName from UnivBoardMaster where UnivBoardId='$StuQualUni' limit 1","UnivBoardName");
					            }
					            else
					            {
					                $StuQualUniName=$StuQualUni;
					            }
					            if(is_numeric($StuQualClg))
					            {
					                $StuQualClg=get_val("select CgName from Colleges where CgId='$StuQualClg' limit 1","CgName");
					            }
					            else
					            {
					                $StuQualClg=$StuQualClg;
					            }
					            $EncodedStuQualMarksJsonData=base64_encode($StuQualMarksJsonData)
					            ?>
					            <tr>
					                <td style="text-align:center;"><? echo ++$Count; ?></td>
					                
					                <td><? echo $StuQualUniName; ?></td><?
					                if(SHOW_COLLEGE_NAME=='1')
					                {
					                    ?><td><? echo $StuQualClg; ?></td><?
					                }?>
					                <td><? echo $StuQualCoName; ?></td>
					                <td style="text-align:center;"><? echo $StuQualPassYr; ?></td>
					                <td style="text-align:center;"><? echo $StuQualMarksObt; ?></td>
					                <td style="text-align:center;"><? echo $StuQualMarksTot; ?></td>
					                <td style="text-align:center;"><? echo $StuQualPercent; ?></td>
					                
					                <td style="text-align:center;"><?
					                $DocFile="../uploads/".$StuUniqId."/".$StuQualDoc;
					                
					                if($StuQualDoc!='' and file_exists($DocFile))
					                {?>
					                  <a href="#" class="ModalDocumentViewerEdu" style="color:green; text-decoration:none;" data-toggle="modal" data-target="#ModalViewEdu<? echo $StuQualId; ?>" data-prod-id="<? echo $StuQualDoc; ?>" data-id="<? echo "../uploads/".$StuUniqId."/".$StuQualDoc; ?>" title="View Document">
					                    View
					                    </a><?
					                }?></td>
					                <td style="text-align:center;"> 
					                    <?php
					                    $ParaForDataId='NOTINUSED|'.$EncodedStuQualMarksJsonData.'|ViewMode|'.$StuQualName.'|'.$StuQualId;?>
					                    <a href="#" class="ModalDocumentViewerQuali" style="color:green; text-decoration:none;" data-toggle="modal" data-target="#ModalViewAllQualiDetails<? echo $StuQualId; ?>" data-prod-id="ShowTblView<? echo $StuQualId; ?>" data-id="<? echo $ParaForDataId; ?>" title="View Details"> 
					                    	<i class="fa fa-eye" style="font-size:15px;padding-right:2px;" aria-hidden="true"></i>
					                    </a>
					                </td>
					                
					            </tr> 
					            <div id="ModalViewEdu<? echo $StuQualId; ?>" class="modal fade" role="dialog">
					                <div class="modal-dialog" style="left:auto !important; width:80% !important; height:140% !important; padding-top:0px;">
					                    <div class="modal-content">
					                        <div class="modal-header">
					                            <button type="button" class="close" data-dismiss="modal">&times;</button>
					                            <h4 class="modal-title"><p id="TitleEdu" style="margin-bottom:0px;"></p></h4>
					                        </div>
					                        <div class="modal-body">
					                            <embed scr="" id='ShowEdu' frameborder="0" width="100%" height="100%"/>
					                        </div>
					                    </div>
					                </div>
					            </div>   
					            <div id="ModalViewAllQualiDetails<? echo $StuQualId; ?>" class="modal fade" role="dialog">
					                <div class="modal-dialog" style="left:auto !important; width:80% !important; height:1400% !important; padding-top:0px;">
					                    <div class="modal-content">
					                        <div class="modal-header">
					                            <button type="button" class="close " data-dismiss="modal">&times;</button>
					                            <h4 class="modal-title"><p id="TitleEdu<? echo $StuQualId; ?>" style="margin-bottom:0px;"> Qualification Details </p></h4>
					                        </div>
					                        <div class="modal-body" id="ShowTblView<? echo $StuQualId; ?>"></div>
					                    </div>
					                </div>
					            </div>  
					            <div id="ModalYearWiseDoc<? echo $StuQualId; ?>" class="modal fade" role="dialog">
					                <div class="modal-dialog" style="left:auto !important; width:80% !important; height:70% !important; padding-top:0px;">
					                    <div class="modal-content">
					                        <div class="modal-header">
					                            <button type="button" class="close" data-dismiss="modal">&times;</button>
					                            <h4 class="modal-title"><p id="TitleEdu1" style="margin-bottom:0px;"></p></h4>
					                        </div>
					                        <div class="modal-body">
					                            <embed scr="" id='ShowEdu1' frameborder="0" width="100%" height="100%"/>
					                        </div>
					                    </div>
					                </div>
					            </div>    
					        <?php
					        }
					        ?>
					    </tbody>
					</table>
					<script type="text/javascript"> 
					    $(document).on("click", ".ModalDocumentViewerQuali", function () {
				            var SpclPara = $(this).data('id');
				            var DocumentName = '#'+$(this).data('prod-id');
				            ajax_combo3("TabStudEduDetailsSave.php","#FormTabMenu",DocumentName,"",".body_overlay","ShowTblView",SpclPara);
				        });
					</script>
		        </div>
		      </div>
		    </div>
		    <!-- Qualification Details-->

		    <!-- Photo & Signature -->
		    <div class="panel panel-default">
		      <div class="panel-heading">
		        <h4 class="panel-title">
		          <a data-toggle="collapse" data-parent="#accordion" href="#collapse7_<?=$StuId;?>">
		          Photo & Signature (फोटो आणि स्वाक्षरी)</a>
		        </h4>
		      </div>
		      <div id="collapse7_<?=$StuId;?>" class="panel-collapse collapse">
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
		          <a data-toggle="collapse" data-parent="#accordion" href="#collapse8_<?=$StuId;?>">
		          Documents and Certificates Section (आवश्यक कागदपत्रे आणि प्रमाणपत्रे)</a>
		        </h4>
		      </div>
		      <div id="collapse8_<?=$StuId;?>" class="panel-collapse collapse">
		        <div class="panel-body">
					<table class="table table-bordered">
			    <tbody>
			    	<tr>
			    	<td>
			    	<?

			        $SqlUpDocId="SELECT StuFileDocId from TabStuDocument where $commCondi and StuFileName!='' and StuDocRmkStat='0'";
			        $SqlCtListDoc="SELECT DocName,DocId FROM `CtListDoc` WHERE DocId in($SqlUpDocId) and `DocIsDel`='0' ORDER BY `DocOrder`";
			        $ResCtListDoc=fexecute($SqlCtListDoc);
			        $Count=0;

			        while($RowCtListDoc=farray_fetch($ResCtListDoc))
			        {
			            extract($RowCtListDoc);
			            $DocNameDB = get_val("SELECT StuFileName from TabStuDocument where StuUniqId='$StuUniqId' AND StuFileDocId='$DocId' and StuId='$StuId' ","StuFileName");

						if ($DocNameDB == 0 || $DocNameDB == 1) {	?>
							<ul>
								<?php if ($DocNameDB != 0) { ?>
			            		<li> <?echo $DocName;?>
			            			<!-- <input type="checkbox" <?=$checked;?> disabled> -->
			            		</li>
			            		<?php } ?>
			            	</ul> 
			            <?php }
						else
						{	?>

							<ul>
			            		<li>
			            			<a href="#" data-toggle="modal" data-target="#doc_<?=$Count.'_'.$StuId;?>"><?echo $DocName;?></a>
			            		</li>
			            	</ul>
			            	
			          		<!-- Modal -->
						  	<div class="modal fade" id="doc_<?=$Count.'_'.$StuId;?>" role="dialog">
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
							<!-- Modal -->
						<?
						}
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
			          <a data-toggle="collapse" data-parent="#accordion" href="#collapse9_<?=$StuId;?>" style="text-decoration: none !important;">
			          Exam </a>
			        </h4>
			      </div>
			      <div id="collapse9_<?=$StuId;?>" class="panel-collapse collapse">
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

				    		// Arrays to show Exam Forms
				    		$ArrEfId[] = $EfId;
				    		$ArrSnNo[] = $SnNo;
				    		$ArrExamId[] = $ExmId;
				    		$ArrEfEmId[] = $EfEmId;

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

						<div class="panel-heading">
					      	<h4 class="panel-title">
					          Exam Form
					        </h4>
					    </div>

					     <table class="table table-bordered">
		                	<tr>
		                	<th>Form Number</th>
		                	<th>Examination</th>
		                	<th>Exam</th>
		                	<th>View Exam Form</th>
		                	</tr>

					    	<?php 

					        // print_r($ArrEfId);
						    foreach ($ArrEfId as $key => $value)
						    {
					    		// get workflow auto id
					    		$ElgId = get_val("SELECT ElgId from ". TABLE_STUWRKFLWELGMASTER ." where WrkFlwId='3' and RgNo='$StuRgNo' AND SnNo='$ArrSnNo[$key]' AND ExmId='$ArrExamId[$key]' AND EmId='$ArrEfEmId[$key]' limit 1","ElgId");?>
						    	<tr>
			                        <td><b><?echo $value;?></b></td>

			                        <td><?echo $examination = get_val("SELECT ExmFullName from " . TABLE_DEFINE_EXM . " WHERE ExmId='$ArrExamId[$key]'","ExmFullName");?>
			                        </td>
			                        <td><?echo $ExamName = get_val("SELECT EmName from Exams WHERE EmId='$ArrEfEmId[$key]'","EmName");?></td>
									<td style="text-align:center">
			                           	<a href="ExamFormViewPdf.php?A=<?echo base64_encode($ElgId);?>&RgNo=<?=$StuRgNo;?>" target="_BLANK"><i class="fa fa-print" aria-hidden="true" style="font-size: 18px;"></i>
								    	</a>
			                        </td>
				                </tr>
						    	
						    <?	}	?>
					    </table> 
			        </div>
			      </div>
			    </div>
		 	</fieldset>
		<!-- Exam Details  -->
</div>

