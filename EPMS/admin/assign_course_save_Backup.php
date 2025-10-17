<?php
require_once("../shared/shared_files.php");

$u_id=$_SESSION['uid'];
extract($_POST);
$approve=$_POST['approve'];
$old_clg=$_POST['old_clg'];
$intake=$_POST['intake'];
$SessionActive=get_val("select SnNo from Sessions where SnStatus='O' limit 1","SnNo");

$SpclValue=$_REQUEST['spcl_value'];

if($SpclValue=='ShowDivi')
{
	$ArrayDisable=["sel_district","sel_division","sel_college"];
    ActionOnFields($ArrayDisable,'1');  //1:blank 2=hide 3=show
	$onclick='ajax_combo3("assign_course_save.php","#asign_cocolg","#div_dist","",".body_overlay","ShowDist")';
	select_division("1",$required,$size,"form-control input-sm",$disabled,$condition,$onclick);	
}
if($SpclValue=='ShowDist')
{
	$ArrayDisable=["sel_college","sel_college","QuataAssiTy"];
    ActionOnFields($ArrayDisable,'1');  //1:blank 2=hide 3=show
	$onclick='ajax_combo3("assign_course_save.php","#asign_cocolg","#td_college","",".body_overlay","ShowColg")';
	select_district("1",$required,$size,"form-control input-sm",$disabled,$condition,$onclick);
}

if($SpclValue=="session")
{
	$ArrayDisable=["sel_faculty","sel_college","QuataAssiTy","sel_level","sel_district","sel_division"];
	ActionOnFields($ArrayDisable,'1');  //1:blank 2=hide 3=show
	select_faculty("","1","","","form-control input-sm",$disabled,'return ajax_combo3("assign_course_save.php","#asign_cocolg","#sel_lvl","",".body_overlay","faculty");');
}

if($SpclValue=="faculty")
{
	$ArrayDisable=["sel_college","QuataAssiTy","sel_level","sel_district","sel_division"];
	ActionOnFields($ArrayDisable,'1');  //1:blank 2=hide 3=show
	//$onclick='return ajax_combo3("assign_course_save.php","#asign_cocolg","#td_college","",".body_overlay","ShowColg");';
	$onclick='return ajax_combo3("assign_course_save.php","#asign_cocolg","#div_division","",".body_overlay","ShowDivi");';
	select_level($condition,"1","1",$size,'form-control input-sm','0',"Course Level",$name,$value,$onclick,$compl);
	?><script type="text/javascript">ajax_combo3("assign_course_save.php","#asign_cocolg","#td_courselist","",".body_overlay","QuataAssiTy");</script><?
}
if($SpclValue=="ShowColg")
{
	$ArrayDisable=["sel_college","QuataAssiTy"];
    ActionOnFields($ArrayDisable,'1');  //1:blank 2=hide 3=show
	select_college("1","","","form-control input-sm chosen",$disabled," where CfFcId='$sel_faculty' and CfDsId='$sel_district'","",'return ajax_combo3("assign_course_save.php","#asign_cocolg","#TdQuataTy","",".body_overlay","college")');

	?>
		<script type="text/javascript">$(".chosen").chosen();</script>
	<?
	if($sel_faculty!="")
	{
		?><script>$("#btn_print").prop("disabled",false);</script><?
	}
	else
	{
		?><script>$("#btn_print").prop("disabled",true);</script><?
	}
}
if($SpclValue=="college")
{?>
	<label>Intake Type</label>
    <?sel_property("QuataAssiTy","SELECT CdId,CdDesc FROM `codes` WHERE `CdType`='QuotaTy' order by CdSeq asc","CdId","CdDesc",$QuataAssiTy,"1","1","","form-control input-sm",$disabled,'ajax_combo3("assign_course_save.php","#asign_cocolg","#td_courselist","",".body_overlay","QuataAssiTy")');
}

if($SpclValue=="QuataAssiTy")
{
	if($sel_college!=""){require("assign_course_tbl.php");	}
}


if($SpclValue=="BtnSave")
{
	$ValidArray=['sel_session','sel_faculty','sel_college','QuataAssiTy'];
    foreach($ValidArray as $Element)
    {
        if($$Element=='')
        {
            new_alert('fa fa-check', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$Element);
		    exit();
        }
	}
	
	// if(sizeof($approve)<1 and sizeof($old_clg)<1)
    // {
    //     new_alert('fa fa-check', 'WARNING', 'Please Select Atleast One Course...!', 'Red', 'close','','','',$Element);
	// 	exit();
	// }
	
	//$sql_del="delete from " . TABLE_COCOLLEGES . " where CfCgId='$sel_college' and SnNo='$sel_session'";
	$sql_del="delete from " . TABLE_COCOLLEGES . " where CfCgId='$sel_college' and SnNo='$sel_session' and CfIntkLvl='$QuataAssiTy'";
	$res_del=fexecute($sql_del);
	
	foreach($approve as $appr_key => $CoCode)
	{
		if($QuataAssiTy=='1') ///course level
		{
			$CfBrId='0'; /// branch id
		}
		if($QuataAssiTy=='2')///Branch level
		{
			$CfBrId=$CoCode; /// branch id  ///course id 
			$CoCode=get_val("Select CfCoId from " . TABLE_BRANCH . " where CfBrId='$CfBrId' limit 1","CfCoId");
		}
		$CCoCode=get_val("Select CoCode from " . TABLE_COURSES . " where CfCoId='$CoCode' limit 1","CoCode");
		$Col_Code=get_val("Select CgCode from " . TABLE_COLLEGE . " where CgId='$sel_college' limit 1","CgCode");
		$SnSrNo=GetSnSrNo($sel_session);
		$sql_ins="insert into " . TABLE_COCOLLEGES . " (SnNo,SnSrNo,CCgCode,CfCgId,CCoCode,CfCoId,Intake,CfIntkLvl,CfBrId) values($sel_session,'$SnSrNo','$Col_Code','$sel_college','$CCoCode','$CoCode','$intake[$appr_key]','$QuataAssiTy','$CfBrId')";
		$res_ins=fexecute($sql_ins);
		
		$ChkCutOff=get_val("Select Id from CtCutoffDate where SnNo='$SessionActive' and CoId='$CoCode' and CTypeId='0' and CfCgId='0' limit 1","Id");
		$ChkCounter=get_val("select CId from counter where CSnNo='$SessionActive' and CgCode='$Col_Code' and CoCode='$CCoCode' limit 1","CId");
		if($ChkCounter=='' and $ChkCutOff!='')
		{
			$ins_counter="insert into counter (`CSnNo`,`CgCode`, `CoCode`, `CounterFor`, `Counter`, `CounterLock`) values ('$SessionActive','$Col_Code','$CCoCode','CAP','0','0')";
			$res_counter=fexecute($ins_counter);
		}
		$CoCode='';
	}

	if($res_del and !$res_ins)
	{
		new_alert('fa fa-check', 'SUCCESS', 'Course Deallocated Successfully...!', 'Green', 'close','','','');
		exit();
	}

	elseif($res_ins or $res_del)
	{
		new_alert('fa fa-check', 'SUCCESS', 'Course Assigned To Colleges Successfully...!', 'Green', 'close','','','');
		exit();
	}
	else
	{
		new_alert('fa fa-warning', 'WARNING', 'Something Went Wrong, Please Try Again...!', 'Red', 'close','','','');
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

mysqli_close($conn); ?>