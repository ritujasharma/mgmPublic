<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
?>
<html>
<head>
<style type="text/css">
	.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
	.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
</head>
<body>
<form method="post" name="Quota" id="Quota" autocomplete="off" class="form-group">
<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
<div class="container-fluid">
  	<div class="panel panel-default">
		<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Add Quota</strong></div>
		<div class="panel-body" style="background-color:#eeeeee;">
			<?php $width=100/7; $style="style='padding:0px 5px 0px 1px; border:0px;'" ?>
			<div class="table-responsive">
			
       	 		<div class="form-group col-md-2" >
       	 			<label >Quota Code<span style="color:red">*</span></label>
					<input type="text" name="QuotaCode" id="QuotaCode" value="<?echo $QuotaCode;?>" class="form-control input-sm" placeholder="Enter Quota Code" maxlength="20">
       	 		</div>
				<div class="form-group col-md-3" >
       	 			<label >Quota Name<span style="color:red">*</span></label>
					<input type="text" name="QuotaName" id="QuotaName" value="<?echo $QuotaName;?>" class="form-control input-sm" placeholder="Enter Quota Name" maxlength="200">
       	 		</div>
       	 		<div class="form-group col-md-2" >
       	 			<label >Quota Sequence<span style="color:red">*</span></label>
					<input type="number" name="QuotaSeq" id="QuotaSeq" value="<?echo $QuotaSeq;?>" class="form-control input-sm" placeholder="Enter Sequence">
       	 		</div>
       	 		<div class="form-group col-md-2">
					<? select_yesno("Active Status","QuotaStat",$QuotaStat,$disabled,$onclick,"","","1"); ?>
				</div>
				<div class="form-group col-md-2" style="padding-top: 25px;" id="SubCatBtn" >
					<input type="button" name="Save" id="Save" value="Add Quota" class="btn btn-primary btn-sm" onclick='ajax_combo3("QuotaSave.php","#Quota","#QuotaList","",".body_overlay","SaveQuota")'>
					<input type="button" name="Cancel" id="Cancel" value="Cancel" class="btn btn-danger btn-sm" onclick='window.location.href="univ_home.php"'>
				</div> 

			</div>
		</div>
	</div>
	<div id="QuotaList"><? include("QuotaTbl.php");?></div>
</div>
</form>
</body>
</html>