<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
$userNme=get_val("select uname from CtLogin where login_id='$login_id' limit 1","uname");
$UsrDeptIdGet=get_val("select UsrDeptId from CtUserInfo where UsrName='$userNme' limit 1","UsrDeptId");
$UsrDeptIdGet=array_filter(explode('|', $UsrDeptIdGet));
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
    .red{ color: red; }
    .text-center{ text-align: center; }
    .text-middle{ vertical-align: middle !important; }
</style>
</head>
<body>
<form method="post" name="NotificationMaster" id="NotificationMaster" autocomplete="off" class="form-group" method="post" enctype="multipart/form-data">
<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
<div class="container-fluid">
  	<div class="panel panel-default">
		<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Notification Master</strong></div>
		<div class="panel-body" style="background-color:#eeeeee;">
        <div class="row">
            
            <div class="col-md-2 form-group" id="td_session">
                <? select_session("1","1","","","form-control input-sm",$disabled,'ajax_combo3("NotificationMasterSave.php","#NotificationMaster","#td_esession","",".body_overlay","cts_session")','1'); ?>
            </div>
            <div class="col-md-2 form-group" id="td_esession">
                <? select_exm_def("1","",$size,"form-control input-sm",$disabled,"",'ajax_combo3("NotificationMasterSave.php","#NotificationMaster","#td_faculty","",".body_overlay","ct_faculty")','','1'); ?>
            </div>
            <div class="col-md-2 form-group" id="td_master">
                <?php 
                // codes table
                SelectMasterLevel("1","1",$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("NotificationMasterSave.php","#NotificationMaster","#td_notfor","",".body_overlay","Notification")',"Notification Level","LevelMaster",$Value); ?>
            </div>
			<div class="col-md-2 form-group" id="td_notfor">
                <?php
                // codes table
                SelectNotificationFor("1","1",$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("NotificationMasterSave.php","#NotificationMaster","#td_usertype","",".body_overlay","UserType")',$label,"NotiFor",$Value); ?>
            </div>
			<div class="form-group col-md-2" id="td_usertype">
				<?php
                // role master
                select_login_type('1',"1",$size,$m_bootstrap_css,$disabled,$condition,'ajax_en_dis("","#change_cred","#res","")',"","","1");?>
			</div>
			
            <!--  user role -->
			<div class="form-group col-md-2" id="td_dept">
				<?php 
                $sql="select UsrDeptId, UsrDeptName from ". TABLE_USR_DEPT ." where UsrDeptType='U' and UsrDeptId in ( '" . implode($UsrDeptIdGet, "', '") . "' ) ";?>
				<label for="DeptType">Department <span class="red">*</span></label>
				<select name="UsrDeptId[]" id="UsrDeptId" class="form-control input-sm" multiple="multiple" required="">
					<?php  
						$result1 = fexecute($sql);
						while($orow1 = farray_fetch($result1))
						{
							$a1 = $orow1['UsrDeptId'];
							$a2 = $orow1['UsrDeptName']; ?>
							<option <? if(in_array($a1,$UsrDeptId)){?> selected <?}?> value="<?=$a1;?>">
                                <?=$a2;?>
                            </option>
					       <? 
                       } 
					?>
				</select>
			</div>
		</div>
		<div class="row">
            <div class="form-group col-md-2" id="td_faculty">
                <? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("NotificationMasterSave.php","#NotificationMaster","#td_course","",".body_overlay","cts_faculty")'); ?>
            </div>
            <div class="form-group col-md-2" id="td_course">
                <? select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("NotificationMasterSave.php","#NotificationMaster","#td_branch","",".body_overlay","cts_course")'); ?>
            </div>
            <div class="form-group col-md-2" id="td_branch">
            	<? echo $sel_branch; ?>
                <? select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("NotificationMasterSave.php","#NotificationMaster","#td_exam","",".body_overlay","cts_branch")'); ?>
            </div>
            <div class="form-group col-md-2" id="td_exam">
                <? select_exam("1","0","","form-control input-sm",$disabled,'','ajax_combo3("NotificationMasterSave.php","#NotificationMaster","#ShowList","",".body_overlay","ShowList")'); ?>
            </div>
            <div class="form-group col-md-2">
                <label>From Date</label>
                <input type="date" name="FromDate" id="FromDate" class="form-control input-sm" required="">
            </div>
            <div class="form-group col-md-2">
                <label>To Date</label>
                <input type="date" name="ToDate" id="ToDate" class="form-control input-sm" required="">
            </div>
            <div class="form-group col-md-6">
				<label>Notification Title</label>
				<input type="text" name="NotiTitle" id="NotiTitle" class="form-control input-sm" required="">
	        </div>
            <div class="form-group col-md-2">
				<label>Upload File</label>
				<input type="file" name="NotiFile" id="NotiFile" class="form-control input-sm">
	        </div>
	        <input type="hidden" name="editid" id="editid">
	        <input type="hidden" name="mod" id="mod">
            <div class="form-group col-md-1" id="SaveBtn">
                <div style="margin-top:25px;">  
                    <input class="btn btn-primary btn-sm" type="submit" name="btn_save" id="btn_save" value="Save" onclick="return BtnSave();" style="width:100%;"/>
                </div>
            </div>
            <div class="col-md-1">
                 <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:25px; width:100%;" /></a>
            </div>
        </div>
		</div>
	</div>
    <div class="col-md-12 table_responsive abc" id="ShowList"> </div>
    <div id="DelMsg"></div>
</div>
<link rel="stylesheet" href="../jquery_confirm/dist/jquery-confirm.min.css">
<script src="../jquery_confirm/dist/jquery-confirm.min.js"></script>
<script type="text/javascript"> 
$(document).ready(function (e) {
    $("#NotificationMaster").on('submit',(function(e){
        e.preventDefault();
        var mod=$("#mod").val();
        if(mod=='edit')
        {
        	var id=$("#editid").val();
        }
        else
        {
        	var id='';
        }
        $.ajax({
            url: "NotificationMasterSave.php?spcl_value=BtnSave&Id="+id,
            type: "POST",
            data:  new FormData(this),
            beforeSend: function() {
                $('.body_overlay').show();
            },
            contentType: false,
            processData:false,
            success: function(response) {
                $('.body_overlay').hide();
               // ajax_combo3('NotificationMaster.php','#NotificationMaster','','#error','.body_overlay','BtnSave');
                $('#ShowList').html(response);
            }           
        });
    }));
});

function del_sess(Id)
{
	$.confirm({
		icon: 'fa fa-trash',
		title: 'Delete',
		content: 'Are You Sure?',
		type: 'red',
		typeAnimated: true,
		buttons: {
			yes: function () {
				ajax_combo3('NotificationMasterSave.php','#NotificationMaster','#ShowList','#DelMsg','.body_overlay','DeleteNot',Id);
			},
			cancel: function () {
			}
		}
	});
}
</script>
</form>
</body>
</html>