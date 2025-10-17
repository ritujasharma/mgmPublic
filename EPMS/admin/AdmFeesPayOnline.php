<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$CgId=$_SESSION['CgId'];
$CfFcId=$_SESSION['CfFcId'];

$MasterId = base64_decode($_REQUEST['A']);
$MasterType = base64_decode($_REQUEST['B']);

if ($MasterType=='Mandate') 
{
    $GetMandateMasterSql = "SELECT * from AdmFeesMandate where AdmFeesMandatId='$MasterId' and AdmFeesMandateGenStat='1' and AdmFeesMandateStat='1' and EntryStat='E' limit 1";
    $ResMandateMasterSql = fexecute($GetMandateMasterSql);
    $RowMandateMasterSql = farray_fetch($ResMandateMasterSql);

    $EmId = "0";
    $SnNo = $RowMandateMasterSql['AdmFeesMandateSnNo'];
    $ExmId = $RowMandateMasterSql['AdmFeesMandateExmId'];
    $CgId = $RowMandateMasterSql['AdmFeesMandateCgId'];
    $InvDate = date("d-m-Y", strtotime($RowMandateMasterSql['AdmFeesMandateDate']));
    $InvNo = $RowMandateMasterSql['AdmFeesMandateNo'];
    //echo $MandateInv = $RowMandateMasterSql['AdmFeesMandateInv'];
    $ExplodeAdmFeesMandateInv = array_filter(explode('|', $RowMandateMasterSql['AdmFeesMandateInv']));
    $ImplodeAdmFeesMandateInv = "'".implode("','", $ExplodeAdmFeesMandateInv)."'";
    $MandateInv= $ImplodeAdmFeesMandateInv;

    $ExplodeAdmFeesMandateInvId = array_filter(explode('|', $RowMandateMasterSql['AdmFeesMandateInvId']));
    $ImplodeAdmFeesMandateInvId = "'".implode("','", $ExplodeAdmFeesMandateInvId)."'";
    $MandateInvId= $ImplodeAdmFeesMandateInvId;

    $Module = $RowMandateMasterSql['AdmFeesMandateModule'];
    $FeeFormType = get_val("SELECT CdId from codes where CdCode='$Module' and CdType='FormType' limit 1","CdId");
    $InvAmnt = $RowMandateMasterSql['AdmFeesMandateAmnt'];
    $PayStat = $RowMandateMasterSql['AdmFeesMandatePayStat'];
       
    $Label = "Mandate"; 
    $BackUrl ="AdmFeesMandateList.php?A=".base64_encode($FeeFormType)."&B=".base64_encode($SnNo)."&C=".base64_encode($ExmId);
}
elseif($MasterType=='Invoice')
{
    $GetInvMasterSql = "SELECT * from AdmFeesInvoiceMaster where AdmFeesInvMId='$MasterId' and AdmFeesInvGenStat='1' and AdmFeesInvStat='1' and EntryStat='E' limit 1";
    $ResInvMasterSql = fexecute($GetInvMasterSql);
    $RowInvMasterSql = farray_fetch($ResInvMasterSql);

    $SnNo = $RowInvMasterSql['AdmFeesInvSnNo'];
    $ExmId = $RowInvMasterSql['AdmFeesInvExmId'];
    $EmId = $RowInvMasterSql['AdmFeesInvEmId'];
    $EmName = GetEmName($EmId);
    $StuCoId = get_val("SELECT CfCoId from Exams where EmId='$EmId' and EntryStat='1' limit 1","CfCoId");
    $CoName=GetMasterName("Courses",$StuCoId);
    $StuBrId = get_val("SELECT CfBrId from Exams where EmId='$EmId' and EntryStat='1' limit 1","CfBrId");
    $StuFacId = get_val("SELECT CfFcId from  Courses where CfCoId ='$StuCoId' and EntryStat='1' limit 1","CfFcId");
    $CgId = $RowInvMasterSql['AdmFeesInvCgId'];
    $InvDate = date("d-m-Y", strtotime($RowInvMasterSql['AdmFeesInvDate']));
    $InvNo = $RowInvMasterSql['AdmFeesInvNo'];
    $Module = $RowInvMasterSql['AdmFeesInvModule'];
    $FeeFormType = get_val("SELECT CdId from codes where CdCode='$Module' and CdType='FormType' limit 1","CdId");
    $InvAmnt = $RowInvMasterSql['AdmFeesInvAmnt'];
    $PayStat = $RowInvMasterSql['AdmFeesInvPayStat'];   

    $Label = "Invoice";
    $BackUrl ="AdmFeesOnlineStudList.php?A=".base64_encode($FeeFormType)."&B=".base64_encode($SnNo)."&C=".base64_encode($ExmId)."&D=".base64_encode($StuFacId)."&E=".base64_encode($StuCoId)."&F=".base64_encode($StuBrId)."&G=".base64_encode($EmId);
}
elseif($MasterType=='TCLC')
{
    $GetTcLcMasterSql = "SELECT * from TcLcMaster where TcLcId='$MasterId' and TcLcStat='1' and EntryStat='E' limit 1";
    $ResTcLcMasterSql = fexecute($GetTcLcMasterSql);
    $RowTcLcMasterSql = farray_fetch($ResTcLcMasterSql);

    $StuUniqId = $RowTcLcMasterSql['StuUniqId'];
    $StuId = $RowTcLcMasterSql['StuId'];
    $Caste = get_val("select Caste icrregnforms where uniq_id='$StuUniqId' and StuId='$StuId' limit 1","Caste");
    $EmId = $RowTcLcMasterSql['StuEmId'];
    $EmName = GetEmName($EmId);
    $StuFacId = $RowTcLcMasterSql['StuFacId'];
    $StuBrId = $RowTcLcMasterSql['StuBrId'];
    $StuCoId = $RowTcLcMasterSql['StuCoId'];
    $CoName=GetMasterName("Courses",$StuCoId);
    $CgId = $RowTcLcMasterSql['StuSrcCgId'];
    $DestCgId = $RowTcLcMasterSql['StuDestCgId'];
    $InvDate = date("d-m-Y");
    
    $InvNo = $RowTcLcMasterSql['TcLcReqNo'];
    $TcLcMode = $RowTcLcMasterSql['TcLcMode'];
    $Module = get_val("select CdCode from codes where CdType='TcLc' and CdId='$TcLcMode' limit 1","CdCode");
    $InvAmnt = get_val("select TcLcFees from TcLcFeesMaster where TcLcType='$TcLcMode' and TcLcFeeStat='1' limit 1","TcLcFees");

    $PayStat = get_val("select PaymentStat from PaymentResponse where Module='$Module' and UniqId='$StuUniqId' and ShId='$DestCgId' limit 1","PaymentStat");   

    $Label = get_val("select CdDesc from codes where CdType='TcLc' and CdId='$TcLcMode' limit 1","CdDesc");
    $BackUrl ="ApplyTcLc.php?A=".base64_encode($TcLcMode)."&B=".base64_encode($StuFacId)."&C=".base64_encode($StuCoId)."&D=".base64_encode($StuBrId)."&E=".base64_encode($StuEmId);
}             

if($_SESSION['CgId']!='') 
{
    $CgId=$_SESSION['CgId'];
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
    label{font-size: 12px!important;}
    .body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
    .body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
</head>
<body>
<form method="post" name="AdmFeesPayOnlineForm" id="AdmFeesPayOnlineForm" autocomplete="off" class="form-group">
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
                <div class="row">
                    <div class="form-group col-md-11" style="margin-bottom:0px;">
                        <strong>Pay Online <?php echo $Label;?> Fees</strong>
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
                        <label><?php echo $Label;?> Number</label>
                        <input type="text" class="form-control input-sm" name="InvNo" value="<?php echo $InvNo;?>" readonly/>
                    </div> 
                    <div class="form-group col-md-2">
                        <label><?php echo $Label;?> Date </label>
                        <input type="text" class="form-control input-sm" name="InvDate" value="<?php echo $InvDate;?>" readonly/>
                    </div> 
                </div>
                <div class="row">  
                    <div class="form-group col-md-2">
                        <label><?php echo $Label;?> Amount </label>
                        <input type="text" class="form-control input-sm" name="InvAmnt" value="<?php echo $InvAmnt;?>" readonly/>
                    </div> 
                    <?php
                        if($PayStat==1)
                        {
                            $PaymentStatus = "Paid";
                            $OnClick='#';
                        }
                        elseif($PayStat==0)
                        {
                            $PaymentStatus= "Not Paid" ;

                            $Amount=$InvAmnt;
                            $PaymentBillNo=$InvNo;

                            $ArrPayInfoHeaders=["Module", "PaymentAmnt", "SnNo", "ExmId", "EmId", "UniqId" , "StuId","PaymentBillNo","MasterType","MasterId","MandateInv"];
                            $ArrPayInfoValues=[$Module, $Amount, $SnNo, $ExmId, $EmId,$StuUniqId,$StuId,$PaymentBillNo,$MasterType,$MasterId,$MandateInvId];

                            $StrPayInfoHeaders=implode("*", $ArrPayInfoHeaders);
                            $StrPayInfoValues=implode("*", $ArrPayInfoValues);

                            $ArrPayInfo=[$StrPayInfoHeaders, $StrPayInfoValues];
                            $StrPayInfo=implode("^", $ArrPayInfo);

                            $OnClick = "../MOPG/PayRequest.php?A=".base64_encode($StrPayInfo);
                            ///$OnClick = "../CampusOnlinePayment/PaymentCode1/dataFrom_old.php?A=".base64_encode($StrPayInfo);
                            ///$OnClick = 'ajax_combo3("AdmFeesPayOnlineSave.php","#AdmFeesPayOnlineForm","#SaveMsg","",".body_overlay","PayOnlineFees")';
                        }
                    ?>
                    <div class="form-group col-md-2">
                        <label><?php echo $Label;?> Status </label>
                        <input type="text" class="form-control input-sm" value="<?php echo $PaymentStatus;?>" readonly/>
                    </div>
                    <div class="form-group col-md-1" style="margin-top: 25px;">
                        <!-- <input class="btn btn-primary btn-sm" type="button" name="btn_pay_fees" id="btn_pay_fees" value="Pay Online" onclick='<?//echo $OnClick;?>'/> -->
                        <a class="btn btn-primary btn-sm" name="btn_pay_fees" id="btn_pay_fees" href="<?echo $OnClick;?>">Pay Online</a>
                    </div>
					
                    <div class="form-group col-md-1">
                        <div style="margin-top:25px;">
                            <button style="width:100%;" class="btn btn-danger btn-sm" type="button" name="BtnBack" onclick="window.location.assign('<?php echo $BackUrl;?>');">Back</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <input type="hidden" class="form-control input-sm" name="MasterId" value="<?echo $MasterId;?>">
    <input type="hidden" class="form-control input-sm" name="MasterType" value="<?echo $MasterType;?>">
    <input type="hidden" class="form-control input-sm" name="MandateInv" value="<?echo $MandateInvId;?>">
    <input type="hidden" class="form-control input-sm" name="PayModule" value="<?echo $Module;?>">
    <input type="hidden" class="form-control input-sm" name="StuUniqId" value="<?echo $StuUniqId;?>">
    <input type="hidden" class="form-control input-sm" name="StuId" value="<?echo $StuId;?>">
    <input type="hidden" class="form-control input-sm" name="SnNo" value="<?echo $SnNo;?>">
    <input type="hidden" class="form-control input-sm" name="ExmId" value="<?echo $ExmId;?>">
    <input type="hidden" class="form-control input-sm" name="EmId" value="<?echo $EmId;?>">
    <div id="SaveMsg"></div>
</form>
<?
    if($PayStat==1)
    {
?>
        <script type="text/javascript">
            $("#btn_pay_fees").val("Paid");
            $("#btn_pay_fees").attr("disabled","disable");
        </script>
<?  
    }
?>
</body>
</html>