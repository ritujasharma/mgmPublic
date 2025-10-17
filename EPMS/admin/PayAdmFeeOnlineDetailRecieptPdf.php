<?php
ob_start();
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];

date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');

include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4','','',10,10,45,10,10,10);
$mpdf->SetDisplayMode('fullpage');
$mpdf->setFooter("||Print Date: $TimeStamp");

if($_SESSION['CgId']!='') 
{
    $CgId=$_SESSION['CgId'];
}
else
{
    $CgId = $sel_college;
    $ColgCondi = " and StuAcadCgId='$CgId'"; 
}
$SnSrNo=GetSnSrNo($sel_session);
$SnName=GetSnName($sel_session);
$EmName=GetEmName($EmId);
$StuClgType = get_val("select CfCgType from Colleges where CgId='$CgId' limit 1","CfCgType");
$StuClgStat = get_val("select CfCgStat from Colleges where CgId='$CgId' limit 1","CfCgStat");



$CoName=GetMasterName("Courses",$sel_course);
$BrName=GetMasterName("branch",$sel_branch);
$ModuleName=get_val("SELECT CdDesc FROM `codes` WHERE `CdType`='FormType' and CdId='$FeeFormType' limit 1","CdDesc");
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
                <h2><b>'.$ModuleName.' Fees Receipt</b></h2>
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
    table tr tr {
    background-color:#d8d6d4;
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
<?
$SqlStudAcadDetails = "select acad.StuAcadFacId,acad.StuAcadCoId,acad.StuAcadBrId,acad.StuAcadEmId,acad.StuAcadCgId from TabStuAcademic as acad where  acad.StuAcadEmId='$EmId' and acad.StuStat='1' and StuId='$StuId' $ColgCondi";
$ResStudAcadDetails=fexecute($SqlStudAcadDetails);
$RowStudAcadDetails=farray_fetch($ResStudAcadDetails);

$StuSnNo = $StuSnNo;
$StuFacId = $RowStudAcadDetails['StuAcadFacId'];
$StuCoId = $RowStudAcadDetails['StuAcadCoId'];
$StuBrId = $RowStudAcadDetails['StuAcadBrId'];
$StuEmId = $RowStudAcadDetails['StuAcadEmId'];
$StuCgId = $RowStudAcadDetails['StuAcadCgId'];

$SqlStudDetails="select per.StuFirstNameEng,per.StuMidNameEng,per.StuLastNameEng,per.StuRgNo,per.StuId,per.StuUniqId,per.StuAppNo,per.StuSnNo,per.StuGender, res.StuPhyHand,res.StuSocialRes,res.StuConstiCate,res.StuAdmScheme,res.StuNonCrmCert from  TabStuPersonal as per join TabStuReservation as  res ON per.StuId = res.StuId where  per.stuId='$StuId' and per.StuStat='1'";
$ResStudDetails=fexecute($SqlStudDetails);
$RowStudDetails=farray_fetch($ResStudDetails);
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



?>
<?
if($SingleReceipt == 1){
    $condition=" and StuId='$StuId' ";
}else{
    $condition=" "; 
}
$count=0;
$Module=get_val("SELECT CdCode FROM `codes` WHERE `CdType`='FormType' and CdId='$FeeFormType' limit 1","CdCode");
$SqlFetch = "select * from PaymentResponse where SnNo='$sel_session' and Module='$Module' and PaymentStat='1' $condition";
$ResFetch=fexecute($SqlFetch);
while($GetFetch=farray_fetch($ResFetch))
{
    extract($GetFetch);
    $SqlStudDetails="select StuFirstNameEng,StuMidNameEng,StuLastNameEng from  TabStuPersonal where StuId='$StuId'  limit 1";
    //$SqlStudDetails="select per.StuFirstNameEng,per.StuMidNameEng,per.StuLastNameEng,per.StuRgNo,per.StuId,per.StuAppNo,per.StuSnNo,per.StuGender, res.StuPhyHand,res.StuSocialRes,res.StuConstiCate,acad.StuAcadFacId,acad.StuAcadCoId,acad.StuAcadBrId,acad.StuAcadEmId,acad.StuAcadCgId from  TabStuPersonal as per join TabStuReservation as  res ON per.StuId = res.StuId join TabStuAcademic as acad ON per.StuId = acad.StuId where per.StuId='$StuId' and acad.StuAcadFacId='$sel_faculty' and acad.StuAcadCoId='$sel_course' and acad.StuAcadBrId='$sel_branch' and acad.StuAcadEmId='$EmId' $ColgCondi  limit 1";
    $ResStudDetails=fexecute($SqlStudDetails);
    while($RowStudDetails=farray_fetch($ResStudDetails))
    {
        extract($RowStudDetails);
        $FullName = $StuFirstNameEng." ".$StuMidNameEng." ".$StuLastNameEng;
    ?>
        <div class="col-sm-6" style="width: 35%; float: left;">
            <p><b>Student Name</b></p>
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
            <p><span>:</span>  <?= $FullName;?></p>
            <p><span>:</span>  <?= $CoName;?></p>
            <p><span>:</span>  <?= $BrName;?></p>
            <p><span>:</span>  <?= $StuAppNo;?></p>
            <p><span>:</span>  <? if($PaymentStat == 1){echo "Success";}else{ echo "Failed";} ?></p>
            <? if($PaymentTxnId != ''){$TranxId=$PaymentTxnId;}else{$TranxId='NA';}?>
            <p><span>:</span>  <?= $TranxId; ?></p>
            <p><span>:</span>  <?= date('d-m-Y', strtotime($PaymentDate)); ?></p>
            <p><span>:</span>  <?= $PaymentAmnt;?></p>
            <? if($PaymentTxnNo != ''){$TranxNo=$PaymentTxnNo;}else{$TranxNo='NA';}?>
            <p><span>:</span>  <?= $TranxNo; ?></p>
        </div>
        <pagebreak />
        <!-- Fees Head -->
        <?php

                
                //Old Fees Function
                /*GetSchemeWiseFee($SnSrNo,$StuFacId,$StuCoId,$StuBrId,$StuEmId,$Gender,$StudentCategory,$IsHandicap,$StuClgStat,$SocialReservation,$StuClgType,$StuAppNo,$StuNationality,'1','0',$IsHomeUniv,$IsHomeState,$IsHomeDist,"False");

                $ListOfArrays = GetSchemeWiseFee($SnSrNo,$StuFacId,$StuCoId,$StuBrId,$StuEmId,$Gender,$StudentCategory,$IsHandicap,$StuClgStat,$SocialReservation,$StuClgType,$StuAppNo,$StuNationality,'0','0',$IsHomeUniv,$IsHomeState,$IsHomeDist,"True");

                $HeadArray = $ListOfArrays['ChildFeesHead'];
                $CompHeadIdArray = $ListOfArrays['ArrCompulsoryFeeHeads'];
                $HeadIdArray = $ListOfArrays['ArrFeeHeadId'];
                $HeadTypeArray = $ListOfArrays['ArrFeeHeadType'];
                $HeadAmountArray = $ListOfArrays['ArrFeeHeadAmount'];
                $TotalAdmFees = $ListOfArrays['TotalAdmFees'];
                $MinInstAmount = $ListOfArrays['MinInstAmount'];
                */

                /*New Fees Function*/
                $SqlFeeHeadMaster="SELECT CdId,CdDesc FROM `codes` WHERE `CdType`='FormType'";
                $ResFeeHeadMaster=fexecute($SqlFeeHeadMaster);
                unset($ArrHeadMId); unset($ArrHeadMDesc);
                while($GetFeeHeadMaster=farray_fetch($ResFeeHeadMaster))
                {
                    extract($GetFeeHeadMaster);
                    $ArrHeadMId[]=$CdId;
                    $ArrHeadMDesc[]=$CdDesc;
                }

                $ArrOfData = GetSchemeWiseFeeDetails($SnSrNo,$StuFacId,$StuCoId,$StuBrId,$StuEmId,$Gender,$StudentCategory,$IsHandicap,$StuClgStat,$SocialReservation,$StuClgType,$StuAppNo,$StuNationality,$IsHomeUniv,$IsHomeState,$IsHomeDist,$StuAdmScheme,$StuNonCrmCert);

                $FeeSchmId = $ArrOfData['FeeSchmId'];
                $FeeSchm = $ArrOfData['FeeSchm'];

                $FeesFor = $ArrOfData['ParentFeesHead'];
                $HeadArray = $ArrOfData['ChildFeesHead'];
                $CompHeadIdArray = $ArrOfData['ArrCompulsoryFeeHeads'];
        
                $FeeIdArray = $ArrOfData['ArrFeeId'];
                $HeadIdArray = $ArrOfData['ArrFeeHeadId'];
                $HeadTypeArray = $ArrOfData['ArrFeeHeadType'];
                $HeadAmountArray = $ArrOfData['ArrFeeHeadAmount'];


                /*$FeesFor = $ArrOfData['FormHeadsArray']['Admission Form']['ParentHeads'];
                $HeadArray = $ArrOfData['FormHeadsArray']['Admission Form']['ChildHeads'];
                $FeeIdArray = $ArrOfData['FormHeadsArray']['Admission Form']['FeeId'];
                $HeadIdArray = $ArrOfData['FormHeadsArray']['Admission Form']['HeadId'];
                $HeadTypeArray = $ArrOfData['FormHeadsArray']['Admission Form']['HeadType'];
                $HeadAmountArray = $ArrOfData['FormHeadsArray']['Admission Form']['HeadAmount'];*/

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
                    }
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
                            <td align="center" colspan="2"><i class='fa fa-inr'></i> <?php echo $TotalAdmFees;?></td>
                        </tr>
                <?php
                /*Old Version
                $MiniPayAmnt = GetModeWiseInitialFeeAmount($HeadArray,$CompHeadIdArray,$HeadIdArray,$HeadTypeArray,$HeadAmountArray,$TotalAdmFees,$MinInstAmount);
                */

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
                
                $MiniPayAmnt = GetModeWiseInitialFeeAmount($All_HeadArray,$CompHeadIdArray,$All_HeadId,$All_HeadTypeArray,$All_HeadAmountArray,$TotalAdmFees,$MinInstAmount);
                if ($GetStuAdmFeesId=="") 
                {
                    $GetStudDueFees = $TotalAdmFees;
                }

                $InitialPayAmnt = min($MiniPayAmnt,$GetStudDueFees);
                ?>
                <tr>
                    <td colspan="2">Amount To Be Pay :</td>
                    <td align="center" colspan="2"><i class='fa fa-inr'></i> <?php echo $InitialPayAmnt;?></td>
                </tr>
                <?php
                    }
                ?>
                </tbody>
            </table>
        <!-- Fees Head -->
    <?
    }
        
}

?>  
</body>
</html>
<?


$html = ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML($html);
$mpdf->Output();

?>