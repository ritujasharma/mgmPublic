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
<link rel="stylesheet" href="../css/styles.css">
<script src="../js/choosen.js"></script>
<style>
table thead tr {
        background-color:#d8d6d4;
    }
    table thead tr th {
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
<script type="text/javascript">
function ToPdf()
{
    document.getElementById("StuData").target = "_blank";
    document.StuData.action = "StuDataPrint.php";
    document.StuData.submit();
}
function ToExcel()
{
    document.getElementById("StuData").target = "_blank";
    document.StuData.action = "StuDataExl.php";
    document.StuData.submit();
}
function ToExcelNew()
{
    document.getElementById("StuData").target = "_blank";
    document.StuData.action = "StuDataExlNew.php";
    document.StuData.submit();
}
</script>
</head>
<body>
<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
<form name="StuData" id="StuData" method="POST" autocomplete="off" >
<div class="container-fluid">
	<div class="panel panel-default">
		<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Student Data</strong></div>
		<div class="panel-body" style="background-color:#EEEEEE;">
			<div class="row">
				<div class="col-md-2">
				<? select_session("1","0","","form-control input-sm",$disabled,"",'ajax_combo3("StuDataSave.php","#StuData","#Faculty","",".body_overlay","Faculty")'); ?>
				</div>
				
				<div class="col-md-2" id="Faculty">
				<? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("StuDataSave.php","#StuData","#TdCourse","",".body_overlay","Course")'); ?>
				</div>
                <div class="col-md-2" id="CoLevel">
                    <?
                    select_level($condition,"1",$required,$size,"form-control input-sm",$disabled,$label,$name,$value,'ajax_combo3("StuDataSave.php","#StuData","#TdCourse","",".body_overlay","Course")',$compl,$AllId,$multicheckbox,$IsLabel,$IsEduDets,$AllLabel,$sql);
                    ?>
                </div>
				<div class="form-group col-md-3" id="TdCourse">
                    <? select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("StuDataSave.php","#StuData","#TdBranch","",".body_overlay","Branch")'); ?>
                </div>
                <div class="form-group col-md-3" id="TdBranch">
                    <? select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("StuDataSave.php","#StuData","#TdExam","",".body_overlay","Exam1")'); ?>
                </div>
                <div class="form-group col-md-2" id="TdExam">
                     <? select_exam("1","0","","form-control input-sm",$disabled,'','ajax_combo3("StuDataSave.php","#StuData","#college","",".body_overlay","college")'); ?>
                </div>
                <div class="form-group col-md-3" id="college">
                	<?
                	select_college("1","","","form-control input-sm chosen",$disabled," where CgId in (select CfCgId from cocolleges where CfCoId='$sel_course' and SnNo='$sel_session' and EntryStat='1') and CfFcId='$sel_faculty'","",'ajax_combo3("StuDataSave.php","#StuData","#ShowList","",".body_overlay","ShowList");');
                	?>
                </div>
                <div class="form-group col-md-2">
                    <label>From Date</label>
                    <input type="date" name="FromDate" class="form-control input-sm">
                </div>
                <div class="form-group col-md-1">
                    <label>To Date</label>
                    <input type="date" name="ToDate" class="form-control input-sm" onchange='ajax_combo3("StuDataSave.php","#StuData","#ShowList","",".body_overlay","ShowList");'>
                </div>
                
				<div class="col-md-4" style="padding-top:22px;">
                    <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" /></a>&nbsp;
					<input type="submit" name="ExpXls" id="ExpXls" value="Export To Excel" class="btn btn-primary btn-sm"  onclick="return ToExcel();" disabled="disabled">&nbsp;
                    <input type="submit" name="BtnPrint" id="BtnPrint" value="Download PDF" class="btn btn-primary btn-sm"  onclick="return ToPdf();" disabled="disabled" >
                    <input type="button" name="BtnExl" id="BtnExl" value="New Student Data" class="btn btn-primary btn-sm"  onclick="return ToExcelNew();" disabled="disabled" >
				</div>
                
			</div>	
		</div>
	</div>
	</div>
    <div id="res"></div>
    <div id="ShowList"></div>
</div>
<script type="text/javascript">
	$(".chosen").chosen();
</script>

</form>
<footer id="main">
<?include("../shared/footer.php");?>	
</footer>

</body>
</html>