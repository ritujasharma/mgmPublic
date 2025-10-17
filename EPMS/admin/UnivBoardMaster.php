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
	.Print{
	border: none;
    background-color: #f5f5f5;
	float: right;
	font-size: 20px;
	}
</style>
<script type="text/javascript" src="../js/jsapi.js"></script>
<script type="text/javascript" src="../js/moment.min.js"></script>
<script type="text/javascript">
    function paid(){
        document.UnivFrm.action='../phpToolKit/Sample Project - Standard/meTrnReq.php';
    }
	function PrintExcel()
	{
		document.UnivFrm.action="UnivBoardXsl.php";
		document.UnivFrm.submit();
	}
	function ToPdf()
	{
		document.getElementById("UnivFrm").target = "_blank";
		document.UnivFrm.action = "UnivBoardPdf.php";
		document.UnivFrm.submit();
	}
</script>
<script type="text/javascript">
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
control.makeTransliteratable(['UnivBoardNameM']);
}
google.setOnLoadCallback(onLoad);
</script>
<!-- <link rel="stylesheet" href="../css/styles.css">
<script src="../js/choosen.js"></script> -->
</head>
<body>
<form method="post" name="UnivFrm" id="UnivFrm" autocomplete="off" class="form-group">
	<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
	<div class="container-fluid">
		<div class="panel panel-default">
			<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>University / Board Master</strong>
			<button  class="Print" name="Entpdf" id="Entpdf"  onclick='ToPdf();' disabled><i class="fa fa-file-pdf-o" aria-hidden="true" title="PDF" style="color:red;"></i></button>
			<button class="Print" name="Excel" id="Excel"  onclick='PrintExcel();' disabled><i class="fa fa-file-excel-o" aria-hidden="true" title="Excel" style="color:green;"></i></button>
			</div>
			<div class="panel-body" style="background-color:#eeeeee;">
				<?php $width=100/7; $style="style='padding:0px 5px 0px 1px; border:0px;'" ?>
				<div class="row">
					<div class="form-group col-md-2">
						<?SelectCodes($condition,"1","form-control input-sm","UnivBoardType",'ajax_combo3("UnivBoardMasterSave.php","#UnivFrm","#Univ_Display","",".body_overlay","UnivTypeDisp")',"1","Type",'UnivBoard');
						?>
					</div>
					<div class="form-group col-md-2" id="DivCntry">
						<label>Country<span style="color:red">*</span></label>
						<?$SqlCountry="select CountryId, CountryName from CtCountryMaster";
							sel_property("sel_cntry",$SqlCountry,"CountryId","CountryName",$sel_cntry,'1','0','',"form-control input-sm",$disabled,'ajax_combo3("UnivBoardMasterSave.php","#UnivFrm","#State_Div","",".body_overlay","CntryDisp")');
					?>
					</div>
					<div class="form-group col-md-2" id="State_Div">
						<label>State<span style="color:red">*</span></label>
						<? $SqlState="select StateId, StateName from CtState where CountryId='$sel_cntry' order by StateName ";
						  sel_property("sel_state",$SqlState,"StateId","StateName",$sel_state,'1','0','',"form-control input-sm",$disabled,'ajax_combo3("UnivBoardMasterSave.php","#UnivFrm","#Dist_Div","",".body_overlay","StateDisp")');
						?>
					</div>
					<div class="form-group col-md-2" id="Dist_Div">
						<label>District<span style="color:red">*</span></label>
						<? 
							$SqlDist="select CfDsId, DsName from Districts where CfDivId in (select DivId from CfDivision where StateId='$sel_state')";
						  	sel_property("sel_district",$SqlDist,"CfDsId","DsName",$sel_district,'1','0','',"form-control input-sm",$disabled,'ajax_combo3("UnivBoardMasterSave.php","#UnivFrm","#Univ_Display","",".body_overlay","DistDisp")');
						?>
					</div>
					<div class="form-group col-md-2">
						<label id="UBCode">University Code</label>
						<input type="text" name="UnivBoardCode" id="UnivBoardCode" value="<?echo $UnivBoardCode;?>" class="form-control input-sm" maxlength="20">
					</div>
					
					<div class="form-group col-md-2">
						<label id="UBShortName">University Short Name</label>
						<input type="text" name="UnivBoardShName" id="UnivBoardShName" value="<?echo $UnivBoardShName;?>" class="form-control input-sm" maxlength="30">
					</div>
					
					<div class="form-group col-md-6">
						<label><label id="UBName">University Name</label><span style="color:red">*</span></label>
						<input type="text" name="UnivBoardName" id="UnivBoardName" value="<?echo $UnivBoardName;?>" class="form-control input-sm" maxlength="200">
					</div>
					<div class="form-group col-md-6">
						<label id="UBNameM">University Marathi Name</label>
						<input type="text" name="UnivBoardNameM" id="UnivBoardNameM" value="<?echo $UnivBoardNameM;?>" class="form-control input-sm" maxlength="200">
					</div>
					<div class="form-group col-md-12">
						<label id="UBAdd">University Address</label>
						<input type="text" name="UnivBoardAddr" id="UnivBoardAddr" value="<?echo $UnivBoardAddr;?>" class="form-control input-sm" maxlength="300">
					</div>
					<div class="form-group col-md-3">
						<label id="UBWeb">University Website Address</label>
						<input type="url" name="UnivBoardWeb" id="UnivBoardWeb" value="<?echo $UnivBoardWeb;?>" class="form-control input-sm" maxlength="100">
					</div>
					<div class="form-group col-md-3">
						<label id="UBEmail">University Email Address</label>
						<input type="email" name="UnivBoardEmail" id="UnivBoardEmail" value="<?echo $UnivBoardEmail;?>" class="form-control input-sm" maxlength="100" required>
					</div>
					<div class="form-group col-md-2">
						<label id="UBContact">University Contact No.</label>
						<input type="text" maxlength="10" name="UnivBoradContact" id="UnivBoradContact" value="<?echo $UnivBoradContact;?>" class="form-control input-sm" >
					</div>
					<div class="form-group col-md-2">
						<label id="UBStat">Is Home University ?<span style="color:red">*</span></label>
						<? select_yesno("","UnivBoardIsHome",$UnivBoardIsHome,$disabled,$onclick,"","","1"); ?>
					</div>
					<div class="form-group col-md-2">
					<? select_yesno("Is Current Instance?","UnivBoardCurrent",$UnivBoardCurrent,$disabled,$onclick,"","","1"); ?>
					</div>
					<div class="form-group col-md-2">
						<? select_yesno("Active Status","UnivBoardStat",$UnivBoardStat,$disabled,$onclick,"","","1"); ?>
					</div>
					<div class="form-group col-md-2">
						<label><label id="DivCate">University Category<span style="color:red">*</span></label></label>
						<?SelectCodes($condition,"","form-control input-sm","UnivBoardCate",'',"1","",'UBCate');
						?>
					</div>
					<div class="form-group col-md-2">
						<label id="UBId">University Id</label>
						<input type="text" name="UnivBoardDisId" id="UnivBoardDisId" value="<?echo $UnivBoardDisId;?>" class="form-control input-sm" maxlength="20">
					</div>
					<div class="form-group col-md-1">
					<input class="btn btn-primary btn-sm" type="button" name="btn_save" id="btn_save" value="Save" style="margin-top:22px; width:100%;" onclick='return ajax_combo3("UnivBoardMasterSave.php","#UnivFrm","#Univ_Display","",".body_overlay","Save_Btn");'>
					</div>
					 <div class="col-md-1">
						 <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:22px; width:100%;" /></a>
					</div>
				</div>
			</div>
		</div>
		<div id="Univ_Display" class="abc">
		
		</div>
	</div> 
	
</form>
</body>
</html>
