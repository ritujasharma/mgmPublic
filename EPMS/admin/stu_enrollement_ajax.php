<?
require_once("../shared/shared_files.php");
extract($_POST);
$CgCode=get_val("Select CgCode from Colleges where CgId='$sel_college' limit 1","CgCode");
$branch_name=get_val("select branch_name from ". TABLE_BRANCH ." where CfBrId='$sel_branch' and CfCoId='$sel_course' limit 1","branch_name");

if($_REQUEST['spcl_value']=='faculty')
{
	select_faculty("","1","","","form-control input-sm",$disabled,'return ajax_combo3("stu_enrollement_ajax.php","#app_list","#td_college","",".body_overlay","college");');
}
if($_REQUEST['spcl_value']=='college')
{
	select_college("1","","","form-control input-sm chosen",$disabled," where CfFcId='$sel_faculty'","",'return ajax_combo3("stu_enrollement_ajax.php","#app_list","#td_course","",".body_overlay","course")');
}
if($_REQUEST['spcl_value']=='course')
{
	select_course(" and CfCoId IN (select CfCoId from cocolleges where CfCgId='$sel_college' and SnNo='$sel_session' and EntryStat='1')","1","1","","form-control input-sm","",'ajax_combo3("stu_enrollement_ajax.php","#app_list","#td_branch","",".body_overlay","branch")',"","","","","","1","");
}
if($_REQUEST['spcl_value']=='branch')
{
	select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("stu_enrollement_ajax.php","#app_list","#td_exam","",".body_overlay","exam")');
}
if($_REQUEST['spcl_value']=='exam')
{
	select_exam("1","","","form-control input-sm",$disabled,'  and EmSrNo="1"','ajax_combo3("stu_enrollement_ajax.php","#app_list","#td_btn","",".body_overlay","Showbtn")');
}

if($_REQUEST['spcl_value']=='Showbtn')
{
	if($sel_session!="" and $sel_course!="" and $sel_branch!='' and $EmId!='')
	{
		//course level cutoff date
		
		$CutOffDate=get_val("Select CutoffDate from CtCutoffDate where SnNo='$sel_session' and CoId='$sel_course' and CTypeId='0' and CfCgId='0' ORDER BY `Id`  DESC limit 1","CutoffDate");
		$CutOffDate = date("d-m-Y", strtotime($CutOffDate));
		
		//college type level cut off date
		$ClgTypCutOffDate=get_val("Select CutoffDate from CtCutoffDate where SnNo='$sel_session' and CoId='$sel_course'  and CTypeId='$CfCgType' and CfCgId='0' ORDER BY `Id`  DESC limit 1","CutoffDate");
		if($ClgTypCutOffDate!='')
		{
			$CutOffDate = date("d-m-Y", strtotime($ClgTypCutOffDate));
		}


		//college level cut off date
		$CfCgType = get_val("Select CfCgType from Colleges where CgId='$sel_college' limit 1","CfCgType");
		$ClgCutOffDate=get_val("Select CutoffDate from CtCutoffDate where SnNo='$sel_session' and CoId='$sel_course'  and CTypeId='$CfCgType' and CfCgId='$sel_college' ORDER BY `Id`  DESC limit 1","CutoffDate");
		if($ClgCutOffDate!='')
		{
			$CutOffDate = date("d-m-Y", strtotime($ClgCutOffDate));
		}

		
		///$CutOffDate="31-12-2019";
		$sql_stud="select FormNo,Name,Father,CfLastName,Sex,uniq_id,BirthDate,Caste,CfAdmiCate,CfCetType,CfCetMk,app_date,
			CfQuotaId,CfState from " . TABLE_ICRREGN . " where CgCode='$CgCode' and CfCoId='$sel_course' and BatchNo='$sel_session' and EmId='$EmId' and Branch='$branch_name' ";
		$result_stud=fexecute($sql_stud);
		$count_stud=fnum_rows($result_stud);
		date_default_timezone_set('Asia/Kolkata');
		$end_time=date('d-m-Y');
		$GetIntkCap=ChkIntakeLevel($CgCode,$sel_session,$sel_course,$sel_branch);//anuja
	
		$seats=$GetIntkCap-$count_stud;
		if(strtotime($end_time)>strtotime($CutOffDate) and $CutOffDate!="" and $CutOffDate!="01-01-1970")
		{
			//$note="<font color='red'>Cutoff Date is ". $CutOffDate .". Form Filling Cutoff Date Is Closed...!</font>";
			$href="#"; $btn_name="Cuttoff Date Closed"; $class="btn btn-danger btn-sm";
			$delete="#";
		}
		elseif($CutOffDate!="01-01-1970")
		{
			if($seats<1)
			{
				if(empty($GetIntkCap))
				{
					 $note="<font color='red'>Assign Intake Capacity For This Course...!</font>";
				}else{
					 $note="<font color='red'>Intake Capacity Full For This Course...!</font>";
				}
				
			}
			else
			{
				// $note="<font color='green'>Only ".$seats." Seats Avaliable For This Course & Cutoff Date is ". $CutOffDate ."</font>";
			}
			$href="stud_reg_form.php?mode=add";
			$btn_name="Enroll New Student";
			$class="btn btn-primary btn-sm";
			if($seats<1){$href="#"; $btn_name="Intake Full"; $class="btn btn-danger btn-sm";}
		}
		elseif($CutOffDate=="01-01-1970")
		{
			 //$note="<font color='red'> Cutoff Date is not Assigned...! </font>";
		}
	}
	if($btn_name)
	{?>
		<input type="submit" name="BtnSave"  value="<? echo $btn_name;?>" class="<? echo $class;?>" onclick="return save('<? echo $href;?>');" <? echo $disabled;?>> <span><? echo $note;?></span><?
	}?>
	<script type="text/javascript">
		ajax_combo3("stu_enrollement_ajax.php","#app_list","#td_list","",".body_overlay","Showlist");
	</script>
	<?
}
if($_REQUEST['spcl_value']=='Showlist')
{
	include 'stu_enrollement_list.php';
}
if($_REQUEST['spcl_value']=='del')
{
	$del_id=$_REQUEST['del_id'];
	$sqlIcr="select BatchNo,CoCode,uniq_id from icrregnforms where FormNo='$del_id' limit 1";
	$resultIcr=fexecute($sqlIcr);
	$Icr=farray_fetch($resultIcr);
	extract($Icr);

	$ExmRand = get_val("select ExmRand from CtPassedExm where FormNo='$del_id'","ExmRand");
	
	$delPssExm ="delete  from CtPassedExm where ExmRand='$ExmRand'";
	$resPssExm =fexecute($delPssExm);
	
	$delTmpPssExm ="delete  from CtTempPassedExm where ExmRand='$ExmRand'";
	$resTmpPssExm =fexecute($delTmpPssExm);
	
	$sql_delete="delete from icrregnforms where FormNo='$del_id' and uniq_id='$uniq_id' limit 1";
	$res_delete=fexecute($sql_delete);

	$sql_update="update counter set counter=counter-1 where CSnNo='$BatchNo' and CgCode='$CgCode' and CoCode='$CoCode' limit 1";
	$res_update=fexecute($sql_update);

	if($res_delete and $resPssExm and $resTmpPssExm)
	{
		new_alert('fa fa-check','WARNING','Application of Student Deleted Successfully...!', 'Red', 'close','','','',$Element);
	}
	else
	{
		new_alert('fa fa-check','WARNING','Failed to Delete. Please Try Again...!!', 'Red', 'close','','','',$Element);
	}?>
	<script type="text/javascript">
		ajax_combo3("stu_enrollement_ajax.php","#app_list","#td_list","",".body_overlay","Showlist");
	</script><?
}
?>