<?
require_once("../shared/shared_files.php");
extract($_POST);
$login_id=$_SESSION['login_id'];
$date=date('Y-m-d h:i:s');
$del_id=$_REQUEST['del_id'];
$Url="PassExmSave.php";
$FormID="#Passexm";
function ActionOnFields($HtmlArray,$action)  //1:blank 2=hide 3=show
{
	if($action=='1')
	{
		foreach($HtmlArray as $Element)
		{?>
			<script>$("#<?echo $Element;?>").val("");</script><?
		}	
	}
	if($action=='2')
	{
		foreach($HtmlArray as $Element)
		{?>
			<script>$("#<?echo $Element;?>").hide();</script><?
		}	
	}
	if($action=='3')
	{
		foreach($HtmlArray as $Element)
		{?>
			<script>$("#<?echo $Element;?>").show();</script><?
		}	
	}
	
}

if($_REQUEST['spcl_value']=='ActionTyp')
{
	if($ActionTyp=='1')
	{
		$ShowArr=array('DivPassExmName','DivPassShExmName','DivBtn');
		$HideArr=array('td_session','DivFaculty','DivCourse');
		ActionOnFields($ShowArr,'3');
		ActionOnFields($HideArr,'2');
		?>
		<script type="text/javascript">PassExmTbl();</script><?
	}
	elseif($ActionTyp=='2')
	{
		$ShowArr=array('td_session','DivFaculty','DivCourse','DivBtn');
		$HideArr=array('DivPassExmName','DivPassShExmName');
		ActionOnFields($ShowArr,'3');ActionOnFields($HideArr,'2');?>
		<script type="text/javascript">PassExmTbl();</script><?
		$onclick='ajax_combo3("'.$Url.'","'.$FormID.'","#DivFaculty","",".body_overlay","Faculty");';
        select_session('1','1',$size,'form-control input-sm','0','',$onclick);
	}
	else
	{
		$HideArr=array('td_session','DivFaculty','DivCourse','DivPassExmName','DivPassShExmName','DivBtn');
		ActionOnFields($HideArr,'2');
	}
}

if($_REQUEST['spcl_value']=='Faculty')
{
	$Array=["sel_course","sel_college","PassExmName","PassShExmName"];ActionOnFields($Array,'1');
	//$onclick='ajax_combo3("'.$Url.'","'.$FormID.'","#DivCollege","",".body_overlay","College");';
	$onclick='ajax_combo3("'.$Url.'","'.$FormID.'","#DivCourse","",".body_overlay","Courses");';
	select_faculty($condition,"1","1",$size,'form-control input-sm','0',$onclick,"",$name,$value,'1');?>
	<script type="text/javascript">PassExmTbl();</script><?
}

if($_REQUEST['spcl_value']=='Courses')
{	
	$Array=["PassExmName","PassShExmName"];ActionOnFields($Array,'1');
	$onclick='ajax_combo3("'.$Url.'","'.$FormID.'","#LisPassExm","",".body_overlay","LisPassExm");';
	select_course($condition,"1","1",$size,"form-control input-sm",$disabled,$onclick,'','','','1');?>
	<script type="text/javascript">PassExmTbl();</script><?
}

if($_REQUEST['spcl_value']=='LisPassExm')
{
	$Array=["PassShExmName","PassExmName"];ActionOnFields($Array,'1');include 'PassExmTbl.php';
}

/*if($_REQUEST['spcl_value']=='DelExam')
{
	$ChkAsignedExm=get_val("select FormNo from ". TABLE_ICRREGN ." where CfCetType='$del_id' limit 1","FormNo");
	if(!empty($ChkAsignedExm)){
		new_alert('fa fa-check','WARNING','Exam Is In Used.Unable to Delete...!', 'red', 'close','','','');
		include 'PassExmTbl.php';exit();
	}
	$sqldel="DELETE FROM CtPassesExm WHERE `EntId`='$del_id'";
	$del=fexecute($sqldel);
	if($del)
	{
		new_alert('fa fa-check','WARNING','Entrance Exam  Deleted Sucessfully...!', 'Green', 'close','','','');
		include 'PassExmTbl.php';exit();
	}
}*/

if($_REQUEST['spcl_value']=='AddEntranceExm')
{
	if($ActionTyp=='1')
	{
		$ValidArray=['PassExmName','PassShExmName'];
		foreach($ValidArray as $Element)
	    {
	        if($$Element=='')
	        {
	            new_alert('fa fa-check', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$Element); include 'PassExmTbl.php';exit();
	        }
		}
		
		$chk_dupli=get_val("select count(PassEId) as num from CtPassExm where PassExm='$PassExmName' and PassShName='$PassShExmName'  limit 1","num");
		if($chk_dupli > 0)
		{
			new_alert('fa fa-check', 'WARNING', 'Duplicate Entry Found...!', 'Red', 'close','','','',$Element);
			$Array=["PassShExmName","PassExmName"];ActionOnFields($Array,'1');
			include 'PassExmTbl.php';exit();
		}

		$sql="INSERT INTO `CtPassExm` VALUES ('','$PassExmName','$PassShExmName','$login_id','$date')";
		$Res=fexecute($sql);	
		if($Res)
		{
			new_alert('fa fa-check', 'SUCCESS', 'Entrance Exam Added Successfully...!', 'Green', 'close','','','');
			$Array=["PassShExmName","PassExmName"];ActionOnFields($Array,'1');include 'PassExmTbl.php';exit();
		}
		else
		{
			new_alert('fa fa-warning', 'WARNING', 'Something Went Wrong, Please Try Again...!', 'Red', 'close','','','');include 'PassExmTbl.php';exit();
		}	
	}
	////assign
	if($ActionTyp=='2')
	{
		$ValidArray=['sel_session','sel_faculty','sel_course'];
		foreach($ValidArray as $Element)
	    {
	        if($$Element=='')
	        {
	            new_alert('fa fa-check', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$Element); include 'PassExmTbl.php';exit();
	        }
		}
		$SnSrNo=GetSnSrNo($sel_session);
	
		$sql_del="delete from CtAssignPassedExm where SnNo='$sel_session' and SnSrNo='$SnSrNo' and FacId='$sel_faculty'  and CfCoId='$sel_course'";
		$Resdel=fexecute($sql_del);

		foreach ($Chkarr as $key => $value) 
		{
			$sql="INSERT INTO CtAssignPassedExm VALUES ('','$value','$sel_session','$SnSrNo','$sel_faculty','$sel_course','$login_id','$date')";
			$Res=fexecute($sql);		
		}
		
		if(!$Res and $Resdel)
		{
			new_alert('fa fa-check', 'SUCCESS', 'Passed Exam DeAllocated Successfully...!', 'Green', 'close','','','');
			$Array=["PassShExmName","PassExmName"];ActionOnFields($Array,'1');
			include 'PassExmTbl.php';exit();

		}
		if($Res and $Resdel)
		{
			new_alert('fa fa-check', 'SUCCESS', 'Passed Exam Allocate Successfully...!', 'Green', 'close','','','');
			$Array=["PassShExmName","PassExmName"];ActionOnFields($Array,'1');
			include 'PassExmTbl.php';exit();
		}
		
		else
		{
			new_alert('fa fa-warning', 'WARNING', 'Something Went Wrong, Please Try Again...!', 'Red', 'close','','','');
			include 'PassExmTbl.php';exit();
		}
	}
	
}

?>
<script type="text/javascript">
	function PassExmTbl()
	{
		ajax_combo3("<? echo $Url;?>","<? echo $FormID;?>","#LisPassExm","",".body_overlay","LisPassExm");
	}


</script>


