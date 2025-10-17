<!-- <div class="modal fade" id="myModal4" role="dialog">
	<div class="modal-dialog modal-lg" style="width:800px;">
		<div class="modal-content">
			<div class="modal-header">
			  <button type="button" class="close" data-dismiss="modal">&times;</button>
			  <h4 class="modal-title" align="center" style="font-size:20"><b>College Registration</b></h4>
			</div>
			<div class="modal-body" style="height:310px;">
				<div class="col-md-12">
					<div class="table-responsive">
						<table width="100%" style="margin-bottom:10px;">
							<tr>
								<td width="35%" style="padding-left:10px;">
                                <? select_faculty("","1","","","form-control input-sm","",'ajax_combo2("CollegeRegSave.php","#login","#td_college","colleges");',"","sel_fac","sel_fac"); ?>
								</td>
								<td width="65%" style="padding-left:10px;" id="td_college">
									<? select_college("","","","form-control input-sm",""," where CfFcId='$sel_fac'","",''); ?>
								</td>
							</tr>
						</table>
						<table width="100%" style="margin-bottom:10px;">
							<tr>
								<td width="33.33%" style="padding-left:10px;">
                                    <label>First Name</label>
									<input type="text" name="fname" id="fname" class="form-control input-sm">
								</td>
								<td width="33.33%" style="padding-left:10px;">
                                    <label>Middle Name</label>
									<input type="text" name="mname" id="mname" class="form-control input-sm">
								</td>
								<td width="33.33%" style="padding-left:10px;">
                                    <label>Last Name</label>
									<input type="text" name="lname" id="lname" class="form-control input-sm">
								</td>
							</tr>
						</table>
						<table width="100%" style="margin-bottom:10px;">
							<tr>
                                <td width="33.33%" style="padding-left:10px;">
                                <label>Email Id</label>
									<input type="email" name="clg_prin_email" id="clg_prin_email" class="form-control input-sm">
								</td>
                                <td width="33.33%" style="padding-left:10px;">
									<label>Mobile No.</label>
									<input type="number" name="clg_prin_mob" id="clg_prin_mob" class="form-control input-sm">
								</td>
                                <td width="33.33%" style="padding-left:10px;">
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
						</table>
						<div id="frget_clg">
						</div>
					</div>
				</div>
			</div>
			<div class="modal-footer">
				<div align="center">
					<input type="button" name="btn_reg_clg" id="btn_reg_clg" value="Register" class="btn btn-primary btn-sm" onclick="return ajax_combo1('ajax_reg_chk_clg.php','#login','#frget_clg','','');">
					<input type="button" name="btn_cncl" id="btn_cncl" value="Close" class="btn btn-danger btn-sm" data-dismiss="modal" onclick="location.reload();">
				</div>		
			</div>
		</div>
	</div>
</div> -->