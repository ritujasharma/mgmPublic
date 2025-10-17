<script>
function myFunction() {
    var x;
    if (confirm("Dear Candidate, please make sure that Mobile No. & Email Id provided is yours as they are going to be used for sharing login credentials.") == true) 
    {
        ajax_combo2("StudGenCredSave.php","#stu_login","#FinalSave1","GenerateCred");
    } 
    else 
    {
        x = "You pressed Cancel!";
    }
    return x; 
}
</script>
<div class="modal fade" id="StudGenUnamePwd" role="dialog">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			<div class="modal-header">
			  <a href="stud_login.php" class="close">&times;</a>
			  <h4 class="modal-title" align="center" style="font-size:20"><b>Generate Login Credentials</b></h4>
			</div>
			<div class="modal-body">
				<div class="row">
                    <div class="form-group col-md-4">
                        <label>Enter PR No.</label><font color='red'><b>*</b></font>
                        <input type="text" name="HbsuStudRegNo" id="HbsuStudRegNo" maxlength='10' class="form-control input-sm">
                    </div>
					<div class="form-group col-md-4">
                        <label>Enter Seat No.</label>
                        <input type="text" name="HbsuStudSeatNo" id="HbsuStudSeatNo" maxlength='8' class="form-control input-sm">
                    </div>
                    <div class="form-group col-md-4">
                        <label>Enter Mobile No.</label><font color='red'><b>*</b></font>
                        <input type="text" name="HbsuStudMob" id="HbsuStudMob" maxlength='10' class="form-control input-sm">
                    </div>
                </div>
                <div class="row">
                    <div class="form-group col-md-8">
                        <label>Enter Email Id</label><font color='red'><b>*</b></font>
                        <input type="email" name="HbsuStudEmail" id="HbsuStudEmail" maxlength='100' class="form-control input-sm">
                    </div>
                    <div class="form-group col-md-4">
                        <div style="padding-top:25px;">
                        <input type="button" class="btn btn-primary btn-md" name="GenLoginCred" id="GenLoginCred" onclick='return myFunction();' value="Generate Credentials" />
                        <input type="button" style="margin-left:20px;" class="btn btn-danger btn-md" name="BtnCancel" id="BtnCancel" onclick="window.location.assign('stud_login.php');" value="Cancel"/>
                        </div>
                    </div>
                </div>
                <div id="FinalSave1" style="margin-left:20px;"></div>
			</div>
			<div class="modal-footer">
			</div>
		</div>
	</div>
</div>