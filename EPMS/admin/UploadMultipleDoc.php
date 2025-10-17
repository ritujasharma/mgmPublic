<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$CgId=$_SESSION['CgId'];
$CfFcId=$_SESSION['CfFcId'];
$login_id=$_SESSION['login_id'];
$sturoleid=$_SESSION['sturoleid'];
$UniqId=$_SESSION['uniq_id'];

$MasterId = base64_decode($_REQUEST['A']);
$MasterType = base64_decode($_REQUEST['B']);

if ($MasterType=='TCLC') 
{
	$BackUrl='ApplyTcLc.php';
    $GetTcLcGenStat = get_val("SELECT TcLcGenStat from TcLcMaster where TcLcId='$MasterId' and TcLcStat='1' and EntryStat='E'","TcLcGenStat");
}
?>
<html>
<head>
<style type="text/css">
    label{font-size: 12px!important;}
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
function UploadMultiDocs(){
    $.ajax({
        url: "UploadMultipleDocSave.php?spcl_value=UploadDocument",
        type: "POST",
        data:  new FormData(UploadMultiDocsForm),
        contentType: false,
        processData:false,
        beforeSend: function() {
			$(".body_overlay").show();
		},
		success: function(response) {
			$("#SaveMsg").html(response);
			$(".body_overlay").hide();
		}	        
    });
}
</script>
</head>
<body>
    <form method="post" name="UploadMultiDocsForm" id="UploadMultiDocsForm" enctype="multipart/form-data" autocomplete="off">
    	<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
        <?if($_SESSION['CgId']==''){?>
        <div class="container-fluid">
            <div class="panel panel-default">
                <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
                    <div class="row">
                        <div class="form-group col-md-12" style="margin-bottom:0px;">
                            <strong>Upload Documents</strong>
                        </div>
                    </div>
                </div>
                <div class="panel-body" style="background-color:#eeeeee;">
                    <div class="row">
                    	<div class="form-group">
                    		<div class="col-md-3">
                    			<label>Upload Document File <span style="color:red;">*</span></label>
                            	<input type="file" name="MultiDocFile" id="MultiDocFile" class="form-control input-sm">
                    		</div>
                    		<div class="form-group col-md-3">
	                            <label>Document Name <span style="color:red;">*</span></label>
	                            <input type="text" name="MultiDocName" id="MultiDocName" class="form-control input-sm">
	                        </div>
                    		<div class="form-group col-md-1" id="DivSave">
	                            <div style="margin-top:25px;">
	                            	<input class="btn btn-primary btn-sm" type="button" name="btn_save" id="btn_save" value="Save" onclick='return UploadMultiDocs();' style="width:100%;;background: none;background-color: #21315e!important;"/>
	                            </div>
	                        </div>
	                        <div class="form-group col-md-1">
		                        <div style="margin-top:25px;">
		                            <button style="width:100%" class="btn btn-danger btn-sm" type="button" name="BtnBack" onclick="window.location.assign('<?php echo $BackUrl;?>');">Back</button>
		                        </div>
		                    </div>
                    	</div>
                    </div>
                </div>
            </div>
        </div>
        <?}?>
        <div id="MultiDocList"><?if($MasterType=='TCLC'){ require('UploadMultipleDocTbl.php');  }?></div>
        <div id="SaveMsg"></div>
        
        <input type="hidden" name="UniqId" value="<?php echo $UniqId;?>">
        <input type="hidden" name="MasterId" id="MasterId" value="<?php echo $MasterId;?>">
        <input type="hidden" name="MasterType" id="MasterType" value="<?php echo $MasterType;?>">
        <?
        if ($MasterType=='TCLC') 
        {
            if ($GetTcLcGenStat=='1' or $SrcCgVeriStat>0 or $StuPayStat>1) 
            {
                ?><script type="text/javascript">$("#DivSave").hide();</script><?
            }
            else
            {
                ?><script type="text/javascript">$("#DivSave").show();</script><?
            }
        }
        ?>
    </form>

    <script type="text/javascript">
    $(".chosen").chosen();
    </script>
    <script type="text/javascript">
    function DeleteSingleDoc(TcLcDocId)
    {
        $.confirm({
            icon: 'fa fa-trash',
            title: 'Delete',
            content: 'Are You Sure?',
            type: 'red',
            typeAnimated: true,
            buttons: {
                yes: function () {
                    ajax_combo3('UploadMultipleDocSave.php','#UploadMultiDocsForm','#MultiDocList','','.body_overlay','DeleteSingleDoc',TcLcDocId);
                },
                cancel: function () {
                }
            }
        });
    }
    function getresult(Url,FormId,ResponseId,LoaderClass)
    {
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
    </script>
</body>