<?php
$ShowHeader='1';
$ShowFooter='1';
require("../shared/shared_files.php");
?>
<!DOCTYPE html>
<html>
<head>
<script src="../js/jquery.min.js"></script>
<script src="../js/ajax_js.js"></script>
<link rel="stylesheet" href="../css/styles.css">
<script src="../js/choosen.js"></script>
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

table tr td {
    border: 1px solid #eee;
	font-size:12px!important;
}
table.head tr td {
    background: #eee;
}
.inner_table {
    height: 340px;
    overflow-y: auto;
}
	.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
	.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
<script>
function selection()
{ 
	var html_elements = ['sel_session','ExmId','sel_sup_fact','sel_faculty','sel_course','sel_branch','EmId','sel_pracsubject'];
	var html_captions = ['Session','Name of Examination','Super Faculty','Faculty','Course','Branch','Semester','Subject'];
	for (var i = 0, len = html_elements.length; i < len; i++)
	{
		var html=html_elements[i];
		var spj=html_captions[i];
		var avg=document.getElementsByName(html)[0].value;
		if(avg=='')
		{
			alert("Please Select " + spj + "...!");
			document.getElementById(html).focus();
			return false;
		}	
	}

	/* var sel_clg = document.assign_center.elements['assign[]'];
	var arr_clg=new Array();
	for(var i=0; i<sel_clg.length; i++)
	{
		var html=sel_clg[i].checked;
		if(html==true)
		{
			var avg=sel_clg[i].value;
			arr_clg.push(avg);
		}
	}
	
	var old_clg = document.assign_center.elements['old_cg_id[]'];
	alert(old_clg.length);
	
	if(arr_clg.length==0 && old_clg.length==0)
	{
		alert("Please Select Atleast One College");
		return false;
	} */
	
    document.assign_center.action="assign_college_practical_save.php";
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
<form name="assign_center" id="assign_center" method="POST" autocomplete="off">
	<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
<div class="container-fluid">
	<div class="panel panel-default">
		<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Defining Center For Practical Exam</strong></div>
		<div class="panel-body" style="background-color:#EEEEEE;">
			
			<div class="row">
				<div class="col-md-12"> 
		
					<div class="col-md-3 form-group">
						<?
						select_session("1","","","","form-control input-sm",$disabled,'ajax_combo3("assign_college_practical_save.php","#assign_center","#td_exam","",".body_overlay","Td_Exam")','1'); 
						?>
					</div>
					
					<div class="col-md-3 form-group" id="td_exam">
						<?	select_exm_def("","","","form-control input-sm",$disabled,"where ExmStat='1' and SnNo='$sel_session'",$onclick,'','1','')?>
					</div>
					
					<div class="col-md-3 form-group">
						<? select_Sfaculty("1","0","","form-control input-sm",$disabled,"",'ajax_combo3("assign_college_practical_save.php","#assign_center","#Td_faculty","",".body_overlay","Td_Fac")','1'); ?>
					</div>
					
					<div class="col-md-3 form-group" id="Td_faculty">
						<? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("assign_college_practical_save.php","#assign_center","#td_course","",".body_overlay","Td_Course")',"","FacId","FacId","1"); ?>
					</div>
				</div>
				
				<div class="col-md-12"> 	
					<div class="col-md-3 form-group" id="td_course">
						
						<?  $condition="where CfFcId='$FacId'";
						    select_course($condition,"1","","","form-control input-sm",$disabled,'ajax_combo3("assign_college_practical_save.php","#assign_center","#td_branch","",".body_overlay","Td_Branch");','','','','1','','','','','','','','1');
						    $condition="";
						?>
					</div>
					
					<div class="col-md-3 form-group" id="td_branch">
						<? select_branch("1","","","form-control input-sm",$disabled,"",'ajax_combo3("assign_college_practical_save.php","#assign_center","#DivExam","",".body_overlay","Exam");','','1');?>
					</div>
					
					<div class="col-md-3 form-group" id="DivExam">
						<label style="padding-left:0;" class="control-label" for="textinput">Exam</label><span style="color:red"> *</span>
						<? select_exam("1","","","form-control input-sm",$disabled," and EmId in (select EmId from Exams where CfCoId='$sel_course' and CfBrId='$sel_branch' and EntryStat='1')",'ajax_combo3("assign_college_practical_save.php","#assign_center","#Td_Subject","",".body_overlay","Subject");',$label,"","1");?>
					</div>
					
					<div class="col-md-3 form-group" id="Td_Subject">
						<? //select_subject("1","","","form-control input-sm",$disabled,"","",""); 
						select_practicalsubject("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("assign_college_practical_save.php","#assign_center","#ShowList","",".body_overlay","ShowCollegeList");','1');
						?>
					</div>
					
					<div class="col-md-3">
						<div style="margin-top:22px;">
			  			<button class="btn btn-primary btn-sm" type="button" name="btn_save" onclick='return ajax_combo3("assign_college_practical_save.php","#assign_center","#Msg","",".body_overlay","SaveCollege")' title="Click Here To Assign Colleges For Practical...!" >SAVE</button>
			  			<a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="BACK" /></a>
					</div>
						</div>
					
			</div>
		</div>	
	</div>
</div>
</div>
<div id="Msg">
	
</div>
<div id="ShowList">
	
</div>
</form>
<footer id="main">
<?include("../shared/footer.php");?>	
</footer>
</body>
</html>