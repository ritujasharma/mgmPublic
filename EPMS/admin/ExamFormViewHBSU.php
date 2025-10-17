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
$ShId=GetShId($SnNo,$ExmId,$EmId);
$SqlExams="SELECT CfBrId,EmName,CfCoId FROM `Exams` where EmId='$EmId' limit 1";
$ResSqlExams=fexecute($SqlExams);
$GetExams=farray_fetch($ResSqlExams);
extract($GetExams);

$SqlCourses="SELECT `CoName`,`CfFcId` FROM `Courses` WHERE `CfCoId`='$CfCoId' limit 1";
$ResCourses=fexecute($SqlCourses);
$GetCourses=farray_fetch($ResCourses);
extract($GetCourses);

$FcDesc=get_val("SELECT `FcDesc` FROM `Faculty` WHERE `CfFacId`='$CfFcId' limit 1","FcDesc");
$branch_name=get_val("SELECT `branch_name` FROM `branch` WHERE `CfBrId`='$CfBrId' limit 1","branch_name");
$CgName=get_val("SELECT `CgName` FROM `Colleges` WHERE `CgId`='$CgId' limit 1","CgName");

//To Calculate Exam Form Fees...

//To Check If Student Have Already Filled Exam Form Or Not...
$SqlExmForm="select EfId, EfPayStat, EfPrefCent,EfAprEsId,EfCate,EfFormNo from ExamForms where SnNo='$SnNo' and ExmId='$ExmId' and EfShId='$ShId' and EfEmId='$EmId' and EfCgId='$CgId' and EfRgId='$RgNo' and AfId='$AfId' limit 1";
$ResExmForm=fexecute($SqlExmForm);
$GetExmForm=farray_fetch($ResExmForm);
extract($GetExmForm);

$ChkExamForm=$EfId;
$EfPayStat=$PayStat=$EfPayStat;
if(empty($EfCate))
{
    $EfCate="R";
    $ChkCate=get_val("select EfId from ExamForms where EfEmId='$EmId' and EfRgId='$RgNo' limit 1","EfId");
    if($ChkCate!="")
    {
        $EfCate="X";
    }
}

$StuId=get_val("SELECT StuId  FROM `icrregnforms` WHERE `FormNo` ='$EfFormNo' limit 1","StuId");
if (PARAM_CONFIG_MODE == 'BATU') 
{
// Get PaymentGateway Status API 
// include('PayStatApi.php');
$IsPendingPayReq = PgStatusApiCall($StuId,'EF',$CurrentTime,$SnNo);
}
// Get PaymentGateway Status API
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
                        <div class="form-group col-md-12">
                            <table class="table table-bordered">
                                <tr>
                                    <td><label>Academic Year</label> </td><td> <?echo $SnName;?></td>
                                    <td><label>Examination</label> </td><td> <?echo $ExmName;?></td>
                                    <td><label>Faculty</label> </td><td> <?echo $FcDesc;?></td>
                                </tr>
                                <tr>
                                    <td><label>Course</label> </td><td> <?echo $CoName;?></td>
                                    <td><label>Branch</label> </td><td> <?echo $branch_name;?></td>
                                    <td><label>Exam</label> </td><td> <?echo $EmName;?></td>
                                </tr>
                                <tr>
                                    <td><label>College</label> </td><td> <?echo $CgName;?></td>
                                    <td><label>PRN</label> </td><td > <?echo $RgNo;?></td>
                                    <td><label>Category</label> </td><td> <?if($EfCate=='R'){echo "Regular";}elseif($EfCate=='X'){echo "Repeater";;}?></td>
                                </tr>
                            </table>
                        </div>
                        <legend>List Of Subjects</legend>
                        <div class="table-responsive"><? require("ExamFormViewTblHBSU.php"); ?> </div>    
                    </div>
                </div>
            </div>
          
            <div class="row">
                <?
                $SqlPaymentResponse="select PaymentId, PaymentMode from PaymentResponse where RgNo='$RgNo' and ShId='$ShId' and EfId='$EfId' and PaymentStat='1' limit 1";
                $ResPaymentResponse=fexecute($SqlPaymentResponse);
                $DataPaymentResponse=farray_fetch($ResPaymentResponse);
                $PaymentId=$DataPaymentResponse['PaymentId'];
                $PaymentMode=$DataPaymentResponse['PaymentMode'];
                 if(sizeof($ArrEsId) > 0 and $PayStat=='N')
                 {
                     include "ExamFormViewFeesTbl.php";
                 }
                 elseif(($PayStat=='S' or $PayStat=='E' ))
                 {
                     ?><span style="color:green;font-size:20px;margin-left: 1%;">Exam Form Payment Done Succesfully.</span><?php
                 }
                
                if(empty($PaymentId))
                {
                    if($ChkExamForm=="" or SESSION_CALENDAR=="False" or ($ChkExamForm!="" and $ErrorFlag=='false') ){
                        ?>
                        <div class="form-group col-md-1" id="SaveBtn">
                            <div style="margin-top:25px;">  
                                <input class="btn btn-primary btn-sm" type="button" name="btn_save" id="btn_save" value="Save" onclick='ajax_combo3("ExamFormViewSave.php","#ExamForm","#SaveMsg","",".body_overlay","SaveExamForm")' style="width:100%;"/>
                            </div>
                        </div>
                    <?}
                }
                

                if($ChkExamForm!="" and $EfPayStat=='N' and $ErrorFlag=='false')
                {
                    $PBtnValue="Pay Fees Online";
                    $PBtnOnclick='ajax_combo3("ExamFormViewSave.php","#ExamForm","#SaveMsg","",".body_overlay","PayExamForm")';
                    $PBtnClass="btn-primary";
                    if($PaymentId!='')
                    {
                        $PBtnValue="View Payment Details";
                        $PBtnOnclick='window.location.href="ExamFormReceipt.php?A='.base64_encode($ElgId).'"';
                        $PBtnClass="btn-success";
                    }

                    if($PaymentId=="" or ($PaymentId!="" and $PaymentMode=='ONLINE') )
                    {?>
                        <div class="form-group col-md-2" id="PayBtn">
                            <div style="margin-top:25px;">  
                                <input class="btn <? echo $PBtnClass; ?> btn-sm" type="button" name="btn_pay" id="btn_pay" value="<? echo $PBtnValue; ?>" onclick='<? echo $PBtnOnclick; ?>' style="width:100%;"/>
                            </div>
                        </div> <?
                    }
                } ?>
                <div class="form-group col-md-1">
                    <div style="margin-top:25px;">
                        <button style="width:100%;" class="btn btn-danger btn-sm" type="button" name="BtnBack" onclick="window.location.assign('ExamFormList.php');">Back</button>
                    </div>
                </div>
            </div>
            <div id="SaveMsg"></div>
        </div>
        <?
        $Arr=array("SnNo"=>$SnNo,"ExmId"=>$ExmId,"EmId"=>$EmId,"CgId"=>$CgId,"AfId"=>$AfId,"Extra1"=>$Extra1,"RgNo"=>$RgNo,"AfId"=>$AfId,"CoId"=>$CfCoId,"EfId"=>$EfId);
        $JsonArrr=json_encode($Arr);
        ?>
        <input type="hidden" name="ElgId" id="ElgId" value="<?echo $ElgId;?>" />
        <input type="hidden" name="RgNo" id="RgNo" value="<?echo $RgNo;?>" />
        <input type="hidden" name="ExamFormFees" id="ExamFormFees" value="<?echo $ExamFormFees;?>" />
        <input type="hidden" name="ExtraInfo" id="ExtraInfo" value='<?echo $JsonArrr;?>' />
        <input type="hidden" name="StrPayInfo" id="StrPayInfo" value="<? echo $StrPayInfo; ?>" />
    </form>
</body>
</html>