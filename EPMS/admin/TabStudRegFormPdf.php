<?php
ob_start();
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
$StuUniqId=base64_decode($_REQUEST['A']);
$ReqStuId=base64_decode($_REQUEST['DD']);
$AdmModeType = $_REQUEST['AdmModeType'];
$PrintMode = $_REQUEST['PrintMode'];

/* 
    ****** MASTER DATA ****** 
*/
$SqlCodesMaster = "SELECT CdId,CdType,CdCode,CdDesc FROM `codes` WHERE `CdType` IN ('SX','RL','BLD_GRP','REGN','FC','DO','DAdmTyp') order by CdType";
$ResCodesMaster=fexecute($SqlCodesMaster);
while($GetCodesMaster=farray_fetch($ResCodesMaster))
{
    extract($GetCodesMaster);
    $ArrCodeMast[$CdType][$CdCode] = array('CdId'=>$CdId,'CdDesc'=>$CdDesc);
    $ArrCdTypCdId[$CdType][$CdId] = $CdDesc;
}
$SqlLanguageMaster = "SELECT LangId,LangName FROM `LanguageMaster` WHERE LangStat = 1";
$ResLanguageMaster=fexecute($SqlLanguageMaster);
while($GetLanguageMaster=farray_fetch($ResLanguageMaster))
{
    extract($GetLanguageMaster);
    $ArrLanguageMast[$LangId] = $LangName;
}
$SqlReligionMaster = "SELECT ReligionId,ReligionName FROM `ReligionMaster` WHERE ReligionStat = 1";
$ResReligionMaster=fexecute($SqlReligionMaster);
while($GetReligionMaster=farray_fetch($ResReligionMaster))
{
    extract($GetReligionMaster);
    $ArrReligionMaster[$ReligionId] = $ReligionName;
}
$SqlCtCountryMaster = "SELECT CountryId,CountryName FROM `CtCountryMaster` WHERE CountryStat = 1";
$ResCtCountryMaster=fexecute($SqlCtCountryMaster);
while($GetCtCountryMaster=farray_fetch($ResCtCountryMaster))
{
    extract($GetCtCountryMaster);
    $ArrCountryMaster[$CountryId] = $CountryName;
}

$SqlDistrict = "SELECT CfDsId,DsName from Districts where DsStat = 1 AND EntryStat = 'E'";
$ResDistrict=fexecute($SqlDistrict);
while($GetDistrict=farray_fetch($ResDistrict))
{
    extract($GetDistrict);
    $ArrDistricts[$CfDsId] = $DsName;
}

$SqlTowns = "SELECT CfTnId,TnName from Towns where TnStat = 1 AND EntryStat = 'E'";
$ResTowns=fexecute($SqlTowns);
while($GetTowns=farray_fetch($ResTowns))
{
    extract($GetTowns);
    $ArrTowns[$CfTnId] = $TnName;
}

$SqlCtState = "SELECT StateId,StateName from CtState WHERE StateStat = 1 AND EntryStat = 'E'";
$ResCtState=fexecute($SqlCtState);
while($GetCtState=farray_fetch($ResCtState))
{
    extract($GetCtState);
    $ArrState[$StateId] = $StateName;
}

$SqlCatMaster = "SELECT CatId,CatName,CatCode from CtCatMaster WHERE StateStat = 1 AND EntryStat = 'E'";
$ResCatMaster=fexecute($SqlCatMaster);
while($GetCatMaster=farray_fetch($ResCatMaster))
{
    extract($GetCatMaster);
    $ArrCatMast[$CatId] = $CatName;
}

$SqlCastMaster = "SELECT CasteId,CasteName from CasteMaster WHERE CasteStat = 1 AND EntryStat = 'E'";
$ResCastMaster=fexecute($SqlCastMaster);
while($GetCastMaster=farray_fetch($ResCastMaster))
{
    extract($GetCastMaster);
    $ArrCastMast[$CasteId] = $CasteName;
}

$SqlCtAdmsnQuota = "SELECT QuotaId,QuotaDscName from CtAdmsnQuota WHERE QuotaStat = 1";
$ResCtAdmsnQuota=fexecute($SqlCtAdmsnQuota);
while($GetCtAdmsnQuota=farray_fetch($ResCtAdmsnQuota))
{
    extract($GetCtAdmsnQuota);
    $ArrAdmsnQuota[$QuotaId] = $QuotaDscName;
}

$SqlMinorityMaster = "SELECT MinorityId,MinorityName from MinorityMaster WHERE MinorityStat = 1";
$ResMinorityMaster=fexecute($SqlMinorityMaster);
while($GetMinorityMaster=farray_fetch($ResMinorityMaster))
{
    extract($GetMinorityMaster);
    $ArrMinorityMaster[$MinorityId] = $MinorityName;
}
// echo "<pre>";
// print_r($ArrCdTypCdId);
/* 
    ****** MASTER DATA ****** 
*/

if ($PrintMode != 'html')
{
    include('../MPDF/mpdf.php');
    $mpdf=new mPDF('win-1252','A4','','',5,5,5,10,10,5);
    $mpdf->SetDisplayMode('fullpage');
    $stylesheet = file_get_contents('../css/pdfMr.css');
    $header='';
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
}

$img_photo="height:100px; width:100px;";
$img_sign="height:100px; width:100px;";

/* 
    ****** Profile/Signature ****** 
*/
$sqlProfSign="SELECT StuProfFile,StuSignFile from TabStuProfSign where StuUniqId='$StuUniqId' and StuStat='1' and StuId='$ReqStuId' limit 1";
$ResProfSign=fexecute($sqlProfSign);
while($GetProfSign=farray_fetch($ResProfSign))
{
    extract($GetProfSign);
}

$photo="../uploads/".$StuUniqId."/".$StuProfFile;
$sign="../uploads/".$StuUniqId."/".$StuSignFile;

/* 
    ****** Personal Data ****** 
*/
$sqlStuPersonal="SELECT `StuRgNo`,`StuSnNo`, `StuAdmMode`, `StuWrkFlwMode` ,`StuAdmDate`,`StuFirstNameEng`, `StuFirstNameMar`, `StuMidNameEng`, `StuMidNameMar`, `StuLastNameEng`, `StuLastNameMar`, `StuMothNameEng`, `StuMothNameMar`, `StuFullNameEng`, `StuFullNameMar`, `StuGender`, `StuBirthDate`, `StuBirthPlace`, `StuMaritalStat`, `StuBloodGroup`, `StuMotherTongue`, `StuReligion`,`StuAge`,`StuAppNo` from TabStuPersonal where StuUniqId='$StuUniqId' and StuStat='1' and  StuId='$ReqStuId' limit 1";
$ResStuPersonal=fexecute($sqlStuPersonal);
while($GetStuPersonal=farray_fetch($ResStuPersonal))
{
    extract($GetStuPersonal);
}
$StuBirthDate=date("d-m-Y", strtotime($StuBirthDate));

/* 
    ****** Address Data ****** 
*/
$sqlStuAddress="SELECT `StuAddrId`, `StuUniqId`, `StuMobNo`, `StuLandNo`, `StuEmailId`, `StuNationality`, `StuDomicile`, `StuRegion`, `StuAddrC`, `StuCountryC`, `StuStateC`, `StuDistrictC`, `StuTehsilC`, `StuCityC`, `StuPinC`, `StuSameAddr`, `StuAddrP`, `StuCountryP`, `StuStateP`, `StuDistrictP`, `StuTehsilP`, `StuCityP`, `StuPinP` from  TabStuAddress where StuUniqId='$StuUniqId' and StuStat='1' and StuId='$ReqStuId' limit 1";
$ResStuAddress=fexecute($sqlStuAddress);
while($dataStuAddress=farray_fetch($ResStuAddress))
{
    extract($dataStuAddress);
}

/* 
    ****** Academic Data ****** 
*/
$sqlStuAcademic="select `StuUniqId`, `StuAdmType`, `StuAcadFacId`, `StuAcadCoLvl`, `StuAcadCoId`, `StuAcadBrId`, `StuAcadEmId`, `StuAcadCgId` from  TabStuAcademic where StuUniqId='$StuUniqId' and StuStat='1' and StuId='$ReqStuId' limit 1";
$ResStuAcademic=fexecute($sqlStuAcademic);
while($AcadData=farray_fetch($ResStuAcademic))
{
    extract($AcadData);
}
// $StuAdmType=$ArrCdTypCdId['DAdmTyp'][$StuAdmType];
// $StuAcadFacId=GetMasterName('Faculty',$StuAcadFacId);
// $StuAcadCoLvl=GetMasterName('CtCourseLevel',$StuAcadCoLvl);
// $StuAcadCoName=GetMasterName('Courses',$StuAcadCoId);
// $StuAcadBrName=GetMasterName('branch',$StuAcadBrId);
// $StuAcadEmName=GetMasterName('Exams',$StuAcadEmId);
// $StuAcadCgName=GetMasterName('Colleges',$StuAcadCgId);

/* 
    ****** Reservation Data ****** 
*/
$sqlReservation="SELECT `StuResId`, `StuUniqId`, `StuConstiCate`, `StuConstiSubCate`, `StuCaste`, `StuSubCaste`, `StuAdmCate`, `StuAdmQuota`, `StuCasteCert`, `StuCasteValCert`, `StuNonCrmCert`, `StuNonCrmValDt`, `StuMinority`, `StuPhyHand`, `StuOrphan`, `StuSocialRes`, `StuOrphanType`,`StuInHouse` FROM `TabStuReservation` where StuUniqId='$StuUniqId' and StuStat='1' and StuId='$ReqStuId' limit 1";
$ResReservation=fexecute($sqlReservation);
while($dataReservation=farray_fetch($ResReservation))
{
    extract($dataReservation);
}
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

/* 
    ****** Additional Data ****** 
*/
$sqlExtraInfo="SELECT `StuExtraId`, `StuUniqId`, `StuOrgDonate`, `StuVoteId`, `StuAadhaarNo`, `StuPanNo`, `StuPassPort`, `StuFromDate`, `StuToDate`, `StuPrevUnivType`, `StuOrphan`, `StuHostelAccod`, `StuDriLiceNo`, `StuFmlyInc` FROM `TabStuExtraInfo` where StuUniqId='$StuUniqId' and StuStat='1' and StuId='$ReqStuId' limit 1 ";
$ResExtraInfo=fexecute($sqlExtraInfo);
while($dataExtraInfo=farray_fetch($ResExtraInfo))
{
    extract($dataExtraInfo);
}

$StuFromDate=date("d-m-Y", strtotime($StuFromDate));
$StuToDate=date("d-m-Y", strtotime($StuToDate));

// Master Fetch

$StuDistrictC=$ArrDistricts[$StuDistrictC];
$StuDistrictP=$ArrDistricts[$StuDistrictP];
$StuTehsilC=$ArrTowns[$StuTehsilC];
$StuTehsilP=$ArrTowns[$StuTehsilP];
$StuStateC=$ArrState[$StuStateC];
$StuStateP=$ArrState[$StuStateP];
$StuGender = $ArrCodeMast['SX'][$StuGender]['CdDesc'];
$StuMaritalStat = $ArrCdTypCdId['RL'][$StuMaritalStat];
$StuBloodGroup = $ArrCdTypCdId['BLD_GRP'][$StuBloodGroup];
$StuMotherTongue = $ArrLanguageMast[$StuMotherTongue];
$StuReligion=$ArrReligionMaster[$StuReligion];
$StuNationality=$ArrCountryMaster[$StuNationality];
if($StuDomicile=='4'){ $StuDomicile=$ArrCdTypCdId['FC'][$StuDomicile]; }
elseif($StuDomicile!='4'){ $StuDomicile=$ArrCdTypCdId['DO'][$StuDomicile]; }
$StuCaste=$ArrCastMast[$StuCaste];
$StuConstiCate=$ArrCatMast[$StuConstiCate];
$StuAdmQuota=$ArrAdmsnQuota[$StuAdmQuota];
$StuMinority=$ArrMinorityMaster[$StuMinority];

// Master Fetch

?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<?php
if ($PrintMode == 'html') 
{
    ?>
    <link rel="stylesheet" type="text/css" href="../css/bootstrap.min.css">
    <?php 
}
?>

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
    #declaration{
        text-align: justify !important;
        font-size: 12px !important;
        border: 1px solid black;
        padding: 1% !important;
    }
    .hideMr{ display: none !important;}
</style>
</head>
<body>
<div class="container-fluid">	
<div class="col-md-12" id="printdata">
<table  width="100%" style="font-size: 15px; border-collapse: collapse;" border="1"> 
    <tbody>
        <tr>
            <td align="center" rowspan="2"><img src="<?php echo UNIVERSITY_LOGO; ?>" height="50px" width="50px" /></td>
            <td align="center" rowspan="2">
                <h2><?= UNIVERSITY_NAME_HALLTICKET; ?></h2>
                <h2>Registration
                    <?php 
                        if (PARAM_CONFIG_MODE == 'SSUHS') 
                        { 
                            echo "/ Exam";
                        }
                    ?> 
                    Form</h2>
            </td>
        </tr>
    </tbody>
</table>
<table  width="100%" style="font-size: 15px; border-collapse: collapse;" border="1"> 
    <tbody>
        <tr>
            <td colspan="2"><b>Application Date <span class="hideMr"> ( अर्जाची तारीख़ ) </span> </b> <?= date("d-m-Y", strtotime($StuAdmDate)); ?></td>
            <?php 
            $UserName= get_val("SELECT uname from CtLogin where login_id='$login_id' limit 1","uname");
            ?>
            <td colspan="2"><b>Registration No</b> :<? echo $StuRgNo; ?></td>
            <td style="vertical-align:middle; text-align:center;" rowspan="6"> 
            <?php 
                if (file_exists($photo)) 
                { 
                    ?>
                        <img src="<? echo $photo; ?>" style="<? echo $img_photo?>"><br>
                    <?php
                }
                else 
                {
                    echo "Profile Not Available <br>";
                }
                if (file_exists($sign)) 
                { 
                    ?>
                        <img src="<? echo $sign; ?>" style="<? echo $img_sign?>">
                    <?php
                }
                else 
                {
                    echo "Signature Not Available<br>";
                }
            ?>
            </td>
        </tr>
        <tr>
            <th colspan="4">Personal Information <span class="hideMr"> (वैयक्तिक महिती) </span> :- </th>
        </tr>
        <?php 
        if(PARAM_CONFIG_MODE != "SSUHS")
        { 
            ?>
            <tr>
                <td></td>
                <th>Last Name <span class="hideMr"> (आडनाव) </span></th>
                <th>First Name <span class="hideMr"> (पहिले नाव) </span></th>
                <th>Father’s/ Husband’s Name <span class="hideMr"> (वडिलांचे नाव/ पतीचे नाव)</span></th>
            </tr>
            <tr>
                <th>Candidate's Name <span class="hideMr"> (विद्यार्थ्याचे नाव) </span></th>
                <td><? echo strtoupper($StuLastNameEng)?></td>
                <td><? echo strtoupper($StuFirstNameEng)?></td>
                <td><? echo strtoupper($StuMidNameEng)?></td>
            </tr>
            <tr>
                <th>Mother’s Name <span class="hideMr"> (आईचे नाव) </span></th>
                <td><? echo strtoupper($StuMothNameEng)?></td>
                <th>Full Name <span class="hideMr"> (पूर्ण नाव)</span></th>
                <td><? echo strtoupper($StuFullNameEng)?></td>
            </tr>
            <?php 
        }
        else
        {
            ?>
            <tr>
                <th>Candidate's Name </th>
                <td colspan="3"><? echo strtoupper($StuFullNameEng)?></td>
            </tr>
            <tr>
                <th>Father’s Name</th>
                <td colspan="3"><? echo strtoupper($StuMidNameEng)?></td>
            </tr>
            <tr>
                <th>Mother’s Name</th>
                <td colspan="3"><? echo strtoupper($StuMothNameEng)?></td>
            </tr>
            <?php 
        } 
        ?>
        <tr>
            <th>Marital Status <span class="hideMr"> (वैवाहिक स्थिती)</span></th>
            <td><? echo $StuMaritalStat; ?></td>
            <th>Mother Tongue <span class="hideMr"> (मातृभाषा)</span></th>
            <td><? echo $StuMotherTongue; ?></td>
        </tr>
        <tr>
            <td><b>Place of Birth <span class="hideMr"> (जन्मस्थान) </span></b> <?= $StuBirthPlace; ?> </td>
            <td><b>Gender <span class="hideMr"> (लिंग) </span></b> <?= $StuGender;?></td>
            <td colspan="3"><b>Date of Birth <span class="hideMr"> (जन्म तारीख) </span></b> <?= $StuBirthDate; ?></td>
        </tr>
        <tr>
            <td><b>Blood Group <span class="hideMr"> (रक्त गट) </span></b> <?= $StuBloodGroup; ?> </td>
            <?php 
            if(PARAM_CONFIG_MODE != "SSUHS")
            { 
                $ColSpanCountry = 3;
                ?>
                <td><b>Religion <span class="hideMr"> (धर्म) </span></b> <?= $StuReligion;?></td>
                <?php
            }
            else { $ColSpanCountry = 4; }
            ?>
            <td colspan="<?php echo $ColSpanCountry; ?>"><b>Country of Citizenship <span class="hideMr"> (नागरिकत्व) </span></b> <?= $StuNationality; ?></td>
        </tr>
        <tr>
            <th colspan="5">Address for Correspondance <span class="hideMr"> (संपर्कसाठी पत्ता ) </span> :- </th>
        </tr>
        <?php 
            if(PARAM_CONFIG_MODE != "SSUHS")
            {
                ?>
                    <tr>
                        <td><b>State <span class="hideMr"> (राज्य) </span> </b><?= $StuStateC; ?> </td>
                        <td><b>District <span class="hideMr"> (जिल्हा) </span> </b><?= $StuDistrictC; ?> </td>
                        <td><b>Tahsil <span class="hideMr"> (तहसील) </span> </b><?= $StuTehsilC; ?> </td>
                        <td><b>City/Town/ Village <span class="hideMr"> (शहर / गाव / खेडे ) </span></b> <?= $StuCityC; ?> </td>
                        <td></td>
                    </tr>
                    <tr>
                        <th>Address  (House no,street/area/suburb etc.)  <span class="hideMr"> घर क्रमांक, रस्ता / क्षेत्र / उपनगर इ. </span></th>
                        <td colspan="3"><?= $StuAddrC; ?></td>
                        <td><b>Pin Code <span class="hideMr"> (पिन कोड) </span>:</b> <?= $StuPinC; ?></td>
                    </tr>
                    <tr>
                        <th colspan="5">Permanent Address  <span class="hideMr"> (स्थायी पत्ता ) </span></th>
                    </tr>
                    <tr>
                        <td><b>State <span class="hideMr"> (राज्य) </span>:</b> <?= $StuStateP; ?> </td>
                        <td><b>District <span class="hideMr"> (जिल्हा) </span>: </b><?= $StuDistrictP; ?> </td>
                        <td><b>Tahsil <span class="hideMr"> (तहसील) </span>: </b><?= $StuTehsilP; ?> </td>
                        <td><b>City/Town/ Village <span class="hideMr"> (शहर / गाव / खेडे ) </span>:</b> <?= $StuCityP; ?> </td>
                        <td></td>
                    </tr>
                    <tr>
                        <th>Address  (House no,street/area/suburb etc.) <span class="hideMr">  घर क्रमांक, रस्ता / क्षेत्र / उपनगर इ. </span></th>
                        <td colspan="3"><?= $StuAddrP; ?></td>
                        <td><b>Pin Code<span class="hideMr"> (पिन कोड)</span></b> <?= $StuPinP; ?></td>
                    </tr>
                <?php
            }
            else 
            { 
                ?>
                    <tr>
                        <td><b>State <span class="hideMr"> (राज्य) </span> </b><?= $StuStateC; ?> </td>
                        <td><b>District <span class="hideMr"> (जिल्हा) </span> </b><?= $StuDistrictC; ?> </td>
                        <td colspan="3"><b>Tahsil <span class="hideMr"> (तहसील) </span> </b><?= $StuTehsilC; ?> </td>
                    </tr>
                    <tr>
                        <th>Address  (House no,street/area/suburb etc.)  <span class="hideMr"> घर क्रमांक, रस्ता / क्षेत्र / उपनगर इ. </span></th>
                        <td colspan="4"><?= $StuAddrC; ?></td>
                    </tr>
                    <tr>
                        <th colspan="5">Permanent Address  <span class="hideMr"> (स्थायी पत्ता ) </span> :- </th>
                    </tr>
                    <tr>
                        <td><b>State <span class="hideMr"> (राज्य) </span>:</b> <?= $StuStateP; ?> </td>
                        <td><b>District <span class="hideMr"> (जिल्हा) </span>: </b><?= $StuDistrictP; ?> </td>
                        <td colspan="3"><b>Tahsil <span class="hideMr"> (तहसील) </span>: </b><?= $StuTehsilP; ?> </td>
                    </tr>
                    <tr>
                        <th>Address  (House no,street/area/suburb etc.) <span class="hideMr">  घर क्रमांक, रस्ता / क्षेत्र / उपनगर इ. </span></th>
                        <td colspan="4"><?= $StuAddrP; ?></td>
                    </tr>
                <?php
            }
            ?>

        <tr>
            <th colspan="5">Contact details<span class="hideMr"> (संपर्काची माहिती)</span> :- </th>
        </tr>
        <tr>
            <td colspan="2"><b>Mobile Number<span class="hideMr"> (भ्रमणध्वनि क्रमांक )</span></b> <?= $StuMobNo; ?> </td>
            <td colspan="3"><b>E-mail ID <span class="hideMr"> (ई - मेल आयडी)</span> </b><?= $StuEmailId; ?> </td>
        </tr>
        <?php 
        if (PARAM_CONFIG_MODE != 'SSUHS') 
        {
            ?>
            <tr>
                <th colspan="5">Reservation Information(आरक्षण माहिती) :- </th>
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
                <th colspan="5">Social Information (Additional Info)सामाजिक माहिती (अतिरिक्त माहिती) :- </th>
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
            <?php
        }
            $FileNameFinal="../uploads/".$StuUniqId."/";
            $SqlUpDocId="select StuFileDocId from TabStuDocument where StuUniqId='$StuUniqId'  and StuFileName!='' and StuDocRmkStat='0' and StuStat='1' and StuId='$ReqStuId'";
            $SqlCtListDoc="SELECT DocName,StuFileName FROM `CtListDoc` as l join TabStuDocument as d on l.DocId=d.StuFileDocId WHERE StuUniqId='$StuUniqId'  and StuFileName!='' and StuDocRmkStat='0' and StuStat='1' and StuId='$ReqStuId' and `DocIsDel`='0' ORDER BY `DocOrder`";
            $ResCtListDoc=fexecute($SqlCtListDoc);
            $Count=0;
            while($RowCtListDoc=farray_fetch($ResCtListDoc))
            {
                extract($RowCtListDoc);
                ?>
                <tr>
                    <td colspan="4">
                        <? echo ++$Count; ?>. <?echo $DocName; ?>
                    </td>
                    <td> <? echo "<a href='".$FileNameFinal.$StuFileName."' target='_BLANK'> Doc </a>"; ?></td>
                </tr>

                <?php 
            }
            ?>
        <tr>
            <th colspan="5">Educational Details <span class="hideMr"> (शैक्षणिक तपशील) </span> :- </th>
        </tr>
    </tbody>
</table>
<table width="100%" id="StudEduDetailsTbl" style="font-size: 15px; border-collapse: collapse;" 
    border="1" > 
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
            <th style="text-align:center;width:10%;">Percentage</th>
        </tr>
    </thead>
    <tbody>
    <?php
    /*  Qualification table conditions */
        $ArrForObtMinMax=array("Obt"=>'Obt Marks',"Min"=>'Min Marks',"Max"=>'Max Marks');

        $UsrRoleId=$_SESSION['UsrRoleId'];
        $StuAcadEmSrNo=GetEmSrNo($StuAcadEmId);
        $ViewMode = 'ViewMode';

        if($StuAdmMode=='0')
        {
            $AdmModeCondi=" and  ( ElgCoAdmMode  like '%|2|%' or ElgCoAdmMode  like '%|3|%' )";
        }
        else
        {
            $AdmModeCondi="and ElgCoAdmMode  like '%|$StuAdmMode|%'";
        }

        $SessionCondi='';
        if(empty($_SESSION['StuSnNo']))
        {
            $SessionCondi="SELECT SnNo FROM `Sessions` where SnStatus='O' and SnAdmStat='1'";
        }
        else{ $SessionCondi=$_SESSION['StuSnNo'];  }
        if($StuWrkFlwMode=='3' and $UsrRoleId=='R25')
        {
           $ConditionCouElg=" ElgCoSnNo in ($SessionCondi) and AdmEmSrNo='1' $AdmModeCondi";
        }
        elseif($StuWrkFlwMode=='3')
        {
           $ConditionCouElg=" ElgCoSnNo in ($SessionCondi) and AdmEmSrNo='1'  $AdmModeCondi ";
        }
        else
        {
           $ConditionCouElg="ElgCoSnNo='$StuSnNo' and AdmCoId='$StuAcadCoId' and AdmBrId='$StuAcadBrId' and AdmEmSrNo='$StuAcadEmSrNo'  $AdmModeCondi";
        }
        /*  Qualification table conditions */

        $ArrStuQualificationFields=['StuQualId', 'StuQualLvl', 'StuQualStr', 'StuQualUni', 'StuQualName', 'StuQualPassYr', 'StuQualRgNo', 'StuQualSeatNo', 'StuQualMarksObt', 'StuQualMarksTot', 'StuQualPercent', 'StuQualClass','StuQualGrade','StuQualSubjName','StuQualPlace','StuQualDoc','StuQualClg','StuQualMarksJsonData'];
        $SqlTabStuQualification="SELECT `" . implode($ArrStuQualificationFields, "`, `") . "` FROM `TabStuQualification` WHERE `StuUniqId`='$StuUniqId' AND `StuStat`='1' AND `EntryStat`='E' and StuId='$ReqStuId'";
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
            ?>
            <tr>
                <td style="text-align:center;"><? echo ++$Count; ?></td>
                <td><? echo $StuQualLvlName; ?></td>
                <td><? echo $StuQualUniName; ?></td>
                <td><? echo $StuQualCoName; ?></td>
                <td style="text-align:center;"><? echo $StuQualPassYr; ?></td>
                <td style="text-align:center;"><? echo $StuQualRgNo; ?></td>
                <td style="text-align:center;"><? echo $StuQualSeatNo; ?></td>
                <td style="text-align:center;"><? echo $StuQualMarksObt; ?></td>
                <td style="text-align:center;"><? echo $StuQualMarksTot; ?></td>
                <td style="text-align:center;"><? echo $StuQualPercent; ?></td>
            </tr>
            <?php 
            if (PARAM_CONFIG_MODE == 'SRTMU') 
            { 
                ?>
                <tr style="margin-top: 5px;">
                    <td colspan="10">
                        <?php
                        $ShowInPDF = 1;
                        $EncodedStuQualMarksJsonData=base64_encode($StuQualMarksJsonData);

                        $SpclId='NOTINUSED|'.$EncodedStuQualMarksJsonData.'|ViewMode|'.$StuQualName.'|'.$StuQualId;
                        include('TabStudEduDetailsSubTbl.php');
                        ?>
                    </td>
                </tr>
                <?php
            }
        }
        ?>  
     </tbody>
</table>
<?php
    if (PARAM_CONFIG_MODE != "SSUHS")
    {
        if ($AdmModeType != 3)
        {
            ?>
            <table width="100%" style="font-size: 15px; border-collapse: collapse;" border="1" >
                <tr>
                    <th colspan="5" align="left" style="font-size:15px;">Admission Prefrences List (प्रवेश प्राधान्य यादी) :- </th>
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
            <?php
        }
        else
        {
            $StuSnNo = base64_decode($_GET['SN']);
            $SqlPreAdmStudRequest="SELECT StudReqAdmModeId,StudReqAmnt,StudReqPayStat FROM `PreAdmStudRequest` where StudReqSnNo='$StuSnNo' and StudReqStuId='$StuId' and StudReqUniqId='$StuUniqId' and StudReqStat='1' and EntryStat='E' and StudReqAdmMode='3'";
            $ResSqlPreAdmStudRequest=fexecute($SqlPreAdmStudRequest);
            $NumRows=mysqli_num_rows($ResSqlPreAdmStudRequest);
            unset($ArrStudReqAdmModeId); $ArrStudReqAmnt=array(); $ArrStudReqPayStat=array();
            while($StudRequestData=farray_fetch($ResSqlPreAdmStudRequest))
            {
                extract($StudRequestData);
                $ArrStudReqAdmModeId[]=$StudReqAdmModeId;
                $ArrStudReqAmnt[$StudReqAdmModeId]=$StudReqAmnt;
                if($StudReqPayStat=='1')
                {
                    $ArrStudReqPayStat[$StudReqAdmModeId]=$StudReqAdmModeId;
                }
                
            }

            $ArrToUnset=array('ArrAdmCoId','','ArrAdmBrId','ArrAdmEmSrNo','MasterINfo','MasterElgCoPId','MasterElgCoGrpCode','ArrStuQualName','ArrPrefAdmModeId','ArrPrefAdmCoId');
            foreach($ArrToUnset as $aa)
            {
                unset($$aa);
            }

            $SqlQualStream="SELECT AdmCoId,AdmBrId,AdmEmSrNo,ElgCoGrpCode,ElgCoPId FROM `CoursesElg` WHERE ElgCoSnNo='$StuSnNo' and ElgCoAdmMode like '%|3|%' and ElgCoStat='1'";
            $ResQualStream=fexecute($SqlQualStream);
            while($GetQualStream=farray_fetch($ResQualStream))
            {
                extract($GetQualStream);
                $MasterINfo[]='|'.$AdmCoId.'|'.$AdmBrId.'|'.$AdmEmSrNo.'|';
                $MasterElgCoPId[]=$ElgCoPId;
                $MasterElgCoGrpCode[]=$ElgCoGrpCode;
                $MasterElgCoGrpCode1[]=array_filter(explode('|',$ElgCoGrpCode));
            }

            $AssociativeElg=array();
            $UniqMasterINfo=array_unique($MasterINfo);
            $ArrGroupCode=array_unique(array_filter(explode('|',implode('',$MasterElgCoGrpCode)))) ;

            foreach($UniqMasterINfo as $index =>$MInfo)
            {
                unset($TempArr);unset($GroupWiseINfo);
                foreach($MasterINfo as $index1 =>$MChildInfo)
                {
                    if($MChildInfo==$MInfo)
                    {
                    foreach($ArrGroupCode as $Grpindex =>$Group)
                    {
                            if(in_array($Group,$MasterElgCoGrpCode1[$index1]))
                            {
                                $GroupWiseINfo[]=$Group.'=>'.$MasterElgCoPId[$index1];
                            }
                    }
                    }
                }
                foreach($ArrGroupCode as $Grpindex =>$Group)
                {
                    UNSET($GroupWisePId);
                    foreach($GroupWiseINfo as $Grpindex =>$TempVal)
                    {  
                        $TempArrGrp=explode('=>',$TempVal);
                        if($TempArrGrp[0]==$Group)
                        {
                            $GroupWisePId[]=$TempArrGrp[1];
                        }
                    }
                    $TempArr[$Group]=implode('|',$GroupWisePId);
                }
                $AssociativeElg[$MInfo]=$TempArr;
            }

            $SqlTabStuQualification="select StuQualName from TabStuQualification where StuUniqId='$StuUniqId' and StuId='$StuId' and StuStat='1' and EntryStat='E'";
            $ResSqlTabStuQualification=fexecute($SqlTabStuQualification);
            while($GetTabStuQualification=farray_fetch($ResSqlTabStuQualification))
            {
                extract($GetTabStuQualification);
                $ArrStuQualName[]=$StuQualName;
            }

            foreach($AssociativeElg as $MasterInfoIndex => $ArrGrpWiseElg)
            {
                foreach($ArrGrpWiseElg as $Index => $GrpWiseElg)
                {
                    $GrpWiseElgArr=explode('|',$GrpWiseElg);
                    $result = array_intersect($GrpWiseElgArr, $ArrStuQualName);
                    //echo "intersect";print_r($result);echo "count Check ".count($result)."==".count($GrpWiseElgArr) ."<br>";
                    if(count($result)==count($GrpWiseElgArr))
                    {
                        $MasterInfoInArray=explode('|',$MasterInfoIndex);
                        $ArrAdmCoId[]=$MasterInfoInArray[1];
                        $ArrAdmBrId[]=$MasterInfoInArray[2];
                        $ArrAdmEmSrNo[]=$MasterInfoInArray[3];
                    }
                }
            }
            $ImpArrAdmCoId="'".implode("','",array_unique($ArrAdmCoId))."'";
            $ImpArrAdmBrId="'".implode("','",array_unique($ArrAdmBrId))."'";
            $ImpArrAdmEmSrNo="'".implode("','",array_unique($ArrAdmEmSrNo))."'";


            $CurrentDt=date('Y-m-d');
            $SnSrNo=GetSnSrNo($StuSnNo);
            $SqlCourses="SELECT CoName,CfCoId FROM `Courses` where CfCoId in($ImpArrAdmCoId)";
            $ResSqlCourses=fexecute($SqlCourses);
            $ArrCourses=array();
            while($CourseData=farray_fetch($ResSqlCourses))
            {
                extract($CourseData);
                $ArrCourses[$CfCoId]=$CoName;
            }

            $Sqlbranch="SELECT branch_name,CfBrId FROM `branch` where CfBrId in($ImpArrAdmBrId)";
            $ResSqlbranch=fexecute($Sqlbranch);
            $ArrBranch=array();
            while($branchData=farray_fetch($ResSqlbranch))
            {
                extract($branchData);
                $ArrBranch[$CfBrId]=$branch_name;
            }

            $CommomInQuery="SELECT  distinct PrefAdmModeId,PrefAdmCoId,PrefAdmBrId FROM `AdmModePref` where PrefSnNo='$StuSnNo' and PrefAdmMode='3' and PrefAdmCoId in($ImpArrAdmCoId) and PrefAdmBrId in($ImpArrAdmBrId) and PrefAdmEmSrNo in ($ImpArrAdmEmSrNo) and PrefAdmStat='1'";
            $ResCommomInQuery=fexecute($CommomInQuery);
            while($PrefAdmModeIdData=farray_fetch($ResCommomInQuery))
            {
                extract($PrefAdmModeIdData);
                $ArrPrefAdmModeId[]=$PrefAdmModeId;
                $ArrPrefAdmCoId[]=$PrefAdmCoId."*".$PrefAdmBrId;
            }

            $UniqArrPrefAdmModeId=array_unique($ArrPrefAdmModeId);
            $ImploUniqArrPrefAdmModeId="'".implode("','",$UniqArrPrefAdmModeId)."'";

            $AdmModeWiseCourse=array();
            foreach($UniqArrPrefAdmModeId as $PrefAdmModeId)
            {
                $PrefAdmCoId='';
                foreach($ArrPrefAdmModeId as $KeyValue=>$Value)
                {
                    if($Value==$PrefAdmModeId)
                    {
                        $PrefAdmCoId=$PrefAdmCoId."|".$ArrPrefAdmCoId[$KeyValue];
                    }
                }
                $AdmModeWiseCourse[$PrefAdmModeId]=$PrefAdmCoId;

                $FeeDetails=''; 
                $SqlPreAdmSnCalChild="SELECT SnCalDtType FROM `PreAdmSnCalChild` where SnCalSnNo='$StuSnNo' and SnCalAdmModeId='$PrefAdmModeId' and SnCalForId='3' and SnCalAdmStat='1' and EntryStat='E' and SnCalAdmFrmDt <= '$CurrentDt' and SnCalAdmEndDt >= '$CurrentDt' order by SnCalChildId desc limit 1";
                $SnCalDtType=get_val($SqlPreAdmSnCalChild,"SnCalDtType");

                if($StuPhyHand=='-11')//pwd=no
                {
                    $ParamForFeeCon=$StuConstiCate;
                }
                elseif($StuPhyHand!='-11')
                {
                    $ParamForFeeCon='-11';
                }
                $SqlPreAdmFeeConfig="SELECT FeeConfFor,FeeConfAmount2,FeeConfAmount1 FROM `PreAdmFeeConfig` where FeeConfSnNo='$StuSnNo' and FeeConfStat='1' and EntryStat='E' and FeeConfAdmModeId='$PrefAdmModeId' and FeeConfDtType='$SnCalDtType' and FeeConfFor in ($ParamForFeeCon)";
                $ResSqlPreAdmFeeConfig=fexecute($SqlPreAdmFeeConfig);
                while($DataFeeConfig=farray_fetch($ResSqlPreAdmFeeConfig))
                {
                    extract($DataFeeConfig);
                    $FeeDetails=$FeeDetails."*".$FeeConfFor."*".$FeeConfAmount1."*".$FeeConfAmount2."*";
                }

                $AdmModeIdWiseFeeDet[$PrefAdmModeId]=$FeeDetails;
            }
            ?>
            <table border="1" style="border-collapse: collapse;width: 100%;">
                <thead>
                    <tr>
                        <th colspan="6" align="left" style="font-size:15px;">Admission Prefrences List (प्रवेश प्राधान्य यादी):</th>
                    </tr>
                    <tr>
                        <th style='text-align:center' width="5%" >Sr No.</th>
                        <th style="padding-left:15px!important;">Apply For</th>
                        <th style='text-align:center'>Application Fees</th>
                        <th style="text-align:center;">Paid Status</th>
                        <th style="padding-left:15px!important;">Applicable For</th>
                    </tr>
                </thead>
                <tbody> <?
                    
                    $SqlCoSchedules="SELECT CShAdmModeId  FROM `CoSchedules` WHERE `CShSnNo` = '$StuSnNo' and CShStatus!='1'";
                    $ResSqlCoSchedules=fexecute($SqlCoSchedules); unset($ArrCShAdmModeId);
                    while($DataCoSchedules=farray_fetch($ResSqlCoSchedules))
                    {
                        extract($DataCoSchedules);
                        $ArrCShAdmModeId[]=$CShAdmModeId;
                    }
                    $SqlAdmModeConfig="SELECT AdmModeId,AdmModeName,AdmModeType FROM `AdmModeConfig` where AdmModeType='3' and AdmModeStat='1' and AdmModeId in ($ImploUniqArrPrefAdmModeId) ";
                    $ResAdmModeConfig=fexecute($SqlAdmModeConfig);
                    $NumRows=mysqli_num_rows($ResAdmModeConfig);
                    $C=1;
                    if($NumRows > 0)
                    {
                        while($AdmModeData=farray_fetch($ResAdmModeConfig))
                        {
                            extract($AdmModeData);
                            $AdmIdWiseFeesSet=$AdmModeIdWiseFeeDet[$AdmModeId];
                        
                            $AdmIdWiseCourse=array_unique(array_filter(explode('|',$AdmModeWiseCourse[$AdmModeId])));
                            if(in_array($AdmModeId,$ArrStudReqPayStat))
                            {
                                ?>
                                <tr>
                                    <td align="center" rowspan="<? echo count($AdmIdWiseCourse)+1;?>" >
                                        <? echo $C++;?>
                                    </td>
                                    <td rowspan="<? echo count($AdmIdWiseCourse)+1;?>" style="padding-left:15px!important;"><? echo $AdmModeName;?></td>
                                    <td align="center" id="Fees_<?echo $AdmModeId;?>" width="10%" rowspan="<? echo count($AdmIdWiseCourse)+1;?>"> <? echo $ArrStudReqAmnt[$AdmModeId];?> </td>
                                    <td width="10%" rowspan="<? echo count($AdmIdWiseCourse)+1;?>" align="center"> 
                                    <? //if(in_array($AdmModeId,$ArrStudReqPayStat)){ echo "Paid";}?> Paid </td>
                                </tr>
                                
                                <?php
                                foreach($AdmIdWiseCourse as $CourseBranch)
                                {
                                    $ArrCourseBranch=explode('*',$CourseBranch);
                                    ?> <tr><td style="padding-left:15px!important;"><? echo $ArrCourses[$ArrCourseBranch[0]].' ( '.$ArrBranch[$ArrCourseBranch[1]].' ) ';?></td></tr><?
                                } 
                            }   
                        }
                    }
                    ?>
                </tbody>
            </table>
            <?php 
        } 
    }
?>
<div id="declaration">
<?php 
    if (PARAM_CONFIG_MODE != "PAHSU")
    {
        $Declaration = 'Declaration by the Student
        I hereby declare that, I have read the rules related to admission as given in the prospectus/ website and that the information/ Documents furnished by me
        are true and complete to the best of my knowledge. If the information/ Documents are found to be incorrect at any point, my Admission will stand
        cancelled & I am liable to be prosecuted & Institute will not be responsible for the same.';
    }
    else
    {
        $Declaration = 'Declaration by the Student
        I hereby declare that all the information furnished by me in this application form is true, complete and correct to the best of my knowledge and belief. I do
        understand that I need to obtain and produce all the required documents.
        I Student name, student form no. admit to having understood what constitutes ragging and sexual harassment I am liable for punishment according to the university regulations.Completing the online application form does not guaranty admission in that particular course/program all admission are through entrance test /merit as per the requirement of program and faculty norms. See faculty prospectus for details.
        I herby declare that I shall refrain from engaging in any behaviour or activity that is prohibited as per the university regulations.';
    } 
    echo $Declaration;
?>
</div>
<table  width="100%" style="font-size: 15px; border-collapse: collapse;" border="1"> 
    <tbody>
      
        <tr>
            <td colspan="2">Place <span class="hideMr"> (जागा) </span></td>
            <td colspan="2">Date <span class="hideMr"> (तारीख) </span>:</td>
            <td colspan="2"><br>( Signature of the Candidate):</td>
        </tr>
    </tbody>
</table>
</div>  
</div>
</body>
</html>

<?php
if ($PrintMode != 'html') 
{
    $html=ob_get_contents();
    ob_end_clean();
    $mpdf->WriteHTML($stylesheet, 1);
    $mpdf->WriteHTML($html);
    $mpdf->Output('RegistrationForm.pdf', 'I');
}
elseif ($PrintMode == 'html') 
{
    ?>
        <br>
		<div class="text-center">
	        <div class="form-group">
	            <input id="Submit1" type="submit" value="Print Application" class="btn btn-success" onclick="printIframe();">
	        </div>
    	</div>
        <script type="text/javascript">
            function printIframe() 
            {
                var divContents = document.getElementById("printdata").innerHTML;
                var printWindow = window.open('', '', 'height=600,width=900');
                printWindow.document.write('<html><head><style type="text/css">#StudEduDetailsTbl thead th { font-size:14px;padding:8px 3px !important;border: 1px solid #000;		text-align: center;}#StudEduDetailsTbl tbody td {font-size:12px;padding:8px 3px !important;text-align: center;}table th {text-align:left;padding-left:1%;		padding-top:8px;padding-bottom:8px;border: 1px solid #000;font-size: 14px;}table td {		text-align:left;padding-left:1%;padding-right: 1%;padding-top: 8px;		padding-bottom: 8px;border: 1px solid #000;font-size: 14px;}.UniversityName{    	text-align: center;vertical-align: middle;font-weight: bolder;font-size: 5px;}a{    	text-decoration: none !important;font-size: 15px;font-weight:bolder;    	padding-left: 2%;}a:visited, a:hover, a:focus, a:focus-within, a:active{color: #337ab7 !important;}</style>');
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
    <?php
}
?>