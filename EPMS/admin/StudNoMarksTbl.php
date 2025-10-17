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
<!-- <table id="myTable" class="table table-hover">
    <thead>
        <tr>
            <th >Subject</th>
            <th style="text-align: center">No. of Students</th>
            <th style="text-align: center">Absent Students</th>
            <th style="text-align: center">Present Students</th>
            <th style="text-align: center">Internal obtained Marks</th>
            <th style="text-align: center">External obtained Marks</th>
        </tr>
    </thead>
    <tbody>
        <?
           // $CourseName=get_val("SELECT * FROM `Courses` where CfFcId='$sel_faculty' and CfCoId='$sel_course' limit 1","CoName");
            $Sql=" select * from ExamSub where EsType='S' and EsThPr='S' and EsEmId='$EmId' and EsStrId='$sel_branch' and EntryStat='1' ORDER BY EsId";
            $ResSql=fexecute($Sql);
            while($GetRes=farray_fetch($ResSql))
            {
                    extract($GetRes);
                    $GetStudCnt=get_val("select count(RgNo) as studcnt from CtStuWrkFlwElgMaster where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and WrkFlwId='5' and Extra1 LIKE '%|$EsId|%' and ElgStat='1' limit 1","studcnt");
                    //echo "<br>select count(RgNo) as studcnt from CtStuWrkFlwElgMaster where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and WrkFlwId='5' and Extra1 LIKE '%|$EsId|%' limit 1";
                    $ArrTotCnt[]= $GetStudCnt;

                    $GetPresentStud=get_val("select count(distinct (RgNo)) as present from CtStuMarksMaster where  SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and EsId='$EsId' and ObtMarks>0 limit 1","present");

                    $GetEsIdI=get_val("select EsId from ExamSub where EsParent='$EsId' and EsType='E' and EntryStat='1' and EsName='Internal'","EsId");
                    //echo "<br>select EsId from ExamSub where EsParent='$EsId' and EsType='E' and EntryStat='1' and EsName='Internal'";

                    $GetEsIdE=get_val("select EsId from ExamSub where EsParent='$EsId' and EsType='E' and EntryStat='1' and EsName='External'","EsId");

                    $GetInternalCnt=get_val("select count(distinct (RgNo)) as sum  from CtStuMarksMaster where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and ObtMarks>0 and EsId='$EsId' and ChildEsId LIKE '%|$EsId|$GetEsIdI|%'","sum");

                   // echo "<br>select count(distinct (RgNo)) as sum  from CtStuMarksMaster where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and EsId='$EsId' and ObtMarks>0 and ChildEsId LIKE '%|$EsId|$GetEsIdI|%'";
                    

                   // echo "<br>select count(ObtMarks) as sum  from CtStuMarksMaster where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and EsId='$EsId' and ChildEsId LIKE '%|$EsId|$GetEsIdI|%'";

                    $GetExternalCnt=get_val("select count(distinct (RgNo)) as sum  from CtStuMarksMaster where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and ObtMarks>0 and EsId='$EsId' and ChildEsId LIKE '%|$EsId|$GetEsIdE|%'","sum");

                    $ArrPrsntCnt[]= $GetPresentStud;
                    $GetAbsentStud=$GetStudCnt-$GetPresentStud;
                    $ArrAbsntCnt[]= $GetAbsentStud;
                    ?>
                    <tr>
                        <td><?echo $EsName;?></td>
                        <td align="center"><?echo $GetStudCnt;?></td>
                        <td align="center"><?echo $GetAbsentStud;?></td>
                        <td align="center"><?echo $GetPresentStud;?></td>
                        <td align="center"><?echo $GetInternalCnt;?></td>
                        <td align="center"><?echo $GetExternalCnt;?></td>
                    </tr>
                    <?
            } 
        ?>
        <thead>
        <tr>
            <th >total</th>
            <th style="text-align: center"><?echo array_sum($ArrTotCnt);?></th>
            <th style="text-align: center"><?echo array_sum($ArrAbsntCnt);?></th>
            <th style="text-align: center"><?echo array_sum($ArrPrsntCnt);?></th>
        </tr>
        </thead> 
    </tbody>
</table> -->
<?
////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
$SqlSub="select EsId, EsName from ExamSub where EsType='S' and EntryStat='1' and EsEmId='$EmId' and EsStrId='$sel_branch' ORDER BY EsId";
$ResSub=fexecute($SqlSub);
?> 
	  <table id="myTable" class="table table-hover">
		<thead>
			<tr>
				<th style="text-align: left; vertical-align:middle;" >Subjects</th>
				<th style="text-align: center; vertical-align:middle;" >No. of Students</th>
				<th style="text-align: center; vertical-align:middle;" >Present Studens</th>
				<th style="text-align: center; vertical-align:middle;" >Absent Studens</th>
				<!-- <th style="text-align: center; vertical-align:middle;" >Pending Studens</th> -->
				<th style="text-align: center; vertical-align:middle;"  colspan="7">Internal</th>
				<th style="text-align: center; vertical-align:middle;" colspan="7">External</th>
			</tr>
		</thead>  
		<tbody> 
			<tr>
			<?
			$sql_s="select CdCode, CdDesc from " . TABLE_CODES ." where CdType='EHIH' $condition order by CdSeq";
			$Res_s=fexecute($sql_s);
			while($GetRes_s=farray_fetch($Res_s))
			{
				extract($GetRes_s);
				//echo "|". $CdCode;
				$CdDescArray[]=$CdDesc;
			}
			?>
			
				<!-- <td></td> -->
				<td></td>
				<td></td>
				<td></td> 
				<td></td>
				<?foreach($CdDescArray as $key => $value)
				{?>
				   <td style="text-align: center;"><?echo $value;?></td>
				<?}
				foreach($CdDescArray as $key2 => $value2)
				{?>
				   <td style="text-align: center;"><?echo $value2;?></td>
				<?}
				?>
			</tr>
		
		<?while($GetRes=farray_fetch($ResSub))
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
		
		foreach($ArrParentEsId as $Index => $SingleParentEsId)
			{
				
				$ParentEsName=$ArrParentEsName[$Index];
				
				$GetStudCnt=get_val("select count(RgNo) as studcnt from CtStuWrkFlwElgMaster where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and WrkFlwId='5' and CgId='$sel_college' and  Extra1 LIKE '%|$SingleParentEsId|%' and ElgStat='1' limit 1","studcnt");


				$GetPresentStud=get_val("select count(distinct (RgNo)) as present from CtStuMarksMaster where  SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and CgId='$sel_college' and EsId='$SingleParentEsId' and ChildEsId like '%|$SingleParentEsId|%' and ObtMarks>=0 limit 1","present");
				
			
				$GetAbsentStud=get_val("select count(distinct (RgNo)) as absent from CtStuMarksMaster where  SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and CgId='$sel_college' and EsId='$SingleParentEsId' and ChildEsId like '%|$SingleParentEsId|%' and ObtMarks like '%-11%' limit 1","absent");

				//$GetPresentStud=$GetStudCnt-$GetAbsentStud;

				//$GetPendngStud=$GetStudCnt-$GetPresentStud-$GetAbsentStud;

				/* echo "<br>Internal--". */ $GetEsIdIn=get_val("select EsId from ExamSub where EsParent='$SingleParentEsId' and EsType='E' and EntryStat='1' and EsThPr='IN' limit 1","EsId"); 

				 /* echo "<br>Theoty Internal --". */ $GetInChEsIdTh=get_val("select EsId from ExamSub where EsParent='$GetEsIdIn' and EsType='H' and EntryStat='1' and EsThPr='TH' limit 1","EsId");

				 /* echo "<br>Theory TermWork --". */ $GetInChEsIdThTW=get_val("select EsId from ExamSub where EsParent='$GetEsIdIn' and EsType='H' and EntryStat='1' and EsThPr='TW' limit 1","EsId");

				 /* echo "<br>Theory Dessertation --". */ $GetInChEsIdThDS=get_val("select EsId from ExamSub where EsParent='$GetEsIdIn' and EsType='H' and EntryStat='1' and EsThPr='DS' limit 1","EsId");

				 /* echo "<br>Theory Project --". */ $GetInChEsIdThPROJ=get_val("select EsId from ExamSub where EsParent='$GetEsIdIn' and EsType='H' and EntryStat='1' and EsThPr='PO' limit 1","EsId");


				 /* echo "<br>Theory Oral --". */ $GetInChEsIdThOR=get_val("select EsId from ExamSub where EsParent='$GetEsIdIn' and EsType='H' and EntryStat='1' and EsThPr='OR' limit 1","EsId");

				 /* echo "<br>Theory Assessment --".  */$GetInChEsIdThAss=get_val("select EsId from ExamSub where EsParent='$GetEsIdIn' and EsType='H' and EntryStat='1' and EsThPr='AS' limit 1","EsId");


				/* echo "<br>Practicl Internal --". */$GetInChEsIdPr=get_val("select EsId from ExamSub where EsParent='$GetEsIdIn' and EsType='H' and EntryStat='1' and EsThPr='PR' limit 1","EsId");

				$TheoryIntCount=get_val("select count(distinct (RgNo)) as IntTh from CtStuMarksMaster where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and CgId='$sel_college' and `ChildEsId` LIKE '%|$SingleParentEsId|$GetEsIdIn|$GetInChEsIdTh|%' and ObtMarks>0 limit 1","IntTh"); // and ObtMarks>0

				$TremWrkIntCount=get_val("select count(distinct (RgNo)) as IntTW from CtStuMarksMaster where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and CgId='$sel_college' and  `ChildEsId` LIKE '%|$SingleParentEsId|$GetEsIdIn|$GetInChEsIdThTW|%' and ObtMarks>0 limit 1","IntTW");

				$DSIntCount=get_val("select count(distinct (RgNo)) as IntDS from CtStuMarksMaster where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and CgId='$sel_college' and `ChildEsId` LIKE '%|$SingleParentEsId|$GetEsIdIn|$GetInChEsIdThDS|%' and ObtMarks>0 limit 1","IntDS");

				$PROjIntCount=get_val("select count(distinct (RgNo)) as IntProj from CtStuMarksMaster where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and CgId='$sel_college' and `ChildEsId` LIKE '%|$SingleParentEsId|$GetEsIdIn|$GetInChEsIdThPROJ|%' and ObtMarks>0 limit 1","IntProj");

				$ORIntCount=get_val("select count(distinct (RgNo)) as IntOR from CtStuMarksMaster where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and CgId='$sel_college' and `ChildEsId` LIKE '%|$SingleParentEsId|$GetEsIdIn|$GetInChEsIdThOR|%' and ObtMarks>0 limit 1","IntOR");

				$AssIntCount=get_val("select count(distinct (RgNo)) as IntAss from CtStuMarksMaster where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and CgId='$sel_college' and `ChildEsId` LIKE '%|$SingleParentEsId|$GetEsIdIn|$GetInChEsIdThAss|%' and ObtMarks>0 limit 1","IntAss");

				$PrctIntCount=get_val("select count(distinct (RgNo)) as IntPr from CtStuMarksMaster where SnNo='$sel_session' and ExmId='$ExmId' and CgId='$sel_college' and EmId='$EmId' and `ChildEsId` LIKE '%|$SingleParentEsId|$GetEsIdIn|$GetInChEsIdPr|%' and ObtMarks>0 limit 1","IntPr"); // and ObtMarks>0

				/* echo "<br>External--".  */$GetEsIdEx=get_val("select EsId from ExamSub where EsParent='$SingleParentEsId' and EsType='E' and EntryStat='1' and EsThPr='EX' limit 1","EsId");

				/*  echo "<br>External Theory--".  */$GetExChildEsIdTh=get_val("select EsId from ExamSub where EsParent='$GetEsIdEx' and EsType='H' and EntryStat='1' and EsThPr='TH' limit 1","EsId");


				/*  echo "<br>External TermWork--".  */$GetExChildEsIdTW=get_val("select EsId from ExamSub where EsParent='$GetEsIdEx' and EsType='H' and EntryStat='1' and EsThPr='TW' limit 1","EsId");

				/*  echo "<br>External Dessertation--".  */$GetExChildEsIdDS=get_val("select EsId from ExamSub where EsParent='$GetEsIdEx' and EsType='H' and EntryStat='1' and EsThPr='DS' limit 1","EsId");

				/*  echo "<br>External Project--".  */$GetExChildEsIdProj=get_val("select EsId from ExamSub where EsParent='$GetEsIdEx' and EsType='H' and EntryStat='1' and EsThPr='PO' limit 1","EsId");


				/* echo "<br>External Assessment--". */$GetExChildEsIdAss=get_val("select EsId from ExamSub where EsParent='$GetEsIdEx' and EsType='H' and EntryStat='1' and EsThPr='AS' limit 1","EsId");


                $TheoryEXtCount=get_val("select count(distinct (RgNo)) as ExtTh from CtStuMarksMaster where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and CgId='$sel_college' and `ChildEsId` LIKE '%|$SingleParentEsId|$GetEsIdEx|$GetExChildEsIdTh|%' and ObtMarks>0 limit 1","ExtTh");
               // echo "<br>select count(distinct (RgNo)) as ExtTh from CtStuMarksMaster where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and CgId='$sel_college' and `ChildEsId` LIKE '%|$SingleParentEsId|$GetEsIdEx|$GetExChildEsIdTh|%' and ObtMarks>0 limit 1";


				$TrmWrkEXtCount=get_val("select count(distinct (RgNo)) as ExtTW from CtStuMarksMaster where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and CgId='$sel_college' and `ChildEsId` LIKE '%|$SingleParentEsId|$GetEsIdEx|$GetExChildEsIdTW|%' and ObtMarks>0 limit 1","ExtTW");


				/*  echo "<br>External Oral--". */ $GetExChildEsIdOR=get_val("select EsId from ExamSub where EsParent='$GetEsIdEx' and EsType='H' and EntryStat='1' and EsThPr='OR' limit 1","EsId");
				   
				$OralEXtCount=get_val("select count(distinct (RgNo)) as ExtOR from CtStuMarksMaster where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and CgId='$sel_college' and `ChildEsId` LIKE '%|$SingleParentEsId|$GetEsIdEx|$GetExChildEsIdOR|%' and ObtMarks>0 limit 1","ExtOR");

				/* echo "<br>External Practical--". */ $GetExChildEsIdPr=get_val("select EsId from ExamSub where EsParent='$GetEsIdEx' and EsType='H' and EntryStat='1' and EsThPr='PR' limit 1","EsId");

				$PractEXtCount=get_val("select count(distinct (RgNo)) as ExtPrac from CtStuMarksMaster where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and CgId='$sel_college' and `ChildEsId` LIKE '%|$SingleParentEsId|$GetEsIdEx|$GetExChildEsIdPr|%' and ObtMarks>0 limit 1","ExtPrac");

				$DessEXtCount=get_val("select count(distinct (RgNo)) as ExteDss from CtStuMarksMaster where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and CgId='$sel_college' and `ChildEsId` LIKE '%|$SingleParentEsId|$GetEsIdEx|$GetExChildEsIdDS|%' and ObtMarks>0 limit 1","ExteDss");

				$ProjEXtCount=get_val("select count(distinct (RgNo)) as ExteProj from CtStuMarksMaster where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and CgId='$sel_college' and `ChildEsId` LIKE '%|$SingleParentEsId|$GetEsIdEx|$GetExChildEsIdProj|%' and ObtMarks>0 limit 1","ExteProj");

				$AssEXtCount=get_val("select count(distinct (RgNo)) as ExteAss from CtStuMarksMaster where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and CgId='$sel_college' and `ChildEsId` LIKE '%|$SingleParentEsId|$GetEsIdEx|$GetExChildEsIdAss|%' and ObtMarks>0 limit 1","ExteAss");

				?>
				<tr>
					<td style="text-align: left"><?echo $ParentEsName;?></td>
					<td style="text-align: center"><?echo $GetStudCnt;?></td>
					<td style="text-align: center"><?echo $GetPresentStud;?></td>
					<td style="text-align: center"><?echo $GetAbsentStud;?></td>
					<!-- <td style="text-align: center"><?echo $GetPendngStud;?></td> -->
					<? 
						/* if($GetInChEsIdThDS=='')
						{$DSIntCount="NA";}
						elseif($DSIntCount=="0"){$DSIntCount='0';} */

						//////////////////////////
						if($GetInChEsIdTh==''){$TheoryIntCount="NA";}elseif($TheoryIntCount=="0"){$TheoryIntCount='0';}
						if($GetInChEsIdThTW==''){$TremWrkIntCount="NA";}elseif($TremWrkIntCount=="0"){$TremWrkIntCount='0';}
						if($GetInChEsIdPr==''){$PrctIntCount="NA";}elseif($PrctIntCount=="0"){$PrctIntCount='0';}
						if($GetInChEsIdThDS==''){$DSIntCount="NA";}elseif($DSIntCount=="0"){$DSIntCount='0';}
						if($GetInChEsIdThPROJ==''){$PROjIntCount="NA";}elseif($PROjIntCount=="0"){$PROjIntCount='0';}
						if($GetInChEsIdThOR==''){$ORIntCount="NA";}elseif($ORIntCount=="0"){$ORIntCount='0';}
						if($GetInChEsIdThAss==''){$AssIntCount="NA";}elseif($AssIntCount=="0"){$AssIntCount='0';}
						if($GetExChildEsIdTh==''){$TheoryEXtCount="NA";}elseif($TheoryEXtCount=="0"){$TheoryEXtCount='0';}
						if($GetExChildEsIdTW==''){$TrmWrkEXtCount="NA";}elseif($TrmWrkEXtCount=="0"){$TrmWrkEXtCount='0';}
						if($GetExChildEsIdOR==''){$OralEXtCount="NA";}elseif($OralEXtCount=="0"){$OralEXtCount='0';}
						if($GetExChildEsIdPr==''){$PractEXtCount="NA";}elseif($PractEXtCount=="0"){$PractEXtCount='0';}
						if($GetExChildEsIdDS==''){$DessEXtCount="NA";}elseif($DessEXtCount=="0"){$DessEXtCount='0';}
						if($GetExChildEsIdProj==''){$ProjEXtCount="NA";}elseif($ProjEXtCount=="0"){$ProjEXtCount='0';}
						if($GetExChildEsIdAss==''){$AssEXtCount="NA";}elseif($AssEXtCount=="0"){$AssEXtCount='0';}

					?>
					<td style="text-align: center"><?echo $A=$GetPresentStud-$TheoryIntCount;?></td>
					<td style="text-align: center"><?echo $B=$GetPresentStud-$TremWrkIntCount?></td>
					<td style="text-align: center"><?echo $C=$GetPresentStud-$PrctIntCount;?></td>
					<td style="text-align: center"><?echo $D=$GetPresentStud-$DSIntCount;?></td>
					<td style="text-align: center"><?echo $E=$GetPresentStud-$PROjIntCount;?></td>
					<td style="text-align: center"><?echo $F=$GetPresentStud-$ORIntCount;?></td>
					<td style="text-align: center"><?echo $G=$GetPresentStud-$AssIntCount;?></td>
					<td style="text-align: center"><?echo "NA";?></td>
					<td style="text-align: center"><?echo $H=$GetPresentStud-$TheoryEXtCount;//$H=$TheoryEXtCount-$GetPresentStud;?></td>
					<td style="text-align: center"><?echo $I=$GetPresentStud-$TrmWrkEXtCount;?></td>
					<td style="text-align: center"><?echo $J=$GetPresentStud-$PractEXtCount;?></td>
					<td style="text-align: center"><?echo $K=$GetPresentStud-$DessEXtCount;?></td>
					<td style="text-align: center"><?echo $L=$GetPresentStud-$ProjEXtCount;?></td>
					<td style="text-align: center"><?echo $M=$GetPresentStud-$OralEXtCount;?></td>
					<td style="text-align: center"><?echo $N=$GetPresentStud-$AssEXtCount;?></td>
					
				</tr>
        <?}?>
			</tbody>    
        </table>
