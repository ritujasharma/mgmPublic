<?php
	require_once("../shared/shared_files.php");
	extract($_POST);
	require_once("../shared/pagination.class.php");

	$SqlCtCetCentMaster="SELECT CtCgId,CtTotalIntake,CtBlockCount,CtBlockIntake,CtBlockName,CtSeatCap,CtCntNo FROM `CtCetCentMaster` where SnNo='$sel_session' and AdmModeId='$AdmModeId' and CtStateId='$sel_state' and CtDisId='$sel_district' and 	EntryStat='1'";
	$ResSqlCtCetCentMaster = fexecute($SqlCtCetCentMaster);
	$NumRows = mysqli_num_rows($ResSqlCtCetCentMaster);
	if($NumRows > 0){$mode="edit"; }else{$mode="fresh";}
	unset($ArrCentId); $ArrCtTotalIntake=array();  $ArrCtBlockCount=array(); $ArrCtBlockIntake=array(); $ArrCtBlockName=array(); $ArrCtSeatCap=array();
	$ArrCtCenterNo=array();
	while($CtCetCentMasterData=farray_fetch($ResSqlCtCetCentMaster))
	{
		extract($CtCetCentMasterData);
		$ArrCentId[]=$CtCgId;
		$ArrCtTotalIntake[$CtCgId]=$CtTotalIntake;
		$ArrCtCenterNo[$CtCgId]=$CtCntNo;
		$ArrCtBlockCount[$CtCgId]=$CtBlockCount;
		$ArrCtBlockIntake[$CtCgId]=$CtBlockIntake;
		$ArrCtBlockName[$CtCgId]=$CtBlockName;
		$ArrCtSeatCap[$CtCgId]=$CtSeatCap;
	}
	//Referential Integrity
	$ChkRefIntegrity="SELECT distinct StudReqCent FROM `PreAdmStudRequest` where StudReqSnNo='$sel_session' and StudReqAdmMode='$AdmModeType' and StudReqAdmModeId='$AdmModeId' and StudReqStat='1' and StudReqCent!='0'";
	$ResChkRefIntegrity=fexecute($ChkRefIntegrity); unset($ArrForRefIntegrity);
	while($GetRefIntegrity=farray_fetch($ResChkRefIntegrity))
	{
		$ArrForRefIntegrity[]=$GetRefIntegrity['StudReqCent'];
	
	}
	$ImplodeArrForRefIntegrity="'".implode("','",$ArrForRefIntegrity)."'";
	
	?> <input type="hidden" name="HiddenRefIntegrity" value="<? echo $ImplodeArrForRefIntegrity;?>" ><?
?>
<style type="text/css">
    table thead tr {
		background-color:#d8d6d4;
	}
	table thead th {
		font-size:12px!important;
		padding:3px !important;
		padding-left:05px !important;
	}
	table tbody td {
		font-size:11px !important;
		padding:2px !important;
		padding-left:05px !important;
	}
    </style>
<div class="container-fluid" id="abc">
<div class="row">
<table class="table table-bordered table-hover" >
    <thead>
        <tr>
            <th style="text-align:center">Sr No.</th>
            <th style="text-align:center">Center Code</th>
            <th style="text-align:left">Center Name</th>
            <th style="text-align:center">Action</th>
            <th style="text-align:center">Center No.</th>
            <th style="text-align:center">Center Total Capacity</th>
            <th style="text-align:center">No Of Blocks</th>
            <th style="text-align:center">Capacity Per Block </th>
            <th style="text-align:center">Block Name</th>
            <th style="text-align:center">Block Capacity</th>
        </tr>
    </thead>
    <tbody><?
		$perPage = new PerPage("10");
		$paginationlink = "AssignCenterCExTbl.php?page=";
		$formid='#assign_center';
		$responseid='#ShowList';
		$loaderclass='.body_overlay';
		$page = 1;
		if(!empty($_REQUEST["page"]))
		{
			$page = $_REQUEST["page"];
		}
		$start = ($page-1)*$perPage->perpage;
		if($start < 0) { $start = 0; }

		$PagiCondi=" limit " . $start . "," . $perPage->perpage; 
		$SqlColleges1="SELECT CgId, CgName, CgCode FROM ".PRE_ADM_EXM_CENTER." where CfDsId='$sel_district' and EntryStat='1' ";
		$SqlColleges=$SqlColleges1.$PagiCondi;
		$ResSqlColleges = fexecute($SqlColleges);
		$CollegeCount = mysqli_num_rows($ResSqlColleges);
		$m_count=1;
		while($CollegeData=farray_fetch($ResSqlColleges))
		{
			extract($CollegeData);
			$CenterTIntak='';
			$CenterBlockCount='';
			$CtSeatCap='';
			$CenterNumber='';
			unset($ArrBlckWiseIntake);
			unset($ArrBlockName);
			if(in_array($CgId,$ArrCentId))
			{
				$CenterTIntak=$ArrCtTotalIntake[$CgId];
				$CenterNumber=$ArrCtCenterNo[$CgId];
				$CenterBlockCount=$ArrCtBlockCount[$CgId];
				$BlckWiseIntake=$ArrCtBlockIntake[$CgId];
				$CtSeatCap=$ArrCtSeatCap[$CgId];
				$BlockName=$ArrCtBlockName[$CgId];
				$ArrBlockName=array_filter(explode('|',$BlockName));
				$ArrBlckWiseIntake=array_filter(explode('|',$BlckWiseIntake),'strlen');
			}
			$disabled='';
			if(in_array($CgId,$ArrForRefIntegrity))
			{
				$disabled="disabled";
			}
			$Para='*'.$CgId.'*';
			?>
			<tr>
				<td align="center"> <? echo $m_count++;?> </td>
				<td align="center" ><? echo $CgCode;?></td>
				<td style="padding-left:15px;"><? echo $CgName;?></td>
				<td align="center"> 
					<input type="checkbox" name='AssignCgId[]' id='AssignCgId<? echo $CgId;?>' value="<? echo $CgId;?>" onclick=' checkthis("AssignCgId<?echo $CgId;?>", "CentIntake_<?echo $CgId;?>", "CentBlock_<?echo $CgId;?>","IsCapacity_<? echo $CgId;?>","CentNo<? echo $CgId;?>");ajax_combo3("AssignCenterCExSave.php","#assign_center","#TdBlock_<? echo $CgId;?>","",".body_overlay","ShowBlocks","<? echo $Para; ?>");' <? if(in_array($CgId,$ArrCentId)){?> checked <?}?>  <? echo $disabled; ?> >
				</td>
				<td align="center">
					<input type="text" name="CentNo[]" id="CentNo<? echo $CgId;?>"  <?if(empty($CenterNumber)){?> disabled <?}?> value="<? echo $CenterNumber;?>" maxlength="100" <? echo $disabled; ?>>
				</td>
				<td align="center">
					<input type="number" name="CentIntake[]" id="CentIntake_<? echo $CgId;?>"  <?if(empty($CenterTIntak)){?> disabled <?}?> value="<? echo $CenterTIntak;?>" <? echo $disabled; ?>>
				</td>
				<td align="center">
					<input type="number" name="CentBlock[]" id="CentBlock_<? echo $CgId;?>" onchange='ajax_combo3("AssignCenterCExSave.php","#assign_center","#TdBlock_<? echo $CgId;?>","",".body_overlay","ShowBlocks","<? echo $Para; ?>")' <?if(empty($CenterBlockCount)){?> disabled <?}?>  value="<? echo $CenterBlockCount;?>" <? echo $disabled; ?> >
				</td>
				<td>
					<input type="number" name="IsCapacity_<? echo $CgId;?>" id="IsCapacity_<? echo $CgId;?>"  <?if(empty($CtSeatCap)){?> disabled <?}?> value="<? echo $CtSeatCap;?>" <? echo $disabled; ?>  onfocusout='ajax_combo3("AssignCenterCExSave.php","#assign_center","#Res","",".body_overlay","ShowAutoCalConfig","<? echo $Para; ?>")'> 
				</td>
				<td id="TdBlock_<? echo $CgId;?>">
					<?$a=1;
					foreach($ArrBlockName as $Name)
					{
						?><input type="text" name="Block_<? echo $CgId;?>[]"  id="Block_<? echo $a.$CgId;?>" value="<? echo $Name; ?>" <? echo $disabled; ?>><br><?$a++;
					}
					?>
				</td>
				<td id="TdBCapacity_<? echo $CgId;?>">
				<?$b=1;
				foreach($ArrBlckWiseIntake as $BIntake)
				{
					?><input type="number" name="BlkCapacity_<? echo $CgId;?>[]"  id="BlkCapacity_<?  echo $CgId."_".$b;?>"  value="<? echo $BIntake; ?>"  <? echo $disabled; ?>><br><?$b++;
				}
				?>
				</td>
			</tr>
			<input type="hidden" name="AllColleges[]" id="AllColleges"  value="<? echo $CgId;?>"><?
		}
		//if(empty($rowcount))
		{
			$Result=fexecute($SqlColleges1);
			$rowcount=mysqli_num_rows($Result);
		}
		$perpageresult = $perPage->getAllPageLinks($rowcount,$paginationlink,$formid,$responseid,$loaderclass);
		?>
		<script>
			$("#rowcount").val('<? echo $rowcount; ?>');
		</script>
		 <input type="hidden" name="mode" value="<? echo $mode;?>">
		 <input type="hidden" name="page_href" id="page_href" value="<? echo $page;?>">
	</tbody>
</table>
<div id="pagination"><? echo $perpageresult; ?></div>
