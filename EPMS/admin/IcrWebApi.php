<?
$XLMode="True";
require_once("../shared/config.php");
require_once("../shared/funclib/func_fetch.php");

$PrnNo=$_REQUEST['PrnNo'];
//$PrnNo='CB0000120190001';
$Mode='';
if($PrnNo=='')
{
	$SqlIcrRegnForms="select * from icrregnforms";
	$Mode="Bulk";
}
else {
	$SqlIcrRegnForms="select * from icrregnforms where RgNo='$PrnNo' limit 1";
	$Mode="Single";
}

$ResIcrRegnForms=fexecute($SqlIcrRegnForms);
while($GetIcrRegnForms=farray_fetch($ResIcrRegnForms))
{
	extract($GetIcrRegnForms);
	
	$SqlQualDetails="select QualPasYr, QualMarkObt, QualMarkTot from CtStuQualification where UniqId='$Mobile' AND (QualLevel='HSC' or QualLevel='SSC') order by QualId desc limit 1";
	$ResQualDetails=fexecute($SqlQualDetails);
	$GetQualDetails=farray_fetch($ResQualDetails);
	extract($GetQualDetails);
	$SessionName=get_val("select SnYear from Sessions where  SnNo='$BatchNo' limit 1","SnYear");
	$CourseName=get_val("select CoName from Courses where  CfCoId='$CfCoId' limit 1","CoName");
	$CountryName=get_val("select CountryName from CtCountryMaster where  CountryId='$CountryP' limit 1","CountryName");
	$LangName=get_val("select LangName from LanguageMaster where  LangId='$LangId' limit 1","LangName");
	$MaritalName=get_val("select CdDesc from codes where  CdType='RL' and CdId='$Marital' limit 1","CdDesc");
	$DistrictName=get_val("select DsName from Districts where  CfDsId='$Addr2P' limit 1","DsName");
	$TehsilName=get_val("select TnName from Towns where  CfTnId='$Addr2P' limit 1","TnName");
	$EmName=get_val("select EmName from Exams where  EmId='$EmId' limit 1","EmName");
	$PhyHandTypNm=get_val("select PhyHandName from PhyHandMaster where  PhyHandId='$PhyHandTyp' limit 1","PhyHandName");
	$BldGrpName=get_val("select CdDesc from codes where  CdType='BLD_GRP' and CdId='$BldGrp' limit 1","CdDesc");
	$CfDomicileName=get_val("select CdDesc from codes where  CdType='DO' and CdCode='$CfDomicile' limit 1","CdDesc");
	$CasteName=get_val("select CatName from CtCatMaster where  CatId='$Caste' limit 1","CatName");
	$StateName=get_val("select state_name from CtState where  state_id='$CfState' limit 1","state_name");
	$Data=array(
		"CandidateID"=>$FormNo, 
		"UniqId"=>$uniq_id, 
		"PrnNo"=>$RgNo, 
		"AcademicYearId"=>$BatchNo,
		"AcademicYearName"=>$SessionName,
		"FirstName"=> $Name,
		"MiddleName"=>$Father,
		"MotherName"=>$Mother,
		"LastName"=>$CfLastName,
		"Sex"=>$Sex,
		"BloodGroupId"=>$BldGrp,
		"BloodGroupName"=>$BldGrpName,
		"CateegoryOfAdmissionType"=>$Cate,
		"CategoryId"=>$Caste,
		"CategoryName"=>$CasteName,
		"MotherTongueId"=>$LangId,
		"MotherTongueName"=>$LangName,
		"VotingId"=>$CfVoterId,
		"MaritalStatusId"=>$Marital,
		"MaritalStatusName"=>$MaritalName,
		"NationalityId"=>$Nation,
		"StateId"=>$CfState,
		"StateName"=>$StateName,
		"DomicileStateCode"=>$CfDomicile,
		"DomicileStateName"=>$CfDomicileName,
		"CountryId"=>$CountryP,
		"CountryName"=>$CountryName,
		"BirthDate"=>$BirthDate,
		"BirthPlace"=>$BirthPlace,
		"CollegeCode"=>$CgCode,
		"CollegeId"=>$CgId,
		"CourseId"=>$CfCoId,
		"CourseName"=>$CourseName,
		"ExamId"=>$EmId,
		"ExamName"=>$EmName,
		"Mobile"=>$Mobile,
		"EMail"=>$EMail,
		"Address_Permanent"=>$Addr1P,
		"District_Permanent"=>$DistrictName,
		"Tehsil_Permanent"=>$TehsilName,
		"CityVillageName_Permanent"=>$PlaceP,
		"PinCode_Permanent"=>$PinP,
		"PhysicalHandicapTypeId"=>$PhyHandTyp,
		"PhysicalHandicapTypeName"=>$PhyHandTypNm,
		"SocialReservations"=>$CfSpclRes,
		"QualificationPassingYear"=>$QualPasYr,
		"QualificationMarksObtained"=>$QualMarkObt,
		"QualificationMarksTotal"=>$QualMarkTot);

		if($Mode=="Single")
		{
			$JsonFaculty=json_encode($Data);
		}
		elseif($Mode=="Bulk")
		{
			$ArrayOfData[]=$Data;
		}
}

if($Mode=="Bulk")
{
	echo json_encode(array("user" => $ArrayOfData));
}
else 
{
	print_r($JsonFaculty);
	return $payload = json_encode(array("user" => $JsonFaculty));
}
?>