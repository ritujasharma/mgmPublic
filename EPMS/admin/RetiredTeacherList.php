<?php
ini_set("display_errors","0");
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$fact_login=$_SESSION['froleid'];
$scrut_login=$_SESSION['scroleid'];
$hod_login=$_SESSION['hroleid'];
$m_fac=$_SESSION['fac_id'];
$m_fac=explode(',',$m_fac);
?>
<!DOCTYPE html>
<html>
<head>
<style type="text/css">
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
	.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
	.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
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
<link rel="stylesheet" href="../css/styles.css">
<script src="../js/choosen.js"></script>
</head>
<body onload="changeHashOnLoad();">
<form name="RetireTeacher_list" id="RetireTeacher_list" method="post" autocomplete="off">
	<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
	<div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
                <div class="row">
                    <div class="form-group col-md-9" style="margin-bottom:0px;">
                        <strong>Retired Teachers List</strong>
                    </div>
					<div class="form-group col-md-3" style="margin-bottom:0px;text-align:right;">
						<input style="height:22px;width:150px;" id="myInput" type="text" placeholder="Enter To Search...">
						<!-- <a href="list_teacher.php" class="btn btn-danger btn-xs">Back</a> -->
					</div>
                </div>
            </div><? if (!$_SESSION['CgId']) {?>
            <div class="col-md-12 form-group" style="padding-top: 10px;">
	            <div class="col-md-2 form-group" id="td_faculty">
					<? 
					select_faculty("","1","0","","form-control input-sm",$disabled,'ajax_combo3("RetiredTeacherListSave.php","#RetireTeacher_list","#Sel_College","",".body_overlay","Sel_College")');
					 ?>
				</div>
				<div class="col-md-4 form-group" id="Sel_College">
				<? 
				  select_college("1","","","form-control input-sm chosen",$disabled," where CfFcId='$sel_faculty'","",'ajax_combo3("RetiredTeacherListSave.php","#RetireTeacher_list","#Show_list","",".body_overlay","Show_list")'); ?>
				</div>
			</div><? } ?>
            <div id="Show_list">
            	<? require_once("RetiredlistTbl.php"); ?>
            </div>
        </div>
    </div>
</form>
<script type="text/javascript">
		$(".chosen").chosen();
</script>
<?php include("../shared/footer.php");?>
</body>
</html>