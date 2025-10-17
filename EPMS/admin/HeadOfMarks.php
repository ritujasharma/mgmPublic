<?php 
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
    <div class="container-fluid">
        <form method="post" name="ChkAppMarksHead" id="ChkAppMarksHead" autocomplete="off" action="HeadOfMarksXl.php">
            <div class="panel panel-default">
			    <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><b>Head Of Marks</b></div>
                <div class="panel-body" style="background-color:#EEEEEE;">
                    <div class="row">
                        <div class="form-group col-md-2" id="td_faculty">
                            <? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("HeadOfMarksSave.php","#ChkAppMarksHead","#td_course","",".body_overlay","cts_faculty")'); ?>
                        </div>
                        <div class="form-group col-md-2" id="td_course">
                            <? select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("HeadOfMarksSave.php","#ChkAppMarksHead","#td_branch","",".body_overlay","cts_course")'); ?>
                        </div>
                        <div class="form-group col-md-2" id="td_branch">
                            <? select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("HeadOfMarksSave.php","#ChkAppMarksHead","#td_exam","",".body_overlay","cts_branch")'); ?>
                        </div>
                        <div class="form-group col-md-2" id="td_exam">
                            <? select_exam("1","0","","form-control input-sm",$disabled,'','ajax_combo3("HeadOfMarksSave.php","#ChkAppMarksHead","#show_subject","",".body_overlay","show_subject_list")'); ?>
                        </div>
                        <div class="form-group col-md-1" id="SaveBtn">
                            <div style="margin-top:25px;">  
                                <input class="btn btn-primary btn-sm" type="submit" name="ExportXl" id="ExportXl" value="Excel" formtarget="_blank" style="width:100%;" />
                            </div>
                        </div>
                        <div class="form-group col-md-1">
                            <div style="margin-top:25px;">
                                <button style="width:100%;" class="btn btn-danger btn-sm" type="button" name="BtnBack" onclick="window.location.assign('univ_home.php');">Back</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div id="show_subject">
		    </div>
            <div id="SaveMsg"></div>
        </form>
    </div>
</body>
</html>