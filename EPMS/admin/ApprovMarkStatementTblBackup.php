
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
					<th width="04%" rowspan="2" >No.</th>
					<th width="08%" rowspan="2" >PR No.</th>
					<th width="08%" rowspan="2">Roll No.</th>
					<th width="45%" rowspan="2">Student Name</th><?
					if(empty($_SESSION['CgId']))
					{?>
					<th width="12%" rowspan="2">Held Back Due To</th>
					<th width="12%" style="text-align:center;" rowspan="2"><input type="button" style="width:100px;" id="toggle" value="Select All" class="btn btn-primary btn-xs" onClick="AssignRightsDoThis()" /></th><?
					}?>
					<th  style="text-align:center" colspan="2">Mark Statement</th>
					
				</tr>
				<tr>
				<th width="45%" style="text-align:center"> Regular</th>
				<th width="45%" style="text-align:center"> Revaluated </th>
				</tr>
			</thead>
			<tbody>
			<?
			$CgId=$_SESSION['CgId'];
			if(empty($_SESSION['CgId']))
			{
				$ColgCondi="and EfCgId='$sel_college'";
			}
			else{ 
				$ColgCondi="and EfCgId='$CgId' ";//show only approve marksheet and EfSemeResult='P'
			}

			$SqlCtStuRevalRequest="SELECT RgNo FROM `CtStuRevalRequest` where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and CgId='$sel_college' and EntryFlag='E'";
			$ResCtStuRevalRequest=fexecute($SqlCtStuRevalRequest);
			unset($ArrRevalReqRgNo);
			while($DataCtStuRevalRequest=farray_fetch($ResCtStuRevalRequest))
			{
				$ArrRevalReqRgNo[]=$DataCtStuRevalRequest['RgNo'];
			}
			//$SqlExmForm="select EfId, EfShId, EfRgId, EfRollNo, EfSemeResult from ExamForms where ExmId='$ExmId' and EfEmId='$EmId' and EfCgId='$sel_college' and EfPayStat IN ('S','E') and EfStatus='E'";
			$SqlExmForm="select EfId, EfShId, EfRgId, EfRollNo, EfSemeResult,EfAction,ResProStat from ExamForms where ExmId='$ExmId' and EfEmId='$EmId' $ColgCondi  and EfStatus='E' ORDER BY EfRollNo";
			$ResExmForm=fexecute($SqlExmForm);
			$count=0;
			while($DataExmForm=farray_fetch($ResExmForm))
			{
				extract($DataExmForm);
				$Queryicrregnforms="select concat(CfLastName,' ',Name,' ',Father) as FullName,CfIsProv from icrregnforms where RgNo='$EfRgId' and CfCoId='$sel_course' limit 1";
				$ResQueryicrregnforms=fexecute($Queryicrregnforms);
				$DataQueryicrregnforms=farray_fetch($ResQueryicrregnforms);
				$StudName=$DataQueryicrregnforms['FullName'];
				$CfIsProv=$DataQueryicrregnforms['CfIsProv'];
				$PROV_PRN_IDENTIFIER='';
				
				if(SHOW_PROV_PRN_IDENTIFIER=='True' and $CfIsProv=='Y')
				{
					$PROV_PRN_IDENTIFIER=PROV_PRN_IDENTIFIER;
				}
				
				if(in_array($EfRgId,$ArrRevalReqRgNo))
				{
					$MarkHref="ApprovMarkStatementBulk.php?A=".base64_encode($EfId)."&V=".base64_encode('Reval');
				}
				else
				{
					$MarkHref="ApprovMarkStatementBulk.php?A=".base64_encode($EfId);
				}?>
				<tr>
					<td><? echo ++$count; ?></td>
					<td><? echo $PROV_PRN_IDENTIFIER.$EfRgId; ?></td>
					<td><? echo $EfRollNo; ?></td>
					<td><? echo $StudName; ?></td><?
					if(empty($_SESSION['CgId']))
					{?>
					<td> 
						<?
						$ResId="ApprovStud_".$EfRgId;
						if(!empty($EfAction))
						{?>
							<script>
								EfRgId='<? echo $EfRgId;?>';
								EfAction='<? echo $EfAction;?>';
								$('#HeldBck_'+EfRgId).val(EfAction);
							</script><?
						}
						
						SelectCodes($condition,'1',$m_bootstrap_css,"HeldBck_".$EfRgId."",'ajax_combo3("ApprovMarkStatementSave.php","#MarkStatement","#'.$ResId.'","",".body_overlay","UncheckTheAction","'.$ResId.'")',$compl,$label,"HELD_BCK",$disabled,'');?>
					</td>
					<td style="text-align:center;">
						<input type="checkbox" name="ApprovStud[]" id="ApprovStud_<? echo $EfRgId;?>" value="<? echo $EfId; ?>" <? if($EfSemeResult=='P'){?> Checked <?}?> onclick='CheckUncheck("<? echo $EfRgId;?>")'  />
					</td><?
					}?>
					<td style="text-align:center">
						<?if($ResProStat=='1')
						{?>
							<a href="<?echo $MarkHref;?>" target="_blank" > <i class="fa fa-file-pdf-o" aria-hidden="true" title="New Marksheet" style="color:red; height: 15px; font-size: 18px; float: center;"></i></a><?
						}?>
                    </td>
					<td style="text-align:center">
						<? 
						if(in_array($EfRgId,$ArrRevalReqRgNo) and $ResProStat=='1' )
						{?>
							<a href="ApprovMarkStatementBulk.php?A=<?echo base64_encode($EfId);?>" target="_blank" > <i class="fa fa-file-pdf-o" aria-hidden="true" title="New Marksheet" style="color:red; height: 15px; font-size: 18px; float: center;"></i></a> <?
						}?>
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