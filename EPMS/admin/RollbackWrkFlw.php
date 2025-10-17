<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$CfFcId=$_SESSION['CfFcId'];

?>
<html>
<head>
<link rel="stylesheet" href="../css/styles.css">
<script src="../jquery_confirm/dist/jquery-confirm.min.js"></script>
<script src="../js/choosen.js"></script>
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
function AssignRightsDoThis()
{
	var checkboxes = document.getElementsByName('RgNos[]');
	var button = document.getElementById('toggle');

	if(button.value == 'Select All'){
		for (var i in checkboxes){
			checkboxes[i].checked = 'FALSE';
		}
		button.value = 'Deselect'
	}else{
		for (var i in checkboxes){
			checkboxes[i].checked = '';
		}
		button.value = 'Select All';
	}
}
function ToPdf()
{
    document.getElementById("RollbckwrkFlw").target = "_blank";
    document.RollbckwrkFlw.action = "RollbackWrkFlwRpt.php";
    document.RollbckwrkFlw.submit();
}
function RollBackStage(){
    
    var result = confirm("Are Yoy Sure To Want RollBack This WorkFlow Satge?");
    if (result) 
    {
        ajax_combo3("RollbackWrkFlwSave.php","#RollbckwrkFlw","#res","",".body_overlay","Rollback")
    }
    
}
</script>
</head>
<body>
<form method="post" name="RollbckwrkFlw" id="RollbckwrkFlw" autocomplete="off" class="form-group" action="">
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
                <div class="row">
                    <div class="form-group col-md-12" style="margin-bottom:0px;">
                        <strong>Rollback WorkFlow Stage</strong>
                        <span style="float: right;">
                            <input class="btn btn-primary btn-xs" onclick="return ToPdf();" formtarget="_blank" type="button" name="BtnRollBackRpt" id="BtnRollBackRpt" value="Rollback Report" />
                        </span>
                    </div>
                </div>
            </div>
            <div class="panel-body" style="background-color:#eeeeee;">
                <div class="row">
                    <div class="form-group col-md-2">
                        <? select_session("1","","","","form-control input-sm",$disabled,'return ajax_combo3("RollbackWrkFlwSave.php","#RollbckwrkFlw","#TdExmName","",".body_overlay","Session");'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdExmName">
                        <? select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("RollbackWrkFlwSave.php","#RollbckwrkFlw","#TdFaculty","",".body_overlay","ExamName")'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdFaculty">
                        <? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("RollbackWrkFlwSave.php","#RollbckwrkFlw","#TdCourse","",".body_overlay","Faculty")'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdCourse">
                        <? select_course("","1","0","","form-control input-sm",$disabled,$ShowStudListFunc); ?>
                    </div>

                    <?if($_SESSION['CgId']==""){?>
                    <div class="col-md-4 form-group" id="TdCollege">
						<? select_college("1","","","form-control input-sm chosen",$disabled," where CgId='0'","",'ajax_combo3("RollbackWrkFlwSave.php","#RollbckwrkFlw","#TdBranch","",".body_overlay","Course2")'); ?>
                    </div>
                    <?}?>

                    <div class="form-group col-md-2" id="TdBranch">
                        <? select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("RollbackWrkFlwSave.php","#RollbckwrkFlw","#TdExam","",".body_overlay","Branch")'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdExam">
                        <? select_exam("1","0","","form-control input-sm",$disabled,'','ajax_combo3("RollbackWrkFlwSave.php","#RollbckwrkFlw","#TdWrkFlw","",".body_overlay","TdWrkFlw")'); ?>
                    </div>
                    <div class="form-group col-md-2" id="TdWrkFlw">
                        <? select_workflow_type("1","0","","form-control input-sm",$disabled," where CdType='EE and CdCode Not In (6)' order by CdSeq " ,'ajax_combo3("RollbackWrkFlwSave.php","#RollbckwrkFlw","#StudentMarksList","",".body_overlay","Exam")'); ?>
                    </div>
                    
					   <div class="col-md-1">
							<input class="btn btn-primary btn-sm" type="button" name="BtnRollBack" value="Rollback" style="margin-top:25px; width:100%;" onclick='RollBackStage()' />
					   </div>
                       
                       <div class="col-md-1">
							<a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:25px; width:100%;" /></a>
					   </div>
                </div>
            </div>
        </div>
        <div id="StudentMarksList" class="table_responsive abc">
        </div>
        <div id="SaveMsg"></div>
		<div id="res"></div>
    </div>
</form>
<script type="text/javascript">
    $(".chosen").chosen();
</script>
</body>
</html>