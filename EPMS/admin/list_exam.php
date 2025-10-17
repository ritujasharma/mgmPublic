<?php
ini_set("display_errors","0");
require_once("../shared/config.php");
require_once("../shared/funclib/func_chklogs.php");
$fact_login=$_SESSION['froleid'];
$scrut_login=$_SESSION['scroleid'];
$hod_login=$_SESSION['hroleid'];
if($fact_login){
	check_faculty_logged();
}
elseif($scrut_login){
	check_scrutny_logged();
}
elseif($hod_login){
	check_hod_logged();
}
else{
	header("Location: ../index.php");
}
require_once("../shared/funclib/func_fetch.php");
require_once("../shared/funclib/func_combobox.php");
require_once("../shared/table_config.php");
require_once("../shared/header_menu2.php");
require_once("../shared/combo.php");
require_once("form_post.php");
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
	width: 1270px;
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
</style>
<script>
$(document).ready(function(){
  $("#myInput").on("keyup", function() {
    var value = $(this).val().toLowerCase();
    $("#myTable tr").filter(function() {
      $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
    });
  });
});
</script>
</head>
<body oncontextmenu="return false">
<form name="exam_list" method="post" autocomplete="off">
	<div class="container-fluid">
		<div class="panel panel-default">
			<div class="panel-heading col-md-12" style="padding: 5px 0px 5px 0px;">
				<div class="col-md-8" style="margin-left:0px; padding-top:1px;"><b>List Of Exam</b></div>
				<div class="form-group col-md-4" style="text-align:right; margin-bottom:0px;">
					<input style="height:22px;width:150px;" id="myInput" type="text" placeholder="Enter To Search...">
					<a href='create_exam.php?mode=add' class="btn btn-info btn-xs">Add</a>
				</div>	
			</div>
			<div class="panel-body" style="background-color:#eeeeee; font-size:12px !important;">
				<div class="col-md-12" style="margin-top:10px">
					<div class="col-md-2">
						<? select_faculty("","1","","","form-control input-sm",""); ?>
					</div>
					<div class="col-md-2">
						<? select_course("","1","","","form-control input-sm",""); ?>
					</div>
					<div class="col-md-2">
						<? select_branch("1","","","form-control input-sm",""); ?>
					</div>
				</div>
			</div>
		</div>
		<? if($sel_faculty!='' and $m_sel_course!='' and $sel_branch!=''){ ?>
		<div class="col-md-12">
			<div class="wrap">
				<table class="table mytable table-hover table-bordered table-inverse" style="margin-bottom:0px;">
					<tr style="background-color: #d8d6d4; color: Black;font-family:arial;">
						<th width="03%" style="padding-left:05px;">No.</th>
						<th width="23%" style="padding-left:05px;">Course Name</th>
						<th width="10%" style="padding-left:05px;">Branch Name</th>
						<th width="30%" style="padding-left:05px;">Exam Name</th>
						<th width="10%" style="text-align:center;">Total Subjects</th>
						<th width="08%" style="text-align:center;">Total Marks</th>
						<th width="07%" style="text-align:center;">Passing %</th>
						<th width="10%" style="text-align:center;">Action</th>
					</tr>
				</table>
				<div class="inner_table">
					<table id="myTable" class="table mytable table-hover table-bordered table-inverse">
					<? 
						$query = "SELECT * FROM Exams where CfCoId='$m_sel_course' and CfBrId='$sel_branch'";
						$result =fexecute($query);
						$m_cnt=0;
						while ($data = farray_fetch($result))
						{
							$EmCoCode=$data['EmCoCode'];
							$EmCode=$data['EmCode'];
							$EmName=$data['EmName'];
							$EmId=$data['EmId'];
							$EmTotSub=$data['EmTotSub'];
							$EmMaxTot=$data['EmMaxTot'];
							$is_branch=$data['EmStreams'];
							$CfCoId=$data['CfCoId'];
							$EmPassPC=$data['EmPassPC'];			
							$CfBrId=$data['CfBrId'];			
							$coursename=get_val("select CoName from " . TABLE_COURSES . " where CfCoId='$CfCoId'","CoName");
							$branchname=get_val("select branch_name from branch where CfBrId='$CfBrId' limit 1","branch_name");
					?>
							<tr>
								<td width="03%" style="padding-left:05px;"><? echo ++$m_cnt;?></td>
								<td width="23%" style="padding-left:05px;"><? echo $coursename;?></td>
								<td width="10%" style="padding-left:05px;"><? echo $branchname;?></td>
								<td width="30%" style="padding-left:05px;"><? echo $EmName;?></td>
								<td width="10%" style="text-align:center;"><? echo $EmTotSub;?></td>
								<td width="08%" style="text-align:center;"><?echo $EmMaxTot;?></td>
								<td width="07%" style="text-align:center;"><?echo $EmPassPC;?></td>
								<td width="10%" style="text-align:center;">
									<a href='create_exam.php?mode=edit&EmId=<?echo $EmId;?>'><i class="fa fa-pencil-square" aria-hidden="true" style="color:black;font-size:18px;"></i></a>
									<? echo " <b>|</b> ";?>
									<a href="exam_save.php?mode=delete&&EmId=<?echo $EmId;?>" onclick="return confirm('Are you sure?')"><i class="fa fa-trash-o" aria-hidden="true" style="color:black;font-size:18px;"></i></a>
								</td>
							</tr>
					<? } ?>
					</table>
				</div>
			</div>
			<input type="hidden" name="mode" value="<? echo $m_mode;?>">
		</div>
		<? } ?>
    </div>
</form>
<?php include ("../shared/footer.php");?>
</body>
</html>