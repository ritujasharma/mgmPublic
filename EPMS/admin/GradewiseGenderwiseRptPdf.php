<?
ob_start();
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
$date=date("d-m-y h:i:s A");
extract($_POST);
include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4','','',10,10,50,30,6,6);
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
    <td align="center" width="20%"><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td>
    <td align="center" colspan="2"><h3>'.UNIVERSITY_NAME_HALLTICKET.'</h3><br><h4>Gradewise Genderwise Report</h4></td>
</tr>
</tbody>
</table>
<table border="1" width="100%" style="border-collapse: collapse;">
<tbody>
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
<? 
$AllClg = explode("|",$sel_college);
$ArrAllCollege = array_filter($AllClg);
$GetCollege="select CgId,CONCAT(CgCode,' - ',CgName) AS CgName from Colleges where CgId in ('" . implode($ArrAllCollege, "', '") . "')";
$ResultClg=fexecute($GetCollege);
unset($ArrCgId); unset($ArrCgName);
while($GetResult=farray_fetch($ResultClg))
{
    extract($GetResult);
    $ArrCgId[]=$CgId;
    $ArrCgName[$CgId]=$CgName;
}

$ArrGradePointMaster=CgpaGradePointMaster($sel_faculty,$sel_course,$sel_branch,$EmId);
$GpMasterCount = count($ArrGradePointMaster);
$GpMasterColSpan = $GpMasterCount+$GpMasterCount+2;

// echo "<pre>"; print_r($ArrGradePointMaster);
$StuTotCnt=get_val("SELECT count(icr.RgNo) as TotCnt FROM `icrregnforms` as icr join `ExamForms` as exm on exm.EfRgId = icr.RgNo where exm.SnNo ='$sel_session' and exm.ExmId ='$ExmId' and exm.EfStrId='$sel_branch'and exm.EfEmId='$EmId' and exm.EfCgId='$sel_college' and exm.EfPayStat='E' and exm.ResProStat='1'  and exm.EntryFlag='E'","TotCnt");
?>
<font color="green"><b>Total Student Count : <?echo $StuTotCnt;?><b></font><br> <br>
<table style="width:100%; border-collapse: collapse;" border="1">
    <thead>
        <tr>
            <!-- <th width="2%">Total</th> -->
            <?foreach($ArrGradePointMaster as $Grade)  
            {
                ?><th width="2%" colspan="2"><?echo $Grade['GradeName'];?></th><?
            }?>
            <th width="2%" colspan="2">Total</th>
        </tr>
        <tr>
            <?
            foreach($ArrGradePointMaster as $Grade)  
            {
                ?> 
                <th align="center">Girls</th>   
                <th align="center">Boys</th>
                <?
            }
            ?>
            <th align="center">Girls</th>
            <th align="center">Boys</th>
        </tr>
    </thead>
    <tbody>
        <?php 
        foreach ($ArrCgId as $Index => $ClgIdSingle) 
        {
            ?>
            <tr>
                <td colspan="<?php echo $GpMasterColSpan; ?>"><b><?php echo $ArrCgName[$ClgIdSingle]; ?></b></td>
            </tr>
            <tr>
                <?
                foreach($ArrGradePointMaster as $Grade)  
                {
                    $GradePoints= $Grade['GradeName'];
                    $StuGradeFcunt=get_val("SELECT count(icr.RgNo) as Fcnt FROM `icrregnforms` as icr join `ExamForms` as exm on exm.EfRgId = icr.RgNo where exm.SnNo ='$sel_session' and exm.ExmId ='$ExmId' and exm.EfStrId='$sel_branch'and exm.EfEmId='$EmId' and exm.EfCgId='$ClgIdSingle' and exm.EfPayStat='E' and exm.ResProStat='1' and exm.EfGrdPts='$GradePoints' and exm.EntryFlag='E' and icr.Sex='F'","Fcnt");
                    
                    $StuGradeMcunt=get_val("SELECT count(icr.RgNo) as Mcnt FROM `icrregnforms` as icr join `ExamForms` as exm on exm.EfRgId = icr.RgNo where exm.SnNo ='$sel_session' and exm.ExmId ='$ExmId' and exm.EfStrId='$sel_branch'and exm.EfEmId='$EmId' and exm.EfCgId='$ClgIdSingle' and exm.EfPayStat='E' and exm.ResProStat='1' and exm.EfGrdPts='$GradePoints' and exm.EntryFlag='E' and icr.Sex='M'","Mcnt");
                 
                    ?>
                    <td align="center"><?echo $StuGradeFcunt;?></td>
                    <td align="center"><?echo $StuGradeMcunt;?></td>
                    <?
                }
                $GirlsTot=get_val("SELECT count(icr.RgNo) as TotalGrls FROM `icrregnforms` as icr join `ExamForms` as exm on exm.EfRgId = icr.RgNo where exm.SnNo ='$sel_session' and exm.ExmId ='$ExmId' and exm.EfStrId='$sel_branch'and exm.EfEmId='$EmId' and exm.EfCgId='$ClgIdSingle' and exm.EfPayStat='E' and exm.ResProStat='1' and exm.EntryFlag='E' and icr.Sex='F'","TotalGrls");

                $BoysTot=get_val("SELECT count(icr.RgNo) as TotalBoys FROM `icrregnforms` as icr join `ExamForms` as exm on exm.EfRgId = icr.RgNo where exm.SnNo ='$sel_session' and exm.ExmId ='$ExmId' and exm.EfStrId='$sel_branch'and exm.EfEmId='$EmId' and exm.EfCgId='$ClgIdSingle' and exm.EfPayStat='E' and exm.ResProStat='1' and exm.EntryFlag='E' and icr.Sex='M'","TotalBoys");
                ?>
                <td align="center"><?echo $GirlsTot;?></td>
                <td align="center"><?echo $BoysTot;?></td>
            </tr>
            <?php 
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