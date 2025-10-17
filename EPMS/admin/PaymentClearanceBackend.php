<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$CgId=$_SESSION['CgId'];
$CfFcId=$_SESSION['CfFcId'];
$Mode=$_GET['Mode'];

$ShowStudListFunc='ajax_combo3("PaymentClearanceBackendSave.php","#PaymentClearance","#TdCollege","",".body_overlay","Course1")';
if($_SESSION['CgId']!="")
{
    $ShowStudListFunc='ajax_combo3("PaymentClearanceBackendSave.php","#PaymentClearance","#TdBranch","",".body_overlay","Course2")';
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
    #RemarkDiv { display: none; }
</style>
<script>
function PrintSeatNo()
{
    document.PaymentClearance.action="ApprovHallticketDeskSeatNo.php";
    document.getElementById("PaymentClearance").submit();
}
</script>
</head>
<body>
<form method="post" name="PaymentClearance" id="PaymentClearance" autocomplete="off" class="form-group">
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
                <div class="row">
                    <div class="form-group col-md-10" style="margin-bottom:0px;">
                        <strong>Exam Form - Payment Clearance</strong>
                    </div>
                </div>
            </div>
            <div class="panel-body" style="background-color:#eeeeee;">
                <div class="row">
                    <div class="form-group col-md-2">
                        <? select_session("1","","","","form-control input-sm",$disabled,'return ajax_combo3("PaymentClearanceBackendSave.php","#PaymentClearance","#TdExmName","",".body_overlay","Session");'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdExmName">
                        <? select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("PaymentClearanceBackendSave.php","#PaymentClearance","#TdFaculty","",".body_overlay","ExamName")'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdFaculty">
                        <? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("PaymentClearanceBackendSave.php","#PaymentClearance","#TdCourse","",".body_overlay","Faculty")'); ?>
                    </div>

                    <div class="form-group col-md-2 MGM" id="TdCourse">
                        <? select_course("","1","0","","form-control input-sm",$disabled,$ShowStudListFunc); ?>
                    </div>

                    <?if($_SESSION['CgId']==""){?>
                    <div class="col-md-4 form-group MGM" id="TdCollege">
						<? select_college("1","","","form-control input-sm chosen",$disabled," where CgId='0'","",'ajax_combo3("PaymentClearanceBackendSave.php","#PaymentClearance","#TdBranch","",".body_overlay","Course2")'); ?>
                    </div>
                    <?}?>

                    <div class="form-group col-md-2 MGM" id="TdBranch">
                        <? select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("PaymentClearanceBackendSave.php","#PaymentClearance","#TdExam","",".body_overlay","Branch")'); ?>
                    </div>

                    <div class="form-group col-md-2 MGM" id="TdExam">
                        <? select_exam("1","0","","form-control input-sm",$disabled,'','ajax_combo3("PaymentClearanceBackendSave.php","#PaymentClearance","#StudentList","",".body_overlay","StuData")'); ?>
                    </div>
                    <div class="form-group col-md-2" id="RemarkDiv">
                        <label>Remark</label>
                        <textarea name="remark" id="remark" rows="3" cols="10" class="form-control">
                        </textarea>
                    </div>
                    <div class="form-group col-md-2" id="SaveBtn">
                        <div style="margin-top:25px;">  
                            <input class="btn btn-primary btn-sm" type="button" name="btn_save" id="btn_save" value="Clear Manually" onclick='ajax_combo3("PaymentClearanceBackendSave.php","#PaymentClearance","#SaveMsg","",".body_overlay","SaveHallTkt")' style="width:100%;display:none;"/>
                        </div>
                    </div>
                    <div class="form-group col-md-1">
                        <div style="margin-top:25px;">
                            <input style="width:100%;" class="btn btn-danger btn-sm" type="button" value="Back" name="BtnBack" onclick="window.location.assign('univ_home.php');">
                        </div>
                    </div>
                    <div class="form-group col-md-3" id="SaveBtn">
                        <div style="margin-top:25px;">  
                            <input disabled class="btn btn-primary btn-sm" type="button" name="btn_sync" id="btn_sync" value="Synchronize Payment Gateway API" onclick='ajax_combo3("../OnlinePayment/PaymentCode/MgmCheckPayStat.php","#PaymentClearance","#SaveMsg","",".body_overlay","SyncPgAPI")' style="width:100%;display:none;"/>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div id="StudentList" class="table_responsive abc">
        </div>
        <div id="SaveMsg"></div>
        <input type="hidden" name="Mode" id="Mode" value="<?php echo $Mode; ?>" /> 
    </div>
</form>
    <script type="text/javascript">
        $(".chosen").chosen();
    </script>
</body>
</html>
<?php
if(PARAM_CONFIG_MODE!='MGM' or $Mode=='Backend')
{
    ?><script> $("#btn_sync").hide();</script><?php
}

if(PARAM_CONFIG_MODE=='MGM')
{
    ?><script> 
        $(".MGM").hide();
    </script><?php
}
?>