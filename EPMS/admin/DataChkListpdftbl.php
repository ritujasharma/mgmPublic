<table width="100%" >
	 <tr>
 		<th style="font-size: 10px;" rowspan="2" width="4%" style="text-align:center">Sr.No.</th>
		<th style="font-size: 10px;" rowspan="2" width="15%">Name of the Studentas per Last Qualifying Degree</th>
		<th style="font-size: 10px;" rowspan="2" width="7%">Mobile</th>
		<th style="font-size: 10px; text-rotate: 90;" rowspan="2" width="3%">Graduated from MUHS</th>
		<th style="font-size: 10px;  text-rotate: 90;" rowspan="2" width="3%">Organ Donor </th>
		<th style="font-size: 10px;" rowspan="2" width="7%">Quota</th>
		<th style="font-size: 10px;" rowspan="2" width="6%">Date of Admission</th>
		<th style="font-size: 10px;" rowspan="2" width="6%">Student Category</th>
		<th style="font-size: 10px;" rowspan="2" width="6%">Admitted under Category</th>
		<th style="font-size: 10px;" rowspan="2" width="5%">CET Type</th><?
		foreach($ArrayDocId as $Index => $DocIds) 
		{
			$DocNames=$ArrayDocName[$Index];?>
		
			<th style="font-size: 10px; text-rotate: 90;" width="4%"><? echo $DocNames;?></th><? 
		} ?>
	</tr>
	<tr>
		<?foreach($ArrayDocId as $Index2 => $DocIds) 
		{ 
			$Reportorder=$ArrayReportorder[$Index2];?>
			<td style="font-size: 8px;"> <? echo  "<b>(". $Reportorder.")</b>";?></td>
		<? } ?>
	</tr>

	<?php 
	$SqlCate="select CatCode,CatId from ". TABLE_CATEMASTER ." WHERE CatType='1' ";
	$ResSqlCate=fexecute($SqlCate);$ArrCatCode=array();
	while($DataResSqlCate=farray_fetch($ResSqlCate))
	{
		extract($DataResSqlCate);
		$ArrCatCode[$CatId]=$CatCode;
	}
	$SqlEnt="select EntName,EntId from ". TABLE_EntranceExm ." where EntId in (select distinct CfCetType from icrregnforms where BatchNo='$m_sel_session' and CfCoId='$m_sel_course' and  CgId='$sel_college'";
	$ResSqlEnt=fexecute($SqlEnt);
	$ArrEntName=array();
	while($DataResSqlEnt=farray_fetch($ResSqlEnt))
	{
		extract($DataResSqlEnt);
		$ArrEntName[$EntId]=$EntName;
	}
	$SqlQuota="Select QuotaName,QuotaId from " . TABLE_QUOTA ." where QuotaId in (select distinct CfQuotaId from " . TABLE_ICRREGN . " where BatchNo='$m_sel_session' and CfCoId='$m_sel_course' and  CgId='$sel_college')";
	$ResSqlQuota=fexecute($SqlQuota);
	$ArrQuotaName=array();
	while($DataResSqlQuota=farray_fetch($ResSqlQuota))
	{
		extract($DataResSqlQuota);
		$ArrQuotaName[$QuotaId]=$QuotaName;
	}
	$SqlState="Select StateName,StateId from " . TABLE_STATE . " where StateId in (select distinct CfState from icrregnforms where BatchNo='$m_sel_session' and CfCoId='$m_sel_course' and  CgId='$sel_college')";
	$ResSqlState=fexecute($SqlState);
	$ArrStateName=array();
	while($DataResSqlState=farray_fetch($ResSqlState))
	{
		extract($DataResSqlState);
		$ArrStateName[$StateId]=$StateName;
	}
	
	$sql="select FormNo,uniq_id,RgNo,Name as fname,Father as mname,CfLastName as lname,Mobile,IsMuhsStud,CfOrgDonate,Sex,uniq_id,BirthDate,Caste,CfAdmiCate,CfCetType,CfCetMk,app_date,CfQuotaId,CfState,CfIsProv,Branch,CfCastVal,CfCrmLayr,CfCastCert,CfAdmiDate from " . TABLE_ICRREGN . " where BatchNo='$m_sel_session' and CfCoId='$m_sel_course' and  CgId='$sel_college'";
			
	$result=fexecute($sql);
	$sr_no=1;
	$CustomArr=array("1"=>"Y","0"=>"N",""=>"NA");
	while($rows=farray_fetch($result))
	{
		extract($rows);	
		$IsMuhsStud=$CustomArr[$IsMuhsStud];			
		$CfOrgDonate=$CustomArr[$CfOrgDonate];			
		$CasteName=$ArrCatCode[$Caste];
		$AdmiCatName=$ArrCatCode[$CfAdmiCate];
		$CfCetTypeName=$ArrEntName[$CfCetType];	
		$admi_date = date("d-m-y", strtotime($CfAdmiDate));
		$QuotaName=$ArrQuotaName[$CfQuotaId];		
		$domicile=$ArrStateName[$CfState];
		if($domicile=='')
		{
			$domicile='NA';
		}?>
		<tr>
			<td style="font-size: 10px;" align="center"><? echo $sr_no++;?></td>
			<td style="font-size: 10px; text-align: left;"><? echo $lname." ".$fname." ".$mname; ?></td>
			<td style="font-size: 10px;"><? echo $Mobile;?></td>
			<td style="font-size: 10px;" ><? echo $IsMuhsStud;?></td>
			<td style="font-size: 10px;"><? echo $CfOrgDonate;?></td>
			<td style="font-size: 10px;"><? echo $QuotaName;?></td>
			<td style="font-size: 10px;"><? echo $admi_date;?></td>
			<td style="font-size: 10px;"><? echo $CasteName;?></td>
			<td style="font-size: 10px;"><? echo $AdmiCatName;?></td>
			<td style="font-size: 10px;"><? echo $CfCetTypeName;?></td><? 
			foreach ($ArrayDocId as $Index2 => $DocId2) 
			{?>
				<td style="font-size: 10px;"><?echo $ChkUplodStatus;?></td><? 
			} ?>
		</tr><? 
	} ?>
</tbody>
</table> 
<?
 $intake=get_val("select sum(Intake) as Intake from cocolleges where SnNo='$m_sel_session' And CfCoId='$m_sel_course' And CfCgId='$sel_college' and CfLevelId='$sel_level' and EntryStat='1'","Intake");
$Admitd_stud=get_val("select count(*) As num from icrregnforms where BatchNo='$m_sel_session' AND CfCoId='$m_sel_course' AND CgId='$sel_college'","num");
?>
<br>
<table width="100%" border="0">
<tr>
<td style="font-size: 10px;"><?echo"<b>Intake:</b> " .$intake;?></td>
<td style="font-size: 10px;"><? echo"<b>Admitted: </b>" .$Admitd_stud; ?></td>
<td style="font-size: 10px;"><? echo"<b>Vacant:</b>" .$vacant=($intake - $Admitd_stud);?></td>
</tr>
</table><br>