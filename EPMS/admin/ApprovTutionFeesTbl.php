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
	DataEntryStat($ExmId, $EmId, "10", $CurrentDate, $ExtraParam, "0", "Tution Fees Approval Date Is Closed...!");
}

$TotStudCount=0;
$TotStudCountPaid=0;
$TotStudCountPending=0;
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
		<table id="myTable" class="table table-hover" style="margin-bottom:20px;">
			<thead>
				<tr>
					<th width="33%" style="text-align:left;">Total Student Count : <span id="TotStudCount"></span></th>
                    <th width="33%" style="text-align:left;">Fees Paid Student Count : <span id="TotStudCountPaid"></span></th>
                    <th width="33%" style="text-align:left;">Fees Pending Student Count : <span id="TotStudCountPending"></span></th>
				</tr>
			</thead>
		</table>
        <table id="myTable" class="table table-hover">
            <thead>
                <tr>
                    <th width="05%" style="text-align:center;">Sr. No.</th>
                    <th width="20%" style="text-align:center;">PR No.</th>
                    <th width="65%" style="text-align:left;">Student Name</th>
                    <th width="25%" style="text-align:center;"><input type="button" style="width:100px;" id="toggle" value="Select All" class="btn btn-primary btn-xs" onClick="AssignRightsDoThis()" /></th>
                </tr>
            </thead>
            <tbody>
            <?
            if($_SESSION['CgId'])
            {
               $sel_college=$CgId;
            }
			
            $SqlCtStuWrkFlwElgMaster="select a.RgNo, a.AfId, b.TutionFees from CtStuWrkFlwElgMaster as a inner join CtAdmsnForm as b on a.AfId=b.AfId and a.RgNo=b.RgNo and a.EmId=b.EmId and a.CgId=b.CgId where a.WrkFlwId='$WrkFlwId' and a.ExmId='$ExmId' and b.ExmSrNo<=$ExmSrNo and a.EmId='$EmId' and a.CgId='$sel_college' and a.AfId!=0 and a.ElgStat='1'";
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
				
				$TotStudCount++;
				if($TutionFees==1)
				{
					$TotStudCountPaid++;
				}
				else
				{
					$TotStudCountPending++;
				}
            ?>
                <tr>
                    <td style="text-align:center;"><? echo ++$count; ?></td>
                    <td style="text-align:center;"><? echo $PROV_PRN_IDENTIFIER.$RgNo; ?></td>
                    <td style="text-align:left;"><? echo $StudName; ?></td>
                    <td style="text-align:center;">
                        <input type="checkbox" name="ApprovStud[]" id="ApprovStud[]" value="<? echo $AfId; ?>" <? if($TutionFees==1){?> Checked <?}?> />
                    </td>
                    <input type="hidden" name="AllStudData[]" id="AllStudData[]" value="<? echo $AfId; ?>" >
                    <input type="hidden" name="AllStudRgId[]" id="AllStudRgId[]" value="<? echo $RgNo; ?>" >
                    <input type="hidden" name="AllOldChkBx[]" id="AllOldChkBx[]" value="<? echo $TutionFees; ?>" >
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
<script>
	$("#TotStudCount").html("<?php echo $TotStudCount; ?>");
	$("#TotStudCountPaid").html("<?php echo $TotStudCountPaid; ?>");
	$("#TotStudCountPending").html("<?php echo $TotStudCountPending; ?>");
</script>