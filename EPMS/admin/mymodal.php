<div class="modal fade" id="myModal" role="dialog">
	<div class="modal-dialog modal-lg" style="left:auto !important; width:80% !important; height:70% !important; padding-top:0px;">
		<div class="modal-content">
			<div class="modal-header">
			  <button type="button" class="close" data-dismiss="modal" onclick="location.reload();">&times;</button>
			  <h4 class="modal-title" align="center" style="font-size:20"><b>New Teacher Registration</b></h4>
			</div>
			<div class="modal-body" style="height:230px;">
				<div class="col-md-12">
					<div class="table-responsive">
						<table width="100%" style="margin-bottom:10px;">
							<tr>
								<td width="33.33%" style="padding-left:10px;">
									<label>First Name</label>
									<input style="text-transform:uppercase;" type="text" name="tchr_name" id="tchr_name" class="form-control input-sm">
								</td>
								<td width="33.33%" style="padding-left:10px;">
									<label>Middle Name</label>
									<input style="text-transform:uppercase;" type="text" name="tchr_namem" id="tchr_namem" class="form-control input-sm">
								</td>
								<td width="33.33%" style="padding-left:10px;">
									<label>Last Name</label>
									<input style="text-transform:uppercase;" type="text" name="tchr_namel" id="tchr_namel" class="form-control input-sm">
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
								<?if($_SESSION['froleid']){?>
								<td width="<?echo $Width1;?>" style="padding-left:10px;">
									<?select_faculty("","","","","form-control input-sm","","","","sel_fac","sel_fac");?>
								</td>
								<?}?>
								<td width="<?echo $Width2;?>" style="padding-left:10px;">
									<label>Date of Birth</label>
									<input type="date" name="tchr_dob" id="tchr_dob" class="form-control input-sm">
								</td>
								<td width="<?echo $Width3;?>" style="padding-left:10px;">
									<label>Gender</label>
									<select name="sel_gender" class="form-control input-sm">
										<option value="">Select</option>
										<option value="M">Male</option>
										<option value="F">Female</option>
										<option value="T">Transgender</option>
									</select>
								</td>
							</tr>
						</table>
						<table width="100%" style="margin-bottom:10px;">
							<tr>
								<td width="33.33%" style="padding-left:10px;">
									<label>Mob. No.</label>
									<input type="number" name="tchr_mob" id="tchr_mob" class="form-control input-sm" maxlength="10">
								</td>
								<td width="66.66%" style="padding-left:10px;">
									<label>Email Id</label>
									<input type="email" name="tchr_email" id="tchr_email" class="form-control input-sm">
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
						<div id="frget1">
						</div>
					</div>
				</div>
			</div>
			<div class="modal-footer">
				<div align="center">
					<input type="button" name="btn_reg" id="btn_reg" value="Register" class="btn btn-primary btn-sm" onclick="return ajax_combo1('ajax_reg_chk.php','#exam_list','#frget1','','');">
					<input type="button" name="btn_cncl" id="btn_cncl" value="Close" class="btn btn-danger btn-sm" data-dismiss="modal" onclick="location.reload();">
				</div>		
			</div>
		</div>
	</div>
</div>
<?if($_SESSION['CgCode']){?>
<input type="hidden" name="sel_fac" id="sel_fac" value="<?echo $sel_fac;?>" />
<?}?>