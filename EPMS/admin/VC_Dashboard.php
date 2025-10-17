<?php
require_once("../shared/shared_files.php");
require_once("../shared/header_menu2.php");

$login_id=$_SESSION['login_id'];
$Uname=get_val("SELECT 	uname FROM `CtLogin` WHERE `login_id` = '$login_id' limit 1","uname");
$FcId=get_val("SELECT FcId FROM `CtUserInfo` WHERE `UsrName`='$Uname' limit 1","FcId");
$ArrFcId=explode("|", $FcId);
?>
<html>
<script type="text/javascript">
function ShowReport(COId)
{
    document.getElementById("VcDash").target = "_blank";
    document.VcDash.action = "ListRptDashboard.php?DIOC="+COId;
    document.VcDash.submit();
}
</script>
<style>
.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
	.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
	.panel-body{padding: 15px 0px;}
	.panel-heading{padding: 10px 0px;}
	.VCbtn.active{
		color: #fff;
		background-color: #204d74;
		border-color: #122b40;
	}
</style>
<form name="VcDash" id="VcDash" method="POST" autocomplete="off">
<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
<body onload="changeHashOnLoad();">
<div class="col-md-12">
<?
//$SqlCtDefExam="select ExmId, ExmFullName from CtDefExam where ExmStat='1'";
$SqlCtDefExam="SELECT SnNo,SnYear,SnName FROM `Sessions`";
$ResCtDefExam=fexecute($SqlCtDefExam);
while($DataDefExm=farray_fetch($ResCtDefExam))
{
    extract($DataDefExm);
    ?>
    <div class='col-md-3 form-group'>
        <button type='button' class="btn btn-primary VCbtn" onclick='ajax_combo3("VC_DashboardSave.php","#VcDash","#res","",".body_overlay","ShowAdmStudent",<? echo $SnNo; ?>)'><?echo $SnYear." - ".$SnName;?> </button>
    </div>
	
	<script>
	$(document).ready(function(){
	   $('.VCbtn').on('click', function(){
		 $('.VCbtn').removeClass('active');
		 $(this).addClass('active');
	   })
	});
	</script>
	
	<?
}
?>
<div class="col-md-12" id="res"></div>
</div>

</body>
</form>
<footer id="main">
<?php require_once("../shared/footer.php"); ?>
</footer>
</html>	