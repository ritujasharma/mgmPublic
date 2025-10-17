<?php
ini_set ( 'max_execution_time', 1200000); 
$JqueryInclude='1'; 
$JqueryInclude='1'; 
require_once("../shared/shared_files.php");

extract($_POST);


header("Content-type: application/octet-stream");  
header("Content-Disposition: attachment; filename=FailStudSubReport.xls");  
header("Pragma: no-cache");  
header("Expires: 0"); 

if($ReportStat!='')
{
	
	if ($ReportStat=='1') {
		$condition = ' and EfResult= "P"';
	}else if ($ReportStat=='2') {
		$condition = ' and EfResult= "F"';
	}else if ($ReportStat=='3') {
		$condition = ' ';
	}
	
	$SqlFaculty="select CfFacId,FcDesc from Faculty where EntryStat='1'";
	$ResFaculty=fexecute($SqlFaculty);
	$ArrFacMaster=array();
	while($GetFaculty=farray_fetch($ResFaculty))
	{
		extract($GetFaculty);
		$ArrFacMaster[$CfFacId]=$FcDesc;
	}
	
	$SqlBranch="select CfBrId,branch_name from branch where EntryStat='1'";
	$ResBranch=fexecute($SqlBranch);
	$ArrBrMaster=array();
	while($GetBranch=farray_fetch($ResBranch))
	{
		extract($GetBranch);
		$ArrBrMaster[$CfBrId]=$branch_name;
	}
	
	$SqlExam="select EmId,EmName from Exams where EntryStat='1'";
	$ResExam=fexecute($SqlExam);
	$ArrExamMaster=array();
	while($GetExam=farray_fetch($ResExam))
	{
		extract($GetExam);
		$ArrExamMaster[$EmId]=$EmName;
	}
	
	$SqlClg="select CgId,CgName from Colleges where CgId in (select distinct EfCgId from ExamForms where ExmId='$ExmId' $condition) and  EntryStat='1'";
	$ResClg=fexecute($SqlClg);
	$ArrClgMaster=array();
	while($GetClg=farray_fetch($ResClg))
	{
		extract($GetClg);
		$ArrClgMaster[$CgId]=$CgName;
	}
	
	
	$AcdYearName=get_val("select SnYear from Sessions where SnNo='$sel_session'","SnYear");
	$ExaminationName=get_val("select ExmFullName from CtDefExam where ExmId='$ExmId'","ExmFullName");

	$SqlStudFMarks="select * from ExamForms where ExmId='$ExmId' $condition and ResProStat='1' order by EfStrId";
	$ResStudFMarks=fexecute($SqlStudFMarks);
	while($GetStudFMarks=farray_fetch($ResStudFMarks))
	{
		extract($GetStudFMarks);
		$ArrRgNo[]=$EfRgId;
		$ArrSeatNo[]=$EfRollNo;
		$ArrEmId[]=$EfEmId;
		$ArrBrId[]=$EfStrId;
		$ArrexmClgId[]=$EfCgId;
		$ArrGrade[]=$EfGrdPts;
		$ArrPercentage[]=$EfPC;
		$ArrMaxMarks[]=$EfMaxMark;
		$ArrObtMarks[]=$EfObtMarks;
		$ArrResultStat[]=$EfResult;
	}

	?>
	<table  class="table" border="1">
		<thead>
			<th>Sr No</th>
			<th>Academic Year</th>
			<th>Name Of Examination</th>
			<th>College</th>
			<th>Faculty</th>
			<th>Course</th>
			<th>Branch</th>
			<th>Exam</th>
			<th>Candidate Name </th>
			<th>Gender </th>
			<th>Caste</th>
			<th>PRN No.</th>
			<th>Seat No.</th>
			<th>Obt. Marks </th>
			<th>Total Marks</th>
			<th>Percentage </th>
			<th>Grade</th>
			<th>Pass Fail Status</th>
		</thead>
		<tbody>

			<?
			foreach ($ArrRgNo as $key1 => $DataRg) 
			{


				$ClgName=$ArrClgMaster[$ArrexmClgId[$key1]];
				
				$BrName=$ArrBrMaster[$ArrBrId[$key1]];
				
				$ExmName=$ArrExamMaster[$ArrEmId[$key1]];
				

				$Queryicrregnforms="select concat(Name,' ',Father,' ',CfLastName) as FullName, CfIsProv, CfFcId, Sex, Caste from icrregnforms where RgNo='$DataRg' limit 1";
				$ResQueryicrregnforms=fexecute($Queryicrregnforms);
				$DataQueryicrregnforms=farray_fetch($ResQueryicrregnforms);
				$StudName=$DataQueryicrregnforms['FullName'];
				$CfIsProv=$DataQueryicrregnforms['CfIsProv'];
				$CfFcId=$DataQueryicrregnforms['CfFcId'];
				$Gender=$DataQueryicrregnforms['Sex'];
				$Caste=$DataQueryicrregnforms['Caste'];
				$PROV_PRN_IDENTIFIER='';

				if(SHOW_PROV_PRN_IDENTIFIER=='True' and $CfIsProv=='Y')
				{
					$PROV_PRN_IDENTIFIER=PROV_PRN_IDENTIFIER;
				}
				
				$FacName=$ArrFacMaster[$CfFcId];
				$RollNo=get_val("select EfRollNo from ExamForms where EfRgId='$DataRg' limit 1","EfRollNo");
				

				$CoId=get_val("select CfCoId from branch where CfBrId='$ArrBrId[$key1]' limit 1","CfCoId");
				$CoName=get_val("select CoName from Courses where CfCoId='$CoId' limit 1","CoName");
				$CasteName=get_val("select CdDesc from codes where CdId='$Caste' and CdType='CS' limit 1","CdDesc");

				

				?>
				<tr>
					<td><?= ++$count; ?></td>
					<td><?= $AcdYearName; ?></td>
					<td><?= $ExaminationName; ?></td>
					<td><?= $ClgName; ?></td>
					<td><?= $FacName; ?></td>
					<td><?= $CoName ?></td>
					<td><?= $BrName; ?></td>
					<td><?= $ExmName; ?></td>
					<td><?= $StudName; ?></td>
					<? if ($Gender=='F') {$GenderN = "Female";} else if ($Gender=='M'){$GenderN = "Male";}?>
					<td><?= $GenderN; ?></td>
					<td><?= $CasteName; ?></td>
					<td><?= $PROV_PRN_IDENTIFIER.$DataRg; ?></td>
					<td><?= $RollNo; ?></td>
					<td><?= $ArrObtMarks[$key1]; ?></td>
					<td><?= $ArrMaxMarks[$key1]; ?></td>
					<td><?= $ArrPercentage[$key1]; ?></td>
					<td><?= $ArrGrade[$key1]; ?></td>
					<? if ($ArrResultStat[$key1]=='F') {$stat = "Fail";} else{$stat = "Pass";}?>
					<td><?= $stat; ?></td>
				</tr>

				<?
			}

		?>
	</tbody>
</table>
<?
}
?>