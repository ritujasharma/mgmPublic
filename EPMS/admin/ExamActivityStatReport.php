<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$CgId=$_SESSION['CgId'];
$CfFcId=$_SESSION['CfFcId'];
$Mode=$_GET['Mode'];

$ShowStudListFunc='ajax_combo3("ExamActivityStatReportSave.php","#ExamActivityStstReport","#TdCollege","",".body_overlay","Course1")';
if($_SESSION['CgId']!="")
{
    $ShowStudListFunc='ajax_combo3("ExamActivityStatReportSave.php","#ExamActivityStstReport","#TdBranch","",".body_overlay","Course2")';
}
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
    a
    {
        text-decoration: none !important;
    }
    .totalCount tr th a { color: #ffffff !important; }
    .text-middle{ vertical-align: middle !important; }
</style>
<script>
function ExamActivityExcl()
{
    document.getElementById("ExamActivityStstReport").target = "_blank";
    document.ExamActivityStstReport.action = "ExamActivityStstReportExcel.php";
    document.ExamActivityStstReport.submit();
}
</script>
</head>
<body>
<form method="post" name="ExamActivityStstReport" id="ExamActivityStstReport" autocomplete="off" class="form-group">
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
                <div class="row">
                    <div class="form-group col-md-10" style="margin-bottom:0px;">
                        <strong>Examination Statistics Report</strong>
                    </div>
                </div>
            </div>
            <div class="panel-body" style="background-color:#eeeeee;">
                <div class="row">
                    <div class="form-group col-md-2">
                        <? select_session("1","","","","form-control input-sm",$disabled,'return ajax_combo3("ExamActivityStatReportSave.php","#ExamActivityStstReport","#TdExmName","",".body_overlay","Session");'); ?>
                    </div>
                    <div class="form-group col-md-2" id="TdExmName">
                        <? select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("ExamActivityStatReportSave.php","#ExamActivityStstReport","#TdFaculty","",".body_overlay","ExamName")'); ?>
                    </div>
                    <div class="form-group col-md-2" id="TdFaculty">
                        <? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("ExamActivityStatReportSave.php","#ExamActivityStstReport","#TdCourse","",".body_overlay","Faculty")'); ?>
                    </div>
                    <div class="form-group col-md-1">
                        <div style="margin-top:25px;">
                            <input style="width:100%;" class="btn btn-danger btn-sm" type="button" value="Back" name="BtnBack" onclick="window.location.assign('univ_home.php');">
                        </div>
                    </div>
                    <div class="form-group col-md-1">
                        <div style="margin-top:25px;">
                            <input class="btn btn-primary btn-sm" type="button" name="BtnPrint5"  id="BtnPrint5" value="Excel Export" style="display:none;" onclick='ExamActivityExcl();' />
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div id="StudentList"></div>
        <div id="DetailInfo"></div>
    </div>
</form>
</body>
</html>