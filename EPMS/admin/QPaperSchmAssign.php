<!-- QPaperSchmAssign.php -->
<?php
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$CgId=$_SESSION['CgId'];
$CfFcId=$_SESSION['CfFcId'];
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
    .text-middle
    {
        vertical-align: middle !important;
    }
    .btn-file {
    position: relative;
    overflow: hidden;
    }
    .btn-file input[type=file] {
    position: absolute;
    top: 4px;
    right: 0;
    min-width: 100%;
    min-height: 100%;
    font-size: 100px;
    text-align: right;
    filter: alpha(opacity=0);
    opacity: 0;
    outline: none;
    background: white;
    cursor: inherit;
    display: block;
    }
    .close
    {
        color: #000 !important;
    }
    .hide-btn
    {
        display: none;
    }
</style>
</head>
<body>
<form method="post" name="QPaperSchmAssign" id="QPaperSchmAssign" autocomplete="off" class="form-group" enctype="multipart/form-data">
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
                <div class="row">
                    <div class="form-group col-md-8" style="margin-bottom:0px;">
                        <strong>Question Paper Schema Assignment</strong>
                    </div>
                </div>
            </div>
            <div class="panel-body" style="background-color:#eeeeee;">
                <div class="row">
                    <div class="form-group col-md-2">
                        <? select_session("1","","","","form-control input-sm",$disabled,'return ajax_combo3("QPaperSchmAssignSave.php","#QPaperSchmAssign","#TdExmName","",".body_overlay","Session");','1'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdExmName">
                        <? select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("QPaperSchmAssignSave.php","#QPaperSchmAssign","#TdFaculty","",".body_overlay","ExamName")','','1'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdFaculty">
                        <? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("QPaperSchmAssignSave.php","#QPaperSchmAssign","#TdCourse","",".body_overlay","Faculty")','','','','1'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdCourse">
                        <? select_course("","1","0","","form-control input-sm",$disabled,$ShowStudListFunc,'','','','1'); ?>
                    </div>

                    <?if($_SESSION['CgId']==""){?>
                    <!-- <div class="col-md-4 form-group" id="TdCollege">
						<? //select_college("1","","","form-control input-sm chosen",$disabled," where CgId='0'","",'ajax_combo3("QPaperSchmAssignSave.php","#QPaperSchmAssign","#TdBranch","",".body_overlay","Course2")','1'); ?>
                    </div> -->
                    <?}?>

                    <div class="form-group col-md-2" id="TdBranch">
                        <? select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("QPaperSchmAssignSave.php","#QPaperSchmAssign","#TdExam","",".body_overlay","Branch")','','1'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdExam">
                        <? select_exam("1","0","","form-control input-sm",$disabled,'','ajax_combo3("QPaperSchmAssignSave.php","#QPaperSchmAssign","#TdSubject","",".body_overlay","Exam")','','','','1'); ?>
                    </div>
                    <div class="form-group col-md-2">
                        <div style="margin-top:22px;">
                            <button class="btn btn-primary btn-sm" type="button" name="btn_save" onclick='SaveQpAssignment("","#SubjectList");' title="Click here to assign...!">Assign Scheme</button>
                            <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back"></a>
                        </div>
                    </div>
                    </div>
                </div>
            </div>
        </div>
        <div id="SubjectList"></div>
        <div id="SaveMsg"></div>
    </div>
</form>
<div id="ModalView" class="modal fade" role="dialog">
        <div class="modal-dialog" style="left:auto !important; height:80% !important;">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title"><p id="Title" style="margin-bottom:0px;"></p></h4>
                </div>
                <div class="modal-body">
                    <embed scr="" id='Show' frameborder="0" width="100%" height="100%"/>
                    <div id="LoadDoc"></div>
                </div>
            </div>
        </div>
    </div>
<script>
// function PrntAtndSheet()
// {
//     document.QPaperSchmAssign.action="AnsBarcodeListPdf.php";
//     document.getElementById("QPaperSchmAssign").submit();
// }

// function PrntExmSheet()
// {
//     document.QPaperSchmAssign.action="BarcodeExmSheetPdf.php";
//     document.getElementById("QPaperSchmAssign").submit();
// }
function SaveQpAssignment(SaveContinue,resDiv)
{
    $.ajax({
        url: "QPaperSchmAssignSave.php?spcl_value=save_scheme&del_id="+SaveContinue,
        type: "POST",
        data:  new FormData($('#QPaperSchmAssign')[0]),
        beforeSend: function() {
            $('.body_overlay').show();
        },
        contentType: false,
        processData:false,
        success: function(response) {
            $(resDiv).html(response);
            $('.body_overlay').hide();
        }	        
    });
}
function CheckFile(file,filetype)
{
    $.ajax({
        url: "QPaperSchmAssignSave.php?spcl_value=ChkFile&file="+file+"&fileType="+filetype,
        type: "POST",
        data:  new FormData($('#QPaperSchmAssign')[0]),
        beforeSend: function() {
            $('.body_overlay').show();
        },
        contentType: false,
        processData:false,
        success: function(response) 
        {
            $('#SaveMsg').html(response);
            $('.body_overlay').hide();
        }        
    });
}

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

$(document).on("click", ".ModalDocumentViewer", function () {
    var path = $(this).data('id');
    var GetFileType = path.substring(path.length-3)
    var DocumentName = $(this).data('prod-id');
    if (GetFileType == 'PDF' || GetFileType == 'pdf')
    {
        $("#Show").hide();
        $('#LoadDoc').show();
        var object = "<object data='"+path+"' type='application/pdf' width='100%' height='100%'></object>";
        jQuery('#LoadDoc').html(object);
    }
    else
    {
        $('#LoadDoc').hide();
        $("#Show").show();
        jQuery('embed#Show').attr('src', path);
    }
    $('p#Title').text(DocumentName);
});
</script>
</body>
</html>