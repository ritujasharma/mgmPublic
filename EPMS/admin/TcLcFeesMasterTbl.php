<?
$SqlCategory="select CatName, CatCode, CatId from CtCatMaster where IsActive='1' and IsStuCate='1' order by CatSeq";
	$ResCategory=fexecute($SqlCategory);
	while($GetCategory=farray_fetch($ResCategory))
	{
	    extract($GetCategory);
	    $ArrOfCatName[]=$CatCode;
	    $ArrOfCatId[]=$CatId;
	}

?>
<table id="myTable" class="table table-hover abc">
    <thead>
        <tr>
			<?
			foreach($ArrOfCatName  as $key =>$TableHead)
			{?>
				<th style="text-align:center; vertical-align:middle;"><?echo $TableHead;?></th>
			<?}?>
		</tr>
    </thead>
    <tbody>
    	<tr>
			<?
			foreach($ArrOfCatId as $key =>$CatId)
			{
				if($TcLcFee_Level=="2"){$condi=" and FcId='$sel_faculty'";}
				if($TcLcFee_Level=="3"){$condi=" and FcId='$sel_faculty' and  CoLevelId='$CourseLevel'";}
				if($TcLcFee_Level=="4"){$condi=" and FcId='$sel_faculty' and CfCoId='$sel_course' and CoLevelId='$CourseLevel'";}
				$TcLcFee=get_val("select TcLcFees from TcLcFeesMaster where TcLcType='$TcLc_Type' and SnNo='$sel_session' and  TcLcFeeLvl='$TcLcFee_Level' and CatId='$CatId'  and TcLcFeeStat='1' and EntryStat='E' $condi $Condition limit 1","TcLcFees");
				?>
				<td style="text-align:center; vertical-align:middle;">
					<input type="text" class="TcLcInput" name="TcLcFee_<?echo $CatId;?>" id="TcLcFee_<?echo $CatId;?>" />
					<input type="hidden" class="TcLcInput" name="OldTcLcFee_<?echo $CatId;?>" id="OldTcLcFee_<?echo $CatId;?>" />
					<script>
			        	$("#TcLcFee_<?echo $CatId;?>").val("<? echo $TcLcFee; ?>");
			        	$("#OldTcLcFee_<?echo $CatId;?>").val("<? echo $TcLcFee; ?>");
		    		</script>
					<input type="hidden" name="ArrTcLcCatId[]" value="<?echo $CatId;?>">
				</td>
			<?}?>
		</tr>
    </tbody>
</table>