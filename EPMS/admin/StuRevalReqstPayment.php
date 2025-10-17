<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
extract($_POST);
$RgNo=base64_decode($_REQUEST['A']);

$SqlPaymentDetails="select RevalAmount,RevalPayDate,RevalPayNo,RevalPayFile,RevalPayMode from CtStuRevalRequest where RgNo='$RgNo' and EntryStat='1' order by RevalId desc limit 1 ";
$ResPaymentDetails=fexecute($SqlPaymentDetails);
while($GetPaymentDetails=farray_fetch($ResPaymentDetails))
{
    extract($GetPaymentDetails);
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
        url: "StuRevalReqstPaymentSave.php?spcl_value=SaveRevaluationPayment",
        type: "POST",
        data:  new FormData(RevaluationPayment),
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
	ajax_combo3("StuRevalReqstPaymentSave.php","#RevaluationPayment","#SaveMsg","",".body_overlay","UpdateRevaluationPayment");
}
</script>
</head>
<body>
<form method="post" name="RevaluationPayment" id="RevaluationPayment" autocomplete="off" class="form-group">
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Revaluation Offline Payment</strong></div>
            <div class="panel-body" style="background-color:#eeeeee;">
                <div class="row">
                    <div class="form-group col-md-3">
                        <label>Payment Mode</label>
                        <select name="RevalPayMode" id="RevalPayMode" class="form-control input-sm">
                        <option name="">Select</option>
                        <option name="CHK">By Cheque</option>
                        <option name="DD">By Demand Draft</option>
                        <option name="CSH">By Cash</option>
                        </select>
                    </div>
                    <div class="form-group col-md-2">
                        <label>Payment Date</label>
                        <input type="date" name="RevalPayDate" id="RevalPayDate" class="form-control input-sm" value="<?echo $RevalPayDate;?>" <?echo $ReadOnly;?> />
                    </div>
                    <div class="form-group col-md-2">
                        <label>Number(Cheque/DD)</label>
                        <input type="text" name="RevalPayNo" id="RevalPayNo" class="form-control input-sm" value="<?echo $RevalPayNo;?>" <?//echo $ReadOnly;?> />
                    </div>
                    <div class="form-group col-md-2">
                        <label>Amount</label>
                        <input type="number" name="RevalAmount" id="RevalAmount" class="form-control input-sm" value="<?echo $RevalAmount;?>" readonly /> <?//echo $amount;?> <?//echo $ReadOnly;?>
                    </div>
                    <div class="form-group col-md-3">
                    <?
                        if($StuPaymentFile=="")
                        {
                    ?>
                        <label>Acknowledgement Receipt photo</label>
                        <input type="file" name="RevalPayFile" id="RevalPayFile" class="form-control input-sm" value="<? echo $RevalPayFile;?>"  <?echo $Disabled;?> />
                    <?
                        }
                        else
                        {
                    ?>
                        <div style="margin-top:25px;">
                            <button type="button" class="open-AddBookDialog btn btn-success btn-sm" data-toggle="modal" data-target="#myModal" data-prod-id="<? echo "Challan Photo";?>" data-id="<? echo "../uploads/".$RgNo."/".$RevalPayFile; ?>" title="View Challan Photo" style="width:100%;">View Challan Photo</button>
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
            if($p_id=="")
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
                    <button style="width:100%;" class="btn btn-danger btn-sm" type="button" name="BtnBack" onclick="window.location.assign('StuRevalReqst.php');">Back</button>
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
    <input type="hidden" name="RgNo" id="RgNo" value="<? echo $RgNo; ?>">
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