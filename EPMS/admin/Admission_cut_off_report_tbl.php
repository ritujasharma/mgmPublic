<?
if(PARAM_CONFIG_MODE=='MUHS' or PARAM_CONFIG_MODE=='SSUHS')
{
    $NameColumns="FullName";
}
elseif(PARAM_CONFIG_MODE=='MGM')
{
    $NameColumns="Name";
}
else
{
    $NameColumns="concat(Name,' ',Father,' ',CfLastName)";
}
$sql_stud="select FormNo,$NameColumns as StudentName,Sex,uniq_id,Caste,CfAdmiCate,CfCetType,app_date,
		CfQuotaId,CfState,CfAdmiDate,Mobile,CfCastCert,CfCastVal,CfCrmLayr from " . TABLE_ICRREGN . " where CgCode='$CgCode'  and CfCoId='$m_sel_course' and BatchNo='$m_sel_session' and EmId!='0' ";
$result_stud=fexecute($sql_stud);
$count_stud=fnum_rows($result_stud);
date_default_timezone_set('Asia/Kolkata');
$end_time=date('d-m-Y');
unset($GetIntkCap);
$course=get_val("select CoName from " . TABLE_COURSES ." where CfCoId='$m_sel_course' limit 1","CoName");
$SqlBr="select distinct CfBrId from branch where CfCoId='$m_sel_course' and CfCoId!=''";
$ResBr=fexecute($SqlBr);
while($fetch=farray_fetch($ResBr))
{
	$CfBrId=$fetch['CfBrId'];
}
$GetIntkCap[]=ChkIntakeLevel($CgCode,$m_sel_session,$m_sel_course,$CfBrId);//anuja
$SumIntake=array_sum($GetIntkCap);
$seats=$SumIntake-$count_stud;

if($mode=='pdf')
{
	$style="";$FontSize="4";$color='';
}
elseif($mode=='Excel')
{
	$style="";$FontSize="4";$color='';
}
else
{
	$style="background-color: #d8d6d4; color: Black;font-family:arial;font-size: 11px;";
	$FontSize="2";$color='green';
}
$OverAllSumIntake[]=$SumIntake;
$Overcount_stud[]=$count_stud;
$Overseats[]=$seats;
?>

<div class="col-md-12 table-responsive" style="padding:0px;">
	<div class="wrap">
		<table class="table mytable table-hover table-inverse" id="mytbl" style="margin-bottom:0px;" border="2px">
			<tr>
				<td colspan="12">
					<?echo "<b><font color='".$color ."' size='". $FontSize ."' >".$course." &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Total Seats =  ". $SumIntake ."&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Admitted Seats =  ". $count_stud ."&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;    Vacant Seats =  ".$seats."</font></B>";?>
				</td>
			</tr>
			<tr style="<? echo $style;?>">
				<th width="04%" style="text-align:center;">Sr No.</th>
				<th width="20%" style="padding-left:4px;">Name of the Student as per<br> Last Qualifying Degree</th>
				<th width="07%" style="text-align:center">Mobile</th>
				<th width="07%" style="text-align:center">Date of Admission</th>
				<th width="07%" style="text-align:center">Type of Quota</th>
				<th width="10%" style="text-align:center">Domicile State</th>
				<? if($LevelId!='8')
				{?>
					<th width="07%" style="padding-left:4px;">Category of the Student</th><? 
				}?>
				<th width="08%" style="padding-left:4px;">Admitted under Category</th>
				<th width="05%" style="padding-left:4px;">Caste Certificate</th>
				<th width="5%" style="padding-left:4px;">Caste Validity Certificate</th>
				<? if($LevelId!='8')
				{?>
					<th width="05%" style="padding-left:4px;">Non Creamy Layer Certificate</th>
					<th width="06%" style="padding-left:4px;">Remarks</th><? 
				}?>
				
			</tr>
				<?php
				$i=1;
				$QueryCat="select CatCode,CatId from ". TABLE_CATEMASTER ." ";
				$ResQueryCat=fexecute($QueryCat);
				while($CatData=farray_fetch($ResQueryCat))
				{
					extract($CatData);
					$ArrCat[$CatId]=$CatCode;
				}
				
				$SqlQuota="Select QuotaName,QuotaId from " . TABLE_QUOTA ."";
				$ResSqlQuota=fexecute($SqlQuota);
				unset($ArrQuotaName);
				while($DataResSqlQuota=farray_fetch($ResSqlQuota))
				{
					extract($DataResSqlQuota);
					$ArrQuotaName[$QuotaId]=$QuotaName;
				}
				$SqlState="Select StateName,StateId from " . TABLE_STATE . " where StateId in (select distinct CfState from icrregnforms where CgCode='$CgCode'  and CfCoId='$m_sel_course' and BatchNo='$m_sel_session')";
				$ResSqlState=fexecute($SqlState);
				unset($ArrStateName);
				while($DataResSqlState=farray_fetch($ResSqlState))
				{
					extract($DataResSqlState);
					$ArrStateName[$StateId]=$StateName;
				}
				$SqlEnt="select EntName,EntId from ". TABLE_EntranceExm ." where EntId in (select distinct CfCetType from icrregnforms where CgCode='$CgCode'  and CfCoId='$m_sel_course' and BatchNo='$m_sel_session')";
				$ResSqlEnt=fexecute($SqlEnt);
				unset($ArrEntName);unset($ArrEntId);
				while($DataResSqlEnt=farray_fetch($ResSqlEnt))
				{
					extract($DataResSqlEnt);
					$ArrEntName[$EntId]=$EntName;
				}
				$ArrStatus=array("1"=>"Yes","0"=>"");
				while($fetch=farray_fetch($result_stud))
				{
					extract($fetch);
					$admi_date = date("d-m-Y", strtotime($CfAdmiDate));
					$AdmiCatName=$ArrCat[$CfAdmiCate];
					$StuCatName=$ArrCat[$Caste];
					$QuotaName=$ArrQuotaName[$CfQuotaId];
					$state_id=$fetch['CfState'];
					$domicile=$ArrStateName[$state_id];
					$EntShName=$ArrEntName[$CfCetType];
					$CfCastCert=$ArrStatus[$CfCastCert];
					$CfCastVal=$ArrStatus[$CfCastVal];
					$CfCrmLayr=$ArrStatus[$CfCrmLayr];?>
					<tr>
						<td width="04%" style="text-align:center"><?php echo $i++;?></td>
						<td width="20%" style="padding-left:4px;"><?php echo $StudentName; ?></td>	
						<td width="07%" style="padding-left:4px;"><?php echo $Mobile; ?></td>
						<td width="07%" style="text-align:center"><?php echo $admi_date; ?></td>
						<td width="07%" style="padding-left:4px;"><?php echo $QuotaName; ?></td>
						<? if($LevelId!='8')
						{?>
							<td width="10%" style="padding-left:4px;"><?php echo $domicile; ?></td><? 
						}?>
						<td width="07%" style="padding-left:4px;"><?php echo $StuCatName; ?></td>
						<td width="08%" style="padding-left:4px;"><?php echo $AdmiCatName; ?></td>
						<td width="5%" style="padding-left:4px;"><?php echo $CfCastCert; ?></td>
						<? if($LevelId!='8')
						{?>
							<td width="5%" style="padding-left:4px;"><?php echo $CfCastVal; ?></td>
							<td width="05%" style="padding-left:4px;"><?php echo $CfCrmLayr; ?></td><? 
						}?>
						<td width="06%" style="text-align:center"></td>
					</tr><? 
				}?>
			</table>
			<?if($pdf==1)
			{
				?><br><?
			} ?>
	</div>
</div>
<?if($pdf!=1)
{
	?><br><br><br><?
} ?>
