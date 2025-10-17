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
	$sql_edit="select * from ". TABLE_TOWNS ." where CfTnId='$m_tnid'";
	$res_edit=fexecute($sql_edit);
	$data=farray_fetch($res_edit);
	$m_txt_town_no=$data['TnCode'];
	$m_txt_town_name=$data['TnName'];	
	$m_sel_district=$data['CfTnDsId'];
	$disabled="disabled";
}?>
<html>
<head>
<script type="text/javascript">
function chk()
{
	var html_elements = ["sel_district","txt_towncode", "txt_town_name"];
	var html_captions = ["District","Town Code", "Town Name"];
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
	document.town_info.action="town_save.php"
	return true;
}
</script>
<style type="text/css">
  .errorMsg {  /* for error messages */
   color: red;
}
</style>
</head>
<body>
<form name="town_info" method="POST">
    <div class="container-fluid" style="margin-top:-05px; padding:0px 10px 0px 10px;">
        <div class="panel panel-default"><div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Add Town</strong></div>
            <div class="panel-body" style="background-color:#EEEEEE;">
                <div class="col-md-12">
                    <div class="col-md-3">
                        <label><b>District</b><font color="red">*</font></label>
						<?php sel_property("sel_district","select * from Districts","CfDsId","DsName",$m_sel_district,"0","1","","form-control input-sm",$disabled); ?>
                    </div>
					
					<div class="col-md-3">
						<label><b>Town Code</b><font color="red">*</font></label>
						<input type="text" name="txt_towncode" maxlength="6" value="<?echo $m_txt_town_no;?>" class="form-control input-sm" onkeypress="return IsAlphaNumeric(event);" ondrop="return false;" onpaste="return false;" <? echo $disabled;?>>
					</div>
					
					<div class="col-md-3">
						<label><b>Town Name</b><font color="red">*</font></label>
						<input type="text" name="txt_town_name" maxlength="25" value="<?echo $m_txt_town_name;?>" class="form-control input-sm">
					</div>
					
				<!-- 	<div class="col-md-2" style="padding-top: 25px;">
						<button type="submit" class="btn btn-primary btn-sm" name="btn_save" id="btn_save" type="submit" onclick="return chk()">Save</button>
						<button type="button" class="btn btn-danger btn-sm" name="btn_cancel" id="btn_cancel" onclick="window.location.href='list_towns.php'">Back</button>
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
	<input type="hidden" name="CfTnId" value="<?echo $m_tnid;?>">   
</form>
<? include "../shared/footer.php";?>
</body>
</html>