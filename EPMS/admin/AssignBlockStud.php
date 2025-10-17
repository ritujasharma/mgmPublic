<?php
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$CgId=$_SESSION['CgId'];
$CfFcId=$_SESSION['CfFcId'];
$ShowStudListFunc='ajax_combo3("AssignBlockStudSave.php","#AssignBlock","#TdCenter","",".body_overlay","Center")';
/*if($_SESSION['CgId']!="")
{
    $ShowStudListFunc='ajax_combo3("AssignBlockStudSave.php","#AssignBlock","#ShowList","",".body_overlay","ShowList")';
}*/
?>
<!DOCTYPE html>
<html>
<head>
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
function PrintAtnd()
{
    document.StudAttend.action="AssignBlockPrint.php";
    document.getElementById("AssignBlock").submit();
}
function ToPdf()
{
    document.getElementById("AssignBlock").target = "_blank";
    document.AssignBlock.action = "AssignBlockStudPdf.php";
    document.AssignBlock.submit();
}
</script>
</head>
<body>
<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
<form name="AssignBlock" id="AssignBlock" method="POST" autocomplete="off">
<div class="container-fluid">
	<div class="panel panel-default">
		<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Block Assignment To Students</strong></div>
		<div class="panel-body" style="background-color:#EEEEEE;">
			<div class="row">
				<div class="col-md-2">
				<? select_session("1","0","","form-control input-sm",$disabled,"",'ajax_combo3("AssignBlockStudSave.php","#AssignBlock","#Exam","",".body_overlay","Exam")'); ?>
				</div>
				<div class="col-md-2" id="Exam">
				<?	select_exm_def("1",0,"","form-control input-sm",$disabled," where ExmStat='1' and SnNo='$sel_session'",
				'ajax_combo3("AssignBlockStudSave.php","#AssignBlock","#Faculty","",".body_overlay","Faculty")');?>
				</div>
				<div class="col-md-2" id="Faculty">
				<? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("AssignBlockStudSave.php","#AssignBlock","#TdCourse","",".body_overlay","Course")'); ?>
				</div>
				<div class="form-group col-md-2" id="TdCourse">
                    <? select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("AssignBlockStudSave.php","#AssignBlock","#TdBranch","",".body_overlay","Branch")'); ?>
                </div>
                <div class="form-group col-md-2" id="TdBranch">
                    <? select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("AssignBlockStudSave.php","#AssignBlock","#TdExam","",".body_overlay","Exam1")'); ?>
                </div>
                <div class="form-group col-md-2" id="TdExam">
                     <? select_exam("1","0","","form-control input-sm",$disabled,'',$ShowStudListFunc); ?>
                </div>
                <?  
                    if ($_SESSION['CgId']!='')
                    {
                        $CgId=$_SESSION['CgId'];
                        $CentCond="and CenterId='$CgId'";
                    }
                ?>
                <div class="form-group col-md-2" id="TdCenter">
                <?
                    select_center("1","0","","form-control input-sm","","  where CgId IN(SELECT distinct(CenterId) from CtAssign_student_th where EntryStat='1' and ExmId='$ExmId' and SnNo='$sel_session' $CentCond)",'ajax_combo3("AssignBlockStudSave.php","#AssignBlock","#ShowList","",".body_overlay","ShowList")');
                ?>
           	 	</div>
             <?  ?>
				<div class="col-md-1">
					<input class="btn btn-primary btn-sm" type="button" name="btn_save" value="Save" style="margin-top:22px; width:100%;" onclick='return ajax_combo3("AssignBlockStudSave.php","#AssignBlock","#res","",".body_overlay","Btn_save")'>
                </div>
                <div class="col-md-1">
					<a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:22px; width:100%;"/></a>
				</div>
				<div class="col-md-1" style="padding-top:22px;">
					<input formtarget="_blank" type="submit" name="printBtn" id="printBtn" value="Print" class="btn btn-primary btn-sm" style="width:100%;" onclick="return ToPdf();" />
				</div>
			</div>	
		</div>
	</div>
	</div>
    <div id="res"></div>
    <div id="ShowList"></div>
</div>


</form>
<footer id="main">
<?include("../shared/footer.php");?>	
</footer>

</body>
</html>