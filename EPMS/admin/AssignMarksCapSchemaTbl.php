<?
$SqlAlrdyAssign="select CfCoId, CfBrId from MarkCaptSchmAssign where SnNo='$sel_session' and FcId='$sel_faculty' and MCaptSchmId!='$MCaptSchmId'";
$ResAlrdyAssign=fexecute($SqlAlrdyAssign);
while($GetAlrdyAssign=farray_fetch($ResAlrdyAssign))
{
    extract($GetAlrdyAssign);
    $ArrAlrdyCfCoId[]=$CfCoId;
    $ArrAlrdyCfBrId[]=$CfBrId;
}

$SqlCourse="select CoName, CfCoId from Courses where CfFcId='$sel_faculty' and EntryStat='1' and CfCoId Not In ( '" . implode($ArrAlrdyCfCoId, "', '") . "' )";
$ResCourse=fexecute($SqlCourse);
while($GetCourse=farray_fetch($ResCourse))
{
    extract($GetCourse);
    $SqlBranch="select branch_name, CfBrId from branch where CfCoId='$CfCoId' and IsActive='1' and EntryStat='1'  and CfCoId Not In ( '" . implode($ArrAlrdyCfBrId, "', '") . "' )";
    $ResBranch=fexecute($SqlBranch);
    while($GetBranch=farray_fetch($ResBranch))
    {
        extract($GetBranch);
        $ArrOfCfCoId[]=$CfCoId;
        $ArrOfCoName[]=$CoName;
        $ArrOfBrName[]=$branch_name;
        $ArrOfCfBrId[]=$CfBrId;
    }
}
?>
<script>
function AssignRightsDoThis()
{
	var checkboxes = document.getElementsByName('ArrAsgnSchm[]');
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
<table id="myTable" class="table table-hover" width="100%">
    <thead>
        <tr>
            <th style="text-align:center">No.</th>
            <th style="text-align:left">Course Name</th>
            <th style="text-align:left">Branch Name</th>
            <th width="12%" style="text-align:center;">
                <input type="button" style="width:100px;" id="toggle" value="Select All" class="btn btn-primary btn-xs" onClick="AssignRightsDoThis()" />
            </th>
        </tr>
    </thead>
    <tbody>
    <?
        for($i=0;$i<sizeof($ArrOfCfBrId);$i++)
        {
            $CheckStat=get_val("select MCaptSchmId from MarkCaptSchmAssign where SnNo='$sel_session' and CfCoId='$ArrOfCfCoId[$i]' and CfBrId='$ArrOfCfBrId[$i]' and AsgnSchmStat='1' and EntryStat='E' order by AsgnSchmId desc limit 1","MCaptSchmId");
            
        ?>
                <tr>
                    <td style="text-align:center; vertical-align:middle;"><? echo ++$Count; ?></td>
                    <td style="text-align:left; vertical-align:middle;"><? echo $ArrOfCoName[$i]; ?></td>
                    <td style="text-align:left; vertical-align:middle;"><? echo $ArrOfBrName[$i]; ?></td>
                    <td style="text-align:center; vertical-align:middle;">
                        <input type="checkbox" name="ArrAsgnSchm[]" id="ArrAsgnSchm[]" value="<? echo $ArrOfCfCoId[$i]."_".$ArrOfCfBrId[$i]; ?>" <? if($CheckStat!=""){?> checked <?}?> >
                        <input type="hidden" name="ArrCoBrId[]" id="ArrCoBrId[]" value="<? echo $CheckStat; ?>">
                    </td>
                </tr>
        <?
        }
    ?>
    </tbody>
</table>
