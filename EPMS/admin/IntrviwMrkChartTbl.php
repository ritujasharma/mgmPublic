<style type="text/css">
	.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
	.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
<script>
</script>

<?
    $Sql1="select * from CtIntrviwMarkMaster where EvalTypId='1' and SectionStat='1' order by SectionOrder";
    $Res1=fexecute($Sql1);
    while($data1=farray_fetch($Res1))
    {
        extract($data1);
        $ArrMarkId1[]=$MarkId;
        $ArrSectionName1[]=$SectionName;
        $ArrSectionMarks1[]=$SectionMarks;
    }

    $Sql2="select * from CtIntrviwMarkMaster where EvalTypId='2' and SectionStat='1' order by SectionOrder";
    $Res2=fexecute($Sql2);
    while($data2=farray_fetch($Res2))
    {
        extract($data2);
        $ArrMarkId2[]=$MarkId;
        $ArrSectionName2[]=$SectionName;
        $ArrSectionMarks2[]=$SectionMarks;
    }

    $ArrMarkId=array_merge($ArrMarkId1,$ArrMarkId2);
    $ArrSectionMarks=array_merge($ArrSectionMarks1,$ArrSectionMarks2);
    foreach($ArrMarkId as $key => $MarkId)
    {
        ?><input type="hidden" name="ArrMarkId[]" id="ArrMarkId[]" value="<?echo $MarkId;?>" /><?
        ?><input type="hidden" name="ArrSectionMarks[]" id="ArrSectionMarks[]" value="<?echo $ArrSectionMarks[$key];?>" /><?
    }
?>

<table id="myTable" class="table table-hover">
    <thead>
        <tr>
            <th></th>
            <th></th>
            <? $OECount=get_val("select count(MarkId) as Cnt from CtIntrviwMarkMaster where EvalTypId='1' and SectionStat='1'","Cnt"); ?>
            <th style="text-align:center;" colspan="<?echo $OECount;?>">Objective Evaluation</th>
            <? $SECount=get_val("select count(MarkId) as Cnt from CtIntrviwMarkMaster where EvalTypId='2' and SectionStat='1'","Cnt"); ?>
            <th style="text-align:center;" colspan="<?echo $SECount;?>">Subjective Evaluation</th>
            <th></th>
        </tr>
        <tr>
            <th></th>
            <th></th>
        <?
            for($i=1; $i<=$OECount; $i++)
            {
        ?>
                <th style="text-align:center;"><?echo $i;?></th>
        <?
            }
        ?>

        <?
            for($i=1; $i<=$SECount; $i++)
            {
        ?>
                <th style="text-align:center;"><?echo $i;?></th>
        <?
            }
        ?>
            <th></th>
        </tr>
        <tr>
            <th style="text-align:center; vertical-align:middle;">Sr. No.</th>
            <th style="vertical-align:middle;">Name Of Candidate</th>
        <?
            foreach($ArrMarkId1 as $key => $value)
            {
        ?>
                <th style="vertical-align:middle;"><?echo $ArrSectionName1[$key];?></th>
        <?        
            }
        ?>

        <?
            foreach($ArrMarkId2 as $key => $value)
            {
        ?>
                <th style="vertical-align:middle;"><?echo $ArrSectionName2[$key];?></th>
        <?        
            }
        ?>
            <th style="vertical-align:middle; text-align:center;">Total</th>
        </tr>
        <tr>
            <th></th>
            <th style="text-align:center; vertical-align:middle; color:red;">Maximum Marks</th>
        <?
            foreach($ArrMarkId1 as $key => $value)
            {
        ?>
                <th style="text-align:center; vertical-align:middle; color:red;"><?echo $ArrSectionMarks1[$key];?></th>
        <?        
            }
        ?>

        <?
            foreach($ArrMarkId2 as $key => $value)
            {
        ?>
                <th style="text-align:center; vertical-align:middle; color:red;"><?echo $ArrSectionMarks2[$key];?></th>
        <?        
            }
            $MaxMrkSum=get_val("select sum(SectionMarks) as Sum from CtIntrviwMarkMaster where SectionStat='1'","Sum");
        ?>    
            <th style="text-align:center; vertical-align:middle; color:red;"><?echo $MaxMrkSum;?></th>
        </tr>
    </thead>
    <tbody>
    <?
        //$RecId=get_val("select RecId from CtRecruitMaster where SnNo='$sel_session' and CgId='$CgId' and DeptId='$DeptId' and DesigId='$DesigId' and DeptLvlId='$DeptLvlId' and DeptId='$DeptId' and EsId='$EsId' and IntrvDt='$IntrvDt' limit 1","RecId");
        $SqlCand="select * from " . TABLE_INTRVW_CAND . " where RecId='$RecId' and AttendStat='Y'"; 
        $ResCand=fexecute($SqlCand);
        $count=0;
        while($DataCand=farray_fetch($ResCand))
        {
            extract($DataCand);
            ?><input type="hidden" name="ArrCandidate[]" id="ArrCandidate[]" value="<?echo $CandId;?>" /><?
    ?>
        <tr> 
            <td><? echo ++$count;?></td>
            <td><? echo $FirstName." ".$MidName." ".$LastName." ".$MothName;?></td>
        <?
            foreach($ArrMarkId1 as $key => $value)
            {
                $MrkObt=get_val("select MarkObt from CtIntrviwCandMark where AdvtId='$AdvtId' and RecId='$RecId' and CandId='$CandId' and MarkId='$value' limit 1","MarkObt");
        ?>
                <td style="vertical-align:middle;" align="center">
                    <input onkeyup='return ajax_combo3("IntrviwMrkChartSave.php","#MarkingChart","#TotalMarks","",".body_overlay","Calculate","<?echo $CandId;?>")' style="height:20px; width:60px;" type="number" name="M_<?echo $CandId.$value;?>" id="M_<?echo $CandId.$value;?>" value="<?echo $MrkObt;?>" class="form-control input-sm" />
                </td>
        <?        
            }
        ?>

        <?
            foreach($ArrMarkId2 as $key => $value)
            {
                $MrkObt=get_val("select MarkObt from CtIntrviwCandMark where AdvtId='$AdvtId' and RecId='$RecId' and CandId='$CandId' and MarkId='$value' limit 1","MarkObt");
        ?>
                <td style="vertical-align:middle;" align="center">
                    <input onkeyup='return ajax_combo3("IntrviwMrkChartSave.php","#MarkingChart","#TotalMarks","",".body_overlay","Calculate","<?echo $CandId;?>")' style="height:20px; width:60px;" type="number" name="M_<?echo $CandId.$value;?>" id="M_<?echo $CandId.$value;?>" value="<?echo $MrkObt;?>" class="form-control input-sm" />
                </td>
        <?        
            }

            $TotalMarks=get_val("select TotalMarks from CtIntrviwCand where AdvtId='$AdvtId' and RecId='$RecId' and CandId='$CandId' limit 1","TotalMarks");
            if($TotalMarks==""){$TotalMarks=0;}
        ?>
            <td style="vertical-align:middle;" align="center">
                <input style="height:20px; width:60px;" type="text" name="T_<?echo $CandId;?>" id="T_<?echo $CandId;?>" class="form-control input-sm" value="<?echo $TotalMarks;?>" readonly />
            </td>
        </tr>
    <?
        }

        if($count==0)
        {
    ?>
            <tr>
                <?$Count=3+$OECount+$SECount;?>
                <td style="text-align:center;color:red;" colspan="<?echo $Count;?>">No Records Found...!</td>
            </tr>
    <?        
        }
    ?>
    </tbody>
</table>

<? if($count!=0) { ?>
    <div class="col-md-1 col-md-offset-5">
        <input class="btn btn-primary btn-sm" type="button" name="btn_save" id="btn_save" value="Save" style="width:100%;" onclick='ajax_combo3("IntrviwMrkChartSave.php","#MarkingChart","#TotalMarks","",".body_overlay","SaveMarks")' />
    </div>
    <div class="col-md-1">
        <button style="width:100%;" class="btn btn-danger btn-sm" type="button" name="BtnBack" onclick="window.location.assign('ApprovAdvt.php?AdvtId=<?echo $AdvtId;?>&sel_session=<?echo $SnNo;?>');">Back</button>
    </div>
<? } ?>
