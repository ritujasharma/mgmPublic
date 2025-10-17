<?
session_start();
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");
extract($_POST);

if($_GET['spcl_value']=='Exam')
{
	?>
		<script type="text/javascript">
			$("#ListDiv").hide();
		</script>
	<?
	$ValidArray=['ExmId','sel_faculty'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    } 
	select_exm_def("1",0,"","form-control input-sm",$disabled," where ExmStat='1' and SnNo='$sel_session'",
        'ajax_combo3("assign_sitting_capacity_save.php","#assign_center","#Faculty","",".body_overlay","Faculty")');
}

elseif($_GET['spcl_value']=='Faculty')
{
	?>
		<script type="text/javascript">
			$("#ListDiv").hide();
		</script>
	<?
    $ValidArray=['sel_center'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    } 
    if ($_SESSION['CgId']!='')
    {
    	$CgId=$_SESSION['CgId'];
    	$CentCond="and CenterId='$CgId'";
    }
    select_center("1","0","","form-control input-sm","","  where CgId IN(SELECT distinct(CenterId) from CtAssign_student_th where EntryStat='1' and ExmId='$ExmId' and SnNo='$sel_session' $CentCond )",'ajax_combo3("assign_sitting_capacity_save.php","#assign_center","#ShowList","",".body_overlay","ShowList")');
}
elseif($_GET['spcl_value']=='ShowList')
{
	if ($sel_center!='') 
	{
		?>
			<script type="text/javascript">
				$("#ListDiv").show();
			</script>
		<?
	    include('assign_sittingtbl.php');
    }
}
elseif($_GET['spcl_value']=='Btn_save')
{
	foreach ($CoId as $key => $value) 
	{
		unset($ArrofBlockCapacity);
		unset($ArrofBlockName);unset($ArrBlockSession1);
		$SessionCenter=get_val("select CenterSession from CtAssiColgThEx where CgId='$sel_center' and Centre_type='TH' and EntryStat='1' and ExmId='$ExmId' and SnNo='$sel_session' limit 1","CenterSession");//and FcId='$sel_faculty'
		unset($CEnterExpFilter);
		$CEnterExp=explode("|", $SessionCenter);
		$CEnterExpFilter=array_filter($CEnterExp);
		$ArrNoOfBlocks[]=$VarNoOfBlocks=$_POST['block_'.$value];
		if ($VarNoOfBlocks=='' or $VarNoOfBlocks==0) 
		{
			new_alert('fa fa-warning', 'WARNING', 'Please Enter NoOfBlock Greater Than Zero...!', 'Red', 'close');
			exit();
		}
		for($BlockCounter=1;$BlockCounter<=$VarNoOfBlocks;$BlockCounter++)
		{
			$ArrofBlockCapacity[]=$BlockCapacity=$_POST['BlockCapacity'.$value.$BlockCounter];
			$ArrofBlockName[]=$BlockName=$_POST['BlockName_'.$value.$BlockCounter];
			if ($BlockName=='' or $BlockCapacity=='') 
			{
				new_alert('fa fa-warning', 'WARNING', 'Please Enter All The Fields...!', 'Red', 'close');
				exit();
			}
			foreach ($CEnterExpFilter as $Fkey => $Fvalue) 
			{
				 $CdId=get_val("select CdId from codes where CdType='SESSIONTYP' and CdCode='$Fvalue' limit 1","CdId");

				$SessionId=$_POST[$CdId."_".$value."_".$BlockCounter];
				$ArrBlockSession1[]=$SessionId;
				
			}
		}
		$sit_cap=$_POST["sit_cap_".$value];
		$ChkTotBlockCapacity=array_sum($ArrofBlockCapacity);
		if ($ChkTotBlockCapacity > $sit_cap) {

			new_alert('fa fa-warning', 'WARNING', 'You Can Not Enter Block Capacity Greater Than Total Intake Capacity...!', 'Red', 'close');
			exit();
		}
		
		//$BolckPipeSep="|".implode("|",($ArrBlockSession1))."|";
		$BlockCapacityPipeSep="|".implode("|",($ArrofBlockCapacity))."|";
		$BlockNamePipeSep="|".implode("|",($ArrofBlockName))."|";
		$sql_id="select Id from CtAssiColgThEx WHERE Centre_type='TH' and ExmId='$ExmId' and SnNo='$sel_session'  and CgId='$sel_center' and EntryStat='1' limit 1";//and FcId='$sel_faculty'
		$res_id=fexecute($sql_id);
		$data_id=farray_fetch($res_id);
		$AutoId=$data_id['Id'];
		$sql_up_child="UPDATE CtAssiColgThExChild SET EntryStat='0' WHERE CtAssignId='$AutoId' and EntryFlag='E'and CoId='$value' ";
		$sql_child_res=fexecute($sql_up_child);
		$sql_insert_child="INSERT INTO `CtAssiColgThExChild`(`CtAssignId`, `BolckCapacity`, `BlockName`, `EntryFlag`, `EntryUser`, `EntryTime`, `EntryStat`,`BlockSession`,`CoId`) 
		VALUES ('$AutoId','$BlockCapacityPipeSep','$BlockNamePipeSep','E','$login_id','$TimeStamp','1','$BolckPipeSep','$value')";
		$sql_res_child=fexecute($sql_insert_child);

	}
	$CoursePipeSep="|".implode("|",array_filter($CoId))."|";
	$BlocksPipeSep="|".implode("|",array_filter($ArrNoOfBlocks))."|";
	$sql_update="UPDATE `CtAssiColgThEx` SET NoOfBlock='$BlocksPipeSep',CoId='$CoursePipeSep' WHERE Centre_type='TH' and ExmId='$ExmId' and SnNo='$sel_session' and CgId='$sel_center' and EntryStat='1'";
	$res_up=fexecute($sql_update);
	if($sql_res_child)
    {
    ?>
        <script>
        ajax_combo3("assign_sitting_capacity_save.php","#assign_center","#ShowList","",".body_overlay","ShowList");
        </script>    
    <?
	    new_alert('fa fa-check', 'SUCCESS', 'Block Capacity Added Successfully...!', 'Green', 'close');
	    exit();
    }
    else
    {
       new_alert('fa fa-warning', 'WARNING', 'SomeThing Went Wrong...!', 'Red', 'close');
        exit();
    }
}
else
{
	foreach ($CoId as $key => $value) 
	{
		$BlockName="BlockName_".$value;
		$BlockSession="BlockSession_".$value;
		$BlockRequest="block_".$value;
		$BlockVal=$_REQUEST[$BlockRequest];
		$sit_cap="sit_cap_".$value;
		$sit_cap_requ=$_REQUEST[$sit_cap];
		if ($BlockVal > $sit_cap_requ) 
		{
			?> <script type="text/javascript">$("#block_<?echo $value; ?>").val(""); </script> <?
			new_alert('fa fa-warning', 'WARNING', 'You Can Not Enter No Of Block Greater Than Intake Capacity...!', 'Red', 'close');
			exit();
		}
		if ($_GET['spcl_value']==$BlockName) 
		{
			for ($i=1; $i <= $BlockVal; $i++) 
			{ 
				?>
				<input type="text" maxlength="100" placeholder="Enter Block Name" name="BlockName_<?echo $value.$i;?>" id="BlockName_<?echo $i;?>">
				<?
			}
		}
		if ($_GET['spcl_value']==$BlockSession) 
		{
			$SessionCenter=get_val("select CenterSession from CtAssiColgThEx where CgId='$sel_center' and Centre_type='TH' and EntryStat='1' and ExmId='$ExmId' and SnNo='$sel_session' limit 1","CenterSession");//and FcId='$sel_faculty'
			unset($CEnterExpFilter);
			$CEnterExp=explode("|", $SessionCenter);
			$CEnterExpFilter=array_filter($CEnterExp);
			for ($i=1; $i <= $BlockVal; $i++) 
			{
				foreach ($CEnterExpFilter as $Fkey => $Fvalue) 
				{
					$desc=get_val("select CdDesc from codes where CdType='SESSIONTYP' and CdCode='$Fvalue' limit 1","CdDesc");
					$CdId=get_val("select CdId from codes where CdType='SESSIONTYP' and CdCode='$Fvalue' limit 1","CdId");
					?><input type="hidden" name="SessionHidArr[]" value="<? echo $CdId; ?>">
				<label><? echo $desc; ?></label>
				<input type="checkbox" name="<? echo $CdId."_".$value."_".$i; ?>" value='<? echo $CdId; ?>' ><?
				}
				echo "<br>";
			}
			
		}
	}
}
?>