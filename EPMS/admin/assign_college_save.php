<?php 
require_once("../shared/config.php");
require_once("../shared/funclib/func_chklogs.php");
$fact_login=$_SESSION['froleid'];
$scrut_login=$_SESSION['scroleid'];
$hod_login=$_SESSION['hroleid'];
require_once("../shared/funclib/func_fetch.php");
require_once("../shared/funclib/func_alert.php");
require_once("../shared/table_config.php");
require_once("../shared/combo.php");
require_once("form_post.php");

$login_id=$_SESSION['login_id'];
$sel_college_arr=$_REQUEST['assign'];  
$disabled_arr=$_REQUEST['disabled_arr'];
$col=sizeof($sel_college_arr);
$dis=sizeof($disabled_arr);

$all_cg_arr=$_REQUEST['all_cg_arr'];  

$id=$_REQUEST['id'];
$m_mode=$_GET['mode']; 
$sr_no_cap=$_REQUEST['sr_no_cap'];   
$sit_cap=$_REQUEST['sit_cap'];   
//print_r($sr_no_cap);echo "<br>"; die();
//$code=$_REQUEST['code'];  
$CgId=$_REQUEST['CgId'];  
$ExmId=$_REQUEST['ExmId']; 
/*foreach ($code as $value) 
{
	$center_code[]=get_val("select CgId from ". TABLE_COLLEGE ." where CgCode='$value'","CgId");
}*/

if (isset($_POST['btn_up']) or $m_mode=='edit') 
{	 
 	foreach ($CgId as $key => $value) 
 	{
 		//unset($sr_noc);
 		$cen_s='csession_'.$value;
		$sr_noc=$_REQUEST[$cen_s];
		$string='|'.implode("|",$sr_noc).'|'; // session name m or e
 		$sr_no='sr_no_cap_'.$value;
		$sr_no_val=$_REQUEST[$sr_no];
		$sr_no_val1=$_REQUEST[$sr_no]; 
 		$hid_srno='hid_'.$value;
 		$hid_srno_val=$_REQUEST[$hid_srno];  
 		if (empty($sr_no_val)) {
		$sr_no_val=$_REQUEST[$hid_srno]; 
 			
 		}else{
 			
		$sr_no_val=$_REQUEST[$sr_no]; 
 		} 
 		$sit_cap='sit_cap_'.$value;
		$sit_cap_val=$_REQUEST[$sit_cap]; 
		$sit_cap_val1=$_REQUEST[$sit_cap]; 
 		$hid_cap='hidint_'.$value;
 		$hid_cap_val=$_REQUEST[$hid_cap];  
 		if (empty($sit_cap_val)) {
		$sit_cap_val=$_REQUEST[$hid_cap]; 
 			
 		}else{
 			
		$sit_cap_val=$_REQUEST[$sit_cap]; 
 		}
	
 		if (!empty($sr_no_val) or !empty($sit_cap_val)) 
 		{	if ($ExmId=="" and $m_mode=="edit") 
	 		{
	 			$ExmId=get_val("select ExmId from CtAssiColgThEx where id='$id' and EntryStat='1'","ExmId");
	 			$sel_session=get_val("select SnNo from CtAssiColgThEx where id='$id' and EntryStat='1'","SnNo");
	 		}
			$chk_dupli=get_val("select count(th_sr_no) as cnt from CtAssiColgThEx where th_sr_no='$sr_no_val1' and Centre_type='TH' and ExmId='$ExmId' and EntryStat='1' limit 1","cnt");
			 if($chk_dupli=='0'){
				$sql="UPDATE `CtAssiColgThEx` SET `th_sr_no`='$sr_no_val', IntekCp='$sit_cap_val',CenterSession='$string' WHERE CgId='$value' and Centre_type='TH' and EntryStat='1'"; 
				$res=fexecute($sql);
			}else{
				alert_sucess("assign_college.php?sel_session=$sel_session&ExmId=$ExmId","Duplicate Theory Center Number Found..!");
				exit();
			} 
 		}
 		
 	}
	if ($res) 
	{
		alert_sucess("assign_college.php?sel_session=$sel_session&sel_division=$sel_division&sel_district=$sel_district&sel_faculty=$sel_faculty&ExmId=$ExmId","Center No Added Successfully...!");
		exit();
	}
		
}
if($m_mode=='delete')
	{
		$CentId=get_val("select CgId from CtAssiColgThEx where id='$id' and Centre_type='TH' and EntryStat='1' limit 1","CgId");
		$ctstucount=get_val("select count(CenterId) as cnt from CtAssign_student_th where CenterId='$CentId' limit 1","cnt");
		if($ctstucount=='0') 
		{
			//$del_query="DELETE FROM ". TABLE_ASSIGN_COLLEGE ." WHERE id='$id' and Centre_type='TH'";
			$del_query="update " . TABLE_ASSIGN_COLLEGE . " set EntryStat='0' where id='$id' and Centre_type='TH' limit 1";
			$result_del=fexecute($del_query);
		}elseif($ctstucount=='1')
		{
			alert_fail("assign_college.php?sel_session=$sel_session&ExmId=$ExmId","Can Not delete Center because Students Assigned This Center...!");	
		}
		if ($result_del) 
		{
			alert_sucess("assign_college.php?sel_session=$sel_session&ExmId=$ExmId","Center Deleted Successfully...!");
		}
	} 
elseif ($m_mode=='edit') 
{
	foreach($sel_college_arr as $colg_id)
		{
			$sql_up="UPDATE `CtAssiColgThEx` SET `Div_id`='$sel_division',`Dis_id`='$sel_district',`SnNo`='$sel_session',`FcId`='$sel_faculty',`CgId`='$colg_id' WHERE id='$id' and Centre_type='TH'";
			$result_up=fexecute($sql_up);
		}
		if ($result_up) 
		{
			alert_sucess("assign_college.php?sel_session=$sel_session&sel_division=$sel_division&sel_district=$sel_district&sel_faculty=$sel_faculty&ExmId=$ExmId","College Updated Successfully...!");
		}
}
if($sel_session=='' or $sel_division=='' or $sel_district=='')
{
	alert_fail("assign_college.php?sel_session=$sel_session&sel_division=$sel_division&sel_district=$sel_district&sel_faculty=$sel_faculty&ExmId=$ExmId","Please Select All The Fields...!");
	exit;
}

if(isset($_POST['btn_save']))
{
	if(empty($sel_college_arr))
	{
		// Counting number of checked checkboxes.
		$checked_count= get_val("select count(*) as cnt from ". TABLE_ASSIGN_COLLEGE ." where Div_id='$sel_division' and Dis_id='$sel_district' and ExmId='$ExmId' and Centre_type='TH'","cnt");
		if($checked_count==0)
		{
			alert_sucess("assign_college.php?sel_session=$sel_session&sel_division=$sel_division&sel_district=$sel_district&sel_faculty=$sel_faculty&ExmId=$ExmId","Please Select Atleast One College...!");
		}
	}
}


  foreach($sel_college_arr as $colg_id)
  {
  	$clg_count=get_val("select count(*) as num from CtAssiColgThEx where CgId='$colg_id' and Centre_type='TH' and ExmId='$ExmId'","num");
	$sr_no=get_val("select th_sr_no from CtAssiColgThEx where CgId='$colg_id' and ExmId='$ExmId'","th_sr_no");
	if(!$sr_no and $clg_count=='0')
	{
		$sql_insert="INSERT INTO ". TABLE_ASSIGN_COLLEGE ."(`Div_id`, `Dis_id`, `SnNo`, `FcId`, `CoId`, `BrId`, `EmId`,`Sub_id`, `CgId`, `Centre_type`,`ExmId`, `EntryUser`, `EntryTime`, `EntryStat`) VALUES ('$sel_division','$sel_district','$sel_session','$sel_faculty','-1','-1','-1','-1','$colg_id','TH','$ExmId','$login_id','$CurrentTime','1')";  
		$res_insert=fexecute($sql_insert); 
	}
  }

if($del_res and !$res_insert)
{
	alert_sucess("assign_college.php?sel_session=$sel_session&sel_division=$sel_division&sel_district=$sel_district&sel_faculty=$sel_faculty&ExmId=$ExmId","College Deallocated Successfully...!");	
}
if($del_res or $res_insert) 
{
	alert_sucess("assign_college.php?sel_session=$sel_session&sel_division=$sel_division&sel_district=$sel_district&sel_faculty=$sel_faculty&ExmId=$ExmId","College Assigned Successfully...!");	
}
else
{
	alert_fail("assign_college.php?sel_session=$sel_session&sel_division=$sel_division&sel_district=$sel_district&sel_faculty=$sel_faculty&ExmId=$ExmId","Some College Assigned To Other Examinitation...!");
	exit;
}
F_db_close($conn);
?>