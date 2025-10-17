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
<?php
$SqlCourseMaster="select CfCoId, CoName from Courses where CfFcId=$sel_faculty and EntryStat=1";
$ResCourseMaster=fexecute($SqlCourseMaster);
while($GetCourseMaster=farray_fetch($ResCourseMaster))
{
    extract($GetCourseMaster);
    $SqlBranchMaster="select CfBrId, branch_name, pattern_name from branch where CfCoId=$CfCoId and EntryStat=1";
    $ResBranchMaster=fexecute($SqlBranchMaster);
    while($GetBranchMaster=farray_fetch($ResBranchMaster))
    {
        extract($GetBranchMaster);
        $SqlExamMaster="select EmId, EmName from Exams where CfBrId=$CfBrId and EntryStat=1";
        $ResExamMaster=fexecute($SqlExamMaster);
        while($GetExamMaster=farray_fetch($ResExamMaster))
        {
            extract($GetExamMaster);
            $ArrOfMasters[$EmId]=array('CourseName'=>$CoName,'BranchName'=>$branch_name,'PatternName'=>$pattern_name,'ExamName'=>$EmName);
            $ArrOfEmId[]=$EmId;
        }
    }
}
?>
<div class="row">
	<div id="abc" class="col-md-12" style="border:0px;">
		<table id="myTable" class="table table-hover">
			<thead>
				<tr>
					<th>No.</th>
					<th>PRN No.</th>
					<th>Student Name</th>
					<th>Course</th>
					<th>Branch</th>
					<th>Pattern</th>
					<th>Exam</th>
					<th style="text-align:center;"><input type="button" style="width:100px;" id="toggle" value="Select All" class="btn btn-primary btn-xs" onClick="AssignRightsDoThis()" /></th>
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

            $SqlAllEfIdFailed="select distinct(EfId) from PaymentResponse where ExmId=$ExmId and EmId IN ('" . implode($ArrOfEmId, "', '") . "') and PaymentStat!='1'";
            $ResAllEfIdFailed=fexecute($SqlAllEfIdFailed);
            while($DataAllEfIdFailed=farray_fetch($ResAllEfIdFailed))
            {
                extract($DataAllEfIdFailed);
                $ArrOfFailedEfId[]=$EfId;
            }

			if($Mode!='Backend')
			{
				$CustomCond1=" and EfId IN ('" . implode($ArrOfFailedEfId, "', '") . "')";
			}

			$SqlExmForm="select AfId, EfId, EfShId, EfRgId, EfRollNo, EfHallTkt, EfPayStat, EfEmId, EfCgId from ExamForms where ExmId='$ExmId' and EfEmId IN ('" . implode($ArrOfEmId, "', '") . "')  $CustomCond1 and EfPayStat IN ('N') and EfStatus='E' order by EfEmId";
			$ResExmForm=fexecute($SqlExmForm);
			$count=0;
			while($DataExmForm=farray_fetch($ResExmForm))
			{
				extract($DataExmForm);
				$Queryicrregnforms="select $NameColumns as FullName, CfIsProv, CfCoId from icrregnforms where RgNo='$EfRgId' limit 1";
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
					<td><? echo $StudName; ?></td>
					<td><? echo $ArrOfMasters[$EfEmId]['CourseName']; ?></td>
					<td><? echo $ArrOfMasters[$EfEmId]['BranchName']; ?></td>
					<td><? echo $ArrOfMasters[$EfEmId]['PatternName']; ?></td>
					<td><? echo $ArrOfMasters[$EfEmId]['ExamName']; ?></td>
					<td style="text-align:center;">
						<input type="checkbox" name="ApprovStud[]" id="ApprovStud[]" value="<? echo $EfId; ?>" <? if($EfPayStat=='S'){?> Checked <?}?> />
					</td>
					<input type="hidden" name="AllStudData[]" id="AllStudData[]" value="<? echo $EfId; ?>" >
					<input type="hidden" name="AllStudRgId[]" id="AllStudRgId[]" value="<? echo $EfRgId; ?>" >
					<input type="hidden" name="AllOldChkBx[]" id="AllOldChkBx[]" value="<? echo $EfHallTkt; ?>" >
					<input type="hidden" name="AllEmId[]" id="AllEmId[]" value="<? echo $EfEmId; ?>" >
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
<input type="hidden" id="PayClearanceMode" name="PayClearanceMode" value="Bulk">