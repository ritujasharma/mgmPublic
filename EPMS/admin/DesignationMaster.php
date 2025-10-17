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
	<form method="post" name="DestFrm" id="DestFrm" autocomplete="off" class="form-group">
		<input name="DesId" type="hidden" value="<?php echo $DesId;?>" />
		<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
		<div class="container-fluid">
			<div class="panel panel-default">
				<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Add Designation Details</strong></div>
				<div class="panel-body" style="background-color:#eeeeee;">
					<?php $width=100/7; $style="style='padding:0px 5px 0px 1px; border:0px;'" ?>
					<div class="table-responsive">
						<div class="form-group col-md-2">
							<label>Designation Type<span style="color:red">*</span></label>
							<? //select_desig_type('','',$required,$size,'form-control input-sm',$disabled);'ajax_combo3("DesignationMasterSave.php","#DestFrm","#Dest_display","",".body_overlay","DesTypeDisp")'
								$sql="select CdCode, CdDesc from ". TABLE_CODES ." where CdType ='DT' order by CdSeq";
								sel_property("DesType",$sql,"CdCode","CdDesc",$DesType,"","","",'form-control input-sm',$disabled,$onclick);
							?>
						</div>
						<div class="form-group col-md-2">
							<label id="LangCode">Designation Code<span style="color:red">*</span></label>
							<input type="text" name="DesCode" id="DesCode" value="<?echo $DesCode;?>" class="form-control input-sm" maxlength="20">
						</div>
						<div class="form-group col-md-2">
							<label id="LangCode">Designation Name<span style="color:red">*</span></label>
							<input type="text" name="DesName" id="DesName" value="<?echo $DesName;?>" class="form-control input-sm" maxlength="200">
						</div>
						<div class="form-group col-md-2">
							<label id="LangCode">Designation Short Name<span style="color:red">*</span></label>
							<input type="text" name="DesShName" id="DesShName" value="<?echo $DesShName;?>" class="form-control input-sm" maxlength="30">
						</div>
						<div class="form-group col-md-2">
							<? select_yesno("Is Active?","DesStat",$DesStat,$disabled,$onclick,"","","1"); ?>
						</div>
						 <div class="col-md-1">
						 <input class="btn btn-primary btn-sm" type="button" name="btn_save" id="btn_save" value="Save" style="margin-top:22px; width:100%;" onclick='return ajax_combo3("DesignationMasterSave.php","#DestFrm","#Dest_display","",".body_overlay","SaveDest");'>
						 </div>
						<div class="col-md-1">
							 <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:22px; width:100%;" /></a>
						</div>
					</div>
				</div>
			</div>
			<div id="Dest_display">
				<?include("DesignationMasterTbl.php");?>
			</div>
		</div>
	</form>
</body>
</html>