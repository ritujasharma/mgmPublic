<script>
function AssignRightsDoThis()
{
	var checkboxes = document.getElementsByName('GraceId[]');
	var button = document.getElementById('toggle');

	if(button.value == 'Select All'){
		button.value = 'Deselect All';
		for (var i in checkboxes){
			checkboxes[i].checked = 'FALSE';
		}
	}
	else{
		button.value = 'Select All';
		for (var i in checkboxes){
			checkboxes[i].checked = '';
		}
	}
}
</script>
<?
    $ArrayOfEsIds=GetEsId($EmId,$Format);
    $ExmSrNo=GetExmSrNo($ExmId);
	unset($HeadIdArray);
	unset($EsTypeArray);
	unset($MarkTypeArray);
	unset($EsMinMarksArray);
	unset($EsMaxMarksArray);
	unset($EsIdArray);
	unset($ArrSwapEsId);
	unset($ArrSwapMarkType);
    foreach($ArrayOfEsIds as $Index => $SubId)
    {
		unset($SingleSubHeadIdArray);
		unset($SingleSubMarkTypeArray);
		$SqlExamSubSbx="select EsId, EsPassMarks, EsMaxMarks, EsType, EsName from ExamSub where EsEmId='$EmId' and EsPSubId='$SubId' and EsType='Sbx' and EsPassMarks>0 and EntryStat='1'";
		$ResExamSubSbx=fexecute($SqlExamSubSbx);
		while($DataExamSubSbx=farray_fetch($ResExamSubSbx))
		{
			extract($DataExamSubSbx);
			$HeaderArray=GetHeaderName(GetChildEsId($EsId),'0','1');
            $HeaderNameArray[]=implode(" | ",$HeaderArray);
			
			$SingleSubHeadIdArray[]=$HeadIdArray[]=$EsId;
            $EsTypeArray[]=$EsType;
            $SingleSubMarkTypeArray[]=$MarkTypeArray[]='M';
            $EsMinMarksArray[]=$EsPassMarks;
            $EsMaxMarksArray[]=$EsMaxMarks;
            $EsIdArray[]=$SubId;
		}
		
		$SqlExamSubSx="select EsId, EsPassMarks, EsMaxMarks, EsType, EsName from ExamSub where EsEmId='$EmId' and EsPSubId='$SubId' and EsType='Sx' and EsPassMarks>0 and EntryStat='1'";
		$ResExamSubSx=fexecute($SqlExamSubSx);
		while($DataExamSubSx=farray_fetch($ResExamSubSx))
		{
			extract($DataExamSubSx);
			$HeaderArray=GetHeaderName(GetChildEsId($EsId),'0','1');
            $HeaderNameArray[]=implode(" | ",$HeaderArray);
			
			$SingleSubHeadIdArray[]=$HeadIdArray[]=$EsId;
            $EsTypeArray[]=$EsType;
            $SingleSubMarkTypeArray[]=$MarkTypeArray[]='M';
            $EsMinMarksArray[]=$EsPassMarks;
            $EsMaxMarksArray[]=$EsMaxMarks;
            $EsIdArray[]=$SubId;
		}
		
		$SqlExamSubP="select EsId, EsPassMarks, EsMaxMarks, EsType, EsName from ExamSub where EsEmId='$EmId' and EsPSubId='$SubId' and EsType='P' and EsPassMarks>0 and EntryStat='1'";
		$ResExamSubP=fexecute($SqlExamSubP);
		while($DataExamSubP=farray_fetch($ResExamSubP))
		{
			extract($DataExamSubP);
			$HeaderArray=GetHeaderName(GetChildEsId($EsId),'0','1');
            $HeaderNameArray[]=implode(" | ",$HeaderArray);
			
			$SingleSubHeadIdArray[]=$HeadIdArray[]=$EsId;
            $EsTypeArray[]=$EsType;
            $SingleSubMarkTypeArray[]=$MarkTypeArray[]='M';
            $EsMinMarksArray[]=$EsPassMarks;
            $EsMaxMarksArray[]=$EsMaxMarks;
            $EsIdArray[]=$SubId;
		}
		
		$SqlExamSubH="select EsId, EsPassMarks, EsMaxMarks, EsType, EsName from ExamSub where EsEmId='$EmId' and EsPSubId='$SubId' and EsType='H' and EsPassMarks>0 and EntryStat='1'";
		$ResExamSubH=fexecute($SqlExamSubH);
		while($DataExamSubH=farray_fetch($ResExamSubH))
		{
			extract($DataExamSubH);
			$HeaderArray=GetHeaderName(GetChildEsId($EsId),'0','1');
            $HeaderNameArray[]=implode(" | ",$HeaderArray);
			
			$SingleSubHeadIdArray[]=$HeadIdArray[]=$EsId;
            $EsTypeArray[]=$EsType;
            $SingleSubMarkTypeArray[]=$MarkTypeArray[]='M';
            $EsMinMarksArray[]=$EsPassMarks;
            $EsMaxMarksArray[]=$EsMaxMarks;
            $EsIdArray[]=$SubId;
		}
		
		$SqlExamSubE="select EsId, EsPassMarks, EsMaxMarks, EsType, EsName from ExamSub where EsEmId='$EmId' and EsPSubId='$SubId' and EsType='E' and EsPassMarks>0 and EntryStat='1'";
		$ResExamSubE=fexecute($SqlExamSubE);
		while($DataExamSubE=farray_fetch($ResExamSubE))
		{
			extract($DataExamSubE);
			$HeaderArray=GetHeaderName(GetChildEsId($EsId),'0','1');
            $HeaderNameArray[]=implode(" | ",$HeaderArray);
			
			$SingleSubHeadIdArray[]=$HeadIdArray[]=$EsId;
            $EsTypeArray[]=$EsType;
            $SingleSubMarkTypeArray[]=$MarkTypeArray[]='M';
            $EsMinMarksArray[]=$EsPassMarks;
            $EsMaxMarksArray[]=$EsMaxMarks;
            $EsIdArray[]=$SubId;
		}
		
		$GetRecentExmId=get_val("select ExmId from CtGroupMaster where ExmSrNo<='$ExmSrNo' and EmId='$EmId' order by Id desc limit 1","ExmId");
        $SqlGetGroups="select Id, EsId, EmId, GrpName, EsMinMarks, EsMaxMarks from CtGroupMaster where EmId='$EmId' and EsId='$SubId' and ExmId='$GetRecentExmId' and GrpLvl='S' and EsMinMarks>0";
        $ResGetGroups=fexecute($SqlGetGroups);
        while($DataGetGroups=farray_fetch($ResGetGroups))
        {
            extract($DataGetGroups);
            $HeaderNameArray[]="Group : ".$GrpName;
            $SingleSubHeadIdArray[]=$HeadIdArray[]=$Id;
            $EsTypeArray[]="G";
            $SingleSubMarkTypeArray[]=$MarkTypeArray[]='G';
            $EsMinMarksArray[]=$EsMinMarks;
            $EsMaxMarksArray[]=$EsMaxMarks;
            $EsIdArray[]=$SubId;
        }
		
		$SqlExamSubS="select EsId, EsPassMarks, EsMaxMarks, EsType, EsName from ExamSub where EsId='$SubId'  and EntryStat='1' and EsPassMarks>0 limit 1";
		$ResExamSubS=fexecute($SqlExamSubS);
		while($DataExamSubS=farray_fetch($ResExamSubS))
		{
			extract($DataExamSubS);
			$HeaderArray=GetHeaderName(GetChildEsId($EsId),'0','1');
            $HeaderNameArray[]=implode(" | ",$HeaderArray);
			
			$SingleSubHeadIdArray[]=$HeadIdArray[]=$EsId;
            $EsTypeArray[]=$EsType;
            $SingleSubMarkTypeArray[]=$MarkTypeArray[]='M';
            $EsMinMarksArray[]=$EsPassMarks;
            $EsMaxMarksArray[]=$EsMaxMarks;
            $EsIdArray[]=$SubId;
        }

		$SwapEsId="|".implode("|",$SingleSubHeadIdArray)."|";
		$SwapMarkType="|".implode("|",$SingleSubMarkTypeArray)."|";
		$ArrSwapEsId[]=$SwapEsId;
		$ArrSwapMarkType[]=$SwapMarkType;
    }

    // For Multi Subject Group...
    $GetRecentExmId=get_val("select ExmId from CtGroupMaster where ExmSrNo<='$ExmSrNo' and EmId='$EmId' order by Id desc limit 1","ExmId");
    $SqlGetGroups="select Id, EsId, EmId, GrpName, EsMinMarks, EsMaxMarks from CtGroupMaster where EmId='$EmId' and GrpLvl='M' and ExmId='$GetRecentExmId' and EsMinMarks>0";
    $ResGetGroups=fexecute($SqlGetGroups);
    while($DataGetGroups=farray_fetch($ResGetGroups))
    {
        extract($DataGetGroups);
        $HeaderNameArray[]="Group : ".$GrpName;
        $SingleSubHeadIdArray[]=$HeadIdArray[]=$Id;
        $EsTypeArray[]="MSG"; // For Multiple Subject Group...
        $SingleSubMarkTypeArray[]=$MarkTypeArray[]='MSG';
        $EsMinMarksArray[]=$EsMinMarks;
        $EsMaxMarksArray[]=$EsMaxMarks;

        unset($TArrEsId);
        $SqlCtGroupDetails="select HeadId from CtGroupDetails where GroupId='$Id'";
        $ResCtGroupDetails=fexecute($SqlCtGroupDetails);
        while($Data=farray_fetch($ResCtGroupDetails))
        {
            extract($Data);
            $TArrEsId[]=get_val("select EsPSubId from ExamSub where EsId='$HeadId' limit 1","EsPSubId");
        }
        $EsIdArray[]=implode('^',$TArrEsId); // Multiple Subject Ids Binded Together For Multi Subject Group...

        $ArrSwapEsId[]='|'.$Id.'|';
		$ArrSwapMarkType[]='|MSG|';
    }
	
	$FinalSwapEsId=implode("*",$ArrSwapEsId);
	$FinalSwapMarkType=implode("*",$ArrSwapMarkType);
?>
<input type="hidden" name="FinalSwapEsId" id="FinalSwapEsId" value="<?echo $FinalSwapEsId;?>" />
<input type="hidden" name="FinalSwapMarkType" id="FinalSwapMarkType" value="<?echo $FinalSwapMarkType;?>" />
<div class='row'>
<div class="col-md-12">
<table id="myTable" class="table table-hover abc" style="margin-bottom:50px;">
    <thead >
        <tr>
            <th nowrap style="text-align:center;vertical-align:middle;" width="05%">Sr No.</th>
            <th nowrap style="text-align:left;vertical-align:middle;" width="65%">Subject Hierarchy</th>
            <th nowrap style="text-align:left;vertical-align:middle;" width="10%">Pass. Marks</th>
            <th nowrap style="text-align:left;vertical-align:middle;" width="10%">Max. Marks</th>
            <th nowrap style="text-align:center;vertical-align:middle;" width="10%">
                <input type="button" style="width:100px;" id="toggle" value="Select All" class="btn btn-primary btn-xs" onClick="AssignRightsDoThis()" />
            </th>
        </tr>
    </thead>
    <tbody>
    <? 
        foreach($HeadIdArray as $Key => $SingleId)
        {
            $EsType=$EsTypeArray[$Key];
            $MarkType=$MarkTypeArray[$Key];
            $HeadName=$HeaderNameArray[$Key];
            $HeadMinMarks=$EsMinMarksArray[$Key];
            $HeadMaxMarks=$EsMaxMarksArray[$Key];
            $SEsId=$EsIdArray[$Key];
            $CaptionName=$CaptionNameArray[$Key];
    ?>
        <tr>
            <td nowrap style="text-align:center;vertical-align:middle;" ><? echo ++$Counter; ?></td>
            <td nowrap style="text-align:left;vertical-align:middle;" ><? echo $HeadName; ?></td>
            <td nowrap style="text-align:left;vertical-align:middle;" ><? echo $HeadMinMarks; ?></td>
            <td nowrap style="text-align:left;vertical-align:middle;" ><? echo $HeadMaxMarks; ?></td>
            <td nowrap style="text-align:center;vertical-align:middle;" >
                <input type='checkbox' name='GraceId[]' id='GraceId<? echo $SingleId."_".$EsType; ?>' value="<? echo $SingleId."|".$EsType."|".$MarkType."|".$SEsId; ?>">
            </td>
        </tr>
        
        <!-- <input type='hidden' name='HeadId[]' id='HeadId[]' value='<? //echo $SingleId; ?>'>
        <input type='hidden' name='EsType[]' id='EsType[]' value='<? //echo $EsType; ?>'>
        <input type='hidden' name='MarkType[]' id='MarkType[]' value='<? //echo $MarkType; ?>'>
        <input type='hidden' name='HeadName[]' id='HeadName[]' value='<? //echo $HeadName; ?>'>
        <input type='hidden' name='HeadMinMarks[]' id='HeadMinMarks[]' value='<? //echo $HeadMinMarks; ?>'>
        <input type='hidden' name='HeadMaxMarks[]' id='HeadMaxMarks[]' value='<? //echo $HeadMaxMarks; ?>'>
        <input type='hidden' name='EsIdArr[]' id='EsIdArr[]' value='<? //echo $SEsId; ?>'>
        <input type='hidden' name='CaptNameArray[]' id='CaptNameArray[]' value='<? //echo $CaptionName; ?>'> -->
    <? } ?>
    </tbody>
</table>
</div>
</div>