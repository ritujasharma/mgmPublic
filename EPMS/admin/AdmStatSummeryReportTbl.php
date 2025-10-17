<html>
<head>
<style type="text/css">
table tr tr {
background-color:#d8d6d4;
}
table thead tr th
{
    text-align: center;
}
table tr th {
font-size:12px;
padding:3px !important;
padding-left:05px !important;
}
table tbody td {
font-size:12px;
padding:2px !important;
padding-left:05px !important;
}
</style>
</head>
<body>
    <?
    $SqlCategoy="select * from CtCatMaster  where IsActive='1'";
    $ResCategoy=fexecute($SqlCategoy);
    unset($ArrCatId); unset($ArrCatCode);
    while($GetCategoy=farray_fetch($ResCategoy))
    {
        extract($GetCategoy);
        $ArrCatId[]=$CatId;
        $ArrCatCode[]=$CatCode;
    }

   // $SqlFaculty="select CfFacId, FcDesc from Faculty where EntryStat='1'";
    $SqlFaculty="select CfFacId, FcDesc from Faculty where EntryStat='1' and CfFacId in ( select CfFcId from Courses where IsExamDept='1' and CoStat='1' )";
    $ResFaculty=fexecute($SqlFaculty);
    unset($ArrFacId);unset($ArrFcDesc); unset($ArrAllCfCoId); unset($ArrAllCoName); unset($ArrAllEmId); unset($ArrAllEmName); 
    while($GetFaculty=farray_fetch($ResFaculty))
    {
        extract($GetFaculty);
        $ArrFacId[]=$CfFacId;
        $ArrFcDesc[]=$FcDesc;

        unset($ArrCfCoId); unset($ArrCoName); unset($ArrEmId); unset($ArrEmName);
        $SqlCoName="select CfCoId, CoName from Courses where CfFcId='$CfFacId' and IsExamDept='1' and CoStat='1'";
        $ResCoName=fexecute($SqlCoName);
        while($GetCoName=farray_fetch($ResCoName))
        {
            extract($GetCoName);
            $ArrCfCoId[]=$CfCoId;
            $ArrCoName[]=$CoName;

            unset($ArrayEmId); unset($ArrayEmName);
            $SqlExams="select EmId, EmName from Exams where CfCoId='$CfCoId' and EntryStat='1'";
            $ResExams=fexecute($SqlExams);
            while($DataExams=farray_fetch($ResExams))
            {
                $ArrayEmId[]=$EmId=$DataExams['EmId'];
                $ArrayEmName[]=$EmName=$DataExams['EmName'];
            }

            $ArrEmId[]=$ArrayEmId;
            $ArrEmName[]=$ArrayEmName;
        }
        $ArrAllCfCoId[]=$ArrCfCoId;
        $ArrAllCoName[]=$ArrCoName;
        $ArrAllEmId[]=$ArrEmId;
        $ArrAllEmName[]=$ArrEmName;
    }

    if($_SESSION['CgId']!="")
    {
        $sel_college=$_SESSION['CgId'];  
    }
    ?>
    <table id="myTable" width="100%" class="table mytable table-hover table-bordered">
    <thead>
        <tr>
            <th width="1%" rowspan="2">Sr No</th>
            <th width="1%" rowspan="2">Course Name</th>
            <th width="1%" >Year</th>
            <?
            foreach($ArrCatId as $Index=>$SingleCate)
            {
                $Category=$ArrCatCode[$Index];
                ?><th width="2%" colspan="2"><?echo $Category;?></th><?
            }
            ?>
            <th width="1%" colspan="2">PHY</th>
            <th width="1%" colspan="2">Foreigner</th> 
            <th width="1%" colspan="2">Total</th>
        </tr>
    </thead>
    <tbody>
        <? 
        foreach($ArrFacId as $Index => $SingleFacId)
        {
           ?><tr>
               <td  colspan="38" style="font-weight: bold;"><?echo "Name of Faculty : ".$ArrFcDesc[$Index]; ?></td>
            </tr><?
            $ArrSingleCoId= $ArrAllCfCoId[$Index]; 
            $ArrSingleCoName= $ArrAllCoName[$Index];
            $ArrSingleEmId= $ArrAllEmId[$Index];
            $ArrSingleEmName= $ArrAllEmName[$Index];
            //$Count=0;
            foreach($ArrSingleCoId as $Index2 => $SingleCoId)
            {   
                $ArrSingleEmId2= $ArrSingleEmId[$Index2];
                $ArrSingleEmName2= $ArrSingleEmName[$Index2]; 
                $ExamCount=sizeof($ArrSingleEmId2);

                foreach($ArrSingleEmId2 as $Key2 => $EmId)
                {
                    $EmName=$ArrSingleEmName2[$Key2];
                    
                    $TotalAdmStud=get_val("select count(distinct(a.StuUniqId)) as Tcnt from TabStuPersonal as a inner join icrregnforms as b on a.StuId=b.StuId and a.StuUniqId=b.uniq_id where a.StuSnNo='$sel_session' and b.CfFcId='$SingleFacId' and b.CgId='$sel_college' and  b.CfCoId='$SingleCoId' and b.EmId='$EmId' limit 1","Tcnt");

                   // $TotalAdmStud=get_val("select count(distinct(a.StuUniqId)) as Tcnt from TabStuPersonal as a inner join TabStuAcademic as b on a.StuId=b.StuId and a.StuUniqId=b.StuUniqId and a.StuStat=b.StuStat and a.StuSnNo='$sel_session' and a.StuStat='1' and b.StuAcadFacId='$SingleFacId' and b.StuAcadCoId='$SingleCoId' and b.StuAcadEmId='$EmId' and b.StuAcadCgId='$sel_college' and a.StuStat='1' and b.StuStat='1' and  a.EntryStat = 'A' limit 1","Tcnt");

                    //$PhyCount=get_val("select count(distinct(a.StuUniqId)) as PhyCnt from ((TabStuPersonal as a inner join TabStuAcademic as b on a.StuId=b.StuId and a.StuUniqId=b.StuUniqId and a.StuStat=b.StuStat) inner join TabStuReservation as c on a.StuId=c.StuId and a.StuUniqId=c.StuUniqId and a.StuStat=c.StuStat) where a.StuSnNo='$sel_session' and b.StuAcadFacId='$SingleFacId' and b.StuAcadCoId='$SingleCoId' and b.StuAcadEmId='$EmId' and b.StuAcadCgId='$sel_college' and a.EntryStat = 'A' and c.StuPhyHand > 0 limit 1","PhyCnt");

                    $PhyCount=get_val("select count(distinct(a.StuUniqId)) as PhyCnt from TabStuPersonal as a inner join icrregnforms as b on a.StuId=b.StuId and a.StuUniqId=b.uniq_id where a.StuSnNo='$sel_session' and b.CfFcId='$SingleFacId' and b.CgId='$sel_college' and  b.CfCoId='$SingleCoId' and b.EmId='$EmId' and  b.PhyHand='y' limit 1","PhyCnt");

                    $Foreigner=get_val("select count(distinct(a.StuUniqId)) as NationCnt from TabStuPersonal as a inner join icrregnforms as b on a.StuId=b.StuId and a.StuUniqId=b.uniq_id where a.StuSnNo='$sel_session' and b.CfFcId='$SingleFacId' and b.CgId='$sel_college' and  b.CfCoId='$SingleCoId' and b.EmId='$EmId' and b.Nation!='77'  limit 1","NationCnt");


                    ?><tr>
                        <td   style="vertical-align:middle;"><? echo ++$Count; ?></td>
                        <? if($Key2<1)
                            {       
                        ?> <td rowspan="<? echo $ExamCount; ?>" style="vertical-align:middle;"><? echo $ArrSingleCoName[$Index2]; ?></td><?
                            }?>
                        <td><? echo $EmName; ?></td>
                            
                        <?
                            foreach($ArrCatId as $CatKey=>$SingleCate)
                            {
                               //$GetCaste=get_val("select count(distinct(a.StuUniqId)) as Cnt from ((TabStuPersonal as a inner join TabStuAcademic as b on a.StuId=b.StuId and a.StuUniqId=b.StuUniqId and a.StuStat=b.StuStat) inner join TabStuReservation as c on a.StuId=c.StuId and a.StuUniqId=c.StuUniqId and a.StuStat=c.StuStat) where a.StuSnNo='$sel_session' and b.StuAcadFacId='$SingleFacId' and b.StuAcadCoId='$SingleCoId' and b.StuAcadEmId='$EmId' and b.StuAcadCgId='$sel_college' and c.StuConstiCate='$SingleCate' and a.EntryStat = 'A' limit 1","Cnt");
                               
                                $GetCaste=get_val("select count(distinct(a.StuUniqId)) CstCnt from TabStuPersonal as a inner join icrregnforms as b on a.StuId=b.StuId and a.StuUniqId=b.uniq_id where a.StuSnNo='$sel_session' and b.CfFcId='$SingleFacId' and b.CgId='$sel_college' and  b.CfCoId='$SingleCoId' and b.EmId='$EmId' and b.Caste='$SingleCate' limit 1","CstCnt");  
                            
                                ?><td colspan="2" style="text-align: center;"><a href="AdmStatdetailed.php?sel_session=<? echo $sel_session; ?>&sel_faculty=<? echo $SingleFacId; ?>&CfCoId=<? echo $SingleCoId; ?>&sel_college=<? echo $sel_college; ?>&ExmId=<? echo $ExmId; ?>&SingleCate=<? echo $SingleCate; ?>"  target="_blank"><? echo $GetCaste; ?></a></td><?
                            }
                        ?>
                        <td colspan="2" style="text-align: center;"><a href="AdmStatdetailed.php?sel_session=<? echo $sel_session; ?>&sel_faculty=<? echo $SingleFacId; ?>&CfCoId=<? echo $SingleCoId; ?>&sel_college=<? echo $sel_college; ?>&ExmId=<? echo $ExmId; ?>&PhyCount=<? echo $PhyCount; ?>"  target="_blank"> <?echo $PhyCount;?></a></td>

                        <td colspan="2" style="text-align: center;"><a href="AdmStatdetailed.php?sel_session=<? echo $sel_session; ?>&sel_faculty=<? echo $SingleFacId; ?>&CfCoId=<? echo $SingleCoId; ?>&sel_college=<? echo $sel_college; ?>&ExmId=<? echo $ExmId; ?>&Foreigner=<? echo $Foreigner; ?>"  target="_blank"> <?echo $Foreigner;?></a></td>

                        <td style="text-align: center;"><?echo $TotalAdmStud;?></td>
                    </tr><?
                }
            }
        }
        ?>
    </tbody>
    </table>
  
</body>
</html>