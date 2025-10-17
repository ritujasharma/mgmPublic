<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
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
</head>
<body>
<form method="post" name="FeedBackForm" id="FeedBackForm" autocomplete="off" class="form-group">
<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
<div class="container-fluid">
    <div class="panel panel-default">
        <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
            <strong>Feedback Master</strong>
        </div>
        <div class="panel-body" style="background-color:#eeeeee;">
            <?php $width=100/7; $style="style='padding:0px 5px 0px 1px; border:0px;'" ?>
            <div class="table-responsive">
                <div class="form-group col-md-2" id="ParticularsOrderDiv">
                    <label>Partculars Order<span style="color:red">*</span></label>
                    <input type="text" name="FhOrder" id="FhOrder" value="<?echo $FhOrder;?>" class="form-control input-sm" >
                </div>
                <div class="form-group col-md-2">
                    <label>Particulars Name<span style="color:red">*</span></label>
                    <input type="text" name="Particulars" id="Particulars" value="<?echo $Particulars;?>" class="form-control input-sm" >
                </div>
                <div class="col-md-1">
    			    <input class="btn btn-primary btn-sm" type="button" name="btn_save" id="btn_save" value="Save" style="margin-top:22px; width:100%;"  onclick='return ajax_combo3("FeedBackMasterSave.php","#FeedBackForm","#SaveMsg","",".body_overlay","SaveFeedBackMaster");'>
                </div>
                <div class="col-md-1">
    				 <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:22px; width:100%;" /></a>
    			</div>
            </div>
        </div>
    </div>
    <div id="FeedBackMaster_List" class="row"></div>
    <div class="panel panel-default">
        <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
            <strong>Assign Particulars to Feedback Heads</strong>
        </div>
        <div class="panel-body" style="background-color:#eeeeee;">
            <div class="row">
                <div class="form-group col-md-2" id="DivGriHType">
                    <?
                    SelectCodes($condition,"1","form-control input-sm","Gri_HType",'ajax_combo3("FeedBackMasterSave.php","#FeedBackForm","#DivGriSHType","",".body_overlay","GriHeadType")',"1","Head Type Of Feedback","GR_HTYPE","","");
                    ?>
                </div>

                <div class="form-group col-md-2" id="DivGriSHType">
                    <?
                    SelectCodes($condition,"1","form-control input-sm","Gri_SHType",'ajax_combo3("FeedBackMasterSave.php","#FeedBackForm","#ParticularList","",".body_overlay","GriSubHeadType")',"1","Sub Type Of Feedback","GR_SHTYPE","","");
                    ?>
                </div>
                <div class="form-group col-md-1">
                    <input class="btn btn-primary btn-sm" type="button" name="btn_save" id="btn_save" value="Assign" style="margin-top:25px; width:100%;"  onclick='return ajax_combo3("FeedBackMasterSave.php","#FeedBackForm","#SaveMsg","",".body_overlay","AssignParticular");'>
                </div>
                <div class="form-group col-md-1">
                    <div style="margin-top:25px;">
                        <input class="btn btn-primary btn-sm" type="button" name="BtnPdf" id="BtnPdf" value="Pdf" onclick='GeneratePdf();' style="width:100%;" disabled/>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div id="SaveMsg"></div>
    <div id="ParticularList"></div>
    <script type="text/javascript">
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
        function DelFeedBackMaster(Id)
        {
            $.confirm({
                icon: 'fa fa-trash',
                title: 'Delete',
                content: 'Are You Sure?',
                type: 'red',
                typeAnimated: true,
                buttons: {
                    yes: function () {
                        ajax_combo3('FeedBackMasterSave.php','#FeedBackForm','#FeedBackMaster_List','#SaveMsg','.body_overlay','DelFeedBackMaster',Id);
                    },
                    cancel: function () {
                    }
                }
            });
        }
        ajax_combo3("FeedBackMasterSave.php","#FeedBackForm","#ParticularsOrderDiv","",".body_overlay","MaxOrder");
        ajax_combo3("FeedBackMasterSave.php","#FeedBackForm","#FeedBackMaster_List","",".body_overlay","ShowFeedBackMasterList");
    </script>
</div>
</form>