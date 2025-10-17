<?
ob_start();
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
$date=date("d-m-y h:i:s A");
extract($_POST);
include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4','','',15,15,50,30,6,6);
$mpdf->SetDisplayMode('fullpage');
$SnName=GetSnName($sel_session);
$SnSrNo=GetSnSrNo($sel_session);
$ExmSrNo=GetExmSrNo($ExmId);
$ExmName=GetExmName($ExmId);
$EmName=GetEmName($EmId);
$faculty_name=get_val("select FcDesc from Faculty where CfFacId='$sel_faculty'","FcDesc");
$CoName=GetMasterName("Courses",$sel_course);
$BrName=GetMasterName("branch",$sel_branch);

$footer = '<table width="100%" style="border:0px !important;margin-top:15%;">
<tr>
<td width="90%" align="left" style="font-size:11px !important; border:0px !important;">Print Date:'.$TimeStamp.'</td>
<td  style="font-size:11px !important; border:0px !important;">Page {PAGENO} of {nb}</td>

</tr>
</table>';
//$header=file_get_contents("../shared/pdf_header.php");

$header='
<table border="1" width="100%" style="border-collapse: collapse;">
<tbody>
<tr>
    <td align="center"><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td>
    <td align="center" colspan="2"><h3>'.UNIVERSITY_NAME_HALLTICKET.'</h3><br><h4>Collegewise Genderwise Result Report</h4></td>
</tr>
<tr>
    <td><b>Academic Year: </b>'.$SnName.'</td>
    <td ><b>Name Of Examination: </b>'.$ExmName.'</td>
    <td><b>Course: </b>'.$CoName.'</td>
</tr>
</tbody>
</table>
';
$mpdf->SetHTMLHeader($header);
$mpdf->SetHTMLFooter($footer);
?>
<html>
<head>
<style type="text/css">
    table thead tr th {
        font-size:10px;
        padding:10px !important;
        padding-left:05px !important;
    }
    table tbody td {
        font-size:10px;
        padding:10px !important;
        padding-left:05px !important;
    }
</style>
</head>

<body>
    <table border="1" width="100%" style="border-collapse: collapse;">
        <thead>
        <tr>
            <th style="text-align:left;vertical-align: middle;">Center</th>
            <th style="text-align:center;vertical-align: middle;">Boys (Total)</th>
            <th style="text-align:center;vertical-align: middle;">Boys (Pass)</th>
            <th style="text-align:center;vertical-align: middle;">Girls (Total)</th>
            <th style="text-align:center;vertical-align: middle;">Girls (Pass)</th>
            <th style="text-align:center;vertical-align: middle;">Total Students(Pass)</th>
        </tr>
        </thead>
        <tbody>
            <?
            $GetColgSql = "SELECT distinct(`EfCent`) as CollegeId FROM `ExamForms` where `SnNo`='$sel_session' and `ExmId`='$ExmId' and `EfEmId` in ( SELECT `EmId` FROM `Exams` WHERE `CfCoId` = '$sel_course') and `EfCent`!='0'";
            $ResColgSql = fexecute($GetColgSql);
            while($GetColleges=farray_fetch($ResColgSql))
            {
                extract($GetColleges);
                ?>
                <tr>
                <td style="vertical-align:middle;">
                    <?echo $CenterName = get_val("SELECT CgName FROM `Colleges` where CgId='$CollegeId' limit 1","CgName");?>
                </td>
                <td align="center" style="vertical-align:middle;">
                    <?
                    $MGetSql="SELECT count(icr.RgNo) as cnt FROM `icrregnforms` as icr join `ExamForms` as exm on exm.EfRgId = icr.RgNo where exm.SnNo ='$sel_session' and exm.ExmId ='$ExmId' and exm.EfCent='$CollegeId' and icr.Sex='M'";
                    echo $MCountOfStud = get_val($MGetSql,"cnt");
                    ?>
                </td>
                <td align="center" style="vertical-align:middle;">
                    <?
                    $PassMGetSql="SELECT count(icr.RgNo) as cnt FROM `icrregnforms` as icr join `ExamForms` as exm on exm.EfRgId = icr.RgNo where exm.SnNo ='$sel_session' and exm.ExmId ='$ExmId' and exm.EfCent='$CollegeId' and exm.EfResult='P' and icr.Sex='M' ";
                    echo $PassMCountOfStud = get_val($PassMGetSql,"cnt");
                    ?>
                </td>
                <td align="center" style="vertical-align:middle;">
                    <?
                    $FGetSql="SELECT count(icr.RgNo) as cnt FROM `icrregnforms` as icr join `ExamForms` as exm on exm.EfRgId = icr.RgNo where exm.SnNo ='$sel_session' and exm.ExmId ='$ExmId' and exm.EfCent='$CollegeId' and icr.Sex='F'";
                    echo $FCountOfStud = get_val($FGetSql,"cnt");
                    ?>
                </td>
                <td align="center" style="vertical-align:middle;">
                    <?
                    $PassFGetSql="SELECT count(icr.RgNo) as cnt FROM `icrregnforms` as icr join `ExamForms` as exm on exm.EfRgId = icr.RgNo where exm.SnNo ='$sel_session' and exm.ExmId ='$ExmId' and exm.EfCent='$CollegeId' and exm.EfResult='P' and icr.Sex='F'";
                    echo $PassFCountOfStud = get_val($PassFGetSql,"cnt");
                    ?>
                </td>
                <td align="center" style="vertical-align:middle;">
                    <?echo $TotalPassStudent = $PassMCountOfStud+$PassFCountOfStud;?>
                </td>
            </tr>
            <?
            }
            ?>
        </tbody>
    </table>
</body>
</html>
<?
$html = ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML($html);
$mpdf->Output(); 
exit;
?>