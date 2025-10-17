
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
<div class="col-md-12 col-md-offset-0 table-responsive" style="border:0px;"> -->
<table id="myTable" class="table table-hover">
 <thead>
	<tr>
		<th width="5%" style="text-align:center">Sr No.</th>
		<th width="10%" style="text-align:center">State Code</th>
		<th width="10%">State Name</th>
		<th width="10%" style="text-align:center">Country Name</th>
		<th width="10%" style="text-align:center">Home State</th>
		<th width="10%" style="text-align:center">Active Status</th>
		<th width="10%" style="text-align:center">Action</th>
	</tr>
</thead>
<tbody>
<?
$count=0;
if($sel_cntry!='')
{
 $SqlFetch="select * from CtState where CountryId='$sel_cntry' and StateStat='1'";
}
else{
 $SqlFetch="select * from CtState where StateStat='1'";
}
$ResFetch=fexecute($SqlFetch);
while($GetFetch=farray_fetch($ResFetch))
{
	extract($GetFetch);
	$CountryName=get_val("select CountryName from CtCountryMaster where CountryId='$CountryId'","CountryName");
	$AStat="No";
	if($StateStat=="1")
	{
	   $AStat="Yes";
	}

	$StatHomeStat="No";
	if($StateHome=="1")
	{
		$StatHomeStat="Yes";
	}
	?>
	<tr>
	<td style="text-align:center"><?echo ++$count;?></td>
	<td style="text-align:center"><?echo $StateCode;?></td>
	 <td><?echo $StateName;?></td>
	 <td style="text-align:center"><?echo $CountryName;?></td>
	 <td style="text-align:center"><?echo $StatHomeStat;?></td> 
	 <td style="text-align:center"><?echo $AStat;?></td>
	  <td style="text-align:center">
		<a href="#" onclick='return ajax_combo3("StateMasterSave.php","#StateForm","#State_display","",".body_overlay","edit_state","<? echo $StateId; ?>");'><i class="fa fa-pencil-square" aria-hidden="true" style="color:black;font-size:18px;"></i></a>
		<? //echo " <b>|</b> ";?>
		<!-- <a href="#" onclick='return ajax_combo3("StateMasterSave.php","#StateForm","#State_display","",".body_overlay","delete_state","<? echo $StateId; ?>");'><i class="fa fa-trash-o" aria-hidden="true" style="color:red;font-size:18px;"></i></a> -->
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
<!-- </div>
</div> -->