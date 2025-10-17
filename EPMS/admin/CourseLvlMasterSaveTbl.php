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
			<th width="10%" style="text-align:center">Sr No.</th>
			<th width="10%" style="text-align:center">Level Code</th>
			<th width="10%">Level Name</th>
			<th width="10%">Level Description</th>
			<th width="10%" style="text-align:center">Level Sequence</th>
			<th width="10%" style="text-align:center">Current Status</th>
			<th width="10%" style="text-align:center">Compulsary Status</th>
			<th width="10%" style="text-align:center">Action</th>
		</tr>
	</thead>
	<tbody>
		<?
			$count=0;
			$SqlFetch="select * from CtCourseLevel";
			$ResFetch=fexecute($SqlFetch);
			while($GetFetch=farray_fetch($ResFetch))
			{
				extract($GetFetch);
				$CAStat="No";
				if($AlwCrntAcad=="1")
				{
				   $CAStat="Yes";
				}
				$CompStat="No";
				if($AlwCrntAcadCompl=="1")
				{
				   $CompStat="Yes";
				}
				?>
				<tr>
					<td style="text-align:center"><?echo ++$count;?></td>
					 <td style="text-align:center"><?echo $LevelCode;?></td>
					 <td><?echo $LevelName;?></td> 
					 <td><?echo $LevelDesc;?></td>
					 <td style="text-align:center"><?echo $LevelSeq;?></td>
					 <td style="text-align:center"><?echo $CAStat;?></td>
					 <td style="text-align:center"><?echo $CompStat;?></td>
					 <td style="text-align:center">
					  <a href="#" onclick='return ajax_combo3("CourseLvlMasterSave.php","#CoLvlfrm","#CoLvl_display","",".body_overlay","edit_colvl","<? echo $LevelId; ?>")'><i class="fa fa-pencil-square" aria-hidden="true" style="color:black;font-size:18px;"></i></a>
					  <b>|</b>
					  <a href="#" onclick='return ajax_combo3("CourseLvlMasterSave.php","#CoLvlfrm","#CoLvl_display","",".body_overlay","dlt_colvl","<? echo $LevelId; ?>")'><i class="fa fa-trash-o" aria-hidden="true" style="color:red;font-size:18px;"></i></a>
					  </td>
				</tr>
				<?

			}
		?>
	</tbody>
</table>