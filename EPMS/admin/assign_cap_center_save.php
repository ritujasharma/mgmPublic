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

$sel_college_arr=$_REQUEST['assign'];
$disabled_arr=$_REQUEST['disabled_arr'];
$col=sizeof($sel_college_arr);
$dis=sizeof($disabled_arr); 

$id=$_REQUEST['id'];
$m_mode=$_GET['mode'];
$sr_no_cap=$_REQUEST['sr_no_cap'];
$CgId=$_REQUEST['CgId']; 
//print_r($sr_no_cap); die();
/*$code=$_REQUEST['code'];
foreach ($code as $value) 
{
	$center_code[]=get_val("select CgId from ". TABLE_COLLEGE ." where CgCode='$value'","CgId");
}*/
if (isset($_POST['btn_up']) or $m_mode=='edit') 
{	
	$sr_no_cap=$_REQUEST['sr_no_cap'];

	foreach ($CgId as $key => $value) 
 	{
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
 		if (!empty($sr_no_val)) 
 		{
 			if ($m_mode=='edit') 
 			{
 				$ExmId=get_val("select ExmId from CtAssiColgThEx where id='$id' and Centre_type='CAP' limit 1","ExmId");
 				$cond=" and id='$id'";
 			}else{$cond="";}
			$chk_dupli=get_val("select count(cap_sr_no) as cnt from CtAssiColgThEx where cap_sr_no='$sr_no_val1' and Centre_type='CAP' and ExmId='$ExmId'","cnt");
			if($chk_dupli=='0'){
				$sql="UPDATE `CtAssiColgThEx` SET `cap_sr_no`='$sr_no_val'  WHERE CgId='$value' and Centre_type='CAP' $cond";
				$res=fexecute($sql);
			}
			else{
				alert_sucess("assign_cap_center.php?sel_session=$sel_session&ExmId=$ExmId","Duplicate CAP Center Number Found..!");
				exit();
			}
 		}
 		
 	}

	/*foreach ($center_code as $id => $value) 
	{
		$sql="UPDATE `CtAssiColgThEx` SET `cap_sr_no`='$sr_no_cap[$id]'  WHERE CgId='$value' and Centre_type='CAP'";
		$res=fexecute($sql);
	}*/
	if ($res) 
	{
		alert_sucess("assign_cap_center.php?sel_session=$sel_session&sel_division=$sel_division&sel_district=$sel_district&sel_faculty=$sel_faculty&ExmId=$ExmId","CAP Center No Added Successfully...!");
	}
		
}
if($m_mode=='delete') 
	{
		$del_query="DELETE FROM ". TABLE_ASSIGN_COLLEGE ." WHERE id='$id' and Centre_type='CAP'";

		$result_del=fexecute($del_query);
		if ($result_del) 
		{
			alert_sucess("assign_cap_center.php","Center Deleted Successfully...!");
		}
	}
if($sel_session=='' or $sel_division=='' or $sel_district=='')
{
	alert_fail("assign_cap_center.php?sel_session=$sel_session&sel_division=$sel_division&sel_district=$sel_district&sel_faculty=$sel_faculty&ExmId=$ExmId","Please Select All The Fields...!");
	exit;
}

if(isset($_POST['btn_save']))
{
	if(empty($sel_college_arr))
	{
		// Counting number of checked checkboxes.
		$checked_count= get_val("select count(*) as cnt from ". TABLE_ASSIGN_COLLEGE ." where ExmId= '$ExmId' and Div_id='$sel_division' and Dis_id='$sel_district' and FcId='$sel_faculty' and Centre_type='CAP'","cnt");
		if($checked_count==0)
		{
			alert_sucess("assign_cap_center.php?sel_session=$sel_session&sel_division=$sel_division&sel_district=$sel_district&ExmId=$ExmId","Please Select Atleast One College As CAP-Centre...!");
		}
	}
}

/*$chk_duplicate=get_val("select count(*) as cnt from ". TABLE_ASSIGN_COLLEGE ." where Div_id='$sel_division' and Dis_id='$sel_district' and FcId='$sel_faculty' and Centre_type='CAP'","cnt");

if($chk_duplicate!=0)
{	
	$del_query="delete from ". TABLE_ASSIGN_COLLEGE ." where Div_id='$sel_division' and Dis_id='$sel_district' and FcId='$sel_faculty' and Centre_type='CAP'"; 
	if ($dis>0) 
	{
		$disabled_arr=implode(",",$disabled_arr);
		$del_query=$del_query." and CgId NOT IN($disabled_arr)";
	}
	$del_res=fexecute($del_query);		
}*/

foreach($sel_college_arr as $colg_id)
{
	$clg_count=get_val("select count(*) as num from CtAssiColgThEx where CgId='$colg_id' and Centre_type='CAP' and ExmId='$ExmId'","num");
	$sr_no=get_val("select cap_sr_no from CtAssiColgThEx where CgId='$colg_id' and ExmId='$ExmId'","cap_sr_no");
	if(!$sr_no and $clg_count=='0')
	{
		$sql_insert="INSERT INTO ". TABLE_ASSIGN_COLLEGE ."(`Div_id`, `Dis_id`, `SnNo`, `FcId`, `CoId`, `BrId`, `EmId`,`Sub_id`, `CgId`, `Centre_type`,`ExmId`) VALUES ('$sel_division','$sel_district','$sel_session','$sel_faculty','-1','-1','-1','-1','$colg_id','CAP','$ExmId')";
		$res_insert=fexecute($sql_insert);
	}
}
if($del_res and !$res_insert)
{
	alert_sucess("assign_cap_center.php?sel_session=$sel_session&sel_division=$sel_division&sel_district=$sel_district&sel_faculty=$sel_faculty&ExmId=$ExmId","CAP-Centre Deallocated Successfully...!");	
}
if($del_res or $res_insert) 
{
	alert_sucess("assign_cap_center.php?sel_session=$sel_session&sel_division=$sel_division&sel_district=$sel_district&sel_faculty=$sel_faculty&ExmId=$ExmId","CAP-Centre Assigned Successfully...!");	
}
else
{
	alert_fail("assign_cap_center.php","Something Went Wrong, Please Try Again...!");
	exit;
}
F_db_close($conn);
?>