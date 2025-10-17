<?
require_once("../shared/shared_files.php");
extract($_POST);
$StuId=$_REQUEST['StuId'];
$role_id=$_SESSION['UsrRoleId'];
$TeacherId= $_SESSION['TeacherId'];
$TId= $_SESSION['TId'];
date_default_timezone_set('Asia/Kolkata');
$date=date('Y-m-d h:i:sa');
$SqlTH="select AfId,EmId,RgNo from ".TABLE_THESIS." where StuId='$StuId'";
$ResTH=fexecute($SqlTH);
$DataTH=farray_fetch($ResTH);
extract($DataTH);

$EvalId=get_val("select Id from ".TABLE_THESIS_DETAILS." where ThesisId='$StuId' and TId='$TId' and TeacherId='$TeacherId' ","Id");

if($_REQUEST['spcl_value']=='Div_response')
{
	?><script>$("#BtnSave").val("Save");
	$('#BtnSave').attr('onclick','return ajax_combo3("THAddRatingsSave.php","#AddRatingsSave","#StuStatus","",".body_overlay","THSaveStuDetails");');
	</script><?
	 exit();
}
elseif($_REQUEST['spcl_value']=='THSaveStuDetails')
{
	// Validation Starts...
	$ValidArray=['Comments'];
	foreach($ValidArray as $HtmlEle)
    {
		$HtmlEle;
        if($$HtmlEle=='')
        {	
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$HtmlEle); exit();
        }
	}
    
	$chk_cri=get_val("select count(*) as cri from ".TABLE_NAMESPACE." where type='EvalRating' limit 1","cri");
	foreach($ratting as $value)
	{
		$code=$_REQUEST['radio_'.$value];

		$chk=get_val("select count(*) as cnt from ".TABLE_THESIS_RATINGS." where ThesisId='$StuId' and TId='$TId' and TeacherId='$TeacherId' and EvalId='$EvalId'","cnt");
		if($chk!=$chk_cri)
		{
			$sqlins="INSERT INTO ".TABLE_THESIS_RATINGS." ( `ThesisId`,`RgNo`,`AfId`,`EfId`,`EmId`,`EvalId`,`TId`,`TeacherId`, `RId`, `EvalRating`,`Remarks`,`EntryStat`,`EntryTime`) VALUES ('$StuId','$RgNo','$AfId','$EfId','$EmId','$EvalId','$TId','$TeacherId','$value','$code','$Comments','1','$date')";
			 $ressqlins=fexecute($sqlins);
			
			 $sqlupdate="UPDATE ".TABLE_THESIS_DETAILS." SET `Assign_Stat`='R' WHERE `ThesisId`='$StuId' and TId='$TId' and TeacherId='$TeacherId' and RgNo='$RgNo' and AfId='$AfId' and EmId='$EmId'";
			 $ressqlupdate=fexecute($sqlupdate);
		}
		elseif($chk==$chk_cri)
		{
			$sqlupd="UPDATE ".TABLE_THESIS_RATINGS." SET `EvalRating`='$code',`Remarks`='$Comments' WHERE  ThesisId='$StuId' and TId='$TId' and TeacherId='$TeacherId' and RId='$value' and EvalId='$EvalId'and RgNo='$RgNo' and AfId='$AfId' and EmId='$EmId'";
			$ressqlupd=fexecute($sqlupd);
		} 
		
	}
	
	$FailureMessage="Unable To Add Rattings...!";
	if($ressqlins and $ressqlupdate)
	{
		$SuccessMessage="Rattings Added Successfully...!";
		new_alert('fa fa-check', 'Success', $SuccessMessage, 'Green', 'close','','','','');
        exit();
	}
	if($ressqlupd)
	{
		$SuccessMessage="Rattings Updated Successfully...!";
		new_alert('fa fa-check', 'Success', $SuccessMessage, 'Green', 'close','','','','');
        exit();
	}
	else
	{
		 new_alert('fa fa-warning', 'Warning', $FailureMessage, 'Red', 'close','','','','');
			exit();
	}
}
?>