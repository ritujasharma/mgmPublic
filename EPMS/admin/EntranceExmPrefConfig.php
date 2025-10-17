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
<form method="post" name="DefineEntranceExamMaster" id="DefineEntranceExamMaster" autocomplete="off" class="form-group">
<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
<div class="container-fluid">
  	<div class="panel panel-default">
		<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Entrance Exam Preference Configuration</strong></div>
		<div class="panel-body" style="background-color:#eeeeee;">
			<div class="table-responsive">
                <div class="form-group col-md-2">
                    <? select_session("1","","","","form-control input-sm",$disabled,'return ajax_combo3("ClgStudMarksSave.php","#StudMarks","#TdExmName","",".body_overlay","Session");','1'); ?>
                </div>
                <div class="col-md-2 form-group" style="margin-bottom: 0px;" id="DivEntrName">
                    <? select_level(" and LevelId IN ('3','4','6','9','23')","1",$required,$size,"form-control input-sm",$disabled,'Entrance Level','EntranceLevel',$EntranceLevel,'ajax_combo3("DefineEntranceExamSave.php","#DefineEntranceExamMaster","#DefExmDisplay","",".body_overlay","FlushTextBoxes");','1',$AllId,$multicheckbox,$IsLabel,$IsEduDets,$AllLabel,$sql); ?>
                </div>
                <div class="form-group col-md-2" id="TdFaculty">
                    <? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("ClgStudMarksSave.php","#StudMarks","#TdCourse","",".body_overlay","Faculty")','','','','1'); ?>
                </div>
				<div class="col-md-1">
					<input class="btn btn-primary btn-sm" type="button" name="btn_save" id="btn_save" value="Save" style="margin-top:22px; width:100%;" onclick='return ajax_combo3("DefineEntranceExamSave.php","#DefineEntranceExamMaster","#DefExmDisplay","",".body_overlay","SaveDefExam");'/>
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
<input type='hidden' name='EntranceId' id='EntranceId'>
</form>
</body>
</html>