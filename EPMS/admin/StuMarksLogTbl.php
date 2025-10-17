
<?
 $SqlSub="select EsId, EsName from ExamSub where EsType='S' and EntryStat='1' and EsEmId='$EmId' and EsStrId='$sel_branch' ORDER BY EsId ";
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

        $SubChildSql="select EsId, EsName,concat(EsPassMarks,'/',EsMaxMarks) as Marks from ExamSub where EsParent='$EsId' and EsType='H' and EntryStat='1'";
        $ResSubChildSql=fexecute($SubChildSql);
        unset($ArrSubChildEsId);unset($ArrSubChildEsName);
        while($GetRes2=farray_fetch($ResSubChildSql))
        {
            extract($GetRes2);
            $ArrSubChildEsId[]=$EsId;
            $ArrSubChildEsName[]=$EsName;
            $ArrSubChildMarks[]=$Marks;
			
        }
        $ArrSubChEsId[]=$ArrSubChildEsId;
        $ArrSubChEsName[]=$ArrSubChildEsName;
        $ArrSubChEsMarks[]=$ArrSubChildMarks;
    }
    $ArrAllChildEsId[]=$ArrChildEsId;
    $ArrAllChildEsName[]=$ArrChildEsName;
    $ArrAllSubChildEsId[]=$ArrSubChEsId;
    $ArrAllSubChildEsName[]=$ArrSubChEsName;
    $ArrAllSubChildEsMarks[]=$ArrSubChEsMarks;
}
?>
 <table id="myTable" class="table table-hover" ><?
foreach($ArrParentEsId as $Index => $SingleParentEsId)
{
	$ParentEsName=$ArrParentEsName[$Index];
	$ArrChildEsIdd=$ArrAllChildEsId[$Index]; 
	$ArrChildEsNamee=$ArrAllChildEsName[$Index]; 
	$ArrSubChildEsIdd=$ArrAllSubChildEsId[$Index]; 
	$ArrSubChildMinMaxMarks=$ArrAllSubChildEsMarks[$Index]; 
	$ArrSubChildEsNamee=$ArrAllSubChildEsName[$Index];
	unset($SubjectWiseChildEsId);
	foreach($ArrChildEsIdd as $IndexE=> $HeadEId)
	{
		$ArrHeadesId=$ArrSubChildEsIdd[$IndexE];
		foreach($ArrHeadesId as $HeadHId)
		{
			 $SubjectWiseChildEsId[]="|".$SingleParentEsId."|".$HeadEId."|".$HeadHId."|"; 
		}
	}
	$ImplodeChildIdd="'".implode("','", $SubjectWiseChildEsId)."'";
	$SqlCtStuWrkFlwElgMaster="select e.RgNo, e.Extra1,m.EsId,group_concat(m.ObtMarks) as ObtMarks ,group_concat(m.ChildEsId) as ChildEsId1,group_concat(m.EntryTime)as EntryTime,group_concat(m.EntryUser)as EntryUser,group_concat(m.IpAddress) as IpAddress,group_concat(m.MacAddress)  as MacAddress from CtStuWrkFlwElgMaster as e join CtStuMarksMasterLog as m on e.SnNo=m.SnNo and  e.ExmId=m.ExmId and e.EmId=m.EmId and e.CgId=m.CgId  and e.RgNo=m.RgNo where e.SnNo='$sel_session' and e.ExmId='$ExmId' and e.EmId='$EmId' and e.WrkFlwId='5' and e.CgId='$sel_college' and m.EsId='$SingleParentEsId' and m.ChildEsId in ($ImplodeChildIdd) and e.ElgStat='1'  group by RgNo,EsId order by RgNo,EsId,EntryTime asc";
	$ResSqlCtStuWrkFlwElgMaster=fexecute($SqlCtStuWrkFlwElgMaster);
	unset($ArrObtMarks);unset($ArrChildEsIdSubjectwise);unset($ArrEntryTime);unset($ArrEntryUser);unset($ArrIpAddress); unset($ArrMacAddress);unset($ArrRgNo); unset($ArrEsId);unset($ArrNamee);
	while($DataResSqlCtStuWrkFlwElgMaster=farray_fetch($ResSqlCtStuWrkFlwElgMaster))
	{
		extract($DataResSqlCtStuWrkFlwElgMaster);
		$ArrObtMarks[]=explode(',',$ObtMarks);
		$ArrChildEsIdSubjectwise[]=explode(',',$ChildEsId1);
		$ArrEntryTime[]=explode(',',$EntryTime);
		$ArrEntryUser[]=explode(',',$EntryUser);
		$ArrIpAddress[]=explode(',',$IpAddress);
		$ArrMacAddress[]=explode(',',$MacAddress);
		$ArrRgNo[]=$RgNo;
		if(in_array($RgNo,$ArrRgNoForName))
		{
			$Namee=$ArrForName[array_search($RgNo,$ArrRgNoForName)];
		}
		else
		{
			$ArrRgNoForName[]=$RgNo;
			$SqlIcr="select concat(Name,' ',Father,' ',CfLastName) as Namee from icrregnforms where RgNo='$RgNo' limit 1";
			$ResIcr=fexecute($SqlIcr);
			$DataIcr=farray_fetch($ResIcr);
			extract($DataIcr);
			$ArrForName[]=$Namee;
		}
		
		$ArrNamee[]=$Namee;
		$ArrEsId[]=$EsId;
		
	}
?>
	<thead>
		<tr>
			<th style="text-align: left; vertical-align:middle;" colspan="3" ><?  echo $ParentEsName;?></th>
			
			<? 
			foreach($ArrChildEsNamee as $Indexe=> $HeadE)
			{
				$ArrHeades=$ArrSubChildEsNamee[$Indexe];
				?><th style="text-align: center; vertical-align:middle;" colspan="<? echo count($ArrHeades);?>"><? echo $HeadE;?></th><?
			}?>
			
		</tr>
		<tr>
			<th style="text-align: center; vertical-align:middle;" width="2%">Sr.No.</th>
			<th style="text-align: left; vertical-align:middle;" width="10%">Name of Students</th>
			<th style="text-align: left; vertical-align:middle;" width="5%">PR NO</th>
			<?$Cou=0;
			foreach($ArrChildEsNamee as $IndexE=> $HeadE)
			{
				$ArrHeades=$ArrSubChildEsNamee[$IndexE];
				$ArrMinMaxMarks=$ArrSubChildMinMaxMarks[$IndexE];
				foreach($ArrHeades as $key=> $HeadH)
				{	$Cou++;
					?><th style="text-align: center; vertical-align:middle;" ><? echo $HeadH."  " . $ArrMinMaxMarks[$key];?></th><?
				}
			}?>
		</tr>
	</thead>
	<tbody>
	<?$o=1;
	 $TotalColum=$Cou+3;
	if(!empty($ArrRgNo))
	{
		foreach($ArrRgNo as $IndexRgNo=>$RgNo)
		{
			$EsId=$ArrEsId[$IndexRgNo];
			$Name=$ArrNamee[$IndexRgNo];
			
			if($EsId==$SingleParentEsId)
			{
				unset($StudentWiseChildEsId);unset($StudentWiseObtMarks);unset($StudentWiseEntryTime);unset($StudentWiseEntryUser);unset($StudentWiseIpAddress);unset($StudentWiseMacAddress);
				$StudentWiseChildEsId=$ArrChildEsIdSubjectwise[$IndexRgNo];
				$StudentWiseObtMarks=$ArrObtMarks[$IndexRgNo];
				$StudentWiseEntryTime=$ArrEntryTime[$IndexRgNo];
				$StudentWiseEntryUser=$ArrEntryUser[$IndexRgNo];
				$StudentWiseIpAddress=$ArrIpAddress[$IndexRgNo];
				$StudentWiseMacAddress=$ArrMacAddress[$IndexRgNo];
				
				
				?>
				<tr>
					<td align="center"><? echo $o++;?></td>
					<td><? echo $Name;?></td>
					<td><? echo $RgNo;?></td><?
					foreach($ArrChildEsIdd as $IndexE=> $HeadEId)
					{
						$ArrHeadesId=$ArrSubChildEsIdd[$IndexE];
						foreach($ArrHeadesId as $HeadHId)
						{
							 $SubjectWiseChildEsId="|".$SingleParentEsId."|".$HeadEId."|".$HeadHId."|"; 
							?><td >
								<table class="table">
									<tr>
										<td>Obt Mks</td>
										<td>Entry Time</td>
										<td>Entry User</td>
										<td>IP Add</td>
										<td>Mac Add</td>
									</tr>
								<?
								foreach($StudentWiseChildEsId as $IndexChilEsId=> $ChildEsId )
								{
									if($ChildEsId==$SubjectWiseChildEsId)
									{?>
										<tr>
											<td align="center"><? echo $StudentWiseObtMarks[$IndexChilEsId];?></td>
											<td><? echo $StudentWiseEntryTime[$IndexChilEsId];?></td>
											<td>
												<? 
												$UserId=$StudentWiseEntryUser[$IndexChilEsId];
												if(in_array($UserId,$ArrUserId))
												{
													$UserName=$ArrUserName[array_search($UserId,$ArrUserId)];
												}
												else
												{
													$UserName=get_val("SELECT uname FROM `CtLogin` where login_id='$UserId' limit 1","uname");
													$ArrUserId[]=$UserId;
													$ArrUserName[]=$UserName;
												}
												echo $UserName;?>
											</td>
											<td><? echo $StudentWiseIpAddress[$IndexChilEsId];?></td>
											<td><? echo $StudentWiseMacAddress[$IndexChilEsId];?></td>
										</tr>	<?
									}
									
								}
								?>
								
								</table>
							</td><?
						}
					}?>
				</tr><?
			}
		}
	}
	else
	{
		?><tr><td colspan="<?echo $TotalColum;?>" align="center" height="50Px"> Data Not Found </td></tr><?
	}
	?>
	</tbody><?
}
?>
</table>

