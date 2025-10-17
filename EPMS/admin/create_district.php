<?php
ini_set("display_errors","0");
require_once("../shared/config.php");
require_once("../shared/funclib/func_chklogs.php");
$fact_login=$_SESSION['froleid'];
$scrut_login=$_SESSION['scroleid'];
$hod_login=$_SESSION['hroleid'];
require_once("../shared/funclib/func_fetch.php");
require_once("../shared/funclib/func_combobox.php");
require_once("../shared/table_config.php");
require_once("../shared/header_menu2.php");
require_once("../shared/combo.php");
require_once("form_post.php");
if($m_mode=='edit')
{
	$sql_edit="select * from ". TABLE_DISTRICTS ." where CfDsId='$m_dsid'";
	$res_edit=fexecute($sql_edit);
	$data=farray_fetch($res_edit);
	$m_txt_dist_no=$data['DsCode'];
	$m_txt_dist_name=$data['DsName'];
	$disabled="disabled";
}
?>

<!DOCTYPE html>
<head>
<script type="text/javascript">
function chk()
{
	var html_elements = ["txt_dstcode", "txt_dist_name"];
	var html_captions = ["District Code", "District Name"];
	for (var i = 0, len = html_elements.length; i < len; i++) {
		var html=html_elements[i];
		var spj=html_captions[i];
		var avg=document.getElementsByName(html)[0].value;
		if(avg=='')
		{
			alert("Please Enter " + spj + "...!");
			document.getElementsByName(html)[0].focus();
			return false;
		}
	}
	document.district_info.action="district_save.php"
	return true;
}
</script>
</head>
<body>
<form name="district_info" method="POST">
    <div class="container-fluid" style="margin-top:-05px; padding:0px 10px 0px 10px;">
        <div class="panel panel-default"><div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Add District</strong></div>
			<div class="panel-body" style="background-color:#EEEEEE;">
				<div class="col-md-12">
					<div class="col-md-3">
						<label><b>District Code</b><font color="red">*</font></label>
						<input type="text" name="txt_dstcode" maxlength="6" value="<?echo $m_txt_dist_no;?>" class="form-control input-sm" <? echo $disabled;?> onkeypress="return IsAlphaNumeric(event);" ondrop="return false;" onpaste="return false;" />
						<!--<span id="error" style="color: Red; display: none">* Special Characters Not Allowed</span>-->
					</div>
					<div class="col-md-3">
						<label><b>District Name</b><font color="red">*</font></label>
						<input type="text" name="txt_dist_name" maxlength="20" value="<?echo $m_txt_dist_name;?>" class="form-control input-sm">
					</div> 
					<!-- <div class="col-md-2" style="padding-top:25px;">
						<button class="btn btn-primary btn-sm" name="btn_save" id="btn_save" type="submit" onclick="return chk()">Save</button>
						<button type="button" class="btn btn-danger btn-sm" name="btn_cancel" id="btn_cancel" onclick="window.location.href='list_district.php'">Back</button>
					</div> -->
					 <div class="col-md-1">
						<input class="btn btn-primary btn-sm" type="submit" name="btn_save" id="btn_save" value="Save" style="margin-top:22px; width:100%;" onclick="return chk()">
					 </div>
					 <div class="col-md-1">
						 <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:22px; width:100%;" /></a>
					</div>
				</div>
			</div>
        </div>
    </div>
    <input type="hidden" name="mode" value="<?echo $m_mode;?>">
	<input type="hidden" name="CfDsId" value="<?echo $m_dsid;?>">
</form>
<footer id="main">
<? include "../shared/footer.php";?>
</footer>
</body>
</html>