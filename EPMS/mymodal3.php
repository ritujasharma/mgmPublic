<div class="modal fade" id="myModal3" role="dialog">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
			  <button type="button" class="close" data-dismiss="modal">&times;</button>
			  <h4 class="modal-title" align="center" style="font-size:20"><b>Administrative Forget Password</b></h4>
			</div>
			<div class="modal-body" style="height:100px; padding-bottom:0px;">
				<div class="col-md-12">
					<div class="table-responsive">
						<table width="100%">
							<tr>
								<td width="28%" style="padding-right:5px;">
									<label>Mobile No.</label>
									<input type="number" name="adm_mob" id="adm_mob" class="form-control input-sm">
								</td>
                                <td width="04%" style="padding-right:5px;padding-left:5px;">
                                    <label></label>
                                    <div style="padding-top:10px;"><label><font color="green">OR</font></label></div>
                                </td>
								<td width="68%" style="padding-left:5px;">
									<label>Email Id</label>
									<input type="email" name="adm_email" id="adm_email" class="form-control input-sm">
								</td>
							</tr>
						</table>
						<table width="100%" style="margin-top:5px;">
							<tr>
								<td id="frget3"></td>
							</tr>
						</table>
					</div>
				</div>
			</div>
			<div class="modal-footer">
				<div align="center">
					<input type="button" name="fbtn_reg" id="fbtn_reg" value="Submit" class="btn btn-primary btn-sm" onclick="return ajax_combo2('ajax_frget_adm.php','#login','#frget3','','');">
					<input type="button" name="fbtn_cncl" id="fbtn_cncl" value="Close" class="btn btn-danger btn-sm" data-dismiss="modal" onclick="location.reload();">
				</div>		
			</div>
		</div>
	</div>
</div>