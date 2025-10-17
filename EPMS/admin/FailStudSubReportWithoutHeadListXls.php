<?php
ini_set ( 'max_execution_time', 1200000); 
$JqueryInclude='1'; 
$JqueryInclude='1'; 
require_once("../shared/shared_files.php");
extract($_POST);
$mode = $_GET['mode']; // all - single ( to show all or single college data in excel )
header("Content-type: application/octet-stream");  
header("Content-Disposition: attachment; filename=FailStudSubListReport.xls");  
header("Pragma: no-cache");  
header("Expires: 0"); 

if (PARAM_CONFIG_MODE == 'BATU') { $SeatNoCation = 'Unique No.'; }
else{ $SeatNoCation = 'Seat No.'; }

$SessionName=get_val("select SnYear from Sessions where SnNo='$sel_session' limit 1","SnYear");
$ExamiationName=get_val("select ExmFullName from CtDefExam where ExmId='$ExmId' limit 1","ExmFullName");
$FacultyName = GetMasterName('Faculty',$sel_faculty);
$CourseName = GetMasterName('Courses',$sel_course);
$ClgName = GetMasterName('Colleges',$sel_college);
$BranchName = GetMasterName('branch',$sel_branch);
$ExamName = GetMasterName('Exams',$EmId);

if ($mode != 'all') { $clgCondi = " and EfCgId='$sel_college'"; }
else{ $clgCondi = ''; }

if($ExmId!='')
{
	$SqlStudFMarks="select * from ExamForms where ExmId='$ExmId' and EfStrId='$sel_branch' and EfEmId='$EmId' and SnNo='$sel_session' and EfResult='F' $clgCondi order by EfCgId, EfRgId";
	$ResStudFMarks=fexecute($SqlStudFMarks);
	while($GetStudFMarks=farray_fetch($ResStudFMarks))
	{
		extract($GetStudFMarks);
		$ArrRgNo[]=$EfRgId;
		$ArrSeatNo[]=$EfRollNo;
		$ArrAprSub[]=$EfAprEsId;
		$ArrPassSub[]=$EfPasEsId;
		$ArrClg[$EfCgId][]= $EfRgId;
		$ArrClgCode[$EfCgId] = $EfCgCode;

		unset($ArrOfFailSub);
		unset($ArrOfAprEsId);
		unset($ArrOfPasEsId);
		$ArrOfAprEsId=array_filter(explode("|",$EfAprEsId)); 
		$ArrOfPasEsId=array_filter(explode("|",$EfPasEsId));

		foreach($ArrOfAprEsId as $SingleAprEsId)
		{
			if(!in_array($SingleAprEsId,$ArrOfPasEsId))
			{
				$GetSubName=get_val("SELECT EsName FROM `ExamSub` where EsId='$SingleAprEsId' and EntryStat='1' limit 1","EsName");
				$ArrOfFailSub[]=$GetSubName;
			}
		}
		
		$PipeArrOfFailSub[$EfRgId]="|".implode("|",$ArrOfFailSub)."|";
	}
	?>
	<!DOCTYPE html>
	<html>
	<head>
		<style type="text/css">
			.set-middle
			{
				vertical-align:middle;
			}
			.text-center
			{
				text-align: center !important;
			}
		</style>
	</head>
	<body>
	<table class="table" border="1" width="100%">
		<tr>
			<th>Academic Year: </th>
			<td class="set-middle"><?php echo $SessionName; ?></td>
			<th>Name of Examination: </th>
			<td class="set-middle"><?php echo $ExamiationName; ?></td>
		</tr>
		<tr>
			<th>Faculty: </th>
			<td class="set-middle"><?php echo $FacultyName; ?></td>
			<th>Course: </th>
			<td class="set-middle"><?php echo $CourseName; ?></td>
		</tr>
		<tr>
			<th>Branch - Pattern: </th>
			<td class="set-middle"><?php echo $BranchName; ?></td>
			<th>Exam: </th>
			<td class="set-middle"><?php echo $ExamName; ?></td>
		</tr>
	</table>
	<br><br>
	<table class="table" border="1" width="100%">
		<thead>
			<th>Sr No</th>
			<th>Candidate Name </th>
			<th>PRN No.</th>
			<th><?php echo $SeatNoCation; ?></th>
			<th>Fail Subject List </th>
		</thead>
		<tbody>
			<?
			foreach ($ArrClg as $CgId => $StuRgArr) 
			{
				$count = 0;
				$CgCode = $ArrClgCode[$CgId];
				?>
				<tr style="border: none !important;"><td style="border: none !important;"></td></tr>
				<tr><td colspan="5"><b>College:- &nbsp;&nbsp;</b><?php echo $CgCode." - ".GetMasterName('Colleges',$CgId); ?></td></tr>
				<tr style="border: none !important;"><td style="border: none !important;"></td></tr>
				<?php
				foreach ($StuRgArr as $key1 => $DataRg) 
				{
					$Queryicrregnforms="select concat(Name,' ',Father,' ',CfLastName) as FullName, FullName as FullNameSsuhs, CfIsProv from icrregnforms where RgNo='$DataRg' limit 1";
					$ResQueryicrregnforms=fexecute($Queryicrregnforms);
					$DataQueryicrregnforms=farray_fetch($ResQueryicrregnforms);
					$StudName=$DataQueryicrregnforms['FullName'];
					$CfIsProv=$DataQueryicrregnforms['CfIsProv'];
					$PROV_PRN_IDENTIFIER='';
					if(PARAM_CONFIG_MODE=='SSUHS'){
						$StudName=$DataQueryicrregnforms['FullNameSsuhs'];
					}
					if(SHOW_PROV_PRN_IDENTIFIER=='True' and $CfIsProv=='Y')
					{
						$PROV_PRN_IDENTIFIER=PROV_PRN_IDENTIFIER;
					}
					//$PipeArrOfFailSub[]="|".implode("|",$ArrOfFailSub)."|";
					$ArrOfFSubjects=array_filter(explode("|",$PipeArrOfFailSub[$DataRg]));
					?>
					<tr>
						<td class="set-middle" align="center"><?= ++$count; ?></td>
						<td class="set-middle"><?= $StudName; ?></td>
						<td class="set-middle" align="center" style="mso-number-format:'@';"><?= $PROV_PRN_IDENTIFIER.$DataRg; ?></td>
						<td class="set-middle" align="center"><?= $ArrSeatNo[$key1]; ?></td>
						<td class="set-middle"><?php 
							foreach ($ArrOfFSubjects as $key => $value) {
								echo $value."<br>";
							}
							?>
						</td>
					</tr>
					<?
				}
			}
			?>
		</tbody>
	</table>
	<?
}
?>
</body>
</html>