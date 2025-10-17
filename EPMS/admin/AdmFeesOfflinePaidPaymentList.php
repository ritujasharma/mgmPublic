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
.btn-pay{padding: 2px 4px!important;font-size: 12px;}
</style>
<!----------Student Offline Payment Details Table------------>
<div class="col-md-12">
    <table id="abc1" class="table table-hover" border="1" style="width:100%!important;">
    <thead>
        <tr>
            <th style="text-align:center;vertical-align: middle;width:5px;" colspan="11">Paid Fees Student List</th>
        </tr>
        <tr>
            <th style="text-align:center;vertical-align: middle;width:5px;">SrNo</th>
            <!--  <th style="text-align:center;vertical-align: middle;width:5px;">PayId</th> -->
            <th style="text-align:left;vertical-align: middle;">Form No</th>
            <th style="text-align:left;vertical-align: middle;">Student Name</th>
            <th style="text-align:center;vertical-align: middle;" colspan="2">Total Fees Amount</th>
            <th style="text-align:center;vertical-align: middle;" colspan="2">Paid Fees Amount</th>
            <th style="text-align:center;vertical-align: middle;" colspan="2">Pending Fees Amount</th>
            <th style="text-align:center;vertical-align: middle;">Payment Mode</th>
            <th style="text-align:center;vertical-align: middle;">Action</th>
        </tr>
    </thead>
    <tbody>
        <?php
            $Module=get_val("SELECT CdCode FROM `codes` WHERE `CdType`='FormType' and CdId='$FeeFormType' limit 1","CdCode");
            if($sel_college!='')
            {
                $ColgCondi = " and StuAdmPayCgId='$sel_college'";
            }
            if($sel_course!='')
            {
                $EmIdCondi = " and StuAdmPayEmId IN(SELECT EmId FROM `Exams` WHERE `CfCoId` = '$sel_course' and EntryStat='1' )";
            }
            
            ///$PaymentSql = "SELECT *  from StuAdmPaymentDetails where  StuAdmPayModule='$Module' and  StuAdmPaySnNo='$sel_session' and StuAdmPayExmId='$ExmId' and StuAdmPayType='2' and StuAdmPaidStat='1' and StuAdmPayStat='1' and EntryStat='E' $ColgCondi $EmIdCondi";
            $PaymentSql = "SELECT *  from StuAdmPaymentDetails where  StuAdmPayModule='$Module' and  StuAdmPaySnNo='$sel_session' and StuAdmPayExmId='$ExmId' and StuAdmPaidStat='1' and StuAdmPayStat='1' and EntryStat='E' $ColgCondi $EmIdCondi";
            
            $ResPaymentSql = fexecute($PaymentSql);
            while($GetResPaymentSql=farray_fetch($ResPaymentSql))
            {
                extract($GetResPaymentSql);
                if ($StuAdmPayType=="2") 
                {
                    $StuAdmPayMode = get_val("SELECT CdDesc from codes where CdId='$StuAdmPayMode' and CdType='PayModeOf' limit 1","CdDesc");
                }
                

                $StudName = get_val("SELECT concat(StuFirstNameEng,' ',StuMidNameEng,' ',StuLastNameEng) as FullName from  TabStuPersonal where StuAppNo='$StuAdmPayAppNo' and StuId='$StuAdmPayStuId' limit 1","FullName");
                $AdmCurrency = CurrencyType($StuAdmPayCurncy);

                if ($Module=="AF") 
                {
                    $StuAdmUnPaidAmnt = get_val("SELECT StuAdmFeesHeadUnPaid from StuAdmFeesChild where StuAdmFeesId='$StuAdmFeesId' and StuAdmFeesChId='$StuAdmFeesChId' and StuAdmFeesHeadStat='1' and EntryStat='E' limit 1","StuAdmFeesHeadUnPaid");

                    $StuAdmFeesTot=get_val("SELECT StuAdmFeesTot from StuAdmFeesParent where StuAdmFeesId='$StuAdmFeesId' and StuAdmFeesAppNo='$StuAdmPayAppNo'","StuAdmFeesTot");
                    $ExpodeTotalFees = array_filter(explode('|', $StuAdmFeesTot));
                    $TotalFees='';
                    foreach ($ExpodeTotalFees as $key => $Fees) 
                    {
                        $TotalFees+= $Fees;
                    }    
                }
                elseif ($Module=="EF") 
                {
                    $StuAdmUnPaidAmnt ="0";
                    $TotalFees = $StuAdmPayAmnt;
                }
                
            ?>
                <tr>
                    <td><?echo ++$Count1;?></td>
                    <!-- <td><?echo $StuAdmPayId;?></td> -->
                    <td><?echo $StuAdmPayAppNo;?></td>
                    <td><?echo $StudName;?></td>
                    <td align="right" style="border-right: 0px!important;width:100px;">
                        <?php echo $AdmCurrency;?>
                    </td>
                    <td align="left" style="border-left: 0px!important;">
                        <?echo $TotalFees;?>
                    </td>
                    <td align="right" style="border-right: 0px!important;width:100px;"><?echo $AdmCurrency;?></td>
                    <td align="left" style="border-left: 0px!important;"><?echo $StuAdmPayAmnt;?></td>
                    <td align="right" style="border-right: 0px!important;width:100px;"><?echo $AdmCurrency;?></td>
                    <td align="left" style="border-left: 0px!important;"><?echo $StuAdmUnPaidAmnt;?></td>
                    <td align="center"><?echo $StuAdmPayMode;?></td>
                    <td align="center">
                        <?
                        if($StuAdmPayReconcileStat=='1')
                        {
                            echo "<span style='color:green;font-weight:bold;'><i class='fa fa-check'></i> Reconciled</span>";
                        }
                        else
                        {
                            ?>
                            <a href="AdmFeesPaymentReconcile.php?A=<?php echo base64_encode($StuAdmPayId);?>&B=<?php echo base64_encode('OfflinePayment')?>" target="_blank"><i class="fa fa-check-square-o"></i>Reconcile Payment Details</a>
                            <?
                        }
                        ?>
                    </td>
                </tr>
            <?  
            }
            if ($Count1==0) 
            {
        ?>
            <tr>
                <td style="text-align:center;color:red" colspan="11">No Records Found...!</td>
            </tr>
        <?
            }
        ?>
    </tbody>
    </table>
</div>