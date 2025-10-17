<?php
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$fact_login=$_SESSION['froleid'];
$scrut_login=$_SESSION['scroleid'];
$hod_login=$_SESSION['hroleid'];
$CgCode=$_SESSION['CgCode'];
$m_mode=$_REQUEST['mode'];
$col_code=$_REQUEST['CgCode'];
$m_sel_district=$_REQUEST['sel_district'];

if($m_mode!='add'){
	if($m_mode=='edit' and !$CgCode)
	{
		$sql_edit="select * from " . TABLE_COLLEGE . " where CgCode='$col_code'";
	}
	elseif($_SESSION['CgCode'] and $m_mode!='add'){
		$sql_edit="select * from " . TABLE_COLLEGE . " where CgCode='$CgCode'";
	}
	$res_edit=fexecute($sql_edit);
	$data=farray_fetch($res_edit);
	$col_code=$data['CgCode'];
	$col_name=$data['CgName'];
	$sel_clg_type=$data['CfCgType'];
	$m_affi_no=$data['CfCgAffilationNo'];
	$m_clg_add=$data['CfAdd1'];
	$m_col_city=$data['CfAdd2'];
	$m_sel_district=$data['CfDsId'];
	$m_sel_taluka=$data['CfTnId'];
	$m_prin_name=$data['CfCgPrinName'];
	$m_prin_contact=$data['CfCgPrinContact'];
	$m_prin_email=$data['CfCgPrinEmail'];
	$m_web_address=$data['CfCgWeb'];
	$sel_faculty=$data['CfFcId'];
	$sel_affi_type=$data['CfCgAffTo'];
	$sel_affi_stat=$data['CfCgAffStat'];
	$sel_sup_fact=get_val("Select SFacId from " . TABLE_FACULTY . " where CfFacId='$sel_faculty'","SFacId");
	//$disabled="disabled";
	$m_mode='edit';
	}
if($m_mode=='add'){
	$sel_sup_fact=$_REQUEST['sel_sup_fact'];
	$sel_faculty=$_REQUEST['sel_faculty'];
	if($sel_sup_fact!=$TempSFacId)
	{
		$sel_faculty="";
	}
	$TempSFacId=$sel_sup_fact;
	$col_code="";
	
	if($sel_sup_fact!="" and $sel_faculty!="")
	{
		$SFacCode=get_val("select SFacCode from CtSuperFaculty where SFacId='$sel_sup_fact' limit 1","SFacCode");
		$FcCode=get_val("select FcCode from Faculty where CfFacId='$sel_faculty' limit 1","FcCode");
		$CgCounter=get_val("select count(CgId) as Counter from Colleges where CfFcId='$sel_faculty'","Counter");
		$CgCounter++;
		$col_code=$SFacCode.$FcCode.$CgCounter;
		$StrLen=strlen($col_code);
		$Remainder=6-$StrLen;
		if($Remainder>0)
		{
			$AppendZero="";
			for($i=0;$i<$Remainder;$i++)
			{
				$AppendZero=$AppendZero."0";
			}
			$col_code=$SFacCode.$FcCode.$AppendZero.$CgCounter;
		}
	}
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<script>
function clg_save()
{
	var html_elements = ["sel_sup_fact","sel_faculty","col_name","col_city","sel_district","sel_taluka"];
	var html_captions = ["Super Faculty","Faculty","College Name","City","District","Taluka"];
	for(var i = 0, len = html_elements.length; i < len; i++) {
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
	
	document.col_profile.action="col_profile_save.php";
	return true;
}

function clg_upd()
{
	var html_elements = ["prin_name","prin_contact","prin_email","web_address"];
	var html_captions = ["Principal Name","Principal Landline / Mobile Number","Principal Email ID","Website Address"];
	for(var i = 0, len = html_elements.length; i < len; i++) {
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

	document.col_profile.action="col_profile_save.php?mode=colg";
	return true;
}
</script>
<style type="text/css">
input[type=text]
{
    width: 100%; 
    box-sizing: border-box;
    outline: none;
    background-color: white;
    border-radius: 0px;
    -webkit-box-sizing: border-box;
    -moz-box-sizing: border-box;
    box-sizing: border-box;
}
label {font-size: 13px;}
</style>
</head>
<body>
<?
if($_SESSION['CgCode'])
{
	?><script>
	$(document).ready(function(){
	$("#col_profile :input").prop("disabled",true);
	$("#prin_name").prop("disabled",false);
	$("#prin_contact").prop("disabled",false);
	$("#prin_email").prop("disabled",false);
	$("#web_address").prop("disabled",false);
	$("#ColgUpd").prop("disabled",false);
	$("#back").prop("disabled",false);
	});
	</script><?
}
elseif(!$_SESSION['CgCode'] and $m_mode=="edit")
{
	?><script>
	$(document).ready(function(){
		$("#CgCode").prop("disabled",true);
		$("#prin_name").prop("disabled",true);
		$("#prin_contact").prop("disabled",true);
		$("#prin_email").prop("disabled",true);
		$("#web_address").prop("disabled",true);
	});
	</script><?
}
?>
<form name="col_profile" id="col_profile" method="POST" autocomplete="off">
	<div class="container-fluid">
		<div class="panel panel-default">
			<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>College Details</strong></div>
			<div class="panel-body" style="background-color:#EEEEEE;">
				<div class="row">
					<div class="col-md-2 form-group">
						<?php select_Sfaculty("1","1","","form-control input-sm",$disabled);?>
					</div>
					<div class="col-md-2 form-group">
						<?php select_faculty(" and SFacId='$sel_sup_fact'","1","0","","form-control input-sm",$disabled); ?>
					</div>
					<div class="col-md-2 form-group">
						<label>College Code</label>
						<input type="text" class="form-control input-sm" name="CgCode" id="CgCode" maxlength="10" onkeypress="return IsAlphaNumeric(event);" ondrop="return false;" onpaste="return false;" value="<?echo $col_code;?>" Placeholder="Enter College Code" <? echo $disabled; echo " readonly";?> required />
					</div>

					<div class="col-md-6 form-group">
						<label>College Name</label>
						<input type="text" class="form-control input-sm" id="col_name" name="col_name" maxlength="150" value="<? echo $col_name;?>" Placeholder="Enter College Name" required>
					</div>
				</div>

				<div class="row">	   
					<div class="col-md-3 form-group">
						<label>College Address</label>
						<input id="col_addr" name="col_addr" type="text" maxlength="150" class="form-control input-sm" value="<?echo $m_clg_add;?>" Placeholder="Enter College Address" />
					</div>

					<div class="col-md-3 form-group">
						<label>Village / City</label>
						<input id="col_city" name="col_city" type="text" maxlength="20" class="form-control input-sm" value="<?echo $m_col_city;?>" Placeholder="Enter College City"/>
					</div>

					<div class="col-md-3 form-group">
						<label>District</label>
						<? sel_property("sel_district","select * from " . TABLE_DISTRICTS,'CfDsId','DsName',$m_sel_district,'1','0','','form-control input-sm',''); ?>
					</div>
					<div class="col-md-3 form-group">
						<label>Taluka</label>
						<? sel_property("sel_taluka","select * from " . TABLE_TOWNS . " where CfTnDsId='$m_sel_district'",'CfTnId','TnName',$m_sel_taluka,'0','0','','form-control input-sm',''); ?>
					</div>	  
				</div>
				<div class="row">
					<div class="col-md-3 form-group">
						<label>Principal Name<font style="color:red;">*</font></label>
						<input name="prin_name" id="prin_name" type="text" class="form-control input-sm" maxlength="30" value="<?echo $m_prin_name;?>" placeholder="Enter Principal Full Name"/>
					</div>

					<div class="col-md-3 form-group">
						<label>Principal Landline / Mobile Number<font style="color:red;">*</font></label>
						<input name="prin_contact" id="prin_contact" type="text" class="form-control input-sm" maxlength="10" value="<?echo $m_prin_contact;?>" pattern="[7-9]{1}[0-9]{9}" placeholder="Enter Principal Contact Number" onkeypress="javascript:return isNumber(event)"/>
					</div>

					<div class="col-md-3 form-group">
						<label>Principal Email ID<font style="color:red;">*</font></label>
						<input name="prin_email" id="prin_email" type="text" class="form-control input-sm" value="<?echo $m_prin_email;?>" maxlength="50" placeholder="Enter Principal Email ID" pattern="[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{1,63}$"/>
					</div>

					<div class="col-md-3 form-group">
						<label>Website Address<font style="color:red;">*</font></label>
						<input name="web_address" id="web_address" type="text" class="form-control input-sm" value="<?echo $m_web_address;?>" maxlength="80" placeholder="Enter College Website Address(URL)"/>
					</div>
				</div>
				<div class="row">
					<div class="col-md-2 form-group">
						<label>College Type</label>
						<?php sel_property("sel_clg_type","select * from " . TABLE_COL_TYPE,'CTypeId','CoType',$sel_clg_type,'0','0','','form-control input-sm','');?>
					</div>
					<div class="col-md-2 form-group">
						<? select_affilation($refresh,$required,$size,$m_bootstrap_css,$disabled,$condition,$onchange);?>
					</div>
					<div class="col-md-2 form-group">
						<? select_affi_status($refresh,$required,$size,$m_bootstrap_css,$disabled,$condition,$onchange);?>
					</div>
					<div class="col-md-1 form-group">
					<? 
						if(!$CgCode){
							$onclick="window.location.href='list_college.php'";
							$BtnValue="Save";
							$BtnId="UnivSave";
							$OnClick_S="return clg_save();";
						}
						elseif($CgCode!=''){
							$onclick="window.location.href='col_home.php'";
							$BtnValue="Update";
							$BtnId="ColgUpd";
							$OnClick_S="return clg_upd();";
						}
					?>
						<div style="margin-top:25px;"> 
							<button id="<?echo $BtnId;?>" class="btn btn-primary btn-sm" type="submit" onClick="<?echo $OnClick_S;?>" style="width:100%;"><?echo $BtnValue;?></button>
						</div>
					</div>
					<div class="col-md-1 form-group">
						<div style="margin-top:25px;"> 
							<button id="back" type="button" class="btn btn-danger btn-sm" onclick=<?echo $onclick;?> style="width:100%;">Back</button>
						</div>
					</div>
					<!--<div class="col-md-2 form-group">
						<label>Affilation Number</label>
						<input type="text" name="affi_no" class="form-control input-sm" maxlength="30" value="<?//echo $m_affi_no;?>" Placeholder="Enter College Affilation Number" />
					</div>-->
				</div>
				<input type="hidden" name="mode" value="<?echo $m_mode;?>">
				<input type="hidden" name="TempSFacId" value="<?echo $TempSFacId;?>">
				<? if($m_mode!='add'){ ?> <input type="hidden" name="CgCode" value="<?echo $col_code;?>"> <? }?>
			</div>
		</div>
	</div>
</form>
</body>
</html>