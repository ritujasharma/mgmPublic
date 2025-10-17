<style>
table thead tr {
    background-color:#d8d6d4;
}
table thead th {
    font-size:12px;
    padding:3px !important;
    padding-left:05px !important;
}
table tbody td {
    font-size:12px;
    padding:2px !important;
    padding-left:05px !important;
}
.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;display: none;}
.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
<?
$SqlSub="select EsId, EsName from ExamSub where EsType='S' and EntryStat='1' and EsEmId='$EmId' and EsStrId='$sel_branch' ORDER BY EsId";
$ResSub=fexecute($SqlSub);
unset($ArrParentEsId); unset($ArrParentEsName); unset($ArrAllChildEsId); unset($ArrAllChildEsName); unset($ArrAllSubChildEsId); unset($ArrAllSubChildEsName);
while($GetRes=farray_fetch($ResSub))
{
    extract($GetRes);
    $ArrParentEsId[]=$EsId;
    $ArrParentEsName[]=$EsName;
    
    $SubChildId= "select EsId, EsName from ExamSub where EsParent='$EsId' and EsType='E' and EntryStat='1'";
    $ResSubChild=fexecute($SubChildId);
    unset($ArrChildEsId);unset($ArrChildEsName); unset($ArrSubChEsId); unset($$ArrSubChEsName);
    while($GetRes=farray_fetch($ResSubChild))
    {
        extract($GetRes);
        $ArrChildEsId[]=$EsId;
        $ArrChildEsName[]=$EsName;

        $SubChildSql="select EsId, EsName from ExamSub where EsParent='$EsId' and EsType='H' and EntryStat='1'";
        $ResSubChildSql=fexecute($SubChildSql);
        unset($ArrSubChildEsId);unset($ArrSubChildEsName);
        while($GetRes2=farray_fetch($ResSubChildSql))
        {
            extract($GetRes2);
            $ArrSubChildEsId[]=$EsId;
            $ArrSubChildEsName[]=$EsName;
        }
        $ArrSubChEsId[]=$ArrSubChildEsId;
        $ArrSubChEsName[]=$ArrSubChildEsName;
    }
    $ArrAllChildEsId[]=$ArrChildEsId;
    $ArrAllChildEsName[]=$ArrChildEsName;
    $ArrAllSubChildEsId[]=$ArrSubChEsId;
    $ArrAllSubChildEsName[]=$ArrSubChEsName;
}
/* print_r($ArrParentEsId); echo "<br>";
print_r($ArrAllChildEsId); echo "<br>";
print_r($ArrAllSubChildEsId); echo "<br>"; */
?>
 <table id="myTable" class="table table-hover">
<thead>
	<tr>
		<th style="text-align: center; vertical-align:middle;" >Subject</th>
		<th style="text-align: center; vertical-align:middle;">No. of Students</th>
		<th style="text-align: center; vertical-align:middle;" >Present Studens</th>
		<th style="text-align: center; vertical-align:middle;" >Absent Studens</th>
		<th style="text-align: center; vertical-align:middle;" colspan="2">Internal</th>
		<th style="text-align: center; vertical-align:middle;" colspan="4">External</th>
	</tr>
</thead>
<tbody>
<?foreach($ArrParentEsId as $Index => $SingleParentEsId)
{
	$ParentEsName=$ArrParentEsName[$Index];
	$ArrChildEsIdd=$ArrAllChildEsId[$Index]; 
	$ArrChildEsNamee=$ArrAllChildEsName[$Index]; 
	$ArrSubChildEsIdd=$ArrAllSubChildEsId[$Index]; 
	$ArrSubChildEsNamee=$ArrAllSubChildEsName[$Index];

	$GetStudCnt=get_val("select count(RgNo) as studcnt from CtStuWrkFlwElgMaster where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and WrkFlwId='5' and Extra1 LIKE '%|$SingleParentEsId|%' and ElgStat='1' limit 1","studcnt");

	$GetPresentStud=get_val("select count(distinct (RgNo)) as present from CtStuMarksMaster where  SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and EsId='$SingleParentEsId' and ChildEsId like '%|$SingleParentEsId|%' and ObtMarks>0 limit 1","present");

    $GetAbsentStud=get_val("select count(distinct (RgNo)) as absent from CtStuMarksMaster where  SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and EsId='$SingleParentEsId' and ChildEsId like '%|$SingleParentEsId|%' and ObtMarks<0 limit 1","absent");
    

    //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
                /* echo "<br>Internal--". */ $GetEsIdIn=get_val("select EsId from ExamSub where EsParent='$SingleParentEsId' and EsType='E' and EntryStat='1' and EsThPr='IN' limit 1","EsId"); 

				 /* echo "<br>Theoty Internal --". */ $GetInChEsIdTh=get_val("select EsId from ExamSub where EsParent='$GetEsIdIn' and EsType='H' and EntryStat='1' and EsThPr='TH' limit 1","EsId");

				/*  echo "<br>Theory TermWork --". */ $GetInChEsIdThTW=get_val("select EsId from ExamSub where EsParent='$GetEsIdIn' and EsType='H' and EntryStat='1' and EsThPr='TW' limit 1","EsId");

				/*  echo "<br>Theory Dessertation --". */ $GetInChEsIdThDS=get_val("select EsId from ExamSub where EsParent='$GetEsIdIn' and EsType='H' and EntryStat='1' and EsThPr='DS' limit 1","EsId");


				 /* echo "<br>Theory Project --". */ $GetInChEsIdThPROJ=get_val("select EsId from ExamSub where EsParent='$GetEsIdIn' and EsType='H' and EntryStat='1' and EsThPr='PO' limit 1","EsId");


				 /* echo "<br>Theory Oral --". */ $GetInChEsIdThOR=get_val("select EsId from ExamSub where EsParent='$GetEsIdIn' and EsType='H' and EntryStat='1' and EsThPr='OR' limit 1","EsId");

				 /* echo "<br>Theory Assessment --".  */$GetInChEsIdThAss=get_val("select EsId from ExamSub where EsParent='$GetEsIdIn' and EsType='H' and EntryStat='1' and EsThPr='AS' limit 1","EsId");


				/* echo "<br>Practicl Internal --". */$GetInChEsIdPr=get_val("select EsId from ExamSub where EsParent='$GetEsIdIn' and EsType='H' and EntryStat='1' and EsThPr='PR' limit 1","EsId");

                $TheoryIntCount=get_val("select count(distinct (RgNo)) as IntTh from CtStuMarksMaster where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and `ChildEsId` LIKE '%$SingleParentEsId|$GetEsIdIn|$GetInChEsIdTh|%' limit 1","IntTh"); // and ObtMarks>0

				$TremWrkIntCount=get_val("select count(distinct (RgNo)) as IntTW from CtStuMarksMaster where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and `ChildEsId` LIKE '%$SingleParentEsId|$GetEsIdIn|$GetInChEsIdThTW|%' limit 1","IntTW");

				$DSIntCount=get_val("select count(distinct (RgNo)) as IntDS from CtStuMarksMaster where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and `ChildEsId` LIKE '%$SingleParentEsId|$GetEsIdIn|$GetInChEsIdThDS|%' limit 1","IntDS");

				$PROjIntCount=get_val("select count(distinct (RgNo)) as IntProj from CtStuMarksMaster where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and `ChildEsId` LIKE '%$SingleParentEsId|$GetEsIdIn|$GetInChEsIdThPROJ|%' limit 1","IntProj");

				$ORIntCount=get_val("select count(distinct (RgNo)) as IntOR from CtStuMarksMaster where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and `ChildEsId` LIKE '%$SingleParentEsId|$GetEsIdIn|$GetInChEsIdThOR|%' limit 1","IntOR");

				$AssIntCount=get_val("select count(distinct (RgNo)) as IntAss from CtStuMarksMaster where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and `ChildEsId` LIKE '%$SingleParentEsId|$GetEsIdIn|$GetInChEsIdThAss|%' limit 1","IntAss");

				$PrctIntCount=get_val("select count(distinct (RgNo)) as IntPr from CtStuMarksMaster where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and `ChildEsId` LIKE '%$SingleParentEsId|$GetEsIdIn|$GetInChEsIdPr|%' limit 1","IntPr"); // and ObtMarks>0

				/* echo "<br>External--".  */$GetEsIdEx=get_val("select EsId from ExamSub where EsParent='$SingleParentEsId' and EsType='E' and EntryStat='1' and EsThPr='EX' limit 1","EsId");

				/*  echo "<br>External Theory--".  */$GetExChildEsIdTh=get_val("select EsId from ExamSub where EsParent='$GetEsIdEx' and EsType='H' and EntryStat='1' and EsThPr='TH' limit 1","EsId");


				/*  echo "<br>External TermWork--".  */$GetExChildEsIdTW=get_val("select EsId from ExamSub where EsParent='$GetEsIdEx' and EsType='H' and EntryStat='1' and EsThPr='TW' limit 1","EsId");

				/*  echo "<br>External Dessertation--".  */$GetExChildEsIdDS=get_val("select EsId from ExamSub where EsParent='$GetEsIdEx' and EsType='H' and EntryStat='1' and EsThPr='DS' limit 1","EsId");

				/*  echo "<br>External Project--".  */$GetExChildEsIdProj=get_val("select EsId from ExamSub where EsParent='$GetEsIdEx' and EsType='H' and EntryStat='1' and EsThPr='PO' limit 1","EsId");


				/* echo "<br>External Assessment--". */$GetExChildEsIdAss=get_val("select EsId from ExamSub where EsParent='$GetEsIdEx' and EsType='H' and EntryStat='1' and EsThPr='AS' limit 1","EsId");


				$TheoryEXtCount=get_val("select count(distinct (RgNo)) as ExtTh from CtStuMarksMaster where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and `ChildEsId` LIKE '%$SingleParentEsId|$GetEsIdEx|$GetExChildEsIdTh|%' limit 1","ExtTh");


				$TrmWrkEXtCount=get_val("select count(distinct (RgNo)) as ExtTW from CtStuMarksMaster where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and `ChildEsId` LIKE '%$SingleParentEsId|$GetEsIdEx|$GetExChildEsIdTW|%' limit 1","ExtTW");


				/*  echo "<br>External Oral--". */ $GetExChildEsIdOR=get_val("select EsId from ExamSub where EsParent='$GetEsIdEx' and EsType='H' and EntryStat='1' and EsThPr='OR' limit 1","EsId");
				   
				$OralEXtCount=get_val("select count(distinct (RgNo)) as ExtOR from CtStuMarksMaster where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and `ChildEsId` LIKE '%$SingleParentEsId|$GetEsIdEx|$GetExChildEsIdOR|%' limit 1","ExtOR");

				/* echo "<br>External Practical--". */ $GetExChildEsIdPr=get_val("select EsId from ExamSub where EsParent='$GetEsIdEx' and EsType='H' and EntryStat='1' and EsThPr='PR' limit 1","EsId");

				$PractEXtCount=get_val("select count(distinct (RgNo)) as ExtPrac from CtStuMarksMaster where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and `ChildEsId` LIKE '%$SingleParentEsId|$GetEsIdEx|$GetExChildEsIdPr|%' limit 1","ExtPrac");

				$DessEXtCount=get_val("select count(distinct (RgNo)) as ExteDss from CtStuMarksMaster where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and `ChildEsId` LIKE '%$SingleParentEsId|$GetEsIdEx|$GetExChildEsIdDS|%' limit 1","ExteDss");

				$ProjEXtCount=get_val("select count(distinct (RgNo)) as ExteProj from CtStuMarksMaster where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and `ChildEsId` LIKE '%$SingleParentEsId|$GetEsIdEx|$GetExChildEsIdProj|%' limit 1","ExteProj");

				$AssEXtCount=get_val("select count(distinct (RgNo)) as ExteAss from CtStuMarksMaster where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and `ChildEsId` LIKE '%$SingleParentEsId|$GetEsIdEx|$GetExChildEsIdAss|%' limit 1","ExteAss");
    /////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
	?>
	<tr>
		<td rowspan="2"> <?echo $ParentEsName;?></td>
	<!-- </tr>
	<tr> -->
	<td align="center"  rowspan="2"><?echo $GetStudCnt;?></td>
	<td align="center"  rowspan="2"><?echo $GetPresentStud;?></td>	
	<td align="center"  rowspan="2"><?echo $GetAbsentStud;?></td>			
	<?
	 foreach($ArrChildEsIdd as $key1 => $keyvalue1)
	 {
		 $ArrSingleSubChildEsIdd=$ArrSubChildEsIdd[$key1];
		$ArrChildSubEsName=$ArrSubChildEsNamee[$key1];
		 $ChildEsName=$ArrChildEsNamee[$key1];
		 $A=count($ArrSingleSubChildEsIdd);
		 /* ?><th colspan="<?echo $A;?>" style="text-align: center"><? echo $ChildEsName;?></th><? */
	 }
	foreach($ArrSubChildEsIdd as $key2 => $keyvalue2)
	{
		$ArrSingleSubChildEsIdd=$ArrSubChildEsIdd[$key2];
		foreach($ArrSingleSubChildEsIdd as $key3 => $keyvalue3)
		{
            $SubChildName =get_val("select EsName from ExamSub where EsId='$keyvalue3' and EsType='H' and EntryStat='1'","EsName");
			//$SubChildName=$ArrChildSubEsName[$key3];
            ?><td><?echo /* $keyvalue3 ." ". */$SubChildName;?></td><?
            
		}
	}print_r($ArrSingleSubChildEsIdd);
		?>
	</tr>
	<tr>
		<td><?echo $TheoryIntCount;?></td>
		<td></td>
		<td></td>
		<td></td>
		<td></td>
	</tr>
	<?
}?>
</tbody>
</table>
<?
            foreach($ArrParentEsId as $Index => $SingleParentEsId)
            {
                echo $ParentEsName=$ArrParentEsName[$Index];
                $ArrChildEsIdd=$ArrAllChildEsId[$Index]; 
                $ArrChildEsNamee=$ArrAllChildEsName[$Index]; 
                $ArrSubChildEsIdd=$ArrAllSubChildEsId[$Index]; 
                $ArrSubChildEsNamee=$ArrAllSubChildEsName[$Index];

                $GetStudCnt=get_val("select count(RgNo) as studcnt from CtStuWrkFlwElgMaster where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and WrkFlwId='5' and Extra1 LIKE '%|$SingleParentEsId|%' and ElgStat='1' limit 1","studcnt");

                $GetPresentStud=get_val("select count(distinct (RgNo)) as present from CtStuMarksMaster where  SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and EsId='$SingleParentEsId' and ChildEsId like '%|$SingleParentEsId|%' and ObtMarks>0 limit 1","present");

                $GetAbsentStud=get_val("select count(distinct (RgNo)) as absent from CtStuMarksMaster where  SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and EsId='$SingleParentEsId' and ChildEsId like '%|$SingleParentEsId|%' and ObtMarks<0 limit 1","absent");

                $GetPendngStud=$GetStudCnt-$GetPresentStud-$GetAbsentStud;

                /* echo "<br>Internal--". */ $GetEsIdIn=get_val("select EsId from ExamSub where EsParent='$SingleParentEsId' and EsType='E' and EntryStat='1' and EsThPr='IN' limit 1","EsId"); 

               /*  echo "<br>Theoty Internal --".  */$GetInChEsIdTh=get_val("select EsId from ExamSub where EsParent='$GetEsIdIn' and EsType='H' and EntryStat='1' and EsThPr='TH' limit 1","EsId");

                /* echo "<br>Practicl Internal --". */$GetInChEsIdPr=get_val("select EsId from ExamSub where EsParent='$GetEsIdIn' and EsType='H' and EntryStat='1' and EsThPr='PR' limit 1","EsId");

                $TheoryIntCount=get_val("select count(distinct (RgNo)) as IntTh from CtStuMarksMaster where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and `ChildEsId` LIKE '%$SingleParentEsId|$GetEsIdIn|$GetInChEsIdTh|%' limit 1","IntTh"); // and ObtMarks>0

                $PrctIntCount=get_val("select count(distinct (RgNo)) as IntPr from CtStuMarksMaster where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and `ChildEsId` LIKE '%$SingleParentEsId|$GetEsIdIn|$GetInChEsIdPr|%' limit 1","IntPr"); // and ObtMarks>0

                /* echo "<br>External--".  */$GetEsIdEx=get_val("select EsId from ExamSub where EsParent='$SingleParentEsId' and EsType='E' and EntryStat='1' and EsThPr='EX' limit 1","EsId");

               /*  echo "<br>External Theory--".  */$GetExChildEsIdTh=get_val("select EsId from ExamSub where EsParent='$GetEsIdEx' and EsType='H' and EntryStat='1' and EsThPr='TH' limit 1","EsId");

                $TheoryEXtCount=get_val("select count(distinct (RgNo)) as ExtTh from CtStuMarksMaster where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and `ChildEsId` LIKE '%$SingleParentEsId|$GetEsIdEx|$GetExChildEsIdTh|%' limit 1","ExtTh");

               /*  echo "<br>External Oral--". */ $GetExChildEsIdOR=get_val("select EsId from ExamSub where EsParent='$GetEsIdEx' and EsType='H' and EntryStat='1' and EsThPr='OR' limit 1","EsId");
               
                $OralEXtCount=get_val("select count(distinct (RgNo)) as ExtOR from CtStuMarksMaster where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and `ChildEsId` LIKE '%$SingleParentEsId|$GetEsIdEx|$GetExChildEsIdOR|%' limit 1","ExtOR");

                /* echo "<br>External Practical--". */ $GetExChildEsIdPr=get_val("select EsId from ExamSub where EsParent='$GetEsIdEx' and EsType='H' and EntryStat='1' and EsThPr='PR' limit 1","EsId");

                $PractEXtCount=get_val("select count(distinct (RgNo)) as ExtPrac from CtStuMarksMaster where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and `ChildEsId` LIKE '%$SingleParentEsId|$GetEsIdEx|$GetExChildEsIdPr|%' limit 1","ExtPrac");
                ?>
                <table id="myTable" class="table table-hover">
                    <thead>
                        <tr>
                            <th style="text-align: center; vertical-align:middle;" rowspan="2">No. of Students</th>
                            <th style="text-align: center; vertical-align:middle;" rowspan="2">Present Studens</th>
                            <th style="text-align: center; vertical-align:middle;" rowspan="2">Absent Studens</th>
                            <th style="text-align: center; vertical-align:middle;" rowspan="2">Pending Studens</th>
                        <!-- </tr>
                        <tr> -->
                            <?
                            
                            foreach($ArrChildEsIdd as $key1 => $keyvalue1)
                            {
                                $ArrSingleSubChildEsIdd=$ArrSubChildEsIdd[$key1];
                               $ArrChildSubEsName=$ArrSubChildEsNamee[$key1];
                                $ChildEsName=$ArrChildEsNamee[$key1];
                                $A=count($ArrSingleSubChildEsIdd);
                                ?><th colspan="<?echo $A;?>" style="text-align: center"><? echo $ChildEsName;?></th><?
                            }
                            ?></tr><tr><?
                            foreach($ArrSubChildEsIdd as $key2 => $keyvalue2)
                            {
                                $ArrSingleSubChildEsIdd=$ArrSubChildEsIdd[$key2];
                                foreach($ArrSingleSubChildEsIdd as $key3 => $keyvalue3)
                                {
                                    $SubChildName =get_val("select EsName from ExamSub where EsId='$keyvalue3' and EsType='H' and EntryStat='1'","EsName");
                                   //$SubChildName=$ArrChildSubEsName[$key3];
                                    ?><th><?echo $keyvalue3 ." ".$SubChildName;?></th><?
                                  
                                }
                            }
                            ?>
                        </tr>
                    <thead>   
                    <tbody>
                    <?if($GetStudCnt==0)
                    {
                        ?><tr><td  colspan="4" style="text-align: center">No Record Found...!</td></tr><?
                    }
                    else
                    {?>
                        <tr>
                            <td style="text-align: center"><?echo $GetStudCnt;?></td>
                            <td style="text-align: center"><?echo $GetPresentStud;?></td>
                            <td style="text-align: center"><?echo $GetAbsentStud;?></td>
                            <td style="text-align: center"><?echo $GetPendngStud;?></td>
                            <td style="text-align: center"><?echo $TheoryIntCount;?></td>
                            <td style="text-align: center"><?echo $PrctIntCount;?></td>
                            <td style="text-align: center"><?echo $TheoryEXtCount;?></td>
                            <td style="text-align: center"><?echo $OralEXtCount;?></td>
                            <td style="text-align: center"><?echo $PractEXtCount;?></td>
                        </tr>
                    <? } ?>
                    </tbody>    
                </table>
<?
            }   
?>