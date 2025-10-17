<div class="modal fade" id="OutStateT_Register" role="dialog">
	<div class="modal-dialog modal-lg" style="left:auto !important; width:80% !important; height:70% !important; padding-top:0px;">
		<div class="modal-content">
			<div class="modal-header">
			  <button type="button" class="close" data-dismiss="modal" onclick="location.reload();">&times;</button>
			  <h4 class="modal-title" align="center" style="font-size:20"><b>Out Of State Teacher Registration</b></h4>
			</div>
			<div class="modal-body" style="height:230px;">
				<div class="col-md-12">
					<div class="table-responsive">
						<table width="100%" style="margin-bottom:10px;">
							<tr>
								<td width="33.33%" style="padding-left:10px;">
									<label>First Name</label>
									<input style="text-transform:uppercase;" type="text" name="tchr_name_ost" id="tchr_name_ost" class="form-control input-sm">
								</td>
								<td width="33.33%" style="padding-left:10px;">
									<label>Middle Name</label>
									<input style="text-transform:uppercase;" type="text" name="tchr_namem_ost" id="tchr_namem_ost" class="form-control input-sm">
								</td>
								<td width="33.33%" style="padding-left:10px;">
									<label>Last Name</label>
									<input style="text-transform:uppercase;" type="text" name="tchr_namel_ost" id="tchr_namel_ost" class="form-control input-sm">
								</td>
							</tr>
						</table>
						<?
							if($_SESSION['froleid'] or $_SESSION['hroleid'] or $_SESSION['scroleid'])
							{
								$Width1="33.33%";
								$Width2="33.33%";
								$Width3="33.33%";
							}
							elseif($_SESSION['CgCode'])
							{
								$Width1="";
								$Width2="33.33%";
								$Width3="66.66%";
							}
							
						?>
						<table width="100%" style="margin-bottom:10px;">
							<tr>
								<?
								if($_SESSION['froleid'] or $_SESSION['UsrRoleId']=='R3' or $_SESSION['UsrRoleId']=='R23')
								{?>
									<td width="<?echo $Width1;?>" style="padding-left:10px;">
										<?select_faculty("","1","","","form-control input-sm","",'ajax_combo3("ajax_admin.php","#exam_list","#WrkCgId","",".body_overlay","FacIdOST")',"","sel_fac_ost","sel_fac_ost");?>
									</td>
									
									<td width="<?echo $Width1;?>" style="padding-left:10px;" id="WrkCgId">
									<?
										if(COLLEGE_MASTER_MODE=='HELATH_SCIENCE')
										{
											$condition1=" where CfFcId='$sel_fac_ost'";
										}
										else
										{
											$condition1=" where CfFcId like '%|$sel_fac_ost|%'";
										}
										select_college('','','','form-control input-sm',$disabled,$condition1,'College','','','','','','','','1');
										$condition1="";
									?>
									</td>
								<?}?>
								<td width="<?echo $Width2;?>" style="padding-left:10px;">
									<label>Date of Birth</label>
									<input type="date" name="tchr_dob_ost" id="tchr_dob_ost" class="form-control input-sm">
								</td>
							</tr>
						</table>
						<table width="100%" style="margin-bottom:10px;">
							<tr>
								<td width="33.33%" style="padding-left:10px;">
									<label>Gender</label>
									<select name="sel_gender_ost" id="sel_gender_ost" class="form-control input-sm">
										<option value="">Select</option>
										<option value="M">Male</option>
										<option value="F">Female</option>
										<option value="T">Transgender</option>
									</select>
								</td>
								<td width="33.33%" style="padding-left:10px;">
									<label>Mob. No.</label>
									<input type="number" name="tchr_mob_ost" id="tchr_mob_ost" class="form-control input-sm" maxlength="10">
								</td>
								<td width="33.33%" style="padding-left:10px;">
									<label>Email Id</label>
									<input type="email" name="tchr_email_ost" id="tchr_email_ost" class="form-control input-sm">
								</td>
							</tr>
						</table>
						<!--<table width="100%" style="margin-bottom:10px;">
							<tr>
								<td width="33.33%" style="padding-left:10px;">
									<label>Username</label>
									<input type="text" name="username" id="username" class="form-control input-sm">
								</td>
								<td width="33.33%" style="padding-left:10px;">
									<label>Password</label>
									<input type="password" name="pass" id="pass" class="form-control input-sm">
								</td>
								<td width="33.33%" style="padding-left:10px;">
									<label>Confirm Password</label>
									<input type="password" name="cnf_pass" id="cnf_pass" class="form-control input-sm">
								</td>
							</tr>
						</table>-->
						<div id="frget1_ost">
						</div>
					</div>
				</div>
			</div>
			<div class="modal-footer">
				<div align="center">
					<input type="button" name="btn_reg_ost" id="btn_reg_ost" value="Register" class="btn btn-primary btn-sm" onclick="return ajax_combo1('ajax_reg_chk_ost.php','#exam_list','#frget1_ost','','');">
					<input type="button" name="btn_cncl_ost" id="btn_cncl_ost" value="Close" class="btn btn-danger btn-sm" data-dismiss="modal" onclick="location.reload();">
				</div>		
			</div>
		</div>
	</div>
</div>
<?if($_SESSION['CgCode']){?>
<input type="hidden" name="sel_fac_ost" id="sel_fac_ost" value="<?echo $sel_fac_ost;?>" />
<?}?>