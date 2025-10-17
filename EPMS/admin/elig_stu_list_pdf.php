<?
session_start();
include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4-L','','',3,3,45,15,5,6);
$mpdf->SetDisplayMode('fullpage');
ob_start();
require_once("../shared/shared_files.php");
extract($_POST);
$faculty_name=get_val("select FcDesc from Faculty where CfFacId='$sel_faculty'","FcDesc");
$clg_name=get_val("select CgName from Colleges where CgId='$sel_college'","CgName");
$course_name=get_val("select CoName from Courses where CfCoId='$m_sel_course'","CoName");
$session_year=get_val("select SnYear from Sessions where SnNo='$m_sel_session'","SnYear");
//$session_name=get_val("select SnName from Sessions where SnNo='$m_sel_session'","SnName");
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
						<div style="padding-top:05px !important;font-size:12px;">Dindori Road, Mhasrul, Nashik - 410004</div>
				</td>
			</tr>
				
		</table> <br>
		<table style="width: 100%;">
			<tr>
				<th colspan="2" style="text-align:center;text-transform:uppercase;font-size:14px"><b> List of Eligible Students Admitted in Health Sciences Courses for the Academic Year '. $session_year.'</b></th>
			</tr>
		</table>';
$footer = '<table width="100%" style="border:0px !important;"><tr><td width="33.33%" align="left" style="font-size:11px !important; border:0px !important;">Print Date:'.$date.'</td><td width="33.33%"  style="font-size:11px !important; border:0px !important;">Page {PAGENO} of {nb}</td><td width="33.33%" style="font-size:11px !important; border:0px !important;"></td></tr></table>';
$mpdf->SetHTMLHeader($header);
$mpdf->SetHTMLFooter($footer);
?>

<?
		$SqlCourses = "select CfCoId , CoName ,CoCode from Courses where CfFcId='$sel_faculty' and CfLevelId='$sel_level' and IsExamDept='1'";
		$ResCourses = fexecute($SqlCourses);
		unset($ArrCfCoId);
		unset($ArrCoName);
		unset($ArrCoCode);
		while ($GetResCourses=farray_fetch($ResCourses)) 
		{
			extract($GetResCourses);
			$ArrCfCoId[]=$CfCoId;
			$ArrCoName[]=$CoName;
			$ArrCoCode[]=$CoCode;
		}

		$SqlColleges = "select CgId , CgName,CgCode from Colleges where CfFcId='$sel_faculty' and CfCgAffTo='1'";
		$ResColleges = fexecute($SqlColleges);
		unset($ArrCgId);
		unset($ArrCgName);
		while ($GetResColleges=farray_fetch($ResColleges)) 
		{
			extract($GetResColleges);
			$ArrCgId[]=$CgId;
			$ArrCgName[]=$CgName;
			$ArrCgCode[]=$CgCode;
		}
	?>

<html>
<head>
<style>
table, th, td {
border: 1px solid black;
border-collapse: collapse;
padding: 5px;
text-align:center; 
vertical-align: top;

}
.VerticalText
{
height: 150px;
transform: rotate(-90deg) !important;
word-wrap: break-word !important;
transform-origin: left bottom 0;
}

</style>
</head>
<body>
		<table width="100%">
			<tr>
				<td style="font-size:12px; text-align:left;"><b>Course : </b><?if($sel_course=='All'){echo $sel_course;}else{echo $course_name;} ?></td>
				<td style="font-size:12px; text-align:left;"><b>College : </b><?if($sel_college=='All'){echo $sel_college; }else{ echo $clg_name; } ?></td>
			</tr>
			<tr>
				<td style="font-size:12px; text-align:left;"colspan="2"><b>Faculty : </b><? echo $faculty_name; ?></td>
			</tr>
		</table><br>
	<?
	if($sel_course=='All')
	{
		$ArrayOfCourses=$ArrCfCoId;    // arr of course id
	}
	elseif($sel_course!='All')
	{
		$ArrayOfCourses[]=$sel_course;    //single course id     
	}

	if($sel_college=='All')          
	{
		$ArrayOfColleges=$ArrCgId;    //arr of clg id
	}
	elseif($sel_college!='All')
	{
		$ArrayOfColleges[]=$sel_college;   //single clg id
	}
	?>

	<?
	if($sel_session!="" and $sel_faculty!="" and $sel_level!="" and $sel_college!="" and $sel_course!="")
	{
			
		foreach($ArrayOfColleges as $Index1 => $SingleCollege)
		{
			$ClgNameIndex=array_search($SingleCollege,$ArrCgId);
			$ClgName=$ArrCgName[$ClgNameIndex];
			foreach($ArrayOfCourses as $Index2 => $SingleCourse)
			{
				 $CheckData=get_val("select id from cocolleges where SnNo='$sel_session' and CfCgId='$SingleCollege' and CfCoId='$SingleCourse' limit 1","id");
				if($CheckData!='')
				{
					$CoNameIndex=array_search($SingleCourse,$ArrCfCoId);
					$CoName=$ArrCoName[$CoNameIndex];
					echo "<font color='green'><b>College Name: </b>" .$ClgName  . " &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b>Course Name: </b>".$CoName."  </font>";
					?>
						<table width="100%" class="table mytable table-hover table-bordered">
							<tr>
								<th>Sr.No.</th>
								<th>Name of the Student as per Last Qualifying Degree</th>
								<th>CET Type</th>
								<th>Date of Admission</th>
								<th>Admitted Category</th>
								<th>Student Category</th>
								<th>Quota</th>
								<th>Eligibility Granted Date</th>
								<th align="left">Eligibility</th>
							</tr>
							<?
							$SqlGetStud="select FormNo,uniq_id,RgNo,Name,Father,CfLastName,Mobile,IsMuhsStud,CfOrgDonate,Sex,uniq_id,BirthDate,Caste,CfAdmiCate,CfCetType,CfCetMk,app_date,CfQuotaId,CfState,CfIsProv,Branch,CfCastVal,CfCrmLayr,CfCastCert,CfAdmiDate,CfEligiDate,CfIsProv from icrregnforms where CgId='$SingleCollege' and CfCoId='$SingleCourse' and BatchNo='$sel_session' and RgNo!='' and CfApprovStat='H'";
							$ResGetStud=fexecute($SqlGetStud);
							$notfound = mysqli_num_rows($ResGetStud);
							if($notfound==0)
							{
								echo "</table><font color='red'><center>No Records Found...!</center></font><br>";
							}
							else 
							{
								$m_count=0;
								while ($GetStud = farray_fetch($ResGetStud)) 
								{
									extract($GetStud);
									$QuotaName=get_val("Select QuotaName from " . TABLE_QUOTA . " where QuotaId='$CfQuotaId'","QuotaName");
									$CfAdmiDate = date("d-m-Y", strtotime($CfAdmiDate));
									$CfEligiDate = date("d-m-Y", strtotime($CfEligiDate));
									if($CfEligiDate=='01-01-1970'){$CfEligiDate='';}
									$CasteName=get_val("Select CatCode from CtCatMaster where CatId='$Caste'","CatCode");
									$AdmiCatName=get_val("select CatCode from ". TABLE_CATEMASTER ." WHERE CatType='1' and CatId='$CfAdmiCate'","CatCode");
									$CfCetTypeName=get_val("select EntName from ". TABLE_EntranceExm ." where EntId='$CfCetType'","EntName");
									if($CfIsProv=='Y')
									{
										$CfIsProv='Provision';
									}
									elseif($CfIsProv=='N')
									{
										$CfIsProv='Grand';
									}
											?>
											<tr>
												<td><?echo ++$m_count; ?></td>
												<td align="left"><?echo $CfLastName." ".$Name." ".$Father; ?></td>
												<td><?echo $CfCetTypeName; ?></td>
												<td><?echo $CfAdmiDate; ?></td>
												<td><?echo $AdmiCatName; ?></td>
												<td><?echo $CasteName; ?></td>
												<td><?echo $QuotaName; ?></td>
												<td><?echo $CfEligiDate; ?></td>
												<td><?php echo $CfIsProv;?></td>
											
											</tr>		
							  <?} 
							}
							if($notfound!=0)
							{
							?></table><?
							 	$intake=get_val("select sum(Intake) as Intake from cocolleges where SnNo='$sel_session' And CfCoId='$SingleCourse' And CfCgId='$SingleCollege' and CfLevelId='$sel_level'","Intake");
								$Admitd_stud=get_val("select count(*) As num from icrregnforms where BatchNo='$sel_session' AND CfCoId='$SingleCourse' AND CgId='$SingleCollege'","num");
								$Granted=get_val("select count(*) as cnt from  icrregnforms where BatchNo='$sel_session' AND CfCoId='$SingleCourse' AND CgId='$SingleCollege' and CfApprovStat='H' and RgNo!='' ","cnt");
								
								?>
									<table width="100%" border="0">
										<tr>
											<td style="font-size: 10px;color: green;"><?echo"<b>Intake:</b> " .$intake;?></td>
											<td style="font-size: 10px;color: green;"><? echo"<b>Admitted: </b>" .$Admitd_stud; ?></td>
											<td style="font-size: 10px;color: green;"><? echo"<b>Vacant:</b>" .$vacant=($intake - $Admitd_stud);?></td>
											<td style="font-size: 10px;color: green;"><? echo"<b>Granted:</b>" .$Granted;?></td>
											<td style="font-size: 10px;color: green;"><? echo"<b>Pending:</b>" .$Pending=($Admitd_stud - $Granted);?></td>
										</tr>
									</table><br>
								<?
							}

				}
		  	}
		}
	}
	
	?>
</body>
</html>
<?php 
$html = ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML($html);
$mpdf->Output(); 
exit;
?>