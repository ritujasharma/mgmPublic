<?php
ini_set("display_errors","0");
require_once("../shared/config.php");
require_once("../shared/funclib/func_chklogs.php");
require_once("../shared/funclib/func_fetch.php");
require_once("../shared/funclib/func_combobox.php");
require_once("../shared/table_config.php");
require_once("../shared/header_menu2.php");
require_once("../shared/combo.php");
require_once("form_post.php");
$m_mode=$_REQUEST['mode'];
if($m_mode=='del')
{   
	$sql_del="DELETE FROM `Sessions` WHERE SnNo='$SnNo'";	
	$res_del=fexecute($sql_del);
	if($res_del){
		$DelCoColleges="DELETE FROM `cocolleges` WHERE SnNo='$SnNo'";
		$ResDel=fexecute($DelCoColleges);
		
		alert_sucess("list_session.php","Record Deleted Successfully...!"); 
	}
	else{
		alert_fail("list_session.php","Please Try Again...!");
	}
}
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
    height: 450px;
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
<link href="../css/pagination.css" rel="stylesheet" type="text/css" />
</head>
<body>
    <div class="container-fluid">
        <form name="list_session" method="post" autocomplete="off">
            <div class="panel panel-default">
				<div class="panel-heading col-md-12" style="padding: 5px 0px 5px 0px;">
					<div class="col-md-8" style="margin-left:0px; padding-top:1px;"><b>List of Academic Session</b></div>
					<div class="form-group col-md-4" style="text-align:right; margin-bottom:0px;">
						<input style="height:22px;width:150px;" id="myInput" type="text" placeholder="Enter To Search...">
						<a href='SessionMaster.php?mode=add'><button type="button" class="btn btn-info btn-xs">Add</button></a> 
						<!-- <a href='session_form.php?mode=add'><button type="button" class="btn btn-info btn-xs">Add</button></a> -->
					</div>	
				</div>
				<div class="panel-body" style="background-color:#eeeeee; font-size:12px !important;">
					<div style="margin-top:30px;">
						<div class="wrap">
							<table class="table mytable table-hover table-bordered table-inverse" style="margin-bottom:0px;">
								<tr style="background-color: #d8d6d4; color: Black;font-family:arial;">
									<th width="03%" style="padding-left:05px;">No.</th>
									<th width="23%" style="padding-left:05px;">Session Year</th>
									<th width="10%" style="padding-left:05px;">Session Name</th>
									<th width="30%" style="padding-left:05px;">Session Status</th>
									<th width="10%" style="text-align:center;">Action</th>
								</tr>
							</table>
							<div class="inner_table">
								<table id="myTable" class="table mytable table-hover table-bordered table-inverse">
								<? 
									$query = "select * from Sessions";
									$result =fexecute($query);
									$m_cnt=0;
									while ($data = farray_fetch($result))
									{
										$SnNo=$data['SnNo'];
										$SnYear=$data['SnYear'];
										$SnCode=$data['SnCode'];
										$SnName=$SnName=$data['SnName'];
										$SnStatus=$data['SnStatus'];
										if( $SnStatus=='O'){  $SnStatus="OPEN"; }else{  $SnStatus="CLOSE";}
								?>
										<tr>
											<td width="03%" style="padding-left:05px;"><? echo ++$m_cnt;?></td>
											<td width="23%" style="padding-left:05px;"><? echo $SnYear;?></td>
											<td width="10%" style="padding-left:05px;"><? echo $SnName;?></td>
											<td width="30%" style="padding-left:05px;"><? echo $SnStatus;?></td>
											<td width="10%" style="text-align:center;">
												<a href='session_form.php?mode=edit&SnNo=<?echo $SnNo;?>'><i class="fa fa-pencil-square" aria-hidden="true" style="color:black;font-size:18px;"></i></a>
												<? echo " <b>|</b> ";?>
												<a href='list_session.php?mode=del&SnNo=<?echo $SnNo;?>' onclick="return confirm('Are you sure?')"><i class="fa fa-trash" aria-hidden="true" style="color:black;font-size:18px;"></i></a>
											</td>
										</tr>
								<? } ?>
								</table>
							</div>
						</div>
					</div>
				</div>
            </div> 
			<input type="hidden" name="mode" value="<? echo $m_mode;?>">       
		</form>
	</div>
	<?php require_once ("../shared/footer.php");?>
</body>
</html>