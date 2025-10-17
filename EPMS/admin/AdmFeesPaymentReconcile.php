<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");

$MasterId = base64_decode($_REQUEST['A']);
$MasterType = base64_decode($_REQUEST['B']);

if ($MasterType=='Invoice') 
{
    $InvSql ="SELECT * from AdmFeesInvoiceMaster where  AdmFeesInvMId='$MasterId' and AdmFeesInvPayStat='1' and AdmFeesInvGenStat='1' and AdmFeesInvStat='1' and EntryStat='E'";
    $InvRes = fexecute($InvSql);
    $InvRow =farray_fetch($InvRes);

    $StuSnNo = $InvRow['AdmFeesInvSnNo'];
    $ExmId = $InvRow['AdmFeesInvExmId'];
    $CgId = $InvRow['AdmFeesInvCgId'];

    $Module = $InvRow['AdmFeesInvModule'];
    $FeeFormType = get_val("SELECT CdId from codes where CdCode='$Module' limit 1","CdId");

    $PayType = $InvRow['AdmFeesInvPayType'];
    $PayStat = $InvRow['AdmFeesInvPayStat'];
    $PayReconcileStat = $InvRow['AdmFeesInvReconcileStat'];
    $InvNo = $InvRow['AdmFeesInvNo'];
    $InvDate = $InvRow['AdmFeesInvDate'];
    $UnivFeesAmnt = $InvRow['AdmFeesInvAmnt'];
    $ChallanNo = $InvRow['AdmFeesInvChallanNo'];
    $ChallanAckFile = $InvRow['AdmFeesInvChallanAckFile'];
    $ChallanUtr = $InvRow['AdmFeesInvChallanUtr'];
    $ChallanDate = date("d-m-Y", strtotime($InvRow['AdmFeesInvChallanDate']));
    if ($PayType=="1") //ONLINE Payment
    {
        $GetOnlPaymentDetails = "SELECT * from PaymentResponse where PaymentBillNo='$InvNo' and PaymentStat='1' limit 1";
        $ResOnlPaymentDetails = fexecute($GetOnlPaymentDetails);
        $RowOnlPaymentDetails = farray_fetch($ResOnlPaymentDetails);
        $OnlPayStat = '1';
        $PayResponseId = $RowOnlPaymentDetails['PaymentId'];///rand();
        $PaymentTxnNo = $RowOnlPaymentDetails['PaymentTxnNo'];///rand();
        $PaymentTxnId = $RowOnlPaymentDetails['PaymentTxnId'];///rand();
        $PaymentOrdId = $RowOnlPaymentDetails['PaymentOrdId'];///rand();
        $PaymentRefId = $RowOnlPaymentDetails['PaymentRefId'];///rand();
        $PaymentDate = $RowOnlPaymentDetails['PaymentDate'];///date('d-m-Y');
    }
    $Label = "Invoice";
    $BackUrl = "AdmFeesPaymentList.php?A=".base64_encode($FeeFormType)."&B=".base64_encode($StuSnNo)."&C=".base64_encode($ExmId)."&D=".base64_encode($CgId);
}
elseif ($MasterType=='Mandate') 
{
    $MandateSql ="SELECT * from AdmFeesMandate where  AdmFeesMandatId='$MasterId' and AdmFeesMandatePayStat='1' and AdmFeesMandateGenStat='1' and AdmFeesMandateStat='1' and EntryStat='E'";
    $MandateRes = fexecute($MandateSql);
    $MandateRow = farray_fetch($MandateRes);

    $StuSnNo = $MandateRow['AdmFeesMandateSnNo'];
    $ExmId = $MandateRow['AdmFeesMandateExmId'];
    $CgId = $MandateRow['AdmFeesMandateCgId'];

    $Module = $MandateRow['AdmFeesMandateModule'];
    $FeeFormType = get_val("SELECT CdId from codes where CdCode='$Module' limit 1","CdId");

    $PayType = $MandateRow['AdmFeesMandatePayType'];
    $PayStat = $MandateRow['AdmFeesMandatePayStat'];
    $PayReconcileStat = $MandateRow['AdmFeesMandateReconcileStat'];
    $InvNo = $MandateRow['AdmFeesMandateNo'];
    $InvDate = $MandateRow['AdmFeesMandateDate'];
    $UnivFeesAmnt = $MandateRow['AdmFeesMandateAmnt'];
    $ChallanNo = $MandateRow['AdmFeesMandateChallanNo'];
    $ChallanAckFile = $MandateRow['AdmFeesMandateChallanAckFile'];
    $ChallanUtr = $MandateRow['AdmFeesMandateChallanUtr'];
    $ChallanDate = date("d-m-Y", strtotime($MandateRow['AdmFeesMandateChallanDate']));
    $ExplodeAdmFeesMandateInv = array_filter(explode('|', $MandateRow['AdmFeesMandateInv']));
    $ImplodeAdmFeesMandateInv = "'".implode("','", $ExplodeAdmFeesMandateInv)."'";
    $MandateInv= $ImplodeAdmFeesMandateInv;

    $ExplodeAdmFeesMandateInvId = array_filter(explode('|', $MandateRow['AdmFeesMandateInvId']));
    $ImplodeAdmFeesMandateInvId = "'".implode("','", $ExplodeAdmFeesMandateInvId)."'";
    $MandateInvId= $ImplodeAdmFeesMandateInvId;
    if ($PayType=="1") //ONLINE Payment
    {
        $GetOnlPaymentDetails = "SELECT * from PaymentResponse where PaymentBillNo='$InvNo' and PaymentStat='1' limit 1";
        $ResOnlPaymentDetails = fexecute($GetOnlPaymentDetails);
        $RowOnlPaymentDetails = farray_fetch($ResOnlPaymentDetails);
        $OnlPayStat = '1';
        $PayResponseId = $RowOnlPaymentDetails['PaymentId'];///rand();
        $PaymentTxnNo = $RowOnlPaymentDetails['PaymentTxnNo'];///rand();
        $PaymentTxnId = $RowOnlPaymentDetails['PaymentTxnId'];///rand();
        $PaymentOrdId = $RowOnlPaymentDetails['PaymentOrdId'];///rand();
        $PaymentRefId = $RowOnlPaymentDetails['PaymentRefId'];///rand();
        $PaymentDate = $RowOnlPaymentDetails['PaymentDate'];///date('d-m-Y');
    }
    
    $Label = "Mandate";
    $BackUrl = "AdmFeesPaymentList.php?A=".base64_encode($FeeFormType)."&B=".base64_encode($StuSnNo)."&C=".base64_encode($ExmId)."&D=".base64_encode($CgId);
}
elseif ($MasterType=='OfflinePayment') 
{
    $OfflnPaymentSql ="SELECT * from StuAdmPaymentDetails where  StuAdmPayId='$MasterId' and StuAdmPaidStat='1' and StuAdmPayStat='1' and EntryStat='E'";
    $OfflnPaymentRes = fexecute($OfflnPaymentSql);
    $OfflnPaymentRow = farray_fetch($OfflnPaymentRes);

    $StuSnNo = $OfflnPaymentRow['StuAdmPaySnNo'];
    $ExmId = $OfflnPaymentRow['StuAdmPayExmId'];
    $EmId = $OfflnPaymentRow['StuAdmPayEmId'];
    $StuCoId = get_val("SELECT CfCoId from Exams where EmId='$EmId' and EntryStat='1' limit 1","CfCoId");
    $StuFacId = get_val("SELECT CfFcId from  Courses where CfCoId ='$StuCoId' and EntryStat='1' limit 1","CfFcId");

    $Module = $OfflnPaymentRow['StuAdmPayModule'];
    $FeeFormType = get_val("SELECT CdId from codes where CdCode='$Module' limit 1","CdId");
    
    $PayResponseId = $OfflnPaymentRow['StuAdmPayResId'];
    $PayStat = $OfflnPaymentRow['StuAdmPaidStat'];
    $PayReconcileStat = $OfflnPaymentRow['StuAdmPayReconcileStat'];
    $InvNo = $OfflnPaymentRow['StuAdmPayRefNo'];
    $InvDate = $OfflnPaymentRow['StuAdmPayDate'];
    $UnivFeesAmnt = $OfflnPaymentRow['StuAdmPayAmnt'];
    $BnkName = $OfflnPaymentRow['StuAdmPayBankName'];
    $BrnName = $OfflnPaymentRow['StuAdmPayBankBranch'];
    $PayDt = $OfflnPaymentRow['StuAdmPayDate'];
    $PayMode = $OfflnPaymentRow['StuAdmPayMode'];
    $PayType = $OfflnPaymentRow['StuAdmPayType'];
    $PayRcpt = $OfflnPaymentRow['StuAdmPayRcpt'];
    $PayRcptFilePath="../uploads/OfflinePaymentReciept";
    if ($PayMode=='1') 
    {
        $Label = "Cheque";
    }
    elseif($PayMode=='3') 
    {
        $Label = "Demand Draft";
    }
    elseif($PayMode=='4') 
    {
        $Label = "Bank Challan";
    }

    if ($PayType=="1") //ONLINE Payment
    {
        $GetOnlPaymentDetails = "SELECT * from PaymentResponse where PaymentId='$PayResponseId' and PaymentStat='1' limit 1";
        $ResOnlPaymentDetails = fexecute($GetOnlPaymentDetails);
        $RowOnlPaymentDetails = farray_fetch($ResOnlPaymentDetails);
        $OnlPayStat = '1';
        $PaymentTxnNo = $RowOnlPaymentDetails['PaymentTxnNo'];///rand();
        $PaymentTxnId = $RowOnlPaymentDetails['PaymentTxnId'];///rand();
        $PaymentOrdId = $RowOnlPaymentDetails['PaymentOrdId'];///rand();
        $PaymentRefId = $RowOnlPaymentDetails['PaymentRefId'];///rand();
        $PaymentDate = $RowOnlPaymentDetails['PaymentDate'];///date('d-m-Y');
    }
    $BackUrl = "AdmFeesOfflinePaymentList.php?A=".base64_encode($StuSnNo)."&B=".base64_encode($ExmId)."&C=".base64_encode($StuFacId)."&D=".base64_encode($StuCoId)."&E=".base64_encode($FeeFormType);
}

if($PayStat==1)
{
    $PaymentStatus = "Paid";
}
if($OnlPayStat==1)
{
    $OnlPaymentStatus = "Paid";
}

if($_SESSION['CgId']!='') 
{
    $CgId=$_SESSION['CgId'];
}
else
{
    $CgId = $sel_college;
}
$CollegeName = get_val("select CgName from Colleges where CgId='$CgId' limit 1","CgName");
$CollegeCode = get_val("select CgCode from Colleges where CgId='$CgId' limit 1","CgCode");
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
                        <strong><?php echo $ModuleName ." ".$Label;?> - Reconciliation</strong>
                    </div>
                </div>
            </div>
            <div class="panel-body" style="background-color:#eeeeee;">
                <div class="row">
                    <input type="hidden" name="Module" id="Module" value="<?echo $Module;?>">
                    <input type="hidden" name="PayResponseId" id="PayResponseId" value="<?echo $PayResponseId;?>">
                    <div class="form-group col-md-2">
                        <label><?php echo $Label;?> No.<span style="color:red">*</span></label>
                        <input type="text" class="form-control input-sm" name="InvNo" id="InvNo" value="<?php echo $InvNo;?>" readonly/>
                    </div> 
                    <div class="form-group col-md-2">
                        <label><?php echo $Label;?> Date <span style="color:red">*</span></label>
                        <input type="text" class="form-control input-sm" name="InvDate" id="InvDate" value="<?php echo $InvDate;?>" readonly/>
                    </div> 
                    <div class="form-group col-md-2">
                        <label><?php echo $Label;?> Amount <span style="color:red">*</span></label>
                        <input type="text" class="form-control input-sm" name="UnivFeesAmnt" id="UnivFeesAmnt" value="<?php echo $UnivFeesAmnt;?>" readonly/>
                    </div> 
                </div>

            <?  if ($PayType=='1') //Online Payment
                {
            ?>
                    <div class="row">
                        <div class="form-group col-md-2">
                            <label>Payment Mode<span style="color:red">*</span></label>
                            <input type="text" class="form-control input-sm" name="" id="" value="Online" readonly/>
                        </div> 
                        <div class="form-group col-md-2">
                            <label>Transaction No <span style="color:red">*</span></label>
                            <input type="text" class="form-control input-sm" name="PaymentTxnNo" id="PaymentTxnNo" value="<?echo $PaymentTxnNo;?>" readonly/>
                        </div> 
                        <div class="form-group col-md-2">
                            <label>Payment Transaction Id.<span style="color:red">*</span></label>
                            <input type="text" class="form-control input-sm" name="PaymentTxnId" id="PaymentTxnId" value="<?php echo $PaymentTxnId;?>" readonly/>
                        </div> 
                        <!-- <div class="form-group col-md-2">
                            <label>Payment Ref Id.<span style="color:red">*</span></label>
                            <input type="text" class="form-control input-sm" name="PaymentRefId" id="PaymentRefId" value="<?php ///echo $PaymentRefId;?>" readonly/>
                        </div>  -->
                        <div class="form-group col-md-2">
                            <label>Payment Date <span style="color:red">*</span></label>
                            <input type="text" class="form-control input-sm" name="PaymentDate" id="PaymentDate" value="<?php echo $PaymentDate;?>" readonly/>
                        </div> 
                        <div class="form-group col-md-2">
                            <label>Payment Status <span style="color:red">*</span></label>
                            <input type="text" class="form-control input-sm" value="<?php echo $OnlPaymentStatus;?>" readonly/>
                        </div>
                    </div>
            <?
                }
            ?>
            <?  if ($PayType=='2') //Offline Payment
                {
                    if ($PayMode=="") 
                    {
            ?>
                    <div class="row">
                        <div class="form-group col-md-2">
                            <label>Payment Mode<span style="color:red">*</span></label>
                            <input type="text" class="form-control input-sm" name="" id="" value="Offline" readonly/>
                        </div>
                        <div class="form-group col-md-2">
                            <label>Challan No.<span style="color:red">*</span></label>
                            <input type="text" class="form-control input-sm" name="ChallanNo" id="ChallanNo" value="<?php echo $ChallanNo;?>" readonly/>
                        </div> 
                        <div class="form-group col-md-2">
                            <label>Challan Date <span style="color:red">*</span></label>
                            <input type="text" class="form-control input-sm" name="ChallanDate" id="ChallanDate" value="<?php echo $ChallanDate;?>" readonly/>
                        </div> 
                        <div class="form-group col-md-2">
                            <label>Ref ID / UTR <span style="color:red">*</span></label>
                            <input type="text" class="form-control input-sm" name="ChallanUtr" id="ChallanUtr" value="<?echo $ChallanUtr;?>" <?if($ChallanUtr!=''){ echo 'readonly';}?>/>
                        </div> 
                    </div>
               
                    <div class="row">
                        <div class="form-group col-md-2">
                            <label>Challan Receipt<span style="color:red">*</span></label>
                            <?if ($ChallanAckFile!=''){?>
                                <button type="button" class="open-AddBookDialog btn btn-success btn-sm" data-toggle="modal" data-target="#myModal" data-prod-id="<? echo $ChallanAckFile;?>" data-id="<? echo "../uploads/".$MasterType."/".$ChallanAckFile; ?>" title="View Challan Photo" style="width:100%;">View Challan Photo</button>
                            <?}?>
                        </div> 
                        <div class="form-group col-md-2">
                            <label>Challan Status <span style="color:red">*</span></label>
                            <input type="text" class="form-control input-sm" value="<?php echo $PaymentStatus;?>" readonly/>
                        </div>
                    </div>  
            
            <?
                    }
                    elseif ($PayMode!="") // 1-Cheque / 3-DemadDraft / 4-BankChallan's offline payment
                    {
            ?>
                <!-- <div class="panel-body" style="background-color:#eeeeee;"> -->
                    <div class="row">
                        <div class="form-group col-md-2">
                            <label>Payment Mode<span style="color:red">*</span></label>
                            <input type="text" class="form-control input-sm" name="" id="" value="<?echo $Label?>" readonly/>
                        </div>
                        <?
                        if ($PayMode!='4') 
                        {
                        ?>
                        <div class="form-group col-md-2">
                            <label>Bank Name<span style="color:red">*</span></label>
                            <input type="text" class="form-control input-sm" name="BnkName" id="BnkName" value="<?php echo $BnkName;?>" readonly/>
                        </div> 
                        <div class="form-group col-md-2">
                            <label>Branch Name<span style="color:red">*</span></label>
                            <input type="text" class="form-control input-sm" name="BrnName" id="BrnName" value="<?php echo $BrnName;?>" readonly/>
                        </div> 
                        <?
                        }
                        ?>
                        <div class="form-group col-md-2">
                            <label>Payment Paid Date <span style="color:red">*</span></label>
                            <input type="text" class="form-control input-sm" name="PayDt" id="PayDt" value="<?php echo $PayDt;?>" readonly/>
                        </div> 
                        <div class="form-group col-md-2">
                            <label>Payment Status <span style="color:red">*</span></label>
                            <input type="text" class="form-control input-sm" value="<?php echo $PaymentStatus;?>" readonly/>
                        </div>
                        <div class="form-group col-md-2">
                            <label>Payment Receipt<span style="color:red">*</span></label>
                            <?if ($PayRcpt!=''){?>
                                <button type="button" class="open-AddBookDialog btn btn-success btn-sm" data-toggle="modal" data-target="#myModal" data-prod-id="<? echo $PayRcpt;?>" data-id="<? echo $PayRcptFilePath."/".$PayRcpt; ?>" title="View Challan Photo" style="width:100%;">View Receipt</button>
                            <?}?>
                        </div>
                    </div> 
                <!-- </div> -->
            <?      }
                }
            ?>  
            </div>
            <div class="form-group col-md-1" id="hide-btn">
                <div style="margin-top:25px;">
                    <input class="btn btn-primary btn-sm" type="button" name="btn_reconcile" id="btn_reconcile" value="Reconcile" onclick ='ajax_combo3("AdmFeesPaymentReconcileSave.php","#AdmFeesPaymentReconcileForm","#SaveMsg","",".body_overlay","ReconcilePayment")' style="width:100%;"/>
                </div>
            </div>

            <div class="form-group col-md-1">
                <div style="margin-top:25px;">
                    <button style="width:100%;" class="btn btn-danger btn-sm" type="button" name="BtnBack" onclick="window.location.assign('<?php echo $BackUrl;?>');">Back</button>
                </div>
            </div>
       </div>
    </div>
    <div id="SaveMsg"></div>
    <input type="hidden" class="form-control input-sm" name="AdmFeesMasterId" value="<?echo $MasterId;?>">
    <input type="hidden" class="form-control input-sm" name="Type" value="<?echo $MasterType;?>">
    <input type="hidden" name="MandateInvId" id="MandateInvId" value="<?php echo $MandateInvId;?>">
    <div id="myModal" class="modal fade" role="dialog" style="padding:0px;">
        <div class="modal-dialog" style="left:auto !important; width:80% !important; height:70% !important; padding-top:0px;">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title"><p id="pTest" style="margin-bottom:0px;"></p></h4>
                </div>
                <div class="modal-body">
                    <embed scr="" id='show' frameborder="0" width="100%" height="100%"/>
                </div>
            </div>
        </div>
    </div>
</form>
<? 
    if($PayStat==1)
    {
?>
        <script type="text/javascript">
            $("#hide-btn").attr("style","display:block");
            $("#btn_reconcile").prop("disabled",false);
           /* $("#btn_reconcile").attr("Onclick",'ajax_combo3("AdmFeesPaymentReconcileSave.php","#AdmFeesPaymentReconcileForm","#SaveMsg","",".body_overlay","ReconcilePayment")');*/
        </script>
<?  
    }
    if($PayReconcileStat==1)
    {
?>
        <script type="text/javascript">
            $("#hide-btn").attr("style","display:block");
            $("#btn_reconcile").val("Reconciled");
            $("#btn_reconcile").prop("disabled",true);
            $("#btn_reconcile").prop("Onclick",'#');
        </script>
<?  
    }       
?>
<script>
$(document).on("click", ".open-AddBookDialog", function () {
    var path = $(this).data('id');
    var docname = $(this).data('prod-id');
    jQuery('embed#show').attr('src', path);
    $('p#pTest').text(docname)
});
</script>
</body>
</html>