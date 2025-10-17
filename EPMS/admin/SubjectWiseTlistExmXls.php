<?php
ini_set ( 'max_execution_time', 1200000); 
$JqueryInclude='1'; 
$JqueryInclude='1'; 
require_once("../shared/shared_files.php");

$fact_login=$_SESSION['froleid'];
$scrut_login=$_SESSION['scroleid'];
$hod_login=$_SESSION['hroleid'];
$Tid=base64_decode($_REQUEST['a']);
$sel_level=base64_decode($_REQUEST['b']);
require_once("form_post.php");
extract($_POST);
//$CgId_arr=$_REQUEST['CgId_arr'];
$SqlExamSub="select * from ExamSub where EsId='$ExamSub1' and EntryStat='1'";
	$ResExm=fexecute($SqlExamSub);	
while ($Data=farray_fetch($ResExm)) 
{
	extract($Data);
	$EsName1=get_val("select EsName from ExamSub where EsPSubId='$EsPSubId' and EsType='S'","EsName");
	$sub_name=$EsName1."-".$EsName;
}
//$sub_name=get_val("select EsName from " . TABLE_ACADSUB ." where CfFacId='$sel_faculty' and CfCoId='$sel_course' and DeptLvl='$sel_level' and DeptId='$sel_dept' and Id='$sel_subject' limit 1","EsName");
$SqlExamSub="select EsName,EsId from ExamSub where EsId in (select ExmSubId from AcadExmSubAsgn where AcdSubId='$sel_subject' and EntryStat='E' and AcadSubStat='1') and EntryStat='1'";
$ResExamSub=fexecute($SqlExamSub);
while ($ExmData=farray_fetch($ResExamSub)) 
{
	$ArrOfEsName[]=$ExmData['EsName'];
}
$EsNameExamSub=get_val("select EsName from ExamSub where EsId='$ExamSub1' and EntryStat='1'","EsName");
$DePtName=get_val(" select DeptName from CtDeptMaster where DeptFac='$sel_faculty' and DeptUgPg='$sel_level' and DeptId='$sel_dept' limit 1","DeptName");
$ArrCtCourseLvl=['2','3','5'];
header("Content-type: application/octet-stream");  
header("Content-Disposition: attachment; filename=ExamSubjectWiseTeacherList.xls");  
header("Pragma: no-cache");  
header("Expires: 0"); 
echo "<h3>MAHARASHTRA UNIVERSITY OF HEALTH SCIENCES, NASHIK</h3>"; 
echo "<h4>SUBJECT-WISE (OF ALL COLLEGES) TEACHERS LIST</h4>";
echo "<h4>Subject Name: ".$sub_name. "</h4>";
echo "<table border='1' style=' border-collapse: collapse;'>";
echo "<tr>
		<th>Sr. No.</th>
		<th>College Code</th>
		<th>College Name</th>
		<th>Full Name (Surname First ) of The Teacher</th>
		<th>Department</th>
		<th>Academic Subject Name</th>
		<th>Exam Subject</th>
		<th>Current Post</th><th colspan='3'>Qualification (UG, PG & Super Spl)</th>
		<th colspan='2'>Total Teaching Approved Experience</th>
		<th>Type of Appointment</th><th>Approval Status</th>
		<th>Mobile</th><th>E-mail</th><th>Age</th><th>Debarred (Yes/No)</th><th>Remarks (if any)</th>
	</tr>
	<tr>
		<th></th><th></th><th></th><th></th><th></th><th></th><th></th><th></th><th>UG</th><th>PG</th><th>Superspeciality</th><th>UG</th><th>PG</th><th></th><th></th><th></th><th></th><th></th><th></th><th></th>
	</tr>";

foreach ($CgId_arr as $key => $value) 
{
 	$sql="select * From TeacherProfile where CfFacId='$sel_faculty' and IsRelieved='0' and TeacherId in(select TeacherId from TeacherAcad where AcadCourse='$sel_course' and AcadDeptLvl='$sel_level' and CurrAcadTeachSub='$sel_subject' ) and CgId='$value'";
    $sql_res=fexecute($sql);
	$Count=fnum_rows($sql_res);
	if($Count>0)
	{
		while ($data=farray_fetch($sql_res)) 
		{
			extract($data);
			$CrntDesig1=get_val("select DesigId from TeacherAcadDesig where TeacherId='$TeacherId' and LevelId='$sel_level' and CgId='$CgId' order by Id DESC limit 1","DesigId");
			$JoinDat=get_val("select DtOfJoin from TeacherAcadDesig where TeacherId='$TeacherId' and LevelId='$sel_level' and CgId='$CgId' order by Id DESC limit 1","DtOfJoin");
			if ($JoinDat!='0000-00-00' and $JoinDat!="") {
				
				$JoinD=date("d-m-Y", strtotime($JoinDat));
			}else{ $JoinD=""; }
			$AppointStat=get_val("select AppointStat from TeacherAcad where TeacherId='$TeacherId' limit 1","AppointStat"); 
			$AptName=get_val("select AptName from CtAppointMaster where AptId='$AppointStat' limit 1","AptName");
			//$TotExp=get_val("select TotExp from TeacherAcad where TeacherId='$TeacherId'  limit 1","TotExp");
			$QualPasYr=get_val("select QualPasYr from TeacherQual where TeacherId='$TeacherId'  limit 1","QualPasYr");
			$Qual=get_val("select Qual from TeacherQual where TeacherId='$TeacherId'  limit 1","Qual");
			$Qualfica=get_val("select CoName from Courses where CoCode='$Qual' limit 1","CoName");
			if ($sel_level=='2') {
				$approv="UgApprov";
			}elseif ($sel_level=='3') {
				$approv="PgApprov";
				$CntCouRecog=get_val("select CntCouRecog from TeacherAcad where TeacherId='$TeacherId' limit 1","CntCouRecog");
				$PgGuide=get_val("select PgGuide from TeacherAcad where TeacherId='$TeacherId' limit 1","PgGuide");
			}
			$PgApprov=get_val("select $approv from TeacherAcad where TeacherId='$TeacherId' limit 1",$approv);
			if ($PgApprov==1 or $PgApprov==3 or $PgApprov==4 or $CntCouRecog==1 or $PgGuide==1) {
				$PgApprov="Yes";
				$CntCouRecog="Yes";
				$PgGuide="Yes";
			}else{
				$PgApprov="No";
				$CntCouRecog="No";
				$PgGuide="No";
			}
			$sql_pre="select * from TeacherExp where TeacherId='$TeacherId'";
			unset($Arr_ExpLvl);unset($Arr_ExpDesig);unset($Arr_ExpIsAppr);
			$res_pre=fexecute($sql_pre);
			while ($data_pre=farray_fetch($res_pre)) 
			{
				$TeacherId=$data_pre['TeacherId'];
				$muhs_apr=$data_pre['ExpIsAppr'];
				if ($muhs_apr=='1' or $muhs_apr=='3' or $muhs_apr=='4') 
				{
					$Arr_ExpLvl[]=$data_pre['ExpLvl'];
					$Arr_ExpDesig[]=$data_pre['ExpDesig'];
					$Arr_ExpIsAppr[]=$data_pre['ExpIsAppr'];
				}
			}
			//Create a DateTime object using the user's date of birth.
			$age="";
			if ($Dob!='0000-00-00' and $Dob!="") 
			{
				$dob = new DateTime($Dob);    
				//We need to compare the user's date of birth with today's date.
				$now = new DateTime();
				 
				//Calculate the time difference between the two dates.
				$difference = $now->diff($dob);
			 
				//Get the difference in years, as we are looking for the user's age.
				$age = $difference->y;
			}
			
			$College_Sql="select CgName, CgCode  from Colleges where CgId='$value' ";
			$ResCollege=fexecute($College_Sql);
			$CollData=farray_fetch($ResCollege);
			$College_name=$CollData['CgName'];
			$College_Code=$CollData['CgCode'];
			echo "<tr><td>".++$count."</td><td>".$College_Code."</td><td>".$College_name."</td><td>".$FullName." ".$MiddleName." ".$LastName."</td><td>".$DePtName."</td>";?>
			<td ><? echo $sub_name; ?></td>
			<td><? /*$CountEs=0;
			foreach ($ArrOfEsName as $key => $value) 
			{
				echo ++$CountEs.")"." ".$value."<br>";			
			}*/ echo $EsNameExamSub; ?></td>
			<td><? echo $CrntDesigname=get_val("select DesName from CtDesigMaster where DesId='$CrntDesig1' limit 1","DesName");?>   
			</td>

			<? 
				foreach($ArrCtCourseLvl as $CourseLvl)
				{
					$Id=''; $Qual=''; $QualPasYr='';
					$Sql="select Id, Qual, QualPasYr from TeacherQual where QualType='$CourseLvl' and TeacherId='$TeacherId' limit 1";
					$Res=fexecute($Sql);
					$Data=farray_fetch($Res);
					extract($Data);
					if($Id!='')
					{
						$CoName=get_val("select CoName from Courses where CoCode='$Qual' limit 1","CoName");
						$Qualification=$CoName." (".$QualPasYr.")";
					}
					else
					{
					   $Qualification='NA'; 
					}
					?> <td><? echo $Qualification; ?></td> <?
				}
			?>

			<td>
			<? 
				
				unset($Arr_ExpLvlUg);
				unset($ArrExpDesigUg);
				unset($ArrApprovedIdUg);
				unset($ArrCrntDesigUg);
				unset($ArrJoinDateUg);
				$ArrApprovedIdUg=['1','3','4'];
				$Sql_Exp="select distinct(ExpDesig) from TeacherExp where TeacherId='$TeacherId' and ExpLvl='2' and ExpIsAppr in ( '" . implode($ArrApprovedIdUg, "', '") . "' )";
				$Res_Exp=fexecute($Sql_Exp);
				while ($Exp=farray_fetch($Res_Exp)) 
				{
					extract($Exp);
					$ArrExpDesigUg[]=$ExpDesig; 
				}
				$CrntDesig=get_val("select DesigId from TeacherAcadDesig where TeacherId='$TeacherId' and LevelId='2' and CgId='$CgId' order by Id DESC limit 1","DesigId");
				$JoinDate=get_val("select DtOfJoin from TeacherAcadDesig where TeacherId='$TeacherId' and LevelId='2' and CgId='$CgId' order by Id DESC limit 1","DtOfJoin");
				$Arr_ExpLvlUg=['2'];
				$ArrCrntDesigUg[]=$CrntDesig;
				$ArrJoinDateUg[]=$JoinDate;
				$total_exp_ug=CalculateExperience($TeacherId,$Arr_ExpLvlUg,$ArrExpDesigUg,$ArrApprovedIdUg,$ArrCrntDesigUg,$ArrJoinDateUg);
				echo $total_exp_ug; 
			?>
			</td>
			<td>
			<? 
				unset($Arr_ExpLvlPg);
				unset($ArrExpDesigPg);
				unset($ArrApprovedIdPg);
				unset($ArrCrntDesigPg);
				unset($ArrJoinDatePg);
				$ArrApprovedIdPg=['1','3','4'];
				$Sql_Exp="select distinct(ExpDesig) from TeacherExp where TeacherId='$TeacherId' and ExpLvl='3' and ExpIsAppr in ( '" . implode($ArrApprovedIdPg, "', '") . "' )";
				$Res_Exp=fexecute($Sql_Exp);
				while ($Exp=farray_fetch($Res_Exp)) 
				{
					extract($Exp);
					$ArrExpDesigPg[]=$ExpDesig; 
				}

				$CrntDesig=get_val("select DesigId from TeacherAcadDesig where TeacherId='$TeacherId' and LevelId='3' and CgId='$CgId' order by Id DESC limit 1","DesigId");
				$JoinDate=get_val("select DtOfJoin from TeacherAcadDesig where TeacherId='$TeacherId' and LevelId='3' and CgId='$CgId' order by Id DESC limit 1","DtOfJoin");
				$Arr_ExpLvlPg=['3'];
				$ArrCrntDesigPg[]=$CrntDesig;
				$ArrJoinDatePg[]=$JoinDate;
				$total_exp_pg=CalculateExperience($TeacherId,$Arr_ExpLvlPg,$ArrExpDesigPg,$ArrApprovedIdPg,$ArrCrntDesigPg,$ArrJoinDatePg);
				echo $total_exp_pg; 
			?>
			</td>
			<td><? echo $AptName; ?></td>
			<td><? echo $PgApprov; ?></td>
			<td style="text-align:center"><?php echo $Mobile;?></td>
			<td ><?php echo $EmailId;?></td>
			<td align="center"><? echo $age; ?></td>
			<td><? $DebarResn=get_val("select DebarResn from TeacherAcad where TeacherId='$TeacherId' limit 1","DebarResn");
				if ($DebarResn=='1') {
					$Dbresname="Yes";
				}elseif ($DebarResn=='0') {
					$Dbresname="No";
				}else {
					$Dbresname="NA";
				}
				echo $Dbresname;
			 ?></td>
			<td></td>
		</tr><?  
		}
	}
}	echo "</table>";
?>
