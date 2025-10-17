<?php
ob_start();
date_default_timezone_set("Asia/Kolkata"); 
$date=date("d-m-y h:i:s A");
include('../MPDF/mpdf.php');
$mpdf= new mPDF('win-1252','A4','','',5,5,10,10,5,5);//A4 page in portrait for landscape add -L.
$mpdf->SetDisplayMode('fullpage');
$mpdf->setFooter("|Page {PAGENO} of {nb}|Print Date: $date");

$sql="select * from " . TABLE_ICRREGN . " where FormNo='$FormNo'";
$result=fexecute($sql);
$i=0;
while($fetch=farray_fetch($result))
{
	extract($fetch);
	$GetSnSrNo=GetSnSrNo($BatchNo);
	$session=get_val("select SnYear from " . TABLE_SESSION . " where  SnNo='$BatchNo' and SnSrNo='$GetSnSrNo' limit 1","SnYear");
	$CfLastName=$fetch['CfLastName'];
	$Name=$fetch['Name'];
	$Father=$fetch['Father'];
	$Mother=$fetch['Mother']; 
	$CoCode=$fetch['CoCode'];
	$Course_name=get_val("select CoName from ". TABLE_COURSES." where CoCode='$CoCode' limit 1","CoName");
	$gender=$fetch['Sex'];
	if ($gender=='M') 
	{
		$gender="Male";
		
	}elseif ($gender=='F') 
	{
		$gender="Female";
	}
	$BirthDate=$fetch['BirthDate'];
	$EMail=$fetch['EMail']; 
	$Mobile=$fetch['Mobile'];
	$Nation1=$fetch['Nation']; 
	if ($Nation1=='IN') 
	{
		$Nation="Indian";
	}else{
		$Nation="Other";
	}
	$Countryid=$fetch['Country'];
	$Country=get_val("select CountryName from ". TABLE_COUNTRYMASTER ." where CountryId='$Countryid' limit 1","CountryName");
	$sel_session= $fetch['BatchNo'];
	$AcademicYear = get_val("select SnYear from Sessions where SnNo='$sel_session' limit 1","SnYear");
    $sel_faculty= $fetch['CfFcId'];
    $sel_college = $fetch['CgId'];
    $College = get_val("select Cgname from Colleges where CgId='$sel_college' limit 1","Cgname");
    $sel_course = $fetch['CfCoId'];
    $Course = get_val("select CoName from Courses where CfCoId='$sel_course' limit 1","CoName");
    $sel_branch = $fetch['CfBrId'];
    $EmId =$fetch['EmId'];
    $Semester = get_val("select EmName from Exams where EmId='$EmId' limit 1","EmName");
}	
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<style type="text/css">	
	table thead tr th{padding:3px;font-size:11px;}
	table  tr td {padding: 3px;font-size:10px;}
	h2{ text-align: center; }
	.tdclass{	border-collapse: collapse; border-top: solid 1px black; border-bottom: solid 1px black;border-right: solid 1px black;}
	.bold {font-weight: bold;}
</style>
<link rel="stylesheet" href="../bootstrap/css/bootstrap.min.css">
</head>
<body>
	<? 
	/*$header = 
	'<table width="100%" style="border: none !important;" repeat_header="1">
		<tr>
			<td align="center">
				<img src="../shared/images/asam_logo.png" height="50" width="70" class="img" class="img-responsive">
			</td>
		</tr>
		<tr>
			<td align="center">
				<div style="padding-bottom:05px !important;font-size:18x;">SRIMANTA SANKARADEVA UNIVERSITY OF HEALTH SCIENCES</div>
				<div style="padding-top:05px !important;font-size:12px;">NARAKASUR HILLTOP, BHANGAGARH, GUWAHATI-32, ASSAM, INDIA</div>
			</td>
		</tr>
	</table>
	<table width="100%" style="border: none !important;"  repeat_header="1">
		<tr>
			<td colspan="2" align="center" style="border-collapse: collapse;border-top:1px solid #000;">
				<b>Application for eligibility for Registration of students Migrating from other University / Board / Council </b>
			</td>
		</tr>
	</table>';*/
	//$mpdf->SetHTMLHeader($header);
	//$mpdf->SetHTMLHeader($header,'E');?>
	<!-- <sethtmlpageheader name="header" page="O" value="on" show-this-page="1" />
	<sethtmlpageheader name="header" page="E" value="on" /> -->
	<table width="100%" style="border: none !important;" repeat_header="1">
		<tr>
			<td align="center">
				<img src="../shared/images/asam_logo.png" height="50" width="70" class="img" class="img-responsive">
			</td>
		</tr>
		<tr>
			<td align="center">
				<div style="padding-bottom:05px !important;font-size:18x;">SRIMANTA SANKARADEVA UNIVERSITY OF HEALTH SCIENCES</div>
				<div style="padding-top:05px !important;font-size:12px;">NARAKASUR HILLTOP, BHANGAGARH, GUWAHATI-32, ASSAM, INDIA</div>
			</td>
		</tr>
	</table>
	<table width="100%" style="border: none !important;"  repeat_header="1">
		<tr>
			<td colspan="2" align="center" style="border-collapse: collapse;border-top:1px solid #000;">
				<b>Application for eligibility for Registration of students Migrating from other University / Board / Council </b>
			</td>
		</tr>
	</table>
	<table width="100%">
		<tr>
			<td width="05%"><? echo ++$i."."; ?></td>
			<td width="25%" align="left">Name of the Student <b>(in block letters)</b> :</td>
			<td width="55%" align="left"><? echo strtoupper($Name);?></td>
			<td width="15%" colspan="2" rowspan="3" align="right"><img src="../images/white.png" style="height: 100px; border: solid 1px black;"></td>
		</tr>
		<tr>
			<td width="05%" style="margin-top: -20px!important;"><? echo ++$i."."; ?></td>
			<td width="25%" align="left">Father's name in full <b>(in block letters)</b> :</td>
			<td width="40%" align="left"><? echo strtoupper($Father);?></td>
		</tr>
		<tr>
			<td width="05%" style="margin-top: -20px!important;"><? echo ++$i."."; ?></td>
			<td width="25%" align="left">Mother's Name in full <b>(in block letters)</b> :</td>
			<td width="40%" align="left"><? echo strtoupper($Mother);?></td>
		</tr>
	</table>
	<table width="100%">
		<tr>
			<td width="05%"><? echo ++$i."."; ?></td>
			<td width="25%" align="left">Date of Birth :</td>
			<?$c_BirthDate=date("d/m/Y", strtotime($BirthDate)); ?>
			<td width="25%" align="left"><? echo $c_BirthDate; ?></td>
			<td width="25%" align="left">Nationality :</td>
			<td width="25%" align="left"><? echo $Nation; ?></td>
		</tr>
		<tr>
			<td width="05%"><? echo ++$i."."; ?></td>
			<td width="25%" align="left">Gender :</td>
			<td width="25%" align="left"><? echo $gender; ?></td>
			<td width="25%" align="left">Mobile No :</td>
			<td><? echo $Mobile; ?></td>
		</tr>
		<tr>
			<td width="05%"><? echo ++$i."."; ?></td>
			<td width="25%" align="left">Email :</td>
			<td width="25%" align="left"><?if(empty($EMail)){echo "NA";}else{echo $EMail;}?></td>
			<td width="25%" align="left">Country :</td>
			<td width="25%" align="left"><? echo $Country; ?></td>
		</tr>
		<tr>
			<td width="05%"><? echo ++$i."."; ?></td>
			<td>Home Address in full : </td>
			<td colspan="3"><? echo $Addr1; ?></td>
		</tr>
	</table>
	<table width="100%">
	<?
        $SqlList="select * from CtPassedExm where uniq_id='$uniq_id' and FormNo='$FormNo'";
        $reslist=fexecute($SqlList);
        $chkcount=mysqli_num_rows($reslist);
        $rowcount=$chkcount;
        if($chkcount > 0 )
    {?>
    	<tr>
			<td width="05%" rowspan="<? echo $rowcount;?>"  valign="top"><? echo ++$i."."; ?></td>
			<td colspan="2">Details of Examinations passed :</td>
		</tr>

		<tr>
			<td colspan="2">
				<table style="border-collapse: collapse;" width="100%">
			    <tr style="font-weight: bold;">
			    	<td class="tdclass bold" style="border-left: solid 1px black;"> Sr.No </td>
	                <td class="tdclass bold">Examination Passed</td>
	                <td class="tdclass bold">Name of Univesity/Board/Council</td>
	                <td class="tdclass bold">Year of Passing</td>
	                <td class="tdclass bold">Exam Roll No</td>
	                <td class="tdclass bold">Division/Class</td>
	                <td class="tdclass bold">Name of School/College</td>
            	</tr>
			    <?
			        $c=1;
			        while($rowlist=farray_fetch($reslist))
			        {
			            extract($rowlist);
			            $passed_exm = get_val("select PassExm from CtPassExm where PassEId='$PassEId' limit 1","PassExm");
			        ?>
			            <tr>
			            	<td class="tdclass" align="center" style="border-left: solid 1px black;"><? echo $c++; ?></td>
			            	<td class="tdclass"><? echo $passed_exm;?></td>
			                <td class="tdclass"><? echo $ExmUnivName; ?></td>
			                <td class="tdclass"><? if(empty($ExmPassYr)){echo "NA";}else{echo date("d/m/Y", strtotime($ExmPassYr));}?></td>
			                <td class="tdclass"><? if(empty($ExmRNo)){echo "NA";}else{echo $ExmRNo;} ?></td>
			                <td class="tdclass"><? echo $ExmDiv; ?></td>
			                <td class="tdclass"><? echo $ExmClg; ?></td>
			            </tr><?
			        }?>
				</table>
			</td>
		</tr>
	<?}?>
	</table>
	<table width="100%">
		<tr>
			<td width="05%"><? echo ++$i."."; ?></td>
			<td width="40%">Name of the University/Board/Council from which migrated :</td>
			<td><? echo $MigUniv; ?></td>
		</tr>
		<tr>
			<td width="05%"><? echo ++$i."."; ?></td>
			<td>Cause of migration to this University :</td>
			<td><? echo $MigCaus; ?></td>
		</tr>
	</table>
	<table width="100%">
		<tr>
			<td width="05%" rowspan="<? echo $rowcount;?>" valign="top"><? echo ++$i."."; ?></td>
			<td colspan="2">Particulars of Course to which admitted :</td>
		</tr>
		<tr>
			<td colspan="2">
				<table style="border-collapse: collapse; border-top: solid 1px black; border-bottom: solid 1px black;" width="100%">
			    <tr style="font-weight: bold;">
	                <td class="tdclass bold" style="border-left: solid 1px black;">Course</td>
	                <td class="tdclass bold">Class / Semester</td>
	                <!-- <td class="tdclass bold">Roll No</td> -->
	                <td class="tdclass bold">Academic Year</td>
	                <td class="tdclass bold">Date of Admission</td>
	                <td class="tdclass bold">Name of College in which admitted</td>
                	<td class="tdclass bold">Remarks</td>
            	</tr>
			    <tr>
	            	<td class="tdclass" style="border-left: solid 1px black;"><?echo $Course;?></td>
	                <td class="tdclass"><?echo $Semester;?></td>
	                <!-- <td class="tdclass"><?//echo $StuRno;?></td> -->
	                <td class="tdclass"><?echo $AcademicYear;?></td>
	                <td class="tdclass"><?echo date("d/m/Y", strtotime($CfAdmiDate));?></td>
	                <td class="tdclass"><?echo $College; ?></td>
	                <td class="tdclass"><?echo $Remrk;?></td>
			    </tr>
				</table>
			</td>
		</tr>
	</table>

	<table width="100%" style="margin-top: 20px;">
		<tr>
			<td colspan="2" align="center">
				<p style="text-indent: 15%; text-align:justify; font-size:10px;line-height: 2;font-style: italic;">I declare that the particulars stated above are true to the best of my knowledge and belief,if found otherwise, I shall be liable to action.</p>
			</td>
		</tr>
		<tr>
			<td height="60">
				<p> Date ..................</p>
			</td>
			<td width="50%" align="right">
				<p>Full Signature of the Student</p>
			</td>
		</tr>
	</table>
		<hr style="border: 0.5px solid #000;border-style: dashed;">
		<div>
			<div style="text-align:center;"><b>RECOMMENDATION OF THE PRINCIPAL/HEAD OF INSTITUTION</b></div>
			<p style="text-indent: 15%; text-align:justify; font-size:10px;line-height: 2;">
				Shri/Smti ........................................ migrating from ........................... University / Board / Council satisfied all the requirements for admission to the ............................... year class / semester of the ...........................course as per regulation in the academic session ...................... . Accordingly , he / she has been admitted to the college on .......................................after verification of all documents.</p>
			<p style="text-indent: 15%; text-align:justify; font-size:10px;line-height: 2;">
				He / She may be granted Eligibility for Registration for the purpose of enrolment as a student of Srimanta Sankaradeva University of Health Sciences.
			</p>
		</div>

		<table width="100%">
			<tr>
				<td width="50%" colspan="2">
					<p>Memo No. ..................</p>
				</td>
			</tr>
			<tr>
				<td width="50%">
					<p> Date ..................</p>
				</td>
				<td width="50%" align="right">
					<p>Signature of the Principal / Head of Institution
					with office seal</p>
				</td>
			</tr>
		</table>
		<hr style="border: 0.5px solid #000;border-style: dashed;">
		<table width="100%" style="margin-bottom: 50px;margin-top: 20px;">
			<tr>
				<td width="50%">
					<p>Particulars verified and found correct.</p>
				</td>
				<td width="50%" align="right">
					<p>Eligibility for Registration may / may not be allowed.</p>
				</td>
			</tr>
		</table>
		<table width="100%">
			<tr>
				<td width="50%">
					<p>Dealing Asstt.</p>
				</td>
				<td width="50%" align="right">
					<b>Registrar / Deputy Registrar</b>
				</td>
			</tr>
		</table>
		<!-- <PAGEBREAK> -->
		<div style="margin-top: 20px;">
			<div style="text-align:center;font-size:12px;"><b><u>INSTRUCTIONS</u></b></div>
			<p style="text-indent: 10%;font-size:11px;"><u>Copies to be enclosed :</u><p>
			<p style="text-indent: 10%; text-align:justify; font-size:10px;line-height: 2;">
			1. Migration Certificate ( in original ). (The candidate should keep a photostat copy of Migration Certificate for personal record)</p>
			<p style="text-indent: 10%; text-align:justify; font-size:10px;line-height: 2;">
			2. Photocopy of Mark sheet of the last Examination ( to be attested by the Principal / Vice Principal or Head of a Teaching Deptt. of the College / Institution where admitted.)
			</p>
		</div>
</body>
</html>
<?php 
$html = ob_get_contents();
ob_end_clean();
/*$mpdf->useActiveForms = true;
$mpdf->formUseZapD = false;
$mpdf->form_border_color = '0.6 0.6 0.72';
$mpdf->form_button_border_width = '2';
$mpdf->form_button_border_style = 'S';
$mpdf->form_radio_color = '0.0 0.0 0.4'; // radio and checkbox
$mpdf->form_radio_background_color = '0.9 0.9 0.9';*/
$mpdf->WriteHTML($html);
$mpdf->Output();
?> 