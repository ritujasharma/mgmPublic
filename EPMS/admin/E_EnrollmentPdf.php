<?php
ob_start();
require_once("../shared/shared_files.php");
require_once("numtoword.php");
$login_id=$_SESSION['login_id'];
$CgId=$_SESSION['CgId'];

date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');

$View = $_REQUEST['A'];

if($_SESSION['CgId']!='') 
{
    $CgId=$_SESSION['CgId'];
}
else
{
	$CgId=$sel_college;
}

$CollegeName = get_val("select CgName from Colleges where CgId='$CgId' limit 1","CgName");
$CollegeCode = get_val("select CgCode from Colleges where CgId='$CgId' limit 1","CgCode");

$SnName=GetSnName($sel_session);
$CoName=GetMasterName("Courses",$sel_course);
$BrName=GetMasterName("branch",$sel_branch);
$EmName=GetEmName($EmId);

if ($View=="PDF") 
{
	include('../MPDF/mpdf.php');
	$mpdf=new mPDF('win-1252','A4','','',10,10,42,10,10,10);
	$mpdf->SetDisplayMode('fullpage');
	$mpdf->setFooter("||Print Date: $TimeStamp");

	$header='
	<table  border="1" width="100%" style="border-collapse: collapse;">
	    <tbody>
	        <tr>
	            <td align="center"><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td>
	            <td align="center" colspan="3">
	                <h3>'.UNIVERSITY_NAME_HALLTICKET.'</h3>
	            </td>
	        </tr>
	    </tbody>
	</table>
	<table  border="1" width="100%" style="border-collapse: collapse;">
	    <tbody>
	        <tr>
	        	<td align="center" colspan="4">
	        		<h3>FORMAT-E ENROLLMENT</h3>
	                <h4>College Name : '.$CollegeName.'</h4>
	                <h4>Session : '.$SnName.'<br>
	                Exam : '.$EmName.$CoName.'( '.$BrName.' )'.'</h4>
	            </td>
	        </tr>
	    </tbody>
	</table>
	';
	$mpdf->SetHTMLHeader($header);

	$footer='
	<table width="100%" style="border:0px !important;">
	    <tr>
	        <td width="13.33%"  style="font-size:12px; border:0px !important; text-align:center;">&nbsp;&nbsp;Page {PAGENO} of {nb}</td>
	    </tr>
	</table>
	';
	$mpdf->setFooter("||Print Date: $TimeStamp");
}
else
{
    header("Content-type: application/octet-stream");  
    header("Content-Disposition: attachment; filename=E-EnrollmentFormat_".$TimeStamp.".xls");  
    header("Pragma: no-cache");  
    header("Expires: 0");  
}
?>
<html>
<head>
    <style type="text/css">
    table thead th {
        font-size:10px;
        padding:3px !important;
        padding-left:05px !important;
    }
    table tbody td {
        font-size:10px;
        padding:2px !important;
        padding-left:05px !important;
    }
    </style>
</head>
<body>
	<?php
    $EmSrNo = GetEmSrNo($EmId);

    ///$GetSchemeId = get_val("SELECT FeeSchmId FROM `AdmFeeMaster` where SnNo='$sel_session' and FcId='$sel_faculty' and CfCoId='$sel_course' and CfBrId='$sel_branch' and EmId='$EmId' and AdmFeeStat='1' and EntryStat='1' limit 1","FeeSchmId");

    $GetSchemeId = get_val("SELECT FeeSchmId FROM `AdmFeeMaster` where SnNo='$sel_session' and FcId='$sel_faculty' and CfCoId='$sel_course' and CfBrId='$sel_branch' and EmId='$EmId' and AdmFeeStat='1' and EntryStat='1' $ClgStatCondi limit 1","FeeSchmId");

    $FeesHeadSql = "SELECT * FROM `AdmFeeStructure` where FeeSchmId='$GetSchemeId' and AdmFeeStat='1' and EntryStat='E'";
    $ResFeesHead = fexecute($FeesHeadSql);
    unset($ExpodeTotFees);
    while($RowFeesHead = farray_fetch($ResFeesHead))
    {
        $ArrFeeId[] = $RowFeesHead['AdmFeeId'];//AutoId
        $HeadId = $RowFeesHead['AdmFeeHead'];
        $ArrHeadId[] = $HeadId;
        $ArrHeadName[] = get_val("SELECT HeadName from ExamFeesHead where HeadId='$HeadId' and HeadStat='1' limit 1","HeadName");
        $AdmFeeAmount = $RowFeesHead['AdmFeeAmount'];
        $ExpodeTotFees = array_filter(explode('|', $AdmFeeAmount));
       
        $TotFees="";
        foreach ($ExpodeTotFees as $key => $Fees) 
        {
            $TotFees+= $Fees;
        }
        $ArrHeadAmnt[] = $TotFees;
    }
    ?>
    <table class="table table-border" border="1" width="100%" style="border-collapse: collapse;">
    	<thead>
        <tr>
            <th style="text-align:center;vertical-align: middle;width:5px;">SrNo</th>
            <th style="text-align:left;vertical-align: middle;">Student Name</th>
            <?php
            foreach($ArrHeadName as $Key => $EachHeadName)
            {
                ?>
                    <th colspan="2" style="text-align:left;vertical-align: middle;"><?echo $EachHeadName;?></th>
                <?
            }
            ?>
            <th colspan="2" style="text-align:left;vertical-align: middle;">Total</th>
        </tr>
    	</thead>
        <tbody>
        <?php
            $StuCount=0;
            $Module=get_val("SELECT CdCode FROM `codes` WHERE `CdType`='FormType' and CdId='$FeeFormType' limit 1","CdCode");
            if ($sel_college!='') 
            {
                $ColgCondition = "  and AdmFeesMandateCgId='$sel_college'";
            }
            
            if ($TxtSearch!='') 
            {
                $SearchCondi = " and (per.StuFirstNameEng like '%$TxtSearch%' or per.StuMidNameEng like '%$TxtSearch%' or per.StuLastNameEng like '%$TxtSearch%')";
            }

            //MANDATE LOOP
            $GetMandateSql = "SELECT * from AdmFeesMandate where AdmFeesMandateModule='$Module' and AdmFeesMandateSnNo='$sel_session' and AdmFeesMandateExmId='$ExmId'and AdmFeesMandatePayStat='1' and AdmFeesMandateGenStat='1' and AdmFeesMandateStat='1' and EntryStat='E'  $ColgCondition ";
            $ResGetMandate = fexecute($GetMandateSql);
            while($GetMandate = farray_fetch($ResGetMandate))
            {
                $MandateNo=$GetMandate['AdmFeesMandateNo'];
                $MandateGenDate=$GetMandate['EntryTime'];
                $MandateReconcileStat=$GetMandate['AdmFeesMandateReconcileStat'];
                if ($MandateReconcileStat=='1') 
                {
                    $MandateReconcileStat ='Reconciled';
                }
                else
                {
                    $MandateReconcileStat ='Pending';
                }
                $MandateAmnt=$GetMandate['AdmFeesMandateAmnt'];
                $MandatePayType=$GetMandate['AdmFeesMandatePayType'];
                $PayModule=$Module;//"ADMFEE_MND";
                if ($MandatePayType=='1') 
                {
                    $PaymentTxnNo = get_val("SELECT PaymentTxnNo from PaymentResponse where Module='$PayModule' and PaymentBillNo='$MandateNo' limit 1","PaymentTxnNo");
                }
                elseif ($MandatePayType=='2') 
                {
                    $PaymentTxnNo = $GetMandate['AdmFeesMandateChallanUtr']; //offline paymnt challan refid
                }
                
                $ExplodeAdmFeesMandateInv = array_filter(explode('|', $GetMandate['AdmFeesMandateInv']));
                $ImplodeAdmFeesMandateInv = "'".implode("','", $ExplodeAdmFeesMandateInv)."'";

                if ($ImplodeAdmFeesMandateInv!='') 
                {
                    $MandateInvCondition = " and `AdmFeesInvNo` IN($ImplodeAdmFeesMandateInv)";
                }

                //INVOICE LOOP
                $InvoiceMasterSql = "SELECT * from AdmFeesInvoiceMaster where AdmFeesInvModule='$Module' and AdmFeesInvSnNo='$sel_session' and AdmFeesInvExmId='$ExmId' and  AdmFeesInvGenStat='1' and AdmFeesInvPayStat='1' and AdmFeesInvStat='1' and EntryStat='E' $MandateInvCondition";
                $ResInvoiceMaster = fexecute($InvoiceMasterSql);
                while($GetInvoiceMaster=farray_fetch($ResInvoiceMaster))
                {
                    $AdmFeesInvMId= $GetInvoiceMaster['AdmFeesInvMId'];
                    $InvoiceNo= $GetInvoiceMaster['AdmFeesInvNo'];

                    //INVOICECHILD LOOP
                    $GetInvChildSql = "SELECT * from AdmFeesInvoiceChild where  AdmFeesInvMId ='$AdmFeesInvMId' and  AdmFeesInvChStat='1' and EntryStat='E'";
                    $ResInvChildSql = fexecute($GetInvChildSql);
                    $RowInvChildSql = farray_fetch($ResInvChildSql);
                    $StuUnivFees = $RowInvChildSql['AdmFeesInvChUnivFees'];
                    $ExplodeAdmFeesInvChStuId = array_filter(explode('|', $RowInvChildSql['AdmFeesInvChStuId']));
                    $ImplodeAdmFeesInvChStuId = implode(',', $ExplodeAdmFeesInvChStuId);

                    if ($ImplodeAdmFeesInvChStuId!='') 
                    {
                        $InvChCondition = " and `StuAdmFeesStuId` IN($ImplodeAdmFeesInvChStuId)";
                    }

                    //STUDENT LOOP
                    // echo $SqlIcrStudDetails = "SELECT * from `TabStuPersonal` as pers join `TabStuAcademic` as acad  on pers.`StuId`= acad.`StuId` WHERE  acad.`StuAcadCgId`='1' and pers.`StuId` IN (SELECT StuAdmFeesStuId from StuAdmFeesParent where StuAdmFeesStat='1' and EntryStat='E' $InvChCondition)";

                    if ($EmSrNo == "1") 
                    {
                        $SqlIcrStudDetails = "SELECT per.StuFirstNameEng,per.StuMidNameEng,per.StuLastNameEng,per.StuRgNo,per.StuId,per.StuAppNo,per.StuUniqId,per.StuSnNo,per.StuGender, res.StuPhyHand,res.StuSocialRes,res.StuConstiCate,res.StuNonCrmCert,acad.StuAcadFacId,acad.StuAcadCoId,acad.StuAcadBrId,acad.StuAcadEmId,acad.StuAcadCgId from  TabStuPersonal as per join TabStuReservation as  res ON per.StuId = res.StuId join TabStuAcademic as acad ON per.StuId = acad.StuId  where per.StuId IN (SELECT StuAdmFeesStuId from StuAdmFeesParent where StuAdmFeesStat='1' and EntryStat='E' $InvChCondition) $SearchCondi";
                    }
                    elseif($EmSrNo != "1")
                    {
                        $SqlIcrStudDetails = "SELECT per.StuFirstNameEng,per.StuMidNameEng,per.StuLastNameEng,per.StuRgNo,per.StuId,per.StuAppNo,per.StuUniqId,per.StuSnNo,per.StuGender, res.StuPhyHand,res.StuSocialRes,res.StuConstiCate,res.StuNonCrmCert,adm.CfCoId,adm.CfBrId,adm.EmId,adm.CgId from  TabStuPersonal as per join TabStuReservation as  res ON per.StuId = res.StuId join CtAdmsnForm as adm ON per.StuRgNo = adm.RgNo  where per.StuId IN (SELECT StuAdmFeesStuId from StuAdmFeesParent where StuAdmFeesStat='1' and EntryStat='E' $InvChCondition) $SearchCondi";

                    }
                   
                    $ResIcrStudDetails = fexecute($SqlIcrStudDetails);
                    
                    while($RowIcrStudDetails = farray_fetch($ResIcrStudDetails))
                    {
                        extract($RowIcrStudDetails);
                        $FullName = $StuFirstNameEng." ".$StuMidNameEng." ".$StuLastNameEng;
                        $Gender = $StuGender;
                        $StudentCategory = $StuConstiCate;
                        $SocialReservation = $StuSocialRes;
                        $IsHandicap = $StuPhyHand;
                        $StuAdmScheme = $StuAdmScheme;
                        $StuNonCrmCert = $StuNonCrmCert;

                        $SnSrNo=GetSnSrNo($StuSnNo);
                        $StuFacId = $StuAcadFacId;
                        $StuCoId = $StuAcadCoId;
                        $StuBrId = $StuAcadBrId;
                        $StuEmId = $StuAcadEmId;
                        
                        $StuClgType = get_val("SELECT CfCgType from Colleges where CgId='$sel_college' limit 1","CfCgType");
                        $StuClgStat = get_val("SELECT CfCgStat from Colleges where CgId='$sel_college' limit 1","CfCgStat");

                        $StuNationality = get_val("SELECT StuNationality from TabStuAddress where StuId='$StuId' limit 1","StuNationality");

                        $StuQualLvl = get_val("SELECT MAX(StuQualLvl) as StuQualLvl from TabStuQualification where StuId='$StuId' and StuUniqId='$StuUniqId' and StuStat='1' limit 1","StuQualLvl");
                        $StuQualUni = get_val("SELECT StuQualUni from TabStuQualification where StuId='$StuId' and StuUniqId='$StuUniqId' and StuQualLvl='$StuQualLvl' and StuStat='1' limit 1","StuQualUni");

                        $UnivBoardSql = "SELECT UnivBoardIsHome,UnivBoardState,UnivBoardDist from UnivBoardMaster where UnivBoardId='$StuQualUni' and UnivBoardStat='1' and EntryStat='E' limit 1";
                        $ResUnivBoard = fexecute($UnivBoardSql);
                        $RowUnivBoard = farray_fetch($ResUnivBoard);
                        $IsHomeUniv = $RowUnivBoard['UnivBoardIsHome'];
                        $IsHomeState = $RowUnivBoard['UnivBoardState'];
                        $UnivDist = $RowUnivBoard['UnivBoardDist'];

                        $IsHomeDist=get_val("SELECT DsHome FROM `Districts` WHERE `CfDsId` = '$UnivDist' and DsStat='1' and EntryStat='E' limit 1","DsHome");
                        
                        $FormHeadsArray = GetSchemeWiseFeeDetails($SnSrNo,$StuFacId,$StuCoId,$StuBrId,$StuEmId,$Gender,$StudentCategory,$IsHandicap,$StuClgStat,$SocialReservation,$StuClgType,$StuAppNo,$StuNationality,$IsHomeUniv,$IsHomeState,$IsHomeDist,$StuAdmScheme,$StuNonCrmCert);

                        if($Module=="AF")
                        {
                            $FeeIdArray = $FormHeadsArray['ArrFeeId'];

                            unset($StudSchmWiseFeeIdArray);
        
                            foreach ($FeeIdArray as $key => $EachFeeIdArray) 
                            {
                                foreach ($EachFeeIdArray as $key1 => $FeeIdArray) 
                                { 
                                    $StudSchmWiseFeeIdArray[] = $FeeIdArray;
                                }
                            }
                        }
                        ?>
                        <tr>
                            <td align="center"><?echo ++$StuCount;?></td>
                            <td align="left"><?echo $FullName;?></td>
                            <?php

                            /*$SqlFeehead = "SELECT `AdmFeeId` FROM `AdmFeeStructure` WHERE `FeeSchmId` = '$GetSchemeId' AND `AdmStuSex` like'%|$StuGender|%' and `AdmStuCate` like'%|$StuConstiCate|%' AND `AdmFeePhStat`like'%|$HandiValue|%' AND `AdmClgType` like'%$StuClgType%' AND `AdmFeeStat`='1' AND `EntryStat` = 'E' $StuTypeCondi $SocialResCondi";
                            $ResFeehead = fexecute($SqlFeehead);

                            unset($ArrStuFeeId);
                            while($RowFeehead = farray_fetch($ResFeehead))
                            {
                                $ArrStuFeeId[] = $RowFeehead['AdmFeeId'];
                            }*/
                           
                            $TotalEachHeadAmnt="";$EachHeadAmnt="";
                            unset($ArrAmount);
                            
                            foreach($ArrFeeId as $Key => $EachFeeId)
                            {
                                //if(in_array($EachFeeId,$ArrStuFeeId))
                                if(in_array($EachFeeId,$StudSchmWiseFeeIdArray))
                                {
                                    $A = $EachHeadAmnt = $ArrHeadAmnt[$Key];
                                }
                                else
                                {
                                    //$ArrHeadAmnt[$Key] = "0";
                                    $A = 0;
                                    $EachHeadAmnt = "-";
                                }
                                $ArrAmount[]=$A;
                                ?>
                                    <td style='border-right:0px;width:10px;text-align:right'><i class='fa fa-inr'></i></td>  
                                    <td style="border-left:0px;text-align:left;vertical-align: middle;"><?echo $EachHeadAmnt;?></td>
                                <?
                                $TotalEachHeadAmnt+= $EachHeadAmnt;
                            }
                            $AllArrAmount[]=$ArrAmount;
                            $AllTotalEachHeadAmnt[]=$TotalEachHeadAmnt;
                            ?>
                            <td style='border-right:0px;width:10px;text-align:right'><i class='fa fa-inr'></i></td>  
                            <td style="border-left:0px;text-align:left;vertical-align: middle;"><?echo $TotalEachHeadAmnt;?></td>
                        </tr>
                        <?
                    }
                } 
            }
            if ($StuCount!=0) 
            {
            ?>
                 <tr>
                    <td align="center" colspan="2">Total</td>
                    <?
                    foreach($ArrFeeId as $Key => $EachFeeId)
                    {
                        $VerticalSumOfAmount = array_sum(array_column($AllArrAmount,$Key));
                        ?>
                            <td style='border-right:0px;text-align:right'><i class='fa fa-inr'></i></td>  
                            <td style="border-left:0px;text-align:left;vertical-align: middle;"><?echo $VerticalSumOfAmount;?></td>   
                        <?
                    }
                    ?>
                    <td style='border-right:0px;text-align:right'><i class='fa fa-inr'></i></td>
                    <td style="border-left:0px;text-align:left;vertical-align: middle;"><?echo array_sum($AllTotalEachHeadAmnt);?></td>
                </tr>
            <?
            }
            if ($StuCount==0) 
            {
        ?>
                <tr>
                    <td style="text-align:center;color:red" colspan="14">No Records Found...!</td>
                </tr>
        <?
            }
        ?>
    	</tbody>
    </table>
</body>
</html>
<?
if ($View=="PDF") 
{
	$html=ob_get_contents();
	ob_end_clean();
	$mpdf->WriteHTML($html); 
	$mpdf->Output();
}	
?>