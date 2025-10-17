<?
require("../shared/shared_files.php");
extract($_POST);
$login_id=$_SESSION['login_id'];
$SpclId=$_REQUEST['del_id'];
$SpclValue=$_REQUEST['spcl_value'];
$TimeStamp=date('Y-m-d h:i:s');
$SessionCgId=$_SESSION['CgId'];

if ($SessionCgId!='') 
{
	$AjaxFunc='ajax_combo3("assign_role_prac_save.php","#assign_letter","#td_center","",".body_overlay","Center")';
}
else
{
	$AjaxFunc='ajax_combo3("assign_role_prac_save.php","#assign_letter","#td_faculty","",".body_overlay","Faculty")';
}
//if ($sel_role=='R9') 
{
	$AjaxFuncRole='ajax_combo3("assign_role_prac_save.php","#assign_letter","#TechType","",".body_overlay","TeType")';
	?> <script type="text/javascript">$("#ddc").show(); </script> <?
}
/*else
{
	$AjaxFuncRole='ajax_combo3("assign_role_prac_save.php","#assign_letter","#td_center","",".body_overlay","Center")';	
	?> <script type="text/javascript">$("#ddc").hide(); </script> <?
}*/
if ($SpclValue=='Td_Exam') 
{
	?> <script type="text/javascript">$(".abc").hide(); </script> <?
	$ArrOfHtmlEle=['ExmId','sel_faculty','sel_course','sel_branch','EmId','sel_pracsubject','sel_role','TeacherType','sel_division','sel_district','sel_college','sel_center','frm_date','to_date'];
	foreach($ArrOfHtmlEle as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
	select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,$AjaxFunc,'','1');
}
elseif ($SpclValue=='Faculty') 
{
	?> <script type="text/javascript">$(".abc").hide(); </script> <?
	$ArrOfHtmlEle=['sel_faculty','sel_course','sel_branch','EmId','sel_pracsubject','sel_role','TeacherType','sel_division','sel_district','sel_college','sel_center','frm_date','to_date'];
	foreach($ArrOfHtmlEle as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
	select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("assign_role_prac_save.php","#assign_letter","#td_course","",".body_overlay","td_course")',"","","","1");
}
elseif($SpclValue=='td_course')
{
	?> <script type="text/javascript">$(".abc").hide(); </script> <?
	$ArrOfHtmlEle=['sel_course','sel_branch','EmId','sel_pracsubject','sel_role','TeacherType','sel_division','sel_district','sel_college','sel_center','frm_date','to_date'];
	foreach($ArrOfHtmlEle as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
	select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("assign_role_prac_save.php","#assign_letter","#td_branch","",".body_overlay","td_Branch")',"","","","1");
}
elseif ($SpclValue=='td_Branch') 
{
	?> <script type="text/javascript">$(".abc").hide(); </script> <?
	$ArrOfHtmlEle=['sel_branch','EmId','sel_pracsubject','sel_role','TeacherType','sel_division','sel_district','sel_college','sel_center','frm_date','to_date'];
	foreach($ArrOfHtmlEle as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
	select_branch("1","","0","form-control input-sm","",$disabled,'ajax_combo3("assign_role_prac_save.php","#assign_letter","#td_sem","",".body_overlay","td_sem")',"","1");
}
elseif ($SpclValue=='td_sem') 
{
	?> <script type="text/javascript">$(".abc").hide(); </script> <?
	$ArrOfHtmlEle=['EmId','sel_pracsubject','sel_role','TeacherType','sel_division','sel_district','sel_college','sel_center','frm_date','to_date'];
	foreach($ArrOfHtmlEle as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
	select_exam("1","","","form-control input-sm",$disabled,"",'ajax_combo3("assign_role_prac_save.php","#assign_letter","#td_sub","",".body_overlay","td_sub")','','',"",'1');
}
elseif ($SpclValue=='td_sub') 
{
	?> <script type="text/javascript">$(".abc").hide(); </script> <?
	$ArrOfHtmlEle=['sel_pracsubject','sel_role','TeacherType','sel_division','sel_district','sel_college','sel_center','frm_date','to_date'];
	foreach($ArrOfHtmlEle as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
	select_practicalsubject("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("assign_role_prac_save.php","#assign_letter","#td_role","",".body_overlay","td_role");','');//
}
elseif ($SpclValue=='td_role') 
{
	?> <script type="text/javascript">$(".abc").hide(); </script> <?
	$ArrOfHtmlEle=['sel_role','TeacherType','sel_division','sel_district','sel_college','sel_center','frm_date','to_date'];
	foreach($ArrOfHtmlEle as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
	select_role("1","","","form-control input-sm",$disabled,"where role_type='SUPRVSR'","",$AjaxFuncRole);
}
elseif ($SpclValue=='TeType') 
{
	?> <script type="text/javascript">$(".abc").hide(); </script> <?
	$ArrOfHtmlEle=['TeacherType','sel_division','sel_district','sel_college','sel_center','frm_date','to_date'];
	foreach($ArrOfHtmlEle as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
	?>
	<label>Teacher Type</label>
	<select name="TeacherType" id="TeacherType" class="form-control" onchange='ajax_combo3("assign_role_prac_save.php","#assign_letter","#td_division","",".body_overlay","td_division");ajax_combo3("assign_role_prac_save.php","#assign_letter","#td_college","",".body_overlay","Td_College")'>
		<option value="">Select</option>
		<option value="1">In State</option>
		<option value="2">Out State</option>
	</select>
	<?
}
elseif ($SpclValue=='td_division') 
{
	?> <script type="text/javascript">$(".abc").hide(); </script> <?
	$ArrOfHtmlEle=['sel_division','sel_district','sel_college','sel_center','frm_date','to_date'];
	foreach($ArrOfHtmlEle as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
	select_division("1","0","","form-control input-sm ",$disabled,"",'ajax_combo3("assign_role_prac_save.php","#assign_letter","#td_district","",".body_overlay","Td_District")',"","","1");
}
elseif ($SpclValue=='Td_District') 
{
	?> <script type="text/javascript">$(".abc").hide(); </script> <?
	$ArrOfHtmlEle=['sel_district','sel_college','sel_center','frm_date','to_date'];
	foreach($ArrOfHtmlEle as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
	select_district("1","0","","form-control input-sm ",$disabled,$condition,'ajax_combo3("assign_role_prac_save.php","#assign_letter","#td_college","",".body_overlay","Td_College")',"","","","","","1");
}
elseif ($SpclValue=='Td_College') 
{
	?> <script type="text/javascript">$(".abc").hide(); </script> <?
	$ArrOfHtmlEle=['sel_college','frm_date','to_date'];
	foreach($ArrOfHtmlEle as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    if ($TeacherType=='2') 
    {
    	select_college("1","0","","form-control input-sm chosen",$disabled,"","",'ajax_combo3("assign_role_prac_save.php","#assign_letter","#td_center","",".body_overlay","Center")',"1","","","","","","1");
    }
    else 
    {
    	select_college("1","0","","form-control input-sm chosen",$disabled," where `CfDsId`='$sel_district'","",'ajax_combo3("assign_role_prac_save.php","#assign_letter","#td_center","",".body_overlay","Center")',"1","","","","","","");
    }
	
}
elseif ($SpclValue=='Center') 
{
	?> <script type="text/javascript">$(".abc").hide(); </script> <?
	$ArrOfHtmlEle=['sel_center','frm_date','to_date'];
	foreach($ArrOfHtmlEle as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
	select_center("1","","","form-control input-sm",$disabled," where CgId IN (select CgId from ". TABLE_ASSIGN_COLLEGE ." where FcId='$sel_faculty' and CoId='$sel_course'and BrId='$sel_branch' and EmId='$EmId' and Sub_id like '%|$sel_pracsubject|%' and Centre_type='PR' and ExmId='$ExmId' and EntryStat='1' and CgId in (select CgId from PracticalTimeTable where SnNo='$sel_session' and ExmId='$ExmId' and FacId='$sel_faculty' and CoId='$sel_course' and EmId='$EmId' and SubId='$sel_pracsubject' and EntryStat='1'))",'ajax_combo3("assign_role_prac_save.php","#assign_letter","#ShowTList","",".body_overlay","ShowTList")',"1");
}
elseif ($SpclValue=='ShowTList') 
{
	?> <script type="text/javascript">$(".abc").hide(); </script> <?
	$sqlPrTimeTabel="select FromDate,ToDate from PracticalTimeTable where SnNo='$sel_session' and ExmId='$ExmId' and FacId='$sel_faculty' and CoId='$sel_course' and BrId='$sel_branch' and SubId='$sel_pracsubject' and CgId='$sel_center' and EntryStat='1' and EmId='$EmId' ";
	$ResPrTimeTbl=fexecute($sqlPrTimeTabel);
	$PrTimeData=farray_fetch($ResPrTimeTbl);
	extract($PrTimeData);
	?> <script type="text/javascript">$("#frm_date").val("<? echo $FromDate; ?>");$("#to_date").val("<? echo $ToDate; ?>"); </script><?

	if ($sel_center!='') 
	{
		?> <script type="text/javascript">$(".abc").show(); </script> <?
		require_once("assign_role_prac_tbl.php");
	}
	else
	{
		?> <script type="text/javascript">$(".abc").hide(); </script> <?
	}	
}
elseif ($SpclValue=='CheckDate') 
{
	
	$GetTe="select * from ". TABLE_ASSIGN_ROLE ." where SnNo='$sel_session' and ExmId='$ExmId' and Centre_type='PR' and Batch='1' order by id DESC ";
	$GetTeRes=fexecute($GetTe);unset($ArrOFTeId);
	while ($GetData=farray_fetch($GetTeRes)) 
	{
		$DbToDate=$GetData['to_date'];
		$OldTeId=$GetData['TeId'];
		$getToDatde=get_val("select to_date from ". TABLE_ASSIGN_ROLE ." where SnNo='$sel_session' and ExmId='$ExmId' and Batch='1' and Centre_type='PR' and TeId='$OldTeId' limit 1","to_date");
		
		if ($DbToDate>$to_date) 
		{
			$ArrOFTeId[]=$GetData['TeId'];
		}
	}	
	if ($sel_center!='') 
	{
		?> <script type="text/javascript">$(".abc").show(); </script> <?
		require_once("assign_role_prac_tbl.php");
	}
	else
	{
		?> <script type="text/javascript">$(".abc").hide(); </script> <?
	}
}
elseif ($SpclValue=='SaveTeacher') 
{
	if ($TeacherType=='1') 
	{
		$ArrOfHtmlEle=['sel_session','ExmId','sel_faculty','sel_course','sel_branch','EmId','sel_pracsubject','sel_role','TeacherType','sel_division','sel_district','sel_college','sel_center','frm_date','to_date'];
	}
	else
	{
		$ArrOfHtmlEle=['sel_session','ExmId','sel_faculty','sel_course','sel_branch','EmId','sel_pracsubject','sel_role','TeacherType','sel_center','frm_date','to_date'];
	}
	foreach ($ArrOfHtmlEle as $key => $Element) 
	{
		if ($$Element=='') 
		{
			new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$Element);
	    	exit();
    	}
	}
	if (empty($assign)) 
	{
		new_alert('fa fa-warning', 'WARNING', 'Please Select AnyOne CheckBox...!', 'Red', 'close','','','','');
	    exit();
	}
	if($sel_role=='R8' or $sel_role=='R10')
	{
		foreach($assign as $t_id)
		{
			$CheckDuplicate=get_val("select count(*) as cnt from CtAssignRole where TeId='$t_id' and SnNo='$sel_session' and ExmId='$ExmId' and FcId='$sel_faculty' and CoId='$sel_course' and BrId='$sel_branch' and EmId='$EmId' and EsId='$sel_pracsubject' and RoleId='$sel_role' and  Centre_type='PR' and CntId='$sel_center' and Batch='1' and to_date='$to_date' limit 1","cnt");
			if ($CheckDuplicate=='0') 
			{	
				$TechCgId=$_POST['TechCgId_'.$t_id];	
				$sql_ins="INSERT INTO ". TABLE_ASSIGN_ROLE ." (`SnNo`, `Div_id`, `Dis_id`, `CgId`, `FcId`, `CoId`, `BrId`, `EmId`, `EsId`, `RoleId`, `TeId`, `TeachId`, `Centre_type`, `CntId`, `sem_date`, `from_date`, `to_date`, `sem_time`,`AcptStat`, `ExmId`,`Batch`,`EntryUser`) VALUES 
			('$sel_session','$sel_division','$sel_district','$TechCgId','$sel_faculty','$sel_course','$sel_branch','$EmId','$sel_pracsubject','$sel_role','$t_id','$t_id','PR','$sel_center','-1','$frm_date','$to_date','-1','','$ExmId','1','$login_id')";
				$res_ins=fexecute($sql_ins);
			}
		}
	}
	elseif($sel_role=='R9')
	{
		foreach($assign as $t_id)
		{		
			$CheckDuplicate=get_val("select count(*) as cnt from CtAssignRole where TeId='$t_id' and SnNo='$sel_session' and ExmId='$ExmId' and FcId='$sel_faculty' and CoId='$sel_course' and BrId='$sel_branch' and EmId='$EmId' and EsId='$sel_pracsubject' and RoleId='$sel_role' and  Centre_type='PR' and CntId='$sel_center' and Batch='1' and Div_id='$sel_division' and Dis_id='$sel_district' and CgId='$sel_college' and to_date='$to_date' limit 1","cnt");
			if ($CheckDuplicate=='0') 
			{
				$sql_ins="INSERT INTO ". TABLE_ASSIGN_ROLE ." (`SnNo`,`ExmId`,`FcId`, `CoId`, `BrId`, `EmId`, `EsId`, `RoleId`, `TeId`, `TeachId`, `Centre_type`,`CntId`,`from_date`,`to_date`,`Batch`,`Div_id`,`Dis_id`,`CgId`,`EntryUser`) VALUES ('$sel_session','$ExmId','$sel_faculty','$sel_course','$sel_branch','$EmId','$sel_pracsubject','$sel_role','$t_id','$t_id','PR','$sel_center','$frm_date','$to_date','1','$sel_division','$sel_district','$sel_college','$login_id')";
				$res_ins=fexecute($sql_ins);
			}

		}
	}

	if($res_ins) 
    {
        new_alert('fa fa-check', 'SUCCESS', 'Teacher Assigned Successfully...!', 'Green', 'close');
        ?><script>ajax_combo3("assign_role_prac_save.php","#assign_letter","#ShowTList","",".body_overlay","ShowTList");</script><?
        exit(); 
    }else
    {
        new_alert('fa fa-warning', 'WARNING', 'Failed To Assigned Teacher...!', 'Red', 'close');
        ?><script>ajax_combo3("assign_role_prac_save.php","#assign_letter","#ShowTList","",".body_overlay","ShowTList");</script><?
        exit();
    }

}
elseif ($SpclValue=='UpdateTeacher') 
{
	
	$sqlFetch="select * from CtAssignRole where Centre_type='PR' and TeId='$SpclId' and Batch='1' and ExmId='$ExmId' and EmId='$EmId' and EsId='$sel_pracsubject' limit 1";
	$ResFetch=fexecute($sqlFetch);
	$TechData=farray_fetch($ResFetch);
	extract($TechData);
	
	?>
		<script type="text/javascript">
			$("#sel_session").val("<? echo $SnNo; ?>");
			$("#ExmId").val("<? echo $ExmId; ?>");
			$("#sel_faculty").val("<? echo $FcId; ?>");
			$("#sel_course").val("<? echo $CoId; ?>");
			$("#sel_branch").val("<? echo $BrId; ?>");
			$("#EmId").val("<? echo $EmId; ?>");
			$("#sel_role").val("<? echo $RoleId; ?>");
			$("#sel_pracsubject").val("<? echo $EsId; ?>");
			$("#sel_division").val("<? echo $Div_id; ?>");
			$("#sel_district").val("<? echo $Dis_id; ?>");
			$("#sel_center").val("<? echo $CntId; ?>");
			$("#frm_date").val("<? echo $from_date; ?>");
			$("#to_date").val("<? echo $to_date; ?>");
			$("#sel_college").val("<? echo $CgId; ?>");
			$("#btn_save").val("Update");
			$('#btn_save').attr('onclick','return ajax_combo3("assign_role_prac_save.php","#assign_letter","#ShowTList","",".body_overlay","BtnEdit","<? echo $SpclId; ?>")');
		</script>
		<input type="hidden" name="ExmId" id="ExmId" value="<? echo $ExmId; ?>">
		<input type="hidden" name="sel_session" id="sel_session" value="<? echo $SnNo; ?>">
		<input type="hidden" name="EmId" id="EmId" value="<? echo $EmId; ?>">
		<input type="hidden" name="sel_pracsubject" id="sel_pracsubject" value="<? echo $EsId; ?>">
	<?
	$ArrElement=['sel_session','ExmId','sel_faculty','sel_course','sel_branch','EmId','sel_pracsubject','sel_role','TeacherType','sel_division','sel_district','sel_college','sel_center'];
	foreach ($ArrElement as $key => $Element)
	{
		?>
			<script type="text/javascript">
				$("#<? echo $Element; ?>").attr("disabled",true);
			</script>
		<?
	}
	require_once("assign_role_prac_tbl.php");
}
elseif ($SpclValue=='BtnEdit') 
{
	$ArrElement=['frm_date','to_date'];
	foreach ($ArrElement as $key => $Element)
	{
		if ($$Element=='') 
		{
			new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$Element);
	    	exit();
    	}
	}
	$id=$_REQUEST['del_id'];
	$sql_up="UPDATE `CtAssignRole` SET `from_date`='$frm_date',`to_date`='$to_date' WHERE TeId='$id' and Centre_type='PR' and SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and EsId='$sel_pracsubject' ";
	$result_up=fexecute($sql_up);
	if($result_up) 
    {
    	$ArrElement=['sel_session','ExmId','sel_faculty','sel_course','sel_branch','EmId','sel_pracsubject','sel_role','TeacherType','sel_division','sel_district','sel_college','sel_center'];
		foreach ($ArrElement as $key => $Element)
		{
			?>
				<script type="text/javascript">
					$("#<? echo $Element; ?>").attr("disabled",false);
				</script>
			<?
		}
        new_alert('fa fa-check', 'SUCCESS', 'Teacher Updated Successfully...!', 'Green', 'close');
        ?><script>
        	$("#btn_save").val("Save");
        	$("#btn_save").attr('onclick','ajax_combo3("assign_role_prac_save.php","#assign_letter","#SaveMessage","",".body_overlay","SaveTeacher")');
        	ajax_combo3("assign_role_prac_save.php","#assign_letter","#ShowTList","",".body_overlay","ShowTList");
        </script><?
        exit(); 
    }else
    {
        new_alert('fa fa-warning', 'WARNING', 'Failed To Update Teacher...!', 'Red', 'close');
        ?><script>ajax_combo3("assign_role_prac_save.php","#assign_letter","#ShowTList","",".body_overlay","ShowTList");</script><?
        exit();
    }
}
elseif ($SpclValue=='DeleteTeacher') 
{
	$del_query="update ". TABLE_ASSIGN_ROLE ." set Batch='0' WHERE id='$SpclId' and Centre_type='PR'";
	$result_del=fexecute($del_query);
	if ($result_del) 
	{
		new_alert('fa fa-warning', 'WARNING', 'Teacher Deleted...!', 'Red', 'close');
        ?><script>ajax_combo3("assign_role_prac_save.php","#assign_letter","#ShowTList","",".body_overlay","ShowTList");</script><?
        exit();
	}
}
elseif ($SpclValue=='BulkTeacherMail') 
{
	if (empty($BulkTId)) 
	{
		new_alert('fa fa-warning', 'WARNING', 'Please Select AnyOne CheckBox...!', 'Red', 'close','','','',$Element);
	    exit();
	}
	$link="http://emuhs.muhsresult.in/";
	foreach ($BulkTId as $key => $BTId) 
	{
		$RecipientEmail=$_POST['TeacherMail_'.$BTId];
		$t_name=$_POST['TeacherName_'.$BTId];
		$role=$_POST['TeacherRole_'.$BTId];
		$Subject=$role;
		$Message=
		"Dear ".$t_name.",<br>
		    <pre> Your are appointed as ".$role." click on link ".$link." for your confirmation, Login Your Account and See the notification.

		        From,
		        ". EMAIL_SENDER .".";

		//Function To Send Email...
		EMAIL_MSG($RecipientEmail,$SenderEmail,$SenderName,$Subject,$Message,$Path,$FileName);

		{
		    $sql="update CtAssignRole set SentDate='$TimeStamp' where TeId='$BTId' and Batch='1' and Centre_type='PR'";
		    $res=fexecute($sql);
		}
	}

	new_alert('fa fa-check', 'SUCCESS', 'Mail Send Successfully...!', 'Green', 'close');
	?> <script type="text/javascript">ajax_combo3("assign_role_prac_save.php","#assign_letter","#ShowTList","",".body_overlay","ShowTList");</script><?
    exit();

}
elseif ($SpclValue=='Remark') 
{
	$remark=array_filter($remark);
	if (empty($remark)) 
	{
		new_alert('fa fa-warning', 'WARNING', 'Please Enter Remark...!', 'Red', 'close','','','',$Element);
	    exit();
	}

	foreach($Tid as $key => $TechId)
	{
		if(!empty($remark[$key]))
		{
			$sql="UPDATE CtAssignRole SET Remark='$remark[$key]' where id='$TechId' and Centre_type='PR' limit 1";
			$res=fexecute($sql);	
		}
	}
	if($res)
	{
		new_alert('fa fa-check', 'SUCCESS', 'Remark Save Successfully...!', 'Green', 'close');
	?> <script type="text/javascript">ajax_combo3("assign_role_prac_save.php","#assign_letter","#ShowTList","",".body_overlay","ShowTList");</script><?
    	exit();
	}
}
elseif ($SpclValue=='AcceptStatus') 
{
	$sql="UPDATE CtAssignRole SET AcptStat='Y' where id='$SpclId' and Batch='1' limit 1";
	$res=fexecute($sql);
	if($res)
	{
		new_alert('fa fa-check', 'SUCCESS', 'Your Request has been accepted..!', 'Green', 'close');
	?> <script type="text/javascript">ajax_combo3("assign_role_prac_save.php","#assign_letter","#ShowTList","",".body_overlay","ShowTList");</script><?
    	exit();
	}
}
elseif ($SpclValue=='RejectStatus') 
{
	$sql="UPDATE CtAssignRole SET AcptStat='N' where id='$SpclId' and Batch='1' limit 1";
	$res=fexecute($sql);
	if($res)
	{
		new_alert('fa fa-check', 'SUCCESS', 'Your Request has been rejected..!', 'Green', 'close');
	?> <script type="text/javascript">ajax_combo3("assign_role_prac_save.php","#assign_letter","#ShowTList","",".body_overlay","ShowTList");</script><?
    	exit();
	}
}
if ($TeacherType=='2') 
{
	?>
	<script type="text/javascript">
		$("#sel_division").prop("disabled",true);
		$("#sel_district").prop("disabled",true);
	</script>
	<?
}
elseif($TeacherType=='1')
{
	?>
	<script type="text/javascript">
		$("#sel_division").prop("disabled",false);
		$("#sel_district").prop("disabled",false);
	</script>
	<?
}
?>
<script type="text/javascript">$(".chosen").chosen();</script>