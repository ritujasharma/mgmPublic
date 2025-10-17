<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$BtnReqMode='Save';
?>
<html>
<head>
<link rel="stylesheet" href="../css/styles.css">
<link rel="stylesheet" href="../css/enrichtextarea.css">
<script src="../jquery_confirm/dist/jquery-confirm.min.js"></script>
<script src="../js/choosen.js"></script>
<script src="../js/enrichtextarea.js"></script>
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
<form method="post" name="HomeNotificationMaster" id="HomeNotificationMaster" autocomplete="off" class="form-group" enctype="multipart/form-data">
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
                <div class="row">
                    <div class="form-group col-md-12" style="margin-bottom:0px;">
                        <strong>Home Notification Master</strong>
                    </div>
                </div>
            </div>
            <div class="panel-body" style="background-color:#eeeeee;">
                <div class="row">
                    <?php $GetSession=get_val("select SnNo from Sessions where SnAdmStat='1' limit 1","SnNo"); ?>
                    <input type="hidden" name="Session" value="<?php echo $GetSession; ?>" >
                    <div class="form-group col-md-2">
                        <?php SelectCodes($condition,"1","form-control input-sm","UserType",'ajax_combo3("HomeNotificationMasterSave.php","#HomeNotificationMaster","#ShowList","",".body_overlay","Showtbl");',"1","User Type ","UserType","");?>
                    </div>
                    <div class="form-group col-md-2">
                        <label>From Date</label>
                        <input type="date" name="FromDate" class="form-control input-sm" id="FromDate">
                    </div>
                    <div class="form-group col-md-2">
                        <label>To Date</label>
                        <input type="date" name="ToDate" class="form-control input-sm" id="ToDate">
                    </div>
                    <div class="form-group col-md-6">
                        <label>Notification Title</label>
                        <input type="text" name="Title" class="form-control input-sm" id="Title">
                    </div>
                    <div class="form-group col-md-12">
                        <label>Notification Body</label>
                        <div class="page-wrapper box-content">
                            <textarea class="content" name="Body" id="Body"></textarea>
                        </div>
                        <!-- <textarea class="form-control input-sm" name="Body" id="Body" rows="4" cols="50"></textarea> -->
                    </div>
                    <div class="form-group col-md-2">
                        <label>Notification Attchments</label>
                        <!-- <input type="file" name="Attachments[]" class="form-control input-sm" id="Attachments" multiple> -->
                        <input type="file" name="file[]" id="file" multiple>
                    </div>
                    <div class="form-group col-md-2">
                        <label>Notification Order</label>
                        <input type="text" name="OrderBy" class="form-control input-sm" id="OrderBy">
                    </div>
                    <div class="form-group col-md-2">
                        <? select_yesno("Is Active?","NotificationStatus",$NotificationStatus,$disabled,$onclick,"","","1"); ?>
                    </div>
                    <div class="col-md-1">
                        <input type="button" name="btnsave" id="btn_save" class="btn btn-primary" onclick='return SaveReqChange();' style="margin-top: 24px;width:100%;" value="Save">
                    </div>
                    <div class="col-md-1">
                        <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:25px; width:100%;" /></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
<div id="ShowList" class="table_responsive abc">
    <?php 

    include("HomeNotificationMasterTbl.php"); 

    ?>
</div>
</body>
<script>
    $(document).ready(function() {
        $('.content').richText();
    });
</script>
<script type="text/javascript">

        function SaveReqChange()
        {
            $.ajax({
                url: "HomeNotificationMasterSave.php?spcl_value=Save",
                type: "POST",
                data:  new FormData($('#HomeNotificationMaster')[0]),
                beforeSend: function() {
                    $('.body_overlay').show();
                },
                contentType: false,
                processData:false,
                success: function(response) {
                    $('#ShowList').html(response);
                    $('.body_overlay').hide();
                }           
            });
        }
    </script>
</html>