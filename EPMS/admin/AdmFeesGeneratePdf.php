<?php
ob_start();
require_once("../shared/shared_files.php");
require_once("numtoword.php");
$login_id=$_SESSION['login_id'];
$TotalRowCount = "40";

date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');

$MasterId = base64_decode($_REQUEST['A']);
$MasterType = base64_decode($_REQUEST['B']);
$Module = base64_decode($_REQUEST['C']);

include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4','','',10,10,30,10,10,10);
$mpdf->SetDisplayMode('fullpage');
$mpdf->setFooter("||Print Date: $TimeStamp");

if($MasterType=='Mandate')
{
    $GetMandateInvoiceSql = "SELECT * from AdmFeesMandate where AdmFeesMandatId='$MasterId' and AdmFeesMandateStat='1' and EntryStat='E' and AdmFeesMandateModule='$Module'";
    $ResMandateInvoiceSql = fexecute($GetMandateInvoiceSql);
    $RowMandateInvoiceSql = farray_fetch($ResMandateInvoiceSql);
    
    $EmId = $RowMandateInvoiceSql['AdmFeesMandateEmId'];
    $faculty_name=get_val("select FcDesc from Faculty where CfFacId='$sel_faculty'","FcDesc");
    $CoName=GetMasterName("Courses",$sel_course);
    $CgId = $RowMandateInvoiceSql['AdmFeesMandateCgId'];
    $InvDate = date("d-m-Y", strtotime($RowMandateInvoiceSql['AdmFeesMandateDate']));
    $InvNo = $RowMandateInvoiceSql['AdmFeesMandateNo'];
    //echo $MandateInv = $RowMandateInvoiceSql['AdmFeesMandateInv'];
    $ExplodeAdmFeesMandateInv = array_filter(explode('|', $RowMandateInvoiceSql['AdmFeesMandateInv']));
    $ImplodeAdmFeesMandateInv = "'".implode("','", $ExplodeAdmFeesMandateInv)."'";
    $MandateInv= $ImplodeAdmFeesMandateInv;

    $ExplodeAdmFeesMandateInvId = array_filter(explode('|', $RowMandateInvoiceSql['AdmFeesMandateInvId']));
    $ImplodeAdmFeesMandateInvId = "'".implode("','", $ExplodeAdmFeesMandateInvId)."'";
    $MandateInvId= $ImplodeAdmFeesMandateInvId;

    $InvAmnt = $RowMandateInvoiceSql['AdmFeesMandateAmnt'];
    $ChallanNo = $RowMandateInvoiceSql['AdmFeesMandateChallanNo'];
    $ChallanAckFile = $RowMandateInvoiceSql['AdmFeesMandateChallanAckFile'];
    $ChallanUtr = $RowMandateInvoiceSql['AdmFeesMandateChallanUtr'];
    $ChallanDate = date("d-m-Y", strtotime($RowMandateInvoiceSql['AdmFeesMandateChallanDate']));

    $PayType = $RowMandateInvoiceSql['AdmFeesMandatePayType']; 
    $PayStat = $RowMandateInvoiceSql['AdmFeesMandatePayStat']; 

    $Label = "Mandate"; 
    $PayModule=$Module;//"ADMFEE_MND"
}
elseif($MasterType=='Invoice')
{
    $GetInvMasterSql = "SELECT * from AdmFeesInvoiceMaster where AdmFeesInvMId='$MasterId' and AdmFeesInvStat='1' and EntryStat='E' and AdmFeesInvModule='$Module'";
    $ResInvMasterSql = fexecute($GetInvMasterSql);
    $RowInvMasterSql = farray_fetch($ResInvMasterSql);

    $ExmId = $RowInvMasterSql['AdmFeesInvExmId'];
    $EmId = $RowInvMasterSql['AdmFeesInvEmId'];
    $EmName=GetEmName($EmId);

    $sel_course = get_val("SELECT CfCoId from Exams where EmId='$EmId' and EntryStat='1' limit 1","CfCoId");
    $sel_branch = get_val("SELECT CfBrId from Exams where EmId='$EmId' and EntryStat='1' limit 1","CfBrId");
    $sel_faculty = get_val("SELECT CfFcId from  Courses where CfCoId ='$sel_course' and EntryStat='1' limit 1","CfFcId");

    $faculty_name=get_val("select FcDesc from Faculty where CfFacId='$sel_faculty'","FcDesc");
    $CoName=GetMasterName("Courses",$sel_course);
    $CgId = $RowInvMasterSql['AdmFeesInvCgId'];
    $InvDate = $RowInvMasterSql['AdmFeesInvDate'];
    $InvNo = $RowInvMasterSql['AdmFeesInvNo'];
    $InvAmnt = $RowInvMasterSql['AdmFeesInvAmnt'];

    $ChallanNo = $RowInvMasterSql['AdmFeesInvChallanNo'];
    $ChallanAckFile = $RowInvMasterSql['AdmFeesInvChallanAckFile'];
    $ChallanUtr = $RowInvMasterSql['AdmFeesInvChallanUtr'];
    $ChallanDate = date("d-m-Y", strtotime($RowInvMasterSql['AdmFeesInvChallanDate']));

    $PayType = $RowInvMasterSql['AdmFeesInvPayType']; 
    $PayStat = $RowInvMasterSql['AdmFeesInvPayStat']; 

    $Label ="Invoice";
    $PayModule=$Module;//"ADMFEE_INV";
}

if ($PayType=='1') 
{
    $GetPaymentRespSql = "SELECT * from PaymentResponse where Module='$PayModule' and PaymentBillNo='$InvNo' and PaymentStat='1' limit 1";
    $ResPaymentRespSql = fexecute($GetPaymentRespSql);
    $RowPaymentRespSql = farray_fetch($ResPaymentRespSql);

    $PaymentTxnNo = $RowPaymentRespSql['PaymentTxnNo'];//rand();
    $PaymentTxnId = $RowPaymentRespSql['PaymentTxnId'];//rand();
    $PaymentOrdId = $RowPaymentRespSql['PaymentOrdId'];//rand();
    $PaymentRefId = $RowPaymentRespSql['PaymentRefId'];//rand();
    $PaymentDate = $RowPaymentRespSql['PaymentDate'];//date('d-m-Y');
}
                
if($PayStat==1)
{
    $PaymentStatus = "Paid";
}
elseif($PayStat==0)
{
    $PaymentStatus= "Not Paid" ;
}

if($_SESSION['CgId']!='') 
{
    $CgId=$_SESSION['CgId'];
}

$CollegeName = get_val("select CgName from Colleges where CgId='$CgId' limit 1","CgName");
$CollegeCode = get_val("select CgCode from Colleges where CgId='$CgId' limit 1","CgCode");

$header='
<table  border="1" width="100%" style="border-collapse: collapse;">
    <tbody>
        <tr>
            <td align="center"><img src="'.UNIVERSITY_LOGO_FRONT.'" height="08%" width="08%" /></td>
            <td align="center" colspan="3">
                <h3>'.UNIVERSITY_NAME_HALLTICKET.'</h3>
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
    .header-table tr td{padding: 2px!important;border:0px!important;}
    .amnt-in-words{text-transform: capitalize;}
    </style>
</head>
<body>
    <table class="header-table" border="1" width="100%">
        <tbody>
            <tr>
                <td colspan="4"><b><?php echo $Label;?> Desc:</b> <?php echo $Label;?> for <?php echo $CoName.'-'.$EmName;?></td>
            </tr>
            <tr>
                <td colspan="4"><b>Institute / College Name :</b><?php echo $CollegeName;?></td>
            </tr>
            <tr>
                <td colspan="4"><b>Institute / College Code :</b> <?php echo $CollegeCode;?></td>
            </tr>
            <tr>
                <td colspan="2"><b><?php echo $Label;?> Number :</b> <?php echo $InvNo;?></td>
                <td colspan="2"><b><?php echo $Label;?> Date :</b> <?php echo date("d/m/Y", strtotime($InvDate) );?></td>
            </tr>
            <tr>
                <td colspan="4"><b>Payment Due Date :</b></td>
            </tr>
            <tr>
                <td colspan="2"><b><?php echo $Label;?> Amount : Rs. </b> <?php echo $InvAmnt;?></td>
                <td colspan="2"><b><?php echo $Label;?> Status :</b> <?php echo $PaymentStatus;?></td>
            </tr>
            <?if($PayType=='1'){?>
                <tr>
                    <td colspan="2"><b>Transaction Number :</b> <?php echo $PaymentTxnNo;?></td>
                    <td colspan="2"><b>Payment Transaction / Order Id:</b> <?php echo $PaymentTxnId . $PaymentOrdId;?></td>
                </tr>
                <tr>
                    <td colspan="2"><b>Payment Ref Id.:</b><?php echo $PaymentRefId;?></td>
                    <td colspan="2"><b>Payment Date :</b> <?php echo date("d/m/Y", strtotime($PaymentDate) );?></td>
                </tr>
            <?}elseif($PayType=='2'){?>
                <tr>
                    <td colspan="2"><b>Challan No :</b> <?php echo $ChallanNo;?></td>
                    <td colspan="2"><b>Ref ID / UTR :</b> <?php echo $ChallanUtr;?></td>
                </tr>
                <tr>
                    <td colspan="4"><b>Challan Date :</b> <?php echo date("d/m/Y", strtotime($ChallanDate) );?></td>
                </tr>
            <?}?>
        </tbody>
    </table>
    <br>
    <?php if ($MasterType=='Mandate') 
    {
    ?>
        <table border="1" width="100%" style="border-collapse: collapse;">
        <thead>
            <tr>
                <th colspan="4" style="text-align:left;"><label>Fees Details</label></th>
            </tr>
            <tr>
                <th style="text-align: center;" width="6%">SrNo.</th>
                <th style="text-align: left;width: 15%;">Invoice No.</th>
                <th style="text-align: center;" colspan="2">University Fees</th>
            </tr>
        </thead>
        <tbody>
            <?php 
                $GetInvMasterSql ="SELECT * from AdmFeesInvoiceMaster where AdmFeesInvMId IN($MandateInvId) and AdmFeesInvStat='1' and EntryStat='E' and AdmFeesInvModule='$Module'"; 
                $ResInvMasterSql = fexecute($GetInvMasterSql);
                $Count=0;
                while($RowInvMasterSql = farray_fetch($ResInvMasterSql))
                {
                    $Count++;
                    extract($RowInvMasterSql);
            ?>
                    <tr>
                        <td align="center"><?echo $Count;?></td>
                        <td align="left"><?echo $AdmFeesInvNo;?></td>
                        <td align="right" style="border-right: 0px!important;">Rs.</td>
                        <td align="left" style="border-left: 0px!important;"><?echo $AdmFeesInvAmnt;?></td>
                    </tr>
            <?
                }
            ?>

            <?
                $BlnkRowCount= $TotalRowCount-$Count;
                for($i=1;$i<=$BlnkRowCount ;$i++) 
                {
                    echo "<tr><td>&nbsp;</td><td>&nbsp;</td><td colspan='2'>&nbsp;</td></tr>";
                }
            ?>
                <tr>
                    <td colspan="2" align="right"><b>Total Amount :</b></td>
                    <td align="right" style="border-right: 0px!important;"> Rs.</td>
                    <td align="left" style="border-left: 0px!important;"><?echo $InvAmnt;?></b></td>
                </tr>
                <tr>
                    <td colspan="4" align="right"><b>Amount in Words : <span class="amnt-in-words"><?echo "Rupees ".numberToWords($InvAmnt)." Only.";?></span></b></td>
                </tr>
            <?
                if ($Count==0)
                {
            ?>
                    <tr>
                        <td style="text-align:center;color:red" colspan="4">No Records Found...!</td>
                    </tr>
            <?
                }
            ?>
        </tbody>
    </table>
    <?
    }
    elseif($MasterType=='Invoice')
    {
    ?>
	<table border="1" width="100%" style="border-collapse: collapse;">
        <thead>
            <tr>
                <th colspan="5" style="text-align:left;"><label>Fees Details</label></th>
            </tr>
            <tr>
                <th style="text-align: center;" width="6%">SrNo.</th>
                <th style="text-align: center;width: 15%;">Student RgNo.</th>
                <th style="text-align: left;">Student Name</th>
                <th style="text-align: center;" colspan="2">University Fees</th>
            </tr>
        </thead>
        <tbody>
            <?php 
                $GetInvChildSql = "SELECT * from AdmFeesInvoiceChild where  AdmFeesInvMId ='$MasterId' and  AdmFeesInvChStat='1' and EntryStat='E'";
                $ResInvChildSql = fexecute($GetInvChildSql);
                $RowInvChildSql = farray_fetch($ResInvChildSql);
                $StuUnivFees = $RowInvChildSql['AdmFeesInvChUnivFees'];
                $ExplodeAdmFeesInvChStuId = array_filter(explode('|', $RowInvChildSql['AdmFeesInvChStuId']));
                $ImplodeAdmFeesInvChStuId = implode(',', $ExplodeAdmFeesInvChStuId);

                if($Module == "AF")//Admission Form
                {
                    if ($ImplodeAdmFeesInvChStuId!='') 
                    {
                        $InvChCondition = " and `StuAdmFeesStuId` IN($ImplodeAdmFeesInvChStuId)";
                    }
                    $SqlIcrStudDetails = "SELECT * from `TabStuPersonal` as pers join `TabStuAcademic` as acad  on pers.`StuId`= acad.`StuId` WHERE  acad.`StuAcadCgId`='$CgId' and pers.`StuId` IN (SELECT StuAdmFeesStuId from StuAdmFeesParent where StuAdmFeesStat='1' and EntryStat='E' $InvChCondition)";
                }
                elseif ($Module == "EF") //Examination Form
                {
                    if ($ImplodeAdmFeesInvChStuId!='') 
                    {
                        $InvChCondition = " and `StuId` IN($ImplodeAdmFeesInvChStuId)";
                    }

                    $SqlIcrStudDetails = "SELECT * from `icrregnforms`  WHERE `CfFcId`='$sel_faculty' and `CfCoId`='$sel_course' and `EmId`='$EmId' and `CgId`='$CgId' and `FormNo` IN (SELECT EfFormNo from ExamForms where ExmId='$ExmId' and EfEmId='$EmId' and EfCgId='$CgId' and EfPayStat='S' ) $InvChCondition" ;    
                }
                
                $ResIcrStudDetails = fexecute($SqlIcrStudDetails);
                $Count1=0;
                if($Module == "AF")//Admission Form
                {
                    while($RowIcrStudDetails = farray_fetch($ResIcrStudDetails))
                    {
                        $Count1++;
                        extract($RowIcrStudDetails);
                        $FullName = $StuFirstNameEng." ".$StuMidNameEng." ".$StuLastNameEng;
                ?>
                        <tr>
                            <td align="center"><?echo $Count1;?></td>
                            <td align="center"><?echo $StuAppNo;?></td>
                            <td align="left"><?echo $FullName;?></td>
                <?
                            $StuAdmFeesTot=get_val("SELECT StuAdmFeesTot from StuAdmFeesParent where StuAdmFeesAppNo='$StuAppNo' and StuAdmFeesStuId='$StuId' limit 1","StuAdmFeesTot");
                            $ArrStuAdmFeesTot=array_filter(explode('|',$StuAdmFeesTot));

                            $StuAdmFeesPaid=get_val("SELECT StuAdmFeesPaid from StuAdmFeesParent where StuAdmFeesAppNo='$StuAppNo' and StuAdmFeesStuId='$StuId'","StuAdmFeesPaid");
                            ////$ArrStuAdmFeesPaid=array_filter(explode('|',$StuAdmFeesPaid));
                ?>
                            <td align="right" style="border-right: 0px!important;width:100px;">Rs.</td>
                            <td align="left" style="border-left: 0px!important;"><?echo $ArrStuAdmFeesTot[1];?></td>
                        </tr>
                <?
                    }
                }
                elseif ($Module == "EF") //Examination Form
                {
                    while($RowIcrStudDetails = farray_fetch($ResIcrStudDetails))
                    {
                        $Count1++;
                        extract($RowIcrStudDetails);
                        $FullName = $Name." ".$Father." ".$CfLastName;
                        $StuAppNo = get_val("SELECT StuAppNo from TabStuPersonal where StuId='$StuId' limit 1","StuAppNo");
                ?>
                        <tr>
                            <td align="center"><?echo $Count1;?></td>
                            <td align="center"><?echo $StuAppNo;?></td>
                            <td align="left"><?echo $FullName;?></td>
                <?
                            $StuExmFeesPaid = get_val("SELECT PaymentAmnt from PaymentResponse where Module='$Module' and StuId='$StuId' and PaymentStat='1' limit 1","PaymentAmnt");
                ?>
                            <td align="right" style="border-right: 0px!important;width:100px;">Rs.</td>
                            <td align="left" style="border-left: 0px!important;"><?echo $StuExmFeesPaid;?></td>
                        </tr>
                <?
                    }
                }
            
                $BlnkRowCount1= $TotalRowCount-$Count1;
                for($i=1;$i<=$BlnkRowCount1 ;$i++) 
                {
                    echo "<tr><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td colspan='2'>&nbsp;</td></tr>";
                }
            ?>
                <tr>
                    <td colspan="3" align="right"><b>Total Amount :</b></td>
                    <td align="right" style="border-right: 0px!important;width:100px;">Rs.</td>
                    <td align="left" style="border-left: 0px!important;"><?echo $InvAmnt;?></b></td>
                </tr>
                <tr>
                    <td colspan="5" align="left"><b>Amount in Words : <span class="amnt-in-words"><?echo "Rupees ".numberToWords($InvAmnt)." Only.";?></span></b></td>
                </tr>
            <?
                if ($Count1==0)
                {
            ?>
                    <tr>
                        <td style="text-align:center;color:red" colspan="5">No Records Found...!</td>
                    </tr>
            <?
                }
            ?>
        </tbody>
    </table>
    <?
    }
    ?>
</body>
</html>
<?
$html=ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML($html); 
//$mpdf->Output();
$mpdf->Output($InvNo.'.pdf', 'D');
?>