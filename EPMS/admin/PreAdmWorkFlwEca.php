<?

    $ArrToUnset=array('ArrForCtCgId','','ArrForPrefAdmBrId','ArrForPrefAdmCoId');
    foreach($ArrToUnset as $aa)
    {
        unset($$aa);
        
    }
    $ArrForCtTotalIntake=array();
    $SqlCtCetCentMaster="SELECT CtStateId,CtDisId,CtCgId,CtSeatCap,CtTotalIntake,CtBlockCount,CtBlockIntake,CtBlockName FROM `CtCetCentMaster` where SnNo='$sel_session' and AdmModeId='$ArrAdmModeId[0]' and EntryStat='1'";
    $ResSqlCtCetCentMaster=fexecute($SqlCtCetCentMaster);
    $CenterNum=mysqli_num_rows($ResSqlCtCetCentMaster);
    if($CenterNum >0)
    {
        while($GetCtCetCentMaster=farray_fetch($ResSqlCtCetCentMaster))
        {
            extract($GetCtCetCentMaster);
            $ChkDupCenter=get_val("select CId from counter where ExmId='$ArrAdmModeId[0]' and CounterFor='PREADMCENTERASS' and EmId='-11' and CgId='$CtCgId' AND CfCoId='-11' limit 1","CId");
            if($ChkDupCenter=='')
            {
                $InsCounter="insert into counter (`CSnNo`, `ExmId`, `CfCoId`, `CgCode`, `CgId`, `CoCode`, `EmId`, `CounterFor`, `Counter`, `CounterLock`) values 
                ('$sel_session', '$ArrAdmModeId[0]', '-11', '-11', '$CtCgId', '-11', '-11', 'PREADMCENTERASS', '0', '0')";
                $ResCounter=fexecute($InsCounter);
            }
    
            $k=5;
            for($i=0;$i<$k;$i++)
            {
                $SqlRollCount="select Counter, CId, CounterLock from counter where CounterFor='PREADMCENTERASS' and CSnNo='$sel_session' and ExmId='$ArrAdmModeId[0]' and CounterLock='0' and CgId='$CtCgId'  and EmId='-11' and CfCoId='-11' limit 1";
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
                $UpdCounter="update counter set CounterLock='1' where CSnNo='$sel_session' and ExmId='$ArrAdmModeId[0]' and CounterFor='PREADMCENTERASS' and CounterLock='0' and CgId='$CtCgId'  and EmId='-11' and CfCoId='-11'  limit 1";
                $ResCounter=fexecute($UpdCounter);
    
                
                //echo "<br>".$ArrAdmModeId[0]."<br>";
    
                $SqlPreAdmStudRequest="SELECT StudReqStuId,StudReqUniqId,StudReqId FROM `PreAdmStudRequest` as r join TabStuAddress as a join TabStuPersonal as p on a.StuId=r.StudReqStuId and a.StuUniqId=r.StudReqUniqId and a.StuId=p.StuId and a.StuUniqId=p.StuUniqId  WHERE `StudReqAdmMode` ='$AdmModeType' and StudReqAdmModeId='$ArrAdmModeId[0]' and StudReqSnNo='$sel_session' and StudReqPayStat='1' and StudReqStat='1' and r.EntryStat='E' and a.StuStateC='$CtStateId' and a.EntryStat='E' and a.StuStat='1' AND StudReqCent='0' order by StuFirstNameEng asc ";
                $ResPreAdmStudRequest=fexecute($SqlPreAdmStudRequest);
                while($GetPreAdmStudRequest=farray_fetch($ResPreAdmStudRequest))
                {
                    extract($GetPreAdmStudRequest);
                    $Counter++;
                    if($CtTotalIntake >=$Counter)
                    {
                        //echo "<br>".
                        $UpdAdmFormRoll="update PreAdmStudRequest set StudReqCent='$CtCgId' where StudReqStuId='$StudReqStuId' and StudReqUniqId='$StudReqUniqId' AND StudReqCent='0'  and StudReqStat='1' and StudReqId='$StudReqId' limit 1";echo "<br>";
                        $ResUpdAdmFormRoll=fexecute($UpdAdmFormRoll);
                    }
                }
    
            }
            $UpdCounter="update counter set Counter='$Counter', CounterLock='0' where CSnNo='$sel_session' and ExmId='$ArrAdmModeId[0]' and CounterFor='PREADMCENTERASS' and CounterLock='1' and CgId='$CtCgId'  and EmId='-11' and CfCoId='-11' limit 1";
            $ResCounter=fexecute($UpdCounter);
    
           
        }
    }
    else
    {
        new_alert('fa fa-warning', 'WARNING', 'Please Assign Center For Child Admission Mode...!', 'Red', 'close','','',''); exit();
    }
   
       
