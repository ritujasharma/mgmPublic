<?

require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
$StuUniqId=base64_decode($_REQUEST['A']);
$ReqStuId=base64_decode($_REQUEST['DD']);

$img_photo="height:120px; width:100px;";
$img_sign="height: 70px;width: auto;max-width: 100%;";
//for sign and photo///
$sqlProfSign="SELECT * from TabStuProfSign where StuUniqId='$StuUniqId' and StuId='$ReqStuId' and StuStat='1' limit 1";
$RessqlProfSign=fexecute($sqlProfSign);
while($data=farray_fetch($RessqlProfSign))
{
	extract($data);
}
//for personal details//
$sqlStuPersonal="SELECT `StuId`,`StuRgNo`,`StuSnNo`,`StuWrkFlwMode` ,`StuFirstNameEng`, `StuFirstNameMar`, `StuMidNameEng`, `StuMidNameMar`, `StuLastNameEng`, `StuLastNameMar`, `StuMothNameEng`, `StuMothNameMar`, `StuFullNameEng`, `StuFullNameMar`, `StuGender`, `StuBirthDate`, `StuBirthPlace`, `StuMaritalStat`, `StuBloodGroup`, `StuMotherTongue`, `StuReligion`,`StuAge`, `StuAppNo`,`StuAdmDate`,`StuEnrollNo` from TabStuPersonal where StuUniqId='$StuUniqId' and StuId='$ReqStuId' and StuStat='1' limit 1";
$RessqlStuPersonal=fexecute($sqlStuPersonal);
while($data=farray_fetch($RessqlStuPersonal))
{
	extract($data);
}
$Gender = $StuGender;
$date=date("d-m-Y", strtotime($StuBirthDate));
$StuSnYear = get_val("select SnYear from " . TABLE_SESSION . " where SnNo='$StuSnNo' AND SnStatus='O'","SnYear");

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
$sqlStuAddress="SELECT `StuAddrId`, `StuUniqId`, `StuRgNo`, `StuMobNo`, `StuLandNo`, `StuEmailId`, `StuNationality`, `StuDomicile`, `StuRegion`, `StuAddrC`, `StuCountryC`, `StuStateC`, `StuDistrictC`, `StuTehsilC`, `StuCityC`, `StuPinC`, `StuSameAddr`, `StuAddrP`, `StuCountryP`, `StuStateP`, `StuDistrictP`, `StuTehsilP`, `StuCityP`, `StuPinP` from  TabStuAddress where StuUniqId='$StuUniqId' and StuId='$ReqStuId' and StuStat='1' limit 1";
$ResStuAddress=fexecute($sqlStuAddress);
while($data=farray_fetch($ResStuAddress))
{
	extract($data);
}

$StuCountryC=get_val("SELECT CountryName from  CtCountryMaster where CountryId='$StuCountryC' limit 1","CountryName");
$StuCountryP=get_val("SELECT CountryName from  CtCountryMaster where CountryId='$StuCountryP' limit 1","CountryName");
// $StuNationality=get_val("SELECT CountryName from  CtCountryMaster where CountryId='$StuNationality' limit 1","CountryName");
$StuNationality=$StuNationality;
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
$sqlStuAcademic="SELECT `StuUniqId`, `StuRgNo`, `StuAdmType`, `StuAcadFacId`, `StuAcadCoLvl`, `StuAcadCoId`, `StuAcadBrId`, `StuAcadEmId`, `StuAcadCgId` from  TabStuAcademic where StuUniqId='$StuUniqId' and StuId='$ReqStuId' and StuStat='1' limit 1";
$ResStuAcademic=fexecute($sqlStuAcademic);
while($data=farray_fetch($ResStuAcademic))
{
	extract($data);
}
$StuAdmType=get_val("SELECT CdDesc from  codes where CdSeq='$StuAdmType'  and CdType='DAdmTyp' limit 1","CdDesc");
// $StuAcadFacId=get_val("SELECT FcDesc from Faculty where CfFacId='$StuAcadFacId' limit 1","FcDesc");
$StuAcadCoLvl=get_val("SELECT LevelName from CtCourseLevel where LevelId='$StuAcadCoLvl' limit 1","LevelName");
// $StuAcadCoId=get_val("SELECT CoName from Courses where CfCoId='$StuAcadCoId' limit 1","CoName");
// $StuAcadBrId=get_val("SELECT branch_name from branch where CfBrId='$StuAcadBrId' limit 1","branch_name");
$StuAcadEmName=get_val("SELECT EmName from Exams where EmId='$StuAcadEmId' limit 1","EmName");
$StuClgType = get_val("SELECT CfCgType from Colleges where CgId='$StuAcadCgId' limit 1","CfCgType");

$StuAcadCgId=get_val("SELECT CgName from Colleges where CgId='$StuAcadCgId' limit 1","CgName");


$sqlReservation="SELECT `StuResId`, `StuUniqId`, `StuRgNo`, `StuConstiCate`, `StuConstiSubCate`, `StuCaste`, `StuSubCaste`, `StuAdmCate`, `StuAdmQuota`, `StuCasteCert`, `StuCasteValCert`, `StuNonCrmCert`, `StuNonCrmValDt`, `StuMinority`, `StuPhyHand`, `StuOrphan`, `StuSocialRes`, `StuOrphanType` FROM `TabStuReservation` where StuUniqId='$StuUniqId' and StuId='$ReqStuId' and StuStat='1' limit 1";
$ResReservation=fexecute($sqlReservation);
while($data=farray_fetch($ResReservation))
{
	extract($data);
	// print_r($data);
}
$ConstiCate = $StuConstiCate;
$IsHandicap = $StuPhyHand;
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
$sqlExtraInfo="SELECT `StuExtraId`, `StuUniqId`, `StuRgNo`, `StuOrgDonate`, `StuVoteId`, `StuAadhaarNo`, `StuPanNo`, `StuPassPort`, `StuFromDate`, `StuToDate`, `StuPrevUnivType`, `StuOrphan`, `StuHostelAccod`, `StuDriLiceNo`, `StuFmlyInc` FROM `TabStuExtraInfo` where StuUniqId='$StuUniqId' and StuId='$ReqStuId' and StuStat='1' limit 1 ";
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

if ($StuAdmDate != '') {
	$expStuAdmDate = explode("-", $StuAdmDate);
	$StuAdmDate = $expStuAdmDate[2].'-'.$expStuAdmDate[1].'-'.$expStuAdmDate[0];
}

$CoName=GetMasterName("Courses",$StuAcadCoId);
$BrName=GetMasterName("branch",$StuAcadBrId);
$SnSrNo=GetSnSrNo($StuSnNo);
$SnName=GetSnName($StuSnNo);
$EmName=GetEmName($StuEmId);
?>


<html>
<head>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" type="text/css" href="../css/bootstrap.min.css">
<link rel="stylesheet" href="../font-awesome/4.5.0/css/font-awesome.min.css" /> 
<link rel="stylesheet" href="../font-awesome/4.5.0/fonts/fontawesome-webfont.ttf" /> 
<style type="text/css">
	.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
	.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}


    table td {
		text-align:left;
		padding-left:1%;
		padding-right: 1%;
        font-size:12px;
		padding-top:5px;
		padding-bottom:5px;
		border: 1px solid #000;
		line-height: 25px;
    }
    table th {
		text-align:left;
		padding-left:1%;
		padding-right: 1%;
        font-size:12px;
		padding-top:5px;
		padding-bottom:5px;
		border: 1px solid #000;
		line-height: 25px;
    }
    .heading span{
    	text-align: center;
    	vertical-align: middle;
    	font-weight: bolder;
    	font-size: 20px;
    }
   	.compulsory{
   		font-size: 15px;
    	font-weight: 600;
   	}

</style>
<!-- <script type="text/javascript">
function PrintForm()
{
	document.FormView.target = "_blank";
    document.FormView.action="gondwanaUnivPdf.php";
    document.getElementById("FormView").submit();
}
</script> -->
</head>
<body>
<form method="post" name="FormView" id="FormView" autocomplete="off" class="form-group">

<div class="container-fluid">
	<div class="col-md-12" id="printdata">
	 		<!--Logo Univ Name-->
			<br>
			<table width="100%"  style="border-collapse: collapse;">
				<tbody>
				<tr>
					<td class="heading text-uppercase" style="border-bottom: 0px;">
						<center>
							<img src="<?=UNIVERSITY_LOGO;?>" style="width: 60px;height: 60px;"/>
							<span>GONDWANA UNIVERSITY,GADCHIROLI</span>
						</center>
					</td>
				</tr>
				<tr>
					<td class="heading text-uppercase" style="border-bottom: 0px;">
						<center>
						<span>ENROLLMENT FORM APPLICATION</span>
						<center>
					</td>
				</tr>
				</tbody>
			</table>
			<!--Logo Univ Name-->
			
			<!--Acadamic details-->
			<table width="100%"  style="border-collapse: collapse;">	
				<tbody>
				<tr>
					<td class="text-uppercase"><b>ELIGIBILITY CASE NO : </b></td>
					<td style="width: 20%"><? echo $StuEnrollNo; ?></td>
					<td class="text-uppercase"><b>ACADEMIC YEAR : </b></td>
					<td style="width: 20%"><? echo $StuSnYear; ?></td>
				</tr>
				<tr>
					<td class="text-uppercase"><b>NAME OF COLLEGE : </b></td>
					<td colspan="3"><? echo $StuAcadCgId; ?></td>
				</tr>
				<tr>
					<td class="text-uppercase"><b>NAME OF EXAMINATION : </b></td>
					<td colspan="3"><? echo $StuAcadEmName; ?></td>
				</tr>
				<tr>
					<td style="border-bottom: 0px;" class="text-uppercase"><b>PRN NO : </b></td>
					<td style="border-bottom: 0px;">
						<?
							echo $StuRgNo; 
						?>
					</td>
					<td style="border-bottom: 0px;" class="text-uppercase"><b>CONTROL NO : </b></td>
					<td style="border-bottom: 0px;"></td>
				</tr>
				</tbody>
			</table>
			<!--Acadamic details-->
			
			<!--personal details-->
			<table width="100%"  style="border-collapse: collapse;">
				<tbody>
					<tr>
						<td colspan="7" class="text-uppercase"><b>NAME OF CANDIDATE : </b>
							<? echo strtoupper($StuLastNameEng).' '.strtoupper($StuFirstNameEng).' '.strtoupper($StuMidNameEng); ?>
						</td>
					</tr>
					<tr>
						<td colspan="1" class="text-uppercase"><b>MOTHER'S NAME : </b></td>
						<td colspan="5"><? echo strtoupper($StuMothNameEng)?></td>
						<!-- <td style="width: 5%;border-bottom: 0px;"></td> -->
						<td rowspan="7" width="15%"> 
							<center>
							<img src="<?=$photo;?>" style="<? echo $img_photo?>">
							</center>
						</td>
					</tr>
					<tr>
						<td colspan="1" class="text-uppercase"><b>STUDENT TYPE : </b></td>
						<td colspan="5"><? echo $StuAdmType; ?></td>
						<!-- <td style="width: 15%;border-bottom: 0px;border-top: 0px;"></td> -->
					</tr>
					<tr>
						<td colspan="1" class="text-uppercase"><b>GENDER : </b></td>
						<td colspan="5"><? echo $StuGender; ?></td>
						<!-- <td style="width: 15%;border-bottom: 0px;border-top: 0px;"></td> -->
					</tr>
					<tr>
						<td colspan="1" class="text-uppercase"><b>CATEGORY (CASTE) : </b></td>
						<td colspan="5"><? echo $StuConstiCate; ?></td>
						<!-- <td style="width: 15%;border-bottom: 0px;border-top: 0px;"></td> -->
					</tr>	
					<tr>
						<td colspan="1" class="text-uppercase"><b>MEDIUM : </b></td>
						<td colspan="5"><? echo $StuMotherTongue; ?></td>
						<!-- <td style="width: 15%;border-bottom: 0px;border-top: 0px;"></td> -->
					</tr>
					<tr>
						<td class="text-uppercase" width="25%;"><b>ECONOMICALLY BACKWORD : </b></td>
						<td></td>
						<td class="text-uppercase" colspan="2"><b>PHYSICAL HANDICAP : </b></td>
						<td colspan="2">
							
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
						<!-- <td style="width: 15%;border-bottom: 0px;border-top: 0px;"></td> -->
					</tr>
					<tr>
						<td colspan="3" class="text-uppercase">
							<b>IF PHYSICALLY HANDICAPPED, IS BLIND : </b>
						</td>
						<td colspan="3">
						</td>
						<!-- <td style="width: 15%;border-top: 0px;"></td> -->
					</tr>
					<tr>
						<td class="text-uppercase"><b>AADHAR NO : </b></td>
						<td colspan="2"><? echo $StuAadhaarNo; ?></td>
						<td class="text-uppercase"><b>AADHAR VERIFIED : </b></td>
						<td colspan="2"></td>
						<td rowspan="3" width="15%">
							<center>
							<img src="<?=$sign;?>" style="<? echo $img_sign?>">
							</center>
						</td>
					</tr>
					<tr>
						<td colspan="2" class="text-uppercase"><b>CORRESPONDANCE ADDRESS : </b></td>
						<td colspan="3"><? echo $StuAddrC; ?></td>
						<td></td>
					</tr>
					<tr>
						<td class="text-uppercase"><b>District : </b></td>
						<td><? echo $StuDistrictC; ?></td>
						<td class="text-uppercase"><b>Tahsil : </b></td>
						<td><? echo $StuTehsilC; ?></td>
						<td class="text-uppercase"><b>PIN : </b></td>
						<td><? echo $StuPinC; ?></td>
					</tr>
					<tr>
						<td style="border-bottom: 0px;" class="text-uppercase"><b>E-MAIL : </b></td>
						<td style="border-bottom: 0px;"  width="20%"><? echo $StuEmailId;?></td>
						<td style="border-bottom: 0px;" class="text-uppercase"><b>DATE OF BIRTH : 
						</b></td>
						<td style="border-bottom: 0px;"><? echo $date;?></td>
						<td style="border-bottom: 0px;" class="text-uppercase"  width="10%"><b>MOBILE : </b></td>
						<td style="border-bottom: 0px;" colspan="2"><? echo $StuMobNo; ?></td>
					</tr>
				</tbody>
			</table>
			<!--personal details-->

			<!-- Last Qualification -->
			<table width="100%"  style="border-collapse: collapse;">
				<tbody>
					<tr>
						<td colspan="4" class="heading text-uppercase">
							<center>
							<span>SUBJECT TO BE OFFERED</span>
							</center>
						</td>
					</tr>
					<tr>
						<td colspan="4" class="compulsory text-uppercase">
						COMPULSORY ENGLISH,MARATHI,POLITICAL SCIENCE,HISTORY,GEOGRAPHY
						</td>
					</tr>
					<tr>
						<td colspan="4" class="heading text-uppercase">
							<center>
							<span>DETAILS OF LAST QUALIFYING EXAMINATION</span>
							</center>
						</td>
					</tr>

					 <?
				        $ArrStuQualificationFields=['StuQualId', 'StuQualLvl', 'StuQualStr', 'StuQualUni', 'StuQualName', 'StuQualPassYr', 'StuQualRgNo', 'StuQualSeatNo', 'StuQualMarksObt', 'StuQualMarksTot','StuQualGrade', 'StuQualPercent', 'StuQualClass'];
				        $SqlTabStuQualification="SELECT `" . implode($ArrStuQualificationFields, "`, `") . "` FROM `TabStuQualification` WHERE `StuUniqId`='$StuUniqId' and StuId='$ReqStuId' AND `StuStat`='1' AND `EntryStat`='E'";
				        $ResTabStuQualification=fexecute($SqlTabStuQualification);
				        $Count=0;
				        while($RowTabStuQualification=farray_fetch($ResTabStuQualification))
				        {
				            extract($RowTabStuQualification);
							$StuQualLvlName=get_val("SELECT LevelName from CtCourseLevel where LevelId='$StuQualLvl' limit 1","LevelName");
							$StuQualCoName=get_val("SELECT CoName from Courses where CfCoId='$StuQualName' limit 1","CoName");
							 if(empty($StuQualCoName))
					            {
					                $StuQualCoName=$StuQualName;
					            }

				            $StuQualStrName=get_val("SELECT FcDesc from Faculty where CfFacId='$StuQualStr' limit 1","FcDesc");
				            $StuQualUni=get_val("SELECT UnivBoardName from UnivBoardMaster where UnivBoardId='$StuQualUni' limit 1","UnivBoardName");
				   	?>

					<tr>
					<!-- 	<td class="text-uppercase"><b>SESSION YEAR : </b></td>
						<td></td> -->
						<td class="text-uppercase" colspan="2"><b>NAME OF EXAM : </b></td>
						<td colspan="2"><? echo $StuQualCoName; ?></td>
					</tr>
					<tr>
						<td class="text-uppercase" style="width: 25%;"><b>ROLL NO : </b></td>
						<td style="width: 10%;"><? echo $StuQualSeatNo; ?></td>
						<td class="text-uppercase" style="width: 25%;"><b>EXAMINING BODY : </b></td>
						<td style="width: 40%;"><? echo $StuQualUni; ?></td>
					</tr>
					<tr>
						<td><b>PERCENTAGE : </b></td>
						<td style="width: 10%;"><? echo $StuQualPercent; ?></td>
						<td class="text-uppercase"><b>MARKS OBTAINED : </b></td>
						<td><? echo $StuQualMarksObt; ?></td>
					</tr>
					<?
				        }
				    ?>
					<tr>
						<td style="border-bottom: 0px;" class="text-uppercase">
							<b>DOCUMENTS ATTACHED : </b>
						</td>
						<?

					        $SqlUpDocId="SELECT StuFileDocId from TabStuDocument where StuUniqId='$StuUniqId' and StuId='$ReqStuId' and StuFileName!='' and StuDocRmkStat='0' and StuStat='1'";
					        $SqlCtListDoc="SELECT DocName,DocId FROM `CtListDoc` WHERE DocId in($SqlUpDocId) and `DocIsDel`='0' ORDER BY `DocOrder`";
					        $ResCtListDoc=fexecute($SqlCtListDoc);
					        $Count=0;

					        while($RowCtListDoc=farray_fetch($ResCtListDoc))
					        {
					            extract($RowCtListDoc);
					            $ArrDocName[] = $DocName;
					        }
					    ?>		
						<td style="border-bottom: 0px;" colspan="3">
							<?php 
							print_r(implode(',', $ArrDocName));
						 	?>
						 </td>
					</tr>
				</tbody>
			</table>
			<!-- Last Qualification -->

		<!-- Fees Detail -->
			
            <?php

            $CgId = $_SESSION['CgId'];
			$CfFcId=$_SESSION['CfFcId'];
            if ($CgId!='') 
			{
			    $ColgCondi = " and acad.StuAcadCgId='$CgId'";    
			}


			//$StuClgType = get_val("SELECT CfCgType from Colleges where CgId='$StuAcadCgId' limit 1","CfCgType");
			$GetStuAdmFeesId = get_val("SELECT StuAdmFeesId FROM `StuAdmFeesParent` where StuAdmFeesAppNo='$StuAppNo' and StuAdmFeesStat='1' and EntryStat='E' limit 1","StuAdmFeesId");
			$GetStuAdmFeesHeadPayStat = get_val("SELECT StuAdmFeesHeadPayStat FROM `StuAdmFeesChild` where StuAdmFeesId='$GetStuAdmFeesId' and StuAdmFeesHeadStat='1' and EntryStat='E' limit 1","StuAdmFeesHeadPayStat");

			// echo "<br>SnSrNo".$SnSrNo.'<br>StuAcadFacId'.$StuAcadFacId.'<br>StuAcadCoId'.$StuAcadCoId.'<br>StuAcadBrId'.$StuAcadBrId.'<br>StuAcadEmId'.$StuAcadEmId.'<br>Gender'.$Gender.'<br>ConstiCate'.$ConstiCate.'<br>IsHandicap'.$IsHandicap.'<br>StuSocialRes'.$StuSocialRes.'<br>StuClgType'.$StuClgType.'<br>StuAppNo'.$StuAppNo.'<br>StuNationality'.$StuNationality;
	        GetSchemeWiseFee($SnSrNo,$StuAcadFacId,$StuAcadCoId,$StuAcadBrId,$StuAcadEmId,$Gender,$ConstiCate,$IsHandicap,'',$StuSocialRes,$StuClgType,$StuAppNo,$StuNationality,"","1");
	         ?>
		<!-- Fees Detail -->

			<!-- Declaration -->
			<table width="100%"  style="border-collapse: collapse;">
				<tbody>
					<tr>
						<td colspan="3" class="heading text-uppercase">
							<center>
							<span>DECLARATION BY STUDENT</span>
							</center>
						</td>
					</tr>
					<tr>
						<td colspan="3" style="border-bottom: 0px;font-size: 15px;font-weight: 600;">
							I hereby declare that. I have verified this printed form and made necessary corrections by hand. I have carefully read the rules and I undertake to abide by them. I will be responsible for any discrepancy, arising out of the form signed by me and I undertake that,in absence of any document the final eligibility will not be granted and admission will be stand cancel.
						</td>
					</tr>
					<tr>
						<td style="border-bottom: 0px;" class="text-uppercase"><b>PLACE : </b></td>
						<td style="border-bottom: 0px;" class="text-uppercase"><b>DATE : </b></td>
						<td style="border-bottom: 0px;" class="text-uppercase"><b>CANDIDATE SIGNATURE : </b></td>
					</tr>
				</tbody>
			</table>
			<!-- Declaration -->

			<!-- For College use -->
			<table width="100%"  style="border-collapse: collapse;">
				<tbody>
					<tr>
						<td colspan="3" class="heading text-uppercase">
							<center>
							<span>FOR COLLEGE USE ONLY</span>
							</center>
						</td>
					</tr>
					<tr>
						<td class="text-uppercase">
							<b>ADMISSSION DATE : </b><?php echo $StuAdmDate; ?>
						</td>
						<td class="text-uppercase">
							<b>FES R/D : </b>
						</td>
						<td class="text-uppercase">
							<b>RECEIPT NO. AND DATE : </b>
						</td>
					</tr>
					<tr>
						<td colspan="3" class="heading text-uppercase">
							<center>
							<span>DECLARATION BY PRINCIPAL HOD</span>
							</center>
						</td>
					</tr>
					<tr>
						<td colspan="3" style="border-bottom: 0px;font-size: 15px;font-weight: 600;">
							This form is carefully scrutinized by college staff and by me.
							the information printed in the form is correct to the best of my knowledge .I also undertake the responsibility of fulfillment /rectification of the information.
						</td>
					</tr>
					<tr>
						<td class="text-uppercase"><b>PLACE : </b></td>
						<td class="text-uppercase" colspan="2"><b>DATE : </b></td>
					</tr>
					<tr>
						<td class="text-uppercase" colspan="3" 
						style="line-height: 80px;font-size: 20px;border-bottom: 0px;">
							<b>SEAL & SIGNATURE OF PRINCIPAL/HOD : </b>
						</td>
					</tr>
				</tbody>
			</table>
			<!-- For College use -->


			<!-- For university use -->
				<table width="100%"  style="border-collapse: collapse;">
				<tbody>
					<tr>
						<td colspan="4" class="heading text-uppercase">
							<center>
							<span>FOR UNIVERSITY USE ONLY (Eligibility Section)</span>
							</center>
						</td>
					</tr>
					<tr>
						<td colspan="3" style="border-bottom: 0px;font-size: 15px;font-weight: 600;">
							All Documents are verified. Student is eligible/not eligible. PRN is generated/Not generated :
						</td>
						<td class="text-uppercase"><b>ENROLLMENT NO./PRN : </b></td>
					</tr>
					<tr>
						<td colspan="2" style="line-height: 80px;width: 50%;">.</td>
						<td colspan="2" style="line-height: 80px;width: 50%;">.</td>
					</tr>
					<tr>
						<td colspan="2" style="text-align: center;font-size: 15px;" class="text-uppercase">
						<b>SIGNATURE OF ELIGIBILITY OFFICER</b></td>
						<td colspan="2" style="text-align: center;font-size: 15px;" class="text-uppercase">
						<b>Sign of Asstt./Dy.Registrar</b></td>
					</tr>
					<tr>
						<td class="text-uppercase" style="width: 25%;"><b>FORM SAVED ON : </b></td>
						<td></td>
						<td class="text-uppercase" style="width: 25%;"><b>LOGIN ID : </b></td>
						<td></td>
					</tr>
				</tbody>
			</table>
			<!-- For university use -->


	</div>	

</div>

	<br>
		<div class="text-center">
	        <div class="form-group">
	            <input id="Submit1" type="submit" value="Print Application" class="btn btn-success" onclick="printIframe();">
	        </div>
    	</div>
</form>
<script type="text/javascript">
	  function printIframe() {
          // window.print();

              var divContents = document.getElementById("printdata").innerHTML;
            //  divContents.className = 'printclass';


            var printWindow = window.open('', '', 'height=600,width=900');
            
            printWindow.document.write('<html><head><style type="text/css">table td {text-align:left;padding-left:1%;padding-right: 1%;font-size:12px;padding-top:5px;padding-bottom:5px;border: 1px solid #000;line-height: 25px;}table th {text-align:left;padding-left:1%;padding-right: 1%;font-size:12px;padding-top:5px;padding-bottom:5px;border: 1px solid #000;line-height: 25px;}.heading span{text-align: center;vertical-align: middle;font-weight: bolder;font-size: 20px;}.compulsory{font-size: 15px;font-weight: 600;}</style>');
            printWindow.document.write('<link rel="stylesheet" href="../font-awesome/4.5.0/css/font-awesome.min.css" />');
            printWindow.document.write('<link rel="stylesheet" href="../font-awesome/4.5.0/fonts/fontawesome-webfont.ttf" />');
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