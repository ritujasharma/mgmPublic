<?
$NoOfBlockId=get_val("SELECT id,IntekCp,NoOfBlock FROM `CtAssiColgThEx` where SnNo='$sel_session' and FcId='$sel_faculty' and CgId='$sel_center' and Centre_type='TH' and ExmId='$ExmId' limit 1","id");
    $SqlCtAssiColgThExChild="SELECT * FROM `CtAssiColgThExChild` where CtAssignId='$NoOfBlockId' and EntryStat='1' and EntryFlag='E' ";
    $resCtAssiColgThExChild=fexecute($SqlCtAssiColgThExChild);
    unset($ArrBolckCapacity); unset($ArrBlockName);
    while ($dataAssiColgThEx=farray_fetch($resCtAssiColgThExChild)) 
    {
    	$ArrBlockId[]=$dataAssiColgThEx['Id'];
        $ArrBolckCapacity[]=$dataAssiColgThEx['BolckCapacity'];
        $ArrBlockName[]=$dataAssiColgThEx['BlockName'];
    }
?>
<div class="container-fluid">
	<div class="col-md-10 col-md-offset-1">
			<div class="row">
					<?
					$sqlCtAssignBlock="select RgNo from CtAssignBlock where SnNo='$sel_session' and ExmId='$ExmId' and FcId='$sel_faculty' and CoId='$sel_course' and BrId='$sel_branch' and EmId='$EmId' and CentreId!='$sel_center'";
					$resCtAssignBlock=fexecute($sqlCtAssignBlock);
					while ($data1=farray_fetch($resCtAssignBlock)) 
					{
						$RgNo[]=$data1['RgNo'];	
					}
					
					$sqlstud="select EfRollNo,EfRgId from ExamForms where SnNo='$sel_session' and ExmId='$ExmId' and EfStrId='$sel_branch' and EfEmId='$EmId' and EfRgId not in ( '" . implode($RgNo, "', '") . "' )";
					$res=fexecute($sqlstud);
					$res_count=fnum_rows($res);
					$cnt=0;
					while ($data=farray_fetch($res)) 
					{
						$EfRollNo[]=$data['EfRollNo'];
						$EfRgId[]=$data['EfRgId'];
					}
					$CapacityCounter=0;
					foreach ($ArrBlockId as $key => $value) 
						{
							$BlockCapacity1=$ArrBolckCapacity[$key];
							$BlockName1=$ArrBlockName[$key];
							?> 
						<table  id="myTable" class="table table-hover" style="margin-bottom:0px;width: 100%;">
						<tr>
							<td colspan="3"><b>Block Name : </b><? echo $BlockName1; ?>&nbsp;&nbsp;&nbsp;<b>Block Capacity : </b><?echo $BlockCapacity1; ?></td>
						</tr>
						<thead>
						<tr style="background-color: #d8d6d4; color: Black;font-family:arial;">
							<th width="" style="text-align:center;">Sr. No</th>
							<th width="" style="text-align:left;">Student Name</th>
							<th width="" style="text-align:center;">Student PRN NO</th>
							<th width="" style="text-align:center;">Student Seat No</th>
						</tr>
					</thead><tbody>
							<?$count=1;
							for ($i=0; $i < $BlockCapacity1; $i++) 
							{ 
								unset($StudName);
								$Roll_No=$EfRollNo[$CapacityCounter];
								$PRN_No=$EfRgId[$CapacityCounter];
								$StudName=get_val("select concat(Name,' ',Father,' ',CfLastName) as FullName from icrregnforms where RgNo='$EfRgId[$CapacityCounter]' limit 1","FullName");
								if ($Roll_No=="") 
								{
									die();
								}
								?> 
								<tr>
									<td style="text-align:center;"><? echo $count++; ?></td>
									<td style="text-align:left;"><? echo $StudName; ?></td>
									<td style="text-align:center;"><? echo $PRN_No; ?></td>
									<td style="text-align:center;"><? echo $Roll_No; ?></td>
								</tr>
								</tbody>
								<?
								$CapacityCounter++;
							}
							?> </table><?
						}

					?>
			</div>
	</div>
</div>

