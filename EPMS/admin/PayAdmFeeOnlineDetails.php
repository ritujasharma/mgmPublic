<?php
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
// echo "<pre>";
// print_r($_SESSION);
// foreach ($_GET as $key => $value) 
// {
//    echo "<br>$key -- "; echo base64_decode($value);
// }
// echo "</pre>";
$CgId = $_SESSION['CgId'];
$CfFcId=$_SESSION['CfFcId'];

$StuUniqId = base64_decode($_REQUEST['A']); // Unique Id
$sel_faculty= base64_decode($_REQUEST['B']); // Faculty Id
$sel_course= base64_decode($_REQUEST['C']); // Course Id
$sel_branch= base64_decode($_REQUEST['D']); // Branch Id
$EmId= base64_decode($_REQUEST['E']); // Exam Id
$StuId= base64_decode($_REQUEST['F']); // Student Id
$CgId= base64_decode($_REQUEST['G']); // College Id
$StuTyp= base64_decode($_REQUEST['XYZ']); // late entry
$EmSrNo=GetEmSrNo($EmId); // Exam serial number

if ($CgId!='') 
{
    if ($EmSrNo=="1" OR $StuTyp=="LAT") 
    {
        $ColgCondi = " and acad.StuAcadCgId='$CgId'";  
    }
    elseif($EmSrNo != "1")
    {
        $ColgCondi = " and CgId='$CgId'"; 
    }
}

$SqlStudDetails="SELECT per.StuFirstNameEng,per.StuMidNameEng,per.StuLastNameEng,per.StuRgNo,per.StuId,per.StuUniqId,per.StuAppNo,per.StuSnNo,per.StuGender, res.StuPhyHand,res.StuSocialRes,res.StuConstiCate,res.StuAdmScheme,res.StuNonCrmCert FROM  TabStuPersonal AS per JOIN TabStuReservation AS res ON per.StuId = res.StuId WHERE per.stuId='$StuId' and per.StuStat='1'";

$ResStudDetails=fexecute($SqlStudDetails);
$RowStudDetails=farray_fetch($ResStudDetails);

$FirstName = $RowStudDetails['StuFirstNameEng'];
$MidName = $RowStudDetails['StuMidNameEng'];
$LastName = $RowStudDetails['StuLastNameEng'];
$FullName = $FirstName." ".$MidName." ".$LastName;
$StuId = $RowStudDetails['StuId'];
$StuUniqId = $RowStudDetails['StuUniqId'];
$Gender = $RowStudDetails['StuGender'];
$StudentCategory = $RowStudDetails['StuConstiCate'];
$SocialReservation = $RowStudDetails['StuSocialRes'];
$IsHandicap = $RowStudDetails['StuPhyHand'];
$StuAdmScheme = $RowStudDetails['StuAdmScheme'];
$StuNonCrmCert = $RowStudDetails['StuNonCrmCert'];
$StuNationality = get_val("SELECT StuNationality from TabStuAddress where StuId='$StuId' and StuUniqId='$StuUniqId' and StuStat='1' limit 1","StuNationality");
$StuRgNo = $RowStudDetails['StuRgNo'];
$StuAppNo = $RowStudDetails['StuAppNo'];
$StuSnNo = $RowStudDetails['StuSnNo'];
$StuFormNo=get_val("select FormNo from icrregnforms where StuId='$StuId' and CfCoId='$sel_course' limit 1","FormNo");

// Mamta
$RegStuCdId = get_val("SELECT CdId FROM `codes` WHERE `CdType` = 'DAdmTyp' AND CdCode = 'REG' LIMIT 1","CdId");
$LateStuCdId = get_val("SELECT CdId FROM `codes` WHERE `CdType` = 'DAdmTyp' AND CdCode = 'LAT' LIMIT 1","CdId");
$IsStuLateralOrRegular = get_val("SELECT StuAcadEmId AS AdmissionExamId from TabStuAcademic where StuStat='1' and StuId='$StuId' AND StuAcadEmId = $EmId AND StuAdmType = $LateStuCdId LIMIT 1","AdmissionExamId");

if ($IsStuLateralOrRegular) 
{
    $StudentAdmissionMode = $LateStuCdId; // Late Entry Student
}
else
{
    $StudentAdmissionMode = $RegStuCdId; // Fresh/Regular Students
}
// echo "<br>Reg / Rep -- > ".$StudentAdmissionMode;
// Mamta


$ADM_MODE = 0;
$SnCalForId = 0;
$ADM_MODE = get_val("SELECT StuAdmMode from TabStuPersonal where StuId='$StuId' and StuUniqId='$StuUniqId' limit 1","StuAdmMode");
if($StuTyp=="BR_CHNG") 
{
    $SnCalCondition = " and CdCode='BRCHF'";
    $ApprvCondition = " and ApproveStat IN ('IA','A','7','8','9')";
    $CdIdForBrChng = base64_decode($_REQUEST['BcId']);
    $SqlStudReqDetails = "SELECT * FROM `CorrectionRequest` where StuId ='$StuId' AND ReqType = '$CdIdForBrChng'".$ApprvCondition;
    $ResStudReqDetails=fexecute($SqlStudReqDetails);
    $RowStudReqDetails=farray_fetch($ResStudReqDetails);

    $StuSnNo = $RowStudReqDetails['StuSnNo'];
    $StuCoId = $RowStudReqDetails['EsCoId'];
    $StuFacId = get_val("select CfFcId from Courses where CfCoId='$StuCoId' and CoStat='1' and EntryStat='1'","CfFcId");

    $NewData = $RowStudReqDetails['NewData'];
    $ExplodeNewData = array_filter(explode('|', $NewData));
                                
    $StuReqBrId = $ExplodeNewData[1];
    $StuReqEmId = $ExplodeNewData[2];
    $StuReqCgId = $ExplodeNewData[3];

    $StuBrId = $StuReqBrId;
    $StuEmId = $StuReqEmId;
    $StuCgId = $StuReqCgId;
    $StuAdmScheme = get_val("SELECT QuotaId from CtQuotaType where QuotaCode='ACap' and QuotaStat='1' and EntryStat='E' limit 1","QuotaId");
}
elseif ($EmSrNo == "1" OR $StuTyp=="LAT") 
{
    $SnCalCondition = " and CdCode='ADMFS'";

    if(PARAM_CONFIG_MODE=="HBSU" AND $ADM_MODE=="2")
    {   
        $TABLE_TABACAD = "TabStuAcademicTemp";
    }
    else
    {
        $TABLE_TABACAD = "TabStuAcademic";
    }

    $SqlStudAcadDetails = "select acad.StuAcadFacId,acad.StuAcadCoId,acad.StuAcadBrId,acad.StuAcadEmId,acad.StuAcadCgId from $TABLE_TABACAD as acad where  acad.StuAcadEmId='$EmId' and acad.StuStat='1' and StuId='$StuId' $ColgCondi";
    $ResStudAcadDetails=fexecute($SqlStudAcadDetails);
    $RowStudAcadDetails=farray_fetch($ResStudAcadDetails);

    $StuSnNo = $StuSnNo;
    $StuFacId = $RowStudAcadDetails['StuAcadFacId'];
    $StuCoId = $RowStudAcadDetails['StuAcadCoId'];
    $StuBrId = $RowStudAcadDetails['StuAcadBrId'];
    $StuEmId = $RowStudAcadDetails['StuAcadEmId'];
    $StuCgId = $RowStudAcadDetails['StuAcadCgId'];
}
elseif($EmSrNo != "1")
{
    /*
        ------------------- Mamta --------------------- 
        Data from CtStuWrkFlwElgMaster for another year/sem admission
    */

    // After Branch Changed, fetch fees condition if student changes branch then they come under open quota/cat compulsory
    if ($StuTyp == 'BR_CHNGED') 
    {
        $StuAdmScheme = get_val("SELECT QuotaId from CtQuotaType where QuotaCode='ACap' and QuotaStat='1' and EntryStat='E' limit 1","QuotaId");
    }
    
    $SnCalCondition = " and CdCode='ADMFS'";

    $CurrentSnNo = base64_decode($_REQUEST['S']);
    $ArrOfStuRgNo=$_SESSION['ArrOfStuRgNo'];
    $ImplodeStuRgNo= "'".implode("','",$ArrOfStuRgNo)."'";
    $GetDataFromWrkElgMaster = "SELECT * FROM `CtStuWrkFlwElgMaster` WHERE ElgStat=1 and WrkFlwId = 2 AND RgNo IN ($ImplodeStuRgNo) AND EmId = '$EmId' AND CgId='$CgId'";
    $ResDataFromWrkElgMaster=fexecute($GetDataFromWrkElgMaster);
    $RowDataFromWrkElgMaster=farray_fetch($ResDataFromWrkElgMaster);
    $PrevStuSnNo = $StuSnNo;
    $StuSnNo = $CurrentSnNo;
    $StuCoId = $sel_course;
    $StuFacId = $sel_faculty;
    $StuBrId = $sel_branch;
    $StuEmId = $EmId;
    $StuCgId = $CgId;
    $ExmId = $RowDataFromWrkElgMaster['ExmId'];
    /* ------------------- Mamta --------------------- */

    // $SqlStudAcadDetails = "select * from `CtAdmsnForm` where EmId ='$EmId' and FormNo='$StuFormNo' $ColgCondi";
    // $ResStudAcadDetails=fexecute($SqlStudAcadDetails);
    // $RowStudAcadDetails=farray_fetch($ResStudAcadDetails);

    // $PrevStuSnNo = $StuSnNo;
    // $StuSnNo = $RowStudAcadDetails['SnNo'];
    // $StuCoId = $RowStudAcadDetails['CfCoId'];
    // $StuFacId = get_val("select CfFcId from Courses where CfCoId='$StuCoId' and CoStat='1' and EntryStat='1'","CfFcId");
    // $StuBrId = $RowStudAcadDetails['CfBrId'];
    // $StuEmId = $RowStudAcadDetails['EmId'];
    // $StuCgId = $RowStudAcadDetails['CgId'];
}

if ($ADM_MODE=="1")//direct mode
{
    $SnCalForId = get_val("SELECT CdId  FROM `codes` WHERE `CdType` = 'SNCAL' $SnCalCondition limit 1","CdId");
}
else{ $SnCalForId = "0"; }


$SnSrNo=GetSnSrNo($StuSnNo);
$SnName=GetSnName($StuSnNo);
$CoName=GetMasterName("Courses",$StuCoId);
$CfLevelId = get_val("SELECT CfLevelId FROM `Courses` where CfCoId='$StuCoId' and CoStat='1' and EntryStat='1'","CfLevelId");
$EmName=GetEmName($StuEmId);
$BrName=GetMasterName("branch",$StuBrId);
$StuClgType = get_val("select CfCgType from Colleges where CgId='$StuCgId' limit 1","CfCgType");
$StuClgStat = get_val("select CfCgStat from Colleges where CgId='$StuCgId' limit 1","CfCgStat");

$StuQualLvl = get_val("SELECT MAX(StuQualLvl) as StuQualLvl from TabStuQualification where StuId='$StuId' and StuUniqId='$StuUniqId' and StuStat='1' limit 1","StuQualLvl");

$StuQualUni = get_val("SELECT StuQualUni from TabStuQualification where StuId='$StuId' and StuUniqId='$StuUniqId' and StuQualLvl='$StuQualLvl' and StuStat='1' limit 1","StuQualUni");

if ($StuQualLvl=="" AND PARAM_CONFIG_MODE=="HBSU" AND $PrevStuSnNo=="1") 
{
    $StuQualUni = get_val("SELECT UnivBoardId FROM `UnivBoardMaster` WHERE `UnivBoardIsHome` = '1' AND `UnivBoardCurrent` = '1' AND `UnivBoardStat`= '1' and `EntryStat`='E' limit 1","UnivBoardId");
}

$UnivBoardSql = "SELECT UnivBoardIsHome,UnivBoardState,UnivBoardDist from UnivBoardMaster where UnivBoardId='$StuQualUni' and UnivBoardStat='1' and EntryStat='E' limit 1";
$ResUnivBoard = fexecute($UnivBoardSql);
$RowUnivBoard = farray_fetch($ResUnivBoard);
$IsHomeUniv = $RowUnivBoard['UnivBoardIsHome'];
$IsHomeState = $RowUnivBoard['UnivBoardState'];
$UnivDist = $RowUnivBoard['UnivBoardDist'];

$IsHomeDist=get_val("SELECT DsHome FROM `Districts` WHERE `CfDsId` = '$UnivDist' and DsStat='1' and EntryStat='E' limit 1","DsHome");

/* ---------------------- Get PaymentGateway Status API ---------------------- */

    ///include('PayStatApi.php');
    // StuSnNo ( para added in function )
    $IsPendingPayReq = PgStatusApiCall($StuId,'AF',$CurrentTime,$StuSnNo);
    if ($IsPendingPayReq == 'Paid') 
    {
        $IsPendingPayReq = 'False';
    }
    else 
    {
        $PendingPayReqChk = get_val("SELECT PaymentId FROM `PaymentResponse` WHERE `StuId` = '$StuId' and Module='AF' and `PaymentStat` = '0' and ( Msg IS NULL OR Msg LIKE '%Pending%') and SnNo = '$StuSnNo' LIMIT 1","PaymentId");
        if ($PendingPayReqChk) { $PendingPayReqChk = 1; }
    }

/* ---------------------- Get PaymentGateway Status API ---------------------- */

/* ---------------------- Fetch Fees Detail ---------------------- */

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

/* ---------------------- Fetch Fees Detail ---------------------- */

//$GetStuAdmFeesHeadPayStat = get_val("SELECT StuAdmFeesHeadPayStat FROM `StuAdmFeesChild` where StuAdmFeesId='$GetStuAdmFeesId' and StuAdmFeesHeadStat='1' and EntryStat='E' limit 1","StuAdmFeesHeadPayStat");

if (PARAM_CONFIG_MODE=="HBSU") 
{
    $PaymentResCount = get_val("SELECT COUNT(*) as cnt from PaymentResponse where Module='AF' and StuId='$StuId' and PaymentStat='1'","cnt");
}
else
{
    $PaymentResCount = get_val("SELECT COUNT(*) as cnt from PaymentResponse where Module='AF' and StuId='$StuId' and CoId='$StuCoId' and CgId='$StuCgId' and EmId='$StuEmId' and PaymentStat='1'","cnt");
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
            vertical-align: middle!important;
        }
        .body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
        .body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
    </style>
    <script type="text/javascript">
        /*function ToPdf()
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
        }*/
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
                    <div class="form-group col-md-4">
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
                /*New Fees Function*/

                $SqlFeeHeadMaster="SELECT CdId,CdDesc FROM `codes` WHERE `CdType` LIKE '%FormType%'";
                $ResFeeHeadMaster=fexecute($SqlFeeHeadMaster);
                unset($ArrHeadMId); unset($ArrHeadMDesc);
                while($GetFeeHeadMaster=farray_fetch($ResFeeHeadMaster))
                {
                    extract($GetFeeHeadMaster);
                    $ArrHeadMId[]=$CdId;
                    $ArrHeadMDesc[]=$CdDesc;
                }
                /*
                    echo "<b>[<br> Session -> ".$SnSrNo.",<br> Faculty Id -> ".$StuFacId.",<br> Course -> ".$StuCoId.",<br> Branch -> ".$StuBrId.",<br> Exam -> ".$StuEmId.",<br> Gender -> ".$Gender.",<br> Category -> ".$StudentCategory.",<br> Handicap -> ".$IsHandicap.",<br> College Stat -> ".$StuClgStat.",<br> Social Resrvation -> ".$SocialReservation.",<br> college type -> ".$StuClgType.",<br> App No -> ".$StuAppNo.",<br> Nationality -> ".$StuNationality.",<br> Home University -> ".$IsHomeUniv.",<br> Home Stat -> ".$IsHomeState.",<br> Home district -> ".$IsHomeDist.",<br> (Reservation Table) Admission scheme -> ".$StuAdmScheme.",<br> Non Cremey Certi -> ".$StuNonCrmCert."<br>]</b> <br><br>";
                */
                $ArrOfData = GetSchemeWiseFeeDetails($SnSrNo,$StuFacId,$StuCoId,$StuBrId,$StuEmId,$Gender,$StudentCategory,$IsHandicap,$StuClgStat,$SocialReservation,$StuClgType,$StuAppNo,$StuNationality,$IsHomeUniv,$IsHomeState,$IsHomeDist,$StuAdmScheme,$StuNonCrmCert,$StudentAdmissionMode);
                // echo "<pre>"; print_r($ArrOfData);
                $FeeSchmId = $ArrOfData['FeeSchmId'];
                $FeeSchm = $ArrOfData['FeeSchm'];

                $FeesFor = $ArrOfData['ParentFeesHead']; // fee for which form array
                $HeadArray = $ArrOfData['ChildFeesHead'];
                $CompHeadIdArray = $ArrOfData['ArrCompulsoryFeeHeads'];
        
                $FeeIdArray = $ArrOfData['ArrFeeId'];   // fees structure auto id
                $HeadIdArray = $ArrOfData['ArrFeeHeadId'];
                $HeadTypeArray = $ArrOfData['ArrFeeHeadType'];
                $HeadAmountArray = $ArrOfData['ArrFeeHeadAmount'];

                $CombineHeadAmnt = $ArrOfData['ArrOfCombineHeadAmnt'];
                $TotalAdmFees = $ArrOfData['TotalAdmFees'];
                $MinInstAmount = $ArrOfData['MinInstAmount'];

                foreach ($CompHeadIdArray as $key => $CompHeadId) 
                {
                    $ArrCompHeadNm[$CompHeadId] = get_val("SELECT CdDesc from codes where CdType='HeadType' and CdId='$CompHeadId' limit 1","CdDesc");
                }
                ///$TdColSpan = SizeOf($ArrCompHeadNm)*4;
                $TdColSpan = 4;
            ?>
            <table class="table table-bordered">
                <thead>
                    <tr><th colspan="<?php echo $TdColSpan;?>"><?php echo $FeeSchm;?></th></tr>
                    <tr>
                        <th width="5%">SrNo.</th>
                        <th>Fees Label</th>
                        <th align='center' colspan='2'>Fees Amount</th>
                        <?php
                            /*foreach ($ArrCompHeadNm as $ComHeadkey => $CompHeadNm) 
                            {
                                echo "<th align='center' colspan='2'>".$CompHeadNm." Fees</th>";
                            }*/
                        ?>
                    </tr>
                </thead>
                <tbody>
                <?php
                if ($TotalAdmFees==0) 
                {
                    ?>
                    <tr>
                        <td colspan="<?php echo $TdColSpan;?>" align="center">
                            <p style="color:red;padding: 3px;margin:0px;">No Fees Configuration Suitable For This Student Profile...</p>
                        </td>
                    </tr>
                    <?php
                }
                else
                {
                    ?>
                    <!-- <tr>
                        <td colspan="<?php //echo $TdColSpan;?>"><?php //echo $FeesFor;?></td>
                    </tr> -->
                    <?php
                    // form type array
                    foreach ($ArrHeadMId as $key => $HeadMId) 
                    {
                        $FinalFeesFor = $FeesFor[$key];
                        $FinalFeeIdArray = $FeeIdArray[$key];
                        $FinalHeadArray = $HeadArray[$key];
                        $FinalHeadTypeArray = $HeadTypeArray[$key];
                        $FinalHeadAmountArray = $HeadAmountArray[$key];

                        if ($FinalFeesFor!="" and !empty($FeeIdArray[$key])) 
                        {
                            ?>
                            <tr>
                                <td colspan="<?php echo $TdColSpan;?>"><?php echo $FinalFeesFor;?></td>
                            </tr>
                            <?php
                            foreach ($FinalFeeIdArray as $key => $EachId) 
                            {   
                                $EachHeadAmnt = array_filter(explode("|", $FinalHeadAmountArray[$EachId]));

                                $ArrEachHeadAmnt[$EachId]=$EachHeadAmnt;
                                ?>
                                <tr>
                                    <td align="center">
                                        <?php echo ++$HCount;?>
                                    </td>
                                    <td>
                                        <?php echo $FinalHeadArray[$EachId];?>
                                    </td>
                                    <?php 
                                        /*foreach ($ArrCompHeadNm as $ComHeadkey => $CompHeadNm) 
                                        {
                                            $Amnt = $EachHeadAmnt[$ComHeadkey];
                                            if ($Amnt=="") 
                                            {
                                                $Amnt = "0";
                                            }
                                            echo"<td style='border-right:0px;width:10px;text-align:right'><i class='fa fa-inr'></i></td>
                                            <td style='border-left:0px;text-align:left'>".$Amnt."</td>";
                                        }*/
                                    ?>

                                    <?php 
                                        $Amnt = $CombineHeadAmnt[$EachId];
                                        if ($Amnt=="") 
                                        {
                                            $Amnt = "0";
                                        }
                                        echo"<td style='border-right:0px;width:10px;text-align:right'><i class='fa fa-inr'></i></td>
                                        <td style='border-left:0px;text-align:left'>".$Amnt."</td>";
                                    ?>
                                </tr>
                                <?   
                            } 
                        }
                    } // End foreach

                    ?>
                        <!-- <tr>
                            <td colspan="2"><b>SubTotal</b></td>
                            <?php 
                               /* foreach ($ArrCompHeadNm as $ComHeadkey => $CompHeadNm) 
                                {
                                    $SubAmnt = array_sum(array_column($ArrEachHeadAmnt, $ComHeadkey));
                                    ?>
                                    <td style='border-right:0px;width:10px;text-align:right'><i class='fa fa-inr'></i></td>
                                    <td style='border-left:0px;text-align:left'> <?php echo $SubAmnt;?></td>
                                    <?php
                                    $TotalAmnt += $SubAmnt;
                                } 

                                $TotalAmnt = array_sum($CombineHeadAmnt);*/
                            ?>    
                        </tr> -->
                        <tr>
                            <td colspan="2">Total</td>
                            <td align="center" colspan="<?php echo $TdColSpan;?>"><i class='fa fa-inr'></i> <?php echo $TotalAdmFees;?></td>
                        </tr>
                <?php
                /*New Version*/
                
                // get all the head from differt form type and store in single array
                foreach ($HeadIdArray as $key => $EachHeadIdArray) 
                {
                    foreach ($EachHeadIdArray as $key1 => $HeadId) 
                    { 
                        $All_HeadId[] = $HeadId;
                    }
                }
                // All fees label
                foreach ($HeadArray as $key => $EachHeadArray) 
                {
                    foreach ($EachHeadArray as $key1 => $HeadArray) 
                    { 
                        $All_HeadArray[] = $HeadArray;
                    }
                }
                // univ/college
                foreach ($HeadTypeArray as $key => $EachHeadTypeArray) 
                {
                    foreach ($EachHeadTypeArray as $key1 => $HeadTypeArray) 
                    { 
                        $All_HeadTypeArray[] = $HeadTypeArray;
                    }
                }

                foreach ($HeadAmountArray as $key => $EachHeadAmountArray) 
                {
                    foreach ($EachHeadAmountArray as $key1 => $HeadAmountArray) 
                    { 
                        $All_HeadAmountArray[] = $HeadAmountArray;
                    }
                }

                // get minimum installment amount if part payment
                $MiniPayAmnt = GetModeWiseInitialFeeAmount($All_HeadArray,$CompHeadIdArray,$All_HeadId,$All_HeadTypeArray,$All_HeadAmountArray,$TotalAdmFees,$MinInstAmount);

                if ($GetStuAdmFeesId=="") 
                {
                    $GetStudDueFees = $TotalAdmFees;
                }
                /*New Version*/

                /*ALLOW_PARTIAL_PAYMENT = 1 Total Fees will be pay in same amount of installment*/
                if(ALLOW_PARTIAL_PAYMENT=="1")
                {
                    $InitialPayAmnt = $MinInstAmount;
                    if($GetStudDueFees<$MinInstAmount)
                    {
                        $InitialPayAmnt = $GetStudDueFees;
                    }
                   
                    if($MinInstAmount < $TotalAdmFees)
                    {
                        $ArrStuPartPayDetails = GetPartPaymentData('AF',$StuSnNo,$StuCoId,$StuEmId,$StuCgId,$StuId);
                        $SizeOfArrPart =SizeOf($ArrStuPartPayDetails);

                        $ArrOfStuPartAmnt = $ArrStuPartPayDetails['ArrOfStuPartAmnt'];
                        $ArrOfInitiateTime = $ArrStuPartPayDetails['ArrOfInitiateTime'];
                        $ArrOfMsg = $ArrStuPartPayDetails['ArrOfMsg'];
                        ?>
        
                        <?php
                        if($SizeOfArrPart>0)
                        {
                            ?>
                            <tr>
                                <td colspan="<?php echo $TdColSpan;?>"><b>Installment Details :</b></td>
                            </tr>
                            <tr>
                                <td> SrNo.</td>
                                <td> Installment Amount </td>
                                <td> Status and Mode</td>
                                <td> Payment Date</td>
                            </tr>
                            <?php
                        }
                        ?>
                        <?php
                        foreach ($ArrOfStuPartAmnt as $PartKey => $PartAmnt) 
                        {
                            $PaymntTime = date('d-m-Y',strtotime($ArrOfInitiateTime[$PartKey]));
                            $PaymntResMsg = $ArrOfMsg[$PartKey];
                            $ExpldPaymntMsg = array_filter(explode("|", $PaymntResMsg));
                            $PaymntMsg = $ExpldPaymntMsg[4];
                            ?>
                            <tr>
                                <td> <?php echo ++$SrNoCnt;?>)</td>
                                <td><i class='fa fa-inr'></i> <?php echo $PartAmnt;?></td>
                                <td>Paid  - <?php echo $PaymntMsg;?></td>
                                <td><?php echo $PaymntTime;?></td>
                            </tr>
                            <!--<tr>
                                <td rowspan="6"> <?php //echo ++$Cnt;?>)</td>
                            </tr>
                            <tr>
                                <td> Installment Amount </td>
                                <td><i class='fa fa-inr'></i> <?php //echo $PartAmnt;?></td>
                            </tr>
                            <tr>
                                <td> Payment Status </td>
                                <td> Paid</td>
                            </tr>
                            <tr>
                                <td> Payment Mode </td>
                                <td>  ONLINE - <?php //echo $PaymntMsg;?></td>
                            </tr>
                            <tr>
                                <td> Payment Date </td>
                                <td><?php //echo $PaymntTime;?></td>
                            </tr>-->
                            <?
                        }
                    }
                }
                else
                {
                    $InitialPayAmnt = min($MiniPayAmnt,$GetStudDueFees);
                }
                /*ALLOW_PARTIAL_PAYMENT = 1 Total Fees will be pay in same amount of installment*/
                ?>
                <tr>
                    <td colspan="2">Amount To Be Pay :</td>
                    <td align="center" colspan="<?php echo $TdColSpan;?>"><i class='fa fa-inr'></i> <?php echo $InitialPayAmnt;?></td>
                </tr>

                <?php
                    //Payment status API Call & updation using payresponse.php included within this file
                    //include('PayStatApi.php');

                    $IsSessionActive = CheckSessionForPayment($ADM_MODE,$SnCalForId,$StuSnNo,$StuCoId,$StuClgType,$StuCgId,$CfLevelId,$StuEmId);
                    //echo $IsSessionActive="True";

                    $IsEligible = CheckEligibilityForPayment($ADM_MODE,$StuUniqId,$StuId,$StuCoId,$StuBrId,$StuCgId);
                    //echo $IsEligible="True";

                        //To Control Access Link Based On Session 
                        $ErrMsg="Session has been closed for payment....!";
                        
                        if($IsSessionActive=="True")
                        {
                            $ErrMsg="Your Application Eligibility Is Not Yet Approved By College. You Can Pay Fees After College Approves Your Application..!";

                            if($IsEligible=="True")
                            {
                                if ($_SESSION['CgId']!='' OR $_SESSION['uniq_id']!='') 
                                {
                                    //if($_SESSION['uniq_id']!='' and $TotalAdmFees!='0' and $StuAppNo!='')
                                    if($TotalAdmFees!='0' and $StuAppNo!='')
                                    {
                                        $ErrMsg="Your Previous Payment Attempt Is In Pending State...!";

                                        ///if($IsPendingPayReq=="False")
                                        ///{
                                            ?>
                                            <tr>
                                                <td colspan="2" align="center" valign="middle">
                                                    <div class="form-group" style="width: 50%!important;">
                                                    <?php
                                                        if(PAYMENT_OPTION=="2" OR PAYMENT_OPTION=="3")
                                                        {
                                                            $DispalyCondition = " and CdSpFlag LIKE '%|Y|%'";
                                                            SelectCodes($DispalyCondition,"1","form-control input-sm","PayMode",'ajax_combo3("PayAdmFeeOnlineDetailsSave.php","#PayAdmFeeOnlineDetailForm","#SaveMsg","",".body_overlay","PayMode")',"","Offline Payment Mode",'PayModeOf');
                                                            $DispalyCondition ="";
                                                        }
                                                    ?>
                                                    </div>
                                                </td>
                                                <td colspan="<?php echo $TdColSpan;?>" align="center" valign="middle">
                                                    <?php
                                                        if(PAYMENT_OPTION=="2" OR PAYMENT_OPTION=="3")
                                                    {?>
                                                        <input class="btn btn-primary btn-sm" type="button" name="btn_payoffline" id="btn_payoffline" value="Pay Offline Payment" />
                                                    <?}?>
                                                    <?php
                                                        if(PAYMENT_OPTION=="1" OR PAYMENT_OPTION=="3")
                                                    {?>
                                                        <input class="btn btn-primary btn-sm" type="button" name="btn_payonline" id="btn_payonline" value="Pay Online Payment"/>
                                                    <?}?>

                                                    <?php
                                                        if (PARAM_CONFIG_MODE=="BATU") 
                                                        {
                                                            if ($PaymentResCount>0)
                                                            {
                                                    ?>
                                                            <!-- <button name="Entpdf" id="Entpdf" title="Fees Payment Reciept"  onclick='ToDetailPdf();' style="background-color: #ececec; border: #ededed;font-size: 10px;margin-top: 4px;">Fees Payment Reciept <i class="fa fa-file-pdf-o" aria-hidden="true" style="color:red; height: 15px; font-size: 18px;"></i>
                                                            </button> -->
                                                    <?php
                                                            }
                                                        }
                                                    ?>
                                                </td>
                                            </tr>
                                            <?php
                                            if (PARAM_CONFIG_MODE=="BATU") 
                                            {
                                                if ($PaymentResCount>0)
                                                {
                                            ?>
                                                <tr>
                                                    <td colspan="<?php echo $TdColSpan; ?>" align="center">
                                                        <a href="stu_home.php"><span style='color:green'>Your Previous Payment Attempt Was Successful.Click Here To Access Receipt</span></a>
                                                    </td>
                                                </tr>
                                            <?php
                                                }
                                            }
                                            ?>
                                        <?php
                                        ///}
                                        if($IsPendingPayReq=="True" OR $PendingPayReqChk == 1)
                                        {
                                            echo "<tr><td colspan='".$TdColSpan."' align='center'><span style='color:red'>".$ErrMsg."</span></td><tr>";
                                        }
                                    }
                                }
                            }
                            else
                            {
                                echo "<tr><td colspan='".$TdColSpan."' align='center'><span style='color:red'>".$ErrMsg."</span></td><tr>";
                            }
                        }
                        else
                        {
                            echo "<tr><td colspan='".$TdColSpan."' align='center'><span style='color:red'>".$ErrMsg."</span></td><tr>";
                        }
                ?>
                <?php
                    }
                ?>
                </tbody>
            </table>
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
        <input type="hidden" name="PrevStuSnNo" value="<?echo $PrevStuSnNo;?>">
        <input type="hidden" name="StuTyp" value="<?echo $StuTyp;?>">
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
    if($GetStuAdmFeesPaid==$TotFees)///($m_paid_flag)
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
    /*elseif ($PendingPayReqCount>0) 
	{   
	    ?>
	    <script type="text/javascript">
	        $("#btn_payonline").val("Pay Online Payment");
	        $("#btn_payonline").prop("disabled",true);
	        $("#btn_payonline").attr("onclick","#");
	       
	        $("#btn_payoffline").attr("style","display:none;");

	        $("#PayMode").prop("disabled",true);
	        $("#PayMode").attr("onclick","#");
	    </script>
	    <?  
	}*/
}
?>
</body>
</html>

<!-- Mamta -->

<?php
    // echo "<pre>"; print_r($ArrOfData['MyList']);

    // $DisplayFee = $ArrOfData['MyList']; 
    // $ColSpan = 3;
?>
<!-- <table class="table table-bordered">
    <caption><?php echo $DisplayFee['FeesSchemeName']; ?></caption>
    <thead>
        <th>Sr.No</th>
        <th>Label</th>
        <th>Fees</th>
    </thead>
    <tbody>
        <?php
        $AllFormFee = $DisplayFee['FeesList'];
        $SrNo = 1;
        foreach($AllFormFee AS $FormName => $FormFee)
        {
            ?>
            <tr>
                <td colspan="<?php echo $ColSpan; ?>" ><?php echo $FormName; ?></td>
            </tr>
            <?php 
            foreach($FormFee AS $Key => $FeesDetail)
            { 
                ?>
                <tr>
                    <td class="text-center" width="2%"><?php echo $SrNo++; ?></td>
                    <td><?php echo $FeesDetail['Label']; ?></td>
                    <td><?php echo $FeesDetail['PipeSumAmount']; ?></td>
                </tr>
                <?php
            }
        }
        ?>
        <tr> 
            <td colspan="2"></td>
            <td><?php echo $DisplayFee['TotalFees']; ?></td>
        </tr>
    </tbody>
</table> -->

<!-- Mamta -->
