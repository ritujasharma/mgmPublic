<?php
$SqlIcc="select * from ".TABLE_THESIS." where`StuId`='$sid' ";
$ResSqlIcc=fexecute($SqlIcc);
$DataSqlIcc=farray_fetch($ResSqlIcc);
extract($DataSqlIcc);
$SqlIcc="select * from icrregnforms where RgNo='$RgNo'";
$ResSqlIcc=fexecute($SqlIcc);
$DataSqlIcc=farray_fetch($ResSqlIcc);
extract($DataSqlIcc);
$CfLevelId=get_val("select CfLevelId from ".TABLE_COURSES." where CfCoId='$CfCoId' limit 1","CfLevelId");
$CfFcId=get_val("select CfFcId from ".TABLE_COURSES." where CfCoId='$CfCoId' limit 1","CfFcId");
$CsvCoCode=preg_replace('/\s/', '',$CoCode);
$CfBrId=get_val("select CfBrId from branch where course_code='$CsvCoCode' limit 1","CfBrId");
$role_id=$_SESSION['UsrRoleId'];
?>
<? if($role_id!="R5")
	{?>
		<div class="form-group col-md-10">
			<!-- <span style="color:black;font-size:15px;"><b>Author:</b><?echo  "  ".$Name."  ".$Father."  ".$Mother;?></span> -->
			<span style="color:black;font-size:15px;"><b>Author:</b><?echo  "  ".$Name;?></span> 
		</div>
<?}?>				
<div class="form-group col-md-10">
<?if($role_id!="R1")
{?>
	<span style="color:black;font-size:15px;"><b>Topic:</b><?echo  "  ".$Topic;?></span>
<?}
else
{?>
	<label>Topic<span style="color:red">*</span></label>
		<input type="text" name="Topic" id="Topic" class="form-control input-sm" <?echo $disabled;?> value="<?echo $Topic;?>"/>
<?}?>
</div>

<div class="form-group col-md-10">
	<? 
	$type=get_val("select name from ".TABLE_NAMESPACE." where code='$TypOfDissertation' ","name");?>
	<span style="color:black;font-size:15px;"><b>Type Of Dissertation:</b><?echo  "  ".$type;?></span>
</div>
					
						
						