<?php
ini_set("display_errors","0");
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$hod_login=$_SESSION['hroleid'];

?>
<!DOCTYPE html>
<html>
<head>
<style>
.mytable>tbody>tr>td, .mytable>tbody>tr>th, .mytable>thead>tr>td, .mytable>thead>tr>th {
    padding: 2px;
	font-size:12px!important;
}
.wrap table {
	width: 800px;
}
table tr td {
    border: 1px solid #eee;
	font-size:12px!important;
}
table.head tr td {
    background: #eee;
}
.inner_table {
    height: 390px;
    overflow-y: auto;
}
.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: absolute;left: 0;top: 0;width: 100%;height: 250%;display: none;}
.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
<script src="../ajax_js.js"></script>
<script>

function do_this(para,toggleid){
	var checkboxes = document.getElementsByName(para);
	var button = document.getElementById(toggleid);

	if(button.value == 'Select All'){
		for (var i in checkboxes){
			checkboxes[i].checked = 'FALSE';
		}
		button.value = 'Deselect'
	}
	else{
		for (var i in checkboxes){
			checkboxes[i].checked = '';
		}
		button.value = 'Select All';
	}
}

function ToPdf()
{
    document.getElementById("assign_quota").target = "_blank";
    document.assign_quota.action = "AssignQuotaPdf.php";
    document.assign_quota.submit();
}
</script>
<style>
.mytable>tbody>tr>td, .mytable>tbody>tr>th, .mytable>thead>tr>td, .mytable>thead>tr>th {
    padding: 2px;
	font-size:12px!important;
}
.wrap table {
    width: 550px;
}
table tr td {
    border: 1px solid #eee;
	font-size:12px!important;
}
table.head tr td {
    background: #eee;
}

</style>
</head>
<link rel="stylesheet" href="../css/styles.css">
<script src="../js/choosen.js"></script>
<body onload="changeHashOnLoad();">
<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
<form name="assign_quota" id="assign_quota" method="POST">
    <div class="container-fluid" style="margin-top:-05px; ">
        <div class="panel panel-default">
            <div class="panel-heading" ><strong>Assignment of Quota</strong></div>
            <div class="panel-body " style="background-color:#EEEEEE;">
               
                <div class="col-md-2" id="faculty">
                    <? select_faculty("","1","","","form-control input-sm","",'ajax_combo3("assign_quota_ajax_save.php","#sel_level","#tdsel_level","",".body_overlay","ShoeColvl");'); ?>
                </div>
                <div class="col-md-2" id="tdsel_level">
                    <?
                        $onclick='return ajax_combo3("assign_course_save.php","#assign_quota","#show_quota","",".body_overlay","show_quota");';
                        select_level($condition,"1","1",$size,'multiselect-ui form-control input-sm','0',"Course Level","","",$onclick,$compl,$AllId,"1",$IsLabel,$IsEduDets);
                    ?>
                </div>
                <div class="col-md-2" id="clg_type">
                    <? select_cgtype('1','','',"form-control input-sm",'','','ajax_combo3("assign_quota_ajax_save.php","#assign_quota","#show_quota","",".body_overlay","show_quota");'); ?>
                </div>
               
                 <div class="col-md-1">
                    <input class="btn btn-primary btn-sm" type="button" name="btn_save" id="btn_save" title="Click Here To Assign Quota...!" style="margin-top:22px; width:100%;" onclick='ajax_combo3("assign_quota_ajax_save.php","#assign_quota","#show_quota","",".body_overlay","add_quotanew");' value="Save">
                 </div>
                 <div class="col-md-1">
                     <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:22px; width:100%;" /></a>
                </div>
                <div class="col-md-1">
                      <input type="button" class="btn btn-primary btn-sm" name="assign" value="Print" id="assign" style="margin-top:22px; width:100%;" onclick='ToPdf();' >
                </div>
                
            </div>
        </div>
    </div>
    <div id="show_quota"> </div>
</form>
</body>
</html>
<script type="text/javascript">
	$(".chosen").chosen();
</script>