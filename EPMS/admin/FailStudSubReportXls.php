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
		$condition = ' and EfResult= "P" and ResProStat="1"';
	}else if ($ReportStat=='2') {
		$condition = ' and EfResult= "F" and ResProStat="1"';
	}else if ($ReportStat=='3') {
		$condition = ' and ResProStat="1" ';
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

	$SqlStudFMarks="select * from ExamForms where SnNo='$sel_session' and ExmId='$ExmId' $condition";
	$ResStudFMarks=fexecute($SqlStudFMarks);
	while($GetStudFMarks=farray_fetch($ResStudFMarks))
	{
		extract($GetStudFMarks);
		$ArrRgNo[]=$EfRgId;
		$ArrSeatNo[]=$EfRollNo;
		$ArrAprSub[]=$EfAprEsId;
		$ArrPassSub[]=$EfPasEsId;
		$ArrEmId[]=$EfEmId;
		$ArrBrId[]=$EfStrId;
		$ArrexmClgId[]=$EfCgId;

		unset($ArrOfFailSub);
		unset($ArrOfAprEsId);
		unset($ArrOfPasEsId);
	  	$ArrOfAprEsId=array_filter(explode("|",$EfAprEsId));
	  	$ArrOfPasEsId=array_filter(explode("|",$EfPasEsId));

		if ($EfResult=='P' and $ReportStat=='1') {
			foreach($ArrOfPasEsId as $SingleAprEsId)
			{
				$ArrOfFailSubForAllStud[]=$SingleAprEsId;
			}
			$PipeArrOfFailSub[]="|".implode("|",$ArrOfPasEsId)."|";
		}
		elseif($EfResult=='F' and $ReportStat=='2') 
		{
			foreach($ArrOfAprEsId as $SingleAprEsId)
			{
				if(!in_array($SingleAprEsId,$ArrOfPasEsId))
				{
					$ArrOfFailSub[]=$SingleAprEsId;
					if(!in_array($SingleAprEsId, $ArrOfFailSubForAllStud))
					{
						$ArrOfFailSubForAllStud[]=$SingleAprEsId;
					}
				}
			}
			$PipeArrOfFailSub[]="|".implode("|",$ArrOfFailSub)."|";
		}
		elseif ($ReportStat=='3') {
			foreach($ArrOfAprEsId as $SingleAprEsId)
			{
				$ArrOfFailSubForAllStud[]=$SingleAprEsId;
			}
			$PipeArrOfFailSub[]="|".implode("|",$ArrOfAprEsId)."|";
		}
	}

	foreach($ArrOfFailSubForAllStud as $SingleFailedSubAllStud)
	{
		$SqlExamSubPart="select EsId as EsPartId, EsName as EsPartName, EsThPr as EsPartThPr from ExamSub where EsParent='$SingleFailedSubAllStud' and EsType='E' and EntryStat='1'";
		$ResExamSubPart=fexecute($SqlExamSubPart);
		while($GetExamSubPart=farray_fetch($ResExamSubPart))
		{
			extract($GetExamSubPart);
			$SqlExamSubHead="select EsId as EsHeadId, EsName as EsHeadName, EsThPr as EsHeadThPr from ExamSub where EsParent='$EsPartId' and EsType='H' and EntryStat='1'";
			$ResExamSubHead=fexecute($SqlExamSubHead);
			while($GetExamSubHead=farray_fetch($ResExamSubHead))
			{
				extract($GetExamSubHead);
				$ChildEsId=GetChildEsId($EsHeadId);
				$ArrOfFEsId[]=$SingleFailedSubAllStud;
				$ArrOfFEsPartId[]=$EsPartId;
				$ArrOfFEsPartName[]=$EsPartName;
				$ArrOfFEsPartThPr[]=$EsPartThPr;
				$ArrOfFEsHeadId[]=$EsHeadId;
				$ArrOfFEsHeadName[]=$EsHeadName;
				$ArrOfFEsHeadThPr[]=$EsHeadThPr;
				$ArrOfFEsChildEsId[]=$ChildEsId;
			}
		}
	}
	?>
	<table class="table" border="1">
		<thead>
			<th>Sr No</th>
			<th>Academic Year</th>
			<th>Name Of Examination</th>
			<th>College</th>
			<th>Faculty</th>
			<th>Course</th>
			<th>Branch</th>
			<th>Exam</th>
			<th>Subject</th>
			<th>Head</th>
			<th>Candidate Name </th>
			<th>Gender </th>
			<th>Caste</th>
			<th>PRN No.</th>
			<th>Seat No.</th>
			<th>Obt. Marks </th>
			<th>Total Marks</th>
			<th>Pass Fail Status</th>
		</thead>
		<tbody>

	<?
	foreach ($ArrRgNo as $key1 => $DataRg) 
	{
		//echo "<br>".$DataRg."--->".$PipeArrOfFailSub[$key1];
		unset($FinalChildEsIdForQuery);
		$ArrOfFSubjects=array_filter(explode("|",$PipeArrOfFailSub[$key1]));
		foreach($ArrOfFSubjects as $SingleFFailSubjects)
		{
			foreach($ArrOfFEsChildEsId as $IndexChildEsId => $SingleChildEsId)
			{
				if($ArrOfFEsId[$IndexChildEsId]==$SingleFFailSubjects)
				{
					$FinalChildEsIdForQuery[]=$SingleChildEsId;
				}
			}
		}
		
		$SqlStuMarksMaster="select ObtMarks, PassMarks, MaxMarks, PassFailStat, Grace, SGrace, EsId, ChildEsId from CtStuMarksMaster where ExmId='$ExmId' and ChildEsId IN ( '" . implode($FinalChildEsIdForQuery, "', '") . "' ) and RgNo='$DataRg'";
		$ResStuMarksMaster=fexecute($SqlStuMarksMaster);
		while($GetStuMarksMaster=farray_fetch($ResStuMarksMaster))
		{
			extract($GetStuMarksMaster);
			if ($ReportStat=='1') {
				$condition2 = $PassFailStat==1;
			}
			if ($ReportStat=='2') {
				$condition2 = $PassFailStat==0;
			}
			if ($ReportStat=='3') {
				$condition2 = $PassFailStat==0 || $PassFailStat==1;
			}
			if($condition2)
			{
				//echo "<br>".$ChildEsId."--->".$PassFailStat;
				//echo "--->".$ArrOfFEsHeadThPr[array_search($ChildEsId,$ArrOfFEsChildEsId)];
				//$ClgName=get_val("select CgName from Colleges where CgId='$ArrexmClgId[$key1]'","CgName");
				$ClgName=$ArrClgMaster[$ArrexmClgId[$key1]];
				
				//$BrName=get_val("select branch_name from branch where CfBrId='$ArrBrId[$key1]'","branch_name");
				$BrName=$ArrBrMaster[$ArrBrId[$key1]];
				
				//$ExmName=get_val("select EmName from Exams where EmId='$ArrEmId[$key1]'","EmName");
				$ExmName=$ArrExamMaster[$ArrEmId[$key1]];
				
				$SubName=get_val("select EsName from ExamSub where EsId='$EsId' limit 1","EsName");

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
				$SubName=get_val("select EsName from ExamSub where EsId='$EsId' limit 1","EsName");
				$RollNo=get_val("select EfRollNo from ExamForms where EfRgId='$DataRg' limit 1","EfRollNo");
				

				$CoId=get_val("select CfCoId from branch where CfBrId='$ArrBrId[$key1]' limit 1","CfCoId");
				$CoName=get_val("select CoName from Courses where CfCoId='$CoId' limit 1","CoName");
				$CasteName=get_val("select CdDesc from codes where CdId='$Caste' and CdType='CS' limit 1","CdDesc");

				if($ObtMarks=="-11.11")
                {
                    $ObtMarks="AB";
                }

                if(SHOW_MARKS_MODE=='INTEGER' and $ObtMarks!='AB')
                {
                    $ObtMarks=intval($ObtMarks);
                }

                if ($ArrOfFEsHeadThPr[array_search($ChildEsId,$ArrOfFEsChildEsId)] == 'TH') {
                	$chlidSub = 'Theory';
                }
                else if ($ArrOfFEsHeadThPr[array_search($ChildEsId,$ArrOfFEsChildEsId)] == 'PR') {
                	$chlidSub = 'Practical';
                }
                else if ($ArrOfFEsHeadThPr[array_search($ChildEsId,$ArrOfFEsChildEsId)] == 'AS') {
                	$chlidSub = 'Assessment';
                }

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
					<td><?= $SubName; ?></td>
					<td><?= $chlidSub; ?></td>
					<td><?= $StudName; ?></td>
					<? if ($Gender=='F') {$GenderN = "Female";} else if ($Gender=='M'){$GenderN = "Male";}?>
					<td><?= $GenderN; ?></td>
					<td><?= $CasteName; ?></td>
					<td style="mso-number-format:'\@';"><?= $PROV_PRN_IDENTIFIER.$DataRg; ?></td>
					<td style="mso-number-format:'\@';"><?= $RollNo; ?></td>
					<td><?= $ObtMarks; ?></td>
					<td><?= $MaxMarks; ?></td>
					<? if ($PassFailStat=='0') {$stat = "Fail";} else{$stat = "Pass";}?>
					<td><?= $stat; ?></td>
				</tr>

			<?

			}
		}
	}
	?>
		</tbody>
		</table>
	<?
}
?>