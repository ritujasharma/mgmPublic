<?php
$SqlSubjectMast="select EsId, EsName from ExamSub where EsEmId=$EmId and EsType='S' and EntryStat=1";
$ResSubjectMast=fexecute($SqlSubjectMast);
while($GetSubjectMast=farray_fetch($ResSubjectMast)){
    extract($GetSubjectMast);
    $ArrOfSubjectMaster[$EsId]=$EsName;
}
?>
<div id="abc">
    <div class="col-md-10 col-md-offset-1 table-responsive" style="border:0px;">
        <table id="myTable" class="table table-hover">
            <thead>
                <tr>
                    <th style="text-align:center">Sr. No.</th>
                    <th>Subject Name</th>
                    <th style="text-align:center">THF Marks</th>
                </tr>
            </thead>
            <tbody>
            <?php 
            $Counts=0;
            foreach($ArrOfSubjectMaster as $SingleEsId => $SingleEsName){ ?>
                <tr>
                    <td style="text-align:center"><?php echo ++$Counts; ?></td>
                    <td><?php echo $SingleEsName; ?></td>
                    <td style="text-align:center"><input type="number" name="ArrOfThf[]" id=name="ArrOfThf[]"></td>
                    <input type="hidden" name="ArrOfThfEsId[]" id="<?php echo $SingleEsId; ?>" value="<?php echo $SingleEsId; ?>">
                    <input type="hidden" name="ArrOfThfEsIdName[<?php echo $SingleEsId; ?>]" value="<?php echo $SingleEsName; ?>">
                </tr>
            <?php } ?>
            </tbody>
        </table>
    </div>
    <div class="col-md-12 col-md-offset-0 table-responsive" style="border:0px;margin-top:20px;margin-bottom:20px;">
        <table id="myTable" class="table table-hover">
            <thead>
                <tr>
                    <th style="text-align:center">Sr. No.</th>
                    <th>Thf Structure</th>
                    <th style="text-align:center">Total Records</th>
                    <th style="text-align:center">Processed Records</th>
                    <th style="text-align:center">Passed Records</th>
                    <th style="text-align:left">Status</th>
                    <th style="text-align:center">Start Time</th>
                    <th style="text-align:center">End Time</th>
                    <th style="text-align:center">Release Process</th>
                </tr>
            </thead>
            <tbody>
            <?php
            $Countss=0;
            $ArrOfStatus=array("0"=>"Completed","1"=>"Thf Configured, THF Not Applied", "2"=>"THF Applied, Result Processing Not Started Yet", "3"=>"After Applying THF, Result Processing In Progress");
            $SqlThfConfig="select ThfId, ThfStructure, TotRecords, ProRecords, PasRecords, ThfBatchStat, StartTime, EndTime from ThfConfig where ThfExmId=$ExmId and ThfEmId=$EmId and EntryStat='E'";
            $ResThfConfig=fexecute($SqlThfConfig);
            while($GetThfConfig=farray_fetch($ResThfConfig)){
            extract($GetThfConfig);
            $Display="";
            $ArrOfThfStructure=json_decode($ThfStructure);
            foreach($ArrOfThfStructure as $SingleThfStructure){
                $ThfEsId=$SingleThfStructure->EsId;
                $ThfMarks=$SingleThfStructure->ThfMarks;
                $Display=$Display." ".$ArrOfSubjectMaster[$ThfEsId]." => ".$ThfMarks." Marks, ";
            }
            $Display=$Display;
            $BtnDisplay="display:none;";
            if($ThfBatchStat==3){
                $BtnDisplay="display:block;";
            }
            ?>
                <tr>
                    <td style="text-align:center"><?php echo ++$Countss; ?></td>
                    <td><?php echo $Display; ?></td>
                    <td style="text-align:center"><?php echo $TotRecords; ?></td>
                    <td style="text-align:center"><?php echo $ProRecords; ?></td>
                    <td style="text-align:center"><?php echo $PasRecords; ?></td>
                    <td><?php echo $ArrOfStatus[$ThfBatchStat]; ?></td>
                    <td style="text-align:center"><?php echo $StartTime; ?></td>
                    <td style="text-align:center"><?php echo $EndTime; ?></td>
                    <td style="text-align:center;align:center;">
                        <input class="btn btn-success btn-xs" type="button" name="ReleaseThf" id="ReleaseThf" value="Release" onclick='ajax_combo3("ThfConfigurationSave.php","#ThfConfiguration","#SaveMsg","",".body_overlay","ReleaseProcess","<?php echo $ThfId; ?>")' style="<?php echo $BtnDisplay; ?>"/>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>