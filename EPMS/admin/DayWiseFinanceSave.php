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
if($_SESSION['CgId']!='')
{
    $sel_college=$_SESSION['CgId']; // For College Login...
}

?>
<script>
    $(".abc").hide();
    $("#EntPdf").prop("disabled", true);
    $("#EntExcl").prop("disabled", true);
</script>
<?
if($_GET['spcl_value']=='FeeFormType')
{
    $ArrBlank=["sel_session","ExmId","sel_faculty","sel_course","sel_branch","EmId","sel_college","FromDate","TxtSearch"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_session("1","","","","form-control input-sm",$disabled,'ajax_combo3("DayWiseFinanceSave.php","#DayWiseFincForm","#DivExamination","",".body_overlay","Session")',"1");
    ?>
        <script>
            //ajax_combo3("DayWiseFinanceSave.php","#DayWiseFincForm","#ShowList","",".body_overlay","ShowList");
        </script>
    <?
}
elseif($_GET['spcl_value']=='Session')
{
	$ArrBlank=["ExmId","sel_faculty","sel_course","sel_branch","EmId","sel_college","FromDate","TxtSearch"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ///select_exm_def("1","1",$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("DayWiseFinanceSave.php","#DayWiseFincForm","#ShowList","",".body_overlay","ShowList")',"","1");
    select_exm_def("1","1",$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("DayWiseFinanceSave.php","#DayWiseFincForm","#DivFaculty","",".body_overlay","Examination")',"","1");
}
elseif($_GET['spcl_value']=='Examination')
{
    $ArrBlank=["sel_faculty", "sel_course", "sel_branch", "EmId","sel_college","FromDate","TxtSearch"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }

    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("DayWiseFinanceSave.php","#DayWiseFincForm","#DivCourse","",".body_overlay","Faculty")',"","","","1");
}
elseif($_GET['spcl_value']=='Faculty')
{
    $ArrBlank=["sel_course", "sel_branch", "EmId","sel_college","FromDate","TxtSearch"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }

    select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("DayWiseFinanceSave.php","#DayWiseFincForm","#DivBranch","",".body_overlay","Course")',"","","","1");
}
elseif($_GET['spcl_value']=='Course')
{
    $ArrBlank=["sel_branch", "EmId","sel_college","FromDate","TxtSearch"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }

    select_branch("1","","0","form-control input-sm",$disabled,"",'ajax_combo3("DayWiseFinanceSave.php","#DayWiseFincForm","#DivExam","",".body_overlay","Branch")',"","1");
}
elseif($_GET['spcl_value']=='Branch')
{
    $ArrBlank=["EmId","sel_college","FromDate","TxtSearch"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_exam("1","","","form-control input-sm","","",'ajax_combo3("DayWiseFinanceSave.php","#DayWiseFincForm","#SaveMessage","",".body_overlay","Exam")',"","","","1");
}
elseif($_GET['spcl_value']=='Exam')
{
    $ArrBlank=["sel_college","FromDate","TxtSearch"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    if($_SESSION['CgId']=='')
    {
        $sel_college;
        ?>
        <script>
            ajax_combo3("DayWiseFinanceSave.php","#DayWiseFincForm","#DivCollege","",".body_overlay","ShowCollege");
        </script>
        <?
    }
    elseif($_SESSION['CgId']!='')
    {
        ?>
        <script>
            //ajax_combo3("DayWiseFinanceSave.php","#DayWiseFincForm","#ShowList","",".body_overlay","ShowList");
        </script>
        <?
    }
}
elseif($_GET['spcl_value']=='ShowCollege')
{
	$ArrBlank=["FromDate","TxtSearch"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    $Condition=" where CfFcId like '%|$sel_faculty|%' and CgId in (select CfCgId from cocolleges where SnNo='$sel_session' and CfIntkLvl='2' and CfCoId='$sel_course' and CfBrId='$sel_branch' and CfLevelId='$sel_level')";
    // ShowClgCode defined in shared_files.php 
    select_college("1","","","form-control input-sm",$ColgDisabled,$condition,"",'ajax_combo3("DayWiseFinanceSave.php","#DayWiseFincForm", "#ShowList", "", ".body_overlay", "Colleges")',$compl,"1","College",$ShowClgCode,"","1");
    $Condition="";
}
elseif ($_GET['spcl_value'] == 'Colleges') 
{
    $ArrBlank=["FromDate","ToDate","TxtSearch"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ?>
    <script>
        ajax_combo3("DayWiseFinanceSave.php","#DayWiseFincForm","#ShowList","",".body_overlay","ShowList");
    </script>
    <?php
}
elseif ($_GET['spcl_value'] == 'FromDate') 
{
    $ArrBlank=["ToDate","TxtSearch"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ?>
    <script>
        ajax_combo3("DayWiseFinanceSave.php","#DayWiseFincForm","#ShowList","",".body_overlay","ShowList");
    </script>
    <?php
}
elseif ($_GET['spcl_value'] == 'ToDate') 
{
    $ArrBlank=["TxtSearch"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    if ($ToDate < $FromDate) 
    {
        new_alert('fa fa-warning', 'WARNING', 'To Date Should Be Greater Than From Date...!', 'Red', 'close','','','',$Element);
        ?><script> $("#ToDate").val(""); </script><?
        exit();
    }
    ?>
    <script>
        ajax_combo3("DayWiseFinanceSave.php","#DayWiseFincForm","#ShowList","",".body_overlay","ShowList");
    </script>
    <?php
}
elseif($_GET['spcl_value']=='ShowList')
{
	$ArrBlank=["TxtSearch"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ///if ($sel_college!="" and $PayStatusType!="") 
    ///if ($FeeFormType!="" and $PayStatusType!="") 
    ?>
    <script>
        $(".abc").show();
        $("#EntPdf").prop("disabled", false);
        $("#EntExcl").prop("disabled", false);
    </script>
    <?
    require_once("DayWiseFinanceTbl.php");
   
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
                ajax_combo3("DayWiseFinanceSave.php","#DayWiseFincForm","#ShowList","",".body_overlay","ShowList");
            </script>
        <?
    }
}
elseif($_GET['spcl_value']=='BtnGo')
{
    
    //$ValidArray=["FromDate","ToDate","sel_course","sel_branch","EmId","sel_college"];
    $ValidArray=["FeeFormType","sel_session","ExmId","sel_faculty"];
    foreach($ValidArray as $Element)
    {
        if($$Element=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Enter All Fields...!', 'Red', 'close','','','',$Element);
            exit();
        }
    }
    // if ($FromDate!="") 
    // {
        ?>
            <script>
                ajax_combo3("DayWiseFinanceSave.php","#DayWiseFincForm","#ShowList","",".body_overlay","ShowList");
            </script>
        <?
    // } 
}
elseif($_GET['spcl_value']=='RefundPayment')
{
    $TxnNo = $_REQUEST['del_id'];
    $Module=get_val("SELECT CdCode FROM `codes` WHERE `CdType`='FormType' and CdId='$FeeFormType' limit 1","CdCode");
    $GetStuPayResDetSql = "SELECT PaymentId,Module,StuId,SnNo,CoId,CgId,EmId from PaymentResponse where PaymentTxnNo='$TxnNo' and Module='$Module' limit 1";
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

        echo "A".$IsExistPayTxn = get_val("SELECT StuAdmPayId from StuAdmPaymentDetails where StuAdmPayRefNo='$TxnNo' and StuAdmPaySnNo='$PaySnNo' and StuAdmPayCoId='$PayCoId' and  StuAdmPayEmId='$PayEmId' and  StuAdmPayCgId='$PayCgId' and StuAdmPayStuId='$PayStuId' and StuAdmPayModule='$Module' and StuAdmPayType='1' and StuAdmPaidStat='1' and StuAdmPayStat='1'","StuAdmPayId");

        $SqlPayDetail = "SELECT StuAdmPayId,StuAdmFeesId,StuAdmFeesChId from StuAdmPaymentDetails where StuAdmPayRefNo='$TxnNo' and StuAdmPaySnNo='$PaySnNo' and StuAdmPayCoId='$PayCoId' and  StuAdmPayEmId='$PayEmId' and  StuAdmPayCgId='$PayCgId' and StuAdmPayStuId='$PayStuId' and StuAdmPayModule='$Module' and StuAdmPayType='1' and StuAdmPaidStat='1' and StuAdmPayStat='1' limit 1";
        $ResPayDetail = fexecute($SqlPayDetail);
        $RowPayDetail = farray_fetch($ResPayDetail);

        $StuAdmPayId = $RowPayDetail['StuAdmPayId'];
        $ParentId = $RowPayDetail['StuAdmFeesId'];
        $ChildId = $RowPayDetail['StuAdmFeesChId'];

        echo "B".$IsExistParentId = get_val("SELECT StuAdmFeesId FROM `StuAdmFeesParent` WHERE `StuAdmFeesId` = '$ParentId' and StuAdmFeesStuId='$PayStuId' and StuAdmFeesStat='1' limit 1","StuAdmFeesId");

        echo "C".$IsExistChildId = get_val("SELECT StuAdmFeesChId FROM `StuAdmFeesChild` WHERE `StuAdmFeesId` = '$ParentId' and `StuAdmFeesChId` = '$ChildId' and StuAdmFeesHeadPayStat='1' limit 1","StuAdmFeesChId");

        if($IsExistPayTxn!="" and $IsExistParentId!="" and $IsExistChildId!="")
        {
            //Here we Update StuAdmPaymentDetails / StuAdmFeeParent / StuAdmFeeChild Table
            $UpdPayDetSql = "UPDATE StuAdmPaymentDetails SET StuAdmPayStat='3' where StuAdmPayId='$StuAdmPayId' and StuAdmFeesId='$ParentId' and StuAdmFeesChId='$ChildId' limit 1";
            ///$UpdPayDetRes = fexecute($UpdPayDetSql);

            ///if ($UpdPayDetRes) 
            {
                $GetParentSql = "SELECT StuAdmFeesTot,StuAdmFeesPaid,StuAdmFeesDue FROM `StuAdmFeesParent` WHERE `StuAdmFeesId` = '$ParentId' and StuAdmFeesStuId='$PayStuId' limit 1";
                $GetParentRes = fexecute($GetParentSql);
                $GetParentRow = farray_fetch($GetParentRes);

                $ArrFeesTot = explode('|', $GetParentRow['StuAdmFeesTot']);
                echo "<br>".$FeesTot = array_sum($ArrFeesTot);
                echo "<br>".$FeesPaid = $GetParentRow['StuAdmFeesPaid'];
                echo "<br>".$FeesDue = $GetParentRow['StuAdmFeesDue'];

                if(ALLOW_PARTIAL_PAYMENT=='1')
                {
                    ///$ParentPaidAmnt = $FeesTot - $PayTxnAmnt;
                    $ParentPaidAmnt = $FeesPaid - $PayTxnAmnt;

                    if($FeesDue==0)
                    {
                        $ParentDueAmnt = $PayTxnAmnt;
                    }
                    else
                    {
                        $ParentDueAmnt = $FeesDue + $PayTxnAmnt;
                    }

                    echo "<br>".$UpdParentSql = "UPDATE StuAdmFeesParent SET StuAdmFeesPaid='$ParentPaidAmnt', StuAdmFeesDue='$ParentDueAmnt' where StuAdmFeesId='$ParentId' and StuAdmFeesStuId='$PayStuId' and StuAdmFeesStat='1' limit 1";
                    ////$UpdParentRes = fexecute($UpdParentSql);

                    echo "<br>".$UpdChildSql = "UPDATE StuAdmFeesChild SET StuAdmFeesHeadStat='3' where  StuAdmFeesId='$ParentId' and StuAdmFeesChId='$ChildId' limit 1";
                    ////$UpdChildRes = fexecute($UpdChildSql);
                }
                else
                {
                    echo "<br>".$UpdParentSql = "UPDATE StuAdmFeesParent SET StuAdmFeesStat='3' where StuAdmFeesId='$ParentId' and StuAdmFeesStuId='$PayStuId' and StuAdmFeesStat='1' limit 1";
                    ////$UpdParentRes = fexecute($UpdParentSql);

                    echo "<br>".$UpdChildSql = "UPDATE StuAdmFeesChild SET StuAdmFeesHeadStat='3' where  StuAdmFeesId='$ParentId' and StuAdmFeesChId='$ChildId' limit 1";
                    ////$UpdChildRes = fexecute($UpdChildSql);
                }
            }
        }
        else
        {
            echo "Not Found";
        }
    }
}
?>