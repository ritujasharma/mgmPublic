<?
session_start();
$login_id=$_SESSION['login_id'];
$SpclId=$_REQUEST['del_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");

$SnSrNo=GetSnSrNo($sel_session);
$ExmSrNo=GetExmSrNo($ExmId);
if($_SESSION['CgId']!='')
{
    $sel_college=$_SESSION['CgId']; // For College Login...
}
extract($_POST);

if($FeeFormType=="1" OR $FeeFormType=="4")
{
    ?><script>$("#ExmId").prop("disabled",true);</script><?
    $ExmId = "0";
}
else
{
    ?><script>$("#ExmId").prop("disabled",false);</script><?
}
?>
<script>
    $(".abc").hide();
    $(".abc2").hide();
    $("#Entpdf").prop("disabled", true);
    $("#btn_generate_mandate").prop("disabled", true);
    $("#mode").val('Add');
</script>
<?
if($_GET['spcl_value']=='FeeFormType')
{
    $ArrBlank=["sel_session","ExmId","MandateNumberSearch"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    if ($ExmId=="0") 
    {
        select_session("1","","","","form-control input-sm",$disabled,'ajax_combo3("AdmFeesMandateListSave.php","#AdmFeesMandateListForm","#ShowList","",".body_overlay","ShowList")',"1");
    }
    else
    {
        select_session("1","","","","form-control input-sm",$disabled,'ajax_combo3("AdmFeesMandateListSave.php","#AdmFeesMandateListForm","#DivExamination","",".body_overlay","Session")',"1");
    }
}
elseif($_GET['spcl_value']=='Session')
{
    $ArrBlank=["ExmId","MandateNumberSearch"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_exm_def("1","1",$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("AdmFeesMandateListSave.php","#AdmFeesMandateListForm","#ShowList","",".body_overlay","ShowList")',"","1");  
}
elseif($_GET['spcl_value']=='GenerateAdmFeesMandate')
{
    $Module=get_val("SELECT CdCode FROM `codes` WHERE `CdType`='FormType' and CdId='$FeeFormType' limit 1","CdCode");
    $Curncy = "1";

    foreach($ArrMandateGenStat as $Key => $SingleInvId)
    {
        $AllInvoiceAmount = $_REQUEST["InvoiceAmount_".$SingleInvId];
        $TotalAllInvoiceAmount = $AllInvoiceAmount + $TotalAllInvoiceAmount;
    }
    $GenMandateAmnt = $TotalAllInvoiceAmount;

    $AllInvId = "|".implode('|', $ArrMandateGenStat)."|";

    foreach ($ArrAdmFeesInvMId as $Key => $SingleInvMId) 
    {
        if (in_array($SingleInvMId, $ArrMandateGenStat)) 
        {
           $ArrMandateGenInvNo[] = $ArrAdmFeesInvNo[$Key];
        }
    }
    $AllInvNo = "|".implode('|', $ArrMandateGenInvNo)."|";
    $AdmFeesMandateDate = date('Y-m-d'); 

    $ChkDupMndSrNo=get_val("select CId from counter where CSnNo='-11' and CounterFor='MndSrNo' limit 1","CId");
    if($ChkDupMndSrNo=='')
    {
        $InsMndSrNoCounter="insert into counter (`CSnNo`, `ExmId`, `CfCoId`, `CgCode`, `CgId`, `CoCode`, `EmId`, `CounterFor`, `Counter`, `CounterLock`) values ('-11', '-11', '-11', '-11', '-11', '-11', '-11', 'MndSrNo', '0', '0')";
        $ResMndSrNoCounter=fexecute($InsMndSrNoCounter);
    }    
    $OldCounter = get_val("SELECT Counter FROM `counter` WHERE `CounterFor`='MndSrNo'","Counter");
    $NewCounter = $OldCounter+1;
    ///$AdmFeesMandateNo = rand()."_".$NewCounter;
    $AdmFeesMandateNo = "MND2000".$NewCounter;

    $InsMandateSql = "INSERT INTO `AdmFeesMandate`(`AdmFeesMandateModule`,`AdmFeesMandateNo`, `AdmFeesMandateSnNo`, `AdmFeesMandateSnSrNo`, `AdmFeesMandateExmId`,`AdmFeesMandateCgId`, `AdmFeesMandateInv`,`AdmFeesMandateInvId`, `AdmFeesMandateAmnt`, `AdmFeesMandateDate`, `AdmFeesMandateGenStat`, `AdmFeesMandatePayStat`, `AdmFeesMandateStat`, `EntryStat`, `EntryBy`, `EntryTime`) VALUES ('$Module','$AdmFeesMandateNo','$sel_session','$SnSrNo','$ExmId','$sel_college','$AllInvNo','$AllInvId','$GenMandateAmnt','$AdmFeesMandateDate','1','0','1','E','$login_id','$CurrentTime')";
    $ResMandateSql = fexecute($InsMandateSql);
    $AdmFeesMandatId = $conn->insert_id;

    if ($ResMandateSql) 
    {
        $UpdCounter = "UPDATE counter set `Counter` ='$NewCounter' where `CounterFor`='MndSrNo'";
        $ResUpdCounter=fexecute($UpdCounter);
        ?>
            <script type="text/javascript">
                window.location.href = ('AdmFeesGeneratePdf.php?A=<?php echo base64_encode($AdmFeesMandatId);?>&B=<?php echo base64_encode('Mandate')?>&C=<? echo base64_encode($Module)?>');
            </script>
        <?
        ?>
            <script>
                ajax_combo3("AdmFeesMandateListSave.php","#AdmFeesMandateListForm","#ShowList","",".body_overlay","ShowList");
            </script>
        <?
        new_alert('fa fa-check', 'SUCCESS',' Mandate Generated Successfully...!', 'green', 'close','','','');
        exit();
    }
    else
    {
        new_alert('fa fa-warning', 'WARNING', 'Unable To Generate Mandate...!', 'Red', 'close','','','');
        exit();
    }
}
elseif($_GET['spcl_value']=='ShowList')
{
    $ArrBlank=["MandateNumberSearch"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ?>
        <script>
            $(".abc").show();
            $(".abc2").show();
            $("#Entpdf").prop("disabled", false);
        </script>
        <script>
            ajax_combo3("AdmFeesMandateListSave.php","#AdmFeesMandateListForm","#GeneratedMandateList","",".body_overlay","GeneratedMandateList");
        </script>
    <?
	require_once("AdmFeesMandateListTbl.php");
	
}
elseif($_GET['spcl_value']=='GeneratedMandateList')
{
    ?>
        <script>
            $(".abc").show();$(".abc2").show();
        </script>
    <?
    require_once("GenerateAdmFeesMandateList.php");
}
elseif($_GET['spcl_value']=='BtnSearch')
{
    
    $ValidArray=["MandateNumberSearch"];
    foreach($ValidArray as $Element)
    {
        if($$Element=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Enter All Fields...!', 'Red', 'close','','','',$Element);
            exit();
        }
    }
    ?><script>$(".abc2").show();</script><?
    require("GenerateAdmFeesMandateList.php");
}
elseif($_GET['spcl_value']=='EditGenMandate')
{
    $AdmFeesMandatId = $SpclId;
    $mode="Edit";
    ?>
        <script>
            $("#mode").val("Edit");
            $("#HidAdmFeesMandatId").val("<? echo $AdmFeesMandatId; ?>");
            $("#btn_generate_mandate").val("Update Invoice");
            $("#btn_generate_mandate").attr("onclick", 'ajax_combo3("AdmFeesMandateListSave.php","#AdmFeesMandateListForm","#ShowList","",".body_overlay","UpdateGenMandate")');
            $(".abc2").show();
        </script>
    <?
    require_once("AdmFeesMandateListTbl.php");
}
elseif($_GET['spcl_value']=='UpdateGenMandate')
{
    $mode="Edit";
    $UdpAdmFeesMandateDate = date('Y-m-d'); 
    ?>
    <script>
            $("#mode").val("Edit");
    </script>
    <?
    foreach($ArrMandateGenStat as $Key => $SingleInvNo)
    {
        $AllInvoiceAmount = $_REQUEST["InvoiceAmount_".$SingleInvNo];
        $TotalAllInvoiceAmount = $AllInvoiceAmount + $TotalAllInvoiceAmount;
    }
    $UpdGenMandateAmnt = $TotalAllInvoiceAmount;
    $UpdAllInvId = "|".implode('|', $ArrMandateGenStat)."|";

    foreach ($ArrAdmFeesInvMId as $Key => $SingleInvMId) 
    {
        if (in_array($SingleInvMId, $ArrMandateGenStat)) 
        {
           $ArrMandateGenInvNo[] = $ArrAdmFeesInvNo[$Key];
        }
    }
    $UpdAllInvNo = "|".implode('|', $ArrMandateGenInvNo)."|";

    $UpdMandateSql = "UPDATE `AdmFeesMandate` SET  `AdmFeesMandateInv`='$UpdAllInvNo',`AdmFeesMandateInvId`='$UpdAllInvId',`AdmFeesMandateAmnt`='$UpdGenMandateAmnt',`AdmFeesMandateDate`='$UdpAdmFeesMandateDate' WHERE `AdmFeesMandatId`='$HidAdmFeesMandatId' and `AdmFeesMandateStat`='1' and `EntryStat`='E'  limit 1";
    $ResUpdMandateSql=fexecute($UpdMandateSql);

    if($ResUpdMandateSql)
    {
        ?>
            <script>
                $("#mode").val("Add");
                $("#btn_generate_mandate").val("Generate Mandate");
                $("#btn_generate_mandate").attr("onclick", 'ajax_combo3("AdmFeesMandateListSave.php","#AdmFeesMandateListForm","#SaveMessage","",".body_overlay","GenerateAdmFeesMandate")');
                ajax_combo3("AdmFeesMandateListSave.php","#AdmFeesMandateListForm","#ShowList","",".body_overlay","ShowList");
            </script>
        <?
        new_alert('fa fa-check', 'SUCCESS', ' Mandate Updated Successfully...!', 'green', 'close','','','');
        exit();
    }
    else
    {
        new_alert('fa fa-warning', 'WARNING', 'Unable To Update Mandate...!', 'Red', 'close','','','');
        exit();
    }
}
?>