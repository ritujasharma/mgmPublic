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
<!----------Invoice Table------------>
<div class="col-md-12">
    <table id="abc1" class="table table-hover" border="1" style="width:100%!important;">
    <thead>
        <tr>
            <th style="text-align:center;vertical-align: middle;width:5px;">SrNo</th>
            <th style="text-align:left;vertical-align: middle;">College Name</th>
            <th style="text-align:left;vertical-align: middle;">Invoice No</th>
            <th style="text-align:center;vertical-align: middle;">Invoice Amount</th>
            <th style="text-align:center;vertical-align: middle;">Action</th>
        </tr>
    </thead>
    <tbody>
        <?php
            $Module=get_val("SELECT CdCode FROM `codes` WHERE `CdType`='FormType' and CdId='$FeeFormType' limit 1","CdCode");
            if($sel_college!='')
            {
                $ColgCondi = " and AdmFeesInvCgId='$sel_college'";
            }
            if ($InvoiceNumberSearch!='') 
            {
                $InvoiceCondi = " and AdmFeesInvNo='$InvoiceNumberSearch'";
            }

            $GetMandateSql = "SELECT * from AdmFeesMandate where AdmFeesMandateSnNo='$sel_session' and AdmFeesMandateExmId='$ExmId' and AdmFeesMandateGenStat='1' and AdmFeesMandateStat='1' and EntryStat='E' and  AdmFeesMandateModule='$Module'";
            $ResGetMandate = fexecute($GetMandateSql);
            while($GetMandate = farray_fetch($ResGetMandate))
            {
                $ExplodeAdmFeesMandateInv = array_filter(explode('|', $GetMandate['AdmFeesMandateInv']));
                foreach($ExplodeAdmFeesMandateInv as $SingleArray)
                {
                    $AllArray[]=$SingleArray;
                }
            }
            $ExcludeInvoice = "'".implode("','", $AllArray)."'";

            if ($ExcludeInvoice!='') 
            {
                $ExcludeInvoiceCondi = " and AdmFeesInvNo NOT IN ($ExcludeInvoice)";
            }

            $InvoiceMasterSql = "SELECT * from AdmFeesInvoiceMaster where AdmFeesInvSnNo='$sel_session' and AdmFeesInvExmId='$ExmId'  and AdmFeesInvGenStat='1' and AdmFeesInvPayStat='1' and AdmFeesInvStat='1' and EntryStat='E' $ColgCondi $InvoiceCondi $ExcludeInvoiceCondi and AdmFeesInvModule='$Module'";
            $ResInvoiceMaster = fexecute($InvoiceMasterSql);
            while($GetInvoiceMaster=farray_fetch($ResInvoiceMaster))
            {
                extract($GetInvoiceMaster);
                $CollegeName = get_val("select CgName from Colleges where CgId='$AdmFeesMandateCgId' limit 1","CgName");
                $CollegeCode = get_val("select CgCode from Colleges where CgId='$AdmFeesMandateCgId' limit 1","CgCode");
            ?>
                <tr>
                    <td><?echo ++$Count;?></td>
                    <td><?echo $CollegeCode." - ".$CollegeName;?></td>
                    <td><?echo $AdmFeesInvNo;?></td>
                    <td align="center"><i class="fa fa-inr"></i><?echo $AdmFeesInvAmnt;?></td>
                    <td align="center">
                        <?
                        if($AdmFeesInvReconcileStat=='1')
                        {
                            echo "<span style='color:green;font-weight:bold;'><i class='fa fa-check'></i> Reconciled</span>";
                        }
                        else
                        {
                            ?>
                            <a href="AdmFeesPaymentReconcile.php?A=<?php echo base64_encode($AdmFeesInvMId);?>&B=<?php echo base64_encode('Invoice')?>">Reconcile</a>
                            <?
                        }
                        ?>
                        |
                        <a data-toggle="tooltip" title="Download" data-placement="left" href="AdmFeesGeneratePdf.php?A=<?php echo base64_encode($AdmFeesInvMId);?>&B=<?php echo base64_encode('Invoice')?>&C=<?php echo base64_encode($Module)?>">
                            <i class="fa fa-file-pdf-o" aria-hidden="true" style="color:red;"></i> Download Paid Invoice
                        </a>
                    </td>
                </tr>
        <?
            }
            if ($Count==0) 
            {
        ?>
            <tr>
                <td style="text-align:center;color:red" colspan="6">No Records Found...!</td>
            </tr>
        <?
            }
        ?>
    </tbody>
    </table>
</div>
<!----------Mandate Table------------>
<div class="col-md-12">
    <table id="abc2" class="table table-hover" border="1" style="width:100%!important;">
    <thead>
        <tr>
            <th style="text-align:center;vertical-align: middle;width:5px;">SrNo</th>
            <th style="text-align:left;vertical-align: middle;">College Name</th>
            <th style="text-align:left;vertical-align: middle;">Mandate No</th>
            <th style="text-align:center;vertical-align: middle;">Mandate Amount</th>
            <th style="text-align:center;vertical-align: middle;">Action</th>
        </tr>
    </thead>
    <tbody>
        <?php
            if($sel_college!='')
            {
                $ColgCondi = " and AdmFeesMandateCgId='$sel_college'";
            }
            if ($InvoiceNumberSearch!='') 
            {
                $MandateCondi = " and AdmFeesMandateNo='$InvoiceNumberSearch'";
            }
            $MandateMasterSql = "SELECT * from AdmFeesMandate where AdmFeesMandateSnNo='$sel_session' and AdmFeesMandateExmId='$ExmId'  and AdmFeesMandateGenStat='1' and AdmFeesMandatePayStat='1' and AdmFeesMandateStat='1' and EntryStat='E' $ColgCondi $MandateCondi and AdmFeesMandateModule='$Module'";
            $ResMandateMaster = fexecute($MandateMasterSql);
            while($GetMandateMaster=farray_fetch($ResMandateMaster))
            {
                extract($GetMandateMaster);
                $CollegeName = get_val("select CgName from Colleges where CgId='$AdmFeesMandateCgId' limit 1","CgName");
                $CollegeCode = get_val("select CgCode from Colleges where CgId='$AdmFeesMandateCgId' limit 1","CgCode");
            ?>
                <tr>
                    <td><?echo ++$Count1;?></td>
                    <td><?echo $CollegeCode." - ".$CollegeName;?></td>
                    <td><?echo $AdmFeesMandateNo;?></td>
                    <td align="center"><i class="fa fa-inr"></i><?echo $AdmFeesMandateAmnt;?></td>
                    <td align="center">
                        <?
                        if($AdmFeesMandateReconcileStat=='1')
                        {
                            echo "<span style='color:green;font-weight:bold;'><i class='fa fa-check'></i> Reconciled</span>";
                        }
                        else
                        {
                            ?>
                            <a href="AdmFeesPaymentReconcile.php?A=<?php echo base64_encode($AdmFeesMandatId);?>&B=<?php echo base64_encode('Mandate')?>">
                            Reconcile</a>
                            <?
                        }
                        ?>
                        |
                        <a data-toggle="tooltip" title="Download" data-placement="left" href="AdmFeesGeneratePdf.php?A=<?php echo base64_encode($AdmFeesMandatId);?>&B=<?php echo base64_encode('Mandate')?>&C=<?php echo base64_encode($Module)?>">
                            <i class="fa fa-file-pdf-o" aria-hidden="true" style="color:red;"></i> Download Paid Mandate
                        </a>
                    </td>
                </tr>
        <?
            }
            if ($Count1==0) 
            {
        ?>
            <tr>
                <td style="text-align:center;color:red" colspan="6">No Records Found...!</td>
            </tr>
        <?
            }
        ?>
    </tbody>
    </table>
</div>
<script>
$(document).ready(function(){
  $('[data-toggle="tooltip"]').tooltip();   
});
</script>
