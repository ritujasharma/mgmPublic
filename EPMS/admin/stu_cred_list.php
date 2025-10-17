<?php 
ini_set("display_errors","0");
require_once("../shared/config.php");
require_once("../shared/funclib/func_chklogs.php");
require_once("../shared/funclib/func_fetch.php");
require_once("../shared/funclib/func_combobox.php");
require_once("../shared/table_config.php");
require_once("../shared/header_menu2.php");
require_once("../shared/combo.php");
?>
<html>
<head>
<style>
.table>thead>tr>th{vertical-align: middle!important;}
.mytable tbody{
	display:block;
	width: 100%;
	overflow: overlay;
	height: 100px;
	border: 1px solid #ccc;
}
.mytable thead tr ,.mytable tbody tr{
    display: inline-table;
    width: 100%;
}
.mytable>thead>tr>th,.mytable>tbody>tr>td{
    padding: 3px;
	font-size:12px!important;
    border: 1px solid #ddd;
}
.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: absolute;left: 0;top: 0;width: 100%;height: 100%;display: none;}
.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
<script src="../ajax_js.js"></script>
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
<body>
<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
<form name="stu_cred_list" id="stu_cred_list" method="post" autocomplete="off">
<div class="container-fluid" style="margin:0px 5px 0px 5px;">
    <div class="row">
        <div class="col-md-3">
            <input id="myInput" class="form-control input-sm" type="text" placeholder="Enter To Search...">
        </div>
    </div>
	<div style="padding-top:10px;">
		<div class="row">
			<div class="col-md-12">
				<div class="table-responsive">
				<table class="table mytable">
					<thead>
						<tr style="background-color: #d8d6d4; color: Black;font-family:arial;">
							<th class="col-md-1">Sr. No.</th>
							<th class="col-md-3">Course</th>
							<th class="col-md-3">College</th>
							<th class="col-md-2">Student Name</th>
							<th class="col-md-2">Username</th>
							<th class="col-md-1">Password</th>
						</tr>
					</thead>
					<tbody>
						<?
						$sql_icrregnforms="select * from icrregnforms";
						$res_icrregnforms=fexecute($sql_icrregnforms);
						$m_count=0;
						while($data_icrregnforms=farray_fetch($res_icrregnforms))
						{
							$FormNo=$data_icrregnforms['FormNo'];
							$RgNo=$data_icrregnforms['RgNo'];
							$CgId=$data_icrregnforms['CgId'];
							$CgCode=$data_icrregnforms['CgCode'];
							$CgName=get_val("select CgName from Colleges where CgId='$CgId' limit 1","CgName");
							$CoCode=$data_icrregnforms['CoCode'];
							$CoName=get_val("select CoName from Courses where CoCode='$CoCode' limit 1","CoName");
							$Name=$data_icrregnforms['Name'];
							$Father=$data_icrregnforms['Father'];
							$CfLastName=$data_icrregnforms['CfLastName'];
							$EMail=$data_icrregnforms['EMail'];
							$password=$data_icrregnforms['password'];
							$dec_pass=base64_decode($password);
						?>
								<tr>
									<td class="col-md-1"><?php echo ++$m_count; ?></td>
									<td class="col-md-3"><?php echo $CoCode." - ".$CoName; ?></td>
									<td class="col-md-3"><?php echo $CgCode." - ".$CgName; ?></td>
									<td class="col-md-2"><?php echo $CfLastName." ".$Name." ".$Father; ?></td>
									<td class="col-md-2"><?php echo $EMail; ?></td>
									<td class="col-md-1"><?php echo $dec_pass; ?></td>
								</tr>	
						<?
							}
						?>
					</tbody>
				</table>
				</div>
			</div>
		</div>
	</div>
</div>
</form>
</body>
<?php require_once("../shared/footer.php"); ?>
</html>