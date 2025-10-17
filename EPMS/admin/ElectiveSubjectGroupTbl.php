<?php
$SqlExmWrkFlw="select ElgId, RgNo, Extra1 from CtStuWrkFlwElgMaster where ElgStat=1 and EmId=$EmId and ExmId=$ExmId and CgId=$sel_college and WrkFlwId=3";
$ResExmWrkFlw=fexecute($SqlExmWrkFlw);
while($GetExmWrkFlw=farray_fetch($ResExmWrkFlw))
{
    extract($GetExmWrkFlw);
    //$ArrOfWrkFlw3[]=$RgNo;
}

$SqlAdmWrkFlw="select ElgId, RgNo, Extra1 from CtStuWrkFlwElgMaster where ElgStat=1 and ElgStat=1 and EmId=$EmId and ExmId=$ExmId and CgId=$sel_college and WrkFlwId=2 and RgNo NOT IN ('" . implode($ArrOfWrkFlw3, "', '") . "')";
$ResAdmWrkFlw=fexecute($SqlAdmWrkFlw);
while($GetAdmWrkFlw=farray_fetch($ResAdmWrkFlw))
{
    extract($GetAdmWrkFlw);
    $ArrOfWrkFlw2[$RgNo]=array('ElgId'=>$ElgId,'RgNo'=>$RgNo,'Extra1'=>$Extra1);
    $ArrOfRgNo[]=$RgNo;
}

if(PARAM_CONFIG_MODE=='MUHS' or PARAM_CONFIG_MODE=='SSUHS')
{
    $NameColumns="FullName";
}
elseif(PARAM_CONFIG_MODE=='MGM')
{
	$NameColumns="Name";
}
else
{
	$NameColumns="concat(Name,' ',Father,' ',CfLastName)";
}

$SqlIcr="select $NameColumns as FullName, CfIsProv, RgNo from icrregnforms where RgNo IN ('" . implode($ArrOfRgNo, "', '") . "') and CfCoId='$sel_course'";
$ResIcr=fexecute($SqlIcr);
while($GetIcr=farray_fetch($ResIcr))
{
    extract($GetIcr);
    if(SHOW_PROV_PRN_IDENTIFIER=='True' and $CfIsProv=='Y')
    {
        $PROV_PRN_IDENTIFIER=PROV_PRN_IDENTIFIER;
    }

    $ArrOfIcrData[$RgNo]=array('FullName'=>$FullName,'DisplayRgNo'=>$PROV_PRN_IDENTIFIER.$RgNo);
}

$SqlAdmForms="select AfId, RgNo, AdmEsId, AdmEsOpCode from CtAdmsnForm where EmId=$EmId and ExmId=$ExmId and CgId=$sel_college and RgNo NOT IN ('" . implode($ArrOfWrkFlw3, "', '") . "')";
$ResAdmForms=fexecute($SqlAdmForms);
while($GetAdmForms=farray_fetch($ResAdmForms))
{
    extract($GetAdmForms);
    $AdmElgId=$ArrOfWrkFlw2[$RgNo]['ElgId'];
    $FullName=$ArrOfIcrData[$RgNo]['FullName'];
    $DisplayRgNo=$ArrOfIcrData[$RgNo]['DisplayRgNo'];

    $ArrOfAdmEsOpCode=array_unique(array_filter(explode("|",$AdmEsOpCode)));
    unset($ArrOfAdmEsOpCode[array_search('-11',$ArrOfAdmEsOpCode)]);
    $AdmEsOpCodeDisplay="Group : ".implode(", Group : ",$ArrOfAdmEsOpCode);
    $AdmEsOpCode="|".implode("|",$ArrOfAdmEsOpCode)."|";
    
    $ArrOfAdmForms[$AfId]=array('AfId'=>$AfId,'RgNo'=>$RgNo,'AdmEsId'=>$AdmEsId,'AdmEsOpCodeDisplay'=>$AdmEsOpCodeDisplay,'AdmEsOpCode'=>$AdmEsOpCode,'AdmElgId'=>$AdmElgId,'FullName'=>$FullName,'DisplayRgNo'=>$DisplayRgNo);
}
?>
<script>
function AssignRightsDoThis()
{
	var checkboxes = document.getElementsByName('SelectAllStudent[]');
	var button = document.getElementById('toggle');

	if(button.value == 'Select All'){
		button.value = 'Remove All';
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
<table id="myTable1" class="table table-hover">
    <thead>
        <tr>
            <th width="05%" style="text-align:center">No.</th>
            <th width="05%" style="text-align:center"><input type="button" style="width:100px;" id="toggle" value="Select All" class="btn btn-primary btn-xs" onClick="AssignRightsDoThis()" /></th>
            <th width="10%" style="text-align:center">PR No.</th>
            <th width="30%" style="text-align:left">Candidate Name</th>
            <th width="30%" style="text-align:left">Group Code</th>
            <th width="20%" style="text-align:left">Status</th>
        </tr>
    </thead>
    <?php
    $Counter=1;
    foreach($ArrOfAdmForms as $SingleAdmForms){
        $CheckBoxStat="";
        if(strpos($SingleAdmForms['AdmEsOpCode'], '|'.$EsOpCode.'|') !== false){ $CheckBoxStat="checked";}
    ?>
        <tr>
            <td style="text-align:center"><?php echo $Counter++; ?></td>
            <td style="text-align:center"><input type='checkbox' id="SelectAllStudent[]" name="SelectAllStudent[]" value="<?php echo $SingleAdmForms['AfId']; ?>" <? echo $CheckBoxStat; ?>></td>
            <td style="text-align:center"><?php echo $SingleAdmForms['DisplayRgNo']; ?></td>
            <td style="text-align:left"><?php echo $SingleAdmForms['FullName']; ?></td>
            <td style="text-align:left"><?php echo $SingleAdmForms['AdmEsOpCodeDisplay']; ?></td>
            <td style="text-align:left"><?php echo $Message[$SingleAdmForms['AfId']]; ?></td>
        </tr>
        <input type="hidden" name="HidAfId[]" id="HidAfId[]" value="<?php echo $SingleAdmForms['AfId']; ?>">
        <input type="hidden" name="HidElgId[]" id="HidElgId[]" value="<?php echo $SingleAdmForms['AdmElgId']; ?>">
        <input type="hidden" name="HidAdmEsOpCode[]" id="HidAdmEsOpCode[]" value="<?php echo $SingleAdmForms['AdmEsOpCode']; ?>">
    <?php
    }
    ?>
</table>