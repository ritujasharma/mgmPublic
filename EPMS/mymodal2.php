<div class="modal fade" id="myModal2" role="dialog">
	<div class="modal-dialog modal-lg" style="width:800px;">
		<div class="modal-content">
			<div class="modal-header">
			  <button type="button" class="close" data-dismiss="modal">&times;</button>
			  <h4 class="modal-title" align="center" style="font-size:20"><b>Old Teacher Registration</b></h4>
			</div>
			<div class="modal-body" style="height:190px;">
				<div class="col-md-12">
					<div class="table-responsive">
						<table width="100%" style="margin-bottom:10px;">
							<tr>
								<td width="33.33%" style="padding-left:10px;">
									<label>Aadhaar No.</label>
									<input type="number" name="ftchr_adhar" id="ftchr_adhar" class="form-control input-sm">
								</td>
								<td width="33.33%" style="padding-left:10px;">
									<label>Date of Birth</label>
									<input type="date" name="ftchr_dob" id="ftchr_dob" class="form-control input-sm">
								</td>
								<td width="33.33%" style="padding-left:10px;">
									<label>Gender</label>
									<select name="fsel_gender" class="form-control input-sm">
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
									<?select_faculty("","","","","form-control input-sm","","");?>
								</td>
								<td width="33.33%" style="padding-left:10px;">
									<label>Mob. No.</label>
									<input type="number" name="ftchr_mob" id="ftchr_mob" class="form-control input-sm">
								</td>
								<td width="33.33%" style="padding-left:10px;">
									<label>Email Id</label>
									<input type="email" name="ftchr_email" id="ftchr_email" class="form-control input-sm">
								</td>
							</tr>
						</table>
						<?if(PARAM_CONFIG_MODE=='MGM')
						{?>
							<table width="100%" style="margin-bottom:10px;">
								<tr>
									<td width="40.33%" style="padding-left:10px;">
										<label class="radio-inline">
										<input type="radio" name="InternalOl" onclick="return RmkOld(this.value);" value="I" >Internal
										</label>
										<label class="radio-inline">
										<input type="radio" name="InternalOl" onclick="return RmkOld(this.value);" value="E">External
										</label>
										<label class="radio-inline">
										<input type="radio" name="InternalOl" onclick="return RmkOld(this.value);" value="G">Guide
										</label>
									</td>
									
									<td width="60.33%" style="padding-left:10px;">
										<div id="UniqDivO" style="display: none;">
										<label>Uniq No</label>
										<input type="text" name="tchr_uniqol" id="tchr_uniqol" class="form-control input-sm">
										</div>
									</td>
								</tr>
							</table>
						<?}?>
						<table width="100%" style="">
							<tr>
								<td id="frget2" style="padding-left:10px;"></td>
							</tr>
						</table>
					</div>
				</div>
			</div>
			<div class="modal-footer">
				<div align="center">
					<input type="button" name="fbtn_reg" id="fbtn_reg" value="Submit" class="btn btn-primary btn-sm" onclick="return ajax_combo2('ajax_frget.php','#login','#frget2','','');">
					<input type="button" name="fbtn_cncl" id="fbtn_cncl" value="Close" class="btn btn-danger btn-sm" data-dismiss="modal" onclick="location.reload();">
				</div>		
			</div>
		</div>
	</div>
</div>