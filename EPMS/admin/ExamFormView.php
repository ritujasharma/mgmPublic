<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
$sturoleid=$_SESSION['sturoleid'];
$uniq_id=$_SESSION['uniq_id'];

$ArrOfStuRgNo=$_SESSION['ArrOfStuRgNo'];
$ArrOfStuAcadEmId=$_SESSION['ArrOfStuAcadEmId'];

date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d');
$ElgId=base64_decode($_REQUEST['A']);

$WrkFlwElgStud=GetWrkFlwElgStud($ElgId, "1");
foreach($WrkFlwElgStud as $Index => $Value)
{
    $SnNo=$Value['SnNo'];
    $ExmId=$Value['ExmId'];
    $EmId=$Value['EmId'];
    $CgId=$Value['CgId'];
    $AfId=$Value['AfId'];
    $Extra1=$Value['Extra1'];
    $RgNo=$Value['RgNo'];
}

$SnName=GetSnName($SnNo);
$ExmName=GetExmName($ExmId);
$ExmSrNo=GetExmSrNo($ExmId);
$EmName=GetEmName($EmId);
$ShId=GetShId($SnNo,$ExmId,$EmId);

//To Calculate Exam Form Fees...


//To Check If Student Have Already Filled Exam Form Or Not...
$SqlExmForm="select EfId, EfPayStat, EfPrefCent from ExamForms where SnNo='$SnNo' and ExmId='$ExmId' and EfShId='$ShId' and EfEmId='$EmId' and EfCgId='$CgId' and EfRgId='$RgNo' and AfId='$AfId' limit 1";
$ResExmForm=fexecute($SqlExmForm);
$GetExmForm=farray_fetch($ResExmForm);
extract($GetExmForm);
$ChkExamForm=$EfId;
$PayStat=$EfPayStat;

if(SESSION_CALENDAR=="True" and $ChkExamForm=="")
{
	DataEntryStat($ExmId, $EmId, "2", $CurrentDate, $ExtraParam, "0", "Exam Form Filling Date Is Closed...!");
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
<meta http-equiv="Content-type" content="text/html;charset=UTF-8">
</head>
<body>
    <form method="post" name="ExamForm" id="ExamForm" autocomplete="off" class="form-group">
        <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
        <div class="container-fluid">
            <div class="panel panel-default">
                <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Exam Form</strong></div>
                <div class="panel-body" style="background-color:#eeeeee;">
                    <div class="row">
                        <div class="form-group col-md-3">
                            <label>Academic Year</label>
                            <input type="text" class="form-control input-sm" value="<?echo $SnName;?>" readonly/>
                        </div>
                        <div class="form-group col-md-3">
                            <label>Name Of Examination</label>
                            <input type="text" class="form-control input-sm" value="<?echo $ExmName;?>" readonly/>
                        </div>
                        <div class="form-group col-md-3">
                            <label>Exam</label>
                            <input type="text" class="form-control input-sm" value="<?echo $EmName;?>" readonly/>
                        </div>
                        <? if(EXAM_FPRM_CENT_COL_PREF=='True')
                        {?>
						<div class="form-group col-md-3">
						<?
							$CfDivision=get_val("select CfDivision from Colleges where CgId='$CgId' limit 1","CfDivision");
							select_college('','','','form-control input-sm',$disabled," where CfDivision='$CfDivision'",'Preferred Center','','','','','','EfPrefCent');
                        ?>
                        </div>
                        <? } ?>
                        <? if(STUD_EXM_PREF_CENT=='COLLEGE')
                        {?>
                        <div class="form-group col-md-3">
                        <?
                            $CfDivision=get_val("select CfDivision from Colleges where CgId='$CgId' limit 1","CfDivision");
                            select_college('','','','form-control input-sm',$disabled," where CfDivision='$CfDivision'",'Preferred Center','','','','','','EfPrefCent');
                        ?>
                        </div>
                        <? } ?>
                    </div>
                </div>
            </div>

            <legend>List Of Subjects</legend>
            <div class="table-responsive">
                <? require("ExamFormViewTbl.php"); ?>
            </div>
            <?php
            if($PayStat=='S' or $PayStat=='E')
            {
                ?><span style="color:green;font-size:20px;margin-left: 1%;">Exam Form Payment Done Succesfully.</span><?php
            }
            else
            {
                require("ExamFormViewFeesTbl.php");
            }
            ?>
            <div class="row">
                <?
              
                if($ChkExamForm=="" and !empty($ArrEsId) and (($ExamFormFees!='' and $ExamFormFees!='0.00' and SESSION_CALENDAR=="True") or SESSION_CALENDAR=="False" or (( ($ExamFormFees=='' or $ExamFormFees=='0.00') and SESSION_CALENDAR=="True" and $CondOperator=='7')) )){?>
                <div class="form-group col-md-1" id="SaveBtn">
                    <div style="margin-top:25px;">  
                        <input class="btn btn-primary btn-sm" type="button" name="btn_save" id="btn_save" value="Save" onclick='ajax_combo3("ExamFormViewSave.php","#ExamForm","#SaveMsg","",".body_overlay","SaveExamForm")' style="width:100%;"/>
                    </div>
                </div>
                <?}

                if($ChkExamForm!="" and $PayStat=='N') //15-01-2024 for hide payment button
                {
					$SqlPaymentResponse="select PaymentId, PaymentMode from PaymentResponse where RgNo='$RgNo' and ShId='$ShId' and PaymentStat='1' limit 1";
					$ResPaymentResponse=fexecute($SqlPaymentResponse);
					$DataPaymentResponse=farray_fetch($ResPaymentResponse);
					$PaymentId=$DataPaymentResponse['PaymentId'];
                    $PaymentMode=$DataPaymentResponse['PaymentMode'];

                    $PBtnValue="Pay Fees Online";
                    $PBtnOnclick='ajax_combo3("../'.PAYMENT_KIT_PATH_1.'/meTrnReq.php","#ExamForm","#SaveMsg","",".body_overlay","PayExamForm")';
                    $PBtnClass="btn-primary";
                    if($PaymentId!='')
                    {
                        $PBtnValue="View Payment Details";
                        $PBtnOnclick="";
                        $PBtnClass="btn-success";
                    }

                    if($PaymentId=="" or ($PaymentId!="" and $PaymentMode=='ONLINE'))
                    {
            ?>
                <div class="form-group col-md-2" id="PayBtn">
                    <div style="margin-top:25px;">  
                        <input class="btn <? echo $PBtnClass; ?> btn-sm" type="button" name="btn_pay" id="btn_pay" value="<? echo $PBtnValue; ?>" onclick='<? echo $PBtnOnclick; ?>' style="width:100%;"/>
                    </div>
                </div>
            <?
                    }
                }
            ?>

                <div class="form-group col-md-1">
                    <div style="margin-top:25px;">
                        <button style="width:100%;" class="btn btn-danger btn-sm" type="button" name="BtnBack" onclick="window.location.assign('ExamFormList.php');">Back</button>
                    </div>
                </div>
            </div>

            <div id="SaveMsg"></div>
        </div>

        <input type="hidden" name="ElgId" id="ElgId" value="<?echo $ElgId;?>" />
        <input type="hidden" name="RgNo" id="RgNo" value="<?echo $RgNo;?>" />

        <!-- Hidden Fields For Online Payment Gateway -->
        <?
            function PaymentRequest1($IsReturn, $Module, $PayUrl, $ResponseUrl, $FeesAmount, $EfId, $RgNo, $AfId, $EfCate, $SnNo, $ExmId, $EmId, $ShId, $PayEsId)
            {
                if($IsReturn=='1')
                {
                    // $ArrPayInfo=array("Module" => $Module, "PayUrl" => $PayUrl, "ResponseUrl" => $ResponseUrl, "FeesAmount" => $FeesAmount, "EfId" => $EfId, "RgNo" => $RgNo, "AfId" => $AfId, "EfCate" => $EfCate, "SnNo" => $SnNo, "ExmId" => $ExmId, "EmId" => $EmId, "ShId" => $ShId, "PayEsId" => $PayEsId);

                    $ArrPayInfoHeaders=["Module", "PayUrl", "ResponseUrl", "FeesAmount", "EfId", "RgNo", "AfId", "EfCate", "SnNo", "ExmId", "EmId", "ShId" , "PayEsId"];
                    $ArrPayInfoValues=[$Module, $PayUrl, $ResponseUrl, $FeesAmount, $EfId, $RgNo, $AfId, $EfCate, $SnNo, $ExmId, $EmId, $ShId, $PayEsId];

                    $StrPayInfoHeaders=implode("*", $ArrPayInfoHeaders);
                    $StrPayInfoValues=implode("*", $ArrPayInfoValues);

                    $ArrPayInfo=[$StrPayInfoHeaders, $StrPayInfoValues];
                    $StrPayInfo=implode("^", $ArrPayInfo);

                    return $StrPayInfo;
                }
            }

            $PayEsId="|".implode("|", $ArrEsId)."|"; // Pipe Seperated Appearing Subject Id...
            $StrPayInfo=PaymentRequest1("1", "EF", PAYMENT_PAY_URL_1, PAYMENT_RESP_URL_1, $ExamFormFees, $ChkExamForm, $RgNo, $AfId, $EfCate, $SnNo, $ExmId, $EmId, $ShId, $PayEsId);

            ?><input type="hidden" name="StrPayInfo" id="StrPayInfo" value="<? echo $StrPayInfo; ?>" /><?
        ?>
    </form>
<?
	if($ChkExamForm!='')
	{
	?>
		<script>
			$("#EfPrefCent").val("<? echo $EfPrefCent; ?>");
			$("#EfPrefCent").prop("disabled",true);
		</script>
	<?
	}
	elseif($ChkExamForm==''){ ?><script>$("#EfPrefCent").prop("disabled",false);</script><? } ?>
</body>
</html>