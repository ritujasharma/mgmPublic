<style type="text/css">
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
</style>
<div class="table-responsive">
	<div class="wrap">
		<table class="table mytable table-hover" style="margin-bottom:0px;">
			<thead>
				<tr style="background-color: #d8d6d4; color: Black;font-family:arial;">
					<th width="05%" style="padding-left:05px;">No.</th>
					<th width="20%" style="padding-left:05px;">Session Year</th>
					<th width="25%" style="padding-left:05px;">Session Name</th>
					<th width="20%" style="padding-left:05px;">Admission Status</th>
					<th width="20%" style="padding-left:05px;">Session Status</th>
					<th width="10%" style="text-align:center;">Action</th>
				</tr>
			</thead>
			<tbody>
			<? 
				$query = "select * from Sessions";
				$result =fexecute($query);
				$m_cnt=0;
				while ($data = farray_fetch($result))
				{
					$SnNo=$data['SnNo'];
					$SnYear=$data['SnYear'];
					$SnCode=$data['SnCode'];
					$SnName=$SnName=$data['SnName'];
					$SnStatus=$data['SnStatus'];
					if( $SnStatus=='O'){  $SnStatus="OPEN"; }else{  $SnStatus="CLOSE";}

					$SnAdmStat=$data['SnAdmStat'];
					if( $SnAdmStat=='1'){  $SnAdmStat="OPEN"; }else{  $SnAdmStat="CLOSE";}
			?>
					<tr>
						<td style="padding-left:05px;"><? echo ++$m_cnt;?></td>
						<td style="padding-left:05px;"><? echo $SnYear;?></td>
						<td style="padding-left:05px;"><? echo $SnName;?></td>
						<td style="padding-left:05px;"><? echo $SnAdmStat;?></td>
						<td style="padding-left:05px;"><? echo $SnStatus;?></td>
						<td style="text-align:center;">
							<a href="#" onclick='ajax_combo3("SessionMasterSave.php","#sessions","#ShowList","",".body_overlay","EditSession","<? echo $SnNo; ?>"); ajax_combo3("SessionMasterSave.php","#sessions","#session_status","",".body_overlay","session_status_edit");'><i class="fa fa-pencil-square" aria-hidden="true" style="color:black;font-size:18px;"></i></a>
							<? echo " <b>|</b> ";?>
						<a href="#" onclick="return del_sess(<?echo $SnNo; ?>);"><i class="fa fa-trash-o" aria-hidden="true" style="color:red;font-size:18px;"></i></a>
						</td>
					</tr> 
			<? } ?>
			</tbody>
		</table>
	</div>
</div>
	