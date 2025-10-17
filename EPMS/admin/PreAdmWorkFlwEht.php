<?
foreach($ArrAdmModeId as $SingelAdmModeId)
{
    $SqlPreAdmRequest="update PreAdmStudRequest set StudReqHallTkt='1' where StudReqAdmModeId='$SingelAdmModeId' and StudReqHallTkt='0' and StudReqCent!=0 and StudReqRollNo!='' and StudReqStat='1' and EntryStat='E'";
    $ResPreAdmRequest=fexecute($SqlPreAdmRequest);
}
?>