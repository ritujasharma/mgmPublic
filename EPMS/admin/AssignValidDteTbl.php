<table id="myTable" class="table table-hover">
    <thead>
        <tr>
            <th width="5%" style="text-align:center">Sr No.</th>
            <th width="60%">Field Name</th>
            <th width="15%" style="text-align:center">Start Validity Date</th>
            <th width="15%" style="text-align:center">End Validity Date</th>
        </tr>
    </thead>
    <tbody>
		<? 

		$sql="SELECT * FROM `namespace` where type='ValidDte' ";
    	$result = fexecute($sql);
    	$c=1;
    	$PipedCoId= "|".implode("|" , $sel_course)."|";
    	$PipedLvl= "|".implode("|" , $sel_level)."|";
    	if($Entrylvl=='2')
    	{
    		$WhereCondi=" and CfCoId like '%$PipedCoId%'";	
		}
		elseif($Entrylvl=='3')
    	{
    		$WhereCondi=" and CfCoId='0' ";	$sel_faculty=0;
    	}
		while($row=farray_fetch($result))
		{
			extract($row);
			$valdte=get_val("select EndValidDt from IcrValidDtMaster where SnNo='$sel_session' and SnSrNo='$GetSnSrNo' and CfLevelId = '$PipedLvl' and FieldId='$is_stop' and EntryStat='1' and CfFcId='$sel_faculty' $WhereCondi limit 1","EndValidDt");

			$Strtvaldte=get_val("select StartValidDt from IcrValidDtMaster where SnNo='$sel_session' and SnSrNo='$GetSnSrNo' and CfLevelId='$PipedLvl' and FieldId='$is_stop' and EntryStat='1' and CfFcId='$sel_faculty' $WhereCondi  limit 1","StartValidDt");
			?>
			<tr>
            	<td width="5%" style="text-align:center"><? echo $c++;?></td>
            	<td width="60%"><? echo $name;?>
                    <input type="hidden" name="FieldId[]" value="<? echo $is_stop;?>">
                    <input type="hidden" name="FieldName[]" value="<? echo $name;?>">
                </td>
            	<td width="15%" style="text-align:center">
            		 <input type="date" name="StrtValidDte[]" id="StrtValidDte" value="<?echo $Strtvaldte;?>" >
            	</td><td width="15%" style="text-align:center">
            		 <input type="date" name="ValidDte[]" id="ValidDte" value="<?echo $valdte;?>" >
            	</td>
        	</tr><?
		}?>
    </tbody>
	</table>