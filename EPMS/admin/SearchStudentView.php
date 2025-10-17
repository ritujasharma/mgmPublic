<?php 
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$img_photo="height: 150px;width: auto;";
$img_sign="height: 70px;width: auto;";
$StuUniqId = base64_decode($_GET['uid']);
$StuId = base64_decode($_GET['stuid']);
$EntryStat = $_GET['ES'];
$StuStat = $_GET['StuStat'];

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
	<?
		//for sign and photo///
		$sqlProfSign="SELECT * from TabStuProfSign where StuUniqId='$StuUniqId' and StuSRgNotat='1' limit 1";
		$RessqlProfSign=fexecute($sqlProfSign);
		while($data=farray_fetch($RessqlProfSign))
		{
			extract($data);
		}

		//for personal details//
		$sqlStuPersonal="SELECT `StuWrkFlwMode` ,`StuFirstNameEng`, `StuFirstNameMar`, `StuMidNameEng`, `StuMidNameMar`, `StuLastNameEng`, `StuLastNameMar`, `StuMothNameEng`, `StuMothNameMar`, `StuFullNameEng`, `StuFullNameMar`, `StuGender`, `StuBirthDate`, `StuBirthPlace`, `StuMaritalStat`, `StuBloodGroup`, `StuMotherTongue`, `StuReligion`,`StuAge`, `StuAppNo`, `StuAdmDate` from TabStuPersonal where StuUniqId='$StuUniqId' and StuId='$StuId' and StuStat='1' limit 1";
		$RessqlStuPersonal=fexecute($sqlStuPersonal);
		while($data=farray_fetch($RessqlStuPersonal))
		{
			extract($data);
		}

		$date=date("d-m-Y", strtotime($StuBirthDate));
		$StuProfFile=get_val("SELECT StuProfFile from TabStuProfSign where StuUniqId='$StuUniqId' and StuId='$StuId' limit 1","StuProfFile");
		$StuSignFile=get_val("SELECT StuSignFile from TabStuProfSign where StuUniqId='$StuUniqId' and StuId='$StuId'limit 1","StuSignFile");
		$StuGender=get_val("SELECT CdDesc from  codes where CdCode='$StuGender' and CdType='SX' limit 1","CdDesc");
		$StuMaritalStat=get_val("SELECT CdDesc from  codes where CdSeq='$StuMaritalStat' and CdType='RL' limit 1","CdDesc");
		$StuBloodGroup=get_val("SELECT CdDesc from  codes where CdSeq='$StuBloodGroup' and CdType='BLD_GRP' limit 1","CdDesc");
		$StuMotherTongue=get_val("SELECT LangName from  LanguageMaster where LangId='$StuMotherTongue' limit 1","LangName");
		$StuReligion=get_val("SELECT ReligionName from  ReligionMaster where ReligionId='$StuReligion' limit 1","ReligionName");
		$photo="../uploads/".$StuUniqId."/".$StuProfFile;//die();
		$sign="../uploads/".$StuUniqId."/".$StuSignFile;//die();

		//contact details
		$sqlStuAddress="SELECT `StuAddrId`, `StuUniqId`, `StuRgNo`, `StuMobNo`, `StuLandNo`, `StuEmailId`, `StuNationality`, `StuDomicile`, `StuRegion`, `StuAddrC`, `StuCountryC`, `StuStateC`, `StuDistrictC`, `StuTehsilC`, `StuCityC`, `StuPinC`, `StuSameAddr`, `StuAddrP`, `StuCountryP`, `StuStateP`, `StuDistrictP`, `StuTehsilP`, `StuCityP`, `StuPinP` from  TabStuAddress where StuUniqId='$StuUniqId' and StuId='$StuId' and StuStat='1' limit 1";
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
		// $sqlStuAcademic="SELECT `StuUniqId`, `StuRgNo`, `StuAdmType`, `StuAcadFacId`, `StuAcadCoLvl`, `StuAcadCoId`, `StuAcadBrId`, `StuAcadEmId`, `StuAcadCgId` from  TabStuAcademic where StuUniqId='$StuUniqId' and StuId='$StuId' and StuStat='1' limit 1";
		// $ResStuAcademic=fexecute($sqlStuAcademic);
		// while($data=farray_fetch($ResStuAcademic))
		// {
		// 	extract($data);
		// }
		// $StuAdmType=get_val("SELECT CdDesc from  codes where CdSeq='$StuAdmType'  and CdType='DAdmTyp' limit 1","CdDesc");
		// $StuAcadFacId=get_val("SELECT FcDesc from Faculty where CfFacId='$StuAcadFacId' limit 1","FcDesc");
		// $StuAcadCoLvl=get_val("SELECT LevelName from CtCourseLevel where LevelId='$StuAcadCoLvl' limit 1","LevelName");
		// $StuAcadCoId=get_val("SELECT CoName from Courses where CfCoId='$StuAcadCoId' limit 1","CoName");
		// $StuAcadBrId=get_val("SELECT branch_name from branch where CfBrId='$StuAcadBrId' limit 1","branch_name");
		// $StuAcadEmId=get_val("SELECT EmName from Exams where EmId='$StuAcadEmId' limit 1","EmName");
		// $StuAcadCgId=get_val("SELECT CgName from Colleges where CgId='$StuAcadCgId' limit 1","CgName");

		//for Reservation Details//
		$sqlReservation="SELECT `StuResId`, `StuUniqId`, `StuRgNo`, `StuConstiCate`, `StuConstiSubCate`, `StuCaste`, `StuSubCaste`, `StuAdmCate`, `StuAdmQuota`, `StuCasteCert`, `StuCasteValCert`, `StuNonCrmCert`, `StuNonCrmValDt`, `StuMinority`, `StuPhyHand`, `StuOrphan`, `StuSocialRes`, `StuOrphanType`,`StuInHouse` FROM `TabStuReservation` where StuUniqId='$StuUniqId' and StuId='$StuId' and StuStat='1' limit 1";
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
		$sqlExtraInfo="SELECT `StuExtraId`, `StuUniqId`, `StuRgNo`, `StuOrgDonate`, `StuVoteId`, `StuAadhaarNo`, `StuPanNo`, `StuPassPort`, `StuFromDate`, `StuToDate`, `StuPhyHand`, `StuPrevUnivType`, `StuOrphan`, `StuHostelAccod`, `StuDriLiceNo`, `StuFmlyInc` FROM `TabStuExtraInfo` where StuUniqId='$StuUniqId' and StuStat='1' and StuId='$StuId' limit 1 ";
		$ResExtraInfo=fexecute($sqlExtraInfo);
		while($data=farray_fetch($ResExtraInfo))
		{
			extract($data);
		}
		$expFromDate = explode("-", $StuFromDate);
		$StuFromDate = $expFromDate[2].'-'.$expFromDate[1].'-'.$expFromDate[0];

		$expToDate = explode("-", $StuToDate);
		$StuToDate = $expToDate[2].'-'.$expToDate[1].'-'.$expToDate[0];
		?>

		<!-- Form Display Start -->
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
								<td colspan="4"><b>Application Date (अर्जाची तारीख) : </b><?=$StuAdmDate;?></td>
							</tr>
							<tr>
								
								<td colspan="2">
									<b>RG No / PRN No :&nbsp;</b>
										<?

											$CfIsProv=get_val("SELECT CfIsProv from icrregnforms where RgNo='$StuRgNo' limit 1","CfIsProv");
											$PROV_PRN_IDENTIFIER='';

											if(SHOW_PROV_PRN_IDENTIFIER=='True' and $CfIsProv=='Y')
											{
											    $PROV_PRN_IDENTIFIER=PROV_PRN_IDENTIFIER;
											}

											if($StuRgNo=='')
											{
												$StuRgNo="-";
											}
											else
											{
												if (!empty($PROV_PRN_IDENTIFIER))
												{
													echo $PROV_PRN_IDENTIFIER.$StuRgNo;
												}
												else
												{
													echo $StuRgNo; 
												}
											
											}									
											
											
										?>
								</td>
								<!-- <td colspan="2">
									<b>Application ID (अर्ज क्रमांक) :&nbsp;</b>
									<?=$StuAppNo;?>
								</td> -->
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
								<td colspan="2"><? echo strtoupper($StuMothNameEng)?> (<? echo $StuMothNameMar;?>)</td>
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
				                          <td colspan="2">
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
				                          <td colspan="2">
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
				    <!-- <div class="panel panel-default">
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
				    </div> -->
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
					                    <td colspan="2"><b>Constitutional Category : </b><? echo $StuConstiCate; ?></td>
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
										<td>
											<b>Are You Applying For In House Quota? : </b> 
											<?
											if ($StuInHouse == 0) {
												echo "No";
											}else{
												echo "Yes";
											}

											?>
										</td>
										<td ><b>Minority : </b>
											<? 
											if ($StuMinority == '') {
												echo 'No';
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
													echo $StuPhyHand = 'No';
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
						                ?><th>College Name</th><?
						            }?>
						            <th>Course Name</th>
						            <th style="text-align:center;">Pass Year</th>
						            <th>Registration No.</th>
						            <th>Seat No.</th>
						            <th style="text-align:center;">Obtained Marks</th>
						            <th style="text-align:center;">Total Marks</th>
						            <th style="text-align:center;">Grade</th>
						            <th style="text-align:center;">Percentage</th>
						            <th style="text-align:center;">Class</th>
						            <!-- <th style="text-align:center;">Subject Name</th> -->
						            <th style="text-align:center;">Place</th>
						            <th style="text-align:center;">Document</th>
						            <th style="text-align:center;">Action</th>
						        </tr>
						    </thead>
						    <tbody>
						    <?
						    	//$StuId = get_val("SELECT StuId FROM TabStuQualification WHERE StuUniqId='$StuUniqId'","StuId");
						        $ArrLockForStudLogin=$_SESSION['ArrLockForStudLogin'];
						        $LogInWrkFlwPid=$_SESSION['LogInWrkFlwPid'];
						        $ArrStuQualificationFields=['StuQualId', 'StuQualLvl', 'StuQualStr', 'StuQualUni', 'StuQualName', 'StuQualPassYr', 'StuQualRgNo', 'StuQualSeatNo', 'StuQualMarksObt', 'StuQualMarksTot', 'StuQualPercent', 'StuQualClass','StuQualGrade','StuQualSubjName','StuQualPlace','StuQualDoc','StuQualClg'];
						        $SqlTabStuQualification="SELECT `" . implode($ArrStuQualificationFields, "`, `") . "` FROM `TabStuQualification` WHERE `StuUniqId`='$StuUniqId' AND `StuStat`='1' AND `EntryStat`='E' and StuId='$StuId'";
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
						            $StuQualClass=get_val("select CdDesc from codes where CdId='$StuQualClass' and CdType='ClTTPE' limit 1","CdDesc");
						            $StuQualGrade=get_val("select CdDesc from codes where CdId='$StuQualGrade' and CdType='GRD' limit 1","CdDesc");
						            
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
						            <td><? echo $StuQualRgNo; ?></td>
						            <td><? echo $StuQualSeatNo; ?></td>
						            <td style="text-align:center;"><? echo $StuQualMarksObt; ?></td>
						            <td style="text-align:center;"><? echo $StuQualMarksTot; ?></td>
						            <td style="text-align:center;"><? echo $StuQualGrade; ?></td>
						            <td style="text-align:center;"><? echo $StuQualPercent; ?></td>
						            <td style="text-align:center;"><? echo $StuQualClass; ?></td>
						            
						            <!-- <td style="text-align:center;"><? //if(empty($StuQualSubjName)){ echo "-";}else{echo $StuQualSubjName;} ?></td> -->
						            <td><? echo $StuQualPlace; ?></td>
						            <td style="text-align:center;"><?
						            $DocFile="../uploads/".$StuUniqId."/".$StuQualDoc;
						            
						            if($StuQualDoc!='' and file_exists($DocFile))
						            {?>
						              <a href="#" class="ModalDocumentViewerEdu" style="color:green; text-decoration:none;" data-toggle="modal" data-target="#ModalViewEdu<? echo $StuQualId; ?>" data-prod-id="<? echo $StuQualDoc; ?>" data-id="<? echo "../uploads/".$StuUniqId."/".$StuQualDoc; ?>" title="View Document">
						                View
						                </a><?
						            }?></td>
						            
						        </tr> 
						        <div id="ModalViewEdu<? echo $StuQualId; ?>" class="modal fade" role="dialog">
						        <div class="modal-dialog" style="left:auto !important; width:80% !important; height:70% !important; padding-top:0px;">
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
						    <?
						        }
						    ?>
						    </tbody>
						</table>
				        </div>
				      </div>
				    </div>
				    <!-- Qualification Details-->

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

					       	$SqlUpDocId="SELECT StuFileDocId from TabStuDocument where StuUniqId='$StuUniqId' and StuFileName!='' and StuDocRmkStat='0' and StuStat='1'and StuId='$StuId' ";
					        $SqlCtListDoc="SELECT DocName,DocId FROM `CtListDoc` WHERE DocId in($SqlUpDocId) and `DocIsDel`='0' ORDER BY `DocOrder`";
					        $ResCtListDoc=fexecute($SqlCtListDoc);
					        $Count=0;

					        while($RowCtListDoc=farray_fetch($ResCtListDoc))
					        {
					            extract($RowCtListDoc);

					            
					            $DocNameDB = get_val("SELECT StuFileName from TabStuDocument where StuUniqId='$StuUniqId' AND StuFileDocId='$DocId' and StuId='$StuId' ","StuFileName");
					    		?>	
								<?php 
								if ($DocNameDB == 0 || $DocNameDB == 1)
								{	?>
									<ul>
										<?php if ($DocNameDB != 0) { ?>
					            		<li>
					            			<?echo $DocName;?>
					            			<!-- <input type="checkbox" <?=$checked;?> disabled> -->
					            		</li>
					            		<?php } ?>
					            	</ul> <? 
								}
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

				    <!-- Payment Status -->
				    <div class="panel panel-default">
				      <div class="panel-heading">
				        <h4 class="panel-title">
				          <a data-toggle="collapse" data-parent="#accordion" href="#collapse9_<?=$StuId;?>">
				          Payment Status</a>
				        </h4>
				      </div>
				      <div id="collapse9_<?=$StuId;?>" class="panel-collapse collapse">
				        <div class="panel-body">
							<table class="table table-bordered">
					    <tbody>
					    	<tr>
					    	<td>
					    		<?php 
					    			$GetPayStatus = get_val("SELECT StudReqPayStat FROM PreAdmStudRequest WHERE StudReqStuId='$StuId' AND StudReqUniqId='$StuUniqId'","StudReqPayStat"); 
									$GetPayStatusPR = get_val("SELECT PaymentStat FROM PaymentResponse WHERE StuId='$StuId' AND UniqId='$StuUniqId'","PaymentStat");
									if ($GetPayStatus == 1)
									{
										?><h4 style="color: green;">Paid</h4><?
									}
									else
									{
										?><h4 style="color: red;">Pending</h4><?
									}
					    		?>
						  	</td>
						  	</tr> 
							
					    </tbody>
						</table>
						
				        </div>
				      </div>
				    </div>
				    <!-- Payment Status -->

				    <!-- Admission Preference -->
				    <div class="panel panel-default">
				      <div class="panel-heading">
				        <h4 class="panel-title">
				          <a data-toggle="collapse" data-parent="#accordion" href="#collapse10_<?=$StuId;?>">
				          Admission Prefrences List</a>
				        </h4>
				      </div>
				      <div id="collapse10_<?=$StuId;?>" class="panel-collapse collapse">
				        <div class="panel-body">
							<table width="100%" class="table table-bordered">
								<thead>
							    <tr>
							        <th colspan="3" align="left">Admission Prefrences List (प्रवेश प्राधान्य यादी):</th>
							    </tr>
							    <tr>
							        <? 
							            $StuAdmModeName=get_val("SELECT AdmModeName from `AdmModeConfig` where AdmModeStat='1' and AdmModeType='2' and AdmModeId in (SELECT CShAdmModeId FROM `CoSchedules` where CShSnNo='1' and CShStatus>='1')","AdmModeName"); 
							        ?>
							        <th colspan="3" align="left"><?= $StuAdmModeName; ?></th>
							    </tr>   
							        <tr>
							            <th>Course</th>
							            <th>Branch</th>
							            <th>College</th>
							        </tr>
							    </thead>
							    <tbody>
							        <?
							        $SqlAdmPref="SELECT AdmModeName, AdmModeId from `AdmModeConfig` where AdmModeStat='1' and AdmModeType='2' and AdmModeId in (SELECT CShAdmModeId FROM `CoSchedules` where CShSnNo='1' and CShStatus>='1')";
							        $ResAdmPref=fexecute($SqlAdmPref);
							        $Count=0;
							        while($RowAdmPref=farray_fetch($ResAdmPref))
							        {
							            extract($RowAdmPref);   
							            $SqlPref="SELECT * from PreAdmStudPref WHERE `StudPrefUniqId`='$StuUniqId' AND `StudPrefStat`='1' AND `EntryStat`='E' and StudPrefAdmModeId='$AdmModeId'";
							            $ResPref=fexecute($SqlPref);
							            while($RowPref=farray_fetch($ResPref))
							            {
							                extract($RowPref);

							                $StuCoName=get_val("select CoName from Courses where CfCoId='$StudPrefCoId' limit 1","CoName");
							                $StuBrName=get_val("select branch_name from branch where CfBrId='$StudPrefBrId' limit 1","branch_name");
							                $StuCgName=get_val("select CgName from Colleges where CgId='$StudPrefCgId' limit 1","CgName");
							                ?>
							                <tr>
							                    <td><?= $StuCoName; ?></td>
							                    <td><?= $StuBrName; ?></td>
							                    <td><?= $StuCgName; ?></td>
							                </tr>
							                <?
							            }
							        }
							        ?>
							        
							    </tbody>
							</table>
				        </div>
				      </div>
				    </div>
				    <!-- Admission Preference -->
					<div class="col-md-2" id="DivUnlock1">
							<? $UnLockPara=base64_encode("|".$StuId."|".$GetPayStatus."|".$GetPayStatusPR."|".$StuWrkFlwMode."|".$StuUniqId."|".$EntryStat."|".$StuStat);?>
							<input class="btn btn-SUCCESS btn-sm" type="button" name="AllowEdit" id="AllowEdit" value="Unlock Profile" style="margin-top:22px; width:100%;" onclick='ajax_combo3("SearchStudentSave.php","#FormView","#DisMsg","",".body_overlay","AllowEdit","<? echo $UnLockPara;?>")';  >
					</div>
					
					<div class="col-md-2">
						<button class="btn btn-danger" onclick="window.close();" style="margin-top:22px; width:100%;">Close</button>
					</div>
				</div>
			</fieldset>
		<!-- Form Display End -->

		<!-- Unlock Message -->
		<div id="DisMsg"></div>
</div>
</body>
<?
if ($GetPayStatus == 1)
{
	?><script>$('#AllowEdit').val("Unlock Document Tab");</script><?
}
else
{
	?><script>$('#AllowEdit').val("Unlock Complete Profile");</script><?
}
?>
<br>
</html>