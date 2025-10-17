<div class="modal fade" id="convoModal" role="dialog">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			<div class="modal-header">
			  <button type="button" class="close" data-dismiss="modal">&times;</button>
			  <h4 class="modal-title" align="center" style="font-size:20"><b>Apply For Convocation</b></h4>
			</div>
			<div class="modal-body">
				<div class="row">
					<div class="col-md-6">
						<label>Enter PRN Number</label>
						<input type="text" name="username" id="username" class="form-control input-sm" placeholder="PRN">
					</div>
					<div class="col-md-6">
						<td width="33.33%" style="padding-left:10px;">
							<label>Enter DOB</label>
							<input type="date" name="password" id="password" class="form-control input-sm" placeholder="DOB">
						</td>
					</div>
				</div>
				<div class="row"><div class="col-md-12"><div id="AjaxMsg"></div></div></div>
			</div>
			<div class="modal-footer">
				<div align="center">
					<input type="button" name="btn_reg" id="btn_reg" value="Apply" class="btn btn-primary btn-sm" onclick="return ajax_combo1('convoModalSave.php','#stu_login','#AjaxMsg','','');">
					<input type="button" name="btn_cncl" id="btn_cncl" value="Close" class="btn btn-danger btn-sm" data-dismiss="modal" onclick="location.reload();">
				</div>		
			</div>
		</div>
	</div>
</div>
<script type="text/javascript">
	$(document).on("click",function() {
	    // alert("click");
	    $("#AjaxMsg").empty();
	});
	function ajax_combo1(ajax_php,form_name,element_id,spcl_value,message)
	{
		$.ajax({
			type:"post",
			url:ajax_php.concat("?sel_stud="+spcl_value),
			data:$(form_name).serialize(),
			beforeSend: function() {
				$(".body_overlay").fadeIn();
			},
			success: function(response){
				$('.body_overlay').fadeOut("slow");
				$(element_id).html(response);
				if(response.indexOf("COLLEGE") > -1){ alert("College Registration Done Successfully...!");  window.location.assign("index.php");}
				if(response.indexOf("SUCCESS") > -1){ alert("Teacher Registration Done Successfully...!");  window.location.assign("index.php");}
				if(response.indexOf("FAIL") > -1){ alert("Failed To Register...!"); window.location.assign("index.php");}
			}
		});
	}
</script>