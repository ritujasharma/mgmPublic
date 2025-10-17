<?extract($_POST);?>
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
<?
 if($sel_state!='')
 {
?>
<script>$(".abc").show();</script>
<table id="myTable" class="table table-hover">
 <thead>
	<tr>
		<th width="4%" style="text-align:center">Sr No.</th>
		<th width="10%" style="text-align:center">Division Code</th>
		<th width="10%">Division Name</th>
		<th width="10%" style="text-align:center">State</th>
		<th  width="10%"style="text-align:center">Active Status</th>
		<th  width="10%" style="text-align:center">Action</th>
	</tr>
</thead>
<tbody>
<?
$count=0;
if($sel_cntry!='' and $sel_state!='')
{
	 $SqlFetch="select * from CfDivision where StateId='$sel_state' and DivStat='1'";
}
else
{
	  $SqlFetch=" ";
}
$ResFetch=fexecute($SqlFetch);
while($GetFetch=farray_fetch($ResFetch))
{
	extract($GetFetch);
	$StateName=get_val("select StateName from CtState where StateId='$StateId'","StateName");
	$AStat="No";
	if($DivStat=="1")
	{
	   $AStat="Yes";
	}
	?>
	<tr>
	<td style="text-align:center"><?echo ++$count;?></td>
	<td style="text-align:center"><?echo $DivCode;?></td>
	 <td><?echo $DivName;?></td>
	 <td style="text-align:center"><?echo $StateName;?></td>
	 <td style="text-align:center"><?echo $AStat;?></td>
	  <td style="text-align:center">
		<a href="#" onclick='return ajax_combo3("DivisionMasterSave.php","#divForm","#Div_display","",".body_overlay","edit_div","<? echo $DivId; ?>");'><i class="fa fa-pencil-square" aria-hidden="true" style="color:black;font-size:18px;"></i></a>
		<?// echo " <b>|</b> ";?>
	<!-- 	<a href="#" onclick='return ajax_combo3("DivisionMasterSave.php","#divForm","#Div_display","",".body_overlay","delete_div","<? echo $DivId; ?>");'><i class="fa fa-trash-o" aria-hidden="true" style="color:red;font-size:18px;"></i></a> -->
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
<? } ?>
<!-- </div>
</div> -->