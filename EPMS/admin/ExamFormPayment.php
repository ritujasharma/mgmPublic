<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
$sturoleid=$_SESSION['sturoleid'];
$uniq_id=$_SESSION['uniq_id'];
$RgNo=$_SESSION['RgNo'];

date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d');
$ElgId=base64_decode($_REQUEST['A']);
$EfId=base64_decode($_REQUEST['B']);

if($ElgId!="" and $EfId=="")
{
    // For Student Login...
    $WrkFlwElgStud=GetWrkFlwElgStud($ElgId, "1");
    foreach($WrkFlwElgStud as $Index => $Value)
    {
        $SnNo=$Value['SnNo'];
        $ExmId=$Value['ExmId'];
        $EmId=$Value['EmId'];
        $CgId=$Value['CgId'];
        $AfId=$Value['AfId'];
        $RgNo=$Value['RgNo'];
        $Extra1=$Value['Extra1'];
    }
    $EfId=GetInsExamForm($SnNo, $ExmId, $EmId, $CgId, $RgNo, $AfId, '1', $Extra1);
	$EfAprEsId=get_val("select EfAprEsId from ExamForms where EfId='$EfId' limit 1","EfAprEsId");
    $ShId=GetShId($SnNo,$ExmId,$EmId);
}
elseif($ElgId=="" and $EfId!="")
{
    // For Admin Login...
    $SqlExamForms="select SnNo, ExmId, EfEmId, EfRgId, EfShId from ExamForms where EfId='$EfId' limit 1";
    $ResExamForms=fexecute($SqlExamForms);
    $DataExamForms=farray_fetch($ResExamForms);
    extract($DataExamForms);
    $EmId=$EfEmId;
    $RgNo=$EfRgId;
    $ShId=$EfShId;
}

$ExmSrNo=GetExmSrNo($ExmId);

// To Fetch Fees From Fees Master Table...
//To Check Student Type From IcrAdmForms Table...
$AdmCate=get_val("select AdmCate from IcrAdmForms where RgNo='$RgNo' and EmId='$EmId' limit 1","AdmCate");
if($AdmCate=="P")
{
    $EfCate="X";
}
else
{
    //To Check If Student Have Already Appeared For This Exam Or Not... (Check If Regular Or Repeater)
    $CEfCate=get_val("select EfCate from ExamForms where ExmId='$ExmId' and EfShId='$ShId' and EfEmId='$EmId' and EfRgId='$RgNo' limit 1","EfCate");
    if($CEfCate=='')
    {
        $EfCate="R";
        $ChkCate=get_val("select EfId from ExamForms where EfEmId='$EmId' and EfRgId='$RgNo' limit 1","EfId");
        if($ChkCate!="")
        {
            $EfCate="X";
        }
    }
    else
    {
        $EfCate=$CEfCate;
    }
}

$StudType=get_val("select CdId from codes where CdType='StudType' and CdCode='$EfCate' limit 1","CdId");

//Get Exam Fees Level From ExamFeesMaster (Examination Level, Subject Level, Subject Count)...
$ExamFeesMaster="select FeesId, ExmFeeLvl from ExamFeesMaster where ExmSrNo<='$ExmSrNo' and EmId='$EmId' and EntryStat='1' order by FeesId desc limit 1";
$ResExamFeesMaster=fexecute($ExamFeesMaster);
$DataExamFeesMaster=farray_fetch($ResExamFeesMaster);
extract($DataExamFeesMaster);

//Get FeesType On The Basis Of Current Date And Session Calendar Master 'CtSessionCalendar' Table...
//(FeesType=1 | Regular Form Fee, FeesType=2 | Late Form Fee, FeesType=3 | Super Late Form Fee)...
$FeesType=DataEntryStat($ExmId, $EmId, "2", $CurrentDate, $ExtraParam, "1");
$SnName=GetSnName($SnNo);
$ExmName=GetExmName($ExmId);
$EmName=GetEmName($EmId);

//To Check If Student Have Already Filled Exam Form Payment Details Or Not...
///$SqlPaymentResponse="select * from PaymentResponse where RgNo='$RgNo' and ShId='$ShId' limit 1";
$SqlPaymentResponse="select * from PaymentResponse where RgNo='$RgNo' and ShId='$ShId' limit 1";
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
        url: "ExamFormPaymentSave.php?spcl_value=SaveExamFormPayment",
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
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Exam Form</strong></div>
            <div class="panel-body" style="background-color:#eeeeee;">
                <div class="row">
                    <div class="form-group col-md-4">
                        <label>Academic Year</label>
                        <input type="text" class="form-control input-sm" value="<?echo $SnName;?>" readonly/>
                    </div>
                    <div class="form-group col-md-4">
                        <label>Name Of Examination</label>
                        <input type="text" class="form-control input-sm" value="<?echo $ExmName;?>" readonly/>
                    </div>
                    <div class="form-group col-md-4">
                        <label>Exam</label>
                        <input type="text" class="form-control input-sm" value="<?echo $EmName;?>" readonly/>
                    </div>
                </div>
                <div class="row">
                    <div class="form-group col-md-3">
                        <label>Payment Date</label>
                        <input type="date" name="PaymentTime" id="PaymentTime" class="form-control input-sm" value="<?echo $PaymentTime;?>" <?echo $ReadOnly;?> />
                    </div>
                    <div class="form-group col-md-3">
                        <label>Number(Cheque/DD)</label>
                        <input type="text" name="PaymentOrdId" id="PaymentOrdId" class="form-control input-sm" value="<?echo $PaymentOrdId;?>" <?//echo $ReadOnly;?> />
                    </div>
                    <div class="form-group col-md-3">
                        <label>Amount</label>
						<?
						//If ExamFeeLvl=1 i.e., Examination Level Then Fetch Fees From ExamFeesMasterL1 Table...
						if($ExmFeeLvl=="1")
						{
							 //echo "select Fees from ExamFeesMasterL1 where FeesId='$FeesId' and StudType='$StudType' and FeesType='$FeesType' and EntryStat='1' limit 1";
							$amount=$FeesL1=get_val("select Fees from ExamFeesMasterL1 where FeesId='$FeesId' and StudType='$StudType' and FeesType='$FeesType' and EntryStat='1' limit 1","Fees");
						}
						?>
                        <input type="number" name="amount" id="amount" class="form-control input-sm" value="<?echo $amount;?>" readonly /> <?//echo $amount;?> <?//echo $ReadOnly;?>
                    </div>
                    <div class="form-group col-md-3">
                    <?
                        if($Mode=="Add")
                        {
                    ?>
                        <label>Acknowledgement Receipt photo</label>
                        <input type="file" name="challan_photo" id="challan_photo" class="form-control input-sm" value="<?echo $challan_photo;?>"  <?echo $Disabled;?> />
                    <?
                        }
                        elseif($Mode=="View")
                        {
                    ?>
                        <div style="margin-top:25px;">
                            <button type="button" class="open-AddBookDialog btn btn-success btn-sm" data-toggle="modal" data-target="#myModal" data-prod-id="<? echo "Challan Photo";?>" data-id="<? echo "../uploads/".$RgNo."/".$challan_photo; ?>" title="View Challan Photo" style="width:100%;">View Challan Photo</button>
                           
                            <!-- <input class="btn btn-success btn-sm" type="button" name="btn_viewchallan" id="btn_viewchallan" value="View Challan Photo" style="width:100%;" /> -->
                        </div>
                    <?
                        }
                    ?>
                        
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
        <?
            if($PaymentId=="")
            {
        ?>
            <div class="form-group col-md-1" id="SaveBtn">
                <div style="margin-top:25px;">  
                    <input class="btn btn-primary btn-sm" type="button" name="btn_save" id="btn_save" value="Save" onclick='return InsChallanDetails();' style="width:100%;"/>
                </div>
            </div>
        <?
            }
			else
			{
		?>
            <div class="form-group col-md-1" id="UpdBtn">
                <div style="margin-top:25px;">  
                    <input class="btn btn-primary btn-sm" type="button" name="btn_update" id="btn_update" value="Update" onclick='return UpdChallanDetails();' style="width:100%;"/>
                </div>
            </div>
        <?
			}
            if($_SESSION['uniq_id']!=""){
        ?>
            <div class="form-group col-md-1">
                <div style="margin-top:25px;">
                    <button style="width:100%;" class="btn btn-danger btn-sm" type="button" name="BtnBack" onclick="window.location.assign('ExamFormList.php');">Back</button>
                </div>
            </div>
        </div>
        <?  }?>

        <div id="SaveMsg"></div>
    </div>

    <div id="myModal" class="modal fade" role="dialog" style="padding:0px;">
        <div class="modal-dialog">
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

    <input type="hidden" name="ElgId" id="ElgId" value="<?echo $ElgId;?>" />
    <input type="hidden" name="EfId" id="EfId" value="<?echo $EfId;?>" />
    <input type="hidden" name="RgNo" id="RgNo" value="<?echo $RgNo;?>" />
    <input type="hidden" name="ShId" id="ShId" value="<?echo $ShId;?>" />
    <input type="hidden" name="EfAprEsId" id="EfAprEsId" value="<?echo $EfAprEsId;?>" />
    <input type="hidden" name="StudType" id="StudType" value="<?echo $StudType;?>" />
	<input type="hidden" name="PaymentId" id="PaymentId" value="<?echo $PaymentId;?>" />
	<input type="hidden" name="SnNo" id="SnNo" value="<?echo $SnNo;?>" />
	<input type="hidden" name="ExmId" id="ExmId" value="<?echo $ExmId;?>" />
	<input type="hidden" name="EmId" id="EmId" value="<?echo $EmId;?>" />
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