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
<script src="https://cdn.jsdelivr.net/momentjs/2.13.0/moment.min.js"></script>
<script>
function ChkTime(StartTime, EndTime)
{
    var St = StartTime.value;
    var Et = EndTime.value;
    if(St!="")
    {
        var StartTime2 = moment(St, 'HH:mm a');
    }
    if(Et!="")
    {
        var EndTime2 = moment(Et, 'HH:mm a');
    }
    
    if(!StartTime2.isBefore(EndTime2) && St!="" && Et!="")
    {
		StartTime.value="";
        EndTime.value="";
        StartTime.focus();
        $.alert({
			icon: 'fa fa-warning',
			title: 'Warning',
			content: 'Start Time Must Be Less Than End Time...!',
			type: 'red',
			typeAnimated: true,
			buttons: {
				close: function () {
				}
			}
		});
		return false;
    }
}

function ToPdf()
{
    document.getElementById("ExamTimeTable").target = "_blank";
    document.ExamTimeTable.action = "ExamTimeTablePdf.php";
    document.ExamTimeTable.submit();
}
</script>
</head>
<body>
<form method="post" name="ExamTimeTable" id="ExamTimeTable" autocomplete="off" class="form-group">
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Exam Time Table</strong><?
                if(EXM_TIME_TBL=="IS_EXM_LVL")
                {?>
                    <button name="Entpdf" id="Entpdf"  onclick='ToPdf();' style="float: right;background-color: #ececec; border: #ededed; display:none;">
                    <i class="fa fa-file-pdf-o" aria-hidden="true" title="PDF" style="color:red; height: 15px; font-size: 18px; float: right;"></i>
                    </button><?
                }?>
            </div>
            <div class="panel-body" style="background-color:#eeeeee;">
                <div class="row">
                    <div class="form-group col-md-2">
                        <? select_session("1","","","","form-control input-sm",$disabled,'return ajax_combo3("ExamTimeTableSave.php","#ExamTimeTable","#TdExmName","",".body_overlay","Session");'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdExmName">
                        <? select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("ExamTimeTableSave.php","#ExamTimeTable","#TdFaculty","",".body_overlay","ExamName")'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdFaculty">
                        <? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("ExamTimeTableSave.php","#ExamTimeTable","#TdCourse","",".body_overlay","Faculty")'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdCourse">
                        <? select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("ExamTimeTableSave.php","#ExamTimeTable","#TdBranch","",".body_overlay","Course")'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdBranch">
                        <? select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("ExamTimeTableSave.php","#ExamTimeTable","#TdExam","",".body_overlay","Branch")'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdExam">
                        <? select_exam("1","0","","form-control input-sm",$disabled,'','ajax_combo3("ExamTimeTableSave.php","#ExamTimeTable","#SubjectList","",".body_overlay","ShowSubjectList")'); ?>
                    </div>

                    <div class="form-group col-md-1" id="SaveBtn">
                        <div style="margin-top:25px;">  
                            <input class="btn btn-primary btn-sm" type="button" name="btn_save" id="btn_save" value="Save" onclick='ajax_combo3("ExamTimeTableSave.php","#ExamTimeTable","#SaveMsg","",".body_overlay","SaveTimeTable")' style="width:100%;"/>
                        </div>
                    </div>
                     <div class="col-md-1">
                         <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:25px; width:100%;" /></a>
                     </div>
                </div>
            </div>
        </div>
        <div id="SubjectList" class="table_responsive abc"></div>
        <div id="SaveMsg"></div>
    </div>
</form>
</body>
</html>