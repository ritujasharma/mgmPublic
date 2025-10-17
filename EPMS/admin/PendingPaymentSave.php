<?
session_start();
$login_id=$_SESSION['login_id'];
$SpclId=$_REQUEST['del_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");
extract($_POST);
$SnSrNo=GetSnSrNo($sel_session);
$ExmSrNo=GetExmSrNo($ExmId);

if($FeeFormType=="1" OR $FeeFormType=="4")
{
    ?><script>$("#ExmId").prop("disabled",true);</script><?
    $ExmId = "0";
}
else
{
    ?><script>$("#ExmId").prop("disabled",false);</script><?
}
 // For College Login...
if($_SESSION['CgId']!=''){ $sel_college=$_SESSION['CgId']; }

?>
<script>
    $(".abc").hide();
    $("#EntPdf").prop("disabled", true);
    $("#EntExcl").prop("disabled", true);
</script>
<?php
// Adm/Exam/Revel forms
if($_GET['spcl_value']=='FeeFormType')
{
    $Module=get_val("SELECT CdCode FROM `codes` WHERE `CdType`='FormType' and CdId='$FeeFormType' limit 1","CdCode");
    // if exam form then show student type (regular/repeater) combo
    if ($Module == 'EF') 
    {
        ?><script>$("#DivStuType").show();$("#StuType").val("");</script><?
    }
    else
    {
        ?><script>$("#DivStuType").hide();$("#StuType").val("");</script><?
    }

    $ArrBlank=["sel_session","ExmId","sel_faculty","sel_course","sel_branch","EmId","sel_college","PayStatusType","FromDate","ToDate","TxtSearch"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_session("1","","","","form-control input-sm",$disabled,'ajax_combo3("PendingPaymentSave.php","#PendingPaymentForm","#DivExamination","",".body_overlay","Session")',"1");
}
elseif($_GET['spcl_value']=='Session')
{
	$ArrBlank=["ExmId","sel_faculty","sel_course","sel_branch","EmId","sel_college","PayStatusType","FromDate","ToDate","TxtSearch"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_exm_def("1","1",$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("PendingPaymentSave.php","#PendingPaymentForm","#DivFaculty","",".body_overlay","Examination")',"","1");
}
elseif($_GET['spcl_value']=='Examination')
{
    $ArrBlank=["sel_faculty", "sel_course", "sel_branch", "EmId","sel_college","PayStatusType","FromDate","ToDate","TxtSearch"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("PendingPaymentSave.php","#PendingPaymentForm","#DivCourse","",".body_overlay","Faculty")',"","","","1");
}
elseif($_GET['spcl_value']=='Faculty')
{
    $ArrBlank=["sel_course", "sel_branch", "EmId","sel_college","PayStatusType","FromDate","ToDate","TxtSearch"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("PendingPaymentSave.php","#PendingPaymentForm","#DivBranch","",".body_overlay","Course")',"","","",$Comp);
    ?>
    <script>
        ajax_combo3("PendingPaymentSave.php","#PendingPaymentForm","#DivCollege","",".body_overlay","ShowCollege");
    </script>
    <?
}
elseif($_GET['spcl_value']=='Course')
{
    $ArrBlank=["sel_branch", "EmId","sel_college","PayStatusType","FromDate","ToDate","TxtSearch"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_branch("1","","0","form-control input-sm",$disabled,"",'ajax_combo3("PendingPaymentSave.php","#PendingPaymentForm","#DivExam","",".body_overlay","Branch")',"",$Comp);
}
elseif($_GET['spcl_value']=='Branch')
{
    $ArrBlank=["EmId","sel_college","PayStatusType","FromDate","ToDate","TxtSearch"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_exam("1","","","form-control input-sm","","",'ajax_combo3("PendingPaymentSave.php","#PendingPaymentForm","#SaveMessage","",".body_overlay","Exam")',"","","",$Comp);
}
elseif($_GET['spcl_value']=='Exam')
{
    $ArrBlank=["sel_college","PayStatusType","FromDate","ToDate","TxtSearch"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    if($_SESSION['CgId']=='')
    {
        $sel_college;
        ?>
        <script>
            ajax_combo3("PendingPaymentSave.php","#PendingPaymentForm","#DivCollege","",".body_overlay","ShowCollege");
        </script>
        <?
    }
}
elseif($_GET['spcl_value']=='ShowCollege')
{
	$ArrBlank=["PayStatusType","FromDate","ToDate","TxtSearch"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    if ($sel_faculty != '' AND $sel_course != '' AND $sel_branch != '') 
    {
        $ClgCondi=" where CfFcId like '%|$sel_faculty|%' and CgId in (select CfCgId from cocolleges where SnNo='$sel_session' and CfCoId='$sel_course' and CfBrId='$sel_branch')";
        // ShowClgCode defined in shared_files.php 
    }
    select_college("1","","","form-control input-sm",$ColgDisabled,$ClgCondi,"",'ajax_combo3("PendingPaymentSave.php","#PendingPaymentForm", "#ShowList", "", ".body_overlay", "ShowListX")',$compl,"1",$AllLabel,$ShowClgCode,"","");
}
elseif ($_GET['spcl_value'] == 'FromDate') 
{
    $ArrBlank=["PayStatusType","ToDate","TxtSearch"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
}
elseif ($_GET['spcl_value'] == 'ToDate') 
{
    if ($ToDate < $FromDate) 
    {
        new_alert('fa fa-warning', 'WARNING', 'To Date Should Be Greater Than From Date...!', 'Red', 'close','','','',$Element);
        ?><script> $("#ToDate").val(""); </script><?
        exit();
    }
}
elseif ($_GET['spcl_value'] == 'StuType') 
{
    $ArrBlank=["PayStatusType","TxtSearch"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
}
elseif($_GET['spcl_value']=='ShowList')
{
	$ArrBlank=["TxtSearch"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    $ValidArray=["FeeFormType","sel_session","ExmId","sel_faculty","PayStatusType","FromDate","ToDate"];
    $ValidMsgArray=["Form Type","Academic Session","Examination","Faculty","Payment Status","From Date","To Date"];
    $Module=get_val("SELECT CdCode FROM `codes` WHERE `CdType`='FormType' and CdId='$FeeFormType' limit 1","CdCode");
    if ($Module == 'EF') 
    {
        if ($StuType=='') 
        {
            array_push($ValidArray,'StuType');
            array_push($ValidMsgArray,'Student Type');
        }
    }
    foreach($ValidArray as $key => $Element)
    {
        if($$Element=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select/Enter '.$ValidMsgArray[$key].'...!', 'Red', 'close','','','',$Element);
            ?><script> $("#PayStatusType").val(""); </script><?
            exit();
        }
    }
    ?>
    <script>
        $(".abc").show();
        $("#EntPdf").prop("disabled", false);
        $("#EntExcl").prop("disabled", false);
    </script>
    <?
    require_once("PendingPaymentTbl.php");
}
elseif($_GET['spcl_value']=='BtnSearch')
{
    $ValidArray=["TxtSearch"];
    foreach($ValidArray as $Element)
    {
        if($$Element=='')
        {
            ///new_alert('fa fa-warning', 'WARNING', 'Please Enter Students First / Middle / Last Name...!', 'Red', 'close','','','',$Element); 
            new_alert('fa fa-warning', 'WARNING', 'Please Enter Students Transaction No...!', 'Red', 'close','','','',$Element);
            exit();
        }
    }
    if ($TxtSearch!="") 
    {
        ?>
            <script>
                ajax_combo3("PendingPaymentSave.php","#PendingPaymentForm","#ShowList","",".body_overlay","ShowList");
            </script>
        <?
    }
}
elseif($_GET['spcl_value']=='BtnGo')
{
    
    //$ValidArray=["FromDate","ToDate"];
    // ,"sel_course","sel_branch","EmId","sel_college"
    $ValidArray=["FeeFormType","sel_session","ExmId","sel_faculty","PayStatusType"];
    $ValidMsgArray=["Form Type","Academic Session","Examination","Faculty","Payment Status"];
    $Module=get_val("SELECT CdCode FROM `codes` WHERE `CdType`='FormType' and CdId='$FeeFormType' limit 1","CdCode");
    if ($Module == 'EF') 
    {
        if ($StuType=='') 
        {
            array_push($ValidArray,'StuType');
            array_push($ValidMsgArray,'Student Type');
        }
    }
    foreach($ValidArray as $key => $Element)
    {
        if($$Element=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select/Enter '.$ValidMsgArray[$key].'...!', 'Red', 'close','','','',$Element);
            exit();
        }
    }
    ?>
        <script>
            ajax_combo3("PendingPaymentSave.php","#PendingPaymentForm","#ShowList","",".body_overlay","ShowList");
        </script>
    <?
}
elseif($_GET['spcl_value']=='RefundPayment')
{
    $TxnNo = $_REQUEST['del_id'];
    $Module=get_val("SELECT CdCode FROM `codes` WHERE `CdType`='FormType' and CdId='$FeeFormType' limit 1","CdCode");
    $GetStuPayResDetSql = "SELECT PaymentId,Module,StuId,SnNo,CoId,CgId,EmId,PaymentAmnt from PaymentResponse where PaymentTxnNo='$TxnNo' and Module='$Module' limit 1";
    $GetStuPayResDetRes = fexecute($GetStuPayResDetSql);
    $GetStuPayResDetRow = farray_fetch($GetStuPayResDetRes);
    $GetStuPayNoOfRw = mysqli_num_rows($GetStuPayResDetRes);

    if($GetStuPayNoOfRw!="")
    {
        $PayAutoId = $GetStuPayResDetRow['PaymentId'];
        $PayModule = $GetStuPayResDetRow['Module'];
        $PayStuId = $GetStuPayResDetRow['StuId'];
        $PaySnNo = $GetStuPayResDetRow['SnNo'];
        $PayCoId = $GetStuPayResDetRow['CoId'];
        $PayCgId = $GetStuPayResDetRow['CgId'];
        $PayEmId = $GetStuPayResDetRow['EmId'];
        $PayTxnAmnt = $GetStuPayResDetRow['PaymentAmnt'];

        $IsExistPayTxn = get_val("SELECT StuAdmPayId from StuAdmPaymentDetails where StuAdmPayResId='$PayAutoId' and StuAdmPayRefNo='$TxnNo' and StuAdmPaySnNo='$PaySnNo' and StuAdmPayCoId='$PayCoId' and  StuAdmPayEmId='$PayEmId' and  StuAdmPayCgId='$PayCgId' and StuAdmPayStuId='$PayStuId' and StuAdmPayModule='$Module' and StuAdmPayType='1' and StuAdmPaidStat='1' and StuAdmPayStat='1' limit 1","StuAdmPayId");

        $SqlPayDetail = "SELECT StuAdmPayId,StuAdmFeesId,StuAdmFeesChId from StuAdmPaymentDetails where StuAdmPayResId='$PayAutoId' and StuAdmPayRefNo='$TxnNo' and StuAdmPaySnNo='$PaySnNo' and StuAdmPayCoId='$PayCoId' and  StuAdmPayEmId='$PayEmId' and  StuAdmPayCgId='$PayCgId' and StuAdmPayStuId='$PayStuId' and StuAdmPayModule='$Module' and StuAdmPayType='1' and StuAdmPaidStat='1' and StuAdmPayStat='1' limit 1";
        $ResPayDetail = fexecute($SqlPayDetail);
        $RowPayDetail = farray_fetch($ResPayDetail);

        $StuAdmPayId = $RowPayDetail['StuAdmPayId'];
        $ParentId = $RowPayDetail['StuAdmFeesId'];
        $ChildId = $RowPayDetail['StuAdmFeesChId'];

        $IsExistParentId = get_val("SELECT StuAdmFeesId FROM `StuAdmFeesParent` WHERE `StuAdmFeesId` = '$ParentId' and StuAdmFeesStuId='$PayStuId' and StuAdmFeesStat='1' limit 1","StuAdmFeesId");

        $IsExistChildId = get_val("SELECT StuAdmFeesChId FROM `StuAdmFeesChild` WHERE `StuAdmFeesId` = '$ParentId' and `StuAdmFeesChId` = '$ChildId' and StuAdmFeesHeadPayStat='1' limit 1","StuAdmFeesChId");

        if($IsExistPayTxn!="" and $IsExistParentId!="" and $IsExistChildId!="")
        {
            //Here we Update StuAdmPaymentDetails / StuAdmFeeParent / StuAdmFeeChild Table
            $UpdPayDetSql = "UPDATE StuAdmPaymentDetails SET StuAdmPayStat='3' where StuAdmPayId='$StuAdmPayId' and StuAdmFeesId='$ParentId' and StuAdmFeesChId='$ChildId' and StuAdmPayStuId='$PayStuId' limit 1";
            $UpdPayDetRes = fexecute($UpdPayDetSql);

            if ($UpdPayDetRes) 
            {
                $GetParentSql = "SELECT StuAdmFeesTot,StuAdmFeesPaid,StuAdmFeesDue FROM `StuAdmFeesParent` WHERE `StuAdmFeesId` = '$ParentId' and StuAdmFeesStuId='$PayStuId' limit 1";
                $GetParentRes = fexecute($GetParentSql);
                $GetParentRow = farray_fetch($GetParentRes);

                $ArrFeesTot = explode('|', $GetParentRow['StuAdmFeesTot']);
                $FeesTot = array_sum($ArrFeesTot);
                $FeesPaid = $GetParentRow['StuAdmFeesPaid'];
                $FeesDue = $GetParentRow['StuAdmFeesDue'];

                if(ALLOW_PARTIAL_PAYMENT=='1' and $FeesTot>$PayTxnAmnt)
                {
                    ///$ParentPaidAmnt = $FeesTot - $PayTxnAmnt;
                    $ParentPaidAmnt = $FeesPaid-$PayTxnAmnt;

                    if($FeesDue==0)
                    {
                        $ParentDueAmnt = $PayTxnAmnt;
                    }
                    else
                    {
                        $ParentDueAmnt = $FeesDue+$PayTxnAmnt;
                    }

                    $UpdParentSql = "UPDATE StuAdmFeesParent SET StuAdmFeesPaid='$ParentPaidAmnt', StuAdmFeesDue='$ParentDueAmnt' where StuAdmFeesId='$ParentId' and StuAdmFeesStuId='$PayStuId' and StuAdmFeesStat='1' limit 1";
                    $UpdParentRes = fexecute($UpdParentSql);

                    $UpdChildSql = "UPDATE StuAdmFeesChild SET StuAdmFeesHeadStat='3' where  StuAdmFeesId='$ParentId' and StuAdmFeesChId='$ChildId' and StuAdmFeesHeadStat='1' limit 1";
                    $UpdChildRes = fexecute($UpdChildSql);
                }
                else
                {
                    $UpdParentSql = "UPDATE StuAdmFeesParent SET StuAdmFeesStat='3' where StuAdmFeesId='$ParentId' and StuAdmFeesStuId='$PayStuId' and StuAdmFeesStat='1' limit 1";
                    $UpdParentRes = fexecute($UpdParentSql);

                    $UpdChildSql = "UPDATE StuAdmFeesChild SET StuAdmFeesHeadStat='3' where  StuAdmFeesId='$ParentId' and StuAdmFeesChId='$ChildId' and StuAdmFeesHeadStat='1' limit 1";
                    $UpdChildRes = fexecute($UpdChildSql);
                }

                if($UpdParentRes and $UpdChildRes)
                {
                    $UpdPaymntResSql = "UPDATE PaymentResponse SET PaymentStat='3' where PaymentId='$PayAutoId' and Module='$PayModule' and SnNo='$PaySnNo' and CoId ='$PayCoId' and CgId='$PayCgId' and EmId='$PayEmId' and StuId='$PayStuId' and PaymentAmnt='$PayTxnAmnt' and PaymentTxnNo='$TxnNo' limit 1";
                    $UpdPaymntRes = fexecute($UpdPaymntResSql);

                    if ($UpdPaymntRes) 
                    {
                        new_alert('fa fa-success', 'SUCCESS', $TxnNo.' Refunded...!', 'Green', 'close','','','','PayStatusType');
                        exit();
                    }
                }
            }
        }
        else
        {
            //echo "Not Found";
            new_alert('fa fa-warning', 'WARNING', $TxnNo.' Not Found...!', 'Red', 'close','','','','PayStatusType');
            exit();
        }
    }
}
?>