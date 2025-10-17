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
	DataEntryStat($ExmId, $EmId, "12", $CurrentDate, $ExtraParam, "0", "Exam Form Generation Approval Date Is Closed...!");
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
<div id="abc">
    <div class="col-md-12 col-md-offset-0 table-responsive" style="border:0px;">
        <table id="myTable" class="table table-hover">
            <thead>
                <tr>
                    <th width="05%" style="text-align:center;">Sr. No.</th>
                    <th width="10%" style="text-align:center;">PR No.</th>
                    <th width="25%" style="text-align:left;">Student Name</th>
                    <th width="40%" style="text-align:left;">Subject Details</th>
                    <th width="10%" style="text-align:center;">Exam Form Status</th>
                    <th width="10%" style="text-align:center;"><input type="button" style="width:100px;" id="toggle" value="Select All" class="btn btn-primary btn-xs" onClick="AssignRightsDoThis()" /></th>
                </tr>
            </thead>
            <tbody>
            <?
            if($_SESSION['CgId'])
            {
               $sel_college=$CgId;
            }
            
            $ArrOfAllColleges=array_filter(explode("|",$sel_college));

            $SqlExamSub="select EsId, EsName from ExamSub where EsEmId=$EmId and EsType='S' and EntryStat=1";
            $ResExamSub=fexecute($SqlExamSub);
            while($GetExamSub=farray_fetch($ResExamSub)){
                extract($GetExamSub);
                $ArrOfSubjectMaster[$EsId]=$EsName;
            }

            $SqlExmForm="select RgNo, FormStat from CtStuWrkFlwElgMaster where ElgStat=1 and ExmId='$ExmId' and EmId='$EmId' and CgId IN ('" . implode($ArrOfAllColleges, "', '") . "') and WrkFlwId='3'";
            $ResExmForm=fexecute($SqlExmForm);
            while($GetExmForm=farray_fetch($ResExmForm))
            {
                extract($GetExmForm);
                $ArrOfEfRgId[]=$RgNo;
                if($FormStat==1){
                    $ArrOfEfRgIdFilled[]=$RgNo;
                }
            }

            echo $SqlCtStuWrkFlwElgMaster="select a.Extra1, a.RgNo, b.AfId, b.EfApprovStat from CtStuWrkFlwElgMaster as a inner join CtAdmsnForm as b on a.RgNo=b.RgNo and a.EmId=b.EmId and a.AfId=b.AfId where a.WrkFlwId='2' and a.ExmId='$ExmId' and a.EmId='$EmId' and a.CgId IN ('" . implode($ArrOfAllColleges, "', '") . "') and a.AfId!='0' and ElgStat='1' order by a.CgId";
            $ResCtStuWrkFlwElgMaster=fexecute($SqlCtStuWrkFlwElgMaster);
			$count=0;
            while($DataCtStuWrkFlwElgMaster=farray_fetch($ResCtStuWrkFlwElgMaster))
            {
                extract($DataCtStuWrkFlwElgMaster);
                $MatchVal="|".$ExmId."=>1|";
                $Queryicrregnforms="select concat(Name,' ',Father,' ',CfLastName) as FullName,CfIsProv from icrregnforms where RgNo='$RgNo' and CfCoId='$sel_course' limit 1";
				$ResQueryicrregnforms=fexecute($Queryicrregnforms);
				$DataQueryicrregnforms=farray_fetch($ResQueryicrregnforms);
				$StudName=$DataQueryicrregnforms['FullName'];
				$CfIsProv=$DataQueryicrregnforms['CfIsProv'];
				$PROV_PRN_IDENTIFIER='';
				
				if(SHOW_PROV_PRN_IDENTIFIER=='True' and $CfIsProv=='Y')
				{
					$PROV_PRN_IDENTIFIER=PROV_PRN_IDENTIFIER;
				}

                $EfStatus='Not Generated';
                $DontShow='False';
                if(in_array($RgNo,$ArrOfEfRgId))
                {
                    $EfStatus='Generated';
                    $DontShow='True';

                    if(in_array($RgNo,$ArrOfEfRgIdFilled)){
                        $EfStatus='Generated & Filled';
                    }
                }
                $SubCounter=0;
                $ArrOfStudSubjects=array_unique(array_filter(explode("|",$Extra1)));
            ?>
                <tr>
                    <td style="text-align:center;"><? echo ++$count; ?></td>
                    <td style="text-align:center;"><? echo $PROV_PRN_IDENTIFIER.$RgNo; ?></td>
                    <td style="text-align:left;"><? echo $StudName; ?></td>
                    <td style="text-align:left;"><? foreach($ArrOfStudSubjects as $SingleSubject){ echo "<font color='red'>".++$SubCounter.")</font> ".$ArrOfSubjectMaster[$SingleSubject].", "; } ?></td>
                    <td style="text-align:center;"><? echo $EfStatus; ?></td>
                    <td style="text-align:center;">
                        <? 
                        if($DontShow=='False')
                        {?>
                        <input type="checkbox" name="ApprovStud[]" id="ApprovStud[]" value="<? echo $AfId; ?>" <? if(strpos($EfApprovStat,$MatchVal) !== false){?> Checked <?}?> />
                        <? } 
                        elseif($DontShow=='True')
                        {?>
                        <input type="checkbox" <? if(strpos($EfApprovStat,$MatchVal) !== false){?> Checked <?}?> disabled/>
                        <? } ?>
                    </td>
                    <? if($DontShow=='False'){?>
                    <input type="hidden" name="AllStudData[]" id="AllStudData[]" value="<? echo $AfId; ?>" >
                    <input type="hidden" name="AllStudRgId[]" id="AllStudRgId[]" value="<? echo $RgNo; ?>" >
                    <input type="hidden" name="AllOldChkBx[]" id="AllOldChkBx[]" value="<? echo $TutionFees; ?>" >
                    <input type="hidden" name="AllEfApprovStat[]" id="AllEfApprovStat[]" value="<? echo $EfApprovStat; ?>" >
                    <? } ?>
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