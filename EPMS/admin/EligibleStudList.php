<?
ob_start();
session_start();
include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4-L','','',5,5,56,15,5,6);
$mpdf->useSubstitutions = false; 
$mpdf->simpleTables = true;
$mpdf->SetDisplayMode('fullpage');
require_once("../shared/shared_files.php");
extract($_POST);

if($_SESSION['CgId']!='')
{
    $sel_college=$_SESSION['CgId'];
    $CgName=$_SESSION['CgName'];
}
$CgName=$_SESSION['CgName'];
$Flag=base64_decode($_REQUEST['F']);

$faculty_name=get_val("select FcDesc from Faculty where CfFacId='$sel_faculty' limit 1","FcDesc");
$session_year=get_val("select SnYear from Sessions where SnNo='$m_sel_session' limit 1","SnYear");

// For Excel
if ($Flag == 'E') 
{
    header("Content-type: application/octet-stream");  
    header("Content-Disposition: attachment; filename=Eligible Student List.xls");  
    header("Pragma: no-cache");  
    header("Expires: 0");  
}
else
{
    if($Flag=='Y')
    {
        $ReportLabel="Provisional";
        $ElgDtCondi="and CfIsProv='Y'";
    }
    elseif($Flag=='N')
    {
        $ReportLabel="Granted";
        $ElgDtCondi=" and CfIsProv='N'";
    }
    date_default_timezone_set("Asia/Kolkata"); 
    $date=date("d-m-y h:i:s A");

    $header='
    	<table border="1" width="100%" style="border-collapse: collapse;font-size:14px !important;">
    	<tbody>
    		<tr>
    			<td align="center"><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td>
    			<td align="center" colspan=""><h3>'.UNIVERSITY_NAME_HALLTICKET.'</h3></td>
    		</tr>
    		<tr>
    			<td colspan="2" align="center"> <h2> <b> ' . $ReportLabel. ' Eligible Student List Report </b></h2></td>
    		</tr>
    		<tr>
    			<td><b>Academic Year :</b>'.$session_year.'</td>
    			<td><b>Faculty :</b>'.$faculty_name.'</td>
    		</tr>
    	</tbody>
        </table>';
        
    $footer = '<table width="100%" style="border:0px !important;margin-top:15%;"><tr><td width="33.33%" align="left" style="font-size:11px !important; border:0px !important;">Print Date:'.$date.'</td><td width="33.33%"  style="font-size:11px !important; border:0px !important;">Page {PAGENO} of {nb}</td><td width="33.33%" style="font-size:11px !important; border:0px !important;"></td></tr></table>';

    $mpdf->SetHTMLHeader($header);
    $mpdf->SetHTMLFooter($footer);
}
?>
<!DOCTYPE html>
<html>
<head>
	<style>
table, th, td {
    border: 1px solid black;
    border-collapse: collapse;
    padding: 5px;
}
table tr td{font-size:12px;}
</style>
</head>
<body>
    <?php
    if ($Flag == 'E') 
    {
        ?>
        <table border="1" width="100%" style="border-collapse: collapse;font-size:14px !important;">
        <tbody>
            <tr>
                <td align="center" colspan="8"><h3><?php echo UNIVERSITY_NAME_HALLTICKET; ?></h3></td>
            </tr>
            <tr>
                <td align="center" colspan="8"> <h2> <b> <?php echo $ReportLabel; ?> Eligible Student List Report </b></h2></td>
            </tr>
            <tr>
                <td  colspan="4"><b>Academic Year :</b><?php echo $session_year; ?></td>
                <td  colspan="4"><b>Faculty :</b><?php echo $faculty_name; ?></td>
            </tr>
        </tbody>
        </table>
        <br><br>
        <?php
    }
    $PageBrk=0;$m_count=0;
    
    include 'eligible_stu_listTbl.php';
    $Vacant= (array_sum($ArrIntake) - array_sum($ArrAdmited));

    ?>
    <br><br>
    <table width="100%" border="1" id="myTable" class="table mytable table-hover table-bordered table-inverse" style="margin-top:10px;font-weight:bold">
        <tr><td colspan="2" width="50%">Summary Report</td></tr>
        <tr> 
            <td width="50%">College Intake:</td>
            <td width="50%" align="center"><?echo array_sum($ArrIntake);?></td>
        </tr>
        <tr> 
            <td width="50%">College Admitted Student :</td>
            <td width="50%" align="center"><?echo array_sum($ArrAdmited);?></td>
        </tr>
        <tr> 
            <td width="50%">Vacant Seats:</td>
            <td width="50%" align="center"><?echo $Vacant;?></td>
        </tr>
        <tr> 
            <td width="50%">Total Eligible:</td>
            <td width="50%" align="center"><?echo array_sum($ArrCountOfGrant)+array_sum($ArrCountOfProvisional);?></td>
        </tr>
        <tr> 
            <td width="50%">Eligibility Granted:</td>
            <td width="50%" align="center"><?echo array_sum($ArrCountOfGrant);?></td>
        </tr>
        <tr> 
            <td width="50%">Provisional Eligibility:</td>
            <td width="50%" align="center"><?echo array_sum($ArrCountOfProvisional);?></td>
        </tr>
        <tr> 
            <td width="50%">Pending Eligibility : </td>
            <td width="50%" align="center"><?echo $Pending=" ".(array_sum($ArrAdmited) - (array_sum($ArrCountOfGrant)+array_sum($ArrCountOfProvisional) ) );?></td>
        </tr>
        <tr> 
            <td width="50%">Admission Cancelled :</td>
            <td width="50%" align="center">0</td>
        </tr>
        <tr> 
            <td width="50%">Eligibility Cancelled : </td>
            <td width="50%" align="center">0</td>
        </tr>
        <tr> 
            <td width="50%">Eligibility Not Granted : </td>
            <td width="50%" align="center"><?echo array_sum($ArrNotGrantedCount);?></td>
        </tr>
        <tr> 
            <td width="50%">Eligibility Proposal accepted as per Court Order :</td> 
            <td width="50%" align="center">0</td>
        </tr>
    </table>
</body>
</html>

<?php
if ($Flag != 'E') 
{
    $html = ob_get_contents();
    ob_end_clean();
    $mpdf->WriteHTML($html);
    $mpdf->Output(); 
}
exit;
?>