<?
if($ExmId!='')
{
	
	$AcdYearName=get_val("select SnYear from Sessions where SnNo='$sel_session'","SnYear");
	$ExaminationName=get_val("select ExmFullName from CtDefExam where ExmId='$ExmId'","ExmFullName");
	
	$SqlClg="select * from Colleges where EntryStat='1'";
	$ResClg=fexecute($SqlClg);
	while($GetClg=farray_fetch($ResClg))
	{
		extract($GetClg);
		$ArrClgId[]=$CgId;
		$ArrClgName[]=$CgName;
	}
	
	$SqlExam="select * from Exams where EntryStat='1'";
	$ResExam=fexecute($SqlExam);
	while($GetExam=farray_fetch($ResExam))
	{
		extract($GetExam);
		$ArrExamId[]=$EmId;
		$ArrExamName[]=$EmName;
		$SqlBranch="select * from branch where CfBrId='$CfBrId'";
		$ResBranch=fexecute($SqlBranch);
		while($GetBranch=farray_fetch($ResBranch))
		{
			extract($GetBranch);
			$ArrBranchId[]=$CfBrId;
			$ArrBranchName[]=$branch_name;
			$SqlCourse="select * from Courses where CfCoId='$CfCoId'";
			$ResCourse=fexecute($SqlCourse);
			while($GetCourse=farray_fetch($ResCourse))
			{
				extract($GetCourse);
				$ArrCoId[]=$CfCoId;
				$ArrCourseName[]=$CoName;
				$SqlFaculty="select * from Faculty where CfFacId='$CfFcId'";
				$ResFaculty=fexecute($SqlFaculty);
				while($GetFaculty=farray_fetch($ResFaculty))
				{
					extract($GetFaculty);
					$ArrFcId[]=$CfFacId;
					$ArrFcName[]=$FcDesc;
				}
			}
		}
	}
	
	
	
	if ($ReportStat=='1') {
		$condition = "select * from ExamForms where ExmId='$ExmId' and EfResult= 'P' ";
	}else if ($ReportStat=='2') {
		$condition = "select * from ExamForms where ExmId='$ExmId' and EfResult= 'F' ";
	}else if ($ReportStat=='3') {
		$condition = "select * from ExamForms where ExmId='$ExmId' ";
	}

	$SqlStudFMarks=$condition;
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

		if ($EfResult=='P') {
			foreach($ArrOfPasEsId as $SingleAprEsId)
			{
				$ArrOfFailSubForAllStud[]=$SingleAprEsId;
			}
			$PipeArrOfFailSub[]="|".implode("|",$ArrOfPasEsId)."|";
		}
		if ($EfResult=='F') {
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
	<table class="table">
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
		
		foreach($ArrClgId as $key2 => $Dataclg){
			if($ArrexmClgId[$key1] == $Dataclg){
				$ClgName=$ArrClgName[$key2];
			}
		}
		
		foreach($ArrExamId as $key4 => $DataExam){
			if($ArrEmId[$key1] == $DataExam){
				$ExmName=$ArrExamName[$key4];
				$BrName=$ArrBranchName[$key4];
				$FacName=$ArrFcName$key4];
				$CoName=$ArrCourseName[$key4];
			}
		}
		//$CoId=get_val("select CfCoId from branch where CfBrId='$ArrBrId[$key1]'","CfCoId");
		//$CoName=get_val("select CoName from Courses where CfCoId='$CoId'","CoName");
		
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
				
				//$ClgName=get_val("select CgName from colleges where CgId='$ArrexmClgId[$key1]'","CgName");
				
				//$BrName=get_val("select branch_name from branch where CfBrId='$ArrBrId[$key1]'","branch_name");
				//$ExmName=get_val("select EmName from Exams where EmId='$ArrEmId[$key1]'","EmName");
				$SubName=get_val("select EsName from ExamSub where EsId='$EsId'","EsName");

				$Queryicrregnforms="select concat(Name,' ',Father,' ',CfLastName) as FullName, CfIsProv, CfFcId, Sex from icrregnforms where RgNo='$DataRg' limit 1";
	            $ResQueryicrregnforms=fexecute($Queryicrregnforms);
	            $DataQueryicrregnforms=farray_fetch($ResQueryicrregnforms);
	            $StudName=$DataQueryicrregnforms['FullName'];
	            $CfIsProv=$DataQueryicrregnforms['CfIsProv'];
	            $CfFcId=$DataQueryicrregnforms['CfFcId'];
	            $Gender=$DataQueryicrregnforms['Sex'];
	            $PROV_PRN_IDENTIFIER='';
	            
	            if(SHOW_PROV_PRN_IDENTIFIER=='True' and $CfIsProv=='Y')
	            {
	                $PROV_PRN_IDENTIFIER=PROV_PRN_IDENTIFIER;
	            }
				//$FacName=get_val("select FcDesc from Faculty where CfFacId='$CfFcId'","FcDesc");
				$RollNo=get_val("select EfRollNo from ExamForms where EfRgId='$DataRg'","EfRollNo");
				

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
					<td><?= $Gender; ?></td>
					<td><?= $PROV_PRN_IDENTIFIER.$DataRg; ?></td>
					<td><?= $RollNo; ?></td>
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