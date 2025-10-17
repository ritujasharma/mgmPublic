<style>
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
.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;display: none;}
.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
<table id="myTable" class="table table-hover">
	<thead>
		<tr>
			<th style="text-align:center">Sr No.</th>
			<th>Head Name</th>
			<th>Head Code</th>
			<th style="text-align:center">Head Order</th>
			<th>Head Type</th>
			<th>Head For</th>
			<th style="text-align:center">Status</th>
			<th style="text-align:center">Action</th>
		</tr>
	</thead>
	<tbody>
		<?
		$count=0;
		$SqlFetch="select * from ExamFeesHead where HeadStat='1'";
		$ResFetch=fexecute($SqlFetch);
		while ($GetFetch=farray_fetch($ResFetch)) 
		{
			extract($GetFetch);
			$AStat="No";
			if($HeadStat=="1")
			{
			   $AStat="Yes";
			}
			//$GetHeadType=get_val("select CdDesc from codes where CdType='HeadType' and CdId='$HeadType'","CdDesc");
			$ArrHeadType=array_filter(explode("|", $HeadType));
			$ArrHeadFormType=array_filter(explode("|", $HeadFormType));
			?>
			<tr>
				<td style="text-align:center"><?echo ++$count;?></td>
				<td ><?echo $HeadName;?></td>
				<td><?echo $HeadCode;?></td>
				<td style="text-align:center"><?echo $HeadOrder;?></td>
				<td>
					<?
					foreach ($ArrHeadType as $key => $value) 
					{
						$GetHeadType=get_val("select CdDesc from codes where CdType='HeadType' and CdId='$value'","CdDesc");
						echo $GetHeadType."<br>" ;
					}
					?>
				</td>
				<td>
					<?foreach ($ArrHeadFormType as $key2 => $value2) 
						{
							$GetHeadFormType=get_val("select CdDesc from codes where CdType='FormType' and CdId='$value2'","CdDesc");
							echo $GetHeadFormType ."<br>" ;
						}?>
				</td>
				<td style="text-align:center"><?echo $AStat;?></td>
				<td style="text-align:center">
				  <a href="#" onclick='return ajax_combo3("FeeHeadMasterSave.php","#FeeHeadFrm","#FeeHead_display","",".body_overlay","edit_Fees","<? echo $HeadId; ?>")'><i class="fa fa-pencil-square" aria-hidden="true" style="color:black;font-size:18px;"></i></a>
				  <?$IsDepend = ReferentialIntegrity('AdmFeeStructure','AdmFeeHead','AdmFeeHead',$HeadId,'1',' and AdmFeeStat="1" and EntryStat="E"');?>
				  <?if($IsDepend=="False"){?>
				  <b>|</b>
				  <a href="#" onclick='return ajax_combo3("FeeHeadMasterSave.php","#FeeHeadFrm","#FeeHead_display","",".body_overlay","delete_Fees","<? echo $HeadId; ?>")'><i class="fa fa-trash-o" aria-hidden="true" style="color:red;font-size:18px;"></i></a>
				  <?}?>
		  		</td>
			</tr>
			<?
			//print_r($ArrHeadType);
		}

		?>
	</tbody>
</table>