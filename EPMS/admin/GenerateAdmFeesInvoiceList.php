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
    <thead>
        <tr>
            <th style="text-align:center;vertical-align: middle;width:5px;">SrNo</th>
            <th style="text-align:left;vertical-align: middle;">Invoice No</th>
            <th style="text-align:center;vertical-align: middle;" colspan="2">Invoice Amount</th>
            <th style="text-align:center;vertical-align: middle;">Action</th>
        </tr>
    </thead>
    <tbody>
        <?php
            if($_SESSION['CgId']!='')
            {
                $sel_college=$_SESSION['CgId']; // For College Login...
            }

            $Module=get_val("SELECT CdCode FROM `codes` WHERE `CdType`='FormType' and CdId='$FeeFormType' limit 1","CdCode");

            $GetMandateInvoiceSql = "SELECT AdmFeesMandateInv,AdmFeesMandateInvId FROM `AdmFeesMandate` where  AdmFeesMandateCgId='$sel_college' and AdmFeesMandateGenStat='1' and  AdmFeesMandateStat='1' and EntryStat='E' and AdmFeesMandateModule='$Module'";
            $ResMandateInvoiceSql = fexecute($GetMandateInvoiceSql);
            while($GetMandateInvoice=farray_fetch($ResMandateInvoiceSql))
            {
                /*$ExplodeAdmFeesMandateInv = array_filter(explode('|', $GetMandateInvoice['AdmFeesMandateInv']));
                foreach($ExplodeAdmFeesMandateInv as $SingleArray)
                {
                    $ExcludeAdmFeesMandateInv[]=$SingleArray;//this invoices are present in Mandate Table
                }*/ 

                $ExplodeAdmFeesMandateInvId = array_filter(explode('|', $GetMandateInvoice['AdmFeesMandateInvId']));
                foreach($ExplodeAdmFeesMandateInvId as $SingleArray)
                {
                    $ExcludeAdmFeesMandateInvId[]=$SingleArray;//this invoices are present in Mandate Table
                } 
            }

            $InvoiceMasterSql = "SELECT * from AdmFeesInvoiceMaster where AdmFeesInvSnNo='$sel_session' and AdmFeesInvExmId='$ExmId' and AdmFeesInvEmId='$EmId' and AdmFeesInvCgId='$sel_college' and AdmFeesInvGenStat='1' and AdmFeesInvStat='1' and EntryStat='E' and AdmFeesInvModule='$Module'";
            $ResInvoiceMaster = fexecute($InvoiceMasterSql);
            while($GetInvoiceMaster=farray_fetch($ResInvoiceMaster))
            {
                extract($GetInvoiceMaster);
                if (in_array($AdmFeesInvMId, $ExcludeAdmFeesMandateInvId))//To Check Invoice Number is present in Mandate Table
                {
                    $ShowPayOnlineLink = "0";//
                }
                else
                {
                    $ShowPayOnlineLink = "1";//show link
                }
            ?>
                <tr>
                    <td><?echo ++$Count;?></td>
                    <td><?echo $AdmFeesInvNo;?></td>
                    <td align="right" style="border-right: 0px!important;width:100px;">
                        <i class="fa fa-inr" aria-hidden="true"></i>
                    </td>
                    <td align="left" style="border-left: 0px!important;"><?echo $AdmFeesInvAmnt;?></td>
            <?
                if ($AdmFeesInvPayStat=='1' OR $ShowPayOnlineLink=='0') 
                {
            ?>
                    <td align="center">
                        <?
                        if($AdmFeesInvReconcileStat=='1')
                        {
                            echo "<span style='color:green;font-weight:bold;'><i class='fa fa-check'></i> Reconciled</span>";
                        }
                        ?>
                        <?
                            $PayLinkLabel='';
                            if($AdmFeesInvPayStat=='1')
                            {  
                                $PayLinkLabel =  " Download Paid Invoice";
                            }
                            else
                            {
                                $PayLinkLabel =  " Download Invoice";
                            }
                        ?>
                        <a data-toggle="tooltip" title="Download" data-placement="left" href="AdmFeesGeneratePdf.php?A=<?php echo base64_encode($AdmFeesInvMId);?>&B=<?php echo base64_encode('Invoice')?>&C=<?php echo base64_encode($Module)?>">
                            <i class="fa fa-file-pdf-o" aria-hidden="true" style="color:red;"></i><?php echo $PayLinkLabel;?>
                        </a>
                    </td>
            <?
                }
                elseif($AdmFeesInvChallanGenStat=='1')
                {
            ?>
                    <td align="center">
                        <?
                            $PayLinkLabel='';
                            if($AdmFeesInvPayStat=='1')
                            {  
                                $PayLinkLabel =  " View Challan Details";
                            }
                            else
                            {
                                $PayLinkLabel =  " Update Challan Details";
                            }
                        ?>
                        <a data-toggle="tooltip" title="<?php echo $PayLinkLabel;?>" data-placement="left" href="AdmFeesPayOffline.php?A=<?php echo base64_encode($AdmFeesInvMId);?>&B=<?php echo base64_encode('Invoice')?>" > <i class="fa fa-file-o" aria-hidden="true" style="color:#000;"></i><?php echo $PayLinkLabel;?></a>
                    </td>
            <?
                }
                else
                {
            ?>
                    <td align="center">
                        <a href="#" data-toggle="tooltip" title="Edit" data-placement="left" onclick="return EditGenInvoice(<?echo $AdmFeesInvMId;?>);">
                            <i class="fa fa-pencil" aria-hidden="true" style="color:#000;"></i> Edit
                        </a>|
                        <a data-toggle="tooltip" title="Download" data-placement="left" href="AdmFeesGeneratePdf.php?A=<?php echo base64_encode($AdmFeesInvMId);?>&B=<?php echo base64_encode('Invoice')?>&C=<?php echo base64_encode($Module)?>" >
                            <i class="fa fa-file-pdf-o" aria-hidden="true" style="color:red;"></i> Download Invoice
                        </a>
                        <!-- |<a data-toggle="tooltip" title="Pay Online" data-placement="left" href="AdmFeesPayOnline.php?A=<?php ///echo base64_encode($AdmFeesInvMId);?>&B=<?php ///echo base64_encode('Invoice')?>" target="_blank">
                            <i class="fa fa-inr" aria-hidden="true" style="color:#000;"></i> Pay Online Payment
                        </a>|
                        <a data-toggle="tooltip" title="Pay Offline" data-placement="left" href="AdmFeesPayOffline.php?A=<?php ///echo base64_encode($AdmFeesInvMId);?>&B=<?php ///echo base64_encode('Invoice')?>" >Pay Offline Payment</a> -->
                    </td>
            <?
                }
            ?>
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
<script>
$(document).ready(function(){
  $('[data-toggle="tooltip"]').tooltip();   
});
</script>