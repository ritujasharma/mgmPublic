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
		
		$SqlExamSubS="select EsId, EsPassMarks, EsMaxMarks, EsType, EsName from ExamSub where EsId='$SubId' and EsPassMarks>0 limit 1";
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
                <input type='checkbox' name='GraceId[]' id='GraceId[]' value="<? echo $SEsId; ?>">
            </td>
        </tr>
    <? } ?>
    </tbody>
</table>
</div>
</div>