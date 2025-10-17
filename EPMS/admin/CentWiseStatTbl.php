<?
$SqlCent="select CgId,No_of_students,CenterId from CtAssign_student_th where SnNo='$sel_session' and ExmId='$ExmId' and FacId='$sel_faculty' and CoId='$sel_course' and BrId='$sel_branch' and EmId='$EmId' and EntryStat='1'";
$Res=fexecute($SqlCent);unset($ArrCenterId);unset($ArrNoOfStudent);
while ($Data=farray_fetch($Res)) 
{
	extract($Data);
	$ArrNoOfStudent[]=$No_of_students;
	$ArrCenterId[]=$CenterId;
	$ArrCgId[]=$CgId;
}
$GetSnSrNo=GetSnSrNo($sel_session);
?>
<div class="container-fluid abc">
	<div class="col-md-12">
		<div class="row">			
			<table  id="myTable" class="table table-hover" style="margin-bottom:0px;width: 100%;">
				<thead>
				<tr>
					<th>Center</th>
					<th style="text-align: center;" colspan="2">Seat Nos.</th>
					<th></th>
				</tr>
				</thead>
					<tr style="background-color: #d8d6d4; color: Black;font-family:arial;">
						<th style="text-align:center;width: 30%;"></th>
						<th style="text-align:center;width: 10%;">From</th>
						<th style="text-align:center;width: 10%;">To</th>
						<th style="text-align:center;width: 10%;">Total</th>
					</tr>
				
				<tbody>
					<?
					$count=0;
					foreach ($ArrCenterId as $key => $value) 
					{
						$count++;
						$ExamSub="select RgNo from CtAdmsnForm where EmId='$EmId' and CgId='$ArrCgId[$key]' and PassFailStat='0' and SnSrNo<='$GetSnSrNo'";
						$ResExamSub=fexecute($ExamSub);unset($ArrId);
						while ($DataExamSub=farray_fetch($ResExamSub)) 
						{
							$ArrId[]=$DataExamSub['RgNo'];
						}
						$tot=$ArrNoOfStudent[$key];
						$CenterName=get_val("select concat(CgCode,' ',CgName) as CollegeName from Colleges where CgId='$value' limit 1","CollegeName");
						$EfRgIdUp="select EfRollNo from  ExamForms where ExmId='$ExmId' and EfEmId='$EmId' and EfRgId in ( '" . implode($ArrId, "', '") . "' ) and EfCent='$value' order by EfRollNo ASC";
						
						$ResUp=fexecute($EfRgIdUp);unset($ArrEfRollNo);
						while($DataRoll=farray_fetch($ResUp))
						{
							extract($DataRoll);
							$ArrEfRollNo[]=$EfRollNo;
						}
						
					?>
					<tr>
						<td style="width: 30%"><? echo $CenterName; ?></td>
						<td style="width: 10%;text-align: center;"><? echo $ArrEfRollNo[0]; ?></td>
						<td style="width: 10%;text-align: center;"><? echo end($ArrEfRollNo); ?></td>
						<td style="width: 10%;text-align: center;"><? echo $tot; ?></td>
					</tr>	
				<?	}if($count==0){?>
					<tr>
						<td colspan="3" style="color: red;text-align: center;"><p>No Record Found..!</p></td>
					</tr>
					<? }?>		
				</tbody>
			</table>
		</div>
	</div>
</div>

