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
control.makeTransliteratable(['ReligionNameM']);
}
google.setOnLoadCallback(onLoad);
</script>
</head>
<body>
<form method="post" name="ReligionFrm" id="ReligionFrm" autocomplete="off" class="form-group">
	<input name="ReligionId" type="hidden" value="<?php echo $ReligionId;?>" />
	<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
	<div class="container-fluid">
		<div class="panel panel-default">
			<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Add Religion</strong></div>
			<div class="panel-body" style="background-color:#eeeeee;">
				<?php $width=100/7; $style="style='padding:0px 5px 0px 1px; border:0px;'" ?>
				<div class="table-responsive">
					<div class="form-group col-md-2">
						<label id="LangCode">Religion Name<span style="color:red">*</span></label>
						<input type="text" name="ReligionName" id="ReligionName" value="<?echo $ReligionName;?>" class="form-control input-sm" maxlength="200">
					</div>
					<div class="form-group col-md-2">
						<label id="LangCode">Religion Marathi Name</label>
						<input type="text" name="ReligionNameM" id="ReligionNameM"  value="<?echo $ReligionNameM;?>" class="form-control input-sm" maxlength="200">
					</div>
					<?php if (PARAM_CONFIG_MODE == 'SRTMU') { ?>
					<div class="col-md-2 col-sm-12">
                        <label style="padding-left:0;" class="control-label" 
                        id="LabelConstitutionalCategory" for="textinput">
                        <?php 
                        if(PARAM_CONFIG_MODE=="KKH"){ echo "Social Category"; }
                        else{ echo "Constitutional Category"; }
                        ?>
                        </label><span style="color:red"> *</span>
                        <div id="ConCat">
                        <?php
                        	$SqlCategory="select CatId, CatName from CtCatMaster where CatType='1' AND IsActive='1' order by CatSeq";
                            sel_property("Category",$SqlCategory,'CatId','CatName',$Category,'0','0','','form-control input-sm','',$onclick,'','','1');
                        ?>
                        </div>
                    </div>
                	<?php } ?>
					<div class="form-group col-md-2">
						<? select_yesno("Is Active?","ReligionStat",$ReligionStat,$disabled,$onclick,"","","1"); ?>
					</div>
					 <div class="col-md-1">
					 	<input class="btn btn-primary btn-sm" type="button" name="btn_save" id="btn_save" value="Save" style="margin-top:22px; width:100%;" onclick='return ajax_combo3("ReligionMasterSave.php","#ReligionFrm","#Religion_display","",".body_overlay","SaveReligion");'>
					 </div>
					 <div class="col-md-1">
						 <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:22px; width:100%;" /></a>
					</div>
				</div>
			</div>
		</div>
		<div id="Religion_display">
				<?include("ReligionMasterTbl.php");?>
			</div>
	</div>
</form>
</body>
</html>