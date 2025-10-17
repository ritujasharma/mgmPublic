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
if($_SESSION['CgId']!='')
{
    $sel_college=$_SESSION['CgId']; // For College Login...

}
if(NAAC_CAPTION=='True')
{
   $NaacDesc= NaacCaption($sel_session); 
}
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
    <td align="center" colspan="2"><h3>'.UNIVERSITY_NAME_HALLTICKET.'</h3><h5>'.$NaacDesc.'</h5><h4>Student Passing Report</h4></td>
</tr>
<tr>
    <td><b>Academic Year: </b>'.$SnName.'</td>
    <td><b>Course: </b>'.$CoName.'</td>
    <td><b>Branch: </b>'.$BrName.'</td>
</tr>
<tr>
    <td colspan="2"><b>Name Of Examination: </b>'.$ExmName.'</td>
    <td><b>Exam : </b>'.$EmName.'</td>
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
<?
$SqlCategoy="select * from CtCatMaster  where IsActive='1'";
$ResCategoy=fexecute($SqlCategoy);
unset($ArrCatId); unset($ArrCatCode);
while($GetCategoy=farray_fetch($ResCategoy))
{
    extract($GetCategoy);
    $ArrCatId[]=$CatId;
    $ArrCatCode[]=$CatCode;
}
?>
<body>
    <table border="1" width="100%" style="border-collapse: collapse;">
        <thead>
            <tr>
                <th></th>
                <th style="text-align:center;">Boys</th>
                <th style="text-align:center;">Girls</th>
            </tr>
        </thead>
        <tbody>
        <?
        $TotalNoOfStud = get_val("SELECT count(EfRgId) as cnt FROM `ExamForms` WHERE `SnNo` ='$sel_session' and `ExmId` ='$ExmId' and `EfStrId`='$sel_branch'and `EfEmId`='$EmId' and EfCgId='$sel_college'","cnt");

        $TotalNoOfStudPass = get_val("SELECT count(EfRgId) as cnt FROM `ExamForms` WHERE `SnNo` ='$sel_session' and `ExmId` ='$ExmId' and `EfStrId`='$sel_branch'and `EfEmId`='$EmId' and EfResult='P' and EfCgId='$sel_college'","cnt");
        ?>
        <tr>
            <td style="vertical-align: middle!important;">Student Registered for Exam - <?echo $TotalNoOfStud;?></td>
            <td align="center">
                <?
                $MaleGetSql="SELECT count(icr.RgNo) as cnt FROM `icrregnforms` as icr join `ExamForms` as exm on exm.EfRgId = icr.RgNo where exm.SnNo ='$sel_session' and exm.ExmId ='$ExmId' and exm.EfStrId='$sel_branch'and exm.EfEmId='$EmId' and exm.EfCgId='$sel_college' and icr.Sex='M'";
                echo $MaleCountOfStud = get_val($MaleGetSql,"cnt");
                ?>
            </td>
            <td align="center">
                <?
                $FemaleGetSql="SELECT count(icr.RgNo) as cnt FROM `icrregnforms` as icr join `ExamForms` as exm on exm.EfRgId = icr.RgNo where exm.SnNo ='$sel_session' and exm.ExmId ='$ExmId' and exm.EfStrId='$sel_branch'and exm.EfEmId='$EmId' and exm.EfCgId='$sel_college' and  icr.Sex='F'";
                echo $FemaleCountOfStud = get_val($FemaleGetSql,"cnt");
                ?>
            </td>
        </tr>
        <tr><td colspan="3" align="center" valign="middle"><h5>No of Passed Students : <?echo $TotalNoOfStudPass;?></h5></td></tr>
        <?
        foreach($ArrCatId as $Key=>$SingleCatId)
        {
            $CategoryName=$ArrCatCode[$Key];
            ?>
                <tr>
                    <td>
                        <?echo $CategoryName;?>
                    </td>
                    <td align="center">
                        <?
                        $MGetSql="SELECT count(icr.RgNo) as cnt FROM `icrregnforms` as icr join `ExamForms` as exm on exm.EfRgId = icr.RgNo where exm.SnNo ='$sel_session' and exm.ExmId ='$ExmId' and exm.EfStrId='$sel_branch'and exm.EfEmId='$EmId' and exm.EfCgId='$sel_college' and exm.EfResult='P'and icr.Caste='$SingleCatId' and icr.Sex='M'";
                        echo $MCountOfStud = get_val($MGetSql,"cnt");
                        ?>
                    </td>
                    <td align="center">
                        <?
                        $FGetSql="SELECT count(icr.RgNo) as cnt FROM `icrregnforms` as icr join `ExamForms` as exm on exm.EfRgId = icr.RgNo where exm.SnNo ='$sel_session' and exm.ExmId ='$ExmId' and exm.EfStrId='$sel_branch'and exm.EfEmId='$EmId' and exm.EfCgId='$sel_college' and exm.EfResult='P'and icr.Caste='$SingleCatId' and icr.Sex='F'";
                        echo $FCountOfStud = get_val($FGetSql,"cnt");
                        ?>
                    </td>
                </tr>
            <?
            $TotMCountOfStud = $TotMCountOfStud+$MCountOfStud;
            $TotFCountOfStud = $TotFCountOfStud+$FCountOfStud;
        }
        ?>
        <tr>
            <td>Total</td>
            <td align="center"><?echo $TotMCountOfStud;?></td>
            <td align="center"><?echo $TotFCountOfStud;?></td>
        </tr>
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