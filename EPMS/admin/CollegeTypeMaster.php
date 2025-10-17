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
	<form method="post" name="CoTypeFrm" id="CoTypeFrm" autocomplete="off" class="form-group">
	<input name="CTypeId" type="hidden" value="<?php echo $CTypeId;?>" />
	<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
	<div class="container-fluid">
	<div class="panel panel-default">
		<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Add College Type Detail</strong></div>
		<div class="panel-body" style="background-color:#eeeeee;">
			<?php $width=100/7; $style="style='padding:0px 5px 0px 1px; border:0px;'" ?>
			<div class="table-responsive">
				<div class="form-group col-md-2">
					<label>College Type <span style="color:red">*</span></label>
					<input type="text" name="CoType" id="CoType" value="<?echo $CoType;?>" class="form-control input-sm">
				</div>
				<div class="form-group col-md-2">
					<label>Sequence<span style="color:red">*</span></label>
					<input type="number" name="CoSeq" id="CoSeq" value="<?echo $CoSeq;?>" class="form-control input-sm">
				</div>
				<div class="form-group col-md-2">
					<? select_yesno("Is Active?","CoTypeStat",$CoTypeStat,$disabled,$onclick,"","","1"); ?>
				</div>
				<div class="col-md-1">
				 	<input class="btn btn-primary btn-sm" type="button" name="btn_save" id="btn_save" value="Save" style="margin-top:22px; width:100%;" onclick='return ajax_combo3("CoTypeMasterSave.php","#CoTypeFrm","#CoTyp_display","",".body_overlay","SaveCoTyp");'>
				</div>
				 <div class="col-md-1">
					<a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:22px; width:100%;" /></a>
				</div>
			</div>
		</div>
	</div>
	<div id="CoTyp_display">
		<?include("CoTypeMasterTbl.php");?>
	</div>
</div>
</form>
</body>
</html>