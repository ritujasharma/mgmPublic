<?php
require_once("../shared/shared_files.php");

$u_id=$_SESSION['uid'];
extract($_POST);
$login_id=$_SESSION['login_id'];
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
	select_division("1",$required,$size,"form-control input-sm",$disabled,$condition,$onclick,"","0",'1');	
}
elseif($SpclValue=='ShowDist')
{
	$ArrayDisable=["sel_college","sel_college","QuataAssiTy"];
    ActionOnFields($ArrayDisable,'1');  //1:blank 2=hide 3=show
	$onclick='ajax_combo3("assign_course_save.php","#asign_cocolg","#td_college","",".body_overlay","ShowColg")';
	select_district("1",$required,$size,"form-control input-sm",$disabled,$condition,$onclick,$dependant,$name,$sel_division, $sel_state, $label,'1');
}

elseif($SpclValue=="session")
{
	$ArrayDisable=["sel_faculty","sel_college","QuataAssiTy","sel_level","sel_district","sel_division"];
	ActionOnFields($ArrayDisable,'1');  //1:blank 2=hide 3=show
	select_faculty("","1","","","form-control input-sm",$disabled,'return ajax_combo3("assign_course_save.php","#asign_cocolg","#sel_lvl","",".body_overlay","faculty");',$label,$name,$value,'1');
}

elseif($SpclValue=="faculty")
{
	$ArrayDisable=["sel_college","QuataAssiTy","sel_level","sel_district","sel_division"];
	ActionOnFields($ArrayDisable,'1');  //1:blank 2=hide 3=show
	if(SHOW_DIVISION=='False')
	{	
		$onclick='return ajax_combo3("assign_course_save.php","#asign_cocolg","#td_college","",".body_overlay","ShowColg");';
		?>
		<script type="text/javascript">
		document.getElementById("div_division").style.display="none";
		document.getElementById("div_dist").style.display="none";
		</script>
		<?
	}
	else
	{
        $onclick='return ajax_combo3("assign_course_save.php","#asign_cocolg","#div_division","",".body_overlay","ShowDivi");';
	}
	select_level($condition,"1","1",$size,'form-control input-sm','0',"Course Level",$name,$value,$onclick,'1');
	?>
	<script type="text/javascript">
		ajax_combo3("assign_course_save.php","#asign_cocolg","#td_courselist","",".body_overlay","QuataAssiTy");
	</script>
	<?
}
elseif($SpclValue=="ShowColg")
{
	$ArrayDisable=["sel_college","QuataAssiTy"];
    ActionOnFields($ArrayDisable,'1');  //1:blank 2=hide 3=show
    
	if(COLLEGE_MASTER_MODE=='HELATH_SCIENCE')
	{
		if(SHOW_DIVISION=='False')
		{
			$condi = " where CfFcId='$sel_faculty'";
		}
		else
		{
			$condi = " where CfFcId='$sel_faculty' and CfDsId='$sel_district'";
		}
	}
	elseif(COLLEGE_MASTER_MODE=='TECHNICAL')
	{
		$condi=" where CfFcId like '%|$sel_faculty|%'";
	}
	select_college("1","","","form-control input-sm chosen",$disabled,$condi,"",'return ajax_combo3("assign_course_save.php","#asign_cocolg","#TdQuataTy","",".body_overlay","college")','1');

	?>
		<script type="text/javascript">$(".chosen").chosen();</script>

	<?
	if($sel_faculty!="")
	{
		?><script>$("#btn_print").prop("disabled",false);$("#excel").prop("disabled",false);</script><?
	}
	else
	{
		?><script>$("#btn_print").prop("disabled",true);$("#excel").prop("disabled",true);</script><?
	}
}
elseif($SpclValue=="college")
{
	$ArrayDisable=["QuataAssiTy"];
	ActionOnFields($ArrayDisable,'1');  //1:blank 2=hide 3=show	
	if(PARAM_CONFIG_MODE!='MUHS' and PARAM_CONFIG_MODE!='MGM'){ $condition=" and CdId!='1' ";}else{ $condition="";}?>
    <script type="text/javascript">ajax_combo3("assign_course_save.php","#asign_cocolg","#td_courselist","",".body_overlay","QuataAssiTy");</script>
	<?
	SelectCodes($condition,'1',"form-control input-sm","QuataAssiTy",'return ajax_combo3("assign_course_save.php","#asign_cocolg","#td_courselist","",".body_overlay","QuataAssiTy")','1','Intake Type','QuotaTy',$disabled,$multicheckbox,$CustomComboVal,$size);
}

elseif($SpclValue=="QuataAssiTy")
{
	if($sel_college!=""){require("assign_course_tbl.php");	}
}


elseif($SpclValue=="BtnSave")
{
	$ValidArray=['sel_session','sel_faculty','sel_college','QuataAssiTy'];
    foreach($ValidArray as $Element)
    {
        if($$Element=='')
        {
            new_alert('fa fa-check', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$Element); exit();
        }
	}
	$ArrCourse='"'.implode('","', $ArrCourse).'"';
	$sql_del="delete from " . TABLE_COCOLLEGES . " where CfCgId='$sel_college' and SnNo='$sel_session' and CfIntkLvl='$QuataAssiTy' and CfLevelId='$sel_level' and CfCoId in ($ArrCourse)  ";
	$res_del=fexecute($sql_del);
	change_log($login_id,$sql_del,$login_id,"COCOLLEGESD");
	$Col_Code=get_val("Select CgCode from " . TABLE_COLLEGE . " where CgId='$sel_college' limit 1","CgCode");
	$SnSrNo=GetSnSrNo($sel_session);
	
	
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
		
		$CgCoBrKey=$sel_college.$CoCode.$CfBrId;
		$sql_ins="insert into " . TABLE_COCOLLEGES . " (SnNo,SnSrNo,CCgCode,CfCgId,CCoCode,CfCoId,Intake,CfIntkLvl,CfBrId,CfLevelId,RecIntake,PermIntake,YearOfEst,CgCoBrKey,EntryBy,EntryTime,EntryStat) values($sel_session,'$SnSrNo','$Col_Code','$sel_college','$CCoCode','$CoCode','$intake[$appr_key]','$QuataAssiTy','$CfBrId','$sel_level','$Recongintake[$appr_key]','$Permitintake[$appr_key]','$YearOfEst[$appr_key]','$CgCoBrKey','$login_id','$CurrentTime','1')";
		$res_ins=fexecute($sql_ins);
		
		$ChkCutOff=get_val("Select Id from CtCutoffDate where SnNo='$SessionActive' and CoId='$CoCode' and CTypeId='0' and CfCgId='0' limit 1","Id");
		$ChkCounter=get_val("select CId from counter where CSnNo='$SessionActive' and CgCode='$Col_Code' and CoCode='$CCoCode' limit 1","CId");
		if($ChkCounter=='' and $ChkCutOff!='')
		{
			$ins_counter="insert into counter (`CSnNo`,`CgCode`, `CoCode`, `CounterFor`, `Counter`, `CounterLock`) values ('$SessionActive','$Col_Code','$CCoCode','CAP','0','0')";
			$res_counter=fexecute($ins_counter);
		}
		change_log($intake[$appr_key],$sql_ins,$login_id,"COCOLLEGESI");
		$CoCode='';
	}

	if($res_del and !$res_ins)
	{
		new_alert('fa fa-check', 'SUCCESS', 'Course Deallocated Successfully...!', 'Green', 'close','','','');exit();
	}

	elseif($res_ins or $res_del)
	{
		new_alert('fa fa-check', 'SUCCESS', 'Course Assigned To Colleges Successfully...!', 'Green', 'close','','','');exit();
	}
	else
	{
		new_alert('fa fa-warning', 'WARNING', 'Something Went Wrong, Please Try Again...!', 'Red', 'close','','','');exit();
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