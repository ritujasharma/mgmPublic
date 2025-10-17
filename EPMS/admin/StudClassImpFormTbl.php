<legend>List Of Subjects</legend>
    <div class="table_responsive">
    <table id="myTable" class="table table-hover">
    <thead>
        <tr>
            <th style="text-align:center">Sr. No.</th>
            <th style="text-align:left">Subject Name</th>
            <th style="text-align:center">Marks Obtained</th>
            <th style="text-align:center">Total Marks</th>
            <? if($ClassImp=='2'){ ?>
            <th style="text-align:center">Action</th>
            <? } ?>
        </tr>
    </thead>
    <tbody>
        <?
        $ClassImpStat=get_val("select EsId from CtStuClassImpRequest where ExmId='$ExmId' and EmId='$EmId' and RgNo='$RgNo' and EntryStat='1' order by ClassImpId desc limit 1","EsId");    
        $ArrOfClassImpSub=array_filter(explode("|",$ClassImpStat));
        foreach($EfAprEsIdArray as $SingleAprEsId)
        {
            $GetEsName=get_val("select EsName from ExamSub where EsId='$SingleAprEsId' and EsType='S' and EsEmId='$EfEmId' limit 1","EsName");
            $SqlMarksMaster="select ObtMarks, PassMarks, MaxMarks from CtStuMarksMaster where ExmSrNo<='$ExmSrNo' and EsId='$SingleAprEsId' and ChildEsId='|$SingleAprEsId|' and RgNo='$RgNo' and EntryFlag='E' order by MarksId desc limit 1";
            $ResMarksMaster=fexecute($SqlMarksMaster);
            $GetMarksMaster=farray_fetch($ResMarksMaster);
            extract($GetMarksMaster);
            ?>
            <tr>
                <td style="text-align:center;"><? echo ++$count;?></td>
                <td style="text-align:left;"><? echo $GetEsName;?></td>
                <td style="text-align:center;"><? echo $ObtMarks;?></td>
                <td style="text-align:center;"><? echo $MaxMarks;?></td>
                <? if($ClassImp=='2'){
                $Checked='';
                if(in_array($SingleAprEsId,$ArrOfClassImpSub)){ $Checked='checked'; }
                ?>
                <td style="text-align:center;"><input type='checkbox' name='ClassImprove[]' id='ClassImprove[]' value="<? echo $SingleAprEsId; ?>" <? echo $Checked; ?>></td>
                <? } 
                else{
                ?>
                <input type='hidden' name='ClassImprove[]' id='ClassImprove[]' value="<? echo $SingleAprEsId; ?>">
                <?
                }?>
            </tr>
            <?
        }
        ?>
        </tbody>
    </table>
    </div>
    <div class="row">
        <div class="form-group col-md-2" id="SaveBtn">
            <div style="margin-top:25px;">  
                <input class="btn btn-primary btn-sm" type="button" name="btn_save" id="btn_save" value="Apply For Class Improvement" onclick='ajax_combo3("StudClassImpFormSave.php","#RevalForm","#RevalShowMsg","",".body_overlay","SaveRevalForm")' style="width:100%;"/>
            </div>
        </div>
        <div class="form-group col-md-1">
            <div style="margin-top:25px;">
                <button style="width:100%;" class="btn btn-danger btn-sm" type="button" name="BtnBack" onclick="window.location.assign('StuRevalReqst.php');">Back</button>
            </div>
        </div>
    </div>
</div>
<?
if($ClassImpStat!='')
{
?><script>
$("#btn_save").val("Request Sent Already");
$("#btn_save").prop("disabled",true);
$('#btn_save').attr('onclick','');
</script><?
}
?>