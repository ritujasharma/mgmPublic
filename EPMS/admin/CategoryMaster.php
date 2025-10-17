<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
extract($_POST);
?>
<html>
<head>
<link rel="stylesheet" href="../css/multiselect.css" type="text/css">
<script type="text/javascript" src="../js/multiselect.js"></script>


<style type="text/css">
	.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
	.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
</head>
<body>
<form method="post" name="Category" id="Category" autocomplete="off" >
<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
<div class="container-fluid">
  	<div class="panel panel-default">
		<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Add Category</strong></div>
		<div class="panel-body" style="background-color:#eeeeee;">
			<?php $width=100/7; $style="style='padding:0px 5px 0px 1px; border:0px;'" ?>
			<div class="table-responsiveqq">
				<div class="form-group col-md-2">
					 <label>Action</label><font style="color: red;">*</font>
       	 			<? sel_property("ActionTyp","select CdId,CdDesc from " . TABLE_CODES . " WHERE CdType='CatM' order by CdSeq",'CdId','CdDesc',$ActionTyp,'1','0','','form-control input-sm','','ajax_combo3("CategorySave.php","#Category","#CateList","",".body_overlay","ActionTyp");')?>
       	 		</div>
       	 		<div class="form-group col-md-10" id="DivCateName"></div>

				<div class="form-group col-md-2" id="DivSelCate"></div>
				<div class="form-group col-md-2" id="DivSubCateCode" style="display: none;">
					<label id="MasterCode">Sub-Caste Code</label><font style="color: red;">*</font>
					<input type="text" name="SubCatCode" id="SubCatCode" value="" class="form-control input-sm" maxlength="20">
				</div>
				<div class="form-group col-md-2" id="DivSubCatName" style="display: none;">
					<label id="MasterName">Sub-Caste Name</label><font style="color: red;">*</font>
					<input type="text" name="SubCatName" id="SubCatName" value="" class="form-control input-sm" maxlength="200">
				</div>
				<div class="form-group col-md-2" id="DivSubSeq" style="display: none;">
					<label id="MasterOrder">Sub-Caste Order No</label>
					<input type="number" name="SubCateSeq" id="SubCateSeq" value="" class="form-control input-sm" >
				</div>
				<div class="form-group col-md-2" id="DivStatus" style="display: none;"></div>
				<div class="form-group col-md-2" id="DivDefaultVal" style="display: none;"></div>

				<div class="form-group col-md-2" style="padding-top: 25px;display: none;" id="SubCatBtn" >
					<input type="button" name="Save" id="Save" value="Save" class="btn btn-primary btn-sm" onclick='ajax_combo3("CategorySave.php","#Category","#CateList","",".body_overlay","SaveCate")'>
					<input type="button" name="Cancel" id="Cancel" value="Cancel" class="btn btn-danger btn-sm" onclick='window.location.href="univ_home.php"'>
				</div> 
			</div>
		</div>
	</div>
	<div id="res"></div>
	<div id="CateList"></div>
</div>
</form>
</body>
</html>