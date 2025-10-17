<?
$CurrentPg=basename($_SERVER['PHP_SELF']);
if(in_array($CurrentPg,$CondPhpArrr))
{
	$ExmSrNo=GetExmSrNo($ExmId);
	$Key=array_search($CurrentPg,$CondPhpArrr);
	$CondId=$CondIdsArrr[$Key];
    $WrkFlwId=CheckCondWrkFLwId($ExmSrNo,$EmId,$CondId);
    if($WrkFlwId=='')
    {
        die();
    }
}

if(SESSION_CALENDAR=="True")
{
	DataEntryStat($ExmId, $EmId, "1", $CurrentDate, $ExtraParam, "0", "Admission Form Filling Date Is Closed...!");
}

$SqlExamSub="select EsId, EsName from ExamSub where EsType='S' and EsThPr='S' and EsEmId='$EmId' and EntryStat='1'";
$ResExamSub=fexecute($SqlExamSub);
while($GetExamSub=farray_fetch($ResExamSub))
{
    extract($GetExamSub);

    if($EsOpCode=='' or $EsOpCode=='|' or $EsOpCode=='||'){ $EsOpCode='-11'; }

    $ArrOfEsId[]=$EsId;
    $ArrOfEsName[]=$EsName;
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
    <div style="border:0px;">
        <table id="myTable" class="table table-hover">
            <thead>
                <tr>
                    <th width="05%" style="text-align:center;">Sr No.</th>
                    <th width="10%" style="text-align:center;">PR No.</th>
                    <th width="20%" style="text-align:left;">Student Name</th>
                    <th width="45%" style="text-align:left;">Appearing Subject</th>
                    <th width="10%" style="text-align:center;">Status</th>
                    <th width="10%" style="text-align:center;"><input type="button" style="width:100px;" id="toggle" value="Select All" class="btn btn-primary btn-xs" onClick="AssignRightsDoThis()" /></th>
                </tr>
            </thead>
            <tbody>
            <?
            if($_SESSION['CgId'])
            {
               $sel_college=$CgId;
               $Arrsel_college=array($sel_college);
            }else
            {
               $Arrsel_college=array_filter(explode('|',$sel_college));
            }

            //$SqlCtStuWrkFlwElgMaster="select RgNo, FormStat, Extra1 from CtStuWrkFlwElgMaster where ExmId='$ExmId' and EmId='$EmId' and CgId='$sel_college' and WrkFlwId='2' and ElgStat='1' order by RgNo";
            $SqlCtStuWrkFlwElgMaster="select RgNo, FormStat, Extra1,CgId from CtStuWrkFlwElgMaster where ExmId='$ExmId' and EmId='$EmId' and CgId IN ('" . implode($Arrsel_college, "', '") . "')  and WrkFlwId='2' and ElgStat='1' order by RgNo";

            $ResCtStuWrkFlwElgMaster=fexecute($SqlCtStuWrkFlwElgMaster);
			$count=0;
            while($DataCtStuWrkFlwElgMaster=farray_fetch($ResCtStuWrkFlwElgMaster))
            {
                extract($DataCtStuWrkFlwElgMaster);
                $MatchVal="|".$ExmId."=>1|";
                $Queryicrregnforms="select concat(Name,' ',Father,' ',CfLastName) as FullName, FullName as FullNameSsuhs, CfIsProv from icrregnforms where RgNo='$RgNo' and CfCoId='$sel_course' limit 1";
				$ResQueryicrregnforms=fexecute($Queryicrregnforms);
				$DataQueryicrregnforms=farray_fetch($ResQueryicrregnforms);
				$StudName=$DataQueryicrregnforms['FullName'];

                if(PARAM_CONFIG_MODE=='SSUHS'){
                    $StudName=$DataQueryicrregnforms['FullNameSsuhs'];
                }
                
				$CfIsProv=$DataQueryicrregnforms['CfIsProv'];
				$PROV_PRN_IDENTIFIER='';
				
				if(SHOW_PROV_PRN_IDENTIFIER=='True' and $CfIsProv=='Y')
				{
					$PROV_PRN_IDENTIFIER=PROV_PRN_IDENTIFIER;
				}

                unset($ArrOfEfAppearEsId);
                unset($ArrOfEfAppearEsName);
                unset($PipeEfAppearEsName);
                $ArrOfEfAppearEsId=array_filter(array_unique(explode("|",$Extra1)));

                foreach($ArrOfEfAppearEsId as $SingleAppearEsId)
                {
                    if(in_array($SingleAppearEsId,$ArrOfEsId))
                    {
                        $IndexOfEsId=array_search($SingleAppearEsId,$ArrOfEsId);
                        $ArrOfEfAppearEsName[]=$ArrOfEsName[$IndexOfEsId];
                    }

                    $PipeEfAppearEsName=implode(", ",$ArrOfEfAppearEsName);
                }

                $EfStatus="<b><font color='red'>Form Generated</font></b>";
                $DontShow='False';
                if($FormStat=='1')
                {
                    $EfStatus="<b><font color='green'>Form Filled</font></b>";
                    $DontShow='True';
                }
            ?>
                <tr>
                    <td style="text-align:center;"><? echo ++$count; ?></td>
                    <td style="text-align:center;"><? echo $PROV_PRN_IDENTIFIER.$RgNo; ?></td>
                    <td style="text-align:left;"><? echo $StudName; ?></td>
                    <td style="text-align:left;"><? echo $PipeEfAppearEsName; ?></td>
                    <td style="text-align:center;"><? echo $EfStatus; ?></td>
                    <td style="text-align:center;">
                        <? 
                        if($DontShow=='False')
                        {?>
                        <input type="checkbox" name="ApprovStud[]" id="ApprovStud[]" value="<? echo $RgNo; ?>" >
                        <input type="hidden" name="StudentWiseColgDet[<? echo $RgNo; ?>]" id="StudentWiseColgDet[]" value="<? echo $CgId; ?>" >
                        <? } 
                        elseif($DontShow=='True')
                        {?>
                        <input type="checkbox" checked disabled/>
                        <? } ?>
                    </td>
                </tr>
            <?
            }
			if($count==0)
            {
			?>
					<tr>
                        <td style="text-align:center;color:red" colspan="4">No Records Found...!</td>
                        <script>$("#btn_print").prop("disabled", true);</script>
					</tr>
			<?
            }
            ?>
            </tbody>
        </table>
    </div>
</div>