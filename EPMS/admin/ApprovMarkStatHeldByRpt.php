<?
ob_start();
require_once("../shared/shared_files.php");
extract($_REQUEST);
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4','','',10,10,85,20,10,10);
$mpdf->SetDisplayMode('fullpage');
$SnName=GetSnName($sel_session);
$ExmName=GetExmName($ExmId);

if(empty($_SESSION['CgId']))
{
    $sel_college;
    $CgId=$sel_college;
}
else{
    $sel_college=$_SESSION['CgId'];
    $CgId=$_SESSION['CgId'];
}
$faculty_name=get_val("select FcDesc from Faculty where CfFacId='$sel_faculty'","FcDesc");
$CfCoId=GetCfCoId($EmId);
$CoName=GetMasterName("Courses",$CfCoId);
$CgName=get_val("select CgName from Colleges where CgId='$sel_college' limit 1","CgName");
$CgAddr=get_val("select CfAdd1 from Colleges where CgId='$CgId' limit 1","CfAdd1");
$CfBrId=GetCfBrId($EmId);
$BrName=GetMasterName("branch",$CfBrId);
$EmName=GetEmName($EmId);
$header='
<table border="1" width="100%" style="border-collapse: collapse;">
    <tbody>
        <tr>
            <td align="center"><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td>
            <td align="center" colspan="3">
				<h2>'.UNIVERSITY_NAME_HALLTICKET.'</h2>
			</td>
        </tr>
        <tr>
            <td align="center" colspan="4"><h2>Marksheet Held Back Report</h2></td>
        </tr>
    </tbody>
</table>
<br>
<table border="1" width="100%" style="border-collapse: collapse;">
    <tr> <td><b>Academic Year : </b>'.$SnName.'</td></tr>
    <tr> <td><b>Name of Examination : </b>'.$ExmName.'</td></tr>
    <tr> <td><b>Faculty : </b>'.$faculty_name.'</td></tr> 
    <tr> <td><b>Course : </b>'.$CoName.'</td></tr>
    <tr> <td><b>Branch : </b>'.$BrName.'</td></tr> 
    <tr> <td><b>Exam : </b>'.$EmName.'</td></tr> 
    <tr><td ><b>College : </b>'.$CgName.' '.$CgAddr.'</td></tr>
</table>
';
$mpdf->SetHTMLHeader($header);

$footer='
<table width="100%" style="border:0px !important;">
    <tr>
		<td width="33.33%" align="left" style="font-size:12px !important; border:0px;"></td>
        <td width="33.33%"  style="font-size:10px; border:0px !important; text-align:center;">&nbsp;&nbsp;Page {PAGENO} of {nb}</td>
		<td width="33.33%" align="right" style="font-size:12px !important; border:0px;">Print Date:'.$TimeStamp.'</td>
    </tr>
</table>
';
$mpdf->SetHTMLFooter($footer);
?>

<!DOCTYPE html>
<html>
<head>
</head>
<body>
<? 
$sqlcodes="select CdId,CdDesc from codes where CdType='HELD_BCK'";
$Ressqlcodes=fexecute($sqlcodes);
$Codescount=1;
while($Datacodes=farray_fetch($Ressqlcodes))
{
    extract($Datacodes);
    $SqlExmForm="select EfId, EfShId, EfRgId, EfRollNo, EfSemeResult,EfAction from ExamForms where ExmId='$ExmId' and EfEmId='$EmId' and EfCgId='$sel_college'  and EfStatus='E' and EfAction='$CdId' and EfSemeResult!='P' "; 
    $ResSqlExmForm=fexecute($SqlExmForm);
    $CountExmForm=mysqli_num_rows($ResSqlExmForm);
    
    if($CountExmForm > '0')
    {
        if($Codescount!='1'){ ?><pagebreak><?}
        ?>
        <center><h2><? echo $CdDesc;?> Report</h2></center>
        <table border="1" width="100%" style="border-collapse: collapse;">
            <thead>
                <tr>
                <th style='text-align:center'>SrNo.</th>
                <th style='text-align:center'>PR No.</th>
                <th>Student Name</th>
                <th>Held Back Due To</th></tr>
            </thead><?
            $count=1;
            while($DataExamForms=farray_fetch($ResSqlExmForm))
            {
                extract($DataExamForms);
                $Queryicrregnforms="select concat(Name,' ',Father,' ',CfLastName) as FullName,CfIsProv from icrregnforms where RgNo='$EfRgId' and CfCoId='$sel_course' limit 1";
				$ResQueryicrregnforms=fexecute($Queryicrregnforms);
				$DataQueryicrregnforms=farray_fetch($ResQueryicrregnforms);
				$StudName=$DataQueryicrregnforms['FullName'];
				$CfIsProv=$DataQueryicrregnforms['CfIsProv'];
				$PROV_PRN_IDENTIFIER='';
				
				if(SHOW_PROV_PRN_IDENTIFIER=='True' and $CfIsProv=='Y')
				{
					$PROV_PRN_IDENTIFIER=PROV_PRN_IDENTIFIER;
				}?>
                <tbody>
                    <tr>
                        <td align="center"><? echo $count++;?></td>
                        <td align="center"><? echo $PROV_PRN_IDENTIFIER.$EfRgId;?></td>
                        <td><? echo $StudName;?></td>
                        <td><? echo $CdDesc;?></td>
                    </tr>
                </tbody> <?
            }?>
        </table><?
        $Codescount++;
    }
    
}
?>
</body>
</html>
<?
$html=ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML($html);
$mpdf->Output();
?>