<?if($sel_session!="" and $sel_faculty!="" and $sel_course!="" and $sel_branch!="" and $EmId!="" and $sel_pracsubject!="" and $sel_center!="" and $sel_role!="")
{?>
<div class="container-fluid">
<div class="col-md-12">
	<div class="row">
		<?
		if($sel_role=='R8' or $sel_role=='R10')
		{
			$m_query="select * from ". TABLE_ASSIGN_ROLE ." where SnNo='$sel_session' and ExmId='$ExmId' and  FcId='$sel_faculty' and CoId='$sel_course' and BrId='$sel_branch' and EmId='$EmId' and EsId='$sel_pracsubject' and CntId='$sel_center' and RoleId='$sel_role' and Centre_type='PR' and Batch='1'"; 
		}
		elseif($sel_role=='R9')
		{
			$m_query="select * from ". TABLE_ASSIGN_ROLE ." where SnNo='$sel_session' and ExmId='$ExmId' and FcId='$sel_faculty' and CoId='$sel_course' and BrId='$sel_branch' and EmId='$EmId' and EsId='$sel_pracsubject' and CntId='$sel_center' and RoleId='$sel_role' and Centre_type='PR' and CgId='$sel_college' and Batch='1'"; 
		}
		$res = fexecute($m_query);unset($old_te_id);
		while($info=farray_fetch($res))
		{

			$DbToDate=$info['to_date'];
			$OldTeId=$info['TeId'];
			$getToDatde=get_val("select to_date from ". TABLE_ASSIGN_ROLE ." where SnNo='$sel_session' and ExmId='$ExmId' and Batch='1' and Centre_type='PR' and TeId='$OldTeId' limit 1","to_date");
			
			if ($DbToDate>$to_date) 
			{
				$old_te_id[]=$info['TeId'];
			}
			//$old_te_id[]=$info['TeId'];
		}
		?>
			<table class="table mytable table-hover table-bordered table-inverse" style="margin-bottom:0px;">
				<tr style="background-color: #d8d6d4; color: Black;font-family:arial;">
					<th width="07%" style="padding-left:10px;">Sr No.</th>
					<?//if($sel_role=='R9')
					{?>
						<th width="40%" style="padding-left:10px;">Name of College</th>
					<?}?>
					<th width="38%" style="padding-left:10px;">Name of Teacher</th>
					<th width="15%" style="text-align:center;">Assign<br>
					<input type="button" id="toggle" value="Select All" style="color:black;" onclick="do_this()" /></th>
				</tr>
			</table>
			<div class="inner_table">
				<table class="table mytable table-hover table-bordered table-inverse">
					<?php 
					if ($SpclValue=='UpdateTeacher') 
					{
						$query="select TId,FullName,MiddleName,LastName,Mobile,EmailID,CgId,CgCode from " . TABLE_TPROFILE . " where TId='$SpclId' ";
					}
					else
					{
						if($sel_role=='R8' or $sel_role=='R10')
						{
							$ClbCentId=get_val("select ClbCentId from PracticalTimeTable where SnNo='$sel_session' and FacId='$sel_faculty' and CoId='$sel_course' and BrId='$sel_branch' and EmId='$EmId' and CgId='$sel_center' and EntryStat='1' and ExmId='$ExmId' and SubId='$sel_subject' ","ClbCentId"); 
            				$ClubCenter=array_filter(explode("|", $ClbCentId));
            				array_unshift($ClubCenter,$sel_center);
							/*$query = "select CgId,TId,TeacherId,FullName,MiddleName,LastName from " . TABLE_TPROFILE . " where CgId in ( '" . implode($ClubCenter, "', '") . "' ) 
							and TId not in ( '" . implode($old_te_id, "', '") . "' ) and TId not in ( '" . implode($ArrTeId, "', '") . "' ) order by CgId";*/
							//Subject Wise Teacher $query = "select TId,FullName,MiddleName,LastName from " . TABLE_TPROFILE . " where TeacherId in (select TeacherId from TeacherAcad where CurrAcadTeachSub in (select distinct(AcdSubId) from AcadExmSubAsgn where ExmSubId='$sel_subject' and AcadSubStat='1' and EntryStat='E')) and CgId in ( '" . implode($ClubCenter, "', '") . "' ) and TId not in ( '" . implode($old_te_id, "', '") . "' ) and TId not in ( '" . implode($ArrTeId, "', '") . "' ) order by CgId";
							$RoleCond="and TId not in ( '" . implode($ArrTeId, "', '") . "' )";
						}
					    elseif($sel_role=='R9')
						{
							//$query = "select TId,TeacherId,FullName,MiddleName,LastName from " . TABLE_TPROFILE . " where CgId='$sel_college' and TId not in ( '" . implode($old_te_id, "', '") . "' )";
							//Subject Wise Teacher $query = "select TId,FullName,MiddleName,LastName from " . TABLE_TPROFILE . " where TeacherId in (select TeacherId from TeacherAcad where CurrAcadTeachSub in (select distinct(AcdSubId) from AcadExmSubAsgn where ExmSubId='$sel_subject' and AcadSubStat='1' and EntryStat='E')) and CgId='$sel_college' and TId not in ( '" . implode($old_te_id, "', '") . "' ) and TId not in ( '" . implode($ArrTeId, "', '") . "' )";
						}
						$query = "select TId,TeacherId,FullName,MiddleName,LastName from " . TABLE_TPROFILE . " where CgId='$sel_college' and TId not in ( '" . implode($old_te_id, "', '") . "' ) $RoleCond";
					}
					$result = fexecute($query);
					$m_count=0; 
					while($rows=farray_fetch($result))
					{
						$m_id = $rows['TId'];
						$m_name = $rows['FullName'];
						$MiddleName = $rows['MiddleName'];
						$LastName = $rows['LastName'];
						$CgId = $rows['CgId'];
						if($sel_college!='')
						{
							$CgCond=$sel_college;
						}
						elseif($sel_college==''){$CgCond=$CgId;}
						$clg_name=get_val("select CgName from ". TABLE_COLLEGE ." where CgId= '$CgCond' ","CgName"); 
						$m_count++; ?>
						<tr>
							<td width="07%" style="padding-left:10px;"><?php echo $m_count; ?></td>							
							<?//if($sel_role=='R9')
							{?>
								<td width="40%" style="padding-left:10px;"><?php echo $clg_name; ?></td>
							<?}?>
							<td width="38%" style="padding-left:10px;"><?php echo $m_name." ".$MiddleName." ".$LastName; ?></td>
							<td width="15%" style="text-align:center;">
							<input type="hidden" name="TechCgId_<? echo $m_id; ?>" value="<?php echo $CgId;?>" >
							<input type="checkbox" name="assign[]" id="assign" value="<?php echo $m_id;?>"<?php if(in_array ($m_id,$old_te_id)){ echo "checked"; }?>/>
							</td>
						</tr>
					<?php } ?>
				</table>
			</div>
		
	</div>
	<input type="hidden" name="hidden_role" id="hidden_role" value="<?echo $sel_role;?>">
</div>
</div>
<?} ?>
<? if ($sel_session!="" and $ExmId!="" and $SpclValue!='UpdateTeacher') {
	?>
<div class="container-fluid">
<div class="col-md-12">
	<!--<form name="remark_form" id="remark_form" method="post" action="assign_role_remark.php" autocomplete="off">-->
	<h4>All Practical Center Details Of <?echo GetEmName($EmId); ?></h4>
		<div class="row">
			<div class="table-responsive">
				<table class="table mytable table-hover table-bordered table-inverse table-responsive" style="margin-bottom:0px;width: 100%;">
					<tr style="background-color: #d8d6d4; color: Black;font-family:arial;">
						<th style="padding-left:10px; width: 7%">College Code</th>
						<th style="padding-left:10px; width: 8%">Center Name</th>
						<th style="padding-left:10px;width: 8%">Role</th>
						<th style="padding-left:10px;width: 8%">Subject</th>
						<th style="text-align:center;width: 9%">Name Of Teacher
						</th>
						<th style="text-align:center;width: 8%">Mobile</th>
						<th style="text-align:center;width: 8%">Email</th>
						<th style="text-align:center;width: 8%">Action</th>
						<th style="text-align:center;width: 8%">Bulk Mail Verify</th>
						<!-- <th style="text-align:center;width: 8%">Seminar Date </th> -->
						<th style="text-align:center;width: 8%">From Date </th>
						<th style="text-align:center;width: 8%">To Date </th>
						<th style="text-align:center;width: 8%">Genrate PDF</th>
						<th style="text-align: center;width: 4%">Accept Status</th>
						<th>Accept or Reject By Admin</th>
						<th>Remark </th>
					</tr>
				
					<?
					$query="select * from ". TABLE_ASSIGN_ROLE ." where Centre_type='PR' and ExmId='$ExmId' and SnNo='$sel_session' and FcId='$sel_faculty' and CoId='$sel_course' and EmId='$EmId' and Batch='1' and EsId='$sel_pracsubject' and CntId='$sel_center'";
					$res=fexecute($query);$SrNo=0;
					while ($data=farray_fetch($res)) 
					{
						$SrNo++;
						$id=$data['id'];
						$TeId = $data['TeId'];
						$session=$data['SnNo'];
						$RoleId=$data['RoleId'];
						$role=get_val("select role_description from RoleMaster where role_type='SUPRVSR' and role_id='$RoleId' ","role_description");
						//echo "select role_description from RoleMaster where role_type='EXSQUAD' and role_id='$RoleId'";
						//$TeId=$data['TeId'];
						$t_name=get_val("select FullName from " . TABLE_TPROFILE ." where TId='$TeId'","FullName");
						$t_mname=get_val("select MiddleName from " . TABLE_TPROFILE ." where TId='$TeId'","MiddleName");
						$t_lname=get_val("select LastName from " . TABLE_TPROFILE ." where TId='$TeId'","LastName");
						$t_mono=get_val("select Mobile from " . TABLE_TPROFILE ." where TId='$TeId'","Mobile");
						$t_email=get_val("select EmailID from " . TABLE_TPROFILE ." where TId='$TeId'","EmailID");
						$CntId=$data['CntId'];

						$center_code=get_val("select CgCode from ". TABLE_COLLEGE ." where CgId='$CntId'","CgCode");
						$center_name=get_val("select CgName from ". TABLE_COLLEGE ." where CgId='$CntId'","CgName");
						//$count=get_val("select count(*) as num from ". TABLE_ASSIGN_STU ." where CenterId='$sel_center'","num");
						$stu_count=$data['No_of_students'];
						$sem_d=$data['sem_date'];
						$sem_date = date("d/m/Y", strtotime($sem_d));
						$from_d=$data['from_date'];
						$from_date = date("d/m/Y", strtotime($from_d));
						$to_d=$data['to_date'];
						$to_date = date("d/m/Y", strtotime($to_d));
						$AcptStat=$data['AcptStat'];
						$SentDate=$data['SentDate'];
						$Remark=$data['Remark'];
						$EsId=$data['EsId'];
						$EsName=get_val("select EsName from ExamSub where EsId='$EsId' limit 1","EsName");
						
				 ?>
						<tr>
							<td style="padding-left:10px;width: 7%"><? echo $center_code;?></td>
							<td style="padding-left:10px;width: 8%"><? echo $center_name;?></td>
							<td style="padding-left:10px;width: 9%"><? echo $role;?></td>
							<td style="padding-left:10px;width: 9%"><? echo $EsName;?></td>
							<td style="padding-left:10px;width: 8%"><? echo $t_name." ".$t_mname." ".$t_lname; ?></td>
							<td style="padding-left:10px;width: 8%"><? echo $t_mono; ?></td>
							<td style="padding-left:10px;width: 8%"><? echo $t_email; ?></td>
							<input type="hidden" name="TeacherRole_<? echo $TeId; ?>" value='<? echo $role; ?>' >
							<input type="hidden" name="TeacherName_<? echo $TeId; ?>" value='<? echo $t_name." ".$t_mname." ".$t_lname; ?>' >
							<input type="hidden" name="TeacherMail_<? echo $TeId; ?>" value='<? echo $t_email; ?>' >
							<td style="padding-left:10px;width: 8%">
								<a href="#" onclick='ajax_combo3("assign_role_prac_save.php","#assign_letter","#ShowTList","",".body_overlay","UpdateTeacher","<? echo $TeId; ?>")' ><i class="fa fa-pencil-square" aria-hidden="true" style="color:black;font-size:18px;"></i></a> <span>
								<a href="#" onclick="return del_sess(<?echo $id; ?>);"><i class="fa fa-trash-o" aria-hidden="true" style="color:red;font-size:18px;"></i></a><span></td>
							<td style="padding-left:10px; text-align: center;width: 8%">
								<? if($SentDate!=''){?><span style="color:red;">Mail Sent</span><? }else{?>
								<input type="checkbox" name="BulkTId[]" id="BulkTId" value="<? echo $TeId; ?>">
								<? }?>
							</td>
							<!-- <td style="padding-left:10px;width: 8%"><? echo $sem_date; ?></td> -->
							<td style="padding-left:10px;width: 8%"><? echo $from_date; ?></td>
							<td style="padding-left:10px;width: 8%"><? echo $to_date; ?></td>
							
							<td style="text-align: center;width: 8%">
								<? //if ($AcptStat!='N') FOR accept status 
								//{ ?>
								<a href="letter_appointment_pr.php?id=<? echo $id;?>&sel_session=<? echo $sel_session; ?>&ExmId=<? echo $ExmId; ?>&sel_faculty=<? echo $sel_faculty; ?>&sel_course=<? echo $sel_course; ?>&EmId=<?echo $EmId; ?>&sel_subject=<? echo $sel_pracsubject; ?>&TeIdN=<?echo $TeId;?>" target="_blank"><i class="fa fa-file-pdf-o" aria-hidden="true" style="font-size: 20px;color: red;"></i></a>&nbsp;&nbsp;
								<? //}?>
							</td>
							<td style="text-align: center;width: 4%" ><? if($AcptStat=='Y'){ echo "Accepted";}elseif($AcptStat=='N'){ echo "Rejectd";} ?></td>
							<td><? if($SentDate!=''){?>
								<a href="#" onclick="return Accept_Status(<?echo $id; ?>);" class="btn btn-primary btn-xs">Acccept</a>
								<a href="#" onclick="return Reject_Status(<?echo $id; ?>);" class="btn btn-danger btn-xs">Reject</a>
							<? } ?>
							</td>
							<td><!--<input type="text" name="remark_<? //echo $id; ?>" id="remark" value="">-->
							<input type="text" name="remark[]" id="remark" value="">
							<span><? echo $Remark;?></span> <input type="hidden" name="Tid[]" id="TId[]" value="<? echo $id;?>"> </td>
						</tr>
						
						<? } if($SrNo!=0){?>
						<tr>
							<td colspan="15" align="center"><!-- <a href="assign_role_print.php?sel_session=<? echo $m_sel_session;?>&ExmId=<? echo $ExmId; ?>" target="_blank" class="btn btn-success btn-sm">Print</a> --> 
							<input type="button" name="remark_save" value="Remark Save" class="btn btn-primary btn-sm" onclick='ajax_combo3("assign_role_prac_save.php","#assign_letter","#SaveMessage","",".body_overlay","Remark")' >
							<input type="button" name="SendBulkMail" value="Send Bulk Mail" class="btn btn-primary btn-sm" onclick='ajax_combo3("assign_role_prac_save.php","#assign_letter","#SaveMessage","",".body_overlay","BulkTeacherMail")' >
							</td>
						</tr>
						<? }elseif($SrNo==0){ ?>
							<tr>
								<td colspan="15"><p style="font-size: 12px;color: red;text-align: center;">No Records Found..!</p></td>
							</tr>
						<? }?>
						<input type="hidden" name="m_view" value="<? echo $m_view; ?>">
						<input type="hidden" name="m_mode" value="<? echo $m_mode; ?>">
					</table>
				</div>
			
		</div>
	</div>
</div><? }?> <br><br>