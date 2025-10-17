<?
session_start();
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");
$CgId=$_SESSION['CgId'];
$CfFcId=$_SESSION['CfFcId'];
extract($_POST);
$ShowStudListFunc='ajax_combo3("AssignBlockStudSave.php","#AssignBlock","#TdCenter","",".body_overlay","Center")';
/*if($_SESSION['CgId']!="")
{
    $ShowStudListFunc='ajax_combo3("AssignBlockStudSave.php","#AssignBlock","#ShowList","",".body_overlay","ShowList")';
}*/
if($_GET['spcl_value']=='Exam')
{
	$ValidArray=['ExmId','sel_faculty','sel_course','sel_branch','EmId','sel_center'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    } 
	select_exm_def("1",0,"","form-control input-sm",$disabled," where ExmStat='1' and SnNo='$sel_session'",
        'ajax_combo3("AssignBlockStudSave.php","#AssignBlock","#Faculty","",".body_overlay","Faculty")');
}

elseif($_GET['spcl_value']=='Faculty')
{
    $ValidArray=['sel_faculty','sel_course','sel_branch','EmId'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    } 
    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("AssignBlockStudSave.php","#AssignBlock","#TdCourse","",".body_overlay","Course")');
}
elseif($_GET['spcl_value']=='Course')
{
	$ValidArray=['sel_course','sel_branch','EmId'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    } 
    select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("AssignBlockStudSave.php","#AssignBlock","#TdBranch","",".body_overlay","Branch")');
}
elseif($_GET['spcl_value']=='Branch')
{
	$ValidArray=['sel_branch','EmId'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    } 
	select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("AssignBlockStudSave.php","#AssignBlock","#TdExam","",".body_overlay","Exam1")');
}
elseif($_GET['spcl_value']=='Exam1')
{
	$ValidArray=['EmId','sel_center'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }
	select_exam("1","0","","form-control input-sm",$disabled,'',$ShowStudListFunc);
}
elseif($_GET['spcl_value']=='Center')
{
	$ValidArray=['sel_center'];
    foreach($ValidArray as $HtmlEle)
    {
        ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }
    ?><script type="text/javascript">$(".abc").hide(); </script>  <?
    $ExmSrNo=GetExmSrNo($ExmId);
	$CtDefSql="select ExmId from CtDefExam where ExmSrNo='$ExmSrNo' and ExmStat='1'";
	$CtDefRes=fexecute($CtDefSql);unset($ArrExmId);
	while($CtDefData=farray_fetch($CtDefRes))
	{
		$ArrExmId[]=$CtDefData['ExmId'];
	}
	if ($_SESSION['CgId']!='')
    {
    	$CgId=$_SESSION['CgId'];
    	$CentCond="and CenterId='$CgId'";
    }
	$RecentExmId=get_val("select ExmId from CtAssiColgThEx where Centre_type='TH' and EntryStat='1' and ExmId in ( '" . implode($ArrExmId, "', '") . "' ) order by id desc limit 1","ExmId");
	select_center("1","0","","form-control input-sm","","  where CgId IN(SELECT distinct(CenterId) from CtAssign_student_th where EntryStat='1' and ExmId='$ExmId' and SnNo='$sel_session' $CentCond)",'ajax_combo3("AssignBlockStudSave.php","#AssignBlock","#ShowList","",".body_overlay","ShowList")');
	
}
elseif($_GET['spcl_value']=='ShowList')
{
	if ($EmId!="") 
	{ 
		?><script type="text/javascript">$(".abc").show(); </script>  <?
		include 'AssignBlockStudTbl.php';
	}
}
elseif ($_GET['spcl_value']=='Btn_save') 
{
	if ($_SESSION['CgId']=='') 
	{
		$ValidArray=['sel_session','ExmId','sel_faculty','sel_course','sel_branch','EmId','sel_center'];
	}elseif ($_SESSION['CgId']!='') 
	{
		$ValidArray=['sel_session','ExmId','sel_faculty','sel_course','sel_branch','EmId'];
		$sel_center=$CgId;
	}
	foreach($ValidArray as $Element)
    {
        if($$Element=='')
        {
            new_alert('fa fa-check', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$Element);
		    exit();
        }
    }
    
    $Delete="DELETE FROM `CtAssignBlock` WHERE SnNo='$sel_session' and ExmId='$ExmId' and FcId='$sel_faculty' and CoId='$sel_course' and BrId='$sel_branch' and EmId='$EmId' and CentreId='$sel_center'";
    $ResDel=fexecute($Delete);
    if ($ResDel) 
    {
		foreach ($HidPrNo as $Prkey => $PrNvalue) 
		{
			$sql_insert="INSERT INTO `CtAssignBlock`(`SnNo`, `ExmId`, `FcId`, `CoId`, `BrId`, `EmId`, `EsId`, `CentreId`, `RgNo`, `RollNo`, `BlockId`,`EntryStat`,`EntryBy`,`EntryTime`,`EntryFlag`) VALUES ('$sel_session','$ExmId','$sel_faculty','$sel_course','$sel_branch','$EmId','','$sel_center','$PrNvalue','$HidRollNo[$Prkey]','$HidBlockId[$Prkey]','1','$login_id','$TimeStamp','E')";
			$ResInsert=fexecute($sql_insert);
		}
	}	
	if ($ResInsert) 
	{
		?> 
		<script type="text/javascript">
			ajax_combo3("AssignBlockStudSave.php","#AssignBlock","#ShowList","",".body_overlay","ShowList");
		</script>
		<?
		new_alert('fa fa-check', 'SUCCESS', 'Block Assigned Successfully...!', 'Green', 'close');
		exit();
	}else
	{
		?> 
		<script type="text/javascript">
			ajax_combo3("AssignBlockStudSave.php","#AssignBlock","#ShowList","",".body_overlay","ShowList");
		</script>
		<?
		new_alert('fa fa-warning', 'WARNING', 'SomeThing Went Wrong...!', 'Red', 'close');
		exit();
	}
}
?>