<?php
ini_set("display_errors","0");
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$hod_login=$_SESSION['hroleid'];
$disabledP="";
if($sel_faculty=="" or $sel_affi_stat=="" or $sel_session=="" or $m_sel_course=="" or $sel_level=="")
{
	$disabledP="disabled";
}
?>
<html>
<head>
<link rel="stylesheet" href="../css/styles.css">
<script src="../js/choosen.js"></script>
<style>
	table thead tr {
		background-color:#d8d6d4;
	}
	table  th {
		font-size:12px;
		padding:3px !important;
		padding-left:05px !important;
	}
	table tbody td {
		font-size:12px;
		padding:2px !important;
		padding-left:05px !important;
	}
	.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: absolute;left: 0;top: 0;width: 100%;height: 100%;display: none;}
	.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
<script>

function print_cocolg()
{
	document.CollegeList.action="CollegeListPdf.php";
	return true;
}
</script>
</head>
<body onload="changeHashOnLoad();">
	<form id="CollegeList" name="CollegeList" method="POST" autocomplete="off">
		<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
		<div class="container-fluid" style="margin-top:-05px">
			<div class="panel panel-default"><div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>College List</strong></div>
				<div class="panel-body" style="background-color:#EEEEEE;">
					<div class="col-md-12" style="height:60px; font-size:12px!important;">
						<div class="col-md-2 form-group" id="td_session">
							<? select_session("1","","","","form-control input-sm",$disabled); ?>
						</div>
						<div class="col-md-2 form-group" id="td_faculty">
						<? select_faculty("","1","","","form-control input-sm",$disabled); ?>
						</div>
						<div class="col-md-2">
							<? select_level($condition,"1","1",$size,'form-control input-sm','0',"Course Level",$name,$value,$onclick,$compl); ?>
						</div>
						<div class="col-md-2 form-group">
						<? select_course("","1","0","","form-control input-sm",$disabled,"","","","","","","","","1","","","1");?>
						</div>
						<div class="col-md-2 form-group">
						<? select_affi_status("1",$required,$size,$m_bootstrap_css,$disabled,$condition,$onchange);?>
						</div>

						<div class="col-md-1" style="margin-top:25px;">
							<button style="width:100%" type="submit" name="btn_print" id="btn_print" class="btn btn-primary btn-sm" formtarget="_blank" onclick="return print_cocolg();" <? echo $disabledP; ?>>Print</button>
						</div>
					</div>
				</div>
			</div>
	<div class="col-md-8 col-md-offset-2">
	<h4>College List </h4>
		<div class="row">
			<div class="">
				<table class="table mytable table-hover table-bordered table-inverse" style="margin-bottom:0px;width: 100%;">
					<tr style="background-color: #d8d6d4; color: Black;font-family:arial;">
						<th width="5%" style="text-align:center;">Sr No</th>
						<th width="20%" style="padding-left:10px;">College Code</th>
						<th width="40%" style="padding-left:10px;">College Name</th>
						<th width="20%" style="padding-left:10px;">Intake Capacity</th>
						<th width="15%" style="padding-left:10px;">Affilliation Status</th>
						
					</tr>
				</table>
				<div class="">
					<table class="table mytable table-hover table-bordered table-inverse" style="width: 100%;">
					<? 
						$query="SELECT CfCgId FROM `cocolleges` where CfCoId='$m_sel_course' and SnNo='$sel_session' and CfLevelId='$sel_level'";
				   		$result = fexecute($query);
				   		while ($coll_arr=farray_fetch($result)) {
				   			
				   			$CfCgId[]=$coll_arr['CfCgId'];
				   		}
						$Sql="select CgId,CgCode,CgName,CfCgAffStat from Colleges where CfFcId='$sel_faculty' and CfCgAffStat='$sel_affi_stat' and CgId in ( '" . implode($CfCgId, "', '") . "' ) and CfCgAffTo='1'";
						$sql_res=fexecute($Sql);
						$no=1;
						while ($data=farray_fetch($sql_res)) 
						{
							extract($data);
							if($CfCgAffStat=='CA') { $CfCgAffStat="Currently Affiliated";}
							if($CfCgAffStat=='PA') { $CfCgAffStat="Previously Affiliated";}
							if($CfCgAffStat=='NA') { $CfCgAffStat="De-Affiliated";}
							if($CfCgAffStat=='DU') {$CfCgAffStat="Deemed University";}
							$intake=get_val("select Intake from cocolleges where CfCgId='$CgId' and CfCoId='$m_sel_course' and SnNo='$sel_session' and CfLevelId='$sel_level' limit 1","Intake");
					?>

					<tr>
						<td width="5%" style="text-align:center;">
							<? echo $no++;?>
						</td>
						<td width="20%" style="padding-left:10px;"><? echo $CgCode;?></td>
						<td width="40%" style="padding-left:10px;"><? echo $CgName;?></td>
						<td width="20%" style="padding-left:10px;"><? echo $intake;?></td>
						<td width="15%" style="padding-left:10px;"><? echo $CfCgAffStat;?></td>
						
					</tr>
					<? } ?>	
					</table>
				</div>
			</div>
		</div>
	</div>
</div>
	</form>
	<script type="text/javascript">
		$(".chosen").chosen();
	</script>
</body>
</html>