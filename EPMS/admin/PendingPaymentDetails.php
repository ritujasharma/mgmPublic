<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");

$PayResponseId = base64_decode($_REQUEST['A']);
$Module = base64_decode($_REQUEST['B']);
$ModuleName=get_val("SELECT CdDesc FROM `codes` WHERE `CdType`='FormType' and CdId='$FeeFormType' limit 1","CdDesc");

$GetOnlPaymentDetails = "SELECT * from PaymentResponse where PaymentId='$PayResponseId' and Module='$Moduleand' and PaymentStat!='1' limit 1";
$ResOnlPaymentDetails = fexecute($GetOnlPaymentDetails);
$RowOnlPaymentDetails = farray_fetch($ResOnlPaymentDetails);

$PaymentTxnNo = $RowOnlPaymentDetails['PaymentTxnNo'];
$PaymentTxnId = $RowOnlPaymentDetails['PaymentTxnId'];
$PaymentOrdId = $RowOnlPaymentDetails['PaymentOrdId'];
$PaymentRefId = $RowOnlPaymentDetails['PaymentRefId'];
$PaymentDate = $RowOnlPaymentDetails['PaymentDate'];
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
</head>
<body>
	<form method="post" name="AdmFeesPaymentReconcileForm" id="AdmFeesPaymentReconcileForm" autocomplete="off" class="form-group" action="">
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
                <div class="row">
                    <div class="form-group col-md-11" style="margin-bottom:0px;">
                        <?$ModuleName=get_val("SELECT CdDesc from codes where CdId='$FeeFormType' and CdCode='$Module' and CdType='FormType' limit 1","CdDesc");?>
                        <strong><?php echo $ModuleName;?> - Transaction Details</strong>
                    </div>
                </div>
            </div>
            <div class="panel-body" style="background-color:#eeeeee;">
                <div class="row">
                    <input type="hidden" name="Module" id="Module" value="<?echo $Module;?>">
                    <input type="hidden" name="PayResponseId" id="PayResponseId" value="<?echo $PayResponseId;?>">
                </div>
	            <div class="form-group col-md-1" id="hide-btn">
	                <div style="margin-top:25px;">
	                    <input class="btn btn-primary btn-sm" type="button" name="btn_update_payment" id="btn_update_payment" value="Update Payment Details" onclick ='ajax_combo3("PendingPaymentDetailsSave.php","#AdmFeesPaymentReconcileForm","#SaveMsg","",".body_overlay","UpdatePayment")' style="width:100%;"/>
	                </div>
	            </div>

	            <div class="form-group col-md-1">
	                <div style="margin-top:25px;">
	                    <button style="width:100%;" class="btn btn-danger btn-sm" type="button" name="BtnBack" onclick="window.location.assign('<?php echo $BackUrl;?>');">Back</button>
	                </div>
	            </div>
	       </div>
	    </div>
	</div>
	</form>
</body>
</html>