<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
?>
<html>
<link rel="stylesheet" href="../css/styles.css">
<script src="../js/choosen.js"></script>
<head>
<style type="text/css">
	.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
	.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
<script>
function AssignRightsDoThis()
{
	var checkboxes = document.getElementsByName('ChkEmId[]');
	var button = document.getElementById('toggle');

	if(button.value == 'Select All'){
		button.value = 'Deselect All';
		for (var i in checkboxes){
			checkboxes[i].checked = 'FALSE';
		}
	}
	else{
		button.value = 'Select All';
		for (var i in checkboxes){
			checkboxes[i].checked = '';
		}
	}
}
</script>
</head>
<body>
<form method="post" name="AssignHallticket" id="AssignHallticket" autocomplete="off" class="form-group">
<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
<div class="container-fluid">
  	<div class="panel panel-default">
		<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Assign HallTicket</strong></div>
		<div class="panel-body" style="background-color:#eeeeee;">
        <div class="row">
            <div class="col-md-2 form-group" id="td_session">
                <? select_session("1","","","","form-control input-sm",$disabled,'ajax_combo3("AssignHallTicketSave.php","#AssignHallticket","#td_esession","",".body_overlay","cts_session")'); ?>
            </div>
            <div class="col-md-2 form-group" id="td_esession">
                <? select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("AssignHallTicketSave.php","#AssignHallticket","#td_faculty","",".body_overlay","cts_esession")'); ?>
            </div>
            <div class="form-group col-md-2" id="td_faculty">
                <? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("AssignHallTicketSave.php","#AssignHallticket","#td_course","",".body_overlay","cts_faculty")'); ?>
            </div>
            <div class="form-group col-md-3" id="td_course">
                <? select_course("","1","0","","form-control input-sm chosen",$disabled,'ajax_combo3("AssignHallTicketSave.php","#AssignHallticket","#WrkFlwStage","",".body_overlay","cts_course")'); ?>
            </div>
            <div class="col-md-2" id="WrkFlwStage">
                <? select_Hallticket('','1','0','',"form-control input-sm",$disabled,'HallticketId','ajax_combo3("AssignHallTicketSave.php","#AssignHallticket","#ShowList","",".body_overlay","ShowList")',$compl); ?>
            </div>
            <div class="col-md-1">
                <input style="margin-top:22px;" type="button" name="BtnSave" id="BtnSave" value="Assign" class="btn btn-primary btn-sm" onclick='ajax_combo3("AssignHallTicketSave.php","#AssignHallticket","#ShowMsg","",".body_overlay","AssignHallticket")' style="width:100%;"/>
            </div>
        </div>
		</div>
	</div>
	<div id="ShowList"></div>
	<div id="ShowMsg"></div>
</div>
</form>
</body>
</html>
<script type="text/javascript">
    $(".chosen").chosen();
</script>