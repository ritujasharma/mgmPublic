<div class="modal fade" id="myModal5" role="dialog">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
			  <button type="button" class="close" data-dismiss="modal">&times;</button>
			  <h4 class="modal-title" align="center" style="font-size:20"><b>Teacher Forget Password</b></h4>
			</div>
			<div class="modal-body" style="height:100px; padding-bottom:0px;">
				<div class="col-md-12">
					<div class="table-responsive">
						<table width="100%" style="margin-bottom:10px;">
							<tr>
								<td width="28%" style="padding-left:10px;">
									<label>Mob. No.</label>
									<input type="number" name="frgttchr_mob" id="frgttchr_mob" class="form-control input-sm">
								</td>
								<td width="04%" style="padding-right:5px;padding-left:5px;">
                                    <label></label>
                                    <div style="padding-top:10px;"><label><font color="green">OR</font></label></div>
                                </td>
								<td width="68%" style="padding-left:10px;">
									<label>Email Id</label>
									<input type="email" name="frgttchr_email" id="frgttchr_email" class="form-control input-sm">
								</td>
							</tr>
						</table>
						<table width="100%" style="">
							<tr>
								<td id="frget5" style="padding-left:10px;"></td>
							</tr>
						</table>
					</div>
				</div>
			</div>
			<div class="modal-footer">
				<div align="center">
					<input type="button" name="frgtbtn_reg" id="frgtbtn_reg" value="Submit" class="btn btn-primary btn-sm" onclick="return ajax_combo2('TeacherForget.php','#login','#frget5','','');">
					<input type="button" name="frgtbtn_cncl" id="frgtbtn_cncl" value="Close" class="btn btn-danger btn-sm" data-dismiss="modal" onclick="location.reload();">
				</div>		
			</div>
		</div>
	</div>
</div>