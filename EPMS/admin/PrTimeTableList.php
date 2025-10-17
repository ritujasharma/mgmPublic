<div class="container-fluid">
	<div class="row">
		<div class="col-md-12">
			<div class="wrap">
				<table class="table mytable table-hover table-bordered table-inverse" style="margin-bottom:0px;">
					<tr style="background-color: #d8d6d4; color: Black;font-family:arial;">
						<th width="" style="padding-left:10px;text-align: center;">Sr.No.</th>
						<th width="" style="padding-left:10px;">Subject</th>
						<th width="" style="padding-left:10px;">Intake</th>
						<th width="" style="padding-left:10px;">From Date</th>
						<th width="" style="padding-left:10px;">To Date</th>
					</tr>
				
					<?
					$sqlP="select distinct(EsPSubId) from ExamSub where EsType='H' and EsThPr='PR' and EsEmId='$EmId' and EntryStat='1' ";
					$ResP=fexecute($sqlP);//unset($ArrEsPSubId);
					while ($DataP=farray_fetch($ResP)) 
					{
						$ArrEsPSubId[]=$DataP['EsPSubId'];
					}
					$m_query="select EsId, EsName from ". TABLE_EXAMSUB . " where EsId in ( '" . implode($ArrEsPSubId, "', '") . "' )";
					$res = fexecute($m_query);
					$m_count=0;
					while($rows=farray_fetch($res))
					{
						extract($rows);
						$m_count++;
						$Intake=get_val("select Intake from PracticalTimeTable where SnNo='$sel_session' and FacId='$FacId' and CoId='$sel_course' and BrId='$sel_branch' and EmId='$EmId' and CgId='$sel_center' and SubId='$EsId' and EntryStat='1' and ExmId='$ExmId' limit 1","Intake");
						
						$FromDate=get_val("select FromDate from PracticalTimeTable where SnNo='$sel_session' and FacId='$FacId' and CoId='$sel_course' and BrId='$sel_branch' and EmId='$EmId' and CgId='$sel_center' and SubId='$EsId' and EntryStat='1' and ExmId='$ExmId' limit 1","FromDate");
						$ToDate=get_val("select ToDate from PracticalTimeTable where SnNo='$sel_session' and FacId='$FacId' and CoId='$sel_course' and BrId='$sel_branch' and EmId='$EmId' and CgId='$sel_center' and SubId='$EsId' and EntryStat='1' and ExmId='$ExmId' limit 1","ToDate");
						
						?>
						<tr>
							<td width="" style="padding-left:10px;text-align: center;"><?php echo $m_count; ?></td>
							
							<td width="" style="padding-left:10px;"><?php echo $EsName; ?>
								
							</td>
							<td width="" style="padding-left:10px;">
								<input type="text" maxlength="10" name="Intake_<? echo $EsId; ?>" id="Intake_<? echo $EsId; ?>" class="form-control input-sm" onkeypress="return isNumber(event)" value="<? echo $Intake; ?>" >
							</td>
							<td width="" style="padding-left:10px;">
								<input type="date" name="FromDate_<? echo $EsId; ?>" class="form-control input-sm" value="<? echo $FromDate; ?>"></td> 
							<td width="" style="padding-left:10px;">
								<input type="date" name="ToDate_<? echo $EsId; ?>"  class="form-control input-sm" value="<? echo $ToDate; ?>" >
								<input type="hidden" name="HiddenEsId[]" id="EsId" value="<? echo $EsId; ?>">
							</td>
							
						</tr>
					<? }?>
					</table>
					<?if($m_count==0){?>
						
					<div style="text-align:center; color:red; margin-top:20px;">
						<b>No Records Found..!</b>
					</div>
					<? }?>
				
			</div>
		</div>
	</div>	
</div>
<script type="text/javascript">
	function isNumber(evt) 
	{
        var iKeyCode = (evt.which) ? evt.which : evt.keyCode
        if (iKeyCode != 46 && iKeyCode > 31 && (iKeyCode < 48 || iKeyCode > 57) && iKeyCode != 9)
        {
      		alert("Please enter numbers only");
            return false;
      	}
        return true;
    }
</script>