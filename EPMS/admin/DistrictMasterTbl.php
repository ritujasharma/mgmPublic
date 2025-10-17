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
<? if($sel_division!="")
{?>
<script>$(".abc").show();</script>
<table id="myTable" class="table table-hover">
	<thead>
			<tr>
				<th width="4%" style="text-align:center">No.</th>
				<th width="10%" style="text-align:center">District Code</th>
				<th width="10%">District Name</th>
				<th width="10%" style="text-align:center">Home District</th>
				<th width="10%" style="text-align:center">Active Status</th>
				<th width="10%" style="text-align:center">Action</th>
			</tr>
		</thead>
		<tbody>
			<?
			$count=0;
			if($sel_division!='')
			{
				$SqlFetch = "select * from ". TABLE_DISTRICTS ." where CfDivId='$sel_division' and DsStat='1'";
			}
			else{
				$SqlFetch = "select * from ". TABLE_DISTRICTS ." where DsStat='1'";
			}
			
			$ResFetch =fexecute($SqlFetch);
			while($GetFetch=farray_fetch($ResFetch))
			{
				extract($GetFetch);
				$AStat="No";
				if($DsStat=="1")
				{
				   $AStat="Yes";
				}
				$DsHomeStat="No";
				if($DsHome=="1")
				{
					$DsHomeStat="Yes";
				}
				?>
				<tr>
					<td style="text-align:center"><?echo ++$count;?></td>
					 <td style="text-align:center"><?echo $DsCode;?></td>
					 <td ><?echo $DsName;?></td> 
					 <td style="text-align:center"><?echo $DsHomeStat;?></td> 
					 <td style="text-align:center"><?echo $AStat;?></td>
					  <td style="text-align:center">
					  <a href="#" onclick='return ajax_combo3("DistrictMasterSave.php","#DistFrm","#Dist_display","",".body_overlay","edit_dist","<? echo $CfDsId; ?>")'><i class="fa fa-pencil-square" aria-hidden="true" style="color:black;font-size:18px;"></i></a>
					  <!-- <b>|</b>
					  <a href="#" onclick='return ajax_combo3("DistrictMasterSave.php","#DistFrm","#Dist_display","",".body_overlay","dlt_dist","<? echo $CfDsId; ?>")'><i class="fa fa-trash-o" aria-hidden="true" style="color:red;font-size:18px;"></i></a> -->
					  </td>
				</tr>
				<?
			}
			if($count==0)
			{
				?><tr><td style="text-align:center;color:red" colspan="5">No Records Found...!</td></tr><?
			}
			?>
		</tbody>
</table>
<?}?>