<?
	$ArrActiveStat[]="Y";
	if($ProfileStat!="NA" and $ProfileStat!=""){
		$ArrActiveStat[]="P";
	}
    $sql_ChngRqsFlds="select SaveTblName, SaveTblColumn, HtmlName from CtChngReqstField where IsActive in ( '" . implode($ArrActiveStat, "', '") . "' )";
    $res_ChngRqsFlds=fexecute($sql_ChngRqsFlds);
    while($data_ChngRqsFlds=farray_fetch($res_ChngRqsFlds))
    {
        $Arr_SaveTblName[]=$SaveTblName=$data_ChngRqsFlds['SaveTblName'];
        $Arr_SaveTblColumn[]=$SaveTblColumn=$data_ChngRqsFlds['SaveTblColumn'];
        $Arr_HtmlName[]=$HtmlName=$data_ChngRqsFlds['HtmlName'];
    }
    
    foreach($Arr_SaveTblName as $stkey => $stval)
    {
        $chkempty=get_val("select ".$Arr_SaveTblColumn[$stkey]." from ".$stval." where TeacherId='$TeacherId' limit 1",$Arr_SaveTblColumn[$stkey]);
        if($chkempty!="") //  and $ProfileStat!="NA" and $ProfileStat!=""
        {
            ?>
                <input type="hidden" name="Arr_SaveTblNameDisbl[]" value="<?echo $stval;?>" />
                <input type="hidden" name="Arr_SaveTblColumnDisbl[]" value="<?echo $Arr_SaveTblColumn[$stkey];?>" />
                <input type="hidden" name="Arr_HtmlNameDisbl[]" value="<?echo $Arr_HtmlName[$stkey];?>" />
            <?
        }
    }
?>