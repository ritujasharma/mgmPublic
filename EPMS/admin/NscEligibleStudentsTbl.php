<?
$ConditionCgId="";
if($_SESSION['CgId']!=""){
    $CgId=$_SESSION['CgId'];
	$ConditionCgId=" and EfCgId='$CgId'";
}
else
{
	$CgId=$sel_college;
	if($CgId!="")
	{
		$ConditionCgId=" and EfCgId='$CgId'";
	}
}
?>
<table id="myTable" class="table table-hover abc">
    <thead>
        <tr>
            <th style="text-align:center" width="10%">No.</th>
            <th style="text-align:center" width="10%">PR No.</th>
            <th style="text-align:center" width="10%">Seat No.</th>
            <th style="text-align:left" width="60%">Candidate Name</th>
            <th style="text-align:center" width="10%">Action</th>
        </tr>
    </thead>
    <tbody>
        <?
		$Sql="select EfId, EfRollNo, EfRgId, EfSpFlag from ExamForms where ExmId='$ExmId' and EfEmId='$EmId' $ConditionCgId order by EfRollNo";
        $Result=fexecute($Sql);
        while($Data=farray_fetch($Result))
        {
            extract($Data);
            $Queryicrregnforms="select concat(Name,' ',Father,' ',CfLastName) as FullName, CfIsProv from icrregnforms where RgNo='$EfRgId' and CfCoId='$sel_course' limit 1";
            $ResQueryicrregnforms=fexecute($Queryicrregnforms);
            $DataQueryicrregnforms=farray_fetch($ResQueryicrregnforms);
            $StudName=$DataQueryicrregnforms['FullName'];
            $CfIsProv=$DataQueryicrregnforms['CfIsProv'];
            $PROV_PRN_IDENTIFIER='';
            
            if(SHOW_PROV_PRN_IDENTIFIER=='True' and $CfIsProv=='Y')
            {
                $PROV_PRN_IDENTIFIER=PROV_PRN_IDENTIFIER;
            }
        ?>
        <tr>
            <td style="text-align:center"><?echo ++$Count;?></td>
            <td style="text-align:center"><? echo $PROV_PRN_IDENTIFIER.$EfRgId; ?></td>
            <td style="text-align:center"><? echo $EfRollNo; ?></td>
            <td style="text-align:left"><? echo $StudName; ?></td>
            <td style="text-align:center;">
						<input type="checkbox" name="ApprovNscStud[]" id="ApprovNscStud[]" value="<? echo $EfId; ?>" <? if(strpos($EfSpFlag, '|NCC|') !== false){?> Checked <?}?> />
			</td>
            <input type="hidden" name="AllEfId[]" id="AllEfId[]" value="<? echo $EfId; ?>">
            <input type="hidden" name="AllEfSpFlag[]" id="AllEfSpFlag[]" value="<? echo $EfSpFlag; ?>">
            <?
            if(strpos($EfSpFlag, '|NCC|') !== false)
            {
            ?>
            <input type="hidden" name="NccEfId[]" id="NccEfId[]" value="<? echo $EfId; ?>">
            <?
            }
            ?>
        </tr>
        <? } ?>
    </tbody>
</table>
