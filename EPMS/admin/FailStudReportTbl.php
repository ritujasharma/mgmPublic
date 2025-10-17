<?
$ConditionCgId="";
if($_SESSION['CgId']!=""){
    $CgId=$_SESSION['CgId'];
	$ConditionCgId=" and a.CgId='$CgId'";
}
else
{
	$CgId=$sel_college;
	if($CgId!="")
	{
		$ConditionCgId=" and a.CgId='$CgId'";
	}
}

$SqlSubMaster="select EsId, EsName, EsMaxMarks from ExamSub where EsEmId='$EmId' and EntryStat='1' and EsType='S'";
$ResSubMaster=fexecute($SqlSubMaster);
while($GetSubMaster=farray_fetch($ResSubMaster))
{
    extract($GetSubMaster);
    $ArrOfEsIdss[]=$EsId;
    $ArrOfEsName[]=$EsName;

    if(SHOW_MARKS_MODE=='INTEGER')
    {
        $EsMaxMarks=intval($EsMaxMarks);
    }

    $ArrOfMaxMarks[]=$EsMaxMarks;
}
?>
<table id="myTable" class="table table-hover abc">
    <thead>
        <tr>
            <th style="text-align:center">No.</th>
            <th style="text-align:center">PR No.</th>
            <th style="text-align:center">Seat No.</th>
            <th>Candidate Name</th>
            <th>Failed Subjects</th>
            <th style="text-align:center">Marks Obtained</th>
            <th style="text-align:center">Total Marks</th>
        </tr>
    </thead>
    <tbody>
        <?
		$sql="select a.RgNo, a.FormStat, a.CgId, a.EmId, b.EfRollNo, b.EfAprEsId, b.EfPasEsId from CtStuWrkFlwElgMaster as a inner join ExamForms as b on a.ExmId=b.ExmId and a.EmId=b.EfEmId and a.RgNo=b.EfRgId where a.SnNo='$m_sel_session' and a.ExmId='$ExmId' and a.EmId='$EmId' and a.WrkFlwId='5' and a.ElgStat='1' and EfResult='F' $ConditionCgId order by b.EfRollNo";
        $Result=fexecute($sql);
        while($Data=farray_fetch($Result))
        {
            extract($Data);
            
            $ArrOfAppearEsId=array_filter(array_unique(explode("|",$EfAprEsId)));
            $ArrOfPassedEsId=array_filter(array_unique(explode("|",$EfPasEsId)));
            unset($ArrOfFailedEsId);
            unset($ArrOfFailedEsName);
            unset($ArrOfFailedChildEsId);
            unset($ArrOfObtMarks);
            unset($ArrOfFinalObtMarks);
            unset($ArrOfEsMaxMarks);
            unset($ArrOfFinalMaxMaxks);
            unset($ArrOfObtMarksEsId);

            foreach($ArrOfAppearEsId as $SingleAppearEsId)
            {
                if(!in_array($SingleAppearEsId,$ArrOfPassedEsId))
                {
                    $ArrOfFailedEsId[]=$SingleAppearEsId;
                    $ArrOfFailedChildEsId[]="|".$SingleAppearEsId."|";
                    $IndexOfEsId=array_search($SingleAppearEsId,$ArrOfEsIdss);
                    $ArrOfFailedEsName[]=$ArrOfEsName[$IndexOfEsId];
                    $ArrOfEsMaxMarks[]=$ArrOfMaxMarks[$IndexOfEsId];
                }
            }

            $SqlStudMarks="select ObtMarks, EsId from CtStuMarksMaster where ExmId='$ExmId' and EmId='$EmId' and RgNo='$RgNo' and EsId IN  ( '" . implode($ArrOfFailedEsId, "', '") . "' ) and ChildEsId IN ( '" . implode($ArrOfFailedChildEsId, "', '") . "' )";
            $ResStudMarks=fexecute($SqlStudMarks);
            while($GetStudMarks=farray_fetch($ResStudMarks))
            {
                extract($GetStudMarks);
                if($ObtMarks=="-11.11")
                {
                    $ObtMarks="AB";
                }
                elseif($ObtMarks=="-12")
                {
                    $ObtMarks="NA";
                }

                if(SHOW_MARKS_MODE=='INTEGER' and $ObtMarks!='AB' and $ObtMarks!='NA')
                {
                    $ObtMarks=intval($ObtMarks);
                }
                
                $ArrOfObtMarks[]=$ObtMarks;
                $ArrOfObtMarksEsId[]=$EsId;
            }
           
            foreach($ArrOfFailedEsId as $MyIndex => $SingleFailedEsId1)
            {
                if(in_array($SingleFailedEsId1,$ArrOfObtMarksEsId))
                {
                    $Index2=array_search($SingleFailedEsId1,$ArrOfObtMarksEsId);
                    $ArrOfFinalObtMarks[]=$ArrOfObtMarks[$Index2];
                }
                else 
                {
                    $ArrOfFinalObtMarks[]='NA';
                }
                $ArrOfFinalMaxMaxks[]=$ArrOfEsMaxMarks[$MyIndex];
            }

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
            
        ?>
        <tr>
            <td style="text-align:center;vertical-align:middle;"><?echo ++$Count;?></td>
            <td style="text-align:center;vertical-align:middle;"><? echo $PROV_PRN_IDENTIFIER.$RgNo; ?></td>
            <td style="text-align:center;vertical-align:middle;"><? echo $EfRollNo; ?></td>
            <td style="vertical-align:middle"><? echo $StudName; ?></td>
            <td><? 
                foreach($ArrOfFailedEsName as $SingleFailedEsName)
                {
                    echo $SingleFailedEsName."<br>";
                }
            ?></td>
            <td style="text-align:center"><? 
                foreach($ArrOfFinalObtMarks as $MyIndex2 => $ObtainedMarks)
                {
                    echo $ObtainedMarks."<br>";
                }
            ?></td>
            <td style="text-align:center"><? 
                foreach($ArrOfFinalObtMarks as $MyIndex2 => $ObtainedMarks)
                {
                    echo $ArrOfFinalMaxMaxks[$MyIndex2]."<br>";
                }
            ?></td>
        </tr>
        <? } ?>
    </tbody>
</table>
