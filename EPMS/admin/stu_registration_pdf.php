<?php
ob_start();

session_start();
require_once("../shared/shared_files.php");
$FormNo=$_REQUEST['FormNo'];
date_default_timezone_set("Asia/Kolkata"); 
$date=date("d-m-y h:i:s A");

include('../MPDF/mpdf.php');
$mpdf= new mPDF('win-1252','A4','','',5,5,10,10,5,5);//A4 page in portrait for landscape add -L.
$mpdf->SetDisplayMode('fullpage');

$sql="select * from " . TABLE_ICRREGN . " where FormNo='$FormNo'";
$result=fexecute($sql);
$i=0;
while($fetch=farray_fetch($result))
{
	extract($fetch);
	$GetSnSrNo=GetSnSrNo($BatchNo);
	$sel_session= $fetch['BatchNo'];
	$AcademicYear = get_val("select SnYear from Sessions where SnNo='$sel_session' limit 1","SnYear");
	$session=get_val("select SnYear from " . TABLE_SESSION . " where  SnNo='$BatchNo' and SnSrNo='$GetSnSrNo' limit 1","SnYear");
	$CfLastName=$fetch['CfLastName'];
	$Name=$fetch['Name'];
	$Father=$fetch['Father'];
	$Mother=$fetch['Mother']; 
	$BirthDate=$fetch['BirthDate'];
	$CoCode=$fetch['CoCode'];
	$Course_name=get_val("select CoName from ". TABLE_COURSES." where CoCode='$CoCode' limit 1","CoName");
	$sel_college = $fetch['CgId'];
    $College = get_val("select Cgname from Colleges where CgId='$sel_college' limit 1","Cgname");
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<link rel="stylesheet" href="../bootstrap/css/bootstrap.min.css">
<style type="text/css">
	h2{font-size:18px;}
	h3{font-size: 14px;}
	h4{font-size: 16px; font-weight: bold;}
	table  tr td {padding: 10px; border: 0px solid!important;}
	p{font-size:16px; }
	img{margin-top:1%; margin-left:-60px;}
</style>
</head>
<body>
	<table width="100%" style="border: 1px solid !important;">
		<tr>
			<td align="center" width="20%">
				<img src="../shared/images/asam_logo.png" height="70" width="100" class="img" class="img-responsive">
			</td>
			<td align="center"  width="80%" style="padding-left: -170px;padding-top: -15px;">
				<h2>SRIMANTA SANKARADEVA UNIVERSITY OF HEALTH SCIENCES</h2>
				
				<h3>NARAKASUR HILLTOP, BHANGAGARH, GUWAHATI-32, ASSAM, INDIA</h3>
			</td>
		</tr>
		<tr>
			<td align="center" colspan="4"><h4>REGISTRATION CERTIFICATE</h4></td>
			<hr style="width: 100%;color: #000;">
		</tr>
		<br>
	<!-- </table>
	<table width="100%" border="0"> -->
		<tr>
			<td align="right" colspan="4"> Date  : <?php echo date("d/m/Y", strtotime($app_date));?>&nbsp;&nbsp;</td>
			<td></td><td></td>
		</tr>
		<br>
		<tr>
			<td align="left" colspan="3">
				<p>&nbsp;&nbsp;&nbsp;Certified that <?php  echo strtoupper($Name);?></p>
			</td>
			<td colspan="1" rowspan="3" align="right" width="30%">
				<img src="../images/white.png" style="height: 120px; border: solid 1px black; width:120px;">
			</td>
		</tr>
		<tr>
			<td align="left" colspan="4">
				<p>&nbsp;&nbsp;&nbsp;Son / Daughter of  <? echo strtoupper  ($Father);?> (Father) and <? echo strtoupper($Mother);?>  (Mother)</p>
			</td>
		</tr>
		<tr>
			<td colspan="4">
				<p>&nbsp;&nbsp;&nbsp;a student of <?php echo $Course_name;?> (Course) in <?php echo $College;?> (College)</p>
			</td>
		</tr>
		<tr>
			<td colspan="4"><p>&nbsp;&nbsp;&nbsp;is registered as a student of this University.</p></td>
		</tr>
		<tr>
			<td colspan="4">
				<p>&nbsp;&nbsp;&nbsp;His / Her Registration Number is ___________________of  <?echo $AcademicYear;?></p>
			</td>
		</tr>
		<tr>
			<td colspan="4">
				<p>&nbsp;&nbsp;&nbsp;Date of Birth: <?php echo $c_BirthDate=date("d/m/Y", strtotime($BirthDate))?></p>
			</td>
		</tr>
		<tr>
			<td colspan="3"></td>
			<td colspan="1" align="center" >
				<span>Registrar<br>Srimanta Shankaradeva University of Health Sciences</span>
			</td>
		</tr>
	</table>
</body>
</html>
<?php 
$html = ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML($html);
$mpdf->Output();
?> 