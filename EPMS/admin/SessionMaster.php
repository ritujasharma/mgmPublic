<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$sessionf=$_REQUSET['sessionf'];
$sessione=$_REQUSET['sessione'];
$previous_session=$_REQUSET['previous_session'];
$status=$_REQUSET['status'];
extract($_POST);
$mode=$_GET['mode'];
?>
<html>
<head>
<style type="text/css">
	.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
	.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
	tr th{font-size: 13px;}tr td{font-size: 12px;}
</style>
<link rel="stylesheet" href="../jquery_confirm/dist/jquery-confirm.min.css">
<script src="../jquery_confirm/dist/jquery-confirm.min.js"></script>
<script type="text/javascript">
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
				ajax_combo3('SessionMasterSave.php','#sessions','#ShowList','#DelMsg','.body_overlay','DeleteSession',Id);
			},
			cancel: function () {
			}
		}
	});
}
</script>
</head>
<body>
	
<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
	<div class="container-fluid">
		<form method="post" name="sessions" id="sessions" autocomplete="off" class="form-group">
	  	<div class="panel panel-default">
                <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><b>Session Form</b></div>
                <div class="panel-body" style="background-color:#EEEEEE;">
		    	
					<div class="form-group col-md-12" id="DivPanel">
						<div class="col-md-2 form-group">
						<?	
							select_year('Start Year','sessionf',$sessionf,'','','','','','1', 'ajax_combo3("SessionMasterSave.php","#sessions","#End_year","",".body_overlay","Start_year")','2000');
						?>
						</div>
						
						<div class="col-md-2 form-group" id="End_year">
						<?	select_year('End Year','sessione',$sessione,'','','','','','1','ajax_combo3("SessionMasterSave.php","#sessions","#Session_name","",".body_overlay","Session_name")','2001');
						?>
						</div>
						
						<div class="col-md-2 form-group" id="Session_name">
							<? 
							select_session_name("1","","","form-control input-sm","","",'ajax_combo3("SessionMasterSave.php","#sessions","#Prev_Session","",".body_overlay","Prev_Session")' );
							?>
						</div>

						<div class="form-group col-md-2" id="Prev_Session">
						<?
							$Condition=" order by SnSrNo desc ";
							SelPrevSess("1","","","form-control input-sm",$disabled,$Condition,'ajax_combo3("SessionMasterSave.php","#sessions","#session_status","",".body_overlay","session_status")','Previous Session');
							$disabled="";
						?>
						</div>
						<div class="form-group col-md-2">
						<?
							select_yesno("Admission Open","SnAdmStat","SnAdmStat",$disabled,$onclick,$ymsg,$nmsg,$compl);
						?>
						</div>
						<div class="col-md-2 form-group" id="session_status">
							<? 
							select_session_status("1","","","form-control input-sm",""," where type='status_session' and work_order='1'",'ajax_combo3("SessionMasterSave.php","#sessions","#ShowList","",".body_overlay","ShowList")' );	
							?>
						</div>
						<?php if(OLD_DATA_IMPORT=='ON'){ ?>
						<div class="col-md-2 form-group" id="session_status">
							<input type="checkbox" id="BackendSession" name="BackendSession" value="1" style="margin-top:22px;"> <font color='red'><b>Old Session (For old marks data import only)</b></font>
						</div>
						<?php } ?>
						<div class="col-md-2" style="margin-top:25px;" id="btn_div">
							<input type="button" name="btn_save" id="btn_save" class="btn btn-primary btn-sm" onclick='ajax_combo3("SessionMasterSave.php","#sessions","#ShowList","",".body_overlay","BtnSave")' value="Save" />
							<input type="button" name="btn_cancel" value="Cancel" onclick="window.location.href='univ_home.php'" class="btn btn-danger btn-sm" />
						</div>
					</div>
				</form>
			</div>
		</div>
		<div id="DelMsg"></div>
		<div id="ShowList">
		<? include("SessionMasterTbl.php"); ?>
		</div>
	</div>
<? require_once("../shared/footer.php");?>
</body>
</html>