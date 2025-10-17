
<table width="100%" class="table mytable table-hover table-bordered">
	<tr>
		<th rowspan="2" style="text-align:center">Sr.No.</th>
		<th rowspan="2">Name of the Student as per Last Qualifying Degree</th>
		<th rowspan="2">Mobile</th>
		<th rowspan="2">Graduated from MUHS</th>
		<th rowspan="2">Organ Donor</th>
		<th rowspan="2">Quota</th>
		<th rowspan="2">Date of Admission</th>
		<th rowspan="2">Student Category</th>
		<th rowspan="2">Admitted under Category</th>
		<th rowspan="2">CET Type</th>
			<?
		foreach($ArrayDocId as $Index => $DocIds) 
		{
			$DocNames=$ArrayDocName[$Index];
			?>
			<th style="font-size: 22px;"><? echo $DocNames;?></th>
		<? } ?>
		<th>Other if any</th>
		<th rowspan="2">Remark</th>
	</tr>
	<tr style="background-color: #d8d6d4;">
		<?foreach($ArrayDocId as $Index2 => $DocIds) 
		{ 
			$Reportorder=$ArrayReportorder[$Index2];?>
			<th style="font-size: 22px;"> <? echo "(". $Reportorder.")";?></th>
		<?  $x= $Reportorder+1; } ?>
			<th  style="font-size: 22px;"><?echo "(". $x.")"; ?></th>
	</tr>
	<?
	$SqlGetStud="select FormNo,uniq_id,RgNo,Name,Father,CfLastName,Mobile,IsMuhsStud,CfOrgDonate,Sex,uniq_id,BirthDate,Caste,CfAdmiCate,CfCetType,CfCetMk,app_date,CfQuotaId,CfState,CfIsProv,Branch,CfCastVal,CfCrmLayr,CfCastCert,CfAdmiDate from icrregnforms where CgCode='$CgCode' and CfCoId='$SingleCourse' and BatchNo='$sel_session'";
	$ResGetStud=fexecute($SqlGetStud);
	$notfound = mysqli_num_rows($ResGetStud);
	if($notfound==0)
	{
		echo "</table><font color='red'><center>No Records Found...!</center></font><br>";
	}
	else 
	{
		$m_count=0;
		 $SqlEnt="select EntName,EntId from ". TABLE_EntranceExm ." where EntId in (select distinct CfCetType from icrregnforms where CgCode='$CgCode' and CfCoId='$SingleCourse' and BatchNo='$sel_session')";
		$ResSqlEnt=fexecute($SqlEnt);
		unset($ArrEntName);unset($ArrEntId);
		while($DataResSqlEnt=farray_fetch($ResSqlEnt))
		{
			extract($DataResSqlEnt);
			$ArrEntName[$EntId]=$EntName;
		}
		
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
		while ($GetStud = farray_fetch($ResGetStud)) 
		{
			extract($GetStud);
			$QuotaName=$ArrQuotaName[$CfQuotaId];
			$CfAdmiDate = date("d-m-y", strtotime($CfAdmiDate));
			$CasteName=$ArrCat[$Caste];
			$AdmiCatName=$ArrCat[$CfAdmiCate];
			$CfCetTypeName=$ArrEntName[$CfCetType];
			if($IsMuhsStud=='0' or $IsMuhsStud==''){ $IsMuhsStud='N'; }else{ $IsMuhsStud='Y'; }
			if($CfOrgDonate=='0'){ $CfOrgDonate='N'; }else{ $CfOrgDonate='Y'; }
			?>
			<tr>
				<td align="center"><?echo ++$m_count; ?></td>
				<td align="left"><?echo $CfLastName." ".$Name." ".$Father; ?></td>
				<td><?echo $Mobile; ?></td>
				<td><?echo $IsMuhsStud; ?></td>
				<td><?echo $CfOrgDonate; ?></td>
				<td><?echo $QuotaName; ?></td>
				<td><?echo $CfAdmiDate; ?></td>
				<td><?echo $CasteName; ?></td>
				<td><?echo $AdmiCatName; ?></td>
				<td><?echo $CfCetType.$CfCetTypeName; ?></td>
					<? 
				foreach ($ArrayDocId as $Index2 => $DocId2) 
				{
					$ChkUplodStatus = get_val("select DocId from doc_upload where FormNo='$FormNo' and uniq_id='$uniq_id' and DocId='$DocId2' limit 1","DocId");
					if($ChkUplodStatus != '')
					{
						$ChkUplodStatus = '';
					}
					else{
						$ChkUplodStatus='';
					}
					?>
					<td style="font-size: 22px;"><?echo $ChkUplodStatus;?></td><?
				} ?>
				<td></td>
				<td></td>
			</tr>		
		<?} 
	}
	if($notfound!=0)
	{
	?></table><?
		$intake=get_val("select sum(Intake) as Intake from cocolleges where SnNo='$sel_session' And CfCoId='$SingleCourse' And CfCgId='$SingleCollege' and CfLevelId='$sel_level' and EntryStat='1'","Intake");
		$Admitd_stud=get_val("select count(*) As num from icrregnforms where BatchNo='$sel_session' AND CfCoId='$SingleCourse' AND CgId='$SingleCollege'","num");
		?>
			<table width="100%" border="0">
				<tr>
					<td style="font-size: 10px;color: green;"><?echo"<b>Intake:</b> " .$intake;?></td>
					<td style="font-size: 10px;color: green;"><? echo"<b>Admitted: </b>" .$Admitd_stud; ?></td>
					<td style="font-size: 10px;color: green;"><? echo"<b>Vacant:</b>" .$vacant=($intake - $Admitd_stud);?></td>
				</tr>
			</table><br>
		<?
	}?>

			
	