<?
// To Get Attendance Subject Id from CtStuCondElgEntry...
$SqlCtStuCondElgMaster="select ElgId from CtStuCondElgMaster where SnNo='$SnNo' and ExmId='$ExmId' and EmId='$EmId'";
$ResCtStuCondElgMaster=fexecute($SqlCtStuCondElgMaster);
while($DataCtStuCondElgMaster=farray_fetch($ResCtStuCondElgMaster))
{
    $ArrElgId[]=$DataCtStuCondElgMaster['ElgId'];
}

$AtndEsId=get_val("select Extra1 from CtStuCondElgEntry where ElgId in ( '" . implode($ArrElgId, "', '") . "' ) and  CondId='2' and AfId='$AfId' and RgNo='$EfRgId' and ElgStat='1' order by Id desc limit 1","Extra1");
if($AtndEsId=="")
{
    $AtndEsId=get_val("select AtndEsId from CtAdmsnForm where AfId='$AfId' and RgNo='$EfRgId' limit 1","AtndEsId");
}
else
{
    // AtndEsId From CtAdmsnForm...
    $AdmAtndEsId=get_val("select AtndEsId from CtAdmsnForm where AfId='$AfId' and RgNo='$EfRgId' limit 1","AtndEsId");
    $ArrAdmAtndEsId=array_filter(explode("|",$AdmAtndEsId));
    $ArrAtndEsId=array_filter(explode("|",$AtndEsId));

    $FinalArrAtndEsId=array_diff($ArrAdmAtndEsId,$ArrAtndEsId);
    $AtndEsId="";
    if(!empty($FinalArrAtndEsId))
    {
        $AtndEsId="|".implode("|",$FinalArrAtndEsId)."|";
    }
}

// To Get Exam Subject Id...
$ExmEsId="";
$PassExmSrNo=$ExmSrNo;
if(!empty($FailedSubEsIdArr))
{
    $ExmEsId="|".implode("|",$FailedSubEsIdArr)."|";
    $PassExmSrNo=0;
}

// Update Attempt Count For This Exam...
$UpdAtmptCnt="update CtAdmsnForm set AtmptCnt=AtmptCnt+1, AtmptExmSrNo='$ExmSrNo' where AfId='$AfId' and RgNo='$EfRgId' and AtmptExmSrNo<$ExmSrNo limit 1";
$ResUpdAtmptCnt=fexecute($UpdAtmptCnt);

// Update CtAdmsnForm Record Of Student (Attendance Subject Id, Exam Subject Id)
$UpdCtAdmsnForm="update CtAdmsnForm set AtndEsId='$AtndEsId', ExmEsId='$ExmEsId', PassFailStat='$AfResult', PassExmSrNo='$PassExmSrNo' where AfId='$AfId' and RgNo='$EfRgId' limit 1";
$ResUpdCtAdmsnForm=fexecute($UpdCtAdmsnForm);
if(!empty($FailedSubEsIdArr))
{
    $EfAprEsId=array_filter(explode("|",$EfAprEsId));
    $EfPasEsId=array_diff($EfAprEsId, $FailedSubEsIdArr);
    if(!empty($EfPasEsId))
    {
        $EfPasEsId="|".implode("|",$EfPasEsId)."|";
    }
    else
    {
        $EfPasEsId="";
    }
}
elseif(empty($FailedSubEsIdArr))
{
    $EfPasEsId=$EfAprEsId;
}

// Update ExamForms Record Of Student (Obtained Marks, Status, Percentage, Grace if Applied)
date_default_timezone_set('Asia/Kolkata');
$ResProTime=date('Y-m-d h:i:sa');

if($EfRuleRem=='|OR2|')
{
    $PercentCalcMarks=$EfObtMarks+$UsedBalance;
    $Percent=($PercentCalcMarks/$EmMaxTot) * 100;
}
else 
{
    $Percent=($EfObtMarks/$EmMaxTot) * 100;
}

$EfRuleRemFinal='';
if($EfRuleRem!='0' and $EfRuleRemNsc!='0')
{
    $EfRuleRemFinal=$EfRuleRem.$EfRuleRemNsc;
}
elseif($EfRuleRem!='0'  and $EfRuleRemNsc=='0')
{
    $EfRuleRemFinal=$EfRuleRem;
}
elseif($EfRuleRem=='0'  and $EfRuleRemNsc!='0')
{
    $EfRuleRemFinal="|".$EfRuleRemNsc;
}
$EfPC=number_format($Percent, 2);
$UpdTotMarks="update ExamForms set EfRemark='$AbsentSubCount', EfFailEsCount='$FailedSubCountAfterRp', EfObtMarks='$EfObtMarks', EfResult='$EfResult', EfPC='$EfPC', ResProTime='$ResProTime', ResProStat='1', EfPasEsId='$EfPasEsId', EfGP_CR='$TotalObtCG', EfCredits='$TotalCredits', EfSGPI='$EfSGPI', EfCGPA='$EfCGPA', EfGrdPts='$EfGrdPts', EfRuleRem='$EfRuleRemFinal', EfThfFlag='$ThfId', EfSubGrace='$EfSubGrace' $GraceCondition where EfId='$EfId' and AfId='$AfId' and EfRgId='$EfRgId' limit 1";
$ResTotMarks=fexecute($UpdTotMarks);

//to update result processing unlock
if($GetWrkFlwStatus!='')
{
    $key=array_search($EfRgId,$ArrayOfRgNo);
    $UpdateId=$ArrayOfAutoId[$key];
    $UpdateResProStat="update CtChngMarkTrack set ResProCnt=ResProCnt+1 where Id='$UpdateId' limit 1";
    $ResultResProStat=fexecute($UpdateResProStat);
}
?>