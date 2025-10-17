<?
ob_start();
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
$StuUniqId=$uniq_id=$_SESSION['uniq_id'];

include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4','','',15,15,35,15,10,10);
$mpdf->SetDisplayMode('fullpage');
$header='
<table border="1" width="100%" style="border-collapse: collapse;">
    <tbody>
        <tr>
            <td align="center"><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td>
            <td align="center" colspan="3">
				<h2>'.UNIVERSITY_NAME_HALLTICKET.'</h2>
				<br>
				<h2>Application Form</h2>
			</td>
        </tr>
    </tbody>
</table>
';
$mpdf->SetHTMLHeader($header);

$footer='
<table width="100%" style="border:0px !important;">
    <tr>
		<td width="33.33%" align="left" style="font-size:12px !important; border:0px;"></td>
        <td width="33.33%"  style="font-size:12px; border:0px !important; text-align:center;">&nbsp;&nbsp;Page {PAGENO} of {nb}</td>
		<td width="33.33%" align="right" style="font-size:12px !important; border:0px;">Print Date:'.$TimeStamp.'</td>
    </tr>
</table>
';
$mpdf->SetHTMLFooter($footer);
?>
<!DOCTYPE html>
<html>
<head>
<style>
.lasttr:last-child {
  display:none;
}
table  th, table  td {
  text-align:left;
  padding-left:1%;
  font-size:12px;
  padding-top:5px;
  padding-bottom:5px;
}
.title {
  text-align:left;
  padding-left:1%;
  font-size:20px;
  padding-top:8px;
  padding-bottom:8px;
}
</style>
</head>
<body>
	<?
	// Photo && Signature...
    $sqlProfSign="select StuProfFile, StuSignFile from TabStuProfSign where StuUniqId='$StuUniqId' and StuStat='1' limit 1";
    $RessqlProfSign=fexecute($sqlProfSign);
    $Row1=farray_fetch($RessqlProfSign);
    $StuProfFile=$Row1['StuProfFile'];
    $StuSignFile=$Row1['StuSignFile'];
	
	// Personal Details...
    $sqlStuPersonal="select  `StuFirstNameEng`, `StuFirstNameMar`, `StuMidNameEng`, `StuMidNameMar`, `StuLastNameEng`, `StuLastNameMar`, `StuMothNameEng`, `StuMothNameMar`, `StuFullNameEng`, `StuFullNameMar`, `StuGender`, `StuBirthDate`, `StuBirthPlace`, `StuMaritalStat`, `StuBloodGroup`, `StuMotherTongue`, `StuReligion` from TabStuPersonal where StuUniqId='$StuUniqId' and StuStat='1' limit 1";
    $RessqlStuPersonal=fexecute($sqlStuPersonal);
    $Row2=farray_fetch($RessqlStuPersonal);
	
    $ArrElement=['StuFirstNameEng', 'StuFirstNameMar', 'StuMidNameEng', 'StuMidNameMar', 'StuLastNameEng', 'StuLastNameMar', 'StuMothNameEng', 'StuMothNameMar', 'StuFullNameEng', 'StuFullNameMar', 'StuGender', 'StuBirthDate', 'StuBirthPlace', 'StuMaritalStat', 'StuBloodGroup', 'StuMotherTongue', 'StuReligion'];
    foreach($ArrElement as $SingleElement)
    {
        $$SingleElement=$Row2[$SingleElement];
    }

    $date=date("d-m-Y", strtotime($StuBirthDate));
    $StuGender=get_val("select CdDesc from  codes where CdCode='$StuGender' and CdType='SX' limit 1","CdDesc");
    $StuMaritalStat=get_val("select CdDesc from  codes where CdSeq='$StuMaritalStat' and CdType='RL' limit 1","CdDesc");
    $StuBloodGroup=get_val("select CdDesc from  codes where CdSeq='$StuBloodGroup' and CdType='BLD_GRP' limit 1","CdDesc");
    $StuMotherTongue=get_val("select LangName from  LanguageMaster where LangId='$StuMotherTongue' limit 1","LangName");
    $StuReligion=get_val("select ReligionName from  ReligionMaster where ReligionId='$StuReligion' limit 1","ReligionName");
	$photo="../uploads/".$StuUniqId."/".$StuProfFile;
    $sign="../uploads/".$StuUniqId."/".$StuSignFile;
	
	// Contact Details...
    $sqlStuAddress="select `StuAddrId`, `StuUniqId`, `StuRgNo`, `StuMobNo`, `StuLandNo`, `StuEmailId`, `StuNationality`, `StuDomicile`, `StuRegion`, `StuAddrC`, `StuCountryC`, `StuStateC`, `StuDistrictC`, `StuTehsilC`, `StuCityC`, `StuPinC`, `StuSameAddr`, `StuAddrP`, `StuCountryP`, `StuStateP`, `StuDistrictP`, `StuTehsilP`, `StuCityP`, `StuPinP` from  TabStuAddress where StuUniqId='$StuUniqId' and StuStat='1' limit 1";
    $ResStuAddress=fexecute($sqlStuAddress);
    $Row3=farray_fetch($ResStuAddress);

    $ArrElement=['StuAddrId', 'StuUniqId', 'StuRgNo', 'StuMobNo', 'StuLandNo', 'StuEmailId', 'StuNationality', 'StuDomicile', 'StuRegion', 'StuAddrC', 'StuCountryC', 'StuStateC', 'StuDistrictC', 'StuTehsilC', 'StuCityC', 'StuPinC', 'StuSameAddr', 'StuAddrP', 'StuCountryP', 'StuStateP', 'StuDistrictP', 'StuTehsilP', 'StuCityP', 'StuPinP'];
    foreach($ArrElement as $SingleElement)
    {
        $$SingleElement=$Row3[$SingleElement];
    }
    unset($ArrElement);

    $StuCountryC=get_val("select CountryName from  CtCountryMaster where CountryId='$StuCountryC' limit 1","CountryName");
    $StuCountryP=get_val("select CountryName from  CtCountryMaster where CountryId='$StuCountryP' limit 1","CountryName");
    $StuNationality=get_val("select CountryName from  CtCountryMaster where CountryId='$StuNationality' limit 1","CountryName");
    $StuRegion=get_val("select CdDesc from  codes where CdSeq='$StuRegion'  and CdType='REGN' limit 1","CdDesc");
    $StuDomicile=get_val("select CdDesc from  codes where CdSeq='$StuDomicile'  and CdType='DO' limit 1","CdDesc");
    $StuDistrictC=get_val("select DsName from  Districts where CfDsId='$StuDistrictC' limit 1","DsName");
    $StuDistrictP=get_val("select DsName from  Districts where CfDsId='$StuDistrictP' limit 1","DsName");
    $StuTehsilC=get_val("select TnName from  Towns where CfTnId='$StuTehsilC' limit 1","TnName");
    $StuTehsilP=get_val("select TnName from  Towns where CfTnId='$StuTehsilP' limit 1","TnName");
    $StuStateC=get_val("select StateName from  CtState where StateId='$StuStateC' limit 1","StateName");
    $StuStateP=get_val("select StateName from  CtState where StateId='$StuStateP' limit 1","StateName");
	
	// Reservation Details...
    $sqlReservation="select `StuResId`, `StuUniqId`, `StuRgNo`, `StuConstiCate`, `StuConstiSubCate`, `StuAdmCate`, `StuAdmQuota`, `StuCasteCert`, `StuCasteValCert`, `StuNonCrmCert`, `StuNonCrmValDt`, `StuMinority`, `StuPhyHand`, `StuOrphan`, `StuSocialRes` from TabStuReservation where StuUniqId='$StuUniqId' and StuStat='1' limit 1";
    $ResReservation=fexecute($sqlReservation);
    $Row5=farray_fetch($ResReservation);

    $ArrElement=['StuResId', 'StuUniqId', 'StuRgNo', 'StuConstiCate', 'StuConstiSubCate', 'StuAdmCate', 'StuAdmQuota', 'StuCasteCert', 'StuCasteValCert', 'StuNonCrmCert', 'StuNonCrmValDt', 'StuMinority', 'StuPhyHand', 'StuOrphan', 'StuSocialRes'];
    foreach($ArrElement as $SingleElement)
    {
        $$SingleElement=$Row5[$SingleElement];
    }
    unset($ArrElement);

    $StuConstiCate=get_val("select CatName from CtCatMaster where CatId='$StuConstiCate' limit 1","CatName");
    $StuAdmQuota=get_val("select QuotaDscName from CtAdmsnQuota where QuotaId='$StuAdmQuota' limit 1","QuotaDscName");
    $StuMinority=get_val("select MinorityName from  MinorityMaster where MinorityId='$StuMinority' limit 1","MinorityName");
    if ($StuSocialRes=='')
    {
        $ArrSocialRes[]='Not Applicable';
    }
    else
    {
        $StuSocial=array_filter(explode('|', $StuSocialRes));
        foreach ($StuSocial as $key => $value)
        {
            $ArrSocialRes[]=get_val("select SocialResvName from SocialResvMaster where SocialResvId='$value' limit 1","SocialResvName");
        }
    }
	
	// Additional Details...
    $sqlExtraInfo="select  `StuExtraId`, `StuUniqId`, `StuRgNo`, `StuOrgDonate`, `StuVoteId`, `StuAadhaarNo`, `StuPanNo` FROM TabStuExtraInfo  where StuUniqId='$StuUniqId' and StuStat='1' limit 1 ";
    $ResExtraInfo=fexecute($sqlExtraInfo);
    $Row6=farray_fetch($ResExtraInfo);

    $ArrElement=['StuExtraId', 'StuUniqId', 'StuRgNo', 'StuOrgDonate', 'StuVoteId', 'StuAadhaarNo', 'StuPanNo'];
    foreach($ArrElement as $SingleElement)
    {
        $$SingleElement=$Row6[$SingleElement];
    }
    unset($ArrElement);
	
?>
	<!-- Photo && Signature -->
    <table  width="100%" style="font-size: 15px; border-collapse: collapse;padding-top: 42px;" border="1">	
       <tr>
           <td width="50%" style="vertical-align:middle; text-align:center;"> <img src="<? echo $photo; ?>" style="width: 90px;"></td>
           <td width="50%" style="vertical-align:middle; text-align:center;"> <img src="<? echo $sign; ?>" style="width: 90px;"></td>
       </tr>
    </table>

    <br>
	<!-- Personal Details -->
    <table  width="100%" style="font-size: 15px; border-collapse: collapse;" border="1">
       <tr>
           <th colspan="3" align="left" style="font-size:15px;" class="title">Personal Details:</th>
       </tr>
       <tr>
           <th width="25%">First Name:</th>
           <td width="35%"><? echo strtoupper($StuFirstNameEng)?></td>
           <td width="40%" style="font-family: mangal;"><? echo $StuFirstNameMar; ?></td>
       </tr>
       <tr>
           <th>Middle / Husband / Guardian Name:</th>
           <td><? echo strtoupper($StuMidNameEng)?></td>
           <td style="font-family: mangal;"><? echo $StuMidNameMar;?></td>
       </tr>
       <tr>
           <th>Last Name:</th>
           <td><? echo strtoupper($StuLastNameEng)?></td>
           <td style="font-family: mangal;"><? echo $StuLastNameMar;?></td>
       </tr>
       <tr>
           <th>Mother Name:</th>
           <td><? echo strtoupper($StuMothNameEng)?></td>
           <td style="font-family: mangal;"><? echo $StuMothNameMar;?></td>
       </tr>
       <tr>
           <th>Full Name:</th>
           <td><? echo strtoupper($StuFullNameEng)?></td>
           <td style="font-family: mangal;"><? echo $StuFullNameMar;?></td>
       </tr>
   </table>

   <table  width="100%" style="font-size: 15px; border-collapse: collapse;padding-top: 42px;" border="1">
       <tr>
           <th width="25%">Gender :</th>
           <td width="25%"><? echo $StuGender; ?></td>
           <th width="25%">Date Of Birth :</th>
           <td width="25%"><? echo $date;?></td>
	   </tr>
   </table>
   <br>
   <!-- Contact Details -->
   <table  width="100%" style="font-size: 15px; border-collapse: collapse;padding-top: 42px;" border="1">	
      <tr>
          <th colspan="4" align="left" style="font-size:15px;" class="title">Contact Details:</th>
      </tr>
      <tr>
          <th width="25%">Mobile Number :</th>
          <td width="25%"><? echo $StuMobNo; ?></td>
          <th width="25%">Email Id  :</th>
          <td width="25%"><? echo $StuEmailId;?></td>
      </tr>
      <tr>
          <th>Nationality :</th>
          <td><? echo $StuNationality; ?></td>
          <th>Domicile:</th>
          <td><? echo $StuDomicile; ?></td>
      </tr>
   </table>
   <br>
        
   <table  width="100%" style="font-size: 15px; border-collapse: collapse;padding-top: 42px;" border="1">	
      <tr>
          <th width="50%">Correspondance Address :</th>
          <th width="50%">Permanent Address :</th>
      </tr>
      <tr>
          <td><? echo $StuAddrC; ?>
              <br>
              <b>Tehsil:</b>&nbsp;&nbsp;&nbsp;<? echo $StuTehsilC; ?><br>
              <b>District:</b>&nbsp;&nbsp;&nbsp;<? echo $StuDistrictC; ?><br>
              <b>State:</b>&nbsp;&nbsp;&nbsp;<? echo $StuStateC; ?><br>
              <b>Country:</b>&nbsp;&nbsp;&nbsp;<? echo $StuCountryC; ?><br>
              <b>City:</b>&nbsp;&nbsp;&nbsp;<? echo $StuCityC; ?><br>
              <b>Pincode:</b>&nbsp;&nbsp;&nbsp;<? echo $StuPinC; ?>
          </td>
          <td><? echo $StuAddrP; ?>
              <br>
              <b>Tehsil:</b>&nbsp;&nbsp;&nbsp;<? echo $StuTehsilP; ?><br>
              <b>District:</b>&nbsp;&nbsp;&nbsp;<? echo $StuDistrictP; ?><br>
              <b>State:</b>&nbsp;&nbsp;&nbsp;<? echo $StuStateP; ?><br>
              <b>Country:</b>&nbsp;&nbsp;&nbsp;<? echo $StuCountryP; ?><br>
              <b>City:</b>&nbsp;&nbsp;&nbsp;<? echo $StuCityP; ?><br>
              <b>Pincode:</b>&nbsp;&nbsp;&nbsp;<? echo $StuPinP; ?>
          </td>
      </tr>
   </table>
   <br>
   
   <!-- Reservation Details -->
   <table  width="100%" style="font-size: 15px; border-collapse: collapse;padding-top: 42px;" border="1">	
      <tr>
          <th colspan="4" align="left" style="font-size:15px;" class="title">Reservation Details:</th>
      </tr>
      <tr>
          <th width="25%">Religion :</th>
		  <td width="25%"><? echo $StuReligion; ?></td>
		  <th width="25%">Constitutional Category :</th>
		  <td width="25%"><? echo $StuConstiCate; ?></td>
      </tr>
      <tr>
	      <th width="25%">Caste :</th>
		  <td width="25%"><? echo $StuCaste;?></td>
          <th>Caste Certificate:</th>
          <td>
          <? 
            if($StuCasteCert=='1'){echo $StuCasteCert='Yes';}
            else{echo $StuCasteCert='No';}
          ?>
          </td>	  
	 </tr>
	 <tr>
          <th>Caste Validity Certificate:</th>
          <td>
          <? 
            if($StuCasteValCert=='1'){echo $StuCasteValCert='Yes';}
            else{echo $StuCasteValCert='No';}
          ?>
          </td>
          <th >Non-creamy Layer Cartificate :</th>
          <td>
          <?
            if($StuNonCrmCert=='1'){ echo $StuNonCrmCert='Yes';}
            else{echo $StuNonCrmCert='No'; }
          ?>
          </td>
      </tr>
      <tr>
          <th >Non-creamy Layer Validity Date :</th>
          <td>
          <?
            if($StuNonCrmValDt=='1'){echo $StuNonCrmValDt='Yes';}
            else{echo $StuNonCrmValDt='No';}
          ?>
          </td>
          <th >Admission Quota :</th>
          <td><?  echo $StuAdmQuota; ?></td>
      </tr>
      <tr>
          <th >Minority:</th>
          <td><? echo $StuMinority; ?>
          <th >Specially Abled:</th>
          <td>
          <? 
            if($StuPhyHand=='-11'){echo $StuPhyHand='NA';}
            else{echo $StuPhyHand=get_val("select PhyHandName from  PhyHandMaster where PhyHandId='$StuPhyHand' limit 1","PhyHandName");}
          ?>
          </td>
      </tr>
      <tr>
          <th >Are You Orphan:</th>
          <td>
          <? 
            if($StuOrphan=='13'){echo $StuOrphan='Yes';}
            else{echo $StuOrphan='No'; }
          ?>
          </td>
		  <th >Orphan Type :</th>
		  <td >
		  <? 
			if($StuOrphanType=='1'){echo $StuOrphan='Single';}
			else if($StuOrphanType=='2'){echo $StuOrphan='No Mother';}
			else if($StuOrphanType=='3'){echo $StuOrphan='No Father';}
			else{echo $StuOrphan='-';}
		  ?>
		  </td>
      </tr>
      <tr>
          <th >Social Reservations :</th>
          <td colspan="3">
          <? 
            $ArrLength=sizeof($ArrSocialRes);
            foreach ($ArrSocialRes as $key => $value) 
            {
                $Comma='';
                if($key<$ArrLength-1){$Comma=', ';}
                echo $value.$Comma;
            } 
          ?>
          </td>
      </tr>	
    </table> 
	<br><br><br><br><br><br><br><br>
    <!--Qualification Details-->
    <table width="100%" style="font-size: 15px; border-collapse: collapse;" border="1">	
        <tr>
            <th colspan="6" align="left" style="font-size:15px;">Qualification Details:</th>
        </tr>
		<?
		  $sqlStuQualification="select * from TabStuQualification where StuUniqId='$StuUniqId' and StuStat='1'";
		  $RessqlStuQualification=fexecute($sqlStuQualification);
		  while($GetStudInfo=farray_fetch($RessqlStuQualification))
		  {
			 extract($GetStudInfo);
		?>
			<tr>
				<th>Course level: </th>
				<td><? echo get_val("select LevelDesc from CtCourseLevel where LevelId='$StuQualLvl' limit 1","LevelDesc");  ?></td>
				<th>Course: </th>
				<td colspan="3"><? echo $StuQualName ; ?></td>
			</tr>
			<tr>
				<th>Pass Year: </th>
				<td><? echo $StuQualPassYr; ?></td>
				<th>Obtained Marks: </th>
				<td><? echo $StuQualMarksObt ; ?></td>
				<th>Seat Number: </th>
				<td><? echo $StuQualSeatNo ; ?></td>
			</tr>
			<tr>
				<th>Board/University : </th>
				<td colspan="5"><? echo get_val("select UnivBoardName from UnivBoardMaster where UnivBoardId='$StuQualUni' limit 1","UnivBoardName");  ?></td>
			</tr>
			<tr class="lasttr"><td colspan="6">-</td></tr>
		<?
		 }
		?>
    </table>
	<br>
    <!-- Additonal Details -->
    <table width="100%" style="font-size: 15px; border-collapse: collapse;" border="1">	
        <tr>
            <th colspan="4" align="left" style="font-size:15px;">Additonal Details:</th>
        </tr>
        <tr>
            <th width="25%">Donate Organ :</th>
            <td width="25%">
            <?
              if($StuOrgDonate=='1') {echo $StuOrgDonate='Yes';}
              else{echo $StuOrgDonate='No'; }
            ?>
            </td>
            <th width="25%">Voter Id:</th>
            <td width="25%"><?  echo $StuVoteId;?></td>
        </tr>
        <tr>
            <th >Aadhaar Number:</th>
            <td><?  echo $StuAadhaarNo; ?></td>
            <th >PAN Number:</th>
            <td><?  echo $StuPanNo; ?></td>
        </tr>
    </table> 

   <br>
   <!--Academic Details-->
   <table width="100%" style="font-size: 15px; border-collapse: collapse;" border="1">	
        <tr>
            <th colspan="4" align="left" style="font-size:15px;">Admission Details:</th>
        </tr>
		<?
		  $sqlStuQualification="select * from TabStuAcademic where StuUniqId='$StuUniqId' and StuStat='1'";
		  $RessqlStuQualification=fexecute($sqlStuQualification);
		  while($GetStudInfo=farray_fetch($RessqlStuQualification))
		  {
			 extract($GetStudInfo);
		?>
			<tr>
				<th>Study Mode: </th>
				<td><? echo get_val("select CdDesc from codes where CdId='$StuAdmType' and CdType='StudType' limit 1","CdDesc");  ?></td>
				<th>Course Level: </th>
				<td><? echo get_val("select LevelDesc from CtCourseLevel where LevelId='$StuAcadCoLvl' limit 1","LevelDesc");  ?></td>StuAcadCoLvl
			</tr>
			<tr>
				<th>Faculty: </th>
				<td><? echo $CoName=GetMasterName("Faculty",$StuAcadFacId)."<br>"; ?></td>
				<th>Course: </th>
				<td><? echo $CoName=GetMasterName("Courses",$StuAcadCoId)."<br>"; ?></td>
			</tr>
			<tr>
				<th>Branch: </th>
				<td><? echo $CoName=GetMasterName("branch",$StuAcadBrId)."<br>"; ?></td>
				<th>Exam: </th>
				<td><? echo $CoName=GetMasterName("Exams",$StuAcadEmId)."<br>"; ?></td>
			</tr>
			<tr>
				<th>College: </th>
				<td colspan="3"><? echo $CoName=GetMasterName("Colleges",$StuAcadCgId)."<br>"; ?></td>
			</tr>
			<tr class="lasttr"><td colspan="4">-</td></tr>
		<?
		 }
		?>
   </table>
		
</body>
</html>
<?
$html=ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML($html);
$mpdf->Output();
?>