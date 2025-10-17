<?php
ob_start();
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
$TimeStamp=date('d-m-Y h:i:s A');
include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4','','',5,5,50,25,10,10);
$mpdf->SetDisplayMode('fullpage');

$StuUniqId = base64_decode($_REQUEST['A']); // Unique Id
$sel_faculty= base64_decode($_REQUEST['B']); // Faculty Id
$sel_course= base64_decode($_REQUEST['C']); // Course Id
$sel_branch= base64_decode($_REQUEST['D']); // Branch Id
$EmId= base64_decode($_REQUEST['E']); // Exam Id
$StuId= base64_decode($_REQUEST['F']); // Student Id
$CgId= base64_decode($_REQUEST['G']); // College Id
$StuTyp= base64_decode($_REQUEST['XYZ']); // late entry
$GetStudentPrn= base64_decode($_REQUEST['PRN']); // late entry

$EmSrNo=GetEmSrNo($EmId);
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
$SqlStudDetails="SELECT per.StuFirstNameEng,per.StuMidNameEng,per.StuLastNameEng,per.StuRgNo,per.StuId,per.StuUniqId,per.StuAppNo,per.StuSnNo,per.StuGender, res.StuPhyHand,res.StuSocialRes,res.StuConstiCate,res.StuAdmScheme,res.StuNonCrmCert from  TabStuPersonal as per join TabStuReservation as  res ON per.StuId = res.StuId where  per.stuId='$StuId' and per.StuStat='1'";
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
    if(PARAM_CONFIG_MODE=="HBSU" AND $ADM_MODE=="2")
    {   
        $TABLE_TABACAD = "TabStuAcademicTemp";
    }
    else
    {
        $TABLE_TABACAD = "TabStuAcademic";
    }
    $SnCalCondition = " and CdCode='ADMFS'";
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
    $SnCalCondition = " and CdCode='ADMFS'";
    $CurrentSnNo = base64_decode($_REQUEST['S']);
    $ArrOfStuRgNo=$_SESSION['ArrOfStuRgNo'];
    $ImplodeStuRgNo= "'".implode("','",$ArrOfStuRgNo)."'";
    if (!empty($GetStudentPrn)) 
    {
        $ImplodeStuRgNo = $GetStudentPrn;
    }
    $GetDataFromWrkElgMaster = "SELECT * FROM `CtStuWrkFlwElgMaster` WHERE WrkFlwId = 2 AND RgNo IN ($ImplodeStuRgNo) AND EmId = '$EmId' AND CgId='$CgId' and ElgStat='1'";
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
    echo $StudentAdmissionMode = $RegStuCdId; // Fresh/Regular Students
}
// echo "<br>Reg / Rep -- > ".$StudentAdmissionMode;
// Mamta

$PaymentResCount = get_val("SELECT COUNT(*) as cnt from PaymentResponse where Module='AF' and StuId='$StuId' and PaymentStat='1'","cnt");
// ********* For Fees Head *************
?>
<?
$header='
<table border="1" width="100%" style="border-collapse: collapse;">
    <tbody>
        <tr>
            <td align="center"><img src="'.UNIVERSITY_LOGO.'" height="13%" width="13%" /></td>
            <td align="center" colspan="3">
                <h1 style="font-size: 23px;">'.UNIVERSITY_NAME_HALLTICKET.'</h1>
                <br>
                <h2><b>Fees Receipt</b></h2>
            </td>
        </tr>

    </tbody>
</table>
';
$mpdf->SetHTMLHeader($header);

$footer='
<p style="float: left;">Computer Generated Provisional Receipt</p>
<p>||Print Date:'. $TimeStamp.'</p>
';
//&nbsp;&nbsp;Page {PAGENO} of {nb}
$mpdf->setFooter($footer);
?>
<html>
<head>
    <style type="text/css">
    body{
        font-family: Arial;
    }
    table tr th {
    font-size:12px;
    padding:3px !important;
    padding-left:05px !important;
    }
    table tbody td {
    font-size:12px;
    padding:2px !important;
    padding-left:05px !important;
    }
    </style>
</head>
<body>
<?php
$count=0;
$SqlFetch = "SELECT * FROM PaymentResponse WHERE SnNo='$StuSnNo' AND Module='AF' AND PaymentStat='1' AND StuId='$StuId' ORDER BY PaymentId DESC";
$ResFetch=fexecute($SqlFetch);
while($GetFetch=farray_fetch($ResFetch))
{
    extract($GetFetch);
    $SqlStudDetails="SELECT StuFirstNameEng,StuMidNameEng,StuLastNameEng,StuAppNo,StuRgNo FROM TabStuPersonal WHERE StuId='$StuId'";
    $ResStudDetails=fexecute($SqlStudDetails);
    while($RowStudDetails=farray_fetch($ResStudDetails))
    {
        extract($RowStudDetails);
        $FullName = $StuFirstNameEng." ".$StuMidNameEng." ".$StuLastNameEng;
        $CoName=GetMasterName("Courses",$CoId);
        $BrId = get_val("SELECT StuAcadBrId FROM TabStuAcademic WHERE StuId = '$StuId' LIMIT 1","StuAcadBrId");
        $BrName = GetMasterName("branch",$BrId);
        ?>
        <div class="col-sm-6" style="width: 35%; float: left;">
            <p><b>Student Name</b></p>
            <p><b>PRN No.</b></p>
            <p><b>Program</b></p>
            <p><b>Specialization</b></p>
            <p><b>Form No</b></p>
            <p><b>Payment Status </b></p>
            <p><b>Payment Transaction ID</b></p>
            <p><b>Payment Date</b></p>
            <p><b>Application Fee (Rs.Ps) </b></p>
            <p><b>Payment Gateway Transaction ID</b></p>
        </div>
        <div class="col-sm-6" style="width: 65%; float: left;">
            <p><span>:</span>  <?php echo $FullName;?></p>
            <p><span>:</span>  <?php echo $StuRgNo;?></p>
            <p><span>:</span>  <?php echo $CoName;?></p>
            <p><span>:</span>  <?php echo $BrName;?></p>
            <p><span>:</span>  <?php echo $StuAppNo;?></p>
            <? if($PaymentStat == '1'){$PaymentStatMsg='Success';}else{$PaymentStatMsg='Failed';}?>
            <p><span>:</span>  <?php echo $PaymentStatMsg; ?></p>
            <? if($PaymentTxnId != ''){$TranxId=$PaymentTxnId;}else{$TranxId='NA';}?>
            <p><span>:</span>  <?php echo $TranxId; ?></p>
            <p><span>:</span>  <?php echo date('d-m-Y', strtotime($PaymentDate)); ?></p>
            <p><span>:</span>  <?php echo $PaymentAmnt;?></p>
            <? if($PaymentTxnNo != ''){$TranxNo=$PaymentTxnNo;}else{$TranxNo='NA';}?>
            <p><span>:</span>  <?php echo $TranxNo; ?></p>
        </div>
        <pagebreak />
        <!-- Fees Head -->
        <?php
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
                // echo "<b>[<br> Session -> ".$SnSrNo.",<br> Faculty Id -> ".$StuFacId.",<br> Course -> ".$StuCoId.",<br> Branch -> ".$StuBrId.",<br> Exam -> ".$StuEmId.",<br> Gender -> ".$Gender.",<br> Category -> ".$StudentCategory.",<br> Handicap -> ".$IsHandicap.",<br> College Stat -> ".$StuClgStat.",<br> Social Resrvation -> ".$SocialReservation.",<br> college type -> ".$StuClgType.",<br> App No -> ".$StuAppNo.",<br> Nationality -> ".$StuNationality.",<br> Home University -> ".$IsHomeUniv.",<br> Home Stat -> ".$IsHomeState.",<br> Home district -> ".$IsHomeDist.",<br> (Reservation Table) Admission scheme -> ".$StuAdmScheme.",<br> Non Cremey Certi -> ".$StuNonCrmCert."<br>]</b> <br><br>";die();
                $ArrOfData = GetSchemeWiseFeeDetails($SnSrNo,$StuFacId,$StuCoId,$StuBrId,$StuEmId,$Gender,$StudentCategory,$IsHandicap,$StuClgStat,$SocialReservation,$StuClgType,$StuAppNo,$StuNationality,$IsHomeUniv,$IsHomeState,$IsHomeDist,$StuAdmScheme,$StuNonCrmCert,$StudentAdmissionMode);

                $FeeSchmId = $ArrOfData['FeeSchmId'];
                $FeeSchm = $ArrOfData['FeeSchm'];

                $FeesFor = $ArrOfData['ParentFeesHead'];
                $HeadArray = $ArrOfData['ChildFeesHead'];
                $CompHeadIdArray = $ArrOfData['ArrCompulsoryFeeHeads'];
        
                $FeeIdArray = $ArrOfData['ArrFeeId'];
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
                //$TdColSpan = SizeOf($ArrCompHeadNm)*4;
                $TdColSpan = 4;
            ?>
            <table border="1" style="border-collapse: collapse;width: 100%">
                <thead>
                    <tr><th colspan="<?php echo $TdColSpan;?>"><?php echo $FeeSchm;?></th></tr>
                    <tr>
                        <th style="background: #21315e;color: #fff" width="8%">SrNo.</th>
                        <th style="background: #21315e;color: #fff">Fees Label</th>
                        <th style="background: #21315e;color: #fff" align='center' colspan='2'>Fees Amount</th>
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
                    }
                    ?>
                    <tr>
                        <td colspan="2">Total</td>
                        <td align="center" colspan="2"><i class='fa fa-inr'></i> <?php echo $TotalAdmFees;?></td>
                    </tr>
                    <?php
                    foreach ($HeadIdArray as $key => $EachHeadIdArray) 
                    {
                        foreach ($EachHeadIdArray as $key1 => $HeadId) 
                        { 
                            $All_HeadId[] = $HeadId;
                        }
                    }

                    foreach ($HeadArray as $key => $EachHeadArray) 
                    {
                        foreach ($EachHeadArray as $key1 => $HeadArray) 
                        { 
                            $All_HeadArray[] = $HeadArray;
                        }
                    }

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
                }
                ?>
                </tbody>
            </table>
        <!-- Fees Head -->
        <?
        ?><pagebreak /><?php
    } // while end
}

?>  
</body>
</html>
<?php
$html = ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML($html);
$blankpage = $mpdf->page + 1;
$mpdf->DeletePages($blankpage);
$mpdf->Output();
?>