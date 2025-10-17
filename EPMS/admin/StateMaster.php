<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
extract($_POST);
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
<form method="post" name="StateForm" id="StateForm" autocomplete="off" class="form-group">
<input name="StateId" type="hidden" value="<?php echo $StateId;?>" />
<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
<div class="container-fluid">
	<div class="panel panel-default">
		<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>State Master</strong></div>
		<div class="panel-body" style="background-color:#eeeeee;">
			<?php $width=100/7; $style="style='padding:0px 5px 0px 1px; border:0px;'" ?>
			<div class="table-responsive">
				<div class="form-group col-md-2">
					<label>Country<span style="color:red">*</span></label>
					<?$SqlCountry="select CountryId, CountryName from CtCountryMaster";
					//select_country($SqlCountry,$refresh,$required,$size,"form-control input-sm",$disabled,$label);
					sel_property("sel_cntry",$SqlCountry,"CountryId","CountryName",$sel_cntry,'1','0','',"form-control input-sm",$disabled,'ajax_combo3("StateMasterSave.php","#StateForm","#State_display","",".body_overlay","SateDisplay")');
					?>
				</div>
				<div class="form-group col-md-2">
					<label>State Code<span style="color:red">*</span></label>
					<input type="text" name="StateCode" id="StateCode" value="<?echo $StateCode;?>" class="form-control input-sm" maxlength="20">
				</div>
				<div class="form-group col-md-2">
					<label>State Name<span style="color:red">*</span></label>
					<input type="text" name="StateName" id="StateName" value="<?echo $StateName;?>" class="form-control input-sm" maxlength="200">
				</div>
				<div class="form-group col-md-2">
					<? select_yesno("Home State?","StateHome",$StateHome,$disabled,$onclick,"","","1"); ?>
				</div>
				<div class="form-group col-md-2">
					<? select_yesno("Is Active?","StateStat",$StateStat,$disabled,$onclick,"","","1"); ?>
				</div>
				<div class="col-md-1">
					<input class="btn btn-primary btn-sm" type="button" name="btn_save" id="btn_save" value="Save" style="margin-top:22px; width:100%;" onclick='return ajax_combo3("StateMasterSave.php","#StateForm","#State_display","",".body_overlay","SaveSate");'>
				</div>
				<div class="col-md-1">
					 <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:22px; width:100%;" /></a>
				</div>
			</div>
		</div>
	</div>
	<div id="State_display">
	<?include("StateMasterTbl.php");?>
	</div>
</div>
</form>
</body>
</html>