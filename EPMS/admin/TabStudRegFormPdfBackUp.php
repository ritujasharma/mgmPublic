<?
ob_start();
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
$StuUniqId=base64_decode($_REQUEST['A']);
$ReqStuId=base64_decode($_REQUEST['DD']);

 if(PARAM_CONFIG_MODE=='SRTMU')
 {
     $PHD="PHD";
 }
 else
 {
      $PHD="";
 }
include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4','','',5,5,5,10,10,5);
$mpdf->SetDisplayMode('fullpage');
$stylesheet = file_get_contents('../css/pdfMr.css');
$header='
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
$img_photo="height:100px; width:100px;";
$img_sign="height:100px; width:100px;";
//for sign and photo///
$sqlProfSign="select * from TabStuProfSign where StuUniqId='$StuUniqId' and StuStat='1' and StuId='$ReqStuId' limit 1";
$RessqlProfSign=fexecute($sqlProfSign);
while($data=farray_fetch($RessqlProfSign))
{
    extract($data);
}
//for personal details//
$sqlStuPersonal="select `StuWrkFlwMode` ,`StuAdmDate`,`StuFirstNameEng`, `StuFirstNameMar`, `StuMidNameEng`, `StuMidNameMar`, `StuLastNameEng`, `StuLastNameMar`, `StuMothNameEng`, `StuMothNameMar`, `StuFullNameEng`, `StuFullNameMar`, `StuGender`, `StuBirthDate`, `StuBirthPlace`, `StuMaritalStat`, `StuBloodGroup`, `StuMotherTongue`, `StuReligion`,`StuAge`,`StuAppNo` from TabStuPersonal where StuUniqId='$StuUniqId' and StuStat='1' and  StuId='$ReqStuId' limit 1";
$RessqlStuPersonal=fexecute($sqlStuPersonal);
while($data=farray_fetch($RessqlStuPersonal))
{
    extract($data);
}
$date=date("d-m-Y", strtotime($StuBirthDate));
$StuProfFile=get_val("select StuProfFile from TabStuProfSign where StuUniqId='$StuUniqId' and StuId='$ReqStuId' limit 1","StuProfFile");
$StuSignFile=get_val("select StuSignFile from TabStuProfSign where StuUniqId='$StuUniqId' and StuId='$ReqStuId' limit 1","StuSignFile");
$StuGender=get_val("select CdDesc from  codes where CdCode='$StuGender' and CdType='SX' limit 1","CdDesc");
$StuMaritalStat=get_val("select CdDesc from  codes where CdSeq='$StuMaritalStat' and CdType='RL' limit 1","CdDesc");
$StuBloodGroup=get_val("select CdDesc from  codes where CdSeq='$StuBloodGroup' and CdType='BLD_GRP' limit 1","CdDesc");
$StuMotherTongue=get_val("select LangName from  LanguageMaster where LangId='$StuMotherTongue' limit 1","LangName");
$StuReligion=get_val("select ReligionName from  ReligionMaster where ReligionId='$StuReligion' limit 1","ReligionName");
$photo="../uploads/".$StuUniqId."/".$StuProfFile;//die();
$sign="../uploads/".$StuUniqId."/".$StuSignFile;//die();

//contact details//
$sqlStuAddress="select `StuAddrId`, `StuUniqId`, `StuRgNo`, `StuMobNo`, `StuLandNo`, `StuEmailId`, `StuNationality`, `StuDomicile`, `StuRegion`, `StuAddrC`, `StuCountryC`, `StuStateC`, `StuDistrictC`, `StuTehsilC`, `StuCityC`, `StuPinC`, `StuSameAddr`, `StuAddrP`, `StuCountryP`, `StuStateP`, `StuDistrictP`, `StuTehsilP`, `StuCityP`, `StuPinP` from  TabStuAddress where StuUniqId='$StuUniqId' and StuStat='1' and StuId='$ReqStuId' limit 1";
$ResStuAddress=fexecute($sqlStuAddress);
while($data=farray_fetch($ResStuAddress))
{
    extract($data);
}
$StuCountryC=get_val("select CountryName from  CtCountryMaster where CountryId='$StuCountryC' limit 1","CountryName");
$StuCountryP=get_val("select CountryName from  CtCountryMaster where CountryId='$StuCountryP' limit 1","CountryName");
$StuNationality=get_val("select CountryName from  CtCountryMaster where CountryId='$StuNationality' limit 1","CountryName");
$StuRegion=get_val("select CdDesc from  codes where CdSeq='$StuRegion'  and CdType='REGN' limit 1","CdDesc");
if($StuDomicile=='4')
{
    $StuDomicile=get_val("select CdDesc from  codes where CdSeq='$StuDomicile'  and CdType='FC' limit 1","CdDesc");
}
elseif($StuDomicile!='4')
{
    $StuDomicile=get_val("select CdDesc from  codes where CdSeq='$StuDomicile'  and CdType='DO' limit 1","CdDesc");
}

$StuDistrictC=get_val("select DsName from  Districts where CfDsId='$StuDistrictC' limit 1","DsName");
$StuDistrictP=get_val("select DsName from  Districts where CfDsId='$StuDistrictP' limit 1","DsName");
$StuTehsilC=get_val("select TnName from  Towns where CfTnId='$StuTehsilC' limit 1","TnName");
$StuTehsilP=get_val("select TnName from  Towns where CfTnId='$StuTehsilP' limit 1","TnName");
$StuStateC=get_val("select StateName from  CtState where StateId='$StuStateC' limit 1","StateName");
$StuStateP=get_val("select StateName from  CtState where StateId='$StuStateP' limit 1","StateName");

//for Academic Details//
$sqlStuAcademic="select `StuUniqId`, `StuRgNo`, `StuAdmType`, `StuAcadFacId`, `StuAcadCoLvl`, `StuAcadCoId`, `StuAcadBrId`, `StuAcadEmId`, `StuAcadCgId` from  TabStuAcademic where StuUniqId='$StuUniqId' and StuStat='1' and StuId='$ReqStuId' limit 1";
$ResStuAcademic=fexecute($sqlStuAcademic);
while($data=farray_fetch($ResStuAcademic))
{
    extract($data);
}
$StuAdmType=get_val("select CdDesc from  codes where CdSeq='$StuAdmType'  and CdType='DAdmTyp' limit 1","CdDesc");
$StuAcadFacId=get_val("select FcDesc from Faculty where CfFacId='$StuAcadFacId' limit 1","FcDesc");
$StuAcadCoLvl=get_val("select LevelName from CtCourseLevel where LevelId='$StuAcadCoLvl' limit 1","LevelName");
$StuAcadCoId=get_val("select CoName from Courses where CfCoId='$StuAcadCoId' limit 1","CoName");
$StuAcadBrId=get_val("select branch_name from branch where CfBrId='$StuAcadBrId' limit 1","branch_name");
$StuAcadEmId=get_val("select EmName from Exams where EmId='$StuAcadEmId' limit 1","EmName");
$StuAcadCgId=get_val("select CgName from Colleges where CgId='$StuAcadCgId' limit 1","CgName");

//for Reservation Details//
//$sqlReservation="select `StuResId`, `StuUniqId`, `StuRgNo`, `StuConstiCate`, `StuConstiSubCate`, `StuAdmCate`, `StuAdmQuota`, `StuCasteCert`, `StuCasteValCert`, `StuNonCrmCert`, `StuNonCrmValDt`, `StuMinority`, `StuPhyHand`, `StuOrphan`, `StuSocialRes`from TabStuReservation where StuUniqId='$StuUniqId' and StuStat='1' limit 1";

$sqlReservation="SELECT `StuResId`, `StuUniqId`, `StuRgNo`, `StuConstiCate`, `StuConstiSubCate`, `StuCaste`, `StuSubCaste`, `StuAdmCate`, `StuAdmQuota`, `StuCasteCert`, `StuCasteValCert`, `StuNonCrmCert`, `StuNonCrmValDt`, `StuMinority`, `StuPhyHand`, `StuOrphan`, `StuSocialRes`, `StuOrphanType`,`StuInHouse` FROM `TabStuReservation` where StuUniqId='$StuUniqId' and StuStat='1' and StuId='$ReqStuId' limit 1";
$ResReservation=fexecute($sqlReservation);
while($data=farray_fetch($ResReservation))
{
    extract($data);
}
$StuCaste=get_val("select CasteName from CasteMaster where CasteId='$StuCaste' limit 1","CasteName");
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

//for addtional details
$sqlExtraInfo="SELECT `StuExtraId`, `StuUniqId`, `StuRgNo`, `StuOrgDonate`, `StuVoteId`, `StuAadhaarNo`, `StuPanNo`, `StuPassPort`, `StuFromDate`, `StuToDate`, `StuPrevUnivType`, `StuOrphan`, `StuHostelAccod`, `StuDriLiceNo`, `StuFmlyInc` FROM `TabStuExtraInfo` where StuUniqId='$StuUniqId' and StuStat='1' and StuId='$ReqStuId' limit 1 ";
$ResExtraInfo=fexecute($sqlExtraInfo);
while($data=farray_fetch($ResExtraInfo))
{
    extract($data);
}

$StuFromDate=date("d-m-Y", strtotime($StuFromDate));
$StuToDate=date("d-m-Y", strtotime($StuToDate));

?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<style type="text/css">
    
    #StudEduDetailsTbl thead th {
         font-size:12px;
        padding:3px !important;
        padding-left:05px !important;
    }
    #StudEduDetailsTbl tbody td {
        font-size:12px;
        padding:2px !important;
        padding-left:05px !important;
    }
    table  th {
        text-align:left;
        padding-left:1%;
        font-size:12px;
        padding-top:5px;
        padding-bottom:5px;
    }
    table  td {
        text-align:left;
        padding-left:1%;
        font-size:12px;
        padding-top:5px;
        padding-bottom:5px;
    }
    
</style>
</head>
<body>
<table  width="100%" style="font-size: 15px; border-collapse: collapse;" border="1"> 
    <tbody>
        <tr>
            <td align="center" rowspan="2"><img src="<?= UNIVERSITY_LOGO; ?>" height="50px" width="50px" /></td>
            <td align="center" rowspan="2">
                <h2><?= UNIVERSITY_NAME_HALLTICKET; ?></h2>
                <h2><?= $PHD; ?> Registration Form</h2>
            </td>
        </tr>
    </tbody>
</table>
<table  width="100%" style="font-size: 15px; border-collapse: collapse;" border="1"> 
    <tbody>
        <tr>
            <td colspan="2"><b>Application Date ( अर्जाची तारीख़ ):</b> <?= date("d-m-Y", strtotime($StuAdmDate)); ?></td>
            <? $UserName= get_val("SELECT uname from CtLogin where login_id='$login_id' limit 1","uname");?>
            <td colspan="2"><b>Registration No</b> :<? echo $UserName; ?></td>
            <td style="vertical-align:middle; text-align:center;" rowspan="6"> 
                <img src="<? echo $photo; ?>" style="<? echo $img_photo?>"><br>
                <img src="<? echo $sign; ?>" style="<? echo $img_sign?>">
            </td>
        </tr>
        <tr>
            <th colspan="4">Personal Information (वैयक्तिक महिती )</th>
        </tr>
        <tr>
            <td></td>
            <th>Last Name(आडनाव):</th>
            <th>First Name(पहिले नाव):</th>
            <th>Father’s/ Husband’s Name(वडिलांचे नाव/ पतीचे नाव):</th>
        </tr>
        <tr>
            <th>Candidate's Name (विद्यार्थ्याचे नाव) :</th>
            <td><? echo strtoupper($StuLastNameEng)?></td>
            <td><? echo strtoupper($StuFirstNameEng)?></td>
            <td><? echo strtoupper($StuMidNameEng)?></td>
        </tr>
        <tr>
            <th>Mother’s Name (आईचे नाव) :</th>
            <td><? echo strtoupper($StuMothNameEng)?></td>
            <th>Full Name (पूर्ण नाव):</th>
            <td><? echo strtoupper($StuFullNameEng)?></td>
        </tr>
        <tr>
            <th>Marital Status (वैवाहिक स्थिती):</th>
            <td><? echo $StuMaritalStat; ?></td>
            <th>Mother Tongue(मातृभाषा):</th>
            <td><? echo $StuMotherTongue; ?></td>
        </tr>
        <tr>
            <td><b>Place of Birth(जन्मस्थान):</b> <?= $StuBirthPlace; ?> </td>
            <td><b>Gender(लिंग):</b> <?= $StuGender;?></td>
            <td colspan="3"><b>Date of Birth(जन्म तारीख):</b> <?= $date; ?></td>
        </tr>
        <tr>
            <td><b>Blood Group(रक्त गट):</b> <?= $StuBloodGroup; ?> </td>
            <td><b>Religion(धर्म):</b> <?= $StuReligion;?></td>
            <td colspan="3"><b>Country of Citizenship(नागरिकत्व):</b> <?= $StuNationality; ?></td>
        </tr>
        <tr>
            <th colspan="5">Address for Correspondance (संपर्कसाठी पत्ता )</th>
        </tr>
        <tr>
            <td><b>State(राज्य): </b><?= $StuStateC; ?> </td>
            <td><b>District(जिल्हा): </b><?= $StuDistrictC; ?> </td>
            <td><b>Tahsil(तहसील): </b><?= $StuTehsilC; ?> </td>
            <td><b>City/Town/ Village(शहर / गाव / खेडे ):</b> <?= $StuCityC; ?> </td>
            <td></td>
        </tr>
        <tr>
            <th>Address  (House no,street/area/suburb etc.) घर क्रमांक, रस्ता / क्षेत्र / उपनगर इ.</th>
            <td colspan="3"><?= $StuAddrC; ?></td>
            <td><b>Pin Code(पिन कोड):</b> <?= $StuPinC; ?></td>
        </tr>
        <tr>
            <th colspan="5">Permanent Address (स्थायी पत्ता )</th>
        </tr>
        <tr>
            <td><b>State(राज्य):</b> <?= $StuStateP; ?> </td>
            <td><b>District(जिल्हा): </b><?= $StuDistrictP; ?> </td>
            <td><b>Tahsil(तहसील): </b><?= $StuTehsilP; ?> </td>
            <td><b>City/Town/ Village(शहर / गाव / खेडे ):</b> <?= $StuCityP; ?> </td>
            <td></td>
        </tr>
        <tr>
            <th>Address  (House no,street/area/suburb etc.) घर क्रमांक, रस्ता / क्षेत्र / उपनगर इ.</th>
            <td colspan="3"><?= $StuAddrP; ?></td>
            <td><b>Pin Code(पिन कोड):</b> <?= $StuPinP; ?></td>
        </tr>
        <tr>
            <th colspan="5">Contact details(संपर्काची माहिती)</th>
        </tr>
        <tr>
            <td colspan="3"><b>Mobile Number(भ्रमणध्वनि क्रमांक ):</b> <?= $StuMobNo; ?> </td>
            <td colspan="3"><b>E-mail ID (ई - मेल आयडी): </b><?= $StuEmailId; ?> </td>
        </tr>
        <tr>
            <th colspan="5">Reservation Information(आरक्षण माहिती)</th>
        </tr>
        <tr>
            <td colspan="2"><b>Category Type(जातीचे प्रकार ):</b> <?= $StuConstiCate; ?> </td>
            <td colspan="3"><b>Category(जातीचे प्रवर्ग):</b> <?= $StuCaste; ?> </td>
        </tr>
        <tr>
            <td colspan="5"><b>Are You Applying For In House Quota?</b> :  <?
                if ($StuInHouse == '0') {
                    echo "No";
                }else{
                    echo "Yes";
                }
            ?></td>
        </tr>
        <tr>
            <td colspan="5"><b>Is Specially Abled?(दिव्यांग) : </b>
            <? 
                    if($StuPhyHand=='-11')
                    {
                        echo $StuPhyHand='NA';
                    }
                    else
                    {
                        echo $StuPhyHand=get_val("select PhyHandName from  PhyHandMaster where PhyHandId='$StuPhyHand' limit 1","PhyHandName");
                    }
            ?>
            </td>
        </tr>
        <tr>
            <th colspan="5">Social Information (Additional Info)सामाजिक माहिती (अतिरिक्त माहिती)</th>
        </tr>
        <tr>
            <td colspan="5">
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

        <tr>
            <th colspan="5">Required Documents and Certificates Section (आवश्यक कागदपत्रे आणि प्रमाणपत्रे विभाग) :</th>
        </tr>
        <tr>
        <?
            $SqlUpDocId="select StuFileDocId from TabStuDocument where StuUniqId='$StuUniqId'  and StuFileName!='' and StuDocRmkStat='0' and StuStat='1' and StuId='$ReqStuId'";
            $SqlCtListDoc="SELECT DocName FROM `CtListDoc` WHERE DocId in($SqlUpDocId) and `DocIsDel`='0' ORDER BY `DocOrder`";
            $ResCtListDoc=fexecute($SqlCtListDoc);
            $Count=0;
            while($RowCtListDoc=farray_fetch($ResCtListDoc))
            {
                extract($RowCtListDoc);
        ?>
                    <td colspan="5">
                        <? echo ++$Count; ?>. <?echo $DocName;                      
                        ?>
                    </td>
        <? }?>
        </tr>
        <tr>
            <th colspan="5">Educational Details(शैक्षणिक तपशील)</th>
        </tr>
    </tbody>
</table>
<table width="100%" id="StudEduDetailsTbl" style="font-size: 15px; border-collapse: collapse;" border="1" > 
    <thead>
        <tr>
            <th style="text-align:center;width:4%;">No.</th>
            <th style="text-align:left;width:10%;">Level</th>
            <!-- <th style="text-align:left;width:10%;">Stream</th> -->
            <th style="text-align:left;width:15%;">University</th>
            <th style="text-align:left;width:15%;">Name</th>
            <th style="text-align:center;width:8%;">Pass Year</th>
            <th style="text-align:center;width:10%;">Registration No.</th>
            <th style="text-align:center;width:10%;">Seat No.</th>
            <th style="text-align:center;width:10%;">Obtained Marks</th>
            <th style="text-align:center;width:10%;">Total Marks</th>
            <th style="text-align:center;width:8%;">Percentage</th>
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
            $StuQualLvlName=get_val("select LevelDesc from CtCourseLevel where LevelId='$StuQualLvl' limit 1","LevelDesc");
            $StuQualCoName=get_val("select ElgCoName from CoursesElg where ElgCoPId='$StuQualName' limit 1","ElgCoName");
            $StuQualStrName=get_val("select FcDesc from Faculty where CfFacId='$StuQualStr' limit 1","FcDesc");
            $StuQualUni=get_val("select UnivBoardName from UnivBoardMaster where UnivBoardId='$StuQualUni' limit 1","UnivBoardName");
    ?>
        <tr>
            <td style="text-align:center;"><? echo ++$Count; ?></td>
            <td><? echo $StuQualLvlName; ?></td>
            <!-- <td><? echo $StuQualStrName; ?></td> -->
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

<table width="100%" style="font-size: 15px; border-collapse: collapse;" border="1" >
    <tr>
        <th colspan="5" align="left" style="font-size:15px;">Admission Prefrences List (प्रवेश प्राधान्य यादी):</th>
    </tr>
    <tr>
        <? 
            $StuAdmModeName=get_val("SELECT AdmModeName from `AdmModeConfig` where AdmModeStat='1' and AdmModeType='2' and AdmModeId in (SELECT CShAdmModeId FROM `CoSchedules` where CShSnNo='1' and CShStatus>='1')","AdmModeName"); 
        ?>
        <th colspan="5" align="left" style="font-size:12px;"><?= $StuAdmModeName; ?></th>
    </tr>   
    <thead>
        <?
            $GetAdmModeWiseAmount = get_val("SELECT FeeConfAmount1 FROM `PreAdmFeeConfig` WHERE FeeConfSnNo='$StuSnNo' and FeeConfAdmModeId = '$AdmModeId' and FeeConfDtType='$GetDateType' and FeeConfFor='$FeeConfCondi' and FeeConfStat='1' and FeeConfCoId ='NULL' and EntryStat='E' limit 1","FeeConfAmount1");
        ?>
        <tr>
            <th>Course</th>
            <th>Branch</th>
            <th>College</th>
            <? if ($GetAdmModeWiseAmount == '') {
                ?>
                    <th>Amount</th>
                <?
            } ?>
            <th>Status</th>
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
            $SqlPref="SELECT * from PreAdmStudPref WHERE `StudPrefUniqId`='$StuUniqId' AND `StudPrefStat`='1' AND `EntryStat`='E' and StudPrefAdmModeId='$AdmModeId' and StudPrefPayStat='1'";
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

                    <? if ($GetAdmModeWiseAmount == '') {
                        ?>
                             <td><?= $StudPrefAmnt; ?></td>
                        <?
                    } ?>
                   
                    <td><? if($StudPrefPayStat=='1'){echo "Paid";}else{echo "Unpaid";}?></td>
                </tr>
                <?
            }
        }
        

        
        ?>
        
    </tbody>
</table>


<table  width="100%" style="font-size: 15px; border-collapse: collapse;" border="1"> 
    <tbody>
        <tr>
            <td colspan="6">Declaration by the Student
            I hereby declare that, I have read the rules related to admission as given in the prospectus/ website and that the information/ Documents furnished by me
            are true and complete to the best of my knowledge. If the information/ Documents are found to be incorrect at any point, my Admission will stand
            cancelled & I am liable to be prosecuted & Institute will not be responsible for the same.
            </td>
        </tr>
        <tr>
            <td colspan="2">Place(जागा):</td>
            <td colspan="2">Date(तारीख) :</td>
            <td colspan="2"><br>( Signature of the Candidate):</td>
        </tr>
    </tbody>
</table>

<table  width="100%" style="font-size: 15px; border-collapse: collapse;" border="1"> 
    <tbody>
        <tr>
            <td><b>Note: </b>For B.Sc Biotech Student should have opted Biology in 12th std for seeking admission in B.Sc Bio-tech, For B.Sc IT, Student should have opted Math in 12th std.</td>
        </tr>
    </tbody>
</table>
</div>  
</body>
</html>

<?
$html=ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML($stylesheet, 1);
$mpdf->WriteHTML($html);
$mpdf->Output();
?>