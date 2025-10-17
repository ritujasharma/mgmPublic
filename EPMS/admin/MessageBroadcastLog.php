<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$CgId=$_SESSION['CgId'];
$CfFcId=$_SESSION['CfFcId'];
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
<script>

</script>
</head>
<body>
<form method="post" name="MessageBoradcast" id="MessageBoradcast" autocomplete="off" class="form-group" action="MarksDashboardNExcel.php">
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
                <div class="row">
                    <div class="form-group col-md-12" style="margin-bottom:0px;">
                        <strong>Message Broadcast Log</strong>
                    </div>
                </div>
            </div>
            <div class="panel-body" style="background-color:#eeeeee;">
                <div class="row">
                    <div class="col-md-2 form-group" id="td_template">
                        <?php SelectBroadcastTemplate("0",$required,$size,"form-control input-sm",$disabled,$condition,'','Broadcast Template',"BroadCastId",$Value); ?>
                    </div>
                    <div class="col-md-2 form-group" id="DivFeeFormType">
                        <label>From Date<span style="color:red">*</span></label>
					    <input type="date" name="FromDate" id="FromDate" class="form-control input-sm">
                    </div>
                    <div class="col-md-2 form-group" id="DivFeeFormType">
                        <label>To Date<span style="color:red">*</span></label>
					    <input type="date" name="ToDate" id="ToDate" class="form-control input-sm">
                    </div>
                    <div class="form-group col-md-1" id="SaveBtn">
                        <div style="margin-top:25px;">  
                            <input class="btn btn-primary btn-sm" type="button" name="btn_save" id="btn_save" value="Show Log"  onclick='ajax_combo3("MessageBroadcastLogSave.php","#MessageBoradcast","#UtilitySpace","",".body_overlay","ShowLog");' style="width:100%;"/>
                        </div>
                    </div>
                    <div class="form-group col-md-1">
                        <div style="margin-top:25px;">
                            <input style="width:100%;" class="btn btn-danger btn-sm" type="button" name="BtnBack" onclick="window.location.assign('univ_home.php');" value="Back" data-toggle="modal" data-target="#myModal3">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div id="UtilitySpace" class="table_responsive abc">
    </div>
</form>
</body>
</html>