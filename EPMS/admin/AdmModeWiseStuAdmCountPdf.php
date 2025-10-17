<?
ob_start();
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
extract($_POST);
$GetSnYear = GetSnName($sel_session);
$AdmMode = get_val("SELECT CdDesc FROM codes WHERE CdType='ADM_TYPE' AND CdId='$AdmModeType'","CdDesc");
$CourseLevel = GetMasterName('CtCourseLevel',$AdmModeLevel);

include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4','','',10,10,45,20,10,10);
$mpdf->SetDisplayMode('fullpage');
$header='
<table border="1" width="100%" style="border-collapse: collapse;">
    <tbody>
		<tr>
			<td align="center"><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td>
			<td align="center" colspan="2"><h3 style="margin-bottom: 15px;">'.UNIVERSITY_NAME_HALLTICKET.'</h3>
			<h3>Admission Mode Wise Student Admission Count</h3></td>
		</tr>
		<tr>
			<td><b>Academic Year: </b>'.$GetSnYear.'</td>
			<td><b>Admission Mode: </b>'.$AdmMode.'</td>
			<td><b>'.$CourseCaption.' Level: </b>'.$CourseLevel.'</td>
		</tr>
    </tbody>
</table>
';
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

$AdmTyp = "SELECT CdCode,CdId FROM codes WHERE CdType='ADM_TYPE'";
$ResAdmTyp = fexecute($AdmTyp);
while ($GetAdmTyp = farray_fetch($ResAdmTyp))
{
	extract($GetAdmTyp);
	$ArrAdmTypId[] = $CdId;
	$ArrAdmTypCode[$CdId] = $CdCode;
}
?>

<!DOCTYPE html>
<html>
<head>
	<title></title>
	<style>
		table tr td{padding: 5px; font-size:12px;}
		table tr th{padding: 5px; font-size:14px;}

    .text-center{
    	text-align: center;
    }
    .red{
    	color: red;
    }
	</style>
</head>
<body>

<table border="1" style="border-collapse: collapse;width: 100%">
    <thead>
        <tr>
            <th style="text-align:center;">Sr. No</th>
            <th style="text-align: left;">Name of PG-CET</th>
            <th style="text-align:center;">Total Application Received </th>
            <th style="text-align: center;">Paid Application Count</th>
            <th style="text-align: center;">Unpaid Application Count</th>
        </tr>
    </thead>
    <tbody>
	<?php
		$count = 0;
		$AllCetAppCount=0;
		$AllStuPaidAppCount=0;
		$AllStuUnPaidAppCount=0;
		$SqlAdmMode = "SELECT AdmModeId, AdmModeName FROM AdmModeConfig WHERE AdmModeType='$AdmModeType' AND AdmModeLevel='$AdmModeLevel' AND AdmModeStat='1'";
		$ResAdmMode = fexecute($SqlAdmMode);
		while ($GetAdmMode = farray_fetch($ResAdmMode))
		{
			extract($GetAdmMode);
			$TotalAppReceived = get_val("SELECT COUNT(DISTINCT(StudReqStuId)) AS StuCount FROM PreAdmStudRequest WHERE StudReqSnNo='$sel_session' AND StudReqAdmMode='$AdmModeType' AND StudReqAdmModeId='$AdmModeId' AND StudReqStat='1'","StuCount");
			$AdmMode = $ArrAdmTypCode[$AdmModeType];
			if ($AdmMode == 'DA') {
				$AdmMode = 'AF';
			}
			$TotalPaidApp = get_val("SELECT COUNT(DISTINCT(StudReqStuId)) AS StuCountPaid FROM PreAdmStudRequest AS par JOIN PaymentResponse AS pr ON pr.StuId=par.StudReqStuId WHERE pr.Module='$AdmMode' AND par.StudReqSnNo='$sel_session' AND par.StudReqAdmMode='$AdmModeType' AND par.StudReqAdmModeId='$AdmModeId' AND par.StudReqStat='1' AND pr.PaymentStat='1'","StuCountPaid");
			$UnpaidApp = $TotalAppReceived - $TotalPaidApp;
			?>
			<tr>
				<td class="text-center"><?php echo ++$count; ?></td>
				<td><?php echo $AdmModeName; ?></td>
				<td class="text-center"><?php echo $TotalAppReceived; ?></td>
				<td class="text-center"><?php echo $TotalPaidApp; ?></td>
				<td class="text-center"><?php echo $UnpaidApp; ?></td>
			</tr>
			<?php
			$AllStuAppCount += $TotalAppReceived;
			$AllStuPaidAppCount += $TotalPaidApp;
			$AllStuUnPaidAppCount += $UnpaidApp;
		}
		if ($count==0)
		{
			?><tr><td colspan="5" class="text-center red">No Record Found...!</td></tr><?php
		}
		else
		{
			?>
			<tr>
				<td colspan="2" style="text-align: right;"><b>Total: </b></td>
				<td class="text-center"><?php echo $AllStuAppCount; ?></td>
				<td class="text-center"><?php echo $AllStuPaidAppCount; ?></td>
				<td class="text-center"><?php echo $AllStuUnPaidAppCount; ?></td>
			</tr>
			<?php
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