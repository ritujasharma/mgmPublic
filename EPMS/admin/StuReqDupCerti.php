<?
$ShowHeader='1';
$ShowFooter='1';
require("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
$sturoleid=$_SESSION['sturoleid'];
$UniqId=$_SESSION['uniq_id'];
$RgNo=$_SESSION['RgNo'];

$sql = "select * from ".TABLE_ICRREGN." where uniq_id ='$UniqId' limit 1";
$res = fexecute($sql);
$row=farray_fetch($res);
extract($row);
$ArrCourse = explode("|",$CfCoId);
$CfFcId=get_val("select CfFcId from Courses where CfCoId='$CfCoId' limit 1","CfFcId");
$CfBrId=get_val("select CfBrId from Exams where EmId='$EmId' limit 1","CfBrId");
$ArrFaculty = explode("|",$CfFcId);
$ArrBranch = explode("|",$CfBrId);
?>
<html>
<head>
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
<link rel="stylesheet" href="../css/styles.css">
<script src="../js/choosen.js"></script>

<script>
function UploadDupCerti(){
    $.ajax({
        url: "StuReqDupCertiSave.php?spcl_value=SaveDupCerti",
        type: "POST",
        data:  new FormData(DupReqForm),
        contentType: false,
        processData:false,
        beforeSend: function() {
			$(".body_overlay").show();
		},
		success: function(response) {
			$("#SaveMsg").html(response);
			$(".body_overlay").hide();
            //ajax_combo3("ExamFormPaymentSave.php","#ExamFormPayment","#SaveMsg","",".body_overlay","SaveExamFormPayment");
		}	        
    });
}
$(document).on("click", ".ModalDocumentViewer", function () {
            var Path = $(this).data('id');
            var DocumentName = $(this).data('prod-id');
            jQuery('embed#Show').attr('src', Path);
            $('p#Title').text(DocumentName)
        });
</script>
</head>
<body>
<form method="post" name="DupReqForm" id="DupReqForm" enctype="multipart/form-data" autocomplete="off">
<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
<div class="container-fluid">
    <div class="panel panel-default">
        <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
            <div class="row">
                <div class="form-group col-md-12" style="margin-bottom:0px;">
                    <strong>Request For Duplicate Certificate</strong>
                </div>
            </div>
        </div>
        <div class="panel-body" style="background-color:#eeeeee;">
            <div class="row">
                <div class="form-group col-md-2">
                    <?SelectCodes($condition,"1","form-control input-sm","Req_Type",'ajax_combo3("StuReqDupCertiSave.php","#DupReqForm", "#SaveMsg", "", ".body_overlay", "Req_Type")',"1","Request For ","DUPCERTI","");?>
                </div>
                <div class="form-group col-md-2" id="DivFaculty">
                    <?
                    $condition = " and CfFacId IN ( '" . implode($ArrFaculty, "', '") . "' )";
                    select_faculty($condition,"1","1",$size,"form-control input-sm","",'ajax_combo3("StuReqDupCertiSave.php", "#DupReqForm","#DivCourse","", ".body_overlay", "Faculty")',"","","","1");
                    $condition = "";
                    ?>
                </div>
                <div class="form-group col-md-3" id="DivCourse">
                    <?
                    $condition=" and CfCoId IN ( '" . implode($ArrCourse, "', '") . "' )";
                    select_course($condition,"1","","","form-control input-sm","",'ajax_combo3("StuReqDupCertiSave.php", "#DupReqForm","#DivBranch","", ".body_overlay", "Course")',"","","","1");
                    $condition = "";
                    ?>
                </div>
                <div class="form-group col-md-2" id="DivBranch">
                    <?
                    $condition = " and CfBrId IN ( '" . implode($ArrBranch, "', '") . "' )";
                    select_branch("1","1","","form-control input-sm","",$condition,'ajax_combo3("StuReqDupCertiSave.php", "#DupReqForm","#DivExam","", ".body_overlay", "Branch")',"","1");
                    $condition = "";
                    ?>
                </div>
                <div class="form-group col-md-3" id="DivExam">
                    <? 
                    $condition = " and  EmId IN (SELECT distinct(EfEmId) FROM ".TABLE_EXAMFORMS." WHERE EfRgId = '$RgNo' ) ";
                    select_exam("1","","","form-control input-sm","",$condition,'ajax_combo3("StuReqDupCertiSave.php", "#DupReqForm","#ShowList","", ".body_overlay", "Exam")',"","","","1");
                    $condition = "";
                    ?>
                </div>
                <div class="form-group col-md-3">
                    <label>Reason</label>
                    <input type="text" name="Reason" id="Reason" class="form-control input-sm">
                </div>
                <div class="form-group col-md-3">
                    <label>Upload File</label>
                    <input type="file" name="TcLcFile" id="TcLcFile" class="form-control input-sm">
                </div>
                <div class="form-group col-md-1">
                    <div style="margin-top:25px;">
                    <input class="btn btn-primary btn-sm" type="button" name="btn_save" id="btn_save" value="Save" onclick='return UploadDupCerti();' style="width:100%;"/>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div id="ShowList" class="abc"></div>
<div id="SaveMsg"></div>
<input type="hidden" name="CfFcId" value="<?php echo $CfFcId;?>">
<input type="hidden" name="CfCoId" value="<?php echo $CfCoId;?>">
<input type="hidden" name="CfBrId" value="<?php echo $CfBrId;?>">
<input type="hidden" name="RgNo" value="<?php echo $RgNo;?>">
<input type="hidden" name="UniqId" value="<?php echo $UniqId;?>">
<input type="hidden" name="CgId" value="<?php echo $CgId;?>">
<input type="hidden" name="TcLcId" id="TcLcId" value="<?php echo $TcLcId;?>">
<div id="ModalView" class="modal fade" role="dialog">
        <div class="modal-dialog" style="left:auto !important; width:80% !important; height:70% !important; padding-top:0px;">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title"><p id="Title" style="margin-bottom:0px;"></p></h4>
                </div>
                <div class="modal-body">
                    <embed scr="" id='Show' frameborder="0" width="100%" height="100%"/>
                </div>
            </div>
        </div>
        </div>
</form>
<script type="text/javascript">
    $(".chosen").chosen();

   /*  function EditTcLc(TcLcId)
    {
        ajax_combo3("StuReqDupCertiSave.php", "#DupReqForm","#ShowList","", ".body_overlay", "EditTcLc",TcLcId);
    } */

    function DeleteEntry(TcLcId)
    {
        $.confirm({
            icon: 'fa fa-trash',
            title: 'Delete',
            content: 'Are You Sure?',
            type: 'red',
            typeAnimated: true,
            buttons: {
                yes: function () {
                    ajax_combo3('StuReqDupCertiSave.php','#DupReqForm','#ShowList','','.body_overlay','DeleteReq',TcLcId);
                },
                cancel: function () {
                }
            }
        });
    }
</script>
</body>
</html>