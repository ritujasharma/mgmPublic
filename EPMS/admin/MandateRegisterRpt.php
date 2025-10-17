<?
$JqueryInclude='1'; 
require_once("../shared/shared_files.php");
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
$View = $_REQUEST['A'];

if($_SESSION['CgId']!='')
{
    $sel_college=$_SESSION['CgId']; // For College Login...
}
extract($_POST);

if ($FromDate!='' and $ToDate!='') 
{
    $From =date("d M Y",strtotime($FromDate));
    $To =date("d M Y",strtotime($ToDate));
}

if ($sel_college!='') 
{
    $CollegeName = get_val("select CgName from Colleges where CgId='$sel_college' limit 1","CgName");
    $CollegeCode = get_val("select CgCode from Colleges where CgId='$sel_college' limit 1","CgCode");
}

if($View=="PDF")
{
    include('../MPDF/mpdf.php');
    $mpdf=new mPDF('win-1252','A4','','',5,5,30,10,5,5);
    $mpdf->SetDisplayMode('fullpage');
    $mpdf->setFooter("||Print Date: $TimeStamp");

    $header='
    <table  border="1" width="100%" style="border-collapse: collapse;">
        <tbody>
            <tr>
                <td align="center"><img src="'.UNIVERSITY_FRONT_LOGO.'" height="08%" width="08%" /></td>
                <td align="center" colspan="3">
                    <h3>'.UNIVERSITY_NAME_HALLTICKET.'</h3>
                </td>
            </tr>
        </tbody>
    </table>';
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
    header("Content-Disposition: attachment; filename=MandateRegister_".$TimeStamp.".xls");  
    header("Pragma: no-cache");  
    header("Expires: 0");  
}
?>
<!DOCTYPE html>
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
    }
</style>
</head>
<body>
<table>
    <tr>
        <td colspan="14"><h5><b>Institute: </b><? echo $CollegeCode." - ".$CollegeName;?></h5></td>
    </tr>
    <tr>
        <td colspan="14"><h5><b>Financial Year : </b><? echo $From ." - ".$To;?></h5></td>
    </tr>
</table>
<table border="1" style="border-collapse: collapse;">
    <tr>
        <th rowspan="2">SrNo</th>
        <th rowspan="2">Mandate No</th>
        <th rowspan="2">Mandate Generation Date</th>
        <th rowspan="2">Mandate Status</th>
        <th rowspan="2">Reference No</th>
        <th rowspan="2">Mandate Amount</th>
        <th rowspan="2">Invoice No</th>
        <th rowspan="2">Course Name</th>
        <th rowspan="2">PRN/Eligibility FormNo</th>
        <th rowspan="2">Student Name</th>
        <th rowspan="2">Fee Category</th>
        <th rowspan="2">Fee Head</th>
        <th colspan="2">Fee Head Amount</th>
    </tr>
    <tr>
        <th>Univ Amount</th>
        <th>College Amount</th>
    </tr>
        <?php
            $Module=get_val("SELECT CdCode FROM `codes` WHERE `CdType`='FormType' and CdId='$FeeFormType' limit 1","CdCode");
            if ($sel_college!='') 
            {
                $ColgCondition = "  and AdmFeesMandateCgId='$sel_college'";
            }
            if ($FromDate!='' and $ToDate!='') 
            {
                $From =date('Y-m-d h:i:s',strtotime($FromDate));
                $To =date('Y-m-d h:i:s',strtotime($ToDate));
                $DateCondition = " and EntryTime BETWEEN  '$From' AND '$To' ";
            }
            if ($MandateNumberSearch!='') 
            {
                $SearchCondi = " and AdmFeesMandateNo='$MandateNumberSearch'";
            }

            //MANDATE LOOP
            $GetMandateSql = "SELECT * from AdmFeesMandate where AdmFeesMandateModule='$Module' and AdmFeesMandateSnNo='$sel_session' and AdmFeesMandateExmId='$ExmId'and AdmFeesMandatePayStat='1' and AdmFeesMandateGenStat='1' and AdmFeesMandateStat='1' and EntryStat='E'  $ColgCondition  $DateCondition $SearchCondi";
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
                
                $ExplodeAdmFeesMandateInvId = array_filter(explode('|', $GetMandate['AdmFeesMandateInvId']));
                $ImplodeAdmFeesMandateInvId = "'".implode("','", $ExplodeAdmFeesMandateInvId)."'";

                if ($ImplodeAdmFeesMandateInvId!='') 
                {
                    $MandateInvCondition = " and `AdmFeesInvMId` IN($ImplodeAdmFeesMandateInvId)";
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
                    $SqlIcrStudDetails = "SELECT * from `TabStuPersonal` as pers join `TabStuAcademic` as acad  on pers.`StuId`= acad.`StuId` WHERE  acad.`StuAcadCgId`='$sel_college' and pers.`StuId` IN (SELECT StuAdmFeesStuId from StuAdmFeesParent where StuAdmFeesStat='1' and EntryStat='E' $InvChCondition)";
                    $ResIcrStudDetails = fexecute($SqlIcrStudDetails);
                    $StuCount=0;
                    while($RowIcrStudDetails = farray_fetch($ResIcrStudDetails))
                    {
                        extract($RowIcrStudDetails);
                        $FullName = $StuFirstNameEng." ".$StuMidNameEng." ".$StuLastNameEng;
                        $CoName=GetMasterName("Courses",$StuAcadCoId);
                        $EmName=GetEmName($StuAcadEmId);

                        //STUDENT FEES PARENT TBL LOOP
                        $GetStuAdmFeesPId = get_val("SELECT StuAdmFeesId FROM `StuAdmFeesParent` where StuAdmFeesAppNo='$StuAppNo'  and StuAdmFeesStuId='$StuId' and StuAdmFeesStat='1' and EntryStat='E' limit 1","StuAdmFeesId");

                        //STUDENT FEES CHILD TBL LOOP
                        $GetFeeHeadDetails = "SELECT *  FROM `StuAdmFeesChild` where StuAdmFeesId='$GetStuAdmFeesPId' and StuAdmFeesHeadStat='1' and EntryStat='E' limit 1";
                        $ResFeeHeadDetails = fexecute($GetFeeHeadDetails);
                        $RowFeeHeadDetails = farray_fetch($ResFeeHeadDetails);

                        $ExplodeFeesHeadId = array_filter(explode('|', $RowFeeHeadDetails['StuAdmFeesHeadId']));
    
                        $ExplodeFeesHeadAmt = array_filter(explode('|', $RowFeeHeadDetails['StuAdmFeesHeadAmt']));
                        
                        foreach($ExplodeFeesHeadId as $Key => $SingleFeeHeadId)
                        {
                            $FeeHead = get_val("select HeadName from ExamFeesHead where HeadId='$SingleFeeHeadId' and HeadStat='1' limit 1","HeadName");
                            ?>
                            <tr>
                                <td><?echo ++$StuCount;?></td>
                                <td><?echo $MandateNo;?></td>
                                <td><?echo $formattedDate = date("M d Y h:i A", strtotime($MandateGenDate));?></td>
                                <td><?echo $MandateReconcileStat;?></td>
                                <td><?echo $PaymentTxnNo;?></td>
                                <td><i class="fa fa-inr"></i><?echo $MandateAmnt;?></td>
                                <td><?echo $InvoiceNo;?></td>
                                <td><?echo $CoName." - ".$EmName;?></td>
                                <td><?echo $StuAppNo;?></td>
                                <td align="left"><?echo $FullName;?></td>
                                <td><?echo $FeeCategory;?></td>
                                <td align="left"><?echo $FeeHead;?></td>
                                <?
                                    $ArrFeeHeadTypeWise = array_filter(explode('*', $ExplodeFeesHeadAmt[$Key]));
                                   /* foreach ($ArrFeeHeadTypeWise as $Key1 => $FeeHeadAmnt) 
                                    {*/
                                        ?>
                                            <td align="center"><?echo $ArrFeeHeadTypeWise[1];?></td>
                                            <td align="center"><?echo $ArrFeeHeadTypeWise[2];?></td>
                                        <?
                                   /* }*/
                                ?>
                            </tr>
                            <?
                        }
                    }
                } 
            }
            if ($StuCount==0) 
            {
        ?>
            <tr>
                <td colspan="14">No Records Found...!</td>
            </tr>
        <?
            }
        ?>
    </table>
</body>
</html>
<?
if ($View=='PDF') 
{
    $html=ob_get_contents();
    ob_end_clean();
    $mpdf->WriteHTML($html); 
    $mpdf->Output();
}
?>