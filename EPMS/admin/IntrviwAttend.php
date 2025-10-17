<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$CgId=$_SESSION['CgId'];
$CfFcId=$_SESSION['CfFcId'];
$sel_session=$_REQUEST['sel_session'];
?>
<html>
<head>
<style type="text/css">
	.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
	.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
<script>
function do_this(){
	var checkboxes = document.getElementsByName('AttendStat[]');
	var button = document.getElementById('toggle');

	if(button.value == 'Select All'){
		for (var i in checkboxes){
			checkboxes[i].checked = 'FALSE';
		}
		button.value = 'Deselect All'
	}
	else{
		for (var i in checkboxes){
			checkboxes[i].checked = '';
		}
		button.value = 'Select All';
	}
}
</script>
</head>
<body>
<form method="post" name="ApprovAdvt" id="ApprovAdvt" autocomplete="off" class="form-group" target="_blnak" action="IntrviwCandList.php">
<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
<div class="container-fluid">
  	<div class="panel panel-default">
		<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Interviw Attendance</strong></div>
		<div class="panel-body" style="background-color:#eeeeee;">
			<?php $width=100/7; $style="style='padding:0px 5px 0px 1px; border:0px;'" ?>
			<div class="table-responsive">
				<div class="form-group col-md-2">
                    <? select_session("1","","","","form-control input-sm",$disabled,'return ajax_combo3("IntrviwAttendSave.php","#ApprovAdvt","#designation","",".body_overlay","designation");'); ?>
				</div>
				<div class="form-group col-md-2" id="designation">
					<?
					$condition=" and DesId In (select DesigId from CtRecruitMaster where SnNo='$sel_session')";
					select_designation($condition,"1","","","form-control input-sm",$disabled,"Designation","DesigId","DesigId",'ajax_combo3("IntrviwAttendSave.php","#ApprovAdvt","#deptlevel","",".body_overlay","deptlevel")');
					$condition="";
					?>
				</div>
				<div class="col-md-2" id="deptlevel">
					<? 
					select_level("","1","","","form-control input-sm",$disabled,"Department Level","DeptLvlId","DeptLvlId",'ajax_combo3("IntrviwAttendSave.php","#ApprovAdvt","#department","",".body_overlay","department")'); 
					?>
                </div>
				<div class="col-md-2" id="department">
					<?
					$condition=" where DeptFac='$CfFcId' and DeptUgPg='$DeptLvlId'";
					select_dept($condition,"1","","","form-control input-sm",$disabled,'',"DeptId","DeptId");
					$condition="";
					?>
				</div>
				<div class="col-md-2" id="subject">
					<?
					$condition=" where CfFacId='$CfFcId' and DeptLvl='$DeptLvlId' and DeptId='$DeptId' and IsActive='1'";
					acad_sub("1","","","form-control input-sm",$disabled,$condition,'ajax_combo3("IntrviwAttendSave.php","#ApprovAdvt","#date","",".body_overlay","date")',"Subject","EsId","EsId");
					$condition="";
					?>
				</div>
				<div class="form-group col-md-2" id="date">
                    <label>Interview Date</label>
					<?
					$sql="select DATE_FORMAT(IntrvDt, '%d-%m-%Y') as IntrvDts, IntrvDt from CtAdvtMaster where SnNo='$sel_session' and AprovStat!='N' and CgId='$CgId'";
					sel_property("IntrvDt",$sql,"IntrvDt","IntrvDts",$IntrvDt,'1',$required,$size,"form-control input-sm",$disabled,'ajax_combo3("IntrviwAttendSave.php","#ApprovAdvt","#ApprovAdvtDisplay","",".body_overlay","ApprovAdvt")'); 
					?>
				</div>
			</div>
		</div>
	</div>
	<div id="ApprovAdvtDisplay" class="table_responsive">
	</div>
</div>
</form>
</body>
</html>