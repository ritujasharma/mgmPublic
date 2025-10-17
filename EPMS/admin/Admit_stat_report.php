<?php
	require_once("../shared/config.php");
	require_once("../shared/funclib/func_chklogs.php");
	require_once("../shared/funclib/func_fetch.php");
	require_once("../shared/funclib/func_alert.php");
	require_once("../shared/funclib/func_combobox.php");
	require_once("../shared/header_menu2.php");
	require_once("../shared/table_config.php");
	extract($_POST);
	$sel_level=$_REQUEST['sel_level'];
    $sel_faculty=$_REQUEST['sel_faculty'];
    $sel_college=$_REQUEST['sel_college'];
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
	<form name="stat" id="stat" method="post" autocomplete="off"  action="">
		<div class="container-fluid">
			<div class="panel panel-default">
				<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Statistics of Admitted Student</strong></div>
					<div class="panel-body" style="background-color:#EEEEEE;">
						<div class="row">
							<div class="col-md-2"><?php select_session('1','1',$size,'form-control input-sm','0','','');?></div>
							 <div class="col-md-2"><?select_faculty('','1',"","",'form-control input-sm','0','','');?></div>
							<div class="col-md-2"><?select_level('','1',"","",'form-control input-sm','0','','');?></div>	
							<div class="col-md-2"><?select_college('1','',"","form-control input-sm",'','','','');
							//select_college($refresh,$required,$size,$m_bootstrap_css,$disabled,$condition,$label,$onclick,$compl)
							?></div>
							<!--<div class="col-md-2"><?//select_course('','1',"","",'form-control input-sm','0','','');?></div>-->
							
							<div class="col-md-2" style="padding-top: 25px;">
								<a href="stat_report_pdf.php?sel_level=<? echo $sel_level; ?>&sel_faculty=<?echo $sel_faculty;?>&sel_college=<? echo $sel_college;?>" target="_blank" class="btn btn-primary btn-sm" <? echo $disabled1; ?> >Genrate Report</a>
								<input type="submit" class="btn btn-danger btn-sm" value="Back">
								<input type="hidden" class="sel_level" value="<?echo $sel_level;?>">
							</div>
						</div>
					</div>
			</div>
		</div>
	</form>
</body>
</html>