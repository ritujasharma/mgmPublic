<?
session_start();
$login_id=$_SESSION['login_id'];
$SpclId=$_REQUEST['del_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");

$SnSrNo=GetSnSrNo($sel_session);
$ExmSrNo=GetExmSrNo($ExmId);
extract($_POST);
?>
<script>
    $(".abc").hide();
    $(".abc2").hide();
    $("#Entpdf").prop("disabled", true);
    $("#btn_generate_invoice").prop("disabled", true);
    $("#mode").val('Add');
</script>
<?
if($_SESSION['CgId']!='')
{
    $sel_college=$_SESSION['CgId']; // For College Login...
}

if($FeeFormType=="1" OR $FeeFormType=="4")
{
    ?><script>$("#ExmId").prop("disabled",true);</script><?
    $ExmId = "0";
}
else
{
    ?><script>$("#ExmId").prop("disabled",false);</script><?
}

if($_GET['spcl_value']=='FeeFormType')
{
    $ArrBlank=["sel_session","ExmId","sel_faculty", "sel_course", "sel_branch", "EmId","sel_college"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_session("1","","","","form-control input-sm",$disabled,'ajax_combo3("AdmFeesOnlineStudListSave.php","#AdmFeesOnlineStudListForm","#DivExamination","",".body_overlay","Session")',"1");
}
elseif($_GET['spcl_value']=='Session')
{
    $ArrBlank=["ExmId","sel_faculty", "sel_course", "sel_branch", "EmId","sel_college"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }

    select_exm_def("1","1",$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("AdmFeesOnlineStudListSave.php","#AdmFeesOnlineStudListForm","#DivFaculty","",".body_overlay","Examination")',"","1");
}
elseif($_GET['spcl_value']=='Examination')
{
    $ArrBlank=["sel_faculty", "sel_course", "sel_branch", "EmId","sel_college"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }

    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("AdmFeesOnlineStudListSave.php","#AdmFeesOnlineStudListForm","#DivCourse","",".body_overlay","Faculty")',"","","","1");
}
elseif($_GET['spcl_value']=='Faculty')
{
    $ArrBlank=["sel_course", "sel_branch", "EmId","sel_college"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }

    select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("AdmFeesOnlineStudListSave.php","#AdmFeesOnlineStudListForm","#DivBranch","",".body_overlay","Course")',"","","","1");
}
elseif($_GET['spcl_value']=='Course')
{
    $ArrBlank=["sel_branch", "EmId","sel_college"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }

    select_branch("1","","0","form-control input-sm",$disabled,"",'ajax_combo3("AdmFeesOnlineStudListSave.php","#AdmFeesOnlineStudListForm","#DivExam","",".body_overlay","Branch")',"","1");
}
elseif($_GET['spcl_value']=='Branch')
{
    $ArrBlank=["EmId","sel_college"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_exam("1","","","form-control input-sm","","",'ajax_combo3("AdmFeesOnlineStudListSave.php","#AdmFeesOnlineStudListForm","#SaveMessage","",".body_overlay","Exam")',"","","","1");
}
elseif($_GET['spcl_value']=='Exam')
{
    $ArrBlank=["sel_college"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    if($_SESSION['CgId']=='')
    {
        $sel_college;
        ?>
        <script>
            ajax_combo3("AdmFeesOnlineStudListSave.php","#AdmFeesOnlineStudListForm","#DivCollege","",".body_overlay","ShowCollege");
        </script>
        <?
    }
    elseif($_SESSION['CgId']!='')
    {
        ?>
        <script>
            ajax_combo3("AdmFeesOnlineStudListSave.php","#AdmFeesOnlineStudListForm","#ShowList","",".body_overlay","ShowList");
        </script>
        <?
    }
}
elseif($_GET['spcl_value']=='ShowCollege')
{
    /*$condition = " where CfFcId ='$sel_faculty'";*/
    $Condition=" where CfFcId like '%|$sel_faculty|%' and CgId in (select CfCgId from cocolleges where SnNo='$sel_session' and CfIntkLvl='2' and CfCoId='$sel_course' and CfBrId='$sel_branch' and CfLevelId='$sel_level')";
    select_college("1","","","form-control input-sm",$disabled,$condition,"",'ajax_combo3("AdmFeesOnlineStudListSave.php","#AdmFeesOnlineStudListForm","#ShowList","",".body_overlay","ShowList");',$compl,$AllId,$AllLabel,$IncludeCgCode,"","1");
    $Condition="";
}
elseif($_GET['spcl_value']=='ShowList')
{
    if ($EmId!='' and $sel_college!='') 
	{
		?>
            <script>
                $(".abc").show();
                $(".abc2").show();
                $("#Entpdf").prop("disabled", false);
            </script>
            <script>
                ajax_combo3("AdmFeesOnlineStudListSave.php","#AdmFeesOnlineStudListForm","#GeneratedInvoiceList","",".body_overlay","GeneratedInvoiceList");
            </script>
        <?
		require_once("AdmFeesOnlineStudListTbl.php");
	}
}
elseif($_GET['spcl_value']=='GenerateAdmFeesInvoice')
{
    $Module=get_val("SELECT CdCode FROM `codes` WHERE `CdType`='FormType' and CdId='$FeeFormType' limit 1","CdCode");
    $Curncy = "1";

    if ($FeeFormType=="1") 
    {
        foreach($ArrStuInvGenStat as $Key => $SingleStuId)
        {
            $UnivFees = $_REQUEST["FeesType_1_".$SingleStuId];
            $ColgFees = $_REQUEST["FeesType_2_".$SingleStuId];
            $TotalUnivFeesAmnt = $UnivFees + $TotalUnivFeesAmnt;
            $TotalColgFeesAmnt = $ColgFees + $TotalColgFeesAmnt;
        }
    }
    elseif ($FeeFormType=="2") 
    {
        foreach($ArrStuInvGenStat as $Key => $SingleStuId)
        {
            $ExmFees = $_REQUEST["ExamFees_".$SingleStuId];
            $TotalUnivFeesAmnt = $ExmFees + $TotalUnivFeesAmnt;
        } 
    }

    $GenInvUnivFeesAmnt = $TotalUnivFeesAmnt;

    foreach ($ArrAllStuId as $Key => $SingleStuId) 
    {
        if (in_array($SingleStuId, $ArrStuInvGenStat)) 
        {
           $ArrInvGenStuAppNo[] = $ArrAllStuAppNo[$Key];
        }
    }

    $AllStuAppNo = "|".implode('|', $ArrInvGenStuAppNo)."|";
    $AllStuId = "|".implode('|', $ArrStuInvGenStat)."|"; 

    $ChkDupInvSrNo=get_val("select CId from counter where CSnNo='-11' and CounterFor='InvSrNo' limit 1","CId");
    if($ChkDupInvSrNo=='')
    {
        $InsInvSrNoCounter="insert into counter (`CSnNo`, `ExmId`, `CfCoId`, `CgCode`, `CgId`, `CoCode`, `EmId`, `CounterFor`, `Counter`, `CounterLock`) values ('-11', '-11', '-11', '-11', '-11', '-11', '-11', 'InvSrNo', '0', '0')";
        $ResInvSrNoCounter=fexecute($InsInvSrNoCounter);
    }    
    
    $OldCounter = get_val("SELECT Counter FROM `counter` WHERE `CounterFor`='InvSrNo'","Counter");
    $NewCounter = $OldCounter+1;
    $AdmFeesInvNo = "INV1000".$NewCounter;
    $AdmFeesInvDate = date('Y-m-d'); 

    $InsInvoiceMaster = "INSERT INTO `AdmFeesInvoiceMaster`(`AdmFeesInvModule`,`AdmFeesInvNo`, `AdmFeesInvSnNo`, `AdmFeesInvSnSrNo`, `AdmFeesInvExmId`, `AdmFeesInvExmSrNo`, `AdmFeesInvEmId`, `AdmFeesInvCgId`, `AdmFeesInvAmnt`,`AdmFeesInvCurncy`,`AdmFeesInvDate`,`AdmFeesInvGenStat`,`AdmFeesInvPayStat`, `AdmFeesInvStat`, `EntryStat`, `EntryBy`, `EntryTime`) VALUES ('$Module','$AdmFeesInvNo','$sel_session','$SnSrNo','$ExmId','$ExmSrNo','$EmId','$sel_college','$GenInvUnivFeesAmnt','$Curncy','$AdmFeesInvDate','1','0','1','E','$login_id','$CurrentTime')";
    $ResInvoiceMaster = fexecute($InsInvoiceMaster);
    $AdmFeesInvMId = $conn->insert_id;
   
    if ($ResInvoiceMaster) 
    {
        $UpdCounter = "UPDATE counter set `Counter` ='$NewCounter' where `CounterFor`='InvSrNo'";
        $ResUpdCounter=fexecute($UpdCounter);

        $InsInvoiceChild = "INSERT INTO `AdmFeesInvoiceChild`(`AdmFeesInvMId`,`AdmFeesInvChStuId`, `AdmFeesInvChAppNo`,`AdmFeesInvChUnivFees`,`AdmFeesInvChColgFees`,`AdmFeesInvChStat`, `EntryStat`, `EntryBy`, `EntryTime`) VALUES ('$AdmFeesInvMId','$AllStuId','$AllStuAppNo','$TotalUnivFeesAmnt','$TotalColgFeesAmnt','1','E','$login_id','$CurrentTime')";
        $ResInvoiceChild = fexecute($InsInvoiceChild);
    }
    if ($ResInvoiceChild) 
    {
        ?>
            <script type="text/javascript">
            	window.location.href = ('AdmFeesGeneratePdf.php?A=<?php echo base64_encode($AdmFeesInvMId);?>&B=<?php echo base64_encode('Invoice')?>&C=<?php echo base64_encode($Module)?>');
            </script>
        <?
        ?>
            <script>
                ajax_combo3("AdmFeesOnlineStudListSave.php","#AdmFeesOnlineStudListForm","#ShowList","",".body_overlay","ShowList");
            </script>
        <?
        new_alert('fa fa-check', 'SUCCESS',' Invoice Generated Successfully...!', 'green', 'close','','','');
        exit();
    }
    else
    {
        new_alert('fa fa-warning', 'WARNING', 'Unable To Generate Invoice...!', 'Red', 'close','','','');
        exit();
    }
}
elseif($_GET['spcl_value']=='GeneratedInvoiceList')
{
    ?>
        <script>
            $(".abc").show();$(".abc2").show();
        </script>
    <?
    require_once("GenerateAdmFeesInvoiceList.php");
}
elseif($_GET['spcl_value']=='EditGenInvoice')
{
    $AdmFeesInvMId = $SpclId;
    $mode="Edit";
    ?>
        <script>
            $("#mode").val("Edit");
            $("#HidAdmFeesInvMId").val("<? echo $AdmFeesInvMId; ?>");
            $("#btn_generate_invoice").val("Update Invoice");
            $("#btn_generate_invoice").attr("onclick", 'ajax_combo3("AdmFeesOnlineStudListSave.php","#AdmFeesOnlineStudListForm","#ShowList","",".body_overlay","UpdateGenInvoice")');
            $(".abc").show();
        </script>
    <?
    require_once("AdmFeesOnlineStudListTbl.php");
}
elseif($_GET['spcl_value']=='UpdateGenInvoice')
{
    $mode="Edit";
    $UdpAdmFeesInvDate = date('Y-m-d'); 
    ?>
    <script>
            $("#mode").val("Edit");
    </script>
    <?
    if ($FeeFormType=="1") 
    {
         foreach($ArrStuInvGenStat as $Key => $SingleStuId)
        {
            $UnivFees = $_REQUEST["FeesType_1_".$SingleStuId];
            $ColgFees = $_REQUEST["FeesType_2_".$SingleStuId];
            $TotalUnivFeesAmnt = $UnivFees + $TotalUnivFeesAmnt;
            $TotalColgFeesAmnt = $ColgFees + $TotalColgFeesAmnt;
        }
        
    }
    elseif ($FeeFormType=="2") 
    {
        foreach($ArrStuInvGenStat as $Key => $SingleStuId)
        {
            $ExmFees = $_REQUEST["ExamFees_".$SingleStuId];
            $TotalUnivFeesAmnt = $ExmFees + $TotalUnivFeesAmnt;
        }
    }   

    $UpdGenInvUnivFeesAmnt = $TotalUnivFeesAmnt;

    foreach ($ArrAllStuId as $Key => $SingleStuId) 
    {
        if (in_array($SingleStuId, $ArrStuInvGenStat)) 
        {
           $ArrInvGenStuAppNo[] = $ArrAllStuAppNo[$Key];
        }
    }
    
    $UpdAllStuAppNo = "|".implode('|', $ArrInvGenStuAppNo)."|";
    $UpdAllStuId = "|".implode('|', $ArrStuInvGenStat)."|";

    $UpdInvoiceMaster = "UPDATE `AdmFeesInvoiceMaster` SET `AdmFeesInvAmnt`='$UpdGenInvUnivFeesAmnt',`AdmFeesInvDate`='$UdpAdmFeesInvDate' WHERE `AdmFeesInvMId`='$HidAdmFeesInvMId' and `AdmFeesInvStat`='1' and `EntryStat`='E'  limit 1";
    $ResUpdInvoiceMaster=fexecute($UpdInvoiceMaster);

    $UpdInvoiceChild = "UPDATE  AdmFeesInvoiceChild set AdmFeesInvChStuId='$UpdAllStuId', AdmFeesInvChAppNo='$UpdAllStuAppNo', AdmFeesInvChUnivFees='$TotalUnivFeesAmnt', AdmFeesInvChColgFees='$TotalColgFeesAmnt' where AdmFeesInvMId='$HidAdmFeesInvMId' and AdmFeesInvChStat='1' limit 1";
    $ResInvoiceChild=fexecute($UpdInvoiceChild);
    if($ResInvoiceChild)
    {
        ?>
            <script>
                $("#mode").val("Add");
                $("#btn_generate_invoice").val("Generate Invoice");
                $("#btn_generate_invoice").attr("onclick", 'ajax_combo3("AdmFeesOnlineStudListSave.php","#AdmFeesOnlineStudListForm","#SaveMessage","",".body_overlay","GenerateAdmFeesInvoice")');
                ajax_combo3("AdmFeesOnlineStudListSave.php","#AdmFeesOnlineStudListForm","#ShowList","",".body_overlay","ShowList");
            </script>
        <?
        new_alert('fa fa-check', 'SUCCESS', ' Invoice Updated Successfully...!', 'green', 'close','','','');
        exit();
    }
    else
    {
        new_alert('fa fa-warning', 'WARNING', 'Unable To Update Invoice...!', 'Red', 'close','','','');
        exit();
    }
}
?>