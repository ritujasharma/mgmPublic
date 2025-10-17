<?
require_once("../shared/shared_files.php");
extract($_POST);
$login_id=$_SESSION['login_id'];
$date=date('Y-m-d h:i:s');
$del_id=$_REQUEST['del_id'];
$Url="AssignCourseEligiSave.php";
$FormID="#AssiElg";
$ListRecPhpName="AssignCourseEligiTbl.php";


if($_REQUEST['spcl_value']=='Faculty')
{
	$HtmlArray=array('sel_faculty','sel_course','ActionTyp','EligiFac');
	ActionOnFields($HtmlArray,'1');  //1:blank 2=hide 3=show
	$onclick='ajax_combo3("'.$Url.'","'.$FormID.'","#DivCourse","",".body_overlay","CoursesLevel");';
	select_faculty($condition,"1","1",$size,'form-control input-sm','0',$onclick,"",$name,$value,'1');?>
	<script type="text/javascript">ShowRecordList();</script><?
}

if($_REQUEST['spcl_value']=='Courses')
{	
	$HtmlArray=array('sel_course','ActionTyp');ActionOnFields($HtmlArray,'1');  //1:blank 2=hide 3=show
	$onclick='ajax_combo3("'.$Url.'","'.$FormID.'","#DivAction","",".body_overlay","ActionTyp");';
	select_course(" and CfLevelId='$sel_level'  ","1","1",$size,"form-control input-sm chosen",$disabled,$onclick,'','','','1');?>
	<script type="text/javascript">ShowRecordList();</script><?
}

if($_REQUEST['spcl_value']=='CoursesLevel')
{	
	$HtmlArray=array('sel_course','ActionTyp');ActionOnFields($HtmlArray,'1');  //1:blank 2=hide 3=show
	$onclick='ajax_combo3("'.$Url.'","'.$FormID.'","#ListRecList","",".body_overlay","ListRecList");';
	select_level($condition,"1","1",$size,'form-control input-sm','0',"Course Level",$name,$value,$onclick,$compl);?>
	<script type="text/javascript">ShowRecordList();</script><?
}

if($_REQUEST['spcl_value']=='ActionTyp')
{
	$HtmlArray=array('ActionTyp');ActionOnFields($HtmlArray,'1');  //1:blank 2=hide 3=show
	?>
	<label>Action</label><font style="color: red;">*</font>
    <?  $onclick='ajax_combo3("'.$Url.'","'.$FormID.'","#ListRecList","",".body_overlay","ListRecList");';
    sel_property("ActionTyp","select CdId,CdDesc from " . TABLE_CODES . " WHERE CdType='QuotaTy' order by CdSeq",'CdId','CdDesc',$ActionTyp,'1','0','','form-control input-sm','',$onclick);
}

if($_REQUEST['spcl_value']=='ListRecList')
{
	include ($ListRecPhpName);
}

if($_REQUEST['spcl_value']=='AddEligiCou')
{
	$SnSrNo=GetSnSrNo($sel_session);
	
	$HtmlArray=array($sel_session,$sel_faculty,$sel_level,$ActionTyp,$EligiFac);
	foreach ($HtmlArray as $key => $value) 
	{
		if($value==''){
			new_alert('fa fa-warning', 'WARNING', 'Enter or Select The Fields...!', 'Red', 'close','','','',$val);include ($ListRecPhpName);exit();
		}
	}

	if(sizeof($ChkId)!='0')
	{
		foreach ($assignCourse as $key => $sel_course) 
		{
			$ElgId=get_val("select ElgId from CtElgCourseParent where SnNo='$sel_session' and SnSrNo='$SnSrNo' and FcId='$sel_faculty' and CoId='$sel_course' and BrId='$brid' and Level='$ActionTyp' limit 1","ElgId");
			if(!empty($ElgId))
			{
				$inpArr=array($ElgId,$EligiFac,$login_id,$date);
				$returnVal=AddElgCourse($inpArr,$ChkId,$ListRecPhpName,$ElgId,$ActionTyp,$HidCoId,$EligiFac);
			}
			else
			{
				
				$sqlP="INSERT INTO `CtElgCourseParent`(`ElgId`, `SnNo`, `SnSrNo`, `FcId`, `CoId`, `BrId`,`Level`,`EntryTyp`) VALUES ('','$sel_session','$SnSrNo','$sel_faculty','$sel_course','$brid','$ActionTyp','1')";
				$ResP=fexecute($sqlP);
				if($ResP)
				{
					$ElgId=get_val("select ElgId from CtElgCourseParent where SnNo='$sel_session' and SnSrNo='$SnSrNo' and FcId='$sel_faculty' and CoId='$sel_course' and BrId='$brid' and Level='$ActionTyp' limit 1","ElgId");
					$inpArr=array($ElgId,$EligiFac,$login_id,$date);
					$returnVal=AddElgCourse($inpArr,$ChkId,$ListRecPhpName,$ElgId,$ActionTyp,$HidCoId,$EligiFac);	
				}
			}
		}

	}
	else
	{
		$HiddenElgId=array_unique($HiddenElgId);
		$SqlDeleteChild="delete from `CtElgCourseChild` where ElgId IN ( '" . implode($HiddenElgId, "', '") . "' ) and FcId='$EligiFac'";
		//$ResDeleteChild=fexecute($SqlDeleteChild);
	}
	
	$ResDeleteParent=fexecute("delete FROM `CtElgCourseParent` where `ElgId` not in (SELECT distinct ElgId FROM `CtElgCourseChild`)");

	if($returnVal==true)
	{
		new_alert('fa fa-check', 'Sucess', 'Course Eligibility Assigned Successfully...!', 'green', 'close','','','',$val);
		include ($ListRecPhpName);
		exit();
	}
	elseif($ResDeleteParent)
	{
		new_alert('fa fa-check', 'Sucess', 'Course Eligibility Removed Successfully...!', 'green', 'close','','','',$val);
		include ($ListRecPhpName);
		exit();
	}
	elseif($ResDeleteChild)
	{
		new_alert('fa fa-check', 'Sucess', 'Child Course Eligibility Removed Successfully...!', 'green', 'close','','','',$val);
		include ($ListRecPhpName);
		exit();
	}
	else
	{
		new_alert('fa fa-warning', 'WARNING', 'Unable to Assign Course Eligibility...!', 'Red', 'close','','','',$val);
		include ($ListRecPhpName);
		exit();
	}

	die();
	/*$ElgId=get_val("select ElgId from CtElgCourseParent where SnNo='$sel_session' and SnSrNo='$SnSrNo' and FcId='$sel_faculty' and CoId='$sel_course' and BrId='$brid' and Level='$ActionTyp' limit 1","ElgId");
	if(!empty($ElgId))
	{
		
		$inpArr=array($ElgId,$EligiFac,$login_id,$date);
		AddElgCourse($inpArr,$ChkId,$ListRecPhpName,$ElgId,$ActionTyp,$HidCoId,$EligiFac);
	}
	else
	{
		$sqlP="INSERT INTO `CtElgCourseParent`(`ElgId`, `SnNo`, `SnSrNo`, `FcId`, `CoId`, `BrId`,`Level`) VALUES ('','$sel_session','$SnSrNo','$sel_faculty','$sel_course','$brid','$ActionTyp')";
		$ResP=fexecute($sqlP);
		if($ResP)
		{
			$ElgId=get_val("select ElgId from CtElgCourseParent where SnNo='$sel_session' and SnSrNo='$SnSrNo' and FcId='$sel_faculty' and CoId='$sel_course' and BrId='$brid' and Level='$ActionTyp' limit 1","ElgId");
			$inpArr=array($ElgId,$EligiFac,$login_id,$date);
			AddElgCourse($inpArr,$ChkId,$ListRecPhpName,$ElgId,$ActionTyp,$HidCoId,$EligiFac);	
		}
		else
		{
			new_alert('fa fa-warning', 'WARNING', 'Something Went Wrong,Please Try Again...!', 'Red', 'close','','','',$val);include ($ListRecPhpName);exit();
		}
	}*/


	
	

}
function AddElgCourse($inpArr,$ChkId,$ListRecPhpName,$ElgId,$ActionTyp,$HidCoId,$EligiFac)
{
	$sqldel="DELETE FROM `CtElgCourseChild` WHERE ElgId='$ElgId' and FcId='$EligiFac' ";
	$Resdel=fexecute($sqldel);

	$impStr="'".implode("','",$inpArr)."'"; //print_r($ChkId);
	foreach ($ChkId as $key => $val) 
	{
		if($ActionTyp=='2')
		{
			$CoID=$HidCoId[$key];
			$sqlC="INSERT INTO `CtElgCourseChild`(`ChildElgId`,`CoId`, `BrId`,  `ElgId`, `FcId`, `EntryUser`, `EntryTime`) VALUES ('','$CoID','$val',$impStr)";//die();
		}
		else{
			$sqlC="INSERT INTO `CtElgCourseChild`(`ChildElgId`,`CoId`, `BrId`, `ElgId`, `FcId`,  `EntryUser`, `EntryTime`) VALUES ('','$val','',$impStr)";
		}
		$ResC=fexecute($sqlC);
	}

	if($ResC or $Resdel)
	{
		return true;
	}
	else
	{
		return false;
	}
}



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

?>
<script type="text/javascript">
	function ShowRecordList()
	{
		ajax_combo3("<? echo $Url;?>","<? echo $FormID;?>","#ListRecList","",".body_overlay","ListRecList");
	}

$(document).ready(function(){
	$("#myInput").on("keyup", function() { 
		var value = $(this).val().toLowerCase();
		$("#myTableBody tr").filter(function() {
		$(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
		});
	});
});
$(".chosen").chosen();
</script>



