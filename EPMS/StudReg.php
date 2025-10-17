<div class="modal fade" id="StudReg" role="dialog">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			<div class="modal-header">
			  <a href="stud_login.php" class="close">&times;</a>
			  <h4 class="modal-title" align="center" style="font-size:20"><b>New Student Registration</b></h4>
			</div>
			<div class="modal-body">
				<div class="row">
                    <div class="col-md-6">
                        <label>Enter Permanent Registration Number (PRN)</label>
                        <input type="text" name="StudRegNo" id="StudRegNo" class="form-control input-sm" maxlength="30">
                    </div>
					<div class="col-md-3">
						<label>Date Of Birth</label>
						<input type="date" name="StudDob" id="StudDob" class="form-control input-sm">
					</div>
                    <div class="col-md-3">
                        <div style="padding-top:25px;"></div>
                        <input style="width:100%;" type="button" name="BtnChkRgNo" id="BtnChkRgNo" value="Check PRN" class="btn btn-primary btn-sm" onclick="return ajax_combo2('StudRegSave.php','#stu_login','#ChkPrnErr','BtnCheck','');">
                    </div>
                </div>
                <div id="ChkPrnErr" style="padding-top:5px;"></div>
                
                <!--<div class="row MobEmail" style="display:none;">
                    <br>
                    <div class="col-md-6">
                        <label>Enter Mobile No.</label>
                        <input type="number" name="StudMob" id="StudMob" class="form-control input-sm">
                    </div>
                    <div class="col-md-2">
                        <label>Enter OTP</label>
                        <input type="number" name="MobOtp" id="MobOtp" class="form-control input-sm" readonly>
                    </div>
                    <div class="col-md-2">
                        <div style="padding-top:25px;"></div>
                        
                        <input style="width:100%;" type="button" name="BtnSendMOtp" id="BtnSendMOtp" value="Send OTP" class="btn btn-primary btn-sm" onclick="return ajax_combo2('StudRegSave.php','#stu_login','#ErrMOtp','BtnSMOtp','');">

                        <input style="width:100%; display:none;" type="button" name="BtnVerifyMOtp" id="BtnVerifyMOtp" value="Verify OTP" class="btn btn-success btn-sm" onclick="return ajax_combo2('StudRegSave.php','#stu_login','#ErrMOtp','BtnVMOtp','');">

                        <span style="color:green; display:none;" id="MVerify"><b>VERIFIED</b></span>
                    </div>
                </div>
                <div id="ErrMOtp" style="padding-top:5px;"></div>-->
                
                <div class="row MobEmail" style="display:none;">
                    <br>
                    <div class="col-md-6">
                        <label>Enter Email Id</label>
                        <input type="email" name="StudEmail" id="StudEmail" class="form-control input-sm">
                    </div>
                    <div class="col-md-2">
                        <label>Enter OTP</label>
                        <input type="number" name="EmailOtp" id="EmailOtp" class="form-control input-sm" readonly>
                    </div>
                    <div class="col-md-2">
                        <div style="padding-top:25px;"></div>
                        <input style="width:100%;" type="button" name="BtnSendEOtp" id="BtnSendEOtp" value="Send OTP" class="btn btn-primary btn-sm" onclick="return ajax_combo2('StudRegSave.php','#stu_login','#ErrEOtp','BtnSEOtp','');">

                        <input style="width:100%;display:none;" type="button" name="BtnVerifyEOtp" id="BtnVerifyEOtp" value="Verify OTP" class="btn btn-success btn-sm" onclick="return ajax_combo2('StudRegSave.php','#stu_login','#ErrEOtp','BtnVEOtp','');">

                        <span style="color:green; display:none;" id="EVerify"><b>VERIFIED</b></span>
                    </div>
                </div>
                <div id="ErrEOtp" style="padding-top:5px;"></div>
                
                <div class="row PwdTab" style="display:none;">
                    <br>
                    <div class="col-md-4">
                        <label>Enter Password</label>
                        <input type="password" name="StudPass" id="StudPass" class="form-control input-sm">
                    </div>
                    <div class="col-md-4">
                        <label>Confirm Password</label>
                        <input type="password" name="StudCPass" id="StudCPass" class="form-control input-sm">
                    </div>
                    <div class="col-md-4">
                        <div style="padding-top:25px;"></div>
                        <input style="width:100%;" type="button" name="BtnSavePass" id="BtnSavePass" value="Save Password" class="btn btn-primary btn-sm" onclick="return ajax_combo2('StudRegSave.php','#stu_login','#FinalSave','BtnSavePwd','');">
                    </div>
                </div>

                <div id="FinalSave"></div>
			</div>
			<div class="modal-footer">
			</div>
		</div>
	</div>
</div>
