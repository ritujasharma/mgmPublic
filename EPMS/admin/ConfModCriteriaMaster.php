<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$ModCriId=base64_decode($_REQUEST['A']);
//$GetModCriName=get_val("select ModCriName from ModCriteriaMaster where ModCriId='$ModCriId' limit 1","ModCriName");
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
    #breadcrumbs
    {
    margin-bottom: 40px;
    }
	.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
	.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
<link rel="stylesheet" href="../jquery_confirm/dist/jquery-confirm.min.css">
<script src="../jquery_confirm/dist/jquery-confirm.min.js"></script>
<script type="text/javascript">
function del_ModCriChId(Id)
{
	$.confirm({
		icon: 'fa fa-trash',
		title: 'Delete',
		content: 'Are You Sure?',
		type: 'red',
		typeAnimated: true,
		buttons: {
			yes: function () {
				ajax_combo3('ConfModCriteriaSave.php','#Configmod','#ShowList','#DelMsg','.body_overlay','DltChId',Id);
			},
			cancel: function () {
			}
		}
	});
}
</script>
</head>
<body>
<form method="post" name="Configmod" id="Configmod" autocomplete="off">
<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
                <strong>Configuration Moderation Criteria</strong>
            </div>
            <div class="panel-body" style="background-color:#eeeeee; font-size:14px !important;">
                <div class="row">
                    <div class="form-group col-md-2">
                        <? SelectModCrit("",'1','','','form-control input-sm',$disabled,'ModCriId','ajax_combo3("ConfModCriteriaSave.php","#Configmod","#SaveMessage","",".body_overlay","ModType")',$compl); 
                        ?>
                    </div>

                    <div class="form-group col-md-2">
                        <label style="padding-left:0;" class="control-label" for="textinput">From %</label><span style="color:red"><b>*</b></span>
                        <input class="form-control input-sm" type="text" id="ModFromValue" name="ModFromValue" />
                    </div>

                    <div class="form-group col-md-2">
                        <label style="padding-left:0;" class="control-label" for="textinput">To %</label><span style="color:red"><b>*</b></span>
                        <input class="form-control input-sm" type="text" id="ModToValue" name="ModToValue" />
                    </div>

                    <div class="col-md-1">
                        <input type="button" class="btn btn-primary btn-sm" name="BtnSave" id="BtnSave" onclick='ajax_combo3("ConfModCriteriaSave.php","#Configmod","#SaveMessage","",".body_overlay","SaveConfig");' value="Save" style="width:100%; margin-top:22px;" />
                    </div>

                    <div class="col-md-1">
                        <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:22px; width:100%;" /></a>
                    </div>
                </div>
            </div>
        </div>
        <div id="ShowList" class="table-responsive">
            <? require("ConfModCriteriaTbl.php"); ?>
        </div>
    </div>
    <div id="SaveMessage"></div>
    <div id="DelMsg"></div>
</form>
</body>
</html>