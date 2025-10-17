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

<div class="col-md-12">
    <table id="abc2" class="table table-hover" border="1" style="width:100%!important;">
    <?php
        $Module=get_val("SELECT CdCode FROM `codes` WHERE `CdType`='FormType' and CdId='$FeeFormType' limit 1","CdCode");

            if ($ChallanType =='1') // Mandate Challan Query
            {
                if($sel_college!='')
                {
                    $ColgCondi = " and AdmFeesMandateCgId='$sel_college'";
                }
                if ($ChallanNumberSearch!='') 
                {
                    $ChallanCondi = " and AdmFeesMandateChallanNo='$ChallanNumberSearch'";
                }
    ?>
        <thead>
            <tr>
                <th colspan="6">Mandate Challan List</th>
            </tr>
            <tr>
                <th style="text-align:center;vertical-align: middle;width:5px;">SrNo</th>
                <th style="text-align:center;vertical-align: middle;">Mandate No</th>
                <th style="text-align:center;vertical-align: middle;">Challan No</th>
                <th style="text-align:center;vertical-align: middle;">Challan Date</th>
                <th style="text-align:center;vertical-align: middle;">Challan Amount</th>
                <th style="text-align:center;vertical-align: middle;">Action</th>
            </tr>
        </thead>
        <tbody>
    <?
                $ChallanSql = "SELECT * from AdmFeesMandate where AdmFeesMandateModule='$Module' and  AdmFeesMandateSnNo='$sel_session' and AdmFeesMandateExmId='$ExmId' and AdmFeesMandateChallanGenStat='1' and AdmFeesMandateGenStat='1' and AdmFeesMandateStat='1' and EntryStat='E' $ColgCondi $ChallanCondi";

                $ResChallanSql = fexecute($ChallanSql);
                while($RowChallanSql=farray_fetch($ResChallanSql))
                {
                    extract($RowChallanSql);
                    $ChallanDate = date('d-m-Y',strtotime($AdmFeesMandateChallanDate));
    ?>
                    <tr>
                        <td align="center"><?echo ++$Count;?></td>
                        <td align="center"><?echo $AdmFeesMandateNo;?></td>
                        <td align="center"><?echo $AdmFeesMandateChallanNo;?></td>
                        <td align="center"><?echo $ChallanDate;?></td>
                        <td align="center"><i class="fa fa-inr"></i><?echo $AdmFeesMandateAmnt;?></td>
                        <td align="center">
                            <?
                            $PayLinkLabel='';
                            if($AdmFeesMandatePayStat=='1')
                            {  
                                $PayLinkLabel =  "View Challan Details";
                            }
                            else
                            {
                                $PayLinkLabel =  "Update Challan Details";
                            }
                            ?>
                            <a data-toggle="tooltip" title="<?echo $PayLinkLabel;?>" data-placement="left" href="AdmFeesUpdateGenerateChallan.php?A=<?php echo base64_encode($AdmFeesMandatId);?>&B=<?php echo base64_encode('Mandate');?>&C=<?php echo base64_encode($ChallanType)?>" >
                                <i class="fa fa-file-text-o" aria-hidden="true"></i> <?echo $PayLinkLabel;?>
                            </a>
                        </td>
                    </tr>
    <?
                }
            }
            elseif($ChallanType =='2') // Invoice Challan Query
            {
                $GetMandateSql = "SELECT * from AdmFeesMandate where AdmFeesMandateModule='$Module' and AdmFeesMandateSnNo='$sel_session' and AdmFeesMandateExmId='$ExmId' and AdmFeesMandateGenStat='1' and AdmFeesMandateStat='1' and EntryStat='E'";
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
                    $InvoiceCondi = " and AdmFeesInvNo NOT IN ($ExcludeInvoice)";
                }
                if($sel_college!='')
                {
                    $ColgCondi = " and AdmFeesInvCgId='$sel_college'";
                }
                if ($ChallanNumberSearch!='') 
                {
                    $ChallanCondi = " and AdmFeesInvChallanNo='$ChallanNumberSearch'";
                }
    ?>
        <thead>
            <tr>
                <th colspan="6">Invoice Challan List</th>
            </tr>
            <tr>
                <th style="text-align:center;vertical-align: middle;width:5px;">SrNo</th>
                <th style="text-align:center;vertical-align: middle;">Invoice No</th>
                <th style="text-align:center;vertical-align: middle;">Challan No</th>
                <th style="text-align:center;vertical-align: middle;">Challan Date</th>
                <th style="text-align:center;vertical-align: middle;">Challan Amount</th>
                <th style="text-align:center;vertical-align: middle;">Action</th>
            </tr>
        </thead>
        <tbody>
    <?
            $ChallanSql = "SELECT * from AdmFeesInvoiceMaster where AdmFeesInvModule='$Module' and AdmFeesInvSnNo='$sel_session' and AdmFeesInvExmId='$ExmId' and AdmFeesInvPayType='2' and AdmFeesInvChallanGenStat='1' and AdmFeesInvGenStat='1' and  AdmFeesInvStat='1' and EntryStat='E' $ColgCondi $InvoiceCondi $ChallanCondi";

                $ResChallanSql = fexecute($ChallanSql);
                while($RowChallanSql=farray_fetch($ResChallanSql))
                {
                    extract($RowChallanSql);
                    $ChallanDate = date('d-m-Y',strtotime($AdmFeesInvChallanDate));
    ?>
                    <tr>
                        <td align="center"><?echo ++$Count;?></td>
                        <td align="center"><?echo $AdmFeesInvNo;?></td>
                        <td align="center"><?echo $AdmFeesInvChallanNo;?></td>
                        <td align="center"><?echo $ChallanDate;?></td>
                        <td align="center"><i class="fa fa-inr"></i><?echo $AdmFeesInvAmnt;?></td>
                        <td align="center">
                            <?
                            $PayLinkLabel='';
                            if($AdmFeesInvPayStat=='1')
                            {  
                                $PayLinkLabel =  "View Challan Details";
                            }
                            else
                            {
                                $PayLinkLabel =  "Update Challan Details";
                            }
                            ?>
                            <a data-toggle="tooltip" title="<?echo $PayLinkLabel;?>" data-placement="left" href="AdmFeesUpdateGenerateChallan.php?A=<?php echo base64_encode($AdmFeesInvMId);?>&B=<?php echo base64_encode('Invoice');?>&C=<?php echo base64_encode($ChallanType)?>" >
                                <i class="fa fa-file-text-o" aria-hidden="true"></i> <?echo $PayLinkLabel;?>
                            </a>
                        </td>
                    </tr>
    <?
                }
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
<script>
$(document).ready(function(){
  $('[data-toggle="tooltip"]').tooltip();   
});
</script>
