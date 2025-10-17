<?
ob_start();
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
extract($_POST);
include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4-L','','',5,5,60,25,15,10);
$mpdf->SetDisplayMode('fullpage');
//$mpdf->setFooter("||Print Date: $TimeStamp");

$UsrRoleId=$_SESSION['UsrRoleId'];
$SnName=GetSnName($sel_session);
$SnSrNo=GetSnSrNo($sel_session);
$ExmSrNo=GetExmSrNo($ExmId);
$ExmName=GetExmName($ExmId);
$EmName=GetEmName($EmId);
$CoName=GetMasterName("Courses",$sel_course);
$BrName=GetMasterName("branch",$sel_branch);
$AdmLvl=GetMasterName("CtCourseLevel",$AdmModeLevel);
$SnYear=get_val("select SnYear from Sessions where SnNo='$sel_session' limit 1","SnYear");
$FacName=GetMasterName('Faculty',$sel_faculty);
$ShId=GetShId($sel_session,$ExmId,$EmId);

$AdmMode=get_val("select CdDesc from codes where CdId='$AdmModeType' and CdType='ADM_TYPE' limit 1","CdDesc");
$AdmName=get_val("select AdmModeName from AdmModeConfig where AdmModeType='$AdmModeType' and AdmModeId='$AdmModeId' and AdmModeLevel='$AdmModeLevel' and AdmModeStat='1' limit 1","AdmModeName");

$header='
    <table border="1" width="100%" style="border-collapse: collapse;">
        <tbody>
            <tr>
                <td align="center" width="15%"><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td>
                <td align="center" ><h2>'.UNIVERSITY_NAME_HALLTICKET.'</h2><h5>'.$NaacDesc.'</h5><br>
                </td>
            </tr>
            <tr> <td colspan="2" align="center" style="padding-top:10px !important;padding-bottom:10px !important;"> <h3>Assignment of Admission Mode Report </h3></td></tr>   
        </tbody>
    </table>
    <table border="1" width="100%" style="border-collapse: collapse;">
    <tbody>        
            <tr>
                <td><b>Academic Year</b> : '.$SnName.'</td>
                <td><b>Admission Mode </b> : '.$AdmMode.'</td>
            </tr>
            <tr>
                <td ><b>Admission Mode Level</b> : '.$AdmLvl.'</td>
                <td><b>Admission Mode Child Name </b> : '.$AdmName.'</td>
            </tr>
        </tbody>
    </table>
';
$mpdf->SetHTMLHeader($header);

$footer='
<table width="100%" style="border:0px !important;">
    <tr>
        <td width="33.33%" align="left" style="font-size:12px !important; border:0px;">Print Date:'.$TimeStamp.'</td>
        <td width="13.33%"  style="font-size:12px; border:0px !important; text-align:center;">&nbsp;&nbsp;Page {PAGENO} of {nb}</td> 
    </tr>
</table>
';
$mpdf->SetHTMLFooter($footer);
?>

<html>
<head>
<style type="text/css">
table thead tr {
       
    }
    table thead th {
        font-size:10px;
        padding:3px !important;
        padding-left:05px !important;
    }
    table tbody tr td {
        font-size:10px;
        padding:2px !important;
        padding-left:05px !important;
    }
</style>
</head>
<body>
    <table border="1" style="border-collapse: collapse;" width="100%">
        <thead>
            <tr>
                <th>Sr No.</th>
                <th align="left">Faculty Name</th>
                <th align="left">Course Name</th>
                <th align="left">Branch Name</th>
                <th align="center">Exam Sr No. </th>
                <th align="left">College Name </th>
                <th>Total Intake </th>
                <th>Alloted Intake </th>
            </tr>
        </thead>
        <tbody>
            <?
           // $SqlAdmModePref="select * from AdmModePref where PrefSnNo='$sel_session' and PrefAdmMode='$AdmModeType' and PrefAdmModeId in (select AdmModeId from AdmModeConfig where AdmModeLevel='$AdmModeLevel' and AdmModeStat='1') and PrefAdmStat='1'";
            $SqlAdmModePref="select * from AdmModePref where PrefSnNo='$sel_session' and PrefAdmMode='$AdmModeType' and PrefAdmModeId='$AdmModeId' and PrefAdmStat='1'";
            $count=0;
            $ResAdmModePref=fexecute($SqlAdmModePref);
            while($GetRes=farray_fetch($ResAdmModePref))
            {
                extract($GetRes);
                $FacName=GetMasterName('Faculty',$PrefAdmFacId);
                $CoName=GetMasterName("Courses",$PrefAdmCoId);
                $BrName=GetMasterName("branch",$PrefAdmBrId);
                $CgName=GetMasterName("Colleges",$PrefAdmCgId);
                $Intake=get_val("select Intake from cocolleges where SnNo='$PrefSnNo' and CfCgId='$PrefAdmCgId' and CfCoId='$PrefAdmCoId' and CfBrId='$PrefAdmBrId' and CfLevelId='$AdmModeLevel' and EntryStat='1' limit 1" ,"Intake");
                echo ""

                ?><tr>
                    <td style="text-align: center;"><?echo ++$count;?></td>
                    <td style="text-align: left;"><?echo $FacName;?></td>
                    <td style="text-align: left;"><?echo $CoName;?></td>
                    <td style="text-align: left;"><?echo $BrName;?></td>
                    <td style="text-align: center;"><?echo $PrefAdmEmSrNo;?></td>
                    <td><?echo $CgName;?></td>
                    <td style="text-align: center;"><?echo $Intake;?></td>
                    <td style="text-align: center;"><?echo $PrefAdmIntake;?></td>
                </tr><?
            }
            ?>
        </tbody>
    </table>
</body>
</html>
<?
$html=ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML($html);
$mpdf->Output();
?>