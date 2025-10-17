<?
require_once("../MPDF/mpdf.php");
$mpdf=new mPDF('win-1252','A4-L','','',3,3,60,15,5,5);
$mpdf->SetDisplayMode('fullpage');
ob_start();
require_once("../shared/shared_files.php");
extract($_POST);
if($_SESSION['CgCode'])
{
	$CgCode=$_SESSION['CgCode'];
	$sel_college=get_val("select CgId from colleges where CgCode='$CgCode' limit 1","CgId");
}
$fact_login=$_SESSION['froleid'];
$scrut_login=$_SESSION['scroleid'];
$hod_login=$_SESSION['hroleid'];
$sel_faculty=$_REQUEST['sel_faculty'];
$m_sel_course = $_REQUEST['sel_course'];
$sel_rmkby = $_REQUEST['sel_rmkby'];
$sel_level = $_REQUEST['sel_level'];
$sel_session=$_REQUEST['sel_session'];
$SnName=get_val("select concat(SnYear,' - ',SnName) as SnName from Sessions where SnNo='$sel_session' limit 1","SnName");
$faculty_code=get_val("select FcCode from Faculty where CfFacId='$sel_faculty'","FcCode");
$faculty_name=get_val("select FcDesc from Faculty where CfFacId='$sel_faculty'","FcDesc");
$course_code=get_val("select CoCode from Courses where CfCoId='$m_sel_course'","CoCode");
$course_name=get_val("select CoName from Courses where CfCoId='$m_sel_course'","CoName");
$college_code=get_val("select CgCode from Colleges where CgId='$sel_college'","CgCode");
$college_name=get_val("select CgName from Colleges where CgId='$sel_college'","CgName");
$approved_by_name=get_val("select CdDesc from codes where CdCode='$sel_rmkby' and CdType='RB'","CdDesc");

	
		//To Get List Of College Code For Selected Course...
		if($m_sel_course=='All')
		{
			echo $sql_courseAll="select CfCoId from " . TABLE_COURSES . " where CfLevelId='$sel_level' and IsExamDept='1' ";
			$ResCourseAll=fexecute($sql_courseAll);
			while($DataCourseAll=farray_fetch($ResCourseAll))
			{
				$CfCoIdArrAll[]=$DataCourseAll['CfCoId'];
				
			}
			
			$condiCourse=" CfCoId IN ( '" . implode($CfCoIdArrAll, "', '") . "' )";
		}
		else{
			$condiCourse=" CfCoId='$m_sel_course'";
		}
		$sql_cocolleges="select CfCgId from ". TABLE_COCOLLEGES ." where $condiCourse and EntryStat='1'";
		$res_cocolleges=fexecute($sql_cocolleges);
		unset($Arr_CfCgId);
		while($data_cocolleges=farray_fetch($res_cocolleges))
		{
			$Arr_CfCgId[]=$data_cocolleges['CfCgId'];
		}
		
?>
	
<?	

$course=get_val("select CoName from " . TABLE_COURSES ." where CfCoId='$m_sel_course' limit 1","CoName");
$CgCode=get_val("select CgCode from colleges where CgId='$sel_college'  limit 1","CgCode");
//18-05-2019
 $sql_stud="select Branch from " . TABLE_ICRREGN . " where CgId='$sel_college' and CfCoId='$m_sel_course' and BatchNo='$m_sel_session'";
$result_stud=fexecute($sql_stud);
$count_stud=fnum_rows($result_stud);
unset($ArrBr);
unset($GetIntkCap);
$SqlBr="select distinct CfBrId from branch where CfCoId='$m_sel_course' and CfCoId!=''";
$ResBr=fexecute($SqlBr);
while($fetch=farray_fetch($ResBr))
{
	$CfBrId=$fetch['CfBrId'];
	$GetIntkCap[]=ChkIntakeLevel($CgCode,$m_sel_session,$m_sel_course,$CfBrId);//anuja
}
//print_r($GetIntkCap);
$SumIntake=array_sum($GetIntkCap);
$seats=$SumIntake-$count_stud;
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
				<th colspan=""  style="text-transform: uppercase;">List of Students Admitted</th>
			</tr>
			<tr>
				<td ><b>Session :</b>'.$SnName.'</td>
				<!--<td><b>Faculty : </b>'.$faculty_name.'</td>-->
				
			</tr>
			<tr>
				<td colspan=""><b>College : </b>'.$college_name.'</td>
				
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
table thead, tr,th {
	  font-size: 10px;
}
</style>
</head>
<body>
	<div class="col-md-9" style="padding-top: 25px;float: right"> 
	<?echo "<center><font color='Black' > Course=".$course."</font></center>";?>
	</div>	
	<br>
	<table class="table table-bordered"  width="100%">
		<thead>
			<tr>
			
				<th align="left">Sr No.</th>
				<th align="left">Name of the Student as per Last Qualifying Degree</th>
				<th align="left">Mobile</th>
				<th align="left" text-rotate="90">Graduate from MUHS</th>
				<th align="left" text-rotate="90">Organ Donor</th>
				<th align="left" text-rotate="90">Quota</th>
				<? if($LevelId!='8'){?>
					<th align="left" text-rotate="90">Date of Admission</th>
					<th align="left" text-rotate="90">Student Category</th>
				<? }?>
				<th align="left" text-rotate="90">Admitted under Category</th>
				<th align="left" text-rotate="90">Percentile</th>
				<th align="left" text-rotate="90">Nationality/Domicile</th>
				<th align="left" text-rotate="90">CET Marsheet/Selection Letter</th>
				<? if($LevelId!='8'){?>
				<th align="left" text-rotate="90">Degree/Passing Certificate</th>
				<th align="left" text-rotate="90">ICC</th>
				<th align="left" text-rotate="90">Valid Registration</th>
				<th align="left" text-rotate="90">Caste Certificate</th>
				<th align="left" text-rotate="90">CVC</th>
				<th align="left" text-rotate="90">NCL</th>
				<th align="left" text-rotate="90">TC/LC</th>
				<th align="left" text-rotate="90">Migration Certificate</th>
				<th align="left" text-rotate="90">Educational GAP Certificate</th>
				<th align="left" text-rotate="90">Fitness Certificate</th>
				<th align="left" text-rotate="90">Other if any</th>
				<th align="left">Remarks</th>
			    <? }?>
			</tr>
		</thead>
		<tbody>
		<?php
		
		if($sel_rmkby=='CF')
		{ 
			$QueryCond="CfApprovStat=''";
		}
		
		if($m_sel_course=='All' and $sel_rmkby=='CF')
		{ 
			$QuertCouCondi=" and ". $condiCourse . "  ";
		}
		elseif($m_sel_course!='All' and $sel_rmkby=='CF'){
			$QuertCouCondi=" and CfCoId='$m_sel_course' ";
		}
		else{
			$QuertCouCondi=" and CfCoId='$m_sel_course' ";
		}
		//ECHO $sql="select * from " . TABLE_ICRREGN . " where BatchNo='$m_sel_session' and RgNo='' and CfCoId='$m_sel_course' and CgId='$sel_college' and stage4='yes' and $QueryCond";
		echo $sql="select * from " . TABLE_ICRREGN . " where BatchNo='$m_sel_session'  and CgId='$sel_college' $QuertCouCondi ";
		$result=fexecute($sql);
		$i=1;
		while($fetch=farray_fetch($result))
		{
					$FormNo=$fetch['FormNo'];
					$Name=$fetch['Name'];
					$Father=$fetch['Father'];
					$CfLastName=$fetch['CfLastName'];
					$gender=$fetch['Sex'];
					$uniq_id=$fetch['uniq_id'];
					$Caste=$fetch['Caste'];
					$CfAdmiCate=$fetch['CfAdmiCate'];
					$CfCetType=$fetch['CfCetType'];
					$CfCetMk=$fetch['CfCetMk'];
					$stu_dob1=$fetch['BirthDate'];
					$Mobile=$fetch['Mobile'];
					$stu_dob=substr($stu_dob1,0,10);
					$admi_date1=$fetch['CfAdmiDate'];
					$CfCetPer=$fetch['CfCetPer'];
					$IsMuhsStud=$fetch['IsMuhsStud'];
					$CfOrgDonate=$fetch['CfOrgDonate'];
					$CfOthRes=$fetch['CfOthRes'];
					//$admi_date=substr($admi_date1,0,10);
					$QuotaId=$fetch['CfQuotaId'];
					$Branch=$fetch['Branch'];
					$admi_date = date("d-m-Y", strtotime($admi_date1));
					$stu_dob1 = date("d-m-Y", strtotime($stu_dob1));
					$QuotaName=get_val("Select QuotaName from " . TABLE_QUOTA . " where QuotaId='$QuotaId'","QuotaName");
					$state_id=$fetch['CfState']; 
					$domicile=get_val("Select state_name from " . TABLE_STATE . " where state_id='$state_id'  limit 1","state_name");
					$StuCatName=get_val("select CatCode from ". TABLE_CATEMASTER ." WHERE CatType='1' and CatId='$Caste' limit 1","CatCode");
					$AdmiCatName=get_val("select CatCode from ". TABLE_CATEMASTER ." WHERE CatType='1' and CatId='$CfAdmiCate' limit 1","CatCode"); 
					$EntShName=get_val("select EntName from ". TABLE_EntranceExm ." where EntId='$CfCetType' limit 1","EntName");
					$CfCastCert =$fetch['CfCastCert'];	
					if($CfOrgDonate=='1'){
						$CfOrgDonate='Y';
					}elseif($CfOrgDonate=='0')
					{
						$CfOrgDonate='N';
					}
					if($IsMuhsStud=='1'){
						$IsMuhsStud='Y';
					}elseif($IsMuhsStud=='0'){
						$IsMuhsStud='N';
					}
					
					if($CfCastCert=='1')	
					{
						$CfCastCert='Y';
					}		
					elseif($CfCastCert=='0')	
					{
						$CfCastCert='N';
					}
					elseif($CfCastCert==''){
						$CfCastCert='NA';
					}
					$CfCastVal =$fetch['CfCastVal'];
					if($CfCastVal=='1')	
					{
						$CfCastVal='Y';
					}		
					elseif($CfCastVal=='0')	
					{
						$CfCastVal='N';
					}
					elseif($CfCastVal==''){
						$CfCastVal='NA';
					}
					$CfCrmLayr =$fetch['CfCrmLayr'];
					if($CfCrmLayr=='1')	
					{
						$CfCrmLayr='Y';
					}		
					elseif($CfCrmLayr=='0')	
					{
						$CfCrmLayr='N';
					}
					elseif($CfCrmLayr==''){
						$CfCrmLayr='NA';
					}
					
			?>
			<tr>
			<td><?php echo $i++;?></td>
			<td><?php echo $CfLastName .' '. $Name .' '.$Father; ?></td>
			<td><?php echo $Mobile; ?></td>
			<td><?php echo $IsMuhsStud; ?></td>
			<td><?php echo $CfOrgDonate; ?></td>
			<td><?php echo $QuotaName; ?></td>
			<td><?php echo $admi_date1; ?></td>
			<td><?php echo $StuCatName; ?></td>
			<td><?php echo $AdmiCatName; ?></td>
			<td><?php echo $CfCetPer; ?></td>
			<td><?php echo $domicile;?></td>
			<td><?php echo $CfCrmLayr;?></td>
			<td><?php echo $CfCrmLayr;?></td>
			<td><?php echo $CfCrmLayr;?></td>
			<td><?php echo $CfCrmLayr;?></td>
			<td><?php echo $CfCastCert;?></td>
			<td><?php echo $CfCastCert;?></td>
			<td><?php echo $CfCastCert;?></td>
			<td><?php echo $CfCastCert;?></td>
			<td><?php echo $CfCastCert;?></td>
			<td><?php echo $CfCastCert;?></td>
			<td><?php echo $CfCastCert;?></td>
			<td><?php echo $CfOthRes;?></td>
			<td><?php echo $CfCastCert;?></td>
			
			</tr>
		<? } ?>
		</tbody>
	</table>
	<div class="col-md-9" style="padding-top: 25px;float: right"> 
	<?echo "<center><font color='black' > Intake=". $SumIntake ."&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Admitted Seats= ". $count_stud ."&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;    Vacaunt Seats= ".$seats."</font></center>";?>
	</div>	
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