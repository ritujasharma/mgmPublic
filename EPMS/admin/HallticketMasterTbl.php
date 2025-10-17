	<style>
					  tr:hover {
							  background-color: #b9b9bb;
							}
					</style>
					<table id="myTable" class="table" style="font-size:13px;">
						<thead>
							<tr>
								<th style="text-align:center;">Sr.No.</th>
								<th style="text-align:left;">HallTicket Name</th>
								<th style="text-align:left;">HallTicket Orientation</th>
								<th style="text-align:left;">HallTicket Remark</th>
								<th style="text-align:center;">Action</th>
							</tr>
						</thead>
						<tbody>
						<?
						// $TblArr=array('TabStuAcademic','TabStuAddress','TabStuBank','TabStuDocument','TabStuExtraInfo','TabStuGuardInfo','TabStuProfSign','TabStuQualification','TabStuReservation');
						// echo $Sql="SELECT StuId,StuUniqId FROM `TabStuPersonal` ";// where StuStat='1'
						// $Res=fexecute($Sql);
						// while($data=farray_fetch($Res))
						// {
						// 	extract($data);
						// 	echo $StuId;
						// 	foreach($TblArr as $Tbl)
						// 	{
						// 		$Upd="update ".$Tbl." set StuId='$StuId' where StuUniqId='$StuUniqId' and StuId is NULL";
						// 		$ResUpd=fexecute($Upd);
						// 	}
						// 	$Upd="update icrregnforms set StuId='$StuId' where uniq_id='$StuUniqId' and StuId is NULL";
						// 	$ResUpd=fexecute($Upd);
						// }
						// echo $Sql="select EmId,FormNo from icrregnforms where EmId!='0' ";
						// $Res=fexecute($Sql);
						// while($data=farray_fetch($Res))
						// {
						//   extract($data); 
						//   $StrId=get_val("select CfBrId from Exams where EmId='$EmId' limit 1","CfBrId");
						//   $StrCode=get_val("SELECT branch_code FROM `branch` where CfBrId='$StrId' limit 1","branch_code");
						//   echo $Upd="update icrregnforms set Branch='$StrCode' where FormNo='$FormNo' limit 1";echo "<br>";
						//   //$ResUpd=fexecute($Upd);
						// }
						$SqlMarkSheetMaster="select * from HallticketMaster where HallticketStat='1'";
						$ResMarkSheetMaster=fexecute($SqlMarkSheetMaster);
						while($GetMarkSheetMaster=farray_fetch($ResMarkSheetMaster))
						{
							extract($GetMarkSheetMaster);
							$HtOrientName=get_val("select CdDesc from codes where CdType='ORIEN' and CdId='$HallticketOrient' limit 1","CdDesc");
							?>
							<tr>
								<td style="text-align:center;"><? echo ++$Counter; ?></td>
								<td style="text-align:left;"><? echo $HallticketName; ?></td>
								<td style="text-align:left;"><? echo $HtOrientName; ?></td>
								<td style="text-align:left;"><? echo $HallticketRmk; ?></td>
								<td style="text-align:center;">
									<a href="HallticketConfig.php?HallticketId=<? echo $HallticketId; ?>"><i class="fa fa-pencil" aria-hidden="true" style="color:green;font-size:15px;padding-right:2px;"></i><b>|<b>
									<a href="#"><i class="fa fa-trash-o" aria-hidden="true" style="color:red;font-size:15px;padding-left:2px;"  onclick='ajax_combo3("HallticketConfigSave.php","#HallTicket","#ShowMsg","",".body_overlay","DeleteHallTicket",<? echo $HallticketId; ?>)'></i>
								</td>
							</tr>
							<?
						}
?>
</tbody>
</table>