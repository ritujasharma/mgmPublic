<?
require_once("../shared/shared_files.php");
extract($_POST);
require_once("../shared/pagination.class.php");
// code for STATIC MARKSHEET 12-08-2024
$ExmSrNo=GetExmSrNo($ExmId);
$GetOthMarkSheet=get_val("select MarkSheetId from AssignMarkSheet where EmId='$EmId' and ExmSrNo<='$ExmSrNo' and EntryStat='1' order by Id desc limit 1","MarkSheetId");
//
?>
<script>
function AssignRightsDoThis(Id,BtnId)
{
	var checkboxes = document.getElementsByName(Id+'[]');
	var button = document.getElementById(BtnId);

	if(button.value == 'Select All'){
		button.value = 'Deselect All';
		for (var i in checkboxes){
			checkboxes[i].checked = 'FALSE';
		}
	}
	else{
		button.value = 'Select All';
		for (var i in checkboxes)
		{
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
					<th width="04%" style="text-align:center" rowspan="2" >No.</th>
					<th width="08%" rowspan="2" >PR No.</th>
					<th width="08%" rowspan="2"><? echo SEATNO_CAPTION;?></th>
					<th width="45%" rowspan="2">Student Name</th>
					<th width="12%" style="text-align:center" class="<?php echo $HideElementsBATU; ?>">Apply Exam Held Date</th>
					<th width="12%" style="text-align:center" class="<?php echo $HideElementsBATU; ?>">Apply Result Declare Date</th>
					<?
					// if(empty($_SESSION['CgId']))
					// {
						?>
						<th width="12%" rowspan="2" style="text-align:center;" class="<?php echo $HideElementsForOther; ?>">Held Back Reason</th>
						<th width="12%" style="text-align:center;" class="<?php echo $HideElementsForOther; ?>">Approval</th>
						<?
					// }
					?>
					<th  style="text-align:center" colspan="2">Mark Statement</th>
				</tr>
				<tr>
					<th width="12%" style="text-align:center" class="<?php echo $HideElementsBATU; ?>"> 
						<input type="button" style="width:100px;" id="toggle1" value="Select All" class="btn btn-primary btn-xs" onClick="AssignRightsDoThis('ExmHeldDtStu','toggle1')" />
					</th>
					<th width="12%" style="text-align:center" class="<?php echo $HideElementsBATU; ?>"> 
						<input type="button" style="width:100px;" id="toggle2" value="Select All" class="btn btn-primary btn-xs" onClick="AssignRightsDoThis('ResDeclDtStu','toggle2')" />
					</th>
					<?
					// if(empty($_SESSION['CgId']))
					// {
						?>
						<th width="12%" style="text-align:center;" rowspan="2" class="<?php echo $HideElementsForOther; ?>"><input type="button" style="width:100px;" id="toggle" value="Select All" class="btn btn-primary btn-xs" onClick="AssignRightsDoThis('ApprovStud','toggle')" /></th><?
					// }
					?>
					<th width="45%" style="text-align:center"> Regular</th>
					<th width="45%" style="text-align:center"> Reval</th>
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

			$perPage = new PerPage("100");
			$paginationlink = "ApprovMarkStatementTbl.php?page=";
			$formid='#MarkStatement';
			$responseid='#StudentList';
			$loaderclass='.body_overlay';
			$page = 1;
			if(!empty($_REQUEST["page"]))
			{
				$page = $_REQUEST["page"];
			}
			$start = ($page-1)*$perPage->perpage;
			if($start < 0) { $start = 0; }

			$PagiCondi=" limit " . $start . "," . $perPage->perpage;

			//$SqlExmForm="select EfId, EfShId, EfRgId, EfRollNo, EfSemeResult from ExamForms where ExmId='$ExmId' and EfEmId='$EmId' and EfCgId='$sel_college' and EfPayStat IN ('S','E') and EfStatus='E'";
			$SqlExmForm="select EfId, EfShId, EfRgId, EfRollNo, EfSemeResult,EfAction,ResProStat,EfResDeclDt,EfExmHeldDt from ExamForms where ExmId='$ExmId' and EfEmId='$EmId' $ColgCondi  and EfStatus='E' ORDER BY EfRollNo";
			$SqlExmForm1=$SqlExmForm.$PagiCondi;
			$ResExmForm=fexecute($SqlExmForm1);
			$count=0;
			while($DataExmForm=farray_fetch($ResExmForm))
			{
				extract($DataExmForm);
				$Queryicrregnforms="select concat(CfLastName,' ',Name,' ',Father) as FullName, FullName as FullNameSsuhs, CfIsProv from icrregnforms where RgNo='$EfRgId' and CfCoId='$sel_course' limit 1";
				$ResQueryicrregnforms=fexecute($Queryicrregnforms);
				$DataQueryicrregnforms=farray_fetch($ResQueryicrregnforms);
				$StudName=$DataQueryicrregnforms['FullName'];
				if(PARAM_CONFIG_MODE=='SSUHS'){
					$StudName=$DataQueryicrregnforms['FullNameSsuhs'];
				}
				$CfIsProv=$DataQueryicrregnforms['CfIsProv'];
				$PROV_PRN_IDENTIFIER='';
				
				if(SHOW_PROV_PRN_IDENTIFIER=='True' and $CfIsProv=='Y')
				{
					$PROV_PRN_IDENTIFIER=PROV_PRN_IDENTIFIER;
				}
				
				//old code // code for STATIC MARKSHEET 12-08-2024
				// if(in_array($EfRgId,$ArrRevalReqRgNo))
				// {
					
				// 	if($GetOthMarkSheet == '9999'){
				// 		$MarkHref="MarksheetStatic.php?A=".base64_encode($EfId)."&V=".base64_encode('Reval');

				// 	}else{

				// 		$MarkHref="ApprovMarkStatementBulk.php?A=".base64_encode($EfId)."&V=".base64_encode('Reval');
				// 	}
				// }
				// else
				// {
				// 	if($GetOthMarkSheet == '9999'){
				// 		$MarkHref="MarksheetStatic.php?A=".base64_encode($EfId);

				// 	}else{
				// 		$MarkHref="ApprovMarkStatementBulk.php?A=".base64_encode($EfId);
				// 	}
				// }
				$baseUrl = ($GetOthMarkSheet == '9999') ? "MarksheetStatic.php?A=" : "ApprovMarkStatementBulk.php?A=";
				$baseUrl .= base64_encode($EfId);
				$MarkHref = $baseUrl;
				if (in_array($EfRgId, $ArrRevalReqRgNo)) {
					$MarkHref .= "&V=" . base64_encode('Reval');
				}
				if($GetOthMarkSheet == '9999'){
					$MarkHref .= "&s=" . base64_encode($sel_session);
					$MarkHref .= "&ex=" . base64_encode($ExmId);
					$MarkHref .= "&em=" . base64_encode($EmId);
				}
				?>
				<tr>
					<td style="text-align:center"><? echo ++$count+$start; ?></td>
					<td><? echo $PROV_PRN_IDENTIFIER.$EfRgId; ?></td>
					<td><? echo $EfRollNo; ?></td>
					<td><? echo $StudName; ?></td>
					<td style="text-align:center;" class="<?php echo $HideElementsBATU; ?>"> 
						<?
						if(!empty($EfExmHeldDt) and $EfExmHeldDt!='0000-00-00')
						{?>
							<input type="month" name="StudentWiseHeldDt<? echo $EfRgId;?>" id="StudentWiseHeldDt<? echo $EfRgId;?>" value="<? echo $EfExmHeldDt;?>" style="width: 132px;" > <?
						}
						else
						{?>
							<input type="checkbox" name="ExmHeldDtStu[]" id="ExmHeldDtStu<? echo $EfRgId;?>" value="<? echo $EfId; ?>" onclick='CheckUncheck("<? echo $EfRgId;?>")'  /><?
						}?>	
					</td>
					<td style="text-align:center;" class="<?php echo $HideElementsBATU; ?>"> 
						<?
						if(!empty($EfResDeclDt) and $EfResDeclDt!='0000-00-00')
						{?>
							<input type="date" name="StudentWiseResDt<? echo $EfRgId;?>" id="StudentWiseResDt<? echo $EfRgId;?>" value="<? echo $EfResDeclDt;?>" style="width: 132px;" > <?
						}
						else
						{?>
							<input type="checkbox" name="ResDeclDtStu[]" id="ResDeclDtStu<? echo $EfRgId;?>" value="<? echo $EfId; ?>" onclick='CheckUncheck("<? echo $EfRgId;?>")'  /><?
						}
						?>	
					</td><?
					// if(empty($_SESSION['CgId']))
					// {
						?>
							<td class="<?php echo $HideElementsForOther; ?>"> 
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
							<td style="text-align:center;" class="<?php echo $HideElementsForOther; ?>">
								<input type="checkbox" name="ApprovStud[]" id="ApprovStud_<? echo $EfRgId;?>" value="<? echo $EfId; ?>" <? if($EfSemeResult=='P'){?> Checked <?}?> onclick='CheckUncheck("<? echo $EfRgId;?>")'  />
							</td>
						<?
					// }
					?>
					<td style="text-align:center"> <!-- code for STATIC MARKSHEET 12-08-2024 -->
						<?if($ResProStat=='1' and $GetOthMarkSheet == '9999'){ ?>
							<a href="<?echo $MarkHref;?>" target="_blank" id="staticMarksheetLink"> <i class="fa fa-file-pdf-o" aria-hidden="true" title="Static Marksheet" style="color:red; height: 15px; font-size: 18px; float: center;"></i></a><?
						}elseif($ResProStat=='1')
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
			
			$Result=fexecute($SqlExmForm);
			$rowcount=mysqli_num_rows($Result);
			$perpageresult = $perPage->getAllPageLinks($rowcount,$paginationlink,$formid,$responseid,$loaderclass);
			?>
			<script>
				$("#rowcount").val('<? echo $rowcount; ?>');
			</script>
 			<input type="hidden" name="page_href" id="page_href" value="<? echo $page;?>">
			</tbody>
		</table>
	</div>
	<font style="color:red;font-weight:bold;float:right">Note: Please Click On Save Button To Save The Details Before Moving To Next Page.</font>
	<br>

</div>
<div id="pagination"><? echo $perpageresult; ?></div>