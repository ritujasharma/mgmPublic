<script>
function AssignRightsDoThis()
{
	var checkboxes = document.getElementsByName('ApprovStud[]');
	var button = document.getElementById('toggle');

	if(button.value == 'Select All'){
		button.value = 'Deselect All';
		for (var i in checkboxes){
			checkboxes[i].checked = 'FALSE';
		}
	}
	else{
		button.value = 'Select All';
		for (var i in checkboxes){
			checkboxes[i].checked = '';
		}
	}
}
</script>
<div class="row">
	<div id="abc" class="col-md-12" style="border:0px;">
		<table id="myTable" class="table table-hover">
			<thead>
				<tr>
					<th width="04%">No.</th>
					<th width="08%">PRN No.</th>
					<th width="08%">Roll No.</th>
					<th width="45%">Student Name</th>
					<th width="08%" style="text-align:center;"><input type="button" style="width:100px;" id="toggle" value="Select All" class="btn btn-primary btn-xs" onClick="AssignRightsDoThis()" /></th>
				</tr>
			</thead>
			<tbody>
			<?
			if(PARAM_CONFIG_MODE=='MUHS' or PARAM_CONFIG_MODE=='SSUHS')
			{
				$NameColumns="FullName";
			}
			elseif(PARAM_CONFIG_MODE=='MGM')
			{
				$NameColumns="Name";
			}
			else
			{
				$NameColumns="concat(Name,' ',Father,' ',CfLastName)";
			}

			if($Mode=='RollBackPayment'){
				echo "<font color='red'>Note : <b>Mode=RollBackPayment</b> provsion is strictly designed to rollback payment status of exam form module.</font><br>";
				$EfStatArr="('S','E')";
			}else{
				$EfStatArr="('N')";
			}
			$SqlExmForm="select AfId, EfId, EfShId, EfRgId, EfRollNo, EfHallTkt, EfPayStat from ExamForms where ExmId='$ExmId' and EfEmId='$EmId' and EfCgId='$sel_college' and EfPayStat IN $EfStatArr and EfStatus='E'";
			$ResExmForm=fexecute($SqlExmForm);
			$count=0;
			while($DataExmForm=farray_fetch($ResExmForm))
			{
				extract($DataExmForm);
				$Queryicrregnforms="select $NameColumns as FullName,CfIsProv from icrregnforms where RgNo='$EfRgId' and CfCoId='$sel_course' limit 1";
				$ResQueryicrregnforms=fexecute($Queryicrregnforms);
				$DataQueryicrregnforms=farray_fetch($ResQueryicrregnforms);
				$StudName=$DataQueryicrregnforms['FullName'];
				$CfIsProv=$DataQueryicrregnforms['CfIsProv'];
				$PROV_PRN_IDENTIFIER='';
				
				if(SHOW_PROV_PRN_IDENTIFIER=='True' and $CfIsProv=='Y')
				{
					$PROV_PRN_IDENTIFIER=PROV_PRN_IDENTIFIER;
				}
			?>
				<tr>
					<td><? echo ++$count; ?></td>
					<td><? echo $PROV_PRN_IDENTIFIER.$EfRgId; ?></td>
					<td><? echo $EfRollNo; ?></td>
					<td><? echo $StudName; ?></td>
					<td style="text-align:center;">
						<input type="checkbox" name="ApprovStud[]" id="ApprovStud[]" value="<? echo $EfId; ?>" />
					</td>
					<input type="hidden" name="AllStudData[]" id="AllStudData[]" value="<? echo $EfId; ?>" >
					<input type="hidden" name="AllStudRgId[]" id="AllStudRgId[]" value="<? echo $EfRgId; ?>" >
					<input type="hidden" name="AllOldChkBx[]" id="AllOldChkBx[]" value="<? echo $EfHallTkt; ?>" >
				</tr>
			<?
			}
			if($count==0)
            {
			?>
					<tr>
						<td style="text-align:center;color:red" colspan="8">No Records Found...!</td>
					</tr>
			<?
            }
			?>
			</tbody>
		</table>
	</div>
</div>