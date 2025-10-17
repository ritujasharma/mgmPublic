<?php
if (PARAM_CONFIG_MODE == 'BATU') { $SeatNoCation = 'Unique No.'; }
else{ $SeatNoCation = 'Seat No.'; }
if($ExmId!='')
{
	$SqlStudFMarks="select * from ExamForms where ExmId='$ExmId' and EfStrId='$sel_branch' and EfEmId='$EmId' and EfCgId='$sel_college' and SnNo='$sel_session' and EfResult='F' order by EfRgId";
	$ResStudFMarks=fexecute($SqlStudFMarks);
	while($GetStudFMarks=farray_fetch($ResStudFMarks))
	{
		extract($GetStudFMarks);
		$ArrRgNo[]=$EfRgId;
		$ArrSeatNo[]=$EfRollNo;
		$ArrAprSub[]=$EfAprEsId;
		$ArrPassSub[]=$EfPasEsId;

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
		
		$PipeArrOfFailSub[]="|".implode("|",$ArrOfFailSub)."|";
	}

	?>
	<table class="table">
		<thead>
			<th>Sr No</th>
			<th>Candidate Name </th>
			<th>PRN No.</th>
			<th><?php echo $SeatNoCation; ?></th>
			<th>Fail Subject List </th>
		</thead>
		<tbody>

			<?
			foreach ($ArrRgNo as $key1 => $DataRg) 
			{

				$Queryicrregnforms="select concat(Name,' ',Father,' ',CfLastName) as FullName, FullName as FullNameSsuhs,CfIsProv from icrregnforms where RgNo='$DataRg' limit 1";
				$ResQueryicrregnforms=fexecute($Queryicrregnforms);
				$DataQueryicrregnforms=farray_fetch($ResQueryicrregnforms);
				$StudName=$DataQueryicrregnforms['FullName'];
				$CfIsProv=$DataQueryicrregnforms['CfIsProv'];
				
				if(PARAM_CONFIG_MODE=='SSUHS'){
					$StudName=$DataQueryicrregnforms['FullNameSsuhs'];
				}
				$PROV_PRN_IDENTIFIER='';

				if(SHOW_PROV_PRN_IDENTIFIER=='True' and $CfIsProv=='Y')
				{
					$PROV_PRN_IDENTIFIER=PROV_PRN_IDENTIFIER;
				}
				//$PipeArrOfFailSub[]="|".implode("|",$ArrOfFailSub)."|";
				$ArrOfFSubjects=array_filter(explode("|",$PipeArrOfFailSub[$key1]));
				?>
				<tr>
					<td><?= ++$count; ?></td>
					<td><?= $StudName; ?></td>
					<td><?= $PROV_PRN_IDENTIFIER.$DataRg; ?></td>
					<td><?= $ArrSeatNo[$key1]; ?></td>
					<td><?php 
						foreach ($ArrOfFSubjects as $key => $value) {
							echo $value."<br>";
						}
						?>
					</td>
				</tr>
				<?
			}
			?>
		</tbody>
	</table>
	<?
}
if ($count == '' or $count == 0) 
{
   ?>
   <h6 class="text-center">No Data Found...!</h6>
   <script>
    $(".exlbtn").attr("disabled","disabled");
   </script>
   <?
}