<?
//To get course type ---> Credit Based or Mark Based
$SqlCourses="select CoMarkList, CoCalEC from Courses where CfCoId In (select CfCoId from Exams where EmId='$EmId') limit 1";
$ResCourses=fexecute($SqlCourses);
$GetCourses=farray_fetch($ResCourses);
$CoCalEC=$GetCourses['CoCalEC'];
$IsCreditBased=$GetCourses['CoMarkList'];

//Start --> To Fetch Passing Criteria...
$SqlExmDetl="select EmMaxTot, EmPassPC, EmMaxCr, EfClassVar, EfClassVal from Exams where EmId='$EmId' limit 1";
$ResExmDetl=fexecute($SqlExmDetl);
$GetExmDetl=farray_fetch($ResExmDetl);
extract($GetExmDetl);
$PassingThreshold=($EmMaxTot*$EmPassPC)/(100);
$TotalCredits=$EmMaxCr;
$TotNotDefined='False';
//End --> To Fetch Passing Criteria...

$ArrEfClassVar=array_filter(explode("|",$EfClassVar));
$ArrEfClassVal=array_filter(explode("|",$EfClassVal));

foreach($ArrEfClassVar as $SingleEfClassVar)
{
    $ClassNames[]=$SingleEfClassVar;
}

foreach($ArrEfClassVal as $SingleEfClassVal)
{
    $ClassValuePercent[]=$SingleEfClassVal;
}

//Start ---> Code to get Second Class, Higher Second Class, First Class, Divisions / Grades to apply Ordinance 2 & 3
$GrOrdNames=['ORD3','ORD2','ORD2','ORD2']; //Ordinance Names
foreach($ClassValuePercent as $SingleValuePercent)
{
    $ClassValueMarks[]=($EmMaxTot*$SingleValuePercent)/100; // Values for class threshold in marks
}
//End ---> Code to get Second Class, Higher Second Class, First Class, Divisions / Grades to apply Ordinance 2 & 3

//Start --> To get distinction marks at subject level for ordinance 3
$SqlSubDist="select EsId, EsDistMarks from ExamSub where EsEmId='$EmId' and EntryStat='1' and EsType='S'";
$ResSubDist=fexecute($SqlSubDist);
while($GetSubDist=farray_fetch($ResSubDist))
{
    extract($GetSubDist);
    $ArrOfSubDistEsId[]=$EsId;
    $ArrOfSubDistEsDistMarks[]=$EsDistMarks;
}
//End --> To get distinction marks at subject level for ordinance 3

//Start ---> Query to fetch grace rule - 1 | OrdinanceId --> 1, head passing rule
$ArrStudentType=['|1|','|2|'];
foreach($ArrStudentType as $StudentType)
{
    $OrdGraceLimit1=''; $OrdGraceLimit2=''; $OrdSubCount=''; $OrdHeadCount=''; $OrdGraceLogic='';
    $SqlOrdinance1="select OrdGraceLimit1, OrdGraceLimit2, OrdSubCount, OrdHeadCount, OrdGraceLogic from OrdinanceRule01 where ExmSrNo<='$ExmSrNo' and OrdinanceId='1' and OrdStat='1' and EntryStat='E' and OrdGraceStudType like '%$StudentType%' order by OrdGraceId desc limit 1";
    $ResOrdinance1=fexecute($SqlOrdinance1);
    $GetOrdinance1=farray_fetch($ResOrdinance1);
    extract($GetOrdinance1);
    $ArrOfOrdGraceLimit1[]=$OrdGraceLimit1;
    $ArrOfOrdGraceLimit2[]=$OrdGraceLimit2;
    $ArrOfOrdSubCount[]=$OrdSubCount;
    $ArrOfOrdHeadCount[]=$OrdHeadCount;
    $ArrOfOrdGraceLogic[]=$OrdGraceLogic;
}
//End ---> Query to fetch grace rule - 1  | OrdinanceId --> 1

//Start ---> Code to get ordinance 2 grace limits for regular and repeater student, subject division rule
foreach($ArrStudentType as $StudentType)
{
    $Ord2GraceLimit1=''; $Ord2GraceLimit2=''; $Ord2SubCount=''; $Ord2HeadCount=''; $Ord2GraceLogic='';
    $SqlOrdinance2="select OrdGraceLimit1, OrdGraceLimit2, OrdSubCount, OrdHeadCount, OrdGraceLogic from OrdinanceRule01 where ExmSrNo<='$ExmSrNo' and OrdinanceId='2' and OrdStat='1' and EntryStat='E' and OrdGraceStudType like '%$StudentType%'  order by OrdGraceId desc limit 1";
    $ResOrdinance2=fexecute($SqlOrdinance2);
    $GetOrdinance2=farray_fetch($ResOrdinance2);
    $Ord2GraceLimit1=$GetOrdinance2['OrdGraceLimit1'];
    $Ord2GraceLimit2=$GetOrdinance2['OrdGraceLimit2'];
    unset($ArrBalance);
    $ArrBalance[]=($EmMaxTot*$Ord2GraceLimit1)/100;
    $ArrBalance[]=$Ord2GraceLimit2;
    if($OrdGraceLimit1!='')
    {
        $ArrFinalBalanceOrd2[]=min($ArrBalance); //Grace limit for regular and repeater student for ordinance 2
    }
}
//End ---> Code to get ordinance 2 grace limits for regular and repeater student

//Start ---> Code to get ordinance 3 grace limits for regular and repeater student, subject distinction rule
foreach($ArrStudentType as $StudentType)
{
    $Ord3GraceLimit1=''; $Ord3GraceLimit2=''; $Ord3SubCount=''; $Ord3HeadCount=''; $Ord3GraceLogic='';
    $SqlOrdinance3="select OrdGraceLimit1, OrdGraceLimit2, OrdSubCount, OrdHeadCount, OrdGraceLogic from OrdinanceRule01 where ExmSrNo<='$ExmSrNo' and OrdinanceId='3' and OrdStat='1' and EntryStat='E' and OrdGraceStudType like '%$StudentType%' order by OrdGraceId desc limit 1";
    $ResOrdinance3=fexecute($SqlOrdinance3);
    $GetOrdinance3=farray_fetch($ResOrdinance3);
    $Ord3GraceLimit2=$GetOrdinance3['OrdGraceLimit2'];
    $ArrOrd3SubCount[]=$GetOrdinance3['OrdSubCount'];
    unset($ArrBalance);
    if($OrdGraceLimit1!='')
    {
        $ArrFinalBalanceOrd3[]=$Ord3GraceLimit2; //Grace limit for regular and repeater student for ordinance 3
    }
}
//End ---> Code to get ordinance 3 grace limits for regular and repeater student

//Start ---> Query to fetch grace rule OrdinanceId --> 4, condonation rule
foreach($ArrStudentType as $StudentType)
{
    $Ord4GraceLimit1=''; $Ord4GraceLimit2=''; $Ord4GraceLimit3=''; $Ord4SubCount=''; $Ord4HeadCount=''; $Ord4GraceLogic='';
    $SqlOrdinance1="select OrdGraceLimit1, OrdGraceLimit2, OrdGraceLimit3, OrdSubCount, OrdHeadCount, OrdGraceLogic from OrdinanceRule01 where ExmSrNo<='$ExmSrNo' and OrdinanceId='4' and OrdStat='1' and EntryStat='E' and OrdGraceStudType like '%$StudentType%' order by OrdGraceId desc limit 1";
    $ResOrdinance1=fexecute($SqlOrdinance1);
    $GetOrdinance1=farray_fetch($ResOrdinance1);
    $ArrOfOrd4GraceLimit1[]=$GetOrdinance1['OrdGraceLimit1'];
    $ArrOfOrd4GraceLimit2[]=$GetOrdinance1['OrdGraceLimit2'];
    $ArrOfOrd4GraceLimit3[]=$GetOrdinance1['OrdGraceLimit3'];
    $ArrOfOrd4SubCount[]=$GetOrdinance1['OrdSubCount'];
    $ArrOfOrd4HeadCount[]=$GetOrdinance1['OrdHeadCount'];
}
//End ---> Query to fetch grace rule OrdinanceId --> 4

//Start ---> Query to fetch grace rule - 5 | OrdinanceId --> 5, head passing rule | Physically Handicapped
foreach($ArrStudentType as $StudentType)
{
    $Ord5GraceLimit1=''; $Ord5GraceLimit2=''; $Ord5GraceLimit3=''; $Ord5SubCount=''; $Ord5HeadCount=''; $Ord5GraceLogic='';
    $SqlOrdinance5="select OrdGraceLimit1, OrdGraceLimit2, OrdGraceLimit3, OrdSubCount, OrdHeadCount, OrdGraceLogic from OrdinanceRule01 where ExmSrNo<='$ExmSrNo' and OrdinanceId='5' and OrdStat='1' and EntryStat='E' and OrdGraceStudType like '%$StudentType%' order by OrdGraceId desc limit 1";
    $ResOrdinance5=fexecute($SqlOrdinance5);
    $GetOrdinance5=farray_fetch($ResOrdinance5);
    $ArrOfOrd5GraceLimit1[]=$GetOrdinance5['OrdGraceLimit1'];
    $ArrOfOrd5GraceLimit2[]=$GetOrdinance5['OrdGraceLimit2'];
    $ArrOfOrd5GraceLimit3[]=$GetOrdinance5['OrdGraceLimit3'];
    $ArrOfOrd5SubCount[]=$GetOrdinance5['OrdSubCount'];
    $ArrOfOrd5HeadCount[]=$GetOrdinance5['OrdHeadCount'];
}

//End ---> Query to fetch grace rule - 5  | OrdinanceId --> 5  | Physically Handicapped

//Start ---> Query to fetch grace rule - 6 | OrdinanceId --> 6, head passing rule | NSC,NSS
foreach($ArrStudentType as $StudentType)
{
    $SqlOrdinance6="select OrdGraceLimit2, OrdGraceLimit3 from OrdinanceRule01 where ExmSrNo<='$ExmSrNo' and OrdinanceId='6' and OrdStat='1' and EntryStat='E' and OrdGraceStudType like '%$StudentType%' order by OrdGraceId desc limit 1";
    $ResOrdinance6=fexecute($SqlOrdinance6);
    $GetOrdinance6=farray_fetch($ResOrdinance6);
    $ArrOfOrd6GraceLimit2[]=$GetOrdinance6['OrdGraceLimit2'];
    $ArrOfOrd6GraceLimit3[]=$GetOrdinance6['OrdGraceLimit3'];
}
//End ---> Query to fetch grace rule - 6 | OrdinanceId --> 6, head passing rule | NSC,NSS

//Start ---> Ready Subject Master Data
$ArrayOfEsIds=GetEsId($EmId,$Format);
$ArrEsTypes=['Sbx','Sx','P','H','E','G','S'];
foreach($ArrayOfEsIds as $Index => $SubId)
{
    foreach($ArrEsTypes as $SingleEsTypes)
    {
        if($SingleEsTypes!='G')
        {
            if($SingleEsTypes!='S')
            {
                $SqlExamSubSbx="select EsId, EsPassMarks, EsMaxMarks, EsType, EsCredit from ExamSub where EsEmId='$EmId' and EsPSubId='$SubId' and EsType='$SingleEsTypes' and EsPassMarks>0 and EntryStat='1'";
            }
            elseif($SingleEsTypes=='S')
            {
                $SqlExamSubSbx="select EsId, EsPassMarks, EsMaxMarks, EsType, EsCredit from ExamSub where EsId='$SubId'  and EsType='$SingleEsTypes' and EsPassMarks>0  and EntryStat='1' limit 1";
            }
            $ResExamSubSbx=fexecute($SqlExamSubSbx);
            while($DataExamSubSbx=farray_fetch($ResExamSubSbx))
            {
                extract($DataExamSubSbx);
                $EsChildIdArray[]=$EsId;
                $EsChildSeqArray[]='0';
                $EsChildEsIdArray[]=GetChildEsId($EsId);
                $EsTypeArray[]=$EsType;
                $EsMinMarksArray[]=$EsPassMarks;
                $EsMaxMarksArray[]=$EsMaxMarks;
                $EsMainIdArray[]=$SubId;
                $EsMarkTypeArray[]='M';
                $EsCreditArray[]=$EsCredit;
            }
        }
        elseif($SingleEsTypes=='G')
        {
            $GetRecentExmId=get_val("select ExmId from CtGroupMaster where ExmSrNo<='$ExmSrNo' and EmId='$EmId' order by Id desc limit 1","ExmId");
            $SqlGetGroups="select Id, EsId, EmId, GrpName, EsMinMarks, EsMaxMarks, EsCredit from CtGroupMaster where EmId='$EmId' and EsId='$SubId' and ExmId='$GetRecentExmId' and GrpLvl='S' and EsMinMarks>0 and EntryStat='1'";
            $ResGetGroups=fexecute($SqlGetGroups);
            while($DataGetGroups=farray_fetch($ResGetGroups))
            {
                extract($DataGetGroups);
                $EsChildIdArray[]='G';
                $EsChildSeqArray[]=$Id;
                $EsChildEsIdArray[]='G';
                $EsTypeArray[]='G';
                $EsMinMarksArray[]=$EsMinMarks;
                $EsMaxMarksArray[]=$EsMaxMarks;
                $EsMainIdArray[]='-11';
                $EsMarkTypeArray[]='G';
                $EsCreditArray[]=$EsCredit;
            }
        }
    }
}
//End ---> Ready Subject Master Data
?>