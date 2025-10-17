<?php 
ob_start();
date_default_timezone_set("Asia/Kolkata");
$date=date("d-m-y h:i:s A");
include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4','','',10,10,15,10,10,1);
$mpdf->SetDisplayMode('fullpage');
$mpdf->useSubstitutions = false; 
$mpdf->simpleTables = true;
$mpdf->setFooter("|Page {PAGENO} of {nb}|Print Date: $date"); 
extract($_POST);
$sel_level = $_REQUEST['sel_lvl'];
$LevelDesc=get_val("select LevelDesc from CtCourseLevel where LevelId='$sel_level' limit 1","LevelDesc");

$sql="select * from " . TABLE_ICRREGN . " where FormNo='$FormNo'";
$result=fexecute($sql);
$i=0;
while($fetch=farray_fetch($result))
{
	extract($fetch);

	$SqlSession="select SnYear as session,SnSrNo as GetSnSrNo from " . TABLE_SESSION . " where  SnNo='$BatchNo' limit 1";
	$ResSqlSession=fexecute($SqlSession);
	$SessionData=farray_fetch($ResSqlSession);
	extract($SessionData);

	$SqlCourse="select CfLevelId as LevelId,CoName as Course_name from ". TABLE_COURSES ." where CfCoId='$CfCoId' limit 1";
	$ResSqlCourse=fexecute($SqlCourse);
	$CourseData=farray_fetch($ResSqlCourse);
	extract($CourseData);

	$SqlCollege="select CfCgType as clg_type,CgName as Clg_name from " . TABLE_COLLEGE . " where CgCode='$CgCode' limit 1";
	$ResSqlCollege=fexecute($SqlCollege);
	$CollegeData=farray_fetch($ResSqlCollege);
	extract($CollegeData);

	$faculty=get_val("select FcDesc from Faculty where CfFacId='$CfFcId' limit 1","FcDesc");

	if ($Sex=='M') {	$gender="Male";}elseif ($Sex=='F') {	$gender="Female";}
	
	$PhyHand=get_val("select CdDesc from ". TABLE_CODES ." where CdCode='$PHand' and CdType='OTHER' limit 1","CdDesc");
	$quota_type=get_val("select QuotaName from ". TABLE_QUOTA." where QuotaId='$CfQuotaId' limit 1","QuotaName"); 
	$domicile=get_val("select CdDesc from ". TABLE_CODES ." where CdCode='$CfDomicile' and CdType='DO' limit 1","CdDesc");
	$CfState=get_val("select StateName from ". TABLE_STATE ." where StateId='$CfState' limit 1","StateName");
	$Country=get_val("select CountryName from ". TABLE_COUNTRYMASTER ." where CountryId='$Country' limit 1","CountryName");
	$Nation1=$fetch['Nation']; 

	if ($Nation1=='IN') {	$Nation="Indian";}else{	$Nation="Other";}
	if ($CfCastCert=='1') {	$CfCastCert="Yes";}else{	$CfCastCert="No";}
	if ($CfCastVal=='1') {	$CfCastVal="Yes";}else{	$CfCastVal="No";}
	if ($CfCrmLayr=='1') {	$CfCrmLayr="Yes";}else{	$CfCrmLayr="No";}
	if ($CfOrgDonate=='1') {	$Organ_donate="Yes";}elseif ($CfOrgDonate=='0') {	$Organ_donate="No";} 
	$CfSpRules1= implode(',',array_filter(explode('|',$CfSpclRes))); 
	$cet_type1=$fetch['CfCetType'];
	
	$cet_type=get_val("select EntShName from ".TABLE_EntranceExm." where SnNo='$BatchNo' and SnSrNo='$CfSnSrNo' and FacId='$CfFcId' and CfCoId='$CfCoId' limit 1","EntShName");
	if(empty($cet_type))
	{
	    $PrevSnNo=get_val("select SnNo from ".TABLE_EntranceExm." where SnSrNo < '$GetSnSrNo' and FacId='$CfFcId' and CfCoId='$CfCoId' order by EntId desc limit 1","SnNo");
	    $cet_type=get_val("select EntShName from ".TABLE_EntranceExm." where SnNo='$PrevSnNo' and FacId='$CfFcId' and CfCoId='$CfCoId' limit 1","EntShName"); 
	}
	if($LevelId=='3' or $LevelId=='8') ///fellow  n pg form md
	{
	    $note="Full Name of the Candidate (<span style='font-size:10px;'>As Per Last Degree Acquired</span>)";
		$LableCat="";
		 
	}else  //ug form mbbs
	{
	    $note="Full Name of the Candidate (<span style='font-size:10px;'>As Per 12th Marksheet</span>).";
	    $LableCat="";
	}
	
	$SqlCast="select CatName,CatId from ". TABLE_CATEMASTER ." WHERE CatId in ('$Caste','$CfAdmiCate','$SubCatId')";
	$ResSqlCast=fexecute($SqlCast); $CasteMaster=array();
	while($DataCast=farray_fetch($ResSqlCast))
	{
		extract($DataCast);
		$CasteMaster[$CatId]=$CatName;
	}
	$catName=$CasteMaster[$Caste];
	$AdmcatName=$CasteMaster[$CfAdmiCate];
	$SubcatName=$CasteMaster[$SubCatId];
}
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="UTF-8">
	<style type="text/css">	
		table thead tr th 
		{
			padding: 6px;
			font-size:11px;
		}
		table  tr td {
			padding: 6px;
			font-size:12px;
		}
		h2{ text-align: center; }
		.tdclass{	border-collapse: collapse; border-top: solid 1px black; border-bottom: solid 1px black;border-right: solid 1px black;}
	</style>
</head>
<body>
	<div style="border: 2px solid black;">
		<!-- Changes Made For Improving Header = Start... -->
		<table style="width: 100%;">
			<tr>
				<td width="10%">
					<img src="../shared/images/logo.png" height="75" width="100" class="img" class="img-responsive">
				</td>
				<td align="left" colspan="0" width="90%">
					<div style="padding-bottom:05px !important;font-size:21px;font-family: mangal;">महाराष्ट्र आरोग्य विज्ञान विद्यापीठ, नाशिक</div>
					<div style="padding-bottom:05px !important;font-size:18x;">MAHARASHTRA UNIVERSITY OF HEALTH SCIENCES, NASHIK</div>
					<div style="padding-bottom:05px !important;font-size:13px;font-family: mangal;">दिंडोरी रोड,म्हसरूळ, नाशिक ४२२००४</div>
					<div style="padding-top:05px !important;font-size:12px;">Dindori Road, Mhasrul, Nashik - 422004</div>
				</td>
			</tr>
		</table>

		<table style="border-collapse: collapse; border-top: solid 1px black; border-bottom: solid 1px black;" width="100%">
			<tr>
				<td colspan="3" align="center" style="border-collapse: collapse; border-bottom: solid 1px black;"><b>APPLICATION FORM FOR REGISTRATION AND ELIGIBILITY OF <?echo $LevelDesc; ?></b></td>
			</tr>
			<tr>
				<td style="border-collapse: collapse; border-right: solid 1px black;"><b>Academic Year : </b><? echo $session;?></td>
				<td style="border-collapse: collapse; border-right: solid 1px black;"><b>Faculty : </b> <? echo $faculty;?></td>
				<td><b>Course : </b><? echo "(". $Course_name . ")" ; ?></td>
			</tr>
		</table>

		<table border="0" style=" border-collapse: collapse; width: 100%;">
			<tr>
				<td class="tdclass"><? echo ++$i."."; ?></td>
				<td class="tdclass" width="28%"><? echo $note;?></td>
				<td colspan="8" class="tdclass"><? echo strtoupper($CfLastName." ".$Name." ".$Father);?></td>
				<td rowspan="3" colspan="2" align="center" class="tdclass"><img src="../images/white.png" style="height: 120px; border: solid 1px black;"><div>Attested By Dean / Principal</div></td>
			</tr>
			<tr>
				<td class="tdclass"><? echo ++$i."."; ?></td>
				<td class="tdclass">Mother's Name <span style="font-size: 10px;">(First)</span></td>
				<td colspan="8" class="tdclass"><? echo strtoupper($Mother);?></td>
			</tr>
			<tr>
				<td class="tdclass"><? echo ++$i."."; ?></td>
				<td class="tdclass">Full Name Of The Candidate in Devnagari <span style="font-size: 10px;">(Marathi)</span></td>
				<td colspan="8" style="font-family: mangal;" class="tdclass"><? echo $CfLnameMar." ".$CfFnameMar." ".$CfMnameMar;?></td>
			</tr>
			<tr> 
				<td class="tdclass"><? echo ++$i."."; ?></td>
				<td class="tdclass">Name of College</td>
				<td colspan="10" class="tdclass"><? echo $Clg_name; ?></td>
			</tr>
			
			<tr>
				<td class="tdclass"><? echo ++$i."."; ?></td>
				<td class="tdclass">Date Of Admission</td>
				<?$c_CfAdmiDate=date("d/m/Y", strtotime($CfAdmiDate)); ?>
				<td colspan="10" class="tdclass"><? echo $c_CfAdmiDate; ?></td>
			</tr>
			<?if($LevelId=='3' or $LevelId=='8'){?>
			<tr>
				<td class="tdclass"><? echo ++$i."."; ?></td>
				<td class="tdclass">Date of Joining to the Course</td>
				<?$CfJoinDate=date("d/m/Y", strtotime($CfJoinDate)); ?>
				<td colspan="10" class="tdclass"><? echo $CfJoinDate; ?></td> 
			</tr>
			<?} ?>
			<!--Address -->
			<tr>
				<td class="tdclass"><? echo ++$i."."; ?></td>
				<td class="tdclass">Address For Correspondence with pincode</td>
				<td colspan="10" class="tdclass"><? echo $Addr1; ?></td>
			</tr>
			<tr>
				<td class="tdclass"><? echo ++$i."."; ?></td>
				<td class="tdclass">Email ID</td>
				<td colspan="10" class="tdclass"><? echo $EMail; ?></td>
			</tr>
			<!-- mobile -->
			<tr>
				<td class="tdclass"><? echo ++$i."."; ?></td>
				<td class="tdclass">Mobile No</td>
				<td colspan="10" class="tdclass"><? echo $Mobile; ?></td>
			</tr>
			<tr>
				<td class="tdclass"><? echo ++$i."."; ?></td>
				<td class="tdclass">Gender</td>
				<td colspan="10" class="tdclass"><? echo $gender; ?></td>
			</tr>
			<tr>
				<td class="tdclass"><? echo ++$i."."; ?></td>
				<td class="tdclass">Date of Birth (Date/Month/Year)</td>
				<?$c_BirthDate=date("d/m/Y", strtotime($BirthDate)); ?>
				<td colspan="10" class="tdclass"><? echo $c_BirthDate; ?></td>
			</tr>
			<tr>
				<td class="tdclass"><? echo ++$i."."; ?></td>
				<td class="tdclass">Birth Place</td>
				<td colspan="10" class="tdclass"><? if(!empty($BirthPlace)){echo $BirthPlace; }else{echo "NA";}?></td>
			</tr>
			<tr>
				<td class="tdclass"><? echo ++$i."."; ?></td>
				<td class="tdclass">Nationality</td>
				<td class="tdclass" colspan="10"><? echo $Nation; ?></td>
			</tr>
			<tr>
				<td class="tdclass"><? echo ++$i."."; ?></td>
				<td class="tdclass">Country</td>
				<td class="tdclass" colspan="10"><? echo $Country; ?></td>
			</tr>
			<tr>
				<td class="tdclass"><? echo ++$i."."; ?></td>
				<td class="tdclass">Domicile </td>
				<td class="tdclass" colspan="10"><? echo $domicile; ?></td>
			</tr>
			<tr>
				<td class="tdclass"><? echo ++$i."."; ?></td>
				<td class="tdclass">State</td>
				<td class="tdclass" colspan="10"><? echo $CfState; ?></td>
			</tr>
			<tr>
				<td class="tdclass"><? echo ++$i."."; ?></td>
				<td class="tdclass">Aadhar Card No</td>
				<td colspan="10" class="tdclass"><? echo $Aadhar; ?></td>
			</tr>
			<tr>
				<td class="tdclass"><? echo ++$i."."; ?></td>
				<td class="tdclass">Voter Id No</td>
				<td colspan="10" class="tdclass"><? echo $CfVoterId; ?></td>
			</tr>
			<tr>
				<td class="tdclass"><? echo ++$i."."; ?></td>
				<td class="tdclass">Constitutional Category of the Student</td>
				<td class="tdclass" colspan="10"><? echo $catName; ?></td>
			</tr>
			<tr>
				<td class="tdclass"><? echo ++$i."."; ?></td>
				<td class="tdclass">Sub-Caste of Candidate</td>
				<td class="tdclass" colspan="10"><? echo $SubcatName; ?></td>
			</tr>
			<tr>
				<td class="tdclass"><? echo ++$i."."; ?></td>
				<td class="tdclass">Constitutional Category of Admission</td>
				<td class="tdclass" colspan="10"><? echo $AdmcatName; ?></td>
				
			</tr>
			<?if($LevelId!='8'){?>
				<tr>
					<td class="tdclass"><? echo ++$i."."; ?></td><td class="tdclass">Quota</td><td class="tdclass" colspan="10"><? echo $quota_type; ?></td>
				</tr>
				<?if(!empty($IsNRI))
				{?>
					<tr>
						<td class="tdclass"><? echo ++$i."."; ?></td><td class="tdclass">Is-NRI</td><td class="tdclass" colspan="10"><? if($IsNRI=='1'){ echo "Yes";}else{ echo "No";}?></td>
					</tr><?
				}
			} ?>
			<?if($LevelId=='3' or $LevelId=='8'){?>
			<tr>
				<td class="tdclass"><? echo ++$i."."; ?></td>
				<td class="tdclass">Central/State Council Permanent RgNo</td>
				<td class="tdclass" colspan="10"><? echo $CntCouncilRgNo; ?></td>
			</tr> 
			<tr>
				<td class="tdclass"><? echo ++$i."."; ?></td>
				<td class="tdclass">Central/State Council Permanent Valid Upto</td>
				<?$c_CntCouncilDate=date("d/m/Y", strtotime($CntCouncilDate)); ?>
				<td colspan="10" class="tdclass"><? echo $c_CntCouncilDate; ?></td>
            </tr> 
			<? }?>
			<tr>
				<td  class="tdclass"><? echo ++$i."."; ?></td>
				<td  class="tdclass">Details of <? echo $cet_type; ?> Examination</td>
				<td class="tdclass" colspan="10">Marks :<? echo $CfCetMk; ?><br>
				Percentile :<? echo $CfCetPer; ?>
				<br>Month & Year of Passing :<? echo $NeetYop; ?>
				</td>
				
			</tr>
			
			<?  if($LevelId!='8')
			{?>
				<tr>
					<td class="tdclass"><? echo ++$i."."; ?></td>
					<td class="tdclass">Special Reservation</td>
					<td class="tdclass" colspan="10">
						<?// $a=substr($CfSpRules,4); if($a==""){ echo "None";}//echo "Not Applicable";}
						//elseif($a!="")
						//{?>
							<!-- <input type="radio" name="def" value="def" <?if(strpos($CfSpRules,'DEF')!=false){?>checked="checked"<?}?> /> DEF&nbsp;&nbsp;
							<input type="radio" name="pwd" value="pwd" <?if(strpos($CfSpRules,'PWD')!=false){?>checked="checked"<?}?> /> PWD&nbsp;&nbsp;
							<input type="radio" name="ha" value="ha" <?if(strpos($CfSpRules,'HA')!=false){?>checked="checked"<?}?> /> HA&nbsp;&nbsp;
							<input type="radio" name="mkb" value="mkb" <?if(strpos($CfSpRules,'MKB')!=false){?>checked="checked"<?}?> /> MKB&nbsp;&nbsp;
							<input type="radio" name="others" value="others" <?if(strpos($CfSpRules,'OTH')!=false){?>checked="checked"<?}?> /> OTHERS --><?

						//}
							echo $CfSpRules1;?>
					</td>
				</tr>
				<tr>
					<td class="tdclass"><? echo ++$i."."; ?></td>
					<td class="tdclass">Willingness about organ donation after accident death for transplantation donor Card will be issued</td>
					<td class="tdclass" colspan="10"><? echo $Organ_donate; ?></td>
				</tr>
				<? if($LevelId=='3' or $LevelId=='8')
				{?>
					<tr>
						<td class="tdclass"><? echo ++$i."."; ?></td>
						<td class="tdclass">In-Service Quota,if any?</td>
						<td class="tdclass" colspan="10"><? if($InSrvcQuota=='1'){ echo "Yes";}else{ echo "No";}?></td>
					</tr>

				<?} 
				if($LevelId=='8')
				{?>
					<tr>
						<td class="tdclass"><? echo ++$i."."; ?></td>
						<td class="tdclass">In-Service Quota Type</td>
						<td class="tdclass" colspan="10"><? echo $InSrvcQuotaTyp; ?></td>
					</tr><?
				}
				if($LevelId=='3')
				{?>
				
					<tr>
						<td class="tdclass"><? echo ++$i."."; ?></td>
						<td class="tdclass">Last Degree Acquired From MUHS ?</td>
						<td class="tdclass" colspan="10"><? if($IsMuhsStud=='1'){ echo "Yes";}else{ echo "No";}?></td>
					</tr>
					<tr>
						<td class="tdclass"><? echo ++$i."."; ?></td>
						<td class="tdclass">If Acquired From MUHS ,College</td>
						<td class="tdclass" colspan="10"><? echo $CgName=get_val("select CgName from ".TABLE_COLLEGE." WHERE CfFcId='$CfFcId' and CgId='$MuhsClgId'","CgName");?></td>
					</tr>
					<tr>
						<td class="tdclass"><? echo ++$i."."; ?></td>
						<td class="tdclass">Internship Completed Date</td>
						<? 
						$c_InternCompDt=date("d/m/Y", strtotime($InternCompDt)); ?>
						<td colspan="10" class="tdclass"><? echo $c_InternCompDt; ?></td>
					</tr>
					<tr>
						<td class="tdclass"> <? echo ++$i."."; ?></td>
						<td class="tdclass">Bonded Student</td>
						<td class="tdclass" colspan="10"><? if($BondStud=='1'){ echo "Yes";}else{ echo "No";}?></td>
					</tr>
					<tr>
						<td class="tdclass"><? echo ++$i."."; ?></td>
						<td class="tdclass">Bonded Date</td>
						<?
						$c_BondDt=date("d/m/Y", strtotime($BondDt)); 
						if($c_BondDt=='01/01/1970'  AND $BondStud=='1' ){?>
							<td colspan="10" class="tdclass"><? echo NA; ?></td>
						<?}elseIF($BondStud=='1'){?>
						
						<td colspan="10" class="tdclass"><? echo $c_BondDt; ?></td>
						<?}?>
					</tr><? 
				}
			
				if($LevelId=='8' || $LevelId=='3'){
				}else
				{?>
					<tr>
						<td class="tdclass"><? echo ++$i."."; ?></td>
						<td class="tdclass">Marks in English</td>
						<td class="tdclass" colspan="10"><? echo $CfEngliMk; ?></td>
					</tr>
					<tr>
						<td class="tdclass"><? echo ++$i."."; ?></td>
						<td class="tdclass">Marks in Urdu / Arebic / Parshian</td>
						<td class="tdclass" colspan="10"><? echo $CfUrduMk; ?></td>
					</tr> 
					<tr>
						<td class="tdclass" rowspan="2"><? echo ++$i."."; ?></td>
						<td class="tdclass" rowspan="2">Marks</td>
						<td align="center" class="tdclass" colspan="3">Physics</td>
						<td align="center" class="tdclass" colspan="3">Chemistry</td>
						<td align="center" class="tdclass" colspan="3">Biology</td>
						<td align="center" class="tdclass">Total Marks</td>
					</tr> 
					<tr>
						<td align="center" class="tdclass" colspan="3"><? echo $CfPhyMk; ?></td>
						<td align="center" class="tdclass" colspan="3"><? echo $CfChemMk; ?></td>
						<td align="center" class="tdclass" colspan="3"><? echo $CfBioMk; ?></td>
						<td align="center" class="tdclass" colspan="3"><? echo $CfPcbMk; ?></td>
					</tr><? 
				}

				if(strpos($CfSpRules,'OTH')!=false)
				{?>
					<tr>
						<td class="tdclass"><? echo ++$i."."; ?></td>
						<td class="tdclass">Other Reservation Details</td>
						<td class="tdclass" colspan="10"><?if($CfOthRes==""){ echo "None";echo "Not Mentioned";}elseif($CfOthRes!=""){echo $CfOthRes;}?></td>
					</tr>	
				<?} 
			}?>
			
			<tr>
				<td class="tdclass"><? echo ++$i."."; ?></td>
				<td class="tdclass">Physically Handicapped</td>
				<td colspan="10" class="tdclass"><? echo $PhyHand; ?></td>
			</tr>
			
			<tr><td></td><td></td></tr>
			<tr>
				<td class="tdclass"><? echo ++$i."."; ?></td>
				<td class="tdclass">Do you have Caste Certificate?</td>
				<td class="tdclass" colspan="10"><? echo $CfCastCert; ?></td>
			</tr>
			<tr>
				<td class="tdclass"><? echo ++$i."."; ?></td>
				<td class="tdclass">Do you have Caste Validity Certificate?</td>
				<td class="tdclass" colspan="10"><? echo $CfCastVal; ?></td>
			</tr>
			<tr>
				<td class="tdclass"><? echo ++$i."."; ?></td>
				<td class="tdclass">Do You Have Non Creamy Layer Certificate?</td>
				<td class="tdclass" colspan="10"><? echo $CfCrmLayr; ?></td>
			</tr>
			<? if($LevelId!='3' or $LevelId!='8')
			{?>
				<tr>
					<td class="tdclass"><? echo ++$i."."; ?></td>
					<td class="tdclass">Name of HSC / CBSC / ICSE Board</td>
					<td class="tdclass" colspan="10"><? echo $CfBoardName; ?></td>
				</tr><? 
			}?>
			<tr>
				<td class="tdclass"><? echo ++$i."."; ?></td>
				<td class="tdclass">Other Details</td>
				<td class="tdclass" colspan="10"><?if($CfOthDetails==""){echo "Not Mentioned";}else{echo $CfOthDetails;}?></td>
			</tr>
			
			<? 
			$SqlList="select LevelId as StuLevelId,CfCoId as StuCfCoId,QualPassYr,QualCompDt,`QualId`,`QualUniv`,`QualRgNo`,`UniqId`,`FormNo`,`EntryTime`, `QualiMarks`, `QualiPerc` from CtStudQual where UniqId='$uniq_id' and FormNo='$FormNo'";
			$reslist=fexecute($SqlList);
			$chkcount=mysqli_num_rows($reslist);
			$rowcount=$chkcount+1;
			if($chkcount > 0 )
			{?>
				<tr>
					<td class="tdclass" rowspan="<? echo $rowcount;?>"><? echo ++$i."."; ?></td>
					<td class="tdclass" colspan="11" >Qualifications :</td>
				</tr>

				<tr>
					<td class="tdclass" colspan="11">
						<table style="border-collapse: collapse; border-top: solid 1px black; border-bottom: solid 1px black;" width="100%">
							<tr style="font-weight: bold;">
								<td class="tdclass" style="border-left: solid 1px black;"> Sr.No </td>
								<td class="tdclass"> Examination </td>
								<td class="tdclass">Subject / Course </td>
							
								<td class="tdclass">Internship completion Date </td>
								<td class="tdclass">Registration No</td>
								<td class="tdclass">Name Of the University </td>
								<td class="tdclass">Month & Year of Passing </td>
							</tr><?
							$c=1;
							while($row=farray_fetch($reslist))
							{
								extract($row);
								$ExamiName=get_val("SELECT FcDesc FROM `Faculty` where CfFacId='$StuLevelId' limit 1","FcDesc");
								$CoName=get_val("SELECT  CoName FROM `Courses` where CfCoId='$StuCfCoId' limit 1","CoName");

								if (strpos($QualPassYr, '|') !== false) 
								{
									$ExploArr=array_filter(explode("|", $QualPassYr));
									$CdCode=$ExploArr[1];
									$QualPassYr=get_val("SELECT CdDesc FROM `codes` WHERE `CdType` ='SN' and CdCode='$CdCode' limit 1","CdDesc"); 
									$QualPassYr=$QualPassYr." (".$ExploArr[2]. " )";
				            	}?>
								<tr>
									<td class="tdclass" align="center" style="border-left: solid 1px black;"><? echo $c++; ?></td>
									<td class="tdclass"><? echo $ExamiName; ?></td>
									<td class="tdclass"><? echo $CoName; ?></td>
								
									<td class="tdclass"><? if($QualCompDt=='0000-00-00'){echo "NA";}else{echo date("d/m/Y", strtotime($QualCompDt));  }?></td>
									<td class="tdclass"><? if(empty($QualRgNo)){echo "NA";}else{echo $QualRgNo;}?></td>
									<td class="tdclass"><? echo $QualUniv; ?></td>
									<td class="tdclass"><? if(empty($QualPassYr)){echo "NA";}else{echo $QualPassYr;}?></td>   
								</tr><?
				        	}?>
						</table>
					</td>
				</tr><? 
			}?>
		</table>

		<!--<p style="float:right;border-top: 1px solid black; font-size: 10px;">Print Date:<?//echo $date; ?></p>--> 
		<!--  <pagebreak> --><br><!-- <br><br>  -->
		<p>Checklist Of Documents:-</p>
		<!-- <div class="row table responsive"> -->
		<table align="center" style=" border-collapse: collapse;" width="100%" class="table responsive" border='1'>
			<tr style="font-size:8px;">
				<th style="text-align:center;" width="10%">Sr No.</th>
				<th style="text-align:left;" width="20%">Document Name</th>
				<th width="10%" style="text-align:center;">Status</th>
				<th width="20%">Remark</th>
			</tr>
			<?
			$SqlDocUpload="SELECT DocId,FileName,Remark FROM `doc_upload` where  FormNo='$FormNo' and uniq_id='$UniqId' order by DocId";
			$ResSqlDocUpload=fexecute($SqlDocUpload); 
			unset($DocUploadId); $DocUploadRemark=array(); $DocUploadFileName=array();
			while($DataResSqlDocUpload=farray_fetch($ResSqlDocUpload))
			{
				extract($DataResSqlDocUpload);
				$DocUploadId[]=$DocId;
				$DocUploadFileName[$DocId]=$FileName;
				$DocUploadRemark[$DocId]=$Remark;
			}

			$DocCondi=GetAsignDocCondi($BatchNo,$CfCoId,$LevelId);
			
			//echo $sql_doc="select distinct doc_upload.DocId, doc_upload.FileName, Remark,CtListDoc.DocName ,doc_upload.FileName from doc_upload JOIN CtListDoc ON doc_upload.DocId=CtListDoc.DocId where  FormNo='$FormNo' and uniq_id='$UniqId' and CtListDoc.DocId in (select distinct DocId from CtAsignDoc as a where $DocCondi order by DocOrder asc)";
			$sql_doc="select distinct l.DocId, l.DocName,a.IsCompl,a.DocOrder from CtListDoc as l join CtAsignDoc as a on l.DocId=a.DocId where $DocCondi and a.DocId IN ('" . implode($DocUploadId, "', '") . "')  order by a.DocOrder ";
			$res_doc=fexecute($sql_doc);
			while($data_doc=farray_fetch($res_doc))
			{
				$DocId=$data_doc['DocId'];
				$DocName=$data_doc['DocName'];
				$DocOrder=$data_doc['DocOrder'];
				$FileName=$DocUploadFileName[$DocId];
				$Remark=$DocUploadRemark[$DocId];
				if($FileName==''){$checked="No";}else{$checked="Yes";}?>
				<tr style="font-size:8px;">
					<td style="text-align:center;"><? echo ++$k;?></td>
					<td><? echo $DocName;?></td>
					<td style="text-align:center;"><? echo $checked;?></td>
					<td> <? echo $Remark;?></td>
				</tr><?
			} ?>
		</table>
		<br>
		<table width="100%">
			<tr>
				<td width="10%" style="vertical-align:top;"><b>Note :</b></td>
				<td width="90%">1. It is Mandatory to submit above documents in chronological order with one set of original and One set of attested Photocopies. However, Original documents specified at Sr. No. 11,12 & 13 to be attached with set of photocopies, which will be retained by the University.<br>
				2. Status of submission of documents shall be subject to verification by MUHS Office.
				</td>
			<tr>
		</table>
		<PAGEBREAK><br><br><br>
		<div>
			<div style="text-align:center;"><b><u>UNDERTAKING</u></b></div>
			<p style="text-indent: 15%; text-align:justify; font-size:13px;">
				I, hereby declare that above information furnished by me is correct. If any information furnished  by me is found fraudulent/incorrect/untrye at a later date, I am aware that my admission is liable to be cancelled and civil / Criminal action can be prosecuted against me. I am fully aware that the University shall return my application of enrolment towards non-compliance of documents within a period of 90 days from the date of admission. I have perused eligibility rules for admission and thereby declare that, I am eligible to be enrolled with the University.
			</p>
			<p style="text-indent: 15%; text-align:justify; font-size:13px;">
				I am also aware that late fee shall be attracted towards late submission of eligibility documents as prescribed by the University.
			</p>
			<!-- </div> -->
			<br>
			<br>
			<br>
			<br>
			<br>
			<table width="100%">
				<tr>
					<td width="50%">
						<b>Date:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;/&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;/&nbsp;</b>
					</td>
					<td width="50%" align="right">
						<b>Signature of Candidate</b>
					</td>
				</tr>
			</table>
			<hr style="margin-bottom:0px;">
			
			<br>
			<p style="text-indent: 15%; text-align:justify; font-size:12px;">
				I certify that entries made by the candidate in the application form are correct and have been verified from the original documents. On perusal of documents, it is found that the candidate is eligible for the admission to the course as per prescribed norms. It is apprised to the candidate to comply with requisite documents within a period of 90 days, failing which, his/her admission shall be cancelled by the College.
			</p>
			<br>
			<br>
			<br>
			<table width="100%">
			<tr>
					<td width="50%">
						<?if($sel_level!='2'){?><b>Signature of Guide/University Approved Teacher <? echo $LevelId;?></b><? }?>
					</td>
					
					<td width="50%" align="right">
						<b>Signature of the HOD Professor</b>
					</td>
				</tr>
				</table>
			<table width="100%">
			    <tr>
					<td width="33.33%">
						<b>Date:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;/&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;/&nbsp;</b>
					</td>
					<td width="33.33%" align="center">
						<img src="../images/muhs_seal.PNG" style="height:120px;" />
					</td>
					<td width="33.33%" align="center">
						<b>Signature of the Dean /<br>
						Principal of the College /<br>Institution</b>
					</td>
				</tr>	
			</table>
		</div>
		<? if($CfVoterId=='Not Issued'){?>
		<pagebreak>
		<br>
		<br>
		<br>
		<h4 style="text-align:right;">Annexure 'C'</h4>
		<br>
		<p style="font-family: mangal; font-size:13px;text-indent: 15%;text-align:justify;">
			पदवी, पदव्युत्तर पदवी प्रथम वर्ष अभ्यासक्रमास प्रवेश घेणाऱ्या सर्व मुला / मुलींकडुन प्रवेशाच्या वेळीच मतदार यादीमध्ये नाव नोंदणी करण्याच्या अनुषंगाने घ्यावयाचे प्रमाणपत्र / हमीपत्र नमुना
		</p>
		<p style="font-family: mangal; font-size:13px;text-align:justify;">
			मी <span style="font-family: Times New Roman, Times, serif !important; font-size:13px;text-align:justify;"><? echo strtoupper($CfLastName." ".$Name." ".$Father);?></span>,<br>अभ्यासक्रम : <span style="font-family: Times New Roman, Times, serif !important; font-size:13px;text-align:justify;"><? echo strtoupper($CoCode." - ".$Course_name);?></span>,<br>महाविघालयाचे नाव: <span style="font-family: Times New Roman, Times, serif !important; font-size:13px;text-align:justify;"><? echo strtoupper($CgCode." - ".$Clg_name);?></span><br>
			
		</p>
		<p style="font-family: mangal; font-size:13px;text-align:justify;">
			या महाविद्यालयात प्रथम वर्षात प्रवेश घेतला असून मी दिनांक ०१/०१/..............  रोजी १८ वर्षाचा  / वर्षाची झालो / झाली आहे किंवा होणार आहे. १८ वर्ष पूर्ण झाल्याबरोबर मी माझे नाव मतदार यादीत नोंदवून घेणार आहे अशी मी प्रतिज्ञा करतो / करते. यासाठी सोबत जोडलेला नमुना ६, ७, ८ व ८अ  व्यवस्थितपणे भरलेला आहे.
		</p>
		<br>
		<br>
		<br>
		<br>
		<p style="text-align:right; font-family: mangal; font-size:13px;">
			स्वाक्षरी ........................................<br>
			नाव: ...........................................
		</p>
	<!--<p style="float:right;border-top: 1px solid black; font-size: 10px;">Print Date:<?//echo $date; ?></p>-->
		<? } ?>
	</div>
</body>
</html>
<?
$html = ob_get_contents();
ob_end_clean();
$mpdf->useActiveForms = true;
$mpdf->formUseZapD = false;
$mpdf->form_border_color = '0.6 0.6 0.72';
$mpdf->form_button_border_width = '2';
$mpdf->form_button_border_style = 'S';
$mpdf->form_radio_color = '0.0 0.0 0.4'; // radio and checkbox
$mpdf->form_radio_background_color = '0.9 0.9 0.9';
$mpdf->WriteHTML($html);
$mpdf->Output();
?> 