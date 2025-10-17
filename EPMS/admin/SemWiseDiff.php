<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$CfFcId=$_SESSION['CfFcId'];
?>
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
function ToExcel()
{
    document.getElementById("MyForm").target = "_blank";
    document.MyForm.action = "SemWiseDiffXsl.php";
    document.MyForm.submit();
}
</script>
</head>
<body>
<form method="POST" name="MyForm" id="MyForm" autocomplete="off" class="form-group">
<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Course Part Term Wise Difference</strong> </div>
            <div class="panel-body" style="background-color:#eeeeee;">
                <div class="row">
                    <div class="form-group col-md-2">
                        <? select_session("1","","","","form-control input-sm",$disabled,'return ajax_combo3("SemWiseDiffSave.php","#MyForm","#TdExmName","",".body_overlay","Session");'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdExmName">
                        <? select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("SemWiseDiffSave.php","#MyForm","#TdFaculty","",".body_overlay","ExamName")'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdFaculty">
                        <? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("SemWiseDiffSave.php","#MyForm","#TdCourse","",".body_overlay","Faculty")'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdCourse">
                        <? select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("SemWiseDiffSave.php","#MyForm","#TdBranch","",".body_overlay","Course")'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdBranch">
                        <? select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("SemWiseDiffSave.php","#MyForm","#TdExam","",".body_overlay","Branch")'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdExam">
						<?$SqlExam="select EmName, EmId from " . TABLE_EXAMS . " where CfBrId='$sel_branch' $CouCondi  and EntryStat='1' $condition";?>
						<label>Exam</label>
						<select name="Exam[]" id="Exam" class="form-control input-sm" multiple="multiple" required="">
							<?
							$ResExam=fexecute($SqlExam);
							while($GetExam=farray_fetch($ResExam))
							{
								//extract($GetHeadTyp);
								$aa1 = $GetExam['EmId'];
								$aa2 = $GetExam['EmName'];
								?><option <? if(in_array($aa1,$CdId)){?> selected <?}?> value="<?=$aa1;?>"><?=$aa2;?></option><?
							}
							?>
						</select>
					</div>

                    <!-- <div class="form-group col-md-2" id="TdExam">
                        <? select_exam("1","0","","form-control input-sm",$disabled,'','ajax_combo3("SemWiseDiffSave.php","#MyForm","#ShowList","",".body_overlay","ShowList")'); ?>
                    </div> -->

                    <div class="form-group col-md-1" id="View">
                        <div style="margin-top:25px;">  
                            <input class="btn btn-primary btn-sm" type="button" name="btn_save" id="btn_save" value="View" onclick='ajax_combo3("SemWiseDiffSave.php","#MyForm","#ShowList","",".body_overlay","ShowList")' style="width:100%;"/>
                        </div>
                    </div>

                    <div class="form-group col-md-1" >
                        <div style="margin-top:25px;">  
                            <input class="btn btn-primary btn-sm" type="button" name="btn_save" id="btn_save" value="Export" onclick='ToExcel();' style="width:100%;"/>
                        </div>
                    </div>

                     <div class="col-md-1">
                         <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:25px; width:100%;" /></a>
                     </div>
                </div>
            </div>
        </div>
        <div id="ShowList" class="table_responsive abc"></div>
        <div id="SaveMsg"></div>
    </div>
</form>
</body>
</html>