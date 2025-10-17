<?
require("../shared/shared_files.php");
if($Mode=="Edit")
{
    $uniq_id=$StuUniqId;
}
unset($ArrMkModeValId); unset($ArrMkModeValDesc); unset($ArrMkModeValSpFlag); unset($ArrCdSpFlag);
$SqlCodes="select CdId, CdDesc, CdSpFlag from codes where CdType='MkModeVal' order by CdSeq";
$ResCodes=fexecute($SqlCodes);
while($RowCodes=farray_fetch($ResCodes))
{
    $ArrMkModeValId[]=$RowCodes['CdId'];
    $ArrMkModeValDesc[]=$RowCodes['CdDesc'];
    $ArrCdSpFlag=array_filter(explode("|",$RowCodes['CdSpFlag']));
    $ArrMkModeValSpFlag[]=$ArrCdSpFlag[1];
?>
    <input type="hidden" name="ArrMkModeValId[]" value="<? echo $RowCodes['CdId']; ?>" />
    <input type="hidden" name="ArrMkModeValDesc[]" value="<? echo $RowCodes['CdDesc']; ?>" />
    <input type="hidden" name="ArrMkModeValSpFlag[]" value="<? echo $ArrCdSpFlag[1]; ?>" />
<?
}
unset($ArrSubId); unset($ArrSubName); unset($ArrSubTotal); unset($ArrSubMarkMode); unset($ArrSubChild); unset($ArrValidMarkEntryEnd);
$Sql="select * from MarkCaptSubMaster where MCaptSchmId='$MCaptSchmId' and QualId='$QualId' and ExmId='$ExmId' and SubStat='1' and EntryStat='E'";
$Result=fexecute($Sql);
$Count=0;
while($Row=farray_fetch($Result))
{
    extract($Row);
    $ArrSubId[]=$SubId;
    $ArrSubName[]=$SubName;
    $ArrSubTotal[]=$SubTotal;
    $ArrSubMarkMode[]=$SubMarkMode;
    $ArrSubChild[]=$SubChild;
?>
    <input type="hidden" name="ArrSubId[]" value="<? echo $SubId; ?>" />
    <input type="hidden" name="ArrSubName[]" value="<? echo $SubName; ?>" />
    <input type="hidden" name="ArrSubTotal[]" value="<? echo $SubTotal; ?>" />
    <input type="hidden" name="ArrSubMarkMode[]" value="<? echo $SubMarkMode; ?>" />
    <input type="hidden" name="ArrSubChild[]" value="<? echo $SubChild; ?>" />
<?
}

foreach($ArrSubMarkMode as $Index1 => $SingleMMode)
{
    unset($ArrSubChild1);
    $ArrSubChild1=array_filter(explode("|",$ArrSubChild[$Index1]));
    $ArrValidMarkEntryEnd[]="1_4";
    foreach($ArrSubChild1 as $SingleSubChild)
    {
        if(!in_array($SingleMMode."_".$SingleSubChild, $ArrValidMarkEntryEnd))
        {
            $ArrValidMarkEntryEnd[]=$SingleMMode."_".$SingleSubChild;
        ?>
            <input type="hidden" name="ArrValidMarkEntryEnd[]" value="<? echo $SingleMMode."_".$SingleSubChild; ?>" />
        <?
        }
    }
    ?>
        <!-- <input type="hidden" name="ArrValidMarkEntryEnd[]" value="<? // echo "1_4"; ?>" /> -->
    <?
}
?>
<div class="table-responsive">
    <table id="myTable" class="table table-hover">
        <thead>
            <tr>
                <th rowspan="2" style="text-align:center; vertical-align:middle;">No.</th>
                <th rowspan="2" style="text-align:left; vertical-align:middle;">Subject Name</th>
            <?
                foreach($ArrMkModeValId as $Index => $SingleId)
                {
                    $SingleDesc=$ArrMkModeValDesc[$Index];
                    $SingleSpFlag=$ArrMkModeValSpFlag[$Index];
                    if(in_array($SingleSpFlag."_".$SingleId, $ArrValidMarkEntryEnd))
                    {
            ?>
                        <th colspan="2" id="Th_<? echo $SingleSpFlag."_".$SingleId; ?>" style="text-align:center; vertical-align:middle;"><? echo $SingleDesc; ?></th>
            <?
                    }
                }
            ?>
            </tr>
            
            <tr>
            <?
                foreach($ArrMkModeValId as $Index => $SingleId)
                {
                    $SingleDesc=$ArrMkModeValDesc[$Index];
                    $SingleSpFlag=$ArrMkModeValSpFlag[$Index];
                    if(in_array($SingleSpFlag."_".$SingleId, $ArrValidMarkEntryEnd))
                    {
            ?>
                        <th style="text-align:center; vertical-align:middle;">Obtained Marks</th>
                        <th style="text-align:center; vertical-align:middle;">Total Marks</th>
            <?
                    }
                }
            ?>
            </tr>
        </thead>
        <tbody>
            <?
            $Count=0;
            foreach($ArrSubId as $InxSubId => $ValSubId)
            {
                $ValSubName=$ArrSubName[$InxSubId];
                $ValSubTotal=$ArrSubTotal[$InxSubId];
            ?>
                <tr>
                    <td style="text-align:center; vertical-align:middle;"><? echo ++$Count; ?></td>
                    <td style="text-align:left; vertical-align:middle;"><? echo $ValSubName; ?></td>
            <?
                foreach($ArrMkModeValId as $Index => $SingleId)
                {
                    $SingleDesc=$ArrMkModeValDesc[$Index];
                    $SingleSpFlag=$ArrMkModeValSpFlag[$Index];
                    if(in_array($SingleSpFlag."_".$SingleId, $ArrValidMarkEntryEnd))
                    {
                        $OldObtMarks=get_val("select MarkObt from MarkCaptStuSub where StuUniqId='$uniq_id' and MCaptSchmId='$MCaptSchmId' and QualId='$QualId' and ExmId='$ExmId' and SubId='$ValSubId' and HeadId='$SingleId' and StuMarkCapStat='1' and EntryStat='E' limit 1","MarkObt");
                        $OldTotMarks=get_val("select MarkTot from MarkCaptStuSub where StuUniqId='$uniq_id' and MCaptSchmId='$MCaptSchmId' and QualId='$QualId' and ExmId='$ExmId' and SubId='$ValSubId' and HeadId='$SingleId' and StuMarkCapStat='1' and EntryStat='E' limit 1","MarkTot");
                        
                        $Disabled="";
                        if($SingleSpFlag=="1" and $SingleId=="4")
                        {
                            $Disabled="disabled";
                        }
            ?>
                        <td style="text-align:center; vertical-align:middle;">
                            <input type="text" name="Obt_<? echo $SingleSpFlag."_".$SingleId."_".$ValSubId; ?>" id="Obt_<? echo $SingleSpFlag."_".$SingleId."_".$ValSubId; ?>" value="<? echo $OldObtMarks; ?>" <? echo $Disabled; ?> />
                        </td>
                        <td style="text-align:center; vertical-align:middle;">
                            <input type="text" name="Tot_<? echo $SingleSpFlag."_".$SingleId."_".$ValSubId; ?>" id="Tot_<? echo $SingleSpFlag."_".$SingleId."_".$ValSubId; ?>" value="<? echo $OldTotMarks; ?>" <? echo $Disabled; ?> />
                        </td>
            <?
                    }
                }
            ?>
                </tr>
            <?
            }
            if($Count==0)
            {
            ?>
                <tr>
                    <td colspan="13" style="text-align:center; color:red;">No Records Found...!</td>
                </tr>
            <?
            }
            ?>
        </tbody>
    </table>

    <div class="row">
        <div class="col-md-1">
            <div style="padding-top:22px;">
                <input type="button" name="BtnSave" id="BtnSave" value="Save" class="btn btn-primary btn-sm" onclick='ajax_combo3("ApplyUnivDeptFillEduSave.php","#ApplyUnivDeptFillEdu","#SaveMsg","",".body_overlay","Save")' style="width:100%;" />
            </div>
        </div>

        <div class="col-md-1">
            <?
                $Href="stu_home.php";
                if($Mode=="Edit")
                {
                    $Href="StudentApprovalList.php";
                }
            ?>
            <a href="<? echo $Href; ?>"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:22px; width:100%;" /></a>
        </div>
    </div>
</div>
<?
    $ExmAtmpt=get_val("select ExmAtmpt from MarkCaptStuExm where StuUniqId='$uniq_id' and MCaptSchmId='$MCaptSchmId' and QualId='$QualId' and ExmId='$ExmId' and StuMarkExmStat='1' and EntryStat='E' limit 1","ExmAtmpt");
?>
<script>$("#ExmAtmpt").val("<? echo $ExmAtmpt; ?>");</script>

