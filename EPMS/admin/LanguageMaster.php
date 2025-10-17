<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$LangId = $_REQUEST['LangId'];
$mode= $_REQUEST['mode'];
?>
<html>
<head>
<style type="text/css">
	.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
	.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
</head>
<body>
<form method="post" name="myform" id="myform" autocomplete="off" class="form-group">
<input name="LangId" type="hidden" value="<?php echo $LangId;?>" />
	<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
	<div class="container-fluid">
		<div class="panel panel-default">
		<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Add Language</strong></div>
		<div class="panel-body" style="background-color:#eeeeee;">
			<?php $width=100/7; $style="style='padding:0px 5px 0px 1px; border:0px;'" ?>
			<div class="table-responsive">
			<div class="form-group col-md-2">
			<label id="LangCode">Language Name<span style="color:red">*</span></label>
			<input type="text" name="LangName" id="LangName" value="<?echo $LangName;?>" class="form-control input-sm" maxlength="200">
			</div>
			<div class="form-group col-md-2">
				<? select_yesno("Home Language?","LangHome",$LangHome,$disabled,$onclick,"","","1"); ?>
			</div>
			<div class="form-group col-md-2">
				<? select_yesno("Is Active?","LangStat",$LangStat,$disabled,$onclick,"","","1"); ?>
			</div>
			 <div class="col-md-1">
			 <input class="btn btn-primary btn-sm" type="button" name="btn_save" id="btn_save" value="Save" style="margin-top:22px; width:100%;" onclick='return ajax_combo3("LanguageSave.php","#myform","#Lang_display","",".body_overlay","SaveLang");'>
			 </div>
			<div class="col-md-1">
				 <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:22px; width:100%;" /></a>
			</div>
			</div>
		</div>
		</div>
		<div id="Lang_display">
		<?include("LanguageMasterTbl.php");?>
		</div>
	</div>
</form>
</body>
</html>