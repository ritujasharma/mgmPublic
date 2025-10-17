<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");

?>
<html>
<head>
<link rel="stylesheet" href="../css/styles.css">
<script src="../jquery_confirm/dist/jquery-confirm.min.js"></script>
<script src="../js/choosen.js"></script>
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
<script type="text/javascript">
function getresult(Url,FormId,ResponseId,LoaderClass) {
    $.ajax({
        url: Url,
        type: "POST",
        data: $(FormId).serialize(),
        beforeSend: function(){$(LoaderClass).show();},
        success: function(data){
            $(ResponseId).html(data);
            $(LoaderClass).hide();
        },
        error: function() 
        {}          
    });
}

function FuncSelectAll()
{
	var checkboxes = document.getElementsByName('PassCertiApprove[]');
	var button = document.getElementById('SelectAll');

	if(button.value == 'Select All'){
		button.value = 'Deselect All';
		for (var i in checkboxes){
			checkboxes[i].checked = 'FALSE';
		}
	}
	else{
		button.value = 'Select All';
		for (var i in checkboxes){
			checkboxes[i].checked = '';
		}
	}
}
</script>
</head>
<body>
<form method="post" name="StuPassCertiAppr" id="StuPassCertiAppr" autocomplete="off" class="form-group" action="BarcodeAtndSheetPdf.php">
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
                <div class="row">
                    <div class="form-group col-md-12" style="margin-bottom:0px;">
                        <strong>Passing Certificate Approval</strong>
                        <span style="float: right;">
                            <button class="HideOnConvoReport" name="Entpdf" id="Entpdf"  onclick='ToPdf();' style="float: right;background-color: #ececec; border: #ededed; display:none;">
                                <i class="fa fa-file-pdf-o" aria-hidden="true" title="PDF" style="color:red; height: 15px; font-size: 18px; float: right;"></i>
                            </button>
                        </span>
                    </div>
                   
                </div>
            </div>
            <div class="panel-body" style="background-color:#eeeeee;">
                <div class="row">
                    <div class="form-group col-md-2">
                        <? select_session("1","","","","form-control input-sm",$disabled,'return ajax_combo3("StuPassCertiSave.php","#StuPassCertiAppr","#TdExmName","",".body_overlay","Session");','1'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdExmName">
                        <? select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("StuPassCertiSave.php","#StuPassCertiAppr","#TdFaculty","",".body_overlay","ExamName")','','1'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdFaculty">
                        <? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("StuPassCertiSave.php","#StuPassCertiAppr","#TdCourse","",".body_overlay","Faculty")','','','','1'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdCourse">
                        <? select_course(" and CfCoId=0","1","0","","form-control input-sm",$disabled,$ShowStudListFunc,'','','','1'); ?>
                    </div>

                    <?if($_SESSION['CgId']==""){?>
                    <div class="col-md-2 form-group" id="TdCollege">
						<? select_college("1","","","form-control input-sm chosen",$disabled," where CgId='0'","",'ajax_combo3("StuPassCertiSave.php","#StuPassCertiAppr","#TdBranch","",".body_overlay","Course2")','1'); ?>
                    </div>
                    <?}?>

                    <div class="form-group col-md-2" id="TdBranch">
                        <? select_branch("1","0","","form-control input-sm",$disabled,' and CfBrId=0','ajax_combo3("StuPassCertiSave.php","#StuPassCertiAppr","#TdExam","",".body_overlay","Branch")'); ?>
                    </div>
                    
                    <div class="form-group col-md-2" id="TdBranch2">
                        <?php
                        select_initial(" AND IniName IN ('Dr.','Mr./Ms.','Gender Wise')","0","1","","form-control input-sm"); ?>
                    </div>
                    <!-- fellowship new code 05-09-2024 -->
                        <!-- Department Input -->
                        
                        <div id="courseFields" style="display: none;">
                            <div class="form-group col-md-2" id="department" >
                                <label for="department">Department <span style="color:red">*</span></label>
                                <input type="text" id="department_input" name="department_input" class="form-control input-sm" required>
                            </div>
                            <!-- Start Date Input -->
                            <div class="form-group col-md-2" id="startdate" style = "margin-right: -6%;">
                                <label for="sel_startdate">Start Date <span style="color:red">*</span></label>
                                <input style = "width: 60%;" type="date" id="sel_startdate" name="sel_startdate" class="form-control input-sm" required>
                            </div>

                            <!-- End Date Input -->
                            <div class="form-group col-md-2" id="enddate" style = "margin-right: -6%;">
                                <label for="sel_enddate">End Date <span style="color:red">*</span></label>
                                <input style = "width: 60%;" type="date" id="sel_enddate" name="sel_enddate" class="form-control input-sm" required>
                            </div>
                        </div>
                    <!-- fellowship new code 05-09-2024 -->
                    <div class="col-md-1">
                        <a onclick='ajax_combo3("StuPassCertiSave.php","#StuPassCertiAppr","#StudentMarksList","",".body_overlay","View")'><input class="btn btn-primary btn-sm" type="button" name="btn_back" value="View" style="margin-top:25px; width:100%;" /></a>
                    </div>
                    <div class="col-md-1">
                        <input class="btn btn-success btn-sm" type="button" id="btn_approve" name="btn_approve" value="Approve" style="margin-top:25px; width:100%;" onclick='ajax_combo3("StuPassCertiSave.php","#StuPassCertiAppr","#StudentMarksList","",".body_overlay","ApproveAll")' disabled="disabled" />
                    </div>
                    <div class="col-md-2">
                            <input class="btn btn-primary btn-sm" type="button" id="BulkPassCerti" name="BulkPassCerti" value="Bulk Passing Certificate" disabled="disabled"  style="margin-top:25px; width:100%;" />
                    </div>

                    <div class="col-md-1">
                        <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:25px; width:100%;" /></a>
                    </div>
                </div>
            </div>
        </div>
        <div id="SaveMsg"></div>
        <div id="StudentMarksList" class="table_responsive abc"> </div>
		<div id="res"></div>
		<!-- Pagination -->
		<input type="hidden" name="rowcount" id="rowcount" />
		<!-- Pagination -->
    </div>
</form>
</body>
</html>