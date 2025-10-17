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
	.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
	.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
<div class="fluid-container" style="padding-bottom:20px;"  id="SwapTbl">
    <div class="col-md-12">
    <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
        <div class="row">
            <div class="form-group col-md-5" style="margin-bottom:0px;"><strong>Seat No. 1 Details : <?php echo $SwapSeatNo1; ?></strong></div>
        </div>
    </div>
    <table id="myTable" width="100%" class="table mytable table-hover table-bordered">
    <thead>
        <tr style="font-weight:bold;">
            <th style="text-align:center;">No.</th>
            <th style="text-align:center;">PR No.</th>
            <th style="text-align:left;">Exam</th>
            <th style="text-align:left;">Subject | Part | Head | Paper | Section | Subsection</th>
            <th style="text-align:center;">Batch No.</th>
            <th style="text-align:center;">Serial No.</th>
            <th style="text-align:center;">Unique Barcode</th>
            <th style="text-align:center;">Examiner Barcode</th>
            <th style="text-align:center;">Action</th>
        </tr>
    </thead>
    <tbody>
    <?php
    $SqlExamFormsSeat1="select EfId, EfRgId, EfEmId, EfAprEsId from ExamForms where ExmId='$ExmId' and EfRollNo='$SwapSeatNo1' limit 1";
    $ResExamFormsSeat1=fexecute($SqlExamFormsSeat1);
    while($GetExamFormsSeat1=farray_fetch($ResExamFormsSeat1))
    {
        extract($GetExamFormsSeat1);
        $SqlAnsDetails1="select b.AnsId, b.EsId, b.ChildEsId from AnsExmPrintMaster as b where b.EfId='$EfId' and b.EfRollNo='$SwapSeatNo1' and b.ExmId='$ExmId' and b.EmId='$EfEmId' and CapCentId='0' and AnsBundleNo='0' and AnsBundleStat='1' and AnsStat='1' and EntryStat='1'";
        $ResAnsDetails1=fexecute($SqlAnsDetails1);
        while($GetAnsDetails1=farray_fetch($ResAnsDetails1))
        {
            extract($GetAnsDetails1);
            $ArrOfAnsId1[]=$AnsId;
            $ArrOfAnsEsId1[]=$EsId;
            $ArrOfAnsChildEsId1[]=$ChildEsId;
        }
        ?>
        <tr>
            <td width="05%" style="text-align:center;"><?php echo ++$SrNo1;?></td>
            <td width="10%" style="text-align:center;"><?php echo $EfRgId;?></td>
            <td width="10%" style="text-align:left;"><?php echo GetMasterName('Exams',$EfEmId); ?></td>
            <td width="30%" style="text-align:left;">
                <select name="AnsId1" id="AnsId1" onchange='ajax_combo3("SwapAnswerSheetSave.php","#SwapAnswerSheets","#SaveMsg","",".body_overlay","AnsSheet1");'>
                    <option value="">Select</option>
                    <?php foreach($ArrOfAnsId1 as $IndexOfAns1 => $AnsId){ ?>
                    <option value="<?php echo $AnsId; ?>"><?php echo GetMasterName('ExamSub',$ArrOfAnsEsId1[$IndexOfAns1])." - ".implode("|",GetHeaderName($ArrOfAnsChildEsId1[$IndexOfAns1],'','1'));; ?></option>
                    <?php } ?>
                </select>
            </td>
            <td width="10%" style="text-align:center;"><span id="BNo_<?php echo $EfId; ?>"></span></td>
            <td width="10%" style="text-align:center;"><span id="AnsSrNo_<?php echo $EfId; ?>"></td>
            <td width="10%" style="text-align:center;"><span id="AnsUniqBarcode_<?php echo $EfId; ?>"></td>
            <td width="10%" style="text-align:center;"><span id="AnsExmBarcode_<?php echo $EfId; ?>"></td>
            <td width="05%" style="text-align:center;"><input type='checkbox' name='SwapAns1' id='SwapAns1' value='<?php echo $EfId; ?>'></td>
        </tr>
        <?php
    }
    ?>
    </tbody>
    </table>
</div>

<div class="col-md-12">
    <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
        <div class="row">
            <div class="form-group col-md-5" style="margin-bottom:0px;"><strong>Seat No. 2 Details : <?php echo $SwapSeatNo2; ?></strong></div>
        </div>
    </div>
    <table id="myTable" width="100%" class="table mytable table-hover table-bordered">
    <thead>
        <tr style="font-weight:bold;">
            <th style="text-align:center;">No.</th>
            <th style="text-align:center;">PR No.</th>
            <th style="text-align:left;">Exam</th>
            <th style="text-align:left;">Subject | Part | Head | Paper | Section | Subsection</th>
            <th style="text-align:center;">Batch No.</th>
            <th style="text-align:center;">Serial No.</th>
            <th style="text-align:center;">Unique Barcode</th>
            <th style="text-align:center;">Examiner Barcode</th>
            <th style="text-align:center;">Action</th>
        </tr>
    </thead>
    <tbody>
    <?php
    $SqlExamFormsSeat2="select EfId, EfRgId, EfEmId, EfAprEsId from ExamForms where ExmId='$ExmId' and EfRollNo='$SwapSeatNo2' limit 1";
    $ResExamFormsSeat2=fexecute($SqlExamFormsSeat2);
    while($GetExamFormsSeat2=farray_fetch($ResExamFormsSeat2))
    {
        extract($GetExamFormsSeat2);
        $SqlAnsDetails2="select b.AnsId, b.EsId, b.ChildEsId from AnsExmPrintMaster as b where b.EfId='$EfId' and b.EfRollNo='$SwapSeatNo2' and b.ExmId='$ExmId' and b.EmId='$EfEmId' and CapCentId='0' and AnsBundleNo='0' and AnsBundleStat='1' and AnsStat='1' and EntryStat='1'";
        $ResAnsDetails2=fexecute($SqlAnsDetails2);
        while($GetAnsDetails2=farray_fetch($ResAnsDetails2))
        {
            extract($GetAnsDetails2);
            $ArrOfAnsId2[]=$AnsId;
            $ArrOfAnsEsId2[]=$EsId;
            $ArrOfAnsChildEsId2[]=$ChildEsId;
        }
        ?>
        <tr>
            <td width="05%" style="text-align:center;"><?php echo ++$SrNo2;?></td>
            <td width="10%" style="text-align:center;"><?php echo $EfRgId;?></td>
            <td width="10%" style="text-align:left;"><?php echo GetMasterName('Exams',$EfEmId); ?></td>
            <td width="30%" style="text-align:left;">
                <select name="AnsId2" id="AnsId2" onchange='ajax_combo3("SwapAnswerSheetSave.php","#SwapAnswerSheets","#SaveMsg","",".body_overlay","AnsSheet2");'>
                    <option value="">Select</option>
                    <?php foreach($ArrOfAnsId2 as $IndexOfAns2 => $AnsId){ ?>
                    <option value="<?php echo $AnsId; ?>"><?php echo GetMasterName('ExamSub',$ArrOfAnsEsId2[$IndexOfAns2])." - ".implode("|",GetHeaderName($ArrOfAnsChildEsId2[$IndexOfAns2],'','1'));; ?></option>
                    <?php } ?>
                </select>
            </td>
            <td width="10%" style="text-align:center;"><span id="BNo_<?php echo $EfId; ?>"></span></td>
            <td width="10%" style="text-align:center;"><span id="AnsSrNo_<?php echo $EfId; ?>"></td>
            <td width="10%" style="text-align:center;"><span id="AnsUniqBarcode_<?php echo $EfId; ?>"></td>
            <td width="10%" style="text-align:center;"><span id="AnsExmBarcode_<?php echo $EfId; ?>"></td>
            <td width="05%" style="text-align:center;"><input type='checkbox' name='SwapAns2' id='SwapAns2' value='<?php echo $EfId; ?>'></td>
        </tr>
        <?php
    }
    ?>
    </tbody>
    </table>
</div>
</div>