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
<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
	<div class="col-md-6 col-md-offset-3">
		<?
			$query = "SELECT * FROM " . TABLE_SUP_FACULTY . " where EntryStat='1'";
			$result = fexecute($query);
		?>
	<div class="table-responsive">
		<table id="myTable" class="table table-hover">
		<thead>
			 <tr style="background-color: #d8d6d4; color: Black;font-family:arial;">
				<th width="10%" style="padding-left:05px;">No.</th>
				<th width="25%" style="padding-left:05px;">Super Faculty Code</th>
				<th width="50%" style="padding-left:05px;">Super Faculty Name</th>
				<th width="15%" style="text-align:center;">Action</th>
			 </tr>
		</thead>
		<tbody>
		<?php
		$m_count=0;
		while($rows=farray_fetch($result))
		{
			$SFcId=$rows['SFacId'];
			$SFcCode=$rows['SFacCode'];
			$SFcDesc=$rows['SFacName'];
			$m_count++;
			?>
			<tr>
				<td width="10%" style="padding-left:05px;"><?php echo $m_count; ?></td>
				<td width="25%" style="padding-left:05px;"><?php echo $SFcCode; ?></td>
				<td width="50%" style="padding-left:05px;"><?php echo $SFcDesc;?></td>
				<td width="15%" style="text-align:center;">
					<a href="#" onclick='return ajax_combo3("AjaxSaveSuperFac.php","#fc_master","#fac_display","",".body_overlay","edit_sfac","<? echo $SFcId; ?>");'><i class="fa fa-pencil-square" aria-hidden="true" style="color:black;font-size:18px;"></i></a>
					<? echo " <b>|</b> ";?>
					<a href="#" onclick='return ajax_combo3("AjaxSaveSuperFac.php","#fc_master","#fac_display","",".body_overlay","delete_sfac","<? echo $SFcId; ?>");'><i class="fa fa-trash-o" aria-hidden="true" style="color:black;font-size:18px;"></i></a>
				</td>
			</tr>
		<?php } ?>
		</tbody>
		</table>
	</div>
</div>