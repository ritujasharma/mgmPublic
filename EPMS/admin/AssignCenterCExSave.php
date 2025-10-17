<?
session_start();
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");
extract($_POST);
$ShowPagination=1;
?><script>$("#rowcount").val('');</script><?
if($_REQUEST['spcl_value']=='Session')
{
	?><script type="text/javascript">$(".abc").hide(); $("#print").attr("disabled",true); </script>  <?
    $ArrBlank=["AdmModeType","AdmModeLevel","AdmModeId","sel_state","sel_district"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
}
elseif($_REQUEST['spcl_value']=='FlushTextBoxes1')
{
	?><script type="text/javascript">$(".abc").hide(); $("#print").attr("disabled",true); </script>  <?
    $ArrBlank=["AdmModeLevel","AdmModeId","sel_state","sel_district"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
}
elseif($_REQUEST['spcl_value']=='ShowAdmModeTyp')
{
	?><script type="text/javascript">$(".abc").hide(); $("#print").attr("disabled",true); </script>  <?
    $ArrBlank=["AdmModeId","sel_state","sel_district"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    SelectAdmModeType(" and AdmModeLevel='$AdmModeLevel' and AdmModeType='$AdmModeType' and AdmModeId in (SELECT CShAdmModeId FROM `CoSchedules` where CShSnNo='$sel_session' and CShStatus>='1') ",'1',"form-control input-sm",'AdmModeId','ajax_combo3("AssignCenterCExSave.php","#assign_center","#Res","",".body_overlay","FlushVar2")','1',"Admission Mode Child");
}
elseif($_REQUEST['spcl_value']=='FlushVar2')
{
	?><script type="text/javascript">$(".abc").hide(); $("#print").attr("disabled",true); </script>  <?
    $ArrBlank=['sel_state','sel_district'];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<? echo $Element;?>").val("");
		</script><?
    }
}
elseif($_GET['spcl_value']=='state')
{
	?><script type="text/javascript">$(".abc").hide(); $("#print").attr("disabled",true); </script>  <?
	$ValidArray=['sel_state','sel_district'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    } 
	select_state("1","1","","",$disabled,"",'ajax_combo3("AssignCenterCExSave.php","#assign_center","#Division","",".body_overlay","Division")',"","",'1');
}

elseif($_GET['spcl_value']=='Division')
{
	?><script type="text/javascript">$(".abc").hide(); $("#print").attr("disabled",true); </script>  <?
     
    select_district("1","1","","form-control input-sm chosen",$disabled,"1",'ajax_combo3("AssignCenterCExSave.php","#assign_center","#ShowList","",".body_overlay","ShowList")',"1","","",$sel_state,"",'1');
}
elseif($_GET['spcl_value']=='ShowBlocks')
{
	$Arrdel_id=explode('*',$_REQUEST['del_id']);
	$CgId=$Arrdel_id[1];
	$BlckWiseIntake=$Arrdel_id[2];
	$BlockName=array_filter(explode('|',$Arrdel_id[3]));
	$TNoOfBlocks='';
	if(in_array($CgId,$AssignCgId))
	{
		$TNoOfBlocks=$CentBlock[array_search($CgId,$AssignCgId)];
	}
	
	if(!empty($TNoOfBlocks))
	{
		for($b=1;$b<=$TNoOfBlocks;$b++)
		{
			?><input type="text" name="Block_<? echo $CgId;?>[]"  id="Block_<? echo $b.$CgId;?>" placeholder="Block <?  echo $b;?>"  value="<? echo $BlockName[$b]; ?>"><br><?
		}
	}

	?><script>ajax_combo3("AssignCenterCExSave.php","#assign_center","#TdBCapacity_<? echo $CgId;?>","",".body_overlay","ShowBlockCapacity","<? echo '*'.$CgId.'*'.$BlckWiseIntake.'*'; ?>")</script><?

}
elseif($_GET['spcl_value']=='ShowBlockCapacity')
{
	$Arrdel_id=explode('*',$_REQUEST['del_id']);
	$CgId=$Arrdel_id[1];
	$BlckWiseIntake=array_filter(explode('|',$Arrdel_id[2]));
	if(in_array($CgId,$AssignCgId))
	{
		$TNoOfBlocks=$CentBlock[array_search($CgId,$AssignCgId)];
	}
	
	if(!empty($TNoOfBlocks))
	{
		for($b=1;$b<=$TNoOfBlocks;$b++)
		{
			?><input type="number" name="BlkCapacity_<? echo $CgId;?>[]"  id="BlkCapacity_<?  echo $CgId."_".$b;?>" placeholder="Block Capacity<? echo $b;?>" value="<? echo $BlckWiseIntake[$b]; ?>" ><br><?
		}
	}
}
elseif($_GET['spcl_value']=='ShowList')
{
	?><script type="text/javascript">$(".abc").show(); $("#print").attr("disabled",false); </script>  <?
    include('AssignCenterCExTbl.php');
}
elseif($_GET['spcl_value']=='ShowAutoCalConfig')
{
	
	?><script type="text/javascript">$(".abc").show(); $("#print").attr("disabled",false); </script>  <?
	foreach($AssignCgId as $Key => $CgId)
	{
		$TotalIntake=$CentIntake[$Key];
		$TotalBlock=$CentBlock[$Key];
		$CenertNo=$CentNo[$Key];
		$IsCapacity=$_REQUEST["IsCapacity_".$CgId];
		if(!empty($IsCapacity) )
		{
			unset($ArrBlockNa);
			unset($ArrBlockCapacity);
			unset($ArrBlockCapacityX);
			 $z=intval($TotalBlock/26);
			for($i=0;$i<=$z;$i++)
			{
				$x=0;
				foreach(range('A', 'Z') as $V)
				{
					$x++;
					//ECHO "Block_". $x.$CgId;
					if($TotalBlock >=$x)
					{
						//ECHO $V.$i;
						$ArrBlockNa[]=$V.$i;?>
						<script> $('#Block_<? echo $x.$CgId;?>').val('<? echo $V.$i;?>');</script><?
						
						$ArrBlockCapacityX[]=$IsCapacity;
						if(array_sum($ArrBlockCapacityX) <= $TotalIntake)
						{
							$ArrBlockCapacity[]=$IsCapacity;?>
							<script> $('#BlkCapacity_<? echo $CgId.'_'.$x;?>').val('<? echo $IsCapacity;?>');</script><?
						}
						else 
						{
							$dd=intval($TotalIntake-array_sum($ArrBlockCapacity));
							array_pop($ArrBlockCapacityX);
							$ArrBlockCapacityX[]=$dd;
							if(array_sum($ArrBlockCapacityX) <= $TotalIntake)
							{
								$ArrBlockCapacity[]=$dd;?>
								<script> $('#BlkCapacity_<? echo $CgId.'_'.$x;?>').val('<? echo $dd;?>');</script><?
							}
							else {
								$ArrBlockCapacity[]=0;?>
								<script> $('#BlkCapacity_<? echo $CgId.'_'.$x;?>').val('0');</script><?
							}
						}
					}
				}
			}
		}
	}
	
   
}

elseif ($_GET['spcl_value']=='Btn_save') 
{
	$ValidArray=['sel_session',"AdmModeType","AdmModeLevel","AdmModeId",'sel_state','sel_district'];

    foreach($ValidArray as $Element)
    {
        if($$Element=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$Element);
            exit();
        }
	}
	if($mode=='fresh' and empty($AssignCgId))
    {
        new_alert('fa fa-warning', 'WARNING', 'Please Select Atleast One Center...!', 'Red', 'close','','','','',$Element); exit();
	}
	unset($ArrCentNo);
	
	foreach($AssignCgId as $Key => $CgId)
	{
		$TotalIntake=$CentIntake[$Key];
		$TotalBlock=$CentBlock[$Key];
		$ArrCentNo[]=$CenertNo=$CentNo[$Key];
		$ArrBlockNa=array_unique($_REQUEST["Block_".$CgId]);
		$ArrBlockCapacity=$_REQUEST["BlkCapacity_".$CgId];
		$IsCapacity=$_REQUEST["IsCapacity_".$CgId];
	
		$ArrForCheck=[$TotalIntake,$TotalBlock,$CenertNo];
		$ArrForCheckMsg=['Total Capacity','The No Of Blocks','The Center Number'];
		if(empty($IsCapacity))
		{
			array_push($ArrForCheckMsg,'The Blocks Names','The Block Capacity');
			array_push($ArrForCheck,$ArrBlockNa,$ArrBlockCapacity);
		}
		foreach($ArrForCheck as $KeyChk => $check)
		{
			if(empty($check))
			{
				new_alert('fa fa-warning', 'WARNING', 'Please Enter '. $ArrForCheckMsg[$KeyChk].' For Selected Center ...!', 'Red', 'close','','','','',$Element); exit();
			}
		}
		$DupliCenter=get_val("select CtCgId from CtCetCentMaster where SnNo='$sel_session' and AdmModeId='$AdmModeId'  and	EntryStat='1' and CtCntNo='$CenertNo' limit 1","CtCgId");
		if(!empty($DupliCenter) and $DupliCenter!=$CgId)
		{
			new_alert('fa fa-warning', 'WARNING', 'Duplicate Center Number Found ...!', 'Red', 'close','','','','',$Element); exit();
		}
		if(in_array('',$ArrBlockNa))
		{
			new_alert('fa fa-warning', 'WARNING', 'Please Enter The Blocks Name For Selected Center ...!', 'Red', 'close','','','','',$Element); exit();
		}
		elseif(count($ArrBlockNa) != $TotalBlock)
		{
			new_alert('fa fa-warning', 'WARNING', 'Duplicate Block Name Found ...!', 'Red', 'close','','','','',$Element); exit();
		}
		elseif(in_array('',$ArrBlockCapacity) )
		{
			new_alert('fa fa-warning', 'WARNING', 'Please Enter The Blocks Name For Selected Center ...!', 'Red', 'close','','','','',$Element); exit();
		}
		elseif($TotalIntake < array_sum($ArrBlockCapacity) )
		{
			new_alert('fa fa-warning', 'WARNING', 'Block Capacity Should Not Be Greater Than Total Capacity...!', 'Red', 'close','','','','',$Element); exit();
		}elseif($TotalIntake < $IsCapacity and !empty($IsCapacity))
		{
			new_alert('fa fa-warning', 'WARNING', 'Capacity Per Block Should Not Be Greater Than Total Capacity...!', 'Red', 'close','','','','',$Element); exit();
		}
	}
	if(Count(array_unique($ArrCentNo)) != count($AssignCgId))
	{
		new_alert('fa fa-warning', 'WARNING', 'Duplicate Center Number Found ...!', 'Red', 'close','','','','',$Element); exit();
	}

	$SnSrNo=GetSnSrNo($sel_session);
	
	$ImplodeArrForAllColleges="'".implode("','",$AllColleges)."'";
	$UpdCentMaster="update CtCetCentMaster set EntryStat='0' where SnNo='$sel_session' and AdmModeId='$AdmModeId' and CtStateId='$sel_state' and CtDisId='$sel_district' and	EntryStat='1' and CtCgId not in ($HiddenRefIntegrity) and CtCgId in ($ImplodeArrForAllColleges)";
	$ResUpdCentMaster=fexecute($UpdCentMaster);
		
	foreach($AssignCgId as $Key => $CgId)
	{
		$TotalIntake=$CentIntake[$Key];
		$TotalBlock=$CentBlock[$Key];
		$CenertNo=$CentNo[$Key];
		$IsCapacity=$_REQUEST["IsCapacity_".$CgId];
		
		$ArrBlockNa='|'.implode('|',$_REQUEST["Block_".$CgId]).'|';
		$ArrBlockCapacity='|'.implode('|',$_REQUEST["BlkCapacity_".$CgId]).'|';

		$SqlInsert="INSERT INTO `CtCetCentMaster`(`SnNo`, `SnSrNo`, `AdmModeId`, `CtStateId`, `CtDisId`, `CtCgId`, `CtTotalIntake`, `CtBlockCount`, `CtBlockIntake`, `CtBlockName`, `EntryStat`, `EntryUser`, `EntryTime`,`CtSeatCap`,`CtCntNo`) VALUES ('$sel_session','$SnSrNo','$AdmModeId','$sel_state','$sel_district','$CgId','$TotalIntake','$TotalBlock','$ArrBlockCapacity','$ArrBlockNa','1','$login_id','$TimeStamp','$IsCapacity','$CenertNo')";
		$ResInsert=fexecute($SqlInsert);
	}
	?><script>  
		var complex = <?php echo ($page_href); ?>;
		getresult('AssignCenterCExSave.php?spcl_value=ShowList&del_id=&page='+complex,'#assign_center','#ShowList','.body_overlay');</script>  <?
    if($ResUpdCentMaster and $ResInsert)
    {
        new_alert('fa fa-check', 'Success', 'Center Details Assigned Successfully...!', 'Green', 'close','','','','',''); exit(); 
    }
    elseif($ResUpdCentMaster and !$ResInsert)
    {
        new_alert('fa fa-check', 'Success', 'Center Details Removed Successfully...!', 'Red', 'close','','','','',''); exit(); 
    }
    else {
        new_alert('fa fa-warning', 'WARNING', 'Something Went Wrong Please Try Again...!', 'Red', 'close','','','','',''); exit(); 
    }
}
?>
<script type="text/javascript">
    $(".chosen").chosen();
</script>