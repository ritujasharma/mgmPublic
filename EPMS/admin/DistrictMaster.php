<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
?>
<!DOCTYPE html>
<html>
<head>
<style type="text/css">
.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
</head>
<body>
	<form method="post" name="DistFrm" id="DistFrm" autocomplete="off" class="form-group">
	<input name="CfDsId" type="hidden" value="<?php echo $CfDsId;?>" />
	<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
	<div class="container-fluid">
	<div class="panel panel-default">
		<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>District Master</strong></div>
		<div class="panel-body" style="background-color:#eeeeee;">
			<?php $width=100/7; $style="style='padding:0px 5px 0px 1px; border:0px;'" ?>
			<div class="table-responsive">
			<div class="form-group col-md-2">
					<label>Country<span style="color:red">*</span></label>
					<? $SqlCountry="select CountryId, CountryName from CtCountryMaster";
					//select_country($SqlCountry,$refresh,$required,$size,"form-control input-sm",$disabled,$label);
					sel_property("sel_cntry",$SqlCountry,"CountryId","CountryName",$sel_cntry,'1','0','',"form-control input-sm",$disabled,'ajax_combo3("DistrictMasterSave.php","#DistFrm","#State_Div","",".body_overlay","CntryDisplay")');
					?>
				</div>
				<div class="form-group col-md-2" id="State_Div">
					<label>State<span style="color:red">*</span></label>
					<?
					$SqlState="select StateId, StateName from CtState where CountryId='$sel_cntry' order by StateName ";
					sel_property("sel_state",$SqlState,"StateId","StateName",$sel_state,'1','0','',"form-control input-sm",$disabled,'ajax_combo3("DistrictMasterSave.php","#DistFrm","#td_division","",".body_overlay","State")');
					?>
					</div>
				<div class="form-group col-md-2"id="td_division">
					<?
					
					 select_division("1","1",$size,'form-control input-sm chosen',$disabled,$condition,'ajax_combo3("DistrictMasterSave.php","#DistFrm","#Dist_display","",".body_overlay","Division")',$name,"Division","1");
					?>
				</div>
				<div class="form-group col-md-2">
					<label>District Code <span style="color:red">*</span></label>
					<input type="text" name="DsCode" id="DsCode" value="<?echo $DsCode;?>" class="form-control input-sm"  maxlength="20">
				</div>
				<div class="form-group col-md-2">
					<label>District Name <span style="color:red">*</span></label>
					<input type="text" name="DsName" id="DsName" value="<?echo $DsName;?>" class="form-control input-sm"  maxlength="200">
				</div>
				<div class="form-group col-md-2">
					<? select_yesno("Home District?","DsHome",$DsHome,$disabled,'ajax_combo3("DistrictMasterSave.php","#DistFrm","#Dist_display","",".body_overlay","SaveDist")',"","","1"); ?>
				</div>
				<div class="form-group col-md-2">
					<? select_yesno("Is Active?","DsStat",$DsStat,$disabled,$onclick,"","","1"); ?>
				</div>
				<div class="col-md-1">
				 	<input class="btn btn-primary btn-sm" type="button" name="btn_save" id="btn_save" value="Save" style="margin-top:22px; width:100%;" onclick='return ajax_combo3("DistrictMasterSave.php","#DistFrm","#Dist_display","",".body_overlay","SaveDist");'>
				</div>
				 <div class="col-md-1">
					<a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:22px; width:100%;" /></a>
				</div>
			</div>
		</div>
	</div>
	<div id="Dist_display" class="abc">
		<?//include("DistrictMasterTbl.php");?>
	</div>
</div>
</form>
</body>
</html>