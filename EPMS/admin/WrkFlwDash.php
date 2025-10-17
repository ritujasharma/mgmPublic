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
<form method="post" name="WrkFlwDash" id="WrkFlwDash" autocomplete="off" class="form-group">
<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
<div class="container-fluid">
  	<div class="panel panel-default">
		<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Workflow Dashboard</strong></div>
		<div class="panel-body" style="background-color:#eeeeee;">
        <div class="row">
            <div class="col-md-2 form-group" id="td_session">
                <? select_session("1","","","","form-control input-sm",$disabled,'ajax_combo3("WrkFlwDashSave.php","#WrkFlwDash","#td_esession","",".body_overlay","cts_session")'); ?>
            </div>
            <div class="col-md-2 form-group" id="td_esession">
                <? select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("WrkFlwDashSave.php","#WrkFlwDash","#td_faculty","",".body_overlay","cts_esession")'); ?>
            </div>
            <div class="form-group col-md-2" id="td_faculty">
                <? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("WrkFlwDashSave.php","#WrkFlwDash","#td_course","",".body_overlay","cts_faculty")'); ?>
            </div>
            <div class="form-group col-md-2" id="td_course">
                <? select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("WrkFlwDashSave.php","#WrkFlwDash","#td_branch","",".body_overlay","cts_course")'); ?>
            </div>
            <div class="form-group col-md-2" id="td_branch">
                <? select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("WrkFlwDashSave.php","#WrkFlwDash","#td_exam","",".body_overlay","cts_branch")'); ?>
            </div>
            <div class="form-group col-md-2" id="td_exam">
                <? select_exam("1","0","","form-control input-sm",$disabled,'','ajax_combo3("WrkFlwDashSave.php","#WrkFlwDash","#WrkFlwStage","",".body_overlay","WrkFlwStage")'); ?>
            </div>
        </div>
		</div>
	</div>
	<div id="ShowList">
	</div>
</div>
</form>
</body>
</html>