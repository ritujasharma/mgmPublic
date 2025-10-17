<?$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$PhyHandId=$_REQUEST['PhyHandId'];
?>
<html>
<head>
<style type="text/css">
	.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
	.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
</head>
<body>
<form method="post" name="phyhand" id="phyhand" autocomplete="off" class="form-group">
	<input name="PhyHandId" type="hidden" value="<?php echo $PhyHandId;?>" />
	<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
	<div class="container-fluid">
		<div class="panel panel-default">
			<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Add Physical Handicap Master Details</strong></div>
			<div class="panel-body" style="background-color:#eeeeee;">
				<?php $width=100/7; $style="style='padding:0px 5px 0px 1px; border:0px;'" ?>
				<div class="table-responsive">
					<div class="form-group col-md-2">
					<label id="LangCode">Physical Handicap Name<span style="color:red">*</span></label>
					<input type="text" name="PhyHandName" id="PhyHandName" value="<?echo $PhyHandName;?>" class="form-control input-sm" maxlength="200">
					</div>
					<div class="form-group col-md-2">
						<? select_yesno("Is Active?","PhyHandStat",$PhyHandStat,$disabled,$onclick,"","","1"); ?>
					</div>
					<div class="col-md-1">
						<input class="btn btn-primary btn-sm" type="button" name="btn_save" id="btn_save" value="Save" style="margin-top:22px; width:100%;" onclick='return ajax_combo3("PhyHandMasterSave.php","#phyhand","#PhyHand_display","",".body_overlay","SavePhyHand");'>
					</div>
					<div class="col-md-1">
						 <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:22px; width:100%;" /></a>
					</div>
				</div>
			</div>
		</div>
		<div id="PhyHand_display">
			<?include("PhyHandMasterTbl.php");?>
		</div>
	</div>
</form>
</body>
</html>