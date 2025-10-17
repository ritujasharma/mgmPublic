<!-- ExamFormAssign.php -->
<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$CgId=$_SESSION['CgId'];
$CfFcId=$_SESSION['CfFcId'];

$ShowStudListFunc='ajax_combo3("ExamFormAssignSave.php","#ExamFormAssign","#TdCollege","",".body_overlay","Course1")';
if($_SESSION['CgId']!="")
{
    $ShowStudListFunc='ajax_combo3("ExamFormAssignSave.php","#ExamFormAssign","#TdBranch","",".body_overlay","Course2")';
}
?>
<html>
<head>
<link rel="stylesheet" href="../css/styles.css">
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
</head>
<body>
<form method="post" name="ExamFormAssign" id="ExamFormAssign" autocomplete="off" class="form-group">
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Exam Form Assignment</strong></div>
            <div class="panel-body" style="background-color:#eeeeee;">
                <div class="row">
                    <div class="form-group col-md-2">
                        <?php
                        	select_session("1","","","","form-control input-sm",$disabled,'return ajax_combo3("ExamFormAssignSave.php","#ExamFormAssign","#TdExmName","",".body_overlay","Session");'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdExmName">
                        <?php
                        	select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("ExamFormAssignSave.php","#ExamFormAssign","#TdFaculty","",".body_overlay","ExamName")'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdFaculty">
                        <?php
                        	select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("ExamFormAssignSave.php","#ExamFormAssign","#TdCourse","",".body_overlay","Faculty")'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdCourse">
                        <?php 
                        	select_course("","1","0","","form-control input-sm",$disabled,$ShowStudListFunc); ?>
                    </div>

                    <?if($_SESSION['CgId']==""){?>
                    <div class="col-md-4 form-group" id="TdCollege">
						<?php 
							select_college("1","","","form-control input-sm chosen",$disabled," where CgId='0'","",'ajax_combo3("ExamFormAssignSave.php","#ExamFormAssign","#TdBranch","",".body_overlay","Course2")'); ?>
                    </div>
                    <?}?>

                    <div class="form-group col-md-2" id="TdCollegeUser">
                        <?php
                        	SelectUser(" and a.UsrRole='R77'","1","form-control input-sm",'UserId','ajax_combo3("ExamFormAssignSave.php","#ExamFormAssign","#StudentList","",".body_overlay","User")',$compl,"User",$disabled); ?>
                    </div>

                    <div class="form-group col-md-1" id="SaveBtn">
                        <div style="margin-top:25px;">  
                            <input class="btn btn-primary btn-sm" type="button" name="btn_save" id="btn_save" value="Save" onclick='ajax_combo3("ExamFormAssignSave.php","#ExamFormAssign","#SaveMsg","",".body_overlay","SaveEmFormAssignment")' style="width:100%;"/>
                        </div>
                    </div>
                    <div class="col-md-1">
                     <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:25px; width:100%;" /></a>
                </div>
                </div>
            </div>
        </div>
    </div>
    <div id="SaveMsg"></div>
    <div id="StudentList" class="container-fluid table_responsive abc"> </div>
    <!-- Pagination -->
	<input type="hidden" name="rowcount" id="rowcount" />
	<!-- Pagination -->
</form>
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
	var checkboxes = document.getElementsByName('EmFormAssign[]');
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
<script type="text/javascript">
    $(".chosen").chosen();
</script>
</body>
</html>