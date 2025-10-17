$MarkSheetId=get_val("select MarkSheetId from AssignMarkSheet where ExmSrNo<='$ExmSrNo' and EmId='$EfEmId' and EntryStat='1' order by Id desc limit 1","MarkSheetId");
$SqlMarkSheetMaster="select MarkSheetOrient,MarkSheetAbbr,MarkSheetShowTyp,MarkSheetTitle,MarkSheetFontSize,MarkSheetShowValue,MarkSheetHeader,MarkSheetExtra from MarkSheetMaster where MarkSheetId='$MarkSheetId' and MarkSheetStat='1' limit 1";
$ResMarkSheetMaster=fexecute($SqlMarkSheetMaster);
$GetMarkSheetMaster=farray_fetch($ResMarkSheetMaster);
extract($GetMarkSheetMaster);
$JsonArrOfMarkSheetHeader=json_decode($MarkSheetHeader,true);
foreach($JsonArrOfMarkSheetHeader as $SubHeaderConfig)
	{
		$ArrForColList=$SubHeaderConfig[ColumnName];
		
		if(in_array('SBRANCH',$ArrForColList))
		{
			print_r($ArrForColList);
		}
	}