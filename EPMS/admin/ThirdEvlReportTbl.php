<?php
$ExplodeChildEsId=array_filter(explode("|", $AnsChildEsId));
$LastChildEsIdKey= end(array_keys($ExplodeChildEsId));
$EndOfSeq=$ExplodeChildEsId[$LastChildEsIdKey];

//query to fetch answersheet subject details
$SqlSubjectIsAnsMaster="select EsId, EsPSubId from ExamSub where EsEmId='$EmId' and CfEndOfSub='Y' and CfIsAns='1' and EntryStat='1' and EsId='$EndOfSeq' limit 1";
$ResSubjectIsAnsMaster=fexecute($SqlSubjectIsAnsMaster);
while($GetSubjectIsAnsMaster=farray_fetch($ResSubjectIsAnsMaster))
{
	extract($GetSubjectIsAnsMaster);
	$ArrOfIsAns[]=$EsId;
	$ArrOfChildEsId[]=GetChildEsId($EsId);
	$ArrOfEsPSubId[]=$EsPSubId;
}

//query to fetch bundle master
$SqlBundleMaster="select ChildEsId, BundleNo from BundleMaster where ExmId='$ExmId' and EmId='$EmId' and BundleStat='1' and EntryStat='1' and ChildEsId='$AnsChildEsId'";
$ResBundleMaster=fexecute($SqlBundleMaster);
while($GetBundleMaster=farray_fetch($ResBundleMaster))
{
	extract($GetBundleMaster);
	$ArrOfBundleChildEsId[]=$ChildEsId;
	$ArrOfBundleBundleNos[$ChildEsId."_".$BundleNo]=$BundleNo;
}

//query to fetch answersheet data
$SqlAnswersheetMaster="select AnsId, ChildEsId, AnsBNO, AnsExmBarcode, AnsBundleNo from AnsExmPrintMaster where ExmId='$ExmId' and EmId='$EmId' and AnsBundleNo!='0' and AnsBundleStat='1' and AnsStat='1' and EntryStat='1' and ChildEsId='$AnsChildEsId'";
$ResAnswersheetMaster=fexecute($SqlAnswersheetMaster);
while($GetAnswersheetMaster=farray_fetch($ResAnswersheetMaster))
{
	extract($GetAnswersheetMaster);
	$ArrOfBNo[$AnsExmBarcode]=$AnsBNO;
	$ArrOfAnsChildEsId[$AnsExmBarcode]=$ChildEsId;
	$ArrOfBarcode[$ChildEsId."_".$AnsBundleNo."_".$AnsId]=$AnsExmBarcode;
	$ArrOfAnsBundle[$AnsExmBarcode]=$AnsBundleNo;
}

//query to get marks parent table auto increment key to lloup into child table
$SqlMarkMaster="select MarksId, EsId, ChildEsId from CtStuMarkMaster where ExmId='$ExmId' and EmId='$EmId' and ChildEsId='$AnsChildEsId'";
$ResMarkMaster=fexecute($SqlMarkMaster);
while($GetMarkMaster=farray_fetch($ResMarkMaster))
{
	extract($GetMarkMaster);
	$ArrOfMarksId[]=$MarksId;
	$ArrOfEsId[]=$EsId;
	$ArrOfMarksChildEsId[]=$ChildEsId;
}

//query to fetch thrid evaluation eligible students
$SqlMarkEntry="select MarksId, Barcode from CtStuMarkEntry where EvalType='E3' and MarksId IN ( '" . implode($ArrOfMarksId, "', '") . "' )";
$ResMarkEntry=fexecute($SqlMarkEntry);
while($GetMarkEntry=farray_fetch($ResMarkEntry))
{
	extract($GetMarkEntry);
	$ArrOfBarcodesForThirdEval[$MarksId]=$Barcode;
}

foreach($ArrOfChildEsId as $EsIdIndex => $SingleChildEsId)
{
	$Counter=0;
	$MainEsId=$ArrOfEsPSubId[$EsIdIndex];
	?>
	<table id="myTable" width="100%" class="table mytable table-hover table-bordered" style="margin-bottom:10px;font-weight:bold;">
		<tr>
			<th width="50%"><? echo "Subject : ".GetMasterName('ExamSub',$MainEsId); ?></th>
			<th width="50%"><? echo "Subject Details : ".implode("|",GetHeaderName($SingleChildEsId,'','1')); ?></th>
		</tr>
	</table>

	<table id="myTable" width="100%" class="table mytable table-hover table-bordered">
        <tr style="font-weight:bold;">
            <th width="10%" style="text-align:center;">No.</th>
            <th width="10%" style="text-align:center;">Bundle No.</th>
            <th width="80%" style="text-align:left;">Answersheet BNo.</th>
        </tr>
	<?php
	foreach($ArrOfBundleBundleNos as $ChildEsIdBundleCombIndex => $SingleBundleNo)
	{
		unset($ArrOfRecentBundleBarcode);
		if(strpos($ChildEsIdBundleCombIndex,$SingleChildEsId) !== false)
		{
			foreach($ArrOfBarcode as $ChildEsIdBundelAnsIdBarcodeIndex => $SingleBarcode)
			{
				if(strpos($ChildEsIdBundelAnsIdBarcodeIndex,$SingleChildEsId."_".$SingleBundleNo."_") !== false)
				{
					$ArrOfRecentBundleBarcode[]=$SingleBarcode;
				}
			}
		?>
		<tr>
			<td style="text-align:center;"><?php echo ++$Counter; ?></td>
			<td style="text-align:center;"><?php echo $SingleBundleNo; ?></td>
			<td style="text-align:left;"><?php ?><?php foreach($ArrOfRecentBundleBarcode as $SingleBarcode){ if(in_array($SingleBarcode,$ArrOfBarcodesForThirdEval)){ echo $ArrOfBNo[$SingleBarcode].", "; }} ?></td>
		</tr>
		<?php
		}
	}
	?>
	</table>
	<?php
}
?>