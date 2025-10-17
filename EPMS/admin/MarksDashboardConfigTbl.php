<?
    $ArrayOfEsIds=GetEsId($EmId,$Format);
    $ExmSrNo=GetExmSrNo($ExmId);
    foreach($ArrayOfEsIds as $SubId)
    {
        $SqlGetAllBranch="select EsId, EsPassMarks, EsMaxMarks, EsType, EsName from ExamSub where EsEmId='$EmId' and (EsId='$SubId' or EsPSubId='$SubId') and EntryStat='1' and EsPSubId IN (select EsId from ExamSub where EsEmId='$EmId' and EsType='S' and EntryStat='1')";
        $ResGetAllBranch=fexecute($SqlGetAllBranch);
        while($DataGetAllBranch=farray_fetch($ResGetAllBranch))
        {
            extract($DataGetAllBranch);
            $HeaderArray=GetHeaderName(GetChildEsId($EsId),'0','1');
            $HeaderNameArray[]=implode(" | ",$HeaderArray);
            if($EsType=='S')
            { 
                
                $CaptionNameArray[]="Subject Total";
            }
            else
            {
                $CaptionArray=GetHeaderName(GetChildEsId($EsId),'1','1');
                $CaptionNameArray[]=implode(" | ",$CaptionArray);
            }
            
            $MarkTypeArray[]='M';
            $HeadIdArray[]=$EsId;
            $EsMinMarksArray[]=$EsPassMarks;
            $EsMaxMarksArray[]=$EsMaxMarks;
            $EsIdArray[]=$SubId;
        }

        $GetRecentExmId=get_val("select ExmId from CtGroupMaster where ExmSrNo<='$ExmSrNo' and EmId='$EmId' and EntryStat=1 order by Id desc limit 1","ExmId");
        $SqlGetGroups="select Id, EsId, EmId, GrpName, EsMinMarks, EsMaxMarks from CtGroupMaster where EmId='$EmId' and GrpLvl='S' and EsId='$SubId' and ExmId='$GetRecentExmId' and EntryStat=1";
        $ResGetGroups=fexecute($SqlGetGroups);
        while($DataGetGroups=farray_fetch($ResGetGroups))
        {
            extract($DataGetGroups);
            $HeaderNameArray[]="Group : ".$GrpName;
            $MarkTypeArray[]='G';
            $HeadIdArray[]=$Id;
            $EsMinMarksArray[]=$EsMinMarks;
            $EsMaxMarksArray[]=$EsMaxMarks;
            $EsIdArray[]=$SubId;
        }
    }

    $GetRecentExmId=get_val("select ExmId from CtGroupMaster where ExmSrNo<='$ExmSrNo' and EmId='$EmId' and EntryStat=1 order by Id desc limit 1","ExmId");
    $SqlGetGroups="select Id, EsId, EmId, GrpName, EsMinMarks, EsMaxMarks from CtGroupMaster where EmId='$EmId' and GrpLvl='M' and ExmId='$GetRecentExmId'  and EntryStat=1";
    $ResGetGroups=fexecute($SqlGetGroups);
    while($DataGetGroups=farray_fetch($ResGetGroups))
    {
        extract($DataGetGroups);
        $HeaderNameArray[]="Multi Subject Group : ".$GrpName;
        $MarkTypeArray[]='MSG';
        $HeadIdArray[]=$Id;
        $EsMinMarksArray[]=$EsMinMarks;
        $EsMaxMarksArray[]=$EsMaxMarks;
        $EsIdArray[]='-1';
    }
    
?>
<div class='col-md-12'>
<table id="myTable" class="table table-hover abc" style="margin-bottom:50px;">
    <thead >
        <tr>
            <th nowrap style="text-align:center;vertical-align:middle;" >No.</th>
            <th nowrap style="text-align:left;vertical-align:middle;" >Header Name</th>
            <th nowrap style="text-align:left;vertical-align:middle;" >Seq. No.</th>
            <!-- <th nowrap style="text-align:left;vertical-align:middle;" >Marksheet Seq. No.</th> -->
            <th nowrap style="text-align:left;vertical-align:middle;" >Header Caption</th>
            <th nowrap style="text-align:left;vertical-align:middle;" >Subject Credit</th>
            <th nowrap style="text-align:left;vertical-align:middle;" >Obtained CG</th>
            <th nowrap style="text-align:left;vertical-align:middle;" >Grade Point</th>
            <th nowrap style="text-align:left;vertical-align:middle;" >Grade Name</th>
            <th nowrap style="text-align:left;vertical-align:middle;" >Grade Desc.</th>
        </tr>
    </thead>
    <tbody>
    <?php
    foreach($HeaderNameArray as $Key => $SingleHeader){
        $MarkType=$MarkTypeArray[$Key];
        $HeadId=$HeadIdArray[$Key];
        $HeadName=$HeaderNameArray[$Key];
        $HeadMinMarks=$EsMinMarksArray[$Key];
        $HeadMaxMarks=$EsMaxMarksArray[$Key];
        $SingleEsId=$EsIdArray[$Key];
        $CaptionName=$CaptionNameArray[$Key];

		unset($GetSavedDetails);
        $SqlSavedDetails="select DashSeqId, MarkSeqId, Caption, ExtraInfo from CtMarksDashSeq where ExmSrNo='$ExmSrNo' and EmId='$EmId' and MarkType='$MarkType' and HeadId='$HeadId' limit 1";
        $ResSavedDetails=fexecute($SqlSavedDetails);
        $GetSavedDetails=farray_fetch($ResSavedDetails);
        extract($GetSavedDetails);
        $ArrOfExtraInfo=json_decode($ExtraInfo,true);

        $CheckboxOfObtCredit="";
        if($ArrOfExtraInfo['ObtCG']==1){
            $CheckboxOfObtCredit="checked";
        }

        $CheckboxOfGradePoint="";
        if($ArrOfExtraInfo['GradePoints']==1){
            $CheckboxOfGradePoint="checked";
        }

        $CheckboxOfGradeName="";
        if($ArrOfExtraInfo['GradeName']==1){
            $CheckboxOfGradeName="checked";
        }
        
        $CheckboxOfGradeDesc="";
        if($ArrOfExtraInfo['GradeDesc']==1){
            $CheckboxOfGradeDesc="checked";
        }

        $CheckboxOfSubjectCredit="";
        if($ArrOfExtraInfo['SubjectCredit']==1){
            $CheckboxOfSubjectCredit="checked";
        }
        ?>
        <tr>
            <td nowrap style="text-align:center;vertical-align:middle;" ><? echo ++$Counter; ?></td>
            <td nowrap style="text-align:left;vertical-align:middle;" ><? echo $SingleHeader; ?></td>
            <td nowrap style="text-align:left;vertical-align:middle;" ><input type='text' name='DashSeqValue[]' id='DashSeqValue[]' size='5' value="<? echo $DashSeqId; ?>"></td>
            <!-- <td nowrap style="text-align:left;vertical-align:middle;" ><input type='text' name='MarkSeqValue[]' id='MarkSeqValue[]' size='20' value="<? //echo $MarkSeqId; ?>"></td> -->
            <td nowrap style="text-align:left;vertical-align:middle;" ><input type='text' name='CaptName[]' id='CaptName' size='50' value="<? echo $Caption; ?>"></td>

            <td nowrap style="text-align:center;vertical-align:middle;"><input type='checkbox' name='SubjectCredit[<?php echo $HeadId; ?>]' id='SubjectCredit' value="1" <?php echo $CheckboxOfSubjectCredit; ?>></td>
            <td nowrap style="text-align:center;vertical-align:middle;"><input type='checkbox' name='ObtCredit[<?php echo $HeadId; ?>]' id='ObtCredit' value="1" <?php echo $CheckboxOfObtCredit; ?>></td>
            <td nowrap style="text-align:center;vertical-align:middle;"><input type='checkbox' name='GradePoint[<?php echo $HeadId; ?>]' id='GradePoint' value="1" <?php echo $CheckboxOfGradePoint; ?>></td>
            <td nowrap style="text-align:center;vertical-align:middle;"><input type='checkbox' name='GradeName[<?php echo $HeadId; ?>]' id='GradeName' value="1" <?php echo $CheckboxOfGradeName; ?>></td>
            <td nowrap style="text-align:center;vertical-align:middle;"><input type='checkbox' name='GradeDesc[<?php echo $HeadId; ?>]' id='GradeDesc' value="1" <?php echo $CheckboxOfGradeDesc; ?>></td>
        </tr>
        <input type='hidden' name='HeadId[]' id='HeadId[]' value='<? echo $HeadId; ?>'>
        <input type='hidden' name='MarkType[]' id='MarkType[]' value='<? echo $MarkType; ?>'>
        <input type='hidden' name='HeadName[]' id='HeadName[]' value='<? echo $HeadName; ?>'>
        <input type='hidden' name='HeadMinMarks[]' id='HeadMinMarks[]' value='<? echo $HeadMinMarks; ?>'>
        <input type='hidden' name='HeadMaxMarks[]' id='HeadMaxMarks[]' value='<? echo $HeadMaxMarks; ?>'>
        <input type='hidden' name='EsIdArr[]' id='EsIdArr[]' value='<? echo $SingleEsId; ?>'>
        <input type='hidden' name='CaptNameArray[]' id='CaptNameArray[]' value='<? echo $CaptionName; ?>'>
    <? } ?>
    </tbody>
</table>
</div><?
$TblArray=array('CtMarksDashSeq');
$TabFields=array('Caption');
$InfoSchem=GetINFORMATION_SCHEMA($TblArray,$TabFields,$mysql_database,'1');
foreach($InfoSchem as $Key =>$Schem)
{
    if($Key=='Caption'){$Key='CaptName';}
    ?> <script> $("#<? echo $Key?>").attr('maxlength','<? echo $Schem;?>');</script><?
}