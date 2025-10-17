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
    <table id="abc" class="table table-hover" border="1" style="width:100%!important;">
    <thead>
        <tr>
            <th style="text-align:center;vertical-align: middle;width:5px;">SrNo</th>
            <th style="text-align:left;vertical-align: middle;">Mandate No</th>
            <th style="text-align:center;vertical-align: middle;" colspan="2">Mandate Amount</th>
            <th style="text-align:center;vertical-align: middle;">Action</th>
        </tr>
    </thead>
    <tbody>
        <?php
            $Module=get_val("SELECT CdCode FROM `codes` WHERE `CdType`='FormType' and CdId='$FeeFormType' limit 1","CdCode");
            if ($sel_college!="") 
            {
                $ColgCondi = " and AdmFeesMandateCgId='$sel_college'";
            }
            if ($MandateNumberSearch!='') 
            {
                $MandateCondi = " and AdmFeesMandateNo='$MandateNumberSearch'";
            }
            $MandateSql = "SELECT * from AdmFeesMandate where AdmFeesMandateModule='$Module' and AdmFeesMandateSnNo='$sel_session' and AdmFeesMandateExmId='$ExmId' and AdmFeesMandateGenStat='1' and AdmFeesMandateStat='1' and EntryStat='E' $MandateCondi $ColgCondi";
            $ResMandate = fexecute($MandateSql);
            while($GetMandate=farray_fetch($ResMandate))
            {
                extract($GetMandate);
            ?>
                <tr>
                    <td><?echo ++$Count;?></td>
                    <td><?echo $AdmFeesMandateNo;?></td>
                    <td align="right" style="border-right: 0px!important;width:100px;">
                        <i class="fa fa-inr" aria-hidden="true">
                    </td>
                    <td align="left" style="border-left: 0px!important;"><?echo $AdmFeesMandateAmnt;?></td>
            <?
                if ($AdmFeesMandatePayStat=='1') 
                {
            ?>
                    <td align="center">
                        <?
                            if($AdmFeesMandateReconcileStat=='1')
                            {
                                echo "<span style='color:green;font-weight:bold;'><i class='fa fa-check'></i> Reconciled</span>";
                            }
                            $PayLinkLabel =  " Download Paid Mandate";
                        ?>
                        <a data-toggle="tooltip" title="Download" data-placement="left" href="AdmFeesGeneratePdf.php?A=<?php echo base64_encode($AdmFeesMandatId);?>&B=<?php echo base64_encode('Mandate')?>&C=<?php echo base64_encode($Module)?>">
                            <i class="fa fa-file-pdf-o" aria-hidden="true" style="color:red;"></i><?php echo $PayLinkLabel;?>
                        </a>
                    </td>
            <?
                }
                elseif($AdmFeesMandateChallanGenStat=='1')
                {
            ?>
                    <td align="center">
                        <?
                        if($AdmFeesMandateReconcileStat=='1')
                        {
                            echo "<span style='color:green;font-weight:bold;'><i class='fa fa-check'></i> Reconciled</span>";
                        }
                        ?>
                        <?
                            $PayLinkLabel='';
                            if($AdmFeesMandatePayStat=='1')
                            {  
                                $PayLinkLabel =  " View Challan Details";
                            }
                            else
                            {
                                $PayLinkLabel =  " Update Challan Details";
                            }
                        ?>
                        <a data-toggle="tooltip" title="<?php echo $PayLinkLabel;?>" data-placement="left" href="AdmFeesPayOffline.php?A=<?php echo base64_encode($AdmFeesMandatId);?>&B=<?php echo base64_encode('Mandate')?>"><i class="fa fa-file-o" aria-hidden="true" style="color:#000;"></i> <?php echo $PayLinkLabel;?></a>
                    </td>
            <?
                }
                else
                {
            ?>
                    <td align="center">
                        <a href="#" data-toggle="tooltip" title="Edit" data-placement="left" onclick="return EditGenMandate(<?echo $AdmFeesMandatId;?>);"><i class="fa fa-pencil" aria-hidden="true" style="color:#000;"></i> Edit</a>|
                         <a data-toggle="tooltip" title="Download" data-placement="left" href="AdmFeesGeneratePdf.php?A=<?php echo base64_encode($AdmFeesMandatId);?>&B=<?php echo base64_encode('Mandate')?>&C=<?php echo base64_encode($Module)?>">
                            <i class="fa fa-file-pdf-o" aria-hidden="true" style="color:red;"></i>Download Mandate
                        </a>|
                        <a data-toggle="tooltip" title="Pay Online" data-placement="left" href="AdmFeesPayOnline.php?A=<?php echo base64_encode($AdmFeesMandatId);?>&B=<?php echo base64_encode('Mandate')?>" target="_blank"><i class="fa fa-inr" aria-hidden="true" style="color:#000;"></i> Pay Online Payment</a>|
                        <a data-toggle="tooltip" title="Pay Offline" data-placement="left" href="AdmFeesPayOffline.php?A=<?php echo base64_encode($AdmFeesMandatId);?>&B=<?php echo base64_encode('Mandate')?>">Pay Offline Payment</a>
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
                <td style="text-align:center;color:red" colspan="5">No Records Found...!</td>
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