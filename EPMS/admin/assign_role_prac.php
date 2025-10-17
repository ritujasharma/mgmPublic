<?php
$ShowHeader='1';
$ShowFooter='1';
require("../shared/shared_files.php");
$SessionCgId=$_SESSION['CgId'];
if ($SessionCgId!='') 
{
	$AjaxFunc='ajax_combo3("assign_role_prac_save.php","#assign_letter","#td_center","",".body_overlay","Center")';
}
else
{
	$AjaxFunc='ajax_combo3("assign_role_prac_save.php","#assign_letter","#td_faculty","",".body_overlay","Faculty")';
}
//if ($sel_role=='R9') 
{
	$AjaxFuncRole='ajax_combo3("assign_role_prac_save.php","#assign_letter","#TechType","",".body_overlay","TeType")';
}
/*else
{
	$AjaxFuncRole='ajax_combo3("assign_role_prac_save.php","#assign_letter","#td_center","",".body_overlay","Center")';	
}*/
if ($m_mode=='edit') 
{
	$sql="select * from ".TABLE_ASSIGN_ROLE ." where id='$TeId' and Centre_type='PR' ";
	$res=fexecute($sql);
	while ($data=farray_fetch($res)) 
	{
		//$id=$data['id'];
		extract($data);
		$sel_session=$SnNo;
		$m_sel_session=$sel_session;
		$sel_role=$data['RoleId'];
		$sel_faculty=$FcId;
		$m_sel_course=$CoId;
		$sel_branch=$BrId;
		$sel_subject=$EsId;
		$sem_date=$data['sem_date'];
		$sel_center=$data['CntId'];
		$sel_college=$data['CgId'];
		$FromDate=$from_date;
		$ToDate=$to_date;
		$start_time=$data['sem_time'];
		$sel_division=$data['Div_id'];
		$sel_district=$data['Dis_id'];
		$ExmId=$data['ExmId'];
		$sel_pracsubject=$sel_subject;
	}
	
}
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
	width: 840px;
}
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
.inner_table {
    height: 350px;
    overflow-y: auto;
}
.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
<link rel="stylesheet" href="../css/styles.css">
<script src="../js/choosen.js"></script>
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
				ajax_combo3("assign_role_prac_save.php","#assign_letter","#ShowTList","",".body_overlay","DeleteTeacher",Id);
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
				ajax_combo3("assign_role_prac_save.php","#assign_letter","#ShowTList","",".body_overlay","AcceptStatus",Id);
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
				ajax_combo3("assign_role_prac_save.php","#assign_letter","#ShowTList","",".body_overlay","RejectStatus",Id);
			},
			cancel: function () {
			}
		}
	});
}

function update() 
{
	document.assign_letter.action="assign_role_prac_save.php?mode=edit&id=<? echo $TeId;?>";
	return true;
}
function remark1()
{
	document.assign_letter.action="assign_role_remark_prac.php";
	return true;
}
function do_this(){
	var checkboxes = document.getElementsByName('assign[]');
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

</script>
</head>
<body>
<form name="assign_letter" id="assign_letter" method="post" autocomplete="off">
	<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
<div class="container-fluid">
	<div class="panel panel-default">
		<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Assign Role For Practical Exam</strong></div>
		<div class="panel-body" style="background-color:#EEEEEE;">
	
			<div class="row">
				<div class="col-md-12"> 
						
						<div class="form-group col-md-2">
                        	<? select_session("1","","","","form-control input-sm",$disabled,'ajax_combo3("assign_role_prac_save.php","#assign_letter","#td_exam","",".body_overlay","Td_Exam")','1'); ?>
                   		</div>
						 
						<div class="col-md-2 form-group" id="td_exam">	
							<? select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,$AjaxFunc,'','1'); ?>
						</div>
						
						<div class="col-md-2 form-group" id="td_faculty">	
							<? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("assign_role_prac_save.php","#assign_letter","#td_course","",".body_overlay","td_course")',"","","","1"); ?>
						</div>
						
						<div class="col-md-2 form-group" id="td_course">	
							<? select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("assign_role_prac_save.php","#assign_letter","#td_branch","",".body_overlay","td_Branch")',"","","","1");?>
						</div>	

						<div class="col-md-2 form-group" id="td_branch">	
							<? select_branch("1","","0","form-control input-sm","",$disabled,'ajax_combo3("assign_role_prac_save.php","#assign_letter","#td_sem","",".body_overlay","td_sem")',"","1");?>
						</div>

						<div class="col-md-2 form-group" id="td_sem">	
							<? select_exam("1","","","form-control input-sm",$disabled,"",'ajax_combo3("assign_role_prac_save.php","#assign_letter","#td_sub","",".body_overlay","td_sub")','','',"",'1'); ?>
						</div>						
				   </div>
				   <div class="col-md-12"> 
						<div class="col-md-2 form-group" id="td_sub">	
							<? 

							select_practicalsubject("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("assign_role_prac_save.php","#assign_letter","#td_role","",".body_overlay","td_role")','');
							//select_subject("1","","","form-control input-sm",$disabled); ?>
						</div>
						
						<div class="col-md-2 form-group" id="td_role">	
							<? select_role("1","","","form-control input-sm",$disabled,"where role_type='SUPRVSR'","",$AjaxFuncRole); ?>
						</div>
						<div class="col-md-2 form-group" id="TechType">
							<label>Teacher Type</label>
							<select name="TeacherType" id="TeacherType" class="form-control" onchange='ajax_combo3("assign_role_prac_save.php","#assign_letter","#td_division","",".body_overlay","td_division");ajax_combo3("assign_role_prac_save.php","#assign_letter","#td_college","",".body_overlay","Td_College")'>
								<option value="">Select</option>
								<option value="1">In State</option>
								<option value="2">Out State</option>
							</select>
						</div>
						
						<div class="col-md-3 form-group" id="td_division" >	
						<? select_division("1","0","","form-control input-sm ","disabled","",'ajax_combo3("assign_role_prac_save.php","#assign_letter","#td_district","",".body_overlay","Td_District")',"","","1");?>
						</div>
						
						 <div class="col-md-3 form-group" id="td_district">	
                         <? select_district("1","0","","form-control input-sm ","disabled",$condition,'ajax_combo3("assign_role_prac_save.php","#assign_letter","#td_college","",".body_overlay","Td_College")',"","","","","","1"); ?>
                         </div>
					
				</div>
				<div class="col-md-12">
					<div class="col-md-4 form-group" id="td_college">	
                         <? select_college("1","0","","form-control input-sm chosen",$disabled," where `CfDsId`='$sel_district'","",'ajax_combo3("assign_role_prac_save.php","#assign_letter","#td_center","",".body_overlay","Center")',"1"); ?>
                    </div>
					<div class="col-md-2 form-group" id="td_center">	
						<?
						select_center("1","","","form-control input-sm",$disabled," where CgId IN (select CgId from ". TABLE_ASSIGN_COLLEGE ." where FcId='$sel_faculty' and CoId='$m_sel_course'and BrId='$sel_branch' and EmId='$EmId' and Sub_id like '%|$sel_subject|%' and Centre_type='PR' and ExmId='$ExmId' and EntryStat='1' and CgId in (select CgId from PracticalTimeTable where SnNo='$sel_session' and ExmId='$ExmId' and FacId='$sel_faculty' and CoId='$sel_course' and EmId='$EmId' and SubId='$sel_subject' and EntryStat='1'))",'ajax_combo3("assign_role_prac_save.php","#assign_letter","#ShowTList","",".body_overlay","ShowTList")',"1");
							?>
					</div>

                    <div class="col-md-2 form-group">	
						<label>From Date</label>
						<div id="td_fromdate">
							<input type="date" name="frm_date" id="frm_date" value="<? echo $FromDate;?>" style="margin-top:3px;" class="form-control input-sm" >
						</div>
					</div>
					
					<div class="col-md-2 form-group">	
						<label>To Date</label>
						<input type="date" name="to_date" id="to_date" value="<? echo $ToDate;?>" style="margin-top:3px;" class="form-control input-sm" onchange='return ajax_combo3("assign_role_prac_save.php","#assign_letter","#ShowTList","",".body_overlay","CheckDate");' >
					</div>
					<div class="col-md-2 form-group" style="margin-top: 2%;">
						<input type="button" class="btn btn-primary btn-sm" name="btn_save" id="btn_save" onclick='ajax_combo3("assign_role_prac_save.php","#assign_letter","#SaveMessage","",".body_overlay","SaveTeacher")' value="Save" />
						<a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back"/></a>	
					</div>
				  <input type="hidden" name="hid_frm_dt" value="<?echo $FromDate;?>">
				  <input type="hidden" name="hid_to_dt" value="<?echo $ToDate;?>">
				</div>
			</div>
		</div>
	</div>
</div>

	<div id="ShowTList" class="table-responsive abc"></div>
	<div id="SaveMessage"></div>
</form>
<footer id="main">
<?include("../shared/footer.php");?>	
</footer>
<script type="text/javascript">$(".chosen").chosen();</script>
</body>
</html>