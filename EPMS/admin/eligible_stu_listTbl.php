<? 
if($_SESSION['CgId']!='')
{
    $sel_college=$_SESSION['CgId'];
    $CgName=$_SESSION['CgName'];
}
$Para=base64_decode($_REQUEST['F']);
$Arrsel_college=array_filter(explode("|",$sel_college));
$m_sel_course=array_filter(explode('|', $sel_course));
$i=1;$m_count=0;

	$ArrBranchName=array();
	$ArrExamName=array();
	$ArrCourseName=array();
	$PaidStudDetails=array();
	$ArrCourseWiseEmId=array();
	$SqlCourse="SELECT `CoName`,`CfCoId` FROM `Courses` WHERE `CfCoId` in ('" . implode($m_sel_course, "', '") . "') and CoStat='1'";
	$ResSqlCourse=fexecute($SqlCourse);
	while($CourseData=farray_fetch($ResSqlCourse))
	{
		extract($CourseData);
		$ArrCourseName[$CfCoId]=$CoName;
		$Sqlbranch="SELECT branch_code,branch_name,CfBrId FROM `branch` where CfCoId='$CfCoId' and IsActive='1'";
		$Resbranch=fexecute($Sqlbranch);
		while($BranchData=farray_fetch($Resbranch))
		{
			extract($BranchData);
			$ArrBranchName[$branch_code]=$branch_name;
		}
		unset($ArrEmId);
		$SqlExams="SELECT EmId,EmName FROM `Exams` where CfCoId='$CfCoId' and EntryStat='1'";
		$ResSqlExams=fexecute($SqlExams);
		while($ExamData=farray_fetch($ResSqlExams))
		{
			extract($ExamData);
			$ArrExamName[$EmId]=$EmName;
			$ArrEmId[]=$EmId;
		}
		$ArrCourseWiseEmId[$CfCoId]=$ArrEmId;
	}
	if(PARAM_CONFIG_MODE!='MUHS')
	{
		$SqlPaymentResponse = "SELECT PaymentAmnt,StuId,EmId from PaymentResponse  JOIN StuAdmPaymentDetails  ON StuId=StuAdmPayStuId and PaymentId=StuAdmPayResId and EmId=StuAdmPayEmId  where Module='AF' and StuAdmPayModule='AF' and PaymentStat='1' and StuAdmPaidStat='1' and StuAdmPayStat='1' and StuAdmPaySnNo='$sel_session' and SnNo='$sel_session' and  `StuAdmPayCoId` in ('" . implode($m_sel_course, "', '") . "')";
		$ResSqlPaymentResponse=fexecute($SqlPaymentResponse);
		while($PaymentData=farray_fetch($ResSqlPaymentResponse))
		{
			extract($PaymentData);
			$PaidStudDetails[$StuId.'_'.$EmId]=$PaymentAmnt;
		}
	}
	
	$ArrQuotaId=array();
	$ArrQuotaName=array();
	$ArrCasteId=array();
	$ArrCasteName=array();
	$ArrAdmCasteId=array();
	$ArrAdmCasteName=array();
	$ArrEntId=array();
	$ArrEntName=array();

	$SqlEnt="select distinct EntName,EntId from ". TABLE_EntranceExm ." where EntId in (select distinct CfCetType from icrregnforms where CgId in ('" . implode($Arrsel_college, "', '") . "') and CfCoId in ('" . implode($m_sel_course, "', '") . "') and BatchNo='$sel_session'  ) ";
	$ResSqlEnt=fexecute($SqlEnt);
	$ArrEntName=array();
	while($GetEnt=farray_fetch($ResSqlEnt))
	{
		extract($GetEnt);
		$ArrEntName[$EntId]=$EntName;
	}
	$SqlCat="select CatCode,CatId from ". TABLE_CATEMASTER;
    $ResSqlCat=fexecute($SqlCat);
    $ArrCasteName=array();
    while($GetCat=farray_fetch($ResSqlCat))
    {
        extract($GetCat);
        $ArrCasteName[$CatId]=$CatCode;
    }
    
    $SqlQuot="Select QuotaName,QuotaId from " . TABLE_QUOTA;
    $ResSqlQuot=fexecute($SqlQuot);
    $ArrQuotaName=array();
    while($GetQuota=farray_fetch($ResSqlQuot))
    {
        extract($GetQuota);
        $ArrQuotaName[$QuotaId]=$QuotaName;
    }

	$QueryColleges="select concat(CgCode,'-',CgName) as clg ,CgId from Colleges where CgId IN ('" . implode($Arrsel_college, "', '") . "') ";
	$ResQueryColleges=fexecute($QueryColleges);
    $ArrColleges=array();
    while($GetColleges=farray_fetch($ResQueryColleges))
    {
        extract($GetColleges);
        $ArrColleges[$CgId]=$clg;
    }

	$Sqlcocolleges="select Intake,CfCoId,CfCgId from cocolleges where SnNo='$sel_session' and EntryStat='1' and CfCgId IN ('" . implode($Arrsel_college, "', '") . "') and CfCoId IN ('" . implode($m_sel_course, "', '") . "') and CfCgId IN (select CgId from icrregnforms where CgId IN ('" . implode($Arrsel_college, "', '") . "') )";
	$Rescocolleges=fexecute($Sqlcocolleges);
    $ArrCoColleges=array();
    while($Getcocolleges=farray_fetch($Rescocolleges))
    {
        extract($Getcocolleges);
        $ArrCoColleges[$CfCgId.'_'.$CfCoId]=$Intake;
    }
	unset($ArrIntake);
	unset($ArrAdmited);
	unset($ArrCountOfGrant);
	unset($ArrNotGrantedCount);
	unset($ArrCountOfProvisional);
foreach($Arrsel_college as $CgId)
{
	$CgIdNew=get_val("select CgId from icrregnforms where CgId='$CgId' and  EmId='$EmId'","CgId");
	$clg_name=$ArrColleges[$CgId];
	foreach($m_sel_course as $CoId)
	{
		$ArrForExamsId=$ArrCourseWiseEmId[$CoId];
		$course_name=$ArrCourseName[$CoId];
		//$ArrIntake[]=$intake=$ArrCoColleges[$CgId.'_'.$CoId];
		$SrNo = 0;
		$CountOfProvisional=$UnPaid=$Paid=$CountOfGrant=$NotGrantedCount=$CounterForPending=$CounterForNotEligible=0;
		unset($CountofNumRows);
		foreach($ArrForExamsId as $EmId)
		{
			if($Para!=''){$condi="and CfIsProv='$Para'";}else{$condi="";}
			// $SqlGetStud="select FormNo,uniq_id,RgNo,Name,Father,CfLastName,Mobile,IsMuhsStud,CfOrgDonate,Sex,uniq_id,BirthDate,Caste,CfAdmiCate,CfCetType,CfCetMk,app_date,CfQuotaId,CfState,CfIsProv,Branch,CfCastVal,CfCrmLayr,CfCastCert,CfAdmiDate,CfEligiDate,FullName,CfIsProv,CfApprovStat,Branch,StuId from icrregnforms where CgId='$CgId' and CfCoId='$CoId' and BatchNo='$sel_session' and EmId='$EmId'  and CfIsProv='$Para' order by RgNo,FullName ,Name asc";//$ElgDtCondi


			
			$SqlGetStud="select FormNo,uniq_id,RgNo,Name,Father,CfLastName,Mobile,IsMuhsStud,CfOrgDonate,Sex,uniq_id,BirthDate,Caste,CfAdmiCate,CfCetType,CfCetMk,app_date,CfQuotaId,CfState,CfIsProv,Branch,CfCastVal,CfCrmLayr,CfCastCert,CfAdmiDate,CfEligiDate,FullName,CfIsProv,CfApprovStat,Branch,StuId from icrregnforms where CgId='$CgId' and CfCoId='$CoId' and BatchNo='$sel_session' and EmId='$EmId'  $condi order by RgNo,FullName ,Name asc";
			//$ElgDtCondi
			$ResGetStud=fexecute($SqlGetStud);
			$ArrAdmited[]=$CountofNumRows[]=$IsData=mysqli_num_rows($ResGetStud);
			$showheader=True;
			while($GetResult=farray_fetch($ResGetStud))
			{
				extract($GetResult);
				
				if(!empty($PaidStudDetails[$StuId.'_'.$EmId]))
				{
					$Paid++;
				}
				else {
					$UnPaid++;
				}
				$CfEligiDate=date("Y-m-d",strtotime($CfEligiDate));//echo $CfEligiDate."<br>";
				if(empty($RgNo))
				{
					$NotGrantedCount++;    
				}
				if($CfApprovStat=='NE')
				{
					$CounterForNotEligible++;
				}
				if($CfApprovStat!='NE' and $CfApprovStat!='H' )//not approved by hod
				{
					$CounterForPending++;
				}
				if($CfIsProv=='N')
				{
					$CountOfGrant++;
				}
				elseif($CfIsProv=='Y')
				{
					$CountOfProvisional++;
				}
				if(empty($Flag)){ $Flag=$CfIsProv;}
				if(($CfApprovStat=='H' and $RgNo!='' and $ElgDt=='') or ($CfApprovStat=='H' and $RgNo!='' and $ElgDt==$CfEligiDate) and $Flag==$CfIsProv)
				{
					$CfCetTypeName=$ArrEntName[$CfCetType];
					$CfAdmiDate = date("d-m-y", strtotime($CfAdmiDate));
					$CasteName=$ArrCasteName[$Caste];
					$AdmiCatName=$ArrCasteName[$CfAdmiCate];
					$CfEligiDate = date("d-m-Y", strtotime($CfEligiDate));
					if($CfEligiDate=='01-01-1970'){$CfEligiDate='';}
					$QuotaName=$ArrQuotaName[$CfQuotaId];
					if($CfIsProv=='Y')
					{
						$CfIsProv='Provisional';
					}
					elseif($CfIsProv=='N')
					{
						$CfIsProv='Grant';
					}
					
					if($showheader==True)
					{
						$ArrIntake[]=$intake=$ArrCoColleges[$CgId.'_'.$CoId];
						
						?>
						<table id="myTable" class="table mytable table-hover table-bordered table-inverse" style="font-size:12px;">
							<thead>
								<tr>
									<th colspan="7" style="text-align:left;font-size:14px !important;">College Name: <? echo $clg_name;?> </th>
									<th colspan="7" style="text-align:left;font-size:14px !important;">Course Name: <? echo $course_name;?> </th>
									</tr>	
								<tr style="background-color: #d8d6d4; color: Black;font-family:arial;">
									<th style="text-align: center;" >Sr.No.</th>
									<th style="text-align: center;"> Provisional PR No.</th>
									<? if(PARAM_CONFIG_MODE!=='MUHS'){?>
										<th style="text-align: center;">Branch</th>
										<th style="text-align: center;">EmId</th><?
									}?>
									
									<th>Name of the Student as per Last Qualifying Degree</th>
									<th>CET Type</th>
									<th style="text-align: center;">Date of Admission</th>
									<th>Admitted Category</th>
									<th style="text-align: center">Gender</th>
									<th>Student Category</th>
									<th>Quota</th>
									<th style="text-align: center;" >Eligibility Granted Date</th>
									<th style="text-align: center;">Eligibility</th>
								</tr>
							</thead>
							<?
						
						}
						$showheader=false;?>
					<tr>
						<td style="text-align: center">
							<?php
							// echo ++$m_count; 
							echo ++$SrNo; 
							?>
						</td>
						<td style="text-align: center"><?echo $RgNo; ?></td>
						<? if(PARAM_CONFIG_MODE!=='MUHS'){?>
							<td style="text-align: center"><?echo $ArrBranchName[$Branch]; ?></td>
							<td style="text-align: center"><?echo $EmId; ?></td><?
						}?>
					
						<td><? if(empty($FullName)){echo $CfLastName.' '. $Name .' '.$Father;}else{ echo $FullName;}?></td>
						<td><?echo $CfCetTypeName; ?></td>
						<td style="text-align: center"><?echo $CfAdmiDate; ?></td>
						<td><?echo $AdmiCatName; ?></td>
						<td style="text-align:center"><?php 
							if($Sex=='M'){ echo "Male";}elseif($Sex=='F'){echo "Female";}elseif($Sex=='T'){echo "TransGender";}?>
						</td>
						<td><?echo $CasteName; ?></td>
						<td><?echo $QuotaName; ?></td>
						<td style="text-align: center"><?echo $CfEligiDate; ?></td>
						<td style="text-align: center"><? echo $CfIsProv;?></td>
					</tr><?
				}
			}?>
			</table>
			<?php if ($Flag == 'E') { echo "<br>"; }else{ } 
			if($showheader==false)
			{
				$ArrCountOfGrant[]=$CountOfGrant;
				$ArrNotGrantedCount[]=$NotGrantedCount;
				$ArrCountOfProvisional[]=$CountOfProvisional;
			?>
				<table border="1" class="table table-hover table-bordered table-inverse" width="100%">
					<tr style="font-weight:bold;">
						<td class="totalCount">Intake : <?echo $intake;?></td>
						<td class="totalCount">Admitted : <?echo array_sum($CountofNumRows);?></td>
						<td class="totalCount">Vacant Seats : <?echo $vacant=($intake - array_sum($CountofNumRows));?></td>
						<td class="totalCount">Pending Seats : <?echo $CounterForPending;?></td>
						<td class="totalCount">Granted : <?echo $CountOfGrant;?></td>
						<td class="totalCount">Provisional : <?echo $CountOfProvisional;?></td>
						<td class="totalCount">Eligibility Not Granted : <?echo $CounterForPending;?></td>
						<td class="totalCount">Eligibility Cancelled : <?echo $CounterForNotEligible;?></td><?
						if(COLLEGE_MASTER_MODE=='Faculty')
						{?>
							<td>Paid : <?echo $Paid;?></td>
							<td>UnPaid : <?echo $UnPaid;?></td><?
						}?>   
					</tr>
				</table>
				<?php if ($Flag == 'E') { echo "<br>"; }else{ }
			}
		}
	}
}?>
<br><br>

