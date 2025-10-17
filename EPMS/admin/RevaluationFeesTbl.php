<style type="text/css">
	.tdclass{
		padding-top: 3px !important;
		padding-bottom: 3px !important;
	}
</style>
<div class="col-md-12">
<div class="row">
	<table id="myTable" class="table table-hover" style="margin-bottom:0px;">
		<thead>
		<tr style="background-color: #d8d6d4; color: Black;font-family:arial;">
			<td class="tdclass" width="5%" align="center">SrNo</td>
			<td class="tdclass" >Branch</td>
			<td class="tdclass" >Exam</td>
			<? 
			unset($CdId);
			unset($ArrCdDesc);
			$SqlCodes="SELECT CdId,CdDesc FROM `codes` WHERE `CdType`='REVAL' order by CdSeq asc";
			$resSqlCodes=fexecute($SqlCodes);
		    while ($dataresSqlCodes=farray_fetch($resSqlCodes)) 
		    {
		    	$ArrCdDesc[]=$CdDesc=$dataresSqlCodes['CdDesc'];
		    	$CdId[]=$dataresSqlCodes['CdId'];
		    	?>
		    	<input type="hidden" name="HiddenCdId[]" value="<? echo $dataresSqlCodes['CdId'];?>">
				<td align="center"><? echo $CdDesc;?></td><?
			}?>

		</tr>
		</thead>
		<tbody>
		<? 
		$SnSrNo=GetSnSrNo($sel_session);
		$SqlBranch="select CfBrId, branch_name from " . TABLE_BRANCH . " where CfCoId='$sel_course' and CfCoId!=''";
		$resBranch=fexecute($SqlBranch);
		while ($dataresBranch=farray_fetch($resBranch)) 
		{
			
			$sel_branch=$dataresBranch['CfBrId'];
			$branch_name=$dataresBranch['branch_name'];
			$SqlSem="select EmName, EmId from " . TABLE_EXAMS . " where CfCoId='$sel_course' and CfBrId='$sel_branch'";
			$resSqlSem=fexecute($SqlSem);
			$counter=1;
			while ($dataSem=farray_fetch($resSqlSem)) 
			{
				$EmId=$dataSem['EmId'];
				$EmName=$dataSem['EmName'];
				?>
				<tr>
					<td align="center"> <?echo $counter++;?></td>
					<td> <? echo $branch_name;?></td>
					<td> <? echo $EmName;?></td>
					<? 
					foreach ($CdId as $key => $Feeshead) 
					{
						$textname="TextFess_".$EmId."_".$Feeshead;
						$nameplaceholder=$ArrCdDesc[$key]. " Fees";
						$Fees=get_val("select RevalFees from RevalFeesMaster where SnNo='$sel_session' and SnSrNo='$SnSrNo' and ExmId='$ExmId' and EmId='$EmId' and RevalFeeType='$Feeshead' and EntryStat='1' limit 1","RevalFees");
						?>
						<td align="center"><input type="text" name="<? echo $textname;?>" placeholder="<? echo $nameplaceholder?>" onkeypress="return isNumber(event)" value="<? echo $Fees;?>"></td><?
					}?>
				</tr>
			</tbody>
				<input type="hidden" name="ArrEmId[]" value="<? echo $EmId;?>"> <?
			}
		
		}


		
		?>
		
	</table>
</div>
</div>