<?php 
ini_set("display_errors","0");
require_once("../shared/config.php");
require_once("../shared/funclib/func_chklogs.php");
require_once("../shared/funclib/func_fetch.php");
require_once("../shared/funclib/func_combobox.php");
require_once("../shared/table_config.php");
require_once("../shared/header_menu2.php");
require_once("../shared/combo.php");
$disabledP="";
if($sel_faculty=="")
	{
		$disabledP="disabled";
	}	
?>
<html>
<head>
<style>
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

</style>
<script>

function print_cocolg(){
	document.collegecolist.action="CollegeCoordinatorPdf.php";
	return true;
}
</script>
<script src="../ajax_js.js"></script>
</head>
<body onload="return disable();">
<form name="collegecolist" id="collegecolist" method="post" autocomplete="off">
<div class="container-fluid" style="margin-top:-05px">
	<div class="panel panel-default"><div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>College 	Coordinator List</strong></div>
		<div class="panel-body" style="background-color:#EEEEEE;">
			<div class="col-md-12">
			
			<div class="form-group col-md-2">
				<? select_faculty("","1","1","","form-control input-sm",'',''); ?>
			</div>
			<div class="col-md-1" style="margin-top:25px;">
				<button style="width:100%" type="submit" name="btn_print" id="btn_print" class="btn btn-primary btn-sm" formtarget="_blank" onclick="return print_cocolg();" <? echo $disabledP; ?>>Print</button>
			</div>
			</div>
		</div>
	</div>
	<? 
		$sql="select CgId from Colleges where CfFcId='$sel_faculty'";
		$sql_res=fexecute($sql);
		unset($CgId_arr);
		while ($data=farray_fetch($sql_res)) {
			extract($data);
			$CgId_arr[]=$CgId;
		}
		if ($sel_faculty!="") 
		{
			$sql_role="select * from CtUserInfo where CgId in ( '" . implode($CgId_arr, "', '") . "' ) and IsActive='1'";
		}
		$res_role=fexecute($sql_role);
	?>
	<div class="col-md-10 col-md-offset-1 abc table-responsive" style="margin-top:10px; padding:0px;">
	<table id="myTable" class="table table-hover">
		<thead>
			<tr>
				<th style="text-align:center;">Sr No.</th>
				<th>College Code</th>
				<th>College Name</th>
				<th>User Name</th>
				<th>Full Name</th>
				<th>Mobile No.</th>
				<th>Email ID</th>
			</tr>
		</thead>
		<tbody>
		<?
			$m_count=0;
			while($data_role=farray_fetch($res_role))
			{
				$m_count++;
				extract($data_role);
				$college_name=get_val("Select CgName from Colleges where CgId='$CgId' limit 1","CgName");
				$CgCode=get_val("Select CgCode from Colleges where CgId='$CgId' limit 1","CgCode");
		?>
				<tr>
					<td style="text-align:center;"><? echo ++$i;?></td>
					<td><? echo $CgCode;?></td>
					<td><? echo $college_name;?></td>
					<td><? echo $UsrName;?></td>
					<td><? echo $Fname." ".$Mname." ".$Lname;?></td>
					<td><? echo $MobNo;?></td>
					<td><? echo $EmailId;?></td>
				</tr>
		<?  } 
		 if($m_count==0){
		?>
			<tr style="font-size: 13px;">
				<td colspan="6" style="padding:2px;padding-top: 5px;text-align:center; color:red;">No Records Found...!</td>
			</tr>
		<? }	?>
		</tbody>
	</table>
	</div>
</div>
</form>
</body>
<?php require_once("../shared/footer.php"); ?>
</html>