<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");

$MasterId=base64_decode($_REQUEST['A']);
$MasterChallanType=base64_decode($_REQUEST['B']);
///$ChallanType=base64_decode($_REQUEST['C']);

if ($MasterChallanType=='Mandate') 
{
    $MandateSql ="SELECT * from AdmFeesMandate where  AdmFeesMandatId='$MasterId' and AdmFeesMandateChallanGenStat='1' and AdmFeesMandateGenStat='1' and AdmFeesMandateStat='1' and EntryStat='E'";
    $MandateRes = fexecute($MandateSql);
    $MandateRow = farray_fetch($MandateRes);

    $Module = $MandateRow['AdmFeesMandateModule'];
    $FeeFormType = get_val("SELECT CdId from codes where CdCode='$Module' and CdType='FormType' limit 1","CdId");
    $sel_session = $MandateRow['AdmFeesMandateSnNo'];
    $ExmId = $MandateRow['AdmFeesMandateExmId'];
    $EmId = $MandateRow['AdmFeesMandateEmId'];
    $EmName = GetEmName($EmId);

    $ChallanAckFile = $MandateRow['AdmFeesMandateChallanAckFile'];
    $ChallanUtr = $MandateRow['AdmFeesMandateChallanUtr'];
    $ChallanPayStat = $MandateRow['AdmFeesMandatePayStat'];
    $InvNo = $MandateRow['AdmFeesMandateNo'];
    $ExplodeAdmFeesMandateInv = array_filter(explode('|', $MandateRow['AdmFeesMandateInv']));
    $ImplodeAdmFeesMandateInv = "'".implode("','", $ExplodeAdmFeesMandateInv)."'";
    $MandateInv= $ImplodeAdmFeesMandateInv;
    $InvDate = $MandateRow['AdmFeesMandateDate'];
    $GenChallanUnivFeesAmnt = $MandateRow['AdmFeesMandateAmnt'];
    $ChallanNo = $MandateRow['AdmFeesMandateChallanNo'];
    $ChallanDate = date("d-m-Y", strtotime($MandateRow['AdmFeesMandateChallanDate']));

    $Label = "Mandate";
    $BackUrl ="AdmFeesMandateList.php?A=".base64_encode($FeeFormType)."&B=".base64_encode($sel_session)."&C=".base64_encode($ExmId);
}
elseif($MasterChallanType=='Invoice')
{
    $InvoiceSql ="SELECT * from AdmFeesInvoiceMaster where  AdmFeesInvMId='$MasterId' and AdmFeesInvGenStat='1' and AdmFeesInvStat='1' and EntryStat='E'  $InvoiceCondi";
    $InvoiceRes = fexecute($InvoiceSql);
    $InvoiceRow =farray_fetch($InvoiceRes);

    $Module = $InvoiceRow['AdmFeesInvModule'];
    $FeeFormType = get_val("SELECT CdId from codes where CdCode='$Module' and CdType='FormType' limit 1","CdId");
    $sel_session = $InvoiceRow['AdmFeesInvSnNo'];
    $ExmId = $InvoiceRow['AdmFeesInvExmId'];
    $EmId = $InvoiceRow['AdmFeesInvEmId'];
    $EmName = GetEmName($EmId);
    $StuCoId = get_val("SELECT CfCoId from Exams where EmId='$EmId' and EntryStat='1' limit 1","CfCoId");
    $StuBrId = get_val("SELECT CfBrId from Exams where EmId='$EmId' and EntryStat='1' limit 1","CfBrId");
    $StuFacId = get_val("SELECT CfFcId from  Courses where CfCoId ='$StuCoId' and EntryStat='1' limit 1","CfFcId");

    $ChallanAckFile = $InvoiceRow['AdmFeesInvChallanAckFile'];
    $ChallanUtr = $InvoiceRow['AdmFeesInvChallanUtr'];
    $ChallanPayStat = $InvoiceRow['AdmFeesInvPayStat'];
    $InvNo = $InvoiceRow['AdmFeesInvNo'];
    $InvDate = $InvoiceRow['AdmFeesInvDate'];
    $GenChallanUnivFeesAmnt = $InvoiceRow['AdmFeesInvAmnt'];
    $ChallanNo = $InvoiceRow['AdmFeesInvChallanNo'];
    $ChallanDate = date("d-m-Y", strtotime($InvoiceRow['AdmFeesInvChallanDate']));

    $Label = "Invoice";
    $BackUrl ="AdmFeesOnlineStudList.php?A=".base64_encode($FeeFormType)."&B=".base64_encode($sel_session)."&C=".base64_encode($ExmId)."&D=".base64_encode($StuFacId)."&E=".base64_encode($StuCoId)."&F=".base64_encode($StuBrId)."&G=".base64_encode($EmId);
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
<script>
    function UploadChallanAckFile(){
    $.ajax({
        url: "AdmFeesUpdateGenerateChallanSave.php?spcl_value=UpdateChallan",
        type: "POST",
        data:  new FormData(PayGenrateAdmFeesChallanForm),
        contentType: false,
        processData:false,
        beforeSend: function() {
            $(".body_overlay").show();
        },
        success: function(response) {
            $("#SaveMsg").html(response);
            $(".body_overlay").hide();
        }           
    });
}
</script>
</head>
<body>
<form method="post" name="PayGenrateAdmFeesChallanForm" id="PayGenrateAdmFeesChallanForm" autocomplete="off" class="form-group" action="">
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
                <div class="row">
                    <div class="form-group col-md-11" style="margin-bottom:0px;">
                        <strong>Update Generated <?php echo $Label;?> Challan</strong>
                    </div>
                </div>
            </div>
            <div class="panel-body" style="background-color:#eeeeee;">
                <div class="row">
                    <div class="form-group col-md-4">
                        <label><?php echo $Label;?> Desc</label>
                        <input type="text" class="form-control input-sm" value="<?php echo $Label;?> for <?php echo $CoName.'-'.$EmName;?>" readonly/>
                    </div>
                    <div class="form-group col-md-4">
                        <label>Institute / College Name</label>
                        <input type="text" class="form-control input-sm" value="<?php echo $CollegeName;?>" readonly/>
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
                        <label><?php echo $Label;?> No.<span style="color:red">*</span></label>
                        <input type="text" class="form-control input-sm" name="InvNo" id="InvNo" value="<?php echo $InvNo;?>" readonly/>
                    </div> 
                    <div class="form-group col-md-2">
                        <label><?php echo $Label;?> Date <span style="color:red">*</span></label>
                        <input type="text" class="form-control input-sm" name="InvDate" id="InvDate" value="<?php echo $InvDate;?>" readonly/>
                    </div> 
                    <div class="form-group col-md-2">
                        <label><?php echo $Label;?> Amount <span style="color:red">*</span></label>
                        <input type="text" class="form-control input-sm" name="GenChallanUnivFeesAmnt" id="GenChallanUnivFeesAmnt" value="<?php echo $GenChallanUnivFeesAmnt;?>" readonly/>
                    </div> 
                    <div class="form-group col-md-2">
                        <label>Ref ID / UTR <span style="color:red">*</span></label>
                        <input type="text" class="form-control input-sm" name="ChallanUtr" id="ChallanUtr" value="<?echo $ChallanUtr;?>" <?if($ChallanUtr!=''){ echo 'readonly';}?>/>
                    </div> 
                    <div class="form-group col-md-2">
                        <label>Challan Receipt <span style="color:red">*</span></label>
                        <?if ($ChallanAckFile=='') {?>
                            <input type="file" class="form-control input-sm" name="ChallanAckFile" id="ChallanAckFile" value="<?echo $ChallanAckFile;?>" />
                        <?
                        }
                        else
                        {
                        ?>  
                        <button type="button" class="open-AddBookDialog btn btn-success btn-sm" data-toggle="modal" data-target="#myModal" data-prod-id="<? echo "Challan Photo";?>" data-id="<? echo "../uploads/".$MasterChallanType."/".$ChallanAckFile; ?>" title="View Challan Photo" style="width:100%;">View Challan Photo</button>
                        <?}?>
                    </div> 
                    <?php
                        if($ChallanPayStat==1)
                        {
                            $ChallanPaymentStatus = "Paid";
                            $OnClick='#';
                        }
                        elseif($ChallanPayStat==0)
                        {
                            $ChallanPaymentStatus= "Not Paid" ;
                            //$OnClick = 'ajax_combo3("AdmFeesUpdateGenerateChallanSave.php","#PayGenrateAdmFeesChallanForm","#SaveMsg","",".body_overlay","PayChallanFees")';
                            $OnClick = 'return UploadChallanAckFile()';
                        }
                    ?>
                    <div class="form-group col-md-2">
                        <label>Challan Status <span style="color:red">*</span></label>
                        <input type="text" class="form-control input-sm" value="<?php echo $ChallanPaymentStatus;?>" readonly/>
                    </div>
                    <div class="form-group col-md-2" id="hide-btn">
                        <div  style="margin-top: 25px;">
                            <input style="width:100%;" class="btn btn-primary btn-sm" type="button" name="btn_save_challan" id="btn_save_challan" value="Save <?php echo $MasterChallanType;?> Challan Details" onclick='<?echo $OnClick;?>'/>
                        </div>
                    </div>
                    <div class="form-group col-md-1">
                        <div style="margin-top:25px;">
                            <?
                            ///$BackUrl = "AdmFeesChallanList.php?A=".base64_encode($ChallanType)."&B=".base64_encode($sel_session)."&C=".base64_encode($ExmId);
                            ?>
                            <button style="width:100%;" class="btn btn-danger btn-sm" type="button" name="BtnBack" onclick="window.location.assign('<?php echo $BackUrl;?>');">Back</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div id="SaveMsg"></div>
    <input type="hidden" class="form-control input-sm" name="MasterId" value="<?echo $MasterId;?>">
    <input type="hidden" class="form-control input-sm" name="ChallanType" value="<?echo $MasterChallanType;?>">
    <input type="hidden" name="MandateInv" id="MandateInv" value="<?php echo $MandateInv;?>">
    <input type="hidden" name="PayModule" id="PayModule" value="<?php echo $Module;?>">
    <input type="hidden" name="SnNo" id="SnNo" value="<?php echo $sel_session;?>">
    <input type="hidden" name="ExmId" id="ExmId" value="<?php echo $ExmId;?>">
    <input type="hidden" name="EmId" id="EmId" value="<?php echo $EmId;?>">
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
    if($ChallanPayStat==1)
    {
?>
        <script type="text/javascript">
            $("#hide-btn").attr("style","display:none");
            $("#btn_save_challan").prop("disabled",true);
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