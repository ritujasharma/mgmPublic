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
<form method="post" name="ElgRuleMaster" id="ElgRuleMaster" autocomplete="off" class="form-group">
<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
<div class="container-fluid">
  	<div class="panel panel-default">
		<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Workflow Eligibility Rule Master</strong></div>
		<div class="panel-body" style="background-color:#eeeeee;">
        <div class="row">
            <div class="col-md-2 form-group" id="td_session">
                <? select_session("1","","","","form-control input-sm",$disabled,'ajax_combo3("ElgRuleMasterSave.php","#ElgRuleMaster","#td_esession","",".body_overlay","cts_session")'); ?>
            </div>
            <div class="col-md-2 form-group" id="td_esession">
                <? select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("ElgRuleMasterSave.php","#ElgRuleMaster","#td_faculty","",".body_overlay","cts_esession")'); ?>
            </div>
            <div class="form-group col-md-2" id="td_faculty">
                <? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("ElgRuleMasterSave.php","#ElgRuleMaster","#td_course","",".body_overlay","cts_faculty")'); ?>
            </div>
            <div class="form-group col-md-4" id="td_course">
                <? select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("ElgRuleMasterSave.php","#ElgRuleMaster","#WrkFlwStage","",".body_overlay","WrkFlwStage")'); ?>
            </div>
            <div class="col-md-2" id="WrkFlwStage">
                <? select_wrkflw_stage('1',$required,$size,"form-control input-sm",$disabled," and WrkFlwDefRule='1'",'ajax_combo3("ElgRuleMasterSave.php","#ElgRuleMaster","#ElgCondName","",".body_overlay","ElgCondName")','Eligibility For');?>
            </div>
        </div>
        <div class="row">
            <div class="col-md-2" id="ElgCondName">
                <? select_elgcond($refresh,$required,$size,"form-control input-sm",$disabled,"",'ajax_combo3("ElgRuleMasterSave.php","#ElgRuleMaster","#ShowList","",".body_overlay","ShowTbl")','Eligibility Condition'); ?>
            </div>
            <div class="col-md-1">
                <input style="margin-top:22px;width:100%;" type="button" name="BtnSave" id="BtnSave" value="Save" class="btn btn-primary btn-sm" onclick='ajax_combo3("ElgRuleMasterSave.php","#ElgRuleMaster","#ShowList","",".body_overlay","ElgRuleMaster")' />
            </div>
            <div class="col-md-1">
                 <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:22px; width:100%;" /></a>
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