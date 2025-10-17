<div class="col-md-12" id="abc">
    <div class="col-md-12 col-md-offset-0 table-responsive" style="border:0px;">
        <table id="myTable" class="table table-hover">
            <thead>
                <tr>
                    <th nowrap width="10%" style="text-align:center;">Sr. No.</th>
                    <th nowrap width="20%" style="text-align:left;">Subject Name</th>
                    <th nowrap width="60%" style="text-align:left;">Subject Details</th>
                    <th nowrap width="10%" style="text-align:center;">Action <input type="button" style="width:100px;" id="SelectAll" value="Select All" class="btn btn-primary btn-xs" onclick="FuncSelectAll()" /></th>
                </tr>
            </thead>
            <tbody>
                <?
                $ArrUserIdLogId=array_filter(explode("-",$UserId));
                $SqlAlreadyAssigned="select MeChildEsId from MarksEntryUser where MeExmId='$ExmId' and MeEmId='$EmId' and MeCgId='$sel_college' and MeUserId='$ArrUserIdLogId[0]' and MeLoginId='$ArrUserIdLogId[1]' and MeStat='1'";
                $ResAlreadyAssigned=fexecute($SqlAlreadyAssigned);
                while($GetAlreadyAssigned=farray_fetch($ResAlreadyAssigned))
                {
                    extract($GetAlreadyAssigned);
                    $ArrOfMeChildEsId[]=$MeChildEsId;
                }

                $SqlExamSubEOH="select EsId, EsPSubId from ExamSub where EsEmId='$EmId' and CfEndOfSub='Y' and EntryStat='1' order by EsPSubId";
                $ResExamSubEOH=fexecute($SqlExamSubEOH);
                while($GetExamSubEOH=farray_fetch($ResExamSubEOH))
                {
                    extract($GetExamSubEOH);
                    $ChildEsId=GetChildEsId($EsId);
                    $ChildEsName=implode(" - ",GetHeaderName($ChildEsId,$Var,'1'));
                    $SubjectName=GetMasterName('ExamSub',$EsPSubId);
                    
                    $CheckedStat='';
                    if(in_array($ChildEsId,$ArrOfMeChildEsId))
                    {
                        $CheckedStat='checked';
                    }
                ?>
                <tr>
                    <td nowrap style="text-align:center;"><? echo ++$count; ?></td>
                    <td nowrap style="text-align:left;"><? echo $SubjectName; ?></td>
                    <td nowrap style="text-align:left;"><? echo $ChildEsName; ?></td>
                    <td nowrap style="text-align:center;"><input type='checkbox' name='ArrAssignSubHead[]' id='ArrAssignSubHead[]' value='<? echo $ChildEsId; ?>' <? echo $CheckedStat; ?>></td>
                </tr>
                <?
                }
                ?>
            </tbody>
        </table>
    </div>
</div>
<?php 
exit;

// $GetMarksEntryStat=get_val("select MarksId from CtStuMarksMasterLog where ExmId='$ExmId' and EmId='$EmId' and EsId='$EsPSubId' and ChildEsId='$ChildEsId' and EntryUser='$ArrUserIdLogId[1]' limit 1","MarksId");
if($GetMarksEntryStat=='')
{?>
    <td nowrap style="text-align:center;"><input type='checkbox' name='ArrAssignSubHead[]' id='ArrAssignSubHead[]' value='<? echo $ChildEsId; ?>' <? echo $CheckedStat; ?>></td>
<? 
}
elseif($GetMarksEntryStat!='')
{?>
    <!-- <td nowrap style="text-align:center;"><input type='checkbox' checked disabled></td> -->
    <td nowrap style="text-align:center;"><input type='checkbox' name='ArrAssignSubHead[]' id='ArrAssignSubHead[]' value='<? echo $ChildEsId; ?>' <? echo $CheckedStat; ?>></td>
<?
}?>

 ?>