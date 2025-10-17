<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$CgId=$_SESSION['CgId'];
$CfFcId=$_SESSION['CfFcId'];
$TId= $_SESSION['TeacherId'];

    $ShowStudListFunc='ajax_combo3("THRemuSessionSave.php","#THRemuSession","#TdBranch","",".body_overlay","Course2")';

?>
<html>
<head>
<link rel="stylesheet" href="../css/styles.css">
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

function ToExcel()
{
    document.getElementById("THRemuSession").target = "_blank";
    document.THRemuSession.action = "THRemuSessionXls.php";
    document.THRemuSession.submit();
}
</script>
</head>
<body>
<form method="post" name="THRemuSession" id="THRemuSession" autocomplete="off" class="form-group">
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Session Wise Remuneration</strong></div>
            <div class="panel-body" style="background-color:#eeeeee;">
                <div class="row">
                    <div class="form-group col-md-2">
                        <? select_session("1","","","","form-control input-sm",$disabled,'return ajax_combo3("THRemuSessionSave.php","#THRemuSession","#TdEval","",".body_overlay","Session");'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdEval">
                        <? SelectEvalName("1","","","form-control input-sm chosen",$disabled,'',' ajax_combo3("EvalProRepSave.php","#Remusess","#TdExmName","",".body_overlay","Eval");');  ?>
					</div>

                    <div class="form-group col-md-2" id="TdExmName">
                        <? select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("THRemuSessionSave.php","#THRemuSession","#TdFaculty","",".body_overlay","ExamName")'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdFaculty">
                        <? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("THRemuSessionSave.php","#THRemuSession","#TdCourse","",".body_overlay","Faculty")'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdCourse">
                        <? select_course("","1","0","","form-control input-sm",$disabled,$ShowStudListFunc); ?>
                    </div>

                   <div class="form-group col-md-2" id="TdBranch">
                        <? select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("THRemuSessionSave.php","#THRemuSession","#StudentList","",".body_overlay","ShowTbl")'); ?>
                    </div>

                    </div>
                    <div class="col-md-1">
                     <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:22px; width:100%;" /></a>
					</div>
					
                </div>
            </div>
        </div>
        <div id="State_display"></div>
        <div id="StudentList" class="table_responsive abc">
        </div>
        
        <input type="hidden" name="EndOfSeq" id="EndOfSeq" value="" /> 
    </div>
</form>
<script type="text/javascript">
    $(".chosen").chosen();
</script>
</body>
</html>