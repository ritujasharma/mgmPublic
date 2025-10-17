<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
extract($_POST);
?>
<!DOCTYPE html>
<html>
<head>
	<style type="text/css">
	.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
	.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
<script type="text/javascript" src="../js/jsapi.js"></script>
<!-- <script type="text/javascript" src="../js/JsFunctions.js"></script> -->
<!-- <script type="text/javascript" src="../js/ajax_js.js"></script> -->
<script type="text/javascript" src="../js/moment.min.js"></script>
<script type="text/javascript">
    function paid(){
        document.ReligionFrm.action='../phpToolKit/Sample Project - Standard/meTrnReq.php';
    }
</script>
<script type="text/javascript">
	
// Load the Google Transliterate API
google.load("elements", "1", {
    packages: "transliteration"
});

function onLoad() {
var options = {
    sourceLanguage:
        google.elements.transliteration.LanguageCode.ENGLISH,
    destinationLanguage:
        [google.elements.transliteration.LanguageCode.MARATHI],
    shortcutKey: 'ctrl+g',
    transliterationEnabled: true
};
// Create an instance on TransliterationControl with the required options.
var control = new google.elements.transliteration.TransliterationControl(options);
// Enable transliteration in the textbox with id 'transliterateTextarea'.
control.makeTransliteratable(['MinorityNameM']);
}
google.setOnLoadCallback(onLoad);
</script>
</head>
<body>
<form method="post" name="MinForm" id="MinForm" autocomplete="off" class="form-group">
	<input name="MinorityId" type="hidden" value="<?php echo $MinorityId;?>" />
	<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
	<div class="container-fluid">
		<div class="panel panel-default">
			<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Add Minority</strong></div>
			<div class="panel-body" style="background-color:#eeeeee;">
				<?php $width=100/7; $style="style='padding:0px 5px 0px 1px; border:0px;'" ?>
				<div class="table-responsive">
					<div class="form-group col-md-2">
					<?
						SelectCodes($condition,"1","form-control input-sm","MinorityTypeId",'ajax_combo3("MinorityMasterSave.php","#MinForm","#Minority_display","",".body_overlay","MinTypeDisp")',"1","Minority Type",'MIN_TYP');
					?>
				</div>
				<div class="form-group col-md-2">
					<label>Minority Code<span style="color:red">*</span></label>
					<input type="text" name="MinorityCode" id="MinorityCode" value="<?echo $MinorityCode;?>" class="form-control input-sm" maxlength="20">
				</div>
				<div class="form-group col-md-2">
					<label>Minority Name<span style="color:red">*</span></label>
					<input type="text" name="MinorityName" id="MinorityName" value="<?echo $MinorityName;?>" class="form-control input-sm" maxlength="200">
				</div>
				<div class="form-group col-md-2">
					<label id="LangCode">Minority Name in Marathi</label>
					<input type="text" name="MinorityNameM" id="MinorityNameM"  value="<?echo $MinorityNameM;?>" class="form-control input-sm" maxlength="200">
				</div>
				<div class="form-group col-md-2">
					<? select_yesno("Is Active?","MinorityStat",$MinorityStat,$disabled,$onclick,"","","1"); ?>
				</div>
				<div class="form-group col-md-1">
					<input class="btn btn-primary btn-sm" type="button" name="btn_save" id="btn_save" value="Save" style="margin-top:22px; width:100%;" onclick='return ajax_combo3("MinorityMasterSave.php","#MinForm","#Minority_display","",".body_overlay","SaveMin");'>
				</div>
				 <div class="col-md-1">
					 <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:22px; width:100%;" /></a>
				</div>
				</div>
			</div>
		</div>
		<div id="Minority_display">
			<?include("MinorityMasterTbl.php");?>
		</div>
	</div>
</form>
</body>
</html>