<script>$("#BtnPdf").prop("disabled", true);</script>
<?if($sel_division!="" and $sel_district!="" and $sel_town!="")
{?>
<style>
table thead tr {
    background-color:#d8d6d4;
}
table thead th {
    font-size:12px;
    padding:3px !important;
    padding-left:05px !important;
}
table tbody td {
    font-size:12px;
    padding:2px !important;
    padding-left:05px !important;
}
.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;display: none;}
.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
<script>$(".abc1").show();$("#BtnPdf").prop("disabled", false);</script>
<script>
function AssignRightsDoThis()
{
	var checkboxes = document.getElementsByName('ArrCgId[]');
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
<table width="100%">
    <thead>
        <tr>
            <th  width="4%" style="text-align:center">Sr No.</th>
            <th>College Name</th>
            <th width="08%" style="text-align:center;"><input type="button" style="width:100px;" id="toggle" value="Select All" class="btn btn-primary btn-xs" onClick="AssignRightsDoThis()" /></th>
        </tr>
    </thead>
    <tbody>
<?
        $RouteCgId=get_val("select RouteCgId from RouteMaster where RouteId='$RouteIdd' limit 1","RouteCgId");
        if ($RouteCgId!="") 
        {
            $ArrPrevCgId=array_filter(explode("|",$RouteCgId));
        }
        else
        {
            $SqlAssignedCgId = "select RouteCgId from RouteMaster where RouteStat='1' and EntryStat='E'";
            $ResAssignedCgId=fexecute($SqlAssignedCgId);
            while($GetAssignedCgId=farray_fetch($ResAssignedCgId))
            {
                $AssignedCgId = $GetAssignedCgId['RouteCgId'];
                if ($AssignedCgId!='') 
                {
                    $ExplodeAssignedCgId = array_filter(explode('|', $AssignedCgId));
                    //print_r($ExplodeAssignedCgId);
                    $ImplodeAssignedCgId = implode(',', $ExplodeAssignedCgId);
                    $ArrAssignedCgId[] = $ImplodeAssignedCgId;
                }
            }
            $ArrAssignedCgId= implode(",",$ArrAssignedCgId);
            if ($ArrAssignedCgId) 
            {
                $ColgCondi = " and CgId NOT IN (".$ArrAssignedCgId.")";
            }  
        }
        $Condition="";
        if($sel_faculty!="")
        {
            $Condition=$Condition . " and CfFcId  LIKE '%$sel_faculty%'"; 
        }
        $count=0;
        $SqlFetch="select CgId, CgName from Colleges where CfDivision='$sel_division' and CfDsId='$sel_district' and CfTnId='$sel_town' $Condition $ColgCondi ";
        $ResFetch=fexecute($SqlFetch);
        while($GetRes=farray_fetch($ResFetch))
        {
            extract($GetRes);
            $CountOfQpAnsCollege = get_val("select count(*) as CountOfCgId from ExmQpAnsMaster where CgId='$CgId' and QpAnsMStat='1' and EntryStat='E'","CountOfCgId");
?>
            <tr>
                <td><?echo ++$count;?></td>
                <td><?echo $CgName;?></td>
                <td style="text-align:center">
                    <input name="ArrCgId[]" type="checkbox" value="<?echo $CgId;?>" <? if(in_array($CgId,$ArrPrevCgId)){ echo "checked"; }?>/>
                </td>
                <input name="ArrAllCgId[]" type="hidden" value="<?echo $CgId;?>">
            </tr>
<?
        }
        if($count==0)
        {
?>
            <tr>
                <td colspan="3" style="text-align:center; color:red;">No Records Found...!</td>
                <script>$("#BtnPdf").prop("disabled", true);</script>
            </tr>
<?
        }
        ?>
    </tbody>
</table>
<? } ?>