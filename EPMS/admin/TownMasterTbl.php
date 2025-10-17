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
<?
if($sel_district!=''){?>
<script>$(".abc").show();</script>

<table id="myTable" class="table table-hover">
	 <thead>
		<tr>
			<th width="10%" style="text-align:center">No.</th>
			<th width="10%" >District Name</th>
			<th width="10%"  style="text-align:center">Town Code</th>
			<th width="10%"  style="text-align:left">Town Name</th>
			<th width="10%"  style="text-align:center">Active Status</th>
			<th width="10%"  style="text-align:center">Action</th>
		</tr>
	</thead>
	<tbody>
		<?
		$count=0;
		if($sel_district!='')
		{
		   $SqlFetch="select * from ". TABLE_TOWNS ." where CfTnDsId='$sel_district' and TnStat='1'";
		}
		else{
		   $SqlFetch="select * from ". TABLE_TOWNS ." where CfTnDsId!='' and TnStat='1'";
		}
		$ResFetch=fexecute($SqlFetch);
		while($GetFetch=farray_fetch($ResFetch))
		{
			extract($GetFetch);
			$DistName=get_val("select DsName from " . TABLE_DISTRICTS . " where CfDsId='$CfTnDsId'","DsName");
			$AStat="No";
			if($TnStat=="1")
			{
			   $AStat="Yes";
			}
		
		?>
		<tr>
		<td style="text-align:center"><?echo ++$count;?></td>
		 <td><?echo $DistName;?></td>
		 <td style="text-align:center"><?echo $TnCode;?></td>
		 <td style="text-align:left"><?echo $TnName;?></td>
		 <td style="text-align:center"><?echo $AStat;?></td>
		 <td style="text-align:center">
			<a href="#" onclick='return ajax_combo3("TownMasterSave.php","#TownFrm","#Town_display","",".body_overlay","edit_town","<? echo $CfTnId; ?>");'><i class="fa fa-pencil-square" aria-hidden="true" style="color:black;font-size:18px;"></i></a>
			<? echo " <b>|</b> ";?>
			<a href="#" onclick='return ajax_combo3("TownMasterSave.php","#TownFrm","#Town_display","",".body_overlay","delete_town","<? echo $CfTnId; ?>");'><i class="fa fa-trash-o" aria-hidden="true" style="color:red;font-size:18px;"></i></a>
		</td>
		</tr>
	<?}?>
	</tbody>
</table>
<? } ?>