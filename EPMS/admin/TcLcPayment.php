<?
$ShowHeader='1';
$ShowFooter='1';
require("../shared/shared_files.php");
extract($_POST);
$login_id=$_SESSION['login_id'];
$sturoleid=$_SESSION['sturoleid'];
$uniq_id=$_SESSION['uniq_id'];
$RgNo=$_SESSION['RgNo'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d');
$TcLcId=base64_decode($_REQUEST['A']); 

//TcLcMaster data
$SqlTcLc="select * from TcLcMaster where TcLcId='$TcLcId' limit 1";
$ResTcLc=fexecute($SqlTcLc);
$DataRes=farray_fetch($ResTcLc);
extract($DataRes);
$SnName=GetSnName($StuSnNo);
$StuExm=GetEmName($StuEmId);
$TcLcCode=get_val("select CdCode from codes where CdId='$TcLcMode' and CdType='TcLc' limit 1","CdCode");
$ReqFor=get_val("select CdDesc from codes where CdId='$TcLcMode' and CdType='TcLc' limit 1","CdDesc");
$FacultyName=get_val("select FcDesc from Faculty where CfFacId='$StuFacId' limit 1","FcDesc");
$CourseName=get_val("select CoName from Courses where CfCoId='$StuCoId' limit 1","CoName");
$BranchName=get_val("select branch_name from branch where CfBrId='$StuBrId' limit 1","branch_name");
////ends here///

//Payment Response Data
$SqlPaymentResponse="select * from PaymentResponse where Module='$TcLcCode' and SnNo='$StuSnNo' and EmId='$StuEmId' and ShId='$StuDestCgId' and UniqId='$uniq_id' and StuId='$StuId' and PaymentBillNo='$TcLcReqNo' and PaymentStat='1' limit 1";
$ResPaymentResponse=fexecute($SqlPaymentResponse);
$DataPaymentResponse=farray_fetch($ResPaymentResponse);
extract($DataPaymentResponse);
$ReadOnly="";
$Disabled="";
if($PaymentTime!='')
{
	$PaymentTime = strtotime($PaymentTime);
	$PaymentTime = date("Y-m-d", $PaymentTime);
}

if($PaymentId!="")
{
    $ReadOnly="readonly";
    $Disabled="disabled";
}

$Mode="Add";
if($PaymentRcpt!="")
{
    $Mode="View";
}
///ends here///
$SnSrNo=GetSnSrNo($StuSnNo);
//$TcLcFeeLvl=1;
$CatId=get_val("select StuConstiCate from TabStuReservation where StuUniqId='$uniq_id' and StuId='$StuId' and StuStat='1' and EntryStat='E' limit 1","StuConstiCate");
if($CatId==''){ $CatId='2'; } // If No Category Found Then Bydefault OPEN Category...
//$amount=get_val("select TcLcFees from TcLcFeesMaster where TcLcType='$TcLcMode' and SnSrNo<='$SnSrNo' and TcLcFeeLvl='$TcLcFeeLvl' and CatId='$CatId' and TcLcFeeStat='1' and EntryStat='E' limit 1","TcLcFees");

$amount=get_val("select TcLcFees from TcLcFeesMaster where TcLcType='$TcLcMode' and SnSrNo<='$SnSrNo'  and CatId='$CatId' and TcLcFeeStat='1' and EntryStat='E' ORDER BY  TcLcFeeId DESC  limit 1","TcLcFees");

$BackUrl ="ApplyTcLc.php?A=".base64_encode($StuId)."&B=".base64_encode($TcLcMode)."&C=".base64_encode($StuFacId)."&D=".base64_encode($StuCoId)."&E=".base64_encode($StuBrId)."&F=".base64_encode($StuEmId);
?>
<!DOCTYPE html>
<html>
<head>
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
<link rel="stylesheet" href="../css/styles.css">
<script src="../js/choosen.js"></script>
<script>
    function UploadTcLc(){
    $.ajax({
        url: "TcLcPaymentSave.php?spcl_value=SaveFees",
        type: "POST",
        data:  new FormData(TclcPayform),
        contentType: false,
        processData:false,
        beforeSend: function() {
			$(".body_overlay").show();
		},
		success: function(response) {
			$("#SaveMsg").html(response);
			$(".body_overlay").hide();
            //ajax_combo3("ExamFormPaymentSave.php","#ExamFormPayment","#SaveMsg","",".body_overlay","SaveExamFormPayment");
		}	        
    });
}
</script>
</head>
<body>
<form method="post" name="TclcPayform" id="TclcPayform" autocomplete="off" class="form-group">
<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
        <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>TC | LC | MC Payment Details</strong></div>
        <div class="panel-body" style="background-color:#eeeeee;">
            <div class="row">
                <div class="form-group col-md-2">
                    <label>Academic Year<span style="color:red">*</span></label>
                    <input type="text" class="form-control input-sm" value="<?echo $SnName;?>" readonly/>
                </div>
                <div class="form-group col-md-2">
                    <label>Request For<span style="color:red">*</span></label>
                    <input type="text" class="form-control input-sm" id="ReqFor" value="<?echo $ReqFor;?>" readonly/>
                </div>

                <div class="form-group col-md-2">
                    <label>Faculty<span style="color:red">*</span></label>
                    <input type="text" class="form-control input-sm" value="<?echo $FacultyName;?>" readonly/>
                </div>

                <div class="form-group col-md-2">
                    <label>Course<span style="color:red">*</span></label>
                    <input type="text" class="form-control input-sm" value="<?echo $CourseName;?>" readonly/>
                </div>

                <div class="form-group col-md-2">
                    <label>Branch<span style="color:red">*</span></label>
                    <input type="text" class="form-control input-sm" value="<?echo $BranchName;?>" readonly/>
                </div>

                <div class="form-group col-md-2">
                    <label>Exam<span style="color:red">*</span></label>
                    <input type="text" class="form-control input-sm" value="<?echo $StuExm;?>" readonly/>
                </div>
            </div>
            <div class="row">
                <div class="form-group col-md-2">
                    <label>Payment Date<span style="color:red">*</span></label>
                    <input type="date" name="PaymentDate" id="PaymentDate" class="form-control input-sm" value="<?echo $PaymentDate;?>" <?echo $ReadOnly;?> />
                </div>

                <div class="form-group col-md-2">
                    <label>Number(Cheque/DD)<span style="color:red">*</span></label>
                    <input type="text" name="PaymentOrdId" id="PaymentOrdId" class="form-control input-sm" value="<?echo $PaymentOrdId;?>" <?//echo $ReadOnly;?> />
                </div>

                <div class="form-group col-md-2">
                    <label>Amount<span style="color:red">*</span></label>
                    <input type="number" name="amount" id="amount" class="form-control input-sm" value="<?echo $amount;?>" readonly />
                </div>

                <!-- <div class="form-group col-md-2">
                    <label>Upload File</label>
                    <input type="file" name="PaymentRcpt" id="PaymentRcpt" class="form-control input-sm">
                </div> -->
				
				<div class="form-group col-md-3">
                    <?
                        if($Mode=="Add")
                        {
                    ?>
                        <label>Acknowledgement Receipt photo<span style="color:red">*</span></label>
                        <input type="file" name="PaymentRcpt" id="PaymentRcpt" class="form-control input-sm" value="<?echo $PaymentRcpt;?>"  <?echo $Disabled;?> />
                    <?
                        }
                        elseif($Mode=="View")
                        {
                    ?>
                        <div style="margin-top:25px;">
                            <button type="button" class="open-AddBookDialog btn btn-success btn-sm" data-toggle="modal" data-target="#myModal" data-prod-id="<? echo "Challan Photo";?>" data-id="<? echo "../uploads/".$uniq_id."/".$PaymentRcpt; ?>" title="View Challan Photo" style="width:100%;">View Challan Photo</button>
                           
                            <!-- <input class="btn btn-success btn-sm" type="button" name="btn_viewchallan" id="btn_viewchallan" value="View Challan Photo" style="width:100%;" /> -->
                        </div>
                    <?
                        }
                        $disabled="";
                        if($amount=='')
                        {
                            $disabled="disabled";
                        }
                    ?>  
				</div>

                <?
            if($PaymentId=="")
            {
        ?>
            <div class="form-group col-md-1" id="SaveBtn">
                <div style="margin-top:25px;">  
                    <input class="btn btn-primary btn-sm" type="button" name="btn_save" id="btn_save" value="Save" onclick='return UploadTcLc();' style="width:100%;" <?echo $disabled;?>/>
                </div>
            </div>
        <?
            }?>
			
			<div class="form-group col-md-1">
                <div style="margin-top:25px;">
                    <button style="width:100%;" class="btn btn-danger btn-sm" type="button" name="BtnBack" onclick="window.location.assign('<?php echo $BackUrl;?>');">Back</button>
                </div>
            </div>
            </div>
        </div>
        </div>
    </div>
    <input type="hidden" name="TcLcId" id="TcLcId" value="<?php echo $TcLcId;?>">
    <input type="hidden" name="StuSnNo" id="StuSnNo" value="<?php echo $StuSnNo;?>">
    <input type="hidden" name="StuEmId" id="StuEmId" value="<?php echo $StuEmId;?>">
    <input type="hidden" name="StuFacId" id="StuFacId" value="<?php echo $StuFacId;?>">
    <input type="hidden" name="StuCoId" id="StuCoId" value="<?php echo $StuCoId;?>">
    <input type="hidden" name="StuBrId" id="StuBrId" value="<?php echo $StuBrId;?>">
    <div id="SaveMsg"></div>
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