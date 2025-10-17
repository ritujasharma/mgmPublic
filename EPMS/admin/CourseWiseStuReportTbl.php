<?
if ($_SESSION['CgId']!='') 
{
	$sel_college=$CgId;
}   
?>

<div class="container-fluid abc">
	<div class="col-md-12">
		<div class="row">
			<?
			$sqlstud="select EfRollNo,EfRgId,EfCent,EfEmId from ExamForms where SnNo='$sel_session' and ExmId='$ExmId' and EfStrId='$sel_branch' and EfEmId='$EmId' and EfCgId='$sel_college' order by EfRollNo";
			$res=fexecute($sqlstud);
			$res_count=fnum_rows($res);
			$count=0;
			?>
			<table  id="myTable" class="table table-hover" style="margin-bottom:0px;width: 100%;">
				
				<thead>
				<tr style="background-color: #d8d6d4; color: Black;font-family:arial;">
					<th width="" style="text-align:center;">Sr.No</th>
					<th width="" style="text-align:left;">Student Name</th>
					<th width="" style="text-align:center;">Mobile</th>
					<th width="" style="text-align:center;">Email</th>
					<th width="" style="text-align:left;">Exam Name</th>
					<th width="" style="text-align:left;">Gender</th>
					<th width="" style="text-align:left;">Category </th>
					<th width="" style="text-align:center;">Student PR No</th>
					<th width="" style="text-align:center;">Student Seat No</th>
					<th width="" style="text-align:left;">Center Name</th>
				</tr>
			</thead>

			<?
			while ($data=farray_fetch($res)) 
			{
				$EfRollNo=$data['EfRollNo'];
				$EfRgId=$data['EfRgId'];
				$EfEmId=$data['EfEmId'];
				$EfCent=$data['EfCent'];
				$EmName=GetEmName($EfEmId);
				$CenterName=get_val("select CgName from Colleges where CgId='$EfCent' limit 1","CgName");
			?>
				<tbody>
				<?	
					$SqlIcr="select concat(Name,' ',Father,' ',CfLastName) as StudName,Sex,Caste,Mobile,EMail,FullName from icrregnforms where RgNo='$EfRgId' limit 1";
					$ResIcr=fexecute($SqlIcr);
					$DataIcr=farray_fetch($ResIcr);
					extract($DataIcr);
					$CatCode=get_val("select CatCode from CtCatMaster where CatId='$Caste' and IsActive='1' limit 1","CatCode");
					if ($Sex=='M') 
					{
						$Gen="Male";
					}
					elseif ($Sex=='F') 
					{
						$Gen="Female";
					}elseif ($Sex=='T') 
					{
						$Gen="TransGender";
					}
					
						?>
						<tr>
						<td style="text-align:center;"><? echo ++$count; ?></td>
						<td style="text-align:left;"><? if(PARAM_CONFIG_MODE=='SSUHS'){ echo $FullName; }else{ echo $StudName;}  ?></td>
						<td style="text-align:center;"><? echo $Mobile; ?></td>
						<td style="text-align:center;"><? echo $EMail; ?></td>
						<td style="text-align:left;"><? echo $EmName; ?></td>
						<td style="text-align:left;"><? echo $Gen; ?></td>
						<td style="text-align:left;"><? echo $CatCode; ?></td>
						<td style="text-align:center;"><? echo $EfRgId; ?></td>
						<td style="text-align:center;"><? echo $EfRollNo; ?></td>
						<td style="text-align:left;"><? echo $CenterName; ?></span></td>
						</tr>
					
				</tbody>
					
				<?
				}
			?>
			</table>
		</div>
	</div>
</div>

