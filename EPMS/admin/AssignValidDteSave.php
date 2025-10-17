<?php
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
$TimeStamp=date('Y-m-d h:i:sa');
extract($_POST);

$GetSnSrNo=GetSnSrNo($sel_session);
$SpclValue=$_REQUEST['spcl_value'];
$SelLvlCondi= "'".implode("','" , $sel_level)."'";

if($SpclValue=="Entrylvl")
{
	$ArrayDisable=["sel_level","sel_session","sel_faculty"];ActionOnFields($ArrayDisable,'1');  //1:blank 2=hide 3=show
	unset($sel_level);print_r($sel_level);
	?>
	<script type="text/javascript">
		 $("#sel_level").multiselect("clearSelection");
		 $("#sel_course").multiselect("clearSelection");
		 $('#Fac').show();$('#sel_lvl').show();$('#td_course').show();
	</script>
	<?
	if($Entrylvl=='2')
	{
		?><script type="text/javascript">$('#td_course').show();</script><?
	}
	elseif($Entrylvl=='3')
	{
		?><script type="text/javascript"> $('#td_course').hide();$('#Fac').hide();$('#sel_lvl').hide(); </script><?
	}
	else
	{
		?><script type="text/javascript">$('#td_course').hide();</script><?
	}
	select_course(" and CfLevelId in($SelLvlCondi) and CfFcId='$sel_faculty' ","1","1","","multiselect-ui form-control input-sm","",'return ajax_combo3("AssignValidDteSave.php","#asign_validte","#td_courselist","",".body_overlay","QuataAssiTy")',"",$name,$value,'1',$IsAcad,$IsExam,$IsBoth,$IsLevel,'1',"Courses","","",$selectAllActive,'1');
	?><script> ajax_combo3("AssignValidDteSave.php","#asign_validte","#td_courselist","",".body_overlay","QuataAssiTy");</script><?
}

if($SpclValue=="session")
{
	$ArrayDisable=["sel_level","sel_faculty"];ActionOnFields($ArrayDisable,'1');  //1:blank 2=hide 3=show
	?><script type="text/javascript"> $("#sel_course").multiselect("clearSelection");</script><?
	if($Entrylvl!='1')
	{
		$onclick='return ajax_combo3("AssignValidDteSave.php","#asign_validte","#td_course","",".body_overlay","ShowCourse")';
	}
	else
	{
		$onclick='return ajax_combo3("AssignValidDteSave.php","#asign_validte","#td_courselist","",".body_overlay","QuataAssiTy")';
	}
    
	select_level($condition,"1","1",$size,'multiselect-ui form-control input-sm','0',"Course Level",$name,$value,$onclick,'1',$AllId,"1");
	?><script> ajax_combo3("AssignValidDteSave.php","#asign_validte","#td_courselist","",".body_overlay","QuataAssiTy");</script><?
}
if($SpclValue=="ShowCourse")
{
	?><script type="text/javascript"> $("#sel_course").multiselect("clearSelection");</script><?
	select_course(" and  CfLevelId in($SelLvlCondi) and CfFcId='$sel_faculty' ","1","","","multiselect-ui form-control input-sm","",'return ajax_combo3("AssignValidDteSave.php","#asign_validte","#td_courselist","",".body_overlay","QuataAssiTy")',"",$name,$value,'1',$IsAcad,$IsExam,$IsBoth,$IsLevel,'',"","","",$selectAllActive,'1');
}

if($SpclValue=="QuataAssiTy")
{
	
	if($Entrylvl=='2' and !empty($sel_session) and !empty($sel_level) and !empty($sel_faculty) and !empty($sel_course))
	{
		include 'AssignValidDteTbl.php';
	}
	elseif($Entrylvl=='3' and !empty($sel_session))
	{
		include 'AssignValidDteTbl.php';
	}
	elseif($Entrylvl=='1' and !empty($sel_session) and !empty($sel_level) and !empty($sel_faculty))
	{
		include 'AssignValidDteTbl.php';
	}
}


if($SpclValue=="BtnSave")
{
	if($Entrylvl=='2')
	{
		$ValidArray=['Entrylvl','sel_session','sel_level','sel_faculty','sel_course'];
	}
	elseif($Entrylvl=='3')
	{
		$ValidArray=['Entrylvl','sel_session'];
		$sel_course=$sel_faculty=$sel_level=0;
	}
	else
	{
		$ValidArray=['Entrylvl','sel_session','sel_level','sel_faculty'];
		$sel_course=0;
	}
	
    foreach($ValidArray as $Element)
    {
        if($$Element=='')
        {
            new_alert('fa fa-check', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$Element);  exit();
        }
	}
	
	foreach($FieldId as $appr_key => $Id)
	{
		$Date=$ValidDte[$appr_key];
		$StrtDate=$StrtValidDte[$appr_key];
		if(strtotime($StrtDate) > strtotime($Date))
		{
			new_alert('fa fa-warning', 'WARNING', 'End Date Must Be Greater Than Start Date...!', 'Red', 'close','','','');exit();
		}
	}
	
	$PipedLvl= "|".implode("|" , $sel_level)."|";
	if($Entrylvl=='1')
	{
		$WhereCoCondi='';
	}
	elseif($Entrylvl=='3')
	{
		$WhereCoCondi=" and CfFcId='0' and CfCoId='0' ";
		$PipedCoId='0';
	}
	else
	{
		$PipedCoId= "|".implode("|" , $sel_course)."|";
		$WhereCoCondi="and CfCoId='$PipedCoId'";
	}
	

	foreach($FieldId as $appr_key => $Id)
	{
		$DtId=get_val("select DtId from IcrValidDtMaster where SnNo='$sel_session' and SnSrNo='$GetSnSrNo' and CfLevelId='$PipedLvl' and FieldId='$Id' and EntryStat='1' and EntryLvl='$Entrylvl'  and CfFcId='$sel_faculty' $WhereCoCondi limit 1","DtId");
		
		if(empty($DtId))
		{
			$ChkIcrValidDtMaster="select CfLevelId from IcrValidDtMaster where SnNo='$sel_session' and SnSrNo='$GetSnSrNo' and FieldId='$Id' and EntryStat='1' and EntryLvl='$Entrylvl'  and CfFcId='$sel_faculty'";
			$ResChkIcrValidDtMaster=fexecute($ChkIcrValidDtMaster); unset($ArrLevelId); unset($ArrExistLvlId);
			while($DataIcrValidDtMaster=farray_fetch($ResChkIcrValidDtMaster))
			{
				$ArrLevelId[]=$DataIcrValidDtMaster['CfLevelId'];
			}
			$ArrExistLvlId=array_filter(explode('|',implode('|',$ArrLevelId)));
			foreach ($sel_level as $keyLvl => $Lvl) 
			{
				if(in_array($Lvl,$ArrExistLvlId))
				{
					$LevlName=get_val("select LevelDesc from CtCourseLevel where LevelId='$Lvl' limit 1","LevelDesc");
					new_alert('fa fa-warning', 'WARNING', $FieldName[$keyLvl] .' is Already Assigned to '. $LevlName.' Course Level.Please Remove the '. $LevlName.'...!', 'Green', 'close','','','');exit();	
				}
			}
		}
		$Date=$ValidDte[$appr_key];
		$StrtDate=$StrtValidDte[$appr_key];

		$Upd="Update IcrValidDtMaster set EntryStat='0' where DtId='$DtId' limit 1";
		$resupd=fexecute($Upd);
		if(!empty($Date) and !empty($StrtDate))
		{
			
			$sql="INSERT INTO `IcrValidDtMaster`(`SnNo`, `SnSrNo`, `CfLevelId`, `FieldId`,`StartValidDt`,`EndValidDt`, `EntryStat`, `EntryBy`, `EntryTime`,`EntryLvl`,`CfFcId`,`CfCoId`) VALUES ('$sel_session','$GetSnSrNo','$PipedLvl','$Id','$StrtDate','$Date','1','$login_id','$TimeStamp','$Entrylvl','$sel_faculty','$PipedCoId')";
			$res=fexecute($sql);
		}
	}
	if($res)
	{
		new_alert('fa fa-check', 'SUCCESS', 'Validity Date Assigned Successfully...!', 'Green', 'close','','','');?>
		<script>ajax_combo3("AssignValidDteSave.php","#asign_validte","#td_courselist","",".body_overlay","QuataAssiTy");</script><?
		exit();
	}
	else
	{
		new_alert('fa fa-warning', 'WARNING', 'Something Went Wrong, Please Try Again...!', 'Red', 'close','','','');?>
		<script>ajax_combo3("AssignValidDteSave.php","#asign_validte","#td_courselist","",".body_overlay","QuataAssiTy");</script><?
		exit();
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

mysqli_close($conn); ?><script type="text/javascript">
		$(function() {
    $('.multiselect-ui').multiselect({
        includeSelectAllOption: true
    });
});
</script>