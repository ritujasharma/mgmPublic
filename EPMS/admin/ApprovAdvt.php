<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$CgId=$_SESSION['CgId'];
$CfFcId=$_SESSION['CfFcId'];
$sel_session=$_REQUEST['sel_session'];
$AdvtId=$_REQUEST['AdvtId'];
?>
<html>
<head>
<style type="text/css">
	.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
	.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
</head>
<body>
<form method="post" name="ApprovAdvt" id="ApprovAdvt" autocomplete="off" class="form-group" target="_blnak" action="IntrviwCandList.php">
<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
<div class="container-fluid">
  	<div class="panel panel-default">
		<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Approved Advertisement</strong></div>
		<div class="panel-body" style="background-color:#eeeeee;">
			<div class="table-responsive">
				<div class="form-group col-md-2">
                    <? select_session("1","","","","form-control input-sm",$disabled,'return ajax_combo3("ApprovAdvtSave.php","#ApprovAdvt","#designation","",".body_overlay","designation");'); ?>
				</div>
				<div class="form-group col-md-2" id="designation">
					<?
					$condition=" and DesId In (select DesigId from CtRecruitMaster where SnNo='$sel_session')";
					select_designation($condition,"1","","","form-control input-sm",$disabled,"Designation","DesigId","DesigId",'ajax_combo3("ApprovAdvtSave.php","#ApprovAdvt","#deptlevel","",".body_overlay","deptlevel")');
					$condition="";
					?>
				</div>
				<div class="form-group col-md-2" id="deptlevel">
					<? 
					select_level("","1","","","form-control input-sm",$disabled,"Department Level","DeptLvlId","DeptLvlId",'ajax_combo3("ApprovAdvtSave.php","#ApprovAdvt","#department","",".body_overlay","department")'); 
					?>
                </div>
				<div class="form-group col-md-2" id="department">
					<?
					$condition=" where DeptFac='$CfFcId' and DeptUgPg='$DeptLvlId'";
					select_dept($condition,"1","","","form-control input-sm",$disabled,'',"DeptId","DeptId");
					$condition="";
					?>
				</div>
				<div class="form-group col-md-2" id="subject">
					<?
					$condition=" where CfFacId='$CfFcId' and DeptLvl='$DeptLvlId' and DeptId='$DeptId' and IsActive='1'";
					acad_sub("1","","","form-control input-sm",$disabled,$condition,'ajax_combo3("ApprovAdvtSave.php","#ApprovAdvt","#date","",".body_overlay","date")',"Subject","EsId","EsId");
					$condition="";
					?>
				</div>
				<div class="form-group col-md-2" id="date">
                    <label>Interview Date</label>
					<?
					$sql="select DATE_FORMAT(IntrvDt, '%d-%m-%Y') as IntrvDts, IntrvDt from CtAdvtMaster where SnNo='$sel_session' and AprovStat!='N' and CgId='$CgId'";
					sel_property("IntrvDt",$sql,"IntrvDt","IntrvDts",$IntrvDt,'1',$required,$size,"form-control input-sm",$disabled,'ajax_combo3("ApprovAdvtSave.php","#ApprovAdvt","#ApprovAdvtDisplay","",".body_overlay","ApprovAdvt")'); 
					?>
				</div>
				<div class="col-md-1" id="prin_btn">
                    <input class="btn btn-primary btn-sm" type="submit" name="btn_save" id="btn_save" value="Print" style="margin-top:12px; width:100%;"/>
                </div>
				<div class="col-md-1">
					<div style="margin-top:12px;">
						<button style="width:100%;" class="btn btn-danger btn-sm" type="button" name="BtnBack" onclick="window.location.assign('ApprovAdvtList.php');">Back</button>
					</div>
				</div>
			</div>
		</div>
	</div>
	<div id="ApprovAdvtDisplay" class="table_responsive">
		<? include("ApprovAdvtTbl.php"); ?>
	</div>
</div>
	<input type="hidden" name="AdvtId" id="AdvtId" value="<?echo $AdvtId;?>" />
</form>
</body>
</html>