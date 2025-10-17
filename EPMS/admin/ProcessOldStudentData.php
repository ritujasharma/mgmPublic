<?php
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");

$CfFcId=$_SESSION['CfFcId'];
$login_id=$_SESSION['login_id'];
?>
<html>
<head>
<link rel="stylesheet" href="../css/styles.css">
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
<form method="post" name="ProcessOldData" id="ProcessOldData" autocomplete="off" class="form-group" enctype="multipart/form-data">
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
                <div class="row">
                    <div class="form-group col-md-5" style="margin-bottom:0px;"><strong>Process Old Student Data</strong></div>
                </div>
            </div>
            <div class="panel-body" style="background-color:#eeeeee;">
                <div class="row">
                <div class="form-group col-md-2">
                        <?php select_session("1","","","","form-control input-sm",$disabled,'return ajax_combo3("ProcessOldStudentDataSave.php","#ProcessOldData","#TdExmName","",".body_overlay","Session");','1'); ?>
                    </div>

                    <div class="form-group col-md-3" id="TdExmName">
                        <?php select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("ProcessOldStudentDataSave.php","#ProcessOldData","#SaveMsg","",".body_overlay","ExamName")','','1'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdFaculty">
                        <?php select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("ProcessOldStudentDataSave.php","#ProcessOldData","#TdCourse","",".body_overlay","Faculty")','','','','1'); ?>
                    </div>

                    <div class="form-group col-md-3" id="TdCourse">
                        <?php select_course(" and CfCoId='0'","1","0","","form-control input-sm chosen",$disabled,'ajax_combo3("ProcessOldStudentDataSave.php","#ProcessOldData","#TdBranch","",".body_overlay","Course")','','','','1'); ?>
                    </div>
                    <div class="form-group col-md-2" id="TdBranch">
                        <?php select_branch("1","0","","form-control input-sm",$disabled,' and CfBrId=0 limit 1','ajax_combo3("ProcessOldStudentDataSave.php","#ProcessOldData","#ResponseDiv","",".body_overlay","ExamsDiv")','','1'); ?>
                    </div>

                    <div class="form-group col-md-6" style="margin-top:24px;">
                        <input class="btn btn-primary btn-sm" type="button" name="BtnCreateTempl" id="BtnCreateTempl"  value="Process Data" onclick='ajax_combo3("ProcessOldStudentDataSave.php","#ProcessOldData","#ResponseDiv","",".body_overlay","ProcessData")' />
                    
                        <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back"/></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div id="SaveMsg"></div>
    <div id="ResponseDiv"></div>
</form>
</body>
</html>
<?php
//INSERT INTO `EDPS_MUHS_Live`.`menu` (`menu_id`, `menu_caption`, `is_heading`, `menu_action`, `menu_order`, `heading_order`, `module`, `related_pages`, `menu_stat`, `Quick_access`, `menu_icon`, `menu_color`) VALUES (NULL, 'Import Old Student Data', '36', 'ImportOldStudentData.php', '100', '100', '', '', '1', '1', 'fa fa-file', '#609bc4');

//ALTER TABLE `TemplateMaster` ADD `TemplateRemark` VARCHAR(200) NULL COMMENT 'Template Remark' AFTER `TemplateFormat`, ADD `TemplateStatus` BOOLEAN NULL COMMENT 'Template Status' AFTER `TemplateRemark`;

//ALTER TABLE `TemplateMaster` CHANGE `TemplateRemark` `TemplateRemark` LONGTEXT CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL DEFAULT NULL COMMENT 'Template Remark';
?>