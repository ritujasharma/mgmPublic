<?php
require_once("../MPDF/mpdf.php");
$mpdf=new mPDF('win-1252','A4','','',5,5,60,15,5,5);
$mpdf->SetDisplayMode('fullpage');
ob_start();
require_once("../shared/shared_files.php");
extract($_POST);

$m_sel_session=base64_decode($_REQUEST['C']);
$m_sel_course=base64_decode($_REQUEST['A']);
$sel_faculty=base64_decode($_REQUEST['B']);
$sel_college=base64_decode($_REQUEST['D']);

//$Session_SrNo=GetSnSrNo($m_sel_session);

$faculty_code=get_val("select FcCode from Faculty where CfFacId='$sel_faculty'","FcCode");
$faculty_name=get_val("select FcDesc from Faculty where CfFacId='$sel_faculty'","FcDesc");

$course_code=get_val("select CoCode from Courses where CfCoId='$m_sel_course'","CoCode");
$course_name=get_val("select CoName from Courses where CfCoId='$m_sel_course'","CoName");

$session_year=get_val("select SnYear from Sessions where SnNo='$m_sel_session'","SnYear");
$session_name=get_val("select SnName from Sessions where SnNo='$m_sel_session'","SnName");

$college_code=get_val("select CgId from Colleges where CgId='$sel_college'","CgId");
$college_name=get_val("select CgName from Colleges where CgId='$sel_college'","CgName");

date_default_timezone_set("Asia/Kolkata"); 
$date=date("d-m-y h:i:s A");

$header = '<table style="width: 100%;">
			<tr>
				<td width="10%">
						<img src="../shared/images/logo.png" height="75" width="100" class="img" class="img-responsive">
				</td>
				<td align="left" colspan="0" width="90%">
						<div style="padding-bottom:05px !important;font-size:21px;font-family: mangal;">महाराष्ट्र आरोग्य विज्ञान विद्यापीठ, नाशिक</div>
						<div style="padding-bottom:05px !important;font-size:18x;">MAHARASHTRA UNIVERSITY OF HEALTH SCIENCES, NASHIK</div>
						<div style="padding-bottom:05px !important;font-size:13px;font-family: mangal;">दिंडोरी रोड,म्हसरूळ, नाशिक ४२२००४</div>
						<div style="padding-top:05px !important;font-size:12px;">Dindori Road, Mhasrul, Nashik - 422004</div>
				</td>
			</tr>
		</table> <br>
		<table border="1" style=" border-collapse: collapse; width: 100%;">
		<tr>
			<td colspan="2" style="text-align: center;text-transform:uppercase;font-size:12px"><b>List of Eligible Student Admitted in Health Sciences Courses for the Academin year </b><b>'. $session_year .'</b></td>
		</tr>
		<tr>
			<td style="font-size:12px;"><b>Session :</b>'. $session_name."-".$session_year .'</td>
			<td  style="font-size:12px;"><b>Faculty :</b>'. $faculty_code."-".$faculty_name .'</td>
		</tr> 
		<tr>
			<td colspan="2" style="font-size:12px;"><b>Name of Colleges : </b>'. $college_name .'</td>
		</tr>
</table>';

$footer = '<table width="100%" style="border:0px !important;"><tr><td width="33.33%" align="left" style="font-size:11px !important; border:0px;">Print Date:'.$date.'</td><td width="33.33%"  style="font-size:11px; border:0px !important; text-align:center;">Page {PAGENO} of {nb}</td><td width="33.33%" style="font-size:11px; border:0px !important;"></td></tr></table>';
$mpdf->SetHTMLHeader($header);
$mpdf->SetHTMLFooter($footer);
?>
<html>
<head>
<style>
table, th, td {
    border: 1px solid black;
    border-collapse: collapse;
    padding: 5px;
	
	
}
table,td
{
	font-size:12px;
}
.tbl
{
	text-align:center;
}

</style>
</head>
<body>
	<?
	 $SqlClg="select CfCoId,CoName from Courses where CfFcId='$sel_faculty' and CfCoId in (select CfCoId from cocolleges where SnNo='$m_sel_session' and CfCgId='$sel_college')";
	$ResClg=fexecute($SqlClg);
	while($FetchClg=farray_fetch($ResClg))
	{
		extract($FetchClg);
	?>
	<div style="margin-top:10px;margin-bottom:10px;"><b>Course Name: <? echo $CoName; ?></b></div>
	<table width="100%">
		<tr>
			<th>Sr. No.</th>
			<th>RgNo</th>
			<th>Name of the Student</th>
			<th>CET Type</th>
			<th>Admission Date</th>
			<th>Student Category</th>
			<th>Admitted Category</th>
			<th>Type of Quota</th>
			<th>Eligibility Granted Date</th>
		</tr>
		
	<?
	echo $SqlStud="select Name,Father,CfLastName,CfCetType,app_date,Caste,CfAdmiCate,CfQuotaId,CfEligiDate,RgNo from icrregnforms where BatchNo='$m_sel_session' and CfFcId='$sel_faculty' and CfCoId='$CfCoId' and CgId='$sel_college' and RgNo!='' and CfApprovStat='H'";
	$ResStud=fexecute($SqlStud);
	$i=1;
	while($FetchStud=farray_fetch($ResStud))
	{
		extract($FetchStud);
		$admi_date=substr($app_date,0,10);
		$admi_date = date("d-m-Y", strtotime($admi_date));
		$QuotaName=get_val("Select QuotaName from " . TABLE_QUOTA . " where QuotaId='$CfQuotaId'","QuotaName");
		$EntShName=get_val("select EntName from ". TABLE_EntranceExm ." where EntId='$CfCetType'","EntName");
		$StuCatName=get_val("select CatCode from ". TABLE_CATEMASTER ." WHERE CatType='1' and CatId='$Caste'","CatCode");
		$AdmiCatName=get_val("select CatCode from ". TABLE_CATEMASTER ." WHERE CatType='1' and CatId='$CfAdmiCate'","CatCode");
		$intake=get_val("select sum(Intake) as Intake from cocolleges where SnNo='$m_sel_session' And CfCoId='$CfCoId' And CfCgId='$sel_college'","Intake");
		$Admitd_stud=get_val("select count(*) As num from icrregnforms where BatchNo='$m_sel_session' AND CfFcId='$sel_faculty' AND CfCoId='$CfCoId' AND CgId='$sel_college' AND CfApprovStat='H'","num");
		$granted=get_val("select count(*) as num from icrregnforms  where BatchNo='$m_sel_session' and CfFcId='$sel_faculty' and CfCoId='$CfCoId' and CgId='$sel_college' and RgNo IS NOT NULL and CfApprovStat='H'","num");
		$pending=get_val("select count(*) as num from icrregnforms  where BatchNo='$m_sel_session' and CfFcId='$sel_faculty' and CfCoId='$CfCoId' and CgId='$sel_college' and CfApprovStat=''","num");
	?>	
		<tr>
			<td><?php echo $i++;?></td>
			<td><?php echo $RgNo;?></td>
			<td><?php echo $CfLastName.' '. $Name .' '.$Father; ?></td>
			<td><?php echo $EntShName; ?></td>
			<td><?php echo $admi_date; ?></td>
			<td><?php echo $StuCatName; ?></td>
			<td><?php echo $AdmiCatName; ?></td>
			<td><?php echo $QuotaName; ?></td>
			<td><?php echo $CfEligiDate; ?></td>
		</tr>
	<? } ?>
	</table>
	<br>
	<table border="0px" width="100%" class="tbl">
		<tr>
		<td><?echo"<b>Intake:</b> " .$intake;?></td>
		<td><? echo"<b>Admitted: </b>" .$Admitd_stud; ?></td>
		<td><? echo"<b>Vacant:</b>" .$vacant=($intake - $Admitd_stud);?></td>
		<td><? echo"<b>Granted:</b>" .$granted;?></td>
		<td><?echo"<b>Pending:</b>" .$pending;?></td>
		</tr>
	</table>
	<? } ?>
</body>
<?
$html = ob_get_contents();
ob_end_clean(); 
$mpdf->WriteHTML($html);
$mpdf->SetDisplayMode('fullpage');
$mpdf->Output();  
exit; 
?>
