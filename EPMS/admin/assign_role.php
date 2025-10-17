<?php
$ShowHeader='1';
$ShowFooter='1';
require("../shared/shared_files.php");
$SessionCgId=$_SESSION['CgId'];

//$CheckIsCenter=get_val("select CgId from CtAssiColgThEx where Centre_type='TH' and CgId='$SessionCgId' and EntryStat='1' ","");
if ($SessionCgId!='') 
{
	$AjaxFunc='ajax_combo3("assign_role_save.php","#assign_role","#td_center","",".body_overlay","Center")';
}
else
{
	$AjaxFunc='ajax_combo3("assign_role_save.php","#assign_role","#SeminarDate","",".body_overlay","ExamValue")';
}
if (SHOW_DIV_DISTRICT=="False")
{
	$AjaxFunc='ajax_combo3("assign_role_save.php","#assign_role","#td_center","",".body_overlay","Center")';
	$DivDis="display:none;";
}
?>

<!DOCTYPE html>
<html>
<head>
<script type="text/javascript" src="../js/jquery.min.js"></script>
<script type="text/javascript" src="../js/datetimepicker.js"></script>
<link rel="stylesheet" type="text/css" href="../css/daterangepicker1.css" />
<link rel="stylesheet" href="../css/styles.css">
	<script src="../js/choosen.js"></script>
<style>
.mytable>tbody>tr>td, .mytable>tbody>tr>th, .mytable>thead>tr>td, .mytable>thead>tr>th {
    padding: 2px;
	font-size:12px!important;
}
/*.wrap table {
	width: 600px;
}*/
table tr td {
    border: 1px solid #eee;
	font-size:12px!important;
}
table.head tr td {
    background: #eee;
}
.inner_table {
    height: 350px;
    overflow-y: auto;
}
.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
<?

?>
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
				ajax_combo3("assign_role_save.php","#assign_role","#ShowTList","",".body_overlay","DeleteTeacher",Id);
			},
			cancel: function () {
			}
		}
	});
}
function Accept_Status(Id)
{
	$.confirm({
		icon: 'fa fa-trash',
		title: 'Delete',
		content: 'Do You want to Acccept The Request ?',
		type: 'red',
		typeAnimated: true,
		buttons: {
			yes: function () {
				ajax_combo3("assign_role_save.php","#assign_role","#ShowTList","",".body_overlay","AcceptStatus",Id);
			},
			cancel: function () {
			}
		}
	});
}
function Reject_Status(Id)
{
	$.confirm({
		icon: 'fa fa-trash',
		title: 'Delete',
		content: 'Do You want to Reject The Request ?',
		type: 'red',
		typeAnimated: true,
		buttons: {
			yes: function () {
				ajax_combo3("assign_role_save.php","#assign_role","#ShowTList","",".body_overlay","RejectStatus",Id);
			},
			cancel: function () {
			}
		}
	});
}

function BulkMail()
{
	document.assign_role.action="sent_mail.php";
	return true;
}
function do_this(){
	var checkboxes = document.getElementsByName('BulkTId[]');
	var button = document.getElementById('toggle');

	if(button.value == 'Select All'){
		for (var i in checkboxes){
			checkboxes[i].checked = 'FALSE';
		}
		button.value = 'Deselect'
	}else{
		for (var i in checkboxes){
			checkboxes[i].checked = '';
		}
		button.value = 'Select All';
	}
}
function validation()
{
	var len=document.querySelectorAll('input[type="checkbox"]:checked').length;
	if(len > 1)
	{
		alert("Only One Teacher Can Be Assigned...!");
		return false;
	}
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
</head>
<body>
<form name="assign_role" id="assign_role" method="POST" autocomplete="off">
<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
	<div class="container-fluid">
		<!-- Panel Start -->
		<div class="panel panel-default">
			<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
				<strong>Assign Role For Theory</strong>
			</div>
			<!-- Panel Body Start -->
			<div class="panel-body" style="background-color:#eeeeee;">
				<!-- Line One Start -->
				<div class="row">
					<div class="form-group col-md-2">
                    	<? select_session("1","","","","form-control input-sm",$disabled,'ajax_combo3("assign_role_save.php","#assign_role","#td_exam","",".body_overlay","Td_Exam")','1'); ?>
               		</div>
               		<div class="col-md-2 form-group" id="td_exam">
						<? select_exm_def("",$required,$size,"form-control input-sm",$disabled,$condition,$AjaxFunc,'','1'); ?>
					</div>
					
					<div class="col-md-2 form-group">
						<label>Seminar Date <span style="color:red"> *</span></label>
						<div id="SeminarDate">
						<input type="date" name="sem_date" id="sem_date" class="form-control input-sm" value="<? echo $sem_date; ?>">
						</div>
					</div>
					
					<div class="col-md-2 form-group"> 
						<label>Time <span style="color:red"> *</span></label>
						<input type="text" id="start_time" name="start_time" value="<? echo $start_time;?>" class="form-control input-sm">
					</div>
					<? 
					if ($_SESSION['CgId']=="") 
					{?>
					<div class="col-md-2 form-group" style="<?echo $DivDis;?>"> 
					<? select_division("1","0","","form-control input-sm ",$disabled,"",'ajax_combo3("assign_role_save.php","#assign_role","#td_district","",".body_overlay","District")',"","","1"); ?>
					</div>
					<div class="col-md-2 form-group" id="td_district" style="<?echo $DivDis;?>">
					<? select_district("1","0","","form-control input-sm ",$disabled,$condition,'ajax_combo3("assign_role_save.php","#assign_role","#td_center","",".body_overlay","Center")',"","","","","","1"); ?>
					</div>
					<? } ?>
					
					<div class="col-md-4" id="td_center">
						<?
						$cond=""; 
						if ($_SESSION['CgId']!="") 
						{
							$cond=" and CgId='$SessionCgId'";
							$disabled1="readonly";
							$dis="";
						}else{$disabled="";$dis="and `Dis_id`='$sel_district'";}
						select_center("","0","","form-control input-sm ",$disabled1,"  where CgId IN(SELECT CgId from ". TABLE_ASSIGN_COLLEGE ." where Centre_type='TH' $dis  and ExmId='$ExmId' $cond and SnNo='$sel_session' and EntryStat='1')","","1"); ?>
					</div>
				<?
				if (SHOW_DIV_DISTRICT=="False")
				{?></div><div class="row">
				<?
				}
				?>
				
					<div class="col-md-2 form-group" id="RoleId">
						<? select_role("1","0","","form-control input-sm chosen",$disabled," where role_type='EXSQUAD' ORDER BY role_order","",'ajax_combo3("assign_role_save.php","#assign_role","#ShowTList","",".body_overlay","TList")'); ?>
					</div>
					<div class="col-md-2 form-group">
						<label>Search <span style="color:red"> *</span></label>
						<input type="search" name="search_t"  id="search_t" class="form-control input-sm" placeholder="Enter Mobile No or Name or Email" value="<? echo $search_value; ?>" disabled >
					</div>
					<div class="col-md-2 form-group">
						<label>Date From</label><span style="color:red"> *</span>
						<input type="date" name="from_date" id="from_date" class="form-control input-sm" value="<? echo $date_min;?>">
					</div>
					<div class="col-md-2 form-group">
						<label>Date To</label><span style="color:red"> *</span>
						<input type="date" name="to_date" id="to_date" class="form-control input-sm" value="<? echo $date_max; ?>">
					</div>
					
					<div class="col-md-4 form-group">
						<div style="padding-top: 25px;">
						<button type="button" name="search_te" id="search_te" class="btn btn-primary btn-sm" onclick='return ajax_combo3("assign_role_save.php","#assign_role","#ShowTList","",".body_overlay","TList");' disabled >Search</button>
						<input type="button" value="Save" class="btn btn-primary btn-sm"  name="btn_save" id="btn_save" onclick='return ajax_combo3("assign_role_save.php","#assign_role","#SaveMessage","",".body_overlay","SaveTeacher");' />
						<a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back"  /></a>
						</div>
					</div>
					
				
				</div>
				<!-- Line One End -->

			</div>
			<!-- Panel Body End -->
	</div>
				<!-- Panel End -->
</div>
			<div id="ShowTList" class="table-responsive abc"></div>
			<div id="SaveMessage"></div>
			<input type="hidden" name="rowcount" id="rowcount" />
</form>
<link rel="stylesheet" href="../css/jquery.timepicker.min.css">
<script src="../js/jquery.timepicker.min.js"></script>
<script type="text/javascript">
$("#start_time").timepicker();
$(".chosen").chosen();
</script>
<footer id="main">
<?include("../shared/footer.php");?>	
</footer>
</body>
</html>