<?php
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
extract($_POST);
$id=$_REQUEST['del_id'];
$GetSnSrNo=GetSnSrNo($sel_session);
$SpclValue=$_REQUEST['spcl_value'];
$sel_college_arr=$_REQUEST['assign'];
if (SHOW_DIV_DISTRICT=="False")
{
	$DivDisDisplay="display:none;";
	$AjaxCall='ajax_combo3("assign_coll_save.php","#assign_center","#td_faculty","",".body_overlay","faculty")';
}
else
{
	$DivDisDisplay="";
	$AjaxCall='ajax_combo3("assign_coll_save.php","#assign_center","#td_division","",".body_overlay","division")';
}
if($_REQUEST['spcl_value']=='session')
{
	$ArrBlank=['ExmId','sel_division','sel_district','sel_faculty'];
	foreach ($ArrBlank as $Element) 
	{
		 ?><script>$("#<?echo $Element;?>").val("");</script><?
	}
    ?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);</script><?
    ?><script>$(".abc").hide();$("#btn_excel").prop("disabled",true);</script><?
   select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,$AjaxCall);
}

if($_REQUEST['spcl_value']=='division')
{
	$ArrBlank=['sel_division','sel_district','sel_faculty'];
	foreach ($ArrBlank as $Element) 
	{
		 ?><script>$("#<?echo $Element;?>").val("");</script><?
	}
    ?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);</script><?
    ?><script>$(".abc").hide();$("#btn_excel").prop("disabled",true);</script><?
  select_division("1","0","","form-control input-sm chosen",$disabled,'','ajax_combo3("assign_coll_save.php","#assign_center","#td_district","",".body_overlay","district")'); 
   ?><script>ajax_combo3("assign_coll_save.php","#assign_center","#td_courselist","",".body_overlay","show");</script><?
}

if($_REQUEST['spcl_value']=='district')
{
	$ArrBlank=['sel_district','sel_faculty'];
	foreach ($ArrBlank as $Element) 
	{
		 ?><script>$("#<?echo $Element;?>").val("");</script><?
	}
    ?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);</script><?
    ?><script>$(".abc").hide();$("#btn_excel").prop("disabled",true);</script><?
  select_district("1","0","","form-control input-sm chosen",$disabled,'','ajax_combo3("assign_coll_save.php","#assign_center","#td_faculty","",".body_overlay","faculty")'); 
}

if($_REQUEST['spcl_value']=='faculty')
{
	$ArrBlank=['sel_faculty'];
	foreach ($ArrBlank as $Element) 
	{
		 ?><script>$("#<?echo $Element;?>").val("");</script><?
	}
    ?><script>$(".abc").hide();$("#btn_print").prop("disabled",true);</script><?
    ?><script>$(".abc").hide();$("#btn_excel").prop("disabled",true);</script><?
    $ArrBlank=['sel_faculty'];
	foreach ($ArrBlank as $Element) 
	{
		 ?><script>$("#<?echo $Element;?>").val("");</script><?
	}
  select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("assign_coll_save.php","#assign_center","#td_courselist","",".body_overlay","show")'); 
}

if ($_REQUEST['spcl_value']=='show') 
{
?><script>$(".abc").show();$("#btn_print").prop("disabled",false);$('#btn_save').attr("disabled",false);</script><?
?><script>$(".abc").show();$("#btn_excel").prop("disabled",false);</script><?
	require_once("assign_coll_tbl.php");	
}


if ($_GET['spcl_value']=='Btn_save') 
{
	if(SHOW_DIV_DISTRICT=="False") 
	{
		$ValidArray=['sel_session','ExmId','sel_faculty'];
		$DivChkCount="";
	}else{
		$ValidArray=['sel_session','ExmId','sel_division','sel_district','sel_faculty'];
		$DivChkCount="Div_id='$sel_division' and Dis_id='$sel_district' and";
	}
    foreach($ValidArray as $Element)
    {
        if($$Element=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$Element);
            exit();
        }
    }
    $FacName=get_val("select FcDesc from Faculty where CfFacId='$sel_faculty' and EntryStat='1' limit 1","FcDesc");
	if(empty($sel_college_arr))
	{
		// Counting number of checked checkboxes.
		$checked_count= get_val("select count(*) as cnt from ". TABLE_ASSIGN_COLLEGE ." where $DivChkCount ExmId='$ExmId' and Centre_type='TH' and EntryStat='1' limit 1","cnt");
		if($checked_count==0)
		{
			new_alert('fa fa-warning', 'WARNING', 'Please Select AnyOne CheckBox...!', 'Red', 'close');
			?><script>ajax_combo3("assign_coll_save.php","#assign_center","#td_courselist","",".body_overlay","show");</script><?
			exit(); 
		}elseif($checked_count > 0)
		{
			new_alert('fa fa-warning', 'WARNING', 'Please Select AnyOne CheckBox...!', 'Red', 'close');
			?><script>ajax_combo3("assign_coll_save.php","#assign_center","#td_courselist","",".body_overlay","show");</script><?
			exit();
		}
	} 
	else
	{
		foreach($sel_college_arr as $colg_id)
		{
		 	$clg_count=get_val("select count(*) as num from CtAssiColgThEx where CgId='$colg_id' and Centre_type='TH' and ExmId='$ExmId' and FcId='$sel_faculty' and EntryStat='1'","num");
			$sr_no=get_val("select th_sr_no from CtAssiColgThEx where CgId='$colg_id' and ExmId='$ExmId' and EntryStat='1' and FcId='$sel_faculty'","th_sr_no");
			if(!$sr_no and $clg_count=='0')
			{
			 	$sql_insert="INSERT INTO ". TABLE_ASSIGN_COLLEGE ."(`Div_id`, `Dis_id`, `SnNo`, `FcId`, `CoId`, `BrId`, `EmId`,`Sub_id`, `CgId`, `Centre_type`,`ExmId`, `EntryUser`, `EntryTime`, `EntryStat`) VALUES ('$sel_division','$sel_district','$sel_session','$sel_faculty','-1','-1','-1','-1','$colg_id','TH','$ExmId','$login_id','$CurrentTime','1')";  
				$res_insert=fexecute($sql_insert); 
			}
		}
		if($res_insert) 
		{
			new_alert('fa fa-check', 'SUCCESS', 'College Assigned Successfully...!', 'Green', 'close');
			?><script>ajax_combo3("assign_coll_save.php","#assign_center","#td_courselist","",".body_overlay","show");</script><?
		    exit();	
		}else
		{
			new_alert('fa fa-warning', 'WARNING', 'College Allredy Assigned To  '.$FacName.'...!', 'Red', 'close');
			?><script>ajax_combo3("assign_coll_save.php","#assign_center","#td_courselist","",".body_overlay","show");</script><?
			exit();
		}
	}	
}

//for adding center no///

if ($_GET['spcl_value']=='BtnCap') 
{	
 	foreach ($CgId as $key => $value) 
 	{
 		$cen_s='csession_'.$value;
		$sr_noc=$_REQUEST[$cen_s];
		$string='|'.implode("|",$sr_noc).'|'; // session name m or e
 		$sr_no='sr_no_cap_'.$value;
		$sr_no_val=$_REQUEST[$sr_no];
		$sr_no_val1=$_REQUEST[$sr_no];
		$rem_zero = ltrim($sr_no_val1, '0'); 
		$length=strlen($rem_zero);

		if($length=='1')
		{
			$sr_no_val1= str_pad($rem_zero,2,"0",STR_PAD_LEFT);
			
		}
		else
		{
			 $sr_no_val1=$rem_zero;
		} 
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
 		$center_name=get_val("select CgName from ". TABLE_COLLEGE ." where CgId='$value'","CgName");
 		$rem_zero = ltrim($sr_no_val, '0'); 
		$length=strlen($rem_zero);

		if($length=='1')
		{
			$sr_no_val= str_pad($rem_zero,2,"0",STR_PAD_LEFT);
			
		}
		else
		{
			 $sr_no_val=$rem_zero;
		}
		if ($sr_no_val=="" or $sit_cap_val=="") 
		{
			new_alert('fa fa-warning', 'WARNING', 'Please Enter The Values for '.$center_name.'...!', 'Red', 'close');
			?><script>ajax_combo3("assign_coll_save.php","#assign_center","#td_courselist","",".body_overlay","show");</script><?
			exit();
		}
 		if (!empty($sr_no_val) or !empty($sit_cap_val)) 
 		{	if ($ExmId=="" and $m_mode=="edit") 
	 		{
	 			$ExmId=get_val("select ExmId from CtAssiColgThEx where id='$id' and EntryStat='1'","ExmId");
	 			$sel_session=get_val("select SnNo from CtAssiColgThEx where id='$id' and EntryStat='1'","SnNo");
	 		}
			$chk_dupli=get_val("select count(th_sr_no) as cnt from CtAssiColgThEx where th_sr_no='$sr_no_val1' and Centre_type='TH' and ExmId='$ExmId' and EntryStat='1' limit 1","cnt");
			 if($chk_dupli=='0'){
				$sql="UPDATE `CtAssiColgThEx` SET `th_sr_no`='$sr_no_val', IntekCp='$sit_cap_val',CenterSession='$string' WHERE CgId='$value' and Centre_type='TH'"; 
				$res=fexecute($sql);
			}else{
				new_alert('fa fa-warning', 'WARNING', 'Duplicate Theory Center Number Found..!', 'Red', 'close');
				?><script>ajax_combo3("assign_coll_save.php","#assign_center","#td_courselist","",".body_overlay","show");
				</script><?
				exit();
			} 
 		}
 		
 	}
	if($res) 
	{
		new_alert('fa fa-check', 'SUCCESS', 'Center No And Seating Capacity Added Successfully...!', 'Green', 'close');
		?><script>ajax_combo3("assign_coll_save.php","#assign_center","#td_courselist","",".body_overlay","show");</script><?
	    exit();
	}
		
}
if ($_GET['spcl_value']=='UpdCap') 
{	
	?> <script type="text/javascript">$("#btn_up").val("Update Center No");$("#sel_faculty").val("");
		$('#btn_up').attr('onclick','return ajax_combo3("assign_coll_save.php","#assign_center","#td_courselist","",".body_overlay","BtnEdit")');
		$('#btn_save').attr("disabled",true);
	</script><?
 	include('assign_coll_tbl.php');	
}
if ($_GET['spcl_value']=='BtnEdit') 
{
	$id=$_REQUEST['del_id'];
	$EditId=$_REQUEST['EditId'];
	foreach ($CgId as $key => $value) 
 	{
 		$cen_s='csession_'.$value;
		$sr_noc=$_REQUEST[$cen_s];
		$string='|'.implode("|",$sr_noc).'|'; // session name m or e
 		$sr_no='sr_no_cap_'.$value;
		$sr_no_val=$_REQUEST[$sr_no];
		$sr_no_val1=$_REQUEST[$sr_no];
		$rem_zero = ltrim($sr_no_val1, '0'); 
		$length=strlen($rem_zero);

		if($length=='1')
		{
			$sr_no_val1= str_pad($rem_zero,2,"0",STR_PAD_LEFT);
			
		}
		else
		{
			 $sr_no_val1=$rem_zero;
		} 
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
		if ($sr_no_val=="" and $sit_cap_val=="") 
		{
			new_alert('fa fa-warning', 'WARNING', 'Please Enter The Values...!', 'Red', 'close');
			?><script>ajax_combo3("assign_coll_save.php","#assign_center","#td_courselist","",".body_overlay","show");</script><?
			exit();
		}
 		if (!empty($sr_no_val) or !empty($sit_cap_val)) 
 		{	if ($ExmId=="") 
	 		{
	 			$ExmId=get_val("select ExmId from CtAssiColgThEx where id='$id' and EntryStat='1'","ExmId");
	 			$sel_session=get_val("select SnNo from CtAssiColgThEx where id='$id' and EntryStat='1'","SnNo");
	 		}
	 		/*$CentId=get_val("select CgId from CtAssiColgThEx where id='$id' and Centre_type='TH' and EntryStat='1' limit 1","CgId");
			$ctstucount=get_val("select count(CenterId) as cnt from CtAssign_student_th where CenterId='$CentId' and EntryStat='1' limit 1","cnt");
	 		if ($ctstucount=='0') 
	 		{*/
	 			$IntekCp=get_val("select IntekCp from CtAssiColgThEx where id='$id' and EntryStat='1'","IntekCp");
				$chk_dupli=get_val("select count(th_sr_no) as cnt from CtAssiColgThEx where th_sr_no='$sr_no_val1' and Centre_type='TH' and ExmId='$ExmId' and EntryStat='1' limit 1","cnt");
				//echo "select count(th_sr_no) as cnt from CtAssiColgThEx where th_sr_no='$sr_no_val1' and Centre_type='TH' and ExmId='$ExmId' and EntryStat='1' limit 1";die();
				if($chk_dupli=='0' or $IntekCp!=$sit_cap_val)
				{
					$sql="UPDATE `CtAssiColgThEx` SET `th_sr_no`='$sr_no_val', IntekCp='$sit_cap_val',CenterSession='$string' WHERE CgId='$value' and Centre_type='TH' and id='$EditId'"; 
					$res=fexecute($sql);
				}else
				{
					new_alert('fa fa-warning', 'WARNING', 'Duplicate Theory Center Number Found..!', 'Red', 'close');
					?><script>ajax_combo3("assign_coll_save.php","#assign_center","#td_courselist","",".body_overlay","show");</script><?
					exit();
				}
			/*}
			else
			{
				new_alert('fa fa-warning', 'WARNING', 'You CanNot Enter Center Capacity Less Than Current Capacity..!', 'Red', 'close');
				?><script>ajax_combo3("assign_coll_save.php","#assign_center","#td_courselist","",".body_overlay","show");</script><?
				exit();
			}*/ 
 		}
 		
 	}
	if($res) 
	{
		new_alert('fa fa-check', 'SUCCESS', 'Center No And Seating Capacity Updated Successfully...!', 'Green', 'close');
		?><script>ajax_combo3("assign_coll_save.php","#assign_center","#td_courselist","",".body_overlay","show");</script><?
	    exit();
	}
	
}
if($_GET['spcl_value']=='DeletCap') 
{
		$CentId=get_val("select CgId from CtAssiColgThEx where id='$id' and Centre_type='TH' and EntryStat='1' limit 1","CgId");
		if ($sel_faculty=='') 
		{
			$sel_faculty=get_val("select FcId from CtAssiColgThEx where id='$id' and Centre_type='TH' and EntryStat='1' limit 1","CgId");
		}
		$ctstucount=get_val("select count(CenterId) as cnt from CtAssign_student_th where CenterId='$CentId' and EntryStat='1' and SnNo='$sel_session' and ExmId='$ExmId' and FacId='$sel_faculty' limit 1","cnt");
		$RefFun=ReferentialIntegrity("CtAssign_student_th","CenterId","CenterId", $CentId,"1"," and SnNo='$sel_session' and ExmId='$ExmId' and FacId='$sel_faculty' and EntryStat='1'");
			    //TableName -> Name of Table
			    //FetchColumnName -> Selection Column Name
			    //LookUpColumnName -> On Which Column We Have To Check Referential Integrity
			    //LookUpValue -> Value That We Need To Check
			    //LookUpOperator -> 1: Equal To, 2: Like, 3: Like with %
			    //SubCondition -> Virtual Delete, EntryStat, IsActive,EntryFlag
		
		if($RefFun=='False') 
		{
			$del_query="update " . TABLE_ASSIGN_COLLEGE . " set EntryStat='0' where id='$id' and Centre_type='TH' limit 1";
			$result_del=fexecute($del_query);
		}elseif($RefFun=='True')
		{
			new_alert('fa fa-warning', 'WARNING', 'Can Not delete Center because Students Assigned To This Center...!', 'Red', 'close');
			?><script>ajax_combo3("assign_coll_save.php","#assign_center","#td_courselist","",".body_overlay","show");</script><?
			exit();	
		}
		if ($result_del) 
		{
			new_alert('fa fa-warning', 'WARNING', 'Theory Center deleted Successfully..!', 'Red', 'close');
			?><script>ajax_combo3("assign_coll_save.php","#assign_center","#td_courselist","",".body_overlay","show");</script><?
			exit();
		}
} 
?>
<script type="text/javascript">
	$(".chosen").chosen();
</script>