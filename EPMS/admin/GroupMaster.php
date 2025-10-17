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
<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
<form name="GroupMaster" id="GroupMaster" method="post" autocomplete="off">
		<div class="container-fluid">
			<div class="panel panel-default">
				<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Group Master</strong></div>
				<div class="panel-body" style="background-color:#eeeeee; font-size:12px !important;">
					<div class="row">
                        <div class="col-md-2 form-group" id="td_session">
							<? select_session("1","","","","form-control input-sm",$disabled,'ajax_combo3("GroupMasterSave.php","#GroupMaster","#td_esession","",".body_overlay","cts_session")'); ?>
						</div>
                        <div class="col-md-2 form-group" id="td_esession">
							<? select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("GroupMasterSave.php","#GroupMaster","#td_faculty","",".body_overlay","cts_esession")'); ?>
						</div>
                        <div class="form-group col-md-2" id="td_faculty">
                            <? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("GroupMasterSave.php","#GroupMaster","#td_course","",".body_overlay","cts_faculty")'); ?>
                        </div>
                        <div class="form-group col-md-2" id="td_course">
                            <? select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("GroupMasterSave.php","#GroupMaster","#td_branch","",".body_overlay","cts_course")'); ?>
                        </div>
                        <div class="form-group col-md-2" id="td_branch">
                            <? select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("GroupMasterSave.php","#GroupMaster","#td_exam","",".body_overlay","cts_branch")'); ?>
                        </div>
                        <div class="form-group col-md-2" id="td_exam">
                            <? select_exam("1","0","","form-control input-sm",$disabled,'','ajax_combo3("GroupMasterSave.php","#GroupMaster","#td_sub","",".body_overlay","cts_exams")'); ?>
                        </div>
                        <div class="form-group col-md-2" id="td_sub">
                            <? select_subject("1","0",$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("GroupMasterSave.php","#GroupMaster","#ShowTbl","",".body_overlay","ShowTbl")'); ?>
                        </div>
                        <div class="form-group col-md-2" id="td_gcode" style="display:none;">
                            <label>Group Code</label>
                            <input type="text" name="GrpCode" id="GrpCode" class="form-control input-sm" readonly>   
                        </div>
                        <div class="form-group col-md-2" id="td_gname">
                            <label>Group Name</label>
                            <input type="text" name="GrpName" id="GrpName" class="form-control input-sm">   
                        </div>
                        <div class="form-group col-md-2" id="td_min">
                            <label>Passing Marks</label>
                            <input type="text" name="EsMinMarks" id="EsMinMarks" class="form-control input-sm">   
                        </div>
                        <div class="form-group col-md-2" id="td_max">
                            <label>Total Marks</label>
                            <input type="text" name="EsMaxMarks" id="EsMaxMarks" class="form-control input-sm" readonly>   
                        </div>
                        <div class="form-group col-md-2" id="td_cred">
                            <label>Credits</label>
                            <input type="text" name="EsCredit" id="EsCredit" class="form-control input-sm">   
                        </div>
                        <div class="col-md-1">
                            <input style="margin-top:22px;" type="button" name="BtnSave" id="BtnSave" value="Create Group" class="btn btn-primary btn-sm" onclick='ajax_combo3("GroupMasterSave.php","#GroupMaster","#ShowTbl","",".body_overlay","SaveGroup");' style="width:100%;" />
                        </div>
                       <div class="col-md-1">
                            <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:22px; width:100%;" /></a>
                        </div>
					</div>
					<input type="hidden" name="GroupId" id="GroupId" />
					<input type="hidden" name="Mode" id="Mode" value="<?php echo $_GET['Mode'];?>"/>
				</div>
			</div>
			<div id="ShowTbl">
			</div>
            <div id="Calcualtion">
			</div>
		</div>
	</form>
</body>
</html>