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
		<th width="10%" style="text-align:center">Sr No.</th>
		<th width="60%">Language Name</th>
		<th width="10%" style="text-align:center">Home Language</th>
		<th width="10%" style="text-align:center">Active Status</th>
		<th width="10%" style="text-align:center">Action</th>
	</tr>
</thead>
<tbody>
<?
$count=0;
$SqlFetch="select * from LanguageMaster where LangStat='1'";
$ResFetch=fexecute($SqlFetch);
while($GetFetch=farray_fetch($ResFetch))
{
	extract($GetFetch);
	$AStat="No";
	if($LangStat=="1")
	{
	   $AStat="Yes";
	}
	
	$IsHomeLang="No";
	if($LangHome==1)
	{
		$IsHomeLang="Yes";
	}
	?>
	<tr>
		  <td style="text-align:center"><?echo ++$count;?></td>
		  <td><?echo $LangName;?></td>
		  <td style="text-align:center"><?echo $IsHomeLang;?></td>
		  <td style="text-align:center"><?echo $AStat;?></td>
		  <td style="text-align:center">
		  <a href="#" onclick='return ajax_combo3("LanguageSave.php","#myform","#Lang_display","",".body_overlay","edit_lang","<? echo $LangId; ?>")'><i class="fa fa-pencil-square" aria-hidden="true" style="color:black;font-size:18px;"></i></a>
		  <b>|</b>
		  <a href="#" onclick='return ajax_combo3("LanguageSave.php","#myform","#Lang_display","",".body_overlay","delete_lang","<? echo $LangId; ?>")'><i class="fa fa-trash-o" aria-hidden="true" style="color:red;font-size:18px;"></i></a>
		  </td>
	</tr>
	<?
}
	if($count==0)
	{
		?><tr><td style="text-align:center;color:red" colspan="4">No Records Found...!</td></tr><?
	}
?>

</tbody>
</table>
<!-- </div>
</div> -->