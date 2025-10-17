<?
if ($_SESSION['CgId']!='') 
{
	$CgId=$_SESSION['CgId'];
	$sel_center=$CgId;
}
if(STUDENT_CENTER_ASSIGN_TH=='MFACULTY')
{
	$NoOfBlockId=get_val("SELECT id,IntekCp,NoOfBlock FROM `CtAssiColgThEx` where SnNo='$sel_session' and CgId='$sel_center' and Centre_type='TH' and ExmId='$ExmId' and EntryStat='1' limit 1","id");
}
elseif(STUDENT_CENTER_ASSIGN_TH=='SFACULTY')
{
	$NoOfBlockId=get_val("SELECT id,IntekCp,NoOfBlock FROM `CtAssiColgThEx` where SnNo='$sel_session' and FcId='$sel_faculty' and CgId='$sel_center' and Centre_type='TH' and ExmId='$ExmId' and EntryStat='1' limit 1","id");
	
}
$SqlCtAssiColgThExChild="SELECT * FROM `CtAssiColgThExChild` where CtAssignId='$NoOfBlockId' and EntryStat='1' and EntryFlag='E' and CoId='$sel_course' limit 1";
$resCtAssiColgThExChild=fexecute($SqlCtAssiColgThExChild);
unset($ArrBolckCapacity); unset($ArrBlockName);unset($ArrBlockId);
while ($dataAssiColgThEx=farray_fetch($resCtAssiColgThExChild)) 
{
	$ArrBlockId[]=$dataAssiColgThEx['Id'];
    $ArrBolckCapacity=array_filter(explode("|",$dataAssiColgThEx['BolckCapacity']));
    $ArrBlockName=array_filter(explode("|",$dataAssiColgThEx['BlockName']));
} 

?>

<div class="container-fluid abc">
	<div class="col-md-12">

			<div class="row">
					<?
					if (empty($ArrBlockName)) 
					{
						$GetCoName=get_val("select CoName from Courses where CfCoId='$sel_course' and CoStat='1' limit 1","CoName");
						?><p style="color: red;font-size: 15px;">First Create Block For <? echo $GetCoName;?>. </p><?
					}
					if(STUDENT_CENTER_ASSIGN_TH=='MFACULTY')
					{
						$sqlCtAssignBlock="select RgNo from CtAssignBlock where SnNo='$sel_session' and ExmId='$ExmId' and CoId='$sel_course' and BrId='$sel_branch' and EmId='$EmId' and CentreId!='$sel_center'";
					}
					elseif(STUDENT_CENTER_ASSIGN_TH=='SFACULTY')
					{
						$sqlCtAssignBlock="select RgNo from CtAssignBlock where SnNo='$sel_session' and ExmId='$ExmId' and FcId='$sel_faculty' and CoId='$sel_course' and BrId='$sel_branch' and EmId='$EmId' and CentreId!='$sel_center'";
						
					}
					$resCtAssignBlock=fexecute($sqlCtAssignBlock);unset($RgNo);
					while ($data1=farray_fetch($resCtAssignBlock)) 
					{
						$RgNo[]=$data1['RgNo'];	
					}
				
					$sqlstud="select EfRollNo,EfRgId from ExamForms where SnNo='$sel_session' and ExmId='$ExmId' and EfStrId='$sel_branch' and EfEmId='$EmId' and EfCent='$sel_center' and EfRgId not in ( '" . implode($RgNo, "', '") . "' ) and EfRollNo!='' and EfPayStat in('E','S') order by EfRollNo";
					$res=fexecute($sqlstud);unset($EfRollNo);unset($EfRgId);
					$res_count=fnum_rows($res);
					$cnt=0;
					while ($data=farray_fetch($res)) 
					{
						$EfRollNo[]=$data['EfRollNo'];
						$EfRgId[]=$data['EfRgId'];
					}
					if (PARAM_CONFIG_MODE=="BATU") 
				    {
				        $TableHeadName="Unique No";
				    }
				    else
				    {
				        $TableHeadName="Student Seat No";
				    }
					$CapacityCounter=0;
					
					foreach ($ArrBlockName as $key => $value) 
						{
							
							$BlockCapacity1=$ArrBolckCapacity[$key];
							$BlockName1=$value;
							?> 
						<table  id="myTable" class="table table-hover" style="margin-bottom:0px;width: 100%;">
						<tr>
							<td colspan="3"><b>Block Name : </b><? echo $BlockName1; ?>&nbsp;&nbsp;&nbsp;<b>Block Capacity : </b><?echo $BlockCapacity1; ?></td>
						</tr>
						<thead>
						<tr style="background-color: #d8d6d4; color: Black;font-family:arial;">
							<th width="10%" style="text-align:center;">Sr.No</th>
							<th width="50%" style="text-align:left;">Student Name</th>
							<th width="15%" style="text-align:center;">Student PR No</th>
							<th width="15%" style="text-align:center;"><?echo $TableHeadName;?></th>
							<th width="10%" style="text-align:center;">Status</th>
						</tr>
					</thead><tbody>
							<?
							$count=1;
							for ($i=0; $i < $BlockCapacity1; $i++) 
							{ 
								
								$Roll_No=$EfRollNo[$CapacityCounter];
								$PRN_No=$EfRgId[$CapacityCounter];
								$StudName=get_val("select concat(Name,' ',Father,' ',CfLastName) as FullName from icrregnforms where RgNo='$EfRgId[$CapacityCounter]' and CfCoId='$sel_course' limit 1","FullName");
								$EntryFlag=get_val("select EntryFlag from CtAssignBlock where RgNo='$PRN_No' and SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId'  limit 1","EntryFlag");
								if ($EntryFlag=='E') 
								{
									$AssignStatus="Assigned";
									$color="green";
								}
								elseif ($EntryFlag=='') 
								{
									$AssignStatus="Not Assigned";
									$color="red";

								}
								if($Roll_No!="") 
								{
									?>
									<tr>
									<td style="text-align:center;"><? echo $count++; ?></td>
									<td style="text-align:left;"><? echo $StudName; ?></td>
									<td style="text-align:center;"><? echo $PRN_No; ?></td>
									<input type="hidden" name="HidPrNo[]" value="<? echo $PRN_No; ?>">
									<input type="hidden" name="HidBlockId[]" value="<? echo $value; ?>">
									<td style="text-align:center;"><? echo $Roll_No; ?></td>
									<input type="hidden" name="HidRollNo[]" value="<? echo $Roll_No; ?>">
									<td style="text-align:center;"><span style="color:<? echo $color; ?> "><? echo $AssignStatus; ?></span></td>
									</tr>
									<?
								}
								?> 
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

