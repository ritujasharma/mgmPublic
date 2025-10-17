<?
require_once("../MPDF/mpdf.php");
$mpdf=new mPDF('win-1252','A4-L','','',3,3,60,15,5,5);
$mpdf->SetDisplayMode('fullpage');
ob_start();
require_once("../shared/shared_files.php");
$fact_login=$_SESSION['froleid'];
$scrut_login=$_SESSION['scroleid'];
$hod_login=$_SESSION['hroleid'];
$sel_session=$_REQUEST['sel_session'];
$SnName=get_val("select concat(SnYear,' - ',SnName) as SnName from Sessions where SnNo='$sel_session' limit 1","SnName");
$sel_faculty=$_REQUEST['sel_faculty'];
$m_sel_course=$_REQUEST['m_sel_course']; 
$sel_college=$_REQUEST['sel_college'];
$sel_rmkby=$_REQUEST['sel_rmkby'];
$faculty_code=get_val("select FcCode from Faculty where CfFacId='$sel_faculty'","FcCode");
$faculty_name=get_val("select FcDesc from Faculty where CfFacId='$sel_faculty'","FcDesc");
$course_code=get_val("select CoCode from Courses where CfCoId='$m_sel_course'","CoCode");
$course_name=get_val("select CoName from Courses where CfCoId='$m_sel_course'","CoName");
$college_code=get_val("select CgCode from Colleges where CgId='$sel_college'","CgCode");
$college_name=get_val("select CgName from Colleges where CgId='$sel_college'","CgName");
$approved_by_name=get_val("select CdDesc from codes where CdCode='$sel_rmkby' and CdType='RB'","CdDesc");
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
		</table>
		<br>
		<table width="100%">
			<tr>
				<th colspan="3"  style="text-transform: uppercase;">Student Approved List</th>
			</tr>
			<tr>
				<td  width="30%"><b>Session :</b>'.$SnName.'</td>
				<td><b>Faculty : </b>'.$faculty_name.'</td>
				<td><b>Course : </b>'.$course_name.'</td>
			</tr>
			<tr>
				<td colspan="2"><b>College : </b>'.$college_name.'</td>
				<td width="50%"><b>Approved By :</b>'.$approved_by_name.'</td>
			</tr>
		</table>';
		
$footer = '<table width="100%"  style="border:0px !important;">
    <tr>
    	<td width="33%" style="border:0px !important;"></td>
        <td width="33%" style="text-align: center; border:0px !important;">Page {PAGENO}/{nbpg}</td>
        <td width="33%" style="text-align: right; border:0px !important;">Print Date:'.$date.'</td>
    </tr>
</table>';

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
    font-size: 12px;
}
</style>
</head>
<body>
	<table class="table table-bordered"  width="100%">
		<thead>
			<tr>
				<th align="left">Sr.No.</th>
				<th align="left">Registration No</th>
				<th align="left">Student Name</th>
				<th align="left">Gender</th>
				<th align="left">Birthdate</th>
				<th align="left">Admission Date</th>
				<th align="left">Quota</th>
				<th align="left">Domicile State</th>
				<th align="left">Student Category</th>
				<th align="left">Admission Category</th>
				<th align="left">CET Type</th>
				<th align="left">CET Marks</th>
				<th align="left">Marks in English</th>
				<th align="left">Marks in Urdu</th>
				<th align="left">Marks in Physics</th> 
				<th align="left">Marks in Chemistry</th>  
				<th align="left">Marks in Biology</th>  
				<th align="left">Total Marks (PCB / PCBE /Maths / Comp)</th>
				<th align="left">Caste Certificate</th>
				<th align="left">Caste Validity Certificate</th>
				<th align="left">Non Creamy layer Certificate</th>
				<th align="left">Eligibility</th>
				<th align="left">Registration & Eligibility Fees</th>
			</tr>
		</thead>
		<tbody>
		<?php
		if($sel_rmkby=='C'){$CfApprovStat="(CfApprovStat='C' or CfApprovStat='F' or CfApprovStat='S' or CfApprovStat='H')";}
		if($sel_rmkby=='F'){$CfApprovStat="(CfApprovStat='F' or CfApprovStat='S' or CfApprovStat='H')";}
		if($sel_rmkby=='S'){$CfApprovStat="(CfApprovStat='S' or CfApprovStat='H')";}
		if($sel_rmkby=='H'){$CfApprovStat="CfApprovStat='H'";}
		$sql="select * from " . TABLE_ICRREGN . " where BatchNo='$sel_session' and CfFcId='$sel_faculty' and CfCoId='$m_sel_course' and CgId='$sel_college' and $CfApprovStat";
		$result=fexecute($sql);
		$i=1;
		while($fetch=farray_fetch($result))
		{
			$FormNo=$fetch['FormNo'];
			$RgNo=$fetch['RgNo'];
			$Name=$fetch['Name'];
			$Father=$fetch['Father'];
			$CfLastName=$fetch['CfLastName'];
			$gender=$fetch['Sex'];
			$uniq_id=$fetch['uniq_id'];
			$Caste=$fetch['Caste'];
			$CfAdmiCate=$fetch['CfAdmiCate'];
			$CfCetType=$fetch['CfCetType'];
			$CfCetMk=$fetch['CfCetMk'];
			$CfIsProv=$fetch['CfIsProv'];
			$CfIsProv=$fetch['CfIsProv'];
			$stu_dob1=$fetch['BirthDate'];
			$stu_dob=substr($stu_dob1,0,10);
			$admi_date1=$fetch['app_date'];
			//$admi_date=substr($admi_date1,0,10);
			$admi_date = date("d-m-Y", strtotime($admi_date1));
            $stu_dob = date("d-m-Y", strtotime($stu_dob));
			$QuotaId=$fetch['CfQuotaId'];
			$QuotaName=get_val("Select QuotaName from " . TABLE_QUOTA . " where QuotaId='$QuotaId'","QuotaName");
			$state_id=$fetch['CfState'];
			$domicile=get_val("Select state_name from " . TABLE_STATE . " where state_id='$state_id'","state_name");
			$CasteName=get_val("Select CatCode from CtCatMaster where CatId='$Caste'","CatCode");
			$AdmiCatName=get_val("select CatCode from ". TABLE_CATEMASTER ." WHERE CatType='1' and CatId='$CfAdmiCate'","CatCode");
			if($domicile='')
			{
				$domicile='NA';
			}
			$CfCastCert =$fetch['CfCastCert'];	
			if($CfCastCert=='1')	
			{
				$CfCastCert='Yes';
			}		
			elseif($CfCastCert=='0')	
			{
				$CfCastCert='No';
			}
			elseif($CfCastCert==''){
				$CfCastCert='NA';
			}
			$CfCastVal =$fetch['CfCastVal'];
			if($CfCastVal=='1')	
			{
				$CfCastVal='Yes';
			}		
			elseif($CfCastVal=='0')	
			{
				$CfCastVal='No';
			}
			elseif($CfCastVal==''){
				$CfCastVal='NA';
			}
			$CfCrmLayr =$fetch['CfCrmLayr'];
			if($CfCrmLayr=='1')	
			{
				$CfCrmLayr='Yes';
			}		
			elseif($CfCrmLayr=='0')	
			{
				$CfCrmLayr='No';
			}
			elseif($CfCrmLayr==''){
				$CfCrmLayr='NA';
			}
			$CfEngliMk=$fetch['CfEngliMk'];	
			$CfUrduMk=$fetch['CfUrduMk'];	
			$CfPhyMk=$fetch['CfPhyMk'];	
			$CfChemMk=$fetch['CfChemMk'];	
			$CfBioMk=$fetch['CfBioMk'];	
			$CfPcbMk=$fetch['CfPcbMk'];	
			if($CfIsProv=='Y')
			{
				$CfIsProv='Provisional';
			}
			elseif($CfIsProv=='N')
			{
				$CfIsProv='Grand';
			}
			$CfRegElgFee=$fetch['CfRegElgFee'];
			?>
			<tr>
			<td><?php echo $i++;?></td>
			<td><?php echo $RgNo; ?></td>
			<td><?php echo $CfLastName .' '. $Name .' '.$Father; ?></td>
			<td><?php if($gender=='M'){ echo "Male";}elseif($gender=='F'){echo "Female";}elseif($gender=='T'){echo "TransGender";}?></td>
			<td><?php echo $stu_dob; ?></td>
			<td><?php echo $admi_date; ?></td>
			<td><?php echo $QuotaName; ?></td>
			<td><?php echo $domicile; ?></td>
			<td><?php echo $CasteName; ?></td>
			<td><?php echo $AdmiCatName; ?></td>
			<td><?php echo $CfCetType; ?></td>
			<td><?php echo $CfCetMk; ?></td>
			<td><?php echo $CfEngliMk;?></td>
			<td><?php echo $CfUrduMk;?></td>
			<td><?php echo $CfPhyMk;?></td>
			<td><?php echo $CfChemMk;?></td>
			<td><?php echo $CfBioMk;?></td>
			<td><?php echo $CfPcbMk;?></td>
			<td><?php echo $CfCastCert;?></td>
			<td><?php echo $CfCastVal;?></td>
			<td><?php echo $CfCrmLayr;?></td>
			<td><?php echo $CfIsProv;?></td>
			<td><?php echo $CfRegElgFee;?></td>
			</tr>
		<? } ?>
		</tbody>
	</table>
</body>
</html>
<?
$html = ob_get_contents();
ob_end_clean(); 
$mpdf->WriteHTML($html);
$mpdf->SetDisplayMode('fullpage');
$mpdf->Output();  
exit; 
?>