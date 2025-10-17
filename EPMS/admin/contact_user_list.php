<?php 
ini_set("display_errors","0");
require_once("../shared/config.php");
require_once("../shared/funclib/func_chklogs.php");
require_once("../shared/funclib/func_fetch.php");
require_once("../shared/funclib/func_combobox.php");
require_once("../shared/table_config.php");
require_once("../shared/header_menu2.php");
require_once("../shared/combo.php");
$fact_login=$_SESSION['froleid'];
$scrut_login=$_SESSION['scroleid'];
$hod_login=$_SESSION['hroleid'];
$CgCode=$_SESSION['CgCode'];
if($CgCode){
	$sel_college=get_val("select CgId from Colleges where CgCode='$CgCode' limit 1","CgId");
	$sel_faculty=get_val("select CfFcId from Colleges where CgCode='$CgCode' limit 1","CfFcId");
}
?>
<html>
<head>
<style>
table thead tr {
    background-color:#d8d6d4;
}
table thead th {
    font-size:12px;
    padding:3px !important;
    padding-left:05px !important;
}
table tbody td {
    font-size:12px;
    padding:2px !important;
    padding-left:05px !important;
}
.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: absolute;left: 0;top: 0;width: 100%;height: 100%;display: none;}
.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
<script src="../ajax_js.js"></script>
<script>
$(document).ready(function()
{
    changeHashOnLoad();
	$("#sel_faculty" ).prop( "disabled", true );
	$("#sel_college" ).prop( "disabled", true );
	$('#btn_msg').hide();
	
    $("#user_type").change(function(){
		$('.abc').hide();
		$('#btn_msg').hide();
		var user_type=document.getElementById('user_type').value;
		ajax_combo3("view_contact_user_list.php","#user_list","#show_list","",".body_overlay","show_list");
    });
});

$(document).ready(function(){
  $("#myInput").on("keyup", function() {
    var value = $(this).val().toLowerCase();
    $("#myTable tr").filter(function() {
      $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
    });
  });
});
</script>
</head>
<body onload="return disable();">
<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
<form name="user_list" id="user_list" method="post" autocomplete="off">
<div class="container-fluid">
	<form name="usr_list" id="usr_list" method="POST" autocomplete="off">
	<div class="col-md-12">
		<div class="form-group col-md-2">
			<label for="Username">User Type</label>
            <select name="user_type" id="user_type" class="form-control input-sm">
                <option value="">Select</option>
                <option value="CCR">Result</option>
                <option value="CCE">Eligibility</option>
                <option value="CCA">Academic</option>
                <option value="CCEX">Exam</option>
            <select>
		</div>
		<div class="form-group col-md-2">
			<? select_faculty("","","","","form-control input-sm",'',''); ?>
            <input type="hidden" name="hid_facid" id="hid_facid" value="<?echo $sel_faculty;?>" />
		</div>
		<div class="form-group col-md-3" id="colleges">
			<? select_college("","","","form-control input-sm","","","",""); ?>
            <input type="hidden" name="hid_cgid" id="hid_cgid" value="<?echo $sel_college;?>" />
		</div>
		<div class="col-md-2" style="padding-top:24px;">
            <input id="myInput" class="form-control input-sm" type="text" placeholder="Enter To Search...">
        </div>
		<div class="form-group col-md-3" style="margin-top:23px;">
			<button class="btn btn-success btn-sm" type="button" name="btn_cncl" id="btn_cncl" onclick="window.location.assign('CreateContactPerson.php');">Create New Contact</button>
        </div>
	</div>
	<div class="col-md-12" id="show_list">
	</div>
	</form>
</div>
</form>
</body>
<?php require_once("../shared/footer.php"); ?>
</html>