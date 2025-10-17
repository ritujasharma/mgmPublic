<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$CgId=$_SESSION['CgId'];
$CfFcId=$_SESSION['CfFcId'];

$ShowStudListFunc='ajax_combo3("BulkMarkSheetReportSave.php","#MarkStatement","#TdCollege","",".body_overlay","Course1")';
if($_SESSION['CgId']!="")
{
    $ShowStudListFunc='ajax_combo3("BulkMarkSheetReportSave.php","#MarkStatement","#TdBranch","",".body_overlay","Course2")';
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
        padding:5px !important;
    }
    table tbody td {
        font-size:12px;
        padding:5px !important;
    }
	.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
	.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
    .print
    {
        background: transparent;
        border: none;
        font-size: 15px;
        color: blue;
    }
</style>
<script>


function BulkPdfNew(GetEmId)
{
    document.MarkStatement.action = "BulkMarkSheetReportPdf.php?EmId="+GetEmId;
    // document.MarkStatement.submit();
}
</script>
</head>
<body>
<form method="post" name="MarkStatement" id="MarkStatement" autocomplete="off" class="form-group" target="_blank" >
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
                <div class="row">
                    <div class="form-group col-md-10" style="margin-bottom:0px;">
                        <strong>Bulk Marksheet Report</strong>
                    </div>
                </div>
            </div>
            <div class="panel-body" style="background-color:#eeeeee;">
                <div class="row">
                    <div class="form-group col-md-2">
                        <? select_session("1","","","","form-control input-sm",$disabled,'return ajax_combo3("BulkMarkSheetReportSave.php","#MarkStatement","#TdExmName","",".body_overlay","Session");',"1"); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdExmName">
                        <? select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("BulkMarkSheetReportSave.php","#MarkStatement","#TdFaculty","",".body_overlay","ExamName")',"","1"); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdFaculty">
                        <? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("BulkMarkSheetReportSave.php","#MarkStatement","#TdCourse","",".body_overlay","Faculty")',"","","","1"); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdCourse">
                        <? select_course("","1","0","","form-control input-sm",$disabled,$ShowStudListFunc); ?>
                    </div>
                    <?php if($_SESSION['CgId']==''){ ?>
                        <div class="form-group col-md-4 col-sm-12">
                            <div id="DivCollege">
                            <?
                                $Condition=" where CfFcId like '%|$FacId|%' and CgId in (select CfCgId from cocolleges where SnNo='$sel_session' and CfIntkLvl='2' and CfCoId='$sel_course' and CfBrId='$sel_branch' and CfLevelId='$sel_level' and EntryStat='1')";
                                select_college("1","","","form-control input-sm chosen",$disabled,$Condition,"",'ajax_combo3("StuEnrollReportSave.php","#StuEnrollReport","#ShowStudList","",".body_overlay","ShowStudList");','',$AllId,$AllLabel,$IncludeCgCode,"","");
                                $Condition="";
                            ?>
                            </div>
                        </div>
                    <?php } ?>
                    <div class="form-group col-md-2" id="TdBranch">
                        <? select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("ApprovMarkStatementSave.php","#MarkStatement","#TdExam","",".body_overlay","Branch")'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdExam">
                        <? select_exam("1","0","","form-control input-sm",$disabled,'','ajax_combo3("BulkMarkSheetReportSave.php","#MarkStatement","#StudentList","",".body_overlay","StuData")'); ?>
                    </div>

					<!-- <div class="col-md-2">
                        <input class="btn btn-primary btn-sm" type="submit" name="BulkMarkSheet" value="Bulk Marksheet" onclick="return BulkPdfNew();" style="margin-top:25px; width:100%;" />
                    </div> -->
                    <div class="col-md-1">
                         <input type="button" name="ViewBulkMS" id="ViewBulkMS" onclick='ajax_combo3("BulkMarkSheetReportSave.php","#MarkStatement","#StudentList","",".body_overlay","StuData")' value="View" class="btn-sm btn btn-info" style="margin-top:25px; width:100%;">
                    </div>
                  
                    <div class="col-md-1">
                         <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:25px; width:100%;" /></a>
                    </div>
                </div>
            </div>
        </div>
        <div id="StudentList" class="table_responsive abc">
        </div>
        <div id="SaveMsg"></div>
        <input type="hidden" name="EndOfSeq" id="EndOfSeq" value="" /> 
    </div>
</form>
<script type="text/javascript">
    $(".chosen").chosen();
</script>
</body>
</html>