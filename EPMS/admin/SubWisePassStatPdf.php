<?php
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

$header='
<table border="1" width="100%" style="border-collapse: collapse;">
<tbody>
<tr>
    <td align="center" width="25%"><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td>
    <td align="center" colspan="2"><h3>'.UNIVERSITY_NAME_HALLTICKET.'</h3><br><h4>Subject wise Passing Statistics</h4></td>
</tr>
<tr>
    <td><b>Academic Year: </b>'.$SnName.'</td>
    <td colspan="2"><b>Name Of Examination: </b>'.$ExmName.'</td>
</tr>
<tr>
    <td><b>Course: </b>'.$CoName.'</td>
    <td><b>Branch: </b>'.$BrName.'</td>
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
<body>

<?php
$B= $sel_college;
$A=  explode("|",$B);
$SinglCgId=array_filter($A);

$GetCollege="select CgId,CgName from Colleges where CfFcId like '%|$sel_faculty|%' and CgId in ('" . implode($SinglCgId, "', '") . "')";
$ResultClg=fexecute($GetCollege);
unset($ArrCgId); unset($ArrCgName);
while($GetResult=farray_fetch($ResultClg))
{
    extract($GetResult);
    $ArrCgId[]=$CgId;
    $ArrCgName[]=$CgName;
}

foreach($ArrCgId as $Key => $SingleCgId)
{
    $ColgName=$ArrCgName[$Key];

    ?>
    <table border="1" width="100%" style="border-collapse: collapse;">
        <thead>
            <tr>
                <th colspan="2" style="text-align: left;">Collage : <?echo $ColgName;?></th>
            </tr>
            <tr>
                <th style="text-align: left;">Subjects</th>
                <th style="text-align: center;">Count</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $SqlSubMaster="select EsId, EsName from ExamSub where EsEmId='$EmId' and EsStrId='$sel_branch' and EsType='S' and EntryStat='1'";
            $ResultSub=fexecute($SqlSubMaster);
            while($GetResult=farray_fetch($ResultSub))
            {
                extract($GetResult);

                $TotalNoOfStudPass = get_val("SELECT count(EfId) as cnt FROM `ExamForms` where SnNo='$sel_session' and ExmId='$ExmId' and EfStrId='$sel_branch' and EfEmId='$EmId'  and EntryFlag='E'  and ResProStat='1' and EfCgId='$SingleCgId'  and EfPasEsId LIKE '%|$EsId|%'","cnt");

                ?>
                <tr>
                   <td><?echo $EsName;?></td>
                   <td style="text-align: center;"><?echo $TotalNoOfStudPass;?></td>
               </tr>
                <?
            }
            ?>
        </tbody>
    </table><pagebreak>
    <?php
}

?>
</body>
</html>
<?php
$html = ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML($html);
$blankpage = $mpdf->page + 1;
$mpdf->DeletePages($blankpage);
$mpdf->Output(); 
exit;
?>