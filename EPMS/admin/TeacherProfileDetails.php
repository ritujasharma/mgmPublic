<?
require_once("../shared/shared_files.php");
?>
<!DOCTYPE html>
<html>
<head>
	<style type="text/css">
	.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
	.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
<link rel="stylesheet" href="../bootstrap/css/bootstrap.min.css">
<script src="../js/jquery.min.js"></script>
<script src="../sidebar/js/jquery.js"></script>
<script src="../bootstrap/js/bootstrap.min.js"></script>
<link rel="stylesheet" href="../font-awesome/4.5.0/css/font-awesome.min.css" /> 
<link rel="stylesheet" href="../font-awesome/4.5.0/fonts/fontawesome-webfont.ttf" /> 
<script src='../sidebar/js/font-awesome.js'></script>
<script src="../js/hd1.js"></script>
<script src="../js/jquery.validate.min.js"></script>
<script src="../js/ajax_js.js"></script>
</head>
<body>
<form method="post" name="TchrPrf" id="TchrPrf" autocomplete="off" class="form-group">
	<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
	<div class="container-fluid" style="padding-top: 20px;">
		<div class="panel panel-default">
			<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Get Teacher Details</strong></div>
			<div class="panel-body" style="background-color:#eeeeee;">
				<?php $width=100/7; $style="style='padding:0px 5px 0px 1px; border:0px;'" ?>
				<div class="row">
					<div class="form-group col-md-2">
						<label>Mobile No.</label>
						<input type="text" name="Mobile" id="Mobile" value="<?echo $Mobile;?>" class="form-control input-sm">
					</div>
					<div class="form-group col-md-2">
						<label>Email ID</label>
						<input type="text" name="EmailId" id="EmailId" value="<?echo $EmailId;?>" class="form-control input-sm">
					</div>
					<div class="form-group col-md-1">
						<input class="btn btn-primary btn-sm" type="button" name="SearchBtn" id="SearchBtn" value="Search" style="margin-top:22px; width:100%;" onclick='return ajax_combo3("TeacherProfileDetailsSave.php","#TchrPrf","#tcher_Display","",".body_overlay","searchTeacher");'>
					</div>
				</div>
			</div>
		</div>
		<div id="tcher_Display">
		
		</div>
	</div>
</form>
</body>
</html>