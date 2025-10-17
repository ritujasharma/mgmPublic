<div id="abc">
    <table id="myTable" class="table table-hover">
        <thead>
            <tr>
                <th style="text-align:center;">Sr No.</th>
                <th style="text-align:center;">Specialization Code</th>
                <th style="text-align:left;">Specialization Name</th>
                <th style="text-align:center">Action</th>
            </tr>
        </thead>
        <tbody>
        <?
            $SqlSpecializationTbl="select SpecId, SpecCode, SpecName from SpecializationMaster where SpecCoId='$sel_course' and SpecBrId='$sel_branch' and EntryStat='1' order by SpecId"; 
            $ResSpecializationTbl=fexecute($SqlSpecializationTbl);
            $count=0;
            while($GetSpecializationTbl=farray_fetch($ResSpecializationTbl))
            {
                extract($GetSpecializationTbl);
                ++$count;
        ?>
                <tr>
                    <td style="text-align:center;"><? echo ++$SrNo;?></td>
                    <td style="text-align:center;"><? echo $SpecCode;?></td>
                    <td style="text-align:left;"><? echo $SpecName;?></td>
                    <td style="text-align:center">
                        <a href="#" onclick='return ajax_combo3("SpecializationMasterSave.php","#SpecializationMaster","#MsgDiv","",".body_overlay","EditSpec","<? echo $SpecId; ?>");'><i class="fa fa-pencil-square" aria-hidden="true" style="color:black;font-size:18px;"></i></a>
                        <? echo " <b>|</b> ";?>
                        <a href="#" onclick='return ajax_combo3("SpecializationMasterSave.php","#SpecializationMaster","#MsgDiv","",".body_overlay","DeleteSpec","<? echo $SpecId; ?>");'><i class="fa fa-trash-o" aria-hidden="true" style="color:red;font-size:18px;"></i></a>
                    </td>
                </tr>
        <?
            }?>
            </tbody>
    </table>
    
<? if($count==0){ ?>
    <div style="text-align:center;color:red" colspan="4">No Records Found...!</div>
<? } ?>
</div>
