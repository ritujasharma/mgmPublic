<?php
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style type="text/css">
        table thead tr {
            background-color:#d8d6d4;
        }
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
    <form method="post" name="ElectiveSubGrpSelection" id="ElectiveSubGrpSelection" autocomplete="off" class="form-group" action="SwapAnswerSheet.php" target="_blank">
        <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
        <div class="container-fluid">
            <div class="panel panel-default">
                <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
                    <div class="row">
                        <div class="form-group col-md-12" style="margin-bottom:0px;">
                            <strong>Student Elective Group Selection </strong>
                            <span style="color:red;float:right;">Note : This module will work after admission form filling & before exam form generation.</span>
                        </div>
                    </div>
                </div>
                <div class="panel-body" style="background-color:#eeeeee;">
                    <div class="row">
                        <div class="form-group col-md-2">
                            <?php select_session("1","","","","form-control input-sm",$disabled,'return ajax_combo3("ElectiveSubjectGroupSave.php","#ElectiveSubGrpSelection","#TdExmName","",".body_overlay","Session");','1'); ?>
                        </div>
                        <div class="form-group col-md-2" id="TdExmName">
                            <?php select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("ElectiveSubjectGroupSave.php","#ElectiveSubGrpSelection","#TdFaculty","",".body_overlay","ExamName")','','1'); ?>
                        </div>
                        <div class="form-group col-md-2" id="TdFaculty">
                            <?php select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("ElectiveSubjectGroupSave.php","#ElectiveSubGrpSelection","#TdCourse","",".body_overlay","Faculty")','','','','1'); ?>
                        </div>
                        <div class="form-group col-md-2" id="TdCourse">
                            <?php select_course(" and CfCoId=0","1","0","","form-control input-sm",$disabled,$ShowStudListFunc,'','','','1'); ?>
                        </div>
                        <?if($_SESSION['CgId']==""){?>
                        <div class="col-md-4 form-group" id="TdCollege">
                            <?php select_college("1","","","form-control input-sm chosen",$disabled," where CgId='0'","",'ajax_combo3("ElectiveSubjectGroupSave.php","#ElectiveSubGrpSelection","#TdBranch","",".body_overlay","Course2")','1'); ?>
                        </div>
                        <?}?>
                        <div class="form-group col-md-2" id="TdBranch">
                            <?php select_branch("1","0","","form-control input-sm",$disabled,' and CfBrId=0','ajax_combo3("ElectiveSubjectGroupSave.php","#ElectiveSubGrpSelection","#TdExam","",".body_overlay","Branch")',"","1"); ?>
                        </div>
                        <div class="form-group col-md-2" id="TdExam">
                            <?php select_exam("1","0","","form-control input-sm",$disabled,' and EmId=0','ajax_combo3("ElectiveSubjectGroupSave.php","#ElectiveSubGrpSelection","#TdGrp","",".body_overlay","ElectiveGroup")',"","","","1"); ?>
                        </div>
                        <div class="form-group col-md-2" id="TdGrp">
                            <?php select_op_code("","1",$required,$size,"form-control input-sm",$disabled,'ajax_combo3("ElectiveSubjectGroupSave.php","#ElectiveSubGrpSelection","#StudentList","",".body_overlay","StudentList")',"1"); ?>
                        </div>
                        <div class="col-md-1">
                            <a onclick='ajax_combo3("ElectiveSubjectGroupSave.php","#ElectiveSubGrpSelection","#Response","",".body_overlay","ApplyGroup")'><input class="btn btn-primary btn-sm" type="button" name="btn_save" value="Apply Group" style="margin-top:25px;" /></a>
                        </div>
                        <div class="col-md-1">
                            <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:25px; width:100%;" /></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div id="Response">
        </div>
        <div id="StudentList">
        </div>
    </form>
</body>
</html>