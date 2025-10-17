<?php
if($ThfMode=='ApplyThf'){
    $InsEfThfFlag=$ApplyThfId;
    foreach($ArrOfThfForRsp as $SingleRspThfEsId => $SingleRspThfMarks){
        unset($ArrayOfThfChildEsIdToFetchMarks);
        if($SingleRspThfMarks>0){
            foreach($ArrOfRspThfData as $RspThfData){
                $TMainEsId=$RspThfData['MainEsId'];
                
                //here we are taking all the ChildEsId in array to fetch the marks
                if($SingleRspThfEsId==$TMainEsId){
                    // $TEsType=$RspThfData['EsType'];
                    $TApplyThfEsId=$RspThfData['ApplyThfEsId'];
                    // $TEsPassMarks=$RspThfData['EsPassMarks'];
                    //$TEsMaxMarks=$RspThfData['EsMaxMarks'];
                    //$TEsPassPercent=$RspThfData['EsPassPercent'];
                    $ArrayOfThfChildEsIdToFetchMarks[$TApplyThfEsId]=$RspThfData['ChildEsId'];
                }
            }
            
            unset($ArrOfInsEfThfMarks);
            unset($ArrOfAThfMarksId);
            unset($ArrOfAThfPassFailStat);
            unset($ArrOfAThfTPassFailStat);
            unset($ArrOfAThfObtMarks);
            unset($ArrOfAThfTObtMarks);
            unset($ArrOfAThfMaxMarks);
            unset($ArrOfAThfPassMarks);
            unset($ArrOfAThfChildEsId);
            unset($ArrOfAThfObtMarksPercent);
            unset($ArrOfThfObtMarksNeedToPassInPercent1);
            unset($ArrOfThfObtMarksNeedToPassInPercent2);
            $ConsiderFromThis=false;

            //code to fetch the marks of all ChildEsId where the THF is needs to be given
                $SqlMarksData="select MarksId as AThfMarksId, PassFailStat as AThfPassFailStat, TPassFailStat as AThfTPassFailStat, ObtMarks as AThfObtMarks, TObtMarks as AThfTObtMarks, MaxMarks as AThfMaxMarks, PassMarks as AThfPassMarks, ChildEsId as AThfChildEsId from CtStuMarksMaster where RgNo='$EfRgId' and EmId=$EmId and ExmId=$ExmId and EsId=$SingleRspThfEsId and ChildEsId IN ( '" . implode($ArrayOfThfChildEsIdToFetchMarks, "', '") . "' )";
                $ResMarksData=fexecute($SqlMarksData);
                while($GetMarksData=farray_fetch($ResMarksData)){
                extract($GetMarksData);
                $ArrOfAThfMarksId[$AThfMarksId]=$AThfMarksId;
                $ArrOfAThfPassFailStat[$AThfMarksId]=$AThfPassFailStat;
                $ArrOfAThfTPassFailStat[$AThfMarksId]=$AThfTPassFailStat;
                $ArrOfAThfObtMarks[$AThfMarksId]=$AThfObtMarks;
                $ArrOfAThfTObtMarks[$AThfMarksId]=$AThfTObtMarks;
                $ArrOfAThfMaxMarks[$AThfMarksId]=$AThfMaxMarks;
                $ArrOfAThfPassMarks[$AThfMarksId]=$AThfPassMarks;
                $ArrOfAThfChildEsId[$AThfMarksId]=$AThfChildEsId;
                $ArrOfAThfObtMarksPercent[$AThfMarksId]=(100*$AThfObtMarks)/$AThfMaxMarks;

                //if candidate is failed, then give priority to failed record
                if($AThfPassFailStat==0){
                    $ConsiderFromThis=true;
                    $ArrOfThfObtMarksNeedToPassInPercent1[$AThfMarksId]=100-((100*$AThfObtMarks)/$AThfMaxMarks);
                }else{
                    $ArrOfThfObtMarksNeedToPassInPercent2[$AThfMarksId]=100-((100*$AThfObtMarks)/$AThfMaxMarks);
                }
            }

            //code to finalize where THF should be given. It should be given where passing marks required are higher
            if($ConsiderFromThis){
                $MaxMarksNeed=max($ArrOfThfObtMarksNeedToPassInPercent1);
                $IndexToUpdateThf=array_search($MaxMarksNeed,$ArrOfThfObtMarksNeedToPassInPercent1);
            }elseif(!$ConsiderFromThis){
                $MaxMarksNeed=max($ArrOfThfObtMarksNeedToPassInPercent2);
                $IndexToUpdateThf=array_search($MaxMarksNeed,$ArrOfThfObtMarksNeedToPassInPercent2);
            }

            //marks to update after applying thf
            $ArrOfInsEfThfMarks[]=$MarksGivenToThf=$SingleRspThfMarks;
            $MarksAfterThf=$ArrOfAThfObtMarks[$IndexToUpdateThf]+$MarksGivenToThf;
            $PassMarksAfterThf=$ArrOfAThfPassMarks[$IndexToUpdateThf];
            $MaxMarksAfterThf=$ArrOfAThfMaxMarks[$IndexToUpdateThf];

            $PassFailStatAfterThf=0;
            if($PassMarksAfterThf<=$MarksAfterThf){
                $PassFailStatAfterThf=1;
            }

            if($MaxMarksAfterThf>=$MarksAfterThf){
                $SqlUpdateThfMarksMaster="update CtStuMarksMaster set ThfMarks='$SingleRspThfMarks', PassFailStat='$PassFailStatAfterThf', TPassFailStat='$PassFailStatAfterThf', ObtMarks='$MarksAfterThf', TObtMarks='$MarksAfterThf' where MarksId='$IndexToUpdateThf' limit 1";
                $ResUpdateThfMarksMaster=fexecute($SqlUpdateThfMarksMaster);
                $ThfEndOfSeq=array_search($ArrOfAThfChildEsId[$IndexToUpdateThf],$ArrayOfThfChildEsIdToFetchMarks);
                MarksCalculation($SnNo,$SnSrNo,$ExmId,$ExmSrNo,$EmId,$SingleRspThfEsId,$ThfEndOfSeq,$ArrOfAThfChildEsId[$IndexToUpdateThf],$EfRgId,$AfId,$EfId,$EfCgId,$CurrentTime,'',$GroupMasters,'U',$ArrayOfSubIntExtId);
                $UndoThfMarks[]=array('AutoMarksId'=>$IndexToUpdateThf,'EsId'=>$SingleRspThfEsId,'EndOfSeq'=>$ThfEndOfSeq,'ChildEsId'=>$ArrOfAThfChildEsId[$IndexToUpdateThf],'ObtMarksWithoutThf'=>$ArrOfAThfObtMarks[$IndexToUpdateThf],'PassMarks'=>$PassMarksAfterThf,'ThfMarks'=>$SingleRspThfMarks,'OldPassFailStat'=>$ArrOfAThfTPassFailStat[$IndexToUpdateThf]);
            }
        }
    }

    $InsEfThfMarks=array_sum($ArrOfInsEfThfMarks);
}
elseif($ThfMode=='RemoveThf')
{
    $InsEfThfFlag=0;
    $InsEfThfMarks=0;
    // foreach($UndoThfMarks as $SingleUndoMarks)
    // {
    //     $ThfObtMarks=$SingleUndoMarks['ObtMarksWithoutThf'];
    //     $ThfMarksId=$SingleUndoMarks['AutoMarksId'];
    //     $ThfMainEsId=$SingleUndoMarks['EsId'];
    //     $ThfEndOfSeq=$SingleUndoMarks['EndOfSeq'];
    //     $ThfChildEsId=$SingleUndoMarks['ChildEsId'];
    //     $SingleRspThfMarks=$SingleUndoMarks['ThfMarks'];
    //     $SingleRspThfPassMarks=$SingleUndoMarks['PassMarks'];
    //     $ThfUndoPassFailStat=$SingleUndoMarks['OldPassFailStat'];

    //     echo "<br>".$SqlUpdateThfMarksMaster="update CtStuMarksMaster set ObtMarks=$ThfObtMarks, TObtMarks='$ThfObtMarks', ThfMarks='0', PassFailStat=$ThfUndoPassFailStat, TPassFailStat=$ThfUndoPassFailStat where MarksId='$ThfMarksId' limit 1";
    //     $ResUpdateThfMarksMaster=fexecute($SqlUpdateThfMarksMaster);
        
    //     MarksCalculation($SnNo,$SnSrNo,$ExmId,$ExmSrNo,$EmId,$ThfMainEsId,$ThfEndOfSeq,$ThfChildEsId,$EfRgId,$AfId,$EfId,$EfCgId,$CurrentTime,'',$GroupMasters,'U',$ArrayOfSubIntExtId);
    // }

    $UpdStuMarks="Update CtStuMarksMaster set ObtMarks=PObtMarks, PassFailStat=PPassFailStat, TObtMarks=PObtMarks, TPassFailStat=PPassFailStat, TGrace=0, Grace=0, SGrace=0, EarnedCredit=0, ThfMarks=0 where RgNo='$EfRgId' and EmId='$EmId' and ExmId='$ExmId'";
    $ResUpdStuMarks=fexecute($UpdStuMarks);
}
?>