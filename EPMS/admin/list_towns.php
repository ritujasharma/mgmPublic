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
    height: 440px;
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
<form name="town_list" method="post" autocomplete="off">
    <div class="container-fluid">
         <div class="panel panel-default">
			<div class="panel-heading col-md-12" style="padding: 5px 0px 5px 0px;">
				<div class="col-md-8" style="margin-left:0px; padding-top:1px;"><b>List of Towns</b></div>
				<div class="form-group col-md-4" style="text-align:right; margin-bottom:0px;">
					<input style="height:22px;width:150px;" id="myInput" type="text" placeholder="Enter To Search...">
					<a href='create_town.php?mode=add' class="btn btn-info btn-xs">Add</a>
				</div>
			</div>
			<div class="panel-body">
				<div class="col-md-8 col-md-offset-2" style="margin-top:20px;">
					<div class="wrap">
						<table class="table mytable table-hover table-bordered table-inverse" style="margin-bottom:0px;">
							<tr style="background-color: #d8d6d4; color: Black;font-family:arial;">
								<th width="05%" style="padding-left:05px;">No.</th>
								<th width="18%" style="padding-left:05px;">District Name</th>
								<th width="12%" style="padding-left:05px;">Town Code</th>
								<th width="50%" style="padding-left:05px;">Town Name</th>
								<th width="15%" style="text-align:center;">Action</th>
							</tr>
						</table>
						<div class="inner_table">
							<table id="myTable" class="table mytable table-hover table-bordered table-inverse">
							<? 
								$query = "select * from ". TABLE_TOWNS ." where CfTnDsId!=''";
								$result =fexecute($query);
								$m_cnt=0;
								while ($data = farray_fetch($result))
								{
									$m_tnid=$data['CfTnId'];
									$m_tncode=$data['TnCode'];
									$m_tnname=$data['TnName'];
									$TnDscode=$data['TnDscode'];
									$CfTnDsId=$data['CfTnDsId'];
									$disname=get_val("select DsName from " . TABLE_DISTRICTS . " where CfDsId='$CfTnDsId'","DsName");
							?>
									<tr>
										<td width="05%" style="padding-left:05px;"><? echo ++$m_cnt;?></td>
										<td width="18%" style="padding-left:05px;"><? echo $disname;?></td>
										<td width="12%" style="padding-left:05px;"><? echo $m_tncode;?></td>
										<td width="50%" style="padding-left:05px;"><? echo $m_tnname;?></td>
										<td width="15%" style="text-align:center;">
											<a href='create_town.php?mode=edit&CfTnId=<?echo $m_tnid;?>'><i class="fa fa-pencil-square" aria-hidden="true" style="color:black;font-size:18px;"></i></a>
											<? echo " <b>|</b> ";?>
											<a href="town_save.php?mode=delete&CfTnId=<?echo $m_tnid;?>" onclick="return confirm('Are you sure?')"><i class="fa fa-trash-o" aria-hidden="true" style="color:black;font-size:18px;"></i></a>
										</td>
									</tr>
							<? } ?>
							</table>
						</div>
					</div>
				</div>
			</div>
		</div>
    </div>
</form>
<?php include ("../shared/footer.php");?>     
</body>
</html>