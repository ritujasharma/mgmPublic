<?
if($IsStudFailed=="Yes" and $DontAllowForPassingGrace=="No")
{
    unset($NeedGraceGivenToMarksId);
    unset($NeedGraceGivenToSubEsType);
    unset($NeedGraceGivenToSubEsId);
    unset($NeedGraceGivenToChildEsId);
    unset($NeedGraceValueToChildEsId);
    unset($NeedGraceValueToMarksObt);
    unset($NeedGraceValueToEsPSubId);
    unset($NeedGraceType);
    unset($ArrayOfData);

    $NotEligibleForGrace="No";
    foreach($ArrOfAllMarks as $AllMarksGrace1)
    {
        $ArrOfAllMarksBunch=explode("*",$AllMarksGrace1);
        $RMarksType=$ArrOfAllMarksBunch[1];
        $RMarksId=$ArrOfAllMarksBunch[2];
        $RMarksEsId=$ArrOfAllMarksBunch[3];
        $RMarksChildEsId=$ArrOfAllMarksBunch[4];
        $RMarksOG=$RMarksObt=$ArrOfAllMarksBunch[5];
        $RMarksMax=$ArrOfAllMarksBunch[6];
        $RMarksPas=$ArrOfAllMarksBunch[7];
        $RMarksPasFailStat=$ArrOfAllMarksBunch[8];
        $RMarksExmId=$ArrOfAllMarksBunch[9];
        $RMarksEsThPr=$ArrOfAllMarksBunch[10];
        $RMarksChildEsThPr=$ArrOfAllMarksBunch[13];
        $RMarksChildSeq=$ArrOfAllMarksBunch[14];
        $RMarksEsPSubId=$ArrOfAllMarksBunch[15];
        $ReuseGrace=0;

        if($RMarksPasFailStat=='0')
        {
            if(!in_array($RMarksEsPSubId,$CustomFailEsId) and $RMarksExmId==$ExmId){
               $SqlUpdate="update CtStuMarksMaster set PassFailStat=0, PPassFailStat=0, TPassFailStat=0 where RgNo='$EfRgId' and EmId=$EmId and ExmId=$ExmId and EsId=$RMarksEsPSubId and ChildEsId='|$RMarksEsPSubId|' limit 1";
                $ResUpdate=fexecute($SqlUpdate);
            }

            foreach($NeedGraceGivenToChildEsId as $MyIndex => $SingleGraceGivenChildEsId)
            {
				//for subject part, head, paper, section & subsection level
                if($RMarksType!='G')
                {
                    if(strpos($SingleGraceGivenChildEsId, $RMarksChildEsId) !== false and $GraceGivenToSubEsType[$MyIndex]!='G')
                    {
                        $ReuseGrace=$ReuseGrace+$NeedGraceValueToChildEsId[$MyIndex];
                    }

                    if($RMarksType=='S' and in_array('G',$NeedGraceGivenToSubEsType) and strpos($SingleGraceGivenChildEsId, $RMarksChildEsId) !== false)
                    {
                        $ReuseGrace=$ReuseGrace+$NeedGraceValueToChildEsId[$MyIndex];
                    }
                }
				//for group level
                elseif($RMarksType=='G')
                {
                    $ArrExplodeGroupHeads=array_filter(explode("&",$RMarksChildEsId));
                    foreach($ArrExplodeGroupHeads as $AbcIndex => $SingleExplodeGroupHeads)
                    {
                        if(strpos($SingleGraceGivenChildEsId, $SingleExplodeGroupHeads) !== false and $NeedGraceGivenToSubEsType[$MyIndex]!='G')
                        {
                            $ReuseGrace=$ReuseGrace+$NeedGraceValueToChildEsId[$MyIndex];
                        }
                    }
                }
            }
            $RMarksObt=$RMarksObt+$ReuseGrace;
        }
        
        if($RMarksPasFailStat=='0' and $RMarksObt<$RMarksPas and $NotEligibleForGrace=='No' and $RMarksExmId==$ExmId)
        {
            foreach($ArrValGraceLogic as $GraceIndex1 => $ValGraceLogic)
            {
                $MinGraceLogic=$ArrMinGraceLogic[$GraceIndex1];
                $MaxGraceLogic=$ArrMaxGraceLogic[$GraceIndex1];

                if($RMarksMax>=$MinGraceLogic and $RMarksMax<=$MaxGraceLogic)
                {
                    $AllowedGraceAtHead=$ValGraceLogic;
                }
            }

            $GraceNeeded=$RMarksPas-$RMarksObt;
            if($GraceNeeded>0)
            {
                ++$CountOfHeadsToWhichGraceIsGiven;
                $NeedGraceGivenToMarksId[]=$RMarksId;
                $NeedGraceGivenToSubEsType[]=$RMarksType;
                $NeedGraceGivenToSubEsId[]=$RMarksEsId;
                $NeedGraceGivenToChildEsId[]=$RMarksChildEsId;
                $NeedGraceValueToChildEsId[]=$GraceNeeded;
                $NeedGraceValueToMarksObt[]=$RMarksObt;
                $NeedGraceValueToEsPSubId[]=$RMarksEsPSubId;
                $NeedGraceType[]='G';

                $Data=array(
                    "MarksReqAtChildEsId"=>$RMarksChildEsId,
                    "MarksReqToPass"=>$GraceNeeded);
                $ArrayOfData[]=$Data;
            }
        }
        elseif($RMarksPasFailStat=='0' and $RMarksExmId!=$ExmId)
        {
            $NotEligibleForGrace="Yes";
        }
    }

    // echo "<br> RgNo : ".$EfRgId;
    // echo "<br>";
    // print_r($NeedGraceGivenToChildEsId);
    // echo "<br>";
    // print_r($NeedGraceValueToChildEsId);
    // echo "<br> Total Grace Req. ".array_sum($NeedGraceValueToChildEsId);
    // echo "<br> ------------------------------------------------------------------------ <br>";
    $EfGraceReq=array_sum($NeedGraceValueToChildEsId);
    $JsonMarksNeed=json_encode(array("MarksNeedToPass" => $ArrayOfData), JSON_PRETTY_PRINT);
    change_log($login_id,$JsonMarksNeed,$EfId,'RspMarksNeed');
}
?>