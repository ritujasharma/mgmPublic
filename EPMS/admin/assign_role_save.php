<?php 
require("../shared/shared_files.php");
extract($_POST);
$login_id=$_SESSION['login_id'];
$SpclId=$_REQUEST['del_id'];
$SpclValue=$_REQUEST['spcl_value'];
$TimeStamp=date('Y-m-d h:i:s');
$SessionCgId=$_SESSION['CgId'];
if ($SessionCgId!='') 
{
	$AjaxFunc='ajax_combo3("assign_role_save.php","#assign_role","#td_center","",".body_overlay","Center")';
}
else
{
	$AjaxFunc='ajax_combo3("assign_role_save.php","#assign_role","#SeminarDate","",".body_overlay","ExamValue")';
}
if (SHOW_DIV_DISTRICT=="False")
{
	$AjaxFunc='ajax_combo3("assign_role_save.php","#assign_role","#td_center","",".body_overlay","Center")';
	$DivDisCond="";
}else{$DivDisCond="Div_id='$sel_division' and Dis_id='$sel_district' and";}
if ($SpclValue=='Td_Exam') 
{
	?> <script type="text/javascript">$(".abc").hide(); </script> <?
	$ArrElement=['ExmId','sem_date','start_time','sel_division','sel_district','sel_center','sel_role','from_date','to_date'];
	foreach($ArrElement as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
	select_exm_def("1",$required,$size,"form-control input-sm",$disabled,"where ExmStat='1' and SnNo='$sel_session'",$AjaxFunc,'','1');
}
elseif ($SpclValue=='ExamValue') 
{
	?> <script type="text/javascript">$(".abc").hide(); </script> <?
	$ArrElement=['sem_date','start_time','sel_division','sel_district','sel_center','sel_role','from_date','to_date'];
	foreach($ArrElement as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ?><input type="date" name="sem_date" id="sem_date" class="form-control input-sm" value="<? echo $sem_date; ?>"><?
}
elseif ($SpclValue=='District') 
{
	?> <script type="text/javascript">$(".abc").hide(); </script> <?
	$ArrElement=['sel_district','sel_center','sel_role','from_date','to_date'];
	foreach($ArrElement as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
	select_district("1","0","","form-control input-sm",$disabled,"",'ajax_combo3("assign_role_save.php","#assign_role","#td_center","",".body_overlay","Center")',"","","","","","1");
}
elseif ($SpclValue=='Center') 
{
	?> <script type="text/javascript">$(".abc").hide(); </script> <?
	$ArrElement=['sel_center','sel_role','from_date','to_date','search_t'];
	foreach($ArrElement as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }

	if ($_SESSION['CgId']!="") 
	{
		?><script type="text/javascript">$("#sel_center option[value='']").remove();</script><?
		$cond=" and CgId='$SessionCgId'";
		$disabled1="readonly";
	}else{$disabled="";$dis="and `Dis_id`='$sel_district'";}
	if (SHOW_DIV_DISTRICT=="False")
	{
		$dis="";
	}
	select_center("1","0","","form-control input-sm chosen",$disabled1,"  where CgId IN(SELECT CgId from ". TABLE_ASSIGN_COLLEGE ." where Centre_type='TH' $dis  and ExmId='$ExmId' $cond and SnNo='$sel_session' and EntryStat='1')",'ajax_combo3("assign_role_save.php","#assign_role","#RoleId","",".body_overlay","URole")',"1");
}
elseif ($SpclValue=='URole') 
{
	?> <script type="text/javascript">$(".abc").hide(); </script> <?
	$ArrElement=['sel_role','from_date','to_date','search_t'];
	foreach($ArrElement as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_role("1","0","","form-control input-sm chosen",$disabled," where role_type='EXSQUAD' ORDER BY role_order ","",'ajax_combo3("assign_role_save.php","#assign_role","#ShowTList","",".body_overlay","TList")');
}
elseif ($SpclValue=='TList') 
{
	?> <script type="text/javascript">$(".abc").hide(); </script> <?
	$ArrElement=['from_date','to_date','search_t'];
	foreach($ArrElement as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
	if($sel_role=='R5' or $sel_role=='R6') //or $sel_role=='R7'
	{
		$sem_date1=get_val("select sem_date from CtAssignRole where RoleId in('R5','R6') and ExmId='$ExmId' limit 1","sem_date");//,'R7'
		if($sem_date=="" or $sem_date1!="")
		{
			$sem_date=get_val("select sem_date from CtAssignRole where RoleId in('R5','R6') and ExmId='$ExmId' ","sem_date");//,'R7'
		}
		$start_time1=get_val("select sem_time from CtAssignRole where RoleId in('R5','R6') and ExmId='$ExmId' ","sem_time");//,'R7'
		if($start_time=="" or $start_time1!="")
		{
			$start_time=get_val("select sem_time from CtAssignRole where RoleId in('R5','R6','R7') and ExmId='$ExmId' ","sem_time");
		}
		?>
		<script type="text/javascript">
			$("#sem_date").val("<? echo $sem_date; ?>");
			$("#start_time").val("<? echo $start_time; ?>");
		</script>
		<?

		$sql_em="select EmId from CtAssign_student_th where ExmId='$ExmId' and SnNo='$m_sel_session' and EntryStat='1'";
		$res_em=fexecute($sql_em);
		while ($row_em=farray_fetch($res_em)) 
		{
			extract($row_em);
			$assign_emid[]=$EmId;
		}
		
		$sql="select Date_sr_no from CtTimeTable where EmId in ( '" . implode($assign_emid, "', '") . "' ) and Verified='FS' and Delete_stat!='delete' and ExmId='$ExmId' ";
		$res=fexecute($sql);
		$count_row=fnum_rows($res);
		while ($row=farray_fetch($res)) 
		{
			$date=$row['Date_sr_no'];
			$date_show[]=get_val("select date_of_exam from CtDateMaster where sr_no='$date'","date_of_exam");
		
		}
		$date_max=max($date_show);
		$date_min=min($date_show);
		if ($sel_role=='R6') 
		{
			$date_min=date('Y-m-d', strtotime('-1 day', strtotime($date_min)));
		}
		if ($count_row=='0') 
		{
			$date_min="";
		}

		?>
		<script type="text/javascript">
			$("#from_date").val("<? echo $date_min; ?>");
			$("#to_date").val("<? echo $date_max; ?>");
		</script>
		<?
	}
	if ($sel_role=='R6' or $sel_role=='R16' or $sel_role=='R19' or $sel_role=='R50' or $sel_role=='R44' or $sel_role=='R47') 
	{
		?>
		<script type="text/javascript">
			$("#search_t").prop("disabled",false);
			$("#search_te").prop("disabled",false);
		</script>
		<?
	}
	else
	{
		?>
		<script type="text/javascript">
			$("#search_t").prop("disabled",true);
			$("#search_te").prop("disabled",true);
		</script>
		<?
	}

	if ($sel_role!='') 
	{
		?> <script type="text/javascript">$(".abc").show(); </script> <?
		require_once("assign_role_tbl.php");
	}
	else
	{
		?> <script type="text/javascript">$(".abc").hide(); </script> <?
	}
	
}
elseif ($SpclValue=='SaveTeacher') 
{
	if ($_SESSION['CgId']!="") 
	{
		$ArrElement=['sel_session','ExmId','sem_date','start_time','sel_center','sel_role','from_date','to_date'];
	}
	else
	{
		if (SHOW_DIV_DISTRICT=="True")
		{
			array_push($ArrElement, 'sel_division','sel_district');
		}
		if ($sel_role!='R7' or $sel_role!='R17' or $sel_role!='R20') 
		{
			array_push($ArrElement, 'sem_date','start_time');
		}
		$ArrElement=['sel_session','ExmId','sel_center','sel_role','from_date','to_date'];
	}
	foreach ($ArrElement as $key => $Element) 
	{
		if ($$Element=='') 
		{
			new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$Element);
	    	exit();
    	}
	}

	if (empty($assign)) 
	{
		new_alert('fa fa-warning', 'WARNING', 'Please Select AnyOne CheckBox...!', 'Red', 'close','','','',$Element);
	    exit();
	}
	foreach($assign as $all_id)
	{	//below commented for gettting all teacher from table for giving multiple appointment.
		if ($sel_role=='R6') 
		{
			$R6Cond=" and CntId='$sel_center'";
		}
		$chek_tid_counttb=get_val("select count(*) as num from ". TABLE_ASSIGN_ROLE ." where SnNo='$sel_session' and ExmId='$ExmId' and $DivDisCond TeId='$all_id' and Centre_type='TH' and Batch='1' and CntId='$sel_center' order by id desc limit 1","num");
		
		$to_datechk=get_val("select to_date from ". TABLE_ASSIGN_ROLE ." where SnNo='$sel_session' and ExmId='$ExmId' and $DivDisCond TeId='$all_id' and Centre_type='TH' and Batch='1' order by id desc limit 1","to_date");//RoleId='$sel_role' and
		if ($to_date > $to_datechk and $from_date > $to_datechk) //and $chek_tid_counttb==0
		{
			$chek_tid_count=0;
		}
		else
		{
			new_alert('fa fa-warning', 'WARNING', 'Please Check From Date and To Date Of Teacher...!', 'Red', 'close');
        	?><script>ajax_combo3("assign_role_save.php","#assign_role","#ShowTList","",".body_overlay","TList");</script><?
       		exit();
		}
		if ($chek_tid_count=='0') 
		{		
			$sql_ins="INSERT INTO ". TABLE_ASSIGN_ROLE ."(`SnNo`, `Div_id`, `Dis_id`, `CgId`, `FcId`, `CoId`, `BrId`, `EmId`,`EsId`, `RoleId`, `TeId`,`TeachId`,`Centre_type`,CntId,sem_date,from_date,to_date,sem_time,ExmId,Batch,EntryUser) VALUES ('$sel_session','$sel_division','$sel_district','-1','-1','-1','-1','-1','-1','$sel_role','$all_id','$all_id','TH','$sel_center','$sem_date','$from_date','$to_date','$start_time','$ExmId','1','$login_id')"; 
			$res_ins=fexecute($sql_ins);
		}
	}

	if($res_ins) 
    {
        new_alert('fa fa-check', 'SUCCESS', 'Teacher Assigned Successfully...!', 'Green', 'close');
        ?><script>ajax_combo3("assign_role_save.php","#assign_role","#ShowTList","",".body_overlay","TList");</script><?
        exit(); 
    }else
    {
        new_alert('fa fa-warning', 'WARNING', 'Failed To Assigned Teacher...!', 'Red', 'close');
        ?><script>ajax_combo3("assign_role_save.php","#assign_role","#ShowTList","",".body_overlay","TList");</script><?
        exit();
    }
	
}
elseif ($SpclValue=='UpdateTeacher') 
{
	$Exp=array_filter(explode('|', $SpclId));
	$TeId=$Exp[1];
	$AutoId=$Exp[2];
	
	$sqlFetch="select * from CtAssignRole where Centre_type='TH' and TeId='$TeId' and id='$AutoId' and Batch='1' and ExmId='$ExmId' limit 1";
	$ResFetch=fexecute($sqlFetch);
	$TechData=farray_fetch($ResFetch);
	extract($TechData);
	?>
		<script type="text/javascript">
			$("#sel_session").val("<? echo $SnNo; ?>");
			$("#ExmId").val("<? echo $ExmId; ?>");
			$("#sem_date").val("<? echo $sem_date; ?>");
			$("#start_time").val("<? echo $sem_time; ?>");
			$("#sel_division").val("<? echo $Div_id; ?>");
			$("#sel_district").val("<? echo $Dis_id; ?>");
			$("#sel_center").val("<? echo $CntId; ?>");
			$("#sel_role").val("<? echo $RoleId; ?>");
			$("#from_date").val("<? echo $from_date; ?>");
			$("#to_date").val("<? echo $to_date; ?>");
			$("#btn_save").val("Update");
			$('#btn_save').attr('onclick','return ajax_combo3("assign_role_save.php","#assign_role","#ShowTList","",".body_overlay","BtnEdit","<? echo $SpclId; ?>")');
		</script>
		<input type="hidden" name="ExmId" id="ExmId" value="<? echo $ExmId; ?>">
		<input type="hidden" name="sel_session" id="sel_session" value="<? echo $SnNo; ?>">
	<?
	$ArrElement=['sel_session','ExmId','sel_division','sel_district','sel_center','sel_role'];
	foreach ($ArrElement as $key => $Element)
	{
		?>
			<script type="text/javascript">
				$("#<? echo $Element; ?>").attr("disabled",true);
			</script>
		<?
	}
	require_once("assign_role_tbl.php");
}
elseif ($SpclValue=='BtnEdit') 
{
	$ArrElement=['sem_date','start_time','from_date','to_date'];
	foreach ($ArrElement as $key => $Element)
	{
		if ($$Element=='') 
		{
			new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$Element);
	    	exit();
    	}
	}
	$Del_id=$_REQUEST['del_id'];
	$Exp=array_filter(explode('|', $Del_id));
	$TeId=$Exp[1];
	$AutoId=$Exp[2];
	$sql_up="UPDATE `CtAssignRole` SET `sem_date`='$sem_date',`from_date`='$from_date',`to_date`='$to_date',`sem_time`='$start_time' WHERE TeId='$TeId' and id='$AutoId' and Centre_type='TH' and SnNo='$sel_session' and ExmId='$ExmId'";
	$result_up=fexecute($sql_up);
	if($result_up) 
    {
    	$ArrElement=['sel_session','ExmId','sel_division','sel_district','sel_center','sel_role'];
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
        	$("#btn_save").attr('onclick','ajax_combo3("assign_role_save.php","#assign_role","#SaveMessage","",".body_overlay","SaveTeacher")');
        	ajax_combo3("assign_role_save.php","#assign_role","#ShowTList","",".body_overlay","TList");
        </script><?
        exit(); 
    }else
    {
        new_alert('fa fa-warning', 'WARNING', 'Failed To Update Teacher...!', 'Red', 'close');
        ?><script>ajax_combo3("assign_role_save.php","#assign_role","#ShowTList","",".body_overlay","TList");</script><?
        exit();
    }
}
elseif ($SpclValue=='DeleteTeacher') 
{
	$del_query="update ". TABLE_ASSIGN_ROLE ." set Batch='0' WHERE id='$SpclId' and Centre_type='TH'";
	$result_del=fexecute($del_query);
	if ($result_del) 
	{
		new_alert('fa fa-warning', 'WARNING', 'Teacher Deleted...!', 'Red', 'close');
        ?><script>ajax_combo3("assign_role_save.php","#assign_role","#ShowTList","",".body_overlay","TList");</script><?
        exit();
	}
}
elseif ($SpclValue=='BulkTeacherMail') 
{
	if (sizeof($BulkTId)==0) 
	{
		new_alert('fa fa-warning', 'WARNING', 'Please Select AnyOne CheckBox...!', 'Red', 'close','','','',$Element);
	    exit();
	}
	$link="http://emuhs.muhsresult.in";
    $MailCount=0;
    
	foreach ($BulkTId as $key => $BTId) 
	{
		if ($MailCount > 150) 
    	{
    		define('EMAIL_PORT','587');
			define('EMAIL_SMTP','mail.smbgroup.co.in');
	    	define("GUSER","support.s11@smbgroup.co.in"); //2nd Email ID 
			define("GPWD", "Xulr6$38"); // 2nd password
	    	$MailCount=1;
    	
			$RecipientEmail=$_POST['TeacherMail_'.$BTId];
			$t_name=$_POST['TeacherName_'.$BTId];
			$role=$_POST['TeacherRole_'.$BTId];
			$UserName=$_POST['uname_'.$BTId];
			$PassWord=$_POST['upass_d_'.$BTId];
			$Subject="Appointment for the role of ".$role. "-".$BTId;
			$Message=
			"Dear ".$t_name.", 
				Your are appointed as ".$role." click on link ".$link." for your confirmation, Login Your Account and See the notification.
				UserName : ".$UserName."
				PassWord : ".$PassWord."

			From,
			". EMAIL_SENDER .".";

			//Function To Send Email...
			EMAIL_MSG($RecipientEmail,$SenderEmail,$SenderName,$Subject,$Message,$Path,$FileName);

			{
				
			    $sql="update CtAssignRole set SentDate='$TimeStamp' where TeId='$BTId' and Batch='1' and Centre_type='TH'";
			    $res=fexecute($sql);
			}
		}
		else
		{
			define('EMAIL_USERNAME','support.r2@smbgroup.co.in');
			define('EMAIL_PASSWORD','jTdd472!');
			define('EMAIL_PORT','587');
			define('EMAIL_SMTP','mail.smbgroup.co.in');
			$RecipientEmail=$_POST['TeacherMail_'.$BTId];
			$t_name=$_POST['TeacherName_'.$BTId];
			$role=$_POST['TeacherRole_'.$BTId];
			$UserName=$_POST['uname_'.$BTId];
			$PassWord=$_POST['upass_d_'.$BTId];
			$Subject="Appointment for the role of ".$role. "-".$BTId;
			$Message=
			"Dear ".$t_name.", 
				Your are appointed as ".$role." click on link ".$link." for your confirmation, Login Your Account and See the notification.
				UserName : ".$UserName."
				PassWord : ".$PassWord."

			From,
			". EMAIL_SENDER .".";

			//Function To Send Email...
			EMAIL_MSG($RecipientEmail,$SenderEmail,$SenderName,$Subject,$Message,$Path,$FileName);

			{
				
			    $sql="update CtAssignRole set SentDate='$TimeStamp' where TeId='$BTId' and Batch='1' and Centre_type='TH'";
			    $res=fexecute($sql);
			}
		}
		$MailCount++;
	}

	new_alert('fa fa-check', 'SUCCESS', 'Mail Send Successfully...!', 'Green', 'close');
	?> <script type="text/javascript">ajax_combo3("assign_role_save.php","#assign_role","#ShowTList","",".body_overlay","TList");</script><?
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
			$sql="UPDATE CtAssignRole SET Remark='$remark[$key]' where id='$TechId' and Centre_type='TH' limit 1";
			$res=fexecute($sql);	
		}
	}
	if($res)
	{
		new_alert('fa fa-check', 'SUCCESS', 'Remark Save Successfully...!', 'Green', 'close');
	?> <script type="text/javascript">ajax_combo3("assign_role_save.php","#assign_role","#ShowTList","",".body_overlay","TList");</script><?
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
	?> <script type="text/javascript">ajax_combo3("assign_role_save.php","#assign_role","#ShowTList","",".body_overlay","TList");</script><?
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
	?> <script type="text/javascript">ajax_combo3("assign_role_save.php","#assign_role","#ShowTList","",".body_overlay","TList");</script><?
    	exit();
	}
}
F_db_close($conn);
?>
<script type="text/javascript">
	$(".chosen").chosen();
</script>
