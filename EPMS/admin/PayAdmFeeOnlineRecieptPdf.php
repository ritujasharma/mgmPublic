<?php
ob_start();
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];

date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');

include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4','','',10,10,50,10,10,10);
$mpdf->SetDisplayMode('fullpage');


if($_SESSION['CgId']!='') 
{
	$CgId=$_SESSION['CgId'];
}
else
{
	$CgId = $sel_college;
	$ColgCondi = " and acad.StuAcadCgId='$CgId'"; 
}
$CollegeName = get_val("select CgName from Colleges where CgId='$CgId' limit 1","CgName");
if(PARAM_CONFIG_MODE=="HBSU" AND $ADM_MODE=="2")
{   
    $TABLE_TABACAD = "TabStuAcademicTemp";
}
else
{
    $TABLE_TABACAD = "TabStuAcademic";
}
$SqlStudDetails="select per.StuFirstNameEng,per.StuMidNameEng,per.StuLastNameEng,per.StuRgNo,per.StuId,per.StuAppNo,per.StuSnNo,per.StuGender, res.StuPhyHand,res.StuSocialRes,res.StuConstiCate,acad.StuAcadFacId,acad.StuAcadCoId,acad.StuAcadBrId,acad.StuAcadEmId,acad.StuAcadCgId from  TabStuPersonal as per join TabStuReservation as  res ON per.StuId = res.StuId join $TABLE_TABACAD as acad ON per.StuId = acad.StuId where per.StuUniqId='$StuUniqId' and acad.StuAcadFacId='$sel_faculty' and acad.StuAcadCoId='$sel_course' and acad.StuAcadBrId='$sel_branch' and acad.StuAcadEmId='$EmId' and acad.StuStat='1' $ColgCondi";
$ResStudDetails=fexecute($SqlStudDetails);
$RowStudDetails=farray_fetch($ResStudDetails);
$FirstName = $RowStudDetails['StuFirstNameEng'];
$MidName = $RowStudDetails['StuMidNameEng'];
$LastName = $RowStudDetails['StuLastNameEng'];
$FullName = $FirstName." ".$MidName." ".$LastName;
$StuRgNo = $RowStudDetails['StuRgNo'];
$StuId = $RowStudDetails['StuId'];
$StuAppNo = $RowStudDetails['StuAppNo'];
$Gender = $RowStudDetails['StuGender'];
$StudentCategory = $RowStudDetails['StuConstiCate'];
$SocialReservation = $RowStudDetails['StuSocialRes'];
$IsHandicap = $RowStudDetails['StuPhyHand'];
$StuFacId = $RowStudDetails['StuAcadFacId'];
$StuCoId = $RowStudDetails['StuAcadCoId'];
$CoName=GetMasterName("Courses",$sel_course);
$StuBrId = $RowStudDetails['StuAcadBrId'];
$BrName=GetMasterName("branch",$sel_branch);
$StuEmId = $RowStudDetails['StuAcadEmId'];
$StuCgId = $RowStudDetails['StuAcadCgId'];
$StuClgType = get_val("select CfCgType from Colleges where CgId='$StuCgId' limit 1","CfCgType");
$StuSnNo = $RowStudDetails['StuSnNo'];
$SnSrNo=GetSnSrNo($StuSnNo);
$SnName=GetSnName($StuSnNo);
$EmName=GetEmName($StuEmId);
$StuNationality = get_val("SELECT StuNationality from TabStuAddress where StuId='$StuId' and StuUniqId='$StuUniqId' and StuStat='1' limit 1","StuNationality");

$StuQualLvl = get_val("SELECT MAX(StuQualLvl) as StuQualLvl from TabStuQualification where StuId='$StuId' and StuUniqId='$StuUniqId' and StuStat='1' limit 1","StuQualLvl");

$StuQualUni = get_val("SELECT StuQualUni from TabStuQualification where StuId='$StuId' and StuUniqId='$StuUniqId' and StuQualLvl='$StuQualLvl' and StuStat='1' limit 1","StuQualUni");

$UnivBoardSql = "SELECT UnivBoardIsHome,UnivBoardState,UnivBoardDist from UnivBoardMaster where UnivBoardId='$StuQualUni' and UnivBoardStat='1' and EntryStat='E' limit 1";
$ResUnivBoard = fexecute($UnivBoardSql);
$RowUnivBoard = farray_fetch($ResUnivBoard);
$IsHomeUniv = $RowUnivBoard['UnivBoardIsHome'];
$IsHomeState = $RowUnivBoard['UnivBoardState'];
$UnivDist = $RowUnivBoard['UnivBoardDist'];

$IsHomeDist=get_val("SELECT DsHome FROM `Districts` WHERE `CfDsId` = '$UnivDist' and DsStat='1' and EntryStat='E' limit 1","DsHome");
?>
<?
$header='
<table border="1" width="100%" style="border-collapse: collapse;">
    <tbody>
        <tr>
            <td align="center"><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td>
            <td align="center" colspan="3">
                <h3>'.UNIVERSITY_NAME_HALLTICKET.'</h3>
                <br>
                <h4>'.$CollegeName.'</h4>
            </td>
        </tr>
        <tr>
            <td  style="padding-top:10px;padding-bottom:10px;"><b>Academic Year :</b> '.$SnName.'</td>
            <td  style="padding-top:10px;padding-bottom:10px;"><b>Course :</b> '.$CoName.'</td>
            <td  style="padding-top:10px;padding-bottom:10px;"><b>Branch :</b> '.$BrName.'</td>
            <td  style="padding-top:10px;padding-bottom:10px;"><b>Exam :</b> '.$EmName.'</td>
        </tr>
        <tr>
        	<td style="padding-top:10px;padding-bottom:10px;"colspan="3"><b>Student Name :</b> '.$FullName.'</td>
        	<td style="padding-top:10px;padding-bottom:10px;"><b>AppNo. :</b> '.$StuAppNo.'</td>
        </tr>
    </tbody>
</table>
';
$mpdf->SetHTMLHeader($header);

$footer='
<table width="100%" style="border:0px !important;">
    <tr>
        <td width="13.33%"  style="font-size:12px; border:0px !important; text-align:center;">&nbsp;&nbsp;Page {PAGENO} of {nb}</td>
    </tr>
</table>
';
$mpdf->setFooter("||Print Date: $TimeStamp");
?>
<html>
<head>
    <style type="text/css">
    table{width: 100%!important;border-collapse: collapse;}
    table thead th {
        font-size:10px;
        padding:3px !important;
        padding-left:05px !important;
    }
    table tbody td {
        font-size:10px;
        padding:2px !important;
        padding-left:05px !important;
    }
    </style>
</head>
<body>
<?php
    GetSchemeWiseFee($SnSrNo,$StuFacId,$StuCoId,$StuBrId,$StuEmId,$Gender,$StudentCategory,$IsHandicap,'',$SocialReservation,$StuClgType,$StuAppNo,$StuNationality,'0','0',$IsHomeUniv,$IsHomeState,$IsHomeDist);
?>
<?
$html=ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML(utf8_encode($html)); 
$mpdf->Output();
?>