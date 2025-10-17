<div class="abc">
<div class="row">
<div class="col-md-12" style="padding:0px;">
	<div class="table-responsive">
		<table id="myTable" class="table table-hover">
			<thead>
				<tr>
					<th style="text-align:center;">Sr No.</th>
					<th>Committee Name</th>
					<th style="text-align:center;">Action</th>
				</tr>
			</thead>
			<tbody>
			<?
				$Query="SELECT * FROM `AddCommitteMem` WHERE EntryStat='1' and SnNo='$sel_session' and ExmId='$ExmId' and FacId='$sel_faculty' and CoId='$sel_course' and BrId='$sel_branch' and EmId='$EmId' and MeetType='$MeetType' and  ComtiId='$BosFacChId'"; 
				$Result=fexecute($Query);
				while($Row=farray_fetch($Result))
				{
					extract($Row);
					$BosFacName=get_val("select BosFacName from BosFacChild where BosFacChId='$BosFacChId' and BosFacChStat='1' limit 1","BosFacName");
				?>
					<tr>
						<td style="text-align:center;"><? echo ++$Count; ?></td>
						<td><? echo $BosFacName; ?></td>
						
						<td style="text-align:center;">
							<a href="#" onclick="return DelMem(<?echo $ComId;?>);"><i class="fa fa-trash" aria-hidden="true" style="color:red;font-size:15px;"></i></a>
						</td>
					</tr>
				<?
				}
				if($Count==0)
				{
				?>
					<tr>
						<td colspan="6" style="text-align:center; color:red;">No Records Found...!</td>
					</tr>
				<?
				}
				
			?>
				<script>
					$("#rowcount").val('<? echo $rowcount; ?>');
				</script>
			</tbody>
		</table>
	</div>
</div>
</div>

<!-- for hideing this panel if committee is 32-6(A) -->
<?php if ($MeetType == 3) {	?>
<div class="panel panel-default">
    <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
        <div class="row">
            <div class="form-group col-md-12" style="margin-bottom:0px;">
                <strong>Assign Role</strong>
            </div>
        </div>
    </div>
    <div class="panel-body" style="background-color:#eeeeee;">
        <div class="row">
            <div class="form-group col-md-2" id="TdSubject">
                <? select_subject("1","","","form-control input-sm",$disabled,"",'ajax_combo3("AssignMemberSave.php","#AssignMember","#TechId","",".body_overlay","TeacherId")'); ?>
            </div>
			<div class="form-group col-md-3" id="TechId">
				<?
					//$TCond=" where TeacherId in(select TeacherId from TeacherAcad where AcadCourse='$sel_course' and CurrAcadTeachSub='$sel_subject') ";
					$TCond="where TeacherId in (select TeacherId from TeacherAcad where CurrAcadTeachSub in (select distinct(AcdSubId) from AcadExmSubAsgn where ExmSubId='$sel_subject' and AcadSubStat='1' and EntryStat='E'))";
					//$TCond="limit 20"; for demo purpose
					select_teacher("",$required,$size,"form-control input-sm chosen",$disabled,$TCond,'');
				?>
			</div>
			<div class="form-group col-md-3" id="RoleId">
				<?
					select_role($refresh,$required,$size,"form-control input-sm",$disabled," where role_type='PSC' ",$label,$onclick);
				?>
			</div>
			<div class="form-group col-md-1">
				<div style="margin-top:25px;">
					<input class="btn btn-primary btn-sm" type="button" name="BtnChild" id="BtnChild" value="SaveRole" onclick='ajax_combo3("AssignMemberSave.php","#AssignMember","#MemberTList","",".body_overlay","BtnChild")' style="width:100%;"/>
				</div>
			</div>
			<?
			$MasterAutoId=get_val("SELECT ComId FROM `AddCommitteMem` WHERE EntryStat='1' and SnNo='$sel_session' and ExmId='$ExmId' and FacId='$sel_faculty' and CoId='$sel_course' and BrId='$sel_branch' and EmId='$EmId' and MeetType='$MeetType' and  ComtiId='$BosFacChId' limit 1","ComId");
			if ($MasterAutoId > 0) 
			{
				?>
					<script type="text/javascript">$("#BtnMailSent").attr("disabled",false); </script>
				<?
			}else{ ?> <script type="text/javascript">$("#BtnMailSent").attr("disabled",true); </script> <?}
			?>
			<div class="form-group col-md-1">
				<div style="margin-top:25px;">
					<input class="btn btn-success btn-sm" type="button" name="BtnMailSent" id="BtnMailSent" value="Send Mail" onclick='ajax_combo3("AssignMemberSave.php","#AssignMember","#MemberTList","",".body_overlay","BtnMailSent")' disabled style="width:100%;"/>
				</div>
			</div>
			<!-- <div class="form-group col-md-1">
				<div style="margin-top:25px;">
					<input class="btn btn-primary btn-sm" type="button" name="BtnPdf" id="BtnPdf" value="Pdf" onclick='GeneratePdf();' style="width:100%;" disabled/>
				</div>
			</div> -->
			<!--<div class="form-group col-md-1">
				<div style="margin-top:25px;">
					<input class="btn btn-primary btn-sm" type="button" name="BtnApprove" id="BtnApprove" value="Approve" onclick='ajax_combo3("CreateBosFacSave.php","#BosFac","#BosFacTList","",".body_overlay","BtnApprove");' style="width:100%;" disabled/>
				</div>
			</div>-->
		</div>
		
		<div id="MemberTList" class="row"></div>
    </div>
</div>
</div>
<?php }  ?>