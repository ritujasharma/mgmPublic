<?php 
session_start();
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");
extract($_POST);
$SpeVal = $_REQUEST['spcl_value'];

if($SpeVal == 'MasterUpload')
{
	//  To set Template URL
	if ($ImportMaster == 1){ $Template = "CourseUploadTemplate.php"; }
	elseif ($ImportMaster == 2){ $Template = "BranchUploadTemplate.php"; }
	elseif ($ImportMaster == 3){ $Template = "PatternUploadTemplate.php"; }
	elseif ($ImportMaster == 4){ $Template = "ExamUploadTemplate.php"; }
	elseif ($ImportMaster == 5){ $Template = "ClgUploadTemplate.php"; }
	elseif ($ImportMaster == 6){ $Template = "SubUploadTemplate.php"; }

	?>
		<script type="text/javascript">
			$('.template').attr('href','<?=$Template;?>');
			$('#show1').empty();
			$('#MasterUpload').val('');
		</script>
	<?
}
elseif($SpeVal == 'BtnSave')
{
	if ($ImportMaster == '')
	{
        $message = "Please Select Master...!";
        new_alert('fa fa-warning', 'Warning', $message, 'Red', 'close','','','','');
        exit();
	}
	else
	{
		$PhpPage = get_val("SELECT CdSpFlag FROM codes WHERE CdType='ImportData' AND CdId='$ImportMaster'","CdSpFlag");
		include($PhpPage);
	}
}
?>
