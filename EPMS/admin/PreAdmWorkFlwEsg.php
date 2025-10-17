<?
$SnSrNo=GetSnSrNo($sel_session);

    $GetYear=get_val("select SUBSTRING(SnYear,'3','2') as Year from Sessions where SnNo='$sel_session' limit 1","Year");
    $k=5;
    for($i=0;$i<$k;$i++)
    {
        $SqlRollCount="select Counter, CId, CounterLock from counter where CounterFor='PREADMSEATNO' and CSnNo='$sel_session' and ExmId='$ArrAdmModeId[0]' and CounterLock='0' and CgId='-11'  and EmId='-11' and CfCoId='-11' limit 1";
        $ResRollCount=fexecute($SqlRollCount);
        $DataRollCount=farray_fetch($ResRollCount);
        extract($DataRollCount);
        if($CounterLock=='1')
        {
            $k=$k+1;
        }
        else 
        {
            $k=0;
        }
    }

    if($CounterLock=='0')
    {
        $UpdCounter="update counter set CounterLock='1' where CSnNo='$sel_session' and ExmId='$ArrAdmModeId[0]' and CounterFor='PREADMSEATNO' and CounterLock='0' and CgId='-11'  and EmId='-11' and CfCoId='-11'  limit 1";
        $ResCounter=fexecute($UpdCounter);

        $SqlPreAdmStudRequest="SELECT StudReqStuId,StudReqUniqId,StudReqId FROM `PreAdmStudRequest` WHERE `StudReqAdmMode` ='$AdmModeType' and StudReqAdmModeId='$ArrAdmModeId[0]' and StudReqSnNo='$sel_session' and StudReqPayStat='1' and StudReqStat='1' and EntryStat='E' and StudReqRollNo=''";
        $ResPreAdmStudRequest=fexecute($SqlPreAdmStudRequest);
        while($GetPreAdmStudRequest=farray_fetch($ResPreAdmStudRequest))
        {
            extract($GetPreAdmStudRequest);
            $Counter++;
            $RedayRollCode='';
            $RedayRollCode = sprintf("%05d", $Counter);
            $SeatNoFormat=$GetYear.$RedayRollCode;
            $UpdAdmFormRoll="update PreAdmStudRequest set StudReqRollNo='$SeatNoFormat' where StudReqStuId='$StudReqStuId' and StudReqUniqId='$StudReqUniqId' and  StudReqStat='1' and StudReqId='$StudReqId' limit 1";
            $ResUpdAdmFormRoll=fexecute($UpdAdmFormRoll);
        }
    }
    $UpdCounter="update counter set Counter='$Counter', CounterLock='0' where CSnNo='$sel_session' and ExmId='$ArrAdmModeId[0]' and CounterFor='PREADMSEATNO' and CounterLock='1' and CgId='-11'  and EmId='-11' and CfCoId='-11' limit 1";
    $ResCounter=fexecute($UpdCounter);

