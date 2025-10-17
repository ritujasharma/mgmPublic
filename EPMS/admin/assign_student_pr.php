<?php
$ShowHeader='1';
$ShowFooter='1';
require("../shared/shared_files.php");
?>
<!DOCTYPE html>
<html>
<head>

<style type="text/css">
	<style>
.mytable>tbody>tr>td, .mytable>tbody>tr>th, .mytable>thead>tr>td, .mytable>thead>tr>th {
    padding: 2px;
	font-size:12px!important;
}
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
				ajax_combo3("assign_student_pr_save.php","#assign_student","#ShowList","",".body_overlay","DeletId",Id);
			},
			cancel: function () {
			}
		}
	});
}
</script>
</head>
<body>
<form name="assign_student" id="assign_student" method="POST" autocomplete="off">
	<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
<div class="container-fluid">
	<div class="panel panel-default">
		<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Assign Centre To Students For Practical Exam</strong></div>
		<div class="panel-body" style="background-color:#EEEEEE;">
			
			<div class="row">
				<div class="col-md-12"> 
		
					<div class="col-md-3 form-group">
						<?
						select_session("1","","","","form-control input-sm",$disabled,'ajax_combo3("assign_student_pr_save.php","#assign_student","#td_exam","",".body_overlay","Td_Exam")','1'); 
						?>
					</div>
					
					<div class="col-md-3 form-group" id="td_exam">
						<?	select_exm_def("","","","form-control input-sm",$disabled,"where ExmStat='1' and SnNo='$sel_session'",$onclick,'','1','')?>
					</div>
					
					<div class="col-md-3 form-group" id="Td_faculty">
						<? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("assign_student_pr_save.php","#assign_student","#td_course","",".body_overlay","Td_Course")',"","FacId","FacId","1"); ?>
					</div>
					<div class="col-md-3 form-group" id="td_course">
						<?  $condition="where CfFcId='$FacId'";
						    select_course($condition,"1","","","form-control input-sm",$disabled,'ajax_combo3("assign_student_pr_save.php","#assign_student","#td_branch","",".body_overlay","Td_Branch");','','','','1','','','','','','','','1');
						    $condition="";
						?>
					</div>

				</div>
				
				<div class="col-md-12">
					<div class="col-md-3 form-group" id="td_branch">
						<? select_branch("1","","","form-control input-sm",$disabled,"",'ajax_combo3("assign_student_pr_save.php","#assign_student","#DivExam","",".body_overlay","Exam");','','1');?>
					</div>
					
					<div class="col-md-3 form-group" id="DivExam">
						<? select_exam("1","","","form-control input-sm",$disabled," and EmId in (select EmId from Exams where CfCoId='$sel_course' and CfBrId='$sel_branch' and EntryStat='1')",'ajax_combo3("assign_student_pr_save.php","#assign_student","#Td_Subject","",".body_overlay","Subject");',"","","","1");?>
					</div>
					
					<div class="col-md-3 form-group" id="Td_Subject">
						<? 
						select_practicalsubject("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("assign_student_pr_save.php","#assign_student","#Td_Center","",".body_overlay","Center");','');
						?>
					</div>
					
					<div class="col-md-3 form-group" id="Td_Center">
						<?
						if (PARAM_CONFIG_MODE=='MGM') 
						{
						 	$FacCond="CfFcId='$sel_faculty' and";
						} 
						select_center("1",$required,$size,"form-control input-sm",$disabled,"  where $FacCond CgId IN(SELECT CgId from ". TABLE_ASSIGN_COLLEGE ." where FcId='$sel_faculty' and CoId='$m_sel_course'and BrId='$sel_branch' and EmId='$EmId' and Sub_id like '%|$sel_subject|%' and Centre_type='PR' and ExmId='$ExmId' and EntryStat='1')",'ajax_combo3("assign_student_pr_save.php","#assign_student","#Td_College","",".body_overlay","CollegeList");','1');
						?>
					</div>

					<div class="col-md-3 form-group" id="Td_College">	
							<? 
							$ClbCentId=get_val("select ClbCentId from PracticalTimeTable where SnNo='$sel_session' and FacId='$FacId' and CoId='$sel_course' and BrId='$sel_branch' and EmId='$EmId' and CgId='$sel_center' and EntryStat='1' and ExmId='$ExmId' and SubId='$sel_subject' ","ClbCentId"); 
            				$ClubCenter=array_filter(explode("|", $ClbCentId));
            				array_unshift($ClubCenter,$sel_center);
							if (PARAM_CONFIG_MODE=='MGM') 
							{
								$ColMailCond=" where $FacCond  CgId IN(select CfCgId from ". TABLE_COCOLLEGES ." where CfCoId ='$m_sel_course' and SnNo='$m_sel_session')";
							}
							else
							{
								$ColMailCond="where CgId IN(select CfCgId from ". TABLE_COCOLLEGES ." where CfCoId ='$m_sel_course') and CgId in ( '" . implode($ClubCenter, "', '") . "' )";
							}
							select_college("1","","","form-control input-sm",$disabled,$ColMailCond,"",'ajax_combo3("assign_student_pr_save.php","#assign_student","#Td_CollegeList","",".body_overlay","ShowCollegeList");',"1"); ?>
						</div>
					   
					   	<div class="col-md-2 form-group">	
						<label>No. Of Student</label><span style="color:red">*</span>
						<?		
						//$stu_count=get_val("select count(*) as num from ". TABLE_ICRREGN ." as i join ". TABLE_EXAMFORMS ." as e on i.RgNo=e.EfRgId where i.CoCode='$course_code' and e.EfStrId='$sel_branch' and e.EfEmId='$EmId' and e.EfCgCode='$college_code'","num");
						$GetEmSrNo=get_val("select EmSrNo from Exams where EmId='$EmId' limit 1","EmSrNo");
						$GetSnSrNo=GetSnSrNo($sel_session);
						//$CtAdmForm=get_val("select count(RgNo) as RgNoCount from CtAdmsnForm where EmId='$EmId' and CgId='$sel_college' and PassFailStat='0' and SnSrNo<='$GetSnSrNo' and ExmEsId like '%|$sel_subject|%' ","RgNoCount");
						//$CtAdmForm=get_val("select count(RgNo) as RgNoCount from CtStuWrkFlwElgMaster where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and CgId='$sel_college' and Extra1 like '%|$sel_subject|%' and WrkFlwId='5' and ElgStat='1'","RgNoCount");
						$CtAdmForm=get_val("select count(c.RgNo) as RgNoCount from CtStuWrkFlwElgMaster as c inner join ExamForms as e on c.RgNo=e.EfRgId where c.SnNo='$m_sel_session' and c.ExmId='$ExmId' and c.WrkFlwId='5' and c.EmId='$EmId' and c.ElgStat='1' and c.Extra1 like '%|$sel_subject|%' and c.CgId ='$sel_college' and c.SnNo=e.SnNo and c.ExmId=e.ExmId and c.EmId=e.EfEmId and c.CgId=e.EfCgId order by e.EfRollNo ","RgNoCount");
						?>		
						<input type="text" name="no_of_stu" id="no_of_stu" readonly class="form-control input-sm" value="<? echo $CtAdmForm; ?>">
						</div>
					
					<div class="col-md-3">
						<div style="margin-top:22px;">
			  			<button class="btn btn-primary btn-sm" type="button" name="btn_save" onclick='return ajax_combo3("assign_student_pr_save.php","#assign_student","#Msg","",".body_overlay","SaveCollege")' title="Click Here To Assign Colleges For Practical...!" >SAVE</button>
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