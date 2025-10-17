<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$CgId=$_SESSION['CgId'];
$CfFcId=$_SESSION['CfFcId'];

if($_SESSION['CgId']!="")
{
    echo "<font color='red'>This module is developed for Univeristy User only</font>";
    die();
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
    .Print{
	border: none;
    background-color: #f5f5f5;
	float: right;
	font-size: 20px;
	}
	.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
	.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
    .color-red{ color: red !important; }
</style>
<script type="text/javascript">
$(document).ready(function (e) {
	$("#MessageBoradcastDraft").on('submit',(function(e){
		e.preventDefault();
		$.ajax({
        	url: "MessageBroadcastConfigSave.php?spcl_value=SaveDraft",
			type: "POST",
			data:  new FormData(this),
			beforeSend: function() {
				$('.body_overlay').show();
			},
			contentType: false,
    	    processData:false,
			success: function(response) {
				$('.body_overlay').hide();
				$('#UtilityDiv').html(response);
			}	        
	   	});
	}));
});
</script>
</head>
<body>
<form method="post" name="MessageBoradcastDraft" id="MessageBoradcastDraft" autocomplete="off" class="form-group" enctype="multipart/form-data">
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
                <div class="row">
                    <div class="form-group col-md-12" style="margin-bottom:0px;">
                        <strong>Message Draft Configuration</strong>
                    </div>
                </div>
            </div>
            <div class="panel-body" style="background-color:#eeeeee;">
                <div class="row">
                    <div class="col-md-3 form-group" id="DivFeeFormType">
                        <label>Message Template Name<span style="color:red">*</span></label>
					    <input type="text" name="BroadCastTemplate" id="BroadCastTemplate" class="form-control input-sm">
                    </div>
                    <div class="col-md-7 form-group" id="DivFeeFormType">
                        <label>Email Subject Draft<span style="color:red">*</span></label>
					    <input type="text" name="EmailSubDraft" id="EmailSubDraft" class="form-control input-sm">
                    </div>
                    <div class="col-md-2 form-group" id="DivFeeFormType">
                        <label>Email PDF Attachment</label>
					    <input multiple type="file" name="EmailPdfAttach" id="EmailPdfAttach" class="form-control input-sm" accept="application/pdf">
                    </div>
                    <div class="col-md-3 form-group" id="DivFeeFormType">
                        <label>Text Message Draft ( SMS )<span style="color:red">*</span></label>
					    <textarea name="SmsTextDraft" id="SmsTextDraft" rows="10" cols="30" class="form-control input-sm"></textarea>
                    </div>
                    <div class="col-md-7 form-group" id="DivFeeFormType">
                        <label>Email Body Draft<span style="color:red">*</span></label>
					    <textarea name="EmailBodyDraft" id="EmailBodyDraft" rows="10" cols="30" class="form-control input-sm"></textarea>
                    </div>
                    <div class="form-group col-md-2" id="SaveBtn">
                        <div style="margin-top:25px;float:left;width:100%;">  
                            <input type="checkbox" name="RemovePdfAttach" id="RemovePdfAttach" value="1"> Remove PDF Attachment
                        </div>
                        <div style="margin-top:65px;">  
                            <input class="btn btn-primary btn-sm" type="submit" name="btn_save" id="btn_save" value="Save Draft"  style="width:100%;"/>
                        </div>
                        <div style="margin-top:25px;">
                            <input style="width:100%;" class="btn btn-danger btn-sm" type="button" name="BtnBack" onclick="window.location.assign('univ_home.php');" value="Back" data-toggle="modal" data-target="#myModal3">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <input type='hidden' name='BroadCastId' id='BroadCastId' value=''>
    <input type='hidden' name='HidEmailPdfAttach' id='HidEmailPdfAttach' value=''>
    <div id="UtilityDiv"></div>
    <div id="ResponseDiv" class="table_responsive abc">
        <?php include('MessageBroadcastConfigSave.php?spcl_value=DisplayList'); ?>
    </div>
    <script>ajax_combo3("MessageBroadcastConfigSave.php","#MessageBoradcastDraft","#ResponseDiv","",".body_overlay","DisplayList");</script>
</form>
</body>
</html>