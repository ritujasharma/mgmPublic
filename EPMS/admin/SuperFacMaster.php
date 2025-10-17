<?php 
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
<body onload="changeHashOnLoad();">
    <form name="fc_master" id="fc_master" method="POST" autocomplete="off">
        <div class="container-fluid" style="margin-top:-05px; padding:0px 10px 0px 10px;">
			<div class="panel panel-default">
				<div class="panel-heading col-md-12" style="padding: 5px 0px 5px 0px;">
					<div class="col-md-8" style="margin-left:0px; padding-top:1px;"><b>Super Faculty Master</b></div>
					<div class="form-group col-md-4" style="text-align:right; margin-bottom:0px;font-size: 20px;">
					<a href="SuperFacMasterXls.php" title="Excel"><i class="fa fa-file-excel-o" aria-hidden="true"></i></a>
					</div>
				</div>
				<div class="panel-body" style="background-color:#EEEEEE; font-size:12px !important;" id="UpdateSFac">
					<div class="col-md-12" style="margin-top:10px;">
						<div class="row" id="UpdateSFac">
							<div class="col-md-2">
								<label>Super Faculty Code<font style="color:red;"> *</font></label>
								<input type="text" name="SFacCode" id="SFacCode" value="<?echo $SFacCode;?>" class="form-control input-sm" maxlength="20" onkeypress="return IsAlphaNumeric(event);" ondrop="return false;" onpaste="return false;" <? echo $disabled;?>>
							</div>
							<div class="col-md-2">
								<label>Super Faculty Name<font style="color:red;"> *</font></label>
								<input type="text" name="SFacName" id="SFacName" value="<?echo $SFacName;?>" class="form-control input-sm" maxlength="200">
							</div>
							<div class="col-md-1">
								<input class="btn btn-primary btn-sm" type="button" name="btn_save" id="btn_save" value="Save" style="margin-top:22px; width:100%;" onclick='return ajax_combo3("AjaxSaveSuperFac.php","#fc_master","#fac_display","",".body_overlay","save_sfac");'/>
							</div>
							<div class="col-md-1">
								 <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:22px; width:100%;" /></a>
							</div>
						</div>  
					</div>
				</div>
			</div>	
		</div>	
		<div id="fac_display" class="row" style="margin:0px;">
		<? include("AjaxSuperFacTbl.php"); ?>
		</div>
	</form> 
</body>
<?php require_once("../shared/footer.php"); ?>
</html>