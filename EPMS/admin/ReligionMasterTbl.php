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
<?php 
$SqlCatMaster = "SELECT CatId, CONCAT(CatCode, ' - ' , CatName) AS CatName FROM CtCatMaster WHERE IsActive='1' ORDER BY CatSeq";
$ResCatMaster = fexecute($SqlCatMaster);
while($RowCatMaster = farray_fetch_assoc($ResCatMaster))
{
	extract($RowCatMaster);
	$ArrCat[$CatId] = $CatName;
}
?>
<!-- <div class="col-md-12" style="padding-right: 0px!important;padding-left: 0px;">
<div class="col-md-12  table-responsive" style="border:0px;"> -->
	<table id="myTable" class="table table-hover">
		<thead>
			<tr>
				<th width="10%" style="text-align:center">Sr No.</th>
				<th width="20%">Religion Name</th>
				<th width="20%">Religion Name in Marathi</th>
				<?php if (PARAM_CONFIG_MODE == 'SRTMU') { ?><th width="20%">Category Name</th><?php } ?>
				<th width="10%" style="text-align:center">Active Status</th>
				<th width="10%" style="text-align:center">Action</th>
			</tr>
		</thead>
		<tbody>
			<?
			$count=0;
			$SqlFetch="select * from ReligionMaster where ReligionStat='1'";
			$ResFetch=fexecute($SqlFetch);
			while($GetFetch=farray_fetch($ResFetch))
			{
				extract($GetFetch);
				$AStat="No";
				if($ReligionStat=="1")
				{
				   $AStat="Yes";
				}?>
				<tr>
					<td style="text-align:center"><?echo ++$count;?></td>
					 <td><?echo $ReligionName;?></td>
					 <td><?echo $ReligionNameM;?></td> 
					 <?php if (PARAM_CONFIG_MODE == 'SRTMU') { ?>
					 	<td>
					 		<?php
					 			$ExpCat = array_filter(explode('|',$Category));
					 			foreach ($ExpCat as $Index => $CatId) 
					 			{
					 				echo $ArrCat[$CatId].'<br>';
					 			}
					 		?>
					 	</td>
					 <?php } ?>
					 <td style="text-align:center"><?echo $AStat;?></td>
					 <td style="text-align:center">
					  <a href="#" onclick='return ajax_combo3("ReligionMasterSave.php","#ReligionFrm","#Religion_display","",".body_overlay","edit_Rel","<? echo $ReligionId; ?>")'><i class="fa fa-pencil-square" aria-hidden="true" style="color:black;font-size:18px;"></i></a>
					  <b>|</b>
					  <a href="#" onclick='return ajax_combo3("ReligionMasterSave.php","#ReligionFrm","#Religion_display","",".body_overlay","delete_Rel","<? echo $ReligionId; ?>")'><i class="fa fa-trash-o" aria-hidden="true" style="color:red;font-size:18px;"></i></a>
					  </td>
				</tr>
				<?
			}
			?>
		</tbody>
	</table>
<!-- </div>
</div> -->
