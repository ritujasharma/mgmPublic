<?php
ini_set("display_errors","0");
require_once("../shared/config.php");
require_once("../shared/funclib/func_chklogs.php");
$fact_login=$_SESSION['froleid'];
$scrut_login=$_SESSION['scroleid'];
$hod_login=$_SESSION['hroleid'];
require_once("../shared/funclib/func_fetch.php");
require_once("../shared/funclib/func_combobox.php");
require_once("../shared/table_config.php");
require_once("../shared/header_menu2.php");
require_once("../shared/combo.php");
require_once("form_post.php");
$m_fac=$_SESSION['fac_id'];
$m_fac=explode(',',$m_fac);
if($sel_faculty==""){$m_sel_course="";}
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
				<div class="col-md-8" style="margin-left:0px; padding-top:1px;"><b>List Of Colleges</b></div>
				<div class="form-group col-md-4" style="text-align:right; margin-bottom:0px;">
					<input style="height:22px;width:150px;" id="myInput" type="text" placeholder="Enter To Search...">
					<!--<a href='col_profile.php?mode=add' class="btn btn-info btn-xs">Add</a>-->
				</div>	
			</div>
			<div class="panel-body" style="background-color:#eeeeee; font-size:12px !important;">
				<div class="col-md-12" style="margin-top:10px">
					<div class="col-md-2">
						<? select_division("1","1","","","form-control input-sm",""); ?>
					</div>
					<div class="col-md-2">
						<? select_district("1","1","","","form-control input-sm",""); ?>
					</div>
					<div class="col-md-2">
						<? select_faculty("","1","","","form-control input-sm",$disabled); ?>
					</div>
					
					<div class="col-md-2">
						<? 
							select_course("","1","","","form-control input-sm","","","","","","");
						?>
					</div>
				</div>
			</div>
		</div>
		
		<?php if($sel_division!='' and $sel_district!=''){ ?>
		<div class="col-md-8 col-md-offset-2">
			<div class="wrap">
				<table class="table mytable table-hover table-bordered table-inverse" style="margin-bottom:0px;">
					<tr style="background-color: #d8d6d4; color: Black;font-family:arial;">
						<th width="05%" style="padding-left:05px;">No.</th>
						<th width="15%" style="padding-left:05px;">College Code</th>
						<th width="65%" style="padding-left:05px;">College Name</th>
						<th width="15%" style="text-align:center;">Action</th>
					</tr>
				</table>
				<div class="inner_table">
					<table id="myTable" class="table mytable table-hover table-bordered table-inverse">
					<? 
						if($m_sel_course!="")
						{
							$Condition="and CgId IN ( select distinct(CfCgId) from cocolleges where CfCoId='$m_sel_course' )";
							
						}
						$query = "select * from ". TABLE_COLLEGE ." where CfDsId='$sel_district'  $Condition";
						$result =fexecute($query);
						$m_count=0;
						while ($data = farray_fetch($result))
						{
							$m_count++;
							$CgId=$data['CgId'];
							$col_code=$data['CgCode'];
							$CgName=$data['CgName'];
							$CgIntake=$data['CfCgIntake']; ?>
							<tr>
							<td width="05%" style="padding-left:05px;"><? echo $m_count;?></td>
							<td width="15%" style="padding-left:05px;"><? echo $col_code;?></td>
							<td width="65%" style="padding-left:05px;"><? echo $CgName; ?></td>
							<td width="15%" style="text-align:center;">
								<a href='CollegeMaster.php?mode=edit&CgId=<?echo $CgId;?>'><i class="fa fa-pencil-square" aria-hidden="true" style="color:black;font-size:18px;"></i></a>
								<? echo " <b>|</b> ";?>
								<a href="col_profile_save.php?mode=delete&CgId=<?echo $CgId;?>"><i class="fa fa-trash-o" aria-hidden="true" style="color:black;font-size:18px;"></i></a>
							</td>
							</tr>
						<? } 
						flush();
						ob_flush();
						?>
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