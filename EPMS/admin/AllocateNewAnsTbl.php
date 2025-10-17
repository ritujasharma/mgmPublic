<table id="myTable" width="100%" class="table mytable table-hover table-bordered">
<thead>
    <tr style="font-weight:bold;">
        <th style="text-align:center;">No.</th>
        <th style="text-align:center;">PR No.</th>
        <th style="text-align:center;">Batch No.</th>
        <th style="text-align:center;">Serial No.</th>
        <th style="text-align:center;">Unique Barcode</th>
        <th style="text-align:center;">Examiner Barcode</th>
    </tr>
</thead>
<tbody>
    <tr>
        <td width="05%" style="text-align:center;"><?php echo ++$SrNo1;?></td>
        <td width="10%" style="text-align:center;"><?php echo $CheckSeatNo;?></td>
        <td width="10%" style="text-align:center;"><input type='text' readonly name='AnsBNo' id='AnsBNo' value='<?php echo $AnsBNo; ?>'></td>
        <td width="10%" style="text-align:center;"><input type='text' readonly name='AnsSrNo' id='AnsSrNo' value='<?php echo $AnsSrNo; ?>'></td>
        <td width="10%" style="text-align:center;"><input type='text' readonly name='AnsUniqBarcode' id='AnsUniqBarcode' value='<?php echo $AnsUniqBarcode; ?>'></td>
        <td width="10%" style="text-align:center;"><input type='text' readonly name='AnsExmBarcode1' id='AnsExmBarcode1' value='<?php echo $AnsExmBarcode; ?>'></td>
    </tr>
</tbody>
</table>
<input type='hidden' readonly name='HidAnsBNo' id='HidAnsBNo' value='<?php echo $AnsBNo; ?>'>
<input type='hidden' readonly name='HidAnsSrNo' id='HidAnsSrNo' value='<?php echo $AnsSrNo; ?>'>
<input type='hidden' readonly name='HidAnsUniqBarcode' id='HidAnsUniqBarcode' value='<?php echo $AnsUniqBarcode; ?>'>
<input type='hidden' readonly name='HidAnsExmBarcode' id='HidAnsExmBarcode' value='<?php echo $AnsExmBarcode; ?>'>