<?php
$CgCode=$_SESSION['CgCode'];
$fact_login=$_SESSION['froleid'];
$scrut_login=$_SESSION['scroleid'];
$hod_login=$_SESSION['hroleid'];
$sel_rmkby = $_REQUEST['sel_rmkby'];
$sel_session = $_REQUEST['sel_session'];
$sel_faculty = $_REQUEST['sel_faculty'];
$sel_college = $_REQUEST['sel_college'];
$sel_course = $_REQUEST['sel_course'];
$sel_branch = $_REQUEST['sel_branch'];
$EmId = $_REQUEST['EmId'];
$CgId=$sel_college;
$SqlCourse="select CfCoId from cocolleges where CfCgId='$CgId' and SnNo='$sel_session'";
$ResCourse=fexecute($SqlCourse);
while($DataCourse=farray_fetch($ResCourse))
{
	$CfCoIdArr[]=$DataCourse['CfCoId'];
}
?>
<head>
	<script type="text/javascript">
		function save(link){
			document.app_list.action=link;
			return true;
		}

	</script>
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
<link rel="stylesheet" href="../css/font-awesome.min.css">
<script src="../js/choosen.js"></script>
<link rel="stylesheet" href="../jquery_confirm/dist/jquery-confirm.min.css">
<script src="../jquery_confirm/dist/jquery-confirm.min.js"></script>
<script type="text/javascript">
	$(".chosen").chosen();

	function del_conf_stud(FormNo)
	{
	    $.confirm({
	        icon: 'fa fa-trash',
	        title: 'Delete',
	        content: 'Are You Sure?',
	        type: 'red',
	        typeAnimated: true,
	        buttons: {
	            yes: function () {
	                ajax_combo3("stu_enrollement_ajax.php","#app_list","#td_list","",".body_overlay","del",FormNo);
	            },
	            cancel: function () {
	                
	            }
	        }
	    }); 
	}
</script>
</head>
<body>
<form method="post" name="app_list" id="app_list" autocomplete="off">
<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
<div class="container-fluid">
<div class="panel panel-default">
<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Student Enrollment</strong></div>
<div class="panel-body" style="background-color:#eeeeee;">
<div class="row">
	<div class="col-md-2">
		<?php select_session('1','1',$size,'form-control input-sm','0','','ajax_combo3("stu_enrollement_ajax.php","#app_list","#td_faculty","",".body_overlay","faculty");'); ?>	
	</div>
	<div class="col-md-2 form-group" id="td_faculty">
		<? select_faculty("","1","","","form-control input-sm",$disabled); ?>
	</div>
	<div class="col-md-4 form-group" id="td_college">
		<? select_college("1","","","form-control input-sm chosen",$disabled," where CfFcId='$sel_faculty'","");?>
	</div>
	<div class="col-md-2" id="td_course">
		<?php select_course(" and CfCoId IN ( '" . implode($CfCoIdArr, "', '") . "' )","1","1","","form-control input-sm","");?>	
	</div>
	<div class="col-md-2" id="td_branch">
		<?select_branch("1","0","","form-control input-sm",$disabled,'','');?>
	</div>
</div>
<div class="row">
	<div class="col-md-2" id="td_exam">
		<? select_exam("1","","","form-control input-sm",$disabled,'  and EmSrNo="1"'); ?>
			
		</div>
	<div class="col-md-10" style="margin-top: 24px;" id="td_btn">
		<?
		if ($sel_session !='' && $sel_faculty!='' && $sel_college!='' && $sel_course!='' && $sel_branch!='' && $EmId!='') 
		{
			$href="stud_reg_form.php?mode=add";
			$btn_name="Enroll New Student";
			$class="btn btn-primary btn-sm";
		?>
		<input type="submit" name="BtnSave"  value="<? echo $btn_name;?>" class="<? echo $class;?>" onclick="return save('<? echo $href;?>');" <? echo $disabled;?>> <span><? echo $note;?></span>
		<?
		}	
		?>
	</div>

</div>
<div id="td_list" class="container-fluid">
	<? include 'stu_enrollement_list.php'; ?>
</div>
</div>
</div>
</div>
</form>






