<?php
ob_start();
$user = base64_decode($_REQUEST['U']);
$pwd = base64_decode($_REQUEST['P']);
// $FT = base64_decode($_REQUEST['FT']);
if ($user == 'admin' && $pwd == 'admin@123') {
	$loginSession='admin';
}else{
	$loginSession='';
}

if ($pwd == 'exl') {
	header("Content-type: application/octet-stream");  
	header("Content-Disposition: attachment; filename=PassFailExl.xls");  
	header("Pragma: no-cache");  
	header("Expires: 0"); 
}else{
	?>
	<style type="text/css">
		table thead tr {
			background-color:#d8d6d4;
		}
		table thead th {
			font-size:12px;
			padding:3px !important;
			padding-left:05px !important;
		}
		table tbody td {
			font-size:12px;
			padding:2px !important;
			padding-left:05px !important;
		}
	</style>
	<?
}
?>
<html>
<head>
</head>
<body>
	<? 
	if ($loginSession =='') { 
		require_once("../shared/funclib/func_chklogs.php");
	}
	require_once("../shared/config.php");
	require_once("../shared/funclib/func_fetch.php");
	require_once("../shared/CustomFunctions.php");
	$ArrOfPostVariables=$_POST;
	SqlInjectionChk($ArrOfPostVariables,$ArrOfPostAlerts,'2');
	?>
	<?
	if ($loginSession!='') {
		$SqlClg="call m_clgData('CgId,CgName,CgCode','EntryStat=1')";//SELECT CgId,CgName,CgCode FROM Colleges where EntryStat=1 // call m_clgData('CgId,CgName,CgCode','EntryStat=1')
		$ResClg=fexecute($SqlClg);
		$ArrClgMaster=array();
		$ArrClgCodeMaster=array();
		while($GetClg=farray_fetch($ResClg))
		{
			extract($GetClg);
			$ArrClgMaster[$CgId]=$CgName;
			$ArrClgCodeMaster[$CgId]=$CgCode;
		}
		mysqli_free_result($ResClg);
		mysqli_next_result($conn); 

		$SqlFaculty="select CfFacId,FcDesc from Faculty where EntryStat='1'";
		$ResFaculty=fexecute($SqlFaculty);
		$ArrFacMaster=array();
		while($GetFaculty=farray_fetch($ResFaculty))
		{
			extract($GetFaculty);
			$ArrFacMaster[$CfFacId]=$FcDesc;
		}

		$SqlBranch="select CfBrId,branch_name,CfCoId from branch where EntryStat='1'";
		$ResBranch=fexecute($SqlBranch);
		$ArrBrMaster=array();
		while($GetBranch=farray_fetch($ResBranch))
		{
			extract($GetBranch);
			$ArrBrMaster[$CfBrId]=$branch_name;
			$ArrBrCoIdMaster[$CfBrId]=$CfCoId;
		}

		$SqlCourse="select CoName,CfCoId from Courses where EntryStat='1'";
		$ResCourse=fexecute($SqlCourse);
		$ArrCoMaster=array();
		while($GetCourse=farray_fetch($ResCourse))
		{
			extract($GetCourse);
			$ArrCoMaster[$CfCoId]=$CoName;
		}

		$SqlExam="select EmId,EmName from Exams where EntryStat='1'";
		$ResExam=fexecute($SqlExam);
		$ArrExamMaster=array();
		while($GetExam=farray_fetch($ResExam))
		{
			extract($GetExam);
			$ArrExamMaster[$EmId]=$EmName;
		}

		$SqlExamSub="call m_examsubData('EsId,EsName,EsCode','EntryStat=1')";//select EsId,EsName,EsCode from ExamSub where EntryStat='1' // call m_examsubData('EsId,EsName,EsCode','EntryStat=1')
		$ResExamSub=fexecute($SqlExamSub);
		$ArrExamSubMaster=array();
		$ArrExamSubCodeMaster=array();
		while($GetExamSub=farray_fetch($ResExamSub))
		{
			extract($GetExamSub);
			$ArrExamSubMaster[$EsId]=$EsName;
			$ArrExamSubCodeMaster[$EsId]=$EsCode;
		}
		mysqli_free_result($ResExamSub);
		mysqli_next_result($conn); 

		$SqlSn="select SnNo,SnYear from Sessions";
		$ResSn=fexecute($SqlSn);
		$ArrSnMaster=array();
		while($GetSn=farray_fetch($ResSn))
		{
			extract($GetSn);
			$ArrSnMaster[$SnNo]=$SnYear;
		}

		$SqlExm="select ExmId,ExmFullName from CtDefExam";
		$ResExm=fexecute($SqlExm);
		$ArrExmMaster=array();
		while($GetExm=farray_fetch($ResExm))
		{
			extract($GetExm);
			$ArrExmMaster[$ExmId]=$ExmFullName;
		}

		$SqlCaste="select CdId,CdDesc from codes where CdType='CS'";
		$ResCaste=fexecute($SqlCaste);
		$ArrCasteMaster=array();
		while($GetCaste=farray_fetch($ResCaste))
		{
			extract($GetCaste);
			$ArrCasteMaster[$CdId]=$CdDesc;
		}

		$result="SELECT count(EfRgId) as total from ExamForms where ResProStat=1";
		$data=fexecute($result);
		$aa=farray_fetch($data);
		echo "Totak Count:" . $aa['total']."<br>";
		echo "limit count: 4000";

		
		$SqlStudFMarks="CALL `m_examformData`('EfRgId,EfRollNo,EfAprEsId,EfPasEsId,EfEmId,EfStrId,EfCgId','ResProStat=1 limit 4000')";
		//$SqlStudFMarks="select EfRgId,EfRollNo,EfAprEsId,EfPasEsId,EfEmId,EfStrId,EfCgId from ExamForms where ResProStat=1" // CALL `m_examformData`('EfRgId,EfRollNo,EfAprEsId,EfPasEsId,EfEmId,EfStrId,EfCgId','ResProStat=1');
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

			foreach($ArrOfAprEsId as $SingleAprEsId)
			{
				$ArrOfFailSubForAllStud[]=$SingleAprEsId;
			}
			$PipeArrOfFailSub[]="|".implode("|",$ArrOfAprEsId)."|";
		}
		mysqli_free_result($ResStudFMarks);
		mysqli_next_result($conn); 

		foreach($ArrOfFailSubForAllStud as $SingleFailedSubAllStud)
		{
			// $SqlExamSubPart="select EsId as EsPartId from ExamSub where EsParent='$SingleFailedSubAllStud' and EsType='E' and EntryStat='1'";
			// //select EsId as EsPartId, EsName as EsPartName, EsThPr as EsPartThPr from ExamSub where EsParent='$SingleFailedSubAllStud' and EsType='E' and EntryStat='1'//call FetchPartSub($SingleFailedSubAllStud)
			// $ResExamSubPart=fexecute($SqlExamSubPart);
			// while($GetExamSubPart=farray_fetch($ResExamSubPart))
			// {
			// 	extract($GetExamSubPart);
				$SqlExamSubHead="select EsId as EsHeadId, EsThPr as EsHeadThPr from ExamSub where EsParent in (select EsId from ExamSub where EsParent='$SingleFailedSubAllStud' and EsType='E' and EntryStat='1') and EsType='H' and EntryStat='1'";

				//select EsId as EsHeadId, EsName as EsHeadName, EsThPr as EsHeadThPr from ExamSub where EsParent='$EsPartId' and EsType='H' and EntryStat='1'//call FetchHeadSub($EsPartId)
				$ResExamSubHead=fexecute($SqlExamSubHead);
				while($GetExamSubHead=farray_fetch($ResExamSubHead))
				{
					extract($GetExamSubHead);
					$ChildEsId=GetChildEsId($EsHeadId,'|');
					$ArrOfFEsId[]=$SingleFailedSubAllStud;
					// $ArrOfFEsPartId[]=$EsPartId;
					// $ArrOfFEsPartName[]=$EsPartName;
					// $ArrOfFEsPartThPr[]=$EsPartThPr;
					// $ArrOfFEsHeadId[]=$EsHeadId;
					// $ArrOfFEsHeadName[]=$EsHeadName;
					$ArrOfFEsHeadThPr[]=$EsHeadThPr;
					$ArrOfFEsChildEsId[]=$ChildEsId;
				}
			// } 
		}
		?>
		<table class="table">
			<thead>
				<th>Sr No</th>
				<th>Academic Year</th>
				<th>Name Of Examination</th>
				<th>College Id</th>
				<th>College Code</th>
				<th>College</th>
				<th>Faculty Id</th>
				<th>Faculty</th>
				<th>Course Id</th>
				<th>Course</th>
				<th>Branch Id</th>
				<th>Branch</th>
				<th>Exam</th>
				<th>Subject Id</th>
				<th>Subject Code</th>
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

					$SqlStuMarksMaster="select ObtMarks, PassMarks, MaxMarks, PassFailStat, Grace, SGrace, EsId, ExmId, ChildEsId, SnNo from CtStuMarksMaster where ChildEsId IN ( '" . implode($FinalChildEsIdForQuery, "', '") . "' ) and RgNo='$DataRg'";
					$ResStuMarksMaster=fexecute($SqlStuMarksMaster);
					while($GetStuMarksMaster=farray_fetch($ResStuMarksMaster))
					{
						extract($GetStuMarksMaster);
						if($PassFailStat==0 || $PassFailStat==1)
						{
							$AcdYearName=$ArrSnMaster[$SnNo];

							$BrName=$ArrBrMaster[$ArrBrId[$key1]];

							$ExmName=$ArrExamMaster[$ArrEmId[$key1]];
							$ClgName=$ArrClgMaster[$ArrexmClgId[$key1]];
							$ClgCode=$ArrClgCodeMaster[$ArrexmClgId[$key1]];

							$Queryicrregnforms="select concat(Name,' ',Father,' ',CfLastName) as FullName, CfIsProv, CfFcId, Sex, Caste from icrregnforms where RgNo='$DataRg' limit 1";//select concat(Name,' ',Father,' ',CfLastName) as FullName, CfIsProv, CfFcId, Sex, Caste from icrregnforms where RgNo='$DataRg' limit 1//call StudData($DataRg)

							$ResQueryicrregnforms=fexecute($Queryicrregnforms);
							$DataQueryicrregnforms=farray_fetch($ResQueryicrregnforms);
							// mysqli_free_result($ResQueryicrregnforms);
							// mysqli_next_result($conn);

							$StudName=$DataQueryicrregnforms['FullName'];
							$CfIsProv=$DataQueryicrregnforms['CfIsProv'];
							$CfFcId=$DataQueryicrregnforms['CfFcId'];
							$Gender=$DataQueryicrregnforms['Sex'];
							$Caste=$DataQueryicrregnforms['Caste'];
							// $PROV_PRN_IDENTIFIER='';

							// if(SHOW_PROV_PRN_IDENTIFIER=='True' and $CfIsProv=='Y')
							// {
							// 	$PROV_PRN_IDENTIFIER=PROV_PRN_IDENTIFIER;
							// }

							$ExaminationName=$ArrExmMaster[$ExmId];

							$FacName=$ArrFacMaster[$CfFcId];

							$SubName=$ArrExamSubMaster[$EsId];

							$SubCode=$ArrExamSubCodeMaster[$EsId];

							$RollNo=$ArrSeatNo[$key1];

							$CoId = $ArrBrCoIdMaster[$ArrBrId[$key1]];
							$CoName = $ArrCoMaster[$CoId];

							$CasteName= $ArrCasteMaster[$Caste];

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
								<td><?= $ArrexmClgId[$key1]; ?></td>
								<td><?= $ClgCode; ?></td>
								<td><?= $ClgName; ?></td>
								<td><?= $CfFcId; ?></td>
								<td><?= $FacName; ?></td>
								<td><?= $CoId; ?></td>
								<td><?= $CoName; ?></td>
								<td><?= $ArrBrId[$key1]; ?></td>
								<td><?= $BrName; ?></td>
								<td><?= $ExmName; ?></td>
								<td><?= $EsId; ?></td>
								<td><?= $SubCode; ?></td>
								<td><?= $SubName; ?></td>
								<td><?= $chlidSub; ?></td>
								<td><?= $StudName; ?></td>
								<? if ($Gender=='F') {$GenderN = "Female";} else if ($Gender=='M'){$GenderN = "Male";}?>
								<td><?= $GenderN; ?></td>
								<td><?= $CasteName; ?></td>
								<td><?= $DataRg; ?></td>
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
</body>
</html>