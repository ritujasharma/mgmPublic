<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$sel_state=$_REQUEST['sel_state'];
$sel_cntry=$_REQUEST['sel_cntry'];
?>
<html>
<head>
<style type="text/css">
	.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
	.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
</head>
<body>
<form method="post" name="divForm" id="divForm" autocomplete="off" class="form-group">
	<input name="DivId" type="hidden" value="<?php echo $DivId;?>" />
	<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
	<div class="container-fluid">
		<div class="panel panel-default">
			<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Division Master</strong></div>
			<div class="panel-body" style="background-color:#eeeeee;">
				<?php $width=100/7; $style="style='padding:0px 5px 0px 1px; border:0px;'" ?>
				<div class="table-responsive">
					<div class="form-group col-md-2">
					<label>Country<span style="color:red">*</span></label>
					<? $SqlCountry="select CountryId, CountryName from CtCountryMaster";
					//select_country($SqlCountry,$refresh,$required,$size,"form-control input-sm",$disabled,$label);
					sel_property("sel_cntry",$SqlCountry,"CountryId","CountryName",$sel_cntry,'1','0','',"form-control input-sm",$disabled,'ajax_combo3("DivisionMasterSave.php","#divForm","#State_Div","",".body_overlay","CntryDisplay")');
					?>
				</div>
					<div class="form-group col-md-2" id="State_Div">
					<label>State<span style="color:red">*</span></label>
					<?
					$SqlState="select StateId, StateName from CtState where CountryId='$sel_cntry' order by StateName ";
					sel_property("sel_state",$SqlState,"StateId","StateName",$sel_state,'1','0','',"form-control input-sm",$disabled,'ajax_combo3("DivisionMasterSave.php","#divForm","#Div_display","",".body_overlay","Divdisplay")');
					?>
					</div>
					<div class="form-group col-md-2">
					<label>Division Code<span style="color:red">*</span></label>
					<input type="text" name="DivCode" id="DivCode"  value="<?echo $DivCode;?>" class="form-control input-sm" maxlength="20">
					</div>
					<div class="form-group col-md-2">
					<label>Division Name<span style="color:red">*</span></label>
					<input type="text" name="DivName" id="DivName" value="<?echo $DivName;?>" class="form-control input-sm" maxlength="200">
					</div>
					<div class="form-group col-md-2">
						<? select_yesno("Is Active?","DivStat",$DivStat,$disabled,$onclick,"","","1"); ?>
					</div>
					<div class="col-md-1">
						<input class="btn btn-primary btn-sm" type="button" name="btn_save" id="btn_save" value="Save" style="margin-top:22px; width:100%;" onclick='return ajax_combo3("DivisionMasterSave.php","#divForm","#Div_display","",".body_overlay","SaveDivision");'>
					</div>
					 <div class="col-md-1">
					 <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:22px; width:100%;" /></a>
					</div>
				</div>
			</div>
		</div>
		<div id="Div_display" class="abc">
		<?
		/* if($sel_cntry!='' and $sel_state!=''){
		include("DivisionMasterTbl.php");} */?>
		</div>
	</div>
</form>
</body>
</html>