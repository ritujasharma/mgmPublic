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
				<th  style="text-align:center">Sr No.</th>
				<th>College Type</th>
				<th style="text-align:center">Sequence</th>
				<th  style="text-align:center">Active Status</th>
				<th  style="text-align:center">Action</th>
			</tr>
		</thead>
		<tbody>
			<?
			$count=0;
			$SqlFetch="select * from CtCoType where CoTypeStat='1'";
			$ResFetch=fexecute($SqlFetch);
			while($GetFetch=farray_fetch($ResFetch))
			{
				extract($GetFetch);
				$AStat="No";
				if($CoTypeStat=="1")
				{
				   $AStat="Yes";
				}
				?>
				<tr>
					<td style="text-align:center"><?echo ++$count;?></td>
					 <td><?echo $CoType;?></td>
					 <td style="text-align:center"><?echo $CoSeq;?></td> 
					 <td style="text-align:center"><?echo $AStat;?></td>
					  <td style="text-align:center">
					  <a href="#" onclick='return ajax_combo3("CoTypeMasterSave.php","#CoTypeFrm","#CoTyp_display","",".body_overlay","edit_cotyp","<? echo $CTypeId; ?>")'><i class="fa fa-pencil-square" aria-hidden="true" style="color:black;font-size:18px;"></i></a>
					  <b>|</b>
					  <a href="#" onclick='return ajax_combo3("CoTypeMasterSave.php","#CoTypeFrm","#CoTyp_display","",".body_overlay","dlt_cotyp","<? echo $CTypeId; ?>")'><i class="fa fa-trash-o" aria-hidden="true" style="color:red;font-size:18px;"></i></a>
					  </td>
				</tr>
				<?
			}
			?>
		</tbody>
</table>