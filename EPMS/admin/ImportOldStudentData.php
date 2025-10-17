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
<script>
$(document).ready(function (e) {
	$("#ImportOldMarksData").on('submit',(function(e){
		e.preventDefault();
		$.ajax({
        	url: "ImportOldStudentDataSave.php?spcl_value=ImportStudentData",
			type: "POST",
			data:  new FormData(this),
			beforeSend: function() {
				$('.body_overlay').show();
			},
			contentType: false,
    	    processData:false,
			success: function(response) {
				$('.body_overlay').hide();
				$('#ImportTemplate').html(response);
			}	        
	   	});
	}));
});

function ToExcel()
{
    document.getElementById("ImportOldMarksData").target = "_blank";
    document.ImportOldMarksData.action = "ImportOldStudentDataTemplateExcel.php";
    document.ImportOldMarksData.submit();
}

function HighLightCaption(DataId,Mode){
    $("#data_name_"+DataId).css({ "background-color": "", "color": "black", "font-weight": "normal" });
    $("#data_type_"+DataId).css({ "background-color": "", "color": "black", "font-weight": "normal" });

    if(Mode!='Edit'){
        $("#cmplsry_check_"+DataId).prop("checked", false);
    }
    
    if ($("#include_check_"+DataId).is(":checked"))
    {
        $("#data_name_"+DataId).css({ "background-color": "#eaf788", "color": "green", "font-weight": "bold" });
        $("#data_type_"+DataId).css({ "background-color": "#eaf788", "color": "green", "font-weight": "bold" });
    }
}

function ComplsuryCaption(DataId){
    if ($("#include_check_"+DataId).is(":checked"))
    {
        $("#data_name_"+DataId).css({ "background-color": "#eaf788", "color": "green", "font-weight": "bold" });
        $("#data_type_"+DataId).css({ "background-color": "#eaf788", "color": "green", "font-weight": "bold" });
   
        if ($("#cmplsry_check_"+DataId).is(":checked") && $("#include_check_"+DataId).is(":checked"))
        {
            $("#data_name_"+DataId).css({ "background-color": "#ffcccc", "color": "green", "font-weight": "bold" });
            $("#data_type_"+DataId).css({ "background-color": "#ffcccc", "color": "green", "font-weight": "bold" });
        }
    }else{
        $("#cmplsry_check_"+DataId).prop("checked", false);
    }
}

function DisableOther(){
    $("#BtnCreateTempl").hide();
    $("#BtnSaveTempl").hide();
    $("#BtnExportTempl").hide();
}
</script>
</head>
<body>
<form method="post" name="ImportOldMarksData" id="ImportOldMarksData" autocomplete="off" class="form-group" enctype="multipart/form-data">
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
                <div class="row">
                    <div class="form-group col-md-5" style="margin-bottom:0px;"><strong>Import Old Student Data</strong></div>
                </div>
            </div>
            <div class="panel-body" style="background-color:#eeeeee;">
                <div class="row">
                <div class="form-group col-md-2">
                        <?php select_session("1","","","","form-control input-sm",$disabled,'return ajax_combo3("ImportOldStudentDataSave.php","#ImportOldMarksData","#TdExmName","",".body_overlay","Session");','1'); ?>
                    </div>

                    <div class="form-group col-md-3" id="TdExmName">
                        <?php select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("ImportOldStudentDataSave.php","#ImportOldMarksData","#SaveMsg","",".body_overlay","ExamName")','','1'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdFaculty">
                        <?php select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("ImportOldStudentDataSave.php","#ImportOldMarksData","#TdCourse","",".body_overlay","Faculty")','','','','1'); ?>
                    </div>

                    <div class="form-group col-md-3" id="TdCourse">
                        <?php select_course(" and CfCoId='0'","1","0","","form-control input-sm chosen",$disabled,'ajax_combo3("ImportOldStudentDataSave.php","#ImportOldMarksData","#TdBranch","",".body_overlay","Course")','','','','1'); ?>
                    </div>
                    <div class="form-group col-md-2" id="TdBranch">
                        <?php select_branch("1","0","","form-control input-sm",$disabled,' and CfBrId=0 limit 1','ajax_combo3("ImportOldStudentDataSave.php","#ImportOldMarksData","#TdExam","",".body_overlay","Branch")','','1'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdExam">
                        <?php select_exam("1","0","","form-control input-sm",$disabled,'  and EmId=0 limit 1','ajax_combo3("ImportOldStudentDataSave.php","#ImportOldMarksData","#SaveMsg","",".body_overlay","Exam")','','','','1'); ?>
                    </div>

                    <div class="form-group col-md-2">
                        <label>Upload File</label>
                        <input type="file" name="StudentData" id="StudentData" class="form-control input-sm" onclick="DisableOther()">
	                </div>

                    <div class="form-group col-md-6" style="margin-top:24px;">
                        <input class="btn btn-primary btn-sm" type="submit" name="BtnCreateTempl" id="BtnCreateTempl"  value="Create Data Import Template" onclick='ajax_combo3("ImportOldStudentDataSave.php","#ImportOldMarksData","#CreateTemplate","",".body_overlay","CreateTemplate")' />
                    
                        <input class="btn btn-primary btn-sm" type="submit" name="BtnSaveTempl" id="BtnSaveTempl"  value="Save Data Import Template" onclick='ajax_combo3("ImportOldStudentDataSave.php","#ImportOldMarksData","#SaveMsg","",".body_overlay","SaveTemplate")'/>

                        <input class="btn btn-primary btn-sm" type="submit" name="BtnExportTempl"  id="BtnExportTempl" value="Export Data Template" onclick='ToExcel();' />
                    
                        <input class="btn btn-primary btn-sm" type="submit" name="BtnImportData" id="BtnImportData"  value="Upload Old Data"/>

                        <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back"/></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div id="SaveMsg"></div>
    <div id="CreateTemplate"></div>
    <div id="ImportTemplate"></div>
</form>
</body>
</html>
<?php
//INSERT INTO `EDPS_MUHS_Live`.`menu` (`menu_id`, `menu_caption`, `is_heading`, `menu_action`, `menu_order`, `heading_order`, `module`, `related_pages`, `menu_stat`, `Quick_access`, `menu_icon`, `menu_color`) VALUES (NULL, 'Import Old Student Data', '36', 'ImportOldStudentData.php', '100', '100', '', '', '1', '1', 'fa fa-file', '#609bc4');

//ALTER TABLE `TemplateMaster` ADD `TemplateRemark` VARCHAR(200) NULL COMMENT 'Template Remark' AFTER `TemplateFormat`, ADD `TemplateStatus` BOOLEAN NULL COMMENT 'Template Status' AFTER `TemplateRemark`;
?>