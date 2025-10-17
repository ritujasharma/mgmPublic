<?
require_once("../shared/shared_files.php");
extract($_POST);
$StuId=$_REQUEST['StuId'];
$role_id=$_SESSION['UsrRoleId'];
date_default_timezone_set('Asia/Kolkata');
$date=date('Y-m-d h:i:sa');
$SqlTH="select * from ".TABLE_THESIS." where StuId='$StuId'";
$ResTH=fexecute($SqlTH);
$DataTH=farray_fetch($ResTH);
extract($DataTH);

if($_REQUEST['spcl_value']=='Div_response')
{
	?><script>$("#BtnSave").val("Save");
	$('#BtnSave').attr('onclick','return ajax_combo3("THAddCommentSave.php","#AddComment","#StuStatus","",".body_overlay","SaveStuDetails");');
	</script><?
	 exit();
}
elseif($_REQUEST['spcl_value']=='SaveStuDetails')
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
	$TId= $_SESSION['TeacherId'];
    $sqlins="INSERT INTO ".TABLE_THESIS_RESULTS." ( `ThesisId`, `TeacherId`,`RgNo`,`AfId`,`EfId`,`EmId`,`DocId`,`Comments`,`Role_Id`,`EntryStat`, `EntryTime`) VALUES ('$StuId','$TId','$RgNo','$AfId','$EfId','$EmId','$sel_doc','$Comments','$role_id','1','$date') ";
	$ressqlins=fexecute($sqlins);
	$SuccessMessage="Comments Added Successfully...!";
	$FailureMessage="Unable To Add Comments...!";
	
	
	//for mail purpose//
	
	$ftchr_email=get_val("SELECT EMail from icrregnforms  where RgNo='$RgNo'","EMail");
	$RecipientEmail=$ftchr_email;
	$SenderEmail=EMAIL_USERNAME;
	$SenderName=EMAIL_SENDER;
	$Subject="Evaluator Remarks";
	$Message=
	"Dear Student,
	<br>
	Evaluator has been updated remark to check login in application.
	<br>
	From,
	". EMAIL_SENDER .".";
	//Function To Send Email...
	EMAIL_MSG($RecipientEmail,$SenderEmail,$SenderName,$Subject,$Message,$Path,$FileName);
	
	//Format Of Text Message... rawurlencode(
	$Message="Dear user, your login id for teacher login is: ". $uname ." and password is: ". $pass .". From: ". MSG_SENDER .".";
	//Function To Send Text Message...
	//TEXT_MSG($ftchr_mob, $Message);
	
	
	$StuIds=base64_encode($StuId);
	$loc="THAddComments.php?A=$StuIds";
	if($ressqlins)
	{
		
		new_alert('fa fa-check', 'Success', $SuccessMessage, 'Green', 'close',$loc,'','','');
        exit();
	}
	else
	{
		 new_alert('fa fa-warning', 'Warning', $FailureMessage, 'Red', 'close',$loc,'','','');
			exit();
	}
}
?>