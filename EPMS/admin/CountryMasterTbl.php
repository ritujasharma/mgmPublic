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

<!-- <div class="col-md-12" style="padding-right: 0px!important;padding-left: 0px;">
<div class="col-md-12  table-responsive" style="border:0px;"> -->
	<table id="myTable" class="table table-hover">
		<thead>
			<tr>
				<th width="4%" style="text-align:center">Sr No.</th>
				<th width="10%" style="text-align:center">Country Code</th>
				<th width="10%">Country Name</th>
				<th width="10%" style="text-align:center">Home Country</th>
				<th width="10%" style="text-align:center">Active Status</th>
				<th width="10%" style="text-align:center">Action</th>
			</tr>
		</thead>
		<tbody>
			<?
			$count=0;
			$SqlFetch="select * from CtCountryMaster where CountryStat='1'";
			$ResFetch=fexecute($SqlFetch);
			while($GetFetch=farray_fetch($ResFetch))
			{
				extract($GetFetch);
				$AStat="No";
				if($CountryStat=="1")
				{
				   $AStat="Yes";
				}
				
				$HomeCntry="No";
				if($CountryHome=="1")
				{
				   $HomeCntry="Yes";
				}
				?>
				<tr>
					<td style="text-align:center"><?echo ++$count;?></td>
					<td style="text-align:center"><?echo $CountryCode;?></td> 
					 <td><?echo $CountryName;?></td>
					 <td style="text-align:center"><?echo $HomeCntry;?></td>
					 <td style="text-align:center"><?echo $AStat;?></td>
					 <td style="text-align:center">
					  <a href="#" onclick='return ajax_combo3("CountryMasterSave.php","#CountryFrm","#Country_display","",".body_overlay","edit_Cntry","<? echo $CountryId; ?>")'><i class="fa fa-pencil-square" aria-hidden="true" style="color:black;font-size:18px;"></i></a>
					  <!-- <b>|</b>
					  <a href="#" onclick='return ajax_combo3("CountryMasterSave.php","#CountryFrm","#Country_display","",".body_overlay","delete_Cntry","<? echo $CountryId; ?>")'><i class="fa fa-trash-o" aria-hidden="true" style="color:red;font-size:18px;"></i></a> -->
					  </td>
				</tr>
				<?
			}
			?>
		</tbody>
	</table>
<!-- </div>
</div> -->
