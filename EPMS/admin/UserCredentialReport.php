<?php
$ShowHeader='1';
$ShowFooter='1';
require("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
$sturoleid=$_SESSION['sturoleid'];
$UniqId=$_SESSION['uniq_id'];
$RgNo=$_SESSION['RgNo'];
?>
<html>
<head>
<link rel="stylesheet" href="../css/styles.css">
<script src="../js/choosen.js"></script>
<style type="text/css">
    table thead th {
        font-size:12px;
        padding:3px !important;
        padding-left:05px !important;
    }
    table tbody td {
        font-size:12px;
        padding:2px !important;
        padding-left:05px !important;
    }
	.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
	.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
</head>
<body>
<form method="post" name="UserCredential" id="UserCredential" enctype="multipart/form-data" autocomplete="off">
<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
<div class="container-fluid">
<div class="panel panel-default">
    <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
        <div class="row">
            <div class="form-group col-md-12" style="margin-bottom:0px;">
                <strong>User Credentials</strong>
            </div>
        </div>
    </div>
    <div class="panel-body" style="background-color:#eeeeee;">
        <div class="row">
			<div class="form-group col-md-2">
                 <? select_session("1","","","","form-control input-sm",$disabled,'return ajax_combo3("UserCredentialReportSave.php","#UserCredential","#TdExmName","",".body_overlay","Session");'); ?>
            </div>

            <div class="form-group col-md-2" id="TdExmName">
                 <? select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("UserCredentialReportSave.php","#UserCredential","#TdFaculty","",".body_overlay","ExamName")'); ?>
            </div>

            <div class="form-group col-md-2" id="TdFaculty">
                 <? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("UserCredentialReportSave.php","#UserCredential","#TdCourse","",".body_overlay","Faculty")'); ?>
            </div>

            <div class="form-group col-md-2" id="TdCourse">
                 <? select_course("","1","0","","form-control input-sm",$disabled,$ShowStudListFunc); ?>
            </div>

            <div class="form-group col-md-2" id="TdBranch">
                 <? select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("UserCredentialReportSave.php","#UserCredential","#TdExam","",".body_overlay","Branch")'); ?>
            </div>

            <div class="form-group col-md-2" id="TdExam">
                 <? select_exam("1","0","","form-control input-sm",$disabled,'','ajax_combo3("UserCredentialReportSave.php","#UserCredential","#ShowCredential","",".body_overlay","Exam")'); ?>
            </div>
            <div class="col-md-1">
                 <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" /></a>
            </div>
        </div>
    </div>
</div>
</div>
<div id="ShowCredential" class="abc"></div>
<div id="SaveMsg"></div>
</form>
</body>
</html>