<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$TblArray[]='CtCourseLevel';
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
	<form method="post" name="CoLvlfrm" id="CoLvlfrm" autocomplete="off" class="form-group">
		<input name="LevelId" type="hidden" value="<?php echo $LevelId;?>" />
		<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
		<div class="container-fluid">
		<div class="panel panel-default">
			<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Add Course Level</strong></div>
			<div class="panel-body" style="background-color:#eeeeee;">
				<?php $width=100/7; $style="style='padding:0px 5px 0px 1px; border:0px;'" ?>
				<div class="table-responsive">
					<div class="row">
					<div class="form-group col-md-2">
						<label>Level Code<span style="color:red">*</span></label>
						<input type="text" name="LevelCode" id="LevelCode" value="<?echo $LevelCode;?>" class="form-control input-sm">
					</div>
					<div class="form-group col-md-2">
						<label>Level Name<span style="color:red">*</span></label>
						<input type="text" name="LevelName" id="LevelName" value="<?echo $LevelName;?>" class="form-control input-sm">
					</div>
					<div class="form-group col-md-2">
						<label>Level Description<span style="color:red">*</span></label>
						<input type="text" name="LevelDesc" id="LevelDesc" value="<?echo $LevelDesc;?>" class="form-control input-sm">
					</div>
					<div class="form-group col-md-2">
						<label>Level Sequence<span style="color:red">*</span></label>
						<input type="number" name="LevelSeq" id="LevelSeq" value="<?echo $LevelSeq;?>" class="form-control input-sm">
					</div>
					<div class="form-group col-md-2">
						<label>Current Academic Order<span style="color:red">*</span></label>
						<input type="number" name="AlwCrntAcadOdr" id="AlwCrntAcadOdr" value="<?echo $AlwCrntAcadOdr;?>" class="form-control input-sm">
					</div>
					<div class="form-group col-md-2">
						<? select_yesno("Allow In Academic","AlwCrntAcad",$AlwCrntAcad,$disabled,$onclick,"","","1"); ?>
					</div>
					<div class="form-group col-md-2">
						<? select_yesno("Academic Compulsary","AlwCrntAcadCompl",$AlwCrntAcadCompl,$disabled,$onclick,"","","1"); ?>
					</div>
					<div class="col-md-1">
					 	<input class="btn btn-primary btn-sm" type="button" name="btn_save" id="btn_save" value="Save" style="margin-top:22px; width:100%;" onclick='return ajax_combo3("CourseLvlMasterSave.php","#CoLvlfrm","#CoLvl_display","",".body_overlay","SaveCoLvl");'>
					 </div>
					 <div class="col-md-1">
						 <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:22px; width:100%;" /></a>
					</div>
					</div>
				</div>
			</div>
		</div>
		<div id="CoLvl_display">
			<?include("CourseLvlMasterSaveTbl.php");?>
		</div>
	</div>
	
	</form><?$InfoSchem=GetINFORMATION_SCHEMA($TblArray,$TabFields,$mysql_database);?>
</body>
</html>