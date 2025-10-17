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
<form method="post" name="AdmModeConfig" id="AdmModeConfig" autocomplete="off" class="form-group">
<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
<div class="container-fluid">
  	<div class="panel panel-default">
		<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Admission Mode Configuration</strong></div>
		<div class="panel-body" style="background-color:#eeeeee;">
			<div class="table-responsive">
				<div class="form-group col-md-2">
					<? SelectCodes("","1","form-control input-sm","AdmModeType",'return ajax_combo3("AdmModeConfigSave.php","#AdmModeConfig","#DefExmDisplay","",".body_overlay","FlushTextBoxes1");',$compl,"Admission Mode<font color='red'>*</font>","ADM_TYPE"); ?>
				</div>
                <div class="col-md-2 form-group" style="margin-bottom: 0px;" id="DivEntrName">
                    <? select_level("","1",$required,$size,"form-control input-sm",$disabled,'Admission Mode Level','AdmModeLevel',$AdmModeLevel,'ajax_combo3("AdmModeConfigSave.php","#AdmModeConfig","#DefExmDisplay","",".body_overlay","FlushTextBoxes2");','1',$AllId,$multicheckbox,$IsLabel,$IsEduDets,$AllLabel,$sql); ?>
                </div>
                <div class="form-group col-md-2">
                    <label id="LabelCode">Code</label><font color='red'><b>*</b></font>
					<input type="text" name="AdmModeCode" id="AdmModeCode" value="<? echo $EntShortCode;?>" class="form-control input-sm" maxlength='50'>
				</div>
                <div class="form-group col-md-4">
                    <label id="LabelName">Name</label><font color='red'><b>*</b></font>
					<input type="text" name="AdmModeName" id="AdmModeName" value="<? echo $EntName;?>" class="form-control input-sm" maxlength='500'>
				</div>
				<div class="form-group col-md-2" style="display:none;" id="DivMarks">
                    <label id="LabelMarks">Total Marks</label><font color='red'><b>*</b></font>
					<input type="number" name="AdmModeMarks" id="AdmModeMarks" value="<? echo $EntName;?>" class="form-control input-sm" value='0'>
				</div>
				<div class="form-group col-md-2" style="display:none;" id="DivCentPref">
                    <label id="LabelMarks">Center Preference Count</label><font color='red'><b>*</b></font>
					<input type="number" name="CenterPrefC" id="CenterPrefC" value="<? echo $CenterPrefC;?>" class="form-control input-sm" value='0'>
				</div>
				<div class="col-md-1">
					<input class="btn btn-primary btn-sm" type="button" name="btn_save" id="btn_save" value="Save" style="margin-top:22px; width:100%;" onclick='return ajax_combo3("AdmModeConfigSave.php","#AdmModeConfig","#DefExmDisplay","",".body_overlay","SaveDefExam");'/>
				</div>
				<div class="col-md-1">
					 <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:22px; width:100%;" /></a>
				</div>
			</div>
		</div>
	</div>
    <div id="ExmListView">
	</div>
	<div id="DefExmDisplay">
	</div>
</div>
<input type='hidden' name='AdmModeId' id='AdmModeId'>
</form>
</body>
</html>