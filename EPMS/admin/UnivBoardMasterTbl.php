<?
if($UnivBoardType!='')
{
?>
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
<script>$(".abc").show();</script>
<table width="100%">
	<thead>
		<tr>
		<th width="4%" style="text-align:center">Sr No.</th>
		<??>
		<th><?if($UnivBoardType==2){echo "Board";}else{echo "University";}?> Name</th>
		<th style="text-align: center;"><?if($UnivBoardType==2){echo "Board";}else{echo "University";}?> Code</th>
		<th><?if($UnivBoardType==2){echo "Board";}else{echo "University";}?> Website</th>
		<th><?if($UnivBoardType==2){echo "Board";}else{echo "University";}?> Email</th>
		<th> Home <?if($UnivBoardType==2){echo "Board";}else{echo "University";}?></th>
		<th>Current Instance</th>
		<th style="text-align: center;">Action</th>
	</tr>
	</thead>
	<tbody>
		<?
			$Condition="";
			if($sel_cntry!='')
			{
				 $Condition=$Condition." and UnivBoardCountry='$sel_cntry'";
				if($sel_state!='')
				{
					 $Condition=$Condition." and UnivBoardState='$sel_state'";
					if($sel_district!='')
					{
						 $Condition=$Condition." and UnivBoardDist='$sel_district'";
					}
				}
			}
			$count=0;
			$SqlFetch="select * from UnivBoardMaster where UnivBoardType='$UnivBoardType' and UnivBoardStat='1' $Condition";
			$ResFetch=fexecute($SqlFetch);
			while($GetFetch=farray_fetch($ResFetch))
			{
				extract($GetFetch);
				$IsHome="No";
				if($UnivBoardIsHome==1)
				{
					$IsHome="Yes";
				}

				$IsInstance="No";
				if($UnivBoardCurrent==1)
				{
					$IsInstance="Yes";
				}
				?>
				<tr>
					<td style="text-align: center;"><?echo ++$count;?></td>
					<td><?echo $UnivBoardName;?></td>
					<td style="text-align: center;"><?echo $UnivBoardCode;?></td>
					<td><?echo $UnivBoardWeb;?></td>
					<td><?echo $UnivBoardEmail;?></td>
					<td style="text-align: center;"><?echo $IsHome;?></td>
					<td style="text-align: center;"><?echo $IsInstance;?></td>
					<td style="text-align:center">
					<a href="#" onclick='return ajax_combo3("UnivBoardMasterSave.php","#UnivFrm","#Univ_Display","",".body_overlay","edit_univ","<? echo $UnivBoardId; ?>");'><i class="fa fa-pencil-square" aria-hidden="true" style="color:black;font-size:18px;"></i></a>
					<? echo " <b>|</b> ";?>
					<a href="#" onclick='return ajax_combo3("UnivBoardMasterSave.php","#UnivFrm","#Univ_Display","",".body_overlay","del_univ","<? echo $UnivBoardId; ?>");'><i class="fa fa-trash-o" aria-hidden="true" style="color:red;font-size:18px;"></i></a>
					</td>
				</tr>
				<?
			}
			if($count==0)
			{
				?><tr><td style="text-align:center;color:red" colspan="7">No Records Found...!</td></tr><?
			}
		?>
	</tbody>
</table>
<?
}
?>