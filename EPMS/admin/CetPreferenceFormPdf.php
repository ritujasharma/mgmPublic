<?php
    require_once("../shared/shared_files.php");
    extract($_POST);
    date_default_timezone_set('Asia/Kolkata');
    $TimeStamp=date('d-m-Y h:i:s A');
    extract($_POST);
    include('../MPDF/mpdf.php');
    $mpdf=new mPDF('win-1252','A4-L','','',15,15,60,10,10,10);
    $mpdf->SetDisplayMode('fullpage');
    if($CapConfigPrefMode=='1'){ $StudPrefCapId='1';}
    $mode='';
     $GetPreAdmStudPref="SELECT `StudPrefId`,`StudPrefSeqNo` FROM `PreAdmStudPref` WHERE `StudPreStudId`='$StuId' and `StudPrefAdmMode`='3' and `StudPrefAdmModeId`='$AdmModeId' and `StudPrefCapId`='$StudPrefCapId' and `StudPrefStat`='1'";
    $ResGetPreAdmStudPref=fexecute($GetPreAdmStudPref);
    $ArrToGetStudPrefSeqNo=array();unset($ArrToGetStudPrefId);
    while($GetPreAdmStudPrefData=farray_fetch($ResGetPreAdmStudPref))
    {
        $mode='edit';
        extract($GetPreAdmStudPrefData);
        $ArrToGetStudPrefId[]=$StudPrefId;
        $ArrToGetStudPrefSeqNo[$StudPrefId]=$StudPrefSeqNo;
    }
    
    $SnName=GetSnName($StuSnNo);
    $SqlIcr="select * from TabStuPersonal where  StuId='$StuId' limit 1";
    $DataIcr=farray_fetch(fexecute($SqlIcr));
    extract($DataIcr);
    $CandidateName=strtoupper($StuFirstNameEng." ".$StuMidNameEng." ".$StuLastNameEng);
    $StuGender=get_val("select CdDesc from codes where CdType='SX' and CdCode='$StuGender' limit 1","CdDesc");
    $Date=date_create($StuBirthDate);
    $StuBirthDate=date_format($Date,"d-m-Y");

    $AdmModeName=get_val("SELECT `AdmModeName` FROM `AdmModeConfig` WHERE `AdmModeId`='$AdmModeId' and `AdmModeStat`='1' limit 1","AdmModeName");

    $SqlPreAdmCapConfig="SELECT `CapConfigRndSrNo`,`CapConfigRndName` FROM `PreAdmCapConfig` WHERE `CapConfigSnNo`='$StuSnNo' and `CapConfigAdmModeType`='3' and `CapConfigAdmModeId` like '%|$AdmModeId|%' and `CapConfigStat`='1' and `EntryStat`='E' limit 1";
    $DataPreAdmCapConfig=farray_fetch(fexecute($SqlPreAdmCapConfig));
    extract($DataPreAdmCapConfig);
    $ArrForCapConfigRndSrNo=array_filter(explode('|',$CapConfigRndSrNo));
    $ArrForCapConfigRndName=array_filter(explode('|',$CapConfigRndName));
    
   
    $header='
        <table border="1" width="100%" style="border-collapse: collapse;">
            <tbody>
                <tr>
                    <td align="center"><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td>
                    <td align="center" colspan="4"><h3>'.UNIVERSITY_NAME_HALLTICKET.'</h3><br><h4>CET Preference Form List</h4></td>
                </tr>
            </tbody>
        </table>
        <table border="1" width="100%" style="border-collapse: collapse;">
            <tbody>
                <tr>
                    <td ><b>Academic Year :</b> '.$SnName.'</td>
                    <td ><b>Admission Mode Child :</b> '.$AdmModeName.'</td>
                </tr>
                <tr>
                    <td><b>Round Name :</b> '.$ArrForCapConfigRndName[array_search($StudPrefCapId,$ArrForCapConfigRndSrNo)].'</td>
                    <td ><b>Date of Birth :</b> '.$StuBirthDate.'</td>
                </tr>
                <tr>
                    <td><b>Candidate Name :</b> '.$CandidateName.'</td>
                    <td><b>Gender :</b> '.$StuGender.'</td>
                </tr>
                <tr>
                    <td><b>Maximum Prefrences :</b> '.$HiddenCapConfigPrefMax[$StudPrefCapId].'</td>
                    <td><b>Minimum Prefrences :</b> '.$HiddenCapConfigPrefMin[$StudPrefCapId].'</td>
                </tr>
            </tbody>
        </table>
        ';
        $mpdf->SetHTMLHeader($header);

        $footer='
        <table width="100%" style="border:0px !important;">
            <tr>
                <td width="13.33%"  style="font-size:12px; border:0px !important; text-align:center;">&nbsp;&nbsp;Page {PAGENO} of {nb}</td>
                <td style="font-size:12px; border:0px !important; text-align:right;">'.$TimeStamp.'</td>
            </tr>
        </table>
        ';
        $mpdf->SetHTMLFooter($footer);
?>
<div class="container">
<table Width="100%" border="1" style="border-collapse:collapse">
    <thead>
        <tr>
            <th style="text-align:center;">Sr. No.</th>
            <th style="text-align:left;">Course Name</th>
            <th style="text-align:left;">College Name</th>
            <th style="text-align:center;">Preference No.</th>
        </tr>
    </thead>
    <tbody>
        <?
        $SqlFetchPref="SELECT `PrefAdmFacId`,`PrefAdmCoId`,`PrefAdmBrId`,`PrefAdmCgId`,PrefId FROM `AdmModePref` WHERE `PrefSnNo`='$StuSnNo' and `PrefAdmMode`='3' and `PrefAdmModeId`='$AdmModeId' and `PrefAdmEmSrNo`='1' and `PrefAdmStat`='1' and `EntryStat`='E' and PrefId IN ( '" . implode($ArrToGetStudPrefId, "', '") . "' )";
        $SqlFetchPrefPagi=$SqlFetchPref.$PagiCondi;
        $ResFetchPref=fexecute($SqlFetchPrefPagi);
        $PrefCount = mysqli_num_rows($ResSqlColleges);
        $SrCounter=1;
        while($GetFetchPref=farray_fetch($ResFetchPref))
        {
            extract($GetFetchPref);
            $CourseNames=get_val("select CoName from Courses where CfCoId='$PrefAdmCoId' limit 1","CoName");
            $BranchNames=get_val("select branch_name from branch where CfBrId='$PrefAdmBrId' limit 1","branch_name");
            $CollegNames=get_val("select CgName from Colleges where CgId='$PrefAdmCgId' limit 1","CgName");
            ?>
            <tr>
                <td style="text-align:center;"><? echo $start+$SrCounter++; ?></td>
                <td style="text-align:left;"><? echo $CourseNames." - ".$BranchNames; ?></td>
                <td style="text-align:left;"><? echo $CollegNames; ?></td>
                <td style="text-align:center;"> <? echo $ArrToGetStudPrefSeqNo[$PrefId]; ?> </td>
            </tr><?
        }
       ?>
    </tbody>
</table>
<?
$html=ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML(utf8_encode($html)); // HTML contains invalid UTF-8 character(s) - this error we added this line
$mpdf->Output();
?>