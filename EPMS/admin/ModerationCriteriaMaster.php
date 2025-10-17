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
<link rel="stylesheet" href="../jquery_confirm/dist/jquery-confirm.min.css">
<script src="../jquery_confirm/dist/jquery-confirm.min.js"></script>
<script type="text/javascript">
function del_ModCriId(Id)
{
	$.confirm({
		icon: 'fa fa-trash',
		title: 'Delete',
		content: 'Are You Sure?',
		type: 'red',
		typeAnimated: true,
		buttons: {
			yes: function () {
				ajax_combo3('ModerationCriteriaSave.php','#ModCriForm','#ShowList','#DelMsg','.body_overlay','Deleteid',Id);
			},
			cancel: function () {
			}
		}
	});
}
</script>
</head>
<body>
<form method="post" name="ModCriForm" id="ModCriForm" autocomplete="off">
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
                <strong>Define Moderation Criteria Master</strong>
            </div>
            <div class="panel-body" style="background-color:#eeeeee; font-size:14px !important;">
                <div class="row">
                    <div class="col-md-3">
                        <label style="padding-left:0;" class="control-label" for="textinput">Moderation Name</label><span style="color:red"><b>*</b></span>
                        <input class="form-control input-sm" type="text" id="ModCriName" name="ModCriName" />
                    </div>

                    <div class="col-md-3">
                        <label style="padding-left:0;" class="control-label" for="textinput">Moderation Description</label><span style="color:red"><b>*</b></span>
                        <input class="form-control input-sm" type="text" id="ModCriDesc" name="ModCriDesc" />
                    </div>

                    <div class="col-md-2">
                        <label style="padding-left:0;" class="control-label" for="textinput">Active Status</label><span style="color:red"> *</span>
                        <? select_yesno("","ModCriStat","ModCriStat",$disabled,$onclick); ?>
                    </div>

                    <div class="col-md-1">
                        <input type="button" class="btn btn-primary btn-sm" name="BtnSave" id="BtnSave" onclick='ajax_combo3("ModerationCriteriaSave.php","#ModCriForm","#SaveMessage","",".body_overlay","SaveCriteria");' value="Save" style="width:100%; margin-top:22px;" />
                    </div>

                    <div class="col-md-1">
                        <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:22px; width:100%;" /></a>
                    </div>
                </div>
            </div>
        </div>
        <div id="ShowList" class="table-responsive">
            <? require("ModerationCriteriaTbl.php"); ?>
        </div>
    </div>
    <div id="SaveMessage"></div>
    <div id="DelMsg"></div>
</form>
</body>
</html>