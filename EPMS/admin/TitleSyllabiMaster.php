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
<form name="TitleSyllabiMaster" id="TitleSyllabiMaster" method="post" autocomplete="off">
		<div class="container-fluid">
			<div class="panel panel-default">
				<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Title / Syllabus Master</strong></div>
				<div class="panel-body" style="background-color:#eeeeee; font-size:14px !important;">
					<div class="row">
                        <div class="form-group col-md-2" id="td_faculty">
                            <? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("TitleSyllabiMasterSave.php","#TitleSyllabiMaster","#td_course","",".body_overlay","cts_faculty")','','','','1'); ?>
                        </div>
                        <div class="form-group col-md-4" id="td_course">
                            <? select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("TitleSyllabiMasterSave.php","#TitleSyllabiMaster","#td_branch","",".body_overlay","cts_course")','','','','1'); ?>
                        </div>
                        <div class="form-group col-md-2" id="td_branch">
                            <? select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("TitleSyllabiMasterSave.php","#TitleSyllabiMaster","#td_exam","",".body_overlay","cts_branch")','','1'); ?>
                        </div>
                        <div class="form-group col-md-2" id="td_exam">
                            <? select_exam("1","0","","form-control input-sm",$disabled,'','ajax_combo3("TitleSyllabiMasterSave.php","#TitleSyllabiMaster","#td_sub","",".body_overlay","cts_exams")','','','','1'); ?>
                        </div>
                        <div class="form-group col-md-2" id="td_sub">
                            <? select_subject("1","0",$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("TitleSyllabiMasterSave.php","#TitleSyllabiMaster","#ShowTbl","",".body_overlay","ShowTbl")'); ?>
                        </div>
                        <div class="form-group col-md-4" id="td_gname">
                            <label>Title / Syllabus Name <font color='red'>*</font></label>
                            <input type="text" name="EsTitleName" id="EsTitleName" class="form-control input-sm">   
                        </div>
                        <div class="col-md-1">
                            <input type="button" name="BtnSave" id="BtnSave" value="Save" class="btn btn-primary btn-sm" onclick='ajax_combo3("TitleSyllabiMasterSave.php","#TitleSyllabiMaster","#ShowTbl","",".body_overlay","SaveTitle");' style="margin-top:22px; width:100%;" />
                        </div>
                       <div class="col-md-1">
                            <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:22px; width:100%;" /></a>
                        </div>
					</div>
					<input type="hidden" name="del_id1" id="del_id1" />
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