<?
$CurrentPg=basename($_SERVER['PHP_SELF']);
if(in_array($CurrentPg,$CondPhpArrr))
{
	$ExmSrNo=GetExmSrNo($ExmId);
	$Key=array_search($CurrentPg,$CondPhpArrr);
	$CondId=$CondIdsArrr[$Key];
	$WrkFlwId=CheckCondWrkFLwId($ExmSrNo,$EmId,$CondId);
}
if(SESSION_CALENDAR=="True")
{
	DataEntryStat($ExmId, $EmId, "9", $CurrentDate, $ExtraParam, "0", "Thesis Approval Date Is Closed...!");
}
?>
<script>
function AssignRightsDoThis()
{
	var checkboxes = document.getElementsByName('ApprovStud[]');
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
<div class="col-md-12" id="abc">
    <div class="col-md-12 col-md-offset-0 table-responsive" style="border:0px;">
        <table id="myTable" class="table table-hover">
            <thead>
                <tr>
                    <th width="05%" style="text-align:center;">Sr. No.</th>
                    <th width="20%" style="text-align:center;">PR No.</th>
                    <th width="65%">Student Name</th>
                    <th width="25%" style="text-align:center;"><input type="button" style="width:100px;" id="toggle" value="Select All" class="btn btn-primary btn-xs" onClick="AssignRightsDoThis()" /></th>
                </tr>
            </thead>
            <tbody>
            <?
            if($_SESSION['CgId'])
            {
               $sel_college=$CgId;
            }
			
			$SqlCtStuWrkFlwElgMaster="select RgNo, AfId from CtStuWrkFlwElgMaster where WrkFlwId='$WrkFlwId' and ExmId='$ExmId' and EmId='$EmId' and CgId='$sel_college' and AfId!=0 and ElgStat='1'";
            $ResCtStuWrkFlwElgMaster=fexecute($SqlCtStuWrkFlwElgMaster);
			$count=0;
            while($DataCtStuWrkFlwElgMaster=farray_fetch($ResCtStuWrkFlwElgMaster))
            {
                extract($DataCtStuWrkFlwElgMaster);
                $Queryicrregnforms="select concat(Name,' ',Father,' ',CfLastName) as FullName, CfIsProv from icrregnforms where RgNo='$RgNo' and CfCoId='$sel_course' limit 1";
                $ResQueryicrregnforms=fexecute($Queryicrregnforms);
                $DataQueryicrregnforms=farray_fetch($ResQueryicrregnforms);
                $StudName=$DataQueryicrregnforms['FullName'];
                $CfIsProv=$DataQueryicrregnforms['CfIsProv'];
                $PROV_PRN_IDENTIFIER='';
                
                if(SHOW_PROV_PRN_IDENTIFIER=='True' and $CfIsProv=='Y')
                {
                    $PROV_PRN_IDENTIFIER=PROV_PRN_IDENTIFIER;
                }

				$ThesisStat=get_val("select ThesisStat from CtAdmsnForm where EmId='$EmId' and RgNo='$RgNo' limit 1","ThesisStat");
            ?>
                <tr>
                    <td style="text-align:center;"><? echo ++$count; ?></td>
                    <td style="text-align:center;"><? echo $PROV_PRN_IDENTIFIER.$RgNo; ?></td>
                    <td><? echo $StudName; ?></td>
                    <td style="text-align:center;">
                        <input type="checkbox" name="ApprovStud[]" id="ApprovStud[]" value="<? echo $AfId; ?>" <? if($ThesisStat==1){?> Checked <?}?> />
                    </td>
                    <input type="hidden" name="AllStudData[]" id="AllStudData[]" value="<? echo $AfId; ?>" >
					<input type="hidden" name="AllStudRgId[]" id="AllStudRgId[]" value="<? echo $RgNo; ?>" >
					<input type="hidden" name="AllOldChkBx[]" id="AllOldChkBx[]" value="<? echo $ThesisStat; ?>" >
                </tr>
            <?
            }
			if($count==0)
            {
			?>
					<tr>
						<td style="text-align:center;color:red" colspan="4">No Records Found...!</td>
					</tr>
			<?
            }
            ?>
            </tbody>
        </table>
    </div>
</div>