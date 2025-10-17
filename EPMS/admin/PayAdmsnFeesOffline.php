<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
extract($_POST);
//$StuCetId=$_REQUEST['StuCetId'];

$SqlAllotMaster="select AllotId, CgId, CfCoId, CfBrId, CgCoBrKey, PrefNo, AllotQuotaId, AllotQChildId, AllotCapId, PayStat from CtCetAllotMaster where StuUniqId='$StuUniqId' and AllotStat='A' limit 1";
$ResAllotMaster=fexecute($SqlAllotMaster);
$GetAllotMaster=farray_fetch($ResAllotMaster);
extract($GetAllotMaster);
if($CgId!='')
{
    $SqlPersonal="select StuSnNo, StuId, StuFirstNameEng, StuMidNameEng, StuLastNameEng, StuMothNameEng, StuGender, StuBirthDate from TabStuPersonal where StuUniqId='$StuUniqId' limit 1";
    $ResPersonal=fexecute($SqlPersonal);
    $GetPersonal=farray_fetch($ResPersonal);
    extract($GetPersonal);
    $SnSrNo=GetSnSrNo($StuSnNo);

    $SqlColleges="select CgName, CfCgWeb, CfCgPrinContact from Colleges where CgId='$CgId' limit 1";
    $ResColleges=fexecute($SqlColleges);
    $GetColleges=farray_fetch($ResColleges);
    extract($GetColleges);

    $CoName=get_val("select CoName from Courses where CfCoId='$CfCoId' limit 1","CoName");
    $BrName=get_val("select branch_name from branch where CfBrId='$CfBrId' limit 1","branch_name");
    $QuotaName=get_val("select QuotaName from CtAdmsnQuota where QuotaId='$AllotQuotaId' limit 1","QuotaName");
    $AdmCate=get_val("select CandidateCateName from CtAdmsnQuotaChild where QuotaId='$AllotQuotaId' and CandidateCateId='$AllotQChildId' limit 1","CandidateCateName");

    $EmId=get_val("select EmId from Exams where CfCoId='$CfCoId' and CfBrId='$CfBrId' and EmSrNo='1' limit 1","EmId");
}
$StuPayAmount="47500";

if($PayStat!='N')
{
    //$StuPayFile,StuPayAmount,StuPayNo,StuPayDate
    $SqlPayInfo="select PaymentAmnt, PaymentMode, PaymentDate, PaymentRcpt, PaymentOrdId from PaymentResponse where UniqId='$StuUniqId' and EmId='$EmId' and Module='AF'";
    $ResPayInfo=fexecute($SqlPayInfo);
    $GetPayInfo=farray_fetch($ResPayInfo);
    extract($GetPayInfo);
    $StuPayFile=$PaymentRcpt;
    $StuPayAmount=$PaymentAmnt;
    $StuPayMode=$PaymentMode;
    $StuPayNo=$PaymentOrdId;
    $StuPayDate=$PaymentDate;
}
?>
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
<script>
function InsChallanDetails(){
    $.ajax({
        url: "PayAdmsnFeesOfflineSave.php?spcl_value=SaveExamFormPayment",
        type: "POST",
        data:  new FormData(ExamFormPayment),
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

function UpdChallanDetails()
{
	ajax_combo3("ExamFormPaymentSave.php","#ExamFormPayment","#SaveMsg","",".body_overlay","UpdateExamFormPayment");
}
</script>
</head>
<body>
<form method="post" name="ExamFormPayment" id="ExamFormPayment" autocomplete="off" class="form-group">
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Admission Payment</strong></div>
            <div class="panel-body" style="background-color:#eeeeee;">
                <div class="row">
                    <div class="form-group col-md-7">
                        <label>College Name</label>
                        <input type="name" name="StuCgName" id="StuCgName" class="form-control input-sm" value="<?echo $CgName;?>" / readonly>
                    </div>
                    <div class="form-group col-md-5">
                        <label>Course Name</label>
                        <input type="name" name="StuCoName" id="StuCoName" class="form-control input-sm" value="<?echo $CoName." ".$BrName;?>" / readonly>
                    </div>
                    <div class="form-group col-md-4">
                        <label>Alloted Quota Name</label>
                        <input type="name" name="StuQtName" id="StuQtName" class="form-control input-sm" value="<?echo $QuotaName;?>" / readonly>
                    </div>
                    <div class="form-group col-md-4">
                        <label>Alloted Category</label>
                        <input type="name" name="StuQtName" id="StuQtName" class="form-control input-sm" value="<?echo $AdmCate;?>" / readonly>
                    </div>
                    <div class="form-group col-md-2">
                        <label>Alloted Cap Round No.</label>
                        <input type="name" name="StuQtName" id="StuQtName" class="form-control input-sm" value="<?echo $AllotCapId;?>" / readonly>
                    </div>
                    <div class="form-group col-md-2">
                        <label>Alloted Preference No.</label>
                        <input type="name" name="StuQtName" id="StuQtName" class="form-control input-sm" value="<?echo $PrefNo;?>" / readonly>
                    </div>
                    <div class="form-group col-md-3">
                    <? SelectCodes("","","form-control input-sm","StuPayMode",'',$compl,"Payment Mode","PayModeOf"); ?>
                    </div>
                    <div class="form-group col-md-2">
                        <label>Payment Date</label>
                        <input type="date" name="StuPayDate" id="StuPayDate" class="form-control input-sm" value="<?echo $StuPayDate;?>" <?echo $ReadOnly;?> />
                    </div>
                    <div class="form-group col-md-2">
                        <label>Cheque / DD Number</label>
                        <input type="text" name="StuPayNo" id="StuPayNo" class="form-control input-sm" value="<?echo $StuPayNo;?>" <?//echo $ReadOnly;?> />
                    </div>
                    <div class="form-group col-md-2">
                        <label>Amount</label>
                        <input type="number" name="StuPayAmount" id="StuPayAmount" class="form-control input-sm" value="<?echo $StuPayAmount;?>" readonly /> <?//echo $amount;?> <?//echo $ReadOnly;?>
                    </div>
                    <div class="form-group col-md-3">
                    <?
                        if($StuPayFile=="")
                        {
                    ?>
                        <label>Acknowledgement Receipt</label>
                        <input type="file" name="StuPayFile" id="StuPayFile" class="form-control input-sm" value="<? echo $StuPayFile;?>"  <?echo $Disabled;?> />
                    <?
                        }
                        else
                        {
                    ?>
                        <div style="margin-top:25px;">
                            <button type="button" class="open-AddBookDialog btn btn-success btn-sm" data-toggle="modal" data-target="#myModal" data-prod-id="<? echo "Challan Photo";?>" data-id="<? echo "../uploads/".$StuUniqId."/".$StuPayFile; ?>" title="View Challan Photo" style="width:100%;">View Challan Photo</button>
                        </div>
                    <?
                        }
                    ?>
                        
                    </div>
                </div>
            </div>
        </div>
        <?
        if($PayStat=='N')
        {
            ?>
            <div class="form-group col-md-2" id="SaveBtnOff">
            <div style="margin-top:25px;">  
                <input class="btn btn-primary btn-sm" type="button" name="btn_save_off" id="btn_save_off" value="Pay Fees Offfline" onclick='return InsChallanDetails();' style="width:100%;"/>
            </div>
            </div>
            <div class="form-group col-md-2" id="SaveBtnOn">
            <div style="margin-top:25px;">  
                <input class="btn btn-primary btn-sm" type="button" name="btn_save_on" id="btn_save_on" value="Pay Fees Online" onclick='return InsChallanDetails();' style="width:100%;"/>
            </div>
        </div>
            <?
        }
        ?>
        <div class="form-group col-md-1">
            <div style="margin-top:25px;">
                <button style="width:100%;" class="btn btn-danger btn-sm" type="button" name="BtnBack" onclick="window.location.assign('stu_home.php');">Back</button>
            </div>
        </div>

        <div id="SaveMsg"></div>
    </div>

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
    <input type="hidden" name="StuCetId" id="StuCetId" value="<? echo $StuCetId; ?>">
    <input type="hidden" name="StuEmId" id="StuEmId" value="<? echo $EmId; ?>">
    <input type="hidden" name="AllotId" id="AllotId" value="<? echo $AllotId; ?>">
    <input type="hidden" name="StuSnNo" id="StuSnNo" value="<? echo $StuSnNo; ?>">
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