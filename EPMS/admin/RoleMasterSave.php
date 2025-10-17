<?
session_start();
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");
$CgId=$_SESSION['CgId'];
$CfFcId=$_SESSION['CfFcId'];
/*$ShowStudListFunc='ajax_combo3("AssignBlockStudSave.php","#AssignBlock","#TdCollege","",".body_overlay","Course1")';
if($_SESSION['CgId']!="")
{
    $ShowStudListFunc='ajax_combo3("AssignBlockStudSave.php","#AssignBlock","#TdBranch","",".body_overlay","Course2")';
}*/
extract($_POST);
if($_GET['spcl_value']=='Exam')
{
	$ValidArray=['ExmId','sel_faculty','sel_course','sel_branch','EmId','sel_center'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    } 
	select_exm_def("1",0,"","form-control input-sm",$disabled," where ExmStat='1' and SnNo='$sel_session'",
        'ajax_combo3("RoleMasterSave.php","#RoleMaster","#Faculty","",".body_overlay","Faculty")');
}

elseif($_GET['spcl_value']=='TypeHead')
{
    $ValidArray=['sel_faculty','sel_course','sel_branch','EmId'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    } 
    SelectCodes("","1","form-control input-sm","TypeHead",'ajax_combo3("RoleMasterSave.php","#RoleMaster","#Level","",".body_overlay","Level")',"1","Type Of Head","HeadTRole",$disabled);
}
elseif($_GET['spcl_value']=='Level')
{
	 $sql="select CdId, CdDesc from codes where CdType='LvelRole'";?>
		<label for="DeptType">Level</label>
		<select name="LevelId[]" id="LevelId" class="form-control input-sm" multiple="multiple" required="">
			<!-- <option value="">Select</option>  style="height: 30px; line-height: 30px;" -->
			<?  
				global $conn;
				$result1 = $conn->query($sql);
				
				while($orow1 = $result1->fetch_assoc())
				{
					$a1 = $orow1['CdId'];
					$a2 = $orow1['CdDesc']; ?>
					<option <? if(in_array($a1,$LevelId)){?> selected <?}?> value="<?=$a1;?>"><?=$a2;?></option>
			<? } 
			?>
		</select><?
}
elseif($_GET['spcl_value']=='Branch')
{
	$ValidArray=['sel_branch','EmId'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    } 
	select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("RoleMasterSave.php","#AssignBlock","#TdExam","",".body_overlay","Exam1")');
}
elseif($_GET['spcl_value']=='Exam1')
{
	$ValidArray=['EmId','sel_center'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }
	select_exam("1","0","","form-control input-sm",$disabled,'','ajax_combo3("RoleMasterSave.php","#AssignBlock","#TdCenter","",".body_overlay","Center")');
}
elseif($_GET['spcl_value']=='Center')
{
	$ValidArray=['sel_center'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }
	select_center("1","0","","form-control input-sm","","  where CgId IN(SELECT CgId from ". TABLE_ASSIGN_COLLEGE ." where Centre_type='TH' )",'ajax_combo3("RoleMasterSave.php","#AssignBlock","#ShowList","",".body_overlay","ShowList")');
}
elseif($_GET['spcl_value']=='ShowList')
{
	if ($EmId!="" and $sel_center!="") 
	{
		include 'AssignBlockStudTbl.php';
	}
}
elseif ($_GET['spcl_value']=='Btn_save') 
{
	$ValidArray=['sel_session','ExmId','sel_faculty','sel_course','sel_branch','EmId','sel_center'];
	foreach($ValidArray as $Element)
    {
        if($$Element=='')
        {
            new_alert('fa fa-check', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$Element);
		    exit();
        }
    }
	$NoOfBlockId=get_val("SELECT id,IntekCp,NoOfBlock FROM `CtAssiColgThEx` where SnNo='$sel_session' and FcId='$sel_faculty' and CgId='$sel_center' and Centre_type='TH' and ExmId='$ExmId' limit 1","id");
    $SqlCtAssiColgThExChild="SELECT * FROM `CtAssiColgThExChild` where CtAssignId='$NoOfBlockId' and EntryStat='1' and EntryFlag='E' ";
    $resCtAssiColgThExChild=fexecute($SqlCtAssiColgThExChild);
    unset($ArrBolckCapacity); unset($ArrBlockName);
    while ($dataAssiColgThEx=farray_fetch($resCtAssiColgThExChild)) 
    {
    	$ArrBlockId[]=$dataAssiColgThEx['Id'];
        $ArrBolckCapacity[]=$dataAssiColgThEx['BolckCapacity'];
        $ArrBlockName[]=$dataAssiColgThEx['BlockName'];
    }
    $sqlCtAssignBlock="select RgNo from CtAssignBlock where SnNo='$sel_session' and ExmId='$ExmId' and FcId='$sel_faculty' and CoId='$sel_course' and BrId='$sel_branch' and EmId='$EmId' and CentreId!='$sel_center'";
	$resCtAssignBlock=fexecute($sqlCtAssignBlock);
	while ($data1=farray_fetch($resCtAssignBlock)) 
	{
		$RgNo[]=$data1['RgNo'];	
	}
	$sqlstud="select EfRollNo,EfRgId from ExamForms where SnNo='$sel_session' and ExmId='$ExmId' and EfStrId='$sel_branch' and EfEmId='$EmId' and EfRgId not in ( '" . implode($RgNo, "', '") . "' )";
	$res=fexecute($sqlstud);
	$res=fexecute($sqlstud);
	$cnt=0;
	while ($data=farray_fetch($res)) 
	{
		$EfRollNo[]=$data['EfRollNo'];
		$EfRgId[]=$data['EfRgId'];
		$StudName[]=get_val("select concat(Name,' ',Father,' ',CfLastName) as FullName from icrregnforms where RgNo='$EfRgId' limit 1","FullName");
	}
	
	$CapacityCounter=0;
	foreach ($ArrBlockId as $key => $value) 
		{
			$BlockCapacity1=$ArrBolckCapacity[$key];
			$ArrBlockName[$key];
			for ($i=0; $i < $BlockCapacity1; $i++) 
			{ 
				
				$Roll_No=$EfRollNo[$CapacityCounter];
				$EfRgId[$CapacityCounter];
				$Check_duplicate=get_val("select count(*) as cnt from CtAssignBlock where SnNo='$sel_session' and ExmId='$ExmId' and FcId='$sel_faculty' and CoId='$sel_course' and BrId='$sel_branch' and EmId='$EmId' and CentreId='$sel_center' and RgNo='$EfRgId[$CapacityCounter]' and RollNo='$Roll_No' and BlockId='$value'","cnt");
				if ($Roll_No=="" and $i==0) 
				{
					?> 
					<script type="text/javascript">
						ajax_combo3("RoleMasterSave.php","#AssignBlock","#ShowList","",".body_overlay","ShowList");
					</script>
					<?
					new_alert('fa fa-warning', 'WARNING', 'No Entry found...!', 'Red', 'close');
					exit();
				}elseif($Roll_No=="" and $i > 0)
				{
					?> 
					<script type="text/javascript">
						ajax_combo3("RoleMasterSave.php","#AssignBlock","#ShowList","",".body_overlay","ShowList");
					</script>
					<?
					new_alert('fa fa-check', 'SUCCESS', 'Block Assigned Successfully...!', 'Green', 'close');
					exit();
				}
				if ($Check_duplicate == 0) 
				{
				$sql_insert="INSERT INTO `CtAssignBlock`(`SnNo`, `ExmId`, `FcId`, `CoId`, `BrId`, `EmId`, `EsId`, `CentreId`, `RgNo`, `RollNo`, `BlockId`) VALUES ('$sel_session','$ExmId','$sel_faculty','$sel_course','$sel_branch','$EmId','','$sel_center','$EfRgId[$CapacityCounter]','$Roll_No','$value')";
				$ResInsert=fexecute($sql_insert);
				
				}else{
					?> 
					<script type="text/javascript">
						ajax_combo3("RoleMasterSave.php","#AssignBlock","#ShowList","",".body_overlay","ShowList");
					</script>
					<?
					new_alert('fa fa-warning', 'WARNING', 'Duplicate Entry found...!', 'Red', 'close');
					exit();
				}
				$CapacityCounter++;
			}
		}
		if ($ResInsert) 
		{
			?> 
			<script type="text/javascript">
				ajax_combo3("RoleMasterSave.php","#AssignBlock","#ShowList","",".body_overlay","ShowList");
			</script>
			<?
			new_alert('fa fa-check', 'SUCCESS', 'Block Assigned Successfully...!', 'Green', 'close');
			exit();
		}else
		{
			?> 
			<script type="text/javascript">
				ajax_combo3("RoleMasterSave.php","#AssignBlock","#ShowList","",".body_overlay","ShowList");
			</script>
			<?
			new_alert('fa fa-warning', 'WARNING', 'SomeThing Went Wrong...!', 'Red', 'close');
			exit();
		}
}
?>