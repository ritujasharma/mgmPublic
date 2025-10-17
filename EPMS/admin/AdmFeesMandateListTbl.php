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
.invoice-input input[type=text],.invoice-input input[type=text]:focus
{
    border:0px;text-align: center;
}
</style>
<script>
function FuncSelectAll()
{
    var checkboxes = document.getElementsByName('ArrMandateGenStat[]');
    var button = document.getElementById('SelectAll');

    if(button.value == 'Select All'){
        $("#btn_generate_mandate").prop("disabled", false);
        button.value = 'Deselect All';
        for (var i in checkboxes){
            checkboxes[i].checked = 'FALSE';
        }
    }
    else{
        button.value = 'Select All';
        $("#btn_generate_mandate").prop("disabled", true);
        for (var i in checkboxes){
            checkboxes[i].checked = '';
        }
    }
}
</script>
<div class="col-md-12">
    <table id="abc2" class="table table-hover" border="1" style="width:100%!important;">
    <thead>
        <tr>
            <th style="text-align:center;vertical-align: middle;width:5px;">SrNo</th>
            <th style="text-align:left;vertical-align: middle;">Invoice No</th>
            <th style="text-align:center;vertical-align: middle;" colspan="2">Invoice Amount</th>
            <th style="text-align:center;">
                <input type="button" style="width:100px;" id="SelectAll" value="Select All" class="btn btn-primary btn-xs" onclick="FuncSelectAll()" />
            </th>
        </tr>
    </thead>
    <tbody>
        <?php
            $Module=get_val("SELECT CdCode FROM `codes` WHERE `CdType`='FormType' and CdId='$FeeFormType' limit 1","CdCode");

            if ($sel_college!="") 
            {
                $ColgCondi = " and AdmFeesMandateCgId='$sel_college'";
            }
            if ($mode=='Add') 
            {
                $GetMandateSql = "SELECT * from AdmFeesMandate where AdmFeesMandateModule='$Module' and  AdmFeesMandateSnNo='$sel_session' and AdmFeesMandateExmId='$ExmId' and AdmFeesMandateGenStat='1' and AdmFeesMandateStat='1' and EntryStat='E' $ColgCondi";
                $ResGetMandate = fexecute($GetMandateSql);
                while($GetMandate = farray_fetch($ResGetMandate))
                {
                    //$ExplodeAdmFeesMandateInv = array_filter(explode('|', $GetMandate['AdmFeesMandateInv']));
                    $ExplodeAdmFeesMandateInvId = array_filter(explode('|', $GetMandate['AdmFeesMandateInvId']));
                    foreach($ExplodeAdmFeesMandateInvId as $SingleArray)
                    {
                        $AllArray[]=$SingleArray;
                    }
                }
                $ImplodeAdmFeesMandateInvId = "'".implode("','", $AllArray)."'";

                if ($ImplodeAdmFeesMandateInvId!='') 
                {
                    $MandateInvCondition = " and `AdmFeesInvMId` NOT IN($ImplodeAdmFeesMandateInvId)";
                }

                $InvoiceMasterSql = "SELECT * from AdmFeesInvoiceMaster where AdmFeesInvModule='$Module' and AdmFeesInvSnNo='$sel_session' and AdmFeesInvExmId='$ExmId' and AdmFeesInvCgId='$sel_college' and  AdmFeesInvGenStat='1' and AdmFeesInvChallanGenStat='0' and AdmFeesInvPayStat='0' and AdmFeesInvStat='1' and EntryStat='E' $MandateInvCondition";
                $ResInvoiceMaster = fexecute($InvoiceMasterSql);
            }
            else
            {
                $GetMandateSql = "SELECT * from AdmFeesMandate where AdmFeesMandateModule='$Module' and AdmFeesMandatId='$AdmFeesMandatId' and AdmFeesMandateSnNo='$sel_session' and AdmFeesMandateExmId='$ExmId' and AdmFeesMandateGenStat='1' and AdmFeesMandateStat='1' and EntryStat='E' $ColgCondi";
                $ResGetMandate = fexecute($GetMandateSql);
                $GetMandate = farray_fetch($ResGetMandate);
                $ExplodeAdmFeesMandateInvId = array_filter(explode('|', $GetMandate['AdmFeesMandateInvId']));
                $ImplodeAdmFeesMandateInvId = "'".implode("','", $ExplodeAdmFeesMandateInvId)."'";

                if ($ImplodeAdmFeesMandateInvId!='') 
                {
                    $MandateInvCondition = " and `AdmFeesInvMId` IN($ImplodeAdmFeesMandateInvId)";
                }

                $InvoiceMasterSql = "SELECT * from AdmFeesInvoiceMaster where AdmFeesInvModule='$Module' and AdmFeesInvSnNo='$sel_session' and AdmFeesInvExmId='$ExmId' and AdmFeesInvCgId='$sel_college' and  AdmFeesInvGenStat='1' and AdmFeesInvPayStat='0' and AdmFeesInvStat='1' and EntryStat='E' $MandateInvCondition";
                $ResInvoiceMaster = fexecute($InvoiceMasterSql);
            }
            
            while($GetInvoiceMaster=farray_fetch($ResInvoiceMaster))
            {
                extract($GetInvoiceMaster);
            ?>
                <tr>
                    <td><?echo ++$Count;?></td>
                    <td><?echo $AdmFeesInvNo;?></td>
                    <td align="right" style="border-right: 0px!important;width:100px;">
                        <i class="fa fa-inr" aria-hidden="true">
                    </td>
                    <td align="left" style="border-left: 0px!important;">
                        <?echo $AdmFeesInvAmnt;?>
                        <input type="hidden" name="InvoiceAmount_<? echo $AdmFeesInvMId; ?>" value="<?echo $AdmFeesInvAmnt;?>">
                    </td>
                    <td align="center">
                        <input type="checkbox" name="ArrMandateGenStat[]" id="ArrMandateGenStat" value="<? echo $AdmFeesInvMId; ?>" <? if($AdmFeesMandateGenStat==1){?> Checked <?}?>  <?echo $disabled;?>/>
                        <input type="hidden" name="ArrAdmFeesInvMId[]" id="ArrAdmFeesInvMId[]" value="<?echo $AdmFeesInvMId;?>">
                        <input type="hidden" name="ArrAdmFeesInvNo[]" id="ArrAdmFeesInvNo[]" value="<?echo $AdmFeesInvNo;?>">
                    </td>
                </tr>
        <?
                $TotalAllInvAmnt = $AdmFeesInvAmnt+$TotalAllInvAmnt;
            }
            if ($TotalAllInvAmnt!='') 
            {
                ?>
                    <tr>
                        <td colspan="2" align="right"><b>Total Amount :</b></td>
                        <td align="right" style="border-right: 0px!important;width:100px;">
                            <i class="fa fa-inr" aria-hidden="true">
                        </td>
                        <td align="left" style="border-left: 0px!important;">
                            <?echo $TotalAllInvAmnt;?></b>
                        </td>
                        <td align="center">
                            <input class="btn btn-primary btn-sm" type="button" name="btn_generate_mandate" id="btn_generate_mandate" value="Generate Mandate" onclick='return ajax_combo3("AdmFeesMandateListSave.php","#AdmFeesMandateListForm","#SaveMessage","",".body_overlay","GenerateAdmFeesMandate");'/>
                        </td>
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
    // Function for Enabled Generate/Update Invoice Button
    $(function(){
        var checkboxes = $("input[type='checkbox']"),
        submitButt = $("#btn_generate_mandate");

        checkboxes.click(function() {
        submitButt.attr("disabled", !checkboxes.is(":checked"));
        });
    });
</script>
<script>
$(document).ready(function(){
  $('[data-toggle="tooltip"]').tooltip();   
});
</script>
