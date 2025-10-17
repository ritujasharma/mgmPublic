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
<!-- <div class="col-md-12">
<div class="col-md-12 col-md-offset-0 table-responsive" style="border:0px;">  -->
	<table id="myTable" class="table table-hover">
		 <thead>
			<tr>
				<th width="5%" style="text-align:center">Sr No.</th>
				<th width="10%" style="text-align:center">Minority Code</th>
				<th width="10%">Minority Name</th>
				<th width="10%">Minority Marathi Name</th>
				<th width="10%" style="text-align:center">Minority Type</th>
				<th width="10%" style="text-align:center">Active Status</th>
				<th width="10%" style="text-align:center">Action</th>
			</tr>
		</thead>
		<tbody>
			<?
			$count=0;
			if($MinorityTypeId!='')
			{
				 $SqlFetch="select * from MinorityMaster where MinorityTypeId='$MinorityTypeId' and MinorityStat='1'";
			}
			else
			{
				 $SqlFetch="SELECT * FROM `MinorityMaster` where MinorityStat='1'";
			}
			$ResFetch=fexecute($SqlFetch);
			while($GetFetch=farray_fetch($ResFetch))
			{
				extract($GetFetch);
				$AStat="No";
				if($MinorityStat=="1")
				{
				   $AStat="Yes";
				}
				$MinorityDesc=get_val("select CdDesc from codes where CdType='MIN_TYP' and CdId='$MinorityTypeId'","CdDesc");
				?>
				<tr>
					<td style="text-align:center"><?echo ++$count;?></td>
					<td style="text-align:center"><?echo $MinorityCode;?></td>
					<td><?echo $MinorityName;?></td>
					<td><?echo $MinorityNameM;?></td>
					<td style="text-align:center"><?echo $MinorityDesc;?></td>
					<td style="text-align:center"><?echo $AStat;?></td>
					<td style="text-align:center">
					<a href="#" onclick='return ajax_combo3("MinorityMasterSave.php","#MinForm","#Minority_display","",".body_overlay","edit_min","<? echo $MinorityId; ?>");'><i class="fa fa-pencil-square" aria-hidden="true" style="color:black;font-size:18px;"></i></a>
					<? echo " <b>|</b> ";?>
					<a href="#" onclick='return ajax_combo3("MinorityMasterSave.php","#MinForm","#Minority_display","",".body_overlay","del_min","<? echo $MinorityId; ?>");'><i class="fa fa-trash-o" aria-hidden="true" style="color:red;font-size:18px;"></i></a>
					</td>
				</tr>
			<?}
			?>
		</tbody>
	</table>
<!-- </div>
</div> -->