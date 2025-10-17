<style type="text/css">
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
vertical-align: middle!important;
}
.th-subhead{
    background: #21315e !important;
    color: #fff;
    height: 10px;
}
.th-subhead:hover{
   background: #21315e !important;
}
</style>
<div class="">
    <table id="abc2" class="table table-hover" border="1" style="width:100%!important;">
    <thead>
        <tr>
            <th style="text-align:center;vertical-align: middle;width:5px;" rowspan="2">SrNo</th>
            <th style="text-align:left;vertical-align: middle;" rowspan="2">Mandate No</th>
            <th style="text-align:left;vertical-align: middle;" rowspan="2">Mandate Generation Date</th>
            <th style="text-align:left;vertical-align: middle;" rowspan="2">Mandate Status</th>
            <th style="text-align:left;vertical-align: middle;" rowspan="2">Reference No</th>
            <th style="text-align:left;vertical-align: middle;" rowspan="2">Mandate Amount</th>
            <th style="text-align:center;vertical-align: middle;" rowspan="2">Invoice No</th>
            <th style="text-align:center;vertical-align: middle;" rowspan="2">Course Name</th>
            <th style="text-align:center;vertical-align: middle;" rowspan="2">PRN/Eligibility FormNo</th>
            <th style="text-align:center;vertical-align: middle;" rowspan="2">Student Name</th>
            <th style="text-align:center;vertical-align: middle;" rowspan="2">Fee Category</th>
            <th style="text-align:center;vertical-align: middle;" rowspan="2">Fee Head</th>
            <th style="text-align:center;vertical-align: middle;" colspan="2">Fee Head Amount</th>
        </tr>
        <tr>
            <th style="text-align:center;vertical-align: middle;">Univ Amount</th>
            <th style="text-align:center;vertical-align: middle;">College Amount</th>
        </tr>
    </thead>
    <tbody>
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
                        $GetStuAdmFeesPId = get_val("SELECT StuAdmFeesId FROM `StuAdmFeesParent` where StuAdmFeesAppNo='$StuAppNo' and StuAdmFeesStuId='$StuId' and StuAdmFeesStat='1' and EntryStat='E' limit 1","StuAdmFeesId");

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
                                <td align="center"><?echo ++$StuCount;?></td>
                                <td align="center"><?echo $MandateNo;?></td>
                                <td align="center"><?echo $formattedDate = date("M d Y h:i A", strtotime($MandateGenDate));?></td>
                                <td align="center"><?echo $MandateReconcileStat;?></td>
                                <td align="center"><?echo $PaymentTxnNo;?></td>
                                <td align="center"><i class="fa fa-inr"></i><?echo $MandateAmnt;?></td>
                                <td align="center"><?echo $InvoiceNo;?></td>
                                <td align="center"><?echo $CoName." - ".$EmName;?></td>
                                <td align="center"><?echo $StuAppNo;?></td>
                                <td align="left"><?echo $FullName;?></td>
                                <td align="center"><?echo $FeeCategory;?></td>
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
                <script>
                    $(".abc").hide();
                    $("#EntPdf").prop("disabled", true);
                    $("#EntExcl").prop("disabled", true);
                </script>

                <tr>
                    <td style="text-align:center;color:red" colspan="14">No Records Found...!</td>
                </tr>
        <?
            }
        ?>
    </tbody>
    </table>
</div>
