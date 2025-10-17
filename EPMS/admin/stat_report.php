<?php
	require_once("../shared/config.php");
	require_once("../shared/funclib/func_chklogs.php");
	require_once("../shared/funclib/func_fetch.php");
	require_once("../shared/funclib/func_alert.php");
	require_once("../shared/funclib/func_combobox.php");
	require_once("../shared/header_menu2.php");
	require_once("../shared/table_config.php");
	
	$get_session=$_POST['sel_session'];
	$get_faculty=$_POST['sel_faculty'];
	$get_clevel=$_POST['sel_clevel'];
	$get_college=$_POST['sel_college'];
	$get_course=$_POST['sel_course'];
	$get_fcCode=get_val("select FcCode from Faculty where CfFacId='$get_faculty'","FcCode");
	echo $CfCoId=get_val("select CfCoId from cocolleges where CfCgId='$get_college' and SnSrNo='$get_session' and CCoCode='$get_course'","CfCoId");
	$get_branch=$_POST['sel_branch'];
?>
<html>
<head>
<style>
.mytable>tbody>tr>td, .mytable>tbody>tr>th, .mytable>thead>tr>td, .mytable>thead>tr>th {
    padding: 2px;
	font-size:12px!important;
}
.wrap table {
	width: 600px;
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
label { font-size:12px; }

</style>
<script>
	function chk()
	{
		document.stat.action="stat_report_pdf.php";
	}
</script>
</head>
<body onload="changeHashOnLoad();">
	<form name="stat" id="stat" method="post" autocomplete="off" >
		<div class="container-fluid">
			<div class="panel panel-default">
				<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Statistics of Admitted Student</strong></div>
					<div class="panel-body" style="background-color:#EEEEEE;">
						<div class="row">
							<div class="col-md-2">
								<label>Session</label>
								<?
								$session="select * from  Sessions";
								sel_property("sel_session",$session,"SnNo","SnYear",$get_session,'1','0',$size,"form-control input-sm"); ?>
							</div>
							<div class="col-md-2">
								<label>Faculty</label>
								<?
									$faculty="select * from Faculty";
									sel_property("sel_faculty",$faculty,"CfFacId","FcDesc",$get_faculty,'1','0',$size,"form-control input-sm");
								?>
							</div>
							<div class="col-md-2">
								<label>Course Level</label>
								<?
								$clevel="select * from CtCourseLevel where LevelId='$get_faculty'";
								sel_property("sel_clevel",$clevel,"LevelId","LevelName",$get_clevel,'1','0',$size,"form-control input-sm");?>
							</div>
							<div class="col-md-2">
								<label>College</label>
								<?
									$college="select * from Colleges where CfFcId='$get_faculty'";
								sel_property("sel_college",$college,"CgCode","CgName",$get_college,'1','0',$size,"form-control input-sm");?>
							</div>
							<div class="col-md-2">
								<label>Course </label>
								<?
									 $courses="select * from Courses where CoFcCode= '$get_fcCode' ";
								sel_property("sel_course",$courses,"CoCode","CoName",$get_course,'1','0',$size,"form-control input-sm");?>
							</div>
							<div class="col-md-2">
								<label>Branch </label>
								<?
									 $branch="select * from branch where course_code= '$get_course'";
								sel_property("sel_branch",$branch,"branch_name","branch_name",$get_branch,'1','0',$size,"form-control input-sm");?>
							</div>
							<div class="col-md-2">
								<input type="submit" class="btn btn-primary btn-sm" value="Genrate Report" onclick="chk()" target="_blank()">
								<input type="submit" class="btn btn-danger btn-sm" value="Back">
							</div>
						</div>
					</div>
			</div>
		</div>
	</form>
</body>
</html>