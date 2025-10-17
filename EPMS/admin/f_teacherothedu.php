<?
$sql_TeacherOthEdu="select * from ". TABLE_TOTHREDU ." where TeacherId='$TeacherId' limit 1";
$res_TeacherOthEdu=fexecute($sql_TeacherOthEdu);
$data_TeacherOthEdu=farray_fetch($res_TeacherOthEdu);
foreach($ArrTeacherOthEdu as $key => $TeacherOthEdu)
{
	$key=$HtmTeacherOthEdu[$key];
	$$key=$data_TeacherOthEdu[$TeacherOthEdu];
}
?>
<div class="row">
	<div class="col-md-3">
		<div class="panel panel-default">
			<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Computer Knowledge</strong></div>
			<div class="panel-body" style="background-color:#EEEEEE;">
				<div class="form-group">
					<? select_yesno('Computer Knowledge Basic','CompLitrate','CompLitrate',$disabled,"","As Per State Government Rules");?>
				</div>
			</div>
		</div>
	</div>
	
	<div class="col-md-9">
		<div class="panel panel-default">
			<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Council Registration Details</strong></div>
			<div class="panel-body" style="background-color:#EEEEEE;">
				<div class="row">
					<div class="form-group col-md-3">
						<? input_type('State Council Reg. No.','text','StCouncilRg','StCouncilRg',$StCouncilRg,'form-control input-sm','','','','','','','','','',$style,'','1'); ?>
					</div>
					<div class="form-group col-md-2">
						<? 	$Msg="Registration";
							input_type('Registration Date','date','StCouncilDate','StCouncilDate',$StCouncilDate,'form-control input-sm','','','','','','','','onchange="return CheckDate(this.value,this.id,'."'$Msg'".');"','',$style); //,'','1'
						?>
					</div>
					<div class="form-group col-md-2">
						<? input_type('Renewal Date','date','StCouncilReDate','StCouncilReDate',$StCouncilReDate,'form-control input-sm','','','','','','','','','',$style); //,'','1' ?>
					</div>
					<div class="form-group col-md-3">
						<? input_type('Central Council Reg. No.','text','CtCouncilRg','CtCouncilRg',$CtCouncilRg,'form-control input-sm','','','','','','','','','',$style); ?>
					</div>
					<div class="form-group col-md-2">
						<? 	$Msg="Allotment";
							input_type('Date','date','CtCouncilDate','CtCouncilDate',$CtCouncilDate,'form-control input-sm','','','','','','','','onchange="return CheckDate(this.value,this.id,'."'$Msg'".');"','',$style); 
						?>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
	
<div class="row">
	<div class="col-md-10">
		<div class="loader_othedu_det" style="display:none;">
			<img src="../images/loading.gif" alt="Loading..." width="40px" height="30px">
		</div>
	<?	
		if($resupd_TeacherOthEdu and $is_ajax=="True" and $chk_if_avail!='ERS')
		{
			echo "<h5 id='div_othedu_det' style='color:green; margin-bottom:0px;'><b>Computer Knowledge & Registration Details Updated Successfully...!</b></h5>";
		}
		elseif(!$resupd_TeacherOthEdu and $is_ajax=="True" and $chk_if_avail!='ERS')
		{
			echo "<h5 id='div_othedu_det' style='color:red; margin-bottom:0px;'><b>Something Went Wrong, Please Try Again...!</b></h5>";
		}
		elseif($resins_TeacherOthEdu and $is_ajax=="True" and $chk_if_avail=='ERS')
		{
			echo "<h5 id='div_othedu_det' style='color:green; margin-bottom:0px;'><b>Computer Knowledge & Registration Details Submitted Successfully...!</b></h5>";
		}
		elseif(!$resins_TeacherOthEdu and $is_ajax=="True" and $chk_if_avail=='ERS')
		{
			echo "<h5 id='div_othedu_det' style='color:red; margin-bottom:0px;'><b>Something Went Wrong, Please Try Again...!</b></h5>";
		}
	?>
	</div>
	<div class="col-md-2">
		<button type="button" style="float:right;" class="btn btn-primary btn-sm" name="btn_othedu_det" id="btn_othedu_det" onclick="return val_othedu_det();">Save Details</button>
	</div>
</div>