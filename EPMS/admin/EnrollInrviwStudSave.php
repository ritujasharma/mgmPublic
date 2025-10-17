<?
session_start();
$CgId=$_SESSION['CgId'];
date_default_timezone_set('Asia/Kolkata');
$ExmDefTime=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");
extract($_POST);

if($_REQUEST['spcl_value']=='SaveCand')
{
    $ValidArray=['FirstName', 'MidName', 'LastName', 'MothName', 'sel_gender', 'MobNo', 'EmailId', 'AdhaarNo', 'PanNo'];
    foreach($ValidArray as $Element)
	{
		if($$Element=='')
		{
			new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$Element);
			include("EnrollInrviwStudTbl.php");
			exit();
		}
	}
	
	if(mob_no_validation($MobNo)=='False')
	{
		new_alert('fa fa-warning', 'WARNING', 'Please Enter Valid Mobile Number...!', 'Red', 'close','','','','MobNo');
		include("EnrollInrviwStudTbl.php");
		exit();
	}

	if (email_validation($EmailId)=='False')
	{
		new_alert('fa fa-warning', 'WARNING', 'Please Enter Valid Email Address...!', 'Red', 'close','','','','EmailId');
		include("EnrollInrviwStudTbl.php");
		exit();
	}

	if(!aadhaar_validation($AdhaarNo))
	{
		new_alert('fa fa-warning', 'WARNING', 'Please Enter Valid Aadhaar Number...!', 'Red', 'close','','','','AdhaarNo');
		include("EnrollInrviwStudTbl.php");
		exit();
	}
	
	if(pan_card_validation($PanNo)=='False')
	{
		new_alert('fa fa-warning', 'WARNING', 'Please Enter Valid PAN Number...!', 'Red', 'close','','','','PanNo');
		include("EnrollInrviwStudTbl.php");
		exit();
	}

    $SqlInsert="insert into " . TABLE_INTRVW_CAND . "  (`AdvtId`, `RecId`, `FirstName`, `MidName`, `LastName`, `MothName`, `Gender`, `MobNo`, `EmailId`, `AdhaarNo`, `PanNo`) values 
    ('$AdvtId', '$RecId', '$FirstName', '$MidName', '$LastName', '$MothName', '$sel_gender', '$MobNo', '$EmailId', '$AdhaarNo', '$PanNo')";
    $ResInsert=fexecute($SqlInsert);
    include("EnrollInrviwStudTbl.php");
    ?><script>$("#ApprovAdvt").trigger("reset");</script><?
    if($ResInsert)
	{
		new_alert('fa fa-check', 'SUCCESS', 'Candidate Details Saved Successfully...!', 'Green', 'close', $location);
		exit();
	}
	else
	{
		new_alert('fa fa-warning', 'WARNING', "Failed To Save Candidate Details...!", 'Red', 'close', $location);
		exit();
	}
}

if($_REQUEST['spcl_value']=='EditCand')
{
    $del_id=$_REQUEST['del_id'];
    $SqlEditCand="select * from  " . TABLE_INTRVW_CAND . " where CandId='$del_id' limit 1";
    $ResEditCand=fexecute($SqlEditCand);
    $DatEditCand=farray_fetch($ResEditCand);
    extract($DatEditCand);
    $ValidArray=['FirstName', 'MidName', 'LastName', 'MothName', 'sel_gender', 'MobNo', 'EmailId', 'AdhaarNo', 'PanNo'];
    $ValidArray2=['FirstName', 'MidName', 'LastName', 'MothName', 'Gender', 'MobNo', 'EmailId', 'AdhaarNo', 'PanNo'];
    foreach($ValidArray as $key => $Element)
    {
        ?><script>$("#<? echo $Element;?>").val("<? echo $$ValidArray2[$key];?>");</script><?
    }
    ?>
	<script>
	$("#btn_save").val("Update");
	$('#btn_save').attr('onclick','return ajax_combo3("EnrollInrviwStudSave.php","#ApprovAdvt","#ShowCand","",".body_overlay","UpdateCand","<? echo $del_id;?>");');
	</script><?
    include("EnrollInrviwStudTbl.php");
    exit();
}

if($_REQUEST['spcl_value']=='UpdateCand')
{
    $ValidArray=['FirstName', 'MidName', 'LastName', 'MothName', 'sel_gender', 'MobNo', 'EmailId', 'AdhaarNo', 'PanNo'];
    foreach($ValidArray as $Element)
	{
		if($$Element=='')
		{
			new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$Element);
			include("EnrollInrviwStudTbl.php");
			exit();
		}
	}
	
	if(mob_no_validation($MobNo)=='False')
	{
		new_alert('fa fa-warning', 'WARNING', 'Please Enter Valid Mobile Number...!', 'Red', 'close','','','','MobNo');
		include("EnrollInrviwStudTbl.php");
		exit();
	}

	if (email_validation($EmailId)=='False')
	{
		new_alert('fa fa-warning', 'WARNING', 'Please Enter Valid Email Address...!', 'Red', 'close','','','','EmailId');
		include("EnrollInrviwStudTbl.php");
		exit();
	}

	if(!aadhaar_validation($AdhaarNo))
	{
		new_alert('fa fa-warning', 'WARNING', 'Please Enter Valid Aadhaar Number...!', 'Red', 'close','','','','AdhaarNo');
		include("EnrollInrviwStudTbl.php");
		exit();
	}
	
	if(pan_card_validation($PanNo)=='False')
	{
		new_alert('fa fa-warning', 'WARNING', 'Please Enter Valid PAN Number...!', 'Red', 'close','','','','PanNo');
		include("EnrollInrviwStudTbl.php");
		exit();
	}
	
    $del_id=$_REQUEST['del_id'];
    $SqlUpdCand="update  " . TABLE_INTRVW_CAND . " set FirstName='$FirstName', MidName='$MidName', LastName='$LastName', MothName='$MothName', Gender='$sel_gender', MobNo='$MobNo', EmailId='$EmailId', AdhaarNo='$AdhaarNo', PanNo='$PanNo' where CandId='$del_id' limit 1";
    $ResUpdCand=fexecute($SqlUpdCand);
    include("EnrollInrviwStudTbl.php");
    ?><script>$("#ApprovAdvt").trigger("reset");
	$("#btn_save").val("Save");
	$('#btn_save').attr('onclick','return ajax_combo3("EnrollInrviwStudSave.php","#ApprovAdvt","#ShowCand","",".body_overlay","SaveCand");');
	</script><?
    if($ResUpdCand)
    {
		new_alert('fa fa-check', 'SUCCESS', 'Candidate Details Updated Successfully...!', 'Green', 'close', $location);
		exit();
	}
	else
	{
		new_alert('fa fa-warning', 'WARNING', "Failed To Update Candidate Details...!", 'Red', 'close', $location);
		exit();
    }
}

if($_REQUEST['spcl_value']=='DeleteCand')
{
    $del_id=$_REQUEST['del_id'];
    $SqlCandDel="delete  from " . TABLE_INTRVW_CAND . " where CandId='$del_id' limit 1";
    $ResCandDel=fexecute($SqlCandDel);

    include("EnrollInrviwStudTbl.php");
    ?><script>$("#ApprovAdvt").trigger("reset");
	$("#btn_save").val("Save");
	$('#btn_save').attr('onclick','return ajax_combo3("EnrollInrviwStudSave.php","#ApprovAdvt","#ShowCand","",".body_overlay","SaveCand");');
	</script><?
    if($ResCandDel)
    {
		new_alert('fa fa-check', 'SUCCESS', 'Candidate Information Deleted Successfully...!', 'Green', 'close', $location);
		exit();
	}
	else
	{
		new_alert('fa fa-warning', 'WARNING', "Failed To Delete Candidate Details...!", 'Red', 'close', $location);
		exit();
    }
}
?>