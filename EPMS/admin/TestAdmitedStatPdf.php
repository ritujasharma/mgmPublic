<?
ob_start();
session_start();
include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4-L','','',15,10,10,10,10,6);
//$mpdf=new mPDF('win-1252','A4-L','','',15,1,10,15,5,6);
$mpdf->SetDisplayMode('fullpage');

require_once("../shared/shared_files.php");
extract($_POST);
echo $CgName=$_SESSION['CgName'];
$faculty_name=get_val("select FcDesc from Faculty where CfFacId='$sel_faculty'","FcDesc");
$clg_name=get_val("select concat(CgCode,'-',CgName) as clg from Colleges where CgId='$sel_college'","clg");
$course_name=get_val("select CoName from Courses where CfCoId='$m_sel_course'","CoName");
$session_year=get_val("select SnYear from Sessions where SnNo='$m_sel_session'","SnYear");
date_default_timezone_set("Asia/Kolkata"); 
$date=date("d-m-y h:i:s A");
$footer = '<table width="100%" style="border:0px !important;margin-top:15%;"><tr><td width="33.33%" align="left" style="font-size:11px !important; border:0px !important;">Print Date:'.$date.'</td><td width="33.33%"  style="font-size:11px !important; border:0px !important;">Page {PAGENO} of {nb}</td><td width="33.33%" style="font-size:11px !important; border:0px !important;"></td></tr></table>';
$mpdf->SetHTMLHeader($header);
$mpdf->SetHTMLFooter($footer);
?>
<?
	$SqlColleges = "select CgId , CgName,CgCode from Colleges where CfFcId='$sel_faculty' and CgId in (select distinct CfCgId from cocolleges where SnNo='$sel_session' and CfLevelId in ( '" . implode($sel_level, "', '") . "' ))";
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
	if($sel_college!='All'){
		$SqlCourses = "select CfCoId , CoName ,CoCode from Courses where CfCoId in(select CfCoId from cocolleges where SnNo='$sel_session' and CfCgId='$sel_college' and CfLevelId in ( '" . implode($sel_level, "', '") . "' ))";
	}elseif ($sel_college=='All') {
		$SqlCourses = "select CfCoId , CoName ,CoCode from Courses where CfFcId='$sel_faculty' and CfLevelId in ( '" . implode($sel_level, "', '") . "' ) and IsExamDept='1'";
	}
		
	$ResCourses = fexecute($SqlCourses);
	unset($ArrCfCoId);
	unset($ArrCoName);
	unset($ArrCoCode);
	unset($ArrCfCoIdall);
	unset($ArrCoNameall);
	unset($ArrCoCodeall);
	while ($GetResCourses=farray_fetch($ResCourses)) 
	{
		extract($GetResCourses);
		$ArrCfCoId[]=$CfCoId;
		$ArrCoName[]=$CoName;
		$ArrCoCode[]=$CoCode;
		$ArrCfCoIdall[]=$CfCoId;
		$ArrCoNameall[]=$CoName;
		$ArrCoCodeall[]=$CoCode;
	}
?>
<html>
<head>
<style>
table, th, td {
border: 1px solid black;
border-collapse: collapse;
padding: 5px;
/*text-align:left;*/
font-size: 11px; 
}
p{
	font-size: 10px;
	margin-top: -17px;
	margin-left: 5px;
}
</style>
</head>
<body>
<table width="100%">
	<tr>
		<td width="10%">
				<img src="../shared/images/logo.png" height="75" width="100" class="img" class="img-responsive">
		</td>
		<td align="left" colspan="0" width="90%">
				<div style="padding-bottom:05px !important;font-size:21px;font-family: mangal;">महाराष्ट्र आरोग्य विज्ञान विद्यापीठ, नाशिक</div>
				<div style="padding-bottom:05px !important;font-size:18x;">MAHARASHTRA UNIVERSITY OF HEALTH SCIENCES, NASHIK</div>
				<div style="padding-bottom:05px !important;font-size:13px;font-family: mangal;">दिंडोरी रोड,म्हसरूळ, नाशिक ४२२००४</div>
				<div style="padding-top:05px !important;font-size:12px;">Dindori Road, Mhasrul, Nashik - 410004</div>
				<div style="padding-top:05px !important;font-size:12px;"><b>List of Students Admitted for PG <?echo $faculty_name;?> Courses in Academic Year <?echo $session_year;?> Data List / Check List</b></div>
		</td>
	</tr>
</table><br>
<table width="100%" class="table mytable table-hover table-bordered">
	<thead repeat_header="1">
		<tr>
			<th width="45%" align="left" style="font-size: 12px;">Courses</th>
			<th width="15%" style="font-size: 12px;">Intake</th>
			<th width="15%" style="font-size: 12px;">Admitted Students</th>
			<th width="15%" style="font-size: 12px;">Vacant Seat</th>
		</tr>
	</thead>
	<tbody>
	<tr><td colspan="4" style="font-size: 12px;"><b>Faculty Name:</b><?echo $faculty_name;?></td></tr>
	<!-- <tr><td colspan="4"><p><b>College Name:</b><?if($sel_college=='All'){echo $sel_college; }elseif(!empty($_SESSION['CgCode'])){echo $CgName;}else{ echo $clg_name; } ?></p></td></tr> -->
	</tbody>

	<?
	$m_count=0;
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
			unset($ArSumIntake); unset($ArrSumAdmited);
			$CheckData1=get_val("select id from cocolleges where SnNo='$sel_session' and CfCgId='$SingleCollege' and CfLevelId in ( '" . implode($sel_level, "', '") . "' ) and CfCoId in ( '" . implode($ArrayOfCourses, "', '") . "' ) limit 1","id");
			if($CheckData1!='')
			{
				?><tr><td colspan="4" style="font-size: 12px; height: 50px;"><b>College :</b><?echo $ClgName;?></td></tr><?
			}
			foreach($sel_level as $KLvl => $SingleLvlId)
			{
				$CheckData=get_val("select id from cocolleges where SnNo='$sel_session' and CfCgId='$SingleCollege' and CfLevelId='$SingleLvlId' and CfCoId in ( '" . implode($ArrayOfCourses, "', '") . "' ) limit 1","id"); 
				if($CheckData!='')
				{
					$LvlDesc=get_val("select LevelDesc from CtCourseLevel where LevelId='$SingleLvlId' limit 1","LevelDesc");
					?><tr><td colspan="4" style="font-size: 12px;"><b>Course Type :</b><?echo $LvlDesc;?></td></tr><?
					unset($ArrCrLvlCourses);
					$Sql1="select CfCoId from Courses where CfFcId='$sel_faculty' and CfLevelId='$SingleLvlId'";
					$Res1=fexecute($Sql1);
					while($Row1=farray_fetch($Res1))
					{
						$ArrCrLvlCourses[]=$Row1['CfCoId'];
					}

					foreach($ArrCrLvlCourses as $Index2 => $SingleCourse)
					{
						$CheckData=get_val("select id from cocolleges where SnNo='$sel_session' and CfCgId='$SingleCollege' and CfCoId='$SingleCourse' limit 1","id");
						$intake=get_val("select sum(Intake) as Intake from cocolleges where SnNo='$sel_session' And CfCoId='$SingleCourse' And CfCgId='$SingleCollege' and CfLevelId='$SingleLvlId'","Intake");
						$ArSumIntake[]=$intake;
						$Admitd_stud=get_val("select count(*) As num from icrregnforms where BatchNo='$sel_session' AND CfCoId='$SingleCourse' AND CgId='$SingleCollege'","num");
						$ArrSumAdmited[]=$Admitd_stud;
						$vacant=($intake - $Admitd_stud);
						$TotIntake=get_val("select sum(Intake) as Intake from cocolleges where SnNo='$sel_session' and CfCoId in(select CfCoId from Courses where CfFcId='$sel_faculty' and CfLevelId='$SingleLvlId') and CfCgId='$SingleCollege'","Intake");
						$TotAdmitted=get_val("select count(*) As num from icrregnforms where BatchNo='$sel_session' and CfCoId in (select CfCoId from Courses where CfFcId='$sel_faculty' and CfLevelId='$SingleLvlId') and CgId='$SingleCollege'","num");
						$TotVacant=$TotIntake-$TotAdmitted;
						if($CheckData!='')
						{
							$CoNameIndex=array_search($SingleCourse,$ArrCfCoId);
							$CoName=$ArrCoName[$CoNameIndex];

							if($sel_college!='All' and $sel_course!='All')
							{
								//echo "<p><b>Course Name: </b>" . $CoName ."&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</p>";
								?><tr><td style="vertical-align: middle; "align="left" ><?echo $CoName;?></td>
									<td style="vertical-align: middle; "align="center"><?echo $intake;?></td>
									<td style="vertical-align: middle; "align="center"><?echo $Admitd_stud;?></td>
									<td style="vertical-align: middle; "align="center"><?echo $vacant;?></td>
									</tr>
									<?
							}
							elseif($sel_college!='All' and $sel_course=='All')
							{
								$course_name=get_val("select CoName from Courses where CfCoId='$SingleCourse'","CoName");
								//echo "<p><b>Course Name: </b>" . $course_name ."&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</p>";
								?><tr><td style="vertical-align: middle; " align="left" ><?echo $course_name;?></td>
									<td style="vertical-align: middle; "align="center"><?echo $intake;?></td>
									<td style="vertical-align: middle; "align="center"><?echo $Admitd_stud;?></td>
									<td style="vertical-align: middle; "align="center"><?echo $vacant;?></td>
									</tr>
									<?
							}
							elseif($sel_college=='All' and $sel_course=='All')
							{
								//echo "<p><b>Course Name: </b>" . $CoName ."&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</p>";
								?><tr><td style="vertical-align: middle; " align="left" ><?echo $CoName;?></td>
									<td style="vertical-align: middle; "align="center"><?echo $intake;?></td>
									<td style="vertical-align: middle; "align="center"><?echo $Admitd_stud;?></td>
									<td style="vertical-align: middle; "align="center"><?echo $vacant;?></td>
									</tr>
									<?
							}
							else
							{
								//echo "<p><b>College Name: </b>" . $ClgName ." <b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Course Name: </b>".$CoName."  </p>";
								?><tr><td style="vertical-align: middle; " align="left" ><?echo $CoName;?></td>
									<td style="vertical-align: middle; "align="center"><?echo $intake;?></td>
									<td style="vertical-align: middle; "align="center"><?echo $Admitd_stud;?></td>
									<td style="vertical-align: middle; "align="center"><?echo $vacant;?></td>
									</tr>
									<?
							}
						}
					}
					?><tr>
						<td style="vertical-align: middle; " align="left" ><b>Course Type Total</b> </td>
						<td style="vertical-align: middle; "align="center"><b><?echo $TotIntake;?></b></td>
						<td style="vertical-align: middle; "align="center"><b><?echo $TotAdmitted;?></b></td>
						<td style="vertical-align: middle; "align="center"><b><?echo $TotVacant;?></b></td>
					</tr><?
				}
			}

		}
	}?>
</table><br>
</body> 
</html>
<?php 
$html = ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML($html);
$mpdf->Output(); 
exit;
?>