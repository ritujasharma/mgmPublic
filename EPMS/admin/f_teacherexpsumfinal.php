<style>
.FExpT
{
	padding: 5px !important;
	vertical-align:middle !important;
	border: 1px solid black !important;
}
</style>
<?
$CgId=get_val("select CgId from TeacherProfile where TeacherId='$TeacherId' limit 1","CgId");
$ApprovStatE=get_val("select ApprovStat from TeacherAcad where TeacherId='$TeacherId' limit 1","ApprovStat");
unset($ArrExpDesig);
unset($ArrExpLvl);
$SqlExpDesig="select distinct(ExpDesig) from TeacherExp where TeacherId='$TeacherId' order by ExpDesig";
$ResExpDesig=fexecute($SqlExpDesig);
while($DataExpDesig=farray_fetch($ResExpDesig)){
	$ArrExpDesig[]=$DataExpDesig['ExpDesig'];
}


$SqlExpLvl="select distinct(ExpLvl) from TeacherExp where TeacherId='$TeacherId' order by ExpLvl";
$ResExpLvl=fexecute($SqlExpLvl);
while($DataExpLvl=farray_fetch($ResExpLvl)){
	$ArrExpLvl[]=$DataExpLvl['ExpLvl'];
}
$SqlLevelId="select distinct(LevelId) from TeacherAcadDesig where TeacherId='$TeacherId' and CgId='$CgId' order by LevelId";
$ResLevelId=fexecute($SqlLevelId);
while($DataLevelId=farray_fetch($ResLevelId)){
	$LevelId=$DataLevelId['LevelId'];
	if(!in_array($LevelId,$ArrExpLvl))
	{
		$ArrExpLvl[]=$LevelId;
	}
}

$SqlCtCourseLevel="select LevelId from CtCourseLevel where AlwCrntAcad='1' order by AlwCrntAcadOdr";
$ResCtCourseLevel=fexecute($SqlCtCourseLevel);
while($DataCtCourseLevel=farray_fetch($ResCtCourseLevel))
{
	$ArrLevelIdM[]=$DataCtCourseLevel['LevelId'];
}

if(empty($ArrExpLvl))
{
	$ArrExpLvl=$ArrLevelIdM;
}

foreach($ArrLevelIdM as $ExpLvlM)
{
	$SqlTeacherAcadDesig1="select DesigId from TeacherAcadDesig where TeacherId='$TeacherId' and CgId='$CgId' and LevelId='$ExpLvlM' order by Id desc limit 1";
	$ResTeacherAcadDesig1=fexecute($SqlTeacherAcadDesig1);
	while($DataTeacherAcadDesig1=farray_fetch($ResTeacherAcadDesig1))
	{
		$TDesigId=$DataTeacherAcadDesig1['DesigId'];
		if(!in_array($TDesigId,$ArrExpDesig))
		{
			$ArrExpDesig[]=$TDesigId;
		}
	}
}
$SizeArrExpDesig=sizeof($ArrExpDesig);
?>
<div class="panel panel-default" style="margin-bottom:0px;">
	<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Total Experience Summary (Previous Experience + Current Experience)</strong></div>
	<div class="panel-body" style="background-color:#EEEEEE;">
        <div class="table-responsive">
			<table id="myTable" class="table table-bordered table-hover" style="border-color:black;">
				<thead>
					<tr>
						<th width="04%" rowspan="2" style="vertical-align:middle; border-color:black; text-align:center;">Sr No.</th>
						<th width="10%" rowspan="2" style="vertical-align:middle; border-color:black;">Course Level</th>
						<th width="07%" rowspan="2" style="vertical-align:middle; text-align:center; border-color:black;">Experience Type</th>
						<th width="70%" colspan="<?echo $SizeArrExpDesig;?>" style="text-align:center; border-color:black;">Designations</th>
						<th width="09%" rowspan="2" style="vertical-align:middle; text-align:center; border-color:black;">GRAND TOTAL</th>
					</tr>
					<tr>
						<?
							$Width=70/$SizeArrExpDesig;
							foreach($ArrExpDesig as $SingleExpDesig)
							{
								$DesName=get_val("select DesName from CtDesigMaster where DesId='$SingleExpDesig' limit 1","DesName");
							?>
								<th width="<?echo $Width;?>%" style="vertical-align:middle; text-align:center; border-color:black;"><?echo $DesName;?></th>
							<?
							}
						?>
					</tr>
				</thead>
				<tbody style="background-color:white;">
				<?
					$Count=0;
					foreach($ArrExpLvl as $SingleExpLvl)
					{
						unset($ArrExpLvlF);
						$LevelDesc=get_val("select LevelDesc from CtCourseLevel where LevelId='$SingleExpLvl' limit 1","LevelDesc");
						$ArrExpLvlF[]=$SingleExpLvl;
				?>
					<tr>
						<td class="FExpT" rowspan="3" style="vertical-align:middle; text-align:center"><?echo ++$Count;?></td>
						<td class="FExpT" rowspan="3" style="vertical-align:middle;"><?echo $LevelDesc;?></td>
						<td class="FExpT">Approved</td>
						<?
							//Id Of Approved Experience To Be Calculated...
							$ArrApprovedId=['1','3','4'];
							unset($ArrCurrDesigId); unset($ArrCurrDtOfJoin);
							unset($ArrCurrDesigIdFF); unset($ArrCurrDtOfJoinFF);
							if(in_array($ApprovStatE,$ArrApprovedId))
							{
								$SqlTeacherAcadDesig="select DesigId, DtOfJoin from TeacherAcadDesig where TeacherId='$TeacherId' and CgId='$CgId' and LevelId='$SingleExpLvl' order by Id desc limit 1";
								$ResTeacherAcadDesig=fexecute($SqlTeacherAcadDesig);
								while($DataTeacherAcadDesig=farray_fetch($ResTeacherAcadDesig))
								{
									$ArrCurrDesigId[]=$DataTeacherAcadDesig['DesigId'];
									$ArrCurrDtOfJoin[]=$DataTeacherAcadDesig['DtOfJoin'];
								}
							}
							
							foreach($ArrExpDesig as $SingleExpDesig)
							{
								unset($ArrExpDesigF);
								$ArrExpDesigF[]=$SingleExpDesig;
								unset($ArrCurrDesigIdF); unset($ArrCurrDtOfJoinF);
								if(in_array($SingleExpDesig,$ArrCurrDesigId))
								{
									$Position=array_search($SingleExpDesig,$ArrCurrDesigId);
									$ArrCurrDesigIdFF[]=$ArrCurrDesigIdF[]=$ArrCurrDesigId[$Position];
									$ArrCurrDtOfJoinFF[]=$ArrCurrDtOfJoinF[]=$ArrCurrDtOfJoin[$Position];
								}
								$TotExp=CalculateExperience($TeacherId,$ArrExpLvlF,$ArrExpDesigF,$ArrApprovedId,$ArrCurrDesigIdF,$ArrCurrDtOfJoinF);
								?><td class="FExpT" style="text-align:center;"><? echo $TotExp; ?></td><?
							}
							$TotExp=CalculateExperience($TeacherId,$ArrExpLvlF,$ArrExpDesig,$ArrApprovedId,$ArrCurrDesigIdFF,$ArrCurrDtOfJoinFF);
							?><td class="FExpT" style="text-align:center;"><? echo $TotExp; ?></td><?
						?>
					</tr>
					<tr>
						<td class="FExpT">Not Approved</td>
						<?
							//Id Of Not Approved Experience To Be Calculated...
							$ArrNotApprovedId=['0','2'];
							unset($ArrCurrDesigId); unset($ArrCurrDtOfJoin);
							unset($ArrCurrDesigIdFF); unset($ArrCurrDtOfJoinFF);
							if(in_array($ApprovStatE,$ArrNotApprovedId))
							{
								$SqlTeacherAcadDesig="select DesigId, DtOfJoin from TeacherAcadDesig where TeacherId='$TeacherId' and CgId='$CgId' and LevelId='$SingleExpLvl' order by Id desc limit 1";
								$ResTeacherAcadDesig=fexecute($SqlTeacherAcadDesig);
								while($DataTeacherAcadDesig=farray_fetch($ResTeacherAcadDesig))
								{
									$ArrCurrDesigId[]=$DataTeacherAcadDesig['DesigId'];
									$ArrCurrDtOfJoin[]=$DataTeacherAcadDesig['DtOfJoin'];
								}
							}
							
							
							foreach($ArrExpDesig as $SingleExpDesig)
							{
								unset($ArrExpDesigF);
								$ArrExpDesigF[]=$SingleExpDesig;
								unset($ArrCurrDesigIdF); unset($ArrCurrDtOfJoinF);
								if(in_array($SingleExpDesig,$ArrCurrDesigId))
								{
									$Position=array_search($SingleExpDesig,$ArrCurrDesigId);
									$ArrCurrDesigIdFF[]=$ArrCurrDesigIdF[]=$ArrCurrDesigId[$Position];
									$ArrCurrDtOfJoinFF[]=$ArrCurrDtOfJoinF[]=$ArrCurrDtOfJoin[$Position];
								}
								$TotExp=CalculateExperience($TeacherId,$ArrExpLvlF,$ArrExpDesigF,$ArrNotApprovedId,$ArrCurrDesigIdF,$ArrCurrDtOfJoinF);
								?><td class="FExpT" style="text-align:center;"><? echo $TotExp; ?></td><?
							}
							
							$TotExp=CalculateExperience($TeacherId,$ArrExpLvlF,$ArrExpDesig,$ArrNotApprovedId,$ArrCurrDesigIdFF,$ArrCurrDtOfJoinFF);
							?><td class="FExpT" style="text-align:center;"><? echo $TotExp; ?></td><?
						?>
					</tr>
					<tr>
						<td class="FExpT"><b>Total</b></td>
						<?
							unset($ArrCurrDesigId); unset($ArrCurrDtOfJoin);
							unset($ArrCurrDesigIdFF); unset($ArrCurrDtOfJoinFF);
							$SqlTeacherAcadDesig="select DesigId, DtOfJoin from TeacherAcadDesig where TeacherId='$TeacherId' and CgId='$CgId' and LevelId='$SingleExpLvl' order by Id desc limit 1";
							$ResTeacherAcadDesig=fexecute($SqlTeacherAcadDesig);
							while($DataTeacherAcadDesig=farray_fetch($ResTeacherAcadDesig))
							{
								$ArrCurrDesigId[]=$DataTeacherAcadDesig['DesigId'];
								$ArrCurrDtOfJoin[]=$DataTeacherAcadDesig['DtOfJoin'];
							}
							//Id Of Approved & Not Approved Experience To Be Calculated... (Total)
							$ArrCombinedId=['0','1','2','3','4'];
							foreach($ArrExpDesig as $SingleExpDesig)
							{
								unset($ArrExpDesigF);
								$ArrExpDesigF[]=$SingleExpDesig;
								unset($ArrCurrDesigIdF); unset($ArrCurrDtOfJoinF);
								if(in_array($SingleExpDesig,$ArrCurrDesigId))
								{
									$Position=array_search($SingleExpDesig,$ArrCurrDesigId);
									$ArrCurrDesigIdFF[]=$ArrCurrDesigIdF[]=$ArrCurrDesigId[$Position];
									$ArrCurrDtOfJoinFF[]=$ArrCurrDtOfJoinF[]=$ArrCurrDtOfJoin[$Position];
								}
								$TotExp=CalculateExperience($TeacherId,$ArrExpLvlF,$ArrExpDesigF,$ArrCombinedId,$ArrCurrDesigIdF,$ArrCurrDtOfJoinF);
								?><td class="FExpT" style="color:red; text-align:center;"><b><? echo $TotExp; ?></b></td><?
							}
							
							$TotExp=CalculateExperience($TeacherId,$ArrExpLvlF,$ArrExpDesig,$ArrCombinedId,$ArrCurrDesigIdFF,$ArrCurrDtOfJoinFF);
							?><td class="FExpT" style="color:green; text-align:center;"><b><? echo $TotExp; ?></b></td><?
						?>
					</tr>
				<?
					}
					if (PARAM_CONFIG_MODE!='MUHS') 
					{  
				?>
					<tr> commented for temporary
						<td class="FExpT" colspan="3" style="text-align:center; background-color:#d8d6d4;"><b>GRAND TOTAL</b></td>
					<?
						unset($ArrCurrDesigIdFF); unset($ArrCurrDtOfJoinFF);
						//Id Of Approved & Not Approved Experience To Be Calculated... (Total)
						$ArrCombinedId=['0','1','2','3','4'];
						foreach($ArrExpDesig as $SingleExpDesig)
						{
							unset($ArrExpDesigF); unset($ArrCurrDesigId); unset($ArrCurrDtOfJoin);
							$ArrExpDesigF[]=$SingleExpDesig;
							
							foreach($ArrExpLvl as $SingleExpLvl)
							{
								$SqlTeacherAcadDesig="select DesigId, DtOfJoin from TeacherAcadDesig where TeacherId='$TeacherId' and CgId='$CgId' and LevelId='$SingleExpLvl' and DesigId='$SingleExpDesig' order by Id desc limit 1";
								$ResTeacherAcadDesig=fexecute($SqlTeacherAcadDesig);
								while($DataTeacherAcadDesig=farray_fetch($ResTeacherAcadDesig))
								{
									$ChkDesigId=get_val("select DesigId from TeacherAcadDesig where TeacherId='$TeacherId' and CgId='$CgId' and LevelId='$SingleExpLvl' order by Id desc limit 1","DesigId");
									$DesigIdA=$DataTeacherAcadDesig['DesigId'];
									if($DesigIdA==$ChkDesigId)
									{
										$ArrCurrDesigIdFF[]=$ArrCurrDesigId[]=$DesigIdA;
										$ArrCurrDtOfJoinFF[]=$ArrCurrDtOfJoin[]=$DataTeacherAcadDesig['DtOfJoin'];
									}
								}
							}
							
							$TotExp=CalculateExperience($TeacherId,$ArrExpLvl,$ArrExpDesigF,$ArrCombinedId,$ArrCurrDesigId,$ArrCurrDtOfJoin);
							?><td class="FExpT" style="color:green; text-align:center;"><b><? echo $TotExp; ?></b></td><?
						}
						
						$TotExp=CalculateExperience($TeacherId,$ArrExpLvl,$ArrExpDesig,$ArrCombinedId,$ArrCurrDesigIdFF,$ArrCurrDtOfJoinFF);
						?><td class="FExpT" style="color:green; text-align:center;"><b><? echo $TotExp; ?></b></td><?
					?>
					</tr>
					<?}?>
				</tbody>
			</table>
		</div>
	</div>
</div>