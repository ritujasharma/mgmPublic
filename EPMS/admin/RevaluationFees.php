<?php
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$CgId=$_SESSION['CgId'];
$CfFcId=$_SESSION['CfFcId'];
?>
<!DOCTYPE html>
<html>
<head>
<style>
table thead tr {
        background-color:#d8d6d4;
    }
    table thead tr td {
        font-size:12px;
        font-weight: bold;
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
	
label { font-size:12px; }
</style>

</head>
<body>
<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
<form name="RvalNClsImpv" id="RvalNClsImpv" method="POST" autocomplete="off">
<div class="container-fluid">
	<div class="panel panel-default">
		<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Revaluation Fees Master</strong></div>
		<div class="panel-body" style="background-color:#EEEEEE;">
			<div class="row">
				<div class="col-md-2">
				<? select_session("1","0","","form-control input-sm",$disabled,"",'ajax_combo3("RevaluationFeesSave.php","#RvalNClsImpv","#Exam","",".body_overlay","Exam")'); ?>
				</div>
				<div class="col-md-2" id="Exam">
				<?	select_exm_def("1",0,"","form-control input-sm",$disabled," where ExmStat='1' and SnNo='$sel_session'",
				'ajax_combo3("RevaluationFeesSave.php","#RvalNClsImpv","#Faculty","",".body_overlay","Faculty")');?>
				</div>
				<div class="col-md-2" id="Faculty">
				<? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("RevaluationFeesSave.php","#RvalNClsImpv","#TdCourse","",".body_overlay","Course")'); ?>
				</div>
				<div class="form-group col-md-2" id="TdCourse">
                    <? select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("RevaluationFeesSave.php","#RvalNClsImpv","#ShowList","",".body_overlay","ShowList")'); ?>
                </div>
                 <div class="col-md-1">
					<input class="btn btn-primary btn-sm" type="button" name="btn_save" id="btn_save" value="Save" style="margin-top:22px; width:100%;" onclick='return ajax_combo3("RevaluationFeesSave.php","#RvalNClsImpv","#ShowList","",".body_overlay","Btn_save")'>
				 </div>
				 <div class="col-md-1">
					 <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:22px; width:100%;" /></a>
				</div>
                
				<!-- <div class="col-md-2" style="margin-top:25px;">
					<button class="btn btn-primary btn-sm" type="button" name="btn_save" onclick='return ajax_combo3("RevaluationFeesSave.php","#RvalNClsImpv","#ShowList","",".body_overlay","Btn_save")'>Save</button>
					<a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" /></a>
				</div> -->
			


			</div>	

		</div>
	</div>
	<div id="ShowList"></div>
	</div>
</div>

<div id="ShowList"></div>
</form>
<footer id="main">
<?include("../shared/footer.php");?>	
</footer>

</body>
</html>