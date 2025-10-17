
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
if($sel_cource != ""){
	echo "OK";
}
else {
	echo "NOT OK";
}

?>
<!-- <div class="col-md-12">
<div class="col-md-12 col-md-offset-0 table-responsive" style="border:0px;"> -->
<table id="myTable" class="table table-hover">
 <thead>
	<tr>
		<th width="5%" style="text-align:center">Sr No.</th>
		<th width="10%" style="text-align:center"> uniqe id</th>
		<th width="10%" style="text-align:center"> name</th>
		<th width="10%" style="text-align:center"> action</th>
	</tr>
</thead>
<tbody>
<?
$count=0;

//while condition
//$SqlFetch="select * from tabstuacademic where StuAcadCoId = '$sel_cource' AND StuStat = '1' ";

//join condition
$SqlFetch = "select distinct(a.StuUniqId), a.StuFirstNameEng, a.StuMidNameEng, a.StuLastNameEng, a.StuGender, a.StuBirthDate, a.EntryStat, a.RejectStat, a.StuWrkFlwMode from TabStuPersonal as a inner join TabStuAcademic as b on a.StuUniqId=b.StuUniqId and a.StuStat=b.StuStat and a.StuStat='1' and b.StuAcadCoId='$sel_cource' and b.StuStat='1'";

$ResFetch=fexecute($SqlFetch);
while($GetFetch=farray_fetch($ResFetch))
{
	extract($GetFetch);
	?>
	<tr>
	<td style="text-align:center"><?echo ++$count;?></td>
		<!-- using while condition 
 		<?
 		$SqlFetch2="select * from tabstupersonal where StuUniqId = '$StuUniqId' AND StuStat = '1' ";
		$ResFetch2=fexecute($SqlFetch2);
		while($GetFetch2=farray_fetch($ResFetch2))
		{
			extract($GetFetch2);
		?>

	 	<td style="text-align:center"><?echo $StuFirstNameEng.' '. $StuMidNameEng. ' '. $StuLastNameEng;?></td>
	 	<? } ?>
		--> 
		<td style="text-align:center"><?echo $StuUniqId ?> </td>
		<td style="text-align:center"><?echo $StuFirstNameEng.' '. $StuMidNameEng. ' '. $StuLastNameEng;?></td>

	<td style="text-align:center">
		<a href="#" onclick='return ajax_combo3("FeesManagerSave.php","#FeeManager","#cource_display","",".body_overlay","edit_cource","<? echo $StuUniqId; ?>");'><i class="fa fa-pencil-square" aria-hidden="true" style="color:black;font-size:18px;"></i></a>
		<? echo " <b>|</b> ";?>
		<a href="#" onclick='return ajax_combo3("FeesManagerSave.php","#FeeManager","#cource_display","",".body_overlay","delete_cource","<? echo $StuUniqId; ?>");'><i class="fa fa-trash-o" aria-hidden="true" style="color:red;font-size:18px;"></i></a>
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