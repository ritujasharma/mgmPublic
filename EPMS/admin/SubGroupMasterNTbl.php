<table id="myTable" class="table table-hover">
<thead>
    <tr>
        <th width="05%" style="text-align:center">Sr No.</th>
        <th width="40%">Subject</th>
        <th width="15%" style="text-align:center"><input type="button" id="toggle" class="btn btn-primary btn-sm" value="Select All" style="color:white;" onClick="do_this()" /></th>
    </tr>
</thead>
<tbody>
<?
	if ($GrpNameSelect!='N') 
	{
		$EsIdGrp=get_val("select EsId from CtMarksDashGrp where EmId='$EmId' and EntryStat='1' and id='$GrpNameSelect' order by id desc limit 1","EsId");
		$InsertEsId=array_filter(explode("|", $EsIdGrp));
	}
	elseif ($GrpNameSelect=='N' or $GrpNameSelect=='') 
	{
		$InsertEsId="";
	}
    $count=0;
    $SqlExamSub1="select EsId, EsName from ExamSub where EsEmId='$EmId' and EntryStat='1' and EsType='S'";
    $ResExamSub1=fexecute($SqlExamSub1);
    while($DataExamSub1=farray_fetch($ResExamSub1))
    {
        extract($DataExamSub1);
    ?>
        <tr>
            <td style="text-align:center; vertical-align:middle;"><?echo ++$count;?></td>
            <td style="vertical-align:middle;"><?echo $EsName;?></td>
            <td style="text-align: center;">
                <input type="checkbox" name="ArrEsidCheck[]" value="<?echo $EsId;?>" <?php if (in_array ($EsId,$InsertEsId)){ echo "checked"; }?>>
            </td>
            
            <input type="hidden" name="ArrEsId[]" value="<?echo $EsId;?>"/>
        </tr>
    <?
    }
?>
</tbody>
</table>