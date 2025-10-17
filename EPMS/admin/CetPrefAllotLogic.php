<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");

if($CapRound=='1')
{
    $SqlAllotmentMaster="update CtCetAllotMaster set CapId='1', AllotStat='0', AllotPrefNo='5000', AssignSeat='0', AllotQuotaId='0', AllotQChildId='0', AllotQSChildId='0', AllotCapId='0', JoinStat='0'";
    $ResAllotmentMaster=fexecute($SqlAllotmentMaster);
    
    $SqlVacancyMaster="update CtAdmsnSeatMaster set VacIntake=ApprvIntake";
    $ResVacancyMaster=fexecute($SqlVacancyMaster);
}
else 
{
    $SqlAllotOpenQuota="select * from CtCetAllotMaster where AssignSeat='X' and AllotStat='A' and AllotIcr!='1' and JoinStat IN ('1','3') order by AllotId";
    $ResAllotOpenQuota=fexecute($SqlAllotOpenQuota);
    while($GetAllotOpenQuota=farray_fetch($ResAllotOpenQuota))
    {
        extract($GetAllotOpenQuota);
        //Seats added in the category quotas if seats are vacant in open quota
        $SqlUpdSeatMaster1="update CtAdmsnSeatMaster set VacIntake=VacIntake+1 where CgCoBrKey='$CgCoBrKey' and QChildId='$AllotQChildId' and QSChildId='$AllotQSChildId' and QuotaId='$QuotaId'";
        $ResUpdSeatMaster1=fexecute($SqlUpdSeatMaster1);

        //if seats are vacant in open quota then students who alloted through category quota removed to be open for admission through open quota
        $SqlUpdAllotMaster1="update CtCetAllotMaster set AllotStat='0', AllotPrefNo='5000', AssignSeat='0', AllotQuotaId='0', AllotQChildId='0', AllotQSChildId='0', AllotCapId='0' where AllotId='$AllotId'";
        $ResUpdAllotMaster1=fexecute($SqlUpdAllotMaster1);
    }

    $SqlNextRound="select distinct(StuId) from CtCetAllotMaster where JoinStat Not IN ('0','1')";
    $ResNextRound=fexecute($SqlNextRound);
    while($GetNextRound=farray_fetch($ResNextRound))
    {
        $ArrOfStuId[]=$GetNextRound['StuId'];
    }

    $SqlAllotmentMaster="update CtCetAllotMaster set CapId='$CapRound', AllotStat='0', AllotPrefNo='5000', AssignSeat='0', AllotQuotaId='0', AllotQChildId='0', AllotQSChildId='0', AllotCapId='0', JoinStat='0' where StuId Not IN ( '" . implode($ArrOfStuId, "', '") . "' )";
    $ResAllotmentMaster=fexecute($SqlAllotmentMaster);
}

for($i=0; $i<5; $i++)
{
    //Remove candidates from category quota if open quota is vacant
    $SqlAllotOpenQuota="select * from CtCetAllotMaster where AssignSeat='X' and AllotQChildId Not IN ('101','12','11','2') and AllotStat='A' and AllotIcr!='1' and JoinStat Not IN ('1','3') and AllotCapId='$CapRound' and CapId='$CapRound' order by AllotId";
    $ResAllotOpenQuota=fexecute($SqlAllotOpenQuota);
    while($GetAllotOpenQuota=farray_fetch($ResAllotOpenQuota))
    {
        extract($GetAllotOpenQuota);
        $VacIntake1=get_val("select VacIntake from CtAdmsnSeatMaster where CgCoBrKey='$CgCoBrKey' and QChildId='2' and QuotaId='$QuotaId' and SnNo='$sel_session' limit 1","VacIntake");
        if($VacIntake1 > 0)
        {
            //Seats added in the category quotas if seats are vacant in open quota
            $SqlUpdSeatMaster1="update CtAdmsnSeatMaster set VacIntake=VacIntake+1 where CgCoBrKey='$CgCoBrKey' and QChildId='$AllotQChildId' and QSChildId='$AllotQSChildId' and QuotaId='$QuotaId'";
            $ResUpdSeatMaster1=fexecute($SqlUpdSeatMaster1);

            //if seats are vacant in open quota then students who alloted through category quota removed to be open for admission through open quota
            $SqlUpdAllotMaster1="update CtCetAllotMaster set AllotStat='0', AllotPrefNo='5000', AssignSeat='0', AllotQuotaId='0', AllotQChildId='0', AllotQSChildId='0', AllotCapId='0' where AllotId='$AllotId'";
            $ResUpdAllotMaster1=fexecute($SqlUpdAllotMaster1);
        }
    }
    
    //Direct Allotment To All Available Vacant Seats
    $SqlSeatMatrix="select * from `CtAdmsnSeatMaster` where VacIntake>0 and CfCoId IN (select CfCoId from Courses where CfFcId='$sel_faculty')  and SnNo='$sel_session' order by AllocSeq";
    $ResSeatMatrix=fexecute($SqlSeatMatrix);
    while($GetSeatMatrix=farray_fetch($ResSeatMatrix))
    {
        extract($GetSeatMatrix);
        $SqlMinClg="select CgId, CfCgMin from Colleges where CfFcId like '%|$sel_faculty|%' and CfCgMin!=''";
        $ResMinClg=fexecute($SqlMinClg);
        while($GetMinClg=farray_fetch($ResMinClg))
        {
            //extract($GetMinClg);
            $ArrCgId[]=$GetMinClg['CgId'];
            $ArrCgMIn[]=$GetMinClg['CfCgMin'];
        }
        
        if($QChildId=='101' and in_array($CgId,$ArrCgId)) //for minority
        {
            //no category consideration for Minority, just for Home University
            $Position=array_search($CgId,$ArrCgId);
            $Minotrity=$ArrCgMIn[$Position];
            $SqlTopMinority="select AllotId from CtCetAllotMaster where AssignSeat='0' and QuotaId='$QuotaId' and CgCoBrKey='$CgCoBrKey' and CfCoId='$CfCoId' and CfBrId='$CfBrId' and CgId='$CgId' and QSChildId like '%|MIN-$Minotrity|%'  and JoinStat Not IN ('1','3') and CapId='$CapRound' order by MeritNo desc limit $VacIntake";
            $ResTopMinorty=fexecute($SqlTopMinority);
            while($GetTopMinorty=farray_fetch($ResTopMinorty))
            {
                extract($GetTopMinorty);
                $SqlUpdMinSeats="update CtCetAllotMaster set AssignSeat='X', AllotQuotaId='2', AllotQChildId='$QChildId', AllotQSChildId='$QSChildId', AllotCapId='$CapRound' where AllotId='$AllotId' limit 1";
                $ResUpdMinSeats=fexecute($SqlUpdMinSeats);
            }
        }
        elseif($QChildId=='11') //for EWS
        {
            $SqlTopEws="select AllotId from CtCetAllotMaster where AssignSeat='0' and QuotaId='$QuotaId' and QChildId='$QChildId' and CgCoBrKey='$CgCoBrKey' and CfCoId='$CfCoId' and CfBrId='$CfBrId' and CgId='$CgId' and JoinStat Not IN ('1','3')  and CapId='$CapRound' order by MeritNo desc limit $VacIntake";
            $ResTopEws=fexecute($SqlTopEws);
            while($GetTopEws=farray_fetch($ResTopEws))
            {
                extract($GetTopEws);
                $SqlUpdEws="update CtCetAllotMaster set AssignSeat='X', AllotQuotaId='$QuotaId', AllotQChildId='$QChildId', AllotQSChildId='$QSChildId', AllotCapId='$CapRound' where AllotId='$AllotId' limit 1";
                $ResUpdEws=fexecute($SqlUpdEws);
            }
        }
        elseif($QChildId=='2') //for OPEN
        {
            //No category consideration for open quota
            $SqlTopOpen="select AllotId from CtCetAllotMaster where AssignSeat='0' and QuotaId='$QuotaId' and CgCoBrKey='$CgCoBrKey' and CfCoId='$CfCoId' and CfBrId='$CfBrId' and CgId='$CgId' and JoinStat Not IN ('1','3') and CapId='$CapRound' order by MeritNo desc limit $VacIntake";
            $ResTopOpen=fexecute($SqlTopOpen);
            while($GetTopOpen=farray_fetch($ResTopOpen))
            {
                extract($GetTopOpen);
                $SqlUpdOpenSeats="update CtCetAllotMaster set AssignSeat='X', AllotQuotaId='$QuotaId', AllotQChildId='$QChildId', AllotQSChildId='$QSChildId', AllotCapId='$CapRound' where AllotId='$AllotId' limit 1";
                $ResUpdOpenSeats=fexecute($SqlUpdOpenSeats);
            }
        }
        elseif($QChildId!='101' and $QChildId!='11' and $QChildId!='12' and $QChildId!='2') //for Category
        {
            //Category 
            $SqlTopCate="select AllotId from CtCetAllotMaster where AssignSeat='0' and QuotaId='$QuotaId'  and QChildId='$QChildId' and CgCoBrKey='$CgCoBrKey' and CfCoId='$CfCoId' and CfBrId='$CfBrId' and CgId='$CgId' and JoinStat Not IN ('1','3') and CapId='$CapRound' order by MeritNo desc limit $VacIntake";
            $ResTopCate=fexecute($SqlTopCate);
            while($GetTopCate=farray_fetch($ResTopCate))
            {
                extract($GetTopCate);
                $SqlUpdCateSeats="update CtCetAllotMaster set AssignSeat='X', AllotQuotaId='$QuotaId', AllotQChildId='$QChildId', AllotQSChildId='$QSChildId', AllotCapId='$CapRound' where AllotId='$AllotId' limit 1";
                $ResUpdCateSeats=fexecute($SqlUpdCateSeats);
            }
        }
        elseif($QChildId=='12') //for PH
        {
            //Category 
            $SqlTopPh="select AllotId from CtCetAllotMaster where AssignSeat='0' and QuotaId='$QuotaId' and QSChildId NOT like '%|PH--11|%' and CgCoBrKey='$CgCoBrKey' and CfCoId='$CfCoId' and CfBrId='$CfBrId' and CgId='$CgId' and JoinStat Not IN ('1','3') and CapId='$CapRound' order by MeritNo desc limit $VacIntake";
            $ResTopPh=fexecute($SqlTopPh);
            while($GetTopPh=farray_fetch($ResTopPh))
            {
                extract($GetTopPh);
                $SqlUpdPh="update CtCetAllotMaster set AssignSeat='X', AllotQuotaId='$QuotaId', AllotQChildId='$QChildId', AllotQSChildId='$QSChildId', AllotCapId='$CapRound' where AllotId='$AllotId' limit 1";
                $ResUpdPh=fexecute($SqlUpdPh);
            }
        }
    }
    

    //To Remove All Extra Allotment Except Higher Preference For Single Candidate
    $SqlAllotedPref="select StuId, StuUniqId, Min(PrefNo) as MinPrefNo  from CtCetAllotMaster where AssignSeat='X' and JoinStat Not IN ('1','3')  and CapId='$CapRound' group by StuId";
    $ResAllotedPref=fexecute($SqlAllotedPref);
    while($GetAllotedPref=farray_fetch($ResAllotedPref))
    {
        $StuId1=$GetAllotedPref['StuId'];
        $StuUniqId1=$GetAllotedPref['StuUniqId'];
        $MinPrefNo1=$GetAllotedPref['MinPrefNo'];

        $SqlAllotedPrefDetails="select PrefNo, AllotPrefNo, AllotId, CgCoBrKey, AllotQuotaId, AllotQChildId, AllotQSchildId from CtCetAllotMaster where StuId='$StuId1' and StuUniqId='$StuUniqId1' and AssignSeat='X' and AllotStat='0' order by PrefNo";
        $ResAllotedPrefDetails=fexecute($SqlAllotedPrefDetails);
        while($GetAllotedPrefDetails=farray_fetch($ResAllotedPrefDetails))
        {
            extract($GetAllotedPrefDetails);
            //echo "<br>".$PrefNo."==".$MinPrefNo1." and ".$PrefNo."<".$AllotPrefNo;
            if($PrefNo==$MinPrefNo1 and $PrefNo<$AllotPrefNo)
            {
                //Out of all alloted preference only preference who is hider kept final for allotment
                $SqlUpdAllotment="update CtCetAllotMaster set AllotStat='A' where AllotId='$AllotId'";
                $ResUpdAllotment=fexecute($SqlUpdAllotment);

                //Other prefernece updated with wich prference is alloted finally
                $SqlUpdAllotedPrefToAll="update CtCetAllotMaster set AllotPrefNo='$PrefNo' where StuId='$StuId1' and StuUniqId='$StuUniqId1'";
                $ResUpdAllotedPrefToAll=fexecute($SqlUpdAllotedPrefToAll);

                //Vacancy is updated
                $SqlUpdVacancy="update CtAdmsnSeatMaster set VacIntake=VacIntake-1 where CgCoBrKey='$CgCoBrKey' and QuotaId='$AllotQuotaId' and QChildId='$AllotQChildId' and QSChildId='$AllotQSchildId'  and SnNo='$sel_session'";
                $ResUpdVacancy=fexecute($SqlUpdVacancy);
            }
        }
    }
    
    //To Take Back Seats
    $SqlAllotedPref1="select StuId, StuUniqId, Min(PrefNo) as MinPrefNo  from CtCetAllotMaster where AllotStat='A' and JoinStat Not IN ('1','3')  and CapId='$CapRound' group by StuId";
    $ResAllotedPref1=fexecute($SqlAllotedPref1);
    while($GetAllotedPref=farray_fetch($ResAllotedPref1))
    {
        $StuId1=$GetAllotedPref1['StuId'];
        $StuUniqId1=$GetAllotedPref1['StuUniqId'];
        $MinPrefNo1=$GetAllotedPref1['MinPrefNo'];

        $SqlAllotedPrefDetails="select PrefNo, AllotPrefNo, AllotId, CgCoBrKey, AllotQuotaId, AllotQChildId, AllotQSchildId from CtCetAllotMaster where StuId='$StuId1' and StuUniqId='$StuUniqId1' and AllotStat='A' order by PrefNo";
        $ResAllotedPrefDetails=fexecute($SqlAllotedPrefDetails);
        while($GetAllotedPrefDetails=farray_fetch($ResAllotedPrefDetails))
        {
            extract($GetAllotedPrefDetails);
            //echo "<br>".$PrefNo."==".$MinPrefNo1." and ".$PrefNo."<".$AllotPrefNo;
            if($PrefNo>$MinPrefNo1)
            {
                //Out of all alloted preference only preference who is hider kept final for allotment
                $SqlUpdAllotment1="update CtCetAllotMaster set AllotStat='0' where AllotId='$AllotId'";
                $ResUpdAllotment1=fexecute($SqlUpdAllotment1);

                //Vacancy is updated
                $SqlUpdVacancy1="update CtAdmsnSeatMaster set VacIntake=VacIntake+1 where CgCoBrKey='$CgCoBrKey' and QuotaId='$AllotQuotaId' and QChildId='$AllotQChildId' and QSChildId='$AllotQSchildId'  and SnNo='$sel_session'";
                $ResUpdVacancy1=fexecute($SqlUpdVacancy1);
            }
        }
    }
}
?>