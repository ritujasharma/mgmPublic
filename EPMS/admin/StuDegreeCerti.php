<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$CgId=$_SESSION['CgId'];
$CfFcId=$_SESSION['CfFcId'];
$CertId=get_val("select CdId from codes where CdType='CERT_MAST' and CdCode='DC' limit 1","CdId");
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
<script>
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
	var checkboxes = document.getElementsByName('ApprovDegCert[]');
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
<form method="post" name="BarcodeAttend" id="BarcodeAttend" autocomplete="off" class="form-group" target="_blank">
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
                <div class="row">
                    <div class="form-group col-md-8" style="margin-bottom:0px;">
                        <strong>Degree Certificate Approval</strong>
                    </div>
                </div>
            </div>
            <div class="panel-body" style="background-color:#eeeeee;">
                <div class="row">
                    <div class="form-group col-md-2">
                        <? select_session("1","","","","form-control input-sm",$disabled,'return ajax_combo3("StuDegreeCertiSave.php","#BarcodeAttend","#TdExmName","",".body_overlay","Session");','1'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdExmName">
                        <? select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("StuDegreeCertiSave.php","#BarcodeAttend","#TdFaculty","",".body_overlay","ExamName")','','1'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdFaculty">
                        <? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("StuDegreeCertiSave.php","#BarcodeAttend","#TdCourse","",".body_overlay","Faculty")','','','','1'); ?>
                    </div>

                    <div class="form-group col-md-3" id="TdCourse">
                        <? select_course("","1","0","","form-control input-sm",$disabled,$ShowStudListFunc,'','','','1'); ?>
                    </div>

                    <?if($_SESSION['CgId']==""){?>
                    <div class="col-md-3 form-group" id="TdCollege">
						<? select_college("1","","","form-control input-sm chosen",$disabled," where CgId='0'","",'ajax_combo3("StuDegreeCertiSave.php","#BarcodeAttend","#TdBranch","",".body_overlay","Course2")','1'); ?>
                    </div>
                    <?}?>

                    <div class="form-group col-md-2" id="TdBranch">
                        <? select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("StuDegreeCertiSave.php","#BarcodeAttend","#StudentList","",".body_overlay","StudentList")','','1'); ?>
                    </div>

                    <div class="form-group col-md-2" style="margin-top:22px;">
                        <input class="btn btn-primary btn-sm" onclick='ajax_combo3("StuDegreeCertiSave.php","#BarcodeAttend","#SaveMsg","",".body_overlay","SaveApproval")' type="button" name="BtnSave" id="BtnSave" value="Approve" style="display:none;"/>
                    </div>

                    <div class="form-group col-md-2" style="margin-top:22px;">
                        <input class="btn btn-danger btn-sm" onclick='' type="button" name="BtnBack" id="BtnBack" value="Back"/>
                    </div>
                </div>
            </div>
        </div>
        <div id="StudentList">
        </div>
        <div id="SaveMsg"></div>
        <!-- Pagination -->
		<input type="hidden" name="rowcount" id="rowcount" />
		<!-- Pagination -->
    </div>
    <input type='hidden' name='CertId' id='CertId' value='<?php echo $CertId; ?>'>
</form>
</body>
</html>