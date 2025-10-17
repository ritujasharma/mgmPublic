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
<form method="post" name="CapConfigList" id="CapConfigList" autocomplete="off" class="form-group">
<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
<div class="container-fluid">
  	<div class="panel panel-default">
		<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Pre Admission CAP Configuration</strong></div>
		<div class="panel-body" style="background-color:#eeeeee;">
			<div class="table-responsive">
            <div class="row">
                <div class="form-group col-md-2" id="TdSession">
                    <? select_session("1","","","","form-control input-sm",$disabled,'return ajax_combo3("PreAdmCapListViewSave.php","#CapConfigList","#DefExmDisplay","",".body_overlay","Session");',"1"); ?>
                    </div>
				<div class="form-group col-md-2">
				    <? SelectCodes("","1","form-control input-sm","CapConfigAdmModeType",'ajax_combo3("PreAdmCapListViewSave.php","#CapConfigList","#ExmListView","",".body_overlay","ShowDefExam");',$compl,"Admission Mode<font color='red'>*</font>","ADM_TYPE"); ?>
				</div>
                <div class="col-md-1">
                    <a href="PreAdmCapConfig.php"><input class="btn btn-primary btn-sm" type="button" name="btn_save" value="Add New" style="margin-top:22px; width:100%;" /></a>
				</div>
				<div class="col-md-1">
					<a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:22px; width:100%;" /></a>
				</div>
			</div>
		</div>
	</div>
</div>
<div id="ExmListView">
</div>
<div id="DefExmDisplay">
</div>
</form>
</body>
</html>