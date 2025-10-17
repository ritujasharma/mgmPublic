<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
date_default_timezone_set('Asia/Kolkata');
$Today=date('Y-m-d');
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
<script>


function AssignRightsDoThis()
{
	var checkboxes = document.getElementsByClassName('menu_id11');
	var button = document.getElementById('toggle');
	if(button.value == 'Select All'){
		button.value = 'Deselect All';
		for (var i in checkboxes){
			var a=document.getElementById(checkboxes[i].id);
			a.checked = 'FALSE';
		}
	}
	else{
		button.value = 'Select All';
		for (var i in checkboxes){
			var a=document.getElementById(checkboxes[i].id);
			a.checked = '';
		}
	}
}

$(document).ready(function(){
	$("#myInput").on("keyup", function() {
		var value = $(this).val().toLowerCase();
		$("#myTableBody tr").filter(function() {
		$(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
		});
	});
});
</script>
</head>
<body>
    <form method="post" name="AssignRight" id="AssignRight" autocomplete="off">
        <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
        <div class="container-fluid">
            <div class="panel panel-default">
                <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Menu Status</strong>  <!-- <button type="button" name="BtnSave" id="BtnSave" class="btn btn-primary btn-sm" onclick='ajax_combo3("MenuStatusSave.php","#AssignRight","#SaveMsg","",".body_overlay","BtnSave")' style="margin-left:1126px;">Save</button> --><input class="btn btn-primary btn-sm" type="button" name="BtnSave" id="BtnSave" value="Save" onclick='ajax_combo3("MenuStatusSave.php","#AssignRight","#SaveMsg","",".body_overlay","BtnSave")' style="margin-left:1126px;"></div>
                <div class="panel-body" style="background-color:#eeeeee;">
                <?require("MenuStatustbl.php");?>
                    <div id="SaveMsg"></div>
                    <div id="UpdateMsg"></div>
                </div>
				<div class="row">
				
				</div>
            </div>
            <div id="AssignRightList" class="table-responsive"></div>
        </div>
    </form>
</body>
</html>