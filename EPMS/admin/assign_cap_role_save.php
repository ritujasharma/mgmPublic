<?php 
require("../shared/shared_files.php");
$TeId=$_REQUEST['assign']; 
$login_id=$_SESSION['login_id'];
$m_mode=$_REQUEST['mode'];
$id=$_REQUEST['id']; 
$start_time=$_REQUEST['start_time'];
$sem_date=$_REQUEST['sem_date'];
$from_date=$_REQUEST['from_date'];
$to_date=$_REQUEST['to_date'];

if($m_mode=='delete') 
	{
		$del_query="update ". TABLE_ASSIGN_ROLE ." set Batch='0' WHERE TeId='$id' and Centre_type='CAP'";

		$result_del=fexecute($del_query);
		if ($result_del) 
		{
			alert_sucess("assign_cap_role.php?sel_session=$m_sel_session&ExmId=$ExmId","Teacher Deleted Successfully...!");
		}
	}
	elseif ($m_mode=='edit') 
	{
		/*foreach($TeId as $all_id)
		{*/
			$sql_up="UPDATE `CtAssignRole` SET `SnNo`='$m_sel_session',ExmId='$ExmId',`RoleId`='$sel_role',`TeId`='$id',`TeachId`='$id',`CntId`='$sel_capcenter',`sem_date`='$sem_date',`from_date`='$from_date',`to_date`='$to_date',`sem_time`='$start_time' WHERE TeId='$id' and Centre_type='CAP' and Batch='1'";
			$result_up=fexecute($sql_up);
		//}
		if ($result_up) 
		{
			alert_sucess("assign_cap_role.php?sel_session=$m_sel_session&sel_division=$sel_division&sel_district=$sel_district&sel_capcenter=$sel_capcenter&sel_role=$sel_role&sem_date=$sem_date&from_date=$from_date&to_date=$to_date&start_time=$start_time&ExmId=$ExmId","Teacher Updated Successfully...!");
			exit();
		}
	}

if($m_sel_session=="" or $sel_division=="" or $sel_district=="" or $sel_capcenter=="" or $sel_role=='')
{
	alert_fail("assign_cap_role.php?sel_session=$m_sel_session&ExmId=$ExmId&sel_division=$sel_division&sel_district=$sel_district&sel_capcenter=$sel_capcenter&sel_role=$sel_role&sem_date=$sem_date&from_date=$from_date&to_date=$to_date&start_time=$start_time&ExmId=$ExmId","Please Select All The Fields...!");
	exit;
}

if(isset($_POST['btn_save']))
{
    if(empty($TeId))
    {
        // Counting number of checked checkboxes.
        $checked_count= get_val("select count(*) as cnt from ". TABLE_ASSIGN_ROLE ." where SnNo='$m_sel_session' and ExmId='$ExmId' and Div_id='$sel_division' and Dis_id='$sel_district' and CntId='$sel_capcenter' and RoleId='$sel_role' and Batch='1'","cnt");
        if($checked_count==0)
        {
                alert_sucess("assign_cap_role.php?sel_session=$m_sel_session&ExmId=$ExmId&sel_division=$sel_division&sel_district=$sel_district&sel_capcenter=$sel_capcenter&sel_role=$sel_role&sem_date=$sem_date&from_date=$from_date&to_date=$to_date&start_time=$start_time&ExmId=$ExmId","Please Select Atleast One Teacher...!");
        }
    }
}

/*$teacher_id=get_val("select TeacherId from " . TABLE_TPROFILE . " where TId='$TeId'" ,"TeacherId");
$sql_del="delete from ". TABLE_ASSIGN_ROLE ." where CntId='$sel_capcenter' and RoleId='$sel_role' and Div_id='$sel_division' and Dis_id='$sel_district' and Centre_type='CAP'";
$res_del=fexecute($sql_del);*/ 

foreach($TeId as $t_id)
{
	$chek_tid_count=get_val("select count(*) as num from ". TABLE_ASSIGN_ROLE ." where SnNo='$sel_session' and ExmId='$ExmId' and Div_id='$sel_division' and Dis_id='$sel_district' and RoleId='$sel_role' and TeId='$t_id' and Centre_type='CAP' and Batch='1'","num");
	if ($chek_tid_count=='0') 
	{
		$sql_ins="INSERT INTO ". TABLE_ASSIGN_ROLE ."(`SnNo`, `Div_id`, `Dis_id`, `CgId`, `FcId`, `CoId`, `BrId`, `EmId`,`EsId`, `RoleId`, `TeId`,`TeachId`,`Centre_type`,`CntId`,sem_date,from_date,to_date,sem_time,ExmId,Batch,EntryUser) VALUES ('$m_sel_session','$sel_division','$sel_district','-1','-1','-1','-1','-1','-1','$sel_role','$t_id','$t_id','CAP','$sel_capcenter','$sem_date','$from_date','$to_date','$start_time','$ExmId','1','$login_id')";
		$res_ins=fexecute($sql_ins);
	}
}

/* if($res_del and !$res_ins)
{
	alert_sucess("assign_cap_role.php?sel_session=$m_sel_session&sel_division=$sel_division&sel_district=$sel_district&sel_college=$sel_college&sel_role=$sel_role","Teacher Removed Successfully...!");
	exit;
} */
// ?sel_session=$m_sel_session&ExmId=$ExmId&sel_division=$sel_division&sel_district=$sel_district&sel_capcenter=$sel_capcenter&sel_role=$sel_role&sem_date=$sem_date&from_date=$from_date&to_date=$to_date&start_time=$start_time
if($res_ins)
{
	alert_sucess("assign_cap_role.php?sel_session=$m_sel_session&ExmId=$ExmId&sel_division=$sel_division&sel_district=$sel_district&sel_capcenter=$sel_capcenter&sel_role=$sel_role&sem_date=$sem_date&from_date=$from_date&to_date=$to_date&start_time=$start_time","Teacher Assigned Successfully...!");
	exit;
}
else
{
	alert_sucess("assign_cap_role.php?sel_session=$m_sel_session&ExmId=$ExmId&sel_division=$sel_division&sel_district=$sel_district&sel_capcenter=$sel_capcenter&sel_role=$sel_role&sem_date=$sem_date&from_date=$from_date&to_date=$to_date&start_time=$start_time","Something Went Wrong...!");
	exit;
}
F_db_close($conn);
?>