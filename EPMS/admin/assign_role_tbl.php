<?
require_once("../shared/shared_files.php");
require_once("../shared/pagination.class.php");
?>
<div class="container-fluid">
	<div class="row">
		<div class="col-md-12">
				<?php
				$m_query="select TeId from ". TABLE_ASSIGN_ROLE ." where SnNo='$sel_session' and CntId='$sel_center' and RoleId='$sel_role' and CgId='-1' and Centre_type='TH' and ExmId='$ExmId' and Batch='1' ";	
				$res = fexecute($m_query);
				while($info=farray_fetch($res))
				{
				  $old_te_id[]=$info['TeId'];
				}
				if ($sel_role=='R6') 
				{
					$query1="select TeId from ". TABLE_ASSIGN_ROLE ." where SnNo='$sel_session' and RoleId!='' and CgId='-1' and Centre_type='TH' and ExmId='$ExmId' and Batch='1' and CntId='$sel_center'";
				}else{
				$query1="select TeId from ". TABLE_ASSIGN_ROLE ." where SnNo='$sel_session' and RoleId!='' and CgId='-1' and Centre_type='TH' and ExmId='$ExmId' and Batch='1'";}
				//and RoleId='$sel_role'  and CntId='$sel_center'
				//$query1="select TeId from ". TABLE_ASSIGN_ROLE ." where SnNo='$sel_session' and CntId='$sel_center' and RoleId!='$sel_role' and RoleId!='' and CgId='-1' and Centre_type='TH' and ExmId='$ExmId' and AcptStat!='N'";
				$res1 = fexecute($query1);
				while($info1=farray_fetch($res1))
				{
					//$all_te_id[]=$info1['TeId']; commented for gettting all teacher from table for giving multiple appointment.
				} 
				?>
			<div class="wrap">
				<table class="table mytable table-hover table-bordered table-inverse" style="margin-bottom:0px;">
					<tr style="background-color: #d8d6d4; color: Black;font-family:arial;">
						<th width="05%" style="padding-left:10px;">Sr.No.</th>
						<?if($sel_role=='R6' or $sel_role=='R16' or $sel_role=='R19' or $sel_role=='R50' or $sel_role=='R44' or $sel_role=='R47'){?>
							<th width="15%" style="padding-left:10px;">Name Of College</th>
							<th width="10%" style="padding-left:10px;">College Code</th>
						<?}?>
						<th width="20%" style="padding-left:10px;">Name of Teacher</th>
						<?//if($sel_role=='R6'){?>
							<th width="20%" style="padding-left:10px;">Mobile No</th>
							<th width="20%" style="padding-left:10px;">Email Id</th>
						<?//}?>
						<th width="10%" style="text-align:center;">Assign<br>
							<!-- <input type="button" id="toggle" value="Select All" style="color:Black;" onClick="do_this()" /> -->
						</th>
					</tr>
				</table>
				<div class="inner_table">
					<table class="table mytable table-hover table-bordered table-inverse">
					<?php
					
					//$count=get_val("select count(*) as cnt from CtAssignRole where RoleId='$sel_role' and CntId='$sel_center' and ExmId='$ExmId' and SnNo='$sel_session' and Batch='1'","cnt");commented for gettting all teacher from table for giving multiple appointment.
					$count=0;
					$search_value=$search_t;
					if ($SpclValue=='UpdateTeacher') 
					{
						$Exp=array_filter(explode('|', $SpclId));
						$TeId=$Exp[1];
						$AutoId=$Exp[2];
						$query="select TId,FullName,MiddleName,LastName,Mobile,EmailID,CgId,CgCode from " . TABLE_TPROFILE . " where TId='$TeId' ";
					}elseif($count=='0')
					{
						
						if($search_value!='' and $sel_role=='R6') 
						{
							$query="select TId,FullName,MiddleName,LastName,Mobile,EmailID,CgId,CgCode from " . TABLE_TPROFILE . " where (FullName like '%" . $search_value .  "%' or Mobile like '%" . $search_value . "%' or  EmailID like '%" . $search_value .  "%') and CgId !='$sel_center' and TId not in ( '" . implode($all_te_id, "', '") . "') and IsRelieved='0'";
						}elseif($search_value!='' and $sel_role=='R16')
						{
							$query="select TId,FullName,MiddleName,LastName,Mobile,EmailID,CgId,CgCode from " . TABLE_TPROFILE . " where (FullName like '%" . $search_value .  "%' or Mobile like '%" . $search_value . "%' or  EmailID like '%" . $search_value .  "%') and CgId !='$sel_center' and TId not in ( '" . implode($all_te_id, "', '") . "') and IsRelieved='0'";
						}elseif($search_value!='' and $sel_role=='R19')
						{
							$query="select TId,FullName,MiddleName,LastName,Mobile,EmailID,CgId,CgCode from " . TABLE_TPROFILE . " where (FullName like '%" . $search_value .  "%' or Mobile like '%" . $search_value . "%' or  EmailID like '%" . $search_value .  "%') and CgId !='$sel_center' and TId not in ( '" . implode($all_te_id, "', '") . "') and IsRelieved='0'";
						}
						elseif($search_value!='' and $sel_role=='R50')
						{
							$query="select TId,FullName,MiddleName,LastName,Mobile,EmailID,CgId,CgCode from " . TABLE_TPROFILE . " where (FullName like '%" . $search_value .  "%' or Mobile like '%" . $search_value . "%' or  EmailID like '%" . $search_value .  "%') and CgId !='$sel_center' and TId not in ( '" . implode($all_te_id, "', '") . "') and IsRelieved='0'";
						}
						elseif($search_value!='' and $sel_role=='R44')
						{
							$query="select TId,FullName,MiddleName,LastName,Mobile,EmailID,CgId,CgCode from " . TABLE_TPROFILE . " where (FullName like '%" . $search_value .  "%' or Mobile like '%" . $search_value . "%' or  EmailID like '%" . $search_value .  "%') and CgId !='$sel_center' and TId not in ( '" . implode($all_te_id, "', '") . "') and IsRelieved='0'";
						}
						elseif($search_value!='' and $sel_role=='R52')
						{
							$query="select TId,FullName,MiddleName,LastName,Mobile,EmailID,CgId,CgCode from " . TABLE_TPROFILE . " where (FullName like '%" . $search_value .  "%' or Mobile like '%" . $search_value . "%' or  EmailID like '%" . $search_value .  "%') and CgId !='$sel_center' and TId not in ( '" . implode($all_te_id, "', '") . "') and IsRelieved='0'";
						}
						elseif($sel_role=='R5' or $sel_role=='R7' or $sel_role=='R15' or $sel_role=='R17' or $sel_role=='R18' or $sel_role=='R20' or $sel_role=='R45' or $sel_role=='R46' or $sel_role=='R48' or $sel_role=='R49' or $sel_role=='R52' or $sel_role=='R53')
						{
							$query = "select TId,FullName,MiddleName,LastName,Mobile,EmailID,CgCode from " . TABLE_TPROFILE . " where CgId='$sel_center' and TId not in ( '" . implode($all_te_id, "', '") . "') and IsRelieved='0'";
						}
					}
					$result = fexecute($query);
					$cnt=fnum_rows($result);
					$m_count=0;
					while($rows=farray_fetch($result))
					{
						$m_id = $rows['TId'];
						$m_name = $rows['FullName'];
						$MiddleName = $rows['MiddleName'];
						$LastName = $rows['LastName'];
						$tmobile= $rows['Mobile'];
						$temail= $rows['EmailID'];
						$CgId=$rows['CgId'];
						$college_name=get_val("select CgName from ". TABLE_COLLEGE ." where CgId='$CgId'","CgName");
						$CgCode=$rows['CgCode'];
						$m_count++;
						$count=get_val("select count(*) as cnt from CtAssignRole where TeId='$m_id' and Div_id='$sel_division' and Dis_id='$sel_district' and SnNo='$sel_session' and CntId='$sel_center' and centre_type='TH' and ExmId='$ExmId' and AcptStat='Y' and Batch='1' and RoleId='$sel_role' limit 1","cnt"); 
						
						$disabled="";
						if ($count>0)
						{
							//$disabled="disabled";
							?>
							<input type="hidden" name="disabled_arr[]" value="<? echo $m_id; ?>">
						<?	}
						?>
						<tr>
							<td width="05%" style="padding-left:10px;"><?php echo $m_count; ?></td>
							<?if($sel_role=='R6' or $sel_role=='R16' or $sel_role=='R19' or $sel_role=='R50' or $sel_role=='R44' or $sel_role=='R47'){?>
								<td width="15%" style="padding-left:10px;"><?php echo $college_name; ?></td>	
								<td width="10%" style="padding-left:10px;"><?php echo $CgCode; ?></td>	
							<?}?>
							<td width="20%" style="padding-left:10px;"><?php echo $m_name." ".$MiddleName." ".$LastName; ?></td>
							<td width="20%" style="padding-left:10px;"><?php echo $tmobile; ?></td>	
							<td width="20%" style="padding-left:10px;"><?php echo $temail; ?></td>
							<td width="10%" style="text-align:center;">
								<input type="checkbox" name="assign[]" value="<?php echo $m_id;?>"<?php if (in_array ($m_id,$old_te_id)){ echo "checked"; } ?> <? echo $disabled;?> onClick="return validation();" />
								<input type="hidden" name="atid_arr[]" value="<?php echo $m_id;?>">
							</td>
						</tr>
					<? }
						flush();
						ob_flush();?>
					</table>
					<?
					if($cnt==0 and $count==0)
					{
						?>
						<div style="text-align:center; color:red; margin-top:20px;">
							<b>No Records Found..!</b>
						</div>
						<script type="text/javascript">
							$("#btn_save").attr("disabled",true);
						</script>
				<?  }
					elseif ($count > 0) 
					{
						$role=get_val("select role_description from RoleMaster where role_type='EXSQUAD' and role_id='$sel_role' limit 1","role_description");
						?>
						<div style="text-align:center; color:red; margin-top:20px;">
							<b><? echo $role; ?> Allready Assigned ..!</b>
						</div>
						<script type="text/javascript">
							$("#btn_save").attr("disabled",true);
						</script>
						<?
					}
					else
					{
						?>
						<script type="text/javascript">
							$("#btn_save").attr("disabled",false);
						</script>
						<?
					}
					?>
				</div>
			</div>
		</div>
	</div>	
</div>
<? if ($sel_session!="" and $ExmId!="" and $SpclValue!='UpdateTeacher') {
	?>
<div class="container-fluid">
<div class="col-md-12">
	<!--<form name="remark_form" id="remark_form" method="post" action="assign_role_remark.php" autocomplete="off">-->
	<h4>All Theory Center Details</h4>
		<div class="row">
			<div class="table-responsive">
				<table class="table mytable table-hover table-bordered table-inverse table-responsive" style="margin-bottom:0px;width: 100%;">
					<tr style="background-color: #d8d6d4; color: Black;font-family:arial;">
						<th style="padding-left:10px; width: 7%">College Code</th>
						<th style="padding-left:10px; width: 8%">Center Name</th>
						<th style="padding-left:10px;width: 8%">Role</th>
						<th style="text-align:center;width: 9%">Name Of Teacher
						</th>
						<th style="text-align:center;width: 8%">Mobile</th>
						<th style="text-align:center;width: 8%">Email</th>
						<th style="text-align:center;width: 8%">Action</th>
						<th style="text-align:center;width: 8%">Bulk Email Verify<br>
							<input type="button" id="toggle" value="Select All" style="color:Black;" onClick="do_this()" />
						</th>
						<th style="text-align:center;width: 8%">Seminar Date </th>
						<th style="text-align:center;width: 8%">From Date </th>
						<th style="text-align:center;width: 8%">To Date </th>
						<th style="text-align:center;width: 8%">Genrate PDF</th>
						<th style="text-align: center;width: 4%">Accept Status</th>
						<th>Accept or Reject By Admin</th>
						<th>Remark </th>
					</tr>
				
					<?
					if ($SessionCgId!='') 
					{
						$CentCond="and CntId='$sel_center'";
					}
					$perPage = new PerPage("50");
				    $paginationlink = "assign_role_tbl.php?page=";
				    $formid='#assign_role';
				    $responseid='#ShowTList';
				    $loaderclass='.body_overlay';
				    $page = 1;
				    if(!empty($_REQUEST["page"])) {
				        $page = $_REQUEST["page"];
				    }
				    $start = ($page-1)*$perPage->perpage;
				    if($start < 0) { $start = 0; }
				    $query="select * from ". TABLE_ASSIGN_ROLE ." where Centre_type='TH' and ExmId='$ExmId' and SnNo='$sel_session' and from_date!='0000-00-00' and to_date!='0000-00-00' and Batch='1' $CentCond and RoleId='$sel_role'";// and RoleId='$sel_role' and CntId='$sel_center'
				    $Query =  $query . " limit " . $start . "," . $perPage->perpage;
				    $Result=fexecute($Query); 
				    if(empty($rowcount)) {
				        $Result  = mysqli_query($conn,$query);
				        $rowcount=mysqli_num_rows($Result);
				    }
				    
				    ?><script>
				        $("#rowcount").val('<? echo $rowcount; ?>');
				    </script><?
				    $perpageresult = $perPage->getAllPageLinks($rowcount,$paginationlink,$formid,$responseid,$loaderclass);
				    
					while ($data=farray_fetch($Result1)) 
					{
						$id=$data['id'];
						$TeId = $data['TeId'];
						$session=$data['SnNo'];
						$RoleId=$data['RoleId'];
						$role=get_val("select role_description from RoleMaster where role_type='EXSQUAD' and role_id='$RoleId' limit 1","role_description");
						//$TeId=$data['TeId'];
						$TeacherProf="select FullName,MiddleName,LastName,Mobile,EmailID,LoginId from " . TABLE_TPROFILE ." where TId='$TeId' and IsRelieved='0'";
						$ResTeach=fexecute($TeacherProf);
						$DataTeach=farray_fetch($ResTeach);
						extract($DataTeach);
						$t_name=$FullName;
						$t_mname=$MiddleName;
						$t_lname=$LastName;
						$t_mono=$Mobile;
						$t_email=$EmailID;
						$CtLoginSql="select uname,upass_d from CtLogin where login_id='$LoginId' limit 1";
						$ResCtlogin=fexecute($CtLoginSql);
						$DataCtLogin=farray_fetch($ResCtlogin);
						extract($DataCtLogin);
						$getsinglerec="select from_date,to_date,CntId,sem_date,AcptStat,SentDate,Remark from ". TABLE_ASSIGN_ROLE ." where id='$id'";
						$ressingle=fexecute($getsinglerec);
						$singdata=farray_fetch($ressingle);
						$CntId=$singdata['CntId'];
						$from_d=$singdata['from_date'];
						$to_d=$singdata['to_date'];
						$sem_d=$singdata['sem_date'];
						$AcptStat=$singdata['AcptStat'];
						$SentDate=$singdata['SentDate'];
						$Remark=$singdata['Remark'];
						$CgSql="select CgCode,CgName from ". TABLE_COLLEGE ." where CgId='$CntId' limit 1";
						$ResCg=fexecute($CgSql);
						$DataCg=farray_fetch($ResCg);
						extract($DataCg);
						$center_code=$CgCode;
						$center_name=$CgName;
						$sem_date = date("d/m/Y", strtotime($sem_d));
						$from_date = date("d/m/Y", strtotime($from_d));
						$to_date = date("d/m/Y", strtotime($to_d));
						
				 ?>
						<tr>
							<td style="padding-left:10px;width: 7%"><? echo $center_code;?></td>
							<td style="padding-left:10px;width: 8%"><? echo $center_name;?></td>
							<td style="padding-left:10px;width: 9%"><? echo $role;?>
								<input type="hidden" name="TeacherRole_<? echo $TeId; ?>" value='<? echo $role; ?>' >
								<input type="hidden" name="uname_<?echo $TeId;?>" value="<?echo $uname;?>">
								<input type="hidden" name="upass_d_<?echo $TeId;?>" value="<?echo $upass_d;?>">
							</td>
							<td style="padding-left:10px;width: 8%"><? echo $t_name." ".$t_mname." ".$t_lname; ?>
								<input type="hidden" name="TeacherName_<? echo $TeId; ?>" value='<? echo $t_name." ".$t_mname." ".$t_lname; ?>' >
							</td>
							<td style="padding-left:10px;width: 8%"><? echo $t_mono; ?></td>
							<td style="padding-left:10px;width: 8%"><? echo $t_email; ?>
								<input type="hidden" name="TeacherMail_<? echo $TeId; ?>" value='<? echo $t_email; ?>' >
							</td>
							<?$upstring="|".$TeId."|".$id; ?>
							<td style="padding-left:10px;width: 8%">
								<a href="#" onclick='ajax_combo3("assign_role_save.php","#assign_role","#ShowTList","",".body_overlay","UpdateTeacher","<? echo $upstring; ?>")' ><i class="fa fa-pencil-square" aria-hidden="true" style="color:black;font-size:18px;"></i>

								</a> 
								<span>
								<a href="#" onclick="return del_sess(<?echo $id; ?>);"><i class="fa fa-trash-o" aria-hidden="true" style="color:red;font-size:18px;"></i></a><span></td>
							<td style="padding-left:10px; text-align: center;width: 8%">
								<? if($SentDate!=''){?><span style="color:red;">Mail Sent</span><? }else{?>
								<input type="checkbox" name="BulkTId[]" id="BulkTId" value="<? echo $TeId; ?>">
								<? }?>
								
							</td>
							<td style="padding-left:10px;width: 8%"><?
							if ($RoleId!='R7' and $RoleId!='R17' and $RoleId!='R20' and $RoleId!='46' and $RoleId!='49' and $RoleId!='53') { if($sem_date=='0000-00-00' or $sem_date=='30/11/-0001'){echo "";}else{echo $sem_date;} }?></td>
							<td style="padding-left:10px;width: 8%"><? echo $from_date; ?></td>
							<td style="padding-left:10px;width: 8%"><? echo $to_date; ?></td>
							
							<td style="text-align: center;width: 8%">
								<? //if ($AcptStat!='N') FOR accept status 
								//{ ?>
								<a href="letter_appointment_th.php?id=<? echo $TeId;?>&sel_session=<? echo $m_sel_session; ?>&ExmId=<? echo $ExmId; ?>&AutoId=<?echo $id;?>" target="_blank"><i class="fa fa-file-pdf-o" aria-hidden="true" style="font-size: 20px;color: red;"></i></a>&nbsp;&nbsp;
								<? //}?>
							</td>
							<td style="text-align: center;width: 4%" ><? if($AcptStat=='Y'){ echo "Accepted";}elseif($AcptStat=='N'){ echo "Rejectd";} ?></td>
							<td><? if($SentDate!=''){?>
								<a href="#" onclick="return Accept_Status(<?echo $id; ?>);" class="btn btn-primary btn-xs">Acccept</a>
								<a href="#" onclick="return Reject_Status(<?echo $id; ?>);" class="btn btn-danger btn-xs">Reject</a>
							<? } ?>
							</td>
							<td><!--<input type="text" name="remark_<? //echo $TeId; ?>" id="remark" value="">-->
							<input type="text" name="remark[]" id="remark" value="">
							<span><? echo $Remark;?></span> <input type="hidden" name="Tid[]" id="TId[]" value="<? echo $id;?>"> 

							</td>
						</tr>
						
						<? } ?>
						<tr>
							<td colspan="15" align="center"><a href="assign_role_print.php?sel_session=<? echo $m_sel_session;?>&ExmId=<? echo $ExmId; ?>&RoleId=<? echo $sel_role;?>" target="_blank" class="btn btn-success btn-sm">Print</a> 
							<input type="button" name="remark_save" value="Remark Save" class="btn btn-primary btn-sm" onclick='ajax_combo3("assign_role_save.php","#assign_role","#SaveMessage","",".body_overlay","Remark")' >
							<input type="button" name="SendBulkMail" value="Send Bulk Mail" class="btn btn-primary btn-sm" onclick='ajax_combo3("assign_role_save.php","#assign_role","#SaveMessage","",".body_overlay","BulkTeacherMail")' >
							</td>
						</tr>
						<input type="hidden" name="m_view" value="<? echo $m_view; ?>">
						<input type="hidden" name="m_mode" value="<? echo $m_mode; ?>">
					</table>
				</div>
			
		</div>
	</div>
</div> 
<input type='hidden' name='page_href' id='page_href' value='<? echo $page; ?>'>
<?
if(!empty($perpageresult))
{
    ?> 
    <br>
    <div id="pagination"><? echo $perpageresult; ?></div> <?
}
}?> <br><br>
