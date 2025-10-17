<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$CgId=$_SESSION['CgId'];
$CfFcId=$_SESSION['CfFcId'];
$login_id=$_SESSION['login_id'];

if($_SESSION['CgId']!="")
{
    $ShowStudListFunc='ajax_combo3("BulkFeeReceiptSave.php","#BulkFeeReceipt","#TdBranch","",".body_overlay","Course2")';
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
        text-align:center;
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
function ToDetailPdf()
{
    document.getElementById("BulkFeeReceipt").target = "_blank";
    document.BulkFeeReceipt.action = "PayAdmFeeOnlineDetailRecieptPdf.php";
    document.BulkFeeReceipt.submit();
}
</script>

</head>
<body>
<form method="post" name="BulkFeeReceipt" id="BulkFeeReceipt" autocomplete="off" class="form-group" action="ClgBulkFeeReceiptPdf.php" target="_blank">
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
                <div class="row">
                    <div class="form-group col-md-5" style="margin-bottom:0px;">
                        <strong> Bulk Fee Receipts</strong>&nbsp;&nbsp;&nbsp;&nbsp;
                    </div>
                </div>
            </div>
            <div class="panel-body" style="background-color:#eeeeee;">
                <div class="row">
                    <div class="form-group col-md-2">
                        <? select_session("1","","","","form-control input-sm",$disabled,'return ajax_combo3("BulkFeeReceiptSave.php","#BulkFeeReceipt","#TdExmName","",".body_overlay","Session");','1'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdExmName">
                        <? select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("BulkFeeReceiptSave.php","#BulkFeeReceipt","#TdFaculty","",".body_overlay","ExamName")','','1'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdFaculty">
                        <? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("BulkFeeReceiptSave.php","#BulkFeeReceipt","#TdCourse","",".body_overlay","Faculty")','','','','1'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdCourse">
                        <? select_course("","1","0","","form-control input-sm",$disabled,$ShowStudListFunc,'','','','1'); ?>
                    </div>

                    <?if($_SESSION['CgId']=="" and $CentId==""){// for Convenior ?>
                    <div class="col-md-4 form-group" id="TdCollege">
						<? select_college("1","","","form-control input-sm chosen",$disabled," where CgId='0'","",'ajax_combo3("BulkFeeReceiptSave.php","#BulkFeeReceipt","#TdBranch","",".body_overlay","Course2")','1'); ?>
                    </div>
                    <?}?>

                    <div class="form-group col-md-2" id="TdBranch">
                        <? select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("BulkFeeReceiptSave.php","#BulkFeeReceipt","#TdExam","",".body_overlay","Branch")','','1'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdExam">
                        <? select_exam("1","0","","form-control input-sm",$disabled,'','ajax_combo3("BulkFeeReceiptSave.php","#BulkFeeReceipt","#TbFeeFormType","",".body_overlay","Exam")','','','','1'); ?>
                    </div>
                    <div class="col-md-2 form-group" id="TbFeeFormType">
                    	<? SelectCodes($condition,"1","form-control input-sm","FeeFormType",'ajax_combo3("BulkFeeReceiptSave.php","#BulkFeeReceipt", "#StudentList", "", ".body_overlay", "FeeFormType")',"1","Form Type","FormType","");
                    	?>
                    </div>
                    <div class="col-md-2">
                		<button name="Entpdf" id="Entpdf" title="PDF" class="btn btn-primary btn-sm" id="DetailPdfbtn"  style="width:100%; margin-top: 25px;" onclick='ToDetailPdf();' >Bulk Fee Reciept</button>
                	</div>
                    <div class="col-md-1">
                     <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="width:100%; margin-top: 25px;" /></a>
                	</div>
                </div>
            </div>
        </div>
        <div id="StudentList">
            <?//include "BulkFeeReceiptTbl.php";?>
        </div>
        <div id="SaveMsg"></div>
    </div>
</form>
<script type="text/javascript">
    $(".chosen").chosen();
</script>
</body>
</html>