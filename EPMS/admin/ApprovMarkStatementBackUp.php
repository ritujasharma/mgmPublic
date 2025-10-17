<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$CgId=$_SESSION['CgId'];
$CfFcId=$_SESSION['CfFcId'];

$ShowStudListFunc='ajax_combo3("ApprovMarkStatementSave.php","#MarkStatement","#TdCollege","",".body_overlay","Course1")';
if($_SESSION['CgId']!="")
{
    $ShowStudListFunc='ajax_combo3("ApprovMarkStatementSave.php","#MarkStatement","#TdBranch","",".body_overlay","Course2")';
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
</style>
<script>
function CheckUncheck(RgNo)
{
   $('#HeldBck_'+RgNo).val('');
}
function ToPdf()
{
    document.getElementById("MarkStatement").target = "_blank";
    document.MarkStatement.action = "ApprovMarkStatHeldByRpt.php";
    document.MarkStatement.submit();
}
function BulkPdf()
{
    //document.getElementById("MarkStatement").target = "_blank";
    document.MarkStatement.action = "StuBulkMarkshet.php";
    document.MarkStatement.submit();
}
function BulkPdfNew()
{
    //document.getElementById("MarkStatement").target = "_blank";
    document.MarkStatement.action = "ApprovMarkStatementBulk.php";
    document.MarkStatement.submit();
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
                        <strong>Marks Statement Approval</strong>
                        <button name="Entpdf" id="Entpdf"  onclick='ToPdf();' style="float: right;background-color: #ececec; border: #ededed; ">
                            <i class="fa fa-file-pdf-o" aria-hidden="true" title="PDF" style="color:red; height: 15px; font-size: 18px; float: right;"></i>
                        </button>
                    </div>
                </div>
            </div>
            <div class="panel-body" style="background-color:#eeeeee;">
                <div class="row">
                    <div class="form-group col-md-2">
                        <? select_session("1","","","","form-control input-sm",$disabled,'return ajax_combo3("ApprovMarkStatementSave.php","#MarkStatement","#TdExmName","",".body_overlay","Session");'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdExmName">
                        <? select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("ApprovMarkStatementSave.php","#MarkStatement","#TdFaculty","",".body_overlay","ExamName")'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdFaculty">
                        <? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("ApprovMarkStatementSave.php","#MarkStatement","#TdCourse","",".body_overlay","Faculty")'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdCourse">
                        <? select_course("","1","0","","form-control input-sm",$disabled,$ShowStudListFunc); ?>
                    </div>

                    <?if($_SESSION['CgId']==""){?>
                    <div class="col-md-4 form-group" id="TdCollege">
						<? select_college("1","","","form-control input-sm chosen",$disabled," where CgId='0'","",'ajax_combo3("ApprovMarkStatementSave.php","#MarkStatement","#TdBranch","",".body_overlay","Course2")'); ?>
                    </div>
                    <?}?>

                    <div class="form-group col-md-2" id="TdBranch">
                        <? select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("ApprovMarkStatementSave.php","#MarkStatement","#TdExam","",".body_overlay","Branch")'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdExam">
                        <? select_exam("1","0","","form-control input-sm",$disabled,'','ajax_combo3("ApprovMarkStatementSave.php","#MarkStatement","#StudentList","",".body_overlay","StuData")'); ?>
                    </div>

                    <div class="form-group col-md-1" id="SaveBtn">
                        <div style="margin-top:25px;">  
                            <input class="btn btn-primary btn-sm" type="button" name="btn_save" id="btn_save" value="Save" onclick='ajax_combo3("ApprovMarkStatementSave.php","#MarkStatement","#SaveMsg","",".body_overlay","SaveHallTkt")' style="width:100%;"/>
                        </div>
                    </div>
					<div class="col-md-2">
                        <input class="btn btn-primary btn-sm" type="submit" name="BulkMarkSheet" value="Bulk Marksheet" onclick="return BulkPdfNew();" style="margin-top:25px; width:100%;" />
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