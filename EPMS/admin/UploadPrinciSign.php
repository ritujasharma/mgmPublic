<?
$ShowHeader='1';
$ShowFooter='1';
require("../shared/shared_files.php");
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
            function UploadFile()
            {
                $.ajax({
                    url: "UploadPrinciSignSave.php?spcl_value=SaveFile",
                    type: "POST",
                    data:  new FormData(UpldSignFrm),
                    contentType: false,
                    processData:false,
                    beforeSend: function() {
                        $(".body_overlay").show();
                    },
                    success: function(response) {
                        $("#Show_list").html(response);
                        $(".body_overlay").hide();
                        //ajax_combo3("UploadPrinciSignSave.php","#UpldSignFrm","#Show","",".body_overlay","SaveFile");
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
    <form method="post" name="UpldSignFrm" id="UpldSignFrm" enctype="multipart/form-data" autocomplete="off">
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
        <div class="container-fluid">
            <div class="panel panel-default">
                <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
                    <div class="row">
                        <div class="form-group col-md-12" style="margin-bottom:0px;">
                            <strong>Upload Principal Signature</strong>
                        </div>
                    </div>
                </div>
                <div class="panel-body" style="background-color:#eeeeee;">
                    <div class="row">
                        <div class="form-group col-md-2" >
                            <? select_session("1","","","","form-control input-sm",$disabled,'ajax_combo3("UploadPrinciSignSave.php","#UpldSignFrm","#DivExam","",".body_overlay","Session")','1'); ?>
                        </div>
                        <div class="form-group col-md-2" id="DivExam">
                            <? select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("UploadPrinciSignSave.php","#UpldSignFrm","#UpldTyp","",".body_overlay","Exam")',"","1"); ?>
                        </div>
                        <div class="form-group col-md-2" id="UpldTyp">
                            <?
                            SelectCodes($condition,"1","form-control input-sm","AuthFileType",'ajax_combo3("UploadPrinciSignSave.php","#UpldSignFrm","#DivCollege","",".body_overlay","UploadType")',"1","Document Type",'UpDocTyp');
                            ?>
                        </div>
                        <div class="form-group col-md-3" id="DivCollege">
                            <?
                             select_college("1","1","","form-control input-sm chosen","",$condition,"College Name",'ajax_combo3("UploadPrinciSignSave.php", "#UpldSignFrm","#Show_list","", ".body_overlay", "College")',"1");
                            ?>
                        </div>
                        <div class="form-group col-md-2" id="UploadSign">
                            <label>Upload File</label>
                            <input type="file" name="AuthFileName" id="AuthFileName" class="form-control input-sm">
                        </div>
                        <div class="form-group col-md-1">
                            <div style="margin-top:25px;">
                                <input class="btn btn-primary btn-sm" type="button" name="btn_save" id="btn_save" value="Save" onclick='return UploadFile();' style="width:100%;"/>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div id="Show_list" class="abc">
            <? //include("UploadTbl.php");?>
            </div>
        </div>
        <input type="hidden" name="AuthFileId" id="AuthFileId" value="<?php echo $AuthFileId;?>">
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
    </script>
    </body>
</html>