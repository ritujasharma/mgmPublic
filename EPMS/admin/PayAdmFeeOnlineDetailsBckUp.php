<?php
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");

$CgId = $_SESSION['CgId'];
$CfFcId=$_SESSION['CfFcId'];
$StuUniqId = base64_decode($_REQUEST['A']);
$sel_faculty= base64_decode($_REQUEST['B']);
$sel_course= base64_decode($_REQUEST['C']);
$sel_branch= base64_decode($_REQUEST['D']);
///$sel_branch = get_val("select CfBrId from branch where branch_code='$sel_branch_code' and CfCoId='$sel_course' and IsActive ='1' limit 1","CfBrId");
$EmId= base64_decode($_REQUEST['E']);
$StuId= base64_decode($_REQUEST['F']);
$CgId= base64_decode($_REQUEST['G']);
$ADM_MODE = get_val("SELECT StuAdmMode from TabStuPersonal where StuId='$StuId' and StuUniqId='$StuUniqId' limit 1","StuAdmMode");

if ($CgId!='') 
{
    $ColgCondi = " and acad.StuAcadCgId='$CgId'";    
}
if(PARAM_CONFIG_MODE=="HBSU" AND $ADM_MODE=="2")
{   
    $TABLE_TABACAD = "TabStuAcademicTemp";
}
else
{
    $TABLE_TABACAD = "TabStuAcademic";
}

$SqlStudDetails="select per.StuFirstNameEng,per.StuMidNameEng,per.StuLastNameEng,per.StuRgNo,per.StuId,per.StuAppNo,per.StuSnNo,per.StuGender, res.StuPhyHand,res.StuSocialRes,res.StuConstiCate,acad.StuAcadFacId,acad.StuAcadCoId,acad.StuAcadBrId,acad.StuAcadEmId,acad.StuAcadCgId from  TabStuPersonal as per join TabStuReservation as  res ON per.StuId = res.StuId join $TABLE_TABACAD as acad ON per.StuId = acad.StuId where per.StuUniqId='$StuUniqId' and acad.StuAcadFacId='$sel_faculty' and acad.StuAcadCoId='$sel_course' and acad.StuAcadBrId='$sel_branch' and acad.StuAcadEmId='$EmId' and acad.StuStat='1' $ColgCondi";
$ResStudDetails=fexecute($SqlStudDetails);
$RowStudDetails=farray_fetch($ResStudDetails);
$FirstName = $RowStudDetails['StuFirstNameEng'];
$MidName = $RowStudDetails['StuMidNameEng'];
$LastName = $RowStudDetails['StuLastNameEng'];
$FullName = $FirstName." ".$MidName." ".$LastName;
$StuRgNo = $RowStudDetails['StuRgNo'];
$StuId = $RowStudDetails['StuId'];
$StuAppNo = $RowStudDetails['StuAppNo'];
$Gender = $RowStudDetails['StuGender'];
$StudentCategory = $RowStudDetails['StuConstiCate'];
$SocialReservation = $RowStudDetails['StuSocialRes'];
$IsHandicap = $RowStudDetails['StuPhyHand'];
$StuFacId = $RowStudDetails['StuAcadFacId'];
$StuCoId = $RowStudDetails['StuAcadCoId'];
$CoName=GetMasterName("Courses",$sel_course);
$StuBrId = $RowStudDetails['StuAcadBrId'];
$BrName=GetMasterName("branch",$sel_branch);
$StuEmId = $RowStudDetails['StuAcadEmId'];
$StuCgId = $RowStudDetails['StuAcadCgId'];
$StuClgType = get_val("select CfCgType from Colleges where CgId='$StuCgId' limit 1","CfCgType");
$StuSnNo = $RowStudDetails['StuSnNo'];
$SnSrNo=GetSnSrNo($StuSnNo);
$SnName=GetSnName($StuSnNo);
$EmName=GetEmName($StuEmId);
$StuNationality = get_val("SELECT StuNationality from TabStuAddress where StuId='$StuId' and StuUniqId='$StuUniqId' and StuStat='1' limit 1","StuNationality");
$StuQualLvl = get_val("SELECT MAX(StuQualLvl) as StuQualLvl from TabStuQualification where StuId='$StuId' and StuUniqId='$StuUniqId' and StuStat='1' limit 1","StuQualLvl");
$StuQualUni = get_val("SELECT StuQualUni from TabStuQualification where StuId='$StuId' and StuUniqId='$StuUniqId' and StuQualLvl='$StuQualLvl' and StuStat='1' limit 1","StuQualUni");

$UnivBoardSql = "SELECT UnivBoardIsHome,UnivBoardState,UnivBoardDist from UnivBoardMaster where UnivBoardId='$StuQualUni' and UnivBoardStat='1' and EntryStat='E' limit 1";
$ResUnivBoard = fexecute($UnivBoardSql);
$RowUnivBoard = farray_fetch($ResUnivBoard);
$IsHomeUniv = $RowUnivBoard['UnivBoardIsHome'];
$IsHomeState = $RowUnivBoard['UnivBoardState'];
$UnivDist = $RowUnivBoard['UnivBoardDist'];

$IsHomeDist=get_val("SELECT DsHome FROM `Districts` WHERE `CfDsId` = '$UnivDist' and DsStat='1' and EntryStat='E' limit 1","DsHome");

$FeesParentSql = "SELECT * FROM `StuAdmFeesParent` where StuAdmFeesSnNo='$StuSnNo' and StuAdmFeesCoId='$StuCoId' and StuAdmFeesCgId='$StuCgId' and StuAdmFeesEmId='$StuEmId' and StuAdmFeesStuId='$StuId' and  StuAdmFeesAppNo='$StuAppNo' and StuAdmFeesStat='1' and EntryStat='E' limit 1";
$ResFeesParent = fexecute($FeesParentSql);
$RowFeesParent = farray_fetch($ResFeesParent);

$GetStuAdmFeesId = $RowFeesParent['StuAdmFeesId'];
$GetStuAdmFeesTot = $RowFeesParent['StuAdmFeesTot'];
$ExpodeTotFees = array_filter(explode('|', $GetStuAdmFeesTot));
foreach ($ExpodeTotFees as $key => $Fees) 
{
    $TotFees+= $Fees;
}
$GetStuAdmFeesPaid = $RowFeesParent['StuAdmFeesPaid'];
$GetStudDueFees = $RowFeesParent['StuAdmFeesDue'];

////$GetStuAdmFeesHeadPayStat = get_val("SELECT StuAdmFeesHeadPayStat FROM `StuAdmFeesChild` where StuAdmFeesId='$GetStuAdmFeesId' and StuAdmFeesHeadStat='1' and EntryStat='E' limit 1","StuAdmFeesHeadPayStat");

$PaymentResCount = get_val("SELECT COUNT(*) as cnt from PaymentResponse where Module='AF' and StuId='$StuId' and PaymentStat='1'","cnt");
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
        vertical-align: middle!important;
    }
    .body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
    .body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
<script type="text/javascript">
function ToPdf()
{
    document.getElementById("PayAdmFeeOnlineDetailForm").target = "_blank";
    document.PayAdmFeeOnlineDetailForm.action = "PayAdmFeeOnlineRecieptPdf.php";
    document.PayAdmFeeOnlineDetailForm.submit();
}
function ToDetailPdf()
{
    document.getElementById("PayAdmFeeOnlineDetailForm").target = "_blank";
    document.PayAdmFeeOnlineDetailForm.action = "PayAdmFeeOnlineDetailRecieptPdf.php";
    document.PayAdmFeeOnlineDetailForm.submit();
}
</script>
</head>

<body>
<form method="post" name="PayAdmFeeOnlineDetailForm" id="PayAdmFeeOnlineDetailForm" autocomplete="off" class="form-group">
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
                <div class="row">   
                    <div class="col-md-9"> 
                        <strong>Admission Fees Details</strong>
                    </div>
                    <?php if(PARAM_CONFIG_MODE=="HBSU"){?>
                    <div class="col-md-3" style="float: right;">  
                        <?if ($PaymentResCount>0){?>
                            <button name="Entpdf" id="Entpdf" title="Fees Payment Reciept"  onclick='ToDetailPdf();' style="background-color: #ececec; border: #ededed;float: right;">Fees Payment Reciept <i class="fa fa-file-pdf-o" aria-hidden="true" style="color:red; height: 15px; font-size: 18px;"></i>
                            </button>
                        <?}?>
                       <!--  <button name="Entpdf" id="Entpdf" title="Fees Summary"  onclick='ToPdf();' style="background-color: #ececec; border: #ededed;float: right;">Fees Summary <i class="fa fa-file-pdf-o" aria-hidden="true" style="color:red; height: 15px; font-size: 18px;"></i>
                        </button> -->
                    </div>
                    <?}?>
                </div>
                
                
            </div>
            <div class="panel-body" style="background-color:#eeeeee;">
                <div class="row">
                    <div class="form-group col-md-2">
                        <label>Academic Year</label>
                        <input type="text" class="form-control input-sm" value="<?echo $SnName;?>" readonly/>
                    </div>
                    <div class="form-group col-md-3">
                        <label>Course</label>
                        <input type="text" class="form-control input-sm" value="<?echo $CoName;?>" readonly/>
                    </div>
                    <div class="form-group col-md-2">
                        <label>Exam</label>
                        <input type="text" class="form-control input-sm" value="<?echo $EmName;?>" readonly/>
                    </div>
                    <div class="form-group col-md-4">
                        <label>Student Name</label>
                        <input type="text" class="form-control input-sm" value="<?echo $FullName;?>" readonly/>
                    </div>
                    <div class="form-group col-md-2">
                        <label>Form No</label>
                        <input type="text" class="form-control input-sm" value="<?echo $StuAppNo;?>" readonly/>
                    </div>

                    <?php if ($GetStuAdmFeesId) {?>
                        <?php //if(PARAM_CONFIG_MODE!="HBSU"){?>
                        <div class="form-group col-md-2">
                            <label>Total Fees Amount</label>
                            <input type="text" class="form-control input-sm" value="<?php echo $TotFees;?>" readonly/>
                            <input type="hidden" name="HiddTotAmnt" id="HiddTotAmnt" class="form-control input-sm" value="<?php echo $GetStuAdmFeesTot;?>" readonly/>
                        </div>
                        <div class="form-group col-md-2">
                            <label>Paid Fees Amount</label>
                            <input type="text" class="form-control input-sm" value="<?php echo $GetStuAdmFeesPaid;?>" readonly>
                            <input type="hidden" name="HiddPaidAmnt" id="HiddPaidAmnt" class="form-control input-sm" value="<?php echo $GetStuAdmFeesPaid;?>" readonly/>
                        </div> 
                        <div class="form-group col-md-2">
                            <label>Due Fees Amount</label>
                            <input type="text" name="StuAdmFeesDue" id="StuAdmFeesDue" class="form-control input-sm" value="<?php echo $GetStudDueFees;?>" readonly/>
                        </div>
                        <?//}?>
                    <?}?>

                    <div class="form-group col-md-1">
                        <div style="margin-top:25px;">
                            <?php 
                                if ($StuUniqId!='') 
                                {
                                    $OnClickUrl = "window.location.assign('PayAdmFeeOnline.php')";
                                }
                                else
                                {
                                    $OnClickUrl = "window.location.assign('AdmFeeOnlineStudList.php')";
                                }
                            ?>
                            <button style="width:100%;" class="btn btn-danger btn-sm" type="button" name="BtnBack" onclick="<?echo $OnClickUrl;?>">Back</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="form-group col-md-8 col-md-offset-2">
            <?php 
            if(PARAM_CONFIG_MODE=="HBSU")
            {
                echo "<b><p style='color:red;'>Important Notice : Part Fee Amount Been Collected After Provisional, Actual Fee May Differ.</p></b>";
            }
            ?>
            <?php
                GetSchemeWiseFee($SnSrNo,$StuFacId,$StuCoId,$StuBrId,$StuEmId,$Gender,$StudentCategory,$IsHandicap,'',$SocialReservation,$StuClgType,$StuAppNo,$StuNationality,'1','0',$IsHomeUniv,$IsHomeState,$IsHomeDist,"False");

                $ListOfArrays = GetSchemeWiseFee($SnSrNo,$StuFacId,$StuCoId,$StuBrId,$StuEmId,$Gender,$StudentCategory,$IsHandicap,'',$SocialReservation,$StuClgType,$StuAppNo,$StuNationality,'0','0',$IsHomeUniv,$IsHomeState,$IsHomeDist,"True");

                $HeadArray = $ListOfArrays['ChildFeesHead'];
                $CompHeadIdArray = $ListOfArrays['ArrCompulsoryFeeHeads'];
                $HeadIdArray = $ListOfArrays['ArrFeeHeadId'];
                $HeadTypeArray = $ListOfArrays['ArrFeeHeadType'];
                $HeadAmountArray = $ListOfArrays['ArrFeeHeadAmount'];
                $TotalAdmFees = $ListOfArrays['TotalAdmFees'];
                $MinInstAmount = $ListOfArrays['MinInstAmount'];

                $MiniPayAmnt = GetModeWiseInitialFeeAmount($HeadArray,$CompHeadIdArray,$HeadIdArray,$HeadTypeArray,$HeadAmountArray,$TotalAdmFees,$MinInstAmount);

                if ($GetStuAdmFeesId=="") 
                {
                    $GetStudDueFees = $TotalAdmFees;
                }

                $InitialPayAmnt = min($MiniPayAmnt,$GetStudDueFees);
            ?>
            </div>
        </div>
        <input type="hidden" name="InitialPayAmnt" value="<?echo $InitialPayAmnt;?>">
        <input type="hidden" name="FeeFormType" value="1"><!--AF=1-->
        <input type="hidden" name="SingleReceipt" value="1"><!--AF=1-->
        <input type="hidden" name="StuUniqId" value="<?echo $StuUniqId;?>">
        <input type="hidden" name="StuAppNo" value="<?echo $StuAppNo;?>">
        <input type="hidden" name="StuId" value="<?echo $StuId;?>">
        <input type="hidden" name="sel_session" value="<?echo $StuSnNo;?>">
        <input type="hidden" name="SnSrNo" value="<?echo $SnSrNo;?>">
        <input type="hidden" name="sel_faculty" value="<?echo $StuFacId;?>">
        <input type="hidden" name="sel_course" value="<?echo $StuCoId;?>">
        <input type="hidden" name="sel_branch" value="<?echo $StuBrId;?>">
        <input type="hidden" name="EmId" value="<?echo $StuEmId;?>">
        <input type="hidden" name="sel_college" value="<?echo $StuCgId;?>">
        <input type="hidden" name="SnName" value="<?echo $SnName;?>">
        <input type="hidden" name="CoName" value="<?echo $CoName;?>">
        <input type="hidden" name="BrName" value="<?echo $BrName;?>">
        <input type="hidden" name="EmName" value="<?echo $EmName;?>">
        <input type="hidden" name="ADM_MODE" value="<?echo $ADM_MODE;?>">
        <div class="SaveMsg" id="SaveMsg"></div>
    </div>
</form>
<?
///if($GetStuAdmFeesHeadPayStat==1)
if ($PayMode=="") 
{
    ?>
    <script type="text/javascript">
        $("#btn_payoffline").prop("disabled",true);
        $("#btn_payoffline").attr("onclick","#");
        
        $("#btn_payonline").prop("disabled",false);
        $("#btn_payonline").attr("onclick",'return ajax_combo3("PayAdmFeeOnlineDetailsSave.php","#PayAdmFeeOnlineDetailForm","#SaveMsg","",".body_overlay","SaveAdmFees");');
    </script>
    <? 
}
if(PARAM_CONFIG_MODE=="XHBSU" AND $ADM_MODE=="2")
{
    if ($PaymentResCount>0)
    {
    ?>
    <script type="text/javascript">
        $("#btn_payonline").val("Paid");
        $("#btn_payonline").prop("disabled",true);
        $("#btn_payonline").attr("onclick","#");
       
        $("#btn_payoffline").attr("style","display:none;");

        $("#PayMode").prop("disabled",true);
        $("#PayMode").attr("onclick","#");
    </script>
    <? 
    }
}
elseif($GetStuAdmFeesId!="")
{  
    if ($GetStuAdmFeesPaid==$TotFees) 
    {
    ?>
    <script type="text/javascript">
        $("#btn_payonline").val("Paid");
        $("#btn_payonline").prop("disabled",true);
        $("#btn_payonline").attr("onclick","#");
       
        $("#btn_payoffline").attr("style","display:none;");

        $("#PayMode").prop("disabled",true);
        $("#PayMode").attr("onclick","#");
    </script>
    <?  
    }
}
?>
</body>
</html>