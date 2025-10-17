<?
//Quota
$SqlQuota="Select QuotaName,QuotaId from " . TABLE_QUOTA ."";
$ResSqlQuota=fexecute($SqlQuota);
unset($ArrQuotaName);
while($DataResSqlQuota=farray_fetch($ResSqlQuota))
{
	extract($DataResSqlQuota);
	$ArrQuotaName[$QuotaId]=$QuotaName;
}
$QueryCat="select CatCode,CatId from ". TABLE_CATEMASTER ." ";
$ResQueryCat=fexecute($QueryCat);
while($CatData=farray_fetch($ResQueryCat))
{
	extract($CatData);
	$ArrCat[$CatId]=$CatCode;
}

$SqlEnt="select EntName,EntId from ". TABLE_EntranceExm ."";
$ResSqlEnt=fexecute($SqlEnt);
unset($ArrEntName);unset($ArrEntId);
while($DataResSqlEnt=farray_fetch($ResSqlEnt))
{
	extract($DataResSqlEnt);
	$ArrEntName[$EntId]=$EntName;
}

$SqlColleges="select CgId,CgName from Colleges where CgId in ($ImplodeClg) ";
$ResColleges=fexecute($SqlColleges);unset($ArrCgId);unset($ArrCgName);
while($DataColleges=farray_fetch($ResColleges)) 
{  
	$ArrCgId[]=$DataColleges['CgId']; $ArrCgName[]=$DataColleges['CgName'];
}

$SqlCourses="select CfCoId,CoName from Courses where CfCoId in ($ImplodeCourse) ";
$ResCourses=fexecute($SqlCourses);unset($ArrCfCoId);unset($ArrCoName);
while($DataCourses=farray_fetch($ResCourses)) 
{  
	$ArrCfCoId[]=$DataCourses['CfCoId']; $ArrCoName[]=$DataCourses['CoName'];
}
//Assign doc code
$ChkCourseCondi=get_val("SELECT count(Id) as num  FROM ".TABLE_AsignDoc." where LevelId='0' and SnNo='$sel_session' and CoId='$sel_course' limit 1","num");
if($ChkCourseCondi=='0')
{
	$condi="LevelId in ( '" . implode($sel_level, "', '") . "' ) and SnNo='$sel_session' and CoId='0' and a.IsReport!='0' order by a.Reportorder asc ";
 	$sqlAssi="SELECT distinct DocId,IsCompl,DocOrder,IsReport,Reportorder FROM ".TABLE_AsignDoc." as a where $condi";
}
else
{
	$condi="LevelId='0' and SnNo='$sel_session' and CoId='$sel_course' and a.IsReport!='0' order by a.Reportorder asc";
	$sqlAssi="SELECT distinct DocId,IsCompl,DocOrder,IsReport,Reportorder FROM ".TABLE_AsignDoc." as a where $condi";	
}

	$resAssi=fexecute($sqlAssi);unset($ArrDocId);unset($ArrIsCompl);
	while($Assi=farray_fetch($resAssi)) 
	{  
		$ArrDocId[]=$Assi['DocId']; 
		$ArrIsCompl[]=$Assi['IsCompl'];
		$ArrForReportorder[$Assi['DocId']]=$Assi['Reportorder'];

	}
	
	$ImpDocId="'".implode("','", $ArrDocId)."'";

	//$SqlDocList="select DocId,DocName,DocShName, Reportorder from CtListDoc where DocId in ($ImpDocId) and IsReport='1'  order by Reportorder";
	 $SqlDocList="select m.DocId,DocName,DocShName from CtListDoc as m join  ".TABLE_AsignDoc." as a on m.DocId=a.DocId where m.DocId in ($ImpDocId)  and $condi ";
	
	$ResDocList=fexecute($SqlDocList);unset($ArrayDocId);unset($ArrayDocName);unset($ArrayReportorder);
	while($GetDocList=farray_fetch($ResDocList))
	{
		extract($GetDocList);
		$ArrayDocId[]=$DocId;
		$DocShName=$DocShName;
		if(!empty($DocShName))
		{
			$ArrayDocName[]=$DocShName;
			//$ArrayReportorder[]=$Reportorder;
			$ArrayReportorder[]=$ArrForReportorder[$DocId];
		}
		else
		{
			$ArrayDocName[]=$DocName;
			//	$ArrayReportorder[]=$Reportorder;
			$ArrayReportorder[]=$ArrForReportorder[$DocId];
		}
	}
	$m_count=0;

if($sel_session!="" and $sel_faculty!="" and $sel_level!="" and $sel_college!="" and $sel_course!="")
{
	foreach($ArrColg as $Index1 => $SingleCollege)
	{
		$ClgNameIndex=array_search($SingleCollege,$ArrCgId);
		$ClgName=$ArrCgName[$ClgNameIndex];
		echo "<font color='Orange'><b>College Name: </b>" .$ClgName ."</b></font><br>";

		foreach($ArrCourse as $Index2 => $SingleCourse)
		{
			$CheckData=get_val("select id from cocolleges where SnNo='$sel_session' and CfCgId='$SingleCollege' and CfCoId='$SingleCourse'  and EntryStat='1' limit 1","id");
			if($CheckData!='')
			{
				$CoNameIndex=array_search($SingleCourse,$ArrCfCoId);
				$CoName=$ArrCoName[$CoNameIndex];
				echo "<font color='green'><b>Course Name: </b>" .$CoName ."</b></font>";?>
				<table width="100%">
					<tr><?
						$intake=get_val("select sum(Intake) as Intake from cocolleges where SnNo='$sel_session' And CfCoId='$SingleCourse' And CfCgId='$SingleCollege' and CfLevelId in ( '" . implode($sel_level, "', '") . "' ) and EntryStat='1'","Intake");
						$Admitd_stud=get_val("select count(FormNo) As num from icrregnforms where BatchNo='$sel_session' AND CfCoId='$SingleCourse' AND CgId='$SingleCollege'","num"); ?>
						<td style="font-size: 10px;color: green;" ><?echo"<b>Intake:</b> " .$intake;?></td>
						<td style="font-size: 10px;color: green;" ><? echo"<b>Admitted: </b>" .$Admitd_stud; ?></td>
						<td style="font-size: 10px;color: green;" ><? echo"<b>Vacant:</b>" .$vacant=($intake - $Admitd_stud);?></td>
					</tr>
				</table>
				<table width="100%" class="table mytable table-hover table-bordered">
					<tr>
						<th rowspan="2" style="text-align:center">Sr.No.</th>
						<th rowspan="2">Name of the Student as per Last Qualifying Degree</th>
						<?
							$ArrPG=array('3','4');
							$CoLvl=get_val("select CfLevelId from Courses where CfCoId='$SingleCourse' limit 1","CfLevelId");
							if(in_array($CoLvl, $ArrPG))
							{?>
								<th rowspan="2">Graduated from MUHS</th><?
							}?>
						<th rowspan="2">Gender</th>
						<th rowspan="2">NEET Marks</th>
						<th rowspan="2">Fees</th>
						<th rowspan="2">PCB Marks</th>
						<th rowspan="2">Quota</th>
						<th rowspan="2">Date of Admission</th>
						<th rowspan="2">Student Category</th>
						<th rowspan="2">Admitted under Category</th>
						<th rowspan="2">CET Type</th><?
							foreach($ArrayDocId as $Index => $DocIds) 
							{
								$DocNames=$ArrayDocName[$Index];?>
								<th style="font-size: 22px;"><? echo $DocNames;?></th><? 
							}?>
						<th>Other if any</th>
						<th rowspan="2">Remark</th>
					</tr>
					<tr style="background-color: #d8d6d4;"><?
						foreach($ArrayDocId as $Index2 => $DocIds) 
						{ 
							$Reportorder=$ArrayReportorder[$Index2];?>
							<th style="font-size: 22px;"> <? echo "(". $Reportorder.")";?></th>
							<?  $x= $Reportorder+1; 
						} ?>
						<th  style="font-size: 22px;"><?echo "(". $x.")"; ?></th>
					</tr><?
					$SqlGetStud="select FormNo, uniq_id, RgNo, Name, Father, CfLastName, Mobile, IsMuhsStud, CfOrgDonate, Sex,uniq_id,BirthDate, Caste, CfAdmiCate, CfCetType, CfCetMk, CfPcbMk, CfRegElgFee, app_date, CfQuotaId, CfState, CfIsProv,Branch, CfCastVal, CfCrmLayr, CfCastCert, CfAdmiDate, FullName from icrregnforms where CgId='$SingleCollege' and CfCoId='$SingleCourse' and BatchNo='$sel_session' ORDER BY `icrregnforms`.`FullName` ASC";
					$ResGetStud=fexecute($SqlGetStud);
					$notfound = mysqli_num_rows($ResGetStud);
					if($notfound==0)
					{
						echo "</table><font color='red'><center>Students are not Admitted...!</center></font><br>";
					}
					else 
					{
						while ($GetStud = farray_fetch($ResGetStud)) 
						{
							extract($GetStud);
							$QuotaName=$ArrQuotaName[$CfQuotaId];
							$CfAdmiDate = date("d-m-y", strtotime($CfAdmiDate));
							$CasteName=$ArrCat[$Caste];
							$AdmiCatName=$ArrCat[$CfAdmiCate];
							$CfCetTypeName=$ArrEntName[$CfCetType];
							if($IsMuhsStud=='0' or $IsMuhsStud==''){ $IsMuhsStud='N'; }else{ $IsMuhsStud='Y'; }
							
							if($Sex=='M'){ $Sex='Male';  }elseif($Sex=='F'){ $Sex='Female'; $Star= '*';}
							?>
							<tr>
								<td align="center"><?echo ++$m_count; ?></td>
								<td align="left"><?echo $Star.$FullName; ?></td>
								<?
								if(in_array($CoLvl, $ArrPG))
								{
									?><td><?echo $IsMuhsStud; ?></td><?
								}?>
								<td><?echo $Sex;?></td>
								<td><?echo $CfCetMk;?></td>
								<td><?echo $CfRegElgFee;?></td>
								<td><?echo $CfPcbMk;?></td>
								<td><?echo $QuotaName; ?></td>
								<td><?echo $CfAdmiDate; ?></td>
								<td><?echo $CasteName; ?></td>
								<td><?echo $AdmiCatName; ?></td>
								<td><?echo $CfCetTypeName; ?></td><? 
								foreach ($ArrayDocId as $Index2 => $DocId2) 
								{?>
									<td style="font-size: 22px;"><?echo $ChkUplodStatus;?></td><? 
								} ?>
								<td></td>
								<td></td>
							</tr><?
							} 
						}?>
				</table>
				<?
			}

		}
	}

}
?>